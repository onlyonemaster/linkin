<?php

namespace App\Services;

/**
 * 정책사업 페이지 검증기 (하이브리드 방식)
 * 
 * URL 패턴 + HTML 구조 + AI 분석을 3단계로 검증하여
 * 정책사업 페이지인지 판단합니다.
 * 
 * @author 아리
 * @date 2026-01-06
 * @version 1.0
 */
class PolicyPageValidator
{
    private ConfigLoader $config;
    
    public function __construct(ConfigLoader $config)
    {
        $this->config = $config;
    }
    
    /**
     * 하이브리드 검증: 정책사업 페이지인지 판단
     * 
     * 3단계 검증:
     * 1. URL 패턴 체크 (빠른 필터링)
     * 2. HTML 구조 점수 계산 (중간 필터링)
     * 3. AI 최종 판단 (애매한 경우만)
     * 
     * @param string $url 페이지 URL
     * @param string $html HTML 원본
     * @param string $content 텍스트 내용
     * @param array|null $source 소스 정보 (선택)
     * @return array ['is_valid' => true/false, 'confidence' => 0-100, 'reason' => '...', 'stage' => 1-3]
     */
    public function validate(string $url, string $html, string $content, ?array $source = null): array
    {
        // 1단계: URL 패턴 검증 (빠른 필터링)
        $urlResult = $this->validateByUrl($url, $source);
        
        if (!$urlResult['is_valid']) {
            echo "  ❌ URL 패턴 불일치: {$urlResult['reason']}\n";
            return array_merge($urlResult, ['stage' => 1]);
        }
        
        if ($urlResult['confidence'] >= 85) {
            echo "  ✅ URL 패턴 매우 좋음 ({$urlResult['confidence']}점)\n";
            return array_merge($urlResult, ['stage' => 1]);
        }
        
        // 2단계: HTML 구조 검증 (중간 필터링)
        $structureResult = $this->validateByStructure($html, $content);
        
        if ($structureResult['confidence'] >= 80) {
            echo "  ✅ HTML 구조 우수 ({$structureResult['confidence']}점) - AI 스킵\n";
            return array_merge($structureResult, ['stage' => 2]);
        }
        
        if ($structureResult['confidence'] < 40) {
            echo "  ❌ HTML 구조 부적합 ({$structureResult['confidence']}점)\n";
            return array_merge($structureResult, ['stage' => 2]);
        }
        
        // 3단계: AI 최종 검증 (40-79점만)
        echo "  🤖 AI 최종 검증 중 (구조 점수: {$structureResult['confidence']}점)...\n";
        $aiResult = $this->validateByAI($content, $structureResult);
        
        return array_merge($aiResult, ['stage' => 3]);
    }
    
    /**
     * 1단계: URL 패턴 검증
     * 
     * @param string $url URL
     * @param array|null $source 소스 정보
     * @return array 검증 결과
     */
    private function validateByUrl(string $url, ?array $source = null): array
    {
        // 소스별 커스텀 패턴 우선
        if ($source && !empty($source['url_patterns'])) {
            $patterns = json_decode($source['url_patterns'], true);
            if (is_array($patterns)) {
                foreach ($patterns as $pattern) {
                    if (preg_match("#{$pattern}#i", $url)) {
                        return [
                            'is_valid' => true,
                            'confidence' => 90,
                            'reason' => "소스 커스텀 패턴 매칭: {$pattern}"
                        ];
                    }
                }
            }
        }
        
        // 좋은 패턴 (정책사업 상세 페이지)
        $goodPatterns = [
            'bizpbanc.*pbancSn=\d+' => 95,          // K-Startup
            'bbs/View\.do.*bcIdx=\d+' => 95,        // 중소벤처기업부
            'nttView.*nttSn=\d+' => 95,             // NIPA 상세 페이지
            'nttList.*bbsNo=\d+' => 80,             // NIPA 리스트 페이지 (허용)
            'announcement/view.*id=\d+' => 90,      // 공고 상세
            'support/detail.*seq=\d+' => 90,        // 지원사업 상세
            'notice/view/\d+' => 85,                // 공지사항 상세
            'board/view\?.*no=\d+' => 85,           // 게시판 상세
            'pbanc.*view' => 80,                    // 공고 뷰
        ];
        
        foreach ($goodPatterns as $pattern => $confidence) {
            if (preg_match("#{$pattern}#i", $url)) {
                return [
                    'is_valid' => true,
                    'confidence' => $confidence,
                    'reason' => "좋은 URL 패턴: {$pattern}"
                ];
            }
        }
        
        // 나쁜 패턴 (제외할 페이지)
        $badPatterns = [
            'intro\.do' => '소개 페이지',
            'about' => '회사 소개',
            'main\.do$' => '메인 페이지',
            'index\.html?$' => '인덱스 페이지',
            '^https?://[^/]+/?$' => '홈 페이지 (도메인 루트만)',
            '/home/?$' => '홈 페이지',
            'bizField' => '사업분야 소개',
            'menu' => '메뉴 페이지',
            'list\.do$' => '목록 페이지만',
        ];
        
        foreach ($badPatterns as $pattern => $reason) {
            if (preg_match("#{$pattern}#i", $url)) {
                return [
                    'is_valid' => false,
                    'confidence' => 100,
                    'reason' => "나쁜 URL 패턴: {$reason}"
                ];
            }
        }
        
        // 중립적 URL
        return [
            'is_valid' => true,
            'confidence' => 50,
            'reason' => 'URL 패턴 중립적'
        ];
    }
    
    /**
     * 2단계: HTML 구조 검증
     * 
     * @param string $html HTML
     * @param string $content 텍스트 내용
     * @return array 검증 결과
     */
    private function validateByStructure(string $html, string $content): array
    {
        $score = 0;
        $reasons = [];
        
        // 1. 제목 체크 (+25점)
        if (preg_match('/<title>.*?(공고|모집|지원사업|정책|사업공고).*?<\/title>/i', $html)) {
            $score += 25;
            $reasons[] = '제목에 핵심 키워드 포함';
        }
        
        // 2. 핵심 키워드 체크 (최대 +70점)
        $keywords = [
            '접수기간' => 15,
            '신청기간' => 15,
            '지원대상' => 15,
            '지원내용' => 10,
            '마감일' => 10,
            '신청방법' => 10,
            '지원규모' => 10,
            '사업목적' => 10,
            '선정방법' => 10,
        ];
        
        $foundKeywords = [];
        foreach ($keywords as $keyword => $points) {
            if (mb_stripos($content, $keyword) !== false) {
                $score += $points;
                $foundKeywords[] = $keyword;
            }
        }
        
        if (!empty($foundKeywords)) {
            $reasons[] = "핵심 키워드 발견: " . implode(', ', $foundKeywords);
        }
        
        // 3. 테이블 구조 체크 (+20점)
        $tableCount = substr_count($html, '<table');
        if ($tableCount >= 3) {
            $score += 20;
            $reasons[] = "테이블 구조 풍부 ({$tableCount}개)";
        } elseif ($tableCount >= 2) {
            $score += 15;
            $reasons[] = "테이블 구조 있음 ({$tableCount}개)";
        }
        
        // 4. 문서 길이 체크 (+10점 또는 -30점)
        $length = mb_strlen($content);
        if ($length > 3000) {
            $score += 10;
            $reasons[] = "충분한 문서 길이 (" . number_format($length) . "자)";
        } elseif ($length > 1500) {
            $score += 5;
            $reasons[] = "적당한 문서 길이 (" . number_format($length) . "자)";
        } elseif ($length < 500) {
            $score -= 30;
            $reasons[] = "문서가 너무 짧음 (" . number_format($length) . "자)";
        }
        
        // 5. 제외 키워드 체크 (-50점)
        $badKeywords = [
            '페이지를 찾을 수 없습니다' => -50,
            '404' => -50,
            '오류가 발생' => -40,
            'Not Found' => -50,
            '잘못된 접근' => -40,
        ];
        
        foreach ($badKeywords as $keyword => $penalty) {
            if (mb_stripos($content, $keyword) !== false) {
                $score += $penalty;
                $reasons[] = "오류 키워드 '{$keyword}' 발견";
            }
        }
        
        // 6. 정책사업 특화 패턴 (+15점)
        if (preg_match('/\d{4}[-\.년]\s*\d{1,2}[-\.월]/', $content)) {
            $score += 10;
            $reasons[] = '날짜 형식 발견';
        }
        
        if (preg_match('/(중소|벤처|스타트업|AI|인공지능)/u', $content)) {
            $score += 5;
            $reasons[] = '정책사업 관련 키워드';
        }
        
        // 점수 범위 조정 (0-100)
        $score = max(0, min(100, $score));
        
        return [
            'is_valid' => $score >= 60,
            'confidence' => $score,
            'reason' => implode('; ', $reasons)
        ];
    }
    
    /**
     * 3단계: AI 최종 검증
     * 
     * @param string $content 텍스트 내용
     * @param array $structureResult 구조 검증 결과
     * @return array 검증 결과
     */
    private function validateByAI(string $content, array $structureResult): array
    {
        try {
            // AI 설정
            $aiConfig = $this->config->getAIConfig();
            $apiKey = $aiConfig['api_key'];
            $model = $aiConfig['model'];
            $timeout = $aiConfig['timeout'];
            
            // 내용 길이 제한 (비용 절감)
            $content = mb_substr($content, 0, 2000);
            
            // 프롬프트 구성
            $prompt = $this->buildAIPrompt($content, $structureResult);
            
            // AI 호출
            $response = $this->callDeepSeekAPI($prompt, $apiKey, $model, $timeout);
            
            // 응답 파싱
            $result = $this->parseAIResponse($response);
            
            return [
                'is_valid' => $result['is_policy_page'],
                'confidence' => $result['confidence'],
                'reason' => "AI 판단: " . $result['reason']
            ];
            
        } catch (\Exception $e) {
            // AI 실패 시 구조 점수 기반 판단
            return [
                'is_valid' => $structureResult['confidence'] >= 60,
                'confidence' => $structureResult['confidence'],
                'reason' => "AI 실패 - 구조 점수 기반: " . $e->getMessage()
            ];
        }
    }
    
    /**
     * AI 프롬프트 구성
     */
    private function buildAIPrompt(string $content, array $structureResult): string
    {
        return <<<PROMPT
당신은 한국 정부 및 공공기관의 정책사업 공고 분석 전문가입니다.

**임무:**
다음 페이지가 "정책사업 공고 상세 페이지"인지 판단해주세요.

**정책사업 공고 상세 페이지의 특징:**
- 특정 정책사업에 대한 구체적인 정보 제공
- 접수기간, 지원대상, 지원내용, 신청방법 등 포함
- 지원 규모, 예산, 선정 방법 등 상세 설명

**제외할 페이지:**
- 목록 페이지 (여러 공고의 제목만 나열)
- 소개 페이지 (일반적인 사업 소개)
- 오류 페이지 (404, 페이지를 찾을 수 없습니다)
- 메뉴/네비게이션 페이지

**구조 분석 결과:**
점수: {$structureResult['confidence']}점
이유: {$structureResult['reason']}

**페이지 내용 (처음 2000자):**
{$content}

**응답 형식 (JSON):**
```json
{
  "is_policy_page": true 또는 false,
  "confidence": 0-100 사이의 정수,
  "reason": "판단 이유를 한글로 간단히 설명"
}
```

정확하게 판단하고 JSON만 응답하세요.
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
                    ['role' => 'system', 'content' => 'You are a Korean policy expert. Respond only with valid JSON.'],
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
    private function parseAIResponse(string $response): array
    {
        // JSON 추출 (코드 블록 제거)
        $json = preg_replace('/```json\n?|\n?```/', '', $response);
        $json = trim($json);
        
        $data = json_decode($json, true);
        
        if (!$data) {
            throw new \Exception("Failed to parse AI response as JSON");
        }
        
        // 기본값 설정
        return [
            'is_policy_page' => $data['is_policy_page'] ?? false,
            'confidence' => $data['confidence'] ?? 0,
            'reason' => $data['reason'] ?? '알 수 없음'
        ];
    }
}
