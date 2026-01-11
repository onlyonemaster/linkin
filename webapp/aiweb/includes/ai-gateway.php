<?php
/**
 * AI Gateway 클래스
 * 브라우저와 외부 AI API 사이의 중계 역할
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

class AIGateway {
    private $db;
    private $providers;
    
    public function __construct() {
        $this->db = getDB();
        
        // AI Provider 설정
        $this->providers = [
            'deepseek' => [
                'api_key' => DEEPSEEK_API_KEY,
                'endpoint' => DEEPSEEK_ENDPOINT,
                'model' => DEEPSEEK_MODEL
            ],
            'claude' => [
                'api_key' => CLAUDE_API_KEY,
                'endpoint' => CLAUDE_ENDPOINT,
                'model' => CLAUDE_MODEL
            ],
            'chatgpt' => [
                'api_key' => CHATGPT_API_KEY,
                'endpoint' => CHATGPT_ENDPOINT,
                'model' => CHATGPT_MODEL
            ]
        ];
    }
    
    /**
     * AI 요청 처리 (메인 메서드)
     */
    public function processRequest($userId, $prompt, $context = [], $provider = null) {
        // Provider 선택 (없으면 기본값 사용)
        if (!$provider) {
            $provider = DEFAULT_AI_PROVIDER;
        }
        
        // 사용자 검증
        if (!$this->validateUser($userId)) {
            throw new Exception('유효하지 않은 사용자입니다');
        }
        
        // Rate limiting 체크
        if (!$this->checkRateLimit($userId)) {
            throw new Exception('요청 제한을 초과했습니다. 잠시 후 다시 시도해주세요');
        }
        
        // 맥락 강화
        $enhancedPrompt = $this->enhancePromptWithContext($prompt, $context, $userId);
        
        // AI API 호출
        $startTime = microtime(true);
        
        try {
            $response = $this->callAIProvider($provider, $enhancedPrompt);
            $responseTime = (microtime(true) - $startTime) * 1000;
            
            // 성공 로그 기록
            $this->logAPIUsage(
                $userId,
                $provider,
                $response['usage'] ?? 0,
                $responseTime,
                true,
                null
            );
            
            return $response;
            
        } catch (Exception $e) {
            $responseTime = (microtime(true) - $startTime) * 1000;
            
            // 실패 로그 기록
            $this->logAPIUsage(
                $userId,
                $provider,
                0,
                $responseTime,
                false,
                $e->getMessage()
            );
            
            throw $e;
        }
    }
    
    /**
     * AI Provider 호출
     */
    private function callAIProvider($provider, $prompt) {
        $config = $this->providers[$provider] ?? null;
        
        if (!$config) {
            throw new Exception('지원하지 않는 AI Provider입니다');
        }
        
        if (empty($config['api_key'])) {
            throw new Exception("$provider API 키가 설정되지 않았습니다");
        }
        
        switch ($provider) {
            case 'deepseek':
                return $this->callDeepSeek($config, $prompt);
            case 'claude':
                return $this->callClaude($config, $prompt);
            case 'chatgpt':
                return $this->callChatGPT($config, $prompt);
            default:
                throw new Exception('지원하지 않는 AI Provider입니다');
        }
    }
    
    /**
     * DeepSeek API 호출
     */
    private function callDeepSeek($config, $prompt) {
        $ch = curl_init($config['endpoint']);
        
        $payload = [
            'model' => $config['model'],
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a helpful AI assistant integrated into the Pin & Fit browser. Help users browse, search, and manage information efficiently. Respond in Korean if the user speaks Korean.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.7,
            'max_tokens' => 2000
        ];
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $config['api_key']
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 30
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            writeLog("DeepSeek API curl error: $error", 'error');
            throw new Exception('AI 서비스 연결에 실패했습니다');
        }
        
        if ($httpCode !== 200) {
            writeLog("DeepSeek API error (HTTP $httpCode): $response", 'error');
            throw new Exception('AI 서비스 오류가 발생했습니다');
        }
        
        $data = json_decode($response, true);
        
        if (!isset($data['choices'][0]['message']['content'])) {
            writeLog("DeepSeek API invalid response: $response", 'error');
            throw new Exception('AI 응답 형식이 올바르지 않습니다');
        }
        
        return [
            'content' => $data['choices'][0]['message']['content'],
            'usage' => $data['usage']['total_tokens'] ?? 0,
            'provider' => 'deepseek',
            'model' => $config['model']
        ];
    }
    
    /**
     * Claude API 호출 (예시)
     */
    private function callClaude($config, $prompt) {
        $ch = curl_init($config['endpoint']);
        
        $payload = [
            'model' => $config['model'],
            'max_tokens' => 2000,
            'messages' => [
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ]
        ];
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'x-api-key: ' . $config['api_key'],
                'anthropic-version: 2023-06-01'
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 30
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new Exception('Claude API 오류가 발생했습니다');
        }
        
        $data = json_decode($response, true);
        
        return [
            'content' => $data['content'][0]['text'] ?? '',
            'usage' => $data['usage']['input_tokens'] + $data['usage']['output_tokens'],
            'provider' => 'claude',
            'model' => $config['model']
        ];
    }
    
    /**
     * ChatGPT API 호출 (예시)
     */
    private function callChatGPT($config, $prompt) {
        // DeepSeek와 유사한 OpenAI 호환 API
        $ch = curl_init($config['endpoint']);
        
        $payload = [
            'model' => $config['model'],
            'messages' => [
                [
                    'role' => 'system',
                    'content' => 'You are a helpful AI assistant.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.7,
            'max_tokens' => 2000
        ];
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $config['api_key']
            ],
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_TIMEOUT => 30
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new Exception('ChatGPT API 오류가 발생했습니다');
        }
        
        $data = json_decode($response, true);
        
        return [
            'content' => $data['choices'][0]['message']['content'] ?? '',
            'usage' => $data['usage']['total_tokens'] ?? 0,
            'provider' => 'chatgpt',
            'model' => $config['model']
        ];
    }
    
    /**
     * 맥락 강화
     */
    private function enhancePromptWithContext($prompt, $context, $userId) {
        // 사용자 프로필 로드
        $profile = $this->getUserProfile($userId);
        
        $contextStr = "User Context:\n";
        
        // 관심사
        if (!empty($profile['interests'])) {
            $interests = json_decode($profile['interests'], true);
            if (is_array($interests) && count($interests) > 0) {
                $contextStr .= "- Interests: " . implode(', ', $interests) . "\n";
            }
        }
        
        // 현재 페이지
        if (!empty($context['currentPage'])) {
            $contextStr .= "- Current Page: " . $context['currentPage'] . "\n";
        }
        
        // 최근 기록
        if (!empty($context['recentHistory']) && is_array($context['recentHistory'])) {
            $contextStr .= "- Recent Activity: " . implode(', ', array_slice($context['recentHistory'], 0, 5)) . "\n";
        }
        
        // 업무 맥락
        if (!empty($profile['work_context'])) {
            $workContext = json_decode($profile['work_context'], true);
            if (!empty($workContext['current_project'])) {
                $contextStr .= "- Current Project: " . $workContext['current_project'] . "\n";
            }
        }
        
        return $contextStr . "\nUser Request: " . $prompt;
    }
    
    /**
     * 사용자 프로필 가져오기
     */
    private function getUserProfile($userId) {
        $stmt = $this->db->prepare("
            SELECT interests, work_context, behavior_data, fit_preferences, pin_preferences 
            FROM user_profiles 
            WHERE user_id = ?
        ");
        
        $stmt->execute([$userId]);
        $profile = $stmt->fetch();
        
        return $profile ?: [
            'interests' => '[]',
            'work_context' => '{}',
            'behavior_data' => '{}',
            'fit_preferences' => '{}',
            'pin_preferences' => '{}'
        ];
    }
    
    /**
     * 사용자 검증
     */
    private function validateUser($userId) {
        $stmt = $this->db->prepare("SELECT id FROM users WHERE id = ? AND status = 'active'");
        $stmt->execute([$userId]);
        return $stmt->fetch() !== false;
    }
    
    /**
     * Rate Limiting 체크
     */
    private function checkRateLimit($userId) {
        // 1분당 AI_RATE_LIMIT_PER_MINUTE회 제한
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM ai_api_logs 
            WHERE user_id = ? 
            AND created_at > DATE_SUB(NOW(), INTERVAL 1 MINUTE)
        ");
        
        $stmt->execute([$userId]);
        $result = $stmt->fetch();
        
        return $result['count'] < AI_RATE_LIMIT_PER_MINUTE;
    }
    
    /**
     * API 사용 로그 기록
     */
    private function logAPIUsage($userId, $provider, $tokensUsed, $responseTime, $success = true, $errorMessage = null) {
        $cost = $this->calculateCost($provider, $tokensUsed);
        
        $stmt = $this->db->prepare("
            INSERT INTO ai_api_logs 
            (user_id, api_provider, request_type, tokens_used, response_time_ms, cost, success, error_message) 
            VALUES (?, ?, 'chat', ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $userId,
            $provider,
            $tokensUsed,
            round($responseTime),
            $cost,
            $success ? 1 : 0,
            $errorMessage
        ]);
    }
    
    /**
     * 비용 계산 (예시)
     */
    private function calculateCost($provider, $tokens) {
        // 실제 비용은 각 Provider의 가격 정책에 따라 다름
        $costPerToken = [
            'deepseek' => 0.000001, // 예시
            'claude' => 0.000003,
            'chatgpt' => 0.000002
        ];
        
        $rate = $costPerToken[$provider] ?? 0.000001;
        return $tokens * $rate;
    }
    
    /**
     * AI 요청 유형별 처리
     */
    public function chat($userId, $message, $context = []) {
        return $this->processRequest($userId, $message, $context);
    }
    
    public function analyze($userId, $content, $analysisType = 'general') {
        $prompt = "Please analyze the following content ($analysisType):\n\n$content";
        return $this->processRequest($userId, $prompt);
    }
    
    public function suggest($userId, $currentContext) {
        $prompt = "Based on the current context, please provide relevant suggestions:\n\n" . 
                  json_encode($currentContext, JSON_PRETTY_PRINT);
        return $this->processRequest($userId, $prompt);
    }
}
