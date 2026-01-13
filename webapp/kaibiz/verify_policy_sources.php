#!/usr/bin/env php
<?php
/**
 * K-AIBA Platform - 정책 소스 검증 스크립트
 * 
 * 각 소스의 정책 리스트 페이지가 실제로 정책 목록을 포함하고 있는지 검증합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-10
 * @version 1.0
 */

require_once __DIR__ . '/config/bootstrap.php';

use App\Services\Core\Database;

class PolicySourceVerifier {
    private $db;
    private $pdo;
    private $context;
    private $results = [];
    
    public function __construct() {
        $this->db = new Database();
        $this->pdo = Database::getConnection();
        
        // HTTP Context
        $this->context = stream_context_create([
            'http' => [
                'method' => 'GET',
                'header' => "User-Agent: Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36\r\n" .
                           "Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8\r\n",
                'timeout' => 15
            ]
        ]);
    }
    
    /**
     * 모든 활성 소스 검증
     */
    public function verifyAll() {
        echo "╔══════════════════════════════════════════════════════════════════════╗\n";
        echo "║         K-AIBA 정책 소스 검증 시스템                              ║\n";
        echo "║         검증 시작: " . date('Y-m-d H:i:s') . "                        ║\n";
        echo "╚══════════════════════════════════════════════════════════════════════╝\n\n";
        
        // 활성 소스 가져오기
        $sources = $this->db->table('policy_sources')
            ->where('is_active', 1)
            ->orderBy('id', 'ASC')
            ->get();
        
        echo "총 " . count($sources) . "개 활성 소스 검증 시작\n\n";
        
        foreach ($sources as $index => $source) {
            echo "──────────────────────────────────────────────────────────────────────\n";
            echo "[" . ($index + 1) . "/" . count($sources) . "] {$source['name']}\n";
            echo "──────────────────────────────────────────────────────────────────────\n";
            
            if (empty($source['policy_list_url']) || $source['policy_list_url'] === 'NULL') {
                echo "⚠ URL 없음\n";
                $this->results[] = [
                    'id' => $source['id'],
                    'name' => $source['name'],
                    'status' => 'no_url',
                    'valid' => false,
                    'reason' => 'URL이 설정되지 않음'
                ];
                echo "\n";
                continue;
            }
            
            echo "URL: {$source['policy_list_url']}\n";
            
            try {
                $result = $this->verifySource($source);
                $this->results[] = $result;
                
                if ($result['valid']) {
                    echo "✅ 검증 성공: {$result['policy_count']}개 정책 URL 발견\n";
                    if (!empty($result['sample_titles'])) {
                        echo "   샘플 제목:\n";
                        foreach (array_slice($result['sample_titles'], 0, 2) as $title) {
                            $shortTitle = mb_substr($title, 0, 50, 'UTF-8');
                            echo "   • $shortTitle\n";
                        }
                    }
                } else {
                    echo "❌ 검증 실패: {$result['reason']}\n";
                }
                
            } catch (Exception $e) {
                echo "❌ 오류: " . $e->getMessage() . "\n";
                $this->results[] = [
                    'id' => $source['id'],
                    'name' => $source['name'],
                    'status' => 'error',
                    'valid' => false,
                    'reason' => $e->getMessage()
                ];
            }
            
            echo "\n";
            sleep(1); // API 부담 감소
        }
        
        $this->printSummary();
    }
    
    /**
     * 개별 소스 검증
     */
    private function verifySource($source) {
        $listUrl = $source['policy_list_url'];
        
        // 1. 페이지 다운로드
        $html = @file_get_contents($listUrl, false, $this->context);
        
        if ($html === false) {
            return [
                'id' => $source['id'],
                'name' => $source['name'],
                'status' => 'download_failed',
                'valid' => false,
                'reason' => '페이지 다운로드 실패'
            ];
        }
        
        $htmlSize = strlen($html);
        
        // 2. HTML 크기 검증 (너무 작으면 오류 페이지일 가능성)
        if ($htmlSize < 1000) {
            return [
                'id' => $source['id'],
                'name' => $source['name'],
                'status' => 'too_small',
                'valid' => false,
                'reason' => "페이지 크기가 너무 작음 ({$htmlSize} bytes)"
            ];
        }
        
        // 3. 정책 URL 추출 시도
        $urls = $this->extractPolicyUrls($source, $html);
        
        if (empty($urls)) {
            return [
                'id' => $source['id'],
                'name' => $source['name'],
                'status' => 'no_policies',
                'valid' => false,
                'reason' => '정책 URL을 찾을 수 없음'
            ];
        }
        
        // 4. 샘플 정책 제목 추출 (첫 번째 URL)
        $sampleTitles = $this->extractSampleTitles($urls, $source);
        
        // 5. 유효한 제목이 있는지 확인
        $hasValidTitles = false;
        foreach ($sampleTitles as $title) {
            if (!empty($title) && 
                $title !== '제목 없음' && 
                strlen($title) > 5 && 
                !preg_match('/Page Not Found|404|오류|Error/i', $title)) {
                $hasValidTitles = true;
                break;
            }
        }
        
        return [
            'id' => $source['id'],
            'name' => $source['name'],
            'status' => 'verified',
            'valid' => $hasValidTitles,
            'reason' => $hasValidTitles ? '정상' : '유효한 제목이 없음',
            'policy_count' => count($urls),
            'html_size' => $htmlSize,
            'sample_titles' => $sampleTitles
        ];
    }
    
    /**
     * 정책 URL 추출
     */
    private function extractPolicyUrls($source, $html) {
        $urls = [];
        
        // 소스별 맞춤 패턴
        $patterns = [];
        
        switch ($source['id']) {
            case 7: // 고용노동부
                $patterns[] = '/href="([^"]*govSupportSubView\.do\?bbs_seq=[^"]+)"/';
                break;
            case 1: // 중소벤처기업부
                $patterns[] = '/href="([^"]*boardview[^"]+nttId=\d+[^"]*)"/';
                break;
            case 2: // K-Startup
                $patterns[] = '/href="([^"]*bizpbanc[^"]*detail[^"]*)"/';
                break;
            case 16: // 기업마당
                $patterns[] = '/href="([^"]*view\.do\?pblancId=[^"]+)"/';
                break;
            default:
                // 일반 패턴들
                $patterns[] = '/href="([^"]*(?:view|detail|read|show)[^"]*\?[^"]*(?:id|no|seq|num)=\d+[^"]*)"/';
                $patterns[] = '/href="([^"]*\/\d{10,}[^"]*)"/'; // 숫자 ID 기반
                break;
        }
        
        foreach ($patterns as $pattern) {
            if (preg_match_all($pattern, $html, $matches)) {
                foreach ($matches[1] as $url) {
                    $url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    
                    // 절대 URL 변환
                    if (strpos($url, 'http') !== 0) {
                        $baseUrl = parse_url($source['policy_list_url']);
                        $base = $baseUrl['scheme'] . '://' . $baseUrl['host'];
                        $url = (strpos($url, '/') === 0) ? $base . $url : $base . '/' . $url;
                    }
                    
                    if (filter_var($url, FILTER_VALIDATE_URL) && strpos($url, 'javascript:') === false) {
                        $urls[] = $url;
                    }
                }
                
                if (!empty($urls)) {
                    break; // 패턴 발견 시 중단
                }
            }
        }
        
        return array_unique($urls);
    }
    
    /**
     * 샘플 제목 추출 (최대 3개 URL)
     */
    private function extractSampleTitles($urls, $source) {
        $titles = [];
        $sampleUrls = array_slice($urls, 0, 3);
        
        foreach ($sampleUrls as $url) {
            $html = @file_get_contents($url, false, $this->context);
            if ($html === false) {
                continue;
            }
            
            $title = $this->extractTitle($html);
            $titles[] = $title;
            
            usleep(300000); // 0.3초 대기
        }
        
        return $titles;
    }
    
    /**
     * 제목 추출
     */
    private function extractTitle($html) {
        $patterns = [
            '/<dt[^>]*>제목<\/dt>\s*<dd[^>]*>(.*?)<\/dd>/is',
            '/<h2[^>]*class="[^"]*view_tit[^"]*"[^>]*>(.*?)<\/h2>/is',
            '/<h1[^>]*class="[^"]*tit[^"]*"[^>]*>(.*?)<\/h1>/is',
            '/<div[^>]*class="[^"]*subject[^"]*"[^>]*>(.*?)<\/div>/is',
            '/<h1[^>]*>(.*?)<\/h1>/is',
            '/<h2[^>]*>(.*?)<\/h2>/is',
            '/<title>(.*?)<\/title>/is',
        ];
        
        foreach ($patterns as $pattern) {
            if (preg_match($pattern, $html, $match)) {
                $title = strip_tags($match[1]);
                $title = preg_replace('/\s+/', ' ', $title);
                $title = trim($title);
                $title = html_entity_decode($title, ENT_QUOTES | ENT_HTML5, 'UTF-8');
                
                // 유효성 검사
                if (!empty($title) && strlen($title) > 5 && strlen($title) < 500) {
                    // 사이트 이름 제거
                    $title = preg_replace('/\s*[-|]\s*.*(정부|부처|기관|홈페이지|사이트).*$/i', '', $title);
                    return $title;
                }
            }
        }
        
        return '제목 없음';
    }
    
    /**
     * 검증 결과 요약 출력
     */
    private function printSummary() {
        echo "\n";
        echo "╔══════════════════════════════════════════════════════════════════════╗\n";
        echo "║                      검증 결과 요약                                  ║\n";
        echo "╚══════════════════════════════════════════════════════════════════════╝\n\n";
        
        $validCount = 0;
        $invalidCount = 0;
        
        foreach ($this->results as $result) {
            if ($result['valid']) {
                $validCount++;
            } else {
                $invalidCount++;
            }
        }
        
        echo "총 검증: " . count($this->results) . "개\n";
        echo "✅ 유효: {$validCount}개\n";
        echo "❌ 무효: {$invalidCount}개\n\n";
        
        echo "═══ 유효한 소스 ═══\n";
        foreach ($this->results as $result) {
            if ($result['valid']) {
                $name = mb_substr($result['name'], 0, 40, 'UTF-8');
                printf("  ✅ [%2d] %-40s (%d개 정책)\n", 
                    $result['id'], 
                    $name, 
                    $result['policy_count'] ?? 0
                );
            }
        }
        
        echo "\n═══ 무효한 소스 ═══\n";
        foreach ($this->results as $result) {
            if (!$result['valid']) {
                $name = mb_substr($result['name'], 0, 40, 'UTF-8');
                printf("  ❌ [%2d] %-40s : %s\n", 
                    $result['id'], 
                    $name, 
                    $result['reason']
                );
            }
        }
        
        echo "\n검증 완료: " . date('Y-m-d H:i:s') . "\n";
    }
    
    /**
     * 검증 결과 반환
     */
    public function getResults() {
        return $this->results;
    }
}

// 실행
try {
    $verifier = new PolicySourceVerifier();
    $verifier->verifyAll();
    
    $results = $verifier->getResults();
    
    // 결과를 JSON으로 저장
    file_put_contents(
        __DIR__ . '/verification_results.json',
        json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
    );
    
    echo "\n✓ 검증 결과가 verification_results.json에 저장되었습니다.\n\n";
    exit(0);
    
} catch (Exception $e) {
    echo "\n✗ 치명적 오류 발생:\n";
    echo $e->getMessage() . "\n";
    echo "\n스택 트레이스:\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
