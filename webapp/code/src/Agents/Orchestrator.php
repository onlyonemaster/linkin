<?php
/**
 * OnlyCode Orchestrator (AI CEO)
 * Protocol 0 구현 - 전체 작업 조율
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
    
    public function __construct()
    {
        $this->db = Application::getInstance()->getDb();
        $this->memory = new MemoryManager();
        $this->ai = new DeepSeekClient();
        
        // 에이전트 로드
        $this->agents = [
            'planner' => new PlannerAgent(),
            'code' => new CodeAgent(),
            'verifier' => new VerifierAgent(),
            'generalist' => new GeneralistAgent(),
        ];
    }
    
    /**
     * Protocol 0: 작업 처리 메인 플로우
     */
    public function processTask(string $taskId, array $input): array
    {
        $this->log('info', "Protocol 0 시작: Task $taskId");
        
        try {
            // STEP 1: RECEIVE - 요청 수신
            $task = $this->receive($taskId, $input);
            
            // STEP 2: UNDERSTAND - 요청 이해
            $understanding = $this->understand($task);
            
            // STEP 3: PLAN - 작업 계획
            $plan = $this->plan($understanding);
            
            // STEP 4: EXECUTE - 실행
            $execution = $this->execute($plan);
            
            // STEP 5: VERIFY - 검증
            $verification = $this->verify($execution);
            
            // STEP 6: HANDOFF (if needed) - 협업
            if ($verification['needs_help']) {
                $handoff = $this->handoff($verification);
                $execution = $this->execute($handoff['revised_plan']);
                $verification = $this->verify($execution);
            }
            
            // STEP 7: MEMORIZE - 기억 저장
            $this->memorize($task, $execution, $verification);
            
            // STEP 8: REPORT - 결과 보고
            return $this->report($task, $execution, $verification);
            
        } catch (\Exception $e) {
            $this->log('error', "Protocol 0 실패: " . $e->getMessage());
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * STEP 1: 요청 수신
     */
    private function receive(string $taskId, array $input): array
    {
        $stmt = $this->db->prepare("SELECT * FROM tasks WHERE task_id = ?");
        $stmt->execute([$taskId]);
        $task = $stmt->fetch();
        
        $task['input'] = $input;
        $task['start_time'] = time();
        
        $this->updateTaskStatus($taskId, 'received');
        
        return $task;
    }
    
    /**
     * STEP 2: 요청 이해
     */
    private function understand(array $task): array
    {
        $this->updateTaskStatus($task['task_id'], 'understanding');
        
        // DeepSeek AI로 요청 분석
        $prompt = "다음 요청을 분석하고 핵심 요구사항을 추출하세요:\n\n";
        $prompt .= "제목: {$task['title']}\n";
        $prompt .= "설명: {$task['description']}\n\n";
        $prompt .= "JSON 형식으로 응답: {\"requirements\": [], \"complexity\": \"low|medium|high\", \"estimated_steps\": int}";
        
        $analysis = $this->ai->complete($prompt);
        $understanding = json_decode($analysis, true);
        
        // 기억 검색 - 유사한 과거 작업 찾기
        $similarTasks = $this->memory->search($task['description'], $task['project_id']);
        $understanding['similar_tasks'] = $similarTasks;
        
        return $understanding;
    }
    
    /**
     * STEP 3: 작업 계획
     */
    private function plan(array $understanding): array
    {
        $this->log('info', "Planner Agent 호출");
        return $this->agents['planner']->createPlan($understanding);
    }
    
    /**
     * STEP 4: 실행
     */
    private function execute(array $plan): array
    {
        $this->log('info', "Code Agent 실행");
        return $this->agents['code']->execute($plan);
    }
    
    /**
     * STEP 5: 검증
     */
    private function verify(array $execution): array
    {
        $this->log('info', "Verifier Agent 검증");
        return $this->agents['verifier']->verify($execution);
    }
    
    /**
     * STEP 6: 협업 (Handoff)
     */
    private function handoff(array $verification): array
    {
        $this->log('info', "Generalist Agent 협업 요청");
        
        $handoffPacket = [
            'issue' => $verification['issues'],
            'context' => $verification['context'],
            'attempts' => $verification['attempts'] ?? 1,
        ];
        
        return $this->agents['generalist']->assist($handoffPacket);
    }
    
    /**
     * STEP 7: 기억 저장
     */
    private function memorize(array $task, array $execution, array $verification): void
    {
        $this->memory->store([
            'task_id' => $task['task_id'],
            'project_id' => $task['project_id'],
            'description' => $task['description'],
            'solution' => $execution['code'] ?? '',
            'verification' => $verification,
            'success' => $verification['passed'] ?? false,
            'timestamp' => time(),
        ]);
    }
    
    /**
     * STEP 8: 결과 보고
     */
    private function report(array $task, array $execution, array $verification): array
    {
        $status = $verification['passed'] ? 'completed' : 'failed';
        $this->updateTaskStatus($task['task_id'], $status);
        
        $duration = time() - $task['start_time'];
        
        return [
            'success' => $verification['passed'],
            'task_id' => $task['task_id'],
            'status' => $status,
            'execution' => $execution,
            'verification' => $verification,
            'duration' => $duration,
        ];
    }
    
    /**
     * 작업 상태 업데이트
     */
    private function updateTaskStatus(string $taskId, string $status): void
    {
        $stmt = $this->db->prepare("
            UPDATE tasks SET status = ?, updated_at = NOW() WHERE task_id = ?
        ");
        $stmt->execute([$status, $taskId]);
    }
    
    /**
     * 로그 기록
     */
    private function log(string $level, string $message): void
    {
        $logFile = Application::getInstance()->config('storage.logs') . '/orchestrator.log';
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] [$level] $message\n";
        file_put_contents($logFile, $logMessage, FILE_APPEND);
    }
}
