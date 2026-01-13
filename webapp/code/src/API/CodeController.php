<?php
/**
 * Code Controller
 * 코드 생성 API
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
     */
    public function generate(): array
    {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $taskId = 'task_' . uniqid();
        $projectId = $input['project_id'] ?? null;
        $description = $input['description'] ?? '';
        $requirements = $input['requirements'] ?? [];
        
        // 작업 저장
        $stmt = $this->db->prepare("
            INSERT INTO tasks (task_id, project_id, type, title, description, status, priority)
            VALUES (?, ?, 'code_generation', ?, ?, 'pending', 'normal')
        ");
        
        $stmt->execute([
            $taskId,
            $projectId,
            'Code Generation Request',
            $description
        ]);
        
        // Orchestrator에게 작업 전달
        $result = $this->orchestrator->processTask($taskId, [
            'description' => $description,
            'requirements' => $requirements
        ]);
        
        return [
            'success' => true,
            'data' => [
                'task_id' => $taskId,
                'status' => 'processing',
                'result' => $result
            ]
        ];
    }
}
