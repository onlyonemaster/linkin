#!/usr/bin/env php
<?php

require_once __DIR__ . '/config/bootstrap.php';

use App\Services\Core\Database;

try {
    $db = new Database();
    $pdo = Database::getConnection();
    
    // 1) 고용노동부 소스 정보 가져오기
    $source = $db->table('policy_sources')->where('id', 7)->first();
    
    if (!$source) {
        die("오류: 고용노동부 소스를 찾을 수 없습니다.\n");
    }
    
    echo "=== 고용노동부 정책사업 수집 (10개) ===\n";
    echo "소스: {$source['name']}\n";
    echo "리스트 URL: {$source['policy_list_url']}\n\n";
    
    // 2) 리스트 페이지 다운로드 (User-Agent 포함)
    $listUrl = $source['policy_list_url'];
    
    $context = stream_context_create([
        'http' => [
            'method' => 'GET',
            'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n"
        ]
    ]);
    
    $html = @file_get_contents($listUrl, false, $context);
    
    if ($html === false) {
        die("오류: 리스트 페이지를 다운로드할 수 없습니다.\n");
    }
    
    echo "✓ 리스트 페이지 다운로드 완료 (" . strlen($html) . " bytes)\n\n";
    
    // 3) 정책사업 URL 추출
    preg_match_all('/href="([^"]*govSupportSubView\.do\?bbs_seq=[^"]+)"/', $html, $matches);
    
    $urls = [];
    foreach ($matches[1] as $url) {
        // HTML 엔티티 디코딩
        $url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // 절대 URL로 변환
        if (strpos($url, 'http') !== 0) {
            $url = 'https://www.moel.go.kr' . $url;
        }
        
        $urls[] = $url;
    }
    
    $urls = array_unique($urls);
    $urls = array_slice($urls, 0, 10);
    
    echo "발견된 정책사업 URL: " . count($urls) . "개\n";
    
    if (empty($urls)) {
        echo "\n=== HTML 샘플 (처음 1000자) ===\n";
        echo substr($html, 0, 1000);
        echo "\n=== HTML 샘플 끝 ===\n\n";
        die("오류: 정책사업 URL을 찾을 수 없습니다.\n");
    }
    
    foreach ($urls as $i => $url) {
        echo ($i + 1) . ") $url\n";
    }
    echo "\n";
    
    // 4) 각 URL에서 상세 정보 수집
    $collected = 0;
    
    foreach ($urls as $i => $url) {
        echo "[" . ($i + 1) . "/" . count($urls) . "] 수집 중: $url\n";
        
        // URL 해시 생성
        $urlHash = hash('sha256', $url);
        
        // 중복 체크
        $existing = $db->table('policy_raw_data')
            ->where('url_hash', $urlHash)
            ->where('source_id', $source['id'])
            ->first();
        
        if ($existing) {
            echo "  ⊘ 이미 수집됨 (ID: {$existing['id']})\n\n";
            continue;
        }
        
        // 상세 페이지 다운로드
        $detailHtml = @file_get_contents($url, false, $context);
        
        if ($detailHtml === false) {
            echo "  ✗ 페이지 다운로드 실패\n\n";
            continue;
        }
        
        // 제목 추출 (고용노동부 특화 패턴)
        $title = '제목 없음';
        
        // 패턴 1: <dt>제목</dt><dd>실제제목</dd>
        if (preg_match('/<dt[^>]*>제목<\/dt>\s*<dd[^>]*>(.*?)<\/dd>/is', $detailHtml, $titleMatch)) {
            $title = strip_tags($titleMatch[1]);
            $title = preg_replace('/\s+/', ' ', $title);
            $title = trim($title);
            $title = html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        }
        
        // 패턴 2: 실패 시 다른 패턴 시도
        if ($title === '제목 없음' || strlen($title) < 5) {
            $titlePatterns = [
                '/<h2[^>]*class="[^"]*view_tit[^"]*"[^>]*>(.*?)<\/h2>/is',
                '/<div[^>]*class="[^"]*tit[^"]*"[^>]*>(.*?)<\/div>/is',
                '/<h1[^>]*>(.*?)<\/h1>/is',
            ];
            
            foreach ($titlePatterns as $pattern) {
                if (preg_match($pattern, $detailHtml, $titleMatch)) {
                    $title = strip_tags($titleMatch[1]);
                    $title = preg_replace('/\s+/', ' ', $title);
                    $title = trim($title);
                    $title = html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    
                    if (!empty($title) && strlen($title) > 5) {
                        break;
                    }
                }
            }
        }
        
        // 본문 추출
        $content = strip_tags($detailHtml);
        $content = preg_replace('/\s+/', ' ', $content);
        $content = trim(substr($content, 0, 5000));
        
        // 메타데이터 생성
        $metadata = json_encode([
            'collected_date' => date('Y-m-d H:i:s'),
            'url_length' => strlen($url),
            'html_length' => strlen($detailHtml),
            'has_title' => ($title !== '제목 없음'),
            'source_name' => $source['name'],
        ], JSON_UNESCAPED_UNICODE);
        
        // DB에 저장
        try {
            $newId = $db->table('policy_raw_data')->insert([
                'source_id' => $source['id'],
                'url_hash' => $urlHash,
                'original_url' => $url,
                'title' => $title,
                'content' => $content,
                'html' => $detailHtml,
                'metadata' => $metadata,
                'status' => 'pending',
                'collected_at' => date('Y-m-d H:i:s')
            ]);
            
            // 제목을 50자까지만 표시
            $shortTitle = mb_substr($title, 0, 50, 'UTF-8');
            if (mb_strlen($title, 'UTF-8') > 50) {
                $shortTitle .= '...';
            }
            
            echo "  ✓ 저장 완료 (ID: $newId)\n";
            echo "     제목: $shortTitle\n\n";
            $collected++;
            
        } catch (Exception $e) {
            echo "  ✗ 저장 실패: " . $e->getMessage() . "\n\n";
        }
    }
    
    echo "\n=== 수집 완료 ===\n";
    echo "총 수집: {$collected}개\n";
    
    // 5) 수집 로그 저장
    $db->table('policy_collection_logs')->insert([
        'source_id' => $source['id'],
        'total_collected' => $collected,
        'total_failed' => count($urls) - $collected,
        'status' => 'completed',
        'started_at' => date('Y-m-d H:i:s'),
        'completed_at' => date('Y-m-d H:i:s')
    ]);
    
    echo "✓ 수집 로그 저장 완료\n\n";
    
    // 6) 수집된 데이터 확인
    echo "=== 수집된 데이터 확인 ===\n";
    $recentData = $db->table('policy_raw_data')
        ->where('source_id', $source['id'])
        ->orderBy('id', 'DESC')
        ->limit(10)
        ->get();
    
    foreach ($recentData as $i => $item) {
        $shortTitle = mb_substr($item['title'], 0, 40, 'UTF-8');
        if (mb_strlen($item['title'], 'UTF-8') > 40) {
            $shortTitle .= '...';
        }
        echo ($i + 1) . ") ID:{$item['id']} - {$shortTitle}\n";
    }
    
} catch (Exception $e) {
    echo "오류 발생: " . $e->getMessage() . "\n";
    echo "스택 트레이스:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
