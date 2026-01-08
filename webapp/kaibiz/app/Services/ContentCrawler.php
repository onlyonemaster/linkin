<?php

namespace App\Services;

/**
 * K-AIBA 콘텐츠 크롤러
 * 
 * Crawler API를 활용하여 정책사업 페이지의 전체 내용을 수집합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 * @version 1.0
 */
class ContentCrawler
{
    private ConfigLoader $config;
    private ?PolicyPageValidator $validator = null;
    private array $stats = [
        'success' => 0,
        'failed' => 0,
        'total_bytes' => 0,
        'skipped_by_validation' => 0,
    ];
    
    public function __construct(ConfigLoader $config, ?PolicyPageValidator $validator = null)
    {
        $this->config = $config;
        $this->validator = $validator;
    }
    
    /**
     * URL에서 전체 내용 가져오기 (하이브리드 검증 포함)
     * 
     * @param string $url URL
     * @param array|null $source 소스 정보 (검증용)
     * @return array|null [title, content, html, length, fetched_at, validation]
     */
    public function fetch(string $url, ?array $source = null): ?array
    {
        try {
            echo "     📥 Fetching: {$url}\n";
            
            // 1. Crawler 실행
            $html = $this->crawlPage($url);
            
            if (!$html) {
                echo "        ❌ Failed to fetch HTML\n";
                $this->stats['failed']++;
                return null;
            }
            
            // 2. HTML → 텍스트 변환
            $text = $this->htmlToText($html);
            
            // 🎯 3. 하이브리드 검증 (선택적)
            $validation = null;
            if ($this->validator && $source) {
                $validation = $this->validator->validate($url, $html, $text, $source);
                
                if (!$validation['is_valid']) {
                    echo "        ❌ Validation failed (Stage {$validation['stage']}): {$validation['reason']}\n";
                    $this->stats['skipped_by_validation']++;
                    
                    // 검증 실패 정보를 포함하여 반환 (null 대신)
                    return [
                        'title' => '',
                        'content' => $text,
                        'html' => $html,
                        'length' => mb_strlen($text),
                        'fetched_at' => date('Y-m-d H:i:s'),
                        'validation' => $validation
                    ];
                }
                
                echo "        ✅ Validation passed (Stage {$validation['stage']}, {$validation['confidence']}%)\n";
            } elseif ($this->validator && !$source) {
                // validator는 있지만 source가 없으면 URL만으로 검증
                $validation = $this->validator->validate($url, $html, $text, null);
            }
            
            // 4. 최소 길이 체크
            $minLength = $this->config->getInt('min_content_length', 100);
            if (mb_strlen($text) < $minLength) {
                echo "        ❌ Content too short: " . mb_strlen($text) . " < {$minLength}\n";
                $this->stats['failed']++;
                return null;
            }
            
            // 5. 제목 추출 (DeepSeek AI 사용)
            echo "        🔍 제목 추출 중 (DeepSeek AI)...\n";
            $title = $this->extractTitleWithAI($html, $text);
            echo "        📝 추출된 제목: {$title}\n";
            
            $this->stats['success']++;
            $this->stats['total_bytes'] += strlen($text);
            
            echo "        ✅ Success: " . mb_strlen($text) . " characters\n";
            
            return [
                'title' => $title,
                'content' => $text, // 🎉 전체 내용!
                'html' => $html, // HTML 원본도 저장
                'length' => mb_strlen($text),
                'fetched_at' => date('Y-m-d H:i:s'),
                'validation' => $validation // 검증 결과 포함 (항상 정의됨)
            ];
            
        } catch (\Exception $e) {
            echo "        ❌ Error: " . $e->getMessage() . "\n";
            $this->stats['failed']++;
            error_log("ContentCrawler error for {$url}: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * 페이지 크롤링
     * 
     * @param string $url URL
     * @return string|null HTML
     */
    private function crawlPage(string $url): ?string
    {
        $timeout = $this->config->getInt('timeout', 30);
        $retryCount = $this->config->getInt('retry_count', 3);
        
        for ($i = 0; $i < $retryCount; $i++) {
            try {
                $html = $this->fetchWithCurl($url, $timeout);
                
                if ($html) {
                    return $html;
                }
                
                // 재시도
                if ($i < $retryCount - 1) {
                    echo "        ⚠️  Retry " . ($i + 1) . "/{$retryCount}\n";
                    sleep(1);
                }
                
            } catch (\Exception $e) {
                if ($i === $retryCount - 1) {
                    throw $e;
                }
            }
        }
        
        return null;
    }
    
    /**
     * cURL로 페이지 가져오기
     * 
     * @param string $url URL
     * @param int $timeout 타임아웃
     * @return string|null HTML
     */
    private function fetchWithCurl(string $url, int $timeout): ?string
    {
        $ch = curl_init($url);
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 5,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 K-AIBA Bot',
            CURLOPT_HTTPHEADER => [
                'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                'Accept-Language: ko-KR,ko;q=0.9,en;q=0.8',
                'Accept-Encoding: gzip, deflate',
                'Connection: keep-alive',
            ],
            CURLOPT_ENCODING => '', // gzip 자동 처리
        ]);
        
        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new \Exception("cURL error: {$error}");
        }
        
        if ($httpCode !== 200) {
            throw new \Exception("HTTP {$httpCode}");
        }
        
        if (!$html) {
            return null;
        }
        
        // 인코딩 변환 (EUC-KR → UTF-8)
        $html = $this->convertEncoding($html);
        
        return $html;
    }
    
    /**
     * 인코딩 변환
     * 
     * @param string $html HTML
     * @return string UTF-8 HTML
     */
    private function convertEncoding(string $html): string
    {
        // charset 메타 태그에서 인코딩 감지
        if (preg_match('/<meta[^>]+charset=["\']?([^"\'>\s]+)/i', $html, $matches)) {
            $charset = strtoupper($matches[1]);
            
            if ($charset !== 'UTF-8' && in_array($charset, ['EUC-KR', 'CP949', 'ISO-8859-1'])) {
                $converted = @iconv($charset, 'UTF-8//IGNORE', $html);
                if ($converted) {
                    return $converted;
                }
            }
        }
        
        // 인코딩 자동 감지
        $encoding = mb_detect_encoding($html, ['UTF-8', 'EUC-KR', 'CP949', 'ISO-8859-1'], true);
        if ($encoding && $encoding !== 'UTF-8') {
            $converted = @mb_convert_encoding($html, 'UTF-8', $encoding);
            if ($converted) {
                return $converted;
            }
        }
        
        return $html;
    }
    
    /**
     * HTML을 깨끗한 텍스트로 변환
     * 
     * @param string $html HTML
     * @return string 텍스트
     */
    private function htmlToText(string $html): string
    {
        // 1. script, style, nav, footer, aside 태그 제거
        $html = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);
        $html = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $html);
        $html = preg_replace('/<nav\b[^>]*>(.*?)<\/nav>/is', '', $html);
        $html = preg_replace('/<footer\b[^>]*>(.*?)<\/footer>/is', '', $html);
        $html = preg_replace('/<aside\b[^>]*>(.*?)<\/aside>/is', '', $html);
        
        // 2. 특수 태그를 줄바꿈으로
        $html = preg_replace('/<\/(p|div|h[1-6]|li|tr|br)>/i', "\n", $html);
        
        // 3. HTML 태그 제거
        $text = strip_tags($html);
        
        // 4. HTML 엔티티 디코딩
        $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        
        // 5. 여러 공백을 하나로
        $text = preg_replace('/[ \t]+/', ' ', $text);
        
        // 6. 여러 줄바꿈을 최대 2개로
        $text = preg_replace('/\n{3,}/', "\n\n", $text);
        
        // 7. 각 줄 trim
        $lines = explode("\n", $text);
        $lines = array_map('trim', $lines);
        $lines = array_filter($lines, fn($line) => $line !== '');
        
        return trim(implode("\n", $lines));
    }
    
    /**
     * DeepSeek AI로 제목 추출 (정확도 향상)
     * 
     * @param string $html HTML 원본
     * @param string $text 텍스트 내용
     * @return string 제목
     */
    private function extractTitleWithAI(string $html, string $text): string
    {
        try {
            // 1. HTML <h1>, <h2> 태그에서 제목 후보 찾기
            $candidates = [];
            
            // <h1> 태그
            if (preg_match_all('/<h1[^>]*>(.*?)<\/h1>/is', $html, $matches)) {
                foreach ($matches[1] as $match) {
                    $h1Title = trim(strip_tags($match));
                    if (!empty($h1Title) && mb_strlen($h1Title) >= 10 && mb_strlen($h1Title) < 200) {
                        $candidates[] = ['source' => 'h1', 'title' => $h1Title, 'priority' => 10];
                    }
                }
            }
            
            // <h2> 태그
            if (preg_match_all('/<h2[^>]*>(.*?)<\/h2>/is', $html, $matches)) {
                foreach ($matches[1] as $match) {
                    $h2Title = trim(strip_tags($match));
                    if (!empty($h2Title) && mb_strlen($h2Title) >= 10 && mb_strlen($h2Title) < 200) {
                        $candidates[] = ['source' => 'h2', 'title' => $h2Title, 'priority' => 8];
                    }
                }
            }
            
            // <title> 태그
            if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $html, $matches)) {
                $htmlTitle = trim(strip_tags($matches[1]));
                // 네비게이션 텍스트 필터링
                if (!preg_match('/(^HOME|>|메뉴|바로가기)/i', $htmlTitle) && 
                    !empty($htmlTitle) && 
                    mb_strlen($htmlTitle) >= 10 && 
                    mb_strlen($htmlTitle) < 200) {
                    $candidates[] = ['source' => 'title', 'title' => $htmlTitle, 'priority' => 5];
                }
            }
            
            // 2. 정책사업 키워드가 포함된 후보 우선순위 높임
            $policyKeywords = ['공고', '모집', '지원', '사업', '신청', '접수', '선정'];
            foreach ($candidates as &$candidate) {
                foreach ($policyKeywords as $keyword) {
                    if (mb_strpos($candidate['title'], $keyword) !== false) {
                        $candidate['priority'] += 5;
                        break;
                    }
                }
            }
            
            // 우선순위로 정렬
            usort($candidates, fn($a, $b) => $b['priority'] - $a['priority']);
            
            // 3. 최고 우선순위 후보가 충분히 좋으면 반환
            if (!empty($candidates) && $candidates[0]['priority'] >= 15) {
                return $candidates[0]['title'];
            }
            
            // 4. DeepSeek AI로 최종 판단 (후보가 여러 개이거나 애매할 때)
            if (count($candidates) > 1 || (empty($candidates))) {
                $textSample = mb_substr($text, 0, 1500); // 처음 1500자
                
                $candidatesList = '';
                if (!empty($candidates)) {
                    $candidatesList = "\n# 제목 후보 (HTML에서 추출)\n";
                    foreach (array_slice($candidates, 0, 5) as $i => $c) {
                        $candidatesList .= ($i + 1) . ". [{$c['source']}] {$c['title']}\n";
                    }
                }
                
                $prompt = <<<PROMPT
당신은 정책사업 공고 페이지 제목 추출 전문가입니다.

# 임무
다음 정책사업 공고 페이지의 **정확한 제목(사업명)**을 추출하세요.
{$candidatesList}
# 페이지 내용
{$textSample}

# 제목 선택 규칙
1. **정책사업명, 지원사업명, 모집공고명**을 제목으로 선택
2. 제목에는 보통 "공고", "모집", "지원", "선정", "신청" 등의 키워드 포함
3. 네비게이션, 메뉴, 경로(예: "HOME>정책정보>공고")는 **절대 제외**
4. 연도, 차수, 지역 정보가 있으면 포함 (예: "2026년", "[전남]")
5. 최대 200자 이내

# 출력 형식
제목만 출력하세요. 설명, 이유, 추가 정보 불필요.

올바른 예시:
- 2026년 중소기업 기술개발 지원사업 참여기업 모집 공고
- [전남] 2026년 글로벌 IP스타기업 육성 모집 공고
- 2026년 제1차 창업지원 프로그램 참가자 선정 공고

잘못된 예시:
- 기업마당>정책정보>지원사업 공고 (네비게이션)
- HOME>공지사항 (경로)
- 알림마당 (메뉴)
PROMPT;

                $apiKey = getenv('DEEPSEEK_API_KEY') ?: 'sk-50bd9958ccc546b7a8307019c36a0524';
                $apiUrl = getenv('DEEPSEEK_API_URL') ?: 'https://api.deepseek.com/v1';
                
                $ch = curl_init();
                curl_setopt_array($ch, [
                    CURLOPT_URL => $apiUrl . '/chat/completions',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_POST => true,
                    CURLOPT_POSTFIELDS => json_encode([
                        'model' => 'deepseek-chat',
                        'messages' => [
                            ['role' => 'system', 'content' => '당신은 정책사업 공고 제목 추출 전문가입니다. 제목만 간결하게 답변하세요.'],
                            ['role' => 'user', 'content' => $prompt]
                        ],
                        'temperature' => 0.1,
                        'max_tokens' => 150
                    ]),
                    CURLOPT_HTTPHEADER => [
                        'Content-Type: application/json',
                        'Authorization: Bearer ' . $apiKey
                    ],
                    CURLOPT_TIMEOUT => 15
                ]);
                
                $response = curl_exec($ch);
                $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);
                
                if ($httpCode === 200 && $response) {
                    $result = json_decode($response, true);
                    if (isset($result['choices'][0]['message']['content'])) {
                        $aiTitle = trim($result['choices'][0]['message']['content']);
                        // 따옴표 제거
                        $aiTitle = trim($aiTitle, "\"'");
                        
                        if (!empty($aiTitle) && mb_strlen($aiTitle) >= 10 && mb_strlen($aiTitle) < 300) {
                            return mb_substr($aiTitle, 0, 200);
                        }
                    }
                }
            }
            
            // 5. 최고 우선순위 후보 반환 (AI 실패 시)
            if (!empty($candidates)) {
                return $candidates[0]['title'];
            }
            
        } catch (\Exception $e) {
            // AI 추출 실패 시 폴백
        }
        
        // 6. 모든 방법 실패 시 텍스트에서 추출 (폴백)
        return $this->extractTitleFallback($text);
    }
    
    /**
     * 제목 추출 (폴백 방식)
     * 
     * @param string $content 텍스트 내용
     * @return string 제목
     */
    private function extractTitleFallback(string $content): string
    {
        $lines = explode("\n", $content);
        $firstLine = trim($lines[0] ?? '');
        
        // 너무 길면 자르기
        if (mb_strlen($firstLine) > 200) {
            return mb_substr($firstLine, 0, 200);
        }
        
        // 너무 짧으면 다음 줄과 합치기
        if (mb_strlen($firstLine) < 10 && isset($lines[1])) {
            $secondLine = trim($lines[1]);
            $combined = $firstLine . ' ' . $secondLine;
            return mb_substr($combined, 0, 200);
        }
        
        return $firstLine ?: '제목 없음';
    }
    
    /**
     * 제목 추출 (구버전 - deprecated)
     * 
     * @param string $content 내용
     * @return string 제목
     * @deprecated Use extractTitleWithAI() instead
     */
    private function extractTitle(string $content): string
    {
        return $this->extractTitleFallback($content);
    }
    
    /**
     * 통계 가져오기
     * 
     * @return array 통계
     */
    public function getStats(): array
    {
        return $this->stats;
    }
    
    /**
     * 통계 초기화
     */
    public function resetStats(): void
    {
        $this->stats = [
            'success' => 0,
            'failed' => 0,
            'total_bytes' => 0,
        ];
    }
}
