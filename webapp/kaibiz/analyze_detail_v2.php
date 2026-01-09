<?php
/**
 * 중소벤처기업부 정책 상세 페이지 분석 v2
 */

echo "========================================\n";
echo "중소벤처기업부 정책사업 상세 분석\n";
echo "========================================\n\n";

$listUrl = "https://www.mss.go.kr/site/smba/ex/bbs/List.do?cbIdx=310";

echo "🔍 Step 1: 리스트 페이지에서 정책사업 URL 수집\n\n";

$ch = curl_init();
curl_setopt_array($ch, [
    CURLOPT_URL => $listUrl,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_FOLLOWLOCATION => true,
    CURLOPT_TIMEOUT => 30,
    CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
    CURLOPT_SSL_VERIFYPEER => false
]);

$html = curl_exec($ch);
curl_close($ch);

// View.do 링크 추출 (cbIdx=310 포함된 것만)
preg_match_all('/View\.do\?cbIdx=310[^"\'<>]*/i', $html, $matches);

$policyUrls = [];
foreach ($matches[0] as $match) {
    // HTML 엔티티 디코딩
    $match = html_entity_decode($match);
    $url = "https://www.mss.go.kr/site/smba/ex/bbs/" . $match;
    
    if (!in_array($url, $policyUrls)) {
        $policyUrls[] = $url;
    }
}

$policyUrls = array_slice($policyUrls, 0, 10);

echo "✓ 발견된 정책사업 URL: " . count($policyUrls) . "개\n\n";

if (empty($policyUrls)) {
    die("정책사업 URL을 찾을 수 없습니다.\n");
}

echo "========================================\n";
echo "Step 2: 각 정책사업 상세 페이지 분석\n";
echo "========================================\n\n";

$collected = [];

foreach ($policyUrls as $idx => $policyUrl) {
    $num = $idx + 1;
    
    echo "[$num] 분석 중...\n";
    echo "    URL: $policyUrl\n";
    
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => $policyUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36',
        CURLOPT_SSL_VERIFYPEER => false
    ]);
    
    $detailHtml = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);
    
    if (!$detailHtml || $httpCode != 200) {
        echo "    ❌ 페이지 로드 실패 (HTTP $httpCode)\n\n";
        continue;
    }
    
    // 제목 추출 - 여러 패턴 시도
    $title = '';
    $patterns = [
        '/<div[^>]*class="[^"]*subject[^"]*"[^>]*>.*?<h3[^>]*>([^<]+)<\/h3>/is',
        '/<h3[^>]*class="[^"]*tit[^"]*"[^>]*>([^<]+)<\/h3>/i',
        '/<div[^>]*class="[^"]*tit[^"]*"[^>]*>([^<]+)<\/div>/i',
        '/<strong[^>]*class="[^"]*tit[^"]*"[^>]*>([^<]+)<\/strong>/i'
    ];
    
    foreach ($patterns as $pattern) {
        if (preg_match($pattern, $detailHtml, $titleMatch)) {
            $title = trim(strip_tags($titleMatch[1]));
            break;
        }
    }
    
    // 본문 내용 추출
    $content = '';
    $contentPatterns = [
        '/<div[^>]*class="[^"]*cont[^"]*"[^>]*>(.*?)<\/div>/is',
        '/<div[^>]*id="[^"]*cont[^"]*"[^>]*>(.*?)<\/div>/is',
        '/<article[^>]*>(.*?)<\/article>/is'
    ];
    
    foreach ($contentPatterns as $pattern) {
        if (preg_match($pattern, $detailHtml, $contentMatch)) {
            $content = strip_tags($contentMatch[1]);
            $content = preg_replace('/\s+/', ' ', $content);
            $content = trim($content);
            if (strlen($content) > 50) break;
        }
    }
    
    // 작성일/등록일 추출
    $createdDate = '';
    if (preg_match('/(?:등록일|작성일|게시일)[:\s]*([0-9]{4}[-\.][0-9]{1,2}[-\.][0-9]{1,2})/i', $detailHtml, $dateMatch)) {
        $createdDate = $dateMatch[1];
    }
    
    // 첨부파일 링크 추출
    $attachments = 0;
    if (preg_match_all('/<a[^>]+href="[^"]*(?:download|fileDown|attach)[^"]*"[^>]*>/i', $detailHtml, $fileMatches)) {
        $attachments = count($fileMatches[0]);
    }
    
    $policy = [
        'title' => $title ?: '(제목 미확인)',
        'url' => $policyUrl,
        'content' => $content,
        'created_date' => $createdDate,
        'attachments' => $attachments
    ];
    
    $collected[] = $policy;
    
    echo "    ✓ 제목: " . $policy['title'] . "\n";
    echo "    ✓ 작성일: " . ($createdDate ?: '미확인') . "\n";
    echo "    ✓ 첨부파일: $attachments개\n";
    echo "    ✓ 내용 길이: " . strlen($content) . " bytes\n";
    if (strlen($content) > 0) {
        echo "    ✓ 내용 미리보기: " . mb_substr($content, 0, 100) . "...\n";
    }
    echo "\n";
    
    usleep(500000); // 0.5초 대기
}

echo "========================================\n";
echo "수집 완료 요약\n";
echo "========================================\n\n";

echo "총 수집: " . count($collected) . "개\n\n";

foreach ($collected as $idx => $policy) {
    $num = $idx + 1;
    echo "[$num] {$policy['title']}\n";
    echo "    URL: {$policy['url']}\n";
    echo "    작성일: " . ($policy['created_date'] ?: '미확인') . "\n";
    echo "    첨부파일: {$policy['attachments']}개\n";
    $contentLen = strlen($policy['content']);
    echo "    내용: " . ($contentLen > 0 ? "$contentLen bytes" : '없음') . "\n\n";
}

echo "========================================\n";
echo "✅ 분석 완료!\n";
echo "========================================\n";
