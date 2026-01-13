# 국민AI역량진흥문화원 홈페이지 요구사항 분석

**작성일**: 2025-12-28  
**기반 문서**: KACAI_홈페이지_설계서_v2.1_CMS제거본.md  
**분석자**: 아리 (AI Assistant)

---

## 📋 목차

1. [프로젝트 개요](#1-프로젝트-개요)
2. [핵심 기능 요구사항](#2-핵심-기능-요구사항)
3. [v2.1 추가 기능](#3-v21-추가-기능)
4. [기술 스택](#4-기술-스택)
5. [데이터베이스 요구사항](#5-데이터베이스-요구사항)
6. [사용자 권한 체계](#6-사용자-권한-체계)

---

## 1. 프로젝트 개요

### 1.1 프로젝트 정보
- **프로젝트명**: 국민AI역량진흥문화원 홈페이지 '아리'
- **도메인**: https://krcc.kiam.kr
- **유형**: 운영·관리 중심 정보형 홈페이지
- **특징**: CMS(콘텐츠 관리 시스템) 완전 제거본

### 1.2 프로젝트 목적
- 기존 CMS 제거 후 순수 코드 기반 홈페이지 구축
- 관리자 전용 백오피스를 통한 효율적인 콘텐츠 관리
- 법인 필수 정보 안정적 제공
- 외부 사용자는 정보 열람만 가능

### 1.3 사용자 유형
1. **일반 방문자** (비회원)
   - 홈페이지 열람
   - 공지사항, 행사 정보 확인
   - 문의하기

2. **회원** (가입 후)
   - 일반 방문자 + 댓글 작성
   - 파일 다운로드 (제한)
   - 마이페이지

3. **관리자** (4단계 권한)
   - 임시 관리자 (temp_admin)
   - 콘텐츠 관리자 (content_manager)
   - 슈퍼 관리자 (super_admin)
   - 최고 관리자 (owner)

---

## 2. 핵심 기능 요구사항

### 2.1 페이지 관리 (Page Management)
**우선순위**: 🔴 High

#### 요구사항
1. ✅ 관리자가 페이지를 생성/수정/삭제
2. ✅ 섹션 기반 페이지 구성
3. ✅ 컴포넌트 드래그 앤 드롭
4. ✅ 페이지 상태: 초안/검토중/공개/숨김
5. ✅ 휴지통 기능 (30일 자동 삭제)
6. ✅ 검토 워크플로우

#### 주요 컴포넌트
- 텍스트 블록
- 이미지 (단일/갤러리)
- 비디오 (YouTube/업로드)
- 버튼/링크
- 구분선
- 아코디언 (FAQ)
- 탭
- 표(Table)

#### 페이지 종류
- 정적 페이지: 법인 소개, 비전/미션, 오시는 길
- 동적 페이지: 공지사항, 행사, 자료실
- 법정 페이지: 개인정보처리방침, 이용약관

---

### 2.2 게시판 시스템 (Board/Post)
**우선순위**: 🔴 High

#### 공지사항 게시판
- 제목, 내용, 첨부파일
- 공지 고정 (상단 고정)
- 조회수
- 댓글 (선택적)
- 파일 다운로드 (회원 전용)

#### 행사 게시판
- 행사명, 일시, 장소
- 신청 마감일
- 참가비
- 모집 인원
- 신청 폼 (선택)
- 행사 종료 후 자동 숨김

#### 자료실
- 분류별 필터링
- 파일 다운로드
- 다운로드 횟수 표시
- 회원 전용

---

### 2.3 배너 관리
**우선순위**: 🟡 Medium

#### 배너 유형
1. **메인 배너** (홈페이지 상단)
   - 슬라이드 형식
   - 자동 재생
   - 이미지 + 텍스트 + 링크

2. **팝업 배너**
   - 페이지 로딩 시 표시
   - "오늘 하루 보지 않기"
   - 시작/종료 일시 설정

3. **사이드 배너**
   - 우측 사이드바
   - 고정 위치

#### 배너 설정
- 표시 기간 (시작일/종료일)
- 노출 위치
- 우선순위 (순서)
- 클릭 링크 (내부/외부)
- 새 창 열기 옵션

---

### 2.4 메뉴 관리
**우선순위**: 🔴 High

#### 메뉴 위치
- 헤더 메뉴 (주 메뉴)
- 푸터 메뉴
- 사이드바 메뉴 (선택)

#### 메뉴 구조
- 1차 메뉴 (최대 7개 권장)
- 2차 메뉴 (서브 메뉴)
- 드롭다운 지원
- 메가 메뉴 (향후)

#### 메뉴 타입
1. **일반 링크**: URL 직접 입력
2. **페이지 연결**: 내부 페이지 선택
3. **게시판**: 공지사항/행사/자료실
4. **외부 링크**: 새 창 열기

#### 보호 메뉴 (v2.1)
- 법인 소개
- 공시/투명경영
- 후원하기
- 개인정보처리방침
- **삭제 불가 설정**

---

### 2.5 사용자 관리
**우선순위**: 🔴 High

#### 회원 가입/로그인
- 이메일 기반 가입
- 소셜 로그인 (선택)
- 이메일 인증
- 비밀번호 찾기

#### 회원 정보
- 이름, 이메일, 전화번호
- 소속 기관 (선택)
- 직책 (선택)
- 관심 분야

#### 마이페이지
- 내 정보 수정
- 비밀번호 변경
- 작성 댓글 목록
- 다운로드 이력
- 회원 탈퇴

---

### 2.6 권한 관리
**우선순위**: 🔴 High

#### 권한 레벨 (4단계)
1. **임시 관리자** (temp_admin)
   - 페이지 생성/수정 (초안만)
   - 검토 요청
   - 권한 만료: 7일 (자동)

2. **콘텐츠 관리자** (content_manager)
   - 페이지 공개/숨김
   - 게시글 관리
   - 댓글 관리
   - 배너 관리

3. **슈퍼 관리자** (super_admin)
   - 콘텐츠 관리자 + 회원 관리
   - 권한 부여 (temp_admin, content_manager)
   - 사이트 설정

4. **최고 관리자** (owner)
   - 모든 권한
   - 슈퍼 관리자 권한 부여
   - 시스템 설정

#### 권한 제어
- 페이지별 접근 제어
- 기능별 권한 분리
- 권한 만료 설정 (임시 권한)
- 권한 히스토리 로깅

---

### 2.7 파일 관리
**우선순위**: 🟡 Medium

#### 파일 업로드
- 이미지: JPG, PNG, WebP (최대 5MB)
- 문서: PDF, DOCX, XLSX (최대 20MB)
- 비디오: MP4 (최대 100MB, 또는 YouTube)

#### 파일 저장소
- 로컬 스토리지 (기본)
- AWS S3 (옵션)
- 썸네일 자동 생성
- 파일명 자동 정리

#### 이미지 최적화
- WebP 변환
- 리사이징
- 압축

---

### 2.8 검색 기능
**우선순위**: 🟢 Low

#### 통합 검색
- 페이지 제목/내용
- 게시글 제목/내용
- 태그
- 작성자

#### 검색 옵션
- 전체 검색
- 카테고리별 검색
- 기간 필터
- 정렬 (최신순/조회순)

---

### 2.9 SEO 최적화
**우선순위**: 🟡 Medium

#### 메타 태그
- 페이지별 Title
- Description
- Keywords
- OG 태그 (소셜 공유)

#### URL 구조
- Clean URL
- Slug 자동 생성
- 리다이렉트 관리

#### Sitemap
- XML Sitemap 자동 생성
- robots.txt

---

### 2.10 분석/통계
**우선순위**: 🟢 Low

#### 기본 통계
- 페이지 조회수
- 게시글 조회수
- 파일 다운로드 수
- 회원 가입 추이

#### 대시보드
- 오늘의 방문자
- 주간/월간 통계
- 인기 페이지 Top 10
- 최근 댓글

#### 외부 분석
- Google Analytics 연동
- Naver Analytics 연동

---

## 3. v2.1 추가 기능

### 3.1 임시 미리보기 URL 시스템
**우선순위**: 🔴 High

#### 기능 설명
- 비공개 페이지를 외부인에게 안전하게 공유
- 토큰 기반 인증 (로그인 불필요)
- 24시간 자동 만료
- 접근 로그 추적

#### 사용 시나리오
1. 이사장 승인 요청
   - 관리자가 페이지 작성 → 미리보기 링크 생성
   - 카카오톡으로 이사장에게 전달
   - 이사장이 직접 확인 후 피드백

2. 외부 검토자 공유
   - 자문위원, 협력 기관에게 공유
   - 시간 제한으로 보안 유지

#### 기술 요구사항
- `preview_tokens` 테이블
- `preview_access_logs` 테이블
- SHA256 해시 토큰
- 조회수 제한 옵션
- 수동 취소 기능
- Cron 정리 작업 (만료된 토큰)

---

### 3.2 관리자 알림 시스템
**우선순위**: 🟡 Medium

#### 알림 유형
1. **검토 요청** (🔴 High)
   - 임시 관리자가 검토 요청 시
   - 이메일 발송

2. **만료 예정** (🟡 Medium)
   - 배너/행사 3일 전
   - 이메일 발송

3. **권한 만료** (🟡 Medium)
   - 임시 권한 만료 1일 전
   - 이메일 발송

4. **복원 알림** (🟢 Low)
   - 휴지통에서 복원 시

5. **삭제 알림** (🔴 High)
   - 중요 리소스 삭제 시
   - 이메일 발송

6. **승인 완료** (🟢 Low)
   - 검토 승인/거부 시

#### 알림 채널
- 관리자 대시보드 (실시간)
- 이메일
- (향후) Slack, 카카오톡

#### 기술 요구사항
- `notifications` 테이블
- `notification_preferences` 테이블
- 이메일 템플릿
- 읽음/안 읽음 처리
- 30초 폴링 또는 WebSocket

---

### 3.3 고정 메뉴 보호 시스템
**우선순위**: 🟢 Low

#### 보호 대상 메뉴
- 법인 소개
- 공시/투명경영
- 후원하기
- 개인정보처리방침

#### 보호 기능
- 삭제 버튼 비활성화
- 순서 변경 불가
- 최고 관리자만 보호 설정/해제
- UI에 🔒 표시

#### 기술 요구사항
- `menus.is_protected` 필드
- `menus.protection_reason` 필드
- 보호 Seeder
- 백엔드 검증 로직

---

## 4. 기술 스택

### 4.1 프론트엔드
- **프레임워크**: Next.js 14 (App Router)
- **언어**: TypeScript
- **스타일링**: Tailwind CSS
- **상태 관리**: React Context API / Zustand
- **폼 라이브러리**: React Hook Form
- **HTTP 클라이언트**: Axios
- **UI 컴포넌트**: Shadcn UI (추천)

### 4.2 백엔드
- **런타임**: Node.js 20+
- **프레임워크**: Express.js
- **언어**: TypeScript
- **ORM**: Prisma 또는 TypeORM
- **인증**: JWT + Refresh Token
- **파일 업로드**: Multer
- **이메일**: Nodemailer
- **스케줄러**: node-cron

### 4.3 데이터베이스
- **DBMS**: MySQL 8.0 (MariaDB)
- **연결**: 기존 kreadingdb 활용
- **마이그레이션**: Prisma Migrate

### 4.4 인프라
- **웹 서버**: Apache 2.4
- **프로세스 관리**: PM2
- **도메인**: https://krcc.kiam.kr
- **SSL**: Wildcard (*.kiam.kr)
- **포트**: 3007 (Next.js)

### 4.5 개발 도구
- **버전 관리**: Git
- **코드 포맷터**: Prettier
- **린터**: ESLint
- **테스트**: Jest + React Testing Library
- **API 문서**: Swagger / OpenAPI

---

## 5. 데이터베이스 요구사항

### 5.1 핵심 테이블 (필수)

#### users (사용자)
```sql
CREATE TABLE users (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    organization VARCHAR(255),
    position VARCHAR(100),
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

#### roles (권한)
```sql
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,  -- temp_admin, content_manager, super_admin, owner
    display_name VARCHAR(100),
    description TEXT
);
```

#### user_roles (사용자-권한 매핑)
```sql
CREATE TABLE user_roles (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    role_id INT NOT NULL,
    granted_by BIGINT,
    expires_at TIMESTAMP NULL,  -- 임시 권한 만료
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (role_id) REFERENCES roles(id),
    FOREIGN KEY (granted_by) REFERENCES users(id)
);
```

#### pages (페이지)
```sql
CREATE TABLE pages (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    status ENUM('draft', 'review', 'published', 'hidden') DEFAULT 'draft',
    meta_title VARCHAR(255),
    meta_description TEXT,
    meta_keywords TEXT,
    view_count INT DEFAULT 0,
    created_by BIGINT NOT NULL,
    reviewed_by BIGINT NULL,
    published_at TIMESTAMP NULL,
    deleted_at TIMESTAMP NULL,  -- Soft delete
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id),
    FOREIGN KEY (reviewed_by) REFERENCES users(id)
);
```

#### page_sections (페이지 섹션)
```sql
CREATE TABLE page_sections (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    page_id BIGINT NOT NULL,
    display_order INT NOT NULL,
    background_color VARCHAR(20),
    padding VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (page_id) REFERENCES pages(id) ON DELETE CASCADE
);
```

#### section_components (섹션 컴포넌트)
```sql
CREATE TABLE section_components (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    section_id BIGINT NOT NULL,
    component_type VARCHAR(50) NOT NULL,  -- text, image, video, button, etc.
    content JSON NOT NULL,  -- 컴포넌트별 데이터
    display_order INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (section_id) REFERENCES page_sections(id) ON DELETE CASCADE
);
```

#### posts (게시글)
```sql
CREATE TABLE posts (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    board_type VARCHAR(50) NOT NULL,  -- notice, event, download
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    category VARCHAR(100),
    is_pinned BOOLEAN DEFAULT FALSE,
    view_count INT DEFAULT 0,
    download_count INT DEFAULT 0,
    event_date DATE NULL,
    event_location VARCHAR(255),
    registration_deadline DATE NULL,
    status ENUM('draft', 'published', 'hidden') DEFAULT 'draft',
    published_at TIMESTAMP NULL,
    author_id BIGINT NOT NULL,
    deleted_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_id) REFERENCES users(id)
);
```

#### post_attachments (첨부파일)
```sql
CREATE TABLE post_attachments (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    post_id BIGINT NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size BIGINT NOT NULL,
    mime_type VARCHAR(100),
    download_count INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);
```

#### comments (댓글)
```sql
CREATE TABLE comments (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    post_id BIGINT NOT NULL,
    user_id BIGINT NOT NULL,
    content TEXT NOT NULL,
    is_hidden BOOLEAN DEFAULT FALSE,
    deleted_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

#### menus (메뉴)
```sql
CREATE TABLE menus (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    parent_id BIGINT NULL,
    location VARCHAR(50) NOT NULL,  -- header, footer
    label VARCHAR(100) NOT NULL,
    url VARCHAR(500),
    page_id BIGINT NULL,
    target VARCHAR(20) DEFAULT '_self',  -- _self, _blank
    display_order INT NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    is_protected BOOLEAN DEFAULT FALSE,  -- v2.1
    protection_reason VARCHAR(255),  -- v2.1
    protected_by BIGINT NULL,  -- v2.1
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (parent_id) REFERENCES menus(id) ON DELETE CASCADE,
    FOREIGN KEY (page_id) REFERENCES pages(id),
    FOREIGN KEY (protected_by) REFERENCES users(id)
);
```

#### banners (배너)
```sql
CREATE TABLE banners (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    banner_type VARCHAR(50) NOT NULL,  -- main, popup, side
    image_url VARCHAR(500) NOT NULL,
    link_url VARCHAR(500),
    link_target VARCHAR(20) DEFAULT '_self',
    display_order INT NOT NULL,
    display_start_at TIMESTAMP NOT NULL,
    display_end_at TIMESTAMP NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    click_count INT DEFAULT 0,
    created_by BIGINT NOT NULL,
    deleted_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);
```

### 5.2 v2.1 추가 테이블

#### preview_tokens (미리보기 토큰)
```sql
CREATE TABLE preview_tokens (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    resource_type ENUM('page', 'post', 'banner') NOT NULL,
    resource_id BIGINT NOT NULL,
    token VARCHAR(64) UNIQUE NOT NULL,
    expires_at TIMESTAMP NOT NULL,
    max_views INT NULL,
    view_count INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    is_revoked BOOLEAN DEFAULT FALSE,
    created_by BIGINT NOT NULL,
    created_for VARCHAR(255),
    last_accessed_at TIMESTAMP NULL,
    last_accessed_ip VARCHAR(45) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (created_by) REFERENCES users(id)
);
```

#### preview_access_logs (미리보기 접근 로그)
```sql
CREATE TABLE preview_access_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    preview_token_id BIGINT NOT NULL,
    accessed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    user_agent TEXT,
    access_granted BOOLEAN DEFAULT TRUE,
    deny_reason VARCHAR(255),
    FOREIGN KEY (preview_token_id) REFERENCES preview_tokens(id) ON DELETE CASCADE
);
```

#### notifications (알림)
```sql
CREATE TABLE notifications (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    related_type VARCHAR(100),
    related_id BIGINT,
    action_url VARCHAR(500),
    action_text VARCHAR(100),
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    read_at TIMESTAMP NULL,
    is_read BOOLEAN DEFAULT FALSE,
    email_sent BOOLEAN DEFAULT FALSE,
    email_sent_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

#### notification_preferences (알림 설정)
```sql
CREATE TABLE notification_preferences (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT NOT NULL UNIQUE,
    notify_review_requested BOOLEAN DEFAULT TRUE,
    notify_expiring_soon BOOLEAN DEFAULT TRUE,
    notify_permission_expiring BOOLEAN DEFAULT TRUE,
    notify_resource_restored BOOLEAN DEFAULT FALSE,
    notify_resource_deleted BOOLEAN DEFAULT TRUE,
    email_review_requested BOOLEAN DEFAULT TRUE,
    email_expiring_soon BOOLEAN DEFAULT TRUE,
    email_permission_expiring BOOLEAN DEFAULT TRUE,
    email_resource_deleted BOOLEAN DEFAULT TRUE,
    enable_daily_digest BOOLEAN DEFAULT FALSE,
    daily_digest_time TIME DEFAULT '09:00:00',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

---

## 6. 사용자 권한 체계

### 6.1 권한 매트릭스

| 기능 | 일반 회원 | temp_admin | content_manager | super_admin | owner |
|------|-----------|------------|-----------------|-------------|-------|
| **페이지** |
| 페이지 열람 | ✅ | ✅ | ✅ | ✅ | ✅ |
| 페이지 생성 (초안) | ❌ | ✅ | ✅ | ✅ | ✅ |
| 페이지 수정 (본인) | ❌ | ✅ | ✅ | ✅ | ✅ |
| 페이지 수정 (타인) | ❌ | ❌ | ✅ | ✅ | ✅ |
| 페이지 공개/숨김 | ❌ | ❌ | ✅ | ✅ | ✅ |
| 페이지 삭제 | ❌ | ❌ | ✅ | ✅ | ✅ |
| 검토 요청 | ❌ | ✅ | ✅ | ✅ | ✅ |
| 검토 승인/거부 | ❌ | ❌ | ✅ | ✅ | ✅ |
| **게시판** |
| 게시글 작성 | ❌ | ✅ | ✅ | ✅ | ✅ |
| 게시글 수정 (본인) | ❌ | ✅ | ✅ | ✅ | ✅ |
| 게시글 수정 (타인) | ❌ | ❌ | ✅ | ✅ | ✅ |
| 게시글 삭제 | ❌ | ❌ | ✅ | ✅ | ✅ |
| 댓글 작성 | ✅ | ✅ | ✅ | ✅ | ✅ |
| 댓글 삭제 (본인) | ✅ | ✅ | ✅ | ✅ | ✅ |
| 댓글 삭제 (타인) | ❌ | ❌ | ✅ | ✅ | ✅ |
| **배너** |
| 배너 생성 | ❌ | ❌ | ✅ | ✅ | ✅ |
| 배너 수정 | ❌ | ❌ | ✅ | ✅ | ✅ |
| 배너 삭제 | ❌ | ❌ | ✅ | ✅ | ✅ |
| **메뉴** |
| 메뉴 생성 | ❌ | ❌ | ✅ | ✅ | ✅ |
| 메뉴 수정 | ❌ | ❌ | ✅ | ✅ | ✅ |
| 메뉴 삭제 (일반) | ❌ | ❌ | ✅ | ✅ | ✅ |
| 메뉴 삭제 (보호) | ❌ | ❌ | ❌ | ❌ | ✅ |
| 메뉴 보호 설정 | ❌ | ❌ | ❌ | ❌ | ✅ |
| **사용자** |
| 회원 목록 조회 | ❌ | ❌ | ❌ | ✅ | ✅ |
| 회원 정보 수정 | ❌ | ❌ | ❌ | ✅ | ✅ |
| 권한 부여 (temp) | ❌ | ❌ | ❌ | ✅ | ✅ |
| 권한 부여 (content) | ❌ | ❌ | ❌ | ✅ | ✅ |
| 권한 부여 (super) | ❌ | ❌ | ❌ | ❌ | ✅ |
| **시스템** |
| 사이트 설정 | ❌ | ❌ | ❌ | ✅ | ✅ |
| 휴지통 관리 | ❌ | ❌ | ✅ | ✅ | ✅ |
| 알림 설정 | ❌ | ✅ | ✅ | ✅ | ✅ |
| 미리보기 링크 생성 | ❌ | ✅ | ✅ | ✅ | ✅ |

### 6.2 권한 제약 조건

#### 임시 관리자 (temp_admin)
- **권한 기간**: 7일 (자동 만료)
- **제한 사항**:
  - 페이지 공개 불가 (초안만)
  - 타인 콘텐츠 수정 불가
  - 배너 관리 불가
  - 메뉴 관리 불가
- **알림**:
  - 만료 1일 전 알림
  - 만료 시 자동 해제

#### 콘텐츠 관리자 (content_manager)
- **권한 기간**: 무제한 (최고 관리자가 해제 전까지)
- **제한 사항**:
  - 회원 관리 불가
  - 사이트 설정 불가
  - 보호된 메뉴 삭제 불가
- **추가 권한**:
  - 모든 콘텐츠 수정 가능
  - 검토 승인 권한

#### 슈퍼 관리자 (super_admin)
- **권한 기간**: 무제한
- **제한 사항**:
  - 슈퍼 관리자 권한 부여 불가
  - 보호된 메뉴 삭제 불가
- **추가 권한**:
  - 회원 관리
  - 사이트 설정
  - 임시/콘텐츠 관리자 권한 부여

#### 최고 관리자 (owner)
- **권한 기간**: 무제한
- **제한 사항**: 없음
- **추가 권한**:
  - 모든 권한
  - 슈퍼 관리자 권한 부여
  - 보호된 메뉴 관리
  - 시스템 설정

---

## 7. 기능 요구사항 상세 (20개 이상)

### 7.1 페이지 관리
1. ✅ 페이지 생성/수정/삭제
2. ✅ 섹션 기반 구조
3. ✅ 컴포넌트 드래그 앤 드롭
4. ✅ 페이지 상태 관리 (초안/검토/공개/숨김)
5. ✅ 검토 워크플로우
6. ✅ 휴지통 기능 (30일 보관)

### 7.2 게시판
7. ✅ 공지사항 게시판
8. ✅ 행사 게시판 (신청 기능 포함)
9. ✅ 자료실 (파일 다운로드)
10. ✅ 댓글 시스템
11. ✅ 게시글 고정 (공지 상단)
12. ✅ 조회수 카운팅

### 7.3 배너 관리
13. ✅ 메인 배너 (슬라이드)
14. ✅ 팝업 배너
15. ✅ 사이드 배너
16. ✅ 배너 기간 설정
17. ✅ 배너 클릭 추적

### 7.4 메뉴 관리
18. ✅ 헤더/푸터 메뉴
19. ✅ 2단계 메뉴 (드롭다운)
20. ✅ 메뉴 순서 변경 (드래그)
21. ✅ 보호된 메뉴 (v2.1)

### 7.5 사용자 관리
22. ✅ 회원 가입/로그인
23. ✅ 이메일 인증
24. ✅ 비밀번호 찾기
25. ✅ 마이페이지
26. ✅ 4단계 권한 시스템

### 7.6 파일 관리
27. ✅ 이미지/문서 업로드
28. ✅ 파일 다운로드 (회원 전용)
29. ✅ 이미지 최적화 (WebP)
30. ✅ 썸네일 자동 생성

### 7.7 SEO 및 분석
31. ✅ 메타 태그 관리
32. ✅ Clean URL (Slug)
33. ✅ XML Sitemap 자동 생성
34. ✅ 조회수 통계

### 7.8 v2.1 추가 기능
35. ✅ 임시 미리보기 URL (토큰 기반)
36. ✅ 관리자 알림 시스템 (6가지 유형)
37. ✅ 이메일 알림
38. ✅ 고정 메뉴 보호

### 7.9 기타 기능
39. ✅ 검색 기능
40. ✅ 대시보드 통계
41. ✅ 휴지통 관리
42. ✅ Cron 작업 (만료 처리)

---

## 8. 비기능 요구사항

### 8.1 성능
- 페이지 로딩 시간: 2초 이내
- 이미지 최적화: WebP, 리사이징
- 데이터베이스 인덱싱
- 캐싱 전략 (Redis, 선택)

### 8.2 보안
- HTTPS 필수
- SQL Injection 방지 (Prepared Statement)
- XSS 방지 (입력 검증)
- CSRF 토큰
- JWT 인증
- 비밀번호 해싱 (bcrypt)
- 파일 업로드 검증

### 8.3 접근성
- WCAG 2.1 AA 준수
- 키보드 네비게이션
- 스크린 리더 지원
- 대체 텍스트 (이미지)

### 8.4 반응형
- 모바일 최적화
- 태블릿 지원
- 브레이크포인트: 320px, 768px, 1024px, 1280px

### 8.5 브라우저 지원
- Chrome (최신 2버전)
- Firefox (최신 2버전)
- Safari (최신 2버전)
- Edge (최신 2버전)

### 8.6 유지보수성
- TypeScript 사용
- 코드 주석
- API 문서화
- 테스트 커버리지 70% 이상

---

## 9. 프로젝트 일정

### 9.1 Phase 1: 설계 및 요구사항 (1주)
- 설계 문서 분석 ✅
- 메뉴 구조도 작성
- 페이지 목록 작성
- 기능 요구사항 추출

### 9.2 Phase 2: 개발 환경 세팅 (1주)
- Next.js 프로젝트 구조 재정비
- 데이터베이스 스키마 작성
- 백엔드 API 구조 설계
- 공통 컴포넌트 개발

### 9.3 Phase 3: 핵심 기능 개발 (3주)
- Week 1: 페이지 관리, 메뉴 관리
- Week 2: 게시판, 댓글
- Week 3: 배너, 사용자 관리

### 9.4 Phase 4: v2.1 추가 기능 (1주)
- 미리보기 URL 시스템
- 알림 시스템
- 고정 메뉴 보호

### 9.5 Phase 5: 테스트 및 최적화 (2주)
- 단위 테스트
- 통합 테스트
- 성능 최적화
- SEO 최적화
- 보안 점검
- 최종 배포

**총 예상 기간**: 8주 (2개월)  
**예상 완료일**: 2026년 2월 28일

---

## 10. 다음 단계

### 10.1 즉시 진행
- ✅ 설계 문서 분석 완료
- ⏳ PPT 콘텐츠 추출
- ⏳ 메뉴 구조도 작성
- ⏳ 페이지 목록 작성

### 10.2 이번 주 내
- 데이터베이스 스키마 작성
- 와이어프레임 작성
- Phase 1 완료 리포트

### 10.3 다음 주
- Phase 2 시작: 개발 환경 세팅
- Next.js 프로젝트 구조 재정비
- API 구조 설계

---

**문서 작성 완료!** 📄  
**작성일**: 2025-12-28  
**버전**: 1.0
