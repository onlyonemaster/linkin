<?php
/**
 * FIT 매칭 API
 * POST: FIT 매칭 수행
 * GET: 매칭 이력 조회
 * 
 * FIT (적합성) 매칭: 사용자의 관심사, 업무 컨텍스트, 행동 패턴을 기반으로
 * 가장 적합한 콘텐츠/도구/솔루션을 추천
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';

try {
    // 인증 확인
    $auth = new Auth();
    $authHeader = Auth::getAuthorizationHeader();
    
    if (!$authHeader) {
        errorResponse('인증 헤더가 필요합니다', 401);
    }
    
    $userId = $auth->validateToken($authHeader);
    
    if (!$userId) {
        errorResponse('인증이 필요합니다', 401);
    }
    
    $db = getDB();
    $method = $_SERVER['REQUEST_METHOD'];
    
    // POST: FIT 매칭 수행
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['query'])) {
            errorResponse('검색 쿼리가 필요합니다', 400);
        }
        
        $query = $data['query'];
        $context = $data['context'] ?? [];
        $matchType = $data['match_type'] ?? 'general'; // general, content, tool, solution
        
        // 사용자 프로필 조회
        $stmt = $db->prepare("
            SELECT interests, work_context, behavior_data, fit_preferences
            FROM user_profiles
            WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$profile) {
            // 프로필이 없으면 빈 프로필로 매칭
            $profile = [
                'interests' => null,
                'work_context' => null,
                'behavior_data' => null,
                'fit_preferences' => null
            ];
        }
        
        // JSON 필드 파싱
        $interests = $profile['interests'] ? json_decode($profile['interests'], true) : [];
        $workContext = $profile['work_context'] ? json_decode($profile['work_context'], true) : [];
        $behaviorData = $profile['behavior_data'] ? json_decode($profile['behavior_data'], true) : [];
        $fitPreferences = $profile['fit_preferences'] ? json_decode($profile['fit_preferences'], true) : [];
        
        // FIT 매칭 알고리즘 수행
        $matchResult = performFitMatching(
            $query,
            $context,
            $matchType,
            $interests,
            $workContext,
            $behaviorData,
            $fitPreferences
        );
        
        // 매칭 결과 저장
        $stmt = $db->prepare("
            INSERT INTO fit_matching_logs (
                user_id, content_hash, content_type,
                fit_score, factors, shown, accepted
            ) VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        
        // 쿼리를 기반으로 콘텐츠 해시 생성
        $contentHash = hash('sha256', $query . json_encode($context));
        
        $factorsJson = json_encode([
            'query' => $query,
            'context' => $context,
            'suggestions' => $matchResult['suggestions'],
            'explanation' => $matchResult['explanation'],
            'scores' => $matchResult['scores']
        ], JSON_UNESCAPED_UNICODE);
        
        $stmt->execute([
            $userId,
            $contentHash,
            $matchType,
            $matchResult['confidence_score'] / 100, // 0.0 ~ 1.0 범위로 변환
            $factorsJson,
            1, // shown
            0 // accepted
        ]);
        
        $matchId = $db->lastInsertId();
        
        successResponse([
            'match_id' => $matchId,
            'query' => $query,
            'match_type' => $matchType,
            'suggestions' => $matchResult['suggestions'],
            'confidence_score' => $matchResult['confidence_score'],
            'explanation' => $matchResult['explanation']
        ], 'FIT 매칭이 완료되었습니다');
    }
    
    // GET: 매칭 이력 조회
    elseif ($method === 'GET') {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        $matchType = isset($_GET['match_type']) ? $_GET['match_type'] : null;
        
        $whereClause = "WHERE user_id = ?";
        $params = [$userId];
        
        if ($matchType) {
            $whereClause .= " AND content_type = ?";
            $params[] = $matchType;
        }
        
        // 전체 개수 조회
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM fit_matching_logs $whereClause");
        $stmt->execute($params);
        $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // 매칭 이력 조회
        $stmt = $db->prepare("
            SELECT 
                id, content_hash, content_type,
                fit_score, factors, shown, accepted, created_at
            FROM fit_matching_logs
            $whereClause
            ORDER BY created_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $params[] = $limit;
        $params[] = $offset;
        $stmt->execute($params);
        
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // JSON 필드 파싱
        foreach ($logs as &$log) {
            if ($log['factors']) {
                $log['factors'] = json_decode($log['factors'], true);
            }
            $log['shown'] = (bool)$log['shown'];
            $log['accepted'] = (bool)$log['accepted'];
            $log['fit_score'] = (float)$log['fit_score'];
        }
        
        successResponse([
            'total' => $total,
            'limit' => $limit,
            'offset' => $offset,
            'logs' => $logs
        ], 'FIT 매칭 이력 조회 성공');
    }
    
    else {
        errorResponse('지원하지 않는 메서드입니다', 405);
    }
    
} catch (Exception $e) {
    writeLog('FIT matching API error: ' . $e->getMessage(), 'error');
    errorResponse('FIT 매칭 처리 중 오류가 발생했습니다: ' . $e->getMessage(), 500);
}

/**
 * FIT 매칭 알고리즘
 */
function performFitMatching($query, $context, $matchType, $interests, $workContext, $behaviorData, $fitPreferences) {
    // 1. 쿼리 분석
    $queryKeywords = extractKeywords($query);
    
    // 2. 관심사 매칭 점수
    $interestScore = calculateInterestScore($queryKeywords, $interests);
    
    // 3. 업무 컨텍스트 매칭 점수
    $contextScore = calculateContextScore($queryKeywords, $workContext);
    
    // 4. 행동 패턴 매칭 점수
    $behaviorScore = calculateBehaviorScore($queryKeywords, $behaviorData);
    
    // 5. 선호도 매칭 점수
    $preferenceScore = calculatePreferenceScore($fitPreferences);
    
    // 6. 종합 신뢰도 점수 계산 (가중 평균)
    $confidenceScore = round(
        ($interestScore * 0.3) +
        ($contextScore * 0.3) +
        ($behaviorScore * 0.25) +
        ($preferenceScore * 0.15),
        2
    );
    
    // 7. 매칭 타입별 추천 생성
    $suggestions = generateSuggestions($matchType, $query, $queryKeywords, $interests, $workContext);
    
    // 8. 설명 생성
    $explanation = generateExplanation($confidenceScore, $interestScore, $contextScore, $behaviorScore);
    
    return [
        'suggestions' => $suggestions,
        'confidence_score' => $confidenceScore,
        'explanation' => $explanation,
        'scores' => [
            'interest' => $interestScore,
            'context' => $contextScore,
            'behavior' => $behaviorScore,
            'preference' => $preferenceScore
        ]
    ];
}

/**
 * 키워드 추출
 */
function extractKeywords($text) {
    // 간단한 키워드 추출 (실제로는 NLP 라이브러리 사용 권장)
    $text = mb_strtolower($text);
    $stopWords = ['은', '는', '이', '가', '을', '를', '에', '의', '와', '과', '도', '로', '으로', '만', '에게', '께', '부터', '까지'];
    
    $words = preg_split('/[\s,.\?!]+/u', $text);
    $keywords = [];
    
    foreach ($words as $word) {
        $word = trim($word);
        if (mb_strlen($word) > 1 && !in_array($word, $stopWords)) {
            $keywords[] = $word;
        }
    }
    
    return array_unique($keywords);
}

/**
 * 관심사 매칭 점수 계산
 */
function calculateInterestScore($queryKeywords, $interests) {
    if (empty($interests)) {
        return 50; // 기본 점수
    }
    
    $matchCount = 0;
    foreach ($queryKeywords as $keyword) {
        foreach ($interests as $interest) {
            if (mb_stripos($interest, $keyword) !== false || mb_stripos($keyword, $interest) !== false) {
                $matchCount++;
                break;
            }
        }
    }
    
    $score = min(100, 50 + ($matchCount * 15));
    return round($score, 2);
}

/**
 * 업무 컨텍스트 매칭 점수 계산
 */
function calculateContextScore($queryKeywords, $workContext) {
    if (empty($workContext)) {
        return 50; // 기본 점수
    }
    
    $matchCount = 0;
    $contextValues = [];
    
    // 업무 컨텍스트의 모든 값을 추출
    foreach ($workContext as $key => $value) {
        if (is_array($value)) {
            $contextValues = array_merge($contextValues, $value);
        } else {
            $contextValues[] = $value;
        }
    }
    
    foreach ($queryKeywords as $keyword) {
        foreach ($contextValues as $contextValue) {
            if (mb_stripos($contextValue, $keyword) !== false || mb_stripos($keyword, $contextValue) !== false) {
                $matchCount++;
                break;
            }
        }
    }
    
    $score = min(100, 50 + ($matchCount * 12));
    return round($score, 2);
}

/**
 * 행동 패턴 매칭 점수 계산
 */
function calculateBehaviorScore($queryKeywords, $behaviorData) {
    if (empty($behaviorData)) {
        return 50; // 기본 점수
    }
    
    // 행동 데이터 기반 점수 계산 (예: 빈도, 최근성 등)
    $score = 60; // 기본 행동 점수
    
    // 실제로는 행동 패턴 분석 로직 추가
    return round($score, 2);
}

/**
 * 선호도 매칭 점수 계산
 */
function calculatePreferenceScore($fitPreferences) {
    if (empty($fitPreferences)) {
        return 50; // 기본 점수
    }
    
    // 선호도 설정이 많을수록 높은 점수
    $score = 50 + (count($fitPreferences) * 10);
    return min(100, round($score, 2));
}

/**
 * 추천 생성
 */
function generateSuggestions($matchType, $query, $queryKeywords, $interests, $workContext) {
    $suggestions = [];
    
    switch ($matchType) {
        case 'content':
            $suggestions = [
                [
                    'type' => 'article',
                    'title' => "$query 관련 최신 기사",
                    'description' => '귀하의 관심사에 맞는 최신 뉴스와 기사',
                    'relevance' => 0.85
                ],
                [
                    'type' => 'tutorial',
                    'title' => "$query 튜토리얼",
                    'description' => '단계별 학습 가이드',
                    'relevance' => 0.78
                ]
            ];
            break;
            
        case 'tool':
            $suggestions = [
                [
                    'type' => 'browser_extension',
                    'title' => "$query 브라우저 확장",
                    'description' => '작업 효율을 높이는 도구',
                    'relevance' => 0.82
                ],
                [
                    'type' => 'web_app',
                    'title' => "$query 웹 앱",
                    'description' => '온라인에서 바로 사용 가능',
                    'relevance' => 0.75
                ]
            ];
            break;
            
        case 'solution':
            $suggestions = [
                [
                    'type' => 'automation',
                    'title' => "$query 자동화 솔루션",
                    'description' => '반복 작업을 자동화',
                    'relevance' => 0.88
                ],
                [
                    'type' => 'workflow',
                    'title' => "$query 워크플로우",
                    'description' => '최적화된 업무 프로세스',
                    'relevance' => 0.80
                ]
            ];
            break;
            
        default: // general
            $suggestions = [
                [
                    'type' => 'general',
                    'title' => "$query 추천 리소스",
                    'description' => '귀하의 프로필에 맞는 종합 추천',
                    'relevance' => 0.75
                ]
            ];
    }
    
    return $suggestions;
}

/**
 * 설명 생성
 */
function generateExplanation($confidenceScore, $interestScore, $contextScore, $behaviorScore) {
    $explanation = "이 매칭은 ";
    
    if ($confidenceScore >= 80) {
        $explanation .= "매우 높은 적합도를 보입니다. ";
    } elseif ($confidenceScore >= 60) {
        $explanation .= "높은 적합도를 보입니다. ";
    } else {
        $explanation .= "보통 수준의 적합도를 보입니다. ";
    }
    
    $factors = [];
    if ($interestScore >= 70) {
        $factors[] = "귀하의 관심사";
    }
    if ($contextScore >= 70) {
        $factors[] = "업무 컨텍스트";
    }
    if ($behaviorScore >= 70) {
        $factors[] = "사용 패턴";
    }
    
    if (!empty($factors)) {
        $explanation .= implode(', ', $factors) . "를 기반으로 추천되었습니다.";
    }
    
    return $explanation;
}
