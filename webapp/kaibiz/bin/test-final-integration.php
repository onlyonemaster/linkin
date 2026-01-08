#!/usr/bin/env php
<?php
/**
 * 최종 통합 테스트: Phase 5-7 완성 검증
 * 
 * K-Startup 소스로 전체 흐름 테스트:
 * 1. PolicyListFinder로 리스트 페이지 발견
 * 2. AISearchEngine으로 상세 링크 추출
 * 3. PolicyPageValidator로 하이브리드 검증
 * 4. PolicyAnalyzer로 AI 분석
 * 5. AutoApprovalEngine으로 자동 승인
 * 
 * @author 아리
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

echo "\n";
echo "========================================\n";
echo "  Phase 5-7 최종 통합 테스트\n";
echo "========================================\n\n";

try {
    // MasterCollector 생성
    $collector = new \App\Services\MasterCollector();
    
    echo "✅ MasterCollector 초기화 완료\n";
    echo "   - ConfigLoader ✅\n";
    echo "   - PolicyPageValidator ✅ (신규)\n";
    echo "   - AISearchEngine ✅\n";
    echo "   - ContentCrawler ✅ (하이브리드 검증 통합)\n";
    echo "   - PolicyAnalyzer ✅\n";
    echo "   - AutoApprovalEngine ✅\n\n";
    
    echo "========================================\n";
    echo "🚀 전체 수집 프로세스 시작\n";
    echo "========================================\n\n";
    
    // 수집 실행
    $results = $collector->run();
    
    echo "\n========================================\n";
    echo "✅ 수집 완료!\n";
    echo "========================================\n\n";
    
    // 결과 출력
    echo "📊 수집 통계:\n";
    echo "   소스 처리: {$results['sources_processed']}/{$results['sources_total']}개\n";
    echo "   검색 항목: {$results['items_searched']}개\n";
    echo "   수집 완료: {$results['items_fetched']}개\n";
    echo "   AI 분석: {$results['items_analyzed']}개\n";
    echo "   자동 승인: {$results['items_approved']}개 ✅\n";
    echo "   자동 거절: {$results['items_rejected']}개 ❌\n";
    echo "   수동 검토: {$results['items_pending']}개 ⏳\n";
    echo "   중복 제외: {$results['items_duplicate']}개\n\n";
    
    // 성공률 계산
    if ($results['items_searched'] > 0) {
        $successRate = round($results['items_fetched'] / $results['items_searched'] * 100, 1);
        echo "📈 성공률: {$successRate}%\n";
    }
    
    if ($results['items_analyzed'] > 0) {
        $approvalRate = round($results['items_approved'] / $results['items_analyzed'] * 100, 1);
        echo "📈 승인률: {$approvalRate}%\n";
    }
    
    echo "\n";
    
    // 오류가 있으면 출력
    if (!empty($results['errors'])) {
        echo "⚠️  발생한 오류:\n";
        foreach ($results['errors'] as $error) {
            echo "   - {$error}\n";
        }
        echo "\n";
    }
    
    // 상세 정보
    if (!empty($results['details'])) {
        echo "📋 상세 정보:\n";
        foreach ($results['details'] as $detail) {
            echo "   {$detail}\n";
        }
        echo "\n";
    }
    
    echo "========================================\n";
    echo "💡 다음 단계:\n";
    echo "   1. 관리자 페이지 확인: https://kaiba.kiam.kr/admin/policy-projects\n";
    echo "   2. 수집 로그 확인: tail -f storage/logs/ai-collection.log\n";
    echo "   3. 35개 소스 전체 실행\n";
    echo "   4. 자동 크론 설정\n";
    echo "========================================\n";
    
} catch (\Exception $e) {
    echo "\n❌ 오류 발생:\n";
    echo $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
