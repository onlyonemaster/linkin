<?php

namespace App\Services;

/**
 * K-AIBA AI 검색 엔진
 * 
 * WebSearch Tool을 활용하여 정책사업을 검색하고 필터링합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 * @version 1.0
 */
class AISearchEngine
{
    private ConfigLoader $config;
    
    public function __construct(ConfigLoader $config)
    {
        $this->config = $config;
    }
    
    /**
     * 정책사업 검색
     * 
     * @param array $source 소스 정보
     * @return array 검색 결과 배열
     */
    public function search(array $source): array
    {
        echo "  🔍 Searching: {$source['name']}\n";
        
        try {
            // 1. 검색 쿼리 생성
            $query = $this->buildSearchQuery($source);
            echo "     Query: {$query}\n";
            
            // 2. WebSearch 실행 (실제 구현에서는 GenSpark WebSearch Tool 사용)
            $results = $this->executeWebSearch($query, $source);
            echo "     Found: " . count($results) . " results\n";
            
            // 3. 키워드 필터링
            $filtered = $this->filterByKeywords($results, $source);
            echo "     Filtered: " . count($filtered) . " results\n";
            
            // 4. 제외 키워드 필터링
            $excluded = $this->filterExcludeKeywords($filtered);
            echo "     After exclude: " . count($excluded) . " results\n";
            
            // 5. 수집 제한 적용
            $limits = $this->config->getCollectionLimits();
            $limited = array_slice($excluded, 0, $limits['max_items']);
            
            echo "     Final: " . count($limited) . " results\n";
            
            return $limited;
            
        } catch (\Exception $e) {
            echo "     ❌ Error: " . $e->getMessage() . "\n";
            return [];
        }
    }
    
    /**
     * 검색 쿼리 생성
     * 
     * @param array $source 소스 정보
     * @return string 검색 쿼리
     */
    private function buildSearchQuery(array $source): string
    {
        $sourceName = $source['name'];
        $keywords = $this->config->getIncludeKeywords($source);
        $year = date('Y');
        
        // 상위 3개 키워드만 사용
        $topKeywords = array_slice($keywords, 0, 3);
        
        // 예: "중소벤처기업부 AI 인공지능 스타트업 지원사업 2026"
        return sprintf(
            '%s %s 지원사업 %s',
            $sourceName,
            implode(' ', $topKeywords),
            $year
        );
    }
    
    /**
     * WebSearch 실행 (실제 검색)
     * 
     * @param string $query 검색 쿼리
     * @param array $source 소스 정보
     * @return array 검색 결과
     */
    private function executeWebSearch(string $query, array $source): array
    {
        // 🎯 개선: policy_list_url 우선 사용
        $targetUrl = !empty($source['policy_list_url']) 
                     ? $source['policy_list_url'] 
                     : $source['url'];
        
        echo "     Target URL: {$targetUrl}\n";
        
        // 리스트 페이지 크롤링
        $html = $this->fetchHTML($targetUrl);
        
        if (!$html) {
            return [];
        }
        
        // 🎯 개선: 상세 페이지 링크만 추출 (URL 패턴 기반)
        return $this->extractDetailPageLinks($html, $targetUrl, $source);
    }
    
    /**
     * 상세 페이지 링크 추출 (URL 패턴 기반)
     * 
     * @param string $html HTML
     * @param string $baseUrl 기본 URL
     * @param array $source 소스 정보
     * @return array 상세 페이지 링크 배열
     */
    private function extractDetailPageLinks(string $html, string $baseUrl, array $source): array
    {
        $links = [];
        
        // 소스별 상세 URL 패턴 가져오기
        $patterns = $this->getDetailUrlPatterns($source);
        
        // 모든 링크 추출
        preg_match_all('/<a[^>]+href=["\'](.*?)["\'][^>]*>(.*?)<\/a>/is', $html, $matches, PREG_SET_ORDER);
        
        foreach ($matches as $match) {
            $url = $match[1];
            $title = trim(strip_tags($match[2]));
            
            // 🔧 FIX: HTML entities 디코딩 (&amp; → &)
            $url = html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8');
            
            // 🔧 FIX: 빈 URL 건너뛰기
            if (empty($url) || $url === '#' || strpos($url, 'javascript:') === 0) {
                continue;
            }
            
            // 상대 URL을 절대 URL로 변환
            $absoluteUrl = $this->makeAbsoluteUrl($url, $baseUrl);
            
            // 🔧 FIX: URL 패턴 매칭 (절대 URL 전체 또는 경로 부분)
            foreach ($patterns as $pattern) {
                // 패턴이 절대 URL 또는 경로 부분에 매칭되는지 확인
                if (preg_match("#{$pattern}#i", $absoluteUrl)) {
                    $links[] = [
                        'url' => $absoluteUrl,
                        'title' => $title ?: '제목 없음'
                    ];
                    break; // 하나의 패턴만 매칭되면 충분
                }
            }
        }
        
        // 중복 제거
        $unique = [];
        $seen = [];
        foreach ($links as $link) {
            if (!isset($seen[$link['url']])) {
                $unique[] = $link;
                $seen[$link['url']] = true;
            }
        }
        
        return $unique;
    }
    
    /**
     * 소스별 상세 URL 패턴 가져오기
     * 
     * @param array $source 소스 정보
     * @return array URL 패턴 배열
     */
    private function getDetailUrlPatterns(array $source): array
    {
        // DB에 저장된 커스텀 패턴 우선
        if (!empty($source['url_patterns'])) {
            $patterns = json_decode($source['url_patterns'], true);
            if (is_array($patterns) && !empty($patterns)) {
                return $patterns;
            }
        }
        
        // 기본 패턴 (대부분의 정책사업 사이트에 적용)
        return [
            'bizpbanc-.*\.do\?.*pbancSn=\d+',     // K-Startup
            'bbs/View\.do\?.*bcIdx=\d+',          // 중소벤처기업부
            'announcement/view.*[\?&]id=\d+',     // 공고 상세
            'support/detail.*[\?&]seq=\d+',       // 지원사업 상세
            'notice/view/\d+',                    // 공지사항 상세
            'board/view\?.*no=\d+',               // 게시판 상세
            'pbanc.*view',                        // 공고 뷰
            'detail.*[\?&](idx|id|no|seq)=\d+',   // 일반 상세 패턴
        ];
    }
    
    /**
     * 상대 URL을 절대 URL로 변환
     * 
     * @param string $url URL
     * @param string $baseUrl 기본 URL
     * @return string 절대 URL
     */
    private function makeAbsoluteUrl(string $url, string $baseUrl): string
    {
        // 🔧 FIX: 빈 URL 체크
        if (empty($url)) {
            return '';
        }
        
        // 이미 절대 URL이면 그대로 반환
        if (preg_match('/^https?:\/\//i', $url)) {
            return $url;
        }
        
        // baseUrl 파싱
        $base = parse_url($baseUrl);
        $scheme = $base['scheme'] ?? 'https';
        $host = $base['host'] ?? '';
        $port = isset($base['port']) ? ':' . $base['port'] : '';
        $path = $base['path'] ?? '/';
        
        // 🔧 FIX: 절대 경로 (/)로 시작 (안전 검사 추가)
        if (isset($url[0]) && $url[0] === '/') {
            return "{$scheme}://{$host}{$port}{$url}";
        }
        
        // 상대 경로
        $dir = dirname($path);
        return "{$scheme}://{$host}{$port}{$dir}/{$url}";
    }
    
    /**
     * HTML 가져오기
     * 
     * @param string $url URL
     * @return string|null HTML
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
     * HTML에서 링크 추출
     * 
     * @param string $html HTML
     * @param string $baseUrl 기본 URL
     * @return array 링크 배열
     */
    private function extractLinks(string $html, string $baseUrl): array
    {
        $links = [];
        
        // <a> 태그에서 링크 추출
        preg_match_all('/<a[^>]+href=["\'](https?:\/\/[^"\']+)["\'][^>]*>([^<]+)<\/a>/i', $html, $matches, PREG_SET_ORDER);
        
        foreach ($matches as $match) {
            $url = $match[1];
            $title = trim(strip_tags($match[2]));
            
            // 너무 짧은 제목 제외
            if (mb_strlen($title) < 5) {
                continue;
            }
            
            $links[] = [
                'url' => $url,
                'title' => $title,
                'snippet' => mb_substr($title, 0, 200),
            ];
        }
        
        // 중복 제거 (URL 기준)
        $unique = [];
        $seen = [];
        
        foreach ($links as $link) {
            if (!isset($seen[$link['url']])) {
                $unique[] = $link;
                $seen[$link['url']] = true;
            }
        }
        
        return $unique;
    }
    
    /**
     * 키워드 필터링 (포함)
     * 
     * @param array $results 검색 결과
     * @param array $source 소스 정보
     * @return array 필터링된 결과
     */
    private function filterByKeywords(array $results, array $source): array
    {
        $includeKeywords = $this->config->getIncludeKeywords($source);
        
        if (empty($includeKeywords)) {
            return $results;
        }
        
        $filtered = [];
        
        foreach ($results as $result) {
            $text = ($result['title'] ?? '') . ' ' . ($result['snippet'] ?? '');
            $text = mb_strtolower($text);
            
            // 포함 키워드 체크
            $hasKeyword = false;
            foreach ($includeKeywords as $keyword) {
                if (mb_strpos($text, mb_strtolower($keyword)) !== false) {
                    $hasKeyword = true;
                    break;
                }
            }
            
            if ($hasKeyword) {
                $filtered[] = $result;
            }
        }
        
        return $filtered;
    }
    
    /**
     * 제외 키워드 필터링
     * 
     * @param array $results 검색 결과
     * @return array 필터링된 결과
     */
    private function filterExcludeKeywords(array $results): array
    {
        $excludeKeywords = $this->config->getExcludeKeywords();
        
        if (empty($excludeKeywords)) {
            return $results;
        }
        
        $filtered = [];
        
        foreach ($results as $result) {
            $text = ($result['title'] ?? '') . ' ' . ($result['snippet'] ?? '');
            $text = mb_strtolower($text);
            
            // 제외 키워드 체크
            $shouldExclude = false;
            foreach ($excludeKeywords as $keyword) {
                if (mb_strpos($text, mb_strtolower($keyword)) !== false) {
                    $shouldExclude = true;
                    break;
                }
            }
            
            if (!$shouldExclude) {
                $filtered[] = $result;
            }
        }
        
        return $filtered;
    }
    
    /**
     * 도메인 추출
     * 
     * @param string $url URL
     * @return string 도메인
     */
    private function extractDomain(string $url): string
    {
        $parsed = parse_url($url);
        return $parsed['host'] ?? '';
    }
    
    /**
     * 검색 통계
     * 
     * @param array $results 검색 결과
     * @return array 통계
     */
    public function getStats(array $results): array
    {
        return [
            'total' => count($results),
            'with_snippet' => count(array_filter($results, fn($r) => !empty($r['snippet']))),
            'avg_title_length' => $this->getAvgLength($results, 'title'),
        ];
    }
    
    /**
     * 평균 길이 계산
     * 
     * @param array $results 결과
     * @param string $field 필드명
     * @return float 평균 길이
     */
    private function getAvgLength(array $results, string $field): float
    {
        if (empty($results)) {
            return 0.0;
        }
        
        $total = 0;
        foreach ($results as $result) {
            $total += mb_strlen($result[$field] ?? '');
        }
        
        return $total / count($results);
    }
}
