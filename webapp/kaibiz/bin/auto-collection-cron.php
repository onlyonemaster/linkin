#!/usr/bin/env php
<?php
/**
 * K-AIBA Auto Collection Cron Job
 * 매일 오전 9시 실행
 * 
 * Crontab 설정:
 * 0 9 * * * /usr/bin/php /var/www/webapp/kaibiz/bin/auto-collection-cron.php >> /var/www/webapp/kaibiz/storage/logs/cron.log 2>&1
 */

// 환경 설정
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/bootstrap.php';

use App\Services\AutoCollectionScheduler;

echo "========================================\n";
echo "K-AIBA 자동 수집 및 분석 작업 시작\n";
echo "시작 시간: " . date('Y-m-d H:i:s') . "\n";
echo "========================================\n\n";

try {
    $scheduler = new AutoCollectionScheduler();
    $result = $scheduler->runDailyJob();
    
    echo "\n========================================\n";
    echo "✅ 작업 완료!\n";
    echo "========================================\n";
    echo "수집 소스: " . count($result['collection']) . "개\n";
    echo "분석 항목: " . count($result['analysis']) . "개\n";
    echo "매칭 발견: " . ($result['pinmatching']['matches_found'] ?? 0) . "개\n";
    echo "SMS 발송: " . ($result['pinmatching']['sms_sent'] ?? 0) . "건\n";
    
    if (!empty($result['errors'])) {
        echo "\n⚠️ 오류:\n";
        foreach ($result['errors'] as $error) {
            echo "  - {$error}\n";
        }
    }
    
    echo "\n종료 시간: " . date('Y-m-d H:i:s') . "\n";
    echo "========================================\n";
    
    exit(0);
    
} catch (Exception $e) {
    echo "\n========================================\n";
    echo "❌ 치명적 오류 발생\n";
    echo "========================================\n";
    echo $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    
    exit(1);
}
