<?php

namespace App\Services;

/**
 * 정책사업 리스트 페이지 자동 발견기
 * 
 * 각 소스의 메인 페이지에서 정책사업 리스트 페이지 URL을
 * AI를 활용하여 자동으로 찾아냅니다.
 * 
 * @author 아리
 * @date 2026-01-06
 * @version 1.0
 */
class PolicyListFinder
{
    private ConfigLoader $config;
    private ContentCrawler $crawler;
    
    public function __construct(ConfigLoader $config, ContentCrawler $crawler)
    {
        $this->config = $config;
        $this->crawler = $crawler;
    }
    
    /**
     * 소스에서 정책사업 리스트 페이지 찾기
     * 
     * @param array $source policy_sources 레코드
     * @return array|null ['url' => '...', 'confidence' => 95, 'reason' => '...']
     */
    public function findPolicyListPage(array $source): ?array
    {
        echo "  🔍 Finding list page for: {$source['name']}\n";
        
        try {
            // 1단계: 메인 페이지 크롤링
            $mainUrl = $source['url'];
            $html = $this->fetchHTML($mainUrl);
            
            if (!$html) {
                echo "     ❌ Failed to fetch main page\n";
                return null;
            }
            
            // 2단계: 후보 링크 추출
            $candidates = $this->extractCandidateLinks($html, $mainUrl);
            
            if (empty($candidates)) {
                echo "     ⚠️ No candidate links found\n";
                return null;
            }
            
            echo "     Found " . count($candidates) . " candidate links\n";
            
            // 3단계: AI로 최적 링크 선택
            $bestLink = $this->selectBestLinkWithAI($candidates, $source);
            
            if ($bestLink) {
                echo "     ✅ Found: {$bestLink['url']}\n";
                echo "        Confidence: {$bestLink['confidence']}%\n";
            }
            
            return $bestLink;
            
        } catch (\Exception $e) {
            echo "     ❌ Error: " . $e->getMessage() . "\n";
            return null;
        }
    }
    
    /**
     * HTML 가져오기
     */
    private function fetchHTML(string $url): ?string
    {
        $timeout = $this->config->getInt('timeout', 30);
        
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 K-AIBA Bot'
        ]);
        
        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200 || !$html) {
            return null;
        }
        
        return $html;
    }
    
    /**
     * 후보 링크 추출
     */
    private function extractCandidateLinks(string $html, string $baseUrl): array
    {
        $candidates = [];
        
        // 정책사업 관련 키워드
        $keywords = [
            '공고' => 30, '모집' => 30, '지원사업' => 30, '사업공고' => 30,
            'announcement' => 25, 'support' => 25, 'bizpbanc' => 25,
            'notice' => 20, '정책' => 20, 'policy' => 20,
            '신청' => 15, 'apply' => 15, '접수' => 15,
        ];
        
        // <a> 태그 파싱
        preg_match_all('#<a[^>]+href=["\'](.*?)["\'][^>]*>(.*?)</a>#is', $html, $matches, PREG_SET_ORDER);
        
        foreach ($matches as $match) {
            $url = $match[1];
            $text = strip_tags($match[2]);
            
            // 상대 URL을 절대 URL로 변환
            $url = $this->makeAbsoluteUrl($url, $baseUrl);
            
            // 외부 도메인 제외
            if (!$this->isSameDomain($url, $baseUrl)) {
                continue;
            }
            
            // 키워드 매칭
            $score = 0;
            $matchedKeywords = [];
            
            foreach ($keywords as $keyword => $points) {
                if (mb_stripos($text, $keyword) !== false || mb_stripos($url, $keyword) !== false) {
                    $score += $points;
                    $matchedKeywords[] = $keyword;
                }
            }
            
            if ($score > 0) {
                $candidates[] = [
                    'url' => $url,
                    'text' => mb_substr($text, 0, 100),
                    'score' => $score,
                    'keywords' => $matchedKeywords
                ];
            }
        }
        
        // 점수 높은 순으로 정렬
        usort($candidates, fn($a, $b) => $b['score'] - $a['score']);
        
        // 상위 10개만 반환
        return array_slice($candidates, 0, 10);
    }
    
    /**
     * AI로 최적 링크 선택
     */
    private function selectBestLinkWithAI(array $candidates, array $source): ?array
    {
        try {
            // AI 설정
            $aiConfig = $this->config->getAIConfig();
            
            // 프롬프트 구성
            $prompt = $this->buildPrompt($candidates, $source);
            
            // AI 호출
            $response = $this->callDeepSeekAPI($prompt, $aiConfig['api_key'], $aiConfig['model'], $aiConfig['timeout']);
            
            // 응답 파싱
            $result = $this->parseResponse($response);
            
            return $result;
            
        } catch (\Exception $e) {
            // AI 실패 시 점수 기반 선택
            if (!empty($candidates)) {
                return [
                    'url' => $candidates[0]['url'],
                    'confidence' => 70,
                    'reason' => "AI 실패 - 키워드 점수 기반 선택 (점수: {$candidates[0]['score']})"
                ];
            }
            return null;
        }
    }
    
    /**
     * AI 프롬프트 구성
     */
    private function buildPrompt(array $candidates, array $source): string
    {
        $sourceName = $source['name'];
        $candidatesJson = json_encode($candidates, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        
        return <<<PROMPT
당신은 한국 정부 및 공공기관 웹사이트 분석 전문가입니다.

**임무:**
"{$sourceName}" 웹사이트에서 "정책사업 공고 리스트 페이지"를 찾아주세요.

**정책사업 리스트 페이지란:**
- 여러 정책사업 공고들이 목록 형태로 나열된 페이지
- 예: "모집 중인 사업", "지원사업 공고", "사업공고 목록", "공고/공시"
- 각 항목을 클릭하면 상세 페이지로 이동

**후보 링크들:**
{$candidatesJson}

**분석 기준:**
1. URL 패턴 (list, board, announcement, bizpbanc, notice, pbanc 등 포함)
2. 링크 텍스트 ("공고", "모집", "지원사업", "사업공고" 등 포함)
3. 실제 정책사업 리스트 페이지일 가능성
4. 점수가 높을수록 좋지만, 실제 내용이 더 중요

**응답 형식 (JSON):**
```json
{
  "selected_index": 0,
  "url": "선택한 URL",
  "confidence": 95,
  "reason": "선택 이유를 한글로 간단히 설명"
}
```

가장 적합한 링크를 선택하고 신뢰도(0-100)를 평가해주세요.
만약 적합한 링크가 없다면 selected_index를 -1로, confidence를 0으로 설정하세요.
PROMPT;
    }
    
    /**
     * DeepSeek API 호출
     */
    private function callDeepSeekAPI(string $prompt, string $apiKey, string $model, int $timeout): string
    {
        $ch = curl_init('https://api.deepseek.com/v1/chat/completions');
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $apiKey,
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a Korean policy website expert. Respond only with valid JSON.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.3,
                'max_tokens' => 500
            ]),
            CURLOPT_TIMEOUT => $timeout
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            throw new \Exception("DeepSeek API error: {$error}");
        }
        
        if ($httpCode !== 200) {
            throw new \Exception("DeepSeek API returned HTTP {$httpCode}");
        }
        
        $data = json_decode($response, true);
        
        if (!isset($data['choices'][0]['message']['content'])) {
            throw new \Exception("Invalid DeepSeek API response");
        }
        
        return $data['choices'][0]['message']['content'];
    }
    
    /**
     * AI 응답 파싱
     */
    private function parseResponse(string $response): ?array
    {
        // JSON 추출
        $json = preg_replace('#```json\n?|\n?```#', '', $response);
        $json = trim($json);
        
        $data = json_decode($json, true);
        
        if (!$data) {
            throw new \Exception("Failed to parse AI response as JSON");
        }
        
        // selected_index가 -1이면 null 반환
        if (($data['selected_index'] ?? -1) < 0) {
            return null;
        }
        
        return [
            'url' => $data['url'] ?? '',
            'confidence' => $data['confidence'] ?? 0,
            'reason' => $data['reason'] ?? '알 수 없음'
        ];
    }
    
    /**
     * 상대 URL을 절대 URL로 변환
     */
    private function makeAbsoluteUrl(string $url, string $baseUrl): string
    {
        // 이미 절대 URL이면 그대로 반환
        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }
        
        // baseUrl 파싱
        $base = parse_url($baseUrl);
        $scheme = $base['scheme'] ?? 'https';
        $host = $base['host'] ?? '';
        $port = isset($base['port']) ? ':' . $base['port'] : '';
        $path = $base['path'] ?? '/';
        
        // 절대 경로 (/)로 시작
        if ($url[0] === '/') {
            return "{$scheme}://{$host}{$port}{$url}";
        }
        
        // 상대 경로
        $dir = dirname($path);
        return "{$scheme}://{$host}{$port}{$dir}/{$url}";
    }
    
    /**
     * 같은 도메인인지 확인
     */
    private function isSameDomain(string $url1, string $url2): bool
    {
        $domain1 = parse_url($url1, PHP_URL_HOST);
        $domain2 = parse_url($url2, PHP_URL_HOST);
        return $domain1 === $domain2;
    }
}
