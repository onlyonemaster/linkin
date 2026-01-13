<?php
/**
 * AI 비서 서비스
 * 
 * CEO를 위한 대화형 AI 어시스턴트
 * - 자연어 질의응답
 * - 맥락 기반 대화 관리
 * - 정책/뉴스 검색 및 추천
 * - CEO 프로필 기반 개인화
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 1.0
 */

namespace App\Services\AI;

use PDO;

class AIAssistant
{
    private $db;
    private $deepseekService;
    private $conversationHistory = [];
    private $maxHistoryLength = 10;
    
    public function __construct($db, $deepseekService)
    {
        $this->db = $db;
        $this->deepseekService = $deepseekService;
    }
    
    /**
     * 사용자 질문 처리
     * 
     * @param int $ceoMemberId CEO 회원 ID
     * @param string $userMessage 사용자 메시지
     * @param string $sessionId 세션 ID
     * @return array 응답 데이터
     */
    public function chat($ceoMemberId, $userMessage, $sessionId)
    {
        // 1. CEO 프로필 로드
        $ceoProfile = $this->loadCeoProfile($ceoMemberId);
        
        // 2. 대화 이력 로드
        $this->loadConversationHistory($ceoMemberId, $sessionId);
        
        // 3. 의도 분석
        $intent = $this->analyzeIntent($userMessage, $ceoProfile);
        
        // 4. 의도에 따른 처리
        $response = $this->processIntent($intent, $userMessage, $ceoProfile);
        
        // 5. 대화 이력 저장
        $this->saveMessage($ceoMemberId, $sessionId, 'user', $userMessage);
        $this->saveMessage($ceoMemberId, $sessionId, 'assistant', $response['message']);
        
        // 6. 응답 반환
        return [
            'message' => $response['message'],
            'intent' => $intent['type'],
            'confidence' => $intent['confidence'],
            'suggestions' => $this->generateSuggestions($intent, $ceoProfile),
            'data' => $response['data'] ?? null,
            'timestamp' => date('Y-m-d H:i:s')
        ];
    }
    
    /**
     * CEO 프로필 로드
     */
    private function loadCeoProfile($ceoMemberId)
    {
        $stmt = $this->db->prepare("
            SELECT cm.*, u.username, u.email
            FROM ceo_club_members cm
            JOIN users u ON cm.user_id = u.id
            WHERE cm.id = ?
        ");
        $stmt->execute([$ceoMemberId]);
        $profile = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // 관심사 로드
        $stmt = $this->db->prepare("
            SELECT interests, priority_scores
            FROM ceo_interests_tracking
            WHERE ceo_member_id = ? 
            AND (expires_at IS NULL OR expires_at > NOW())
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->execute([$ceoMemberId]);
        $interestData = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($interestData) {
            $profile['interests'] = json_decode($interestData['interests'], true);
            $profile['priority_scores'] = json_decode($interestData['priority_scores'], true);
        } else {
            $profile['interests'] = [];
            $profile['priority_scores'] = [];
        }
        
        return $profile;
    }
    
    /**
     * 대화 이력 로드
     */
    private function loadConversationHistory($ceoMemberId, $sessionId)
    {
        $stmt = $this->db->prepare("
            SELECT role, message, created_at
            FROM ceo_ai_assistant_log
            WHERE ceo_member_id = ? AND session_id = ?
            ORDER BY created_at DESC
            LIMIT ?
        ");
        $stmt->execute([$ceoMemberId, $sessionId, $this->maxHistoryLength]);
        $history = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 역순으로 정렬 (오래된 것부터)
        $this->conversationHistory = array_reverse($history);
    }
    
    /**
     * 의도 분석
     */
    private function analyzeIntent($message, $ceoProfile)
    {
        $message = strtolower($message);
        
        // 패턴 기반 의도 분류
        $intents = [
            'policy_search' => [
                'keywords' => ['정책', '지원', '사업', '신청', '공고', '프로그램'],
                'patterns' => ['/정책.*찾/', '/지원.*있/', '/신청.*수/', '/사업.*추천/']
            ],
            'policy_recommendation' => [
                'keywords' => ['추천', '알려줘', '어떤', '맞는'],
                'patterns' => ['/추천.*해/', '/.*맞는.*정책/', '/.*어떤.*사업/']
            ],
            'news_search' => [
                'keywords' => ['뉴스', '기사', '소식', '트렌드', '동향'],
                'patterns' => ['/뉴스.*찾/', '/최근.*소식/', '/트렌드.*알/']
            ],
            'analysis_request' => [
                'keywords' => ['분석', '비교', '평가', '검토'],
                'patterns' => ['/분석.*해/', '/비교.*해/', '/검토.*해/']
            ],
            'briefing_request' => [
                'keywords' => ['브리핑', '요약', '정리'],
                'patterns' => ['/브리핑.*보/', '/요약.*해/', '/정리.*해/']
            ],
            'general_question' => [
                'keywords' => ['무엇', '어떻게', '왜', '언제', '어디'],
                'patterns' => ['/무엇.*/', '/어떻게.*/', '/왜.*/', '/.*방법/']
            ]
        ];
        
        $scores = [];
        
        foreach ($intents as $intentType => $intentData) {
            $score = 0;
            
            // 키워드 매칭
            foreach ($intentData['keywords'] as $keyword) {
                if (strpos($message, $keyword) !== false) {
                    $score += 1;
                }
            }
            
            // 패턴 매칭
            foreach ($intentData['patterns'] as $pattern) {
                if (preg_match($pattern, $message)) {
                    $score += 2;
                }
            }
            
            $scores[$intentType] = $score;
        }
        
        // 최고 점수 의도 선택
        arsort($scores);
        $topIntent = array_key_first($scores);
        $topScore = $scores[$topIntent];
        
        // 신뢰도 계산
        $totalScore = array_sum($scores);
        $confidence = $totalScore > 0 ? $topScore / $totalScore : 0.5;
        
        // 최소 신뢰도 체크
        if ($confidence < 0.3 || $topScore === 0) {
            $topIntent = 'general_question';
            $confidence = 0.5;
        }
        
        return [
            'type' => $topIntent,
            'confidence' => $confidence,
            'scores' => $scores
        ];
    }
    
    /**
     * 의도에 따른 처리
     */
    private function processIntent($intent, $message, $ceoProfile)
    {
        switch ($intent['type']) {
            case 'policy_search':
                return $this->handlePolicySearch($message, $ceoProfile);
                
            case 'policy_recommendation':
                return $this->handlePolicyRecommendation($ceoProfile);
                
            case 'news_search':
                return $this->handleNewsSearch($message, $ceoProfile);
                
            case 'analysis_request':
                return $this->handleAnalysisRequest($message, $ceoProfile);
                
            case 'briefing_request':
                return $this->handleBriefingRequest($ceoProfile);
                
            case 'general_question':
            default:
                return $this->handleGeneralQuestion($message, $ceoProfile);
        }
    }
    
    /**
     * 정책 검색 처리
     */
    private function handlePolicySearch($message, $ceoProfile)
    {
        // 키워드 추출
        $keywords = $this->extractKeywords($message);
        
        // 정책 검색
        $query = "SELECT * FROM policy_raw_data WHERE status = 'ACTIVE'";
        $params = [];
        
        if (!empty($keywords)) {
            $conditions = [];
            foreach ($keywords as $keyword) {
                $conditions[] = "(title LIKE ? OR summary LIKE ? OR keywords LIKE ?)";
                $params[] = "%{$keyword}%";
                $params[] = "%{$keyword}%";
                $params[] = "%{$keyword}%";
            }
            $query .= " AND (" . implode(" OR ", $conditions) . ")";
        }
        
        $query .= " ORDER BY created_at DESC LIMIT 5";
        
        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $policies = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        if (empty($policies)) {
            return [
                'message' => "'{$message}'와 관련된 정책을 찾지 못했습니다. 다른 키워드로 다시 검색해보시겠어요?",
                'data' => []
            ];
        }
        
        // AI 응답 생성
        $policyList = array_map(function($p) {
            return "- {$p['title']} ({$p['agency_name']})";
        }, $policies);
        
        $responseMessage = "검색 결과 " . count($policies) . "개의 정책을 찾았습니다:\n\n";
        $responseMessage .= implode("\n", $policyList);
        $responseMessage .= "\n\n상세 정보가 필요하신 정책이 있으신가요?";
        
        return [
            'message' => $responseMessage,
            'data' => [
                'policies' => $policies,
                'count' => count($policies)
            ]
        ];
    }
    
    /**
     * 정책 추천 처리
     */
    private function handlePolicyRecommendation($ceoProfile)
    {
        // 매칭 엔진 사용
        require_once __DIR__ . '/../Matching/CEOMatchingEngine.php';
        $matchingEngine = new \CEOMatchingEngine($this->db, $this->deepseekService);
        
        $matchedPolicies = $matchingEngine->getMatchedPolicies($ceoProfile['id'], [
            'min_score' => 70,
            'page' => 1,
            'per_page' => 3,
            'sort_by' => 'score'
        ]);
        
        if (empty($matchedPolicies)) {
            return [
                'message' => "현재 추천할 만한 정책이 없습니다. 프로필이나 관심사를 업데이트하시면 더 많은 정책을 추천받으실 수 있습니다.",
                'data' => []
            ];
        }
        
        $responseMessage = "귀사({$ceoProfile['company_name']})에 맞는 정책 " . count($matchedPolicies) . "개를 추천드립니다:\n\n";
        
        foreach ($matchedPolicies as $i => $policy) {
            $responseMessage .= ($i + 1) . ". {$policy['title']}\n";
            $responseMessage .= "   - 매칭점수: " . round($policy['matching_score']) . "점\n";
            $responseMessage .= "   - 이유: " . implode(', ', array_slice($policy['match_reasons'], 0, 2)) . "\n\n";
        }
        
        $responseMessage .= "자세한 내용을 보시려면 '정책 상세보기' 버튼을 클릭해주세요.";
        
        return [
            'message' => $responseMessage,
            'data' => [
                'policies' => $matchedPolicies,
                'count' => count($matchedPolicies)
            ]
        ];
    }
    
    /**
     * 뉴스 검색 처리
     */
    private function handleNewsSearch($message, $ceoProfile)
    {
        $keywords = $this->extractKeywords($message);
        
        // 관심사와 결합
        if (!empty($ceoProfile['interests'])) {
            foreach ($ceoProfile['interests'] as $category => $items) {
                $keywords = array_merge($keywords, array_slice($items, 0, 2));
            }
        }
        
        // TODO: 실제 뉴스 API 연동
        // 임시 응답
        return [
            'message' => "'{$message}'와 관련된 최신 뉴스를 찾고 있습니다. 잠시만 기다려주세요...\n\n" .
                        "(현재 뉴스 검색 기능은 개발 중입니다. 빠른 시일 내에 제공하겠습니다.)",
            'data' => [
                'keywords' => $keywords
            ]
        ];
    }
    
    /**
     * 분석 요청 처리
     */
    private function handleAnalysisRequest($message, $ceoProfile)
    {
        // DeepSeek AI를 활용한 분석
        $prompt = $this->buildAnalysisPrompt($message, $ceoProfile);
        $aiResponse = $this->deepseekService->chat($prompt);
        
        if ($aiResponse && isset($aiResponse['content'])) {
            return [
                'message' => $aiResponse['content'],
                'data' => []
            ];
        }
        
        return [
            'message' => "분석 중 오류가 발생했습니다. 다시 시도해주세요.",
            'data' => []
        ];
    }
    
    /**
     * 브리핑 요청 처리
     */
    private function handleBriefingRequest($ceoProfile)
    {
        // 최신 브리핑 조회
        $stmt = $this->db->prepare("
            SELECT * FROM ceo_ai_briefings
            WHERE ceo_member_id = ?
            ORDER BY generated_at DESC
            LIMIT 1
        ");
        $stmt->execute([$ceoProfile['id']]);
        $briefing = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$briefing) {
            return [
                'message' => "아직 생성된 브리핑이 없습니다. 매일 아침 7시에 자동으로 생성됩니다.\n\n" .
                            "브리핑 페이지에서 수동으로 생성하실 수도 있습니다.",
                'data' => []
            ];
        }
        
        $content = json_decode($briefing['content'], true);
        $summary = $content['summary'] ?? [];
        
        $responseMessage = "📊 최신 브리핑 요약 ({$briefing['generated_at']}):\n\n";
        $responseMessage .= "🎯 " . ($summary['headline'] ?? '브리핑 준비 중') . "\n\n";
        
        if (!empty($summary['key_points'])) {
            $responseMessage .= "핵심 포인트:\n";
            foreach (array_slice($summary['key_points'], 0, 3) as $i => $point) {
                $responseMessage .= ($i + 1) . ". {$point}\n";
            }
        }
        
        $responseMessage .= "\n전체 브리핑은 '브리핑 페이지'에서 확인하실 수 있습니다.";
        
        return [
            'message' => $responseMessage,
            'data' => [
                'briefing_id' => $briefing['id'],
                'generated_at' => $briefing['generated_at']
            ]
        ];
    }
    
    /**
     * 일반 질문 처리
     */
    private function handleGeneralQuestion($message, $ceoProfile)
    {
        // 대화 이력 포함
        $conversationContext = $this->buildConversationContext();
        
        // DeepSeek AI 호출
        $prompt = $this->buildGeneralPrompt($message, $ceoProfile, $conversationContext);
        $aiResponse = $this->deepseekService->chat($prompt);
        
        if ($aiResponse && isset($aiResponse['content'])) {
            return [
                'message' => $aiResponse['content'],
                'data' => []
            ];
        }
        
        return [
            'message' => "죄송합니다. 응답 생성 중 오류가 발생했습니다. 다시 질문해주시겠어요?",
            'data' => []
        ];
    }
    
    /**
     * 제안 생성
     */
    private function generateSuggestions($intent, $ceoProfile)
    {
        $suggestions = [];
        
        switch ($intent['type']) {
            case 'policy_search':
            case 'policy_recommendation':
                $suggestions = [
                    "우리 회사에 맞는 R&D 정책은?",
                    "마감 임박한 정책 알려줘",
                    "AI 관련 지원사업 추천해줘"
                ];
                break;
                
            case 'news_search':
                $suggestions = [
                    "최근 AI 업계 뉴스는?",
                    "우리 산업 트렌드 알려줘",
                    "경쟁사 동향 검색"
                ];
                break;
                
            case 'briefing_request':
                $suggestions = [
                    "오늘의 브리핑 보여줘",
                    "주간 브리핑 요약해줘",
                    "중요한 업데이트만 알려줘"
                ];
                break;
                
            default:
                $suggestions = [
                    "우리 회사에 맞는 정책 추천해줘",
                    "오늘의 브리핑 보여줘",
                    "AI 도입 로드맵 만들어줘"
                ];
        }
        
        return $suggestions;
    }
    
    /**
     * 메시지 저장
     */
    private function saveMessage($ceoMemberId, $sessionId, $role, $message)
    {
        $stmt = $this->db->prepare("
            INSERT INTO ceo_ai_assistant_log 
            (ceo_member_id, session_id, role, message, created_at)
            VALUES (?, ?, ?, ?, NOW())
        ");
        $stmt->execute([$ceoMemberId, $sessionId, $role, $message]);
    }
    
    /**
     * 키워드 추출
     */
    private function extractKeywords($text)
    {
        // 간단한 키워드 추출 (불용어 제거)
        $stopwords = ['은', '는', '이', '가', '을', '를', '의', '에', '와', '과', '도', '로', '으로', '해', '해줘', '알려줘', '보여줘'];
        
        $words = preg_split('/[\s,]+/', $text);
        $keywords = [];
        
        foreach ($words as $word) {
            $word = trim($word);
            if (strlen($word) > 1 && !in_array($word, $stopwords)) {
                $keywords[] = $word;
            }
        }
        
        return array_unique($keywords);
    }
    
    /**
     * 대화 컨텍스트 구축
     */
    private function buildConversationContext()
    {
        if (empty($this->conversationHistory)) {
            return "";
        }
        
        $context = "이전 대화:\n";
        foreach ($this->conversationHistory as $msg) {
            $role = $msg['role'] === 'user' ? '사용자' : 'AI';
            $context .= "{$role}: {$msg['message']}\n";
        }
        
        return $context;
    }
    
    /**
     * 분석 프롬프트 생성
     */
    private function buildAnalysisPrompt($message, $ceoProfile)
    {
        return "당신은 {$ceoProfile['company_name']}의 CEO를 돕는 AI 비서입니다.\n\n" .
               "회사 정보:\n" .
               "- 산업: {$ceoProfile['industry']}\n" .
               "- 규모: {$ceoProfile['company_size']}\n" .
               "- AI 준비도: {$ceoProfile['ai_readiness_level']}/100\n\n" .
               "CEO의 요청: {$message}\n\n" .
               "위 요청에 대해 전문적이고 구체적인 분석을 제공해주세요.";
    }
    
    /**
     * 일반 프롬프트 생성
     */
    private function buildGeneralPrompt($message, $ceoProfile, $context)
    {
        $prompt = "당신은 {$ceoProfile['company_name']}의 CEO를 돕는 전문 AI 비서입니다.\n\n";
        
        $prompt .= "회사 정보:\n";
        $prompt .= "- 산업: {$ceoProfile['industry']}\n";
        $prompt .= "- 규모: {$ceoProfile['company_size']}\n";
        $prompt .= "- AI 준비도: {$ceoProfile['ai_readiness_level']}/100\n\n";
        
        if (!empty($context)) {
            $prompt .= $context . "\n\n";
        }
        
        $prompt .= "사용자의 질문: {$message}\n\n";
        $prompt .= "다음 지침을 따라 응답하세요:\n";
        $prompt .= "1. 전문적이고 정중한 어조 사용\n";
        $prompt .= "2. 구체적이고 실행 가능한 조언 제공\n";
        $prompt .= "3. CEO의 시간을 고려하여 간결하게 작성 (200자 이내)\n";
        $prompt .= "4. 필요시 추가 질문 유도\n";
        
        return $prompt;
    }
}
