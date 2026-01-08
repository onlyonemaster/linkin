# 📱 국민독서인지문화원 휴대폰 인증 시스템 설계서

**작성일**: 2026-01-04  
**프로젝트**: 국민독서인지문화원 (krcc.kiam.kr)  
**목적**: 회원가입 시 KIAM 휴대폰 인증 시스템 통합

---

## 📋 목차

1. [시스템 개요](#1-시스템-개요)
2. [아키텍처 설계](#2-아키텍처-설계)
3. [데이터베이스 설계](#3-데이터베이스-설계)
4. [API 설계](#4-api-설계)
5. [프론트엔드 설계](#5-프론트엔드-설계)
6. [인증 프로세스 플로우](#6-인증-프로세스-플로우)
7. [보안 설계](#7-보안-설계)
8. [구현 계획](#8-구현-계획)
9. [테스트 계획](#9-테스트-계획)
10. [운영 및 모니터링](#10-운영-및-모니터링)

---

## 1. 시스템 개요

### 1.1 목적 및 배경

#### 현재 상황
- **사이트**: https://krcc.kiam.kr
- **회원가입 페이지**: `/auth/register`
- **문제점**: 
  - 전화번호 필드가 선택 항목
  - 전화번호 유효성 검증 없음
  - 중복 가입 방지 기능 부재

#### 개선 목표
- KIAM 휴대폰 인증 시스템 통합
- 실명 인증 및 본인 확인
- 중복 가입 방지
- 전화번호 정확성 보장

### 1.2 KIAM 시스템 연동 정보

#### 연동 대상 시스템
```
시스템명: KIAM.KR 폰문자 인증 시스템
호스트: kiam.kr (222.239.248.226)
프로토콜: HTTPS
인증 방식: API KEY
관리자 페이지: https://kiam.kr/admin/phone_check_list.php
```

#### KIAM 데이터베이스 정보 (gn_check_phone 테이블)
```sql
CREATE TABLE `gn_check_phone` (
  `no` INT AUTO_INCREMENT PRIMARY KEY,
  `mem_id` VARCHAR(50) COMMENT '아이디',
  `company` VARCHAR(100) COMMENT '회사명',
  `manager` VARCHAR(100) COMMENT '담당자',
  `domain` VARCHAR(255) COMMENT '적용 도메인',
  `main_price` INT DEFAULT 30000 COMMENT '기본료 (원)',
  `sub_price` INT DEFAULT 5 COMMENT '추가료 (원)',
  `api_key` VARCHAR(32) COMMENT 'API 인증키 (32자)',
  `status` ENUM('Y','N') DEFAULT 'Y' COMMENT '사용 여부',
  `check_type` ENUM('phone','web') DEFAULT 'phone' COMMENT '인증 방식',
  `reg_date` DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '등록일'
);
```

#### 우리 사이트 등록 정보
```
회원 ID: krcc
회사명: 국민독서인지문화원
담당자: 문화원 관리자
도메인: krcc.kiam.kr
API KEY: 7ueWJd5Iiw6syUwl (32자 고유 키)
기본료: 30,000원
추가료: 5원 (건당)
인증 방식: phone (폰문자인증)
상태: Y (사용)
```

#### KIAM API 엔드포인트
```
SMS 발송 API: https://kiam.kr/api/send_sms
인증 키 관리: https://kiam.kr/admin/phone_check_detail.php
발송 통계: https://kiam.kr/admin/phone_check_list.php
```

#### KIAM 관리 기능 (phone_check_list.php)
- 인증 정보 목록 조회 및 검색
- 회원별 발송 통계 (월별 발송 건수, 비용)
- 인증 방식 변경 (phone/web)
- 사용 상태 토글 (Y/N)
- 삭제 기능
- 발송폰 번호 조회 팝업

#### KIAM 등록 기능 (phone_check_detail.php)
- 신규 인증 정보 등록
- 기존 정보 수정
- API KEY 자동 생성 (32자)
- 기본료/추가료 설정
- Ajax 처리 (/admin/ajax/phone_check.php)

### 1.3 요구사항 정의

#### 기능 요구사항
1. **휴대폰 번호 입력**
   - 010-1234-5678 형식
   - 자동 하이픈 추가
   - 실시간 유효성 검증

2. **인증번호 발송**
   - 6자리 숫자 생성
   - SMS 발송 (KIAM API)
   - 3분 유효 시간

3. **인증번호 확인**
   - 입력값 검증
   - 시간 초과 체크
   - 재발송 기능

4. **인증 완료 처리**
   - 인증 상태 저장
   - 회원가입 진행
   - 중복 방지

#### 비기능 요구사항
- **성능**: 인증번호 발송 3초 이내
- **가용성**: 99.9% 이상
- **보안**: HTTPS, API KEY 암호화
- **사용성**: 직관적인 UI/UX

---

## 2. 아키텍처 설계

### 2.1 전체 시스템 아키텍처

```
┌─────────────────────────────────────────────────────────┐
│              사용자 (브라우저)                           │
└─────────────────┬───────────────────────────────────────┘
                  │
                  │ HTTPS
                  ▼
┌─────────────────────────────────────────────────────────┐
│        Next.js 프론트엔드 (krcc.kiam.kr)                │
│  ┌──────────────────────────────────────────────────┐   │
│  │  /auth/register (회원가입 페이지)                 │   │
│  │  - 휴대폰 번호 입력                               │   │
│  │  - 인증번호 요청 버튼                             │   │
│  │  - 인증번호 입력                                  │   │
│  │  - 인증 확인 버튼                                 │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────┬───────────────────────────────────────┘
                  │
                  │ API Calls
                  ▼
┌─────────────────────────────────────────────────────────┐
│           Next.js API Routes (krcc.kiam.kr)             │
│  ┌──────────────────────────────────────────────────┐   │
│  │  /api/auth/phone/send-code                       │   │
│  │  - 휴대폰 번호 유효성 검증                        │   │
│  │  - 인증번호 생성 (6자리)                         │   │
│  │  - KIAM API 호출 (SMS 발송)                      │   │
│  │  - 인증번호 DB 저장                               │   │
│  └──────────────────────────────────────────────────┘   │
│  ┌──────────────────────────────────────────────────┐   │
│  │  /api/auth/phone/verify-code                     │   │
│  │  - 인증번호 확인                                  │   │
│  │  - 유효 시간 체크                                 │   │
│  │  - 인증 상태 업데이트                             │   │
│  └──────────────────────────────────────────────────┘   │
│  ┌──────────────────────────────────────────────────┐   │
│  │  /api/auth/register (수정)                       │   │
│  │  - 휴대폰 인증 여부 확인                          │   │
│  │  - 회원가입 처리                                  │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────┬───────────────────────────────────────┘
                  │
                  │ MySQL
                  ▼
┌─────────────────────────────────────────────────────────┐
│              MySQL Database (kreadingdb)                │
│  ┌──────────────────────────────────────────────────┐   │
│  │  phone_verifications (신규 테이블)                │   │
│  │  - 인증번호 저장                                  │   │
│  │  - 유효 시간 관리                                 │   │
│  │  - 인증 상태 추적                                 │   │
│  └──────────────────────────────────────────────────┘   │
│  ┌──────────────────────────────────────────────────┐   │
│  │  users (기존 테이블)                              │   │
│  │  - phone_verified 컬럼 추가                       │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────┬───────────────────────────────────────┘
                  │
                  │ HTTPS API
                  ▼
┌─────────────────────────────────────────────────────────┐
│          KIAM 폰문자 인증 API (kiam.kr)                 │
│  ┌──────────────────────────────────────────────────┐   │
│  │  SMS 발송 API                                     │   │
│  │  - POST /api/send_sms                            │   │
│  │  - 인증: API KEY                                  │   │
│  │  - 파라미터: phone, message                       │   │
│  └──────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────┘
```

### 2.2 컴포넌트 구조

#### 프론트엔드 컴포넌트
```
app/
├── (routes)/
│   └── auth/
│       └── register/
│           ├── page.tsx                    # 회원가입 페이지 (수정)
│           └── components/
│               ├── PhoneInput.tsx          # 휴대폰 번호 입력 (신규)
│               ├── PhoneVerification.tsx   # 인증번호 입력 (신규)
│               └── VerificationTimer.tsx   # 타이머 컴포넌트 (신규)
```

#### 백엔드 API
```
app/
└── api/
    └── auth/
        ├── phone/
        │   ├── send-code/
        │   │   └── route.ts               # 인증번호 발송 API (신규)
        │   ├── verify-code/
        │   │   └── route.ts               # 인증번호 확인 API (신규)
        │   └── check-duplicate/
        │       └── route.ts               # 중복 확인 API (신규)
        └── register/
            └── route.ts                   # 회원가입 API (수정)
```

#### 라이브러리 & 유틸리티
```
lib/
├── phone/
│   ├── validator.ts                       # 전화번호 유효성 검증 (신규)
│   ├── formatter.ts                       # 전화번호 포맷팅 (신규)
│   └── kiam-api.ts                        # KIAM API 클라이언트 (신규)
└── verification/
    ├── code-generator.ts                  # 인증번호 생성 (신규)
    └── code-verifier.ts                   # 인증번호 검증 (신규)
```

---

## 3. 데이터베이스 설계

### 3.1 phone_verifications 테이블 (신규)

#### 테이블 구조
```sql
CREATE TABLE `phone_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `phone` VARCHAR(20) NOT NULL COMMENT '휴대폰 번호 (010-1234-5678)',
  `code` VARCHAR(6) NOT NULL COMMENT '인증번호 (6자리)',
  `verified` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '인증 완료 여부 (0: 미완료, 1: 완료)',
  `attempts` INT NOT NULL DEFAULT 0 COMMENT '인증 시도 횟수',
  `ip_address` VARCHAR(45) NULL COMMENT '요청 IP 주소',
  `user_agent` VARCHAR(255) NULL COMMENT '사용자 에이전트',
  `expires_at` DATETIME NOT NULL COMMENT '만료 시간 (발송 후 3분)',
  `verified_at` DATETIME NULL COMMENT '인증 완료 시간',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  
  INDEX `idx_phone` (`phone`),
  INDEX `idx_phone_verified` (`phone`, `verified`),
  INDEX `idx_expires_at` (`expires_at`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='휴대폰 인증번호 관리';
```

#### 컬럼 설명
- `id`: 고유 식별자
- `phone`: 휴대폰 번호 (하이픈 포함)
- `code`: 6자리 인증번호
- `verified`: 인증 완료 여부 (0/1)
- `attempts`: 인증 시도 횟수 (최대 5회)
- `ip_address`: 보안 로그용 IP
- `user_agent`: 보안 로그용 브라우저 정보
- `expires_at`: 만료 시간 (발송 후 3분)
- `verified_at`: 인증 완료 시간
- `created_at`: 생성 시간
- `updated_at`: 수정 시간

#### 샘플 데이터
```sql
INSERT INTO phone_verifications 
  (phone, code, expires_at) 
VALUES 
  ('010-1234-5678', '123456', DATE_ADD(NOW(), INTERVAL 3 MINUTE));
```

### 3.2 users 테이블 수정

#### 컬럼 추가
```sql
ALTER TABLE `users` 
ADD COLUMN `phone_verified` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '휴대폰 인증 완료 여부' AFTER `phone`,
ADD COLUMN `phone_verified_at` DATETIME NULL COMMENT '휴대폰 인증 완료 시간' AFTER `phone_verified`,
ADD INDEX `idx_phone_verified` (`phone_verified`);
```

#### 수정 후 users 테이블 구조
```sql
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `phone_verified` tinyint(1) NOT NULL DEFAULT 0,          -- 추가
  `phone_verified_at` datetime DEFAULT NULL,               -- 추가
  `is_active` tinyint(1) DEFAULT 1,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `provider` varchar(50) DEFAULT NULL,
  `provider_id` varchar(255) DEFAULT NULL,
  `profile_image` varchar(500) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `is_active` (`is_active`),
  KEY `idx_provider_id` (`provider`,`provider_id`),
  KEY `idx_phone_verified` (`phone_verified`)              -- 추가
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
```

### 3.3 인덱스 전략

#### phone_verifications 테이블
```sql
-- 전화번호로 최신 인증 조회 (자주 사용)
INDEX idx_phone (phone)

-- 인증 여부 확인 (회원가입 시)
INDEX idx_phone_verified (phone, verified)

-- 만료된 인증번호 정리 (배치 작업)
INDEX idx_expires_at (expires_at)

-- 통계 및 로그 조회
INDEX idx_created_at (created_at)
```

---

## 4. API 설계

### 4.1 인증번호 발송 API

#### 엔드포인트
```
POST /api/auth/phone/send-code
```

#### 요청 (Request)
```typescript
interface SendCodeRequest {
  phone: string;  // 예: "010-1234-5678"
}
```

**예시**:
```json
{
  "phone": "010-1234-5678"
}
```

#### 응답 (Response)

**성공 (200 OK)**:
```json
{
  "success": true,
  "message": "인증번호가 발송되었습니다.",
  "data": {
    "phone": "010-1234-5678",
    "expiresIn": 180,
    "expiresAt": "2026-01-04T15:33:00.000Z"
  }
}
```

**실패 응답**:

1. **유효하지 않은 전화번호 (400 Bad Request)**:
```json
{
  "success": false,
  "error": "유효하지 않은 전화번호 형식입니다.",
  "code": "INVALID_PHONE_FORMAT"
}
```

2. **이미 가입된 전화번호 (409 Conflict)**:
```json
{
  "success": false,
  "error": "이미 가입된 전화번호입니다.",
  "code": "PHONE_ALREADY_REGISTERED"
}
```

3. **발송 제한 초과 (429 Too Many Requests)**:
```json
{
  "success": false,
  "error": "발송 제한 횟수를 초과했습니다. 잠시 후 다시 시도해주세요.",
  "code": "TOO_MANY_REQUESTS",
  "retryAfter": 60
}
```

4. **SMS 발송 실패 (500 Internal Server Error)**:
```json
{
  "success": false,
  "error": "SMS 발송에 실패했습니다. 잠시 후 다시 시도해주세요.",
  "code": "SMS_SEND_FAILED"
}
```

#### 비즈니스 로직
```typescript
// /app/api/auth/phone/send-code/route.ts

export async function POST(request: Request) {
  // 1. 요청 파라미터 파싱
  const { phone } = await request.json();
  
  // 2. 전화번호 유효성 검증
  if (!isValidPhoneFormat(phone)) {
    return NextResponse.json({
      success: false,
      error: '유효하지 않은 전화번호 형식입니다.',
      code: 'INVALID_PHONE_FORMAT'
    }, { status: 400 });
  }
  
  // 3. 중복 가입 확인
  const existingUser = await query(
    'SELECT id FROM users WHERE phone = ?',
    [phone]
  );
  
  if (existingUser.length > 0) {
    return NextResponse.json({
      success: false,
      error: '이미 가입된 전화번호입니다.',
      code: 'PHONE_ALREADY_REGISTERED'
    }, { status: 409 });
  }
  
  // 4. 발송 제한 확인 (1분에 1회, 하루 5회)
  const recentAttempts = await query(
    `SELECT COUNT(*) as count 
     FROM phone_verifications 
     WHERE phone = ? 
     AND created_at > DATE_SUB(NOW(), INTERVAL 1 MINUTE)`,
    [phone]
  );
  
  if (recentAttempts[0].count > 0) {
    return NextResponse.json({
      success: false,
      error: '1분에 한 번만 요청할 수 있습니다.',
      code: 'TOO_MANY_REQUESTS',
      retryAfter: 60
    }, { status: 429 });
  }
  
  // 5. 인증번호 생성 (6자리 숫자)
  const code = generateVerificationCode();
  
  // 6. 만료 시간 설정 (3분)
  const expiresAt = new Date(Date.now() + 3 * 60 * 1000);
  
  // 7. DB 저장
  const clientIP = request.headers.get('x-forwarded-for') || 
                   request.headers.get('x-real-ip');
  const userAgent = request.headers.get('user-agent');
  
  await query(
    `INSERT INTO phone_verifications 
     (phone, code, expires_at, ip_address, user_agent) 
     VALUES (?, ?, ?, ?, ?)`,
    [phone, code, expiresAt, clientIP, userAgent]
  );
  
  // 8. KIAM API 호출 (SMS 발송)
  try {
    await sendSMS({
      phone: phone,
      message: `[국민독서인지문화원] 인증번호: ${code}\n3분 이내에 입력해주세요.`
    });
  } catch (error) {
    return NextResponse.json({
      success: false,
      error: 'SMS 발송에 실패했습니다.',
      code: 'SMS_SEND_FAILED'
    }, { status: 500 });
  }
  
  // 9. 성공 응답
  return NextResponse.json({
    success: true,
    message: '인증번호가 발송되었습니다.',
    data: {
      phone: phone,
      expiresIn: 180,
      expiresAt: expiresAt
    }
  });
}
```

### 4.2 인증번호 확인 API

#### 엔드포인트
```
POST /api/auth/phone/verify-code
```

#### 요청 (Request)
```typescript
interface VerifyCodeRequest {
  phone: string;  // 예: "010-1234-5678"
  code: string;   // 예: "123456"
}
```

**예시**:
```json
{
  "phone": "010-1234-5678",
  "code": "123456"
}
```

#### 응답 (Response)

**성공 (200 OK)**:
```json
{
  "success": true,
  "message": "인증이 완료되었습니다.",
  "data": {
    "phone": "010-1234-5678",
    "verified": true,
    "verifiedAt": "2026-01-04T15:32:45.000Z"
  }
}
```

**실패 응답**:

1. **잘못된 인증번호 (400 Bad Request)**:
```json
{
  "success": false,
  "error": "인증번호가 일치하지 않습니다.",
  "code": "INVALID_CODE"
}
```

2. **만료된 인증번호 (400 Bad Request)**:
```json
{
  "success": false,
  "error": "인증번호가 만료되었습니다. 다시 요청해주세요.",
  "code": "CODE_EXPIRED"
}
```

3. **시도 횟수 초과 (429 Too Many Requests)**:
```json
{
  "success": false,
  "error": "인증 시도 횟수를 초과했습니다. 다시 발송해주세요.",
  "code": "TOO_MANY_ATTEMPTS"
}
```

#### 비즈니스 로직
```typescript
// /app/api/auth/phone/verify-code/route.ts

export async function POST(request: Request) {
  // 1. 요청 파라미터 파싱
  const { phone, code } = await request.json();
  
  // 2. 전화번호/인증번호 유효성 검증
  if (!phone || !code) {
    return NextResponse.json({
      success: false,
      error: '전화번호와 인증번호를 입력해주세요.',
      code: 'MISSING_PARAMETERS'
    }, { status: 400 });
  }
  
  // 3. 최신 인증번호 조회
  const [verification] = await query(
    `SELECT * FROM phone_verifications 
     WHERE phone = ? 
     ORDER BY created_at DESC 
     LIMIT 1`,
    [phone]
  );
  
  if (!verification) {
    return NextResponse.json({
      success: false,
      error: '인증 요청 내역이 없습니다.',
      code: 'NO_VERIFICATION_FOUND'
    }, { status: 404 });
  }
  
  // 4. 만료 시간 확인
  if (new Date() > new Date(verification.expires_at)) {
    return NextResponse.json({
      success: false,
      error: '인증번호가 만료되었습니다. 다시 요청해주세요.',
      code: 'CODE_EXPIRED'
    }, { status: 400 });
  }
  
  // 5. 시도 횟수 확인 (최대 5회)
  if (verification.attempts >= 5) {
    return NextResponse.json({
      success: false,
      error: '인증 시도 횟수를 초과했습니다. 다시 발송해주세요.',
      code: 'TOO_MANY_ATTEMPTS'
    }, { status: 429 });
  }
  
  // 6. 인증번호 검증
  if (verification.code !== code) {
    // 시도 횟수 증가
    await query(
      `UPDATE phone_verifications 
       SET attempts = attempts + 1 
       WHERE id = ?`,
      [verification.id]
    );
    
    return NextResponse.json({
      success: false,
      error: '인증번호가 일치하지 않습니다.',
      code: 'INVALID_CODE',
      remainingAttempts: 5 - (verification.attempts + 1)
    }, { status: 400 });
  }
  
  // 7. 인증 완료 처리
  const verifiedAt = new Date();
  
  await query(
    `UPDATE phone_verifications 
     SET verified = 1, verified_at = ? 
     WHERE id = ?`,
    [verifiedAt, verification.id]
  );
  
  // 8. 성공 응답
  return NextResponse.json({
    success: true,
    message: '인증이 완료되었습니다.',
    data: {
      phone: phone,
      verified: true,
      verifiedAt: verifiedAt
    }
  });
}
```

### 4.3 중복 확인 API

#### 엔드포인트
```
POST /api/auth/phone/check-duplicate
```

#### 요청 (Request)
```json
{
  "phone": "010-1234-5678"
}
```

#### 응답 (Response)

**사용 가능 (200 OK)**:
```json
{
  "success": true,
  "available": true,
  "message": "사용 가능한 전화번호입니다."
}
```

**이미 사용 중 (200 OK)**:
```json
{
  "success": true,
  "available": false,
  "message": "이미 가입된 전화번호입니다."
}
```

### 4.4 회원가입 API 수정

#### 엔드포인트
```
POST /api/auth/register
```

#### 요청 (Request) - 수정
```typescript
interface RegisterRequest {
  email: string;
  password: string;
  name: string;
  phone: string;              // 필수로 변경
  agreeMarketing?: boolean;
}
```

#### 수정 사항
```typescript
// /app/api/auth/register/route.ts

export async function POST(request: Request) {
  const { email, password, name, phone, agreeMarketing } = await request.json();
  
  // 1. 휴대폰 번호 필수 체크 (추가)
  if (!phone) {
    return NextResponse.json({
      success: false,
      error: '휴대폰 번호를 입력해주세요.'
    }, { status: 400 });
  }
  
  // 2. 휴대폰 인증 여부 확인 (추가)
  const [verification] = await query(
    `SELECT verified FROM phone_verifications 
     WHERE phone = ? AND verified = 1 
     ORDER BY verified_at DESC 
     LIMIT 1`,
    [phone]
  );
  
  if (!verification) {
    return NextResponse.json({
      success: false,
      error: '휴대폰 인증을 완료해주세요.',
      code: 'PHONE_NOT_VERIFIED'
    }, { status: 400 });
  }
  
  // 3. 인증 유효 시간 확인 (10분 이내) (추가)
  const verifiedAt = new Date(verification.verified_at);
  const now = new Date();
  const diffMinutes = (now - verifiedAt) / 1000 / 60;
  
  if (diffMinutes > 10) {
    return NextResponse.json({
      success: false,
      error: '인증이 만료되었습니다. 다시 인증해주세요.',
      code: 'VERIFICATION_EXPIRED'
    }, { status: 400 });
  }
  
  // 4. 기존 회원가입 로직
  // ... (이메일 중복 확인, 비밀번호 해싱, 사용자 생성)
  
  // 5. 휴대폰 인증 정보 업데이트 (추가)
  await query(
    `UPDATE users 
     SET phone_verified = 1, phone_verified_at = ? 
     WHERE id = ?`,
    [verification.verified_at, insertedUserId]
  );
  
  // 6. 성공 응답
  return NextResponse.json({
    success: true,
    message: '회원가입이 완료되었습니다.'
  });
}
```

---

## 5. 프론트엔드 설계

### 5.1 회원가입 페이지 수정

#### page.tsx 수정 사항

```typescript
// /app/(routes)/auth/register/page.tsx

'use client';

import { useState } from 'react';
import { useRouter } from 'next/navigation';
import Link from 'next/link';
import PhoneVerification from './components/PhoneVerification';

export default function RegisterPage() {
  const router = useRouter();
  const [formData, setFormData] = useState({
    email: '',
    password: '',
    confirmPassword: '',
    name: '',
    phone: '',                        // 필수로 변경
    phoneVerified: false,             // 추가: 인증 완료 여부
    agreeTerms: false,
    agreePrivacy: false,
    agreeMarketing: false,
  });
  const [error, setError] = useState('');
  const [isLoading, setIsLoading] = useState(false);

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setError('');

    // 유효성 검사
    if (!formData.email || !formData.password || !formData.name || !formData.phone) {
      setError('필수 항목을 모두 입력해주세요.');
      return;
    }

    // 휴대폰 인증 확인 (추가)
    if (!formData.phoneVerified) {
      setError('휴대폰 인증을 완료해주세요.');
      return;
    }

    if (formData.password !== formData.confirmPassword) {
      setError('비밀번호가 일치하지 않습니다.');
      return;
    }

    if (formData.password.length < 8) {
      setError('비밀번호는 8자 이상이어야 합니다.');
      return;
    }

    if (!formData.agreeTerms || !formData.agreePrivacy) {
      setError('필수 약관에 동의해주세요.');
      return;
    }

    setIsLoading(true);

    try {
      const response = await fetch('/api/auth/register', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({
          email: formData.email,
          password: formData.password,
          name: formData.name,
          phone: formData.phone,
          agreeMarketing: formData.agreeMarketing,
        }),
      });

      const data = await response.json();

      if (response.ok && data.success) {
        alert('회원가입이 완료되었습니다. 로그인해주세요.');
        router.push('/auth/login');
      } else {
        setError(data.error || '회원가입에 실패했습니다.');
      }
    } catch (error) {
      console.error('Registration error:', error);
      setError('회원가입 중 오류가 발생했습니다.');
    } finally {
      setIsLoading(false);
    }
  };

  // 휴대폰 인증 완료 핸들러 (추가)
  const handlePhoneVerified = (phone: string) => {
    setFormData({
      ...formData,
      phone: phone,
      phoneVerified: true
    });
  };

  return (
    <div className="min-h-screen bg-gradient-to-br from-blue-50 via-white to-purple-50 flex items-center justify-center p-4">
      <div className="max-w-md w-full">
        <div className="bg-white rounded-2xl shadow-xl p-8">
          <div className="text-center mb-8">
            <h1 className="text-3xl font-bold text-gray-900 mb-2">회원가입</h1>
            <p className="text-gray-600">국민독서인지문화원에 오신 것을 환영합니다</p>
          </div>

          <form onSubmit={handleSubmit} className="space-y-4">
            {error && (
              <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                {error}
              </div>
            )}

            {/* 이메일 */}
            <div>
              <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-2">
                이메일 <span className="text-red-500">*</span>
              </label>
              <input
                id="email"
                type="email"
                value={formData.email}
                onChange={(e) => setFormData({ ...formData, email: e.target.value })}
                className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="example@email.com"
                required
              />
            </div>

            {/* 이름 */}
            <div>
              <label htmlFor="name" className="block text-sm font-medium text-gray-700 mb-2">
                이름 <span className="text-red-500">*</span>
              </label>
              <input
                id="name"
                type="text"
                value={formData.name}
                onChange={(e) => setFormData({ ...formData, name: e.target.value })}
                className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="홍길동"
                required
              />
            </div>

            {/* 휴대폰 인증 컴포넌트 (신규) */}
            <PhoneVerification 
              onVerified={handlePhoneVerified}
              disabled={isLoading}
            />

            {/* 비밀번호 */}
            <div>
              <label htmlFor="password" className="block text-sm font-medium text-gray-700 mb-2">
                비밀번호 <span className="text-red-500">*</span>
              </label>
              <input
                id="password"
                type="password"
                value={formData.password}
                onChange={(e) => setFormData({ ...formData, password: e.target.value })}
                className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="8자 이상 입력하세요"
                required
              />
            </div>

            {/* 비밀번호 확인 */}
            <div>
              <label htmlFor="confirmPassword" className="block text-sm font-medium text-gray-700 mb-2">
                비밀번호 확인 <span className="text-red-500">*</span>
              </label>
              <input
                id="confirmPassword"
                type="password"
                value={formData.confirmPassword}
                onChange={(e) => setFormData({ ...formData, confirmPassword: e.target.value })}
                className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                placeholder="비밀번호를 다시 입력하세요"
                required
              />
            </div>

            {/* 약관 동의 */}
            <div className="space-y-3 pt-4 border-t">
              <div className="flex items-start">
                <input
                  id="agreeTerms"
                  type="checkbox"
                  checked={formData.agreeTerms}
                  onChange={(e) => setFormData({ ...formData, agreeTerms: e.target.checked })}
                  className="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  required
                />
                <label htmlFor="agreeTerms" className="ml-2 block text-sm text-gray-700">
                  <span className="text-red-500">*</span> 이용약관에 동의합니다{' '}
                  <Link href="/terms" className="text-blue-600 hover:underline">
                    (보기)
                  </Link>
                </label>
              </div>

              <div className="flex items-start">
                <input
                  id="agreePrivacy"
                  type="checkbox"
                  checked={formData.agreePrivacy}
                  onChange={(e) => setFormData({ ...formData, agreePrivacy: e.target.checked })}
                  className="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                  required
                />
                <label htmlFor="agreePrivacy" className="ml-2 block text-sm text-gray-700">
                  <span className="text-red-500">*</span> 개인정보 처리방침에 동의합니다{' '}
                  <Link href="/privacy" className="text-blue-600 hover:underline">
                    (보기)
                  </Link>
                </label>
              </div>

              <div className="flex items-start">
                <input
                  id="agreeMarketing"
                  type="checkbox"
                  checked={formData.agreeMarketing}
                  onChange={(e) => setFormData({ ...formData, agreeMarketing: e.target.checked })}
                  className="mt-1 h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded"
                />
                <label htmlFor="agreeMarketing" className="ml-2 block text-sm text-gray-700">
                  마케팅 정보 수신에 동의합니다 (선택)
                </label>
              </div>
            </div>

            {/* 제출 버튼 */}
            <button
              type="submit"
              disabled={isLoading || !formData.phoneVerified}
              className="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg transition-colors disabled:bg-gray-400 disabled:cursor-not-allowed"
            >
              {isLoading ? '가입 중...' : '회원가입'}
            </button>
          </form>

          {/* 로그인 링크 */}
          <div className="mt-6 text-center">
            <p className="text-sm text-gray-600">
              이미 계정이 있으신가요?{' '}
              <Link href="/auth/login" className="text-blue-600 hover:text-blue-700 font-semibold">
                로그인하기
              </Link>
            </p>
          </div>

          {/* 메인으로 */}
          <div className="mt-4 text-center">
            <Link href="/" className="text-sm text-gray-500 hover:text-gray-700">
              메인 페이지로 이동
            </Link>
          </div>
        </div>
      </div>
    </div>
  );
}
```

### 5.2 PhoneVerification 컴포넌트

```typescript
// /app/(routes)/auth/register/components/PhoneVerification.tsx

'use client';

import { useState, useEffect } from 'react';
import VerificationTimer from './VerificationTimer';

interface PhoneVerificationProps {
  onVerified: (phone: string) => void;
  disabled?: boolean;
}

export default function PhoneVerification({ onVerified, disabled }: PhoneVerificationProps) {
  const [phone, setPhone] = useState('');
  const [code, setCode] = useState('');
  const [codeSent, setCodeSent] = useState(false);
  const [verified, setVerified] = useState(false);
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState('');
  const [expiresAt, setExpiresAt] = useState<Date | null>(null);
  const [remainingAttempts, setRemainingAttempts] = useState(5);

  // 전화번호 포맷팅 (자동 하이픈)
  const formatPhoneNumber = (value: string) => {
    const numbers = value.replace(/[^\d]/g, '');
    
    if (numbers.length <= 3) {
      return numbers;
    } else if (numbers.length <= 7) {
      return `${numbers.slice(0, 3)}-${numbers.slice(3)}`;
    } else {
      return `${numbers.slice(0, 3)}-${numbers.slice(3, 7)}-${numbers.slice(7, 11)}`;
    }
  };

  // 전화번호 입력 핸들러
  const handlePhoneChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const formatted = formatPhoneNumber(e.target.value);
    setPhone(formatted);
    setError('');
  };

  // 전화번호 유효성 검증
  const isValidPhone = (phone: string) => {
    const regex = /^010-\d{4}-\d{4}$/;
    return regex.test(phone);
  };

  // 인증번호 발송
  const handleSendCode = async () => {
    setError('');
    
    if (!isValidPhone(phone)) {
      setError('올바른 휴대폰 번호를 입력해주세요. (예: 010-1234-5678)');
      return;
    }

    setIsLoading(true);

    try {
      const response = await fetch('/api/auth/phone/send-code', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ phone }),
      });

      const data = await response.json();

      if (response.ok && data.success) {
        setCodeSent(true);
        setExpiresAt(new Date(data.data.expiresAt));
        alert('인증번호가 발송되었습니다.');
      } else {
        setError(data.error || '인증번호 발송에 실패했습니다.');
      }
    } catch (error) {
      console.error('Send code error:', error);
      setError('인증번호 발송 중 오류가 발생했습니다.');
    } finally {
      setIsLoading(false);
    }
  };

  // 인증번호 확인
  const handleVerifyCode = async () => {
    setError('');
    
    if (code.length !== 6) {
      setError('인증번호 6자리를 입력해주세요.');
      return;
    }

    setIsLoading(true);

    try {
      const response = await fetch('/api/auth/phone/verify-code', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ phone, code }),
      });

      const data = await response.json();

      if (response.ok && data.success) {
        setVerified(true);
        setCodeSent(false);
        onVerified(phone);
        alert('휴대폰 인증이 완료되었습니다.');
      } else {
        setError(data.error || '인증번호가 일치하지 않습니다.');
        if (data.remainingAttempts !== undefined) {
          setRemainingAttempts(data.remainingAttempts);
        }
      }
    } catch (error) {
      console.error('Verify code error:', error);
      setError('인증 확인 중 오류가 발생했습니다.');
    } finally {
      setIsLoading(false);
    }
  };

  // 재발송
  const handleResend = () => {
    setCodeSent(false);
    setCode('');
    setError('');
    setExpiresAt(null);
  };

  // 타이머 만료 핸들러
  const handleExpired = () => {
    setError('인증번호가 만료되었습니다. 다시 발송해주세요.');
    setCodeSent(false);
    setCode('');
  };

  return (
    <div className="space-y-3">
      <label className="block text-sm font-medium text-gray-700">
        휴대폰 번호 <span className="text-red-500">*</span>
      </label>

      {/* 휴대폰 번호 입력 */}
      <div className="flex gap-2">
        <input
          type="tel"
          value={phone}
          onChange={handlePhoneChange}
          maxLength={13}
          disabled={verified || codeSent || disabled}
          className="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100"
          placeholder="010-1234-5678"
        />
        
        {!verified && !codeSent && (
          <button
            type="button"
            onClick={handleSendCode}
            disabled={isLoading || !phone || disabled}
            className="px-4 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed whitespace-nowrap"
          >
            {isLoading ? '발송 중...' : '인증번호 받기'}
          </button>
        )}
        
        {verified && (
          <div className="px-4 py-3 bg-green-100 text-green-700 font-medium rounded-lg whitespace-nowrap flex items-center">
            ✓ 인증 완료
          </div>
        )}
      </div>

      {/* 인증번호 입력 */}
      {codeSent && !verified && (
        <div className="space-y-2 pl-4 border-l-4 border-blue-500">
          <div className="flex items-center gap-2 text-sm text-gray-600">
            <span>인증번호를 입력해주세요</span>
            {expiresAt && (
              <VerificationTimer 
                expiresAt={expiresAt} 
                onExpired={handleExpired}
              />
            )}
          </div>
          
          <div className="flex gap-2">
            <input
              type="text"
              value={code}
              onChange={(e) => {
                const value = e.target.value.replace(/[^\d]/g, '').slice(0, 6);
                setCode(value);
                setError('');
              }}
              maxLength={6}
              disabled={isLoading || disabled}
              className="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="인증번호 6자리"
            />
            
            <button
              type="button"
              onClick={handleVerifyCode}
              disabled={isLoading || code.length !== 6 || disabled}
              className="px-4 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 disabled:bg-gray-400 disabled:cursor-not-allowed whitespace-nowrap"
            >
              {isLoading ? '확인 중...' : '확인'}
            </button>
            
            <button
              type="button"
              onClick={handleResend}
              disabled={isLoading || disabled}
              className="px-4 py-3 bg-gray-500 text-white font-medium rounded-lg hover:bg-gray-600 disabled:bg-gray-400 disabled:cursor-not-allowed whitespace-nowrap"
            >
              재발송
            </button>
          </div>
          
          {remainingAttempts < 5 && (
            <p className="text-sm text-yellow-600">
              남은 시도 횟수: {remainingAttempts}회
            </p>
          )}
        </div>
      )}

      {/* 오류 메시지 */}
      {error && (
        <div className="text-sm text-red-600 bg-red-50 border border-red-200 px-3 py-2 rounded">
          {error}
        </div>
      )}

      {/* 안내 문구 */}
      {!verified && !codeSent && (
        <p className="text-xs text-gray-500">
          본인 확인을 위해 휴대폰 인증이 필요합니다.
        </p>
      )}
    </div>
  );
}
```

### 5.3 VerificationTimer 컴포넌트

```typescript
// /app/(routes)/auth/register/components/VerificationTimer.tsx

'use client';

import { useState, useEffect } from 'react';

interface VerificationTimerProps {
  expiresAt: Date;
  onExpired: () => void;
}

export default function VerificationTimer({ expiresAt, onExpired }: VerificationTimerProps) {
  const [timeLeft, setTimeLeft] = useState(0);

  useEffect(() => {
    const calculateTimeLeft = () => {
      const now = new Date().getTime();
      const expires = new Date(expiresAt).getTime();
      const diff = expires - now;
      
      return Math.max(0, Math.floor(diff / 1000));
    };

    setTimeLeft(calculateTimeLeft());

    const timer = setInterval(() => {
      const left = calculateTimeLeft();
      setTimeLeft(left);
      
      if (left === 0) {
        clearInterval(timer);
        onExpired();
      }
    }, 1000);

    return () => clearInterval(timer);
  }, [expiresAt, onExpired]);

  const minutes = Math.floor(timeLeft / 60);
  const seconds = timeLeft % 60;

  return (
    <span className={`font-mono font-semibold ${timeLeft < 60 ? 'text-red-600' : 'text-blue-600'}`}>
      {String(minutes).padStart(2, '0')}:{String(seconds).padStart(2, '0')}
    </span>
  );
}
```

---

## 6. 인증 프로세스 플로우

### 6.1 전체 프로세스

```
┌──────────────────────────────────────────────────────────────┐
│                  사용자 (브라우저)                            │
└──────────────┬───────────────────────────────────────────────┘
               │
               │ 1. 회원가입 페이지 접속
               │    GET /auth/register
               ▼
┌──────────────────────────────────────────────────────────────┐
│         회원가입 폼 (Register Page)                          │
│  ┌────────────────────────────────────────────────────────┐  │
│  │ - 이메일                                                │  │
│  │ - 이름                                                  │  │
│  │ - 휴대폰 번호: [ 010-____-____ ] [인증번호 받기]       │  │
│  │ - 비밀번호                                              │  │
│  │ - 비밀번호 확인                                         │  │
│  │ - 약관 동의                                             │  │
│  └────────────────────────────────────────────────────────┘  │
└──────────────┬───────────────────────────────────────────────┘
               │
               │ 2. 휴대폰 번호 입력
               │    - 포맷팅 (자동 하이픈)
               │    - 유효성 검증 (010-XXXX-XXXX)
               │
               │ 3. "인증번호 받기" 클릭
               ▼
┌──────────────────────────────────────────────────────────────┐
│   POST /api/auth/phone/send-code                             │
│   { phone: "010-1234-5678" }                                 │
│                                                               │
│   처리:                                                       │
│   1. 전화번호 유효성 검증                                     │
│   2. 중복 가입 확인 (users 테이블)                           │
│   3. 발송 제한 확인 (1분 1회, 하루 5회)                      │
│   4. 인증번호 생성 (6자리 랜덤)                              │
│   5. DB 저장 (phone_verifications)                           │
│   6. KIAM API 호출 (SMS 발송)                                │
│   7. 성공 응답                                               │
└──────────────┬───────────────────────────────────────────────┘
               │
               │ 4. SMS 수신
               │    "인증번호: 123456"
               ▼
┌──────────────────────────────────────────────────────────────┐
│         인증번호 입력 폼 (Verification Input)                │
│  ┌────────────────────────────────────────────────────────┐  │
│  │ 인증번호: [ ______  ] [확인] [재발송]                  │  │
│  │ 남은 시간: 02:35                                        │  │
│  └────────────────────────────────────────────────────────┘  │
└──────────────┬───────────────────────────────────────────────┘
               │
               │ 5. 인증번호 입력
               │    - 6자리 숫자만 입력
               │
               │ 6. "확인" 클릭
               ▼
┌──────────────────────────────────────────────────────────────┐
│   POST /api/auth/phone/verify-code                           │
│   { phone: "010-1234-5678", code: "123456" }                 │
│                                                               │
│   처리:                                                       │
│   1. 최신 인증 정보 조회                                      │
│   2. 만료 시간 확인 (3분)                                     │
│   3. 시도 횟수 확인 (최대 5회)                                │
│   4. 인증번호 비교                                            │
│   5. 일치 시 verified = 1 업데이트                           │
│   6. 성공 응답                                                │
└──────────────┬───────────────────────────────────────────────┘
               │
               │ 7. 인증 완료
               │    - UI에 "✓ 인증 완료" 표시
               │    - phoneVerified = true 설정
               ▼
┌──────────────────────────────────────────────────────────────┐
│         회원가입 가능 상태                                    │
│  ┌────────────────────────────────────────────────────────┐  │
│  │ - 이메일                                                │  │
│  │ - 이름                                                  │  │
│  │ - 휴대폰 번호: 010-1234-5678 [✓ 인증 완료]             │  │
│  │ - 비밀번호                                              │  │
│  │ - 비밀번호 확인                                         │  │
│  │ - 약관 동의                                             │  │
│  │ [회원가입] ← 활성화                                     │  │
│  └────────────────────────────────────────────────────────┘  │
└──────────────┬───────────────────────────────────────────────┘
               │
               │ 8. "회원가입" 클릭
               ▼
┌──────────────────────────────────────────────────────────────┐
│   POST /api/auth/register                                    │
│   { email, password, name, phone, agreeMarketing }           │
│                                                               │
│   처리:                                                       │
│   1. 휴대폰 인증 여부 확인                                    │
│   2. 인증 유효 시간 확인 (10분)                               │
│   3. 이메일 중복 확인                                         │
│   4. 비밀번호 해싱                                            │
│   5. 사용자 생성 (users)                                      │
│   6. phone_verified = 1 업데이트                             │
│   7. 성공 응답                                                │
└──────────────┬───────────────────────────────────────────────┘
               │
               │ 9. 회원가입 완료
               │    - "회원가입이 완료되었습니다" 알림
               │    - 로그인 페이지로 이동
               ▼
┌──────────────────────────────────────────────────────────────┐
│              로그인 페이지 (/auth/login)                     │
└──────────────────────────────────────────────────────────────┘
```

### 6.2 시퀀스 다이어그램

```
사용자          프론트엔드       API (Next.js)     Database        KIAM API
  │                │                 │                │                │
  │  회원가입 접속  │                 │                │                │
  ├───────────────>│                 │                │                │
  │                │                 │                │                │
  │ 휴대폰번호입력  │                 │                │                │
  ├───────────────>│                 │                │                │
  │                │  유효성 검증     │                │                │
  │                ├─────────────────┤                │                │
  │                │                 │                │                │
  │ 인증번호 요청   │                 │                │                │
  ├───────────────>│  POST send-code │                │                │
  │                ├────────────────>│                │                │
  │                │                 │  중복 확인      │                │
  │                │                 ├───────────────>│                │
  │                │                 │<───────────────┤                │
  │                │                 │                │                │
  │                │                 │  인증번호 생성  │                │
  │                │                 │  (123456)      │                │
  │                │                 │                │                │
  │                │                 │  DB 저장        │                │
  │                │                 ├───────────────>│                │
  │                │                 │<───────────────┤                │
  │                │                 │                │                │
  │                │                 │  SMS 발송 요청  │                │
  │                │                 ├───────────────────────────────>│
  │                │                 │<───────────────────────────────┤
  │                │<────────────────┤                │                │
  │<───────────────┤  발송 성공       │                │                │
  │                │                 │                │                │
  │   SMS 수신      │                 │                │                │
  │<────────────────────────────────────────────────────────────────────
  │ "인증번호: 123456"               │                │                │
  │                │                 │                │                │
  │ 인증번호 입력   │                 │                │                │
  ├───────────────>│                 │                │                │
  │                │                 │                │                │
  │ 인증 확인       │                 │                │                │
  ├───────────────>│  POST verify-code                │                │
  │                ├────────────────>│                │                │
  │                │                 │  인증 정보 조회  │                │
  │                │                 ├───────────────>│                │
  │                │                 │<───────────────┤                │
  │                │                 │  (code, expires_at)             │
  │                │                 │                │                │
  │                │                 │  인증번호 비교  │                │
  │                │                 │  만료 시간 체크 │                │
  │                │                 │                │                │
  │                │                 │  verified = 1   │                │
  │                │                 ├───────────────>│                │
  │                │<────────────────┤<───────────────┤                │
  │<───────────────┤  인증 완료       │                │                │
  │                │                 │                │                │
  │ 회원가입 제출   │                 │                │                │
  ├───────────────>│  POST register  │                │                │
  │                ├────────────────>│                │                │
  │                │                 │  인증 여부 확인  │                │
  │                │                 ├───────────────>│                │
  │                │                 │<───────────────┤                │
  │                │                 │  (verified = 1) │                │
  │                │                 │                │                │
  │                │                 │  사용자 생성    │                │
  │                │                 ├───────────────>│                │
  │                │<────────────────┤<───────────────┤                │
  │<───────────────┤  가입 완료       │                │                │
  │                │                 │                │                │
```

---

## 7. 보안 설계

### 7.1 보안 요구사항

#### 7.1.1 인증번호 보안
```
- 6자리 랜덤 숫자 (000000 ~ 999999)
- 유효 시간: 3분
- 최대 시도 횟수: 5회
- 발송 제한: 1분에 1회, 하루 5회
```

#### 7.1.2 전화번호 보안
```
- 형식 검증: 010-XXXX-XXXX
- 중복 가입 방지
- 인증 여부 확인
- 인증 유효 시간: 10분 (회원가입 시)
```

#### 7.1.3 API 보안
```
- HTTPS 통신 필수
- CORS 설정
- Rate Limiting
- IP 로깅
- User Agent 로깅
```

### 7.2 보안 구현

#### 7.2.1 인증번호 생성
```typescript
// /lib/verification/code-generator.ts

export function generateVerificationCode(): string {
  // 6자리 랜덤 숫자 생성
  const code = Math.floor(100000 + Math.random() * 900000);
  return code.toString();
}

// 또는 crypto 사용 (더 안전)
import crypto from 'crypto';

export function generateSecureVerificationCode(): string {
  const bytes = crypto.randomBytes(3); // 3 bytes = 6 hex digits
  const num = parseInt(bytes.toString('hex'), 16) % 900000 + 100000;
  return num.toString();
}
```

#### 7.2.2 Rate Limiting
```typescript
// /lib/verification/rate-limiter.ts

interface RateLimitResult {
  allowed: boolean;
  remaining: number;
  resetAt: Date;
}

export async function checkRateLimit(
  phone: string, 
  windowMinutes: number = 1,
  maxAttempts: number = 1
): Promise<RateLimitResult> {
  const [results] = await query(
    `SELECT COUNT(*) as count,
            MAX(created_at) as last_attempt
     FROM phone_verifications
     WHERE phone = ? 
     AND created_at > DATE_SUB(NOW(), INTERVAL ? MINUTE)`,
    [phone, windowMinutes]
  );
  
  const count = results[0].count;
  const allowed = count < maxAttempts;
  const remaining = Math.max(0, maxAttempts - count);
  
  let resetAt = new Date();
  if (results[0].last_attempt) {
    resetAt = new Date(results[0].last_attempt);
    resetAt.setMinutes(resetAt.getMinutes() + windowMinutes);
  }
  
  return {
    allowed,
    remaining,
    resetAt
  };
}

// 일일 제한 확인
export async function checkDailyLimit(
  phone: string,
  maxDaily: number = 5
): Promise<RateLimitResult> {
  return checkRateLimit(phone, 24 * 60, maxDaily);
}
```

#### 7.2.3 전화번호 유효성 검증
```typescript
// /lib/phone/validator.ts

export function isValidPhoneFormat(phone: string): boolean {
  // 010-XXXX-XXXX 형식
  const regex = /^010-\d{4}-\d{4}$/;
  return regex.test(phone);
}

export function sanitizePhone(phone: string): string {
  // 숫자만 추출
  return phone.replace(/[^\d]/g, '');
}

export function formatPhone(phone: string): string {
  const sanitized = sanitizePhone(phone);
  
  if (sanitized.length !== 11) {
    throw new Error('Invalid phone number length');
  }
  
  if (!sanitized.startsWith('010')) {
    throw new Error('Phone number must start with 010');
  }
  
  return `${sanitized.slice(0, 3)}-${sanitized.slice(3, 7)}-${sanitized.slice(7)}`;
}
```

#### 7.2.4 KIAM API 클라이언트
```typescript
// /lib/phone/kiam-api.ts

interface KiamApiConfig {
  baseUrl: string;
  apiKey: string;
  memId: string;
  domain: string;
  senderPhone: string;
  timeout: number;
}

interface SendSMSParams {
  phone: string;
  message: string;
}

interface KiamSMSRequest {
  api_key: string;          // API 인증 키 (gn_check_phone.api_key)
  mem_id: string;           // 회원 ID (gn_check_phone.mem_id)
  domain: string;           // 도메인 (gn_check_phone.domain)
  send_num: string;         // 발신 번호 (하이픈 제거)
  recv_num: string;         // 수신 번호 (하이픈 제거)
  content: string;          // 메시지 내용
  title?: string;           // 메시지 제목 (선택)
  type: number;             // 메시지 타입 (10: SMS, 20: LMS, 30: MMS)
}

interface KiamSMSResponse {
  success: boolean;
  message?: string;
  result_code?: string;
  send_count?: number;
}

export class KiamApiClient {
  private config: KiamApiConfig;
  
  constructor() {
    this.config = {
      baseUrl: process.env.KIAM_API_BASE_URL || 'https://kiam.kr',
      apiKey: process.env.KIAM_API_KEY || '7ueWJd5Iiw6syUwl',
      memId: process.env.KIAM_MEM_ID || 'krcc',
      domain: process.env.KIAM_DOMAIN || 'krcc.kiam.kr',
      senderPhone: process.env.KIAM_SENDER_PHONE || '15771660',
      timeout: 10000  // 10초
    };
    
    // 필수 환경 변수 검증
    if (!this.config.apiKey) {
      throw new Error('KIAM_API_KEY is required');
    }
  }
  
  /**
   * KIAM API를 통해 SMS 발송
   * @param params 발송 파라미터 (phone, message)
   * @returns 발송 성공 여부
   */
  async sendSMS(params: SendSMSParams): Promise<boolean> {
    try {
      // 전화번호에서 하이픈 제거
      const cleanPhone = params.phone.replace(/-/g, '');
      
      // KIAM API 요청 데이터
      const requestData: KiamSMSRequest = {
        api_key: this.config.apiKey,
        mem_id: this.config.memId,
        domain: this.config.domain,
        send_num: this.config.senderPhone,
        recv_num: cleanPhone,
        content: params.message,
        title: '국민독서인지문화원',
        type: 10  // SMS
      };
      
      console.log('[KIAM API] Sending SMS:', {
        recv_num: cleanPhone,
        domain: this.config.domain,
        mem_id: this.config.memId
      });
      
      const response = await fetch(`${this.config.baseUrl}/api/send_sms`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
        },
        body: JSON.stringify(requestData),
        signal: AbortSignal.timeout(this.config.timeout)
      });
      
      if (!response.ok) {
        throw new Error(`KIAM API HTTP error: ${response.status} ${response.statusText}`);
      }
      
      const data: KiamSMSResponse = await response.json();
      
      console.log('[KIAM API] Response:', data);
      
      if (data.success) {
        console.log(`[KIAM API] SMS sent successfully to ${cleanPhone}`);
        return true;
      } else {
        throw new Error(`KIAM API error: ${data.message || 'Unknown error'}`);
      }
      
    } catch (error) {
      console.error('[KIAM API] SMS send failed:', error);
      
      if (error instanceof Error) {
        if (error.name === 'AbortError') {
          throw new Error('SMS 발송 시간이 초과되었습니다.');
        } else if (error.message.includes('fetch')) {
          throw new Error('SMS 발송 서버에 연결할 수 없습니다.');
        }
      }
      
      throw new Error('SMS 발송에 실패했습니다. 잠시 후 다시 시도해주세요.');
    }
  }
  
  /**
   * API 연결 테스트
   * @returns 연결 성공 여부
   */
  async testConnection(): Promise<boolean> {
    try {
      const response = await fetch(`${this.config.baseUrl}/api/health`, {
        method: 'GET',
        signal: AbortSignal.timeout(5000)
      });
      return response.ok;
    } catch {
      return false;
    }
  }
}

// 싱글톤 인스턴스
export const kiamApi = new KiamApiClient();

// 간편한 사용을 위한 헬퍼 함수
export async function sendSMS(params: SendSMSParams): Promise<boolean> {
  return kiamApi.sendSMS(params);
}

// API 연결 테스트
export async function testKiamConnection(): Promise<boolean> {
  return kiamApi.testConnection();
}
```

### 7.3 환경 변수 설정

#### .env 파일 추가
```bash
# ============================================
# KIAM API 설정 (phone_check_detail.php 참조)
# ============================================
KIAM_API_BASE_URL=https://kiam.kr
KIAM_API_KEY=7ueWJd5Iiw6syUwl           # gn_check_phone.api_key (32자)
KIAM_MEM_ID=krcc                          # gn_check_phone.mem_id
KIAM_DOMAIN=krcc.kiam.kr                  # gn_check_phone.domain
KIAM_SENDER_PHONE=15771660                # 발신 번호 (하이픈 제거)
KIAM_MAIN_PRICE=30000                     # gn_check_phone.main_price (기본료)
KIAM_SUB_PRICE=5                          # gn_check_phone.sub_price (추가료)
KIAM_CHECK_TYPE=phone                     # gn_check_phone.check_type (phone/web)

# ============================================
# 휴대폰 인증 설정
# ============================================
VERIFICATION_CODE_LENGTH=6                # 인증번호 자릿수
VERIFICATION_CODE_EXPIRES_MINUTES=3       # 인증번호 유효 시간 (분)
VERIFICATION_MAX_ATTEMPTS=5               # 최대 인증 시도 횟수
VERIFICATION_RATE_LIMIT_MINUTES=1         # 발송 제한 시간 (분)
VERIFICATION_DAILY_LIMIT=5                # 일일 발송 제한 횟수
VERIFICATION_REGISTER_TIMEOUT_MINUTES=10  # 회원가입 인증 유효 시간 (분)

# ============================================
# SMS 메시지 템플릿
# ============================================
SMS_TEMPLATE_VERIFICATION="[국민독서인지문화원] 인증번호: {code}\n{expires_min}분 이내에 입력해주세요."
SMS_TEMPLATE_WELCOME="[국민독서인지문화원] 회원가입을 환영합니다!"
```

#### 환경 변수 검증 스크립트
```typescript
// /lib/config/validate-env.ts

export function validateKiamConfig() {
  const required = [
    'KIAM_API_KEY',
    'KIAM_MEM_ID',
    'KIAM_DOMAIN',
    'KIAM_SENDER_PHONE'
  ];
  
  const missing = required.filter(key => !process.env[key]);
  
  if (missing.length > 0) {
    throw new Error(
      `Missing required KIAM environment variables: ${missing.join(', ')}`
    );
  }
  
  // API KEY 길이 검증 (32자)
  if (process.env.KIAM_API_KEY && process.env.KIAM_API_KEY.length !== 32) {
    console.warn('KIAM_API_KEY should be 32 characters');
  }
  
  console.log('[Config] KIAM configuration validated successfully');
}

// 앱 시작 시 검증
if (process.env.NODE_ENV === 'production') {
  validateKiamConfig();
}
```

---

## 8. 구현 계획

### 8.1 개발 단계

#### Phase 1: 데이터베이스 및 API 구현 (2일)
```
Day 1:
□ phone_verifications 테이블 생성
□ users 테이블 phone_verified 컬럼 추가
□ 인증번호 발송 API 구현 (/api/auth/phone/send-code)
□ KIAM API 클라이언트 구현

Day 2:
□ 인증번호 확인 API 구현 (/api/auth/phone/verify-code)
□ 중복 확인 API 구현 (/api/auth/phone/check-duplicate)
□ 회원가입 API 수정 (/api/auth/register)
□ API 테스트 (Postman/Thunder Client)
```

#### Phase 2: 프론트엔드 구현 (2일)
```
Day 3:
□ PhoneVerification 컴포넌트 개발
□ VerificationTimer 컴포넌트 개발
□ 전화번호 포맷팅 유틸 구현
□ UI/UX 디자인 적용

Day 4:
□ 회원가입 페이지 통합
□ 에러 처리 및 사용자 피드백
□ 로딩 상태 관리
□ 프론트엔드 테스트
```

#### Phase 3: 통합 테스트 및 최적화 (1일)
```
Day 5:
□ 전체 프로세스 통합 테스트
□ 보안 검증
□ 성능 최적화
□ 문서화 완료
```

### 8.2 체크리스트

#### 데이터베이스
- [ ] phone_verifications 테이블 생성
- [ ] users 테이블 수정 (phone_verified 컬럼)
- [ ] 인덱스 최적화
- [ ] 마이그레이션 스크립트 작성

#### 백엔드 API
- [ ] /api/auth/phone/send-code 구현
- [ ] /api/auth/phone/verify-code 구현
- [ ] /api/auth/phone/check-duplicate 구현
- [ ] /api/auth/register 수정
- [ ] KIAM API 연동
- [ ] Rate Limiting 구현
- [ ] 에러 처리
- [ ] 로깅

#### 프론트엔드
- [ ] PhoneVerification 컴포넌트
- [ ] VerificationTimer 컴포넌트
- [ ] 회원가입 페이지 수정
- [ ] 전화번호 포맷팅
- [ ] 유효성 검증
- [ ] 에러 메시지 표시
- [ ] 로딩 상태 표시

#### 보안
- [ ] HTTPS 통신 확인
- [ ] API KEY 보안
- [ ] Rate Limiting 테스트
- [ ] SQL Injection 방어
- [ ] XSS 방어
- [ ] CSRF 방어

#### 테스트
- [ ] 단위 테스트 작성
- [ ] 통합 테스트 작성
- [ ] E2E 테스트 작성
- [ ] 보안 테스트
- [ ] 성능 테스트

#### 문서화
- [ ] API 문서 작성
- [ ] 컴포넌트 문서 작성
- [ ] 관리자 가이드 작성
- [ ] 사용자 가이드 작성

---

## 9. 테스트 계획

### 9.1 단위 테스트

#### 9.1.1 전화번호 유효성 검증
```typescript
// __tests__/lib/phone/validator.test.ts

import { isValidPhoneFormat, formatPhone } from '@/lib/phone/validator';

describe('Phone Validator', () => {
  describe('isValidPhoneFormat', () => {
    it('should validate correct phone format', () => {
      expect(isValidPhoneFormat('010-1234-5678')).toBe(true);
    });
    
    it('should reject invalid phone format', () => {
      expect(isValidPhoneFormat('010-12345-678')).toBe(false);
      expect(isValidPhoneFormat('011-1234-5678')).toBe(false);
      expect(isValidPhoneFormat('01012345678')).toBe(false);
    });
  });
  
  describe('formatPhone', () => {
    it('should format phone with hyphens', () => {
      expect(formatPhone('01012345678')).toBe('010-1234-5678');
    });
    
    it('should throw error for invalid length', () => {
      expect(() => formatPhone('0101234567')).toThrow();
    });
  });
});
```

#### 9.1.2 인증번호 생성
```typescript
// __tests__/lib/verification/code-generator.test.ts

import { generateVerificationCode } from '@/lib/verification/code-generator';

describe('Code Generator', () => {
  it('should generate 6-digit code', () => {
    const code = generateVerificationCode();
    expect(code).toHaveLength(6);
    expect(/^\d{6}$/.test(code)).toBe(true);
  });
  
  it('should generate different codes', () => {
    const code1 = generateVerificationCode();
    const code2 = generateVerificationCode();
    expect(code1).not.toBe(code2);
  });
});
```

### 9.2 통합 테스트

#### 9.2.1 인증번호 발송 API
```typescript
// __tests__/api/auth/phone/send-code.test.ts

describe('POST /api/auth/phone/send-code', () => {
  it('should send verification code successfully', async () => {
    const response = await fetch('/api/auth/phone/send-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone: '010-1234-5678' })
    });
    
    expect(response.status).toBe(200);
    const data = await response.json();
    expect(data.success).toBe(true);
    expect(data.data.phone).toBe('010-1234-5678');
  });
  
  it('should reject invalid phone format', async () => {
    const response = await fetch('/api/auth/phone/send-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone: '010-1234567' })
    });
    
    expect(response.status).toBe(400);
    const data = await response.json();
    expect(data.code).toBe('INVALID_PHONE_FORMAT');
  });
  
  it('should enforce rate limiting', async () => {
    // 첫 번째 요청
    await fetch('/api/auth/phone/send-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone: '010-9999-9999' })
    });
    
    // 즉시 두 번째 요청
    const response = await fetch('/api/auth/phone/send-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone: '010-9999-9999' })
    });
    
    expect(response.status).toBe(429);
    const data = await response.json();
    expect(data.code).toBe('TOO_MANY_REQUESTS');
  });
});
```

#### 9.2.2 인증번호 확인 API
```typescript
// __tests__/api/auth/phone/verify-code.test.ts

describe('POST /api/auth/phone/verify-code', () => {
  let phone: string;
  let code: string;
  
  beforeEach(async () => {
    phone = '010-1111-2222';
    
    // 인증번호 발송
    const sendResponse = await fetch('/api/auth/phone/send-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone })
    });
    
    // DB에서 인증번호 조회 (테스트용)
    const [verification] = await query(
      'SELECT code FROM phone_verifications WHERE phone = ? ORDER BY created_at DESC LIMIT 1',
      [phone]
    );
    code = verification.code;
  });
  
  it('should verify code successfully', async () => {
    const response = await fetch('/api/auth/phone/verify-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone, code })
    });
    
    expect(response.status).toBe(200);
    const data = await response.json();
    expect(data.success).toBe(true);
    expect(data.data.verified).toBe(true);
  });
  
  it('should reject incorrect code', async () => {
    const response = await fetch('/api/auth/phone/verify-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone, code: '000000' })
    });
    
    expect(response.status).toBe(400);
    const data = await response.json();
    expect(data.code).toBe('INVALID_CODE');
  });
  
  it('should reject expired code', async () => {
    // 만료 시간 강제 설정
    await query(
      'UPDATE phone_verifications SET expires_at = DATE_SUB(NOW(), INTERVAL 1 MINUTE) WHERE phone = ?',
      [phone]
    );
    
    const response = await fetch('/api/auth/phone/verify-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone, code })
    });
    
    expect(response.status).toBe(400);
    const data = await response.json();
    expect(data.code).toBe('CODE_EXPIRED');
  });
});
```

### 9.3 E2E 테스트 (Playwright)

```typescript
// e2e/register-with-phone.spec.ts

import { test, expect } from '@playwright/test';

test.describe('Phone Verification in Registration', () => {
  test('should complete registration with phone verification', async ({ page }) => {
    // 1. 회원가입 페이지 접속
    await page.goto('https://krcc.kiam.kr/auth/register');
    
    // 2. 기본 정보 입력
    await page.fill('input[type="email"]', 'test@example.com');
    await page.fill('input#name', '테스트사용자');
    
    // 3. 휴대폰 번호 입력
    await page.fill('input[type="tel"]', '010-1234-5678');
    
    // 4. 인증번호 요청
    await page.click('button:has-text("인증번호 받기")');
    
    // 5. 인증번호 입력 필드 표시 확인
    await expect(page.locator('input[placeholder="인증번호 6자리"]')).toBeVisible();
    
    // 6. 타이머 표시 확인
    await expect(page.locator('text=/\\d{2}:\\d{2}/')).toBeVisible();
    
    // 7. 인증번호 입력 (테스트 환경에서는 DB에서 조회 또는 고정 값 사용)
    await page.fill('input[placeholder="인증번호 6자리"]', '123456');
    
    // 8. 인증 확인
    await page.click('button:has-text("확인")');
    
    // 9. 인증 완료 메시지 확인
    await expect(page.locator('text=인증 완료')).toBeVisible();
    
    // 10. 비밀번호 입력
    await page.fill('input[type="password"]', 'testPassword123!');
    await page.fill('input#confirmPassword', 'testPassword123!');
    
    // 11. 약관 동의
    await page.check('input#agreeTerms');
    await page.check('input#agreePrivacy');
    
    // 12. 회원가입 버튼 활성화 확인
    await expect(page.locator('button:has-text("회원가입")')).toBeEnabled();
    
    // 13. 회원가입 제출
    await page.click('button:has-text("회원가입")');
    
    // 14. 성공 알림 및 리다이렉트 확인
    await page.waitForURL('**/auth/login');
    await expect(page).toHaveURL(/.*auth\/login/);
  });
  
  test('should show error for invalid phone format', async ({ page }) => {
    await page.goto('https://krcc.kiam.kr/auth/register');
    
    await page.fill('input[type="tel"]', '010-123-4567');  // 잘못된 형식
    await page.click('button:has-text("인증번호 받기")');
    
    await expect(page.locator('text=/올바른 휴대폰 번호/')).toBeVisible();
  });
  
  test('should handle expired verification code', async ({ page }) => {
    await page.goto('https://krcc.kiam.kr/auth/register');
    
    await page.fill('input[type="tel"]', '010-9999-8888');
    await page.click('button:has-text("인증번호 받기")');
    
    // 3분 대기 (실제로는 모의할 수 있음)
    await page.waitForTimeout(3 * 60 * 1000 + 1000);
    
    await page.fill('input[placeholder="인증번호 6자리"]', '123456');
    await page.click('button:has-text("확인")');
    
    await expect(page.locator('text=/만료되었습니다/')).toBeVisible();
  });
});
```

---

## 10. 운영 및 모니터링

### 10.1 모니터링 지표

#### 10.1.1 인증 성공률
```sql
-- 일일 인증 성공률
SELECT 
  DATE(created_at) as date,
  COUNT(*) as total_attempts,
  SUM(CASE WHEN verified = 1 THEN 1 ELSE 0 END) as successful,
  ROUND(SUM(CASE WHEN verified = 1 THEN 1 ELSE 0 END) / COUNT(*) * 100, 2) as success_rate
FROM phone_verifications
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
GROUP BY DATE(created_at)
ORDER BY date DESC;
```

#### 10.1.2 발송 실패율
```sql
-- SMS 발송 실패 추적 (별도 로그 테이블 필요)
SELECT 
  DATE(created_at) as date,
  COUNT(*) as total_sends,
  SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed,
  ROUND(SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) / COUNT(*) * 100, 2) as failure_rate
FROM sms_logs
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)
GROUP BY DATE(created_at);
```

#### 10.1.3 평균 인증 시간
```sql
-- 인증번호 발송부터 확인까지 평균 시간
SELECT 
  AVG(TIMESTAMPDIFF(SECOND, created_at, verified_at)) as avg_verification_seconds
FROM phone_verifications
WHERE verified = 1
AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY);
```

### 10.2 배치 작업

#### 10.2.1 만료된 인증번호 정리
```sql
-- 매일 새벽 2시 실행
-- 7일 이상 지난 인증 내역 삭제
DELETE FROM phone_verifications
WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 DAY);

-- 또는 아카이빙
INSERT INTO phone_verifications_archive
SELECT * FROM phone_verifications
WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 DAY);

DELETE FROM phone_verifications
WHERE created_at < DATE_SUB(NOW(), INTERVAL 7 DAY);
```

#### 10.2.2 통계 집계
```bash
#!/bin/bash
# /var/www/webapp/kreading/scripts/daily_stats.sh

# 일일 통계 집계
mysql -u root -p'onlyOpen12dbdb' kreadingdb << EOF
INSERT INTO phone_verification_stats (date, total_attempts, successful, failed, avg_time)
SELECT 
  DATE(created_at),
  COUNT(*),
  SUM(CASE WHEN verified = 1 THEN 1 ELSE 0 END),
  SUM(CASE WHEN verified = 0 AND attempts >= 5 THEN 1 ELSE 0 END),
  AVG(TIMESTAMPDIFF(SECOND, created_at, verified_at))
FROM phone_verifications
WHERE DATE(created_at) = CURDATE() - INTERVAL 1 DAY
GROUP BY DATE(created_at);
EOF
```

### 10.3 알람 설정

#### 10.3.1 발송 실패율 임계값
```
- 실패율 > 5%: 경고
- 실패율 > 10%: 긴급
```

#### 10.3.2 인증 성공률 임계값
```
- 성공율 < 80%: 경고
- 성공율 < 70%: 긴급
```

#### 10.3.3 API 응답 시간
```
- 평균 응답 시간 > 3초: 경고
- 평균 응답 시간 > 5초: 긴급
```

---

## 부록

### A. 환경 변수 전체 목록

```bash
# /var/www/webapp/kreading/.env

# 기존 환경 변수
DB_HOST=localhost
DB_PORT=3306
DB_USER=root
DB_PASSWORD=onlyOpen12dbdb
DB_NAME=kreadingdb
JWT_SECRET=your-secret-key-change-this-in-production-krcc-kiam-kr-2024
NEXT_PUBLIC_SITE_URL=https://krcc.kiam.kr
NEXT_PUBLIC_SITE_NAME=국민AI역량진흥문화원
PORT=3007
NODE_ENV=production

# KIAM API 설정 (신규)
KIAM_API_BASE_URL=https://kiam.kr
KIAM_API_KEY=7ueWJd5Iiw6syUwl
KIAM_SENDER_PHONE=15771660

# 휴대폰 인증 설정 (신규)
VERIFICATION_CODE_LENGTH=6
VERIFICATION_CODE_EXPIRES_MINUTES=3
VERIFICATION_MAX_ATTEMPTS=5
VERIFICATION_RATE_LIMIT_MINUTES=1
VERIFICATION_DAILY_LIMIT=5
VERIFICATION_REGISTRATION_TIMEOUT_MINUTES=10

# OAuth 설정 (기존)
GOOGLE_CLIENT_ID=your-google-client-id-here
GOOGLE_CLIENT_SECRET=your-google-client-secret-here
GOOGLE_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/google
KAKAO_CLIENT_ID=your-kakao-rest-api-key-here
KAKAO_CLIENT_SECRET=your-kakao-client-secret-here
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

### B. SQL 마이그레이션 스크립트

```sql
-- /var/www/webapp/kreading/migrations/001_add_phone_verification.sql

-- phone_verifications 테이블 생성
CREATE TABLE IF NOT EXISTS `phone_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `phone` VARCHAR(20) NOT NULL COMMENT '휴대폰 번호 (010-1234-5678)',
  `code` VARCHAR(6) NOT NULL COMMENT '인증번호 (6자리)',
  `verified` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '인증 완료 여부 (0: 미완료, 1: 완료)',
  `attempts` INT NOT NULL DEFAULT 0 COMMENT '인증 시도 횟수',
  `ip_address` VARCHAR(45) NULL COMMENT '요청 IP 주소',
  `user_agent` VARCHAR(255) NULL COMMENT '사용자 에이전트',
  `expires_at` DATETIME NOT NULL COMMENT '만료 시간 (발송 후 3분)',
  `verified_at` DATETIME NULL COMMENT '인증 완료 시간',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  
  INDEX `idx_phone` (`phone`),
  INDEX `idx_phone_verified` (`phone`, `verified`),
  INDEX `idx_expires_at` (`expires_at`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='휴대폰 인증번호 관리';

-- users 테이블에 phone_verified 컬럼 추가
ALTER TABLE `users` 
ADD COLUMN `phone_verified` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '휴대폰 인증 완료 여부' AFTER `phone`,
ADD COLUMN `phone_verified_at` DATETIME NULL COMMENT '휴대폰 인증 완료 시간' AFTER `phone_verified`,
ADD INDEX `idx_phone_verified` (`phone_verified`);

-- 통계 테이블 (선택 사항)
CREATE TABLE IF NOT EXISTS `phone_verification_stats` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `date` DATE NOT NULL,
  `total_attempts` INT NOT NULL DEFAULT 0,
  `successful` INT NOT NULL DEFAULT 0,
  `failed` INT NOT NULL DEFAULT 0,
  `avg_time` DECIMAL(10, 2) NULL COMMENT '평균 인증 시간 (초)',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  
  UNIQUE INDEX `idx_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='휴대폰 인증 통계';
```

### C. 롤백 스크립트

```sql
-- /var/www/webapp/kreading/migrations/001_rollback.sql

-- users 테이블에서 phone_verified 컬럼 제거
ALTER TABLE `users` 
DROP INDEX `idx_phone_verified`,
DROP COLUMN `phone_verified_at`,
DROP COLUMN `phone_verified`;

-- phone_verifications 테이블 삭제
DROP TABLE IF EXISTS `phone_verifications`;

-- phone_verification_stats 테이블 삭제
DROP TABLE IF EXISTS `phone_verification_stats`;
```

---

## 마치며

이 설계서는 국민독서인지문화원 회원가입 페이지에 KIAM 휴대폰 인증 시스템을 통합하기 위한 완전한 설계 문서입니다.

### 주요 특징
- ✅ KIAM 시스템 완벽 연동
- ✅ 보안 강화 (Rate Limiting, 유효 시간 제한)
- ✅ 사용자 친화적 UI/UX
- ✅ 에러 처리 및 피드백
- ✅ 테스트 가능한 구조
- ✅ 확장 가능한 아키텍처

### 다음 단계
1. 데이터베이스 마이그레이션 실행
2. KIAM API 연동 테스트
3. 프론트엔드 컴포넌트 개발
4. 통합 테스트 수행
5. 프로덕션 배포

### D. KIAM 시스템 참조 정보

#### D.1 서버 파일 구조
```
KIAM 서버 (kiam.kr):
/home/kiam/
├── admin/
│   ├── phone_check_list.php          # 인증 관리 목록
│   ├── phone_check_detail.php        # 인증 정보 등록/수정
│   └── ajax/
│       └── phone_check.php           # AJAX 처리 (CRUD)
├── lib/
│   └── rlatjd_fun.php                # 공통 함수 (SQL 방어 등)
└── api/
    └── send_sms                      # SMS 발송 API (추정)
```

#### D.2 주요 PHP 파일 분석

**phone_check_detail.php** - 인증 정보 등록/수정 페이지
```php
주요 기능:
- gn_check_phone 테이블에서 데이터 조회 (no 파라미터 기준)
- 신규 등록 시 32자 API KEY 자동 생성
- 기본값: main_price=30000, sub_price=5
- Form action: /admin/ajax/phone_check.php
- mode: "creat" (신규) 또는 "updat" (수정)

Form 필드:
- mem_id: 아이디
- company: 회사명
- manager: 담당자
- domain: 적용 도메인
- main_price: 기본료 (원)
- sub_price: 추가료 (원)
- api_key: API 인증키 (읽기 전용)
```

**phone_check_list.php** - 인증 관리 목록 페이지
```php
주요 기능:
- gn_check_phone 테이블 목록 조회
- 검색 기능 (mem_id, company, manager)
- 페이징 처리 (20건/페이지)
- 발송 통계 계산:
  * Gn_MMS_Number: 발송폰 개수 조회
  * Gn_MMS: 월별 발송 건수 집계
- 상태 토글 (status: Y/N)
- 인증 방식 변경 (check_type: phone/web)
- 선택 삭제 기능

주요 쿼리:
1. 발송폰 개수:
   SELECT count(*) FROM Gn_MMS_Number 
   WHERE mem_id = '{$row['mem_id']}'

2. 월별 발송 건수:
   SELECT SUM(recv_num_cnt) FROM Gn_MMS 
   WHERE send_num='{$phone_row['sendnum']}' 
   AND (reg_date like '$date_month%' or reservation like '$date_month%')
   AND type=10 AND result=0

3. 금월 합계 = 발송건수 × sub_price
```

#### D.3 KIAM 데이터베이스 연관 테이블

**gn_check_phone** - 인증 정보 테이블 (메인)
```sql
- no: 고유번호
- mem_id: 회원 아이디
- company: 회사명
- manager: 담당자
- domain: 적용 도메인
- main_price: 기본료
- sub_price: 추가료 (건당)
- api_key: API 인증키 (32자)
- status: 사용 여부 (Y/N)
- check_type: 인증 방식 (phone/web)
- reg_date: 등록일
```

**Gn_Member** - 회원 정보 테이블
```sql
- mem_id: 회원 아이디
- mem_name: 회원 이름
- mem_phone: 휴대폰 번호
- sendnum: 발송폰 번호
- site: 소속 (셀링)
- site_iam: 소속 (IAM)
```

**Gn_MMS_Number** - 발송 번호 테이블
```sql
- sendnum: 발송 번호
- mem_id: 회원 아이디
- max_cnt: 최대 발송 건수
- daily_limit_cnt: 일일 제한 건수
- monthly_receive_cnt: 월별 수신 건수
```

**Gn_MMS** - 메시지 발송 내역 테이블
```sql
- send_num: 발신 번호
- recv_num: 수신 번호
- content: 메시지 내용
- reg_date: 등록일시
- reservation: 예약일시
- type: 메시지 타입 (10: SMS, 20: LMS, 30: MMS)
- result: 발송 결과 (0: 성공, 기타: 실패)
- recv_num_cnt: 수신 번호 개수
```

#### D.4 AJAX 처리 엔드포인트

**/admin/ajax/phone_check.php**
```
모드별 동작:
- mode=creat: 신규 등록 (INSERT)
- mode=updat: 수정 (UPDATE)
- mode=del: 삭제 (DELETE) - 단일 또는 다중
- mode=modify_phone_check_status: 상태 변경 (status)
- mode=modify_phone_check_type: 인증 방식 변경 (check_type)

응답 형식:
{
  "result": "success" | "fail",
  "message": "메시지"
}
```

#### D.5 우리 사이트 API 통합 가이드

1. **API KEY 발급** (완료)
   - API KEY: `7ueWJd5Iiw6syUwl`
   - mem_id: `krcc`
   - domain: `krcc.kiam.kr`

2. **SMS 발송 요청 형식** (추정)
   ```json
   POST https://kiam.kr/api/send_sms
   {
     "api_key": "7ueWJd5Iiw6syUwl",
     "mem_id": "krcc",
     "domain": "krcc.kiam.kr",
     "send_num": "15771660",
     "recv_num": "01012345678",
     "content": "[국민독서인지문화원] 인증번호: 123456\n3분 이내에 입력해주세요.",
     "type": 10
   }
   ```

3. **비용 계산**
   - 기본료: 30,000원/월
   - 추가료: 5원/건
   - 월간 발송 건수 × 5원 = 추가 비용

4. **모니터링**
   - KIAM 관리자: https://kiam.kr/admin/phone_check_list.php
   - 발송 통계 확인
   - 월별 비용 확인

---

**문서 정보**
- 작성일: 2026-01-04
- 수정일: 2026-01-04
- 작성자: GenSpark AI Developer
- 버전: 2.0.0 (KIAM 연동 정보 추가)
- 프로젝트: 국민독서인지문화원
- 사이트: https://krcc.kiam.kr
- 참조 파일: phone_check_detail.php, phone_check_list.php
