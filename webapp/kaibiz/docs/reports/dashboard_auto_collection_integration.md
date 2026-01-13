# 관리자 대시보드에 자동 정책사업 수집 시스템 현황 추가

## 📋 작업 개요

**작업 일시**: 2026년 1월 3일 21:20 KST  
**작업자**: 아리 (AI Developer)  
**최종 커밋**: 735215fb  
**배포 URL**: https://kaibiz.kiam.kr/admin

---

## 🎯 작업 목적

관리자가 대시보드에서 **자동 정책사업 수집 시스템**의 전체 현황을 한눈에 파악할 수 있도록 통계 및 최근 데이터를 통합 표시

---

## ✅ 구현 내용

### 1. AdminController.php - dashboard() 메서드 확장

**추가된 통계 데이터**:

#### 📊 자동 정책사업 수집 시스템 통계 (`collectionStats`)
```php
// 정책 소스 통계
'total_sources' => 전체 정책 소스 수
'active_sources' => 활성 정책 소스 수

// 수집 데이터 통계
'total_collected' => 전체 수집 데이터 수
'pending_analysis' => AI 분석 대기 건수
'analyzed' => 분석 완료 건수
'duplicate' => 중복 데이터 건수

// 오늘 수집 로그 통계
'today_collections' => 오늘 수집 횟수
'today_success' => 오늘 성공 횟수
'today_items_new' => 오늘 신규 수집 아이템 수

// AI 분석 결과 통계
'total_analyzed' => 전체 AI 분석 결과 수
'relevant_policies' => 관련 정책으로 판단된 건수

// 핀매칭 통계
'active_pinmatching' => 활성 핀매칭 신청 수
'total_pinmatching_results' => 전체 핀매칭 결과 수
```

#### 📜 최근 수집 로그 (`recentCollections`)
```sql
SELECT pcl.*, ps.name as source_name
FROM policy_collection_logs pcl
LEFT JOIN policy_sources ps ON pcl.source_id = ps.id
ORDER BY pcl.collected_at DESC
LIMIT 5
```

#### 📄 최근 수집 데이터 (`recentPolicyData`)
```sql
SELECT prd.*, ps.name as source_name
FROM policy_raw_data prd
LEFT JOIN policy_sources ps ON prd.source_id = ps.id
ORDER BY prd.collected_at DESC
LIMIT 10
```

---

### 2. dashboard.php - UI 구현

#### 🎨 자동 수집 시스템 통계 카드 (4개)

| 카드 | 색상 | 표시 정보 | 링크 |
|------|------|-----------|------|
| **정책 소스** | 파란색 (border-info) | 활성/전체 소스 수 | `/admin/policy-sources` |
| **수집 데이터** | 초록색 (border-success) | 전체 건수, 대기 중 건수 | `/admin/policy-collection` |
| **AI 분석 완료** | 노란색 (border-warning) | 분석 완료 건수, 관련 정책 건수 | `/admin/policy-analysis` |
| **핀매칭 신청** | 빨간색 (border-danger) | 전체 신청 건수, 활성 신청 건수 | `/admin/pinmatching` |

#### 📊 최근 수집 로그 테이블

**표시 정보** (최근 5건):
- 소스명
- 상태 (성공/실패 뱃지)
- 발견 건수
- 신규 건수 (초록색)
- 중복 건수 (노란색)
- 수집 시간 (월-일 시:분)

**특징**:
- 전체 보기 버튼 → `/admin/collection-logs`
- 상태 색상: 성공(초록색), 실패(빨간색)

#### 📄 최근 수집된 정책 데이터 테이블

**표시 정보** (최근 10건):
- 제목 (최대 400px, 말줄임 처리)
- 소스명
- 상태 뱃지 (대기/분석중/분석완료/승인/거절/중복)
- 수집 시간
- 상세 보기 버튼

**상태별 뱃지 색상**:
```php
'pending' => 회색 (bg-secondary) "대기"
'analyzing' => 파란색 (bg-info) "분석중"
'analyzed' => 초록색 (bg-success) "분석완료"
'approved' => 파란색 (bg-primary) "승인"
'rejected' => 빨간색 (bg-danger) "거절"
'duplicate' => 노란색 (bg-warning) "중복"
```

---

## 📊 대시보드 화면 구성

```
┌─────────────────────────────────────────────────────────┐
│  관리자 대시보드                                         │
├─────────────────────────────────────────────────────────┤
│  [전체 회원] [정책사업] [비즈니스] [AI 사용 건수]       │
├─────────────────────────────────────────────────────────┤
│  [회원 가입 추이 차트]  │  [AI 기능별 사용 현황 차트] │
├─────────────────────────────────────────────────────────┤
│  [최근 가입 회원]        │  [AI 사용 현황]              │
├─────────────────────────────────────────────────────────┤
│  🆕 자동 정책사업 수집 시스템                            │
│  [정책 소스]  [수집 데이터]  [AI 분석]  [핀매칭]        │
├─────────────────────────────────────────────────────────┤
│  🆕 최근 수집 로그 (5건)                                 │
│  소스 | 상태 | 발견 | 신규 | 중복 | 시간               │
├─────────────────────────────────────────────────────────┤
│  🆕 최근 수집된 정책 데이터 (10건)                       │
│  제목 | 소스 | 상태 | 시간 | 작업                      │
├─────────────────────────────────────────────────────────┤
│  [빠른 작업] 버튼들...                                   │
└─────────────────────────────────────────────────────────┘
```

---

## 🔗 관련 링크

| 링크 | URL | 설명 |
|------|-----|------|
| **관리자 대시보드** | https://kaibiz.kiam.kr/admin | 메인 대시보드 |
| **정책 소스 관리** | https://kaibiz.kiam.kr/admin/policy-sources | 정책 소스 관리 |
| **수집 데이터 관리** | https://kaibiz.kiam.kr/admin/policy-collection | 수집된 데이터 관리 |
| **AI 분석 결과** | https://kaibiz.kiam.kr/admin/policy-analysis | AI 분석 결과 관리 |
| **핀매칭 관리** | https://kaibiz.kiam.kr/admin/pinmatching | 핀매칭 신청 관리 |
| **수집 로그** | https://kaibiz.kiam.kr/admin/collection-logs | 수집 로그 전체 보기 |
| **GitHub PR** | https://github.com/onlyonemain/openserver/pull/1 | Pull Request |

---

## 📈 현재 데이터 현황

**데이터베이스 상태** (2026-01-03 21:20 기준):

| 항목 | 건수 | 비고 |
|------|------|------|
| **정책 소스** | 4개 | 전체 활성 |
| **수집 데이터** | 42건 | AI 분석 대기 |
| **수집 로그** | 4건 | 모두 성공 |
| **AI 분석 결과** | 0건 | 대기 중 |
| **정책사업** | 3건 | 활성 상태 |
| **핀매칭 신청** | 1건 | 활성 상태 |

---

## 🚀 다음 단계

1. **AI 분석 실행**
   ```bash
   cd /var/www/webapp/kaibiz
   php bin/run-ai-analysis.php
   ```

2. **핀매칭 자동 실행**
   ```bash
   cd /var/www/webapp/kaibiz
   php bin/run-pinmatching.php
   ```

3. **크론 작업 등록** (매일 오전 9시 자동 수집)
   ```bash
   0 9 * * * cd /var/www/webapp/kaibiz && php bin/auto-collection-cron.php
   ```

4. **대시보드 확인**
   - https://kaibiz.kiam.kr/admin 접속
   - 자동 수집 시스템 현황 확인
   - 최근 수집 로그 및 데이터 확인

---

## 📝 변경 파일 목록

1. **app/Controllers/AdminController.php**
   - `dashboard()` 메서드에 수집 시스템 통계 추가
   - 최근 수집 로그 조회 추가
   - 최근 수집 데이터 조회 추가

2. **app/Views/Pages/Admin/dashboard.php**
   - 자동 수집 시스템 통계 카드 4개 추가
   - 최근 수집 로그 테이블 추가
   - 최근 수집된 정책 데이터 테이블 추가

3. **app/Services/PolicyCollector.php**
   - 기존 코드 정리 및 최적화

4. **app/Views/Layouts/admin.php**
   - 좌측 메뉴에 자동 수집 시스템 항목 추가

---

## ✅ 완료 보고

- ✅ AdminController 통계 데이터 추가
- ✅ 대시보드 UI 구현
- ✅ 통계 카드 4개 추가
- ✅ 최근 수집 로그 테이블 추가
- ✅ 최근 수집 데이터 테이블 추가
- ✅ Git 커밋 및 푸시 완료
- ✅ GitHub PR 업데이트

**최종 커밋**: 735215fb  
**작성자**: 아리 (AI Developer)  
**작성일**: 2026년 1월 3일 21:20 KST
