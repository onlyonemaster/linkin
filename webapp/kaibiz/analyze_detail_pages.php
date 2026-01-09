<?php
/**
 * 중소벤처기업부 정책 상세 페이지 분석
 */

$db = new PDO(
    'mysql:host=localhost;dbname=kaibizdb;charset=utf8mb4',
    'kaibiz',
    'onlyOpen12dbdb'
);

echo "========================================\n";
echo "중소벤처기업부 정책사업 상세 분석\n";
echo "========================================\n\n";

// 리스트 페이지에서 정책사업 URL 추출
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

// View.do로 가는 링크 추출 (실제 상세 페이지)
preg_match_all('/View\.do\?([^"\']+)/i', $html, $viewMatches);

$policyUrls = [];
foreach ($viewMatches[0] as $match) {
    $url = "https://www.mss.go.kr/site/smba/ex/bbs/" . $match;
    if (!in_array($url, $policyUrls)) {
        $policyUrls[] = $url;
        if (count($policyUrls) >= 10) break;
    }
}

echo "✓ 발견된 정책사업 URL: " . count($policyUrls) . "개\n\n";

if (empty($policyUrls)) {
    die("정책사업 URL을 찾을 수 없습니다.\n");
}

echo "========================================\n";
echo "Step 2: 각 정책사업 상세 페이지 분석\n";
echo "========================================\n\n";

$collected = [];
$count = 0;

foreach ($policyUrls as $policyUrl) {
    $count++;
    if ($count > 10) break;
    
    echo "[$count] 분석 중...\n";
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
    
    // 제목 추출
    $title = '';
    if (preg_match('/<h3[^>]*class="[^"]*tit[^"]*"[^>]*>([^<]+)<\/h3>/i', $detailHtml, $titleMatch)) {
        $title = trim($titleMatch[1]);
    } elseif (preg_match('/<h2[^>]*>([^<]+)<\/h2>/i', $detailHtml, $titleMatch)) {
        $title = trim($titleMatch[1]);
    } elseif (preg_match('/<title>([^<]+)<\/title>/i', $detailHtml, $titleMatch)) {
        $title = trim(str_replace(['중소벤처기업부', '|', '-'], '', $titleMatch[1]));
    }
    
    // 본문 내용 추출
    $content = '';
    if (preg_match('/<div[^>]*class="[^"]*cont_txt[^"]*"[^>]*>(.*?)<\/div>/is', $detailHtml, $contentMatch)) {
        $content = strip_tags($contentMatch[1]);
        $content = preg_replace('/\s+/', ' ', $content);
        $content = trim($content);
    } elseif (preg_match('/<div[^>]*class="[^"]*view[^"]*"[^>]*>(.*?)<\/div>/is', $detailHtml, $contentMatch)) {
        $content = strip_tags($contentMatch[1]);
        $content = preg_replace('/\s+/', ' ', $content);
        $content = trim($content);
    }
    
    // 작성일 추출
    $createdDate = '';
    if (preg_match('/등록일[:\s]*([0-9]{4}[-\.][0-9]{1,2}[-\.][0-9]{1,2})/i', $detailHtml, $dateMatch)) {
        $createdDate = $dateMatch[1];
    } elseif (preg_match('/작성일[:\s]*([0-9]{4}[-\.][0-9]{1,2}[-\.][0-9]{1,2})/i', $detailHtml, $dateMatch)) {
        $createdDate = $dateMatch[1];
    }
    
    // 첨부파일 추출
    $attachments = [];
    if (preg_match_all('/<a[^>]+href="([^"]*(?:download|attach)[^"]*)"[^>]*>([^<]+)<\/a>/i', $detailHtml, $fileMatches, PREG_SET_ORDER)) {
        foreach ($fileMatches as $fileMatch) {
            $attachments[] = [
                'name' => trim($fileMatch[2]),
                'url' => $fileMatch[1]
            ];
        }
    }
    
    $policy = [
        'title' => $title ?: '(제목 없음)',
        'url' => $policyUrl,
        'content' => mb_substr($content, 0, 500),
        'created_date' => $createdDate,
        'attachments' => count($attachments)
    ];
    
    $collected[] = $policy;
    
    echo "    ✓ 제목: " . $policy['title'] . "\n";
    echo "    ✓ 작성일: " . ($createdDate ?: '없음') . "\n";
    echo "    ✓ 첨부파일: " . count($attachments) . "개\n";
    echo "    ✓ 내용: " . mb_substr($content, 0, 80) . "...\n\n";
    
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
    echo "    작성일: " . ($policy['created_date'] ?: '없음') . "\n";
    echo "    첨부파일: {$policy['attachments']}개\n";
    echo "    내용: " . mb_substr($policy['content'], 0, 100) . "...\n\n";
}

echo "========================================\n";
echo "✅ 분석 완료!\n";
echo "========================================\n";
