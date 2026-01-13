<?php
/**
 * OnlyCode - Code Agent (Phase 3 Complete)
 * 실제 코드 생성 Agent
 * 
 * @version 1.0
 * @date 2026-01-14
 */

namespace OnlyCode\Agents;

use OnlyCode\AI\DeepSeekClient;

class CodeAgent
{
    private $ai;
    private $supportedLanguages = [
        'php', 'python', 'javascript', 'typescript', 'java', 
        'html', 'css', 'sql', 'shell', 'c', 'cpp', 'go', 'rust'
    ];
    
    public function __construct()
    {
        $this->ai = new DeepSeekClient();
    }
    
    /**
     * 작업 계획을 실행하여 코드 생성
     * 
     * @param array $plan Planner가 생성한 실행 계획
     * @return array 생성 결과 {success, files, instructions, logs}
     */
    public function execute(array $plan): array
    {
        $this->log('info', "Code Agent 실행 시작");
        $this->log('info', "Plan: " . json_encode($plan, JSON_UNESCAPED_UNICODE));
        
        $files = [];
        $logs = [];
        
        try {
            // 1. 요구사항 분석
            $requirements = $this->buildRequirements($plan);
            $language = $plan['language'] ?? 'php';
            $framework = $plan['framework'] ?? '';
            
            $this->log('info', "언어: $language, 프레임워크: $framework");
            $logs[] = "Starting code generation for $language" . ($framework ? " ($framework)" : "");
            
            // 2. 단계별 실행 vs 일괄 실행 결정
            if (isset($plan['steps']) && count($plan['steps']) > 1) {
                $this->log('info', "단계별 실행 모드 (" . count($plan['steps']) . " steps)");
                $result = $this->executeSteps($plan['steps'], [
                    'language' => $language,
                    'framework' => $framework,
                    'requirements' => $requirements
                ]);
                $files = $result['files'];
                $logs = array_merge($logs, $result['logs']);
            } else {
                // 단일 요청으로 전체 코드 생성
                $this->log('info', "일괄 실행 모드");
                $generatedCode = $this->generateCode($requirements, $language, $framework);
                
                if (isset($generatedCode['files']) && !empty($generatedCode['files'])) {
                    $files = $generatedCode['files'];
                    $logs[] = "Successfully generated " . count($files) . " files";
                } else {
                    // Fallback: 단일 파일
                    $files = [[
                        'name' => $this->getDefaultFilename($language),
                        'content' => $generatedCode['code'] ?? '// No code generated',
                        'description' => 'Generated code',
                        'language' => $language
                    ]];
                    $logs[] = "Generated single file";
                }
            }
            
            // 3. 코드 후처리
            $files = $this->postProcessCode($files, $language);
            
            // 4. 파일 로깅
            foreach ($files as $file) {
                $this->log('info', "Generated file: {$file['name']} ({$file['size']} bytes, {$file['lines']} lines)");
                $logs[] = "✓ {$file['name']} - {$file['description']}";
            }
            
            // 5. 사용 설명서 생성
            $instructions = $this->generateInstructions($files, $language, $framework);
            
            return [
                'success' => true,
                'files' => $files,
                'instructions' => $instructions,
                'logs' => $logs,
                'completed_steps' => isset($plan['steps']) ? count($plan['steps']) : 1,
                'language' => $language,
                'framework' => $framework,
                'total_files' => count($files),
                'total_lines' => array_sum(array_column($files, 'lines')),
            ];
            
        } catch (\Exception $e) {
            $this->log('error', "Code generation failed: " . $e->getMessage());
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'files' => [],
                'logs' => array_merge($logs, ["❌ Error: " . $e->getMessage()]),
            ];
        }
    }
    
    /**
     * 단계별 코드 생성 (복잡한 프로젝트용)
     * 
     * @param array $steps 실행할 단계 목록
     * @param array $context 실행 컨텍스트 (language, framework 등)
     * @return array {files, logs, completed_steps}
     */
    private function executeSteps(array $steps, array $context = []): array
    {
        $allFiles = [];
        $allLogs = [];
        $language = $context['language'] ?? 'php';
        $framework = $context['framework'] ?? '';
        
        foreach ($steps as $index => $step) {
            $stepNum = $index + 1;
            $action = $step['action'] ?? "Step $stepNum";
            
            $this->log('info', "Executing step $stepNum: $action");
            $allLogs[] = "🔄 Step $stepNum/$" . count($steps) . ": $action";
            
            try {
                // 단계별 프롬프트 생성
                $prompt = $this->buildStepPrompt($step, array_merge($context, [
                    'previous_files' => $allFiles,
                    'step_number' => $stepNum,
                    'total_steps' => count($steps)
                ]));
                
                // AI로 코드 생성
                $result = $this->generateCodeFromPrompt($prompt, $language, $framework);
                
                if (isset($result['files']) && !empty($result['files'])) {
                    $newFiles = $result['files'];
                    $allFiles = array_merge($allFiles, $newFiles);
                    $allLogs[] = "  ✓ Generated " . count($newFiles) . " file(s)";
                    
                    foreach ($newFiles as $file) {
                        $allLogs[] = "    - {$file['name']}";
                    }
                } else {
                    $allLogs[] = "  ⚠ No files generated for this step";
                }
                
            } catch (\Exception $e) {
                $allLogs[] = "  ❌ Step failed: " . $e->getMessage();
                $this->log('error', "Step $stepNum failed: " . $e->getMessage());
                
                // 중요한 단계가 실패하면 전체 중단
                if (isset($step['critical']) && $step['critical']) {
                    throw new \Exception("Critical step $stepNum failed: " . $e->getMessage());
                }
            }
        }
        
        return [
            'files' => $allFiles,
            'logs' => $allLogs,
            'completed_steps' => count($steps),
        ];
    }
    
    /**
     * DeepSeek AI로 실제 코드 생성
     * 
     * @param string $requirements 요구사항
     * @param string $language 프로그래밍 언어
     * @param string $framework 프레임워크
     * @return array {files: array, code: string}
     */
    private function generateCode(string $requirements, string $language, string $framework = ''): array
    {
        $prompt = $this->buildCodePrompt($requirements, $language, $framework);
        return $this->generateCodeFromPrompt($prompt, $language, $framework);
    }
    
    /**
     * 프롬프트로부터 코드 생성 (실제 AI 호출)
     */
    private function generateCodeFromPrompt(string $prompt, string $language, string $framework = ''): array
    {
        $this->log('info', "Calling DeepSeek API...");
        
        // DeepSeek API 호출
        $response = $this->ai->structuredComplete($prompt, [
            'model' => 'deepseek-chat',
            'temperature' => 0.7,
            'max_tokens' => 4000
        ]);
        
        $this->log('info', "DeepSeek response received");
        
        // 응답 파싱
        if (isset($response['files']) && is_array($response['files'])) {
            // 구조화된 응답 (JSON)
            return ['files' => $response['files']];
        } elseif (isset($response['code'])) {
            // 단순 코드 응답
            return [
                'files' => [[
                    'name' => $this->getDefaultFilename($language),
                    'content' => $response['code'],
                    'description' => 'Generated code',
                    'language' => $language
                ]]
            ];
        } else {
            // 텍스트 응답에서 코드 블록 추출
            $content = $response['content'] ?? $response;
            if (is_array($content)) {
                $content = json_encode($content, JSON_UNESCAPED_UNICODE);
            }
            
            $files = $this->extractCodeBlocks($content, $language);
            return ['files' => $files];
        }
    }
    
    /**
     * 코드 생성 프롬프트 구성
     */
    private function buildCodePrompt(string $requirements, string $language, string $framework): string
    {
        $frameworkNote = $framework ? " using $framework framework" : "";
        
        $prompt = <<<PROMPT
You are an expert $language developer$frameworkNote.

Generate complete, production-ready code for the following requirements:

$requirements

IMPORTANT INSTRUCTIONS:
1. Generate COMPLETE, working code (not snippets or placeholders)
2. Include all necessary imports, dependencies, and configurations
3. Add comprehensive comments in Korean
4. Follow best practices and design patterns for $language
5. Ensure code is secure, efficient, and maintainable
6. If multiple files are needed, structure them properly

RESPONSE FORMAT (JSON):
{
  "files": [
    {
      "name": "filename.ext",
      "content": "actual code here",
      "description": "파일 설명",
      "language": "$language"
    }
  ],
  "instructions": "설치 및 사용 방법"
}

If only one file is needed, you can also respond with simple code.
PROMPT;

        return $prompt;
    }
    
    /**
     * 단계별 프롬프트 구성
     */
    private function buildStepPrompt(array $step, array $context): string
    {
        $action = $step['action'] ?? 'Unknown action';
        $language = $context['language'] ?? 'php';
        $framework = $context['framework'] ?? '';
        $stepNum = $context['step_number'] ?? 1;
        $totalSteps = $context['total_steps'] ?? 1;
        
        $prompt = "You are an expert $language developer.\n\n";
        $prompt .= "This is STEP $stepNum of $totalSteps in a larger project.\n\n";
        $prompt .= "TASK: $action\n\n";
        
        if (isset($step['description'])) {
            $prompt .= "DESCRIPTION:\n{$step['description']}\n\n";
        }
        
        if (isset($context['requirements'])) {
            $prompt .= "OVERALL REQUIREMENTS:\n{$context['requirements']}\n\n";
        }
        
        if (!empty($context['previous_files'])) {
            $prompt .= "PREVIOUS FILES (for context):\n";
            foreach ($context['previous_files'] as $file) {
                $prompt .= "- {$file['name']}: {$file['description']}\n";
            }
            $prompt .= "\n";
        }
        
        $prompt .= "Generate code for THIS STEP ONLY.\n";
        $prompt .= "Respond in JSON format with 'files' array.\n";
        
        return $prompt;
    }
    
    /**
     * 요구사항 문자열 구성
     */
    private function buildRequirements(array $plan): string
    {
        $requirements = $plan['description'] ?? '';
        
        if (isset($plan['requirements']) && is_array($plan['requirements'])) {
            $requirements .= "\n\nDetailed Requirements:\n";
            foreach ($plan['requirements'] as $i => $req) {
                $requirements .= ($i + 1) . ". " . $req . "\n";
            }
        }
        
        if (isset($plan['features']) && is_array($plan['features'])) {
            $requirements .= "\n\nFeatures:\n";
            foreach ($plan['features'] as $feature) {
                $requirements .= "- " . $feature . "\n";
            }
        }
        
        if (isset($plan['constraints']) && is_array($plan['constraints'])) {
            $requirements .= "\n\nConstraints:\n";
            foreach ($plan['constraints'] as $constraint) {
                $requirements .= "- " . $constraint . "\n";
            }
        }
        
        return trim($requirements);
    }
    
    /**
     * 텍스트에서 코드 블록 추출
     */
    private function extractCodeBlocks(string $text, string $defaultLanguage): array
    {
        $files = [];
        
        // 마크다운 코드 블록 찾기: ```language\n...```
        preg_match_all('/```(\w+)?\n(.*?)```/s', $text, $matches, PREG_SET_ORDER);
        
        if (!empty($matches)) {
            foreach ($matches as $i => $match) {
                $lang = $match[1] ?: $defaultLanguage;
                $code = trim($match[2]);
                
                $files[] = [
                    'name' => $this->getDefaultFilename($lang, $i + 1),
                    'content' => $code,
                    'description' => 'Generated code block ' . ($i + 1),
                    'language' => $lang
                ];
            }
        } else {
            // 코드 블록이 없으면 전체를 코드로 간주
            $files[] = [
                'name' => $this->getDefaultFilename($defaultLanguage),
                'content' => trim($text),
                'description' => 'Generated code',
                'language' => $defaultLanguage
            ];
        }
        
        return $files;
    }
    
    /**
     * 코드 후처리 (정리 및 메타데이터 추가)
     */
    private function postProcessCode(array $files, string $language): array
    {
        $processed = [];
        
        foreach ($files as $file) {
            $content = $file['content'] ?? '';
            
            // 마크다운 태그 제거
            $content = preg_replace('/```[a-z]*\n?/', '', $content);
            $content = trim($content);
            
            // PHP 파일 시작 태그 확인
            if ($language === 'php' && strpos($file['name'], '.php') !== false) {
                if (strpos($content, '<?php') !== 0) {
                    $content = "<?php\n\n" . $content;
                }
            }
            
            // HTML doctype 확인
            if ($language === 'html' && stripos($content, '<!DOCTYPE') === false) {
                if (stripos($content, '<html') === 0) {
                    $content = "<!DOCTYPE html>\n" . $content;
                }
            }
            
            $processed[] = [
                'name' => $file['name'],
                'content' => $content,
                'description' => $file['description'] ?? 'Generated file',
                'language' => $file['language'] ?? $language,
                'size' => strlen($content),
                'lines' => substr_count($content, "\n") + 1,
                'hash' => md5($content), // 파일 무결성 확인용
            ];
        }
        
        return $processed;
    }
    
    /**
     * 사용 설명서 생성
     */
    private function generateInstructions(array $files, string $language, string $framework): string
    {
        $fileList = implode(', ', array_column($files, 'name'));
        
        $instructions = "# 생성된 코드 사용 방법\n\n";
        $instructions .= "## 생성된 파일\n";
        foreach ($files as $file) {
            $instructions .= "- **{$file['name']}**: {$file['description']} ({$file['lines']} lines)\n";
        }
        
        $instructions .= "\n## 설치 및 실행\n\n";
        
        switch ($language) {
            case 'php':
                $instructions .= "```bash\n";
                $instructions .= "# PHP 버전 확인 (7.4 이상 권장)\n";
                $instructions .= "php -v\n\n";
                if ($framework === 'laravel') {
                    $instructions .= "# Laravel 설치\n";
                    $instructions .= "composer install\n";
                    $instructions .= "php artisan serve\n";
                } else {
                    $instructions .= "# PHP 내장 서버로 실행\n";
                    $instructions .= "php -S localhost:8000\n";
                }
                $instructions .= "```\n";
                break;
                
            case 'python':
                $instructions .= "```bash\n";
                $instructions .= "# Python 버전 확인 (3.8 이상 권장)\n";
                $instructions .= "python3 --version\n\n";
                $instructions .= "# 의존성 설치 (requirements.txt가 있는 경우)\n";
                $instructions .= "pip install -r requirements.txt\n\n";
                $instructions .= "# 실행\n";
                $instructions .= "python3 main.py\n";
                $instructions .= "```\n";
                break;
                
            case 'javascript':
            case 'typescript':
                $instructions .= "```bash\n";
                $instructions .= "# Node.js 버전 확인 (14 이상 권장)\n";
                $instructions .= "node --version\n\n";
                $instructions .= "# 의존성 설치\n";
                $instructions .= "npm install\n\n";
                $instructions .= "# 실행\n";
                $instructions .= "npm start\n";
                $instructions .= "```\n";
                break;
                
            default:
                $instructions .= "생성된 코드를 프로젝트에 복사하여 사용하세요.\n";
        }
        
        $instructions .= "\n## 주의사항\n";
        $instructions .= "- 코드를 실행하기 전에 요구사항을 확인하세요\n";
        $instructions .= "- 필요한 라이브러리나 패키지를 설치하세요\n";
        $instructions .= "- 설정 파일(.env 등)이 필요한 경우 생성하세요\n";
        
        return $instructions;
    }
    
    /**
     * 기본 파일명 생성
     */
    private function getDefaultFilename(string $language, int $index = 1): string
    {
        $extensions = [
            'php' => 'php',
            'python' => 'py',
            'javascript' => 'js',
            'typescript' => 'ts',
            'java' => 'java',
            'html' => 'html',
            'css' => 'css',
            'sql' => 'sql',
            'shell' => 'sh',
            'c' => 'c',
            'cpp' => 'cpp',
            'go' => 'go',
            'rust' => 'rs',
        ];
        
        $ext = $extensions[$language] ?? 'txt';
        
        $names = [
            'php' => 'index',
            'python' => 'main',
            'javascript' => 'index',
            'typescript' => 'index',
            'java' => 'Main',
            'html' => 'index',
            'css' => 'style',
        ];
        
        $name = $names[$language] ?? 'file';
        
        if ($index > 1) {
            $name .= "_$index";
        }
        
        return "$name.$ext";
    }
    
    /**
     * 로깅
     */
    private function log(string $level, string $message): void
    {
        $logFile = __DIR__ . '/../../storage/logs/code_agent.log';
        $logDir = dirname($logFile);
        
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $logLine = "[$timestamp] [$level] $message\n";
        @file_put_contents($logFile, $logLine, FILE_APPEND);
    }
}
