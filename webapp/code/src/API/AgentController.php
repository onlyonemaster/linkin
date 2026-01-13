<?php
/**
 * Agent Controller
 * AI 에이전트 상태 관리 API
 */

namespace OnlyCode\API;

use OnlyCode\Core\Application;

class AgentController
{
    private $db;
    
    public function __construct()
    {
        $this->db = Application::getInstance()->getDb();
    }
    
    /**
     * 에이전트 상태 조회
     */
    public function status(): array
    {
        $stmt = $this->db->query("
            SELECT agent_id, name, type, status, 
                   DATE_FORMAT(last_active, '%Y-%m-%d %H:%i:%s') as last_active
            FROM agents 
            WHERE status = 'active'
            ORDER BY type
        ");
        
        $agents = $stmt->fetchAll();
        
        return [
            'success' => true,
            'data' => [
                'agents' => $agents,
                'total' => count($agents),
                'timestamp' => date('Y-m-d H:i:s')
            ]
        ];
    }
}
