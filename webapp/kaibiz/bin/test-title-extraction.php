#!/usr/bin/env php
<?php
/**
 * ContentCrawler 제목 추출 테스트
 */

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/bootstrap.php';

use App\Services\ConfigLoader;
use App\Services\ContentCrawler;
use App\Services\PolicyPageValidator;

echo "========================================\n";
echo "🧪 ContentCrawler 제목 추출 테스트\n";
echo "========================================\n\n";

$config = new ConfigLoader();
$validator = new PolicyPageValidator($config);
$crawler = new ContentCrawler($config, $validator);

// 테스트 URL (기업마당 - 보류된 항목)
$testUrl = 'https://www.bizinfo.go.kr/web/lay1/bbs/S1T122C128/AS/74/view.do?pblancId=PBLN_000000000117122';

echo "테스트 URL: {$testUrl}\n\n";
echo "크롤링 중...\n";

$result = $crawler->fetch($testUrl, null);

if ($result) {
    echo "\n✅ 크롤링 성공!\n\n";
    echo "제목: {$result['title']}\n";
    echo "내용 길이: " . $result['length'] . "자\n";
    echo "수집 시각: {$result['fetched_at']}\n";
    echo "\n내용 샘플 (처음 500자):\n";
    echo "---\n";
    echo mb_substr($result['content'], 0, 500);
    echo "\n---\n";
} else {
    echo "\n❌ 크롤링 실패\n";
}
