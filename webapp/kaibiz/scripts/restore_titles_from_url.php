<?php
/**
 * URL에서 다시 크롤링하여 제목을 복구하는 스크립트
 */

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/Services/Core/Database.php';

$db = new App\Services\Core\Database();

// 임시 제목을 가진 정책들 가져오기
$policies = $db->execute('
    SELECT id, title, original_url
    FROM policy_raw_data
    WHERE title LIKE "정책사업 %번"
    ORDER BY id ASC
');

echo "총 " . count($policies) . "개 정책의 제목을 복구합니다...\n\n";

$updated = 0;
$failed = 0;

foreach ($policies as $policy) {
    echo "ID {$policy['id']}: ";
    
    try {
        $url = $policy['original_url'];
        
        if (empty($url)) {
            echo "❌ URL 없음\n";
            $failed++;
            continue;
        }
        
        // URL에서 HTML 가져오기
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (compatible; K-AIBA Bot/1.0)');
        
        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode != 200 || empty($html)) {
            echo "❌ 페이지 접근 실패 (HTTP $httpCode)\n";
            $failed++;
            continue;
        }
        
        // HTML 파싱
        $dom = new DOMDocument();
        @$dom->loadHTML($html, LIBXML_NOWARNING | LIBXML_NOERROR | LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        $xpath = new DOMXPath($dom);
        
        // 제목 추출 시도 (여러 선택자)
        $titleSelectors = [
            '//meta[@property="og:title"]/@content',
            '//meta[@name="title"]/@content',
            '//h1[@class="view_subject"]',
            '//h1[@class="title"]',
            '//h1[@class="subject"]',
            '//h1[@class="article_title"]',
            '//div[@class="view_subject"]',
            '//div[@class="subject"]',
            '//div[@class="title"]',
            '//h1',
            '//h2[@class="title"]',
            '//title'
        ];
        
        $extractedTitle = null;
        foreach ($titleSelectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                $text = trim($nodes->item(0)->nodeValue);
                
                // 너무 짧거나 일반적인 텍스트는 제외
                if (strlen($text) < 5) {
                    continue;
                }
                
                // 사이트명이나 기관명은 제외
                $skipWords = ['산업통상부', '고용노동부', 'KISA', 'K-AIBA', '한국인터넷진흥원', 
                              'K-Startup', '창업진흥원', '기업마당', '중소벤처24'];
                $isSkip = false;
                foreach ($skipWords as $word) {
                    if ($text === $word) {
                        $isSkip = true;
                        break;
                    }
                }
                
                if ($isSkip) {
                    continue;
                }
                
                $extractedTitle = $text;
                break;
            }
        }
        
        if (empty($extractedTitle)) {
            echo "❌ 제목 추출 실패\n";
            $failed++;
            continue;
        }
        
        // 제목 정리
        $extractedTitle = preg_replace('/\s+/', ' ', $extractedTitle);
        $extractedTitle = preg_replace('/^\s*[-–—|]\s*/', '', $extractedTitle); // 앞의 대시 제거
        $extractedTitle = preg_replace('/\s*[-–—|]\s*$/', '', $extractedTitle); // 뒤의 대시 제거
        $extractedTitle = trim($extractedTitle);
        
        // 사이트명 제거 (끝에 " | 사이트명" 형식)
        foreach ($skipWords as $word) {
            $extractedTitle = preg_replace('/\s*[|]\s*' . preg_quote($word, '/') . '\s*$/u', '', $extractedTitle);
        }
        $extractedTitle = trim($extractedTitle);
        
        // 제목이 너무 길면 자르기
        if (mb_strlen($extractedTitle, 'UTF-8') > 200) {
            $extractedTitle = mb_substr($extractedTitle, 0, 200, 'UTF-8') . '...';
        }
        
        // 데이터베이스 업데이트
        $db->execute(
            'UPDATE policy_raw_data SET title = ? WHERE id = ?',
            [$extractedTitle, $policy['id']]
        );
        
        echo "✅ {$extractedTitle}\n";
        $updated++;
        
    } catch (Exception $e) {
        echo "❌ 오류: " . $e->getMessage() . "\n";
        $failed++;
    }
    
    // CPU 및 서버 부하 방지
    sleep(1); // 1초 대기
}

echo "\n";
echo "===== 제목 복구 완료 =====\n";
echo "성공: {$updated}개\n";
echo "실패: {$failed}개\n";
echo "총: " . count($policies) . "개\n";
