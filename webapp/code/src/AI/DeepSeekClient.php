<?php
/**
 * OnlyCode - DeepSeek API Client
 * Phase 3: 실제 AI 코드 생성 구현
 */

namespace OnlyCode\AI;

use OnlyCode\Core\Application;

class DeepSeekClient
{
    private $apiKey;
    private $apiUrl = 'https://api.deepseek.com/v1/chat/completions';
    private $model = 'deepseek-chat';
    private $maxRetries = 3;
    private $retryDelay = 1; // seconds
    
    public function __construct()
    {
        $this->apiKey = getenv('DEEPSEEK_API_KEY') ?: Application::getInstance()->config('api.deepseek_key');
        
        if (empty($this->apiKey)) {
            throw new \RuntimeException('DEEPSEEK_API_KEY not configured');
        }
    }
    
    /**
     * 기본 completion (기존 호환성)
     */
    public function complete(string $prompt, array $options = []): string
    {
        $messages = [
            ['role' => 'user', 'content' => $prompt]
        ];
        
        $response = $this->chat($messages, $options);
        return $response['content'] ?? '';
    }
    
    /**
     * 대화형 채팅 (시스템 프롬프트 지원)
     */
    public function chat(array $messages, array $options = []): array
    {
        $data = [
            'model' => $options['model'] ?? $this->model,
            'messages' => $messages,
            'temperature' => $options['temperature'] ?? 0.7,
            'max_tokens' => $options['max_tokens'] ?? 4000,
            'top_p' => $options['top_p'] ?? 0.95,
            'frequency_penalty' => $options['frequency_penalty'] ?? 0.0,
            'presence_penalty' => $options['presence_penalty'] ?? 0.0,
        ];
        
        // Stream 옵션 (추후 구현)
        if (isset($options['stream'])) {
            $data['stream'] = $options['stream'];
        }
        
        $response = $this->sendRequest($data);
        
        return [
            'content' => $response['choices'][0]['message']['content'] ?? '',
            'finish_reason' => $response['choices'][0]['finish_reason'] ?? '',
            'usage' => $response['usage'] ?? [],
            'id' => $response['id'] ?? '',
            'model' => $response['model'] ?? '',
        ];
    }
    
    /**
     * 코드 생성 전용 메서드
     */
    public function generateCode(string $requirements, array $context = []): array
    {
        $systemPrompt = $this->buildCodeGenerationSystemPrompt();
        $userPrompt = $this->buildCodeGenerationUserPrompt($requirements, $context);
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt]
        ];
        
        $options = [
            'temperature' => 0.3, // 더 정확한 코드 생성
            'max_tokens' => 8000, // 긴 코드 허용
        ];
        
        $response = $this->chat($messages, $options);
        
        // 코드 추출 및 파싱
        return $this->parseCodeResponse($response['content']);
    }
    
    /**
     * 작업 분해 (Planner용)
     */
    public function decomposeTasks(string $requirements, array $context = []): array
    {
        $systemPrompt = "You are a software architect. Break down requirements into concrete, actionable tasks.";
        $userPrompt = "Requirements:\n{$requirements}\n\nDecompose into tasks with: title, description, dependencies, estimated_time.\nRespond in JSON format.";
        
        if (!empty($context['similar_tasks'])) {
            $userPrompt .= "\n\nSimilar past tasks for reference:\n" . json_encode($context['similar_tasks'], JSON_PRETTY_PRINT);
        }
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt]
        ];
        
        $response = $this->chat($messages, ['temperature' => 0.5]);
        
        return $this->parseJsonResponse($response['content']);
    }
    
    /**
     * 코드 검증 (Verifier용)
     */
    public function verifyCode(array $code, string $requirements): array
    {
        $systemPrompt = "You are a senior code reviewer. Check for: syntax errors, security issues, best practices, requirement compliance.";
        
        $codeStr = "";
        foreach ($code as $file) {
            $codeStr .= "\n\n=== {$file['name']} ===\n{$file['content']}";
        }
        
        $userPrompt = "Requirements:\n{$requirements}\n\nCode to verify:{$codeStr}\n\nProvide: {\"passed\": bool, \"issues\": [], \"suggestions\": []}";
        
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', 'content' => $userPrompt]
        ];
        
        $response = $this->chat($messages, ['temperature' => 0.2]);
        
        return $this->parseJsonResponse($response['content']);
    }
    
    /**
     * HTTP 요청 전송 (재시도 로직 포함)
     */
    private function sendRequest(array $data, int $attempt = 1): array
    {
        try {
            $ch = curl_init($this->apiUrl);
            curl_setopt_array($ch, [
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST => true,
                CURLOPT_HTTPHEADER => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $this->apiKey,
                ],
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_TIMEOUT => 60,
                CURLOPT_CONNECTTIMEOUT => 10,
            ]);
            
            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            $error = curl_error($ch);
            curl_close($ch);
            
            if ($error) {
                throw new \RuntimeException("cURL error: $error");
            }
            
            if ($httpCode !== 200) {
                $errorData = json_decode($response, true);
                $errorMsg = $errorData['error']['message'] ?? $response;
                
                // Rate limit 에러면 재시도
                if ($httpCode === 429 && $attempt < $this->maxRetries) {
                    $this->log('warning', "Rate limited, retrying (attempt $attempt/{$this->maxRetries})");
                    sleep($this->retryDelay * $attempt); // exponential backoff
                    return $this->sendRequest($data, $attempt + 1);
                }
                
                throw new \RuntimeException("DeepSeek API error ($httpCode): $errorMsg");
            }
            
            $result = json_decode($response, true);
            
            if (json_last_error() !== JSON_ERROR_NONE) {
                throw new \RuntimeException('Invalid JSON response from DeepSeek API');
            }
            
            // 사용량 로깅
            $this->logUsage($result['usage'] ?? []);
            
            return $result;
            
        } catch (\Exception $e) {
            if ($attempt < $this->maxRetries) {
                $this->log('error', "Request failed (attempt $attempt): " . $e->getMessage());
                sleep($this->retryDelay * $attempt);
                return $this->sendRequest($data, $attempt + 1);
            }
            
            throw $e;
        }
    }
    
    /**
     * 코드 생성 시스템 프롬프트
     */
    private function buildCodeGenerationSystemPrompt(): string
    {
        return <<<PROMPT
You are an expert software developer specialized in generating clean, production-ready code.

Guidelines:
1. Write clean, well-documented code
2. Follow best practices and design patterns
3. Include error handling
4. Add helpful comments
5. Use modern syntax and features
6. Ensure security (SQL injection, XSS, CSRF prevention)
7. Make code modular and maintainable

Output format:
Provide code in JSON format:
{
  "files": [
    {"name": "filename.ext", "content": "code here", "description": "brief description"},
    ...
  ],
  "instructions": "setup/deployment instructions"
}
PROMPT;
    }
    
    /**
     * 코드 생성 사용자 프롬프트
     */
    private function buildCodeGenerationUserPrompt(string $requirements, array $context): string
    {
        $prompt = "Requirements:\n$requirements\n\n";
        
        if (!empty($context['language'])) {
            $prompt .= "Programming Language: {$context['language']}\n";
        }
        
        if (!empty($context['framework'])) {
            $prompt .= "Framework: {$context['framework']}\n";
        }
        
        if (!empty($context['similar_code'])) {
            $prompt .= "\nReference (similar past code):\n{$context['similar_code']}\n";
        }
        
        $prompt .= "\nGenerate complete, working code according to the requirements.";
        
        return $prompt;
    }
    
    /**
     * 코드 응답 파싱
     */
    private function parseCodeResponse(string $response): array
    {
        // JSON 추출 시도
        if (preg_match('/```json\s*(.+?)```/s', $response, $matches)) {
            $json = trim($matches[1]);
        } elseif (preg_match('/{.+}/s', $response, $matches)) {
            $json = trim($matches[0]);
        } else {
            // JSON이 없으면 전체를 하나의 파일로
            return [
                'files' => [
                    ['name' => 'code.txt', 'content' => $response, 'description' => 'Generated code']
                ],
                'instructions' => ''
            ];
        }
        
        $data = json_decode($json, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return [
                'files' => [
                    ['name' => 'response.txt', 'content' => $response, 'description' => 'Raw response']
                ],
                'instructions' => 'Failed to parse JSON'
            ];
        }
        
        return $data;
    }
    
    /**
     * JSON 응답 파싱
     */
    private function parseJsonResponse(string $response): array
    {
        // JSON 추출
        if (preg_match('/```json\s*(.+?)```/s', $response, $matches)) {
            $json = trim($matches[1]);
        } elseif (preg_match('/{.+}/s', $response, $matches)) {
            $json = trim($matches[0]);
        } else {
            $json = $response;
        }
        
        $data = json_decode($json, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            return ['error' => 'Failed to parse JSON', 'raw' => $response];
        }
        
        return $data;
    }
    
    /**
     * 사용량 로깅
     */
    private function logUsage(array $usage): void
    {
        if (empty($usage)) return;
        
        $logFile = __DIR__ . '/../../storage/logs/deepseek_usage.log';
        $timestamp = date('Y-m-d H:i:s');
        $logLine = sprintf(
            "[%s] Tokens: %d prompt + %d completion = %d total\n",
            $timestamp,
            $usage['prompt_tokens'] ?? 0,
            $usage['completion_tokens'] ?? 0,
            $usage['total_tokens'] ?? 0
        );
        
        @file_put_contents($logFile, $logLine, FILE_APPEND);
    }
    
    /**
     * 일반 로깅
     */
    private function log(string $level, string $message): void
    {
        $logFile = __DIR__ . '/../../storage/logs/deepseek.log';
        $timestamp = date('Y-m-d H:i:s');
        $logLine = "[$timestamp] [$level] $message\n";
        @file_put_contents($logFile, $logLine, FILE_APPEND);
    }
}
