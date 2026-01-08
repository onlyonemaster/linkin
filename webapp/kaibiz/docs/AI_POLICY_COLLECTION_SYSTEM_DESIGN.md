# 🤖 AI 기반 정책사업 자동 수집-분석-승인 시스템 설계서

> **목표:** 창립총회 전까지 AI가 정확한 정책사업을 자동으로 찾아 분석하고 승인하는 완전한 시스템 구축  
> **작성일:** 2026-01-06  
> **작성자:** 아리 (AI 개발자)  
> **우선순위:** 🔴 최우선 (Critical)

---

## 📋 목차

1. [현재 시스템 문제점](#1-현재-시스템-문제점)
2. [신규 시스템 설계 개요](#2-신규-시스템-설계-개요)
3. [Phase 1: AI 기반 수집기](#phase-1-ai-기반-수집기)
4. [Phase 2: AI 분석 및 진위 판별](#phase-2-ai-분석-및-진위-판별)
5. [Phase 3: 자동 승인 워크플로우](#phase-3-자동-승인-워크플로우)
6. [Phase 4: 원본 다운로드 기능](#phase-4-원본-다운로드-기능)
7. [데이터베이스 스키마](#데이터베이스-스키마)
8. [시스템 설정](#시스템-설정)
9. [구현 일정](#구현-일정)

---

## 1. 현재 시스템 문제점

### 🔴 **치명적 결함**

| 문제 | 현상 | 영향 |
|------|------|------|
| **Content NULL** | `policy_raw_data.content`가 NULL | 원본 내용이 없어 분석 불가 |
| **단순 크롤링** | HTML `<a>` 태그만 수집 | 제목만 있고 내용 없음 |
| **AI 미사용** | AI가 전혀 개입 안 함 | 정확도 0%, 가짜 정책 구분 불가 |
| **원본 보기 실패** | 팝업에 한 줄만 표시 | 사용자 불만족 |
| **다운로드 실패** | 한 줄짜리 텍스트만 다운로드 | 실제 사용 불가 |

### 📊 **현재 수집 데이터 상태**

```sql
SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN content IS NULL THEN 1 ELSE 0 END) as null_content,
    SUM(CASE WHEN LENGTH(content) < 100 THEN 1 ELSE 0 END) as short_content,
    AVG(LENGTH(content)) as avg_length
FROM policy_raw_data;
```

**결과:**
- 총 61건 수집
- NULL content: 대부분
- 평균 길이: 매우 짧음 (< 500자)
- **사용 가능한 데이터: 0건** ❌

---

## 2. 신규 시스템 설계 개요

### 🎯 **핵심 목표**

```
AI가 정확한 정책사업을 찾아내고 → 분석하고 → 진위를 판별하고 → 자동 승인
```

### 🔄 **완전한 워크플로우**

```mermaid
graph TD
    A[정책 소스 목록] --> B[AI 검색 엔진]
    B --> C{WebSearch API}
    C --> D[관련 URL 수집]
    D --> E{Crawler API}
    E --> F[전체 내용 추출]
    F --> G[policy_raw_data 저장]
    G --> H{AI 분석기}
    H --> I[진위 판별]
    I --> J{진짜?}
    J -->|Yes| K[자동 승인]
    J -->|No| L[자동 거절]
    K --> M[policy_projects]
    M --> N[화면 표시]
    N --> O[다운로드 가능]
```

### 🛠️ **사용할 도구**

| 도구 | 용도 | API |
|------|------|-----|
| **WebSearch** | 정책사업 검색 | GenSpark WebSearch Tool |
| **Crawler** | 전체 내용 추출 | GenSpark Crawler Tool |
| **AI Analyzer** | 진위 판별 | Claude/DeepSeek API |
| **Scorer** | 점수 평가 | AI Scoring System |

---

## Phase 1: AI 기반 수집기

### 🔍 **1.1. AI 검색 엔진**

#### **검색 프롬프트 설계**

```python
SEARCH_PROMPT_TEMPLATE = """
당신은 한국의 정책사업 전문가입니다.
다음 조건에 맞는 AI/스타트업 관련 정부 정책사업을 찾아주세요.

## 검색 조건
- 소스: {source_name} ({source_url})
- 키워드: {keywords}
- 대상: AI, 인공지능, 스타트업, 기술개발, R&D 지원
- 기간: 최근 6개월 이내

## 검색 전략
1. "{source_name}" 사이트에서 최신 공고/사업 페이지 찾기
2. "AI", "인공지능", "스타트업" 키워드 포함 항목만 추출
3. 신청 가능한 사업만 (마감되지 않은 것)
4. 정부/공공기관 공식 사업만

## 출력 형식
각 정책사업에 대해:
- URL: 공식 공고 페이지 URL
- 제목: 정책사업 정식 명칭
- 요약: 100자 내외 요약
- 관련성: 1-10 점수 (AI/스타트업 관련성)

최소 5개, 최대 20개 찾아주세요.
"""
```

#### **WebSearch API 활용**

```php
class AIBasedPolicyCollector
{
    private function searchPolicies(array $source): array
    {
        $keywords = json_decode($source['keywords'] ?? '["AI", "인공지능", "스타트업"]', true);
        
        // 1. AI에게 검색 쿼리 생성 요청
        $searchQuery = $this->generateSearchQuery($source, $keywords);
        
        // 2. WebSearch API로 검색
        $searchResults = $this->webSearch([
            'query' => $searchQuery,
            'allowed_domains' => [$this->extractDomain($source['url'])],
            'max_results' => 20
        ]);
        
        // 3. AI에게 관련성 평가 요청
        $relevantResults = $this->filterRelevantResults($searchResults);
        
        return $relevantResults;
    }
    
    private function generateSearchQuery(array $source, array $keywords): string
    {
        $siteName = $source['name'];
        $keywordStr = implode(' OR ', $keywords);
        
        // 예: "중소벤처기업부 AI 인공지능 스타트업 지원사업 2026"
        return sprintf(
            '%s %s 지원사업 %s site:%s',
            $siteName,
            $keywordStr,
            date('Y'),
            $this->extractDomain($source['url'])
        );
    }
}
```

### 📥 **1.2. 전체 내용 크롤링**

#### **Crawler API 활용**

```php
class AIBasedPolicyCollector
{
    private function fetchFullContent(string $url): array
    {
        // Crawler API로 전체 내용 가져오기
        $content = $this->crawler([
            'url' => $url
        ]);
        
        if (empty($content)) {
            throw new Exception("Failed to fetch content from: {$url}");
        }
        
        // Markdown 형식으로 변환된 전체 내용
        return [
            'title' => $this->extractTitle($content),
            'content' => $content, // 전체 내용!
            'html' => null, // 필요시 HTML도 저장
            'length' => mb_strlen($content),
            'fetched_at' => date('Y-m-d H:i:s')
        ];
    }
    
    private function extractTitle(string $content): string
    {
        // Markdown에서 첫 번째 # 제목 추출
        if (preg_match('/^#\s+(.+)$/m', $content, $matches)) {
            return trim($matches[1]);
        }
        
        // 첫 줄을 제목으로
        $lines = explode("\n", $content);
        return trim($lines[0]);
    }
}
```

### 💾 **1.3. 데이터 저장 (Content 포함!)**

```php
private function saveRawData(int $sourceId, array $item): bool
{
    $urlHash = hash('sha256', $item['url']);
    
    // 중복 체크
    $existing = $this->db->execute(
        "SELECT id FROM policy_raw_data WHERE url_hash = ?",
        [$urlHash]
    );
    
    if (!empty($existing)) {
        return false; // 중복
    }
    
    // 🔥 전체 내용 저장!
    $this->db->execute(
        "INSERT INTO policy_raw_data 
         (source_id, url_hash, original_url, title, content, html, metadata, status, collected_at) 
         VALUES (?, ?, ?, ?, ?, ?, ?, 'pending', NOW())",
        [
            $sourceId,
            $urlHash,
            $item['url'],
            $item['title'],
            $item['content'], // 🎉 NULL이 아닌 실제 내용!
            $item['html'] ?? null,
            json_encode([
                'length' => mb_strlen($item['content']),
                'fetched_at' => date('Y-m-d H:i:s'),
                'source_name' => $item['source_name'] ?? ''
            ])
        ]
    );
    
    return true;
}
```

---

## Phase 2: AI 분석 및 진위 판별

### 🤖 **2.1. AI 분석기 설계**

#### **분석 프롬프트**

```python
ANALYSIS_PROMPT_TEMPLATE = """
당신은 한국의 정책사업 전문 분석가입니다.
다음 정책사업 정보를 분석하고 진위를 판별해주세요.

## 수집된 데이터
**제목:** {title}
**출처:** {source_name} ({source_url})
**URL:** {original_url}

**내용:**
{content}

---

## 분석 요청사항

### 1. 진위 판별 (True/False)
이것이 **실제 정부/공공기관의 공식 정책사업**인지 판단하세요.

**진짜 정책사업 조건:**
- ✅ 정부/공공기관의 공식 공고
- ✅ 구체적인 지원 내용 (예산, 기간, 신청 방법)
- ✅ 담당 기관 및 연락처 명시
- ✅ 신청 가능 기간 명시
- ✅ 법적/공식 근거 존재

**가짜 또는 부적합:**
- ❌ 단순 뉴스 기사
- ❌ 블로그/카페 글
- ❌ 이미 마감된 사업
- ❌ 내용이 불완전하거나 모호
- ❌ 출처가 불명확

### 2. 관련성 점수 (0-100점)
AI/인공지능/스타트업 지원사업으로서의 관련성을 평가하세요.

**평가 기준:**
- AI/인공지능 기술 직접 지원: +30점
- 스타트업/기술개발 지원: +25점
- 구체적인 지원 금액/규모: +20점
- 신청 가능성 (현재 진행중): +15점
- 협회 회원에게 유익함: +10점

### 3. 추출 정보 (JSON)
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
  "reason": "판단 근거 (200자)"
}
```

### 4. 최종 판정
- **승인 (APPROVED)**: 진짜 + 관련성 70점 이상
- **거절 (REJECTED)**: 가짜 또는 관련성 30점 미만
- **보류 (PENDING)**: 수동 검토 필요 (30-69점)

## 출력
위 JSON 형식으로 분석 결과를 출력하세요.
"""
```

#### **AI 분석 서비스**

```php
class PolicyAnalyzer
{
    private AIService $ai;
    
    public function analyze(array $rawData): array
    {
        $prompt = $this->buildAnalysisPrompt($rawData);
        
        // AI API 호출
        $response = $this->ai->chat([
            'model' => 'deepseek-chat', // 또는 claude-3-5-sonnet
            'messages' => [
                ['role' => 'system', 'content' => 'You are a Korean policy expert.'],
                ['role' => 'user', 'content' => $prompt]
            ],
            'temperature' => 0.3, // 정확성 우선
            'max_tokens' => 2000
        ]);
        
        // JSON 파싱
        $analysis = $this->parseAnalysisResponse($response);
        
        // 검증
        $this->validateAnalysis($analysis);
        
        return $analysis;
    }
    
    private function buildAnalysisPrompt(array $rawData): string
    {
        return str_replace(
            ['{title}', '{source_name}', '{source_url}', '{original_url}', '{content}'],
            [
                $rawData['title'],
                $rawData['source_name'],
                $rawData['source_url'],
                $rawData['original_url'],
                mb_substr($rawData['content'], 0, 5000) // 최대 5000자
            ],
            ANALYSIS_PROMPT_TEMPLATE
        );
    }
    
    private function parseAnalysisResponse(string $response): array
    {
        // JSON 추출 (코드 블록 제거)
        $json = preg_replace('/```json\n?|\n?```/', '', $response);
        $data = json_decode($json, true);
        
        if (!$data) {
            throw new Exception("Failed to parse AI response");
        }
        
        return $data;
    }
}
```

### 💾 **2.2. 분석 결과 저장**

```php
private function saveAnalysisResult(int $rawDataId, array $analysis): int
{
    return $this->db->execute(
        "INSERT INTO policy_analysis_results 
         (raw_data_id, is_relevant, relevance_score, extracted_data, 
          categories, tags, summary, ai_model, analyzed_at) 
         VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())",
        [
            $rawDataId,
            $analysis['is_genuine'] ? 1 : 0,
            $analysis['relevance_score'],
            json_encode($analysis),
            json_encode([$analysis['category']]),
            json_encode([$analysis['support_type']]),
            $analysis['summary'],
            'deepseek-chat'
        ]
    );
}
```

---

## Phase 3: 자동 승인 워크플로우

### 🔀 **3.1. 자동 판정 시스템**

```php
class AutoApprovalWorkflow
{
    private Database $db;
    
    public function process(int $rawDataId, array $analysis): string
    {
        $score = $analysis['relevance_score'];
        $isGenuine = $analysis['is_genuine'];
        
        // 판정 기준
        if (!$isGenuine) {
            $this->reject($rawDataId, '가짜 또는 부적합한 정책사업');
            return 'REJECTED';
        }
        
        if ($score >= 70) {
            $this->approve($rawDataId, $analysis);
            return 'APPROVED';
        }
        
        if ($score < 30) {
            $this->reject($rawDataId, '관련성 낮음 (점수: ' . $score . ')');
            return 'REJECTED';
        }
        
        // 30-69점: 수동 검토
        $this->hold($rawDataId, '수동 검토 필요 (점수: ' . $score . ')');
        return 'PENDING';
    }
    
    private function approve(int $rawDataId, array $analysis): void
    {
        // 1. raw_data 상태 변경
        $this->db->execute(
            "UPDATE policy_raw_data SET status = 'approved' WHERE id = ?",
            [$rawDataId]
        );
        
        // 2. policy_projects에 복사
        $rawData = $this->db->execute(
            "SELECT * FROM policy_raw_data WHERE id = ?",
            [$rawDataId]
        )[0];
        
        $this->createPolicyProject($rawData, $analysis);
        
        // 3. 로그 기록
        $this->logApproval($rawDataId, $analysis);
    }
    
    private function createPolicyProject(array $rawData, array $analysis): int
    {
        return $this->db->execute(
            "INSERT INTO policy_projects 
             (title, description, objectives, category_id, 
              start_date, end_date, application_end, 
              contact_email, status, source_type, raw_data_id, analysis_id) 
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'open', 'auto', ?, ?)",
            [
                $rawData['title'],
                $rawData['content'],
                $analysis['summary'],
                1, // 기본 카테고리
                date('Y-m-d'),
                $analysis['deadline'] ?? date('Y-m-d', strtotime('+6 months')),
                $analysis['deadline'] ?? date('Y-m-d', strtotime('+1 month')),
                $analysis['contact'] ?? 'admin@kaiba.kiam.kr',
                $rawData['id'],
                $analysis['id'] ?? null
            ]
        );
    }
}
```

---

## Phase 4: 원본 다운로드 기능

### 📥 **4.1. 전체 내용 다운로드**

#### **다운로드 엔드포인트**

```php
// app/Controllers/AdminController.php

public function policyCollectionDownload(int $id): void
{
    $this->requireAdmin();
    
    $data = $this->db->table('policy_raw_data')
        ->where('id', $id)
        ->first();
    
    if (!$data) {
        $this->error404();
        return;
    }
    
    // 파일명
    $filename = $this->sanitizeFilename($data['title']) . '_' . date('Ymd') . '.txt';
    
    // 전체 내용
    $content = $this->formatDownloadContent($data);
    
    // 헤더 설정
    header('Content-Type: text/plain; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . mb_strlen($content, '8bit'));
    
    echo $content;
    exit;
}

private function formatDownloadContent(array $data): string
{
    $output = "========================================\n";
    $output .= "정책사업 원본 데이터\n";
    $output .= "========================================\n\n";
    $output .= "제목: " . $data['title'] . "\n";
    $output .= "출처: " . $data['source_name'] . "\n";
    $output .= "URL: " . $data['original_url'] . "\n";
    $output .= "수집일시: " . $data['collected_at'] . "\n";
    $output .= "상태: " . $data['status'] . "\n\n";
    $output .= "========================================\n";
    $output .= "내용\n";
    $output .= "========================================\n\n";
    $output .= $data['content'];
    $output .= "\n\n========================================\n";
    $output .= "다운로드 일시: " . date('Y-m-d H:i:s') . "\n";
    $output .= "========================================\n";
    
    return $output;
}
```

---

## 데이터베이스 스키마

### **기존 테이블 수정 (필요시)**

```sql
-- policy_raw_data 테이블은 이미 content 컬럼이 있음 (현재 NULL)
-- 수정 불필요, 단지 제대로 채워 넣으면 됨

-- policy_analysis_results 컬럼 추가 (필요시)
ALTER TABLE policy_analysis_results 
ADD COLUMN is_genuine TINYINT(1) DEFAULT 0 COMMENT '진짜 정책사업 여부',
ADD COLUMN auto_decision ENUM('approved', 'rejected', 'pending') DEFAULT 'pending' COMMENT '자동 판정 결과',
ADD COLUMN decision_reason TEXT COMMENT '판정 근거';
```

---

## 시스템 설정

### **추가할 설정 항목**

```sql
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('ai_search_enabled', 'true', 'AI 검색 기능 활성화'),
('ai_analysis_enabled', 'true', 'AI 분석 기능 활성화'),
('auto_approval_enabled', 'true', '자동 승인 기능 활성화'),
('auto_approval_threshold', '70', '자동 승인 최소 점수'),
('auto_rejection_threshold', '30', '자동 거절 최대 점수'),
('ai_model_collector', 'deepseek-chat', 'AI 수집기 모델'),
('ai_model_analyzer', 'deepseek-chat', 'AI 분석기 모델'),
('collection_max_items', '10', '한 번에 수집할 최대 개수'),
('crawler_timeout', '30', 'Crawler 타임아웃 (초)');
```

---

## 구현 일정

### 📅 **Phase별 작업 계획**

| Phase | 작업 | 예상 시간 | 우선순위 |
|-------|------|-----------|----------|
| **Phase 1** | AI 기반 수집기 개발 | 3-4시간 | 🔴 최우선 |
| **Phase 2** | AI 분석 시스템 구축 | 2-3시간 | 🔴 최우선 |
| **Phase 3** | 자동 승인 워크플로우 | 1-2시간 | 🟡 높음 |
| **Phase 4** | 다운로드 기능 완성 | 1시간 | 🟡 높음 |
| **Phase 5** | 테스트 및 검증 | 2시간 | 🟡 높음 |
| **Phase 6** | 문서화 및 배포 | 1시간 | 🟢 보통 |

**총 예상 시간:** 10-13시간  
**창립총회까지 여유:** 충분 ✅

---

## 📊 **성공 지표 (KPI)**

수집 시스템 성공을 측정할 지표:

1. **정확도:** 진짜 정책사업 비율 > 90%
2. **완성도:** Content NULL 비율 < 5%
3. **자동화율:** 자동 승인/거절 비율 > 80%
4. **사용자 만족도:** 다운로드 가능한 완전한 내용
5. **효율성:** 소스당 평균 수집 시간 < 5분

---

## 🎯 **최종 목표**

```
AI가 35개 소스에서 매일 자동으로:
1. 정확한 정책사업을 찾아내고 (WebSearch)
2. 전체 내용을 수집하고 (Crawler)
3. 진위를 판별하고 (AI Analyzer)
4. 자동으로 승인/거절하여 (Auto Workflow)
5. 화면에 표시하고 다운로드 가능하게 만든다 (UI/UX)

→ 사람 개입 없이 99% 자동화
```

---

## 📝 **다음 단계**

이제 설계가 완료되었으니, 실제 구현을 시작하겠습니다!

1. ✅ **Phase 1** 먼저 구현 (AI 기반 수집기)
2. 테스트 후 다음 Phase 진행
3. 모든 Phase 완료 후 통합 테스트

**진행 여부를 결정해주세요!** 🚀
