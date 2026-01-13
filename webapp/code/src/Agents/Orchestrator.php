<?php
/**
 * OnlyCode Orchestrator (AI CEO) - Phase 3 Complete
 * Protocol 0 완전 구현 - 8단계 워크플로우
 * 
 * @version 2.0
 * @date 2026-01-14
 */

namespace OnlyCode\Agents;

use OnlyCode\Core\Application;
use OnlyCode\Memory\MemoryManager;
use OnlyCode\AI\DeepSeekClient;

class Orchestrator
{
    private $db;
    private $memory;
    private $ai;
    private $agents = [];
    private $maxRetries = 2; // Never Stuck: 최대 재시도 횟수
    
    public function __construct()
    {
        $this->db = Application::getInstance()->getDb();
        $this->memory = new MemoryManager();
        $this->ai = new DeepSeekClient();
        
        // 에이전트 초기화
        $this->agents = [
            'planner' => new PlannerAgent(),
            'code' => new CodeAgent(),
            'verifier' => new VerifierAgent(),
            'generalist' => new GeneralistAgent(),
        ];
        
        $this->log('info', "Orchestrator initialized with " . count($this->agents) . " agents");
    }
    
    /**
     * Protocol 0: 작업 처리 메인 플로우 (8 Steps)
     * 
     * @param string $taskId 작업 ID
     * @param array $input 입력 데이터
     * @return array 처리 결과
     */
    public function processTask(string $taskId, array $input): array
    {
        $this->log('info', "═══ Protocol 0 시작: Task $taskId ═══");
        $startTime = microtime(true);
        
        try {
            // STEP 1: RECEIVE - 요청 수신
            $task = $this->receive($taskId, $input);
            $this->updateProgress($taskId, 1, 'RECEIVE', 'Task received and validated');
            
            // STEP 2: UNDERSTAND - 요청 이해
            $understanding = $this->understand($task);
            $this->updateProgress($taskId, 2, 'UNDERSTAND', 'Requirements analyzed');
            
            // STEP 3: PLAN - 작업 계획
            $plan = $this->plan($understanding);
            $this->updateProgress($taskId, 3, 'PLAN', 'Execution plan created');
            
            // STEP 4: EXECUTE - 실행 (재시도 로직 포함)
            $execution = null;
            $attempts = 0;
            
            while ($attempts <= $this->maxRetries) {
                $attempts++;
                $this->log('info', "Execution attempt $attempts/" . ($this->maxRetries + 1));
                
                $execution = $this->execute($plan);
                $this->updateProgress($taskId, 4, 'EXECUTE', "Code generated (attempt $attempts)");
                
                // STEP 5: VERIFY - 검증
                $verification = $this->verify($execution);
                $this->updateProgress($taskId, 5, 'VERIFY', 'Code verification completed');
                
                // 검증 통과하면 중단
                if ($verification['passed']) {
                    $this->log('info', "Verification PASSED on attempt $attempts");
                    break;
                }
                
                // 실패 시 STEP 6: HANDOFF (Never Stuck)
                if ($verification['needs_help'] && $attempts <= $this->maxRetries) {
                    $this->log('info', "Verification FAILED - Calling Generalist Agent");
                    $this->updateProgress($taskId, 6, 'HANDOFF', "Problem solving (attempt $attempts)");
                    
                    $handoff = $this->handoff($verification, $execution, $task);
                    
                    if ($handoff['success']) {
                        // 수정된 계획으로 재실행
                        $plan = $handoff['revised_plan'];
                        $this->log('info', "Generalist provided revised plan - Retrying...");
                    } else {
                        $this->log('error', "Generalist failed to provide solution");
                        break;
                    }
                }
            }
            
            // 최종 검증 결과 확인
            if (!isset($verification)) {
                throw new \Exception("Verification failed to complete");
            }
            
            // STEP 7: MEMORIZE - 기억 저장
            $this->memorize($task, $execution, $verification);
            $this->updateProgress($taskId, 7, 'MEMORIZE', 'Experience stored in memory');
            
            // STEP 8: REPORT - 결과 보고
            $result = $this->report($task, $execution, $verification, $attempts);
            $this->updateProgress($taskId, 8, 'REPORT', 'Task completed');
            
            $duration = microtime(true) - $startTime;
            $this->log('info', "═══ Protocol 0 완료: {$duration}초 ═══");
            
            return $result;
            
        } catch (\Exception $e) {
            $this->log('error', "Protocol 0 실패: " . $e->getMessage());
            $this->log('error', "Stack trace: " . $e->getTraceAsString());
            
            $this->updateTaskStatus($taskId, 'failed', [
                'error' => $e->getMessage(),
                'step' => 'Unknown'
            ]);
            
            return [
                'success' => false,
                'error' => $e->getMessage(),
                'task_id' => $taskId,
            ];
        }
    }
    
    /**
     * STEP 1: 요청 수신 및 검증
     */
    private function receive(string $taskId, array $input): array
    {
        $this->log('info', "STEP 1/8: RECEIVE");
        
        // 데이터베이스에서 작업 조회
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE task_id = ?");
        $stmt->execute([$taskId]);
        $task = $stmt->fetch(\PDO::FETCH_ASSOC);
        
        if (!$task) {
            throw new \Exception("Task not found: $taskId");
        }
        
        // 입력 데이터 병합
        $task['input'] = $input;
        $task['start_time'] = microtime(true);
        
        // 필수 필드 검증
        if (empty($task['description'])) {
            throw new \Exception("Task description is required");
        }
        
        $this->updateTaskStatus($taskId, 'processing', ['step' => 'RECEIVE']);
        
        $this->log('info', "Task received: {$task['title']}");
        
        return $task;
    }
    
    /**
     * STEP 2: 요청 이해 및 분석
     */
    private function understand(array $task): array
    {
        $this->log('info', "STEP 2/8: UNDERSTAND");
        
        $this->updateTaskStatus($task['task_id'], 'processing', ['step' => 'UNDERSTAND']);
        
        // DeepSeek AI로 요청 분석
        $prompt = $this->buildUnderstandingPrompt($task);
        
        try {
            $analysis = $this->ai->structuredComplete($prompt, [
                'temperature' => 0.3, // 낮은 temperature로 정확한 분석
                'max_tokens' => 2000
            ]);
            
            $understanding = is_array($analysis) ? $analysis : json_decode($analysis, true);
            
        } catch (\Exception $e) {
            $this->log('error', "AI analysis failed: " . $e->getMessage());
            
            // Fallback: 기본 분석
            $understanding = [
                'requirements' => [$task['description']],
                'complexity' => 'medium',
                'estimated_steps' => 3,
                'language' => $task['language'] ?? 'php',
                'framework' => $task['framework'] ?? '',
            ];
        }
        
        // 메모리에서 유사한 작업 검색
        try {
            $similarTasks = $this->memory->search(
                $task['description'], 
                $task['project_id'] ?? null
            );
            $understanding['similar_tasks'] = $similarTasks;
            $this->log('info', "Found " . count($similarTasks) . " similar tasks in memory");
        } catch (\Exception $e) {
            $this->log('warning', "Memory search failed: " . $e->getMessage());
            $understanding['similar_tasks'] = [];
        }
        
        // 원본 작업 정보 추가
        $understanding['task_id'] = $task['task_id'];
        $understanding['project_id'] = $task['project_id'] ?? null;
        $understanding['original_request'] = $task['description'];
        
        $this->log('info', "Understanding completed: {$understanding['complexity']} complexity");
        
        return $understanding;
    }
    
    /**
     * STEP 3: 작업 계획 생성
     */
    private function plan(array $understanding): array
    {
        $this->log('info', "STEP 3/8: PLAN");
        
        $this->updateTaskStatus($understanding['task_id'], 'processing', ['step' => 'PLAN']);
        
        $plan = $this->agents['planner']->createPlan($understanding);
        
        if (!isset($plan['steps']) || empty($plan['steps'])) {
            throw new \Exception("Planner failed to create execution steps");
        }
        
        $this->log('info', "Plan created with " . count($plan['steps']) . " steps");
        
        // 계획을 데이터베이스에 저장
        $this->savePlan($understanding['task_id'], $plan);
        
        return $plan;
    }
    
    /**
     * STEP 4: 코드 생성 실행
     */
    private function execute(array $plan): array
    {
        $this->log('info', "STEP 4/8: EXECUTE");
        
        $this->updateTaskStatus($plan['task_id'] ?? 'unknown', 'processing', ['step' => 'EXECUTE']);
        
        $execution = $this->agents['code']->execute($plan);
        
        if (!$execution['success']) {
            $this->log('error', "Code generation failed: " . ($execution['error'] ?? 'Unknown error'));
        } else {
            $fileCount = count($execution['files'] ?? []);
            $this->log('info', "Code generated successfully: $fileCount files");
        }
        
        return $execution;
    }
    
    /**
     * STEP 5: 코드 검증
     */
    private function verify(array $execution): array
    {
        $this->log('info', "STEP 5/8: VERIFY");
        
        $verification = $this->agents['verifier']->verify($execution);
        
        $passed = $verification['passed'] ?? false;
        $needsHelp = $verification['needs_help'] ?? false;
        
        $this->log('info', "Verification result: " . ($passed ? 'PASSED' : 'FAILED'));
        
        if ($needsHelp) {
            $issueCount = count($verification['issues'] ?? []);
            $this->log('info', "Issues found: $issueCount");
        }
        
        return $verification;
    }
    
    /**
     * STEP 6: 협업 요청 (Never Stuck)
     */
    private function handoff(array $verification, array $execution, array $task): array
    {
        $this->log('info', "STEP 6/8: HANDOFF (Never Stuck)");
        
        $this->updateTaskStatus($task['task_id'], 'processing', ['step' => 'HANDOFF']);
        
        $handoffPacket = [
            'context' => [
                'task_id' => $task['task_id'],
                'description' => $task['description'],
                'language' => $execution['language'] ?? 'php',
                'framework' => $execution['framework'] ?? '',
                'files' => $execution['files'] ?? [],
            ],
            'issues' => $verification['issues'] ?? [],
            'verification' => $verification,
        ];
        
        $result = $this->agents['generalist']->assist($handoffPacket);
        
        if ($result['success']) {
            $confidence = $result['confidence'] ?? 0;
            $this->log('info', "Generalist provided solution with {$confidence}% confidence");
        } else {
            $this->log('error', "Generalist failed: " . ($result['error'] ?? 'Unknown error'));
        }
        
        return $result;
    }
    
    /**
     * STEP 7: 경험 저장 (메모리)
     */
    private function memorize(array $task, array $execution, array $verification): void
    {
        $this->log('info', "STEP 7/8: MEMORIZE");
        
        try {
            $memoryData = [
                'task_id' => $task['task_id'],
                'project_id' => $task['project_id'] ?? null,
                'description' => $task['description'],
                'solution' => json_encode($execution['files'] ?? []),
                'verification' => json_encode($verification),
                'success' => $verification['passed'] ?? false,
                'timestamp' => time(),
                'language' => $execution['language'] ?? 'unknown',
                'framework' => $execution['framework'] ?? '',
            ];
            
            $this->memory->store($memoryData);
            $this->log('info', "Experience stored in memory");
            
        } catch (\Exception $e) {
            $this->log('warning', "Failed to store memory: " . $e->getMessage());
        }
    }
    
    /**
     * STEP 8: 결과 보고
     */
    private function report(array $task, array $execution, array $verification, int $attempts): array
    {
        $this->log('info', "STEP 8/8: REPORT");
        
        $success = $verification['passed'] ?? false;
        $status = $success ? 'completed' : 'failed';
        
        $duration = microtime(true) - $task['start_time'];
        
        $report = [
            'success' => $success,
            'task_id' => $task['task_id'],
            'status' => $status,
            'execution' => $execution,
            'verification' => $verification,
            'duration' => round($duration, 2),
            'attempts' => $attempts,
            'files' => $execution['files'] ?? [],
            'instructions' => $execution['instructions'] ?? '',
        ];
        
        // 데이터베이스 상태 업데이트
        $this->updateTaskStatus($task['task_id'], $status, [
            'result' => json_encode($report),
            'duration' => $duration,
            'attempts' => $attempts
        ]);
        
        $this->log('info', "Report completed - Status: $status, Duration: {$duration}s");
        
        return $report;
    }
    
    /**
     * 작업 상태 업데이트
     */
    private function updateTaskStatus(string $taskId, string $status, array $metadata = []): void
    {
        try {
            $metadataJson = json_encode($metadata);
            
            $stmt = $this->db->prepare("
                UPDATE tasks 
                SET status = ?, metadata = ?, updated_at = NOW() 
                WHERE task_id = ?
            ");
            $stmt->execute([$status, $metadataJson, $taskId]);
            
        } catch (\Exception $e) {
            $this->log('warning', "Failed to update task status: " . $e->getMessage());
        }
    }
    
    /**
     * 진행 상황 업데이트 (실시간 모니터링용)
     */
    private function updateProgress(string $taskId, int $step, string $stepName, string $message): void
    {
        try {
            $progress = round(($step / 8) * 100);
            
            $stmt = $this->db->prepare("
                INSERT INTO task_progress (task_id, step, step_name, progress, message, created_at)
                VALUES (?, ?, ?, ?, ?, NOW())
            ");
            $stmt->execute([$taskId, $step, $stepName, $progress, $message]);
            
            $this->log('info', "Progress: Step $step/8 ($stepName) - $progress%");
            
        } catch (\Exception $e) {
            // 진행 상황 업데이트 실패는 치명적이지 않음
            $this->log('debug', "Progress update failed: " . $e->getMessage());
        }
    }
    
    /**
     * 계획 저장
     */
    private function savePlan(string $taskId, array $plan): void
    {
        try {
            $planJson = json_encode($plan, JSON_UNESCAPED_UNICODE);
            
            $stmt = $this->db->prepare("
                UPDATE tasks SET plan = ?, updated_at = NOW() WHERE task_id = ?
            ");
            $stmt->execute([$planJson, $taskId]);
            
        } catch (\Exception $e) {
            $this->log('warning', "Failed to save plan: " . $e->getMessage());
        }
    }
    
    /**
     * 이해(Understanding) 프롬프트 구성
     */
    private function buildUnderstandingPrompt(array $task): string
    {
        $description = $task['description'] ?? '';
        $language = $task['language'] ?? 'php';
        $framework = $task['framework'] ?? '';
        
        return <<<PROMPT
Analyze the following code generation request and extract key requirements.

TASK DESCRIPTION:
$description

LANGUAGE: $language
FRAMEWORK: $framework

Respond in JSON format:
{
  "requirements": ["requirement 1", "requirement 2", ...],
  "complexity": "low|medium|high",
  "estimated_steps": <number>,
  "language": "$language",
  "framework": "$framework",
  "features": ["feature 1", "feature 2", ...],
  "constraints": ["constraint 1", "constraint 2", ...]
}

Be specific and comprehensive.
PROMPT;
    }
    
    /**
     * 로깅
     */
    private function log(string $level, string $message): void
    {
        $logFile = __DIR__ . '/../../storage/logs/orchestrator.log';
        $logDir = dirname($logFile);
        
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $logLine = "[$timestamp] [$level] $message\n";
        @file_put_contents($logFile, $logLine, FILE_APPEND);
    }
}
