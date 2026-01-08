#!/usr/bin/env php
<?php
define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';
require_once BASE_PATH . '/app/Services/ContentCrawler.php';
require_once BASE_PATH . '/app/Services/PolicyListFinder.php';

use App\Services\ConfigLoader;
use App\Services\ContentCrawler;
use App\Services\PolicyListFinder;

echo "\n🧪 PolicyListFinder 테스트 (K-Startup)\n\n";

$config = new ConfigLoader();
$config->load();

$crawler = new ContentCrawler($config);
$finder = new PolicyListFinder($config, $crawler);

// K-Startup 소스 찾기
$kstartup = null;
foreach ($config->getSources() as $source) {
    if ($source['name'] === 'K-Startup') {
        $kstartup = $source;
        break;
    }
}

if (!$kstartup) {
    die("❌ K-Startup 소스를 찾을 수 없습니다.\n");
}

echo "소스: {$kstartup['name']}\n";
echo "URL: {$kstartup['url']}\n\n";

$result = $finder->findPolicyListPage($kstartup);

if ($result) {
    echo "\n✅ 성공!\n";
    echo "URL: {$result['url']}\n";
    echo "신뢰도: {$result['confidence']}%\n";
    echo "이유: {$result['reason']}\n";
} else {
    echo "\n❌ 실패!\n";
}
