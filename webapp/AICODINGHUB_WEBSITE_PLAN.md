# 🏢 한국AI코딩허브협회 공식 웹사이트 기획서

**작성일**: 2025-12-14  
**작성자**: 아리 (AI Developer Assistant)  
**요청자**: 조은님  
**프로젝트명**: 한국AI코딩허브협회 공식 웹사이트

---

## 📋 목차

1. [프로젝트 개요](#1-프로젝트-개요)
2. [서버 및 기술 환경](#2-서버-및-기술-환경)
3. [사이트 구조 및 메뉴](#3-사이트-구조-및-메뉴)
4. [데이터베이스 설계](#4-데이터베이스-설계)
5. [주요 기능 명세](#5-주요-기능-명세)
6. [UI/UX 디자인 컨셉](#6-uiux-디자인-컨셉)
7. [페이지별 상세 기획](#7-페이지별-상세-기획)
8. [허브플랫폼 통합 전략](#8-허브플랫폼-통합-전략)
9. [개발 일정 및 단계](#9-개발-일정-및-단계)
10. [보안 및 운영](#10-보안-및-운영)

---

## 1. 프로젝트 개요

### 1-1. 프로젝트 배경

**한국AI코딩허브협회**는 AI코딩 교육, 개발자, 기업의 실제 수요, 프로젝트 수행, 수익 정산을 하나의 'AI코딩 허브플랫폼'으로 연결하는 플랫폼 기반 거버넌스 협회입니다.

### 1-2. 웹사이트 목적

1. **협회 공식 홍보 채널**
   - 협회 소개 및 비전 전달
   - 사업 내용 및 활동 공유
   - 회원 모집 및 참여 유도

2. **허브플랫폼 게이트웨이**
   - 개발자/기업/교육기관 등록
   - 프로젝트 매칭 시스템 연동
   - 회원 관리 및 커뮤니티

3. **정보 제공 및 소통**
   - AI코딩 페스티벌 공지
   - 뉴스 및 공지사항
   - 교육/인증 정보

### 1-3. 핵심 가치

- **연결(Connection)**: 사람, 프로젝트, 수익을 연결
- **실전(Execution)**: 실제 결과물과 성과 중심
- **개방(Openness)**: 누구나 참여 가능
- **공정(Fairness)**: 투명한 시스템
- **확장(Scalability)**: 지속 성장 가능

---

## 2. 서버 및 기술 환경

### 2-1. 서버 정보

```
호스트 서버: Rocky Linux 9.7
웹 서버: Nginx + Apache httpd
PHP 버전: PHP 8.x (권장)
Node.js: v23.11.0
Python: 3.9.23
```

### 2-2. 사이트 정보

```
도메인: open.kiam.kr
소스 경로: /var/www/open/aicodinghub
데이터베이스: korea_aihub
SSL 인증서: /var/www/kiam_ssl/
- ssl.crt
- privkey_nopass.pem
- chain_all_ssl.crt
```

### 2-3. 기술 스택

#### Frontend
```
- HTML5, CSS3, JavaScript (ES6+)
- React.js (SPA 영역)
- Tailwind CSS (스타일링)
- jQuery (레거시 호환)
```

#### Backend
```
- PHP 8.x (Laravel 또는 순수 PHP)
- Node.js (API 서버, 선택)
- RESTful API
```

#### Database
```
- MySQL 8.x
- 데이터베이스명: korea_aihub
```

#### Additional Tools
```
- Git (버전 관리)
- Nginx (웹 서버)
- Let's Encrypt (SSL)
- PM2 (Node.js 프로세스 관리)
```

---

## 3. 사이트 구조 및 메뉴

### 3-1. 메인 메뉴 구조

```
🏠 홈
├─ 메인 페이지
└─ 협회 소개 비디오

📘 협회 소개
├─ 협회 개요
│  ├─ 협회 소개
│  ├─ 비전 및 미션
│  └─ 핵심 가치
├─ 설립 목적
├─ 조직 구성
│  ├─ 조직도
│  ├─ 임원진
│  └─ 각 본부 소개
└─ 연혁

🎯 사업 안내
├─ 주요 사업
│  ├─ AI코딩 허브플랫폼
│  ├─ 교육-실전-수익 연계
│  ├─ 프로젝트 중개
│  ├─ 기업 협력
│  └─ 표준·인증
├─ AI코딩 페스티벌
│  ├─ 페스티벌 소개
│  ├─ 참가 신청
│  └─ 지난 행사
└─ 교육 프로그램
   ├─ 교육 과정
   ├─ 인증 제도
   └─ 강사 등록

💼 허브플랫폼
├─ 플랫폼 소개
├─ 개발자 등록
│  ├─ 개인 개발자
│  ├─ 팀 등록
│  └─ 센터 등록
├─ 기업 등록
│  ├─ 프로젝트 등록
│  ├─ 개발자 찾기
│  └─ 멤버십 신청
├─ 교육기관 등록
└─ 프로젝트 매칭
   ├─ 진행 중 프로젝트
   ├─ 완료 프로젝트
   └─ 프로젝트 등록

👥 회원
├─ 회원 가입
│  ├─ 개인 회원
│  ├─ 단체 회원
│  └─ 파트너 회원
├─ 로그인
├─ 마이페이지
│  ├─ 내 정보
│  ├─ 프로젝트 이력
│  ├─ 포트폴리오
│  └─ 인증/등급
└─ 회원 혜택

📢 소식·참여
├─ 공지사항
├─ 뉴스
├─ 보도자료
├─ 이벤트
├─ 성공 사례
└─ 갤러리

💬 커뮤니티
├─ Q&A
├─ 자유게시판
├─ 스터디 모집
└─ 프로젝트 팀 모집

📞 문의·참여
├─ 회원 가입 문의
├─ 프로젝트 문의
├─ 협력 제안
├─ 지부/센터 개설
└─ FAQ
```

### 3-2. 사용자 유형별 메뉴

#### 개인 개발자
- 회원가입 → 역량 등록 → 프로젝트 매칭 → 포트폴리오 관리

#### 기업
- 회원가입 → 프로젝트 등록 → 개발자 매칭 → 계약 관리

#### 교육기관
- 파트너 등록 → 교육과정 등록 → 수료생 연동 → 성과 관리

#### 일반 방문자
- 협회 소개 → 사업 안내 → 페스티벌 정보 → 회원 가입

---

## 4. 데이터베이스 설계

### 4-1. 주요 테이블 구조

#### 회원 관리

```sql
-- 회원 기본 정보
CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    member_type ENUM('individual', 'team', 'company', 'education') NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    status ENUM('active', 'pending', 'suspended') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_member_type (member_type)
);

-- 개인 개발자 프로필
CREATE TABLE developer_profiles (
    profile_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    skills JSON,
    experience_years INT,
    portfolio_url VARCHAR(255),
    github_url VARCHAR(255),
    level ENUM('beginner', 'intermediate', 'advanced', 'expert') DEFAULT 'beginner',
    certification JSON,
    bio TEXT,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    INDEX idx_member_id (member_id),
    INDEX idx_level (level)
);

-- 기업 프로필
CREATE TABLE company_profiles (
    profile_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    company_name VARCHAR(200) NOT NULL,
    business_number VARCHAR(50),
    industry VARCHAR(100),
    company_size ENUM('startup', 'small', 'medium', 'large'),
    website VARCHAR(255),
    description TEXT,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    INDEX idx_member_id (member_id)
);

-- 팀 정보
CREATE TABLE teams (
    team_id INT AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(100) NOT NULL,
    leader_member_id INT NOT NULL,
    description TEXT,
    team_size INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (leader_member_id) REFERENCES members(member_id),
    INDEX idx_leader (leader_member_id)
);

-- 팀 멤버
CREATE TABLE team_members (
    team_member_id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    member_id INT NOT NULL,
    role VARCHAR(50),
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    UNIQUE KEY unique_team_member (team_id, member_id)
);
```

#### 프로젝트 관리

```sql
-- 프로젝트
CREATE TABLE projects (
    project_id INT AUTO_INCREMENT PRIMARY KEY,
    company_member_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    budget DECIMAL(15, 2),
    start_date DATE,
    end_date DATE,
    status ENUM('open', 'in_progress', 'completed', 'cancelled') DEFAULT 'open',
    required_skills JSON,
    difficulty ENUM('easy', 'medium', 'hard', 'expert') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (company_member_id) REFERENCES members(member_id),
    INDEX idx_status (status),
    INDEX idx_company (company_member_id)
);

-- 프로젝트 매칭
CREATE TABLE project_matches (
    match_id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    developer_member_id INT,
    team_id INT,
    match_score DECIMAL(5, 2),
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    matched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
    FOREIGN KEY (developer_member_id) REFERENCES members(member_id),
    FOREIGN KEY (team_id) REFERENCES teams(team_id),
    INDEX idx_project (project_id),
    INDEX idx_status (status)
);

-- 프로젝트 진행 상황
CREATE TABLE project_progress (
    progress_id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    milestone VARCHAR(200),
    description TEXT,
    completion_rate INT DEFAULT 0,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE
);
```

#### 교육 및 인증

```sql
-- 교육 과정
CREATE TABLE courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(200) NOT NULL,
    provider_member_id INT,
    description TEXT,
    duration_hours INT,
    level ENUM('beginner', 'intermediate', 'advanced'),
    certification_available BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (provider_member_id) REFERENCES members(member_id),
    INDEX idx_provider (provider_member_id)
);

-- 수료 정보
CREATE TABLE course_completions (
    completion_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    member_id INT NOT NULL,
    completed_at DATE,
    certificate_number VARCHAR(50),
    score INT,
    FOREIGN KEY (course_id) REFERENCES courses(course_id),
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    UNIQUE KEY unique_completion (course_id, member_id)
);

-- 인증 및 등급
CREATE TABLE certifications (
    cert_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    cert_type ENUM('developer', 'instructor', 'team', 'center'),
    cert_level VARCHAR(50),
    issued_date DATE,
    expiry_date DATE,
    cert_number VARCHAR(100) UNIQUE,
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    INDEX idx_member (member_id),
    INDEX idx_type (cert_type)
);
```

#### 페스티벌 및 이벤트

```sql
-- 페스티벌/이벤트
CREATE TABLE festivals (
    festival_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    event_date DATE,
    location VARCHAR(200),
    capacity INT,
    registration_start DATE,
    registration_end DATE,
    status ENUM('upcoming', 'open', 'closed', 'completed') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_date (event_date)
);

-- 페스티벌 참가 신청
CREATE TABLE festival_registrations (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    festival_id INT NOT NULL,
    member_id INT NOT NULL,
    participant_type ENUM('individual', 'team', 'company'),
    team_id INT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (festival_id) REFERENCES festivals(festival_id),
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    FOREIGN KEY (team_id) REFERENCES teams(team_id),
    UNIQUE KEY unique_registration (festival_id, member_id)
);
```

#### 게시판 및 커뮤니티

```sql
-- 게시판
CREATE TABLE boards (
    board_id INT AUTO_INCREMENT PRIMARY KEY,
    board_type ENUM('notice', 'news', 'qna', 'free', 'project_recruit', 'study'),
    title VARCHAR(200) NOT NULL,
    content TEXT,
    author_member_id INT NOT NULL,
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    status ENUM('active', 'hidden', 'deleted') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_member_id) REFERENCES members(member_id),
    INDEX idx_board_type (board_type),
    INDEX idx_author (author_member_id),
    INDEX idx_created (created_at)
);

-- 댓글
CREATE TABLE comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    board_id INT NOT NULL,
    author_member_id INT NOT NULL,
    content TEXT,
    parent_comment_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (board_id) REFERENCES boards(board_id) ON DELETE CASCADE,
    FOREIGN KEY (author_member_id) REFERENCES members(member_id),
    FOREIGN KEY (parent_comment_id) REFERENCES comments(comment_id),
    INDEX idx_board (board_id)
);
```

---

## 5. 주요 기능 명세

### 5-1. 회원 가입 및 로그인

#### 기능 설명
- 다양한 회원 유형별 맞춤 가입
- 이메일 인증
- 소셜 로그인 (선택)

#### 세부 기능
1. **개인 회원 가입**
   - 기본 정보 입력
   - 개발자 역량 선택
   - 포트폴리오 업로드

2. **기업 회원 가입**
   - 사업자 정보 입력
   - 인증 서류 업로드
   - 프로젝트 요구사항 입력

3. **교육기관 가입**
   - 기관 정보 입력
   - 인증 서류
   - 교육과정 정보

#### API 엔드포인트
```
POST /api/auth/register
POST /api/auth/login
POST /api/auth/logout
GET /api/auth/verify-email
POST /api/auth/forgot-password
POST /api/auth/reset-password
```

### 5-2. 프로젝트 매칭 시스템

#### 기능 설명
- AI 기반 자동 매칭
- 역량/경험 기반 추천
- 프로젝트 진행 관리

#### 매칭 알고리즘
```
매칭 점수 = 
  기술 스택 일치도 (40%) +
  경험 수준 (25%) +
  프로젝트 이력 (20%) +
  평가 점수 (15%)
```

#### 세부 기능
1. **기업 측**
   - 프로젝트 등록
   - 요구 역량 설정
   - 추천 개발자 목록 확인
   - 매칭 요청

2. **개발자 측**
   - 프로젝트 검색
   - 지원하기
   - 매칭 수락/거절
   - 진행 상황 업데이트

#### API 엔드포인트
```
POST /api/projects/create
GET /api/projects/list
GET /api/projects/{id}
POST /api/projects/{id}/apply
POST /api/projects/{id}/match
GET /api/projects/{id}/candidates
PUT /api/projects/{id}/status
```

### 5-3. 포트폴리오 관리

#### 기능 설명
- 프로젝트 이력 자동 누적
- 포트폴리오 생성 도구
- 공개/비공개 설정

#### 세부 기능
- 프로젝트 카드 생성
- 기술 스택 태그
- 성과물 링크
- 이미지/동영상 업로드

### 5-4. 교육-실전 연계

#### 기능 설명
- 수료생 자동 연동
- 실전 프로젝트 추천
- 진로 경로 제시

#### 세부 기능
1. **교육기관**
   - 수료생 명단 업로드
   - 역량 데이터 입력
   - 플랫폼 자동 등록

2. **수료생**
   - 자동 회원 생성
   - 초보자 프로젝트 추천
   - 멘토링 연결

### 5-5. 페스티벌 운영

#### 기능 설명
- 온라인 참가 신청
- 팀 등록
- 과제 제출
- 실시간 투표/평가

#### 세부 기능
- 일정 및 장소 안내
- 참가자 관리
- 해커톤 과제 제공
- 우수팀 시상

### 5-6. 인증 및 등급 시스템

#### 기능 설명
- 협회 공식 인증 발급
- 등급별 혜택 차등
- 지속적 역량 관리

#### 등급 체계
```
Level 1: 입문 (Beginner)
Level 2: 초급 (Junior)
Level 3: 중급 (Intermediate)
Level 4: 고급 (Advanced)
Level 5: 전문가 (Expert)
```

---

## 6. UI/UX 디자인 컨셉

### 6-1. 디자인 철학

**"연결의 허브, 신뢰의 플랫폼"**

- 전문성과 신뢰감
- 현대적이고 깔끔한 디자인
- 직관적인 사용자 경험
- 모바일 퍼스트

### 6-2. 컬러 스킴

#### 메인 컬러
```css
--primary-color: #0066FF;      /* 신뢰, 전문성 (파랑) */
--secondary-color: #00C896;    /* 성장, 연결 (초록) */
--accent-color: #FF6B35;       /* 열정, 액션 (주황) */
--dark-color: #1A1A2E;         /* 안정감 (다크 네이비) */
--light-color: #F8F9FA;        /* 배경 (라이트 그레이) */
```

#### 상태 컬러
```css
--success-color: #28A745;
--warning-color: #FFC107;
--danger-color: #DC3545;
--info-color: #17A2B8;
```

### 6-3. 타이포그래피

```css
/* 한글 */
font-family: 'Noto Sans KR', 'Malgun Gothic', sans-serif;

/* 영문/숫자 */
font-family: 'Inter', 'Roboto', sans-serif;

/* 코드 */
font-family: 'JetBrains Mono', 'Fira Code', monospace;
```

### 6-4. 레이아웃 원칙

1. **1200px 중심 레이아웃**
   - 최대 너비: 1200px
   - 여백: 좌우 각 20px

2. **모바일 반응형**
   - 768px 이하: 모바일
   - 769px ~ 1024px: 태블릿
   - 1025px 이상: 데스크톱

3. **그리드 시스템**
   - 12컬럼 그리드
   - 16px gutter

### 6-5. 주요 UI 컴포넌트

#### 버튼
```css
.btn-primary {
  background: linear-gradient(135deg, #0066FF, #0052CC);
  color: white;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: 600;
}

.btn-secondary {
  background: white;
  color: #0066FF;
  border: 2px solid #0066FF;
}
```

#### 카드
```css
.card {
  background: white;
  border-radius: 12px;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  padding: 24px;
  transition: transform 0.3s, box-shadow 0.3s;
}

.card:hover {
  transform: translateY(-4px);
  box-shadow: 0 4px 16px rgba(0,0,0,0.15);
}
```

---

## 7. 페이지별 상세 기획

### 7-1. 메인 페이지 (/)

#### 섹션 구성

**① 히어로 섹션**
```
[배경: 그라데이션 + 파티클 애니메이션]

"AI코딩으로 일하고, 연결되고, 수익을 만드는
대한민국 AI코딩 허브 생태계의 중심"

[CTA 버튼]
- 회원 가입하기
- 플랫폼 둘러보기
- 페스티벌 보기

[통계 카운터]
회원수: 1,234명 | 프로젝트: 567개 | 수익 창출: ₩123M
```

**② 협회 소개 섹션**
```
- 3단 컬럼: 연결 / 실전 / 공정
- 각 가치별 아이콘 + 설명
- "자세히 보기" 버튼
```

**③ 주요 사업 섹션**
```
[탭 메뉴]
- 허브플랫폼
- 교육 연계
- 프로젝트 매칭
- 페스티벌
- 인증 제도

각 탭별 설명 + 이미지
```

**④ 성공 사례 섹션**
```
[슬라이더 형태]
- 개발자 성공 사례 3개
- 기업 성공 사례 3개
- 각 사례별: 사진 + 이름 + 한줄 소감
```

**⑤ 최신 소식**
```
- 공지사항 3개
- 페스티벌 예정 1개
- 성공 사례 1개
```

**⑥ 회원 유형별 CTA**
```
[3개 카드]
개인 개발자 | 기업 | 교육기관
각각의 혜택 + 가입하기 버튼
```

### 7-2. 협회 소개 페이지

#### /about/overview
```
- 협회 정의
- 설립 배경
- 비전 및 미션
- 핵심 가치 5가지 상세 설명
```

#### /about/organization
```
- 조직도 (인터랙티브)
- 각 본부 클릭 시 상세 설명
- 임원진 소개 (사진 + 이력)
```

#### /about/history
```
- 타임라인 형태
- 주요 연혁
- 마일스톤
```

### 7-3. 허브플랫폼 페이지

#### /platform/overview
```
- 플랫폼 소개 영상
- 플랫폼 구조 다이어그램
- 주요 기능 소개
```

#### /platform/developer
```
[개발자 등록 페이지]
- 기본 정보 입력
- 역량 선택 (멀티 셀렉트)
- 경력 입력
- 포트폴리오 업로드
- 깃허브 연동
```

#### /platform/company
```
[기업 등록 페이지]
- 회사 정보 입력
- 사업자 등록증 업로드
- 프로젝트 요구사항 입력
- 희망 예산 범위
```

#### /platform/projects
```
[프로젝트 목록]
- 필터: 상태, 예산, 기술스택, 난이도
- 정렬: 최신순, 예산순, 마감임박순
- 카드 형태 리스트
  - 제목
  - 기업명
  - 예산
  - 마감일
  - 필요 스킬
  - [지원하기] 버튼
```

#### /platform/projects/{id}
```
[프로젝트 상세]
- 프로젝트 정보
- 상세 요구사항
- 기업 정보
- 유사 프로젝트
- 추천 개발자 (기업만 보임)
- [지원하기] / [매칭 요청] 버튼
```

### 7-4. 마이페이지

#### /mypage/dashboard
```
[대시보드]
- 내 정보 요약
- 진행중인 프로젝트
- 최근 활동
- 수익 현황 (개발자)
- 지출 현황 (기업)
```

#### /mypage/profile
```
[프로필 관리]
- 기본 정보 수정
- 비밀번호 변경
- 역량 업데이트
- 인증 정보
```

#### /mypage/projects
```
[내 프로젝트]
탭:
- 진행중
- 완료
- 취소
- 지원 대기중

각 프로젝트 카드:
- 제목
- 상태
- 진행률
- [상세보기] 버튼
```

#### /mypage/portfolio
```
[포트폴리오]
- 프로젝트 카드 그리드
- 추가하기 버튼
- 편집 모드
- 공개/비공개 토글
```

### 7-5. 페스티벌 페이지

#### /festival
```
[메인]
- 다음 페스티벌 D-day
- 큰 비주얼 이미지
- 일시, 장소, 정원
- [신청하기] 버튼
```

#### /festival/apply
```
[참가 신청]
- 참가자 유형 선택
- 개인/팀 정보
- 참가 목적
- 포트폴리오 (선택)
- 제출하기
```

#### /festival/past
```
[지난 행사]
- 그리드 형태
- 각 행사별 사진 + 날짜
- 클릭 시 상세 (사진, 수상자 등)
```

### 7-6. 게시판 페이지

#### /board/notice
```
[공지사항]
- 상단 고정 게시물
- 리스트 (제목, 작성자, 날짜, 조회수)
- 페이지네이션
```

#### /board/{type}/{id}
```
[게시물 상세]
- 제목
- 작성자 정보
- 작성일
- 조회수
- 내용
- 첨부파일
- 댓글
- 이전글/다음글
```

---

## 8. 허브플랫폼 통합 전략

### 8-1. 통합 아키텍처

```
[공식 웹사이트] ←→ [허브플랫폼 API] ←→ [데이터베이스]
       ↓                    ↓                   ↓
   홍보/안내           중개/매칭            회원/프로젝트
```

### 8-2. API 설계 원칙

#### RESTful API 구조
```
GET    /api/v1/members          # 회원 목록
POST   /api/v1/members          # 회원 등록
GET    /api/v1/members/{id}     # 회원 상세
PUT    /api/v1/members/{id}     # 회원 수정
DELETE /api/v1/members/{id}     # 회원 삭제
```

#### 인증 방식
```
JWT (JSON Web Token)
- Access Token (15분)
- Refresh Token (7일)
```

#### 응답 형식
```json
{
  "success": true,
  "message": "Success message",
  "data": {
    // 응답 데이터
  },
  "timestamp": "2025-12-14T12:34:56Z"
}
```

### 8-3. 실시간 통신

#### WebSocket 활용
```
- 프로젝트 매칭 알림
- 채팅 (개발자 ↔ 기업)
- 실시간 프로젝트 진행 상황
```

---

## 9. 개발 일정 및 단계

### 9-1. Phase 1: 기반 구축 (2주)

**주요 작업**
- [x] 서버 환경 설정
- [ ] 데이터베이스 스키마 생성
- [ ] Nginx 설정 및 도메인 연결
- [ ] SSL 인증서 적용
- [ ] 기본 폴더 구조 생성
- [ ] Git 저장소 초기화

**결과물**
- 개발 환경 완료
- 데이터베이스 준비 완료
- 도메인 접속 가능

### 9-2. Phase 2: 핵심 기능 개발 (4주)

**Week 1-2: 회원 시스템**
- 회원가입/로그인
- 회원 유형별 프로필
- 이메일 인증
- 마이페이지 기본

**Week 3-4: 플랫폼 핵심**
- 프로젝트 등록
- 프로젝트 목록/상세
- 개발자 검색
- 간단한 매칭 로직

### 9-3. Phase 3: 확장 기능 개발 (4주)

**Week 1-2: 커뮤니티**
- 게시판 구현
- 댓글 시스템
- 파일 업로드
- 검색 기능

**Week 3-4: 페스티벌**
- 페스티벌 페이지
- 참가 신청 폼
- 관리자 승인 시스템
- 이메일 알림

### 9-4. Phase 4: 고도화 (2주)

**주요 작업**
- AI 기반 매칭 알고리즘
- 실시간 알림
- 포트폴리오 빌더
- 성능 최적화
- 보안 강화

### 9-5. Phase 5: 테스트 및 오픈 (1주)

**주요 작업**
- 통합 테스트
- 부하 테스트
- 보안 점검
- 베타 오픈
- 피드백 수집

**총 개발 기간: 약 3개월**

---

## 10. 보안 및 운영

### 10-1. 보안 체크리스트

#### 인증 및 권한
- [ ] 비밀번호 암호화 (bcrypt)
- [ ] JWT 토큰 관리
- [ ] 세션 보안
- [ ] CSRF 방어
- [ ] XSS 방어
- [ ] SQL Injection 방어

#### 데이터 보안
- [ ] 개인정보 암호화
- [ ] 파일 업로드 검증
- [ ] API Rate Limiting
- [ ] IP 기반 접근 제어

#### 인프라 보안
- [ ] HTTPS 강제
- [ ] 방화벽 설정
- [ ] 정기 백업
- [ ] 로그 모니터링

### 10-2. 백업 전략

#### 데이터베이스
```bash
# 일일 백업 (자동화)
0 2 * * * mysqldump -u root -p korea_aihub > /backup/korea_aihub_$(date +\%Y\%m\%d).sql

# 백업 보관 주기
- 일일 백업: 7일
- 주간 백업: 4주
- 월간 백업: 12개월
```

#### 파일 시스템
```bash
# 소스 코드: Git
# 업로드 파일: 클라우드 스토리지 (선택)
```

### 10-3. 모니터링

#### 서버 모니터링
- CPU/메모리 사용률
- 디스크 사용량
- 네트워크 트래픽
- 서비스 상태

#### 애플리케이션 모니터링
- 응답 시간
- 에러 로그
- 사용자 활동
- API 호출 통계

#### 도구
```
- Nginx 로그 분석
- MySQL 슬로우 쿼리 로그
- 커스텀 대시보드
```

### 10-4. 운영 매뉴얼

#### 일일 체크리스트
- [ ] 서버 상태 확인
- [ ] 에러 로그 확인
- [ ] 백업 확인
- [ ] 신규 회원 승인
- [ ] 프로젝트 문의 응대

#### 주간 체크리스트
- [ ] 보안 업데이트
- [ ] 데이터베이스 최적화
- [ ] 통계 리포트 생성
- [ ] 콘텐츠 업데이트

---

## 📋 부록

### A. 필요한 외부 서비스

#### 이메일 발송
```
- SMTP 서버 (Gmail, AWS SES 등)
- 용도: 회원가입 인증, 알림
```

#### 파일 스토리지
```
- 로컬 저장소 or
- AWS S3, Cloudflare R2
- 용도: 프로필 사진, 포트폴리오, 첨부파일
```

#### 지도 API (선택)
```
- 카카오 맵 or 네이버 지도
- 용도: 페스티벌 장소 표시
```

### B. 개발 환경 설정

#### 로컬 개발 환경
```bash
# 1. 저장소 클론
git clone [repository-url] /var/www/open/aicodinghub

# 2. 의존성 설치
cd /var/www/open/aicodinghub
npm install  # Frontend
composer install  # Backend (if using PHP framework)

# 3. 환경 변수 설정
cp .env.example .env
# .env 파일 수정

# 4. 데이터베이스 생성
mysql -u root -p
CREATE DATABASE korea_aihub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 5. 마이그레이션 실행
php artisan migrate  # Laravel
# or
mysql -u root -p korea_aihub < database/schema.sql

# 6. 개발 서버 실행
npm run dev
```

### C. Nginx 설정 예시

```nginx
server {
    listen 80;
    listen [::]:80;
    server_name open.kiam.kr;
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name open.kiam.kr;

    ssl_certificate /var/www/kiam_ssl/ssl.crt;
    ssl_certificate_key /var/www/kiam_ssl/privkey_nopass.pem;
    ssl_trusted_certificate /var/www/kiam_ssl/chain_all_ssl.crt;

    ssl_protocols TLSv1.2 TLSv1.3;
    ssl_ciphers HIGH:!aNULL:!MD5;
    ssl_prefer_server_ciphers on;

    root /var/www/open/aicodinghub/public;
    index index.php index.html index.htm;

    client_max_body_size 50M;

    access_log /var/log/nginx/aicodinghub-access.log;
    error_log /var/log/nginx/aicodinghub-error.log;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/run/php-fpm/www.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~* \.(js|css|png|jpg|jpeg|gif|ico|svg|woff|woff2|ttf|eot)$ {
        expires 30d;
        add_header Cache-Control "public, immutable";
    }

    location /api {
        proxy_pass http://localhost:3000;  # Node.js API
        proxy_http_version 1.1;
        proxy_set_header Upgrade $http_upgrade;
        proxy_set_header Connection 'upgrade';
        proxy_set_header Host $host;
        proxy_cache_bypass $http_upgrade;
    }
}
```

### D. 환경 변수 (.env) 예시

```env
# Application
APP_NAME="한국AI코딩허브협회"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://open.kiam.kr

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=korea_aihub
DB_USERNAME=root
DB_PASSWORD=your_password

# JWT
JWT_SECRET=your_jwt_secret_key
JWT_TTL=15  # minutes

# Email
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your_email@gmail.com
MAIL_PASSWORD=your_app_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@open.kiam.kr
MAIL_FROM_NAME="${APP_NAME}"

# File Storage
STORAGE_DRIVER=local  # or s3
AWS_ACCESS_KEY_ID=
AWS_SECRET_ACCESS_KEY=
AWS_DEFAULT_REGION=
AWS_BUCKET=

# API Keys
KAKAO_MAP_API_KEY=
NAVER_MAP_CLIENT_ID=
```

---

## ✅ 최종 체크리스트

### 시작 전 확인사항
- [ ] 서버 접근 권한 확보
- [ ] 데이터베이스 생성 권한 확보
- [ ] 도메인 DNS 설정 완료
- [ ] SSL 인증서 준비 완료
- [ ] 협회 로고 및 브랜딩 자료 준비
- [ ] 초기 콘텐츠 (소개, 비전 등) 준비

### 개발 시작 시
- [ ] Git 저장소 생성
- [ ] 프로젝트 구조 생성
- [ ] 데이터베이스 스키마 생성
- [ ] 기본 API 엔드포인트 구현
- [ ] 인증 시스템 구현

### 런칭 전
- [ ] 전체 기능 테스트
- [ ] 보안 점검
- [ ] 성능 최적화
- [ ] 백업 시스템 구축
- [ ] 모니터링 도구 설정
- [ ] 운영 매뉴얼 작성

---

## 🎯 다음 단계

조은님, 이제 다음 단계로 진행할 수 있어요:

1. **즉시 시작 가능**
   - 데이터베이스 생성
   - 프로젝트 폴더 구조 생성
   - Nginx 설정
   - 기본 페이지 제작

2. **추가 논의 필요**
   - 디자인 시안 확인
   - 브랜딩 자료 (로고, 컬러)
   - 초기 콘텐츠
   - 예산 및 일정

3. **우선순위 선택**
   - Phase 1부터 순차적으로?
   - 특정 기능 우선 개발?

**아리가 바로 시작할 수 있어요! 어떻게 진행할까요?** 🚀

---

**기획서 작성: 완료** ✅  
**작성자: 아리 for 조은님**  
**날짜: 2025-12-14**
