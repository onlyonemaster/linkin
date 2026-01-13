<?php
namespace App\Services\AI;

use App\Services\Core\Database;

/**
 * K-AIBA Platform - AI Service
 * DeepSeek API 통합 서비스
 */
class AIService {
    private $config;
    private $db;
    private $apiKey;
    private $apiUrl;
    
    public function __construct() {
        $this->config = require __DIR__ . '/../../../config/ai.php';
        $this->db = new Database();
        $this->apiKey = $_ENV['DEEPSEEK_API_KEY'] ?? '';
        $this->apiUrl = $_ENV['DEEPSEEK_API_URL'] ?? 'https://api.deepseek.com/v1';
    }
    
    /**
     * AI 챗봇 응답 생성
     */
    public function chat(string $message, int $userId = null, array $context = []): array {
        $systemPrompt = $this->config['prompts']['chatbot'];
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];
        
        // 컨텍스트 추가 (대화 이력)
        foreach ($context as $ctx) {
            $messages[] = ['role' => $ctx['role'], 'content' => $ctx['content']];
        }
        
        // 사용자 메시지
        $messages[] = ['role' => 'user', 'content' => $message];
        
        return $this->sendRequest($messages, 'chatbot', $userId);
    }
    
    /**
     * 정책사업 분석
     */
    public function analyzePolicyProject(array $projectData, array $applicantData): array {
        $systemPrompt = $this->config['prompts']['analysis'];
        
        $userPrompt = "다음 정책사업과 신청자 정보를 분석하여 적합성을 평가해주세요:\n\n";
        $userPrompt .= "## 정책사업 정보\n";
        $userPrompt .= "- 제목: {$projectData['title']}\n";
        $userPrompt .= "- 설명: {$projectData['description']}\n";
        $userPrompt .= "- 지원대상: {$projectData['target_audience']}\n";
        $userPrompt .= "- 지원내용: {$projectData['support_details']}\n\n";
        
        $userPrompt .= "## 신청자 정보\n";
        $userPrompt .= "- 회사명: {$applicantData['company_name']}\n";
        $userPrompt .= "- 사업자번호: {$applicantData['business_number']}\n";
        $userPrompt .= "- 신청내용: {$applicantData['application_content']}\n\n";
        
        $userPrompt .= "다음 항목을 분석해주세요:\n";
        $userPrompt .= "1. 적합성 점수 (0-100점)\n";
        $userPrompt .= "2. 강점 분석\n";
        $userPrompt .= "3. 개선 필요 사항\n";
        $userPrompt .= "4. 추천 사항\n";
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt],
        ];
        
        return $this->sendRequest($messages, 'policy_analysis', $applicantData['user_id'] ?? null);
    }
    
    /**
     * 비즈니스 매칭 분석
     */
    public function matchBusiness(array $projectData, array $proposerData): array {
        $systemPrompt = $this->config['prompts']['matching'];
        
        $userPrompt = "다음 비즈니스 프로젝트와 제안자 정보를 분석하여 매칭 점수를 계산해주세요:\n\n";
        $userPrompt .= "## 프로젝트 정보\n";
        $userPrompt .= "- 제목: {$projectData['title']}\n";
        $userPrompt .= "- 설명: {$projectData['description']}\n";
        $userPrompt .= "- 요구기술: {$projectData['required_skills']}\n";
        $userPrompt .= "- 예산: {$projectData['budget']}원\n";
        $userPrompt .= "- 기간: {$projectData['duration']}일\n\n";
        
        $userPrompt .= "## 제안자 정보\n";
        $userPrompt .= "- 제안메시지: {$proposerData['proposal_message']}\n";
        $userPrompt .= "- 제안금액: {$proposerData['proposed_amount']}원\n";
        $userPrompt .= "- 제안기간: {$proposerData['proposed_duration']}일\n\n";
        
        $userPrompt .= "다음 항목을 분석해주세요:\n";
        $userPrompt .= "1. 매칭 점수 (0-100점)\n";
        $userPrompt .= "2. 역량 분석\n";
        $userPrompt .= "3. 예산/기간 적합성\n";
        $userPrompt .= "4. 추천 이유\n";
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt],
        ];
        
        return $this->sendRequest($messages, 'business_matching', $proposerData['user_id'] ?? null);
    }
    
    /**
     * 회원가입 어시스턴트
     */
    public function signupAssistant(string $question, array $userData = []): array {
        $systemPrompt = "당신은 회원가입을 돕는 AI 어시스턴트입니다. 사용자의 질문에 친절하게 답변하고 회원가입 과정을 안내합니다.";
        
        $userPrompt = "사용자 질문: {$question}\n\n";
        if (!empty($userData)) {
            $userPrompt .= "현재 입력된 정보:\n";
            foreach ($userData as $key => $value) {
                $userPrompt .= "- {$key}: {$value}\n";
            }
        }
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt],
        ];
        
        return $this->sendRequest($messages, 'signup_assistant');
    }
    
    /**
     * DeepSeek API 요청 전송
     */
    private function sendRequest(array $messages, string $feature, int $userId = null): array {
        $startTime = microtime(true);
        
        try {
            $payload = [
                'model' => $this->config['models']['chat']['name'],
                'messages' => $messages,
                'max_tokens' => $this->config['models']['chat']['max_tokens'],
                'temperature' => $this->config['models']['chat']['temperature'],
                'top_p' => $this->config['models']['chat']['top_p'],
            ];
            
            $ch = curl_init($this->apiUrl . '/chat/completions');
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => json_encode($payload),
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $this->apiKey,
                ],
                CURLOPT_TIMEOUT => $this->config['api']['timeout'],
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1, // HTTP/2 에러 방지
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                throw new \Exception("CURL Error: {$error}");
            }
            
            if ($httpCode !== 200) {
                throw new \Exception("API Error: HTTP {$httpCode} - {$response}");
            }
            
            $data = json_decode($response, true);
            
            if (!isset($data['choices'][0]['message']['content'])) {
                throw new \Exception("Invalid API response format");
            }
            
            $content = $data['choices'][0]['message']['content'];
            $inputTokens = $data['usage']['prompt_tokens'] ?? 0;
            $outputTokens = $data['usage']['completion_tokens'] ?? 0;
            $totalTokens = $data['usage']['total_tokens'] ?? 0;
            
            // 비용 계산
            $cost = $this->calculateCost($inputTokens, $outputTokens);
            
            // 로깅
            $this->logUsage($feature, $userId, $messages, $content, $inputTokens, $outputTokens, $cost, 'success');
            
            return [
                'success' => true,
                'content' => $content,
                'tokens' => [
                    'input' => $inputTokens,
                    'output' => $outputTokens,
                    'total' => $totalTokens,
                ],
                'cost' => $cost,
                'duration' => round((microtime(true) - $startTime) * 1000, 2), // ms
            ];
            
        } catch (\Exception $e) {
            // 에러 로깅
            $this->logUsage($feature, $userId, $messages, null, 0, 0, 0, 'error', $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'duration' => round((microtime(true) - $startTime) * 1000, 2),
            ];
        }
    }
    
    /**
     * 비용 계산
     */
    private function calculateCost(int $inputTokens, int $outputTokens): float {
        $prices = $this->config['cost']['prices']['deepseek-chat'];
        
        $inputCost = ($inputTokens / 1000) * $prices['input'];
        $outputCost = ($outputTokens / 1000) * $prices['output'];
        
        return round($inputCost + $outputCost, 6);
    }
    
    /**
     * 사용 로그 저장
     */
    private function logUsage(
        string $feature,
        ?int $userId,
        array $request,
        ?string $response,
        int $inputTokens,
        int $outputTokens,
        float $cost,
        string $status,
        ?string $errorMessage = null
    ): void {
        try {
            // user_id가 0이면 NULL로 변경 (foreign key 에러 방지)
            if ($userId === 0) {
                $userId = null;
            }
            
            // 기존 테이블 구조에 맞게 수정
            $this->db->table('ai_usage_logs')->insert([
                'user_id' => $userId,
                'ai_feature' => $feature,
                'model_used' => $this->config['models']['chat']['name'],
                'prompt_text' => json_encode($request), // request_data → prompt_text
                'response_text' => $response ? substr($response, 0, 1000) : null, // response_data → response_text
                'tokens_prompt' => $inputTokens, // input_tokens → tokens_prompt
                'tokens_completion' => $outputTokens, // output_tokens → tokens_completion
                'tokens_total' => $inputTokens + $outputTokens, // total_tokens → tokens_total
                'cost_usd' => $cost,
                'status' => $status,
                'error_message' => $errorMessage,
                'created_at' => date('Y-m-d H:i:s'),
            ]);
        } catch (\Exception $e) {
            // 로깅 실패는 무시 (원본 요청에 영향 없음)
            error_log("Failed to log AI usage: " . $e->getMessage());
        }
    }
    
    /**
     * 프롬프트 목록 조회
     */
    public function getPrompts(): array {
        return $this->config['prompts'];
    }
    
    /**
     * 프롬프트 조회
     */
    public function getPrompt(string $type): string {
        return $this->config['prompts'][$type] ?? $this->config['prompts']['default'];
    }
}
