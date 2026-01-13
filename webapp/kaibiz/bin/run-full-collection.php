#!/usr/bin/env php
<?php
/**
 * 전체 정책사업 수집 실행 스크립트
 * 
 * 35개 소스에서 소스당 최대 3건 수집 (총 최대 105건)
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 */

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';
require_once BASE_PATH . '/app/Services/AISearchEngine.php';
require_once BASE_PATH . '/app/Services/ContentCrawler.php';
require_once BASE_PATH . '/app/Services/PolicyPageValidator.php';
require_once BASE_PATH . '/app/Services/PolicyAnalyzer.php';
require_once BASE_PATH . '/app/Services/AutoApprovalEngine.php';
require_once BASE_PATH . '/app/Services/MasterCollector.php';

use App\Services\ConfigLoader;
use App\Services\MasterCollector;

echo "\n" . str_repeat('=', 100) . "\n";
echo "정책사업 전체 수집 시작\n";
echo str_repeat('=', 100) . "\n\n";

try {
    // ConfigLoader 초기화
    $config = new ConfigLoader();
    $config->load();
    
    // MasterCollector 초기화
    $collector = new MasterCollector($config);
    
    echo "🎯 수집 목표: 35개 소스 × 3건 = 최대 105건\n";
    echo "⏱️  예상 소요 시간: 1-2시간\n";
    echo "📊 수집 모드: 하이브리드 검증 (URL 패턴 + HTML 구조)\n\n";
    
    $startTime = microtime(true);
    
    // 전체 수집 실행
    $stats = $collector->run();
    
    $endTime = microtime(true);
    $duration = round($endTime - $startTime, 2);
    
    // 최종 통계 (run()에서 반환된 stats 사용)
    
    echo "\n" . str_repeat('=', 100) . "\n";
    echo "수집 완료\n";
    echo str_repeat('=', 100) . "\n\n";
    
    echo "⏱️  소요 시간: {$duration}초 (" . round($duration / 60, 1) . "분)\n";
    echo "📊 처리된 소스: {$stats['sources_processed']}/{$stats['sources_total']}\n";
    echo "🔍 검색된 항목: {$stats['items_searched']}건\n";
    echo "📥 수집된 항목: {$stats['items_fetched']}건\n";
    echo "🧪 분석된 항목: {$stats['items_analyzed']}건\n";
    echo "✅ 승인된 항목: {$stats['items_approved']}건\n";
    echo "❌ 거절된 항목: {$stats['items_rejected']}건\n";
    echo "⏳ 보류된 항목: {$stats['items_pending']}건\n";
    
    $approvalRate = $stats['items_analyzed'] > 0 
        ? round(($stats['items_approved'] / $stats['items_analyzed']) * 100, 1)
        : 0;
    
    echo "\n📈 승인율: {$approvalRate}%\n";
    
    if ($approvalRate >= 80) {
        echo "🎉 우수: 수집 품질이 매우 높습니다!\n";
    } elseif ($approvalRate >= 50) {
        echo "✅ 양호: 수집 품질이 양호합니다.\n";
    } else {
        echo "⚠️  개선 필요: URL 패턴을 조정하세요.\n";
    }
    
    echo "\n" . str_repeat('=', 100) . "\n";
    echo "다음 단계:\n";
    echo "1. 관리자 페이지에서 결과 확인: https://kaiba.kiam.kr/admin/policy-projects\n";
    echo "2. 승인된 정책사업 확인: https://kaiba.kiam.kr/admin/policy-analysis\n";
    echo "3. 수집 로그 확인: storage/logs/\n";
    echo str_repeat('=', 100) . "\n\n";
    
} catch (\Exception $e) {
    echo "\n❌ 오류 발생: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
