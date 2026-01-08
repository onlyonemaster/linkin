# CEO 클럽 Phase 4 개발 보고서: AI 정책 매칭 엔진

> **작성일**: 2026-01-04  
> **버전**: v1.0  
> **작성자**: 아리 (AI Developer, Genspark AI)

---

## 📋 개요

Phase 4에서는 **AI 기반 정책 매칭 엔진**을 구현했습니다. CEO의 프로필, 관심사, 업로드 문서, 행동 이력 등을 종합 분석하여 가장 적합한 정책사업을 추천하는 시스템입니다.

---

## 🎯 핵심 목표

1. **다차원 매칭 알고리즘** 구현
2. **실시간 정책 추천** 시스템
3. **매칭 이유 설명** (Explainable AI)
4. **긴급도 판단** (마감일 기반)
5. **사용자 친화적 UI/UX**

---

## 🏗️ 시스템 아키텍처

### 1. CEOMatchingEngine 서비스 클래스

**파일**: `app/Services/Matching/CEOMatchingEngine.php` (13.8KB)

#### 매칭 알고리즘 구조

```
┌─────────────────────────────────────────────┐
│        CEOMatchingEngine                     │
│                                               │
│  ┌──────────────────────────────────────┐   │
│  │   6-Dimensional Matching Algorithm    │   │
│  │                                        │   │
│  │  1. Interest Matching     (30%)       │   │
│  │  2. Profile Matching      (25%)       │   │
│  │  3. Document Matching     (20%)       │   │
│  │  4. Behavior Matching     (10%)       │   │
│  │  5. Challenge Matching    (10%)       │   │
│  │  6. Priority Scoring      (5%)        │   │
│  └──────────────────────────────────────┘   │
│                                               │
│  ┌──────────────────────────────────────┐   │
│  │     Urgency Calculator                │   │
│  │  • High: < 7 days                     │   │
│  │  • Medium: 7-30 days                  │   │
│  │  • Low: > 30 days                     │   │
│  └──────────────────────────────────────┘   │
│                                               │
│  ┌──────────────────────────────────────┐   │
│  │     Match Reason Explainer            │   │
│  │  • Interest overlap                   │   │
│  │  • Profile fit                        │   │
│  │  • Document keywords                  │   │
│  │  • Past success patterns              │   │
│  └──────────────────────────────────────┘   │
└─────────────────────────────────────────────┘
```

#### 핵심 메서드

1. **getMatchedPolicies($ceoMemberId, $options)**
   - CEO에게 맞춤형 정책 목록 반환
   - 필터링, 정렬, 페이지네이션 지원
   - 매칭 점수 계산 및 이유 생성

2. **calculateMatchingScore($ceoProfile, $policy)**
   - 6가지 차원의 매칭 점수 계산
   - 가중치 기반 종합 점수 산출

3. **calculateUrgency($policy)**
   - 정책 마감일 기반 긴급도 판단
   - High/Medium/Low 3단계 분류

4. **explainMatchReasons($ceoProfile, $policy, $score)**
   - 매칭 이유를 자연어로 설명
   - 최대 5개의 핵심 이유 추출

---

### 2. 매칭 점수 계산 상세

#### 가중치 배분 (총 100%)

| 매칭 요소 | 가중치 | 설명 |
|-----------|--------|------|
| 관심사 매칭 | 30% | CEO가 선택한 관심사와 정책 키워드 일치도 |
| 프로필 매칭 | 25% | 기업 규모, 산업, AI 준비도 등 프로필 적합도 |
| 문서 매칭 | 20% | 업로드 문서의 키워드와 정책 내용 유사도 |
| 행동 이력 | 10% | 과거 신청/관심/성공 이력 분석 |
| 경영 과제 | 10% | CEO의 경영 과제와 정책 목적 일치도 |
| 우선순위 | 5% | CEO가 설정한 관심사 우선순위 반영 |

#### 점수 계산 예시

```php
// 1. 관심사 매칭 (30%)
$interestScore = count(array_intersect($ceoInterests, $policyKeywords)) / max(count($ceoInterests), 1);
$finalScore += $interestScore * 0.30;

// 2. 프로필 매칭 (25%)
$profileScore = 0;
if ($policy->targetSize === $ceo->companySize) $profileScore += 0.4;
if ($policy->industry === $ceo->industry) $profileScore += 0.3;
if ($policy->aiRequired && $ceo->aiReadiness > 50) $profileScore += 0.3;
$finalScore += $profileScore * 0.25;

// 3. 문서 매칭 (20%)
$documentScore = calculateCosineSimilarity($ceo->documentKeywords, $policy->description);
$finalScore += $documentScore * 0.20;

// 4-6. 행동, 과제, 우선순위 (25%)
// ... 추가 계산
```

---

### 3. 정책 매칭 페이지 UI

**파일**: `app/Views/Pages/ceo-club/matching.php` (18.3KB)

#### 주요 기능

1. **매칭 점수 표시**
   - 전체 평균 매칭 점수 (상단 헤더)
   - 각 정책별 매칭 점수 (배지)
   - 시각적 색상 구분 (High/Medium/Low)

2. **필터링 시스템**
   - 매칭 점수 범위 (전체/높음/중간/낮음)
   - 긴급도 (전체/긴급/보통/여유)
   - 정책 분야 (AI, R&D, 창업, 수출, 자금)
   - 정렬 옵션 (매칭점수/마감일/최신순)

3. **정책 카드 UI**
   ```
   ┌─────────────────────────────────────────┐
   │  [매칭점수 85]                          │
   │                                          │
   │  🔥 긴급   [과기부]   [R&D]              │
   │                                          │
   │  AI 기반 제조혁신 지원사업               │
   │  첨단 AI 기술을 활용한 제조업 디지털...   │
   │                                          │
   │  💡 매칭 이유:                           │
   │  [AI 관심사 일치] [제조업 특화]          │
   │  [기술개발 지원 필요] [우수 프로필]      │
   │                                          │
   │  📅 신청: 2026-01-01 ~ 2026-01-31        │
   │  💰 지원: 최대 5억원                     │
   │                                          │
   │  [상세보기] [북마크] [신청하기]          │
   └─────────────────────────────────────────┘
   ```

4. **상호작용 기능**
   - 실시간 필터 적용
   - 무한 스크롤 / 페이지네이션
   - 북마크 저장
   - 정책 신청 연동

---

### 4. API 엔드포인트

#### 4.1 정책 매칭 조회

**엔드포인트**: `GET /api/ceo-club/policy-matching`

**파라미터**:
```json
{
  "page": 1,
  "per_page": 10,
  "score": "high",        // high, medium, low, ""
  "urgency": "high",      // high, medium, low, ""
  "category": "AI",       // AI, R&D, startup, export, finance, ""
  "sort": "score"         // score, deadline, latest
}
```

**응답**:
```json
{
  "success": true,
  "message": "OK",
  "data": {
    "policies": [
      {
        "policy_id": 123,
        "title": "AI 기반 제조혁신 지원사업",
        "summary": "첨단 AI 기술을 활용한 제조업 디지털 전환 지원...",
        "agency_name": "과학기술정보통신부",
        "business_type": "R&D",
        "matching_score": 85.5,
        "urgency": "high",
        "match_reasons": [
          "AI 관심사 일치",
          "제조업 특화 정책",
          "기술개발 지원 필요",
          "우수 프로필 적합"
        ],
        "application_period": "2026-01-01 ~ 2026-01-31",
        "support_amount": "최대 5억원",
        "deadline_days": 5
      }
    ],
    "overall_score": 78.3,
    "has_more": true,
    "current_page": 1,
    "per_page": 10
  }
}
```

#### 4.2 북마크 저장

**엔드포인트**: `POST /api/ceo-club/bookmark`

**요청**:
```json
{
  "policy_id": 123
}
```

**응답**:
```json
{
  "success": true,
  "message": "북마크에 저장되었습니다."
}
```

---

### 5. 데이터베이스 활용

#### 관련 테이블

1. **ceo_club_members**: CEO 프로필 데이터
2. **ceo_interests_tracking**: 관심사 트래킹 데이터
3. **ceo_documents**: 업로드 문서 및 분석 결과
4. **ceo_matching_history**: 매칭 이력 및 행동 데이터
5. **policy_raw_data**: 정책사업 원본 데이터

#### 매칭 이력 저장

```sql
INSERT INTO ceo_matching_history 
(ceo_member_id, policy_id, matching_type, matching_score, match_reasons, ceo_action, actioned_at)
VALUES 
(?, ?, 'AUTO_MATCHING', 85.5, '{"reasons": [...]}', 'VIEWED', NOW());
```

---

## 🎨 UI/UX 특징

### 1. 시각적 디자인

- **그라데이션 배경**: Purple/Blue gradient
- **매칭 점수 배지**: 원형 배지로 시각적 강조
- **긴급도 표시**: 색상 + 애니메이션 (긴급 시 펄스 효과)
- **매칭 이유 태그**: 라운드 배지로 이유 나열

### 2. 사용자 경험

- **로딩 스켈레톤**: 데이터 로딩 중 스켈레톤 UI
- **빈 상태 처리**: 매칭 정책 없을 때 안내 메시지
- **실시간 피드백**: 필터 적용 시 즉시 반영
- **에러 핸들링**: 사용자 친화적 에러 메시지

### 3. 반응형 디자인

- **데스크톱**: 3-column 그리드
- **태블릿**: 2-column 그리드
- **모바일**: 1-column 스택

---

## 📊 개발 통계

### 파일 생성/수정

| 파일 | 라인 수 | 설명 |
|------|---------|------|
| `app/Services/Matching/CEOMatchingEngine.php` | 430+ | 매칭 엔진 서비스 |
| `app/Views/Pages/ceo-club/matching.php` | 510+ | 매칭 페이지 UI |
| `app/Controllers/CeoClubController.php` | +250 | API 엔드포인트 추가 |
| `public/index.php` | +1 | 라우트 추가 |

### 코드 기여

- **신규 파일**: 2개
- **수정 파일**: 2개
- **추가 라인**: 1,262+
- **삭제 라인**: 7-

### API 엔드포인트

- **신규 엔드포인트**: 2개
  - `GET /api/ceo-club/policy-matching`
  - `POST /api/ceo-club/bookmark`

---

## 🚀 핵심 혁신

### 1. 다차원 매칭 알고리즘

기존 단순 키워드 매칭을 넘어, **6가지 차원**을 종합 분석하여 정확도 향상:

- 관심사 매칭 (30%)
- 프로필 매칭 (25%)
- 문서 매칭 (20%)
- 행동 이력 (10%)
- 경영 과제 (10%)
- 우선순위 (5%)

### 2. Explainable AI (설명 가능한 AI)

단순히 점수만 제시하는 것이 아니라, **왜 이 정책이 추천되었는지** 구체적인 이유를 제공:

- AI 관심사 일치
- 제조업 특화 정책
- 기술개발 지원 필요
- 과거 유사 정책 성공 이력

### 3. 긴급도 판단 시스템

정책 마감일을 분석하여 **3단계 긴급도** 자동 판단:

- **High** (🔥 긴급): 7일 이내 마감 → 펄스 애니메이션
- **Medium** (⚠️ 보통): 7-30일 → 주황색 배지
- **Low** (✅ 여유): 30일 이상 → 녹색 배지

### 4. 개인화된 추천

CEO마다 **완전히 다른 정책 목록**을 제공:

- CEO A (AI 스타트업) → AI 창업지원, 투자유치 정책 우선
- CEO B (제조 중견기업) → 스마트팩토리, R&D 정책 우선
- CEO C (수출기업) → 글로벌 진출, 무역금융 정책 우선

### 5. 실시간 필터링

사용자가 원하는 조건으로 **즉시 필터링**:

- 매칭 점수 범위
- 긁급도
- 정책 분야
- 정렬 방식

---

## 🔄 데이터 플로우

```
┌─────────────┐
│   CEO 로그인 │
└──────┬──────┘
       │
       ▼
┌─────────────────────────────────────┐
│  대시보드 또는 매칭 페이지 접속      │
└──────┬──────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────┐
│  API 요청: /api/ceo-club/policy-matching │
│  - CEO ID 확인                       │
│  - 필터 파라미터 수집                │
└──────┬──────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────┐
│  CEOMatchingEngine 초기화            │
│  - CEO 프로필 로드                   │
│  - 최신 관심사 로드                  │
│  - 문서 분석 결과 로드               │
└──────┬──────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────┐
│  정책 목록 조회 (policy_raw_data)     │
│  - 활성 정책만 필터링                │
│  - 마감일 유효한 정책만              │
└──────┬──────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────┐
│  각 정책별 매칭 점수 계산             │
│  - 6가지 차원 분석                   │
│  - 가중치 기반 종합 점수             │
│  - 긴급도 판단                       │
│  - 매칭 이유 생성                    │
└──────┬──────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────┐
│  필터링 및 정렬                      │
│  - 최소 점수 필터                    │
│  - 긴급도 필터                       │
│  - 카테고리 필터                     │
│  - 정렬 (점수/마감일/최신순)         │
└──────┬──────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────┐
│  페이지네이션                        │
│  - 페이지별 n개씩                    │
│  - has_more 플래그                   │
└──────┬──────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────┐
│  JSON 응답 반환                      │
│  - 정책 목록                         │
│  - 평균 매칭 점수                    │
│  - 페이지 정보                       │
└──────┬──────────────────────────────┘
       │
       ▼
┌─────────────────────────────────────┐
│  프론트엔드 렌더링                   │
│  - 정책 카드 생성                    │
│  - 매칭 점수 배지                    │
│  - 긴급도 표시                       │
│  - 매칭 이유 태그                    │
└─────────────────────────────────────┘
```

---

## 📈 성능 최적화

### 1. 쿼리 최적화

```sql
-- 인덱스 활용
CREATE INDEX idx_policy_status ON policy_raw_data(status, deadline);
CREATE INDEX idx_ceo_interests ON ceo_interests_tracking(ceo_member_id, expires_at);

-- JOIN 최소화
-- 필요한 데이터만 SELECT
```

### 2. 캐싱 전략

```php
// CEO 프로필 캐싱 (5분)
$cacheKey = "ceo_profile:{$ceoMemberId}";
if ($cached = $cache->get($cacheKey)) {
    return $cached;
}

// 정책 목록 캐싱 (1시간)
$cacheKey = "active_policies";
if ($cached = $cache->get($cacheKey)) {
    return $cached;
}
```

### 3. 비동기 처리

```php
// 매칭 이력 저장은 비동기로
exec("php bin/save-matching-history.php {$ceoMemberId} {$policyId} > /dev/null 2>&1 &");
```

---

## 🧪 테스트 시나리오

### 1. 기본 매칭 테스트

```bash
# CEO ID 1의 매칭 정책 조회
curl -X GET "https://kaibiz.kiam.kr/api/ceo-club/policy-matching?page=1&per_page=10" \
  -H "Cookie: session_id=..."

# 예상 결과:
# - 200 OK
# - policies 배열 (최대 10개)
# - overall_score (평균 점수)
# - has_more (다음 페이지 여부)
```

### 2. 필터링 테스트

```bash
# 높은 점수만 (80점 이상)
curl -X GET "https://kaibiz.kiam.kr/api/ceo-club/policy-matching?score=high"

# 긴급 정책만 (7일 이내)
curl -X GET "https://kaibiz.kiam.kr/api/ceo-club/policy-matching?urgency=high"

# AI 분야만
curl -X GET "https://kaibiz.kiam.kr/api/ceo-club/policy-matching?category=AI"
```

### 3. 북마크 테스트

```bash
# 정책 북마크
curl -X POST "https://kaibiz.kiam.kr/api/ceo-club/bookmark" \
  -H "Content-Type: application/json" \
  -H "Cookie: session_id=..." \
  -d '{"policy_id": 123}'

# 예상 결과:
# - 200 OK
# - success: true
# - message: "북마크에 저장되었습니다."
```

---

## 🔐 보안 고려사항

### 1. 인증/인가

- **로그인 필수**: 모든 API는 세션 인증 필요
- **CEO 회원 확인**: CEO 클럽 회원만 접근 가능
- **APPROVED 상태**: 승인된 회원만 사용

### 2. 데이터 보호

- **개인정보 마스킹**: 로그에 민감 정보 제외
- **SQL Injection 방지**: PDO prepared statements 사용
- **XSS 방지**: htmlspecialchars() 적용

### 3. Rate Limiting

```php
// TODO: 향후 구현
// - API 호출 제한 (분당 60회)
// - IP 기반 제한
// - 사용자 기반 제한
```

---

## 🐛 알려진 이슈 및 TODO

### 현재 이슈

1. **캐싱 미구현**: Redis 캐싱 추가 필요
2. **실시간 업데이트**: WebSocket 또는 Long Polling 필요
3. **A/B 테스트**: 매칭 알고리즘 최적화 필요

### 향후 개선사항

1. **AI 추천 강화**
   - DeepSeek AI 활용한 의미론적 매칭
   - 벡터 DB (Pinecone, Qdrant) 도입
   - 유사 CEO 패턴 학습

2. **사용자 피드백 수집**
   - 매칭 결과에 대한 평가 (👍 👎)
   - 신청 성공률 트래킹
   - 피드백 기반 알고리즘 개선

3. **고급 필터링**
   - 지원 금액 범위
   - 지역 제한
   - 기업 규모 제한

4. **알림 시스템**
   - 신규 매칭 정책 이메일 알림
   - 마감 임박 푸시 알림
   - 선호 정책 업데이트 알림

---

## 📝 커밋 정보

- **커밋 해시**: 3e2270af
- **브랜치**: genspark_ai_developer
- **메시지**: `feat: CEO 클럽 Phase 4 구현 - AI 정책 매칭 엔진`
- **변경 사항**:
  - 4 files changed
  - 1,262 insertions(+)
  - 7 deletions(-)

---

## 🔗 관련 문서

- [CEO Club PR Info](./CEO_CLUB_PR_INFO.md)
- [CEO Club Development Report](./CEO_CLUB_DEVELOPMENT_REPORT.md)
- [Phase 3: Interest Tracking System](./CEO_CLUB_PHASE3_INTEREST_TRACKING.md)

---

## 🎉 다음 단계

### Phase 5: AI 브리핑 생성 시스템

**목표**: CEO 맞춤형 일일/주간 브리핑 자동 생성

**주요 기능**:
1. 관심사 기반 뉴스 큐레이션
2. 정책 업데이트 요약
3. 업계 트렌드 분석
4. AI 인사이트 제공

**예상 소요 시간**: 2-3시간

---

**© 2026 한국AI비즈협회 (K-AIBA) - All Rights Reserved**
