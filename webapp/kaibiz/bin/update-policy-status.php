#!/usr/bin/env php
<?php
/**
 * 정책사업 상태 업데이트 스크립트
 * 신청 기간이 지난 정책을 자동으로 마감 처리합니다.
 */

require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\Core\Database;

$db = new Database();

echo "====================================\n";
echo "정책사업 상태 업데이트\n";
echo "====================================\n\n";

$today = date('Y-m-d');

// 신청 기간이 지난 정책 조회
$expiredProjects = $db->table('policy_projects')
    ->where('status', 'open')
    ->where('application_end', '<', $today)
    ->get();

if (empty($expiredProjects)) {
    echo "✅ 마감 처리할 정책이 없습니다.\n";
    exit(0);
}

echo "📊 마감 대상: " . count($expiredProjects) . "건\n\n";

$closedCount = 0;

foreach ($expiredProjects as $index => $project) {
    $num = $index + 1;
    $total = count($expiredProjects);
    
    echo "[{$num}/{$total}] ID: {$project['id']} - " . mb_substr($project['title'], 0, 40) . "...\n";
    echo "  신청 마감일: {$project['application_end']}\n";
    
    try {
        // 상태를 closed로 변경
        $db->table('policy_projects')
            ->where('id', $project['id'])
            ->update([
                'status' => 'closed',
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        
        echo "  ✅ 마감 처리 완료\n";
        $closedCount++;
        
    } catch (Exception $e) {
        echo "  ❌ 마감 처리 실패: " . $e->getMessage() . "\n";
    }
    
    echo "\n";
}

echo "====================================\n";
echo "처리 완료\n";
echo "====================================\n";
echo "✅ 마감 처리: {$closedCount}건\n";
echo "📊 총 대상: " . count($expiredProjects) . "건\n";

echo "\n완료 시간: " . date('Y-m-d H:i:s') . "\n";
