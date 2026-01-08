# 내폰으로 문자인증 서비스 설계서

**프로젝트명**: 내폰으로 문자인증 (가칭)  
**작성일**: 2026-01-05  
**버전**: 4.0.0 (KIAM 회원 시스템 완전 통합)  
**작성자**: 온리원연구소

---

## 📋 목차

1. [프로젝트 개요](#1-프로젝트-개요)
2. [비즈니스 모델](#2-비즈니스-모델)
3. [요금제 설계](#3-요금제-설계) ⭐ **카운팅 정책 포함**
4. [시스템 아키텍처](#4-시스템-아키텍처)
5. [메인 사이트 구성](#5-메인-사이트-구성)
6. [데이터베이스 설계](#6-데이터베이스-설계) ⭐ **KIAM 통합 + 카운팅**
   - 6.1 KIAM 회원 시스템 통합 ⭐ **NEW!**
   - 6.2 ERD (Entity Relationship Diagram)
   - 6.3 KIAM 회원 시스템 통합 구현 ⭐ **NEW!**
   - 6.4 카운팅 로직 상세 설계
7. [API 설계](#7-api-설계)
8. [고객사 연동 예시](#8-고객사-연동-예시)
9. [UI/UX 설계](#9-uiux-설계)
10. [결제 시스템](#10-결제-시스템)
11. [모니터링 및 알림](#11-모니터링-및-알림)
12. [개발 단계](#12-개발-단계)
13. [추가 비즈니스 아이디어](#13-추가-비즈니스-아이디어)
14. [보안 및 규정 준수](#14-보안-및-규정-준수)
15. [마일스톤 및 목표](#15-마일스톤-및-목표)
16. [예산 및 비용](#16-예산-및-비용)
17. [FAQ](#17-faq)
18. [개발 환경 구성](#18-개발-환경-구성) ⭐ **NEW!**
19. [배포 전략 (krcc → 아이엠 서버)](#19-배포-전략) ⭐ **NEW!**
20. [Apache 설정 가이드](#20-apache-설정-가이드) ⭐ **NEW!**
21. [자동화 스크립트](#21-자동화-스크립트) ⭐ **NEW!**

---

## 1. 프로젝트 개요

### 1.1 서비스 개요

**목적**: 온리원연구소의 휴대폰 인증 시스템을 SaaS(Software as a Service) 형태로 제공하여, 다른 웹사이트들이 API를 통해 손쉽게 휴대폰 인증 기능을 사용할 수 있도록 함

**핵심 가치**:
- 간편한 연동: API 키만으로 즉시 사용 가능
- 비용 효율적: 별도 SMS 서비스 계약 불필요
- 안정적 운영: 검증된 KIAM 인프라 활용
- 유연한 요금제: 사용량에 따른 합리적 과금

### 1.2 서비스 플로우

```
1. 고객사 회원가입 및 휴대폰 번호 등록
   ↓
2. API 키 발급 (32자리 고유 키)
   ↓
3. 고객사 웹사이트에 API 키 적용
   ↓
4. 고객사 사용자가 인증 요청
   ↓
5. 우리 API 서버가 요청 받음
   ↓
6. 고객사 등록 휴대폰으로 SMS 발송
   ↓
7. 사용자가 인증번호 입력
   ↓
8. 우리 API 서버에서 검증
   ↓
9. 검증 결과 반환
   ↓
10. 사용량 집계 및 과금
```

---

## 2. 비즈니스 모델

### 2.1 핵심 비즈니스 로직

**고객사 관리자의 휴대폰으로 인증번호 발송**:
- 고객사가 자신의 휴대폰 번호를 등록
- 고객사 사이트의 모든 인증 요청이 등록된 휴대폰으로 전송
- 고객사는 발송 통계 및 관리 가능

**수익 모델**:
- 기본료: 휴대폰당 월 10,000원
- 추가료: 한도 초과 시 건당 과금 (옵션)
- 프리미엄 기능: 추가 기능별 과금

### 2.2 타겟 고객

**주요 타겟**:
- 중소형 쇼핑몰
- 스타트업 웹 서비스
- 커뮤니티 사이트
- 교육 플랫폼
- 예약 시스템

**고객 니즈**:
- 간편한 휴대폰 인증 필요
- SMS 서비스 별도 계약 부담
- 적은 발송량으로 인한 비효율
- 빠른 구축 필요

---

## 3. 요금제 설계

### 3.1 기본 정책 (중요!)

**KIAM SMS 서비스 정책** (이 조건들이 핵심입니다!):

1. **일일 발송 한도**: 
   - 휴대폰 1개당 **하루 150건** 발송 가능
   - **서로 다른 사람**에게 보낸 건수만 카운트

2. **동일인 재발송 정책**:
   - 같은 휴대폰 번호에게 **한달에 4회까지 무료**
   - 5회째부터 새로운 사람으로 카운트
   - 예: A라는 사람이 한달에 3번 인증 → 0건 카운트
   - 예: A라는 사람이 한달에 5번 인증 → 1건 카운트

3. **월간 무료 한도**:
   - 휴대폰 1개당 **서로 다른 사람 2,000명까지 무료**
   - 2,001명부터 건당 과금 시작

4. **실제 사용 예시**:
   ```
   Day 1:  150명 발송 (누적: 150명)
   Day 2:  150명 발송 (누적: 300명)
   Day 3:  150명 발송 (누적: 450명)
   ...
   Day 13: 150명 발송 (누적: 1,950명) ← 아직 무료!
   Day 14: 50명 발송 (누적: 2,000명) ← 무료 한도 도달!
   Day 14: 1명 발송 (누적: 2,001명) ← 과금 시작!
   ```

5. **자동 폰 전환 로직**:
   - 첫 번째 폰이 월 2,000명 도달 → 자동으로 두 번째 폰 사용
   - 두 번째 폰도 2,000명 도달 → 세 번째 폰 사용
   - 모든 폰이 한도 도달 → 과금 또는 발송 대기

**과금 방식**:
- 기본료: 휴대폰 1개당 월 10,000원
- 추가료: 2,000명 초과 시 건당 100원 (옵션)

### 3.2 요금제 상세

| 플랜 | 휴대폰 수 | 일일 한도 | 월 무료 인원 | 예상 발송일 | 월 비용 | 권장 대상 |
|------|-----------|-----------|--------------|-------------|---------|-----------|
| **Free** | 0개 | 50명(총) | 50명 (체험) | - | 무료 | 체험 사용자 |
| **Basic** | 1개 | 150명/일 | 2,000명 | ~13일 | 10,000원 | 소규모 사이트 |
| **Standard** | 2개 | 300명/일 | 4,000명 | ~26일 | 20,000원 | 중소형 사이트 |
| **Professional** | 5개 | 750명/일 | 10,000명 | 전월 가능 | 50,000원 | 중견 사이트 |
| **Enterprise** | 10개+ | 1,500명/일+ | 20,000명+ | 전월 가능 | 100,000원+ | 대형 사이트 |

**요금제 계산 예시**:

**Basic 플랜 (1개 폰, 10,000원/월)**:
```
- 하루 최대 150명 발송 가능
- 월 2,000명까지 무료
- 150명 × 13일 = 1,950명 (무료)
- 14일째 50명까지 무료 (총 2,000명)
- 이후 추가 발송 불가 또는 건당 100원 과금
```

**Standard 플랜 (2개 폰, 20,000원/월)**:
```
- 폰1: 하루 150명 → 13일간 1,950명 (무료)
- 폰1: 14일째 50명 → 총 2,000명 도달 (한도 도달!)
- 폰2: 자동 전환 → 14일째부터 폰2 사용 시작
- 폰2: 하루 150명 → 13일간 1,950명 (무료)
- 폰2: 27일째 50명 → 총 4,000명 발송 완료
- 월 총 4,000명까지 무료 발송 가능!
```

**Professional 플랜 (5개 폰, 50,000원/월)**:
```
- 5개 폰 순환 사용
- 월 총 10,000명까지 무료
- 전체 월 기간 동안 지속적 발송 가능
```

### 3.3 추가 옵션

**한도 초과 시**:
- Option 1: 자동 휴대폰 순환 (다음 휴대폰으로 발송)
- Option 2: 다음날까지 대기
- Option 3: 건당 과금 (100원/건)

**프리미엄 기능** (추가 비용):
- 커스텀 발신번호: +10,000원/월
- 템플릿 커스터마이징: +5,000원/월
- 우선 발송: +20,000원/월
- 전담 지원: +50,000원/월

---

## 4. 시스템 아키텍처

### 4.1 전체 시스템 구조

```
┌─────────────────────────────────────────────────────────┐
│         내폰으로 문자인증 서비스 (메인 사이트)             │
│         https://mysms-auth.kr (가칭)                     │
│         - Next.js 14 (Frontend)                          │
│         - Node.js (Backend API)                          │
│         - MySQL (Database)                               │
└─────────────────────────────────────────────────────────┘
                        ↓
        ┌───────────────┴───────────────┐
        │                               │
   [회원 관리 시스템]            [API 게이트웨이]
        │                               │
   - 회원가입/로그인            - 인증 요청 처리
   - 휴대폰 등록                - Rate Limiting
   - API 키 발급                - 요청 검증
   - 요금제 관리                - 로그 기록
   - 결제 처리                  - 에러 처리
        │                               │
        └───────────────┬───────────────┘
                        ↓
            ┌───────────────────────┐
            │   KIAM SMS 시스템     │
            │  (기존 인프라 활용)    │
            │  - /ajax/check_sms.php│
            │  - Cafe24 SMS         │
            └───────────────────────┘
                        ↓
            ┌───────────────────────┐
            │  고객사 웹사이트들     │
            │  (API 키로 연동)      │
            │  - 쇼핑몰             │
            │  - 커뮤니티           │
            │  - 예약 시스템        │
            └───────────────────────┘
```

### 4.2 기술 스택

**프론트엔드**:
- Next.js 14 (App Router)
- TypeScript
- Tailwind CSS
- React Query (상태 관리)

**백엔드**:
- Node.js / Express
- TypeScript
- MySQL (데이터베이스)
- Redis (캐시 & 세션)

**인프라**:
- KIAM 서버 (SMS 발송)
- PM2 (프로세스 관리)
- Apache (웹 서버) ⭐ **Nginx 사용 안 함!**

**외부 서비스**:
- PG사 (결제)
- 이메일 서비스 (알림)
- 로그 분석 도구

---

## 5. 메인 사이트 구성

### 5.1 페이지 구조

```
/ (홈페이지)
├── /about - 서비스 소개
├── /features - 주요 기능
├── /pricing - 요금제 안내
├── /how-it-works - 사용 방법
├── /faq - 자주 묻는 질문
└── /contact - 문의하기

/auth
├── /register - 회원가입
├── /login - 로그인
├── /forgot-password - 비밀번호 찾기
└── /reset-password - 비밀번호 재설정

/dashboard (로그인 필요)
├── / - 대시보드 홈
├── /phones - 휴대폰 관리
│   ├── /add - 휴대폰 추가
│   ├── /[id] - 휴대폰 상세
│   └── /[id]/edit - 휴대폰 수정
├── /api-keys - API 키 관리
│   ├── /create - API 키 생성
│   └── /[id] - API 키 상세
├── /statistics - 통계
│   ├── /overview - 전체 현황
│   ├── /daily - 일별 통계
│   └── /monthly - 월별 통계
├── /subscription - 구독 관리
│   ├── /plans - 요금제 변경
│   └── /billing - 결제 내역
└── /settings - 설정
    ├── /profile - 프로필
    ├── /notifications - 알림 설정
    └── /security - 보안 설정

/docs (문서)
├── /getting-started - 시작하기
├── /api-reference - API 문서
│   ├── /send - 인증번호 발송
│   ├── /verify - 인증번호 확인
│   └── /errors - 에러 코드
├── /sdks - SDK/라이브러리
│   ├── /javascript
│   ├── /php
│   ├── /python
│   └── /nodejs
└── /examples - 예제 코드
```

### 5.2 핵심 페이지 기능

**홈페이지** (`/`):
- 히어로 섹션 (서비스 소개)
- 주요 기능 3가지
- 요금제 비교표
- 고객 후기
- CTA (무료 시작하기)

**대시보드** (`/dashboard`):
- 실시간 사용 현황
- 오늘/이번달 발송 통계
- 등록된 휴대폰 목록
- API 키 정보
- 최근 발송 로그

**휴대폰 관리** (`/dashboard/phones`):
- 휴대폰 목록
- 휴대폰 추가 (인증 필요)
- 일일 한도 설정
- 활성/비활성 토글
- 발송 통계

**API 키 관리** (`/dashboard/api-keys`):
- API 키 생성
- API 키 재발급
- 사용 로그 조회
- 문서 바로가기

---

## 6. 데이터베이스 설계

### 6.1 KIAM 회원 시스템 통합 ⭐ **중요!**

**통합 전략**: mysms-auth 회원가입 시 KIAM 회원으로도 자동 등록

```
┌─────────────────────────────────────────────────────────┐
│              KIAM DB (kiam)                             │
│         기존 KIAM 회원 시스템                            │
├─────────────────────────────────────────────────────────┤
│  Gn_Member (KIAM 통합 회원 테이블)                       │
│    ├─ mem_id (회원 ID)                                  │
│    ├─ mem_email (이메일)                                │
│    ├─ mem_pass (비밀번호)                               │
│    ├─ mem_name (이름)                                   │
│    ├─ mem_phone (연락처)                                │
│    ├─ mem_type (회원 유형) ← 'sms_api' 추가!            │
│    ├─ service_type (서비스 구분)                         │
│    └─ mem_add_datetime (가입일)                         │
└─────────────────────────────────────────────────────────┘
                          ↕ (외래키 연결)
┌─────────────────────────────────────────────────────────┐
│           mysms_auth DB (mysms_auth)                    │
│         API 서비스 전용 데이터                           │
├─────────────────────────────────────────────────────────┤
│  users (API 회원)                                       │
│    ├─ id                                                │
│    ├─ kiam_mem_id (FK → kiam.Gn_Member.mem_id) ⭐       │
│    ├─ email                                             │
│    └─ ...                                               │
│                                                         │
│  phone_numbers, api_keys, subscriptions, ...            │
└─────────────────────────────────────────────────────────┘
```

**통합 회원가입 프로세스**:

```javascript
// 1단계: KIAM DB에 회원 생성
INSERT INTO kiam.Gn_Member (
  mem_email, mem_pass, mem_name, mem_phone, 
  mem_type, service_type
) VALUES (
  'user@example.com', 
  '$hashed_password',
  '홍길동',
  '010-1234-5678',
  'sms_api',      -- ⭐ API 서비스 회원 구분
  1               -- 일반 회원
);

// 2단계: mysms_auth DB에 회원 생성 (KIAM 회원 ID와 연결)
INSERT INTO mysms_auth.users (
  kiam_mem_id,    -- ⭐ KIAM 회원 ID 저장
  email,
  password,
  name,
  company
) VALUES (
  123,            -- KIAM에서 생성된 mem_id
  'user@example.com',
  '$hashed_password',
  '홍길동',
  '온리원연구소'
);

// 3단계: Free 플랜 자동 생성
INSERT INTO mysms_auth.subscriptions (...) VALUES (...);
```

**통합 로그인 프로세스**:

```javascript
// mysms-auth 로그인
1. mysms_auth.users 에서 사용자 조회
2. 비밀번호 확인
3. kiam.Gn_Member 에서 KIAM 회원 확인 (kiam_mem_id)
4. 세션 생성 (양쪽 DB 정보 포함)
5. 로그인 완료

// 결과: KIAM 관리자 페이지에서 확인 가능!
```

**통합의 이점**:
- ✅ KIAM 관리자가 모든 고객 확인 가능
- ✅ 통합 통계 및 리포트
- ✅ 통합 과금 시스템
- ✅ SSO (Single Sign-On) 가능
- ✅ KIAM SMS 시스템과 완벽 연동

### 6.2 ERD (Entity Relationship Diagram)

```
[KIAM DB: kiam]
  Gn_Member (KIAM 회원)
      ↕ (mem_id 연결)
[mysms_auth DB: mysms_auth]
  users (API 회원) ← kiam_mem_id
    ├─ phone_numbers (휴대폰)
    │   └─ sms_logs (발송 로그)
    ├─ api_keys (API 키)
    │   └─ sms_logs (발송 로그)
    ├─ subscriptions (구독)
    │   └─ payments (결제)
    └─ usage_stats (사용량 통계)
```

### 6.2 테이블 상세 설계

#### **KIAM 회원 테이블** (kiam.Gn_Member) - 기존 테이블

```sql
-- 기존 KIAM 회원 테이블 (수정 불필요)
-- 위치: kiam 데이터베이스
CREATE TABLE Gn_Member (
  mem_id INT PRIMARY KEY AUTO_INCREMENT COMMENT '회원 ID',
  mem_email VARCHAR(100) UNIQUE NOT NULL COMMENT '이메일',
  mem_pass VARCHAR(255) NOT NULL COMMENT '비밀번호 (해시)',
  mem_name VARCHAR(50) COMMENT '이름',
  mem_phone VARCHAR(20) COMMENT '휴대폰',
  mem_type VARCHAR(20) DEFAULT 'general' COMMENT '회원 유형 (general, sms_api 등)',
  service_type TINYINT DEFAULT 1 COMMENT '서비스 구분',
  mem_add_datetime DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '가입일',
  -- ... 기타 KIAM 필드들
  INDEX idx_mem_email (mem_email),
  INDEX idx_mem_type (mem_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='KIAM 통합 회원 (기존 테이블)';
```

**mysms-auth 회원가입 시**: `mem_type = 'sms_api'`로 구분하여 저장

#### **users** (mysms-auth 회원) - 신규 테이블

```sql
-- 위치: mysms_auth 데이터베이스
CREATE TABLE users (
  id BIGINT PRIMARY KEY AUTO_INCREMENT COMMENT '회원 ID',
  
  -- ⭐ KIAM 통합 필드 (중요!)
  kiam_mem_id INT NOT NULL COMMENT 'KIAM 회원 ID (FK → kiam.Gn_Member.mem_id)',
  
  -- 기본 정보
  email VARCHAR(255) UNIQUE NOT NULL COMMENT '이메일 (로그인 ID)',
  password VARCHAR(255) NOT NULL COMMENT '비밀번호 (해시)',
  name VARCHAR(100) NOT NULL COMMENT '이름',
  company VARCHAR(255) COMMENT '회사명',
  phone VARCHAR(20) COMMENT '연락처',
  
  -- 상태 관리
  status ENUM('active', 'suspended', 'deleted') DEFAULT 'active' COMMENT '상태',
  email_verified BOOLEAN DEFAULT FALSE COMMENT '이메일 인증 여부',
  email_verified_at TIMESTAMP NULL COMMENT '이메일 인증 시각',
  last_login_at TIMESTAMP NULL COMMENT '마지막 로그인',
  
  -- 타임스탬프
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '가입일',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
  
  -- 인덱스
  UNIQUE KEY uk_kiam_mem_id (kiam_mem_id),
  INDEX idx_email (email),
  INDEX idx_status (status),
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='API 서비스 회원 (KIAM 연동)';
```

**주요 변경점**:
- ✅ `kiam_mem_id` 필드 추가: KIAM 회원과 1:1 연결
- ✅ UNIQUE 제약: 한 KIAM 회원당 하나의 API 계정
- ✅ 회원가입 시 KIAM DB + mysms_auth DB 동시 생성
```

#### **phone_numbers** (등록된 휴대폰)

```sql
CREATE TABLE phone_numbers (
  id BIGINT PRIMARY KEY AUTO_INCREMENT COMMENT '휴대폰 ID',
  user_id BIGINT NOT NULL COMMENT '회원 ID',
  phone VARCHAR(20) NOT NULL COMMENT '휴대폰 번호',
  alias VARCHAR(100) COMMENT '별칭 (예: 회사폰, 개인폰)',
  daily_limit INT DEFAULT 150 COMMENT '일일 발송 한도 (서로 다른 사람)',
  monthly_limit INT DEFAULT 2000 COMMENT '월간 무료 한도 (서로 다른 사람)',
  
  -- 카운팅 필드 (중요!)
  today_unique_count INT DEFAULT 0 COMMENT '오늘 발송한 서로 다른 사람 수',
  month_unique_count INT DEFAULT 0 COMMENT '이번달 발송한 서로 다른 사람 수',
  month_total_count INT DEFAULT 0 COMMENT '이번달 총 발송 건수 (중복 포함)',
  
  -- 상태 필드
  status ENUM('active', 'inactive', 'limit_reached') DEFAULT 'active' COMMENT '상태',
  verified BOOLEAN DEFAULT FALSE COMMENT '인증 여부',
  verified_at TIMESTAMP NULL COMMENT '인증 완료 시각',
  last_used_at TIMESTAMP NULL COMMENT '마지막 사용 시각',
  last_reset_date DATE COMMENT '마지막 일일 카운트 리셋 날짜',
  month_reset_date DATE COMMENT '마지막 월간 카운트 리셋 날짜',
  
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '등록일',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id),
  INDEX idx_phone (phone),
  INDEX idx_status (status),
  INDEX idx_monthly_count (month_unique_count)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='등록된 휴대폰 (카운팅 포함)';
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='등록된 휴대폰';
```

#### **api_keys** (API 키)

```sql
CREATE TABLE api_keys (
  id BIGINT PRIMARY KEY AUTO_INCREMENT COMMENT 'API 키 ID',
  user_id BIGINT NOT NULL COMMENT '회원 ID',
  api_key VARCHAR(32) UNIQUE NOT NULL COMMENT 'API 키 (32자)',
  api_secret VARCHAR(64) NOT NULL COMMENT 'API Secret (64자)',
  name VARCHAR(100) COMMENT 'API 키 이름',
  domain VARCHAR(255) COMMENT '허용 도메인',
  status ENUM('active', 'inactive', 'revoked') DEFAULT 'active' COMMENT '상태',
  last_used_at TIMESTAMP NULL COMMENT '마지막 사용 시각',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
  expires_at TIMESTAMP NULL COMMENT '만료일',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  UNIQUE KEY uk_api_key (api_key),
  INDEX idx_user_id (user_id),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='API 키';
```

#### **sms_logs** (SMS 발송 로그)

```sql
CREATE TABLE sms_logs (
  id BIGINT PRIMARY KEY AUTO_INCREMENT COMMENT '로그 ID',
  user_id BIGINT NOT NULL COMMENT '회원 ID',
  api_key_id BIGINT NOT NULL COMMENT 'API 키 ID',
  phone_number_id BIGINT NOT NULL COMMENT '발송 휴대폰 ID',
  request_id VARCHAR(32) UNIQUE NOT NULL COMMENT '요청 ID',
  recipient_phone VARCHAR(20) NOT NULL COMMENT '수신자 휴대폰',
  verification_code VARCHAR(6) NOT NULL COMMENT '인증번호',
  status ENUM('sent', 'failed', 'expired', 'verified') DEFAULT 'sent' COMMENT '상태',
  verified_at TIMESTAMP NULL COMMENT '인증 완료 시각',
  ip_address VARCHAR(45) COMMENT '요청 IP',
  user_agent VARCHAR(255) COMMENT 'User Agent',
  error_message TEXT COMMENT '에러 메시지',
  sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '발송 시각',
  expires_at TIMESTAMP NOT NULL COMMENT '만료 시각 (발송 후 3분)',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (api_key_id) REFERENCES api_keys(id) ON DELETE CASCADE,
  FOREIGN KEY (phone_number_id) REFERENCES phone_numbers(id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id),
  INDEX idx_request_id (request_id),
  INDEX idx_sent_at (sent_at),
  INDEX idx_recipient (recipient_phone),
  INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='SMS 발송 로그';
```

#### **recipient_tracking** (수신자 추적 - 카운팅 핵심!)

```sql
CREATE TABLE recipient_tracking (
  id BIGINT PRIMARY KEY AUTO_INCREMENT COMMENT '추적 ID',
  user_id BIGINT NOT NULL COMMENT '회원 ID',
  phone_number_id BIGINT NOT NULL COMMENT '발송 휴대폰 ID',
  recipient_phone VARCHAR(20) NOT NULL COMMENT '수신자 휴대폰',
  month_year VARCHAR(7) NOT NULL COMMENT '월 (YYYY-MM)',
  
  -- 카운팅 필드 (핵심!)
  send_count INT DEFAULT 1 COMMENT '이번달 이 번호로 발송한 총 횟수',
  is_unique BOOLEAN DEFAULT TRUE COMMENT '서로 다른 사람 여부 (4회 초과 시 FALSE)',
  
  first_sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '첫 발송 시각',
  last_sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '마지막 발송 시각',
  
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (phone_number_id) REFERENCES phone_numbers(id) ON DELETE CASCADE,
  UNIQUE KEY uk_recipient_month (user_id, phone_number_id, recipient_phone, month_year),
  INDEX idx_user_phone (user_id, phone_number_id),
  INDEX idx_month_year (month_year),
  INDEX idx_is_unique (is_unique)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='수신자별 발송 추적 (동일인 4회 체크용)';
```

**recipient_tracking 테이블 사용 예시**:
```sql
-- 사용자 A에게 첫 발송
INSERT INTO recipient_tracking 
  (user_id, phone_number_id, recipient_phone, month_year, send_count, is_unique)
VALUES 
  (1, 1, '010-1234-5678', '2026-01', 1, TRUE);

-- 같은 사용자 A에게 2번째 발송 (send_count 증가)
UPDATE recipient_tracking 
SET send_count = send_count + 1, last_sent_at = NOW()
WHERE user_id = 1 
  AND phone_number_id = 1 
  AND recipient_phone = '010-1234-5678' 
  AND month_year = '2026-01';

-- 같은 사용자 A에게 5번째 발송 (is_unique = FALSE로 변경)
-- send_count가 5가 되면 더 이상 무료가 아님!
UPDATE recipient_tracking 
SET send_count = 5, is_unique = FALSE, last_sent_at = NOW()
WHERE user_id = 1 
  AND phone_number_id = 1 
  AND recipient_phone = '010-1234-5678' 
  AND month_year = '2026-01';
  
-- 이제 이 사람은 "새로운 사람"으로 카운트됨!
-- phone_numbers.month_unique_count += 1
```

#### **subscriptions** (구독/요금제)

```sql
CREATE TABLE subscriptions (
  id BIGINT PRIMARY KEY AUTO_INCREMENT COMMENT '구독 ID',
  user_id BIGINT NOT NULL COMMENT '회원 ID',
  plan_type ENUM('free', 'basic', 'standard', 'professional', 'enterprise') DEFAULT 'free' COMMENT '요금제',
  phone_count INT DEFAULT 0 COMMENT '허용 휴대폰 수',
  monthly_price DECIMAL(10,2) NOT NULL DEFAULT 0 COMMENT '월 요금',
  status ENUM('active', 'cancelled', 'expired', 'suspended') DEFAULT 'active' COMMENT '상태',
  started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '시작일',
  expires_at TIMESTAMP NULL COMMENT '만료일',
  cancelled_at TIMESTAMP NULL COMMENT '취소일',
  auto_renew BOOLEAN DEFAULT TRUE COMMENT '자동 갱신',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id),
  INDEX idx_status (status),
  INDEX idx_expires_at (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='구독 정보';
```

#### **payments** (결제 내역)

```sql
CREATE TABLE payments (
  id BIGINT PRIMARY KEY AUTO_INCREMENT COMMENT '결제 ID',
  user_id BIGINT NOT NULL COMMENT '회원 ID',
  subscription_id BIGINT NOT NULL COMMENT '구독 ID',
  amount DECIMAL(10,2) NOT NULL COMMENT '결제 금액',
  payment_method ENUM('card', 'bank_transfer', 'virtual_account', 'other') COMMENT '결제 수단',
  payment_status ENUM('pending', 'completed', 'failed', 'refunded', 'cancelled') DEFAULT 'pending' COMMENT '결제 상태',
  transaction_id VARCHAR(255) COMMENT 'PG사 거래 ID',
  pg_provider VARCHAR(50) COMMENT 'PG사 (iamport, toss 등)',
  paid_at TIMESTAMP NULL COMMENT '결제 완료 시각',
  refunded_at TIMESTAMP NULL COMMENT '환불 시각',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (subscription_id) REFERENCES subscriptions(id) ON DELETE CASCADE,
  INDEX idx_user_id (user_id),
  INDEX idx_subscription_id (subscription_id),
  INDEX idx_payment_status (payment_status),
  INDEX idx_paid_at (paid_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='결제 내역';
```

#### **usage_stats** (사용량 통계)

```sql
CREATE TABLE usage_stats (
  id BIGINT PRIMARY KEY AUTO_INCREMENT COMMENT '통계 ID',
  user_id BIGINT NOT NULL COMMENT '회원 ID',
  phone_number_id BIGINT NOT NULL COMMENT '휴대폰 ID',
  date DATE NOT NULL COMMENT '날짜',
  sent_count INT DEFAULT 0 COMMENT '발송 건수',
  verified_count INT DEFAULT 0 COMMENT '인증 완료 건수',
  failed_count INT DEFAULT 0 COMMENT '실패 건수',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (phone_number_id) REFERENCES phone_numbers(id) ON DELETE CASCADE,
  UNIQUE KEY uk_user_phone_date (user_id, phone_number_id, date),
  INDEX idx_date (date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='일별 사용량 통계';
```

### 6.3 KIAM 회원 시스템 통합 구현

#### **회원가입 API** (통합 버전)

```javascript
// POST /api/auth/register

import mysql from 'mysql2/promise';
import bcrypt from 'bcryptjs';

// KIAM DB 연결
const kiamConnection = mysql.createPool({
  host: 'localhost',
  user: 'root',
  password: 'password',
  database: 'kiam'
});

// mysms_auth DB 연결
const mysmsConnection = mysql.createPool({
  host: 'localhost',
  user: 'mysms_auth',
  password: 'password',
  database: 'mysms_auth'
});

export async function POST(request) {
  const { email, password, name, company, phone } = await request.json();
  
  try {
    // Step 1: 비밀번호 해싱
    const hashedPassword = await bcrypt.hash(password, 10);
    
    // Step 2: KIAM DB에 회원 생성
    const [kiamResult] = await kiamConnection.execute(`
      INSERT INTO Gn_Member (
        mem_email,
        mem_pass,
        mem_name,
        mem_phone,
        mem_type,
        service_type,
        mem_add_datetime
      ) VALUES (?, ?, ?, ?, 'sms_api', 1, NOW())
    `, [email, hashedPassword, name, phone]);
    
    const kiamMemberId = kiamResult.insertId;
    console.log('✅ KIAM 회원 생성 완료:', kiamMemberId);
    
    // Step 3: mysms_auth DB에 회원 생성
    const [userResult] = await mysmsConnection.execute(`
      INSERT INTO users (
        kiam_mem_id,
        email,
        password,
        name,
        company,
        phone,
        status,
        created_at
      ) VALUES (?, ?, ?, ?, ?, ?, 'active', NOW())
    `, [kiamMemberId, email, hashedPassword, name, company, phone]);
    
    const userId = userResult.insertId;
    console.log('✅ mysms-auth 회원 생성 완료:', userId);
    
    // Step 4: Free 플랜 자동 생성
    await mysmsConnection.execute(`
      INSERT INTO subscriptions (
        user_id,
        plan_type,
        phone_count,
        monthly_price,
        status,
        started_at
      ) VALUES (?, 'free', 0, 0, 'active', NOW())
    `, [userId]);
    
    console.log('✅ Free 플랜 생성 완료');
    
    return Response.json({
      success: true,
      message: '회원가입이 완료되었습니다.',
      data: {
        userId: userId,
        kiamMemberId: kiamMemberId,
        email: email,
        name: name
      }
    });
    
  } catch (error) {
    console.error('❌ 회원가입 실패:', error);
    
    // 롤백: KIAM 회원 삭제 (이미 생성된 경우)
    if (error.code === 'ER_DUP_ENTRY') {
      return Response.json({
        success: false,
        error: {
          code: 'EMAIL_ALREADY_EXISTS',
          message: '이미 사용 중인 이메일입니다.'
        }
      }, { status: 400 });
    }
    
    return Response.json({
      success: false,
      error: {
        code: 'REGISTRATION_FAILED',
        message: '회원가입에 실패했습니다.'
      }
    }, { status: 500 });
  }
}
```

#### **로그인 API** (통합 버전)

```javascript
// POST /api/auth/login

export async function POST(request) {
  const { email, password } = await request.json();
  
  try {
    // Step 1: mysms_auth DB에서 사용자 조회
    const [users] = await mysmsConnection.execute(`
      SELECT 
        u.*,
        s.plan_type,
        s.status as subscription_status
      FROM users u
      LEFT JOIN subscriptions s ON s.user_id = u.id AND s.status = 'active'
      WHERE u.email = ?
      LIMIT 1
    `, [email]);
    
    if (users.length === 0) {
      return Response.json({
        success: false,
        error: {
          code: 'USER_NOT_FOUND',
          message: '사용자를 찾을 수 없습니다.'
        }
      }, { status: 404 });
    }
    
    const user = users[0];
    
    // Step 2: 비밀번호 확인
    const isValidPassword = await bcrypt.compare(password, user.password);
    
    if (!isValidPassword) {
      return Response.json({
        success: false,
        error: {
          code: 'INVALID_PASSWORD',
          message: '비밀번호가 일치하지 않습니다.'
        }
      }, { status: 401 });
    }
    
    // Step 3: KIAM DB에서 회원 정보 확인 (추가 검증)
    const [kiamMembers] = await kiamConnection.execute(`
      SELECT mem_id, mem_name, mem_email, mem_type
      FROM Gn_Member
      WHERE mem_id = ?
      LIMIT 1
    `, [user.kiam_mem_id]);
    
    if (kiamMembers.length === 0) {
      console.error('⚠️ KIAM 회원 정보 없음:', user.kiam_mem_id);
    }
    
    // Step 4: 마지막 로그인 시각 업데이트
    await mysmsConnection.execute(`
      UPDATE users
      SET last_login_at = NOW()
      WHERE id = ?
    `, [user.id]);
    
    // Step 5: 세션 생성 (예: JWT)
    const sessionToken = createSessionToken({
      userId: user.id,
      kiamMemberId: user.kiam_mem_id,
      email: user.email,
      name: user.name,
      planType: user.plan_type
    });
    
    return Response.json({
      success: true,
      message: '로그인 성공',
      data: {
        user: {
          id: user.id,
          email: user.email,
          name: user.name,
          company: user.company,
          planType: user.plan_type
        },
        token: sessionToken
      }
    });
    
  } catch (error) {
    console.error('❌ 로그인 실패:', error);
    
    return Response.json({
      success: false,
      error: {
        code: 'LOGIN_FAILED',
        message: '로그인에 실패했습니다.'
      }
    }, { status: 500 });
  }
}
```

#### **KIAM 관리자 페이지 조회**

```php
<?php
// /home/kiam/admin/mysms_members.php (신규 파일)

include "../lib/db.php"; // KIAM DB 연결

// mysms-auth 회원 목록 조회 (KIAM 회원과 조인)
$sql = "
  SELECT 
    m.mem_id,
    m.mem_email,
    m.mem_name,
    m.mem_phone,
    m.mem_add_datetime,
    u.id as mysms_user_id,
    u.company,
    s.plan_type,
    s.status as subscription_status,
    COUNT(DISTINCT p.id) as phone_count,
    SUM(p.month_unique_count) as total_sent_count
  FROM Gn_Member m
  LEFT JOIN mysms_auth.users u ON u.kiam_mem_id = m.mem_id
  LEFT JOIN mysms_auth.subscriptions s ON s.user_id = u.id
  LEFT JOIN mysms_auth.phone_numbers p ON p.user_id = u.id
  WHERE m.mem_type = 'sms_api'
  GROUP BY m.mem_id
  ORDER BY m.mem_add_datetime DESC
";

$result = mysqli_query($self_con, $sql);
?>

<html>
<head>
  <title>내폰으로 문자인증 - 회원 관리</title>
</head>
<body>
  <h1>내폰으로 문자인증 회원 관리</h1>
  
  <table border="1">
    <thead>
      <tr>
        <th>KIAM ID</th>
        <th>이메일</th>
        <th>이름</th>
        <th>회사</th>
        <th>플랜</th>
        <th>등록 휴대폰</th>
        <th>발송 건수</th>
        <th>상태</th>
        <th>가입일</th>
        <th>관리</th>
      </tr>
    </thead>
    <tbody>
      <?php while($row = mysqli_fetch_assoc($result)): ?>
      <tr>
        <td><?=$row['mem_id']?></td>
        <td><?=$row['mem_email']?></td>
        <td><?=$row['mem_name']?></td>
        <td><?=$row['company']?></td>
        <td><?=$row['plan_type']?></td>
        <td><?=$row['phone_count']?></td>
        <td><?=$row['total_sent_count']?></td>
        <td><?=$row['subscription_status']?></td>
        <td><?=date('Y-m-d', strtotime($row['mem_add_datetime']))?></td>
        <td>
          <a href="mysms_member_detail.php?id=<?=$row['mem_id']?>">상세</a>
        </td>
      </tr>
      <?php endwhile; ?>
    </tbody>
  </table>
</body>
</html>
```

**KIAM 관리자가 볼 수 있는 정보**:
- ✅ 모든 mysms-auth 회원 목록
- ✅ 각 회원의 플랜 및 사용 현황
- ✅ 등록된 휴대폰 개수
- ✅ 총 발송 건수
- ✅ 상세 통계

### 6.4 카운팅 로직 상세 설계 (핵심!)

#### **발송 시 카운팅 프로세스**

```
SMS 발송 요청 수신
   ↓
1. 사용자의 활성 휴대폰 목록 조회
   (status = 'active', month_unique_count < 2000 순으로 정렬)
   ↓
2. 첫 번째 사용 가능한 휴대폰 선택
   ↓
3. recipient_tracking 확인
   - 이번 달(month_year) 이 수신자에게 발송한 기록 조회
   ↓
4. 카운팅 로직 적용:
   
   IF 기록 없음:
     → recipient_tracking INSERT (send_count = 1, is_unique = TRUE)
     → phone_numbers.today_unique_count += 1
     → phone_numbers.month_unique_count += 1
     → phone_numbers.month_total_count += 1
   
   ELSE IF send_count < 4:
     → recipient_tracking.send_count += 1
     → phone_numbers.month_total_count += 1
     → is_unique는 TRUE 유지 (카운트 증가 없음!)
   
   ELSE IF send_count == 4:
     → recipient_tracking.send_count += 1 (5회째)
     → recipient_tracking.is_unique = FALSE
     → phone_numbers.month_unique_count += 1 (이제 새로운 사람!)
     → phone_numbers.month_total_count += 1
   
   ELSE (send_count >= 5):
     → recipient_tracking.send_count += 1
     → phone_numbers.month_total_count += 1
     → 이미 카운트됨
   ↓
5. 한도 체크:
   - today_unique_count >= daily_limit (150) → 다음 폰으로
   - month_unique_count >= monthly_limit (2000) → 다음 폰으로
   ↓
6. 모든 폰이 한도 도달:
   - 과금 옵션 활성화 시 → 건당 100원 과금 후 발송
   - 과금 옵션 비활성화 시 → 발송 거부 (에러 반환)
   ↓
7. SMS 발송 (KIAM API)
   ↓
8. sms_logs 기록
```

#### **일일 리셋 (Cron Job - 매일 00:00)**

```sql
-- 모든 휴대폰의 일일 카운트 리셋
UPDATE phone_numbers
SET 
  today_unique_count = 0,
  last_reset_date = CURDATE(),
  status = CASE 
    WHEN month_unique_count < monthly_limit THEN 'active'
    ELSE 'limit_reached'
  END
WHERE last_reset_date < CURDATE();
```

#### **월간 리셋 (Cron Job - 매월 1일 00:00)**

```sql
-- 모든 휴대폰의 월간 카운트 리셋
UPDATE phone_numbers
SET 
  today_unique_count = 0,
  month_unique_count = 0,
  month_total_count = 0,
  last_reset_date = CURDATE(),
  month_reset_date = CURDATE(),
  status = 'active'
WHERE MONTH(month_reset_date) != MONTH(CURDATE());

-- recipient_tracking 전월 데이터 정리 (선택적)
DELETE FROM recipient_tracking
WHERE month_year < DATE_FORMAT(DATE_SUB(NOW(), INTERVAL 1 MONTH), '%Y-%m');
```

#### **자동 폰 전환 로직 (함수)**

```javascript
// 사용 가능한 휴대폰 선택 로직
async function selectAvailablePhone(userId) {
  const phones = await query(`
    SELECT * FROM phone_numbers
    WHERE user_id = ?
      AND status = 'active'
      AND verified = TRUE
      AND today_unique_count < daily_limit
      AND month_unique_count < monthly_limit
    ORDER BY 
      month_unique_count ASC,  -- 사용량 적은 것 우선
      last_used_at ASC         -- 오래 안쓴 것 우선
    LIMIT 1
  `, [userId]);
  
  if (phones.length === 0) {
    // 모든 폰이 한도 도달
    throw new Error('DAILY_LIMIT_EXCEEDED');
  }
  
  return phones[0];
}

// 발송 가능 여부 체크
async function canSendSMS(userId) {
  const availablePhone = await selectAvailablePhone(userId);
  
  // 오늘 한도 체크
  if (availablePhone.today_unique_count >= availablePhone.daily_limit) {
    return { available: false, reason: 'DAILY_LIMIT_EXCEEDED' };
  }
  
  // 월간 한도 체크
  if (availablePhone.month_unique_count >= availablePhone.monthly_limit) {
    return { available: false, reason: 'MONTHLY_LIMIT_EXCEEDED' };
  }
  
  return { available: true, phone: availablePhone };
}

// 수신자 추적 및 카운팅
async function trackRecipient(userId, phoneId, recipientPhone) {
  const monthYear = new Date().toISOString().slice(0, 7); // '2026-01'
  
  // 기존 기록 조회
  const tracking = await query(`
    SELECT * FROM recipient_tracking
    WHERE user_id = ? 
      AND phone_number_id = ?
      AND recipient_phone = ?
      AND month_year = ?
  `, [userId, phoneId, recipientPhone, monthYear]);
  
  let isNewUnique = false;
  
  if (tracking.length === 0) {
    // 첫 발송 - 새로운 사람!
    await query(`
      INSERT INTO recipient_tracking
      (user_id, phone_number_id, recipient_phone, month_year, send_count, is_unique)
      VALUES (?, ?, ?, ?, 1, TRUE)
    `, [userId, phoneId, recipientPhone, monthYear]);
    
    isNewUnique = true;
  } else {
    const record = tracking[0];
    const newCount = record.send_count + 1;
    
    // 4회까지는 무료, 5회째부터 카운트
    if (record.send_count < 4) {
      // 아직 무료 범위
      await query(`
        UPDATE recipient_tracking
        SET send_count = ?, last_sent_at = NOW()
        WHERE id = ?
      `, [newCount, record.id]);
    } else if (record.send_count === 4) {
      // 5회째 - 이제 카운트됨!
      await query(`
        UPDATE recipient_tracking
        SET send_count = ?, is_unique = FALSE, last_sent_at = NOW()
        WHERE id = ?
      `, [newCount, record.id]);
      
      isNewUnique = true; // 이제 새로운 사람으로 카운트
    } else {
      // 이미 카운트된 사람
      await query(`
        UPDATE recipient_tracking
        SET send_count = ?, last_sent_at = NOW()
        WHERE id = ?
      `, [newCount, record.id]);
    }
  }
  
  // phone_numbers 업데이트
  if (isNewUnique) {
    await query(`
      UPDATE phone_numbers
      SET 
        today_unique_count = today_unique_count + 1,
        month_unique_count = month_unique_count + 1,
        month_total_count = month_total_count + 1,
        last_used_at = NOW()
      WHERE id = ?
    `, [phoneId]);
  } else {
    await query(`
      UPDATE phone_numbers
      SET 
        month_total_count = month_total_count + 1,
        last_used_at = NOW()
      WHERE id = ?
    `, [phoneId]);
  }
  
  return { isNewUnique };
}
```

---

## 7. API 설계

### 7.1 인증 방식

**API 키 인증**:
```
헤더: X-API-Key: {고객의 API 키}
```

**선택적 IP 화이트리스트**:
- 대시보드에서 허용 IP 설정 가능
- 보안 강화

### 7.2 API 엔드포인트

#### **1. 인증번호 발송 API**

**엔드포인트**: `POST https://api.mysms-auth.kr/v1/send`

**요청 헤더**:
```
X-API-Key: {고객의 API 키}
Content-Type: application/json
```

**요청 본문**:
```json
{
  "phone": "010-1234-5678",
  "template": "default"
}
```

**요청 파라미터**:
| 필드 | 타입 | 필수 | 설명 |
|------|------|------|------|
| phone | string | O | 수신자 휴대폰 번호 (010-0000-0000) |
| template | string | X | 템플릿 이름 (기본: default) |

**응답 (성공 200)**:
```json
{
  "success": true,
  "message": "인증번호가 발송되었습니다.",
  "data": {
    "request_id": "req_abc123xyz456",
    "phone": "010-1234-5678",
    "expires_in": 180,
    "expires_at": "2026-01-05T12:35:00Z"
  }
}
```

**응답 (실패)**:
```json
{
  "success": false,
  "error": {
    "code": "DAILY_LIMIT_EXCEEDED",
    "message": "일일 발송 한도를 초과했습니다."
  }
}
```

**에러 코드**:
| 코드 | 상태 | 설명 |
|------|------|------|
| INVALID_API_KEY | 401 | 유효하지 않은 API 키 |
| INVALID_PHONE_FORMAT | 400 | 잘못된 전화번호 형식 |
| DAILY_LIMIT_EXCEEDED | 429 | 일일 발송 한도 초과 |
| SUBSCRIPTION_EXPIRED | 403 | 구독 만료 |
| PHONE_NOT_REGISTERED | 400 | 등록된 휴대폰 없음 |
| INTERNAL_ERROR | 500 | 서버 내부 오류 |

---

#### **2. 인증번호 확인 API**

**엔드포인트**: `POST https://api.mysms-auth.kr/v1/verify`

**요청 헤더**:
```
X-API-Key: {고객의 API 키}
Content-Type: application/json
```

**요청 본문**:
```json
{
  "request_id": "req_abc123xyz456",
  "phone": "010-1234-5678",
  "code": "123456"
}
```

**요청 파라미터**:
| 필드 | 타입 | 필수 | 설명 |
|------|------|------|------|
| request_id | string | O | 발송 시 받은 요청 ID |
| phone | string | O | 수신자 휴대폰 번호 |
| code | string | O | 6자리 인증번호 |

**응답 (성공 200)**:
```json
{
  "success": true,
  "message": "인증이 완료되었습니다.",
  "data": {
    "verified": true,
    "verified_at": "2026-01-05T12:33:45Z"
  }
}
```

**응답 (실패)**:
```json
{
  "success": false,
  "error": {
    "code": "INVALID_CODE",
    "message": "인증번호가 일치하지 않습니다."
  }
}
```

**에러 코드**:
| 코드 | 상태 | 설명 |
|------|------|------|
| INVALID_CODE | 400 | 인증번호 불일치 |
| CODE_EXPIRED | 400 | 인증번호 만료 |
| REQUEST_NOT_FOUND | 404 | 요청 ID 없음 |
| TOO_MANY_ATTEMPTS | 429 | 시도 횟수 초과 (5회) |

---

#### **3. 사용량 조회 API**

**엔드포인트**: `GET https://api.mysms-auth.kr/v1/usage`

**요청 헤더**:
```
X-API-Key: {고객의 API 키}
```

**쿼리 파라미터**:
| 필드 | 타입 | 필수 | 설명 |
|------|------|------|------|
| date | string | X | 조회 날짜 (YYYY-MM-DD) |

**응답 (성공 200)**:
```json
{
  "success": true,
  "data": {
    "today": {
      "sent": 85,
      "verified": 78,
      "failed": 2,
      "limit": 150,
      "remaining": 65
    },
    "this_month": {
      "sent": 2340,
      "verified": 2156,
      "failed": 58,
      "limit": 4500,
      "remaining": 2160
    }
  }
}
```

---

## 8. 고객사 연동 예시

### 8.1 JavaScript (클라이언트)

```javascript
// SMS 인증 클래스
class SMSAuthClient {
  constructor(apiKey) {
    this.apiKey = apiKey;
    this.baseUrl = 'https://api.mysms-auth.kr/v1';
  }

  // 인증번호 발송
  async sendCode(phone) {
    try {
      const response = await fetch(`${this.baseUrl}/send`, {
        method: 'POST',
        headers: {
          'X-API-Key': this.apiKey,
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({ phone })
      });

      const data = await response.json();
      
      if (!data.success) {
        throw new Error(data.error.message);
      }

      return data.data;
    } catch (error) {
      console.error('SMS 발송 실패:', error);
      throw error;
    }
  }

  // 인증번호 확인
  async verifyCode(requestId, phone, code) {
    try {
      const response = await fetch(`${this.baseUrl}/verify`, {
        method: 'POST',
        headers: {
          'X-API-Key': this.apiKey,
          'Content-Type': 'application/json'
        },
        body: JSON.stringify({
          request_id: requestId,
          phone,
          code
        })
      });

      const data = await response.json();
      
      if (!data.success) {
        throw new Error(data.error.message);
      }

      return data.data;
    } catch (error) {
      console.error('인증 확인 실패:', error);
      throw error;
    }
  }

  // 사용량 조회
  async getUsage() {
    try {
      const response = await fetch(`${this.baseUrl}/usage`, {
        headers: {
          'X-API-Key': this.apiKey
        }
      });

      const data = await response.json();
      return data.data;
    } catch (error) {
      console.error('사용량 조회 실패:', error);
      throw error;
    }
  }
}

// 사용 예시
const smsAuth = new SMSAuthClient('YOUR_API_KEY_HERE');

// 1. 인증번호 발송
const sendResult = await smsAuth.sendCode('010-1234-5678');
console.log('요청 ID:', sendResult.request_id);

// 2. 사용자가 입력한 코드 확인
const verifyResult = await smsAuth.verifyCode(
  sendResult.request_id,
  '010-1234-5678',
  '123456'
);
console.log('인증 성공:', verifyResult.verified);

// 3. 사용량 조회
const usage = await smsAuth.getUsage();
console.log('오늘 사용량:', usage.today.sent, '/', usage.today.limit);
```

### 8.2 PHP (서버)

```php
<?php
class SMSAuthClient {
    private $apiKey;
    private $baseUrl = 'https://api.mysms-auth.kr/v1';

    public function __construct($apiKey) {
        $this->apiKey = $apiKey;
    }

    // 인증번호 발송
    public function sendCode($phone) {
        $url = $this->baseUrl . '/send';
        $data = json_encode(['phone' => $phone]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-API-Key: ' . $this->apiKey,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($httpCode !== 200 || !$result['success']) {
            throw new Exception($result['error']['message'] ?? 'SMS 발송 실패');
        }

        return $result['data'];
    }

    // 인증번호 확인
    public function verifyCode($requestId, $phone, $code) {
        $url = $this->baseUrl . '/verify';
        $data = json_encode([
            'request_id' => $requestId,
            'phone' => $phone,
            'code' => $code
        ]);

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-API-Key: ' . $this->apiKey,
            'Content-Type: application/json'
        ]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($httpCode !== 200 || !$result['success']) {
            throw new Exception($result['error']['message'] ?? '인증 확인 실패');
        }

        return $result['data'];
    }

    // 사용량 조회
    public function getUsage() {
        $url = $this->baseUrl . '/usage';

        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'X-API-Key: ' . $this->apiKey
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);
        return $result['data'];
    }
}

// 사용 예시
$smsAuth = new SMSAuthClient('YOUR_API_KEY_HERE');

try {
    // 1. 인증번호 발송
    $sendResult = $smsAuth->sendCode('010-1234-5678');
    echo "요청 ID: " . $sendResult['request_id'] . "\n";

    // 2. 인증번호 확인
    $verifyResult = $smsAuth->verifyCode(
        $sendResult['request_id'],
        '010-1234-5678',
        '123456'
    );
    echo "인증 성공: " . ($verifyResult['verified'] ? 'YES' : 'NO') . "\n";

    // 3. 사용량 조회
    $usage = $smsAuth->getUsage();
    echo "오늘 사용량: " . $usage['today']['sent'] . "/" . $usage['today']['limit'] . "\n";

} catch (Exception $e) {
    echo "오류: " . $e->getMessage() . "\n";
}
?>
```

### 8.3 Python

```python
import requests
from typing import Dict, Any

class SMSAuthClient:
    def __init__(self, api_key: str):
        self.api_key = api_key
        self.base_url = 'https://api.mysms-auth.kr/v1'
        self.headers = {
            'X-API-Key': self.api_key,
            'Content-Type': 'application/json'
        }

    def send_code(self, phone: str) -> Dict[str, Any]:
        """인증번호 발송"""
        url = f'{self.base_url}/send'
        data = {'phone': phone}
        
        response = requests.post(url, json=data, headers=self.headers)
        result = response.json()
        
        if not result['success']:
            raise Exception(result['error']['message'])
        
        return result['data']

    def verify_code(self, request_id: str, phone: str, code: str) -> Dict[str, Any]:
        """인증번호 확인"""
        url = f'{self.base_url}/verify'
        data = {
            'request_id': request_id,
            'phone': phone,
            'code': code
        }
        
        response = requests.post(url, json=data, headers=self.headers)
        result = response.json()
        
        if not result['success']:
            raise Exception(result['error']['message'])
        
        return result['data']

    def get_usage(self) -> Dict[str, Any]:
        """사용량 조회"""
        url = f'{self.base_url}/usage'
        
        response = requests.get(url, headers=self.headers)
        result = response.json()
        
        return result['data']


# 사용 예시
if __name__ == '__main__':
    sms_auth = SMSAuthClient('YOUR_API_KEY_HERE')
    
    try:
        # 1. 인증번호 발송
        send_result = sms_auth.send_code('010-1234-5678')
        print(f"요청 ID: {send_result['request_id']}")
        
        # 2. 인증번호 확인
        verify_result = sms_auth.verify_code(
            send_result['request_id'],
            '010-1234-5678',
            '123456'
        )
        print(f"인증 성공: {verify_result['verified']}")
        
        # 3. 사용량 조회
        usage = sms_auth.get_usage()
        print(f"오늘 사용량: {usage['today']['sent']}/{usage['today']['limit']}")
        
    except Exception as e:
        print(f"오류: {e}")
```

---

## 9. UI/UX 설계

### 9.1 대시보드 화면

```
┌────────────────────────────────────────────────────────────┐
│  내폰으로 문자인증            [회원명님]    [로그아웃]      │
├────────────────────────────────────────────────────────────┤
│  대시보드  │  휴대폰관리  │  API키  │  통계  │  요금제     │
├────────────────────────────────────────────────────────────┤
│                                                            │
│  📊 오늘의 사용 현황                                        │
│  ┌──────────────┐  ┌──────────────┐  ┌─────────────┐    │
│  │ 오늘 발송     │  │ 이번달 발송   │  │ 현재 요금제  │    │
│  │   85/150    │  │   2,340      │  │  Standard   │    │
│  │   (57%)     │  │              │  │  20,000원   │    │
│  │ [상세보기]   │  │ [상세보기]    │  │ [변경하기]  │    │
│  └──────────────┘  └──────────────┘  └─────────────┘    │
│                                                            │
│  📱 등록된 휴대폰                                           │
│  ┌──────────────────────────────────────────────────┐    │
│  │ 010-1234-5678  회사폰  활성  오늘 85/150건  [관리] │    │
│  │ 010-9876-5432  개인폰  활성  오늘 63/150건  [관리] │    │
│  │                                    [+ 휴대폰 추가] │    │
│  └──────────────────────────────────────────────────┘    │
│                                                            │
│  🔑 API 키                                                 │
│  ┌──────────────────────────────────────────────────┐    │
│  │ sk_live_ey1a2b3c4d...xyz                        │    │
│  │ [복사]  [재발급]  [문서 보기]                    │    │
│  └──────────────────────────────────────────────────┘    │
│                                                            │
│  📈 최근 7일 발송 현황                                      │
│  ┌──────────────────────────────────────────────────┐    │
│  │                                                  │    │
│  │  [막대 그래프 또는 선 그래프]                     │    │
│  │                                                  │    │
│  └──────────────────────────────────────────────────┘    │
│                                                            │
│  📋 최근 발송 내역                          [전체보기]      │
│  ┌──────────────────────────────────────────────────┐    │
│  │ 2026-01-05 15:23  010-1111-2222  인증 완료  ✅   │    │
│  │ 2026-01-05 15:21  010-3333-4444  발송 완료  📤   │    │
│  │ 2026-01-05 15:18  010-5555-6666  인증 완료  ✅   │    │
│  └──────────────────────────────────────────────────┘    │
│                                                            │
└────────────────────────────────────────────────────────────┘
```

### 9.2 휴대폰 등록 화면

```
┌────────────────────────────────────────────────┐
│  휴대폰 등록                          [X 닫기]  │
├────────────────────────────────────────────────┤
│                                                │
│  휴대폰 번호 *                                  │
│  ┌──────────────────────────────────────┐    │
│  │ 010-____-____                        │    │
│  └──────────────────────────────────────┘    │
│  ℹ️ 하이픈 포함하여 입력해주세요                │
│                                                │
│  별칭 (선택)                                    │
│  ┌──────────────────────────────────────┐    │
│  │ 예: 회사폰, 개인폰                    │    │
│  └──────────────────────────────────────┘    │
│                                                │
│  하루 발송 한도                                 │
│  ┌─────┐ 건                                   │
│  │ 150 │ (기본값: 150건)                      │
│  └─────┘                                       │
│                                                │
│  ┌──────────────────────────────────────┐    │
│  │      [인증번호 받기]                  │    │
│  └──────────────────────────────────────┘    │
│                                                │
│  인증번호 *                                     │
│  ┌──────────────────────┐  ⏱️ 02:59         │
│  │ ______               │                    │
│  └──────────────────────┘  [재발송]          │
│                                                │
│  ┌──────────────┐  ┌──────────────┐         │
│  │   등록하기    │  │    취소     │         │
│  └──────────────┘  └──────────────┘         │
│                                                │
└────────────────────────────────────────────────┘
```

### 9.3 요금제 변경 화면

```
┌────────────────────────────────────────────────────────────┐
│  요금제 선택                                                │
├────────────────────────────────────────────────────────────┤
│  현재 요금제: Standard (20,000원/월)                        │
│                                                            │
│  ┌──────────┐  ┌──────────┐  ┌──────────┐  ┌──────────┐ │
│  │  Basic   │  │ Standard │  │Professional│ │Enterprise│ │
│  │          │  │  (현재)   │  │           │  │          │ │
│  │ 10,000원 │  │ 20,000원 │  │ 50,000원  │  │100,000원 │ │
│  │   /월    │  │   /월    │  │   /월     │  │   /월    │ │
│  ├──────────┤  ├──────────┤  ├──────────┤  ├──────────┤ │
│  │ 휴대폰 1개│  │ 휴대폰 2개│  │휴대폰 5개 │  │휴대폰10개│ │
│  │ 150건/일 │  │ 300건/일 │  │750건/일   │  │1500건/일 │ │
│  │          │  │          │  │           │  │          │ │
│  │ [선택]   │  │  [현재]  │  │  [선택]   │  │ [선택]   │ │
│  └──────────┘  └──────────┘  └──────────┘  └──────────┘ │
│                                                            │
│  💡 요금제 변경 안내                                        │
│  • 즉시 적용됩니다                                         │
│  • 남은 기간은 일할 계산됩니다                              │
│  • 다운그레이드 시 환불은 다음달부터 적용됩니다             │
│                                                            │
│  ┌──────────────────────────────────────┐                │
│  │         [변경하기]                    │                │
│  └──────────────────────────────────────┘                │
│                                                            │
└────────────────────────────────────────────────────────────┘
```

---

## 10. 결제 시스템

### 10.1 결제 흐름

```
1. 요금제 선택
   ↓
2. 결제 정보 입력
   - 결제 수단 선택 (카드/계좌이체/가상계좌)
   - 카드 정보 입력
   ↓
3. PG사 결제 창 호출
   - 아임포트/토스페이먼츠 등
   ↓
4. 결제 진행
   - 카드사 승인
   ↓
5. 결제 완료
   - Webhook으로 결과 수신
   - DB 업데이트
   - 구독 활성화
   ↓
6. 완료 페이지
   - 영수증 발급
   - 이메일 전송
```

### 10.2 PG사 연동

**아임포트 (iamport) 권장**:
- 국내 주요 PG사 통합
- 간편한 SDK 제공
- 다양한 결제 수단
- 정기 결제 지원

**연동 예시 (JavaScript)**:
```javascript
// 아임포트 초기화
const IMP = window.IMP;
IMP.init('imp_user_code'); // 가맹점 식별코드

// 결제 요청
function requestPayment(amount, orderId) {
  IMP.request_pay({
    pg: 'nice',
    pay_method: 'card',
    merchant_uid: orderId,
    name: 'Standard 요금제',
    amount: amount,
    buyer_email: 'user@example.com',
    buyer_name: '홍길동',
    buyer_tel: '010-1234-5678',
  }, function(rsp) {
    if (rsp.success) {
      // 결제 성공
      fetch('/api/payments/verify', {
        method: 'POST',
        body: JSON.stringify({
          imp_uid: rsp.imp_uid,
          merchant_uid: rsp.merchant_uid
        })
      });
    } else {
      // 결제 실패
      alert('결제에 실패했습니다: ' + rsp.error_msg);
    }
  });
}
```

### 10.3 정기 결제 (자동 갱신)

**빌링키 발급**:
1. 최초 결제 시 카드 정보 저장
2. PG사로부터 빌링키 발급
3. DB에 빌링키 저장

**자동 결제**:
- 매월 만료일 1일 전 자동 결제
- 실패 시 재시도 (3회)
- 실패 시 이메일 알림
- 7일 유예 기간

---

## 11. 모니터링 및 알림

### 11.1 고객 알림

**이메일 알림**:
- 회원가입 환영 메일
- 휴대폰 등록 완료
- API 키 발급
- 일일 발송량 80% 도달
- 일일 발송 한도 도달
- 결제 완료/실패
- 구독 만료 예정 (7일 전)

**대시보드 알림**:
- 실시간 사용량 알림
- 에러 발생 알림
- 중요 공지사항

**SMS 알림** (옵션):
- 일일 한도 도달
- 결제 실패
- 긴급 공지

### 11.2 관리자 모니터링

**실시간 대시보드**:
- 전체 발송 건수
- 활성 사용자 수
- API 호출 통계
- 에러 발생률
- 서버 상태

**통계 리포트**:
- 일별/주별/월별 통계
- 고객별 사용 패턴
- 수익 리포트
- 인기 요금제

**알림 시스템**:
- 서버 다운 감지
- 높은 에러율 (> 5%)
- 급격한 트래픽 증가
- KIAM API 장애

---

## 12. 개발 단계

### Phase 1: MVP (1-2개월)

**목표**: 핵심 기능만으로 빠른 출시

**구현 항목**:
- ✅ 회원가입/로그인 (이메일/비밀번호)
- ✅ 휴대폰 1개 등록
- ✅ API 키 발급 (1개)
- ✅ 기본 SMS 발송 API (`/send`)
- ✅ 기본 SMS 인증 API (`/verify`)
- ✅ 간단한 대시보드
- ✅ 사용량 조회
- ✅ Free 플랜만 제공 (50건 체험)

**출시 기준**:
- 1-2명의 베타 테스터 확보
- 기본 기능 안정성 확보
- 문서화 완료

---

### Phase 2: 핵심 기능 (2-3개월)

**목표**: 유료 서비스 론칭

**구현 항목**:
- ✅ 여러 휴대폰 등록 (최대 10개)
- ✅ 요금제 시스템 (Basic, Standard, Professional)
- ✅ 결제 연동 (아임포트)
- ✅ 상세 사용량 통계
- ✅ API 문서 자동 생성
- ✅ 이메일 알림
- ✅ 휴대폰별 발송 통계
- ✅ 관리자 대시보드

**출시 기준**:
- 10-20명의 유료 고객 확보
- 결제 시스템 안정화
- 고객 지원 체계 구축

---

### Phase 3: 고도화 (3-4개월)

**목표**: 경쟁력 강화

**구현 항목**:
- ✅ 자동 결제 (정기 결제)
- ✅ 상세 리포트 (PDF 다운로드)
- ✅ 웹훅 (Webhook) 지원
- ✅ SDK 제공 (JS, PHP, Python)
- ✅ 템플릿 시스템
- ✅ IP 화이트리스트
- ✅ API 사용량 제한 (Rate Limiting)
- ✅ 관리자 통계 대시보드

**출시 기준**:
- 50-100명의 고객 확보
- 월 매출 100만원 달성
- 안정적 운영

---

### Phase 4: 확장 (4-6개월)

**목표**: 시장 점유율 확대

**구현 항목**:
- ✅ 발송 예약 기능
- ✅ A/B 테스트 지원
- ✅ 다국어 지원 (영어)
- ✅ 파트너 프로그램
- ✅ 워드프레스 플러그인
- ✅ 쇼핑몰 빌더 연동
- ✅ 고급 분석 도구
- ✅ 화이트라벨 솔루션

**출시 기준**:
- 100-200명의 고객 확보
- 월 매출 300만원 달성
- 파트너사 확보

---

## 13. 추가 비즈니스 아이디어

### 13.1 프리미엄 기능

**커스텀 발신번호** (+10,000원/월):
- 고객사 대표번호로 발송
- 브랜드 신뢰도 향상

**템플릿 커스터마이징** (+5,000원/월):
- 메시지 템플릿 자유 수정
- 회사 로고/브랜드 포함

**우선 발송 보장** (+20,000원/월):
- 대기 없이 즉시 발송
- 99.9% 발송 성공률 보장

**전담 고객지원** (+50,000원/월):
- 전화/카카오톡 직접 지원
- 30분 이내 응답 보장

### 13.2 파트너십

**웹 에이전시 제휴**:
- 에이전시 대상 대량 할인
- 리셀러 프로그램
- 수익 쉐어링 (10-20%)

**쇼핑몰 빌더 연동**:
- 카페24, 메이크샵 플러그인
- 원클릭 설치
- 무료 체험 제공

**CMS 플러그인**:
- 워드프레스 플러그인
- 그누보드 모듈
- 제로보드 스킨

### 13.3 마케팅 전략

**무료 체험**:
- 회원가입 시 50건 무료
- 신용카드 등록 불필요
- 체험 종료 후 자동 전환

**추천 프로그램**:
- 추천인/피추천인 각 1개월 할인
- 5명 추천 시 1개월 무료
- 추천 코드 시스템

**스타트업 지원 프로그램**:
- 창업 3년 이내 50% 할인
- 투자 유치 기업 3개월 무료
- 액셀러레이터 제휴

**콘텐츠 마케팅**:
- 블로그 (기술, 사용 사례)
- YouTube (튜토리얼)
- 이메일 뉴스레터

---

## 18. 개발 환경 구성

### 14.1 서버 환경

#### **크리딩 서버 (개발/테스트)**

```yaml
호스트: 175.126.176.97
도메인: krcc.kiam.kr
SSH 포트: 22
SSH 사용자: root
웹 서버: Apache (Nginx 없음!)
PHP: PHP-FPM
프로젝트 경로: /var/www/webapp/
포트 사용 현황:
  - 3007: krcc.kiam.kr (kreading)
  - 3009: mysms-auth.krcc.kiam.kr (신규 프로젝트)
```

**특징**:
- ✅ 안전한 개발 환경 (운영 서버 영향 없음)
- ✅ 자유로운 설치/삭제/재부팅
- ✅ 에러 발생 시 빠른 회복
- ✅ Git 버전 관리 완벽 지원
- ✅ 전체 기능 테스트 가능

#### **아이엠 서버 (프로덕션)**

```yaml
호스트: 222.239.248.226
도메인: kiam.kr
SSH 포트: 10022
SSH 사용자: root
SSH 비밀번호: onlykiam12#$
웹 서버: Apache (/opt/apache)
Apache 설정: /opt/apache/conf/httpd.conf
프로젝트 경로: /home/kiam/
포트 사용 현황:
  - 80/443: kiam.kr (메인 사이트)
  - 3007: krcc.kiam.kr (kreading)
  - 3008: mysms-auth.kiam.kr (신규 프로젝트)
```

**특징**:
- ⚠️ 운영 중인 서비스
- ⚠️ KIAM 메인 시스템 실행 중
- ✅ KIAM SMS 시스템 직접 연동
- ✅ 안정적인 프로덕션 환경

### 14.2 웹 서버 구성

**중요: Nginx 사용 금지!**

```
❌ Nginx 사용 안 함
  이유:
  - Apache와 충돌 발생
  - 포트 바인딩 문제
  - 설정 복잡도 증가
  
✅ Apache만 사용
  이유:
  - 기존 시스템과 호환
  - VirtualHost 설정 간단
  - PM2와 완벽 연동
  - 안정적 운영 검증됨
```

**현재 상태 확인**:

```bash
# krcc 서버
ps aux | grep nginx  # 결과: 없음
ps aux | grep httpd  # 결과: Apache 실행 중

# 아이엠 서버
ssh -p 10022 root@222.239.248.226 "ps aux | grep nginx"  # 결과: 없음
ssh -p 10022 root@222.239.248.226 "ps aux | grep httpd"  # 결과: Apache 실행 중
```

### 14.3 프로젝트 디렉토리 구조

#### **krcc 서버 (개발)**

```
/var/www/webapp/
├── kreading/                # 기존 프로젝트
│   ├── .env
│   ├── package.json
│   ├── next.config.js
│   └── ...
├── mysms-auth/              # 신규 프로젝트 ⭐
│   ├── .env
│   ├── .env.example
│   ├── package.json
│   ├── next.config.js
│   ├── app/
│   │   ├── page.tsx         # 홈페이지
│   │   ├── auth/
│   │   │   ├── register/
│   │   │   └── login/
│   │   ├── dashboard/
│   │   │   ├── page.tsx     # 대시보드
│   │   │   ├── phones/      # 휴대폰 관리
│   │   │   ├── api-keys/    # API 키 관리
│   │   │   └── statistics/  # 통계
│   │   └── api/
│   │       ├── v1/
│   │       │   ├── send/
│   │       │   ├── verify/
│   │       │   └── usage/
│   │       └── internal/    # 내부 API
│   ├── lib/
│   │   ├── db.ts            # 데이터베이스 연결
│   │   ├── kiam-api.ts      # KIAM API 클라이언트
│   │   ├── counting.ts      # 카운팅 로직
│   │   └── utils.ts
│   ├── migrations/          # DB 마이그레이션
│   │   ├── 001_create_users.sql
│   │   ├── 002_create_phone_numbers.sql
│   │   ├── 003_create_api_keys.sql
│   │   ├── 004_create_recipient_tracking.sql
│   │   └── ...
│   ├── public/
│   ├── deploy/              # 배포 스크립트
│   │   ├── backup.sh
│   │   ├── deploy.sh
│   │   └── rollback.sh
│   └── docs/
│       ├── API.md
│       └── SETUP.md
└── backups/                 # 백업 디렉토리
    └── mysms-auth_YYYYMMDD/
```

#### **아이엠 서버 (프로덕션)**

```
/home/kiam/
├── admin/                   # KIAM 관리자
├── iam/                     # IAM 시스템
├── kreading/                # kreading 프로젝트
├── mysms-auth/              # 신규 프로젝트 (배포됨) ⭐
│   ├── .env                 # 프로덕션 환경 변수
│   ├── package.json
│   ├── next.config.js
│   ├── .next/               # 빌드 결과
│   ├── app/
│   ├── lib/
│   ├── migrations/
│   ├── public/
│   └── deploy/
└── backups/
```

### 14.4 환경 변수 설정

#### **.env.example** (템플릿)

```bash
# 데이터베이스
DB_HOST=localhost
DB_PORT=3306
DB_USER=mysms_auth
DB_PASSWORD=your_password_here
DB_NAME=mysms_auth

# KIAM API
KIAM_API_BASE_URL=https://kiam.kr

# Next.js
NEXT_PUBLIC_API_URL=https://mysms-auth.kiam.kr/api
NEXT_PUBLIC_SITE_URL=https://mysms-auth.kiam.kr

# 세션/인증
NEXTAUTH_URL=https://mysms-auth.kiam.kr
NEXTAUTH_SECRET=your_secret_here_32_characters_minimum

# PG 결제 (아임포트)
IMPORT_CODE=imp_xxxxx
IMPORT_API_KEY=your_api_key
IMPORT_API_SECRET=your_api_secret

# 이메일
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=noreply@mysms-auth.kr
SMTP_PASSWORD=your_password

# 환경
NODE_ENV=production
PORT=3008
```

#### **krcc 개발 환경** (.env)

```bash
DB_HOST=localhost
DB_USER=root
DB_PASSWORD=root_password
DB_NAME=mysms_auth_dev

KIAM_API_BASE_URL=https://kiam.kr

NEXT_PUBLIC_API_URL=http://localhost:3009/api
NEXT_PUBLIC_SITE_URL=http://localhost:3009

NEXTAUTH_URL=http://localhost:3009
NEXTAUTH_SECRET=dev_secret_key_32_characters_min

NODE_ENV=development
PORT=3009
```

#### **아이엠 프로덕션 환경** (.env)

```bash
DB_HOST=localhost
DB_USER=mysms_auth
DB_PASSWORD=secure_password_here
DB_NAME=mysms_auth

KIAM_API_BASE_URL=https://kiam.kr

NEXT_PUBLIC_API_URL=https://mysms-auth.kiam.kr/api
NEXT_PUBLIC_SITE_URL=https://mysms-auth.kiam.kr

NEXTAUTH_URL=https://mysms-auth.kiam.kr
NEXTAUTH_SECRET=production_secret_key_32_chars

NODE_ENV=production
PORT=3008
```

---

## 19. 배포 전략 (krcc → 아이엠 서버)

### 15.1 2단계 배포 전략

```
Phase 1: krcc 서버 개발 (안전)
  ↓
완전한 테스트 및 검증
  ↓
Phase 2: 아이엠 서버 이전 (신중)
```

### 15.2 Phase 1: krcc 서버 개발

**목표**: 안전한 환경에서 완전한 개발 및 테스트

**개발 항목**:

```markdown
1. ✅ 데이터베이스 설계 구현
   - users, phone_numbers, api_keys
   - recipient_tracking (카운팅)
   - sms_logs, subscriptions, payments
   - usage_stats

2. ✅ API 서버 구축
   - POST /v1/send (인증번호 발송)
   - POST /v1/verify (인증번호 확인)
   - GET /v1/usage (사용량 조회)
   - 카운팅 로직 완전 구현

3. ✅ 프론트엔드 개발
   - 홈페이지
   - 회원가입/로그인
   - 대시보드
   - 휴대폰 관리
   - API 키 관리
   - 통계 페이지

4. ✅ 카운팅 시스템
   - recipient_tracking 추적
   - 동일인 4회 무료
   - 월 2,000명 무료
   - 자동 폰 전환
   - Cron Job 리셋

5. ✅ 충분한 테스트
   - 기능 테스트 (모든 API)
   - 부하 테스트 (동시 100명)
   - 카운팅 검증 (시나리오별)
   - 에러 처리 테스트

6. ✅ 문서화
   - API 문서
   - 배포 가이드
   - 환경 변수 정리
   - DB 마이그레이션 스크립트
```

**개발 흐름**:

```bash
# 1. 프로젝트 생성
cd /var/www/webapp
npx create-next-app@latest mysms-auth --typescript --tailwind --app
cd mysms-auth

# 2. 의존성 설치
npm install mysql2 bcryptjs jsonwebtoken nanoid
npm install -D @types/bcryptjs @types/jsonwebtoken

# 3. 데이터베이스 생성
mysql -u root -p
CREATE DATABASE mysms_auth_dev CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'mysms_auth'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON mysms_auth_dev.* TO 'mysms_auth'@'localhost';
FLUSH PRIVILEGES;

# 4. 마이그레이션 실행
for file in migrations/*.sql; do
  mysql -u mysms_auth -p mysms_auth_dev < "$file"
done

# 5. 환경 변수 설정
cp .env.example .env
vim .env  # 환경 변수 수정

# 6. 개발 서버 실행
npm run dev -- -p 3009

# 7. PM2로 실행
npm run build
pm2 start npm --name "mysms-auth-dev" -- start -- -p 3009
pm2 save
```

**테스트 URL**:
- 개발: http://localhost:3009
- 테스트: https://mysms-auth.krcc.kiam.kr (Apache 설정 후)

**완료 기준**:
- ✅ 모든 기능 정상 작동
- ✅ 테스트 시나리오 통과
- ✅ 문서화 완료
- ✅ Git 저장소에 푸시
- ✅ 배포 스크립트 준비

---

### 15.3 Phase 2: 아이엠 서버 이전

**목표**: 안전하고 신중한 프로덕션 배포

⚠️ **주의사항**:
- 운영 서버에 영향 없도록 단계별 진행
- 각 단계마다 검증 후 진행
- 롤백 계획 항상 준비

#### **Step 1: 준비 작업** (안전함)

```bash
# SSH 접속
ssh -p 10022 root@222.239.248.226

# 프로젝트 디렉토리 생성
cd /home/kiam
mkdir mysms-auth
cd mysms-auth

# Git 저장소 클론
git clone https://github.com/your-repo/mysms-auth.git .
# 또는 rsync로 직접 복사
# rsync -avz -e "ssh -p 10022" /var/www/webapp/mysms-auth/ root@222.239.248.226:/home/kiam/mysms-auth/

# 확인
ls -la
```

#### **Step 2: 데이터베이스 생성** (격리됨)

```bash
# MySQL 접속
mysql -u root -p

# 데이터베이스 생성
CREATE DATABASE mysms_auth CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

# 사용자 생성
CREATE USER 'mysms_auth'@'localhost' IDENTIFIED BY 'secure_password_here';
GRANT ALL PRIVILEGES ON mysms_auth.* TO 'mysms_auth'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# 마이그레이션 실행
cd /home/kiam/mysms-auth/migrations
for file in *.sql; do
  echo "Executing: $file"
  mysql -u mysms_auth -p mysms_auth < "$file"
  if [ $? -eq 0 ]; then
    echo "✅ $file completed"
  else
    echo "❌ $file failed"
    exit 1
  fi
done

# 검증
mysql -u mysms_auth -p mysms_auth -e "SHOW TABLES;"
```

#### **Step 3: 환경 변수 설정**

```bash
cd /home/kiam/mysms-auth

# .env 파일 생성
cp .env.example .env
vim .env

# 프로덕션 환경 변수 입력
# (위의 14.4 참고)

# 검증
cat .env | grep -v "^#" | grep -v "^$"
```

#### **Step 4: 의존성 설치**

```bash
cd /home/kiam/mysms-auth

# Node.js 버전 확인
node -v  # v18 이상 필요
npm -v

# 의존성 설치
npm install

# 설치 확인
ls -la node_modules | wc -l
```

#### **Step 5: 빌드**

```bash
cd /home/kiam/mysms-auth

# 프로덕션 빌드
NODE_ENV=production npm run build

# 빌드 확인
ls -la .next
```

#### **Step 6: 포트 확인**

```bash
# 3008 포트 사용 여부 확인
netstat -tlnp | grep 3008

# 비어있으면 OK!
# 사용 중이면 다른 포트 선택 (예: 3010)
```

#### **Step 7: PM2 실행**

```bash
cd /home/kiam/mysms-auth

# PM2로 실행
pm2 start npm --name "mysms-auth" -- start -- -p 3008

# 로그 확인
pm2 logs mysms-auth --lines 50

# 상태 확인
pm2 status

# 자동 시작 설정
pm2 save
pm2 startup
```

**롤백 방법** (문제 발생 시):

```bash
# PM2 중지 및 삭제
pm2 stop mysms-auth
pm2 delete mysms-auth
pm2 save

# 포트 해제 확인
netstat -tlnp | grep 3008
```

#### **Step 8: Apache VirtualHost 설정**

(자세한 내용은 섹션 16 참고)

```bash
# Apache 설정 파일 백업
cp /opt/apache/conf/httpd.conf /opt/apache/conf/httpd.conf.backup

# VirtualHost 추가
vim /opt/apache/conf/httpd.conf

# 설정 테스트
/opt/apache/bin/apachectl configtest

# Apache 재시작 (graceful)
/opt/apache/bin/apachectl graceful
```

**롤백 방법**:

```bash
# 백업 복구
cp /opt/apache/conf/httpd.conf.backup /opt/apache/conf/httpd.conf

# Apache 재시작
/opt/apache/bin/apachectl graceful
```

---

### 15.4 완전 롤백 계획

**전체 시스템 롤백**:

```bash
#!/bin/bash
# rollback_complete.sh

echo "🔄 전체 롤백 시작..."

# Step 1: PM2 중지
echo "1. PM2 프로세스 중지..."
pm2 stop mysms-auth
pm2 delete mysms-auth
pm2 save

# Step 2: Apache 설정 복구
echo "2. Apache 설정 복구..."
cp /opt/apache/conf/httpd.conf.backup /opt/apache/conf/httpd.conf
/opt/apache/bin/apachectl graceful

# Step 3: 프로젝트 디렉토리 삭제
echo "3. 프로젝트 디렉토리 삭제..."
rm -rf /home/kiam/mysms-auth

# Step 4: 데이터베이스 삭제 (선택적)
read -p "데이터베이스도 삭제하시겠습니까? (y/N): " confirm
if [ "$confirm" = "y" ] || [ "$confirm" = "Y" ]; then
  echo "4. 데이터베이스 삭제..."
  mysql -u root -p -e "DROP DATABASE IF EXISTS mysms_auth;"
  mysql -u root -p -e "DROP USER IF EXISTS 'mysms_auth'@'localhost';"
  mysql -u root -p -e "FLUSH PRIVILEGES;"
fi

echo "✅ 롤백 완료!"
```

---

### 15.5 배포 자동화 패키지

#### **1. 백업 스크립트** (krcc → 파일)

```bash
#!/bin/bash
# deploy/backup.sh

DATETIME=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/www/webapp/backups/mysms-auth_$DATETIME"

echo "📦 백업 시작: $BACKUP_DIR"

mkdir -p "$BACKUP_DIR"

# 데이터베이스 백업
echo "1. 데이터베이스 백업..."
mysqldump -u root -p mysms_auth_dev > "$BACKUP_DIR/database.sql"

# 코드 백업
echo "2. 코드 백업..."
cp -r /var/www/webapp/mysms-auth "$BACKUP_DIR/code"

# .env 백업
echo "3. 환경 변수 백업..."
cp /var/www/webapp/mysms-auth/.env "$BACKUP_DIR/.env.backup"

# 압축
echo "4. 압축..."
tar -czf "$BACKUP_DIR.tar.gz" -C /var/www/webapp/backups "mysms-auth_$DATETIME"
rm -rf "$BACKUP_DIR"

echo "✅ 백업 완료: $BACKUP_DIR.tar.gz"
```

#### **2. 배포 스크립트** (아이엠 서버)

```bash
#!/bin/bash
# deploy/deploy.sh

set -e  # 에러 발생 시 중단

echo "🚀 배포 시작..."

# 작업 디렉토리
PROJECT_DIR="/home/kiam/mysms-auth"
cd "$PROJECT_DIR"

# Step 1: Git Pull (또는 rsync)
echo "1. 코드 업데이트..."
git pull origin main
# 또는: rsync -avz ...

# Step 2: 의존성 업데이트
echo "2. 의존성 설치..."
npm install --production

# Step 3: 빌드
echo "3. 빌드..."
NODE_ENV=production npm run build

# Step 4: DB 마이그레이션 (있다면)
echo "4. DB 마이그레이션..."
# for file in migrations/*.sql; do
#   mysql -u mysms_auth -p mysms_auth < "$file"
# done

# Step 5: PM2 재시작
echo "5. PM2 재시작..."
pm2 restart mysms-auth

# Step 6: 로그 확인
echo "6. 로그 확인..."
pm2 logs mysms-auth --lines 20 --nostream

echo "✅ 배포 완료!"
echo "🌐 https://mysms-auth.kiam.kr"
```

#### **3. 롤백 스크립트**

```bash
#!/bin/bash
# deploy/rollback.sh

set -e

echo "🔄 롤백 시작..."

read -p "백업 파일 경로를 입력하세요: " BACKUP_FILE

if [ ! -f "$BACKUP_FILE" ]; then
  echo "❌ 백업 파일을 찾을 수 없습니다: $BACKUP_FILE"
  exit 1
fi

PROJECT_DIR="/home/kiam/mysms-auth"

# Step 1: PM2 중지
echo "1. PM2 중지..."
pm2 stop mysms-auth

# Step 2: 현재 코드 백업
echo "2. 현재 코드 백업..."
mv "$PROJECT_DIR" "${PROJECT_DIR}_rollback_$(date +%Y%m%d_%H%M%S)"

# Step 3: 백업 복원
echo "3. 백업 복원..."
mkdir -p "$PROJECT_DIR"
tar -xzf "$BACKUP_FILE" -C /home/kiam/
mv "/home/kiam/mysms-auth_"* "$PROJECT_DIR"

# Step 4: PM2 재시작
echo "4. PM2 재시작..."
cd "$PROJECT_DIR"
pm2 start npm --name "mysms-auth" -- start -- -p 3008

echo "✅ 롤백 완료!"
```

---

### 15.6 배포 타임라인

**Week 1-2: krcc 서버 개발**

```
Day 1-2:   프로젝트 생성, DB 설계
Day 3-5:   API 구현 (send, verify, usage)
Day 6-8:   프론트엔드 개발 (대시보드)
Day 9-10:  카운팅 로직 구현
Day 11-12: 테스트 및 버그 수정
Day 13-14: 문서화 및 배포 준비
```

**Week 3: 아이엠 서버 이전 (1일 작업)**

```
Day 1 (오전):
  09:00 - 백업 생성
  09:30 - 아이엠 서버 접속 확인
  10:00 - Git/rsync로 코드 전송
  10:30 - DB 생성 및 마이그레이션
  11:00 - 환경 변수 설정
  11:30 - 의존성 설치 및 빌드

Day 1 (오후):
  13:00 - PM2 실행 및 테스트
  14:00 - Apache VirtualHost 설정
  15:00 - DNS 설정 (필요 시)
  16:00 - 최종 테스트
  17:00 - 모니터링 설정
  18:00 - 완료 및 문서화
```

---

## 20. Apache 설정 가이드

### 16.1 Apache VirtualHost 설정

#### **krcc 서버 설정**

```apache
# /etc/httpd/conf/httpd.conf 또는 /etc/httpd/conf.d/mysms-auth.conf

<VirtualHost *:80>
    ServerName mysms-auth.krcc.kiam.kr
    ServerAlias www.mysms-auth.krcc.kiam.kr
    
    # 로그 설정
    ErrorLog /var/log/httpd/mysms-auth-error.log
    CustomLog /var/log/httpd/mysms-auth-access.log combined
    
    # Proxy 설정
    ProxyPreserveHost On
    ProxyPass / http://localhost:3009/
    ProxyPassReverse / http://localhost:3009/
    
    # WebSocket 지원 (Next.js HMR용)
    RewriteEngine On
    RewriteCond %{HTTP:Upgrade} =websocket [NC]
    RewriteRule /(.*)           ws://localhost:3009/$1 [P,L]
    RewriteCond %{HTTP:Upgrade} !=websocket [NC]
    RewriteRule /(.*)           http://localhost:3009/$1 [P,L]
</VirtualHost>
```

#### **아이엠 서버 설정**

```apache
# /opt/apache/conf/httpd.conf

# 1. 기존 설정 확인
# Listen 지시어가 있는지 확인
Listen 80
Listen 443

# 2. Proxy 모듈 활성화
LoadModule proxy_module modules/mod_proxy.so
LoadModule proxy_http_module modules/mod_proxy_http.so
LoadModule proxy_wstunnel_module modules/mod_proxy_wstunnel.so
LoadModule rewrite_module modules/mod_rewrite.so

# 3. VirtualHost 추가
<VirtualHost *:80>
    ServerName mysms-auth.kiam.kr
    ServerAlias www.mysms-auth.kiam.kr
    
    # 로그
    ErrorLog logs/mysms-auth-error.log
    CustomLog logs/mysms-auth-access.log combined
    
    # Proxy
    ProxyPreserveHost On
    ProxyPass / http://localhost:3008/
    ProxyPassReverse / http://localhost:3008/
    
    # WebSocket
    RewriteEngine On
    RewriteCond %{HTTP:Upgrade} =websocket [NC]
    RewriteRule /(.*)           ws://localhost:3008/$1 [P,L]
</VirtualHost>

# 4. HTTPS (SSL) 설정
<VirtualHost *:443>
    ServerName mysms-auth.kiam.kr
    ServerAlias www.mysms-auth.kiam.kr
    
    # SSL 인증서
    SSLEngine on
    SSLCertificateFile /path/to/cert.pem
    SSLCertificateKeyFile /path/to/key.pem
    SSLCertificateChainFile /path/to/chain.pem
    
    # 로그
    ErrorLog logs/mysms-auth-ssl-error.log
    CustomLog logs/mysms-auth-ssl-access.log combined
    
    # Proxy
    ProxyPreserveHost On
    ProxyPass / http://localhost:3008/
    ProxyPassReverse / http://localhost:3008/
    
    # WebSocket
    RewriteEngine On
    RewriteCond %{HTTP:Upgrade} =websocket [NC]
    RewriteRule /(.*)           ws://localhost:3008/$1 [P,L]
</VirtualHost>
```

### 16.2 Apache 명령어

```bash
# 설정 파일 테스트
apachectl configtest
# 또는
/opt/apache/bin/apachectl configtest

# Apache 재시작 (graceful)
apachectl graceful
# 또는
/opt/apache/bin/apachectl graceful

# Apache 완전 재시작
systemctl restart httpd
# 또는
/opt/apache/bin/apachectl restart

# Apache 상태 확인
systemctl status httpd
# 또는
/opt/apache/bin/apachectl status

# 로그 확인
tail -f /var/log/httpd/mysms-auth-error.log
# 또는
tail -f /opt/apache/logs/mysms-auth-error.log
```

### 16.3 SSL 인증서 (Let's Encrypt)

```bash
# Certbot 설치 (CentOS/RHEL)
yum install certbot python3-certbot-apache

# SSL 인증서 발급
certbot certonly --apache -d mysms-auth.kiam.kr -d www.mysms-auth.kiam.kr

# 자동 갱신 테스트
certbot renew --dry-run

# Cron Job 설정 (자동 갱신)
crontab -e
# 매일 새벽 3시 갱신 시도
0 3 * * * certbot renew --quiet --post-hook "apachectl graceful"
```

### 16.4 문제 해결

#### **문제 1: 502 Bad Gateway**

```bash
# 원인: PM2 프로세스가 실행되지 않음
pm2 status
pm2 start mysms-auth

# 원인: 포트가 다름
# Apache 설정에서 포트 확인
grep "ProxyPass" /opt/apache/conf/httpd.conf

# PM2 포트 확인
pm2 logs mysms-auth | grep "ready"
```

#### **문제 2: 403 Forbidden**

```bash
# 원인: SELinux 설정
setsebool -P httpd_can_network_connect 1

# 원인: 방화벽
firewall-cmd --permanent --add-service=http
firewall-cmd --permanent --add-service=https
firewall-cmd --reload
```

#### **문제 3: WebSocket 연결 실패**

```bash
# mod_proxy_wstunnel 모듈 확인
apachectl -M | grep proxy_wstunnel

# 없으면 모듈 활성화
vim /opt/apache/conf/httpd.conf
# LoadModule proxy_wstunnel_module modules/mod_proxy_wstunnel.so 추가

apachectl graceful
```

---

## 21. 자동화 스크립트

### 17.1 환경 체크 스크립트

```bash
#!/bin/bash
# scripts/check_environment.sh

echo "🔍 환경 체크 시작..."
echo ""

# 1. Node.js 버전
echo "1. Node.js 버전:"
node -v
echo ""

# 2. npm 버전
echo "2. npm 버전:"
npm -v
echo ""

# 3. MySQL 연결
echo "3. MySQL 연결:"
mysql -u root -p -e "SELECT VERSION();"
echo ""

# 4. Apache 상태
echo "4. Apache 상태:"
systemctl status httpd | grep "Active"
echo ""

# 5. PM2 상태
echo "5. PM2 프로세스:"
pm2 status
echo ""

# 6. 포트 사용 현황
echo "6. 포트 사용 현황:"
netstat -tlnp | grep -E ":(80|443|3007|3008|3009)"
echo ""

# 7. 디스크 공간
echo "7. 디스크 공간:"
df -h | grep -E "Filesystem|/$"
echo ""

# 8. 메모리 사용량
echo "8. 메모리:"
free -h
echo ""

echo "✅ 환경 체크 완료!"
```

### 17.2 데이터베이스 마이그레이션 스크립트

```bash
#!/bin/bash
# scripts/migrate.sh

set -e

DB_USER="mysms_auth"
DB_NAME="mysms_auth"
MIGRATION_DIR="./migrations"

echo "📊 데이터베이스 마이그레이션 시작..."
echo ""

read -sp "MySQL 비밀번호: " DB_PASS
echo ""

# 마이그레이션 파일 순회
for file in "$MIGRATION_DIR"/*.sql; do
  filename=$(basename "$file")
  echo "실행 중: $filename"
  
  mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" < "$file"
  
  if [ $? -eq 0 ]; then
    echo "✅ $filename 완료"
  else
    echo "❌ $filename 실패"
    exit 1
  fi
  
  echo ""
done

echo "✅ 모든 마이그레이션 완료!"

# 테이블 목록 확인
echo ""
echo "📋 테이블 목록:"
mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" -e "SHOW TABLES;"
```

### 17.3 헬스 체크 스크립트

```bash
#!/bin/bash
# scripts/health_check.sh

URL="https://mysms-auth.kiam.kr"
API_URL="$URL/api/health"

echo "🏥 헬스 체크: $URL"
echo ""

# 1. HTTP 상태 코드
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$URL")
echo "HTTP 상태 코드: $HTTP_CODE"

if [ "$HTTP_CODE" -eq 200 ]; then
  echo "✅ 사이트 정상"
else
  echo "❌ 사이트 오류"
  exit 1
fi

echo ""

# 2. API 헬스 체크
API_RESPONSE=$(curl -s "$API_URL")
echo "API 응답: $API_RESPONSE"

if echo "$API_RESPONSE" | grep -q '"status":"ok"'; then
  echo "✅ API 정상"
else
  echo "❌ API 오류"
  exit 1
fi

echo ""

# 3. PM2 프로세스 체크
PM2_STATUS=$(pm2 jlist | jq '.[] | select(.name=="mysms-auth") | .pm2_env.status')
echo "PM2 상태: $PM2_STATUS"

if [ "$PM2_STATUS" = '"online"' ]; then
  echo "✅ PM2 정상"
else
  echo "❌ PM2 오류"
  exit 1
fi

echo ""
echo "✅ 모든 헬스 체크 통과!"
```

### 17.4 로그 모니터링 스크립트

```bash
#!/bin/bash
# scripts/monitor_logs.sh

echo "📊 실시간 로그 모니터링..."
echo ""
echo "Ctrl+C로 종료"
echo ""

# PM2 로그
pm2 logs mysms-auth --lines 50
```

---

## 14. 보안 및 규정 준수

### 14.1 보안 정책

**데이터 보안**:
- 비밀번호 해싱 (bcrypt)
- API 키 암호화
- HTTPS 강제
- SQL Injection 방어

**접근 제어**:
- IP 화이트리스트
- API Rate Limiting
- 세션 관리
- 2FA (향후)

### 14.2 개인정보 처리

**개인정보보호법 준수**:
- 개인정보 처리방침 게시
- 14세 미만 수집 금지
- 동의 절차
- 파기 정책

**휴대폰 번호 보호**:
- 암호화 저장
- 최소 수집 원칙
- 목적 외 사용 금지

---

## 15. 마일스톤 및 목표

### 3개월 목표
- ✅ MVP 출시
- ✅ 베타 사용자 10명
- ✅ 피드백 수집 및 개선

### 6개월 목표
- ✅ 유료 서비스 론칭
- ✅ 유료 고객 50명
- ✅ 월 매출 50만원

### 12개월 목표
- ✅ 고객 200명
- ✅ 월 매출 300만원
- ✅ 파트너 5곳
- ✅ SDK 배포

---

## 16. 예산 및 비용

### 초기 투자 (MVP)
- 개발 비용: 500만원
- 서버 비용: 10만원/월
- 도메인/SSL: 5만원/년
- PG 수수료: 3.5%

### 운영 비용 (월)
- 서버: 10-20만원
- SMS (KIAM): 사용량 기반
- 이메일: 1-5만원
- 마케팅: 10-50만원

---

## 17. FAQ

**Q: KIAM 시스템이 다운되면?**
- A: 백업 SMS 서비스 자동 전환

**Q: 일일 한도 초과 시?**
- A: 자동으로 다음 휴대폰 사용

**Q: 환불 정책은?**
- A: 7일 이내 전액 환불

**Q: API 키 유출 시?**
- A: 즉시 재발급 가능

---

## 18. 연락처

**개발팀**: dev@mysms-auth.kr  
**고객지원**: support@mysms-auth.kr  
**파트너십**: partners@mysms-auth.kr

---

**문서 버전**: 4.0.0 (KIAM 회원 시스템 완전 통합)  
**마지막 업데이트**: 2026-01-05  
**작성자**: 온리원연구소

## 주요 변경 사항 (v4.0.0)

### KIAM 회원 시스템 완전 통합 ⭐ **핵심!**
1. **KIAM 회원 테이블 연동**: mysms-auth 회원가입 시 KIAM Gn_Member에도 자동 생성
2. **users 테이블 수정**: `kiam_mem_id` 필드 추가 (FK → kiam.Gn_Member.mem_id)
3. **통합 회원가입 프로세스**: 
   - Step 1: KIAM DB에 회원 생성 (mem_type = 'sms_api')
   - Step 2: mysms_auth DB에 회원 생성 (kiam_mem_id 연결)
   - Step 3: Free 플랜 자동 생성
4. **통합 로그인**: 양쪽 DB 확인 후 세션 생성
5. **KIAM 관리자 페이지 조인**: `/admin/mysms_members.php` 신규 페이지
6. **통합 통계**: KIAM 관리자가 모든 고객 확인 가능
7. **회원 유형 구분**: mem_type = 'sms_api'로 mysms-auth 회원 구분

**통합의 이점**:
- ✅ KIAM 전체 시스템 통합 관리
- ✅ 통합 회원 데이터베이스
- ✅ KIAM 관리자 페이지에서 확인
- ✅ SSO (Single Sign-On) 가능
- ✅ 통합 과금 및 통계

## 주요 변경 사항 (v3.0.0)

### 개발 환경 및 배포 전략 추가 ⭐
1. **Nginx 사용 금지**: Apache만 사용하여 포트 충돌 방지
2. **2단계 배포 전략**: krcc 개발 → 아이엠 서버 이전
3. **상세 환경 구성**: 개발/프로덕션 환경 변수 및 디렉토리 구조
4. **Apache VirtualHost 설정**: 상세 설정 가이드 및 문제 해결
5. **자동화 스크립트**: 백업/배포/롤백/헬스체크 스크립트
6. **배포 타임라인**: 단계별 배포 일정 및 체크리스트
7. **완전 롤백 계획**: 안전한 롤백 절차

## 주요 변경 사항 (v2.0.0)

### 카운팅 로직 추가 ⭐
1. **동일인 4회 무료 정책**: 같은 번호에게 한달 4회까지 무료
2. **월간 2,000명 무료**: 서로 다른 사람 2,000명까지 무료
3. **자동 폰 전환**: 한도 도달 시 자동으로 다음 폰 사용
4. **recipient_tracking 테이블**: 수신자별 발송 횟수 추적
5. **phone_numbers 테이블**: 카운팅 필드 추가
6. **일일/월간 리셋 로직**: Cron Job으로 자동 리셋
7. **상세 카운팅 알고리즘**: JavaScript 예제 코드 포함

### 요금제 재설계
- Basic: 월 2,000명 (13일)
- Standard: 월 4,000명 (26일)
- Professional: 월 10,000명 (전월 가능)
- Enterprise: 월 20,000명+ (전월 가능)

---
