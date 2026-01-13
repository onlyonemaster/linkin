# 자동 정책사업 수집 시스템 설계서

**작성일**: 2026-01-03  
**작성자**: 아리 (AI Developer)  
**프로젝트**: K-AIBA 플랫폼 - 자동 정책사업 수집 및 관리 시스템

---

## 📋 목차

1. [시스템 개요](#시스템-개요)
2. [핵심 기능 설계](#핵심-기능-설계)
3. [데이터베이스 설계](#데이터베이스-설계)
4. [AI 활용 전략](#ai-활용-전략)
5. [관리자 페이지 설계](#관리자-페이지-설계)
6. [사용자 페이지 개선](#사용자-페이지-개선)
7. [기술 스택 및 구현 방안](#기술-스택-및-구현-방안)
8. [단계별 구현 로드맵](#단계별-구현-로드맵)

---

## 🎯 시스템 개요

### 비전
**"AI 협회답게, AI가 정책사업을 자동으로 찾아서 회원들에게 제공하는 시스템"**

### 목표
- ✅ **자동화**: 관리자가 직접 입력하지 않아도 정책사업이 자동으로 수집됨
- ✅ **지능화**: AI가 관련 정책을 찾아내고, 요약하고, 분류함
- ✅ **최신성**: 매일 자동으로 업데이트되는 최신 정책 정보
- ✅ **정확성**: AI가 요약하지만 관리자가 최종 검토 및 승인
- ✅ **편의성**: 사용자는 필터링/검색으로 쉽게 원하는 정책을 찾음

### 워크플로우
```
┌─────────────┐     ┌─────────────┐     ┌─────────────┐     ┌─────────────┐
│  자동 수집   │ --> │  AI 분석    │ --> │ 관리자 검토  │ --> │ 사용자 노출  │
│ (크롤링/API) │     │ (요약/분류)  │     │  (승인)     │     │  (신청)     │
└─────────────┘     └─────────────┘     └─────────────┘     └─────────────┘
```

---

## 🔧 핵심 기능 설계

### 1. 자동 수집 시스템 (Collection)

#### 1.1 수집 소스
```yaml
정부 기관:
  - 중소벤처기업부: https://www.mss.go.kr
  - 과학기술정보통신부: https://www.msit.go.kr
  - 정보통신산업진흥원 (NIPA): https://www.nipa.kr
  - 소프트웨어정책연구소 (SPRi): https://spri.kr
  - K-Startup: https://www.k-startup.go.kr

지원 기관:
  - 창업진흥원: https://www.kised.or.kr
  - 테크노파크: https://www.koreated.or.kr
  - 지역별 테크노파크 (서울TP, 경기TP 등)

포털:
  - 정부24: https://www.gov.kr
  - 온라인정책공청회: https://www.policy.go.kr
  - AI Hub: https://aihub.or.kr
```

#### 1.2 수집 방법
```python
수집 방식:
  1. 공공 API 활용
     - 정부24 API
     - K-Startup API
     - 각 기관 제공 Open API
  
  2. 웹 크롤링
     - Selenium/Playwright (동적 페이지)
     - BeautifulSoup (정적 페이지)
     - RSS/Atom Feed 구독
  
  3. 검색엔진 활용
     - Google Custom Search API
     - Naver Search API
     - 키워드: "AI 지원사업", "인공지능 R&D", "스타트업 지원"
```

#### 1.3 수집 데이터 구조
```json
{
  "source_url": "원본 URL",
  "source_type": "api|crawling|search",
  "source_site": "출처 사이트명",
  "collected_at": "수집 일시",
  "raw_html": "원본 HTML",
  "raw_text": "추출된 텍스트",
  "title": "사업명",
  "organization": "주관 기관",
  "content": "사업 내용",
  "metadata": {
    "budget": "예산",
    "deadline": "마감일",
    "target": "대상",
    "category": "카테고리"
  }
}
```

---

### 2. AI 분석 시스템 (Analysis)

#### 2.1 AI 분석 파이프라인
```
원본 데이터 → AI 분석 → 구조화된 정보
```

#### 2.2 AI 분석 항목

**📌 단계 1: 관련성 판단**
```
질문: "이 정책은 AI/스타트업과 관련이 있는가?"
출력: 
  - relevant: true/false
  - relevance_score: 0~100
  - reason: "관련 있는 이유"
```

**📌 단계 2: 정보 추출**
```
추출 항목:
  - 사업명 (title)
  - 주관 기관 (organization)
  - 지원 대상 (target)
  - 지원 내용 (support_type)
  - 예산 규모 (budget)
  - 신청 기간 (application_period)
  - 마감일 (deadline)
  - 신청 자격 (eligibility)
  - 사업 개요 (summary)
  - 홈페이지 (website)
  - 담당자 연락처 (contact)
```

**📌 단계 3: 자동 분류**
```yaml
카테고리:
  - R&D 지원
  - 창업 지원
  - 인력 양성
  - 멘토링/컨설팅
  - 글로벌 진출
  - 시설/공간 지원
  - 투자 유치
  - 기타

대상:
  - 예비창업자
  - 초기 스타트업
  - 중소기업
  - 중견기업
  - 대기업
  - 연구기관
  - 대학

지원 규모:
  - 소액 (1천만원 미만)
  - 중액 (1천만원~1억)
  - 대액 (1억~10억)
  - 초대형 (10억 이상)
```

**📌 단계 4: 요약 생성**
```
사용자 친화적 요약:
  - 한 줄 요약 (50자 이내)
  - 주요 내용 요약 (200자 이내)
  - 강점 분석 (왜 좋은가?)
  - 주의사항 (놓치지 말아야 할 것)
```

#### 2.3 AI 프롬프트 예시
```
당신은 대한민국 정부 정책사업 분석 전문가입니다.

입력된 정책사업 정보를 분석하여 다음 JSON 형식으로 출력하세요:

{
  "is_relevant": true/false,
  "relevance_score": 0-100,
  "category": ["카테고리1", "카테고리2"],
  "target_audience": ["대상1", "대상2"],
  "budget_range": "소액|중액|대액|초대형",
  "extracted_info": {
    "title": "정확한 사업명",
    "organization": "주관 기관",
    "summary": "200자 이내 요약",
    "one_liner": "50자 이내 한 줄 요약",
    "budget": "예산",
    "deadline": "YYYY-MM-DD",
    "website": "URL",
    "eligibility": "신청 자격",
    "benefits": "지원 내용"
  },
  "highlights": ["강점1", "강점2", "강점3"],
  "warnings": ["주의사항1", "주의사항2"]
}

입력:
[원본 텍스트]
```

---

### 3. 중복 방지 시스템

#### 3.1 중복 체크 로직
```python
중복 판단 기준:
  1. URL 기반 (source_url)
  2. 제목 유사도 (90% 이상 유사)
  3. 주관 기관 + 사업명 조합
  4. 사업 고유번호 (있는 경우)

중복 발견 시:
  - 기존 데이터 업데이트
  - 변경 이력 기록
  - 관리자에게 알림
```

---

## 💾 데이터베이스 설계

### 테이블 구조

#### 1. `policy_sources` (수집 소스 관리)
```sql
CREATE TABLE policy_sources (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    source_name VARCHAR(200) NOT NULL COMMENT '소스명 (예: 중소벤처기업부)',
    source_url VARCHAR(500) NOT NULL COMMENT '기본 URL',
    source_type ENUM('api', 'crawling', 'rss', 'search') NOT NULL,
    api_key VARCHAR(500) COMMENT 'API 키 (암호화)',
    crawl_selector TEXT COMMENT '크롤링 선택자 (JSON)',
    keywords TEXT COMMENT '검색 키워드 (JSON array)',
    collection_schedule VARCHAR(50) DEFAULT '0 9 * * *' COMMENT 'Cron 표현식',
    is_active BOOLEAN DEFAULT true,
    last_collected_at TIMESTAMP NULL,
    last_success_at TIMESTAMP NULL,
    error_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_active (is_active),
    INDEX idx_schedule (collection_schedule)
) COMMENT='정책사업 수집 소스 관리';
```

#### 2. `policy_raw_data` (수집된 원본 데이터)
```sql
CREATE TABLE policy_raw_data (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    source_id BIGINT UNSIGNED NOT NULL,
    source_url VARCHAR(500) NOT NULL COMMENT '원본 URL',
    url_hash VARCHAR(64) NOT NULL COMMENT 'URL 해시 (중복 체크)',
    title TEXT COMMENT '추출된 제목',
    raw_html LONGTEXT COMMENT '원본 HTML',
    raw_text LONGTEXT COMMENT '추출된 텍스트',
    collected_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending', 'analyzing', 'analyzed', 'rejected', 'approved') DEFAULT 'pending',
    is_duplicate BOOLEAN DEFAULT false,
    duplicate_of BIGINT UNSIGNED NULL COMMENT '중복된 원본 ID',
    
    FOREIGN KEY (source_id) REFERENCES policy_sources(id) ON DELETE CASCADE,
    UNIQUE KEY unique_url_hash (url_hash),
    INDEX idx_status (status),
    INDEX idx_collected (collected_at),
    INDEX idx_duplicate (is_duplicate)
) COMMENT='수집된 정책사업 원본 데이터';
```

#### 3. `policy_analysis_results` (AI 분석 결과)
```sql
CREATE TABLE policy_analysis_results (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    raw_data_id BIGINT UNSIGNED NOT NULL,
    is_relevant BOOLEAN DEFAULT false COMMENT 'AI/스타트업 관련성',
    relevance_score INT COMMENT '관련성 점수 (0-100)',
    extracted_title VARCHAR(300),
    extracted_organization VARCHAR(200),
    extracted_summary TEXT,
    extracted_one_liner VARCHAR(100),
    extracted_budget VARCHAR(100),
    extracted_deadline DATE,
    extracted_website VARCHAR(500),
    extracted_eligibility TEXT,
    extracted_benefits TEXT,
    
    categories JSON COMMENT '자동 분류된 카테고리',
    target_audience JSON COMMENT '대상 그룹',
    budget_range ENUM('소액', '중액', '대액', '초대형'),
    highlights JSON COMMENT '강점',
    warnings JSON COMMENT '주의사항',
    
    ai_model VARCHAR(100) DEFAULT 'deepseek-chat',
    ai_tokens_used INT,
    ai_cost DECIMAL(10, 6),
    analyzed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (raw_data_id) REFERENCES policy_raw_data(id) ON DELETE CASCADE,
    INDEX idx_relevant (is_relevant),
    INDEX idx_score (relevance_score),
    INDEX idx_deadline (extracted_deadline)
) COMMENT='AI 분석 결과';
```

#### 4. `policy_projects` (기존 테이블 확장)
```sql
-- 기존 테이블에 추가할 컬럼
ALTER TABLE policy_projects ADD COLUMN (
    source_type ENUM('manual', 'auto') DEFAULT 'manual' COMMENT '등록 방식',
    raw_data_id BIGINT UNSIGNED NULL COMMENT '원본 데이터 ID',
    analysis_id BIGINT UNSIGNED NULL COMMENT '분석 결과 ID',
    auto_collected_at TIMESTAMP NULL COMMENT '자동 수집 일시',
    reviewed_by BIGINT UNSIGNED NULL COMMENT '검토한 관리자 ID',
    reviewed_at TIMESTAMP NULL COMMENT '검토 일시',
    review_notes TEXT COMMENT '관리자 검토 메모',
    
    FOREIGN KEY (raw_data_id) REFERENCES policy_raw_data(id),
    FOREIGN KEY (analysis_id) REFERENCES policy_analysis_results(id),
    INDEX idx_source_type (source_type),
    INDEX idx_reviewed (reviewed_at)
);
```

#### 5. `policy_collection_logs` (수집 로그)
```sql
CREATE TABLE policy_collection_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    source_id BIGINT UNSIGNED NOT NULL,
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    status ENUM('running', 'success', 'failed') DEFAULT 'running',
    total_collected INT DEFAULT 0,
    total_analyzed INT DEFAULT 0,
    total_relevant INT DEFAULT 0,
    total_duplicates INT DEFAULT 0,
    error_message TEXT,
    
    FOREIGN KEY (source_id) REFERENCES policy_sources(id),
    INDEX idx_status (status),
    INDEX idx_started (started_at)
) COMMENT='정책사업 수집 로그';
```

---

## 🤖 AI 활용 전략

### AI 모델 선택
```yaml
주요 모델: DeepSeek API
  - deepseek-chat: 일반 분석 및 요약
  - deepseek-coder: 데이터 구조화 및 JSON 추출

보조 모델 (옵션):
  - GPT-4: 고품질 요약 필요 시
  - Claude: 긴 문서 분석 시
```

### AI 사용 시나리오

#### 시나리오 1: 관련성 판단
```python
def check_relevance(raw_text):
    prompt = f"""
    다음 정책사업이 AI, 인공지능, 스타트업과 관련이 있는지 판단하세요.
    
    텍스트:
    {raw_text}
    
    JSON 형식으로 답변:
    {{
        "is_relevant": true/false,
        "score": 0-100,
        "reason": "판단 근거"
    }}
    """
    return ai.chat(prompt)
```

#### 시나리오 2: 정보 추출
```python
def extract_information(raw_text):
    prompt = f"""
    다음 정책사업 공고에서 핵심 정보를 추출하세요.
    
    {raw_text}
    
    다음 JSON 형식으로 출력:
    {{
        "title": "사업명",
        "organization": "주관 기관",
        "budget": "예산",
        "deadline": "YYYY-MM-DD",
        "target": "지원 대상",
        "summary": "200자 요약",
        "eligibility": "신청 자격",
        "website": "URL"
    }}
    """
    return ai.chat(prompt)
```

#### 시나리오 3: 자동 분류
```python
def classify_policy(extracted_info):
    prompt = f"""
    다음 정책사업을 분류하세요.
    
    {extracted_info}
    
    카테고리: R&D 지원, 창업 지원, 인력 양성, 멘토링/컨설팅, 글로벌 진출, 시설/공간 지원, 투자 유치, 기타
    
    JSON 형식:
    {{
        "primary_category": "주 카테고리",
        "secondary_categories": ["부 카테고리1", "부 카테고리2"],
        "target_audience": ["대상1", "대상2"],
        "budget_range": "소액|중액|대액|초대형"
    }}
    """
    return ai.chat(prompt)
```

---

## 👨‍💼 관리자 페이지 설계

### 메뉴 구조
```
관리자 대시보드
├── 정책사업 관리
│   ├── 📊 대시보드 (통계 및 현황)
│   ├── 🔍 정책 수집 관리
│   │   ├── 수집 소스 관리
│   │   ├── 수집 일정 설정
│   │   ├── 수집 이력 조회
│   │   └── 수집 로그 모니터링
│   ├── 🤖 AI 분석 관리
│   │   ├── 분석 대기 목록
│   │   ├── 분석 결과 조회
│   │   └── AI 설정 관리
│   ├── ✅ 정책 검토 및 승인
│   │   ├── 검토 대기 목록
│   │   ├── 승인/반려 처리
│   │   └── 수정 및 보완
│   └── 📝 정책 컨텐츠 관리
│       ├── 게시된 정책 목록
│       ├── 수동 등록
│       └── 노출 순서 관리
```

### 1. 정책 수집 대시보드 (`/admin/policy-collection`)
```html
┌─────────────────────────────────────────────┐
│ 📊 정책사업 수집 현황                         │
├─────────────────────────────────────────────┤
│ [오늘 수집] [이번 주] [이번 달] [전체]         │
│                                             │
│ ┌───────┐ ┌───────┐ ┌───────┐ ┌───────┐   │
│ │ 수집   │ │ 분석   │ │ 승인   │ │ 게시   │   │
│ │  47   │ │  35   │ │  18   │ │  12   │   │
│ └───────┘ └───────┘ └───────┘ └───────┘   │
│                                             │
│ 최근 수집 로그:                               │
│ ✅ 중소벤처기업부 (5분 전) - 3건 수집          │
│ ✅ K-Startup (10분 전) - 7건 수집            │
│ ❌ NIPA (30분 전) - 수집 실패                │
│                                             │
│ [수집 소스 관리] [즉시 수집 실행]              │
└─────────────────────────────────────────────┘
```

### 2. 수집 소스 관리 (`/admin/policy-collection/sources`)
```html
┌─────────────────────────────────────────────┐
│ 수집 소스 목록                [+ 새 소스 추가]  │
├─────────────────────────────────────────────┤
│ ✅ 중소벤처기업부                              │
│    URL: https://www.mss.go.kr              │
│    방식: 크롤링 | 주기: 매일 09:00            │
│    마지막 수집: 2시간 전 (성공)                │
│    [수정] [테스트] [즉시실행]                  │
│                                             │
│ ✅ K-Startup API                            │
│    URL: https://api.k-startup.go.kr        │
│    방식: API | 주기: 매일 10:00               │
│    마지막 수집: 1시간 전 (성공)                │
│    [수정] [테스트] [즉시실행]                  │
│                                             │
│ ❌ NIPA (비활성)                              │
│    오류: API 키 만료                          │
│    [수정] [활성화]                            │
└─────────────────────────────────────────────┘
```

### 3. 검토 대기 목록 (`/admin/policy-collection/review`)
```html
┌─────────────────────────────────────────────┐
│ 검토 대기 정책 (23건)          [필터▼] [정렬▼] │
├─────────────────────────────────────────────┤
│                                             │
│ 🟡 AI 스타트업 육성 프로그램 2026             │
│    출처: 중소벤처기업부 | 수집: 2시간 전        │
│    관련성: ⭐⭐⭐⭐⭐ 95점                    │
│    예산: 5억원 | 마감: 2026-02-28           │
│    카테고리: [R&D 지원] [창업 지원]           │
│                                             │
│    AI 요약:                                  │
│    초기 AI 스타트업을 위한 R&D 지원 프로그램.  │
│    최대 5천만원 지원, 멘토링 포함.             │
│                                             │
│    [원본보기] [승인] [수정] [반려]             │
│                                             │
│ ─────────────────────────────────────────  │
│                                             │
│ 🟡 인공지능 융합 기술 개발 지원                │
│    출처: 과학기술정보통신부 | 수집: 3시간 전    │
│    관련성: ⭐⭐⭐⭐☆ 88점                    │
│    [상세보기]                                │
│                                             │
└─────────────────────────────────────────────┘
```

### 4. 상세 검토 화면
```html
┌─────────────────────────────────────────────┐
│ AI 스타트업 육성 프로그램 2026                 │
│ [승인] [수정 후 승인] [반려]                   │
├─────────────────────────────────────────────┤
│ 📋 기본 정보                                  │
│   출처: 중소벤처기업부                         │
│   수집일시: 2026-01-03 14:30                │
│   원본 URL: [링크]                           │
│                                             │
│ 🤖 AI 분석 결과                               │
│   관련성 점수: 95/100                         │
│   카테고리: R&D 지원, 창업 지원               │
│   대상: 초기 스타트업, 예비창업자              │
│   예산 규모: 대액 (1억~10억)                  │
│                                             │
│ 📝 추출된 정보                                │
│   사업명: [수정 가능]                         │
│   주관 기관: [수정 가능]                      │
│   예산: 5억원                                │
│   마감일: 2026-02-28                        │
│   신청 자격: [수정 가능]                      │
│   사업 개요: [수정 가능]                      │
│                                             │
│ ✨ AI 요약                                    │
│   한 줄: [수정 가능]                          │
│   요약문: [수정 가능]                         │
│   강점: [목록]                               │
│   주의사항: [목록]                            │
│                                             │
│ 📄 원본 텍스트                                │
│   [원본 내용 표시]                            │
│                                             │
│ 💬 검토 메모                                  │
│   [관리자 메모 입력]                          │
│                                             │
│ [승인하여 게시] [수정 사항 저장] [반려]        │
└─────────────────────────────────────────────┘
```

---

## 👥 사용자 페이지 개선

### 1. 정책사업 목록 페이지 개선 (`/policy/list`)

#### 개선 요소

**1) 필터링 강화**
```html
┌─────────────────────────────────────────────┐
│ 🔍 정책사업 검색                              │
├─────────────────────────────────────────────┤
│ 키워드: [___________] [검색]                 │
│                                             │
│ 📂 카테고리                                   │
│ ☑ R&D 지원 (45)                             │
│ ☐ 창업 지원 (32)                            │
│ ☐ 인력 양성 (28)                            │
│ ☐ 멘토링/컨설팅 (15)                         │
│ ☐ 글로벌 진출 (12)                          │
│                                             │
│ 👥 지원 대상                                  │
│ ☐ 예비창업자 (38)                           │
│ ☑ 초기 스타트업 (52)                         │
│ ☐ 중소기업 (41)                             │
│                                             │
│ 💰 예산 규모                                  │
│ ☐ 소액 (~1천만원)                           │
│ ☑ 중액 (1천만원~1억)                         │
│ ☐ 대액 (1억~10억)                           │
│                                             │
│ 📅 마감일                                     │
│ ☑ 1주일 이내                                │
│ ☐ 1개월 이내                                │
│ ☐ 3개월 이내                                │
│                                             │
│ [필터 초기화] [적용]                          │
└─────────────────────────────────────────────┘
```

**2) 정렬 옵션**
```html
정렬: [마감임박순 ▼]
      - 마감임박순
      - 최신등록순
      - 조회수순
      - 예산규모순
      - 신청자수순
```

**3) 카드 디자인 개선**
```html
┌────────────────────────────────────────────┐
│ 🔥 마감임박  [R&D 지원] [창업 지원]         │
│                                            │
│ AI 스타트업 육성 프로그램 2026              │
│ 중소벤처기업부                              │
│                                            │
│ 💡 초기 AI 스타트업 R&D 지원, 최대 5천만원  │
│                                            │
│ 💰 예산: 5억원   👥 대상: 초기 스타트업     │
│ 📅 마감: 2026-02-28 (D-56)                │
│ 👁 조회: 1,234  📝 신청: 45명              │
│                                            │
│ ⭐ 강점:                                    │
│ • 멘토링 포함                               │
│ • 후속 투자 연계                            │
│                                            │
│ [상세보기] [신청하기 →]                     │
└────────────────────────────────────────────┘
```

**4) 상태 배지**
```html
배지 종류:
  🔥 마감임박 (7일 이내)
  ✨ 신규등록 (3일 이내)
  🔥 인기 (조회수 상위 10%)
  💯 추천 (관리자 추천)
  ⚡ AI 매칭 (회원 프로필 매칭도 높음)
```

---

## 🛠 기술 스택 및 구현 방안

### 백엔드

#### 1. 수집 서비스 (PHP)
```php
// app/Services/PolicyCollection/CollectionService.php
class CollectionService {
    public function collectFromSource(PolicySource $source) {
        // 소스 타입별 수집 로직
        switch ($source->source_type) {
            case 'api':
                return $this->collectFromAPI($source);
            case 'crawling':
                return $this->collectByCrawling($source);
            case 'rss':
                return $this->collectFromRSS($source);
            case 'search':
                return $this->collectFromSearch($source);
        }
    }
    
    private function collectByCrawling($source) {
        // Playwright/Selenium을 PHP에서 실행
        // 또는 Python 스크립트 호출
        $command = "python3 /path/to/crawler.py " . escapeshellarg($source->source_url);
        $output = shell_exec($command);
        return json_decode($output, true);
    }
}
```

#### 2. AI 분석 서비스 (PHP)
```php
// app/Services/PolicyCollection/AnalysisService.php
class AnalysisService {
    private AIService $ai;
    
    public function analyzeRawData(PolicyRawData $rawData) {
        // 1단계: 관련성 판단
        $relevance = $this->checkRelevance($rawData->raw_text);
        
        if (!$relevance['is_relevant']) {
            return ['status' => 'not_relevant'];
        }
        
        // 2단계: 정보 추출
        $extracted = $this->extractInformation($rawData->raw_text);
        
        // 3단계: 자동 분류
        $classification = $this->classify($extracted);
        
        // 4단계: 요약 생성
        $summary = $this->generateSummary($extracted);
        
        // 결과 저장
        return $this->saveAnalysisResult([
            'raw_data_id' => $rawData->id,
            'relevance' => $relevance,
            'extracted' => $extracted,
            'classification' => $classification,
            'summary' => $summary,
        ]);
    }
}
```

#### 3. 크론 작업 스케줄러
```php
// 매일 자동 수집 실행
// crontab 설정: 0 9 * * * php /path/to/kaibiz/bin/collect-policies.php

// bin/collect-policies.php
<?php
require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\PolicyCollection\CollectionService;

$service = new CollectionService();
$activeSources = PolicySource::where('is_active', true)->get();

foreach ($activeSources as $source) {
    try {
        $service->collectFromSource($source);
    } catch (Exception $e) {
        error_log("Collection failed for {$source->source_name}: " . $e->getMessage());
    }
}
```

### 프론트엔드

#### 관리자 페이지 컴포넌트
```javascript
// 실시간 수집 상태 모니터링
const CollectionMonitor = {
    init() {
        this.startPolling();
    },
    
    startPolling() {
        setInterval(() => {
            fetch('/admin/api/collection/status')
                .then(r => r.json())
                .then(data => this.updateUI(data));
        }, 5000); // 5초마다 갱신
    },
    
    updateUI(data) {
        // 수집 현황 업데이트
        document.getElementById('total-collected').textContent = data.total_collected;
        document.getElementById('total-analyzed').textContent = data.total_analyzed;
        // ...
    }
};
```

---

## 📅 단계별 구현 로드맵

### Phase 1: 기반 구축 (1-2주)
- ✅ 데이터베이스 스키마 생성
- ✅ 기본 수집 서비스 구조 설계
- ✅ AI 분석 서비스 기본 구조
- ✅ 관리자 페이지 메뉴 구조 생성

### Phase 2: 수집 시스템 구현 (2-3주)
- 🔧 크롤링 엔진 개발
- 🔧 API 연동 (K-Startup, 정부24)
- 🔧 검색엔진 활용 (Google, Naver)
- 🔧 중복 체크 로직 구현
- 🔧 스케줄러 설정

### Phase 3: AI 분석 시스템 (2주)
- 🤖 관련성 판단 AI 프롬프트 개발
- 🤖 정보 추출 AI 프롬프트 개발
- 🤖 자동 분류 AI 로직
- 🤖 요약 생성 기능
- 🤖 비용 최적화

### Phase 4: 관리자 페이지 (2주)
- 📊 수집 대시보드
- 📝 검토 및 승인 페이지
- ⚙️ 수집 소스 관리
- 📈 통계 및 모니터링

### Phase 5: 사용자 페이지 개선 (1주)
- 🔍 고급 필터링
- 🔎 검색 기능 강화
- 🎨 카드 디자인 개선
- 📱 반응형 최적화

### Phase 6: 테스트 및 최적화 (1주)
- ✅ 전체 시스템 통합 테스트
- ⚡ 성능 최적화
- 🐛 버그 수정
- 📚 문서화

---

## 💡 추가 고려사항

### 1. 비용 관리
```yaml
AI API 비용 최적화:
  - 배치 처리: 여러 건을 한 번에 분석
  - 캐싱: 유사한 정책은 재분석 생략
  - 단계적 필터링: 제목만 먼저 분석 → 본문 분석
  
예상 비용 (월):
  - 수집: 무료 (크롤링) + API 비용
  - AI 분석: 1일 50건 × 30일 × $0.0015 = $2.25/월
  - 저장 공간: 약 1GB/월
```

### 2. 법적 고려사항
```yaml
저작권 및 이용 약관:
  - 각 사이트 robots.txt 준수
  - API 이용 약관 확인
  - 원본 출처 명시
  - 상업적 이용 허가 확인
```

### 3. 품질 관리
```yaml
정확도 모니터링:
  - 관련성 판단 정확도 추적
  - 정보 추출 오류율 모니터링
  - 사용자 피드백 수집
  - 정기적 AI 프롬프트 개선
```

---

## 🎯 성공 지표 (KPI)

```yaml
수집 효율:
  - 일일 수집 건수: 목표 50건 이상
  - 수집 성공률: 95% 이상
  - 중복 방지율: 98% 이상

AI 성능:
  - 관련성 판단 정확도: 90% 이상
  - 정보 추출 정확도: 85% 이상
  - 관리자 승인율: 70% 이상

사용자 만족:
  - 정책 조회수 증가: 200% 이상
  - 신청 전환율: 15% 이상
  - 사용자 만족도: 4.5/5.0 이상
```

---

## 📝 결론

이 자동 정책사업 수집 시스템은 **K-AIBA를 진정한 AI 협회로 만드는 핵심 기능**입니다.

**핵심 가치:**
1. ⚡ **효율성**: 관리자 수작업 제거
2. 🎯 **정확성**: AI 기반 정밀 분석
3. 🔄 **최신성**: 실시간 자동 업데이트
4. 💡 **지능화**: 회원별 맞춤 추천
5. 📈 **확장성**: 수집 소스 무한 확장 가능

**차별화 포인트:**
- 다른 협회: 수동 업데이트, 정보 누락
- K-AIBA: AI 자동 수집, 항상 최신, 완벽한 분류

이 시스템으로 K-AIBA는 **"정책사업 정보는 K-AIBA에서"**라는 브랜드를 구축할 수 있습니다!

---

**작성 완료일**: 2026-01-03 18:00 KST  
**문서 버전**: v1.0  
**다음 단계**: Phase 1 - 기반 구축 시작
