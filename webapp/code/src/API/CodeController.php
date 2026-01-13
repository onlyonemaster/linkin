<?php
/**
 * Code Controller - Phase 3 Complete
 * 코드 생성 API (Orchestrator 통합)
 * 
 * @version 2.0
 * @date 2026-01-14
 */

namespace OnlyCode\API;

use OnlyCode\Core\Application;
use OnlyCode\Agents\Orchestrator;

class CodeController
{
    private $db;
    private $orchestrator;
    
    public function __construct()
    {
        $this->db = Application::getInstance()->getDb();
        $this->orchestrator = new Orchestrator();
    }
    
    /**
     * 코드 생성 요청
     * POST /api/v1/code/generate
     * 
     * @return array {success, data: {task_id, status, result}}
     */
    public function generate(): array
    {
        try {
            // 입력 데이터 파싱
            $input = $this->getInput();
            
            // 유효성 검증
            $validation = $this->validateInput($input);
            if (!$validation['valid']) {
                return $this->error($validation['errors'], 400);
            }
            
            // 작업 ID 생성
            $taskId = 'task_' . uniqid() . '_' . time();
            $projectId = $input['project_id'] ?? null;
            $description = $input['description'] ?? '';
            $language = $input['language'] ?? 'php';
            $framework = $input['framework'] ?? '';
            $priority = $input['priority'] ?? 'normal';
            
            // 데이터베이스에 작업 생성
            $this->createTask($taskId, [
                'project_id' => $projectId,
                'description' => $description,
                'language' => $language,
                'framework' => $framework,
                'priority' => $priority,
            ]);
            
            // Orchestrator에게 작업 전달 (Protocol 0 시작)
            $result = $this->orchestrator->processTask($taskId, [
                'description' => $description,
                'language' => $language,
                'framework' => $framework,
                'requirements' => $input['requirements'] ?? [],
                'attachments' => $input['attachments'] ?? [],
            ]);
            
            // 결과 저장
            $this->saveResult($taskId, $result);
            
            return $this->success([
                'task_id' => $taskId,
                'status' => $result['status'] ?? 'completed',
                'success' => $result['success'] ?? false,
                'files' => $result['files'] ?? [],
                'instructions' => $result['instructions'] ?? '',
                'duration' => $result['duration'] ?? 0,
                'attempts' => $result['attempts'] ?? 1,
            ]);
            
        } catch (\Exception $e) {
            $this->logError('Code generation failed', $e);
            return $this->error('Code generation failed: ' . $e->getMessage(), 500);
        }
    }
    
    /**
     * 작업 상태 조회
     * GET /api/v1/code/status/{task_id}
     * 
     * @param string $taskId
     * @return array
     */
    public function status(string $taskId): array
    {
        try {
            $stmt = $this->db->prepare("SELECT * FROM tasks WHERE task_id = ?");
            $stmt->execute([$taskId]);
            $task = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$task) {
                return $this->error('Task not found', 404);
            }
            
            // 진행 상황 조회
            $progress = $this->getProgress($taskId);
            
            return $this->success([
                'task_id' => $taskId,
                'status' => $task['status'],
                'progress' => $progress,
                'created_at' => $task['created_at'],
                'updated_at' => $task['updated_at'],
            ]);
            
        } catch (\Exception $e) {
            $this->logError('Status check failed', $e);
            return $this->error('Failed to check status', 500);
        }
    }
    
    /**
     * 작업 결과 조회
     * GET /api/v1/code/result/{task_id}
     * 
     * @param string $taskId
     * @return array
     */
    public function result(string $taskId): array
    {
        try {
            $stmt = $this->db->prepare("
                SELECT * FROM tasks WHERE task_id = ? AND status = 'completed'
            ");
            $stmt->execute([$taskId]);
            $task = $stmt->fetch(\PDO::FETCH_ASSOC);
            
            if (!$task) {
                return $this->error('Task not found or not completed', 404);
            }
            
            $result = json_decode($task['metadata'] ?? '{}', true);
            $resultData = json_decode($result['result'] ?? '{}', true);
            
            return $this->success([
                'task_id' => $taskId,
                'files' => $resultData['files'] ?? [],
                'instructions' => $resultData['instructions'] ?? '',
                'duration' => $resultData['duration'] ?? 0,
                'attempts' => $resultData['attempts'] ?? 1,
                'verification' => $resultData['verification'] ?? [],
            ]);
            
        } catch (\Exception $e) {
            $this->logError('Result retrieval failed', $e);
            return $this->error('Failed to retrieve result', 500);
        }
    }
    
    /**
     * 진행 상황 조회
     * GET /api/v1/code/progress/{task_id}
     * 
     * @param string $taskId
     * @return array
     */
    public function progress(string $taskId): array
    {
        try {
            $progress = $this->getProgress($taskId);
            
            return $this->success([
                'task_id' => $taskId,
                'steps' => $progress,
                'current_step' => end($progress)['step'] ?? 0,
                'progress_percent' => end($progress)['progress'] ?? 0,
            ]);
            
        } catch (\Exception $e) {
            $this->logError('Progress check failed', $e);
            return $this->error('Failed to check progress', 500);
        }
    }
    
    /**
     * 작업 생성
     */
    private function createTask(string $taskId, array $data): void
    {
        $stmt = $this->db->prepare("
            INSERT INTO tasks (
                task_id, project_id, type, title, description, 
                status, priority, language, framework, created_at
            ) VALUES (?, ?, 'code_generation', ?, ?, 'pending', ?, ?, ?, NOW())
        ");
        
        $stmt->execute([
            $taskId,
            $data['project_id'],
            'Code Generation: ' . substr($data['description'], 0, 50),
            $data['description'],
            $data['priority'],
            $data['language'],
            $data['framework'],
        ]);
    }
    
    /**
     * 결과 저장
     */
    private function saveResult(string $taskId, array $result): void
    {
        $metadata = json_encode(['result' => $result]);
        
        $stmt = $this->db->prepare("
            UPDATE tasks 
            SET metadata = ?, result = ?, updated_at = NOW()
            WHERE task_id = ?
        ");
        
        $stmt->execute([
            $metadata,
            json_encode($result['files'] ?? []),
            $taskId
        ]);
    }
    
    /**
     * 진행 상황 조회
     */
    private function getProgress(string $taskId): array
    {
        $stmt = $this->db->prepare("
            SELECT step, step_name, progress, message, created_at
            FROM task_progress
            WHERE task_id = ?
            ORDER BY step ASC
        ");
        $stmt->execute([$taskId]);
        
        return $stmt->fetchAll(\PDO::FETCH_ASSOC) ?: [];
    }
    
    /**
     * 입력 데이터 가져오기
     */
    private function getInput(): array
    {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        
        if (strpos($contentType, 'application/json') !== false) {
            $input = json_decode(file_get_contents('php://input'), true) ?? [];
        } else {
            $input = $_POST;
        }
        
        // GET 파라미터 병합
        $input = array_merge($input, $_GET);
        
        return $input;
    }
    
    /**
     * 입력 유효성 검증
     */
    private function validateInput(array $input): array
    {
        $errors = [];
        
        if (empty($input['description'])) {
            $errors[] = 'Description is required';
        }
        
        if (isset($input['language'])) {
            $allowedLanguages = ['php', 'python', 'javascript', 'typescript', 'java', 'html', 'css'];
            if (!in_array($input['language'], $allowedLanguages)) {
                $errors[] = 'Invalid language: ' . $input['language'];
            }
        }
        
        if (isset($input['priority'])) {
            $allowedPriorities = ['low', 'normal', 'high', 'urgent'];
            if (!in_array($input['priority'], $allowedPriorities)) {
                $errors[] = 'Invalid priority: ' . $input['priority'];
            }
        }
        
        return [
            'valid' => empty($errors),
            'errors' => $errors
        ];
    }
    
    /**
     * 성공 응답
     */
    private function success(array $data): array
    {
        return [
            'success' => true,
            'data' => $data,
            'timestamp' => time(),
        ];
    }
    
    /**
     * 에러 응답
     */
    private function error(string|array $message, int $code = 400): array
    {
        http_response_code($code);
        
        return [
            'success' => false,
            'error' => is_array($message) ? implode(', ', $message) : $message,
            'code' => $code,
            'timestamp' => time(),
        ];
    }
    
    /**
     * 로깅
     */
    private function logError(string $message, \Exception $e): void
    {
        $logFile = __DIR__ . '/../../storage/logs/code_controller.log';
        $logDir = dirname($logFile);
        
        if (!is_dir($logDir)) {
            @mkdir($logDir, 0755, true);
        }
        
        $timestamp = date('Y-m-d H:i:s');
        $logLine = "[$timestamp] ERROR: $message - {$e->getMessage()}\n";
        $logLine .= "Stack trace: " . $e->getTraceAsString() . "\n\n";
        
        @file_put_contents($logFile, $logLine, FILE_APPEND);
    }
}
