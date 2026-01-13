#!/usr/bin/env php
<?php
/**
 * K-AIBA Platform - 테스트 수집 (각 소스당 1개씩)
 * 버그 수정 후 검증용
 */

require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\ConfigLoader;
use App\Services\AISearchEngine;
use App\Services\ContentCrawler;
use App\Services\Core\Database;

$db = new Database();
$config = new ConfigLoader();
$searchEngine = new AISearchEngine($config);
$crawler = new ContentCrawler($config);

echo "===================================================================\n";
echo "테스트 수집 시작 (각 소스당 1개씩)\n";
echo "===================================================================\n\n";

// 활성 소스 조회
$sources = $config->getSources();
echo "활성 소스: " . count($sources) . "개\n\n";

$results = [
    'total_sources' => count($sources),
    'success' => 0,
    'failed' => 0,
    'html_saved' => 0,
    'title_extracted' => 0,
    'details' => []
];

foreach ($sources as $i => $source) {
    echo sprintf("[%2d/%2d] %s\n", $i+1, count($sources), $source['name']);
    
    $detail = [
        'source' => $source['name'],
        'searched' => 0,
        'html_saved' => false,
        'title_extracted' => false,
        'title' => '',
        'html_size' => 0,
        'error' => null
    ];
    
    try {
        // 1. AI 검색 (1개만)
        $searchResults = $searchEngine->search($source, 1);
        $detail['searched'] = count($searchResults);
        
        if (empty($searchResults)) {
            echo "  ⚠️  검색 결과 없음\n";
            $detail['error'] = '검색 결과 없음';
            $results['failed']++;
            $results['details'][] = $detail;
            continue;
        }
        
        $item = $searchResults[0];
        echo "  🔍 검색: {$item['title']}\n";
        
        // 2. 콘텐츠 크롤링 (HTML 포함)
        $content = $crawler->fetch($item['url'], $source);
        
        if (!$content) {
            echo "  ❌ 크롤링 실패\n";
            $detail['error'] = '크롤링 실패';
            $results['failed']++;
            $results['details'][] = $detail;
            continue;
        }
        
        // 3. HTML 저장 여부 확인
        if (!empty($content['html'])) {
            $detail['html_saved'] = true;
            $detail['html_size'] = strlen($content['html']);
            $results['html_saved']++;
            echo "  ✅ HTML 저장: " . round($detail['html_size']/1024, 1) . "KB\n";
        } else {
            echo "  ❌ HTML 없음\n";
        }
        
        // 4. 제목 추출 여부 확인
        if (!empty($content['title'])) {
            $detail['title_extracted'] = true;
            $detail['title'] = mb_substr($content['title'], 0, 60);
            $results['title_extracted']++;
            echo "  ✅ 제목: {$detail['title']}\n";
        } else {
            echo "  ❌ 제목 없음\n";
        }
        
        $results['success']++;
        
    } catch (Exception $e) {
        echo "  ❌ 오류: " . $e->getMessage() . "\n";
        $detail['error'] = $e->getMessage();
        $results['failed']++;
    }
    
    $results['details'][] = $detail;
    echo "\n";
}

echo "\n===================================================================\n";
echo "테스트 수집 완료\n";
echo "===================================================================\n\n";

echo "총 소스: {$results['total_sources']}개\n";
echo "성공: {$results['success']}개\n";
echo "실패: {$results['failed']}개\n";
echo "HTML 저장: {$results['html_saved']}개 (" . round($results['html_saved']/$results['total_sources']*100, 1) . "%)\n";
echo "제목 추출: {$results['title_extracted']}개 (" . round($results['title_extracted']/$results['total_sources']*100, 1) . "%)\n\n";

// 결과를 JSON으로 저장
$resultFile = __DIR__ . '/../storage/logs/test_collection_' . date('Ymd_His') . '.json';
file_put_contents($resultFile, json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
echo "결과 저장: $resultFile\n";
