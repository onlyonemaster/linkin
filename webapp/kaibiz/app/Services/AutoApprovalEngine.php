<?php

namespace App\Services;

use App\Services\Core\Database;

/**
 * K-AIBA 자동 승인 엔진
 * 
 * AI 분석 결과를 기반으로 정책사업을 자동으로 승인/거절합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 * @version 1.0
 */
class AutoApprovalEngine
{
    private ConfigLoader $config;
    private Database $db;
    private array $stats = [
        'approved' => 0,
        'rejected' => 0,
        'pending' => 0,
    ];
    
    public function __construct(ConfigLoader $config, Database $db)
    {
        $this->config = $config;
        $this->db = $db;
    }
    
    /**
     * 자동 판정 처리
     * 
     * @param int $rawDataId policy_raw_data ID
     * @param array $analysis AI 분석 결과
     * @return string 'APPROVED', 'REJECTED', 'PENDING'
     */
    public function process(int $rawDataId, array $analysis): string
    {
        $approvalConfig = $this->config->getAutoApprovalConfig();
        
        // 자동 승인 비활성화 시
        if (!$approvalConfig['enabled']) {
            return $this->markPending($rawDataId, '자동 승인 비활성화 - 수동 검토 필요');
        }
        
        $score = $analysis['relevance_score'];
        $isGenuine = $analysis['is_genuine'];
        $threshold = $approvalConfig['threshold'];
        
        // 판정 로직
        if (!$isGenuine) {
            return $this->reject($rawDataId, '가짜 또는 부적합한 정책사업');
        }
        
        if ($score >= $threshold) {
            return $this->approve($rawDataId, $analysis);
        }
        
        if ($score < 30) {
            return $this->reject($rawDataId, "관련성 낮음 (점수: {$score})");
        }
        
        // 30-79점: 수동 검토
        return $this->markPending($rawDataId, "수동 검토 필요 (점수: {$score})");
    }
    
    /**
     * 승인 처리
     * 
     * @param int $rawDataId policy_raw_data ID
     * @param array $analysis AI 분석 결과
     * @return string 'APPROVED'
     */
    private function approve(int $rawDataId, array $analysis): string
    {
        echo "        ✅ AUTO APPROVED\n";
        
        try {
            // 1. raw_data 상태 변경
            $this->db->execute(
                "UPDATE policy_raw_data SET status = 'approved', updated_at = NOW() WHERE id = ?",
                [$rawDataId]
            );
            
            // 2. policy_projects에 복사
            $rawData = $this->getRawData($rawDataId);
            if ($rawData) {
                $projectId = $this->createPolicyProject($rawData, $analysis);
                echo "        📝 Created project ID: {$projectId}\n";
            }
            
            // 3. 통계 업데이트
            $this->stats['approved']++;
            
            return 'APPROVED';
            
        } catch (\Exception $e) {
            echo "        ❌ Approval failed: " . $e->getMessage() . "\n";
            error_log("AutoApprovalEngine::approve error: " . $e->getMessage());
            return 'PENDING';
        }
    }
    
    /**
     * 거절 처리
     * 
     * @param int $rawDataId policy_raw_data ID
     * @param string $reason 거절 이유
     * @return string 'REJECTED'
     */
    private function reject(int $rawDataId, string $reason): string
    {
        echo "        ❌ AUTO REJECTED: {$reason}\n";
        
        try {
            $this->db->execute(
                "UPDATE policy_raw_data SET status = 'rejected', updated_at = NOW() WHERE id = ?",
                [$rawDataId]
            );
            
            $this->stats['rejected']++;
            
            return 'REJECTED';
            
        } catch (\Exception $e) {
            error_log("AutoApprovalEngine::reject error: " . $e->getMessage());
            return 'REJECTED';
        }
    }
    
    /**
     * 보류 처리 (수동 검토)
     * 
     * @param int $rawDataId policy_raw_data ID
     * @param string $reason 보류 이유
     * @return string 'PENDING'
     */
    private function markPending(int $rawDataId, string $reason): string
    {
        echo "        ⏳ PENDING: {$reason}\n";
        
        try {
            $this->db->execute(
                "UPDATE policy_raw_data SET status = 'analyzed', updated_at = NOW() WHERE id = ?",
                [$rawDataId]
            );
            
            $this->stats['pending']++;
            
            return 'PENDING';
            
        } catch (\Exception $e) {
            error_log("AutoApprovalEngine::markPending error: " . $e->getMessage());
            return 'PENDING';
        }
    }
    
    /**
     * policy_raw_data 가져오기
     * 
     * @param int $rawDataId ID
     * @return array|null 원본 데이터
     */
    private function getRawData(int $rawDataId): ?array
    {
        $result = $this->db->execute(
            "SELECT prd.*, ps.name as source_name 
             FROM policy_raw_data prd
             LEFT JOIN policy_sources ps ON prd.source_id = ps.id
             WHERE prd.id = ?",
            [$rawDataId]
        );
        
        return $result[0] ?? null;
    }
    
    /**
     * policy_projects 생성
     * 
     * @param array $rawData 원본 데이터
     * @param array $analysis AI 분석 결과
     * @return int 생성된 프로젝트 ID
     */
    private function createPolicyProject(array $rawData, array $analysis): int
    {
        // 마감일 처리
        $deadline = $analysis['deadline'] ?? null;
        if (!$deadline || !preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline)) {
            $deadline = date('Y-m-d', strtotime('+1 month'));
        }
        
        // 종료일 (마감일 + 6개월)
        $endDate = date('Y-m-d', strtotime($deadline . ' +6 months'));
        
        // 카테고리 ID (기본값 1, 실제로는 category 매핑 필요)
        $categoryId = 1;
        
        // policy_projects에 삽입
        $insertId = $this->db->table('policy_projects')->insert([
            'category_id' => $categoryId,
            'title' => $rawData['title'],
            'description' => $rawData['content'],
            'objectives' => $analysis['summary'] ?? mb_substr($rawData['content'], 0, 500),
            'start_date' => date('Y-m-d'),
            'end_date' => $endDate,
            'application_start' => date('Y-m-d'),
            'application_end' => $deadline,
            'contact_email' => $analysis['contact'] ?? 'admin@kaiba.kiam.kr',
            'status' => 'open',
            'source_type' => 'auto',
            'raw_data_id' => $rawData['id'],
            'created_by' => 1, // 시스템 관리자
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ]);
        
        return $insertId;
    }
    
    /**
     * 통계 가져오기
     * 
     * @return array 통계
     */
    public function getStats(): array
    {
        return $this->stats;
    }
    
    /**
     * 통계 초기화
     */
    public function resetStats(): void
    {
        $this->stats = [
            'approved' => 0,
            'rejected' => 0,
            'pending' => 0,
        ];
    }
}
