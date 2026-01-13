<?php

namespace App\Services;

use App\Services\Core\Database;
use App\Services\PolicyCollector;
use App\Services\AIAnalyzer;
use Exception;

/**
 * 자동 수집 및 분석 작업 스케줄러
 * Phase 2-3: Cron Job Handler
 */
class AutoCollectionScheduler
{
    private Database $db;
    private PolicyCollector $collector;
    private AIAnalyzer $analyzer;
    
    public function __construct()
    {
        $this->db = new Database();
        $this->collector = new PolicyCollector();
        $this->analyzer = new AIAnalyzer();
    }

    /**
     * 메인 크론 작업 실행
     */
    public function runDailyJob(): array
    {
        $result = [
            'start_time' => date('Y-m-d H:i:s'),
            'collection' => [],
            'analysis' => [],
            'pinmatching' => [],
            'errors' => []
        ];

        try {
            // Step 1: 데이터 수집
            echo "🔍 정책사업 수집 시작...\n";
            $result['collection'] = $this->collector->collectAll();
            echo "✅ 수집 완료: " . count($result['collection']) . "개 소스\n";

            // Step 2: AI 분석
            echo "\n🤖 AI 분석 시작...\n";
            $result['analysis'] = $this->analyzer->analyzeAllPending();
            echo "✅ 분석 완료: " . count($result['analysis']) . "개 항목\n";

            // Step 3: 핀매칭 실행
            echo "\n🎯 핀매칭 시작...\n";
            $result['pinmatching'] = $this->runPinMatching();
            echo "✅ 핀매칭 완료: {$result['pinmatching']['matches_found']}개 매칭\n";

        } catch (Exception $e) {
            $result['errors'][] = $e->getMessage();
            echo "❌ 오류 발생: " . $e->getMessage() . "\n";
        }

        $result['end_time'] = date('Y-m-d H:i:s');
        
        return $result;
    }

    /**
     * 핀매칭 실행
     */
    private function runPinMatching(): array
    {
        // 활성화된 신청 가져오기
        $applications = $this->db->query(
            "SELECT * FROM pinmatching_applications 
             WHERE status = 'active' 
             AND (last_matched_at IS NULL OR DATE(last_matched_at) < CURDATE())"
        )->fetchAll();

        // 최근 승인된 정책사업 가져오기
        $policies = $this->db->query(
            "SELECT * FROM policy_projects 
             WHERE status = 'open' 
             AND deadline_date >= CURDATE() 
             ORDER BY created_at DESC 
             LIMIT 50"
        )->fetchAll();

        $matchesFound = 0;
        $smsSent = 0;

        foreach ($applications as $app) {
            $matches = [];
            
            foreach ($policies as $policy) {
                // AI 매칭 점수 계산
                $score = $this->analyzer->calculatePinMatchingScore($app, $policy);
                
                if ($score >= 70) {  // 70점 이상만 매칭
                    $matches[] = [
                        'policy_id' => $policy['id'],
                        'score' => $score,
                        'title' => $policy['title']
                    ];
                }
            }

            if (!empty($matches)) {
                // 매칭 결과 저장 및 SMS 발송
                $this->saveAndSendMatches($app, $matches);
                $matchesFound += count($matches);
                $smsSent++;
                
                // 마지막 매칭 시간 업데이트
                $this->db->query(
                    "UPDATE pinmatching_applications 
                     SET last_matched_at = NOW(), match_count = match_count + ? 
                     WHERE id = ?",
                    [count($matches), $app['id']]
                );
            }
        }

        return [
            'applications_processed' => count($applications),
            'matches_found' => $matchesFound,
            'sms_sent' => $smsSent
        ];
    }

    /**
     * 매칭 결과 저장 및 SMS 발송
     */
    private function saveAndSendMatches(array $application, array $matches): void
    {
        $message = "[K-AIBA] {$application['company_name']}님께 맞는 정책사업 " . count($matches) . "건이 발견되었습니다!\n\n";
        
        foreach (array_slice($matches, 0, 3) as $i => $match) {
            $message .= ($i + 1) . ". {$match['title']} (매칭도: {$match['score']}%)\n";
            
            // 매칭 결과 저장
            $this->db->query(
                "INSERT INTO pinmatching_results 
                 (application_id, policy_project_id, match_score, match_reason, status) 
                 VALUES (?, ?, ?, ?, 'pending')",
                [
                    $application['id'],
                    $match['policy_id'],
                    $match['score'],
                    "AI 자동 매칭"
                ]
            );
        }
        
        $message .= "\n자세한 내용은 K-AIBA 사이트에서 확인하세요: https://kaiba.kiam.kr";
        
        // SMS 발송 (실제 발송은 SMS 서비스 연동 필요)
        $this->sendSMS($application['contact_phone'], $message, $application['user_id'], $application['id']);
    }

    /**
     * SMS 발송 (로그만 기록, 실제 발송은 Phase 5에서 구현)
     */
    private function sendSMS(string $phone, string $message, int $userId, int $referenceId): void
    {
        $this->db->query(
            "INSERT INTO sms_logs 
             (user_id, phone_number, message, type, reference_id, status, sent_at) 
             VALUES (?, ?, ?, 'pinmatching', ?, 'sent', NOW())",
            [$userId, $phone, $message, $referenceId]
        );
    }
}
