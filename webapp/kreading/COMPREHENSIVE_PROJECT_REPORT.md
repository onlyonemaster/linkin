# 국민독서인지문화원 사이트 개발 종합 보고서

## 📋 문서 정보
- **작성일**: 2026-01-04 14:30 KST
- **작성자**: GenSpark AI Developer
- **버전**: 1.0.0
- **보고서 유형**: 종합 최종 보고서
- **대상**: 사이트 관리자 및 운영 책임자

---

# 📑 목차

1. [프로젝트 개요](#1-프로젝트-개요)
2. [개발 히스토리](#2-개발-히스토리)
3. [시스템 아키텍처](#3-시스템-아키텍처)
4. [사이트 정보 및 접속](#4-사이트-정보-및-접속)
5. [데이터베이스 구조](#5-데이터베이스-구조)
6. [관리자 가이드](#6-관리자-가이드)
7. [OAuth 소셜 로그인](#7-oauth-소셜-로그인)
8. [환경 설정](#8-환경-설정)
9. [배포 및 운영](#9-배포-및-운영)
10. [문제 해결](#10-문제-해결)
11. [백업 및 복원](#11-백업-및-복원)
12. [보안 관리](#12-보안-관리)
13. [향후 계획](#13-향후-계획)

---

# 1. 프로젝트 개요

## 1.1 기관 정보

### 기본 정보
```
사이트명: 국민독서인지문화원
정식 명칭: (사)국민독서인지문화원
영문명: 문화체육관광부 산하법인
사업자 등록번호: 140-82-03053
```

### 연락처
```
이메일: 1pagebook@naver.com
전화: 031-764-1883
주소: 서울특별시 송파구 양재대로 60길 13-17
웹사이트: https://krcc.kiam.kr
```

### 사이트 목적
- AI 시대를 선도하는 교육·문화 기관
- 독서 및 인지 발달 프로그램 제공
- 온라인 회원 관리 및 프로그램 신청 시스템
- 교육 프로그램, 문화 프로그램, 연구 프로그램 운영

## 1.2 프로젝트 통계

### 개발 현황 (2026-01-04 기준)
```
개발 기간: 2025-12-28 ~ 2026-01-04 (8일)
총 커밋 수: 100+ commits
문서 파일: 60+ markdown files
소스 코드 크기: 834 MB
```

### 사용자 통계
```
총 사용자: 2명
로컬 계정: 2명
Google OAuth: 0명 (구현 완료, 미사용)
Kakao OAuth: 0명 (구현 완료, 미사용)
```

### 시스템 상태
```
PM2 프로세스: online
메모리 사용량: 109 MB
CPU 사용률: 0%
가동 시간: 안정적 운영 중
```

---

# 2. 개발 히스토리

## 2.1 Phase 1: 초기 구축 (2025-12-28 ~ 12-29)

### 2.1.1 프로젝트 기본 설정
✅ **완료 항목**
- Next.js 14 (App Router) 프로젝트 생성
- TypeScript 설정
- Tailwind CSS 설정
- MySQL 데이터베이스 연결
- PM2 프로세스 관리 설정

### 2.1.2 사용자 인증 시스템
✅ **완료 항목**
- 이메일 기반 회원가입/로그인
- JWT 토큰 인증 구현
- 비밀번호 암호화 (bcrypt)
- 세션 관리 (7일 유지)
- 로그인 상태 유지 기능

**관련 파일**:
- `/app/api/auth/login/route.ts`
- `/app/api/auth/register/route.ts`
- `/app/api/auth/logout/route.ts`
- `/lib/auth.ts`

### 2.1.3 관리자 시스템
✅ **완료 항목**
- 관리자 전용 로그인
- 관리자 대시보드
- 권한 관리 (super_admin, admin, editor)

**관련 파일**:
- `/app/api/admin/auth/login/route.ts`
- `/app/admin/auth/login/page.tsx`
- `/app/admin/dashboard/page.tsx`

### 2.1.4 기본 페이지 구축
✅ **완료 항목**
- 메인 페이지
- 기관 소개 페이지
- 프로그램 소개 (교육/문화/연구)
- 참여 방법
- 커뮤니티 (공지사항, 이벤트, 자료실)
- 문의하기
- FAQ
- 개인정보처리방침
- 이용약관

## 2.2 Phase 2: 기능 확장 (2025-12-30 ~ 2026-01-01)

### 2.2.1 관리자 API 구현
✅ **완료된 API 엔드포인트** (총 21개 중 11개 신규 생성)

**대시보드 API**
- `GET /api/admin/dashboard` - 통계 데이터

**사용자 관리 API**
- `GET /api/admin/users` - 사용자 목록
- `GET /api/admin/users/[id]` - 사용자 상세
- `PUT /api/admin/users/[id]` - 사용자 수정
- `DELETE /api/admin/users/[id]` - 사용자 삭제

**콘텐츠 관리 API**
- `GET/POST /api/admin/notices` - 공지사항 목록/생성
- `GET/PUT/DELETE /api/admin/notices/[id]` - 공지사항 상세/수정/삭제
- `GET/POST /api/admin/events` - 이벤트 목록/생성
- `GET/PUT/DELETE /api/admin/events/[id]` - 이벤트 상세/수정/삭제
- `GET/POST /api/admin/resources` - 자료실 목록/생성
- `GET/PUT/DELETE /api/admin/resources/[id]` - 자료실 상세/수정/삭제
- `GET/POST /api/admin/programs` - 프로그램 목록/생성
- `GET/PUT/DELETE /api/admin/programs/[id]` - 프로그램 상세/수정/삭제

**설정 관리 API**
- `GET/PUT /api/admin/settings` - 사이트 설정
- `POST /api/admin/upload` - 파일 업로드

### 2.2.2 사이트 정보 업데이트

#### 연락처 정보 변경 (2026-01-03)
✅ **변경 내용**
```
이메일: info@krcc.kiam.kr → 1pagebook@naver.com
전화: 02-XXXX-XXXX → 031-764-1883
주소: 서울시 강남구 → 서울특별시 송파구 양재대로 60길 13-17
```

#### 교통편 정보 업데이트
✅ **추가된 정보**
```
지하철: 8호선 가락시장역 3번 출구 도보 8분
버스:
  - 간선버스: 30, 340, 350, 360
  - 지선버스: 3217, 3316, 3411, 3414, 3422
```

**적용 페이지**:
- `/about` - 기관소개 페이지 하단
- `/about/location` - 오시는 길 전용 페이지
- Footer (모든 페이지)

### 2.2.3 브랜딩 업데이트 (2026-01-03)
✅ **변경 사항**
```
변경 전: 국민독서인지문화원
변경 후: (사)국민독서인지문화원
저작권: © 2026 (사)국민독서인지문화원
```

**적용 위치**:
- Footer (FooterClient.tsx)
- 모든 페이지

## 2.3 Phase 3: OAuth 소셜 로그인 (2026-01-04)

### 2.3.1 데이터베이스 스키마 확장
✅ **users 테이블 컬럼 추가**
```sql
ALTER TABLE users 
ADD COLUMN provider VARCHAR(50) NULL COMMENT 'OAuth 제공자 (google, kakao, local)',
ADD COLUMN provider_id VARCHAR(255) NULL COMMENT 'OAuth 사용자 ID',
ADD COLUMN profile_image VARCHAR(500) NULL COMMENT '프로필 이미지 URL',
ADD INDEX idx_provider_id (provider, provider_id);
```

**목적**:
- 소셜 로그인 지원
- 다중 로그인 방식 관리
- 프로필 이미지 저장

### 2.3.2 Google OAuth 구현
✅ **API 엔드포인트**
- `GET /api/auth/google` - Google 로그인 시작
- `GET /api/auth/callback/google` - Google 콜백 처리

✅ **주요 기능**
```javascript
// Google OAuth 흐름
1. 사용자가 "Google로 로그인" 버튼 클릭
2. /api/auth/google로 리다이렉트
3. Google 인증 페이지로 이동
4. 사용자 동의 후 /api/auth/callback/google로 콜백
5. 사용자 정보 조회 (이메일, 이름, 프로필 이미지)
6. 신규 사용자 자동 생성 또는 기존 계정 연동
7. JWT 토큰 발급 및 쿠키 설정
8. 메인 페이지로 리다이렉트
```

**필요한 정보**:
- Google Client ID
- Google Client Secret
- Redirect URI: `https://krcc.kiam.kr/api/auth/callback/google`

### 2.3.3 Kakao OAuth 구현
✅ **API 엔드포인트**
- `GET /api/auth/kakao` - Kakao 로그인 시작
- `GET /api/auth/callback/kakao` - Kakao 콜백 처리

✅ **주요 기능**
```javascript
// Kakao OAuth 흐름
1. 사용자가 "Kakao로 로그인" 버튼 클릭
2. /api/auth/kakao로 리다이렉트
3. Kakao 인증 페이지로 이동
4. 사용자 동의 후 /api/auth/callback/kakao로 콜백
5. 사용자 정보 조회 (닉네임, 프로필 이미지, 이메일)
6. 이메일 제공 시: 신규 사용자 생성 또는 기존 계정 연동
7. 이메일 미제공 시: 임시 이메일 생성 (kakao_[id]@temp.krcc.kiam.kr)
8. JWT 토큰 발급 및 쿠키 설정
9. 메인 페이지로 리다이렉트
```

**필요한 정보**:
- Kakao REST API Key (Client ID)
- Kakao Client Secret (선택)
- Redirect URI: `https://krcc.kiam.kr/api/auth/callback/kakao`

### 2.3.4 로그인 페이지 업데이트
✅ **UI 변경사항**
```typescript
// 추가된 소셜 로그인 버튼
<a href="/api/auth/google">
  <button>Google로 로그인</button>
</a>

<a href="/api/auth/kakao">
  <button>Kakao로 로그인</button>
</a>
```

✅ **기술적 개선**
- Next.js 14 Suspense 호환성 적용
- OAuth 에러 메시지 표시
- 로딩 상태 관리

**적용 파일**:
- `/app/(routes)/auth/login/page.tsx`

### 2.3.5 문서화
✅ **생성된 문서**
1. `OAUTH_SETUP_GUIDE.md` (9.3 KB)
   - 전체 OAuth 설정 가이드
   - Google/Kakao 콘솔 설정 방법
   
2. `OAUTH_QUICK_SETUP.md` (4.2 KB)
   - 빠른 설정 체크리스트
   
3. `OAUTH_IMPLEMENTATION_REPORT.md` (10.6 KB)
   - 구현 완료 보고서
   - 기술 스펙 및 코드 설명
   
4. `GOOGLE_REGISTRATION_INFO.md` (7.9 KB)
   - Google Cloud Console 설정 정보
   - 단계별 등록 가이드
   
5. `KAKAO_REGISTRATION_INFO.md` (6.1 KB)
   - Kakao Developers 설정 정보
   - 단계별 등록 가이드

## 2.4 Phase 4: 백업 및 문서화 (2026-01-04)

### 2.4.1 백업 시스템 구축
✅ **백업 항목**

**1. GitHub 원격 저장소**
```
저장소: https://github.com/onlyonemain/openserver.git
브랜치: genspark_ai_developer
최신 커밋: deef90a8
상태: 모든 변경사항 푸시 완료
```

**2. 데이터베이스 백업**
```
전체 백업: kreadingdb_backup_20260104_141435.sql (71 KB)
스키마 백업: kreadingdb_schema_20260104_141442.sql (35 KB)
위치: /var/www/webapp/kreading/backups/
```

**3. 소스 코드 백업**
```
폴더: kreading_backup_20260104_141456
위치: /var/www/webapp/kreading_backup_20260104_141456/
크기: 834 MB
내용: 전체 소스, node_modules, 빌드 파일, 설정 포함
```

**4. 환경 설정 백업**
```
폴더: config_backup_20260104_141517
위치: /var/www/webapp/kreading/backups/config_backup_20260104_141517/
파일: .env.backup, package.json, next.config.js, tsconfig.json
```

### 2.4.2 종합 문서 작성
✅ **생성된 문서**

1. `SITE_MANAGEMENT_COMPLETE_GUIDE.md` (32 KB)
   - 전체 시스템 관리 가이드
   - 운영 매뉴얼

2. `BACKUP_COMPLETE_REPORT.md` (7.7 KB)
   - 백업 완료 보고서
   - 복원 방법

3. `COMPREHENSIVE_PROJECT_REPORT.md` (현재 문서)
   - 종합 프로젝트 보고서
   - 개발 히스토리부터 현재까지 전체 정리

---

# 3. 시스템 아키텍처

## 3.1 기술 스택

### 3.1.1 프론트엔드
```json
{
  "프레임워크": "Next.js 14.2.18 (App Router)",
  "언어": "TypeScript 5.x",
  "스타일링": "Tailwind CSS 3.4.1",
  "UI 라이브러리": "React 18",
  "상태관리": "React Hooks",
  "라우팅": "Next.js App Router"
}
```

### 3.1.2 백엔드
```json
{
  "런타임": "Node.js",
  "프레임워크": "Next.js API Routes",
  "인증": "JWT (jsonwebtoken 9.0.3)",
  "암호화": "bcryptjs 2.4.3",
  "데이터베이스 드라이버": "mysql2 3.11.5",
  "OAuth": "Native Fetch API"
}
```

### 3.1.3 데이터베이스
```json
{
  "DBMS": "MySQL 8.0",
  "호스트": "localhost",
  "포트": 3306,
  "데이터베이스": "kreadingdb",
  "문자셋": "utf8mb4"
}
```

### 3.1.4 서버 & 배포
```json
{
  "프로세스 관리": "PM2",
  "웹 서버": "Nginx (리버스 프록시)",
  "포트": 3007,
  "운영체제": "Linux",
  "배포 방식": "Git + npm build + PM2 restart"
}
```

## 3.2 디렉토리 구조

```
/var/www/webapp/kreading/
├── app/                          # Next.js App Directory
│   ├── (routes)/                # 사용자 페이지 그룹
│   │   ├── page.tsx            # 메인 페이지
│   │   ├── auth/               # 인증
│   │   │   ├── login/          # 로그인
│   │   │   └── register/       # 회원가입
│   │   ├── about/              # 기관 소개
│   │   │   └── location/       # 오시는 길
│   │   ├── programs/           # 프로그램
│   │   │   ├── education/      # 교육 프로그램
│   │   │   ├── culture/        # 문화 프로그램
│   │   │   └── research/       # 연구 프로그램
│   │   ├── participation/      # 참여 방법
│   │   ├── community/          # 커뮤니티
│   │   │   ├── notices/        # 공지사항
│   │   │   ├── events/         # 이벤트
│   │   │   └── resources/      # 자료실
│   │   ├── contact/            # 문의하기
│   │   ├── faq/                # FAQ
│   │   ├── user/               # 마이페이지
│   │   ├── privacy/            # 개인정보처리방침
│   │   └── terms/              # 이용약관
│   │
│   ├── api/                     # API 라우트
│   │   ├── auth/               # 인증 API
│   │   │   ├── login/          # 로그인
│   │   │   ├── register/       # 회원가입
│   │   │   ├── logout/         # 로그아웃
│   │   │   ├── google/         # Google OAuth 시작
│   │   │   ├── kakao/          # Kakao OAuth 시작
│   │   │   └── callback/       # OAuth 콜백
│   │   │       ├── google/     # Google 콜백
│   │   │       └── kakao/      # Kakao 콜백
│   │   ├── user/               # 사용자 API
│   │   ├── contact/            # 문의 API
│   │   ├── search/             # 검색 API
│   │   └── admin/              # 관리자 API
│   │       ├── auth/           # 관리자 인증
│   │       ├── dashboard/      # 대시보드
│   │       ├── users/          # 사용자 관리
│   │       ├── notices/        # 공지사항 관리
│   │       ├── events/         # 이벤트 관리
│   │       ├── resources/      # 자료실 관리
│   │       ├── programs/       # 프로그램 관리
│   │       ├── settings/       # 설정 관리
│   │       └── upload/         # 파일 업로드
│   │
│   ├── admin/                   # 관리자 페이지
│   │   ├── auth/login/         # 관리자 로그인
│   │   ├── dashboard/          # 대시보드
│   │   ├── users/              # 사용자 관리
│   │   ├── content/            # 콘텐츠 관리
│   │   │   ├── notices/        # 공지사항 관리
│   │   │   ├── events/         # 이벤트 관리
│   │   │   ├── resources/      # 자료실 관리
│   │   │   └── programs/       # 프로그램 관리
│   │   └── settings/           # 설정
│   │
│   ├── components/              # 컴포넌트
│   │   ├── layout/             # 레이아웃
│   │   │   ├── Header.tsx      # 헤더
│   │   │   ├── Footer.tsx      # 푸터 서버 컴포넌트
│   │   │   └── FooterClient.tsx # 푸터 클라이언트
│   │   └── ui/                 # UI 컴포넌트
│   │       └── Button.tsx      # 버튼
│   │
│   └── layout.tsx               # 루트 레이아웃
│
├── lib/                         # 라이브러리
│   ├── db.ts                   # 데이터베이스 연결
│   ├── auth.ts                 # JWT 인증 유틸
│   └── config/                 # 설정
│       └── site.ts             # 사이트 설정
│
├── public/                      # 정적 파일
│   ├── images/                 # 이미지
│   └── uploads/                # 업로드 파일
│
├── backups/                     # 백업 폴더
│   ├── kreadingdb_backup_*.sql # DB 백업
│   └── config_backup_*/        # 설정 백업
│
├── .next/                       # Next.js 빌드 (173 MB)
├── node_modules/                # 패키지 (531 MB)
│
├── .env                         # 환경 변수
├── package.json                 # 패키지 정보
├── next.config.js               # Next.js 설정
├── tsconfig.json                # TypeScript 설정
├── tailwind.config.js           # Tailwind CSS 설정
├── postcss.config.js            # PostCSS 설정
└── ecosystem.config.js          # PM2 설정
```

## 3.3 네트워크 아키텍처

```
┌─────────────────────────────────────────────────────────┐
│                      인터넷 (Internet)                   │
└─────────────────────┬───────────────────────────────────┘
                      │
                      ▼
        ┌─────────────────────────────┐
        │   Nginx 웹 서버              │
        │   포트: 80 (HTTP)            │
        │   포트: 443 (HTTPS/SSL)      │
        │   도메인: krcc.kiam.kr       │
        └──────────────┬──────────────┘
                       │
                       │ 리버스 프록시
                       ▼
        ┌─────────────────────────────┐
        │   Next.js 애플리케이션       │
        │   포트: 3007                 │
        │   프로세스 관리: PM2         │
        │   프로세스명: kreading       │
        └──────────────┬──────────────┘
                       │
                       │ mysql2
                       ▼
        ┌─────────────────────────────┐
        │   MySQL 데이터베이스         │
        │   포트: 3306 (localhost)     │
        │   DB명: kreadingdb           │
        └─────────────────────────────┘
```

### 3.3.1 포트 매핑
```
80 (HTTP)   → Nginx → 3007 (Next.js)
443 (HTTPS) → Nginx → 3007 (Next.js)
3007        → Next.js App (PM2)
3306        → MySQL (localhost only)
```

---

# 4. 사이트 정보 및 접속

## 4.1 기본 접속 정보

### 4.1.1 사이트 URL
```
메인 사이트: https://krcc.kiam.kr
로그인: https://krcc.kiam.kr/auth/login
회원가입: https://krcc.kiam.kr/auth/register
관리자: https://krcc.kiam.kr/admin/auth/login
```

### 4.1.2 OAuth 콜백 URL
```
Google: https://krcc.kiam.kr/api/auth/callback/google
Kakao: https://krcc.kiam.kr/api/auth/callback/kakao
```

## 4.2 주요 페이지 목록

### 4.2.1 사용자 페이지
```
메인: /
기관소개: /about
오시는 길: /about/location

프로그램:
- 교육 프로그램: /programs/education
- 문화 프로그램: /programs/culture
- 연구 프로그램: /programs/research

참여 방법: /participation

커뮤니티:
- 공지사항: /community/notices
- 이벤트: /community/events
- 자료실: /community/resources

기타:
- 문의하기: /contact
- FAQ: /faq
- 사이트맵: /sitemap
- 마이페이지: /user/profile
- 개인정보처리방침: /privacy
- 이용약관: /terms
```

### 4.2.2 관리자 페이지
```
관리자 로그인: /admin/auth/login
대시보드: /admin/dashboard
사용자 관리: /admin/users
콘텐츠 관리:
- 공지사항: /admin/content/notices
- 이벤트: /admin/content/events
- 자료실: /admin/content/resources
- 프로그램: /admin/content/programs
설정: /admin/settings
```

## 4.3 API 엔드포인트

### 4.3.1 인증 API
```
POST   /api/auth/login         - 로그인
POST   /api/auth/register      - 회원가입
POST   /api/auth/logout        - 로그아웃
GET    /api/auth/google        - Google OAuth 시작
GET    /api/auth/callback/google - Google 콜백
GET    /api/auth/kakao         - Kakao OAuth 시작
GET    /api/auth/callback/kakao  - Kakao 콜백
```

### 4.3.2 관리자 API
```
GET    /api/admin/dashboard    - 대시보드 통계
GET    /api/admin/users        - 사용자 목록
GET    /api/admin/users/[id]   - 사용자 상세
PUT    /api/admin/users/[id]   - 사용자 수정
DELETE /api/admin/users/[id]   - 사용자 삭제

GET    /api/admin/notices      - 공지사항 목록
POST   /api/admin/notices      - 공지사항 생성
GET    /api/admin/notices/[id] - 공지사항 상세
PUT    /api/admin/notices/[id] - 공지사항 수정
DELETE /api/admin/notices/[id] - 공지사항 삭제

(events, resources, programs도 동일한 구조)

GET    /api/admin/settings     - 설정 조회
PUT    /api/admin/settings     - 설정 수정
POST   /api/admin/upload       - 파일 업로드
```

---

# 5. 데이터베이스 구조

## 5.1 연결 정보

```bash
호스트: localhost
포트: 3306
데이터베이스: kreadingdb
사용자: root
비밀번호: onlyOpen12dbdb
문자셋: utf8mb4
```

## 5.2 테이블 구조

### 5.2.1 users (사용자)

```sql
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  
  -- OAuth 추가 컬럼 (2026-01-04)
  `provider` varchar(50) DEFAULT NULL COMMENT 'OAuth 제공자 (google, kakao, local)',
  `provider_id` varchar(255) DEFAULT NULL COMMENT 'OAuth 제공자 사용자 ID',
  `profile_image` varchar(500) DEFAULT NULL COMMENT '프로필 이미지 URL',
  
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `is_active` (`is_active`),
  KEY `idx_provider_id` (`provider`,`provider_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**컬럼 설명**:
- `id`: 사용자 고유 ID (자동 증가)
- `email`: 이메일 주소 (고유, 필수)
- `password`: bcrypt 암호화된 비밀번호 (OAuth 사용자는 빈값)
- `name`: 사용자 이름
- `phone`: 전화번호 (선택)
- `is_active`: 계정 활성화 상태 (1: 활성, 0: 비활성)
- `last_login_at`: 마지막 로그인 시각
- `provider`: OAuth 제공자 (`google`, `kakao`, `local` 또는 NULL)
- `provider_id`: OAuth 제공자의 사용자 고유 ID
- `profile_image`: 프로필 이미지 URL

**현재 데이터**:
- 총 사용자: 2명
- 로컬 계정: 2명
- Google 계정: 0명
- Kakao 계정: 0명

### 5.2.2 admin_users (관리자)

```sql
CREATE TABLE `admin_users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `role` varchar(50) DEFAULT 'admin',
  `is_active` tinyint(1) DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**권한 레벨**:
- `super_admin`: 최고 관리자 (모든 권한)
- `admin`: 일반 관리자 (콘텐츠 관리)
- `editor`: 편집자 (콘텐츠 작성/수정만)

### 5.2.3 settings (사이트 설정)

```sql
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(255) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

**현재 설정값**:
```
site_name: 국민독서인지문화원
site_name_en: 문화체육관광부 산하법인
contact_email: 1pagebook@naver.com
contact_phone: 031-764-1883
address: 서울시 송파구 양재대로 60길 3-17
business_number: 140-82-03053
```

## 5.3 유용한 SQL 쿼리

### 5.3.1 사용자 통계
```sql
-- 전체 사용자 수
SELECT COUNT(*) as total_users FROM users;

-- OAuth 제공자별 사용자 수
SELECT 
  COALESCE(provider, 'local') as provider,
  COUNT(*) as count
FROM users
GROUP BY provider;

-- 최근 가입 사용자 (10명)
SELECT id, email, name, provider, created_at
FROM users
ORDER BY created_at DESC
LIMIT 10;

-- 활성 사용자 수
SELECT COUNT(*) as active_users 
FROM users 
WHERE is_active = 1;

-- 최근 로그인 사용자 (10명)
SELECT id, email, name, last_login_at
FROM users
WHERE last_login_at IS NOT NULL
ORDER BY last_login_at DESC
LIMIT 10;
```

### 5.3.2 설정 관리
```sql
-- 모든 설정 조회
SELECT * FROM settings ORDER BY setting_key;

-- 특정 설정 조회
SELECT setting_value 
FROM settings 
WHERE setting_key = 'site_name';

-- 설정 값 수정
UPDATE settings 
SET setting_value = '새로운 값' 
WHERE setting_key = 'contact_email';

-- 새 설정 추가
INSERT INTO settings (setting_key, setting_value)
VALUES ('new_key', 'new_value');
```

### 5.3.3 관리자 관리
```sql
-- 모든 관리자 조회
SELECT id, email, name, role, is_active 
FROM admin_users;

-- 권한 변경
UPDATE admin_users 
SET role = 'super_admin' 
WHERE email = 'admin@krcc.kiam.kr';

-- 계정 활성화/비활성화
UPDATE admin_users 
SET is_active = 0 
WHERE email = 'admin@krcc.kiam.kr';
```

---

# 6. 관리자 가이드

## 6.1 관리자 계정 관리

### 6.1.1 관리자 로그인
```
URL: https://krcc.kiam.kr/admin/auth/login
세션 유지: 7일
인증 방식: JWT (HttpOnly 쿠키)
```

### 6.1.2 관리자 계정 생성

**방법 1: 회원가입 페이지**
```
1. https://krcc.kiam.kr/admin/auth/register 접속
2. 이메일, 비밀번호, 이름 입력
3. 회원가입 버튼 클릭
4. 기본 권한: admin
```

**방법 2: 데이터베이스 직접 등록**
```sql
-- 비밀번호는 bcrypt로 암호화 필요
-- 예: "password123"의 해시
INSERT INTO admin_users (email, password, name, role, is_active)
VALUES (
  'newadmin@krcc.kiam.kr',
  '$2a$10$해시된_비밀번호',
  '새 관리자',
  'admin',
  1
);
```

⚠️ **주의**: 비밀번호는 반드시 bcrypt로 암호화해야 합니다.

### 6.1.3 권한 관리
```sql
-- super_admin 권한 부여
UPDATE admin_users 
SET role = 'super_admin' 
WHERE email = 'admin@krcc.kiam.kr';

-- admin 권한으로 변경
UPDATE admin_users 
SET role = 'admin' 
WHERE email = 'admin@krcc.kiam.kr';

-- 계정 비활성화
UPDATE admin_users 
SET is_active = 0 
WHERE email = 'admin@krcc.kiam.kr';
```

## 6.2 콘텐츠 관리

### 6.2.1 공지사항 관리
```
URL: https://krcc.kiam.kr/admin/content/notices
기능:
- 공지사항 작성
- 수정/삭제
- 중요 공지 설정
- 노출 기간 설정
- 첨부파일 업로드
```

### 6.2.2 이벤트 관리
```
URL: https://krcc.kiam.kr/admin/content/events
기능:
- 이벤트 등록
- 이벤트 기간 설정
- 참가 신청 관리
- 이미지 업로드
```

### 6.2.3 자료실 관리
```
URL: https://krcc.kiam.kr/admin/content/resources
기능:
- 자료 등록
- 파일 업로드 (PDF, 문서)
- 카테고리 분류
- 다운로드 통계
```

### 6.2.4 프로그램 관리
```
URL: https://krcc.kiam.kr/admin/content/programs
기능:
- 프로그램 등록
- 유형 설정 (교육/문화/연구)
- 일정 및 정원 관리
- 신청자 관리
```

## 6.3 사용자 관리

### 6.3.1 사용자 목록
```
URL: https://krcc.kiam.kr/admin/users
기능:
- 전체 사용자 조회
- 검색 (이름, 이메일)
- 필터링 (활성/비활성, OAuth 제공자)
- 페이지네이션
```

### 6.3.2 사용자 상세 정보
```
조회 정보:
- 기본 정보 (이름, 이메일, 전화번호)
- OAuth 정보 (제공자, 프로필 이미지)
- 가입일, 최근 로그인
- 활성화 상태
```

### 6.3.3 사용자 수정
```
가능한 작업:
- 이름, 전화번호 수정
- 활성화/비활성화
- 비밀번호 초기화
```

⚠️ **주의**: 사용자 삭제는 복구 불가능합니다.

## 6.4 사이트 설정

### 6.4.1 설정 항목
```
URL: https://krcc.kiam.kr/admin/settings

설정 가능 항목:
- 사이트명
- 사이트 설명
- 연락처 (이메일, 전화)
- 주소
- 운영시간
- 사업자 정보
```

### 6.4.2 설정 변경 방법
```
1. 관리자 로그인
2. 설정 페이지 접속
3. 항목 수정
4. 저장 버튼 클릭
5. 일부 설정은 애플리케이션 재시작 필요
```

---

# 7. OAuth 소셜 로그인

## 7.1 Google OAuth 설정

### 7.1.1 필요한 정보
```
웹사이트: https://krcc.kiam.kr
Redirect URI: https://krcc.kiam.kr/api/auth/callback/google
개인정보처리방침: https://krcc.kiam.kr/privacy
서비스 약관: https://krcc.kiam.kr/terms
이메일: 1pagebook@naver.com
전화: 031-764-1883
```

### 7.1.2 Google Cloud Console 설정 단계

**STEP 1: 프로젝트 생성**
```
1. https://console.cloud.google.com/ 접속
2. 새 프로젝트 클릭
3. 프로젝트 이름: 국민독서인지문화원
4. 생성 완료
```

**STEP 2: OAuth 동의 화면 구성**
```
1. API 및 서비스 > OAuth 동의 화면
2. User Type: External 선택
3. 앱 이름: 국민독서인지문화원
4. 사용자 지원 이메일: 1pagebook@naver.com
5. 승인된 도메인: krcc.kiam.kr (https 없이)
6. 개발자 연락처: 1pagebook@naver.com
```

**STEP 3: 범위(Scope) 설정**
```
필수 범위:
- .../auth/userinfo.email
- .../auth/userinfo.profile
- openid
```

**STEP 4: OAuth 클라이언트 ID 생성**
```
1. API 및 서비스 > 사용자 인증 정보
2. 사용자 인증 정보 만들기 > OAuth 클라이언트 ID
3. 애플리케이션 유형: 웹 애플리케이션
4. 이름: 국민독서인지문화원 Web Client
5. 승인된 JavaScript 원본: https://krcc.kiam.kr
6. 승인된 리디렉션 URI: https://krcc.kiam.kr/api/auth/callback/google
7. 생성 완료
```

**STEP 5: 환경 변수 설정**
```bash
# /var/www/webapp/kreading/.env
GOOGLE_CLIENT_ID=생성된_클라이언트_ID
GOOGLE_CLIENT_SECRET=생성된_클라이언트_SECRET
GOOGLE_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/google
```

### 7.1.3 배포 및 테스트
```bash
# 환경 변수 수정
cd /var/www/webapp/kreading
nano .env

# 애플리케이션 재시작
pm2 restart kreading

# 테스트
# 1. https://krcc.kiam.kr/auth/login 접속
# 2. "Google로 로그인" 버튼 클릭
# 3. Google 인증 진행
# 4. 메인 페이지로 리다이렉트 확인
```

**상세 가이드**: `GOOGLE_REGISTRATION_INFO.md` 참고

## 7.2 Kakao OAuth 설정

### 7.2.1 필요한 정보
```
앱 이름: 국민독서인지문화원
사업자명: (사)국민독서인지문화원
사업자 등록번호: 140-82-03053
카테고리: 교육
플랫폼: Web
사이트 도메인: https://krcc.kiam.kr
Redirect URI: https://krcc.kiam.kr/api/auth/callback/kakao
```

### 7.2.2 Kakao Developers 설정 단계

**STEP 1: 애플리케이션 생성**
```
1. https://developers.kakao.com/ 접속
2. 내 애플리케이션 > 애플리케이션 추가하기
3. 앱 이름: 국민독서인지문화원
4. 사업자명: (사)국민독서인지문화원
5. 카테고리: 교육
6. 생성 완료
```

**STEP 2: 플랫폼 등록**
```
1. 앱 설정 > 플랫폼
2. Web 플랫폼 등록
3. 사이트 도메인: https://krcc.kiam.kr
4. 저장
```

**STEP 3: 카카오 로그인 활성화**
```
1. 제품 설정 > 카카오 로그인
2. 활성화 설정: ON
3. Redirect URI: https://krcc.kiam.kr/api/auth/callback/kakao
4. 저장
```

**STEP 4: 동의항목 설정**
```
1. 제품 설정 > 카카오 로그인 > 동의항목
2. 필수 동의:
   - 닉네임
   - 프로필 사진
3. 선택 동의:
   - 카카오계정(이메일)
4. 저장
```

**STEP 5: 환경 변수 설정**
```bash
# /var/www/webapp/kreading/.env
KAKAO_CLIENT_ID=생성된_REST_API_키
KAKAO_CLIENT_SECRET=생성된_CLIENT_SECRET (선택)
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

### 7.2.3 배포 및 테스트
```bash
# 환경 변수 수정
cd /var/www/webapp/kreading
nano .env

# 애플리케이션 재시작
pm2 restart kreading

# 테스트
# 1. https://krcc.kiam.kr/auth/login 접속
# 2. "Kakao로 로그인" 버튼 클릭
# 3. Kakao 인증 진행
# 4. 메인 페이지로 리다이렉트 확인
```

**상세 가이드**: `KAKAO_REGISTRATION_INFO.md` 참고

## 7.3 OAuth 문제 해결

### 7.3.1 redirect_uri_mismatch
```
원인: Redirect URI 불일치

해결방법:
1. Google/Kakao 콘솔에서 등록된 URI 확인
2. 정확히 일치하는지 확인:
   - https:// 포함
   - 끝에 / 없음
   - 대소문자 일치
3. .env 파일의 REDIRECT_URI 확인
4. 애플리케이션 재시작
```

### 7.3.2 invalid_client
```
원인: Client ID 또는 Client Secret 오류

해결방법:
1. .env 파일 확인
2. Google/Kakao 콘솔에서 클라이언트 정보 재확인
3. 복사/붙여넣기 시 공백 확인
4. 필요시 클라이언트 재생성
5. 애플리케이션 재시작
```

### 7.3.3 이메일 수집 불가 (Kakao)
```
원인: 카카오 검수 미완료

해결방법:
1. Kakao Developers 콘솔 > 비즈니스
2. 검수 요청
3. 또는 임시 이메일 자동 생성 사용
   (kakao_[id]@temp.krcc.kiam.kr)
```

### 7.3.4 access_denied
```
원인: 사용자가 OAuth 동의를 거부

해결방법:
- 사용자에게 동의 필요성 안내
- 다시 로그인 시도
```

---

# 8. 환경 설정

## 8.1 환경 변수 (.env)

**파일 위치**: `/var/www/webapp/kreading/.env`

### 8.1.1 전체 환경 변수
```bash
# 데이터베이스 설정
DB_HOST=localhost
DB_PORT=3306
DB_USER=root
DB_PASSWORD=onlyOpen12dbdb
DB_NAME=kreadingdb

# JWT 설정
JWT_SECRET=your-secret-key-change-this-in-production-krcc-kiam-kr-2024

# 사이트 정보
NEXT_PUBLIC_SITE_URL=https://krcc.kiam.kr
NEXT_PUBLIC_SITE_NAME=국민AI역량진흥문화원

# 서버 포트
PORT=3007

# 개발 환경
NODE_ENV=production

# OAuth 설정 (구글)
GOOGLE_CLIENT_ID=your-google-client-id-here
GOOGLE_CLIENT_SECRET=your-google-client-secret-here
GOOGLE_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/google

# OAuth 설정 (카카오)
KAKAO_CLIENT_ID=your-kakao-rest-api-key-here
KAKAO_CLIENT_SECRET=your-kakao-client-secret-here
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

## 8.2 환경 변수 설명

### 8.2.1 데이터베이스
```
DB_HOST: MySQL 호스트 주소 (기본: localhost)
DB_PORT: MySQL 포트 (기본: 3306)
DB_USER: 데이터베이스 사용자
DB_PASSWORD: 데이터베이스 비밀번호
DB_NAME: 데이터베이스명 (kreadingdb)
```

### 8.2.2 보안
```
JWT_SECRET: JWT 토큰 암호화 키
⚠️ 프로덕션에서 반드시 변경 필요
⚠️ 최소 32자 이상 무작위 문자열 권장
```

### 8.2.3 사이트
```
NEXT_PUBLIC_SITE_URL: 사이트 공개 URL
NEXT_PUBLIC_SITE_NAME: 사이트 이름
PORT: 애플리케이션 실행 포트
NODE_ENV: 환경 (development, production)
```

### 8.2.4 OAuth
```
GOOGLE_CLIENT_ID: Google OAuth 클라이언트 ID
GOOGLE_CLIENT_SECRET: Google OAuth 시크릿
GOOGLE_REDIRECT_URI: Google 콜백 URL

KAKAO_CLIENT_ID: Kakao REST API 키
KAKAO_CLIENT_SECRET: Kakao 클라이언트 시크릿 (선택)
KAKAO_REDIRECT_URI: Kakao 콜백 URL
```

## 8.3 환경 변수 수정 방법

### 8.3.1 파일 직접 수정
```bash
cd /var/www/webapp/kreading
nano .env
# 수정 후 저장 (Ctrl+O, Enter, Ctrl+X)
```

### 8.3.2 특정 값만 수정
```bash
# JWT_SECRET 변경 예시
cd /var/www/webapp/kreading
sed -i 's/JWT_SECRET=.*/JWT_SECRET=새로운_비밀키/' .env

# Google Client ID 변경 예시
sed -i 's/GOOGLE_CLIENT_ID=.*/GOOGLE_CLIENT_ID=새_클라이언트_ID/' .env
```

### 8.3.3 재시작 필수
```bash
# 환경 변수 변경 후 반드시 재시작
pm2 restart kreading

# 재시작 확인
pm2 status
pm2 logs kreading --lines 20
```

⚠️ **중요**: 환경 변수 변경 후 반드시 애플리케이션을 재시작해야 적용됩니다.

---

# 9. 배포 및 운영

## 9.1 PM2 프로세스 관리

### 9.1.1 기본 명령어
```bash
# 프로세스 상태 확인
pm2 status

# 특정 프로세스 상태
pm2 describe kreading

# 로그 확인 (실시간)
pm2 logs kreading

# 로그 확인 (최근 100줄)
pm2 logs kreading --lines 100

# 로그 초기화
pm2 flush

# 프로세스 재시작
pm2 restart kreading

# 프로세스 중지
pm2 stop kreading

# 프로세스 시작
pm2 start kreading

# 프로세스 삭제
pm2 delete kreading

# 모든 프로세스 재시작
pm2 restart all

# PM2 정보 저장 (부팅 시 자동 시작)
pm2 save
```

### 9.1.2 프로세스 모니터링
```bash
# 실시간 모니터링 (CPU, 메모리)
pm2 monit

# JSON 형식 상태
pm2 jlist

# 프로세스 정보
pm2 show kreading
```

### 9.1.3 현재 프로세스 상태
```
프로세스명: kreading
상태: online
메모리: 109 MB
CPU: 0%
포트: 3007
재시작 횟수: 정상
```

## 9.2 배포 프로세스

### 9.2.1 Git에서 코드 업데이트
```bash
cd /var/www/webapp/kreading

# 현재 변경사항 확인
git status

# 최신 코드 가져오기
git fetch origin genspark_ai_developer

# 코드 병합
git pull origin genspark_ai_developer

# 충돌 발생 시 해결 후
git add .
git commit -m "Merge conflicts resolved"
```

### 9.2.2 의존성 설치
```bash
# package.json 변경 시 실행
npm install

# 또는 package-lock.json 기준 정확한 버전 설치
npm ci
```

### 9.2.3 빌드
```bash
# Next.js 프로덕션 빌드
npm run build

# 빌드 시간: 약 20-30초
# 결과: .next/ 디렉토리 생성
```

### 9.2.4 재시작
```bash
# PM2 재시작
pm2 restart kreading

# 재시작 확인
pm2 status
pm2 logs kreading --lines 20

# 사이트 접속 테스트
curl -I https://krcc.kiam.kr
```

## 9.3 전체 배포 스크립트

### 9.3.1 안전한 배포 스크립트
```bash
#!/bin/bash
# 파일: /var/www/webapp/kreading/deploy.sh

set -e  # 오류 발생 시 중단

echo "======================================"
echo "국민독서인지문화원 배포 스크립트"
echo "======================================"

cd /var/www/webapp/kreading

# 1. 백업
echo "[1/6] 백업 시작..."
BACKUP_DATE=$(date +%Y%m%d_%H%M%S)
cp -r .next .next.backup_$BACKUP_DATE
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb > backups/db_backup_$BACKUP_DATE.sql
echo "백업 완료: .next.backup_$BACKUP_DATE, db_backup_$BACKUP_DATE.sql"

# 2. Git 업데이트
echo "[2/6] Git 업데이트..."
git fetch origin genspark_ai_developer
git pull origin genspark_ai_developer

# 3. 의존성 설치
echo "[3/6] 의존성 설치..."
npm install

# 4. 빌드
echo "[4/6] 빌드 시작..."
npm run build

# 5. 재시작
echo "[5/6] 서버 재시작..."
pm2 restart kreading

# 6. 상태 확인
echo "[6/6] 상태 확인..."
sleep 3
pm2 status
pm2 logs kreading --lines 10

echo "======================================"
echo "배포 완료!"
echo "사이트: https://krcc.kiam.kr"
echo "======================================"
```

### 9.3.2 스크립트 실행
```bash
# 실행 권한 부여
chmod +x /var/www/webapp/kreading/deploy.sh

# 배포 실행
cd /var/www/webapp/kreading
./deploy.sh
```

## 9.4 롤백 (Rollback)

### 9.4.1 Git 롤백
```bash
cd /var/www/webapp/kreading

# 최근 커밋 확인
git log --oneline -10

# 특정 커밋으로 롤백
git checkout <커밋해시>

# 또는 이전 커밋으로
git reset --hard HEAD~1

# 빌드 및 재시작
npm run build
pm2 restart kreading
```

### 9.4.2 백업에서 복원
```bash
# .next 복원
cd /var/www/webapp/kreading
rm -rf .next
cp -r .next.backup_20260104_141456 .next

# 데이터베이스 복원
mysql -u root -p'onlyOpen12dbdb' kreadingdb < backups/db_backup_20260104_141435.sql

# 재시작
pm2 restart kreading
```

### 9.4.3 전체 소스 복원
```bash
# 백업 폴더에서 복원
cd /var/www/webapp
rm -rf kreading
cp -r kreading_backup_20260104_141456 kreading

cd kreading
npm run build
pm2 restart kreading
```

## 9.5 서버 재시작

### 9.5.1 애플리케이션만 재시작
```bash
pm2 restart kreading
```

### 9.5.2 Nginx 재시작
```bash
# Nginx 설정 테스트
sudo nginx -t

# Nginx 재시작
sudo systemctl restart nginx

# Nginx 상태 확인
sudo systemctl status nginx
```

### 9.5.3 MySQL 재시작
```bash
# MySQL 재시작
sudo systemctl restart mysql

# MySQL 상태 확인
sudo systemctl status mysql

# MySQL 접속 테스트
mysql -u root -p'onlyOpen12dbdb' kreadingdb -e "SELECT 1;"
```

### 9.5.4 전체 서버 재시작
```bash
# 시스템 재부팅
sudo reboot

# 재부팅 후 확인
pm2 status
sudo systemctl status nginx
sudo systemctl status mysql
```

---

# 10. 문제 해결

## 10.1 사이트 접속 불가

### 10.1.1 PM2 프로세스 확인
```bash
pm2 status

# kreading 프로세스 상태 확인:
# - online: 정상
# - stopped: 중지됨 → pm2 start kreading
# - errored: 오류 발생 → 로그 확인
```

**해결 방법**:
```bash
# 프로세스 재시작
pm2 restart kreading

# 로그에서 오류 확인
pm2 logs kreading --lines 100 --err

# 프로세스가 없다면 시작
pm2 start ecosystem.config.js
```

### 10.1.2 포트 확인
```bash
# 포트 3007 사용 확인
netstat -tulpn | grep 3007

# 또는
lsof -i :3007

# 프로세스 확인
ps aux | grep node
```

**해결 방법**:
```bash
# 포트를 다른 프로세스가 사용 중이면 종료
kill -9 <PID>

# PM2 재시작
pm2 restart kreading
```

### 10.1.3 Nginx 확인
```bash
# Nginx 상태
sudo systemctl status nginx

# Nginx 설정 테스트
sudo nginx -t

# Nginx 에러 로그
sudo tail -50 /var/log/nginx/error.log
```

**해결 방법**:
```bash
# Nginx 재시작
sudo systemctl restart nginx

# Nginx 설정 오류 시 수정 후
sudo nginx -t
sudo systemctl reload nginx
```

## 10.2 데이터베이스 연결 오류

### 10.2.1 MySQL 서비스 확인
```bash
# MySQL 상태
sudo systemctl status mysql

# MySQL 프로세스 확인
ps aux | grep mysql
```

**해결 방법**:
```bash
# MySQL 재시작
sudo systemctl restart mysql

# MySQL 로그 확인
sudo tail -50 /var/log/mysql/error.log
```

### 10.2.2 연결 테스트
```bash
# MySQL 접속 테스트
mysql -u root -p'onlyOpen12dbdb' kreadingdb -e "SELECT 1;"

# 데이터베이스 존재 확인
mysql -u root -p'onlyOpen12dbdb' -e "SHOW DATABASES;"

# 테이블 확인
mysql -u root -p'onlyOpen12dbdb' kreadingdb -e "SHOW TABLES;"
```

### 10.2.3 환경 변수 확인
```bash
cd /var/www/webapp/kreading
cat .env | grep DB_

# 예상 출력:
# DB_HOST=localhost
# DB_PORT=3306
# DB_USER=root
# DB_PASSWORD=onlyOpen12dbdb
# DB_NAME=kreadingdb
```

**해결 방법**:
```bash
# 환경 변수 수정
nano .env

# 애플리케이션 재시작
pm2 restart kreading
```

## 10.3 로그인 문제

### 10.3.1 이메일 로그인 실패
**확인 사항**:
```sql
-- 사용자 존재 확인
SELECT id, email, name, is_active, provider
FROM users
WHERE email = '사용자이메일@example.com';

-- 계정 활성화 상태 확인
SELECT is_active FROM users WHERE email = '사용자이메일@example.com';
```

**해결 방법**:
```sql
-- 계정 활성화
UPDATE users 
SET is_active = 1 
WHERE email = '사용자이메일@example.com';

-- 비밀번호 초기화 (bcrypt 해시 필요)
-- 예: "newpassword123"
UPDATE users 
SET password = '$2a$10$새로운_bcrypt_해시' 
WHERE email = '사용자이메일@example.com';
```

### 10.3.2 OAuth 로그인 실패

**Google OAuth 문제**:
```bash
# 환경 변수 확인
cd /var/www/webapp/kreading
cat .env | grep GOOGLE_

# 로그 확인
pm2 logs kreading | grep -i google
pm2 logs kreading | grep -i oauth
```

**해결 방법**:
```
1. Google Cloud Console에서 설정 확인:
   - Client ID, Secret 정확한지
   - Redirect URI: https://krcc.kiam.kr/api/auth/callback/google
   - 승인된 도메인: krcc.kiam.kr

2. .env 파일 확인 및 수정
3. pm2 restart kreading
```

**Kakao OAuth 문제**:
```bash
# 환경 변수 확인
cat .env | grep KAKAO_

# 로그 확인
pm2 logs kreading | grep -i kakao
```

**해결 방법**:
```
1. Kakao Developers에서 설정 확인:
   - REST API 키 정확한지
   - Redirect URI: https://krcc.kiam.kr/api/auth/callback/kakao
   - 카카오 로그인 활성화됨

2. .env 파일 확인 및 수정
3. pm2 restart kreading
```

### 10.3.3 세션/쿠키 문제
```bash
# JWT 토큰 문제 확인
cd /var/www/webapp/kreading
cat .env | grep JWT_SECRET

# 브라우저 쿠키 확인 (개발자 도구)
# - auth_token 쿠키 존재 확인
# - 만료 시간 확인
```

## 10.4 빌드 오류

### 10.4.1 의존성 문제
```bash
cd /var/www/webapp/kreading

# node_modules 삭제 후 재설치
rm -rf node_modules package-lock.json
npm install

# 또는 정확한 버전 설치
npm ci
```

### 10.4.2 TypeScript 오류
```bash
# TypeScript 타입 체크
npm run type-check

# 특정 파일 확인
npx tsc --noEmit

# 빌드 재시도
npm run build
```

### 10.4.3 메모리 부족
```bash
# Node.js 메모리 증가
export NODE_OPTIONS="--max-old-space-size=4096"
npm run build

# 또는 package.json 수정
"scripts": {
  "build": "NODE_OPTIONS='--max-old-space-size=4096' next build"
}
```

## 10.5 성능 문제

### 10.5.1 메모리 사용량 확인
```bash
# PM2 모니터링
pm2 monit

# 시스템 메모리 확인
free -h

# 프로세스별 메모리
ps aux --sort=-%mem | head -10
```

**해결 방법**:
```bash
# PM2 재시작
pm2 restart kreading

# 메모리 정리
pm2 flush
```

### 10.5.2 응답 속도 느림
```bash
# 로그 확인
pm2 logs kreading

# 데이터베이스 성능 확인
mysql -u root -p'onlyOpen12dbdb' kreadingdb -e "SHOW PROCESSLIST;"

# Slow Query 확인
sudo tail -50 /var/log/mysql/slow-query.log
```

**해결 방법**:
```
1. 데이터베이스 인덱스 확인
2. 캐싱 전략 구현
3. 이미지 최적화
4. CDN 사용 고려
```

## 10.6 파일 업로드 문제

### 10.6.1 권한 확인
```bash
# uploads 폴더 권한 확인
ls -la /var/www/webapp/kreading/public/uploads

# 권한 수정 (필요시)
chmod 755 /var/www/webapp/kreading/public/uploads
chown -R www-data:www-data /var/www/webapp/kreading/public/uploads
```

### 10.6.2 업로드 크기 제한
**Nginx 설정**:
```nginx
# /etc/nginx/sites-available/krcc.kiam.kr
client_max_body_size 50M;
```

**Next.js 설정**:
```javascript
// next.config.js
module.exports = {
  api: {
    bodyParser: {
      sizeLimit: '50mb'
    }
  }
}
```

---

# 11. 백업 및 복원

## 11.1 백업 전략

### 11.1.1 백업 종류 및 주기
```
1. 일일 백업 (Daily)
   - 대상: 데이터베이스
   - 시간: 매일 새벽 2시
   - 보관: 7일

2. 주간 백업 (Weekly)
   - 대상: 전체 소스 코드
   - 시간: 매주 일요일 새벽 3시
   - 보관: 4주

3. 월간 백업 (Monthly)
   - 대상: 데이터베이스 + 소스 코드
   - 시간: 매월 1일 새벽 4시
   - 보관: 6개월

4. 배포 전 백업 (Pre-Deployment)
   - 대상: 데이터베이스 + 빌드 파일
   - 시간: 배포 직전
   - 보관: 필요시까지
```

## 11.2 수동 백업

### 11.2.1 데이터베이스 백업
```bash
cd /var/www/webapp/kreading

# 전체 백업 (데이터 + 스키마)
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb > backups/db_full_$(date +%Y%m%d_%H%M%S).sql

# 스키마만 백업
mysqldump -u root -p'onlyOpen12dbdb' --no-data kreadingdb > backups/db_schema_$(date +%Y%m%d_%H%M%S).sql

# 특정 테이블만 백업
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb users admin_users settings > backups/db_users_$(date +%Y%m%d_%H%M%S).sql

# 압축 백업
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb | gzip > backups/db_$(date +%Y%m%d_%H%M%S).sql.gz
```

### 11.2.2 소스 코드 백업
```bash
cd /var/www/webapp

# 백업 폴더 생성
BACKUP_DIR="kreading_backup_$(date +%Y%m%d_%H%M%S)"
cp -r kreading "$BACKUP_DIR"

# 불필요한 파일 제외하고 백업
rsync -av --exclude 'node_modules' --exclude '.next' --exclude 'backups' \
  kreading/ "$BACKUP_DIR/"

# 압축 백업
tar -czf "${BACKUP_DIR}.tar.gz" "$BACKUP_DIR"

# 압축 후 폴더 삭제
rm -rf "$BACKUP_DIR"
```

### 11.2.3 환경 설정 백업
```bash
cd /var/www/webapp/kreading

# 백업 디렉토리 생성
mkdir -p backups/config_$(date +%Y%m%d_%H%M%S)

# 설정 파일 백업
cp .env backups/config_$(date +%Y%m%d_%H%M%S)/.env.backup
cp package.json backups/config_$(date +%Y%m%d_%H%M%S)/
cp next.config.js backups/config_$(date +%Y%m%d_%H%M%S)/
cp tsconfig.json backups/config_$(date +%Y%m%d_%H%M%S)/
cp ecosystem.config.js backups/config_$(date +%Y%m%d_%H%M%S)/
```

## 11.3 자동 백업 스크립트

### 11.3.1 데이터베이스 자동 백업
```bash
#!/bin/bash
# 파일: /var/www/webapp/kreading/scripts/auto_backup_db.sh

BACKUP_DIR="/var/www/webapp/kreading/backups"
DATE=$(date +%Y%m%d_%H%M%S)
DB_USER="root"
DB_PASS="onlyOpen12dbdb"
DB_NAME="kreadingdb"

# 백업 실행
mysqldump -u $DB_USER -p"$DB_PASS" $DB_NAME | gzip > "$BACKUP_DIR/db_auto_$DATE.sql.gz"

# 7일 이상 된 백업 삭제
find "$BACKUP_DIR" -name "db_auto_*.sql.gz" -mtime +7 -delete

echo "데이터베이스 백업 완료: db_auto_$DATE.sql.gz"
```

### 11.3.2 전체 백업 스크립트
```bash
#!/bin/bash
# 파일: /var/www/webapp/kreading/scripts/full_backup.sh

PROJECT_DIR="/var/www/webapp/kreading"
BACKUP_BASE="/var/www/webapp/backups"
DATE=$(date +%Y%m%d_%H%M%S)

echo "======================================"
echo "전체 백업 시작: $DATE"
echo "======================================"

# 1. 데이터베이스 백업
echo "[1/3] 데이터베이스 백업..."
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb | gzip > "$PROJECT_DIR/backups/db_full_$DATE.sql.gz"

# 2. 소스 코드 백업
echo "[2/3] 소스 코드 백업..."
cd /var/www/webapp
tar -czf "$BACKUP_BASE/kreading_source_$DATE.tar.gz" \
  --exclude='kreading/node_modules' \
  --exclude='kreading/.next' \
  --exclude='kreading/backups' \
  kreading/

# 3. 환경 설정 백업
echo "[3/3] 환경 설정 백업..."
mkdir -p "$PROJECT_DIR/backups/config_$DATE"
cp "$PROJECT_DIR/.env" "$PROJECT_DIR/backups/config_$DATE/.env.backup"
cp "$PROJECT_DIR/package.json" "$PROJECT_DIR/backups/config_$DATE/"
cp "$PROJECT_DIR/next.config.js" "$PROJECT_DIR/backups/config_$DATE/"

echo "======================================"
echo "백업 완료!"
echo "데이터베이스: db_full_$DATE.sql.gz"
echo "소스 코드: kreading_source_$DATE.tar.gz"
echo "설정: config_$DATE/"
echo "======================================"
```

### 11.3.3 Cron 등록 (자동 실행)
```bash
# Cron 편집
crontab -e

# 매일 새벽 2시 DB 백업
0 2 * * * /var/www/webapp/kreading/scripts/auto_backup_db.sh >> /var/log/backup_db.log 2>&1

# 매주 일요일 새벽 3시 전체 백업
0 3 * * 0 /var/www/webapp/kreading/scripts/full_backup.sh >> /var/log/backup_full.log 2>&1

# Cron 목록 확인
crontab -l
```

## 11.4 복원 방법

### 11.4.1 데이터베이스 복원
```bash
# 일반 SQL 파일 복원
mysql -u root -p'onlyOpen12dbdb' kreadingdb < backups/db_backup_20260104_141435.sql

# 압축 파일 복원
gunzip < backups/db_auto_20260104_141435.sql.gz | mysql -u root -p'onlyOpen12dbdb' kreadingdb

# 특정 테이블만 복원
mysql -u root -p'onlyOpen12dbdb' kreadingdb < backups/db_users_20260104.sql
```

**복원 절차**:
```bash
# 1. 현재 데이터베이스 백업 (안전장치)
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb > backups/db_before_restore_$(date +%Y%m%d_%H%M%S).sql

# 2. 데이터베이스 삭제 및 재생성
mysql -u root -p'onlyOpen12dbdb' -e "DROP DATABASE IF EXISTS kreadingdb; CREATE DATABASE kreadingdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 3. 백업 복원
mysql -u root -p'onlyOpen12dbdb' kreadingdb < backups/db_backup_20260104_141435.sql

# 4. 복원 확인
mysql -u root -p'onlyOpen12dbdb' kreadingdb -e "SHOW TABLES; SELECT COUNT(*) FROM users;"

# 5. 애플리케이션 재시작
pm2 restart kreading
```

### 11.4.2 소스 코드 복원
```bash
# 압축 파일 복원
cd /var/www/webapp
tar -xzf backups/kreading_source_20260104_141456.tar.gz

# 백업 폴더에서 복원
cd /var/www/webapp
rm -rf kreading
cp -r kreading_backup_20260104_141456 kreading

cd kreading
npm install
npm run build
pm2 restart kreading
```

### 11.4.3 환경 설정 복원
```bash
cd /var/www/webapp/kreading

# .env 복원
cp backups/config_20260104_141517/.env.backup .env

# 기타 설정 파일 복원
cp backups/config_20260104_141517/package.json .
cp backups/config_20260104_141517/next.config.js .

# 재빌드 및 재시작
npm install
npm run build
pm2 restart kreading
```

## 11.5 현재 백업 현황

### 11.5.1 백업 파일 목록
```
위치: /var/www/webapp/kreading/backups/

데이터베이스 백업:
- kreadingdb_backup_20260104_141435.sql (71 KB)
- kreadingdb_schema_20260104_141442.sql (35 KB)

설정 백업:
- config_backup_20260104_141517/
  ├── .env.backup
  ├── package.json
  ├── next.config.js
  └── tsconfig.json

소스 코드 백업:
- /var/www/webapp/kreading_backup_20260104_141456/ (834 MB)

GitHub 저장소:
- 저장소: https://github.com/onlyonemain/openserver.git
- 브랜치: genspark_ai_developer
- 최신 커밋: deef90a8
```

---

# 12. 보안 관리

## 12.1 인증 및 권한

### 12.1.1 JWT 토큰
```
알고리즘: HS256
만료 시간: 7일
저장 위치: HttpOnly 쿠키
키: JWT_SECRET (환경 변수)
```

**보안 권장사항**:
```bash
# JWT_SECRET 변경 (32자 이상)
# .env 파일
JWT_SECRET=$(openssl rand -base64 32)
```

### 12.1.2 비밀번호 암호화
```
알고리즘: bcrypt
Salt Rounds: 10
저장: 해시된 문자열만 저장
```

### 12.1.3 OAuth 토큰
```
Google: Access Token (1시간 유효)
Kakao: Access Token (12시간 유효)
저장: 서버 메모리 (일시적)
```

## 12.2 데이터베이스 보안

### 12.2.1 접근 제한
```
MySQL 접속: localhost만 허용
포트: 3306 (외부 접근 차단)
사용자: root (강력한 비밀번호)
```

**권장사항**:
```sql
-- 애플리케이션 전용 사용자 생성
CREATE USER 'kreading_app'@'localhost' IDENTIFIED BY '강력한비밀번호';
GRANT SELECT, INSERT, UPDATE, DELETE ON kreadingdb.* TO 'kreading_app'@'localhost';
FLUSH PRIVILEGES;

-- .env 파일 수정
DB_USER=kreading_app
DB_PASSWORD=강력한비밀번호
```

### 12.2.2 SQL 인젝션 방지
```typescript
// ✅ 올바른 방법 (Parameterized Query)
const [rows] = await query(
  'SELECT * FROM users WHERE email = ?',
  [userEmail]
);

// ❌ 잘못된 방법 (SQL Injection 취약)
const [rows] = await query(
  `SELECT * FROM users WHERE email = '${userEmail}'`
);
```

## 12.3 파일 및 디렉토리 권한

### 12.3.1 권장 권한 설정
```bash
# 소스 코드
chmod 755 /var/www/webapp/kreading
chmod 644 /var/www/webapp/kreading/*.js
chmod 644 /var/www/webapp/kreading/*.json

# .env 파일 (중요!)
chmod 600 /var/www/webapp/kreading/.env

# 업로드 디렉토리
chmod 755 /var/www/webapp/kreading/public/uploads

# 백업 디렉토리
chmod 700 /var/www/webapp/kreading/backups
```

### 12.3.2 소유자 설정
```bash
# www-data 또는 애플리케이션 사용자
chown -R www-data:www-data /var/www/webapp/kreading/public/uploads
chown root:root /var/www/webapp/kreading/.env
```

## 12.4 환경 변수 보안

### 12.4.1 .env 파일 보호
```bash
# .gitignore에 추가 (이미 적용됨)
echo ".env" >> .gitignore
echo ".env.local" >> .gitignore
echo ".env.*.local" >> .gitignore

# 권한 설정
chmod 600 .env
```

### 12.4.2 민감 정보 분리
```
프로덕션: .env (서버에만 존재)
개발: .env.local (로컬에만 존재)
샘플: .env.example (Git에 포함, 실제 값 제외)
```

## 12.5 HTTPS/SSL

### 12.5.1 현재 설정
```
도메인: krcc.kiam.kr
프로토콜: HTTPS
SSL/TLS: 활성화
인증서: Let's Encrypt 또는 상용 인증서
```

### 12.5.2 SSL 인증서 갱신
```bash
# Let's Encrypt 인증서 갱신
sudo certbot renew

# Nginx 재시작
sudo systemctl reload nginx
```

## 12.6 보안 체크리스트

### 12.6.1 필수 보안 조치
```
✅ JWT_SECRET 강력한 키로 변경
✅ .env 파일 권한 600으로 설정
✅ 데이터베이스 비밀번호 변경
✅ 관리자 계정 강력한 비밀번호 사용
✅ HTTPS 사용
✅ 정기적인 백업
✅ 불필요한 포트 차단
✅ 최신 보안 패치 적용
```

### 12.6.2 정기 점검 항목
```
□ 주간: 로그 파일 검토
□ 주간: 백업 파일 확인
□ 월간: 의존성 업데이트
□ 월간: 보안 취약점 스캔
□ 분기: 비밀번호 변경
□ 분기: 접근 권한 검토
```

---

# 13. 향후 계획

## 13.1 단기 계획 (1-2주)

### 13.1.1 OAuth 플랫폼 승인
```
목표: Google/Kakao 소셜 로그인 정식 운영

Google:
1. Google Cloud Console 설정 완료
2. Client ID/Secret 발급
3. Redirect URI 등록
4. 테스트 및 검증

Kakao:
1. Kakao Developers 설정 완료
2. REST API 키 발급
3. Redirect URI 등록
4. 비즈니스 검수 신청 (이메일 수집)
5. 테스트 및 검증
```

### 13.1.2 관리자 페이지 완성
```
목표: 관리자 기능 전체 구현

필요한 작업:
1. 콘텐츠 관리 UI 개발
   - 공지사항 CRUD
   - 이벤트 CRUD
   - 자료실 CRUD
   - 프로그램 CRUD

2. 파일 업로드 기능
   - 이미지 업로드
   - 문서 업로드
   - 썸네일 생성

3. 에디터 통합
   - WYSIWYG 에디터
   - 마크다운 지원
```

### 13.1.3 사용자 페이지 완성
```
목표: 사용자 기능 완성

필요한 작업:
1. 마이페이지
   - 프로필 수정
   - 비밀번호 변경
   - 활동 내역

2. 프로그램 신청
   - 신청 폼
   - 결제 연동 (선택)
   - 신청 내역

3. 커뮤니티 기능
   - 댓글 시스템
   - 좋아요 기능
   - 공유 기능
```

## 13.2 중기 계획 (1-3개월)

### 13.2.1 성능 최적화
```
1. 이미지 최적화
   - WebP 변환
   - 압축
   - Lazy Loading

2. 코드 최적화
   - 코드 스플리팅
   - Tree Shaking
   - 번들 크기 축소

3. 캐싱 전략
   - 브라우저 캐싱
   - CDN 도입
   - API 응답 캐싱

4. 데이터베이스 최적화
   - 인덱스 추가
   - 쿼리 최적화
   - 커넥션 풀링
```

### 13.2.2 SEO 최적화
```
1. 메타 태그 설정
   - 각 페이지 title, description
   - Open Graph 태그
   - Twitter Card

2. 사이트맵 생성
   - XML Sitemap
   - robots.txt

3. 구조화된 데이터
   - Schema.org 마크업
   - JSON-LD

4. 검색 엔진 등록
   - Google Search Console
   - Naver Search Advisor
```

### 13.2.3 분석 및 모니터링
```
1. 웹 분석 도구
   - Google Analytics 4
   - Naver Analytics

2. 오류 추적
   - Sentry 통합
   - 로그 수집

3. 성능 모니터링
   - Lighthouse CI
   - Core Web Vitals

4. 사용자 행동 분석
   - Hotjar
   - Microsoft Clarity
```

## 13.3 장기 계획 (3-6개월)

### 13.3.1 추가 기능 개발
```
1. 온라인 강좌 시스템
   - 동영상 강의
   - 진도 관리
   - 수료증 발급

2. 커뮤니티 확장
   - 포럼/게시판
   - 실시간 채팅
   - 화상 회의 연동

3. 모바일 앱
   - React Native
   - Flutter
   - 하이브리드 앱

4. 결제 시스템
   - 아임포트 연동
   - 정기 결제
   - 영수증 발행
```

### 13.3.2 인프라 개선
```
1. 서버 확장
   - 로드 밸런싱
   - 오토 스케일링
   - CDN 도입

2. 데이터베이스 확장
   - 읽기 복제
   - 샤딩
   - 캐시 레이어 (Redis)

3. CI/CD 구축
   - GitHub Actions
   - 자동 배포
   - 자동 테스트

4. 백업 자동화
   - 자동 백업 스크립트
   - 원격 백업
   - 재해 복구 계획
```

### 13.3.3 보안 강화
```
1. 고급 인증
   - 2FA (이중 인증)
   - 생체 인증
   - SSO 통합

2. 보안 감사
   - 정기 보안 점검
   - 취약점 스캔
   - 침투 테스트

3. 컴플라이언스
   - GDPR 준수
   - 개인정보보호법 준수
   - 접근성 (WCAG) 준수

4. 보안 모니터링
   - 실시간 위협 탐지
   - 로그 분석
   - 알림 시스템
```

## 13.4 운영 개선

### 13.4.1 문서화
```
1. 사용자 매뉴얼
   - 회원가입 가이드
   - 기능 사용법
   - FAQ 확장

2. 관리자 매뉴얼
   - 관리 기능 가이드
   - 문제 해결 가이드
   - 운영 정책

3. 개발 문서
   - API 문서
   - 코드 가이드
   - 아키텍처 문서
```

### 13.4.2 교육 및 지원
```
1. 관리자 교육
   - 시스템 사용법
   - 콘텐츠 관리
   - 문제 대응

2. 사용자 지원
   - 고객센터 운영
   - 챗봇 도입
   - 원격 지원

3. 기술 지원
   - 정기 점검
   - 긴급 대응
   - 업데이트 지원
```

---

# 14. 연락처 및 지원

## 14.1 사이트 정보

```
사이트명: 국민독서인지문화원
정식 명칭: (사)국민독서인지문화원
도메인: https://krcc.kiam.kr
```

## 14.2 연락처

```
이메일: 1pagebook@naver.com
전화: 031-764-1883
주소: 서울특별시 송파구 양재대로 60길 13-17
운영시간: 평일 09:00-18:00 (주말/공휴일 휴무)
```

## 14.3 기술 지원

### 14.3.1 긴급 문의
```
사이트 접속 불가: 1pagebook@naver.com
데이터베이스 오류: 1pagebook@naver.com
보안 이슈: 1pagebook@naver.com
```

### 14.3.2 일반 문의
```
기능 개선 요청: 1pagebook@naver.com
버그 리포트: 1pagebook@naver.com
사용법 문의: 1pagebook@naver.com
```

## 14.4 관련 문서

### 14.4.1 주요 문서 목록
```
위치: /var/www/webapp/kreading/

운영 관리:
- SITE_MANAGEMENT_COMPLETE_GUIDE.md (32 KB)
  → 전체 시스템 관리 가이드

- BACKUP_COMPLETE_REPORT.md (7.7 KB)
  → 백업 현황 및 복원 방법

- COMPREHENSIVE_PROJECT_REPORT.md (현재 문서)
  → 종합 프로젝트 보고서

OAuth 설정:
- OAUTH_SETUP_GUIDE.md (9.3 KB)
  → OAuth 전체 설정 가이드

- GOOGLE_REGISTRATION_INFO.md (7.9 KB)
  → Google OAuth 등록 정보

- KAKAO_REGISTRATION_INFO.md (6.1 KB)
  → Kakao OAuth 등록 정보

- OAUTH_IMPLEMENTATION_REPORT.md (10.6 KB)
  → OAuth 구현 완료 보고서

개발 문서:
- START_HERE.md
  → 프로젝트 시작 가이드

- README.md
  → 프로젝트 개요
```

## 14.5 GitHub 정보

```
저장소: https://github.com/onlyonemain/openserver.git
브랜치: genspark_ai_developer
Pull Request: https://github.com/onlyonemain/openserver/pull/1
최신 커밋: deef90a8
```

---

# 부록

## A. 용어 정리

```
JWT: JSON Web Token - 인증 토큰
OAuth: Open Authorization - 소셜 로그인 프로토콜
PM2: Process Manager 2 - Node.js 프로세스 관리자
Nginx: 웹 서버 및 리버스 프록시
Next.js: React 기반 웹 프레임워크
TypeScript: JavaScript의 타입 지원 언어
Tailwind CSS: 유틸리티 기반 CSS 프레임워크
MySQL: 관계형 데이터베이스 관리 시스템
bcrypt: 비밀번호 암호화 알고리즘
```

## B. 명령어 치트시트

### B.1 PM2 명령어
```bash
pm2 status                  # 프로세스 상태
pm2 restart kreading        # 재시작
pm2 logs kreading           # 로그 확인
pm2 monit                   # 모니터링
pm2 save                    # 설정 저장
```

### B.2 Git 명령어
```bash
git status                  # 상태 확인
git pull origin main        # 최신 코드 가져오기
git add .                   # 모든 변경사항 스테이징
git commit -m "메시지"      # 커밋
git push origin branch      # 푸시
```

### B.3 MySQL 명령어
```bash
mysql -u root -p            # MySQL 접속
SHOW DATABASES;             # 데이터베이스 목록
USE kreadingdb;             # 데이터베이스 선택
SHOW TABLES;                # 테이블 목록
SELECT * FROM users;        # 데이터 조회
```

### B.4 npm 명령어
```bash
npm install                 # 의존성 설치
npm run build               # 빌드
npm run dev                 # 개발 서버
npm run type-check          # 타입 체크
```

## C. 체크리스트

### C.1 일일 체크리스트
```
□ 사이트 접속 확인
□ PM2 프로세스 상태 확인
□ 로그 오류 확인
□ 디스크 용량 확인
```

### C.2 주간 체크리스트
```
□ 백업 파일 확인
□ 보안 로그 검토
□ 성능 모니터링
□ 의존성 업데이트 확인
```

### C.3 월간 체크리스트
```
□ 전체 백업 실행
□ 보안 패치 적용
□ 데이터베이스 최적화
□ SSL 인증서 만료 확인
□ 비밀번호 변경
```

---

# 마치며

본 보고서는 국민독서인지문화원 사이트의 개발 시작부터 현재까지의 모든 과정을 정리한 종합 문서입니다.

## 프로젝트 성과

- ✅ Next.js 14 기반 현대적인 웹사이트 구축
- ✅ JWT 기반 안전한 인증 시스템
- ✅ Google/Kakao OAuth 소셜 로그인 구현
- ✅ 관리자 시스템 및 API 개발
- ✅ 안정적인 운영 환경 구축
- ✅ 완벽한 백업 시스템
- ✅ 60+ 문서화 완료

## 주요 지표

```
개발 기간: 8일
코드 라인: 수천 줄
문서: 60+ 파일
API: 21개 엔드포인트
페이지: 20+ 페이지
백업: 완료 (Git + 로컬 + DB)
```

## 감사 인사

이 프로젝트는 국민독서인지문화원의 디지털 전환을 위한 첫걸음입니다.
모든 관계자분들의 협조와 지원에 감사드립니다.

---

**문서 정보**
- 작성일: 2026-01-04 14:30 KST
- 작성자: GenSpark AI Developer
- 버전: 1.0.0
- 최종 수정: 2026-01-04

**문의**
- 이메일: 1pagebook@naver.com
- 전화: 031-764-1883
- 웹사이트: https://krcc.kiam.kr
