# 국민독서인지문화원 사이트 관리 종합 가이드

## 📋 문서 정보
- **작성일**: 2026-01-04
- **작성자**: GenSpark AI Developer
- **버전**: 1.0.0
- **대상**: 사이트 관리자 및 개발 담당자

---

# 목차

1. [프로젝트 개요](#1-프로젝트-개요)
2. [개발 히스토리](#2-개발-히스토리)
3. [시스템 구조](#3-시스템-구조)
4. [사이트 접속 정보](#4-사이트-접속-정보)
5. [데이터베이스 정보](#5-데이터베이스-정보)
6. [관리자 계정 및 권한](#6-관리자-계정-및-권한)
7. [주요 기능 및 사용법](#7-주요-기능-및-사용법)
8. [OAuth 소셜 로그인 관리](#8-oauth-소셜-로그인-관리)
9. [환경 설정 및 변수](#9-환경-설정-및-변수)
10. [배포 및 업데이트 방법](#10-배포-및-업데이트-방법)
11. [문제 해결 가이드](#11-문제-해결-가이드)
12. [백업 및 복원](#12-백업-및-복원)
13. [보안 관리](#13-보안-관리)
14. [모니터링 및 유지보수](#14-모니터링-및-유지보수)
15. [연락처 및 지원](#15-연락처-및-지원)

---

# 1. 프로젝트 개요

## 1.1 사이트 정보

### 기본 정보
- **사이트명**: 국민독서인지문화원
- **정식 명칭**: (사)국민독서인지문화원
- **도메인**: https://krcc.kiam.kr
- **사업자 등록번호**: 140-82-03053

### 연락처
- **이메일**: 1pagebook@naver.com
- **전화**: 031-764-1883
- **주소**: 서울특별시 송파구 양재대로 60길 13-17
- **운영시간**: 평일 09:00-18:00 (주말/공휴일 휴무)

### 사이트 목적
- AI 시대를 선도하는 교육·문화 기관
- 독서 및 인지 발달 프로그램 제공
- 온라인 회원 관리 및 프로그램 신청 시스템

---

# 2. 개발 히스토리

## 2.1 초기 구축 (Phase 1)

### 2.1.1 프로젝트 설정
- **프레임워크**: Next.js 14 (App Router)
- **언어**: TypeScript
- **스타일링**: Tailwind CSS
- **데이터베이스**: MySQL 8.0
- **서버**: PM2 프로세스 관리

### 2.1.2 핵심 기능 구현
✅ **사용자 인증 시스템**
- 이메일 기반 회원가입/로그인
- JWT 토큰 인증
- 세션 관리 (30일)

✅ **관리자 시스템**
- 관리자 전용 대시보드
- 사용자 관리
- 콘텐츠 관리
- 설정 관리

✅ **기본 페이지**
- 메인 페이지
- 기관 소개
- 프로그램 안내
- 참여 방법
- 커뮤니티 (공지사항, 자료실, 이벤트)

## 2.2 기능 확장 (Phase 2)

### 2.2.1 관리자 API 구현 (2026-01-03)
✅ **대시보드 API** (`/api/admin/dashboard`)
- 통계 데이터 제공
- 사용자 수, 최근 가입자, 활동 통계

✅ **사용자 관리 API**
- `/api/admin/users` - 사용자 목록 조회
- `/api/admin/users/[id]` - 사용자 상세/수정/삭제

✅ **콘텐츠 관리 API**
- `/api/admin/notices` - 공지사항 CRUD
- `/api/admin/events` - 이벤트 CRUD
- `/api/admin/resources` - 자료실 CRUD
- `/api/admin/programs` - 프로그램 CRUD

✅ **설정 관리 API**
- `/api/admin/settings` - 사이트 설정
- `/api/admin/upload` - 파일 업로드

**성과**: 총 21개 엔드포인트 중 11개 신규 생성 완료

### 2.2.2 연락처 및 위치 정보 업데이트 (2026-01-03)
✅ **변경 내용**
- 주소: 서울특별시 송파구 양재대로 60길 13-17
- 전화: 031-764-1883
- 이메일: 1pagebook@naver.com

✅ **교통편 정보 업데이트**
- 지하철: 8호선 가락시장역 3번 출구 도보 8분
- 버스: 간선 30, 340, 350, 360 / 지선 3217, 3316, 3411, 3414, 3422

✅ **적용 페이지**
- `/about` - 기관소개 페이지 하단
- `/about/location` - 오시는 길 전용 페이지
- 푸터 (모든 페이지)

### 2.2.3 브랜딩 업데이트 (2026-01-03)
✅ **변경 사항**
- 조직명: 국민독서인지문화원 → **(사)국민독서인지문화원**
- 저작권: © 2026 (사)국민독서인지문화원

✅ **적용 위치**
- 푸터 (FooterClient.tsx)
- 관련 모든 페이지

## 2.3 OAuth 소셜 로그인 구현 (Phase 3 - 2026-01-04)

### 2.3.1 데이터베이스 확장
✅ **users 테이블 컬럼 추가**
```sql
ALTER TABLE users 
ADD COLUMN provider VARCHAR(50) NULL COMMENT 'OAuth 제공자',
ADD COLUMN provider_id VARCHAR(255) NULL COMMENT 'OAuth 사용자 ID',
ADD COLUMN profile_image VARCHAR(500) NULL COMMENT '프로필 이미지 URL',
ADD INDEX idx_provider_id (provider, provider_id);
```

### 2.3.2 Google OAuth 구현
✅ **API 엔드포인트**
- `GET /api/auth/google` - Google 로그인 시작
- `GET /api/auth/callback/google` - Google 콜백 처리

✅ **기능**
- 사용자 정보 조회 (이메일, 이름, 프로필 이미지)
- 신규 사용자 자동 생성
- 기존 이메일 계정 자동 연동
- JWT 토큰 발급

### 2.3.3 Kakao OAuth 구현
✅ **API 엔드포인트**
- `GET /api/auth/kakao` - Kakao 로그인 시작
- `GET /api/auth/callback/kakao` - Kakao 콜백 처리

✅ **기능**
- 사용자 정보 조회 (닉네임, 프로필 이미지)
- 신규 사용자 자동 생성
- 기존 이메일 계정 자동 연동 (이메일 제공 시)
- 임시 이메일 생성 (이메일 미제공 시)
- JWT 토큰 발급

### 2.3.4 로그인 페이지 업데이트
✅ **변경 사항**
- Google 로그인 버튼 활성화
- Kakao 로그인 버튼 활성화
- OAuth 에러 메시지 표시
- Next.js 14 Suspense 호환성 적용

### 2.3.5 문서화
✅ **생성된 문서**
- `OAUTH_SETUP_GUIDE.md` - 전체 OAuth 설정 가이드
- `OAUTH_QUICK_SETUP.md` - 빠른 설정 체크리스트
- `OAUTH_IMPLEMENTATION_REPORT.md` - 구현 완료 보고서
- `GOOGLE_REGISTRATION_INFO.md` - Google OAuth 등록 정보
- `KAKAO_REGISTRATION_INFO.md` - Kakao OAuth 등록 정보

## 2.4 백업 시스템 구축 (2026-01-04)

✅ **백업 항목**
1. GitHub 원격 저장소 푸시
2. 데이터베이스 전체 백업 (71 KB)
3. 데이터베이스 스키마 백업 (35 KB)
4. 소스 코드 백업 폴더 (834 MB)
5. 환경 설정 파일 백업

✅ **백업 위치**
- GitHub: `genspark_ai_developer` 브랜치
- 로컬: `/var/www/webapp/kreading_backup_20260104_141456/`
- DB: `/var/www/webapp/kreading/backups/`

---

# 3. 시스템 구조

## 3.1 서버 환경

### 3.1.1 기본 정보
```
OS: Linux
웹서버: Nginx (프록시)
애플리케이션 서버: Node.js (PM2)
데이터베이스: MySQL 8.0
프로세스 관리: PM2
```

### 3.1.2 디렉토리 구조
```
/var/www/
├── webapp/
│   ├── kreading/                          # 메인 프로젝트
│   │   ├── app/                          # Next.js App Router
│   │   │   ├── (routes)/               # 사용자 페이지
│   │   │   │   ├── page.tsx            # 메인 페이지
│   │   │   │   ├── auth/               # 인증 페이지
│   │   │   │   │   ├── login/          # 로그인
│   │   │   │   │   └── register/       # 회원가입
│   │   │   │   ├── about/              # 기관 소개
│   │   │   │   │   └── location/       # 오시는 길
│   │   │   │   ├── programs/           # 프로그램
│   │   │   │   │   ├── education/      # 교육 프로그램
│   │   │   │   │   ├── culture/        # 문화 프로그램
│   │   │   │   │   └── research/       # 연구 프로그램
│   │   │   │   ├── participation/       # 참여 방법
│   │   │   │   ├── community/          # 커뮤니티
│   │   │   │   │   ├── notices/        # 공지사항
│   │   │   │   │   ├── events/         # 이벤트
│   │   │   │   │   └── resources/      # 자료실
│   │   │   │   ├── contact/            # 문의하기
│   │   │   │   ├── faq/                # FAQ
│   │   │   │   ├── sitemap/            # 사이트맵
│   │   │   │   ├── user/               # 마이페이지
│   │   │   │   ├── privacy/            # 개인정보처리방침
│   │   │   │   └── terms/              # 이용약관
│   │   │   ├── api/                     # API 라우트
│   │   │   │   ├── auth/              # 인증 API
│   │   │   │   │   ├── login/          # 로그인
│   │   │   │   │   ├── register/       # 회원가입
│   │   │   │   │   ├── logout/         # 로그아웃
│   │   │   │   │   ├── google/         # Google OAuth
│   │   │   │   │   ├── kakao/          # Kakao OAuth
│   │   │   │   │   └── callback/       # OAuth 콜백
│   │   │   │   ├── user/              # 사용자 API
│   │   │   │   ├── contact/           # 문의 API
│   │   │   │   ├── search/            # 검색 API
│   │   │   │   └── admin/             # 관리자 API
│   │   │   │       ├── auth/          # 관리자 인증
│   │   │   │       ├── dashboard/     # 대시보드
│   │   │   │       ├── users/         # 사용자 관리
│   │   │   │       ├── notices/       # 공지사항 관리
│   │   │   │       ├── events/        # 이벤트 관리
│   │   │   │       ├── resources/     # 자료실 관리
│   │   │   │       ├── programs/      # 프로그램 관리
│   │   │   │       ├── settings/      # 설정 관리
│   │   │   │       └── upload/        # 파일 업로드
│   │   │   ├── admin/                  # 관리자 페이지
│   │   │   │   ├── auth/
│   │   │   │   │   └── login/         # 관리자 로그인
│   │   │   │   ├── dashboard/          # 대시보드
│   │   │   │   ├── users/              # 사용자 관리
│   │   │   │   ├── content/            # 콘텐츠 관리
│   │   │   │   └── settings/           # 설정
│   │   │   ├── components/             # 재사용 컴포넌트
│   │   │   │   ├── layout/            # 레이아웃
│   │   │   │   │   ├── Header.tsx
│   │   │   │   │   ├── Footer.tsx
│   │   │   │   │   └── FooterClient.tsx
│   │   │   │   └── ui/                # UI 컴포넌트
│   │   │   └── layout.tsx              # 루트 레이아웃
│   │   ├── lib/                         # 라이브러리
│   │   │   ├── db.ts                   # DB 연결
│   │   │   ├── auth.ts                 # JWT 인증
│   │   │   └── config/                 # 설정
│   │   │       └── site.ts             # 사이트 설정
│   │   ├── public/                      # 정적 파일
│   │   ├── backups/                     # 백업 폴더
│   │   ├── .env                         # 환경 변수
│   │   ├── package.json                 # 패키지 정보
│   │   ├── next.config.js               # Next.js 설정
│   │   ├── tsconfig.json                # TypeScript 설정
│   │   └── 문서파일들.md                # 각종 문서
│   └── kreading_backup_YYYYMMDD_HHMMSS/ # 백업 폴더
```

## 3.2 기술 스택

### 3.2.1 프론트엔드
```json
{
  "프레임워크": "Next.js 14.2.18",
  "언어": "TypeScript 5.x",
  "스타일링": "Tailwind CSS 3.4.1",
  "UI 라이브러리": "React 18",
  "상태관리": "React Hooks",
  "폼 검증": "기본 HTML5 Validation"
}
```

### 3.2.2 백엔드
```json
{
  "런타임": "Node.js",
  "프레임워크": "Next.js API Routes",
  "인증": "JWT (jsonwebtoken 9.0.3)",
  "암호화": "bcryptjs 2.4.3",
  "데이터베이스": "MySQL 8.0 (mysql2 3.11.5)"
}
```

### 3.2.3 개발 도구
```json
{
  "패키지 관리자": "npm",
  "프로세스 관리": "PM2",
  "버전 관리": "Git",
  "코드 포맷팅": "ESLint"
}
```

## 3.3 네트워크 구조

```
인터넷
  │
  └─> Nginx (포트 80/443)
        │
        └─> Next.js (포트 3007)
              │
              └─> MySQL (포트 3306)
```

### 3.3.1 포트 정보
- **HTTP**: 80 (Nginx → Next.js 3007로 프록시)
- **HTTPS**: 443 (SSL/TLS)
- **Next.js**: 3007
- **MySQL**: 3306 (localhost만 접속 가능)

---

# 4. 사이트 접속 정보

## 4.1 사용자 페이지

### 4.1.1 메인 페이지
- **URL**: https://krcc.kiam.kr
- **설명**: 사이트 홈페이지

### 4.1.2 인증 페이지
- **로그인**: https://krcc.kiam.kr/auth/login
  - 이메일 로그인
  - Google 소셜 로그인
  - Kakao 소셜 로그인
- **회원가입**: https://krcc.kiam.kr/auth/register

### 4.1.3 기관 소개
- **기관 소개**: https://krcc.kiam.kr/about
- **오시는 길**: https://krcc.kiam.kr/about/location

### 4.1.4 프로그램
- **프로그램 목록**: https://krcc.kiam.kr/programs
- **교육 프로그램**: https://krcc.kiam.kr/programs/education
- **문화 프로그램**: https://krcc.kiam.kr/programs/culture
- **연구 프로그램**: https://krcc.kiam.kr/programs/research

### 4.1.5 참여 방법
- **URL**: https://krcc.kiam.kr/participation

### 4.1.6 커뮤니티
- **공지사항**: https://krcc.kiam.kr/community/notices
- **이벤트**: https://krcc.kiam.kr/community/events
- **자료실**: https://krcc.kiam.kr/community/resources

### 4.1.7 기타
- **문의하기**: https://krcc.kiam.kr/contact
- **FAQ**: https://krcc.kiam.kr/faq
- **사이트맵**: https://krcc.kiam.kr/sitemap
- **마이페이지**: https://krcc.kiam.kr/user/profile
- **개인정보처리방침**: https://krcc.kiam.kr/privacy
- **이용약관**: https://krcc.kiam.kr/terms

## 4.2 관리자 페이지

### 4.2.1 로그인
- **URL**: https://krcc.kiam.kr/admin/auth/login
- **접속 방법**: 관리자 계정 필요

### 4.2.2 대시보드
- **URL**: https://krcc.kiam.kr/admin
- **기능**: 통계 및 요약 정보

### 4.2.3 사용자 관리
- **목록**: https://krcc.kiam.kr/admin/users
- **기능**: 사용자 조회, 수정, 삭제, 권한 관리

### 4.2.4 콘텐츠 관리
- **공지사항**: https://krcc.kiam.kr/admin/content/notices
- **이벤트**: https://krcc.kiam.kr/admin/content/events
- **자료실**: https://krcc.kiam.kr/admin/content/resources
- **프로그램**: https://krcc.kiam.kr/admin/content/programs

### 4.2.5 설정
- **사이트 설정**: https://krcc.kiam.kr/admin/settings

---

# 5. 데이터베이스 정보

## 5.1 연결 정보

### 5.1.1 접속 정보
```
데이터베이스명: kreadingdb
호스트: localhost
포트: 3306
사용자: root
비밀번호: onlyOpen12dbdb
```

### 5.1.2 접속 방법
```bash
# MySQL CLI 접속
mysql -u root -p'onlyOpen12dbdb' kreadingdb

# 또는 보안을 위해 대화형 입력
mysql -u root -p kreadingdb
# 비밀번호 입력: onlyOpen12dbdb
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
- `email`: 이메일 (고유, 필수)
- `password`: 암호화된 비밀번호 (OAuth 사용자는 빈값)
- `name`: 이름 (필수)
- `phone`: 전화번호 (선택)
- `is_active`: 활성화 상태 (1: 활성, 0: 비활성)
- `last_login_at`: 마지막 로그인 시간
- `provider`: OAuth 제공자 (google, kakao, local)
- `provider_id`: OAuth 제공자의 사용자 ID
- `profile_image`: 프로필 이미지 URL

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

**컬럼 설명**:
- `id`: 관리자 고유 ID
- `email`: 관리자 이메일
- `password`: 암호화된 비밀번호
- `name`: 관리자 이름
- `role`: 권한 (admin, super_admin 등)
- `is_active`: 활성화 상태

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

**주요 설정값**:
- `site_name`: 사이트명 (국민독서인지문화원)
- `site_name_en`: 영문명 (문화체육관광부 산하법인)
- `site_description`: 사이트 설명
- `contact_email`: 연락처 이메일 (1pagebook@naver.com)
- `contact_phone`: 연락처 전화 (031-764-1883)
- `address`: 주소 (서울특별시 송파구 양재대로 60길 13-17)
- `business_number`: 사업자 등록번호 (140-82-03053)

## 5.3 데이터베이스 운영

### 5.3.1 백업
```bash
# 전체 백업 (스키마 + 데이터)
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb > backup_$(date +%Y%m%d).sql

# 스키마만 백업
mysqldump -u root -p'onlyOpen12dbdb' --no-data kreadingdb > schema_$(date +%Y%m%d).sql
```

### 5.3.2 복원
```bash
# 데이터베이스 복원
mysql -u root -p'onlyOpen12dbdb' kreadingdb < backup_20260104.sql
```

### 5.3.3 유용한 쿼리

**사용자 통계 확인**:
```sql
-- 전체 사용자 수
SELECT COUNT(*) as total_users FROM users;

-- OAuth 제공자별 사용자 수
SELECT 
  provider,
  COUNT(*) as count
FROM users
GROUP BY provider;

-- 최근 가입 사용자 (10명)
SELECT id, email, name, created_at
FROM users
ORDER BY created_at DESC
LIMIT 10;

-- 활성 사용자 수
SELECT COUNT(*) as active_users 
FROM users 
WHERE is_active = 1;
```

**설정값 확인 및 수정**:
```sql
-- 모든 설정 조회
SELECT * FROM settings;

-- 특정 설정 조회
SELECT setting_value FROM settings WHERE setting_key = 'site_name';

-- 설정 수정
UPDATE settings 
SET setting_value = '새로운 값' 
WHERE setting_key = 'contact_email';
```

---

# 6. 관리자 계정 및 권한

## 6.1 관리자 계정 생성

### 6.1.1 회원가입 페이지 사용
1. https://krcc.kiam.kr/admin/auth/register 접속
2. 관리자 정보 입력
3. 회원가입 완료

### 6.1.2 데이터베이스 직접 등록
```sql
-- 비밀번호 해시 생성 필요 (bcrypt)
INSERT INTO admin_users (email, password, name, role, is_active)
VALUES (
  'admin@krcc.kiam.kr',
  '$2a$10$해시된_비밀번호',
  '관리자 이름',
  'super_admin',
  1
);
```

⚠️ **주의**: 비밀번호는 반드시 bcrypt로 암호화해야 합니다.

## 6.2 권한 관리

### 6.2.1 권한 레벨
- `super_admin`: 최고 관리자 (모든 권한)
- `admin`: 일반 관리자 (콘텐츠 관리)
- `editor`: 편집자 (콘텐츠 작성/수정)

### 6.2.2 권한 부여
```sql
-- 권한 변경
UPDATE admin_users 
SET role = 'super_admin' 
WHERE email = 'admin@krcc.kiam.kr';

-- 계정 활성화/비활성화
UPDATE admin_users 
SET is_active = 0 
WHERE email = 'admin@krcc.kiam.kr';
```

## 6.3 관리자 로그인

### 6.3.1 로그인 방법
1. https://krcc.kiam.kr/admin/auth/login 접속
2. 이메일과 비밀번호 입력
3. 로그인 버튼 클릭

### 6.3.2 세션 관리
- **세션 유지**: 7일
- **자동 로그아웃**: 비활성 시간 초과 시
- **토큰**: JWT (HttpOnly 쿠키)

---

# 7. 주요 기능 및 사용법

## 7.1 사용자 관리

### 7.1.1 사용자 목록 조회
**경로**: `/admin/users`

**기능**:
- 전체 사용자 목록 조회
- 검색 (이름, 이메일)
- 필터링 (활성/비활성, OAuth 제공자)
- 페이지네이션

### 7.1.2 사용자 상세 정보
**경로**: `/admin/users/[id]`

**조회 정보**:
- 기본 정보 (이름, 이메일, 전화번호)
- OAuth 정보 (제공자, 프로필 이미지)
- 가입일, 최근 로그인
- 활성화 상태

### 7.1.3 사용자 수정
**가능한 작업**:
- 이름, 전화번호 수정
- 활성화/비활성화
- 비밀번호 초기화

### 7.1.4 사용자 삭제
⚠️ **주의**: 삭제된 데이터는 복구할 수 없습니다.

## 7.2 콘텐츠 관리

### 7.2.1 공지사항 관리
**경로**: `/admin/content/notices`

**기능**:
- 공지사항 작성, 수정, 삭제
- 중요 공지 설정
- 노출 기간 설정
- 첨부파일 업로드

### 7.2.2 이벤트 관리
**경로**: `/admin/content/events`

**기능**:
- 이벤트 등록, 수정, 삭제
- 이벤트 기간 설정
- 참가 신청 관리
- 이미지 업로드

### 7.2.3 자료실 관리
**경로**: `/admin/content/resources`

**기능**:
- 자료 등록, 수정, 삭제
- 파일 업로드 (PDF, 문서 등)
- 카테고리 분류
- 다운로드 통계

### 7.2.4 프로그램 관리
**경로**: `/admin/content/programs`

**기능**:
- 프로그램 등록, 수정, 삭제
- 프로그램 유형 설정 (교육/문화/연구)
- 일정 및 정원 관리
- 신청자 관리

## 7.3 사이트 설정

### 7.3.1 기본 설정
**경로**: `/admin/settings`

**설정 항목**:
- 사이트명
- 사이트 설명
- 연락처 (이메일, 전화)
- 주소
- 운영시간
- 사업자 정보

### 7.3.2 설정 변경 방법
1. 관리자 로그인
2. 설정 페이지 접속
3. 항목 수정
4. 저장 버튼 클릭

⚠️ **주의**: 일부 설정은 재시작이 필요할 수 있습니다.

---

# 8. OAuth 소셜 로그인 관리

## 8.1 Google OAuth 설정

### 8.1.1 필요한 정보
- **웹사이트**: https://krcc.kiam.kr
- **Redirect URI**: https://krcc.kiam.kr/api/auth/callback/google
- **개인정보처리방침**: https://krcc.kiam.kr/privacy
- **서비스 약관**: https://krcc.kiam.kr/terms

### 8.1.2 설정 단계
1. [Google Cloud Console](https://console.cloud.google.com/) 접속
2. 프로젝트 생성: "국민독서인지문화원"
3. OAuth 동의 화면 구성
4. OAuth 클라이언트 ID 생성
5. 환경 변수 설정

**상세 가이드**: `GOOGLE_REGISTRATION_INFO.md` 참고

### 8.1.3 환경 변수
```bash
GOOGLE_CLIENT_ID=생성된_클라이언트_ID
GOOGLE_CLIENT_SECRET=생성된_클라이언트_SECRET
GOOGLE_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/google
```

## 8.2 Kakao OAuth 설정

### 8.2.1 필요한 정보
- **웹사이트**: https://krcc.kiam.kr
- **Redirect URI**: https://krcc.kiam.kr/api/auth/callback/kakao
- **사업자명**: (사)국민독서인지문화원
- **사업자 등록번호**: 140-82-03053

### 8.2.2 설정 단계
1. [Kakao Developers](https://developers.kakao.com/) 접속
2. 애플리케이션 생성: "국민독서인지문화원"
3. 플랫폼 Web 등록
4. 카카오 로그인 활성화
5. 동의항목 설정
6. 환경 변수 설정

**상세 가이드**: `KAKAO_REGISTRATION_INFO.md` 참고

### 8.2.3 환경 변수
```bash
KAKAO_CLIENT_ID=생성된_REST_API_키
KAKAO_CLIENT_SECRET=생성된_CLIENT_SECRET (선택)
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

## 8.3 OAuth 문제 해결

### 8.3.1 redirect_uri_mismatch
**원인**: Redirect URI 불일치

**해결**:
- Google/Kakao 콘솔에서 정확한 URI 등록 확인
- 끝에 `/` 없는지 확인
- `https://` 포함 확인

### 8.3.2 invalid_client
**원인**: Client ID/Secret 오류

**해결**:
- 환경 변수 재확인
- 클라이언트 정보 재생성
- 애플리케이션 재시작

### 8.3.3 이메일 수집 불가 (Kakao)
**원인**: 검수 미완료

**해결**:
- Kakao 개발자 콘솔에서 검수 신청
- 또는 임시 이메일 사용 (자동 생성)

---

# 9. 환경 설정 및 변수

## 9.1 환경 변수 파일 (.env)

**위치**: `/var/www/webapp/kreading/.env`

### 9.1.1 전체 환경 변수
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

## 9.2 환경 변수 설명

### 9.2.1 데이터베이스
- `DB_HOST`: MySQL 호스트 (localhost)
- `DB_PORT`: MySQL 포트 (3306)
- `DB_USER`: MySQL 사용자 (root)
- `DB_PASSWORD`: MySQL 비밀번호
- `DB_NAME`: 데이터베이스명 (kreadingdb)

### 9.2.2 인증
- `JWT_SECRET`: JWT 토큰 암호화 키 (변경 필수!)

### 9.2.3 사이트
- `NEXT_PUBLIC_SITE_URL`: 사이트 URL
- `NEXT_PUBLIC_SITE_NAME`: 사이트명
- `PORT`: 애플리케이션 포트

### 9.2.4 OAuth
- `GOOGLE_CLIENT_ID`: Google OAuth 클라이언트 ID
- `GOOGLE_CLIENT_SECRET`: Google OAuth 시크릿
- `KAKAO_CLIENT_ID`: Kakao REST API 키
- `KAKAO_CLIENT_SECRET`: Kakao 클라이언트 시크릿

## 9.3 환경 변수 수정 방법

### 9.3.1 파일 직접 수정
```bash
cd /var/www/webapp/kreading
nano .env
# 수정 후 저장 (Ctrl+O, Ctrl+X)
```

### 9.3.2 재시작 필수
```bash
pm2 restart kreading
```

---

# 10. 배포 및 업데이트 방법

## 10.1 PM2 프로세스 관리

### 10.1.1 기본 명령어
```bash
# 프로세스 상태 확인
pm2 status

# 로그 확인
pm2 logs kreading

# 프로세스 재시작
pm2 restart kreading

# 프로세스 중지
pm2 stop kreading

# 프로세스 시작
pm2 start kreading

# 프로세스 삭제
pm2 delete kreading
```

### 10.1.2 프로세스 정보
- **프로세스명**: kreading
- **포트**: 3007
- **실행 스크립트**: `npm start` (또는 `node server.js`)

## 10.2 코드 업데이트

### 10.2.1 Git에서 받기
```bash
cd /var/www/webapp/kreading
git pull origin genspark_ai_developer
```

### 10.2.2 의존성 설치
```bash
npm install
```

### 10.2.3 빌드
```bash
npm run build
```

### 10.2.4 재시작
```bash
pm2 restart kreading
```

## 10.3 전체 배포 프로세스

### 10.3.1 안전한 배포
```bash
#!/bin/bash
# 배포 스크립트

cd /var/www/webapp/kreading

# 1. 백업
echo "백업 시작..."
cp -r .next .next.backup
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb > backup_$(date +%Y%m%d).sql

# 2. Git 업데이트
echo "Git 업데이트..."
git pull origin genspark_ai_developer

# 3. 의존성 설치
echo "의존성 설치..."
npm install

# 4. 빌드
echo "빌드 시작..."
npm run build

# 5. 재시작
echo "서버 재시작..."
pm2 restart kreading

# 6. 상태 확인
pm2 status

echo "배포 완료!"
```

## 10.4 롤백 (Rollback)

### 10.4.1 이전 버전으로 복구
```bash
# Git 롤백
cd /var/www/webapp/kreading
git log --oneline -5  # 최근 커밋 확인
git checkout <커밋해시>

# 빌드 및 재시작
npm run build
pm2 restart kreading
```

### 10.4.2 백업에서 복구
```bash
# 소스 코드
cp -r /var/www/webapp/kreading_backup_20260104_141456/* .

# 데이터베이스
mysql -u root -p'onlyOpen12dbdb' kreadingdb < backup_20260104.sql

# 재시작
npm run build
pm2 restart kreading
```

---

# 11. 문제 해결 가이드

## 11.1 사이트가 접속되지 않을 때

### 11.1.1 PM2 프로세스 확인
```bash
pm2 status
```

**확인 사항**:
- kreading 프로세스가 online 상태인지
- restart 횟수가 비정상적으로 많은지

**해결 방법**:
```bash
# 프로세스 재시작
pm2 restart kreading

# 로그 확인
pm2 logs kreading --lines 100
```

### 11.1.2 포트 확인
```bash
# 포트 3007 사용 확인
netstat -tulpn | grep 3007

# 프로세스 확인
lsof -i :3007
```

### 11.1.3 Nginx 확인
```bash
# Nginx 상태
systemctl status nginx

# Nginx 설정 테스트
nginx -t

# Nginx 재시작
systemctl restart nginx
```

## 11.2 데이터베이스 연결 오류

### 11.2.1 MySQL 서비스 확인
```bash
# MySQL 상태 확인
systemctl status mysql

# MySQL 재시작
systemctl restart mysql
```

### 11.2.2 연결 테스트
```bash
# MySQL 접속 테스트
mysql -u root -p'onlyOpen12dbdb' kreadingdb -e "SELECT 1;"
```

### 11.2.3 환경 변수 확인
```bash
cd /var/www/webapp/kreading
cat .env | grep DB_
```

## 11.3 로그인 문제

### 11.3.1 이메일 로그인 실패
**확인 사항**:
- 사용자 계정 존재 여부
- 계정 활성화 상태
- 비밀번호 정확성

**데이터베이스 확인**:
```sql
-- 사용자 확인
SELECT id, email, name, is_active 
FROM users 
WHERE email = '사용자이메일';

-- 계정 활성화
UPDATE users 
SET is_active = 1 
WHERE email = '사용자이메일';
```

### 11.3.2 OAuth 로그인 실패
**확인 사항**:
- 환경 변수 설정 (CLIENT_ID, CLIENT_SECRET)
- Redirect URI 일치 여부
- Google/Kakao 콘솔 설정

**로그 확인**:
```bash
pm2 logs kreading | grep OAuth
```

## 11.4 빌드 오류

### 11.4.1 의존성 문제
```bash
# node_modules 삭제 후 재설치
cd /var/www/webapp/kreading
rm -rf node_modules package-lock.json
npm install
```

### 11.4.2 TypeScript 오류
```bash
# TypeScript 검사
npm run type-check

# 빌드 재시도
npm run build
```

## 11.5 메모리 부족

### 11.5.1 PM2 메모리 확인
```bash
pm2 monit
```

### 11.5.2 메모리 정리
```bash
# PM2 재시작
pm2 restart kreading

# 시스템 메모리 확인
free -h
```

## 11.6 파일 업로드 문제

### 11.6.1 권한 확인
```bash
# public/uploads 폴더 권한
ls -la /var/www/webapp/kreading/public/uploads

# 권한 수정 (필요시)
chmod 755 /var/www/webapp/kreading/public/uploads
```

### 11.6.2 업로드 크기 제한
**Next.js 설정** (`next.config.js`):
```javascript
module.exports = {
  api: {
    bodyParser: {
      sizeLimit: '10mb'
    }
  }
}
```

---

# 12. 백업 및 복원

## 12.1 백업 전략

### 12.1.1 백업 종류
1. **일일 백업**: 데이터베이스 자동 백업
2. **주간 백업**: 전체 소스 코드 백업
3. **배포 전 백업**: 업데이트 전 필수 백업

### 12.1.2 백업 보관 기간
- 일일 백업: 7일 보관
- 주간 백업: 4주 보관
- 월간 백업: 6개월 보관

## 12.2 수동 백업

### 12.2.1 데이터베이스 백업
```bash
cd /var/www/webapp/kreading

# 전체 백업
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb > backups/db_$(date +%Y%m%d_%H%M%S).sql

# 스키마만 백업
mysqldump -u root -p'onlyOpen12dbdb' --no-data kreadingdb > backups/schema_$(date +%Y%m%d).sql
```

### 12.2.2 소스 코드 백업
```bash
cd /var/www/webapp

# 백업 폴더 생성
BACKUP_DIR="kreading_backup_$(date +%Y%m%d_%H%M%S)"
cp -r kreading "$BACKUP_DIR"

# 압축 (선택사항)
tar -czf "${BACKUP_DIR}.tar.gz" "$BACKUP_DIR"
```

### 12.2.3 환경 설정 백업
```bash
cd /var/www/webapp/kreading

# 설정 파일 백업
cp .env backups/env_backup_$(date +%Y%m%d).txt
cp package.json backups/package_backup_$(date +%Y%m%d).json
```

## 12.3 자동 백업 스크립트

### 12.3.1 백업 스크립트 생성
```bash
cat > /var/www/webapp/kreading/backup.sh << 'EOF'
#!/bin/bash
# 자동 백업 스크립트

BACKUP_DIR="/var/www/webapp/kreading/backups"
DATE=$(date +%Y%m%d_%H%M%S)

# 데이터베이스 백업
mysqldump -u root -p'onlyOpen12dbdb' kreadingdb > "$BACKUP_DIR/db_$DATE.sql"

# 7일 이상 된 백업 삭제
find "$BACKUP_DIR" -name "db_*.sql" -mtime +7 -delete

echo "백업 완료: $DATE"
