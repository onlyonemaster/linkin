#!/usr/bin/env php
<?php
/**
 * 단일 페이지 제목 추출 테스트
 */

define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/bootstrap.php';

use App\Services\ConfigLoader;
use App\Services\ContentCrawler;
use App\Services\PolicyPageValidator;

// 설정 로드
$config = new ConfigLoader();
$validator = new PolicyPageValidator($config);
$crawler = new ContentCrawler($config, $validator);

// 테스트 URL
$testUrl = 'https://www.bizinfo.go.kr/web/lay1/bbs/S1T122C128/AS/74/view.do?pblancId=PBLN_000000000117122';

echo "========================================\n";
echo "🧪 단일 페이지 제목 추출 테스트\n";
echo "========================================\n\n";
echo "📋 테스트 URL: {$testUrl}\n\n";

// 크롤링 (소스 정보 없이)
$result = $crawler->fetch($testUrl);

if ($result) {
    echo "\n========================================\n";
    echo "✅ 크롤링 성공!\n";
    echo "========================================\n\n";
    
    echo "📝 제목: {$result['title']}\n\n";
    echo "📊 내용 길이: " . number_format($result['length']) . " 자\n";
    echo "🕐 수집 시각: {$result['fetched_at']}\n\n";
    
    if (!empty($result['title'])) {
        echo "✅ 제목 추출 성공!\n";
    } else {
        echo "❌ 제목 추출 실패 (빈 제목)\n";
    }
} else {
    echo "\n❌ 크롤링 실패\n";
}

echo "\n";
