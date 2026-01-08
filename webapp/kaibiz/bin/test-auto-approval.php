#!/usr/bin/env php
<?php
/**
 * 자동 승인 테스트 스크립트
 * 
 * policy_analysis_results의 데이터를 자동 승인/거절하여
 * policy_projects에 저장합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 */

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';
require_once BASE_PATH . '/app/Services/AutoApprovalEngine.php';

use App\Services\ConfigLoader;
use App\Services\AutoApprovalEngine;
use App\Services\Core\Database;

echo "========================================\n";
echo "✅ 자동 승인 테스트\n";
echo "========================================\n\n";

// 설정 로드
$config = new ConfigLoader();
$config->load();
$db = new Database();
$approval = new AutoApprovalEngine($config, $db);

// 자동 승인 설정 확인
$approvalConfig = $config->getAutoApprovalConfig();
echo "📊 자동 승인 설정:\n";
echo "   활성화: " . ($approvalConfig['enabled'] ? 'Yes' : 'No') . "\n";
echo "   임계값: {$approvalConfig['threshold']}점\n\n";

// 승인/거절 대상 조회
$results = $db->execute("
    SELECT 
        par.*,
        prd.id as raw_id,
        prd.status as raw_status
    FROM policy_analysis_results par
    JOIN policy_raw_data prd ON par.raw_data_id = prd.id
    WHERE prd.status = 'analyzed'
    ORDER BY par.id
");

if (empty($results)) {
    echo "❌ 처리할 데이터가 없습니다.\n\n";
    exit(1);
}

echo "📋 처리 대상: " . count($results) . "개\n\n";

// 통계
$stats = [
    'total' => count($results),
    'approved' => 0,
    'rejected' => 0,
    'pending' => 0,
];

// 각 데이터 처리
foreach ($results as $index => $result) {
    $num = $index + 1;
    $rawDataId = $result['raw_data_id'];
    $score = $result['relevance_score'];
    $genuine = $result['is_genuine'];
    
    echo "[{$num}/{$stats['total']}] Raw ID={$rawDataId}\n";
    echo "   진위: " . ($genuine ? 'Yes' : 'No') . "\n";
    echo "   점수: {$score}/100\n";
    
    try {
        // 분석 결과 배열 생성
        $analysis = [
            'is_genuine' => $genuine,
            'relevance_score' => $score,
            'category' => $result['category'],
            'support_type' => $result['support_type'],
            'budget' => $result['budget'],
            'deadline' => $result['deadline'],
            'eligibility' => $result['eligibility'],
            'contact' => $result['contact'],
            'summary' => $result['summary'],
            'reason' => $result['reason'],
            'keywords' => json_decode($result['keywords'] ?? '[]', true),
        ];
        
        // 자동 판정 실행
        $decision = $approval->process($rawDataId, $analysis);
        
        switch ($decision) {
            case 'APPROVED':
                $stats['approved']++;
                echo "   ✅ 승인 (policy_projects에 추가됨)\n\n";
                break;
                
            case 'REJECTED':
                $stats['rejected']++;
                echo "   ❌ 거절\n\n";
                break;
                
            case 'PENDING':
                $stats['pending']++;
                echo "   ⏳ 보류 (수동 검토 필요)\n\n";
                break;
        }
        
    } catch (\Exception $e) {
        echo "   ❌ 오류: " . $e->getMessage() . "\n\n";
    }
}

// 최종 통계
echo "========================================\n";
echo "✅ 자동 승인 완료!\n";
echo "========================================\n";
echo "전체: {$stats['total']}개\n";
echo "승인: {$stats['approved']}개 ✅\n";
echo "거절: {$stats['rejected']}개 ❌\n";
echo "보류: {$stats['pending']}개 ⏳\n";
echo "========================================\n\n";

// policy_projects 확인
$projectCount = $db->execute("SELECT COUNT(*) as count FROM policy_projects")[0]['count'] ?? 0;
echo "📊 Policy Projects: {$projectCount}개\n\n";

echo "💡 다음 단계:\n";
echo "   1. 관리자 페이지 확인: https://kaiba.kiam.kr/admin/policy-projects\n";
echo "   2. 승인된 정책 확인: https://kaiba.kiam.kr/admin/policy-collection\n\n";

exit(0);
