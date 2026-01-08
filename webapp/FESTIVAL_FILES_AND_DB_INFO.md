# 🎪 페스티벌 소스 및 데이터 저장 위치 보고서

**작성일**: 2024년 12월 14일  
**소스 URL**: https://udfulqrq.gensparkspace.com/

---

## 📂 1. 저장된 파일 위치

### 🌐 다운로드된 원본 파일 (임시)

**위치**: `/tmp/`

```
/tmp/festival_page.html       (43KB, 709 라인)
  └─ 전체 HTML 페이지 (헤더, 본문, 푸터 포함)

/tmp/festival_body.html       (40KB, 595 라인)
  └─ 본문 콘텐츠만 추출한 HTML
```

### 🎯 통합된 페이지 파일 (운영)

**위치**: `/var/www/open/aicodinghub/templates/pages/`

```
📁 /var/www/open/aicodinghub/
└── 📁 templates/
    └── 📁 pages/
        ├── 📄 festival.php              (43KB, 743 라인)
        │   └─ 사용자용 페스티벌 페이지
        │   └─ URL: https://open.kiam.kr/?page=festival
        │
        └── 📄 admin-festival.php        (관리자용)
            └─ 페스티벌 신청 관리 페이지
            └─ URL: https://open.kiam.kr/?page=admin&tab=festival
```

### 📝 파일 상세 정보

#### 1) festival.php (사용자용)
```php
위치: /var/www/open/aicodinghub/templates/pages/festival.php
크기: 43KB (44,032 bytes)
라인: 743줄
수정일: 2024-12-14 21:35

구성:
- 페이지 타이틀 설정
- 기존 헤더 통합 (header.php)
- 다크모드 CSS 스타일
- 페스티벌 메인 콘텐츠 (GenSpark 원본)
- 기존 푸터 통합 (footer.php)

포함 라이브러리:
- Tailwind CSS
- Font Awesome 6.4.0
- Google Fonts (Inter)
- AOS Animation
- Dark Theme CSS
```

#### 2) admin-festival.php (관리자용)
```php
위치: /var/www/open/aicodinghub/templates/pages/admin-festival.php
기능:
- 페스티벌 신청 목록 조회
- 신청 승인/거부
- 신청자 정보 관리
- 통계 대시보드
```

---

## 🗄️ 2. 연결된 데이터베이스 테이블

### 📊 데이터베이스 정보

```
데이터베이스명: korea_aihub
호스트: localhost
사용자: root
문자셋: utf8mb4
```

### 📋 페스티벌 관련 테이블 (2개)

#### ✅ 테이블 1: `festivals`

페스티벌 행사 정보를 저장하는 메인 테이블

```sql
테이블명: festivals
설명: 페스티벌 이벤트 기본 정보

┌──────────────────┬──────────────────────────────────────┬────────┬─────┐
│ 컬럼명           │ 타입                                  │ NULL   │ 키  │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ festival_id      │ int(11)                              │ NO     │ PRI │
│                  │ - 페스티벌 고유 ID (자동증가)        │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ title            │ varchar(200)                         │ NO     │     │
│                  │ - 페스티벌 제목                      │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ description      │ text                                 │ YES    │     │
│                  │ - 페스티벌 상세 설명                 │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ event_date       │ date                                 │ YES    │ MUL │
│                  │ - 행사 날짜                          │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ location         │ varchar(200)                         │ YES    │     │
│                  │ - 행사 장소                          │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ capacity         │ int(11)                              │ YES    │     │
│                  │ - 최대 참가 인원                     │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ registration_start│ date                                │ YES    │     │
│                  │ - 신청 시작일                        │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ registration_end │ date                                 │ YES    │     │
│                  │ - 신청 마감일                        │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ status           │ enum('upcoming','open',              │ YES    │ MUL │
│                  │      'closed','completed')           │        │     │
│                  │ - 페스티벌 상태                      │        │     │
│                  │   · upcoming: 예정                   │        │     │
│                  │   · open: 신청 가능                  │        │     │
│                  │   · closed: 신청 마감                │        │     │
│                  │   · completed: 종료                  │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ created_at       │ timestamp                            │ NO     │     │
│                  │ - 생성일시 (기본: 현재시각)          │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ updated_at       │ timestamp                            │ NO     │     │
│                  │ - 수정일시 (자동 업데이트)           │        │     │
└──────────────────┴──────────────────────────────────────┴────────┴─────┘

현재 데이터: 0건
```

#### ✅ 테이블 2: `festival_registrations`

페스티벌 신청자 정보를 저장하는 테이블

```sql
테이블명: festival_registrations
설명: 페스티벌 참가 신청 정보

┌──────────────────┬──────────────────────────────────────┬────────┬─────┐
│ 컬럼명           │ 타입                                  │ NULL   │ 키  │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ registration_id  │ int(11)                              │ NO     │ PRI │
│                  │ - 신청 고유 ID (자동증가)            │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ festival_id      │ int(11)                              │ NO     │ MUL │
│                  │ - 페스티벌 ID (외래키)               │        │     │
│                  │ - festivals.festival_id 참조         │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ member_id        │ int(11)                              │ NO     │ MUL │
│                  │ - 회원 ID (외래키)                   │        │     │
│                  │ - members.member_id 참조             │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ participant_type │ enum('individual','team',            │ YES    │     │
│                  │      'company')                      │        │     │
│                  │ - 참가자 유형                        │        │     │
│                  │   · individual: 개인                 │        │     │
│                  │   · team: 팀                         │        │     │
│                  │   · company: 기업                    │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ team_id          │ int(11)                              │ YES    │ MUL │
│                  │ - 팀 ID (선택사항)                   │        │     │
│                  │ - teams.team_id 참조                 │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ status           │ enum('pending','approved',           │ YES    │     │
│                  │      'rejected')                     │        │     │
│                  │ - 신청 상태 (기본: pending)          │        │     │
│                  │   · pending: 대기중                  │        │     │
│                  │   · approved: 승인됨                 │        │     │
│                  │   · rejected: 거부됨                 │        │     │
├──────────────────┼──────────────────────────────────────┼────────┼─────┤
│ registered_at    │ timestamp                            │ NO     │     │
│                  │ - 신청일시 (기본: 현재시각)          │        │     │
└──────────────────┴──────────────────────────────────────┴────────┴─────┘

현재 데이터: 0건
```

---

## 🔗 3. 테이블 관계도

```
┌─────────────────┐         ┌──────────────────────────┐
│   festivals     │◄───┐    │  festival_registrations  │
├─────────────────┤    │    ├──────────────────────────┤
│ festival_id (PK)│────┼────│ registration_id (PK)     │
│ title           │    └────│ festival_id (FK)         │
│ description     │         │ member_id (FK)           │
│ event_date      │         │ participant_type         │
│ location        │    ┌────│ team_id (FK)             │
│ capacity        │    │    │ status                   │
│ registration_*  │    │    │ registered_at            │
│ status          │    │    └──────────────────────────┘
│ created_at      │    │              ▲
│ updated_at      │    │              │
└─────────────────┘    │              │
                       │    ┌─────────┴──────┐
                       │    │                │
               ┌───────┴────┴───┐    ┌──────┴──────┐
               │    members     │    │    teams    │
               ├────────────────┤    ├─────────────┤
               │ member_id (PK) │    │ team_id (PK)│
               │ email          │    │ team_name   │
               │ name           │    │ ...         │
               │ member_type    │    └─────────────┘
               │ ...            │
               └────────────────┘
```

---

## 🎯 4. 데이터베이스 사용 현황

### 📊 현재 상태

| 테이블명 | 레코드 수 | 상태 |
|---------|----------|------|
| festivals | 0건 | 생성 완료, 데이터 없음 |
| festival_registrations | 0건 | 생성 완료, 데이터 없음 |

### 💡 사용 예시

#### 1) 페스티벌 생성
```sql
INSERT INTO festivals 
(title, description, event_date, location, capacity, 
 registration_start, registration_end, status) 
VALUES 
('AI 코딩 네트워킹 페스티벌', 
 '기업가, 개발자, 학습자가 함께 만드는 네트워킹 축제',
 '2024-12-28', 
 '서울 강남구 테헤란로 123',
 100,
 '2024-12-15',
 '2024-12-27',
 'open');
```

#### 2) 페스티벌 신청
```sql
INSERT INTO festival_registrations
(festival_id, member_id, participant_type, status)
VALUES
(1, 10, 'individual', 'pending');
```

#### 3) 신청 승인
```sql
UPDATE festival_registrations
SET status = 'approved'
WHERE registration_id = 1;
```

#### 4) 페스티벌별 신청자 조회
```sql
SELECT 
    fr.*,
    m.name as member_name,
    m.email,
    f.title as festival_title
FROM festival_registrations fr
JOIN members m ON fr.member_id = m.member_id
JOIN festivals f ON fr.festival_id = f.festival_id
WHERE fr.festival_id = 1
ORDER BY fr.registered_at DESC;
```

---

## 🔍 5. 페이지에서의 테이블 사용

### 📄 festival.php (사용자 페이지)
현재는 정적 콘텐츠만 표시 (테이블 미사용)

**향후 개발 시 사용 예정**:
- `festivals` 테이블에서 진행중인 페스티벌 목록 조회
- 신청 폼에서 `festival_registrations` 테이블에 데이터 저장

### 📄 admin-festival.php (관리자 페이지)
**현재 사용 중**:

```php
// 1. 신청 목록 조회
SELECT fr.*, f.title as festival_title
FROM festival_registrations fr
LEFT JOIN festivals f ON fr.festival_id = f.festival_id
ORDER BY fr.registered_at DESC

// 2. 통계 조회
SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
    SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
    SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected
FROM festival_registrations
```

---

## 🚀 6. 다음 개발 단계

### A. 페스티벌 데이터 입력
```sql
-- 샘플 페스티벌 생성
INSERT INTO festivals VALUES
(1, '제1회 AI 코딩 페스티벌', 
 '매주 열리는 AI 코딩 네트워킹 축제', 
 '2024-12-28', '서울 강남구', 100, 
 '2024-12-15', '2024-12-27', 'open',
 NOW(), NOW());
```

### B. 신청 폼 개발
- festival.php에 신청 폼 추가
- API 엔드포인트 개발
- festival_registrations 테이블에 저장

### C. 알림 시스템
- 신청 완료 이메일
- 승인/거부 알림
- 행사 리마인더

---

## 📝 요약

### 📂 파일 위치
```
운영 파일:
- /var/www/open/aicodinghub/templates/pages/festival.php
- /var/www/open/aicodinghub/templates/pages/admin-festival.php

임시 파일:
- /tmp/festival_page.html (원본 전체)
- /tmp/festival_body.html (본문만)
```

### 🗄️ 데이터베이스
```
DB명: korea_aihub

테이블:
1. festivals (페스티벌 정보)
   - festival_id, title, description, event_date, location,
     capacity, registration_start, registration_end, status,
     created_at, updated_at

2. festival_registrations (신청 정보)
   - registration_id, festival_id, member_id, 
     participant_type, team_id, status, registered_at
```

### 🌐 접근 URL
```
사용자: https://open.kiam.kr/?page=festival
관리자: https://open.kiam.kr/?page=admin&tab=festival
```

---

**작성자**: Claude AI Assistant  
**날짜**: 2024년 12월 14일  
**버전**: v1.0
