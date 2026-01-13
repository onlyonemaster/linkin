#!/usr/bin/env php
<?php
/**
 * PolicyListFinder 테스트 및 35개 소스 리스트 페이지 자동 발견
 * 
 * @author 아리
 * @date 2026-01-06
 */

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';
require_once BASE_PATH . '/app/Services/ContentCrawler.php';
require_once BASE_PATH . '/app/Services/PolicyListFinder.php';

use App\Services\ConfigLoader;
use App\Services\ContentCrawler;
use App\Services\PolicyListFinder;

echo "\n========================================\n";
echo "  정책사업 리스트 페이지 자동 발견\n";
echo "========================================\n\n";

// 설정 로드
$config = new ConfigLoader();
$config->load();

// 서비스 초기화
$crawler = new ContentCrawler($config);
$finder = new PolicyListFinder($config, $crawler);

// DB 연결
$db = new \App\Services\Core\Database();

// 소스 가져오기
$sources = $config->getSources();

echo "=== 대상 소스: " . count($sources) . "개 ===\n\n";

// 통계
$stats = [
    'total' => 0,
    'already_found' => 0,
    'found' => 0,
    'not_found' => 0,
    'error' => 0,
];

// 이미 발견된 소스 건너뛰기 옵션
$skipExisting = true;

foreach ($sources as $source) {
    $stats['total']++;
    
    echo "[{$stats['total']}/" . count($sources) . "] {$source['name']}\n";
    echo "   URL: {$source['url']}\n";
    
    // 이미 발견되었으면 스킵
    if ($skipExisting && !empty($source['policy_list_url'])) {
        echo "   ⏭️ 이미 발견됨: {$source['policy_list_url']}\n";
        echo "   신뢰도: {$source['list_url_confidence']}%\n\n";
        $stats['already_found']++;
        continue;
    }
    
    // AI로 리스트 페이지 찾기
    try {
        $result = $finder->findPolicyListPage($source);
        
        if ($result && $result['confidence'] >= 60) {
            echo "   🎯 발견! {$result['url']}\n";
            echo "   신뢰도: {$result['confidence']}%\n";
            echo "   이유: {$result['reason']}\n";
            
            // DB 업데이트
            $db->execute(
                "UPDATE policy_sources 
                 SET policy_list_url = ?, 
                     list_url_found_at = NOW(), 
                     list_url_confidence = ?
                 WHERE id = ?",
                [$result['url'], $result['confidence'], $source['id']]
            );
            
            $stats['found']++;
        } else {
            echo "   ❌ 발견 실패\n";
            if ($result) {
                echo "   이유: {$result['reason']} (신뢰도: {$result['confidence']}%)\n";
            }
            $stats['not_found']++;
        }
        
    } catch (\Exception $e) {
        echo "   ⚠️ 오류: " . $e->getMessage() . "\n";
        $stats['error']++;
    }
    
    echo "\n";
    
    // API 호출 제한 방지 (2초 대기)
    sleep(2);
}

echo "========================================\n";
echo "✅ 작업 완료!\n";
echo "========================================\n";
echo "총 소스: {$stats['total']}개\n";
echo "이미 발견됨: {$stats['already_found']}개\n";
echo "새로 발견: {$stats['found']}개\n";
echo "발견 실패: {$stats['not_found']}개\n";
echo "오류: {$stats['error']}개\n";
echo "========================================\n";

// 최종 통계
$totalFound = $stats['already_found'] + $stats['found'];
$percentage = round($totalFound / $stats['total'] * 100, 1);

echo "\n📊 최종 통계:\n";
echo "전체 소스: {$stats['total']}개\n";
echo "리스트 페이지 확보: {$totalFound}개 ({$percentage}%)\n";
echo "미확보: " . ($stats['total'] - $totalFound) . "개\n";
echo "\n💡 다음 단계:\n";
echo "   1. 미확보 소스 수동 확인\n";
echo "   2. Phase 6: 전체 수집 테스트\n";
echo "   3. Phase 7: 배포 및 최종 검증\n";
echo "========================================\n";
