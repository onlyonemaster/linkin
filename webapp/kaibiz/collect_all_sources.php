#!/usr/bin/env php
<?php
/**
 * K-AIBA Platform - 전체 정책 소스 수집 스크립트
 * 
 * 모든 활성 정책 소스에서 정책 정보를 수집합니다.
 * 각 소스별 맞춤 크롤링 로직을 포함합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-10
 * @version 1.0
 */

require_once __DIR__ . '/config/bootstrap.php';

use App\Services\Core\Database;

class PolicyCollector {
    private $db;
    private $pdo;
    private $context;
    private $stats = [];
    
    public function __construct() {
        $this->db = new Database();
        $this->pdo = Database::getConnection();
        
        // HTTP Context (User-Agent 포함)
        $this->context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36\r\n" .
                           "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8\r\n" .
                           "Accept-Language: ko-KR,ko;q=0.9,en-US;q=0.8,en;q=0.7\r\n",
                'timeout' => 30
            ]
        ]);
    }
    
    /**
     * 모든 활성 소스에서 정책 수집
     */
    public function collectAll() {
        echo "╔══════════════════════════════════════════════════════════╗\n";
        echo "║     K-AIBA 정책 수집 시스템 - 전체 소스 수집          ║\n";
        echo "║     수집 시작: " . date('Y-m-d H:i:s') . "                    ║\n";
        echo "╚══════════════════════════════════════════════════════════╝\n\n";
        
        // 활성 소스 목록 가져오기
        $sources = $this->db->table('policy_sources')
            ->where('is_active', 1)
            ->orderBy('id', 'ASC')
            ->get();
        
        echo "총 " . count($sources) . "개 활성 소스 발견\n\n";
        
        $totalCollected = 0;
        $totalFailed = 0;
        
        foreach ($sources as $index => $source) {
            echo "────────────────────────────────────────────────────────────\n";
            echo "[" . ($index + 1) . "/" . count($sources) . "] {$source['name']}\n";
            echo "────────────────────────────────────────────────────────────\n";
            
            if (empty($source['policy_list_url']) || $source['policy_list_url'] === 'NULL') {
                echo "⚠ 정책 리스트 URL이 없습니다. 건너뜁니다.\n\n";
                continue;
            }
            
            try {
                $result = $this->collectFromSource($source);
                $totalCollected += $result['collected'];
                $totalFailed += $result['failed'];
                
                $this->stats[$source['name']] = $result;
                
                echo "✓ 수집 완료: {$result['collected']}개 (실패: {$result['failed']}개)\n\n";
                
                // API 부담 감소를 위해 소스 간 대기
                sleep(2);
                
            } catch (Exception $e) {
                echo "✗ 오류 발생: " . $e->getMessage() . "\n\n";
                $totalFailed++;
            }
        }
        
        // 최종 통계
        $this->printFinalStats($totalCollected, $totalFailed, count($sources));
    }
    
    /**
     * 특정 소스에서 정책 수집
     */
    private function collectFromSource($source) {
        $collected = 0;
        $failed = 0;
        
        $listUrl = $source['policy_list_url'];
        echo "리스트 URL: $listUrl\n";
        
        // 리스트 페이지 다운로드
        $html = @file_get_contents($listUrl, false, $this->context);
        
        if ($html === false) {
            echo "✗ 리스트 페이지 다운로드 실패\n";
            return ['collected' => 0, 'failed' => 1];
        }
        
        echo "✓ 리스트 페이지 다운로드 완료 (" . number_format(strlen($html)) . " bytes)\n";
        
        // 소스별 맞춤 URL 추출
        $urls = $this->extractUrls($source, $html);
        
        if (empty($urls)) {
            echo "⚠ 정책 URL을 찾을 수 없습니다.\n";
            return ['collected' => 0, 'failed' => 0];
        }
        
        // 최대 10개로 제한 (테스트용)
        $urls = array_slice($urls, 0, 10);
        echo "발견된 정책 URL: " . count($urls) . "개\n\n";
        
        // 각 URL에서 상세 정보 수집
        foreach ($urls as $i => $url) {
            echo "  [" . ($i + 1) . "/" . count($urls) . "] ";
            
            try {
                // URL 해시 생성
                $urlHash = hash('sha256', $url);
                
                // 중복 체크
                $existing = $this->db->table('policy_raw_data')
                    ->where('url_hash', $urlHash)
                    ->where('source_id', $source['id'])
                    ->first();
                
                if ($existing) {
                    echo "⊘ 이미 수집됨 (ID: {$existing['id']})\n";
                    continue;
                }
                
                // 상세 페이지 다운로드
                $detailHtml = @file_get_contents($url, false, $this->context);
                
                if ($detailHtml === false) {
                    echo "✗ 페이지 다운로드 실패: $url\n";
                    $failed++;
                    continue;
                }
                
                // 제목 및 내용 추출
                $data = $this->extractData($source, $url, $detailHtml);
                
                // DB에 저장
                $newId = $this->db->table('policy_raw_data')->insert([
                    'source_id' => $source['id'],
                    'url_hash' => $urlHash,
                    'original_url' => $url,
                    'title' => $data['title'],
                    'content' => $data['content'],
                    'html' => $detailHtml,
                    'metadata' => json_encode([
                        'collected_date' => date('Y-m-d H:i:s'),
                        'url_length' => strlen($url),
                        'html_length' => strlen($detailHtml),
                        'has_title' => !empty($data['title']),
                        'source_name' => $source['name'],
                    ], JSON_UNESCAPED_UNICODE),
                    'status' => 'pending',
                    'collected_at' => date('Y-m-d H:i:s')
                ]);
                
                $shortTitle = mb_substr($data['title'], 0, 40, 'UTF-8');
                if (mb_strlen($data['title'], 'UTF-8') > 40) {
                    $shortTitle .= '...';
                }
                
                echo "✓ {$shortTitle} (ID: $newId)\n";
                $collected++;
                
            } catch (Exception $e) {
                echo "✗ 오류: " . $e->getMessage() . "\n";
                $failed++;
            }
            
            // API 부담 감소
            usleep(500000); // 0.5초
        }
        
        return [
            'collected' => $collected,
            'failed' => $failed
        ];
    }
    
    /**
     * 소스별 URL 추출 로직
     */
    private function extractUrls($source, $html) {
        $urls = [];
        
        // 소스 ID별 맞춤 패턴
        switch ($source['id']) {
            case 1: // 중소벤처기업부
                preg_match_all('/href="([^"]*boardview[^"]+nttId=\d+[^"]*)"/', $html, $matches);
                break;
                
            case 2: // K-Startup
                preg_match_all('/href="([^"]*contents\/biz[^"]+)"/', $html, $matches);
                break;
                
            case 3: // NIPA
                preg_match_all('/href="([^"]*nttView[^"]+nttNo=\d+[^"]*)"/', $html, $matches);
                break;
                
            case 4: // 과학기술정보통신부
                preg_match_all('/href="([^"]*view\.do[^"]+)"/', $html, $matches);
                break;
                
            case 5: // 산업통상자원부
                preg_match_all('/href="([^"]*articleView[^"]+)"/', $html, $matches);
                break;
                
            case 7: // 고용노동부
                preg_match_all('/href="([^"]*govSupportSubView\.do\?bbs_seq=[^"]+)"/', $html, $matches);
                break;
                
            case 16: // 기업마당
                preg_match_all('/href="([^"]*view\.do[^"]+)"/', $html, $matches);
                break;
                
            default:
                // 기본 패턴: 일반적인 게시판 패턴들
                preg_match_all('/href="([^"]*(?:view|detail|read|show|content)[^"]*\?[^"]*(?:id|no|seq|num)=[0-9]+[^"]*)"/', $html, $matches);
                
                // 패턴이 없으면 모든 링크 시도
                if (empty($matches[1])) {
                    preg_match_all('/href="([^"]+)"/', $html, $matches);
                }
                break;
        }
        
        // URL 정리 및 절대 URL 변환
        foreach ($matches[1] ?? [] as $url) {
            $url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            
            // 절대 URL로 변환
            if (strpos($url, 'http') !== 0) {
                $baseUrl = parse_url($source['policy_list_url']);
                $base = $baseUrl['scheme'] . '://' . $baseUrl['host'];
                
                if (strpos($url, '/') === 0) {
                    $url = $base . $url;
                } else {
                    $url = $base . '/' . $url;
                }
            }
            
            // 유효한 URL만 추가
            if (filter_var($url, FILTER_VALIDATE_URL) && strpos($url, 'javascript:') === false) {
                $urls[] = $url;
            }
        }
        
        return array_unique($urls);
    }
    
    /**
     * 소스별 데이터 추출 로직
     */
    private function extractData($source, $url, $html) {
        $title = '제목 없음';
        $content = '';
        
        // 제목 추출 패턴들
        $titlePatterns = [
            // 한국 정부 사이트 공통 패턴
            '/<dt[^>]*>제목<\/dt>\s*<dd[^>]*>(.*?)<\/dd>/is',
            '/<h2[^>]*class="[^"]*view_tit[^"]*"[^>]*>(.*?)<\/h2>/is',
            '/<h1[^>]*class="[^"]*tit[^"]*"[^>]*>(.*?)<\/h1>/is',
            '/<div[^>]*class="[^"]*tit[^"]*"[^>]*>(.*?)<\/div>/is',
            '/<h1[^>]*>(.*?)<\/h1>/is',
            '/<h2[^>]*>(.*?)<\/h2>/is',
            '/<title>(.*?)<\/title>/is',
        ];
        
        foreach ($titlePatterns as $pattern) {
            if (preg_match($pattern, $html, $match)) {
                $title = strip_tags($match[1]);
                $title = preg_replace('/\s+/', ' ', $title);
                $title = trim($title);
                $title = html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                
                // 유효한 제목인지 확인
                if (!empty($title) && strlen($title) > 5 && strlen($title) < 500) {
                    // 사이트 이름 등 불필요한 부분 제거
                    $title = preg_replace('/\s*[-|]\s*.*(정부|부처|기관|홈페이지).*$/i', '', $title);
                    break;
                }
            }
        }
        
        // 본문 추출
        $content = strip_tags($html);
        $content = preg_replace('/\s+/', ' ', $content);
        $content = trim(substr($content, 0, 5000));
        
        return [
            'title' => $title,
            'content' => $content
        ];
    }
    
    /**
     * 최종 통계 출력
     */
    private function printFinalStats($totalCollected, $totalFailed, $totalSources) {
        echo "\n";
        echo "╔══════════════════════════════════════════════════════════╗\n";
        echo "║                   최종 수집 통계                          ║\n";
        echo "╚══════════════════════════════════════════════════════════╝\n\n";
        
        echo "처리한 소스: {$totalSources}개\n";
        echo "총 수집 정책: {$totalCollected}개\n";
        echo "총 실패 건수: {$totalFailed}개\n";
        echo "성공률: " . ($totalCollected > 0 ? round($totalCollected / ($totalCollected + $totalFailed) * 100, 1) : 0) . "%\n\n";
        
        echo "소스별 상세:\n";
        echo "────────────────────────────────────────────────────────────\n";
        foreach ($this->stats as $sourceName => $stat) {
            $name = mb_substr($sourceName, 0, 30, 'UTF-8');
            if (mb_strlen($sourceName, 'UTF-8') > 30) {
                $name .= '...';
            }
            printf("%-35s %3d개 수집 (%2d개 실패)\n", $name, $stat['collected'], $stat['failed']);
        }
        echo "────────────────────────────────────────────────────────────\n\n";
        
        echo "수집 완료: " . date('Y-m-d H:i:s') . "\n";
        echo "\n";
    }
}

// 실행
try {
    $collector = new PolicyCollector();
    $collector->collectAll();
    
    echo "✓ 모든 작업이 완료되었습니다.\n\n";
    exit(0);
    
} catch (Exception $e) {
    echo "\n✗ 치명적 오류 발생:\n";
    echo $e->getMessage() . "\n";
    echo "\n스택 트레이스:\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
