#!/usr/bin/env php
<?php
/**
 * 하이브리드 수집 시스템 테스트
 * 
 * policy_list_url을 사용하여 상세 페이지 링크를 추출하고
 * 하이브리드 검증(URL + HTML + AI)으로 품질을 확보합니다.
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

use App\Services\ConfigLoader;
use App\Services\AISearchEngine;
use App\Services\ContentCrawler;
use App\Services\PolicyPageValidator;

echo "\n";
echo "========================================\n";
echo "  하이브리드 수집 시스템 테스트\n";
echo "========================================\n\n";

// 설정 로드
$config = new ConfigLoader();
$config->load();

// 서비스 초기화
$validator = new PolicyPageValidator($config);
$searchEngine = new AISearchEngine($config);
$crawler = new ContentCrawler($config, $validator); // Validator 전달

echo "=== 1단계: 테스트 소스 선택 ===\n";
$sources = $config->getSources();

// K-Startup만 테스트
$testSource = null;
foreach ($sources as $source) {
    if ($source['name'] === 'K-Startup') {
        $testSource = $source;
        break;
    }
}

if (!$testSource) {
    die("❌ K-Startup 소스를 찾을 수 없습니다.\n");
}

echo "소스: {$testSource['name']}\n";
echo "메인 URL: {$testSource['url']}\n";
echo "리스트 URL: " . ($testSource['policy_list_url'] ?? '없음') . "\n";
echo "신뢰도: {$testSource['list_url_confidence']}%\n\n";

if (empty($testSource['policy_list_url'])) {
    die("❌ policy_list_url이 설정되지 않았습니다.\n");
}

echo "=== 2단계: 상세 페이지 링크 추출 ===\n";
$results = $searchEngine->search($testSource);

if (empty($results)) {
    die("❌ 링크를 찾을 수 없습니다.\n");
}

echo "✅ 추출된 링크: " . count($results) . "개\n\n";

// 최대 3개만 테스트
$testLimit = min(3, count($results));
echo "=== 3단계: 하이브리드 검증 + 수집 (최대 {$testLimit}개) ===\n\n";

$collected = [];
$stats = [
    'total' => 0,
    'validated' => 0,
    'rejected' => 0,
    'stage1_pass' => 0,
    'stage2_pass' => 0,
    'stage3_pass' => 0,
];

for ($i = 0; $i < $testLimit; $i++) {
    $result = $results[$i];
    $stats['total']++;
    
    echo "[" . ($i + 1) . "/{$testLimit}] {$result['title']}\n";
    echo "   URL: {$result['url']}\n";
    
    // 수집 (하이브리드 검증 포함)
    $data = $crawler->fetch($result['url'], $testSource);
    
    if ($data) {
        $stats['validated']++;
        $collected[] = array_merge($result, $data);
        
        // 검증 단계별 통계
        if (isset($data['validation'])) {
            $stage = $data['validation']['stage'];
            $stats["stage{$stage}_pass"]++;
        }
        
        echo "   ✅ 수집 성공\n";
        echo "   제목: {$data['title']}\n";
        echo "   길이: " . number_format($data['length']) . "자\n";
        if (isset($data['validation'])) {
            echo "   검증: Stage {$data['validation']['stage']}, {$data['validation']['confidence']}%\n";
            echo "   이유: {$data['validation']['reason']}\n";
        }
    } else {
        $stats['rejected']++;
        echo "   ❌ 수집 실패\n";
    }
    
    echo "\n";
}

echo "========================================\n";
echo "✅ 테스트 완료!\n";
echo "========================================\n";
echo "전체: {$stats['total']}개\n";
echo "통과: {$stats['validated']}개 (" . round($stats['validated'] / $stats['total'] * 100, 1) . "%)\n";
echo "거절: {$stats['rejected']}개 (" . round($stats['rejected'] / $stats['total'] * 100, 1) . "%)\n";
echo "\n";
echo "검증 단계별 통과:\n";
echo "  - Stage 1 (URL 패턴): {$stats['stage1_pass']}개\n";
echo "  - Stage 2 (HTML 구조): {$stats['stage2_pass']}개\n";
echo "  - Stage 3 (AI 판단): {$stats['stage3_pass']}개\n";
echo "\n";

if (!empty($collected)) {
    echo "=== 수집된 데이터 미리보기 ===\n";
    foreach ($collected as $idx => $item) {
        echo "[" . ($idx + 1) . "] {$item['title']}\n";
        echo "    URL: {$item['url']}\n";
        echo "    길이: " . number_format($item['length']) . "자\n";
        echo "    내용 미리보기: " . mb_substr($item['content'], 0, 100) . "...\n\n";
    }
}

echo "========================================\n";
echo "💡 다음 단계:\n";
echo "   1. DB 저장 테스트\n";
echo "   2. AI 분석 실행\n";
echo "   3. 자동 승인 테스트\n";
echo "   4. 35개 전체 소스 실행\n";
echo "========================================\n";
