#!/usr/bin/env php
<?php
/**
 * K-AIBA Platform - 제목 복구 스크립트 (개선된 버전)
 * HTML과 content에서 정확한 제목 추출
 */

require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\Core\Database;

$db = new Database();

// 임시 제목을 가진 정책 조회
$policies = $db->execute("
    SELECT id, original_url, title, content, html
    FROM policy_raw_data
    WHERE title LIKE '정책사업 %번'
    ORDER BY id ASC
");

echo "===================================================================\n";
echo "제목 복구 시작\n";
echo "대상 정책: " . count($policies) . "개\n";
echo "===================================================================\n\n";

$successCount = 0;
$failCount = 0;
$failedIds = [];

foreach ($policies as $policy) {
    $id = $policy['id'];
    $html = $policy['html'] ?? '';
    $content = $policy['content'] ?? '';
    
    echo "ID: {$id} - {$policy['title']}\n";
    echo "URL: {$policy['original_url']}\n";
    
    $extractedTitle = null;
    
    // 방법 1: HTML에서 <h1> 태그 찾기
    if (!empty($html)) {
        if (preg_match('/<h1[^>]*class="[^"]*subject[^"]*"[^>]*>(.*?)<\/h1>/is', $html, $matches) ||
            preg_match('/<h1[^>]*class="[^"]*title[^"]*"[^>]*>(.*?)<\/h1>/is', $html, $matches) ||
            preg_match('/<h1[^>]*>(.*?)<\/h1>/is', $html, $matches)) {
            $tempTitle = strip_tags($matches[1]);
            $tempTitle = trim(html_entity_decode($tempTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if (mb_strlen($tempTitle) > 5 && mb_strlen($tempTitle) < 300) {
                $extractedTitle = $tempTitle;
            }
        }
    }
    
    // 방법 2: HTML에서 <title> 태그 찾기
    if (empty($extractedTitle) && !empty($html)) {
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
            $tempTitle = strip_tags($matches[1]);
            $tempTitle = trim(html_entity_decode($tempTitle, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            // "산업통상부" 같은 사이트 이름 제거
            $tempTitle = preg_replace('/\s*[-|]\s*(산업통상부|중소벤처기업부|고용노동부|NIPA|KISA|K-Startup).*$/i', '', $tempTitle);
            if (mb_strlen($tempTitle) > 5 && mb_strlen($tempTitle) < 300 &&
                !preg_match('/^(고객서비스|메인페이지|홈페이지)$/i', $tempTitle)) {
                $extractedTitle = $tempTitle;
            }
        }
    }
    
    // 방법 3: HTML에서 og:title 메타 태그
    if (empty($extractedTitle) && !empty($html)) {
        if (preg_match('/<meta[^>]*property=["\']og:title["\'][^>]*content=["\']([^"\']*)["\'][^>]*\/?>/i', $html, $matches) ||
            preg_match('/<meta[^>]*content=["\']([^"\']*)["\'][^>]*property=["\']og:title["\'][^>]*\/?>/i', $html, $matches)) {
            $tempTitle = trim($matches[1]);
            if (mb_strlen($tempTitle) > 5 && mb_strlen($tempTitle) < 300) {
                $extractedTitle = $tempTitle;
            }
        }
    }
    
    // 방법 4: content에서 첫 번째 줄에서 정책 관련 키워드가 있는 줄 찾기
    if (empty($extractedTitle) && !empty($content)) {
        $lines = explode("\n", $content);
        $bestMatch = null;
        $bestScore = 0;
        
        foreach ($lines as $line) {
            $line = trim($line);
            $len = mb_strlen($line);
            
            // 길이 제한
            if ($len < 15 || $len > 300) continue;
            
            // 제외할 패턴
            if (preg_match('/(바로가기|메뉴|로그인|회원가입|검색|이전|다음|목록|^산업통상부$)/i', $line)) continue;
            
            $score = 0;
            
            // 정책 관련 키워드 점수
            if (mb_strpos($line, '공고') !== false) $score += 10;
            if (mb_strpos($line, '모집') !== false) $score += 10;
            if (mb_strpos($line, '지원') !== false) $score += 8;
            if (mb_strpos($line, '사업') !== false) $score += 8;
            if (preg_match('/202[4-6]년/', $line)) $score += 5;
            if (mb_strpos($line, '신규') !== false) $score += 3;
            if (mb_strpos($line, '선정') !== false) $score += 3;
            if (mb_strpos($line, '계획') !== false) $score += 3;
            
            // 길이 점수 (50-150자가 가장 적절)
            if ($len >= 50 && $len <= 150) $score += 5;
            
            if ($score > $bestScore) {
                $bestScore = $score;
                $bestMatch = $line;
            }
        }
        
        if ($bestMatch && $bestScore >= 10) {
            $extractedTitle = $bestMatch;
        }
    }
    
    // 방법 5: URL 패턴에서 추출 시도 (마지막 수단)
    if (empty($extractedTitle)) {
        $url = $policy['original_url'];
        if (preg_match('/pblancId=([^&]+)/', $url, $matches) ||
            preg_match('/article\/([A-Z0-9]+)/', $url, $matches) ||
            preg_match('/view\.do\?.*?id=(\d+)/', $url, $matches)) {
            // URL에 ID가 있으면 임시 제목이라도 다르게
            $extractedTitle = "정책사업 (ID: {$matches[1]})";
        }
    }
    
    // 제목 정리
    if (!empty($extractedTitle)) {
        $extractedTitle = preg_replace('/\s+/', ' ', $extractedTitle);
        $extractedTitle = trim($extractedTitle);
        $extractedTitle = mb_substr($extractedTitle, 0, 300);
        
        echo "추출된 제목: {$extractedTitle}\n";
        
        try {
            $db->execute(
                "UPDATE policy_raw_data SET title = ? WHERE id = ?",
                [$extractedTitle, $id]
            );
            echo "✅ 복구 성공\n";
            $successCount++;
        } catch (Exception $e) {
            echo "❌ 업데이트 실패: " . $e->getMessage() . "\n";
            $failCount++;
            $failedIds[] = $id;
        }
    } else {
        echo "⚠️ 제목 추출 실패\n";
        $failCount++;
        $failedIds[] = $id;
    }
    
    echo "-------------------------------------------------------------------\n";
}

echo "\n===================================================================\n";
echo "제목 복구 완료\n";
echo "===================================================================\n";
echo "성공: {$successCount}개\n";
echo "실패: {$failCount}개\n";
if (!empty($failedIds)) {
    echo "실패한 IDs: " . implode(', ', $failedIds) . "\n";
}
echo "===================================================================\n";
