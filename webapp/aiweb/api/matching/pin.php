<?php
/**
 * PIN 매칭 API
 * POST: PIN 매칭 수행
 * GET: 매칭 이력 조회
 * 
 * PIN (정확성) 매칭: 사용자의 명확한 요구사항과 정확히 일치하는 결과 제공
 * 타이밍 정확도와 타겟 정밀도를 기반으로 매칭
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
    
    // POST: PIN 매칭 수행
    if ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['query'])) {
            errorResponse('검색 쿼리가 필요합니다', 400);
        }
        
        $query = $data['query'];
        $context = $data['context'] ?? [];
        $matchType = $data['match_type'] ?? 'exact'; // exact, keyword, semantic
        $targetType = $data['target_type'] ?? 'general'; // general, specific, technical
        
        // 사용자 프로필 조회
        $stmt = $db->prepare("
            SELECT interests, work_context, behavior_data, pin_preferences
            FROM user_profiles
            WHERE user_id = ?
        ");
        $stmt->execute([$userId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$profile) {
            $profile = [
                'interests' => null,
                'work_context' => null,
                'behavior_data' => null,
                'pin_preferences' => null
            ];
        }
        
        // JSON 필드 파싱
        $interests = $profile['interests'] ? json_decode($profile['interests'], true) : [];
        $workContext = $profile['work_context'] ? json_decode($profile['work_context'], true) : [];
        $behaviorData = $profile['behavior_data'] ? json_decode($profile['behavior_data'], true) : [];
        $pinPreferences = $profile['pin_preferences'] ? json_decode($profile['pin_preferences'], true) : [];
        
        // PIN 매칭 알고리즘 수행
        $matchResult = performPinMatching(
            $query,
            $context,
            $matchType,
            $targetType,
            $interests,
            $workContext,
            $behaviorData,
            $pinPreferences
        );
        
        // 매칭 결과 저장
        $stmt = $db->prepare("
            INSERT INTO pin_matching_logs (
                user_id, content_hash, content_type,
                pin_score, timing_accuracy, target_precision, shown, accepted
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        // 쿼리를 기반으로 콘텐츠 해시 생성
        $contentHash = hash('sha256', $query . json_encode($context) . $matchType);
        
        $stmt->execute([
            $userId,
            $contentHash,
            $targetType,
            $matchResult['pin_score'] / 100, // 0.0 ~ 1.0
            $matchResult['timing_accuracy'] / 100,
            $matchResult['target_precision'] / 100,
            1, // shown
            0  // accepted
        ]);
        
        $matchId = $db->lastInsertId();
        
        successResponse([
            'match_id' => $matchId,
            'query' => $query,
            'match_type' => $matchType,
            'target_type' => $targetType,
            'results' => $matchResult['results'],
            'pin_score' => $matchResult['pin_score'],
            'timing_accuracy' => $matchResult['timing_accuracy'],
            'target_precision' => $matchResult['target_precision'],
            'explanation' => $matchResult['explanation']
        ], 'PIN 매칭이 완료되었습니다');
    }
    
    // GET: 매칭 이력 조회
    elseif ($method === 'GET') {
        $limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;
        $offset = isset($_GET['offset']) ? (int)$_GET['offset'] : 0;
        $targetType = isset($_GET['target_type']) ? $_GET['target_type'] : null;
        
        $whereClause = "WHERE user_id = ?";
        $params = [$userId];
        
        if ($targetType) {
            $whereClause .= " AND content_type = ?";
            $params[] = $targetType;
        }
        
        // 전체 개수 조회
        $stmt = $db->prepare("SELECT COUNT(*) as total FROM pin_matching_logs $whereClause");
        $stmt->execute($params);
        $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // 매칭 이력 조회
        $stmt = $db->prepare("
            SELECT 
                id, content_hash, content_type,
                pin_score, timing_accuracy, target_precision,
                shown, accepted, created_at
            FROM pin_matching_logs
            $whereClause
            ORDER BY created_at DESC
            LIMIT ? OFFSET ?
        ");
        
        $params[] = $limit;
        $params[] = $offset;
        $stmt->execute($params);
        
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 데이터 변환
        foreach ($logs as &$log) {
            $log['shown'] = (bool)$log['shown'];
            $log['accepted'] = (bool)$log['accepted'];
            $log['pin_score'] = (float)$log['pin_score'];
            $log['timing_accuracy'] = (float)$log['timing_accuracy'];
            $log['target_precision'] = (float)$log['target_precision'];
        }
        
        successResponse([
            'total' => $total,
            'limit' => $limit,
            'offset' => $offset,
            'logs' => $logs
        ], 'PIN 매칭 이력 조회 성공');
    }
    
    else {
        errorResponse('지원하지 않는 메서드입니다', 405);
    }
    
} catch (Exception $e) {
    writeLog('PIN matching API error: ' . $e->getMessage(), 'error');
    errorResponse('PIN 매칭 처리 중 오류가 발생했습니다: ' . $e->getMessage(), 500);
}

/**
 * PIN 매칭 알고리즘
 */
function performPinMatching($query, $context, $matchType, $targetType, $interests, $workContext, $behaviorData, $pinPreferences) {
    // 1. 쿼리 분석
    $queryTerms = analyzeQuery($query, $matchType);
    
    // 2. 타이밍 정확도 계산
    $timingAccuracy = calculateTimingAccuracy($context, $behaviorData);
    
    // 3. 타겟 정밀도 계산
    $targetPrecision = calculateTargetPrecision($queryTerms, $targetType, $interests, $workContext);
    
    // 4. PIN 점수 계산 (타이밍 + 타겟의 조합)
    $pinScore = round(($timingAccuracy * 0.4) + ($targetPrecision * 0.6), 2);
    
    // 5. 정확한 결과 생성
    $results = generatePinResults($query, $queryTerms, $matchType, $targetType, $pinScore);
    
    // 6. 설명 생성
    $explanation = generatePinExplanation($pinScore, $timingAccuracy, $targetPrecision, $matchType);
    
    return [
        'results' => $results,
        'pin_score' => $pinScore,
        'timing_accuracy' => $timingAccuracy,
        'target_precision' => $targetPrecision,
        'explanation' => $explanation
    ];
}

/**
 * 쿼리 분석
 */
function analyzeQuery($query, $matchType) {
    $terms = [];
    
    switch ($matchType) {
        case 'exact':
            // 정확한 문구 매칭
            $terms['exact'] = $query;
            $terms['words'] = explode(' ', $query);
            break;
            
        case 'keyword':
            // 키워드 추출
            $words = preg_split('/[\s,.\?!]+/u', $query);
            $terms['keywords'] = array_filter($words, function($w) {
                return mb_strlen(trim($w)) > 1;
            });
            break;
            
        case 'semantic':
            // 의미론적 분석 (간단한 버전)
            $terms['semantic'] = [
                'original' => $query,
                'intent' => detectIntent($query)
            ];
            break;
    }
    
    return $terms;
}

/**
 * 의도 감지
 */
function detectIntent($query) {
    $query = mb_strtolower($query);
    
    if (preg_match('/(어떻게|방법|how to)/u', $query)) {
        return 'how-to';
    } elseif (preg_match('/(뭐야|무엇|what is)/u', $query)) {
        return 'definition';
    } elseif (preg_match('/(언제|when)/u', $query)) {
        return 'timing';
    } elseif (preg_match('/(왜|why)/u', $query)) {
        return 'reason';
    } elseif (preg_match('/(어디|where)/u', $query)) {
        return 'location';
    } else {
        return 'information';
    }
}

/**
 * 타이밍 정확도 계산
 */
function calculateTimingAccuracy($context, $behaviorData) {
    $baseScore = 70;
    
    // 시간대별 적절성
    if (isset($context['time_of_day'])) {
        $timeOfDay = $context['time_of_day'];
        
        // 실제로는 사용자의 행동 패턴과 비교
        if (in_array($timeOfDay, ['morning', 'afternoon'])) {
            $baseScore += 15; // 업무 시간대
        }
    }
    
    // 컨텍스트 관련성
    if (isset($context['current_page'])) {
        $baseScore += 10; // 페이지 컨텍스트 존재
    }
    
    return min(100, round($baseScore, 2));
}

/**
 * 타겟 정밀도 계산
 */
function calculateTargetPrecision($queryTerms, $targetType, $interests, $workContext) {
    $baseScore = 60;
    
    // 타겟 타입별 정밀도
    switch ($targetType) {
        case 'specific':
            $baseScore += 20; // 구체적인 요구사항
            break;
        case 'technical':
            $baseScore += 25; // 기술적 요구사항
            break;
        default:
            $baseScore += 10; // 일반적 요구사항
    }
    
    // 사용자 프로필 매칭
    if (!empty($interests)) {
        $baseScore += 10;
    }
    if (!empty($workContext)) {
        $baseScore += 5;
    }
    
    return min(100, round($baseScore, 2));
}

/**
 * PIN 결과 생성
 */
function generatePinResults($query, $queryTerms, $matchType, $targetType, $pinScore) {
    $results = [];
    
    // 매칭 타입별 결과 생성
    switch ($matchType) {
        case 'exact':
            $results[] = [
                'type' => 'exact_match',
                'title' => $query,
                'description' => '정확히 일치하는 결과',
                'url' => 'https://example.com/search?q=' . urlencode($query),
                'precision' => $pinScore
            ];
            break;
            
        case 'keyword':
            $keywords = $queryTerms['keywords'] ?? [];
            foreach (array_slice($keywords, 0, 3) as $keyword) {
                $results[] = [
                    'type' => 'keyword_match',
                    'title' => "$keyword 관련 결과",
                    'description' => "키워드 '$keyword'에 대한 정확한 매칭",
                    'url' => 'https://example.com/keyword/' . urlencode($keyword),
                    'precision' => $pinScore * 0.9
                ];
            }
            break;
            
        case 'semantic':
            $intent = $queryTerms['semantic']['intent'] ?? 'information';
            $results[] = [
                'type' => 'semantic_match',
                'title' => "$query ($intent)",
                'description' => "의미적으로 일치하는 $intent 타입 결과",
                'url' => 'https://example.com/semantic?intent=' . $intent . '&q=' . urlencode($query),
                'precision' => $pinScore * 0.95
            ];
            break;
    }
    
    // 타겟 타입별 추가 결과
    if ($targetType === 'technical') {
        $results[] = [
            'type' => 'technical_doc',
            'title' => "$query 기술 문서",
            'description' => '공식 기술 문서 및 API 레퍼런스',
            'url' => 'https://docs.example.com/search?q=' . urlencode($query),
            'precision' => $pinScore
        ];
    }
    
    return $results;
}

/**
 * PIN 설명 생성
 */
function generatePinExplanation($pinScore, $timingAccuracy, $targetPrecision, $matchType) {
    $explanation = "PIN 매칭 결과: ";
    
    if ($pinScore >= 85) {
        $explanation .= "매우 정확한 매칭입니다. ";
    } elseif ($pinScore >= 70) {
        $explanation .= "정확한 매칭입니다. ";
    } else {
        $explanation .= "적절한 매칭입니다. ";
    }
    
    $explanation .= sprintf(
        "타이밍 정확도 %.0f%%, 타겟 정밀도 %.0f%%로 ",
        $timingAccuracy,
        $targetPrecision
    );
    
    switch ($matchType) {
        case 'exact':
            $explanation .= "정확한 문구 매칭을 수행했습니다.";
            break;
        case 'keyword':
            $explanation .= "키워드 기반 매칭을 수행했습니다.";
            break;
        case 'semantic':
            $explanation .= "의미론적 매칭을 수행했습니다.";
            break;
    }
    
    return $explanation;
}
