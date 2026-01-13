<?php
/**
 * 임시 제목을 실제 제목으로 복구하는 스크립트
 * 
 * 사용법: php scripts/restore_titles.php
 */

require_once __DIR__ . '/../config/bootstrap.php';
require_once __DIR__ . '/../app/Services/Core/Database.php';

$db = new App\Services\Core\Database();

// 임시 제목을 가진 정책들 가져오기
$policies = $db->execute('
    SELECT id, title, original_url, content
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
        // HTML에서 제목 추출 시도
        $html = $policy['content'];
        
        if (empty($html)) {
            echo "❌ 내용 없음\n";
            $failed++;
            continue;
        }
        
        // HTML 파싱
        $dom = new DOMDocument();
        @$dom->loadHTML($html, LIBXML_NOWARNING | LIBXML_NOERROR);
        $xpath = new DOMXPath($dom);
        
        // 제목 추출 시도 (여러 선택자)
        $titleSelectors = [
            '//h1[@class="view_subject"]',
            '//h1[@class="title"]',
            '//h1[@class="subject"]',
            '//div[@class="view_subject"]',
            '//div[@class="subject"]',
            '//h1',
            '//h2',
            '//title'
        ];
        
        $extractedTitle = null;
        foreach ($titleSelectors as $selector) {
            $nodes = $xpath->query($selector);
            if ($nodes->length > 0) {
                $text = trim($nodes->item(0)->textContent);
                
                // 너무 짧거나 일반적인 텍스트는 제외
                if (strlen($text) < 5 || 
                    in_array($text, ['산업통상부', '고용노동부', 'KISA', 'K-AIBA'])) {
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
        
        // 제목 정리 (불필요한 공백, 줄바꿈 제거)
        $extractedTitle = preg_replace('/\s+/', ' ', $extractedTitle);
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
    
    // CPU 부하 방지
    usleep(100000); // 0.1초 대기
}

echo "\n";
echo "===== 제목 복구 완료 =====\n";
echo "성공: {$updated}개\n";
echo "실패: {$failed}개\n";
echo "총: " . count($policies) . "개\n";
