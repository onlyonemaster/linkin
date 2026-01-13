<?php
/**
 * Project Controller
 * 프로젝트 관리 API
 */

namespace OnlyCode\API;

use OnlyCode\Core\Application;

class ProjectController
{
    private $db;
    
    public function __construct()
    {
        $this->db = Application::getInstance()->getDb();
    }
    
    /**
     * 새 프로젝트 생성
     */
    public function create(): array
    {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $projectId = 'proj_' . uniqid();
        $name = $input['name'] ?? 'Untitled Project';
        $description = $input['description'] ?? '';
        $config = json_encode($input['config'] ?? []);
        
        $stmt = $this->db->prepare("
            INSERT INTO projects (project_id, name, description, status, config)
            VALUES (?, ?, ?, 'active', ?)
        ");
        
        $stmt->execute([$projectId, $name, $description, $config]);
        
        return [
            'success' => true,
            'data' => [
                'project_id' => $projectId,
                'name' => $name,
                'status' => 'active'
            ]
        ];
    }
    
    /**
     * 프로젝트 조회
     */
    public function show(string $id): array
    {
        $stmt = $this->db->prepare("
            SELECT * FROM projects WHERE project_id = ?
        ");
        $stmt->execute([$id]);
        $project = $stmt->fetch();
        
        if (!$project) {
            http_response_code(404);
            return ['success' => false, 'error' => 'Project not found'];
        }
        
        return [
            'success' => true,
            'data' => $project
        ];
    }
}
