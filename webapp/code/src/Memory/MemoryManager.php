<?php
namespace OnlyCode\Memory;

use OnlyCode\Core\Application;

class MemoryManager
{
    private $db;
    private $storagePath;
    
    public function __construct()
    {
        $this->db = Application::getInstance()->getDb();
        $this->storagePath = Application::getInstance()->config('storage.memory');
    }
    
    /**
     * 기억 저장 (3단계 구조)
     */
    public function store(array $data): void
    {
        $projectId = $data['project_id'];
        $memoryId = 'mem_' . uniqid();
        
        // Level 1: 인덱스 (DB)
        $stmt = $this->db->prepare("
            INSERT INTO memory_index (project_id, memory_type, key_text, tags, metadata)
            VALUES (?, 'solution', ?, ?, ?)
        ");
        
        $tags = json_encode($this->extractTags($data['description']));
        $metadata = json_encode([
            'success' => $data['success'],
            'timestamp' => $data['timestamp'],
        ]);
        
        $stmt->execute([
            $projectId,
            substr($data['description'], 0, 200),
            $tags,
            $metadata
        ]);
        
        // Level 2: 목차 (JSON)
        $tocPath = "{$this->storagePath}/{$projectId}/toc.json";
        $this->ensureDirectory(dirname($tocPath));
        
        $toc = file_exists($tocPath) ? json_decode(file_get_contents($tocPath), true) : [];
        $toc[$memoryId] = [
            'description' => $data['description'],
            'timestamp' => $data['timestamp'],
            'success' => $data['success'],
        ];
        file_put_contents($tocPath, json_encode($toc, JSON_PRETTY_PRINT));
        
        // Level 3: 원문 (개별 파일)
        $contentPath = "{$this->storagePath}/{$projectId}/memories/{$memoryId}.json";
        $this->ensureDirectory(dirname($contentPath));
        file_put_contents($contentPath, json_encode($data, JSON_PRETTY_PRINT));
    }
    
    /**
     * 기억 검색
     */
    public function search(string $query, ?string $projectId = null): array
    {
        $sql = "
            SELECT * FROM memory_index 
            WHERE key_text LIKE ?
        ";
        
        $params = ['%' . $query . '%'];
        
        if ($projectId) {
            $sql .= " AND project_id = ?";
            $params[] = $projectId;
        }
        
        $sql .= " ORDER BY created_at DESC LIMIT 10";
        
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        
        return $stmt->fetchAll();
    }
    
    /**
     * 태그 추출
     */
    private function extractTags(string $text): array
    {
        // 간단한 키워드 추출 (실제로는 더 정교해야 함)
        $keywords = ['api', 'crud', 'database', 'auth', 'file', 'email', 'validation'];
        $tags = [];
        
        foreach ($keywords as $keyword) {
            if (stripos($text, $keyword) !== false) {
                $tags[] = $keyword;
            }
        }
        
        return $tags;
    }
    
    /**
     * 디렉토리 확인 및 생성
     */
    private function ensureDirectory(string $path): void
    {
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }
}
