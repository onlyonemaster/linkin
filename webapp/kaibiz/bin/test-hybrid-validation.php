#!/usr/bin/env php
<?php
/**
 * 하이브리드 검증 시스템 단독 테스트
 * 
 * 실제 정책사업 페이지 URL로 검증 시스템만 테스트
 * 
 * @author 아리
 * @date 2026-01-06
 */

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';
require_once BASE_PATH . '/app/Services/ContentCrawler.php';
require_once BASE_PATH . '/app/Services/PolicyPageValidator.php';

use App\Services\ConfigLoader;
use App\Services\ContentCrawler;
use App\Services\PolicyPageValidator;

echo "\n========================================\n";
echo "  하이브리드 검증 시스템 테스트\n";
echo "========================================\n\n";

// 설정 로드
$config = new ConfigLoader();
$config->load();

// 서비스 초기화
$validator = new PolicyPageValidator($config);
$crawler = new ContentCrawler($config, $validator);

// 테스트 URL들 (사용자가 제공한 실제 정책사업 페이지)
$testUrls = [
    [
        'url' => 'https://www.k-startup.go.kr/web/contents/bizpbanc-ongoing.do?pbancClssCd=PBC010&schM=view&pbancSn=175826',
        'name' => 'K-Startup 실제 정책사업 공고',
        'expect' => 'PASS'
    ],
    [
        'url' => 'https://www.k-startup.go.kr/web/contents/sup_bizField.do',
        'name' => 'K-Startup 사업분야 소개 (잘못된 페이지)',
        'expect' => 'FAIL'
    ],
    [
        'url' => 'https://www.k-startup.go.kr/web/contents/bizFieldIntroduce.do',
        'name' => 'K-Startup 사업분야 소개 2 (잘못된 페이지)',
        'expect' => 'FAIL'
    ],
];

// K-Startup 소스 정보 가져오기
$kstartupSource = null;
foreach ($config->getSources() as $source) {
    if ($source['name'] === 'K-Startup') {
        $kstartupSource = $source;
        break;
    }
}

echo "=== 테스트 대상: " . count($testUrls) . "개 URL ===\n\n";

$results = [];
$stats = ['pass' => 0, 'fail' => 0, 'error' => 0];

foreach ($testUrls as $idx => $test) {
    echo "[" . ($idx + 1) . "/" . count($testUrls) . "] {$test['name']}\n";
    echo "   URL: {$test['url']}\n";
    echo "   기대 결과: {$test['expect']}\n";
    
    // 크롤링 + 검증 (source 전달 필수!)
    $data = $crawler->fetch($test['url'], $kstartupSource);
    
    if ($data && $test['expect'] === 'PASS') {
        echo "   ✅ 정답! 통과\n";
        $stats['pass']++;
    } elseif (!$data && $test['expect'] === 'FAIL') {
        echo "   ✅ 정답! 거절\n";
        $stats['pass']++;
    } elseif ($data && $test['expect'] === 'FAIL') {
        echo "   ❌ 오답! 잘못된 페이지를 통과시킴\n";
        $stats['fail']++;
    } elseif (!$data && $test['expect'] === 'PASS') {
        echo "   ❌ 오답! 정상 페이지를 거절함\n";
        $stats['fail']++;
    } else {
        echo "   ⚠️ 오류 발생\n";
        $stats['error']++;
    }
    
    if ($data) {
        echo "   제목: {$data['title']}\n";
        echo "   길이: " . number_format($data['length']) . "자\n";
        if (isset($data['validation'])) {
            echo "   검증 Stage: {$data['validation']['stage']}\n";
            echo "   신뢰도: {$data['validation']['confidence']}%\n";
            echo "   이유: {$data['validation']['reason']}\n";
        }
    }
    
    echo "\n";
}

echo "========================================\n";
echo "✅ 테스트 완료!\n";
echo "========================================\n";
echo "통과: {$stats['pass']}개\n";
echo "실패: {$stats['fail']}개\n";
echo "오류: {$stats['error']}개\n";
echo "정확도: " . round($stats['pass'] / count($testUrls) * 100, 1) . "%\n";
echo "========================================\n";
