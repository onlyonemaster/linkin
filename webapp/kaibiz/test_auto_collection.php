<?php
/**
 * 자동 수집 시스템 간단 테스트
 */
require_once 'config/bootstrap.php';

echo "========================================\n";
echo "자동 수집 시스템 테스트\n";
echo "========================================\n\n";

// 1. 데이터베이스 테이블 확인
echo "1. 테이블 확인...\n";
$db = new PDO("mysql:host=127.0.0.1;dbname=kaibizdb", "root", "onlyOpen12dbdb");
$tables = ['policy_sources', 'policy_raw_data', 'policy_analysis_results', 'pinmatching_applications'];
foreach ($tables as $table) {
    $result = $db->query("SELECT COUNT(*) as cnt FROM $table")->fetch();
    echo "  - {$table}: {$result['cnt']}개\n";
}

// 2. 정책 소스 확인
echo "\n2. 정책 소스 목록:\n";
$sources = $db->query("SELECT id, name, type, is_active FROM policy_sources")->fetchAll();
foreach ($sources as $source) {
    $status = $source['is_active'] ? '✅' : '❌';
    echo "  {$status} [{$source['id']}] {$source['name']} ({$source['type']})\n";
}

// 3. 최근 수집 로그
echo "\n3. 최근 수집 로그:\n";
$logs = $db->query("SELECT * FROM policy_collection_logs ORDER BY collected_at DESC LIMIT 5")->fetchAll();
if (empty($logs)) {
    echo "  (로그 없음)\n";
} else {
    foreach ($logs as $log) {
        echo "  [{$log['status']}] {$log['items_new']}개 수집 ({$log['collected_at']})\n";
    }
}

echo "\n========================================\n";
echo "✅ 테스트 완료!\n";
echo "========================================\n";
