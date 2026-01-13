<?php

namespace App\Services;

/**
 * K-AIBA 정책사업 AI 분석기
 * 
 * AI를 활용하여 정책사업의 진위를 판별하고 관련성 점수를 평가합니다.
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 * @version 1.0
 */
class PolicyAnalyzer
{
    private ConfigLoader $config;
    private array $stats = [
        'analyzed' => 0,
        'genuine' => 0,
        'fake' => 0,
        'avg_score' => 0,
        'total_cost' => 0,
    ];
    
    public function __construct(ConfigLoader $config)
    {
        $this->config = $config;
    }
    
    /**
     * 정책사업 분석
     * 
     * @param array $rawData 원본 데이터
     * @return array 분석 결과
     */
    public function analyze(array $rawData): array
    {
        echo "     🤖 Analyzing: {$rawData['title']}\n";
        
        try {
            // AI 설정
            $aiConfig = $this->config->getAIConfig();
            
            // 프롬프트 생성
            $prompt = $this->buildAnalysisPrompt($rawData);
            
            // AI API 호출
            $response = $this->callAI($prompt, $aiConfig);
            
            // 응답 파싱
            $analysis = $this->parseResponse($response);
            
            // 검증
            $this->validateAnalysis($analysis);
            
            // 통계 업데이트
            $this->stats['analyzed']++;
            if ($analysis['is_genuine']) {
                $this->stats['genuine']++;
            } else {
                $this->stats['fake']++;
            }
            $this->stats['avg_score'] = (
                ($this->stats['avg_score'] * ($this->stats['analyzed'] - 1)) + 
                $analysis['relevance_score']
            ) / $this->stats['analyzed'];
            
            echo "        ✅ Score: {$analysis['relevance_score']}, Genuine: " . 
                 ($analysis['is_genuine'] ? 'Yes' : 'No') . "\n";
            
            return $analysis;
            
        } catch (\Exception $e) {
            echo "        ❌ Analysis failed: " . $e->getMessage() . "\n";
            error_log("PolicyAnalyzer error: " . $e->getMessage());
            
            // 기본값 반환
            return $this->getDefaultAnalysis($rawData);
        }
    }
    
    /**
     * 분석 프롬프트 생성
     * 
     * @param array $rawData 원본 데이터
     * @return string 프롬프트
     */
    private function buildAnalysisPrompt(array $rawData): string
    {
        $includeKeywords = implode(', ', array_slice(
            $this->config->getJson('include_keywords', []), 
            0, 
            20
        ));
        
        $excludeKeywords = implode(', ', $this->config->getExcludeKeywords());
        
        // 내용이 너무 길면 자르기 (최대 3000자)
        $content = mb_substr($rawData['content'], 0, 3000);
        
        return <<<PROMPT
당신은 한국의 정책사업 전문 분석가입니다.
다음 정책사업 정보를 분석하고 진위를 판별해주세요.

## 수집된 데이터
**제목:** {$rawData['title']}
**출처:** {$rawData['source_name']}
**URL:** {$rawData['original_url']}

**내용:**
{$content}

---

## 분석 기준

### 포함 키워드 (관련성 높음)
{$includeKeywords}

### 제외 키워드 (관련성 낮음)
{$excludeKeywords}

---

## 분석 요청

### 1. 진위 판별 (is_genuine: true/false)
이것이 **실제 정부/공공기관의 공식 정책사업**인지 판단하세요.

**진짜 정책사업 조건:**
- ✅ 정부/공공기관의 공식 공고
- ✅ 구체적인 지원 내용 (예산, 기간, 신청 방법)
- ✅ 담당 기관 및 연락처 명시
- ✅ 신청 가능 기간 명시

**가짜 또는 부적합:**
- ❌ 단순 뉴스 기사
- ❌ 블로그/카페 글
- ❌ 이미 마감된 사업
- ❌ 내용이 불완전하거나 모호

### 2. 관련성 점수 (relevance_score: 0-100)
AI/인공지능/스타트업 지원사업으로서의 관련성을 평가하세요.

**평가 기준:**
- AI/인공지능 기술 직접 지원: +30점
- 스타트업/기술개발 지원: +25점
- 구체적인 지원 금액/규모: +20점
- 신청 가능성 (현재 진행중): +15점
- 협회 회원에게 유익함: +10점

### 3. 추출 정보

다음 형식의 JSON으로 출력하세요:

```json
{
  "is_genuine": true/false,
  "relevance_score": 0-100,
  "category": "AI/스타트업/R&D/기타",
  "support_type": "보조금/융자/멘토링/기타",
  "budget": "지원 금액",
  "start_date": "신청 시작일 (YYYY-MM-DD 형식, 없으면 null)",
  "end_date": "신청 마감일 (YYYY-MM-DD 형식, 없으면 null)",
  "deadline": "신청 마감일 (YYYY-MM-DD)",
  "eligibility": "신청 자격 요약",
  "contact": "담당 기관 및 연락처",
  "summary": "100자 요약",
  "reason": "판단 근거 (200자)",
  "keywords": ["키워드1", "키워드2", "키워드3"]
}
```

**날짜 추출 주의사항:**
- 반드시 YYYY-MM-DD 형식으로 출력
- "2026년 1월 20일" → "2026-01-20"
- "1/20" → 연도 추론하여 "2026-01-20"
- 날짜 정보 없으면 null
- 상시모집/연중모집인 경우 null

## 출력
위 JSON만 출력하세요 (설명 제외).
PROMPT;
    }
    
    /**
     * AI API 호출
     * 
     * @param string $prompt 프롬프트
     * @param array $config AI 설정
     * @return string AI 응답
     */
    private function callAI(string $prompt, array $config): string
    {
        $provider = $config['provider'];
        $apiKey = $config['api_key'];
        $model = $config['model'];
        $timeout = $config['timeout'];
        
        // DeepSeek API 호출
        if ($provider === 'deepseek') {
            return $this->callDeepSeekAPI($prompt, $apiKey, $model, $timeout);
        }
        
        // OpenAI API 호출
        if ($provider === 'openai') {
            return $this->callOpenAIAPI($prompt, $apiKey, $model, $timeout);
        }
        
        throw new \Exception("Unsupported AI provider: {$provider}");
    }
    
    /**
     * DeepSeek API 호출
     * 
     * @param string $prompt 프롬프트
     * @param string $apiKey API 키
     * @param string $model 모델명
     * @param int $timeout 타임아웃
     * @return string 응답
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
                'max_tokens' => 2000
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
     * OpenAI API 호출
     * 
     * @param string $prompt 프롬프트
     * @param string $apiKey API 키
     * @param string $model 모델명
     * @param int $timeout 타임아웃
     * @return string 응답
     */
    private function callOpenAIAPI(string $prompt, string $apiKey, string $model, int $timeout): string
    {
        // OpenAI API 구현 (DeepSeek와 유사)
        throw new \Exception("OpenAI API not implemented yet");
    }
    
    /**
     * AI 응답 파싱
     * 
     * @param string $response AI 응답
     * @return array 파싱된 데이터
     */
    private function parseResponse(string $response): array
    {
        // JSON 추출 (코드 블록 제거)
        $json = preg_replace('/```json\n?|\n?```/', '', $response);
        $json = trim($json);
        
        $data = json_decode($json, true);
        
        if (!$data) {
            throw new \Exception("Failed to parse AI response as JSON");
        }
        
        // deadline 정규화: '정보 없음', '없음', 빈 문자열 등을 NULL로 변환
        if (isset($data['deadline'])) {
            $deadline = trim($data['deadline']);
            if (empty($deadline) || 
                in_array($deadline, ['정보 없음', '없음', '미정', '확인 불가', 'N/A', 'null'])) {
                $data['deadline'] = null;
            } else {
                // 날짜 형식 검증 (YYYY-MM-DD)
                if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $deadline)) {
                    $data['deadline'] = null;
                }
            }
        }
        
        return $data;
    }
    
    /**
     * 분석 결과 검증
     * 
     * @param array $analysis 분석 결과
     * @throws \Exception 검증 실패 시
     */
    private function validateAnalysis(array $analysis): void
    {
        $required = ['is_genuine', 'relevance_score', 'summary', 'reason'];
        
        foreach ($required as $field) {
            if (!isset($analysis[$field])) {
                throw new \Exception("Missing required field: {$field}");
            }
        }
        
        if (!is_bool($analysis['is_genuine']) && !in_array($analysis['is_genuine'], [0, 1, '0', '1', 'true', 'false'])) {
            throw new \Exception("Invalid is_genuine value");
        }
        
        $score = $analysis['relevance_score'];
        if (!is_numeric($score) || $score < 0 || $score > 100) {
            throw new \Exception("Invalid relevance_score: must be 0-100");
        }
    }
    
    /**
     * 기본 분석 결과 (AI 실패 시)
     * 
     * @param array $rawData 원본 데이터
     * @return array 기본 분석 결과
     */
    private function getDefaultAnalysis(array $rawData): array
    {
        // 키워드 기반 간단한 점수 계산 (fallback용)
        $content = mb_strtolower($rawData['content']);
        $title = mb_strtolower($rawData['title']);
        $text = $title . ' ' . $content;
        
        // 포함 키워드 체크
        $includeKeywords = $this->config->getJson('include_keywords', ['AI', '인공지능', '스타트업']);
        $score = 0;
        foreach ($includeKeywords as $keyword) {
            if (mb_strpos($text, mb_strtolower($keyword)) !== false) {
                $score += 10;
            }
        }
        
        // 제외 키워드 체크
        $excludeKeywords = $this->config->getExcludeKeywords();
        foreach ($excludeKeywords as $keyword) {
            if (mb_strpos($text, mb_strtolower($keyword)) !== false) {
                $score -= 20;
            }
        }
        
        // 점수 범위 조정
        $score = max(0, min(100, $score));
        
        // 진위 판별 (점수가 30 이상이면 진짜로 추정)
        $isGenuine = $score >= 30;
        
        // 카테고리 추정
        $category = 'AI';
        if (mb_strpos($text, '스타트업') !== false) {
            $category = '스타트업';
        } elseif (mb_strpos($text, 'r&d') !== false || mb_strpos($text, '연구개발') !== false) {
            $category = 'R&D';
        }
        
        return [
            'is_genuine' => $isGenuine,
            'relevance_score' => $score,
            'category' => $category,
            'support_type' => '기타',
            'budget' => '정보 없음',
            'deadline' => null,
            'eligibility' => '정보 없음',
            'contact' => '정보 없음',
            'summary' => mb_substr($rawData['title'], 0, 100),
            'reason' => 'AI API 실패 - 키워드 기반 자동 분석 (점수: ' . $score . ')',
            'keywords' => []
        ];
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
            'analyzed' => 0,
            'genuine' => 0,
            'fake' => 0,
            'avg_score' => 0,
            'total_cost' => 0,
        ];
    }
}
