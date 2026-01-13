# 정책 소스 활성화 가이드

**작성일**: 2026-01-14 05:00 KST  
**작성자**: 아리 (AI 정책 수집 시스템)

---

## 📌 is_active 필드란?

`policy_sources` 테이블의 **`is_active`** 필드는 **자동 수집 대상 여부**를 결정하는 플래그입니다.

### 데이터베이스 구조
```sql
is_active TINYINT(1) NULL DEFAULT 1
```

### 값의 의미
- **`1`** = ✅ **활성화** (자동 수집 대상)
- **`0`** = ❌ **비활성화** (자동 수집 제외)
- **`NULL`** = ❌ 비활성화 (NULL은 0으로 간주)

---

## 🔄 활성화 시 변경되는 조건

### 1. 자동 수집 대상 포함 여부

#### ✅ 활성화 (is_active = 1)
```php
// ConfigLoader.php (76번 줄)
$this->sources = $this->db->execute(
    "SELECT * FROM policy_sources WHERE is_active = 1 ORDER BY id"
);
```

**결과**: 
- 이 소스가 `$config->getSources()` 목록에 **포함됨**
- 자동 수집 스크립트(`bin/run-ai-collection.php`)에서 **처리됨**

#### ❌ 비활성화 (is_active = 0)
```php
// 쿼리 결과에서 제외됨
WHERE is_active = 1  // 0인 소스는 선택되지 않음
```

**결과**:
- 이 소스가 `$config->getSources()` 목록에서 **제외됨**
- 자동 수집 스크립트에서 **무시됨**
- 수집되지 **않음**

---

### 2. 수집 실행 프로세스

#### 자동 수집 워크플로우

```
1. bin/run-ai-collection.php 실행
   ↓
2. MasterCollector 초기화
   ↓
3. ConfigLoader::getSources() 호출
   ↓
4. SQL: SELECT * FROM policy_sources WHERE is_active = 1
   ↓
5. 활성화된 소스만 반환 (배열)
   ↓
6. 각 소스별로 수집 실행:
   - AI 검색 (AISearchEngine)
   - 전체 내용 크롤링 (ContentCrawler)
   - AI 분석 (PolicyAnalyzer)
   - 자동 승인/거절 (AutoApprovalEngine)
   ↓
7. 결과 저장 (policy_raw_data, policy_analysis_results)
```

#### 비활성화된 소스는?
```
Step 4에서 제외됨 → Step 5 결과 배열에 없음 → Step 6 건너뜀
```

---

## 💡 활성화/비활성화 실제 예시

### 현재 상태 (2026-01-14 기준)
```sql
SELECT id, name, is_active, last_collected_at 
FROM policy_sources 
ORDER BY is_active DESC, id;
```

| ID | 소스명 | is_active | 설명 |
|----|--------|-----------|------|
| 1 | 중소벤처기업부 | **1** | ✅ 자동 수집 대상 |
| 2 | K-Startup | **1** | ✅ 자동 수집 대상 |
| 3 | NIPA | **1** | ✅ 자동 수집 대상 |
| ... | ... | **1** | ✅ 총 15개 활성화 |
| 4 | 문화체육관광부 | **0** | ❌ 자동 수집 제외 |
| 8 | 보건복지부 | **0** | ❌ 자동 수집 제외 |
| ... | ... | **0** | ❌ 총 16개 비활성화 |

---

## 🛠️ 활성화/비활성화 방법

### 방법 1: SQL로 직접 변경

#### 특정 소스 활성화
```sql
-- 예: 문화체육관광부 (ID 4) 활성화
UPDATE policy_sources 
SET is_active = 1 
WHERE id = 4;
```

#### 여러 소스 한꺼번에 활성화
```sql
-- Phase 1에서 사용한 명령
UPDATE policy_sources 
SET is_active = 1 
WHERE id IN (1, 2, 3, 5, 6, 7, 12, 14, 16, 17, 19, 20, 22, 23, 24);
```

#### 특정 소스 비활성화
```sql
-- 예: 로그인 필요한 소스 비활성화
UPDATE policy_sources 
SET is_active = 0 
WHERE id = 15;  -- 중소기업진흥공단
```

#### 모든 소스 활성화 (신중히!)
```sql
-- 주의: 부하 증가, API 비용 증가
UPDATE policy_sources 
SET is_active = 1;
```

### 방법 2: 관리자 페이지에서 변경 (예정)

```
https://kaiba.kiam.kr/admin/policy-sources
↓
각 소스별 [활성화/비활성화] 토글 버튼
↓
Ajax로 즉시 반영
```

(현재는 SQL로만 변경 가능)

---

## ⚙️ 관련 필드

### collect_interval (수집 간격)
```sql
collect_interval INT(11) NULL DEFAULT 86400
```

- **단위**: 초(seconds)
- **기본값**: 86400초 = 24시간
- **의미**: 마지막 수집 후 다음 수집까지 최소 대기 시간
- **예시**:
  - `86400` = 하루에 1번 수집
  - `43200` = 12시간마다 수집
  - `3600` = 1시간마다 수집

**중요**: 
- `is_active = 1`이어도 `collect_interval`이 지나지 않으면 수집하지 않음
- 예: 마지막 수집이 2시간 전이고 `collect_interval = 86400`이면 아직 수집 안 함

### last_collected_at (마지막 수집 시간)
```sql
last_collected_at DATETIME NULL DEFAULT NULL
```

- **의미**: 이 소스에서 마지막으로 수집을 시도한 시간
- **업데이트**: 수집 실행할 때마다 자동 갱신
- **사용**: `collect_interval`과 비교하여 수집 여부 판단

### 수집 로직
```php
// 의사코드
if ($source['is_active'] == 1) {
    $elapsed = now() - $source['last_collected_at'];
    
    if ($elapsed >= $source['collect_interval']) {
        // 수집 실행
        collectPolicies($source);
    } else {
        // 아직 시간 안 됨, 건너뜀
        skip($source);
    }
} else {
    // 비활성화, 건너뜀
    skip($source);
}
```

---

## 📊 활성화의 영향

### Before (비활성화: is_active = 0)
```
자동 수집 실행
↓
ConfigLoader::getSources()
↓
WHERE is_active = 1
↓
결과: [] (빈 배열)
↓
수집 안 됨 ❌
```

### After (활성화: is_active = 1)
```
자동 수집 실행
↓
ConfigLoader::getSources()
↓
WHERE is_active = 1
↓
결과: [소스 정보] (배열에 포함)
↓
AI 검색 → 크롤링 → 분석 → 승인/거절
↓
수집 완료 ✅
```

---

## 🎯 실전 시나리오

### 시나리오 1: Phase 1 실행

**목표**: 주요 15개 소스만 활성화

```sql
-- Step 1: 모든 소스 비활성화
UPDATE policy_sources SET is_active = 0;

-- Step 2: 주요 소스만 활성화
UPDATE policy_sources 
SET is_active = 1 
WHERE id IN (1, 2, 3, 5, 6, 7, 12, 14, 16, 17, 19, 20, 22, 23, 24);

-- Step 3: 자동 수집 실행
php bin/run-ai-collection.php
```

**결과**: 15개 소스에서만 수집됨

---

### 시나리오 2: 특정 소스만 테스트

**목표**: K-Startup 1개만 테스트

```sql
-- Step 1: 모든 소스 비활성화
UPDATE policy_sources SET is_active = 0;

-- Step 2: K-Startup만 활성화
UPDATE policy_sources 
SET is_active = 1 
WHERE id = 2;

-- Step 3: 수집 간격 무시 (강제 수집)
UPDATE policy_sources 
SET last_collected_at = NULL 
WHERE id = 2;

-- Step 4: 자동 수집 실행
php bin/run-ai-collection.php
```

**결과**: K-Startup에서만 수집됨

---

### 시나리오 3: 전체 소스 활성화

**목표**: 31개 모든 소스 활성화

```sql
-- Step 1: 모든 소스 활성화
UPDATE policy_sources SET is_active = 1;

-- Step 2: 수집 간격 초기화 (선택)
UPDATE policy_sources SET last_collected_at = NULL;

-- Step 3: 자동 수집 실행
php bin/run-ai-collection.php
```

**주의**: 
- ⚠️ 서버 부하 증가
- ⚠️ API 비용 증가 ($10~20)
- ⚠️ 수집 시간 1~2시간
- ⚠️ 일부 소스 오류 가능 (로그인 필요 등)

---

## 📈 활성화 권장 전략

### 단계적 활성화 (권장)

#### Phase 1: 주요 15개 소스 (현재 완료 ✅)
- 중소벤처기업부
- K-Startup
- NIPA
- 과학기술정보통신부
- 산업통상자원부
- 고용노동부
- KIAT, TIPA
- 기업마당, 중소벤처24
- 서울산업진흥원, 경기도, 부산, 인천, 대구

**예상 결과**: 80~120건 수집

---

#### Phase 2: 추가 5~10개 소스
- 문화체육관광부
- 보건복지부
- 농림축산식품부
- 해양수산부
- 환경부
- 국토교통부
- 특허청
- 한국콘텐츠진흥원
- 한국관광공사
- 한국디자인진흥원

**예상 결과**: +50~80건

---

#### Phase 3: 나머지 소스
- 로그인 필요 소스 (수동 처리)
- 접근 제한 소스 (IP 화이트리스트)
- 데이터 품질 낮은 소스 (검증 후)

**예상 결과**: +20~50건

---

### 품질 중심 전략 (대안)

```sql
-- Step 1: 승인율 높은 소스만 활성화
UPDATE policy_sources 
SET is_active = 1 
WHERE success_count > 0 
  AND (success_count / (success_count + fail_count)) > 0.5;

-- Step 2: 수집
php bin/run-ai-collection.php
```

---

## 🔍 활성화 상태 확인

### 현재 활성 소스 목록
```sql
SELECT 
    id,
    name,
    is_active,
    collect_interval,
    last_collected_at,
    CASE 
        WHEN last_collected_at IS NULL THEN '미수집'
        WHEN TIMESTAMPDIFF(SECOND, last_collected_at, NOW()) < collect_interval THEN '대기중'
        ELSE '수집 가능'
    END as status
FROM policy_sources
WHERE is_active = 1
ORDER BY id;
```

### 수집 가능한 소스
```sql
SELECT 
    id,
    name,
    last_collected_at,
    collect_interval,
    TIMESTAMPDIFF(SECOND, last_collected_at, NOW()) as elapsed_seconds
FROM policy_sources
WHERE is_active = 1
  AND (
    last_collected_at IS NULL 
    OR TIMESTAMPDIFF(SECOND, last_collected_at, NOW()) >= collect_interval
  )
ORDER BY last_collected_at ASC;
```

---

## ⚠️ 주의사항

### 1. 활성화 전 체크리스트
- [ ] 소스 URL이 유효한가?
- [ ] 로그인이 필요한가?
- [ ] API 키가 필요한가?
- [ ] 접근 제한이 있는가?
- [ ] 데이터 품질은 어떤가?

### 2. 서버 부하 고려
- 동시 활성 소스: **15개 이하 권장**
- API 비용 한도: **하루 $10 이하**
- 수집 시간: **30~60분 이내**

### 3. 오류 처리
- 로그 확인: `storage/logs/ai-collection.log`
- 오류 소스 비활성화
- 수집 간격 조정

---

## 🎓 요약

### is_active의 역할
1. ✅ **자동 수집 대상 포함 여부**
2. ✅ **ConfigLoader::getSources() 결과에 포함 여부**
3. ✅ **bin/run-ai-collection.php 실행 시 처리 여부**

### 활성화 = 1 → 결과
- `getSources()` 배열에 **포함됨**
- 자동 수집 스크립트에서 **처리됨**
- AI 검색 → 크롤링 → 분석 → 승인/거절 **실행됨**

### 비활성화 = 0 → 결과
- `getSources()` 배열에서 **제외됨**
- 자동 수집 스크립트에서 **무시됨**
- **아무것도 실행되지 않음**

---

## 💬 자주 묻는 질문

### Q1: is_active를 1로 바꾸면 바로 수집되나요?
**A**: 아니요. `collect_interval`과 `last_collected_at`도 확인합니다.
- `last_collected_at = NULL`이면 즉시 수집
- 아니면 `collect_interval`만큼 대기 필요

**즉시 수집하려면**:
```sql
UPDATE policy_sources 
SET last_collected_at = NULL 
WHERE id = ?;
```

---

### Q2: 비활성화하면 기존 데이터는 삭제되나요?
**A**: 아니요. 기존 수집된 데이터는 그대로 유지됩니다.
- `policy_raw_data` 테이블 데이터 유지
- `policy_analysis_results` 테이블 데이터 유지
- 단지 **새로운 수집만 중단**됨

---

### Q3: 모든 소스를 활성화하면 안 되나요?
**A**: 가능하지만 권장하지 않습니다.
- ⚠️ 서버 부하 증가
- ⚠️ API 비용 증가 ($10~20/일)
- ⚠️ 수집 시간 1~2시간
- ⚠️ 일부 소스 오류 (로그인 필요 등)

**권장**: 단계적 활성화 (15개 → 25개 → 31개)

---

### Q4: 활성화 상태는 어디서 확인하나요?
**A**: 여러 방법이 있습니다.
- SQL: `SELECT * FROM policy_sources WHERE is_active = 1;`
- 관리자 페이지: `https://kaiba.kiam.kr/admin/policy-sources`
- 로그: `storage/logs/ai-collection.log` (활성 소스 수 기록됨)

---

**문서 작성**: 아리  
**최종 업데이트**: 2026-01-14 05:00 KST  
**관련 파일**: 
- `app/Services/ConfigLoader.php`
- `bin/run-ai-collection.php`
- `app/Services/MasterCollector.php`
