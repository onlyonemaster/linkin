<?php
namespace App\Services\AI;

/**
 * K-AIBA Platform - DeepSeek API Service
 * DeepSeek API 통신 핵심 서비스
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */
class DeepSeekService {
    /**
     * API 설정
     */
    private string $apiKey;
    private string $apiUrl;
    private int $timeout;
    private int $retryAttempts;
    private int $retryDelay;
    
    /**
     * 모델 설정
     */
    private array $models;
    
    /**
     * 비용 추적
     */
    private bool $costTrackingEnabled;
    
    /**
     * 생성자
     */
    public function __construct() {
        // 무한 루프 방지: $_ENV에서 직접 읽기
        $this->apiKey = $_ENV['DEEPSEEK_API_KEY'] ?? '';
        $this->apiUrl = $_ENV['DEEPSEEK_API_URL'] ?? 'https://api.deepseek.com/v1/chat/completions';
        $this->timeout = 30;
        $this->retryAttempts = 3;
        $this->retryDelay = 1000;
        
        $this->models = [
            'chat' => [
                'name' => 'deepseek-chat',
                'max_tokens' => 4096,
                'temperature' => 0.7,
                'top_p' => 0.95,
            ],
        ];
        $this->costTrackingEnabled = true;
        
        if (empty($this->apiKey)) {
            throw new \Exception('DeepSeek API key is not configured');
        }
    }
    
    /**
     * 채팅 완성 (Chat Completion)
     * 
     * @param array $messages 메시지 배열
     * @param array $options 추가 옵션
     * @return array 응답 데이터
     */
    public function chat(array $messages, array $options = []): array {
        $model = $options['model'] ?? $this->models['chat']['name'] ?? 'deepseek-chat';
        
        $payload = [
            'model' => $model,
            'messages' => $messages,
            'max_tokens' => $options['max_tokens'] ?? $this->models['chat']['max_tokens'] ?? 4000,
            'temperature' => $options['temperature'] ?? $this->models['chat']['temperature'] ?? 0.7,
            'top_p' => $options['top_p'] ?? $this->models['chat']['top_p'] ?? 0.95,
            'frequency_penalty' => $options['frequency_penalty'] ?? 0.0,
            'presence_penalty' => $options['presence_penalty'] ?? 0.0,
        ];
        
        // 스트리밍 옵션
        if (isset($options['stream'])) {
            $payload['stream'] = $options['stream'];
        }
        
        $startTime = microtime(true);
        $response = $this->request('/chat/completions', $payload);
        $processingTime = (microtime(true) - $startTime) * 1000; // ms
        
        // 비용 추적
        if ($this->costTrackingEnabled && isset($response['usage'])) {
            $this->trackCost($response['usage'], $model, $processingTime);
        }
        
        return [
            'success' => true,
            'model' => $model,
            'content' => $response['choices'][0]['message']['content'] ?? '',
            'finish_reason' => $response['choices'][0]['finish_reason'] ?? '',
            'usage' => $response['usage'] ?? [],
            'processing_time_ms' => round($processingTime, 2),
        ];
    }
    
    /**
     * 추론 (Reasoning) - DeepSeek Reasoner 모델 사용
     * 
     * @param string $prompt 프롬프트
     * @param array $options 추가 옵션
     * @return array 응답 데이터
     */
    public function reason(string $prompt, array $options = []): array {
        $model = $options['model'] ?? $this->models['reasoner']['name'] ?? 'deepseek-reasoner';
        
        $messages = [
            ['role' => 'user', 'content' => $prompt]
        ];
        
        $payload = [
            'model' => $model,
            'messages' => $messages,
            'max_tokens' => $options['max_tokens'] ?? $this->models['reasoner']['max_tokens'] ?? 8000,
            'temperature' => $options['temperature'] ?? $this->models['reasoner']['temperature'] ?? 0.5,
        ];
        
        $startTime = microtime(true);
        $response = $this->request('/chat/completions', $payload);
        $processingTime = (microtime(true) - $startTime) * 1000;
        
        // 추론 과정 추출
        $reasoning = null;
        if (isset($response['choices'][0]['message']['reasoning_content'])) {
            $reasoning = $response['choices'][0]['message']['reasoning_content'];
        }
        
        // 비용 추적
        if ($this->costTrackingEnabled && isset($response['usage'])) {
            $this->trackCost($response['usage'], $model, $processingTime);
        }
        
        return [
            'success' => true,
            'model' => $model,
            'content' => $response['choices'][0]['message']['content'] ?? '',
            'reasoning' => $reasoning,
            'finish_reason' => $response['choices'][0]['finish_reason'] ?? '',
            'usage' => $response['usage'] ?? [],
            'processing_time_ms' => round($processingTime, 2),
        ];
    }
    
    /**
     * API 요청 (재시도 로직 포함)
     * 
     * @param string $endpoint API 엔드포인트
     * @param array $payload 요청 데이터
     * @return array 응답 데이터
     */
    private function request(string $endpoint, array $payload): array {
        $url = rtrim($this->apiUrl, '/') . $endpoint;
        
        $attempts = 0;
        $lastError = null;
        
        while ($attempts < $this->retryAttempts) {
            try {
                $ch = curl_init($url);
                
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => json_encode($payload),
                    CURLOPT_TIMEOUT => $this->timeout,
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/json',
                        'Authorization: Bearer ' . $this->apiKey,
                    ],
                ]);
                
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $curlError = curl_error($ch);
                
                curl_close($ch);
                
                if ($curlError) {
                    throw new \Exception("CURL Error: {$curlError}");
                }
                
                if ($httpCode !== 200) {
                    $errorData = json_decode($response, true);
                    $errorMessage = $errorData['error']['message'] ?? 'Unknown error';
                    throw new \Exception("API Error (HTTP {$httpCode}): {$errorMessage}");
                }
                
                $data = json_decode($response, true);
                
                if (json_last_error() !== JSON_ERROR_NONE) {
                    throw new \Exception('Invalid JSON response: ' . json_last_error_msg());
                }
                
                // 로깅
                $this->logRequest($endpoint, $payload, $data, 'success');
                
                return $data;
                
            } catch (\Exception $e) {
                $lastError = $e->getMessage();
                $attempts++;
                
                // 로깅
                $this->logRequest($endpoint, $payload, null, 'error', $lastError);
                
                // 재시도 전 대기
                if ($attempts < $this->retryAttempts) {
                    usleep($this->retryDelay * 1000); // ms -> microseconds
                }
            }
        }
        
        throw new \Exception("API request failed after {$this->retryAttempts} attempts. Last error: {$lastError}");
    }
    
    /**
     * 비용 추적
     * 
     * @param array $usage 사용량 정보
     * @param string $model 모델명
     * @param float $processingTime 처리 시간 (ms)
     */
    private function trackCost(array $usage, string $model, float $processingTime): void {
        try {
            // DeepSeek 가격 (2026년 기준 예상)
            // deepseek-chat: $0.14 / 1M input tokens, $0.28 / 1M output tokens
            // deepseek-reasoner: $0.55 / 1M input tokens, $2.19 / 1M output tokens
            
            $pricing = [
                'deepseek-chat' => ['input' => 0.14, 'output' => 0.28],
                'deepseek-reasoner' => ['input' => 0.55, 'output' => 2.19],
            ];
            
            $modelPricing = $pricing[$model] ?? $pricing['deepseek-chat'];
            
            $inputTokens = $usage['prompt_tokens'] ?? 0;
            $outputTokens = $usage['completion_tokens'] ?? 0;
            $totalTokens = $usage['total_tokens'] ?? ($inputTokens + $outputTokens);
            
            $costUsd = (
                ($inputTokens / 1000000 * $modelPricing['input']) +
                ($outputTokens / 1000000 * $modelPricing['output'])
            );
            
            // ai_usage_logs 테이블에 저장
            $db = new \App\Services\Core\Database();
            $db->table('ai_usage_logs')->insert([
                'user_id' => $_SESSION['user_id'] ?? null,
                'ai_feature' => 'api_call',
                'model_used' => $model,
                'tokens_prompt' => $inputTokens,
                'tokens_completion' => $outputTokens,
                'tokens_total' => $totalTokens,
                'cost_usd' => $costUsd,
                'processing_time_ms' => round($processingTime),
                'status' => 'success',
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? null,
            ]);
            
            // 일일 비용 집계 업데이트
            $this->updateDailyCostTracking($totalTokens, $costUsd);
            
            // 비용 알림 체크
            $this->checkCostAlerts($costUsd);
            
        } catch (\Exception $e) {
            error_log("Cost tracking failed: " . $e->getMessage());
        }
    }
    
    /**
     * 일일 비용 집계 업데이트
     */
    private function updateDailyCostTracking(int $tokens, float $cost): void {
        $db = new \App\Services\Core\Database();
        $today = date('Y-m-d');
        
        $existing = $db->table('ai_cost_tracking')
            ->where('tracking_period', $today)
            ->where('user_id', null) // 전체 집계
            ->where('ai_feature', null) // 전체 집계
            ->first();
        
        if ($existing) {
            $db->table('ai_cost_tracking')
                ->where('id', $existing['id'])
                ->update([
                    'total_requests' => $existing['total_requests'] + 1,
                    'successful_requests' => $existing['successful_requests'] + 1,
                    'total_tokens' => $existing['total_tokens'] + $tokens,
                    'total_cost_usd' => $existing['total_cost_usd'] + $cost,
                ]);
        } else {
            $db->table('ai_cost_tracking')->insert([
                'user_id' => null,
                'tracking_period' => $today,
                'ai_feature' => null,
                'total_requests' => 1,
                'successful_requests' => 1,
                'failed_requests' => 0,
                'total_tokens' => $tokens,
                'total_cost_usd' => $cost,
            ]);
        }
    }
    
    /**
     * 비용 알림 체크
     */
    private function checkCostAlerts(float $currentCost): void {
        $db = new \App\Services\Core\Database();
        $today = date('Y-m-d');
        
        $dailyTotal = $db->table('ai_cost_tracking')
            ->where('tracking_period', $today)
            ->where('user_id', null)
            ->value('total_cost_usd') ?? 0;
        
        $alerts = config('ai.cost.alerts', []);
        $alertEmails = config('ai.cost.alert_emails', []);
        
        foreach ($alerts as $level => $threshold) {
            if ($dailyTotal >= $threshold) {
                // 알림 전송 (이메일/SMS 등)
                $this->sendCostAlert($level, $dailyTotal, $threshold, $alertEmails);
                break;
            }
        }
    }
    
    /**
     * 비용 알림 전송
     */
    private function sendCostAlert(string $level, float $amount, float $threshold, array $emails): void {
        // TODO: 이메일 전송 구현
        error_log("AI Cost Alert [{$level}]: Daily cost ${amount} exceeded threshold ${threshold}");
        
        // notifications 테이블에 기록
        $db = new \App\Services\Core\Database();
        
        // 관리자에게 알림
        $admins = $db->table('users')
            ->where('role', 'super_admin')
            ->orWhere('role', 'admin')
            ->get();
        
        foreach ($admins as $admin) {
            $db->table('notifications')->insert([
                'user_id' => $admin['id'],
                'notification_type' => 'ai_cost_alert',
                'title' => "AI 비용 알림: {$level}",
                'message' => "오늘의 AI 사용 비용이 ${amount} USD로 임계값 ${threshold} USD를 초과했습니다.",
                'priority' => $level === 'high' ? 'high' : 'medium',
            ]);
        }
    }
    
    /**
     * 요청 로깅
     */
    private function logRequest(string $endpoint, array $payload, ?array $response, string $status, ?string $error = null): void {
        if (!config('ai.logging.enabled', true)) {
            return;
        }
        
        try {
            $logData = [
                'endpoint' => $endpoint,
                'model' => $payload['model'] ?? 'unknown',
                'status' => $status,
                'timestamp' => date('Y-m-d H:i:s'),
            ];
            
            if (config('ai.logging.log_requests', true)) {
                $logData['request'] = json_encode($payload, JSON_UNESCAPED_UNICODE);
            }
            
            if (config('ai.logging.log_responses', true) && $response) {
                $logData['response'] = json_encode($response, JSON_UNESCAPED_UNICODE);
            }
            
            if ($error) {
                $logData['error'] = $error;
            }
            
            $logFile = config('app.paths.logs') . '/ai-' . date('Y-m-d') . '.log';
            $logLine = json_encode($logData, JSON_UNESCAPED_UNICODE) . "\n";
            
            file_put_contents($logFile, $logLine, FILE_APPEND);
            
        } catch (\Exception $e) {
            error_log("Failed to log AI request: " . $e->getMessage());
        }
    }
    
    /**
     * 프롬프트 템플릿 로드
     * 
     * @param string $templateKey 템플릿 키
     * @param array $variables 변수 매핑
     * @return string 완성된 프롬프트
     */
    public function loadPromptTemplate(string $templateKey, array $variables = []): string {
        $db = new \App\Services\Core\Database();
        
        $template = $db->table('ai_prompt_templates')
            ->where('template_key', $templateKey)
            ->where('status', 'active')
            ->first();
        
        if (!$template) {
            throw new \Exception("Prompt template not found: {$templateKey}");
        }
        
        $prompt = $template['prompt_template'];
        
        // 변수 치환
        foreach ($variables as $key => $value) {
            $prompt = str_replace('{{' . $key . '}}', $value, $prompt);
        }
        
        // 사용 횟수 증가
        $db->table('ai_prompt_templates')
            ->where('id', $template['id'])
            ->update([
                'usage_count' => $template['usage_count'] + 1
            ]);
        
        return $prompt;
    }
    
    /**
     * 헬스 체크
     * 
     * @return bool API 연결 상태
     */
    public function healthCheck(): bool {
        try {
            $response = $this->chat([
                ['role' => 'user', 'content' => 'ping']
            ], ['max_tokens' => 10]);
            
            return $response['success'];
        } catch (\Exception $e) {
            return false;
        }
    }
}
