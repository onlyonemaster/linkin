#!/usr/bin/env php
<?php
/**
 * 실전 수집 테스트 스크립트
 * 
 * 실제 정책사업 URL을 사용하여 소스당 3개씩 수집 테스트
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 */

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';
require_once BASE_PATH . '/app/Services/ContentCrawler.php';

use App\Services\ConfigLoader;
use App\Services\ContentCrawler;
use App\Services\Core\Database;

echo "========================================\n";
echo "🚀 실전 수집 테스트\n";
echo "========================================\n\n";

// 설정 로드
$config = new ConfigLoader();
$config->load();
$crawler = new ContentCrawler($config);
$db = new Database();

// 수집 제한
$limitPerSource = $config->getInt('collection_limit', 3);
echo "📊 소스당 수집 제한: {$limitPerSource}개\n\n";

// 실제 정책사업 URL 샘플
$testUrls = [
    // 중소벤처기업부
    [
        'source_id' => 1,
        'source_name' => '중소벤처기업부',
        'urls' => [
            'https://www.mss.go.kr/site/smba/ex/bbs/List.do?cbIdx=86',
            'https://www.mss.go.kr/site/smba/ex/bbs/List.do?cbIdx=81',
            'https://www.mss.go.kr/site/smba/faq/faqList.do?cbIdx=235',
        ]
    ],
    // K-Startup
    [
        'source_id' => 2,
        'source_name' => 'K-Startup',
        'urls' => [
            'https://www.k-startup.go.kr/common/announcement/announcementList.do',
            'https://www.k-startup.go.kr/web/contents/bizFieldIntroduce.do',
            'https://www.k-startup.go.kr/web/contents/sup_bizField.do',
        ]
    ],
    // NIPA
    [
        'source_id' => 3,
        'source_name' => 'NIPA',
        'urls' => [
            'https://www.nipa.kr/board/boardList.it?menuNo=417',
            'https://www.nipa.kr/board/boardList.it?menuNo=419',
            'https://www.nipa.kr/board/boardList.it?menuNo=420',
        ]
    ],
];

// 통계
$stats = [
    'sources' => 0,
    'urls_tried' => 0,
    'urls_success' => 0,
    'urls_failed' => 0,
];

// 각 소스별로 테스트
foreach ($testUrls as $sourceData) {
    $sourceId = $sourceData['source_id'];
    $sourceName = $sourceData['source_name'];
    $urls = array_slice($sourceData['urls'], 0, $limitPerSource);
    
    $stats['sources']++;
    
    echo "📡 소스: {$sourceName} (ID: {$sourceId})\n";
    echo "   URL 개수: " . count($urls) . "개\n\n";
    
    foreach ($urls as $index => $url) {
        $stats['urls_tried']++;
        $num = $index + 1;
        
        echo "   [{$num}] URL: {$url}\n";
        
        try {
            // 크롤링
            $content = $crawler->fetch($url);
            
            if (!$content) {
                $stats['urls_failed']++;
                echo "        ❌ 크롤링 실패\n\n";
                continue;
            }
            
            $stats['urls_success']++;
            
            // DB 저장
            $urlHash = md5($url);
            
            $db->execute(
                "INSERT INTO policy_raw_data 
                 (source_id, url_hash, original_url, title, content, html, metadata, status, collected_at, created_at) 
                 VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW(), NOW())",
                [
                    $sourceId,
                    $urlHash,
                    $url,
                    $content['title'],
                    $content['content'],
                    $content['html'],
                    json_encode([
                        'length' => $content['length'],
                        'fetched_at' => $content['fetched_at']
                    ]),
                ]
            );
            
            echo "        ✅ 저장 성공 (길이: " . number_format($content['length']) . "자)\n\n";
            
        } catch (\Exception $e) {
            $stats['urls_failed']++;
            echo "        ❌ 오류: " . $e->getMessage() . "\n\n";
        }
        
        // 서버 부하 방지
        sleep(1);
    }
    
    echo "\n";
}

// 최종 통계
echo "========================================\n";
echo "✅ 수집 완료!\n";
echo "========================================\n";
echo "처리 소스: {$stats['sources']}개\n";
echo "시도 URL: {$stats['urls_tried']}개\n";
echo "성공: {$stats['urls_success']}개 ✅\n";
echo "실패: {$stats['urls_failed']}개 ❌\n";
echo "성공률: " . round(($stats['urls_success'] / max($stats['urls_tried'], 1)) * 100, 1) . "%\n";
echo "========================================\n\n";

// DB 확인
$result = $db->execute("SELECT COUNT(*) as count FROM policy_raw_data");
$count = $result[0]['count'] ?? 0;

echo "📊 DB 저장: {$count}개\n\n";

echo "💡 다음 단계:\n";
echo "   1. AI 분석 실행: php bin/test-ai-analyzer.php\n";
echo "   2. 관리자 페이지 확인: https://kaiba.kiam.kr/admin/policy-collection\n\n";

exit(0);
