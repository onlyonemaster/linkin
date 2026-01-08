<?php

namespace App\Services;

/**
 * DeepSeek AI 기반 링크 추출기 (하이브리드 방식)
 * 
 * 정책사업 리스트 페이지에서 개별 상세 페이지 링크를 추출합니다.
 * 
 * 전략:
 * 1. HTML에서 모든 <a> 태그 추출
 * 2. 정규식으로 1차 필터링 (빠른 필터링)
 * 3. DeepSeek AI로 최종 검증 (정확도 향상)
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 * @version 2.0 (Hybrid)
 */
class DeepSeekLinkExtractor
{
    private ConfigLoader $config;
    private string $apiKey;
    private string $apiUrl;
    private string $model;
    
    public function __construct(ConfigLoader $config)
    {
        $this->config = $config;
        
        // DeepSeek API 설정
        $this->apiKey = getenv('DEEPSEEK_API_KEY') ?: 'sk-50bd9958ccc546b7a8307019c36a0524';
        $this->apiUrl = getenv('DEEPSEEK_API_URL') ?: 'https://api.deepseek.com/v1';
        $this->model = 'deepseek-chat'; // 비용 효율적인 Chat 모델 사용
    }
    
    /**
     * 리스트 페이지에서 상세 페이지 링크 추출 (하이브리드 방식)
     * 
     * @param string $html HTML 콘텐츠
     * @param array $source 소스 정보
     * @return array 추출된 링크 배열
     */
    public function extractLinks(string $html, array $source): array
    {
        echo "  🤖 DeepSeek AI 하이브리드 링크 추출 중...\n";
        
        try {
            // 1단계: HTML에서 <a> 태그 추출
            $allLinks = $this->extractAllLinksFromHTML($html, $source);
            echo "     📋 HTML에서 총 " . count($allLinks) . "개 링크 발견\n";
            
            if (count($allLinks) === 0) {
                echo "     ⚠️  링크가 없음, 종료\n";
                return [];
            }
            
            // 2단계: 정규식으로 1차 필터링 (빠른 필터링)
            $regexFiltered = $this->filterLinksWithRegex($allLinks, $source);
            echo "     🔍 정규식 필터링: " . count($regexFiltered) . "개 후보\n";
            
            // 3단계: DeepSeek AI로 최종 검증 (정규식 결과가 많으면 AI 생략)
            if (count($regexFiltered) > 0 && count($regexFiltered) <= 100) {
                echo "     🤖 DeepSeek AI 최종 검증 중...\n";
                $aiFiltered = $this->verifyLinksWithAI($regexFiltered, $source);
                echo "     ✅ AI 검증 완료: " . count($aiFiltered) . "개 링크\n";
                return $aiFiltered;
            } else if (count($regexFiltered) > 100) {
                echo "     ⚠️  링크 너무 많음 (" . count($regexFiltered) . "개), AI 생략하고 정규식 결과 사용\n";
                return array_slice($regexFiltered, 0, 100); // 최대 100개만 반환
            } else {
                echo "     ⚠️  정규식 필터링 결과 없음, 전체 링크를 AI로 검증\n";
                // 전체 링크가 너무 많으면 샘플링
                $sample = count($allLinks) > 50 
                    ? array_slice(array_column($allLinks, 'url'), 0, 50)
                    : array_column($allLinks, 'url');
                return $this->verifyLinksWithAI($sample, $source);
            }
            
        } catch (\Exception $e) {
            echo "     ❌ Error: " . $e->getMessage() . "\n";
            return [];
        }
    }
    
    /**
     * HTML에서 모든 링크 추출
     * 
     * @param string $html HTML 콘텐츠
     * @param array $source 소스 정보
     * @return array 링크 배열 [['url' => '...', 'text' => '...'], ...]
     */
    private function extractAllLinksFromHTML(string $html, array $source): array
    {
        $links = [];
        $baseUrl = $this->getBaseUrl($source['url']);
        
        // DOMDocument로 HTML 파싱
        $dom = new \DOMDocument();
        @$dom->loadHTML(mb_convert_encoding($html, 'HTML-ENTITIES', 'UTF-8'));
        
        $anchorTags = $dom->getElementsByTagName('a');
        
        foreach ($anchorTags as $tag) {
            $href = $tag->getAttribute('href');
            $text = trim($tag->textContent);
            
            if (empty($href) || $href === '#' || strpos($href, 'javascript:') === 0) {
                continue;
            }
            
            // 절대 URL로 변환
            $absoluteUrl = $this->makeAbsoluteUrl($href, $baseUrl, $source['url']);
            
            if ($absoluteUrl && filter_var($absoluteUrl, FILTER_VALIDATE_URL)) {
                $links[] = [
                    'url' => $absoluteUrl,
                    'text' => mb_substr($text, 0, 100) // 텍스트 길이 제한
                ];
            }
        }
        
        return $links;
    }
    
    /**
     * 정규식으로 링크 필터링
     * 
     * @param array $links 링크 배열
     * @param array $source 소스 정보
     * @return array 필터링된 링크 URL 배열
     */
    private function filterLinksWithRegex(array $links, array $source): array
    {
        $filtered = [];
        
        // 상세 페이지 패턴 (긍정)
        $includePatterns = [
            '/view\.do/i',
            '/nttView/i',
            '/board\/view/i',
            '/bbs\/view/i',
            '/detail/i',
            '/view\//i',
            '/[?&]bcIdx=/i',
            '/[?&]nttSn=/i',
            '/[?&]seq=/i',
            '/[?&]idx=/i',
            '/[?&]bIdx=/i',
            '/[?&]no=/i',
            '/[?&]sno=/i',
            '/[?&]pblancId=/i',
            '/\/\d+$/i' // 끝에 숫자
        ];
        
        // 제외 패턴 (부정)
        $excludePatterns = [
            '/list\.do/i',
            '/nttList/i',
            '/board\/list/i',
            '/bbs\/list/i',
            '/menuCd=/i',            // 메뉴 페이지
            '/siteCd=/i',            // 사이트 코드 (네비게이션)
            '/article\//i',          // 기사/목록
            '/contents\//i',         // 컨텐츠 (일반적으로 메뉴)
            '/login/i',
            '/logout/i',
            '/search/i',
            '/download/i',
            '/print/i',
            '/excel/i',
            '/pdf/i',
            '/mailto:/i',
            '/\.(jpg|png|gif|pdf|doc|xls|zip)$/i'
        ];
        
        foreach ($links as $linkData) {
            $url = $linkData['url'];
            $text = $linkData['text'];
            
            // 제외 패턴 체크
            $shouldExclude = false;
            foreach ($excludePatterns as $pattern) {
                if (preg_match($pattern, $url)) {
                    $shouldExclude = true;
                    break;
                }
            }
            
            if ($shouldExclude) {
                continue;
            }
            
            // 포함 패턴 체크
            $shouldInclude = false;
            foreach ($includePatterns as $pattern) {
                if (preg_match($pattern, $url)) {
                    $shouldInclude = true;
                    break;
                }
            }
            
            if ($shouldInclude) {
                $filtered[] = $url;
            }
        }
        
        return array_unique($filtered);
    }
    
    /**
     * DeepSeek AI로 링크 검증
     * 
     * @param array $links 링크 배열 (URL 문자열 배열)
     * @param array $source 소스 정보
     * @return array 검증된 링크 배열
     */
    private function verifyLinksWithAI(array $links, array $source): array
    {
        // 링크가 너무 많으면 샘플링
        if (count($links) > 50) {
            echo "     ⚠️  링크 너무 많음 (" . count($links) . "개), 처음 50개만 AI 검증\n";
            $links = array_slice($links, 0, 50);
        }
        
        $sourceName = $source['name'];
        $linksList = implode("\n", array_map(function($url, $idx) {
            return ($idx + 1) . ". " . $url;
        }, $links, array_keys($links)));
        
        $prompt = <<<PROMPT
당신은 정책사업 공고 페이지 분석 전문가입니다.

# 임무
"{$sourceName}"의 정책사업 공고 리스트 페이지에서 추출한 다음 링크들 중에서,
**개별 정책사업 상세 페이지**로 가는 링크만 선택하세요.

# 중요 개념
- **리스트 페이지**: 여러 공고들의 목록을 보여주는 페이지 (List.do, nttList 등)
- **상세 페이지**: 하나의 공고 내용을 자세히 보여주는 페이지 (View.do, nttView 등)
- 우리가 찾는 것: **상세 페이지** 링크입니다!

# 추출된 링크 목록
{$linksList}

# 선택 기준
✅ 포함:
- 정책사업, 지원사업, 공고, 모집 등의 **상세 페이지**
- URL 패턴: View.do, nttView, /view/, /detail/, ?bcIdx=, ?nttSn=, ?seq= 등

❌ 제외:
- 리스트 페이지 (List.do, nttList 등)
- 네비게이션/검색/필터 링크
- 채용, 입찰, FAQ, 공지사항
- 다운로드/프린트/엑셀 링크

# 출력 형식
JSON 배열로만 응답하세요. 설명 불필요.

```json
[
  "https://example.com/view?id=1",
  "https://example.com/view?id=2"
]
```
PROMPT;
        
        try {
            $response = $this->callDeepSeekAPI($prompt);
            return $this->parseAIResponse($response);
        } catch (\Exception $e) {
            echo "     ⚠️  AI 검증 실패: " . $e->getMessage() . ", 정규식 결과 반환\n";
            return $links; // AI 실패 시 정규식 결과 반환
        }
    }
    
    /**
     * DeepSeek API 호출
     * 
     * @param string $prompt 프롬프트
     * @return string API 응답
     */
    private function callDeepSeekAPI(string $prompt): string
    {
        $ch = curl_init();
        
        $data = [
            'model' => $this->model,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => '당신은 정확하고 신뢰할 수 있는 웹 페이지 분석 전문가입니다. JSON 형식으로만 답변하세요.'
                ],
                [
                    'role' => 'user',
                    'content' => $prompt
                ]
            ],
            'temperature' => 0.1, // 낮은 온도로 일관성 있는 결과
            'max_tokens' => 2000
        ];
        
        curl_setopt_array($ch, [
            CURLOPT_URL => $this->apiUrl . '/chat/completions',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $this->apiKey
            ],
            CURLOPT_TIMEOUT => 60
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            throw new \Exception('DeepSeek API Error: ' . curl_error($ch));
        }
        
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new \Exception("DeepSeek API HTTP {$httpCode}: {$response}");
        }
        
        $result = json_decode($response, true);
        
        if (!isset($result['choices'][0]['message']['content'])) {
            throw new \Exception('Invalid DeepSeek API response');
        }
        
        return $result['choices'][0]['message']['content'];
    }
    
    /**
     * DeepSeek AI 응답 파싱
     * 
     * @param string $response DeepSeek API 응답
     * @return array 링크 배열
     */
    private function parseAIResponse(string $response): array
    {
        // JSON 파싱 시도 (배열 형식)
        $data = json_decode($response, true);
        
        if (json_last_error() === JSON_ERROR_NONE && is_array($data)) {
            // 배열 형식: ["url1", "url2", ...]
            $links = [];
            foreach ($data as $item) {
                if (is_string($item) && filter_var($item, FILTER_VALIDATE_URL)) {
                    $links[] = $item;
                }
            }
            return array_unique($links);
        }
        
        // JSON 파싱 실패 시, 정규식으로 URL 추출
        echo "     ⚠️  JSON 파싱 실패, 정규식으로 URL 추출\n";
        preg_match_all('/(https?:\/\/[^\s"\'<>]+)/i', $response, $matches);
        
        if (!empty($matches[1])) {
            $links = [];
            foreach ($matches[1] as $url) {
                $url = trim($url, '.,;:)]}');
                if (filter_var($url, FILTER_VALIDATE_URL)) {
                    $links[] = $url;
                }
            }
            return array_unique($links);
        }
        
        return [];
    }
    
    /**
     * Base URL 추출
     * 
     * @param string $url URL
     * @return string Base URL (scheme + host)
     */
    private function getBaseUrl(string $url): string
    {
        $parsed = parse_url($url);
        return ($parsed['scheme'] ?? 'https') . '://' . ($parsed['host'] ?? '');
    }
    
    /**
     * 상대 URL을 절대 URL로 변환
     * 
     * @param string $href 상대 또는 절대 URL
     * @param string $baseUrl Base URL
     * @param string $currentUrl 현재 페이지 URL
     * @return string|null 절대 URL
     */
    private function makeAbsoluteUrl(string $href, string $baseUrl, string $currentUrl): ?string
    {
        // 이미 절대 URL
        if (preg_match('/^https?:\/\//i', $href)) {
            return $href;
        }
        
        // Protocol-relative URL
        if (strpos($href, '//') === 0) {
            return 'https:' . $href;
        }
        
        // Absolute path
        if (strpos($href, '/') === 0) {
            return $baseUrl . $href;
        }
        
        // Relative path
        $currentDir = dirname($currentUrl);
        return $currentDir . '/' . $href;
    }
    
    /**
     * 통계 정보 반환
     * 
     * @return array 통계
     */
    public function getStats(): array
    {
        return [
            'model' => $this->model,
            'api_url' => $this->apiUrl
        ];
    }
}
