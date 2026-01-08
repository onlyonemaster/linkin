#!/usr/bin/env php
<?php
/**
 * 정책사업 소스별 상세 페이지 검증 테스트
 * 
 * 목적: 각 소스의 정책사업 상세 페이지 vs 목록/오류 페이지를 정확히 구분하는지 테스트
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 */

define('BASE_PATH', dirname(__DIR__));

require_once BASE_PATH . '/config/bootstrap.php';
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';
require_once BASE_PATH . '/app/Services/ContentCrawler.php';
require_once BASE_PATH . '/app/Services/PolicyPageValidator.php';

use App\Services\PolicyPageValidator;
use App\Services\ContentCrawler;
use App\Services\ConfigLoader;

echo "\n" . str_repeat('=', 100) . "\n";
echo "정책사업 소스별 상세 페이지 검증 테스트\n";
echo str_repeat('=', 100) . "\n\n";

// ConfigLoader 초기화
$configLoader = new ConfigLoader();
$configLoader->load();
$validator = new PolicyPageValidator($configLoader);
$crawler = new ContentCrawler($configLoader, $validator);

// 테스트할 URL들
$testCases = [
    // 1. K-Startup
    [
        'source' => 'K-Startup',
        'urls' => [
            [
                'name' => '실제 정책공고 상세',
                'url' => 'https://www.k-startup.go.kr/web/contents/bizpbanc-ongoing.do?pbancClssCd=PBC010&schM=view&pbancSn=175826',
                'expected' => 'PASS',
                'type' => '상세페이지'
            ],
            [
                'name' => '사업분야 소개 (잘못된 페이지)',
                'url' => 'https://www.k-startup.go.kr/web/contents/sup_bizField.do',
                'expected' => 'FAIL',
                'type' => '목록/소개페이지'
            ],
            [
                'name' => '사업분야 소개 2 (잘못된 페이지)',
                'url' => 'https://www.k-startup.go.kr/web/contents/bizFieldIntroduce.do',
                'expected' => 'FAIL',
                'type' => '목록/소개페이지'
            ]
        ]
    ],
    // 2. 중소벤처기업부
    [
        'source' => '중소벤처기업부',
        'urls' => [
            [
                'name' => '실제 정책공고 상세',
                'url' => 'https://www.mss.go.kr/site/smba/ex/bbs/View.do?cbIdx=288&bcIdx=1064453',
                'expected' => 'PASS',
                'type' => '상세페이지'
            ],
            [
                'name' => '사업공고 목록',
                'url' => 'https://www.mss.go.kr/site/smba/ex/bbs/List.do?cbIdx=288',
                'expected' => 'FAIL',
                'type' => '목록페이지'
            ],
            [
                'name' => '정책자금 목록',
                'url' => 'https://www.mss.go.kr/site/smba/ex/bbs/List.do?cbIdx=86',
                'expected' => 'FAIL',
                'type' => '목록페이지'
            ],
            [
                'name' => 'FAQ 목록',
                'url' => 'https://www.mss.go.kr/site/smba/faq/faqList.do?cbIdx=235',
                'expected' => 'FAIL',
                'type' => '목록페이지'
            ]
        ]
    ],
    // 3. NIPA
    [
        'source' => 'NIPA',
        'urls' => [
            [
                'name' => '공고 목록 (목록페이지)',
                'url' => 'https://www.nipa.kr/board/boardList.it?menuNo=417',
                'expected' => 'FAIL',
                'type' => '목록페이지'
            ]
        ]
    ]
];

$totalTests = 0;
$totalPassed = 0;
$totalFailed = 0;

foreach ($testCases as $testCase) {
    echo "\n" . str_repeat('━', 100) . "\n";
    echo "📁 소스: {$testCase['source']}\n";
    echo str_repeat('━', 100) . "\n";
    
    $sourcePassed = 0;
    $sourceFailed = 0;
    
    foreach ($testCase['urls'] as $idx => $test) {
        $totalTests++;
        
        echo "\n[테스트 " . ($idx + 1) . "] {$test['name']}\n";
        echo "URL: {$test['url']}\n";
        echo "유형: {$test['type']}\n";
        echo "기대 결과: {$test['expected']}\n";
        echo str_repeat('-', 100) . "\n";
        
        // 1단계: 콘텐츠 크롤링
        $content = $crawler->fetch($test['url']);
        
        if (!$content) {
            echo "❌ 콘텐츠 크롤링 실패\n";
            if ($test['expected'] === 'FAIL') {
                $totalPassed++;
                $sourcePassed++;
                echo "\n🎯 결과: ✅ 정확! (FAIL 예상 → FAIL 실제, 크롤링 실패)\n";
            } else {
                $totalFailed++;
                $sourceFailed++;
                echo "\n⚠️  결과: ❌ 미탐지! (PASS 예상 → FAIL 실제, 크롤링 실패)\n";
            }
            continue;
        }
        
        echo "  - 콘텐츠 길이: " . number_format(mb_strlen($content['content'])) . "자\n";
        echo "  - 제목: " . ($content['title'] ?: '(제목 없음)') . "\n";
        
        // 2단계: 검증 결과 확인
        $isValid = isset($content['validation']) && 
                   isset($content['validation']['is_valid']) && 
                   $content['validation']['is_valid'] === true;
        
        if ($isValid) {
            $validation = $content['validation'];
            echo "✅ 검증 통과\n";
            echo "  - Stage: {$validation['stage']}\n";
            echo "  - 신뢰도: {$validation['confidence']}%\n";
            echo "  - 이유: {$validation['reason']}\n";
            
            // 핵심 키워드 확인
            $contentLower = mb_strtolower($content['content']);
            $keywords = ['지원', '모집', '신청', '사업', '공고', '접수', '마감', '신청기간', '지원대상'];
            $foundKeywords = [];
            foreach ($keywords as $kw) {
                if (mb_strpos($contentLower, $kw) !== false) {
                    $foundKeywords[] = $kw;
                }
            }
            echo "  - 발견된 키워드: " . implode(', ', $foundKeywords) . "\n";
            
            // 콘텐츠 샘플 (앞부분 200자)
            $sample = mb_substr($content['content'], 0, 200);
            echo "  - 콘텐츠 샘플: " . $sample . "...\n";
            
            if ($test['expected'] === 'PASS') {
                $totalPassed++;
                $sourcePassed++;
                echo "\n🎯 결과: ✅ 정확! (PASS 예상 → PASS 실제)\n";
            } else {
                $totalFailed++;
                $sourceFailed++;
                echo "\n⚠️  결과: ❌ 오탐지! (FAIL 예상 → PASS 실제)\n";
                echo "  → 이 페이지는 목록/소개 페이지인데 상세 페이지로 잘못 판단되었습니다!\n";
            }
        } else {
            $validation = $content['validation'] ?? ['stage' => 'unknown', 'reason' => '검증 정보 없음'];
            echo "❌ 검증 실패\n";
            echo "  - Stage: {$validation['stage']}\n";
            echo "  - 이유: {$validation['reason']}\n";
            
            if ($test['expected'] === 'FAIL') {
                $totalPassed++;
                $sourcePassed++;
                echo "\n🎯 결과: ✅ 정확! (FAIL 예상 → FAIL 실제)\n";
            } else {
                $totalFailed++;
                $sourceFailed++;
                echo "\n⚠️  결과: ❌ 미탐지! (PASS 예상 → FAIL 실제)\n";
                echo "  → 이 페이지는 정책 상세 페이지인데 거부되었습니다!\n";
            }
        }
    }
    
    // 소스별 요약
    $sourceTotal = $sourcePassed + $sourceFailed;
    $sourceAccuracy = $sourceTotal > 0 ? round(($sourcePassed / $sourceTotal) * 100, 1) : 0;
    echo "\n" . str_repeat('-', 100) . "\n";
    echo "📊 {$testCase['source']} 요약: 통과 {$sourcePassed}/{$sourceTotal}, 정확도 {$sourceAccuracy}%\n";
}

// 전체 요약
echo "\n" . str_repeat('=', 100) . "\n";
echo "📊 전체 테스트 결과\n";
echo str_repeat('=', 100) . "\n";
echo "총 테스트: {$totalTests}건\n";
echo "통과: {$totalPassed}건 ✅\n";
echo "실패: {$totalFailed}건 ❌\n";
$accuracy = $totalTests > 0 ? round(($totalPassed / $totalTests) * 100, 1) : 0;
echo "정확도: {$accuracy}%\n";
echo str_repeat('=', 100) . "\n";

// 결론 및 권장사항
echo "\n📝 분석 결론\n";
echo str_repeat('-', 100) . "\n";

if ($accuracy >= 90) {
    echo "✅ 우수: 하이브리드 검증 시스템이 매우 정확하게 작동하고 있습니다.\n";
    echo "   → 즉시 실전 배포 가능합니다.\n";
} elseif ($accuracy >= 70) {
    echo "⚠️  양호: 대부분의 케이스를 정확히 판단하나 일부 개선이 필요합니다.\n";
    echo "   → URL 패턴 또는 HTML 구조 점수 조정이 필요합니다.\n";
} else {
    echo "❌ 개선 필요: 상세 페이지와 목록 페이지 구분이 정확하지 않습니다.\n";
    echo "   → PolicyPageValidator의 로직을 재검토해야 합니다.\n";
}

echo "\n💡 권장사항:\n";
echo "1. 정확도가 낮은 소스는 url_patterns 설정을 조정하세요.\n";
echo "2. HTML 구조 점수 threshold를 조정하세요.\n";
echo "3. AI 검증(Stage 3)을 활성화하여 정확도를 높이세요.\n";
echo str_repeat('=', 100) . "\n\n";
