#!/usr/bin/env php
<?php
/**
 * DeepSeek LinkExtractor 테스트
 * 
 * 3개 소스로 테스트: 중소벤처기업부, K-Startup, NIPA
 * 
 * @author 아리
 * @date 2026-01-06
 */

require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\ConfigLoader;
use App\Services\DeepSeekLinkExtractor;
use App\Services\ContentCrawler;
use App\Services\PolicyPageValidator;

echo "========================================\n";
echo "🧪 DeepSeek LinkExtractor 테스트\n";
echo "========================================\n\n";

// 설정 로드
$config = new ConfigLoader();
$config->load();

// 컴포넌트 초기화
$validator = new PolicyPageValidator($config);
$crawler = new ContentCrawler($config, $validator);
$linkExtractor = new DeepSeekLinkExtractor($config);

// 테스트할 소스 (3개)
$testSources = ['중소벤처기업부', 'K-Startup', 'NIPA (정보통신산업진흥원)'];

$sources = $config->getSources();
$filteredSources = array_filter($sources, function($source) use ($testSources) {
    return in_array($source['name'], $testSources);
});

if (count($filteredSources) < 3) {
    echo "❌ 테스트 소스를 찾을 수 없습니다.\n";
    exit(1);
}

$totalSuccess = 0;
$totalFailed = 0;

foreach ($filteredSources as $source) {
    echo "\n━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    echo "📋 소스: {$source['name']}\n";
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
    
    $listUrl = $source['policy_list_url'] ?? null;
    
    if (empty($listUrl)) {
        echo "⚠️  policy_list_url 없음 (스킵)\n";
        $totalFailed++;
        continue;
    }
    
    echo "🔗 리스트 URL: {$listUrl}\n";
    
    // 1. 리스트 페이지 크롤링
    echo "\n1️⃣  리스트 페이지 크롤링...\n";
    $listPage = $crawler->fetch($listUrl, $source);
    
    if (!$listPage) {
        echo "❌ 크롤링 실패\n";
        $totalFailed++;
        continue;
    }
    
    echo "✅ 크롤링 완료\n";
    echo "   - HTML 길이: " . number_format(strlen($listPage['html'])) . " chars\n";
    echo "   - 텍스트 길이: " . number_format($listPage['length']) . " chars\n";
    
    // 2. DeepSeek AI로 링크 추출
    echo "\n2️⃣  DeepSeek AI 링크 추출...\n";
    
    $startTime = microtime(true);
    $links = $linkExtractor->extractLinks($listPage['html'], $source);
    $elapsed = microtime(true) - $startTime;
    
    echo "✅ 링크 추출 완료\n";
    echo "   - 추출된 링크: " . count($links) . "개\n";
    echo "   - 소요 시간: " . number_format($elapsed, 2) . "초\n";
    
    if (empty($links)) {
        echo "⚠️  추출된 링크 없음\n";
        $totalFailed++;
        continue;
    }
    
    // 3. 링크 샘플 출력
    echo "\n3️⃣  추출된 링크 샘플 (최대 5개):\n";
    $samples = array_slice($links, 0, 5);
    foreach ($samples as $i => $link) {
        echo "   [" . ($i + 1) . "] {$link}\n";
    }
    
    $totalSuccess++;
}

// 최종 결과
echo "\n========================================\n";
echo "📊 테스트 결과\n";
echo "========================================\n";
echo "성공: {$totalSuccess}개\n";
echo "실패: {$totalFailed}개\n";
echo "========================================\n";

exit($totalFailed > 0 ? 1 : 0);
