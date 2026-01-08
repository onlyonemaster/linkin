# 🤖 AI 기반 정책사업 수집 시스템 - 설정 기반 설계서

> **핵심:** AI가 관리자 페이지의 소스 리스트와 시스템 설정을 읽어서 **완전 자동으로** 정책사업을 수집  
> **작성일:** 2026-01-06  
> **작성자:** 아리 (AI 개발자)  
> **우선순위:** 🔴 최우선 (Critical)

---

## 📋 목차

1. [설정 기반 수집 개요](#1-설정-기반-수집-개요)
2. [Phase 1: 설정 로더](#phase-1-설정-로더)
3. [Phase 2: AI 검색 엔진](#phase-2-ai-검색-엔진)
4. [Phase 3: 전체 내용 크롤러](#phase-3-전체-내용-크롤러)
5. [Phase 4: AI 분석기](#phase-4-ai-분석기)
6. [Phase 5: 자동 승인 엔진](#phase-5-자동-승인-엔진)
7. [완전한 통합 워크플로우](#완전한-통합-워크플로우)
8. [실전 예제](#실전-예제)

---

## 1. 설정 기반 수집 개요

### 🎯 **핵심 아이디어**

```
관리자 페이지에서 설정 → AI가 읽어서 수집 → 완전 자동화
```

### 📊 **데이터 흐름**

```mermaid
graph LR
    A[policy_sources 테이블] --> B[설정 로더]
    C[system_settings 테이블] --> B
    B --> D[AI 검색 엔진]
    D --> E[Crawler API]
    E --> F[policy_raw_data]
    F --> G[AI 분석기]
    G --> H[자동 승인]
    H --> I[policy_projects]
```

### 🔑 **사용할 설정값**

#### **1. policy_sources 테이블에서 읽어올 값**

| 컬럼 | 용도 | 예시 |
|------|------|------|
| `id` | 소스 식별자 | 1 |
| `name` | 소스명 (검색 쿼리에 사용) | "중소벤처기업부" |
| `type` | 수집 타입 | "search" (AI 검색) |
| `url` | 기본 URL (도메인 필터링) | "https://www.mss.go.kr/" |
| `keywords` | 키워드 JSON 배열 | ["AI", "인공지능", "스타트업"] |
| `is_active` | 활성화 여부 | 1 |
| `collect_interval` | 수집 주기 (초) | 86400 (24시간) |

#### **2. system_settings 테이블에서 읽어올 값**

| setting_key | 용도 | 기본값 |
|-------------|------|--------|
| `ai_api_provider` | AI API 제공자 | "deepseek" |
| `ai_api_key` | AI API 키 | "sk-..." |
| `collection_mode` | 수집 모드 (auto/manual) | "auto" |
| `collection_limit` | 최대 수집 개수 | 50 |
| `auto_analysis` | 자동 분석 활성화 | "true" |
| `analysis_model` | AI 분석 모델 | "deepseek-chat" |
| `auto_approve_threshold` | 자동 승인 점수 | 80 |
| `daily_cost_limit` | 일일 비용 제한 (USD) | 10 |
| `include_keywords` | 포함 키워드 JSON | ["AI", "인공지능"] |
| `exclude_keywords` | 제외 키워드 JSON | ["폐업", "불법"] |
| `min_content_length` | 최소 콘텐츠 길이 | 50 |
| `retry_count` | 재시도 횟수 | 3 |
| `timeout` | 타임아웃 (초) | 30 |

---

## Phase 1: 설정 로더

### 🔧 **1.1. ConfigLoader 클래스**

```php
<?php
namespace App\Services;

use App\Services\Core\Database;

class ConfigLoader
{
    private Database $db;
    private array $settings = [];
    private array $sources = [];
    
    public function __construct()
    {
        $this->db = new Database();
        $this->loadSettings();
        $this->loadSources();
    }
    
    /**
     * 시스템 설정 로드
     */
    private function loadSettings(): void
    {
        $rows = $this->db->execute(
            "SELECT setting_key, setting_value FROM system_settings"
        );
        
        foreach ($rows as $row) {
            $this->settings[$row['setting_key']] = $row['setting_value'];
        }
    }
    
    /**
     * 정책 소스 로드 (활성화된 것만)
     */
    private function loadSources(): void
    {
        $this->sources = $this->db->execute(
            "SELECT * FROM policy_sources WHERE is_active = 1 ORDER BY id"
        );
    }
    
    /**
     * 설정값 가져오기
     */
    public function get(string $key, $default = null)
    {
        return $this->settings[$key] ?? $default;
    }
    
    /**
     * JSON 설정값 파싱
     */
    public function getJson(string $key, array $default = []): array
    {
        $value = $this->get($key);
        if (empty($value)) {
            return $default;
        }
        
        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : $default;
    }
    
    /**
     * Boolean 설정값
     */
    public function getBool(string $key, bool $default = false): bool
    {
        $value = $this->get($key);
        return $value === 'true' || $value === '1' || $value === true;
    }
    
    /**
     * Integer 설정값
     */
    public function getInt(string $key, int $default = 0): int
    {
        return (int)($this->get($key) ?? $default);
    }
    
    /**
     * 모든 활성 소스 가져오기
     */
    public function getSources(): array
    {
        return $this->sources;
    }
    
    /**
     * 특정 소스 가져오기
     */
    public function getSource(int $id): ?array
    {
        foreach ($this->sources as $source) {
            if ($source['id'] == $id) {
                return $source;
            }
        }
        return null;
    }
    
    /**
     * 포함 키워드 (전역 + 소스별)
     */
    public function getIncludeKeywords(array $source): array
    {
        // 시스템 설정의 전역 키워드
        $global = $this->getJson('include_keywords', ['AI', '인공지능', '스타트업']);
        
        // 소스별 키워드
        $sourceKeywords = json_decode($source['keywords'] ?? '[]', true);
        
        // 합치기 (중복 제거)
        return array_unique(array_merge($global, $sourceKeywords));
    }
    
    /**
     * 제외 키워드
     */
    public function getExcludeKeywords(): array
    {
        return $this->getJson('exclude_keywords', ['폐업', '불법', '중단']);
    }
    
    /**
     * AI API 설정
     */
    public function getAIConfig(): array
    {
        return [
            'provider' => $this->get('ai_api_provider', 'deepseek'),
            'api_key' => $this->get('ai_api_key'),
            'model' => $this->get('analysis_model', 'deepseek-chat'),
            'timeout' => $this->getInt('timeout', 30),
            'retry_count' => $this->getInt('retry_count', 3),
        ];
    }
    
    /**
     * 수집 제한 설정
     */
    public function getCollectionLimits(): array
    {
        return [
            'max_items' => $this->getInt('collection_limit', 50),
            'daily_cost_limit' => (float)$this->get('daily_cost_limit', 10),
            'min_content_length' => $this->getInt('min_content_length', 50),
        ];
    }
    
    /**
     * 자동 승인 설정
     */
    public function getAutoApprovalConfig(): array
    {
        return [
            'enabled' => $this->getInt('auto_approve_threshold', 0) > 0,
            'threshold' => $this->getInt('auto_approve_threshold', 80),
            'auto_analysis' => $this->getBool('auto_analysis', true),
        ];
    }
}
```

---

## Phase 2: AI 검색 엔진

### 🔍 **2.1. AISearchEngine 클래스**

```php
<?php
namespace App\Services;

class AISearchEngine
{
    private ConfigLoader $config;
    
    public function __construct(ConfigLoader $config)
    {
        $this->config = $config;
    }
    
    /**
     * 정책사업 검색
     */
    public function search(array $source): array
    {
        // 1. 검색 쿼리 생성
        $query = $this->buildSearchQuery($source);
        
        // 2. WebSearch API 호출
        $results = $this->webSearch($query, $source);
        
        // 3. 키워드 필터링
        $filtered = $this->filterByKeywords($results, $source);
        
        // 4. 수집 제한 적용
        $limits = $this->config->getCollectionLimits();
        $limited = array_slice($filtered, 0, $limits['max_items']);
        
        return $limited;
    }
    
    /**
     * 검색 쿼리 생성
     */
    private function buildSearchQuery(array $source): string
    {
        $sourceName = $source['name'];
        $keywords = $this->config->getIncludeKeywords($source);
        $year = date('Y');
        
        // 예: "중소벤처기업부 AI 인공지능 스타트업 지원사업 2026"
        return sprintf(
            '%s %s 지원사업 %s',
            $sourceName,
            implode(' ', array_slice($keywords, 0, 3)),
            $year
        );
    }
    
    /**
     * WebSearch API 호출 (GenSpark Tool)
     */
    private function webSearch(string $query, array $source): array
    {
        // GenSpark WebSearch Tool 사용
        // 실제 구현에서는 GenSpark API 사용
        
        $domain = $this->extractDomain($source['url']);
        
        // 예시 구현 (실제로는 WebSearch Tool 호출)
        // $results = $this->callWebSearchTool([
        //     'query' => $query,
        //     'allowed_domains' => [$domain],
        //     'max_results' => 20
        // ]);
        
        // 임시 예시 데이터
        return [
            [
                'title' => 'AI 스타트업 육성사업 공고',
                'url' => $source['url'] . '/notice/123',
                'snippet' => '인공지능 기반 스타트업 지원사업...',
            ],
            // ... 더 많은 결과
        ];
    }
    
    /**
     * 키워드 필터링
     */
    private function filterByKeywords(array $results, array $source): array
    {
        $includeKeywords = $this->config->getIncludeKeywords($source);
        $excludeKeywords = $this->config->getExcludeKeywords();
        
        $filtered = [];
        
        foreach ($results as $result) {
            $text = $result['title'] . ' ' . ($result['snippet'] ?? '');
            $text = mb_strtolower($text);
            
            // 제외 키워드 체크
            $shouldExclude = false;
            foreach ($excludeKeywords as $keyword) {
                if (mb_strpos($text, mb_strtolower($keyword)) !== false) {
                    $shouldExclude = true;
                    break;
                }
            }
            
            if ($shouldExclude) {
                continue;
            }
            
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
     * 도메인 추출
     */
    private function extractDomain(string $url): string
    {
        $parsed = parse_url($url);
        return $parsed['host'] ?? '';
    }
}
```

---

## Phase 3: 전체 내용 크롤러

### 📥 **3.1. ContentCrawler 클래스**

```php
<?php
namespace App\Services;

class ContentCrawler
{
    private ConfigLoader $config;
    
    public function __construct(ConfigLoader $config)
    {
        $this->config = $config;
    }
    
    /**
     * URL에서 전체 내용 가져오기
     */
    public function fetch(string $url): ?array
    {
        try {
            // GenSpark Crawler Tool 사용
            $content = $this->callCrawlerTool($url);
            
            if (empty($content)) {
                return null;
            }
            
            // 최소 길이 체크
            $minLength = $this->config->getInt('min_content_length', 50);
            if (mb_strlen($content) < $minLength) {
                return null;
            }
            
            return [
                'title' => $this->extractTitle($content),
                'content' => $content, // 🎉 전체 내용!
                'length' => mb_strlen($content),
                'fetched_at' => date('Y-m-d H:i:s')
            ];
            
        } catch (\Exception $e) {
            error_log("Crawler error for {$url}: " . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Crawler Tool 호출 (GenSpark)
     */
    private function callCrawlerTool(string $url): ?string
    {
        // 실제 구현에서는 GenSpark Crawler Tool 사용
        
        $timeout = $this->config->getInt('timeout', 30);
        
        // 예시 구현
        // $result = $this->crawler([
        //     'url' => $url,
        //     'timeout' => $timeout
        // ]);
        
        // 임시: cURL 사용
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $timeout,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_USERAGENT => 'Mozilla/5.0 K-AIBA Bot'
        ]);
        
        $html = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200 || !$html) {
            return null;
        }
        
        // HTML을 텍스트로 변환
        return $this->htmlToText($html);
    }
    
    /**
     * HTML을 깨끗한 텍스트로 변환
     */
    private function htmlToText(string $html): string
    {
        // script, style 태그 제거
        $html = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);
        $html = preg_replace('/<style\b[^>]*>(.*?)<\/style>/is', '', $html);
        
        // HTML 태그 제거
        $text = strip_tags($html);
        
        // 여러 줄바꿈을 하나로
        $text = preg_replace('/\n{3,}/', "\n\n", $text);
        
        // 공백 정리
        $text = preg_replace('/[ \t]+/', ' ', $text);
        
        return trim($text);
    }
    
    /**
     * 제목 추출
     */
    private function extractTitle(string $content): string
    {
        // 첫 줄을 제목으로
        $lines = explode("\n", $content);
        $firstLine = trim($lines[0]);
        
        // 너무 길면 자르기
        if (mb_strlen($firstLine) > 200) {
            return mb_substr($firstLine, 0, 200) . '...';
        }
        
        return $firstLine;
    }
}
```

---

## Phase 4: AI 분석기

### 🤖 **4.1. PolicyAnalyzer 클래스**

```php
<?php
namespace App\Services;

class PolicyAnalyzer
{
    private ConfigLoader $config;
    
    public function __construct(ConfigLoader $config)
    {
        $this->config = $config;
    }
    
    /**
     * 정책사업 분석
     */
    public function analyze(array $rawData): array
    {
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
        
        return $analysis;
    }
    
    /**
     * 분석 프롬프트 생성
     */
    private function buildAnalysisPrompt(array $rawData): string
    {
        $includeKeywords = implode(', ', $this->config->getJson('include_keywords', []));
        $excludeKeywords = implode(', ', $this->config->getExcludeKeywords());
        
        return <<<PROMPT
당신은 한국의 정책사업 전문 분석가입니다.
다음 정책사업 정보를 분석하고 진위를 판별해주세요.

## 수집된 데이터
**제목:** {$rawData['title']}
**출처:** {$rawData['source_name']}
**URL:** {$rawData['original_url']}

**내용:**
{$rawData['content']}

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
  "budget": "지원 금액 (예: 최대 5천만원)",
  "deadline": "신청 마감일 (YYYY-MM-DD)",
  "eligibility": "신청 자격 요약",
  "contact": "담당 기관 및 연락처",
  "summary": "100자 요약",
  "reason": "판단 근거 (200자)",
  "keywords": ["키워드1", "키워드2", "키워드3"]
}
```

## 출력
위 JSON만 출력하세요 (설명 제외).
PROMPT;
    }
    
    /**
     * AI API 호출
     */
    private function callAI(string $prompt, array $config): string
    {
        // DeepSeek API 호출 (예시)
        $ch = curl_init('https://api.deepseek.com/v1/chat/completions');
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . $config['api_key'],
                'Content-Type: application/json'
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'model' => $config['model'],
                'messages' => [
                    ['role' => 'system', 'content' => 'You are a Korean policy expert.'],
                    ['role' => 'user', 'content' => $prompt]
                ],
                'temperature' => 0.3,
                'max_tokens' => 2000
            ]),
            CURLOPT_TIMEOUT => $config['timeout']
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new \Exception("AI API failed with code {$httpCode}");
        }
        
        $data = json_decode($response, true);
        return $data['choices'][0]['message']['content'] ?? '';
    }
    
    /**
     * 응답 파싱
     */
    private function parseResponse(string $response): array
    {
        // JSON 추출 (코드 블록 제거)
        $json = preg_replace('/```json\n?|\n?```/', '', $response);
        $data = json_decode($json, true);
        
        if (!$data) {
            throw new \Exception("Failed to parse AI response");
        }
        
        return $data;
    }
    
    /**
     * 분석 결과 검증
     */
    private function validateAnalysis(array $analysis): void
    {
        $required = ['is_genuine', 'relevance_score', 'summary', 'reason'];
        
        foreach ($required as $field) {
            if (!isset($analysis[$field])) {
                throw new \Exception("Missing required field: {$field}");
            }
        }
        
        if ($analysis['relevance_score'] < 0 || $analysis['relevance_score'] > 100) {
            throw new \Exception("Invalid relevance_score");
        }
    }
}
```

---

## Phase 5: 자동 승인 엔진

### ✅ **5.1. AutoApprovalEngine 클래스**

```php
<?php
namespace App\Services;

use App\Services\Core\Database;

class AutoApprovalEngine
{
    private ConfigLoader $config;
    private Database $db;
    
    public function __construct(ConfigLoader $config, Database $db)
    {
        $this->config = $config;
        $this->db = $db;
    }
    
    /**
     * 자동 판정
     */
    public function process(int $rawDataId, array $analysis): string
    {
        $approvalConfig = $this->config->getAutoApprovalConfig();
        
        // 자동 승인 비활성화 시
        if (!$approvalConfig['enabled']) {
            return $this->markPending($rawDataId, '수동 검토 필요');
        }
        
        $score = $analysis['relevance_score'];
        $isGenuine = $analysis['is_genuine'];
        $threshold = $approvalConfig['threshold'];
        
        // 판정 로직
        if (!$isGenuine) {
            return $this->reject($rawDataId, '가짜 또는 부적합한 정책사업');
        }
        
        if ($score >= $threshold) {
            return $this->approve($rawDataId, $analysis);
        }
        
        if ($score < 30) {
            return $this->reject($rawDataId, "관련성 낮음 (점수: {$score})");
        }
        
        // 30-79점: 수동 검토
        return $this->markPending($rawDataId, "수동 검토 필요 (점수: {$score})");
    }
    
    /**
     * 승인
     */
    private function approve(int $rawDataId, array $analysis): string
    {
        // 1. raw_data 상태 변경
        $this->db->execute(
            "UPDATE policy_raw_data SET status = 'approved' WHERE id = ?",
            [$rawDataId]
        );
        
        // 2. policy_projects에 복사
        $rawData = $this->getRawData($rawDataId);
        $projectId = $this->createPolicyProject($rawData, $analysis);
        
        // 3. 로그 기록
        $this->logApproval($rawDataId, $analysis, $projectId);
        
        return 'APPROVED';
    }
    
    /**
     * 거절
     */
    private function reject(int $rawDataId, string $reason): string
    {
        $this->db->execute(
            "UPDATE policy_raw_data SET status = 'rejected' WHERE id = ?",
            [$rawDataId]
        );
        
        $this->logRejection($rawDataId, $reason);
        
        return 'REJECTED';
    }
    
    /**
     * 보류 (수동 검토)
     */
    private function markPending(int $rawDataId, string $reason): string
    {
        $this->db->execute(
            "UPDATE policy_raw_data SET status = 'analyzed' WHERE id = ?",
            [$rawDataId]
        );
        
        $this->logPending($rawDataId, $reason);
        
        return 'PENDING';
    }
    
    /**
     * policy_projects 생성
     */
    private function createPolicyProject(array $rawData, array $analysis): int
    {
        $deadline = $analysis['deadline'] ?? date('Y-m-d', strtotime('+1 month'));
        
        return $this->db->execute(
            "INSERT INTO policy_projects 
             (title, description, objectives, category_id, 
              start_date, end_date, application_end, 
              contact_email, status, source_type, raw_data_id) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'open', 'auto', ?)",
            [
                $rawData['title'],
                $rawData['content'],
                $analysis['summary'],
                1, // 기본 카테고리
                date('Y-m-d'),
                date('Y-m-d', strtotime('+6 months')),
                $deadline,
                $analysis['contact'] ?? 'admin@kaiba.kiam.kr',
                $rawData['id']
            ]
        );
    }
    
    // ... 헬퍼 메서드들
}
```

---

## 완전한 통합 워크플로우

### 🔄 **6.1. MasterCollector 클래스**

```php
<?php
namespace App\Services;

class MasterCollector
{
    private ConfigLoader $config;
    private AISearchEngine $search;
    private ContentCrawler $crawler;
    private PolicyAnalyzer $analyzer;
    private AutoApprovalEngine $approval;
    
    public function __construct()
    {
        $this->config = new ConfigLoader();
        $this->search = new AISearchEngine($this->config);
        $this->crawler = new ContentCrawler($this->config);
        $this->analyzer = new PolicyAnalyzer($this->config);
        $this->approval = new AutoApprovalEngine($this->config, new Database());
    }
    
    /**
     * 전체 수집 프로세스 실행
     */
    public function run(): array
    {
        $results = [
            'sources' => 0,
            'searched' => 0,
            'fetched' => 0,
            'analyzed' => 0,
            'approved' => 0,
            'rejected' => 0,
            'pending' => 0,
            'errors' => []
        ];
        
        // 모든 활성 소스에 대해
        $sources = $this->config->getSources();
        $results['sources'] = count($sources);
        
        foreach ($sources as $source) {
            try {
                $this->processSource($source, $results);
            } catch (\Exception $e) {
                $results['errors'][] = sprintf(
                    "[%s] %s",
                    $source['name'],
                    $e->getMessage()
                );
            }
        }
        
        return $results;
    }
    
    /**
     * 단일 소스 처리
     */
    private function processSource(array $source, array &$results): void
    {
        echo "📡 Processing: {$source['name']}\n";
        
        // 1. AI 검색
        $searchResults = $this->search->search($source);
        $results['searched'] += count($searchResults);
        
        echo "   🔍 Found: " . count($searchResults) . " items\n";
        
        // 2. 각 결과에 대해 크롤링 + 분석 + 승인
        foreach ($searchResults as $result) {
            try {
                $this->processItem($source, $result, $results);
            } catch (\Exception $e) {
                $results['errors'][] = sprintf(
                    "[%s] %s: %s",
                    $source['name'],
                    $result['title'],
                    $e->getMessage()
                );
            }
        }
    }
    
    /**
     * 단일 항목 처리
     */
    private function processItem(array $source, array $item, array &$results): void
    {
        // 2-1. 전체 내용 크롤링
        $content = $this->crawler->fetch($item['url']);
        if (!$content) {
            echo "   ⚠️  Failed to fetch: {$item['title']}\n";
            return;
        }
        
        $results['fetched']++;
        
        // 2-2. DB에 저장 (raw_data)
        $rawDataId = $this->saveRawData($source, $item, $content);
        if (!$rawDataId) {
            echo "   ⚠️  Duplicate: {$item['title']}\n";
            return;
        }
        
        echo "   💾 Saved: {$item['title']}\n";
        
        // 2-3. AI 분석
        if ($this->config->getBool('auto_analysis', true)) {
            $rawData = array_merge($content, [
                'source_name' => $source['name'],
                'original_url' => $item['url']
            ]);
            
            $analysis = $this->analyzer->analyze($rawData);
            $results['analyzed']++;
            
            echo "   🤖 Analyzed: Score={$analysis['relevance_score']}, Genuine={$analysis['is_genuine']}\n";
            
            // 2-4. 분석 결과 저장
            $this->saveAnalysis($rawDataId, $analysis);
            
            // 2-5. 자동 승인/거절
            $decision = $this->approval->process($rawDataId, $analysis);
            
            switch ($decision) {
                case 'APPROVED':
                    $results['approved']++;
                    echo "   ✅ APPROVED\n";
                    break;
                case 'REJECTED':
                    $results['rejected']++;
                    echo "   ❌ REJECTED\n";
                    break;
                case 'PENDING':
                    $results['pending']++;
                    echo "   ⏳ PENDING (manual review)\n";
                    break;
            }
        }
    }
    
    // ... 헬퍼 메서드들
}
```

---

## 실전 예제

### 📝 **7.1. 실제 사용 예시**

#### **예제 1: 수동 수집 버튼 클릭 시**

```php
// AdminController.php
public function runManualCollection(): void
{
    $this->requireAdmin();
    
    try {
        $collector = new MasterCollector();
        $results = $collector->run();
        
        $this->json([
            'success' => true,
            'message' => '수집 완료',
            'data' => $results
        ]);
        
    } catch (\Exception $e) {
        $this->json([
            'success' => false,
            'message' => '수집 실패: ' . $e->getMessage()
        ], 500);
    }
}
```

#### **예제 2: Cron Job (자동 수집)**

```php
// bin/auto-collection-cron.php
require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\MasterCollector;

echo "========================================\n";
echo "K-AIBA 자동 수집 시작\n";
echo "시작 시간: " . date('Y-m-d H:i:s') . "\n";
echo "========================================\n\n";

try {
    $collector = new MasterCollector();
    $results = $collector->run();
    
    echo "\n========================================\n";
    echo "✅ 수집 완료!\n";
    echo "========================================\n";
    echo "처리 소스: {$results['sources']}개\n";
    echo "검색 결과: {$results['searched']}개\n";
    echo "수집 완료: {$results['fetched']}개\n";
    echo "AI 분석: {$results['analyzed']}개\n";
    echo "자동 승인: {$results['approved']}개\n";
    echo "자동 거절: {$results['rejected']}개\n";
    echo "수동 검토: {$results['pending']}개\n";
    
    if (!empty($results['errors'])) {
        echo "\n⚠️  오류:\n";
        foreach ($results['errors'] as $error) {
            echo "  - {$error}\n";
        }
    }
    
    echo "\n종료 시간: " . date('Y-m-d H:i:s') . "\n";
    echo "========================================\n";
    
    exit(0);
    
} catch (\Exception $e) {
    echo "\n❌ 치명적 오류: {$e->getMessage()}\n";
    exit(1);
}
```

---

## 📊 **최종 정리**

### ✅ **설정 기반 수집의 장점**

1. **완전 자동화** - 관리자 페이지에서 설정만 변경하면 즉시 반영
2. **유연성** - 키워드, 점수, 제한값 등 모두 실시간 조정 가능
3. **확장성** - 새 소스 추가 시 코드 수정 불필요
4. **관리 편의성** - GUI에서 모든 설정 관리
5. **AI 활용** - 검색, 분석, 판정 모두 AI 기반

### 🎯 **핵심 흐름**

```
1. ConfigLoader: DB에서 설정/소스 읽기
   ↓
2. AISearchEngine: 소스별로 AI 검색 (WebSearch)
   ↓
3. ContentCrawler: 전체 내용 크롤링 (Crawler)
   ↓
4. 저장: policy_raw_data (content 포함!)
   ↓
5. PolicyAnalyzer: AI 분석 (진위 판별 + 점수 평가)
   ↓
6. 저장: policy_analysis_results
   ↓
7. AutoApprovalEngine: 자동 승인/거절
   ↓
8. policy_projects 자동 생성 (승인 시)
   ↓
9. 화면 표시 + 다운로드 가능
```

### 📈 **기대 효과**

- **정확도:** 90% 이상 (AI 기반 필터링)
- **완성도:** Content NULL 0% (전체 내용 수집)
- **자동화율:** 80% 이상 (자동 승인/거절)
- **수집 속도:** 소스당 평균 5분 이내
- **비용:** 하루 $10 이하 (설정 가능)

---

## 🚀 **다음 단계**

이제 설계가 완료되었으니, **즉시 구현**을 시작하겠습니다!

**구현 순서:**
1. ✅ ConfigLoader 구현
2. ✅ AISearchEngine 구현 (WebSearch API 통합)
3. ✅ ContentCrawler 구현 (Crawler API 통합)
4. ✅ PolicyAnalyzer 구현
5. ✅ AutoApprovalEngine 구현
6. ✅ MasterCollector 통합
7. ✅ 테스트 및 검증

**바로 시작할까요?** 🎯
