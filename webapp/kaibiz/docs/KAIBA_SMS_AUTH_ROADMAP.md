# 🚀 Kaiba.kiam.kr 휴대폰 문자 인증 개발 로드맵

**작성일**: 2026-01-06  
**작성자**: 아리 (AI Developer)  
**버전**: 1.0  
**대상**: kaiba.kiam.kr 회원가입 시스템

---

## 📋 목차

1. [현재 상황 분석](#1-현재-상황-분석)
2. [아키텍처 결정](#2-아키텍처-결정)
3. [데이터 흐름 설계](#3-데이터-흐름-설계)
4. [실행 로드맵](#4-실행-로드맵)
5. [산출물 체크리스트](#5-산출물-체크리스트)

---

## 1. 현재 상황 분석

### ✅ 완료된 작업

#### MySMS Auth 시스템 (phone.kiam.kr)
- ✅ **인프라 준비 완료**
  - 발신번호 3개 인증 완료 (01055646400, 01032304818, 01067330456)
  - recipient_trackings 테이블 생성 완료
  - 전용 DB 사용자 생성 (mysms_auth@localhost)
  - MariaDB 정상 모드 운영 중

- ✅ **API 정상 작동 확인**
  - `POST /api/v1/send` (인증번호 발송) ✅
  - `POST /api/v1/verify` (인증번호 확인) ✅
  - API 키 발급 시스템 정상
  - 테스트 성공: 010-9999-0000, 010-8888-9999 등

- ✅ **문서화 완료**
  - `/var/www/webapp/mysms-auth/KAIBA_SMS_INTEGRATION_GUIDE.md`
  - `/var/www/webapp/mysms-auth/KAIBA_FIX_REPORT.md`
  - `/var/www/webapp/mysms-auth/DB_CONFIG_CHANGE.md`

#### Kaiba 사이트 (kaiba.kiam.kr)
- ✅ **DB 구조 준비**
  - `users` 테이블에 `phone_verified_at` 컬럼 추가
  - `phone_verifications` 테이블 생성
  - 전용 DB 사용자 생성 (kaibiz@localhost)

- ✅ **서비스 레이어 구현**
  - `PhoneVerificationService.php` 구현 완료
  - MySMS API 연동 로직 구현
  - 인증번호 발송/확인 메서드 구현

- ✅ **API 엔드포인트 구현**
  - `POST /member/send-verification-code` ✅
  - `POST /member/verify-phone` ✅
  - `GET /member/check-userid` ✅

- ✅ **테스트 환경 설계 완료**
  - `docs/test-signup-summary.md`
  - `docs/test-signup-architecture.md`
  - `docs/test-signup-quickstart.md`
  - `scripts/setup-test-signup.sh`

### ⚠️ 알려진 이슈

#### 이슈 1: MySMS API 응답에 verification_code 없음
- **원인**: MySMS API는 보안상 인증번호를 응답에 포함하지 않음
- **해결**: ✅ 완료 - verification_code를 NULL로 저장하고 API로만 검증
- **커밋**: `00b56f01` (fix: PhoneVerificationService API 응답 형식 오류 수정)

#### 이슈 2: DB 접근 권한 문제
- **원인**: MariaDB root 비밀번호 불일치, skip-grant-tables 모드
- **해결**: ✅ 완료 - 전용 사용자 생성 (kaibiz, mysms_auth)
- **커밋**: `573c0a01` (fix: MySQL 데이터베이스 연결 오류 해결)

### 🔧 진행 중

- ⏳ **테스트 환경 구축**: `scripts/setup-test-signup.sh` 실행 대기
- ⏳ **프론트엔드 UI 완성**: 회원가입 폼에 휴대폰 인증 UI 통합
- ⏳ **통합 테스트**: 전체 인증 플로우 검증

---

## 2. 아키텍처 결정

### 🎯 핵심 아키텍처 선택

#### 선택: **자체 API 래퍼 방식 (APAK 형태)**

```
┌─────────────────────────────────────────────────────────────┐
│                   Kaiba 사이트 (kaiba.kiam.kr)              │
│                                                               │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ 프론트엔드 (회원가입 폼)                              │   │
│  │  - HTML/CSS/JavaScript                                │   │
│  │  - 휴대폰 입력 + 인증번호 UI                          │   │
│  └─────────────┬────────────────────────────────────────┘   │
│                │ AJAX/Fetch                                  │
│                ▼                                              │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ 백엔드 (MemberController.php)                        │   │
│  │  - API 엔드포인트: /member/send-verification-code    │   │
│  │                   /member/verify-phone               │   │
│  │  - 요청 검증 및 라우팅                               │   │
│  └─────────────┬────────────────────────────────────────┘   │
│                │ Internal Call                               │
│                ▼                                              │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ 서비스 레이어 (PhoneVerificationService.php)        │   │
│  │  - 전화번호 정규화 및 검증                           │   │
│  │  - MySMS API 호출 래퍼                               │   │
│  │  - 로컬 DB 저장 (phone_verifications)               │   │
│  │  - 에러 처리 및 로깅                                 │   │
│  └─────────────┬────────────────────────────────────────┘   │
│                │ HTTP Request                                │
└────────────────┼─────────────────────────────────────────────┘
                 │
                 │ ✅ API 키 인증 (X-API-Key 헤더)
                 ▼
┌─────────────────────────────────────────────────────────────┐
│            MySMS Auth 시스템 (phone.kiam.kr)                │
│                                                               │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ Next.js API Routes                                    │   │
│  │  - /api/v1/send     (인증번호 발송)                  │   │
│  │  - /api/v1/verify   (인증번호 확인)                  │   │
│  └─────────────┬────────────────────────────────────────┘   │
│                ▼                                              │
│  ┌──────────────────────────────────────────────────────┐   │
│  │ SMS 발송 로직                                         │   │
│  │  - Verification Code 생성 (6자리 난수)              │   │
│  │  - sms_logs 테이블에 저장                            │   │
│  │  - 실제 문자 발송 (CoolSMS 등)                       │   │
│  └──────────────────────────────────────────────────────┘   │
└─────────────────────────────────────────────────────────────┘
```

### 🏆 이 방식을 선택한 이유

#### 장점 ✅

1. **보안 강화**
   - API 키가 프론트엔드에 노출되지 않음
   - 백엔드에서 요청 검증 및 필터링 가능
   - Rate Limiting 적용 용이

2. **동일 서버 이점 활용**
   - MySMS Auth와 Kaiba가 동일 서버에 위치
   - 내부 네트워크 통신으로 빠른 응답 속도
   - 별도 외부 API 비용 없음

3. **유연한 확장성**
   - 추가 검증 로직 쉽게 삽입 가능
   - 로그 및 모니터링 중앙 관리
   - 향후 다른 인증 방식(이메일 등) 추가 용이

4. **데이터 관리**
   - 인증 이력을 Kaiba DB에 저장
   - 통계 및 분석 가능
   - 회원 정보와 연계 관리

5. **에러 처리**
   - 일관된 에러 메시지
   - 사용자 친화적 응답
   - 디버깅 용이

#### 단점 및 대응 ⚠️

| 단점 | 대응 방안 |
|------|-----------|
| 코드 복잡도 증가 | 서비스 레이어 분리로 관리 |
| 유지보수 포인트 증가 | 문서화 철저히 수행 |
| 추가 개발 시간 필요 | 이미 구현 완료 |

---

## 3. 데이터 흐름 설계

### 📊 전체 인증 플로우

```
┌──────────────────────────────────────────────────────────────┐
│                        사용자                                 │
└────┬──────────────────────────────────────────────────┬──────┘
     │                                                    │
     │ (1) 휴대폰 번호 입력                              │ (8) 인증 완료!
     │     "010-1234-5678"                               │
     ▼                                                    │
┌──────────────────────────────────────────────────────────────┐
│                  Kaiba 프론트엔드                             │
│  ┌────────────────────────────────────────────────────┐     │
│  │ 회원가입 폼                                         │     │
│  │ - 아이디 입력                                       │     │
│  │ - 이름 입력                                         │     │
│  │ - 휴대폰 입력 [010-1234-5678]                      │     │
│  │ - 버튼: [인증번호 받기] ← 클릭!                    │     │
│  └────────────────────────────────────────────────────┘     │
└────┬─────────────────────────────────────────────────────────┘
     │
     │ (2) AJAX POST /member/send-verification-code
     │     { "phone": "010-1234-5678" }
     ▼
┌──────────────────────────────────────────────────────────────┐
│            Kaiba 백엔드 (MemberController.php)               │
│                                                               │
│  ┌────────────────────────────────────────────────────┐     │
│  │ sendVerificationCode() 메서드                      │     │
│  │                                                      │     │
│  │ (3) 입력 검증:                                      │     │
│  │     - 전화번호 형식 확인 (정규식)                  │     │
│  │     - 1분 재발송 방지 체크                          │     │
│  │                                                      │     │
│  │ (4) PhoneVerificationService 호출                  │     │
│  │     $this->phoneService->sendVerificationCode()     │     │
│  └────────────────────────────────────────────────────┘     │
└────┬─────────────────────────────────────────────────────────┘
     │
     │ (5) Internal Call
     ▼
┌──────────────────────────────────────────────────────────────┐
│     Kaiba 백엔드 (PhoneVerificationService.php)             │
│                                                               │
│  ┌────────────────────────────────────────────────────┐     │
│  │ sendVerificationCode() 메서드                      │     │
│  │                                                      │     │
│  │ (6) 전처리:                                         │     │
│  │     - 전화번호 정규화 ("010-1234-5678")            │     │
│  │     - 1분 재발송 체크 (DB 조회)                    │     │
│  │                                                      │     │
│  │ (7) MySMS API 호출:                                │     │
│  │     POST https://phone.kiam.kr/api/v1/send         │     │
│  │     Headers: X-API-Key: mysms_ij706405...          │     │
│  │     Body: { "phone": "010-1234-5678" }             │     │
│  │                                                      │     │
│  │ (8) 응답 수신:                                      │     │
│  │     {                                                │     │
│  │       "success": true,                              │     │
│  │       "data": {                                      │     │
│  │         "request_id": "req_abc123",                 │     │
│  │         "phone": "010-1234-5678",                   │     │
│  │         "expires_at": "2026-01-06T12:35:00Z"       │     │
│  │       }                                              │     │
│  │     }                                                │     │
│  │                                                      │     │
│  │ (9) DB 저장 (phone_verifications):                 │     │
│  │     - phone: "010-1234-5678"                        │     │
│  │     - request_id: "req_abc123"                      │     │
│  │     - verification_code: NULL (보안상 저장 안 함)  │     │
│  │     - purpose: 'register'                           │     │
│  │     - expires_at: 2026-01-06 12:35:00              │     │
│  │     - created_at: NOW()                             │     │
│  │                                                      │     │
│  │ (10) 성공 응답 반환                                 │     │
│  └────────────────────────────────────────────────────┘     │
└────┬─────────────────────────────────────────────────────────┘
     │
     │ (11) Response
     ▼
┌──────────────────────────────────────────────────────────────┐
│                  Kaiba 프론트엔드                             │
│  ┌────────────────────────────────────────────────────┐     │
│  │ 회원가입 폼                                         │     │
│  │ - 휴대폰 입력 [010-1234-5678] (읽기 전용)          │     │
│  │ - 인증번호 입력 필드 표시 [______]                 │     │
│  │ - 타이머 표시 [5:00]                                │     │
│  │ - 버튼: [인증 확인]                                 │     │
│  └────────────────────────────────────────────────────┘     │
└────┬─────────────────────────────────────────────────────────┘
     │
     │ (12) 사용자가 문자 수신 "인증번호: 123456"
     │      사용자가 123456 입력 후 [인증 확인] 클릭
     │
     │ (13) AJAX POST /member/verify-phone
     │      { "phone": "010-1234-5678", "code": "123456" }
     ▼
┌──────────────────────────────────────────────────────────────┐
│            Kaiba 백엔드 (MemberController.php)               │
│                                                               │
│  ┌────────────────────────────────────────────────────┐     │
│  │ verifyPhone() 메서드                                │     │
│  │                                                      │     │
│  │ (14) 입력 검증:                                     │     │
│  │      - phone, code 필수 체크                        │     │
│  │      - code 6자리 숫자 확인                         │     │
│  │                                                      │     │
│  │ (15) PhoneVerificationService 호출                 │     │
│  │      $this->phoneService->verifyCode()              │     │
│  └────────────────────────────────────────────────────┘     │
└────┬─────────────────────────────────────────────────────────┘
     │
     │ (16) Internal Call
     ▼
┌──────────────────────────────────────────────────────────────┐
│     Kaiba 백엔드 (PhoneVerificationService.php)             │
│                                                               │
│  ┌────────────────────────────────────────────────────┐     │
│  │ verifyCode() 메서드                                 │     │
│  │                                                      │     │
│  │ (17) DB 조회 (phone_verifications):                │     │
│  │      - 최근 인증 요청 확인                          │     │
│  │      - 만료 여부 확인                               │     │
│  │      - 이미 인증 완료 여부 확인                     │     │
│  │                                                      │     │
│  │ (18) MySMS API 호출:                               │     │
│  │      POST https://phone.kiam.kr/api/v1/verify      │     │
│  │      Headers: X-API-Key: mysms_ij706405...         │     │
│  │      Body: {                                         │     │
│  │        "request_id": "req_abc123",                  │     │
│  │        "phone": "010-1234-5678",                    │     │
│  │        "code": "123456"                             │     │
│  │      }                                               │     │
│  │                                                      │     │
│  │ (19) 응답 수신:                                     │     │
│  │      {                                               │     │
│  │        "success": true,                             │     │
│  │        "data": {                                     │     │
│  │          "verified": true,                          │     │
│  │          "message": "인증이 완료되었습니다."        │     │
│  │        }                                             │     │
│  │      }                                               │     │
│  │                                                      │     │
│  │ (20) DB 업데이트:                                   │     │
│  │      UPDATE phone_verifications                     │     │
│  │      SET verified_at = NOW()                        │     │
│  │      WHERE phone = '010-1234-5678'                  │     │
│  │        AND request_id = 'req_abc123'                │     │
│  │                                                      │     │
│  │ (21) 성공 응답 반환                                 │     │
│  └────────────────────────────────────────────────────┘     │
└────┬─────────────────────────────────────────────────────────┘
     │
     │ (22) Response
     ▼
┌──────────────────────────────────────────────────────────────┐
│                  Kaiba 프론트엔드                             │
│  ┌────────────────────────────────────────────────────┐     │
│  │ 회원가입 폼                                         │     │
│  │ - 휴대폰 인증 완료 ✅                               │     │
│  │ - 타이머 정지                                       │     │
│  │ - 인증번호 입력 필드 숨김                           │     │
│  │ - [회원가입] 버튼 활성화                            │     │
│  └────────────────────────────────────────────────────┘     │
└────┬─────────────────────────────────────────────────────────┘
     │
     │ (23) 사용자가 비밀번호 입력 후 [회원가입] 클릭
     │
     │ (24) POST /member/register
     │      {
     │        "user_id": "testuser",
     │        "username": "테스트",
     │        "phone": "010-1234-5678",
     │        "password": "********",
     │        "phone_verified": true
     │      }
     ▼
┌──────────────────────────────────────────────────────────────┐
│            Kaiba 백엔드 (MemberController.php)               │
│                                                               │
│  ┌────────────────────────────────────────────────────┐     │
│  │ register() 메서드                                   │     │
│  │                                                      │     │
│  │ (25) 최종 검증:                                     │     │
│  │      - 휴대폰 인증 완료 여부 확인 (DB)             │     │
│  │      - 아이디 중복 확인                             │     │
│  │      - 휴대폰 번호 중복 확인                        │     │
│  │                                                      │     │
│  │ (26) 회원 정보 저장 (users):                       │     │
│  │      INSERT INTO users (                            │     │
│  │        user_id,                                      │     │
│  │        username,                                     │     │
│  │        phone,                                        │     │
│  │        phone_verified_at,  ← NOW()                 │     │
│  │        password,                                     │     │
│  │        created_at                                    │     │
│  │      )                                               │     │
│  │                                                      │     │
│  │ (27) 세션 생성 및 성공 응답                         │     │
│  └────────────────────────────────────────────────────┘     │
└────┬─────────────────────────────────────────────────────────┘
     │
     │ (28) Response: { "success": true, "redirect": "/member/mypage" }
     ▼
┌──────────────────────────────────────────────────────────────┐
│                  Kaiba 프론트엔드                             │
│  - 회원가입 완료 메시지 표시                                 │
│  - 마이페이지로 자동 리다이렉트                              │
└──────────────────────────────────────────────────────────────┘
```

### 🗄️ 데이터베이스 스키마

#### Kaiba DB: phone_verifications 테이블
```sql
CREATE TABLE phone_verifications (
  id BIGINT PRIMARY KEY AUTO_INCREMENT,
  phone VARCHAR(20) NOT NULL,                -- 010-1234-5678
  request_id VARCHAR(100) NOT NULL,          -- req_abc123 (MySMS API 응답)
  verification_code VARCHAR(6) NULL,         -- NULL (보안상 저장 안 함)
  purpose ENUM('register','find_id','reset_password') NOT NULL,
  expires_at TIMESTAMP NOT NULL,             -- 만료 시간 (5분 후)
  verified_at TIMESTAMP NULL,                -- 인증 완료 시간
  ip_address VARCHAR(45) NULL,               -- 요청 IP
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  INDEX idx_phone (phone),
  INDEX idx_request_id (request_id),
  INDEX idx_expires_at (expires_at)
);
```

#### Kaiba DB: users 테이블 (기존)
```sql
ALTER TABLE users ADD COLUMN phone_verified_at TIMESTAMP NULL;
```

#### MySMS Auth DB: sms_logs 테이블
```sql
-- MySMS Auth 시스템에서 관리
-- verification_code는 여기에만 저장됨 (보안)
```

---

## 4. 실행 로드맵

### 🎯 Phase 1: 테스트 환경 구축 (1시간)

#### ✅ 완료 사항
- [x] `scripts/setup-test-signup.sh` 스크립트 작성
- [x] 테스트 문서 3개 작성

#### ⏳ 진행 작업

**Step 1.1: 테스트 환경 자동 구축**
```bash
cd /var/www/webapp/kaibiz
bash scripts/setup-test-signup.sh
```

**생성 파일**:
- `app/Controllers/MemberControllerTest.php`
- `app/Services/PhoneVerificationServiceTest.php`
- `app/Views/Pages/Member/register_test.php`
- `public/test-signup.php`

**생성 DB 테이블**:
- `users_test`
- `phone_verifications_test`

**Step 1.2: 테스트 URL 확인**
```bash
curl -I https://kaiba.kiam.kr/test-signup
# 예상: HTTP/200 OK
```

---

### 🔧 Phase 2: 프론트엔드 개발 (2-3시간)

#### Step 2.1: 회원가입 폼 UI 구현

**파일**: `app/Views/Pages/Member/register_test.php`

**구현 항목**:
- [ ] 휴대폰 번호 입력 필드
- [ ] "인증번호 받기" 버튼
- [ ] 인증번호 입력 필드 (초기 숨김)
- [ ] "인증 확인" 버튼
- [ ] 5분 타이머 표시
- [ ] 실시간 유효성 검증

**예시 코드**:
```html
<!-- 휴대폰 인증 섹션 -->
<div class="mb-3">
  <label class="form-label">휴대폰 번호 <span class="text-danger">*</span></label>
  <div class="input-group">
    <input 
      type="tel" 
      id="phone" 
      name="phone"
      class="form-control"
      placeholder="010-1234-5678"
      maxlength="13"
      required
    >
    <button 
      type="button" 
      class="btn btn-primary" 
      id="sendCodeBtn"
    >
      <i class="bi bi-phone"></i> 인증번호 받기
    </button>
  </div>
  <div id="phoneHelp" class="form-text">숫자만 입력하세요 (예: 01012345678)</div>
</div>

<!-- 인증번호 입력 (처음엔 숨김) -->
<div id="verificationSection" class="mb-3" style="display: none;">
  <label class="form-label">인증번호</label>
  <div class="input-group">
    <input 
      type="text" 
      id="verificationCode"
      class="form-control"
      placeholder="6자리 숫자"
      maxlength="6"
    >
    <button 
      type="button" 
      class="btn btn-success" 
      id="verifyCodeBtn"
    >
      <i class="bi bi-check-circle"></i> 인증 확인
    </button>
  </div>
  <div class="d-flex justify-content-between align-items-center mt-2">
    <small class="text-muted">인증번호가 문자로 발송되었습니다</small>
    <span id="timer" class="badge bg-warning text-dark">5:00</span>
  </div>
</div>
```

#### Step 2.2: JavaScript 구현

**파일**: `app/Views/Pages/Member/register_test.php` (하단 스크립트)

**구현 항목**:
- [ ] 인증번호 발송 API 호출
- [ ] 인증번호 확인 API 호출
- [ ] 5분 타이머 카운트다운
- [ ] 에러 처리 및 사용자 피드백
- [ ] UI 상태 관리

**예시 코드**:
```javascript
<script>
let currentRequestId = null;
let isPhoneVerified = false;
let timerInterval = null;

// 전화번호 자동 포맷팅 (010-1234-5678)
document.getElementById('phone').addEventListener('input', function(e) {
  let value = e.target.value.replace(/[^0-9]/g, '');
  if (value.length <= 3) {
    e.target.value = value;
  } else if (value.length <= 7) {
    e.target.value = value.substring(0, 3) + '-' + value.substring(3);
  } else {
    e.target.value = value.substring(0, 3) + '-' + value.substring(3, 7) + '-' + value.substring(7, 11);
  }
});

// 인증번호 발송
document.getElementById('sendCodeBtn').addEventListener('click', async function() {
  const phone = document.getElementById('phone').value;
  
  if (!phone || !/^010-\d{4}-\d{4}$/.test(phone)) {
    alert('올바른 휴대폰 번호를 입력해주세요.');
    return;
  }
  
  this.disabled = true;
  this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> 발송 중...';
  
  try {
    const response = await fetch('/member/send-verification-code', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone })
    });
    
    const data = await response.json();
    
    if (data.success) {
      currentRequestId = data.request_id;
      
      // 인증번호 입력 섹션 표시
      document.getElementById('verificationSection').style.display = 'block';
      document.getElementById('phone').readOnly = true;
      
      // 타이머 시작 (180초)
      startTimer(180);
      
      alert('인증번호가 발송되었습니다. (3분 유효)');
    } else {
      alert(data.message || '인증번호 발송에 실패했습니다.');
      this.disabled = false;
    }
  } catch (error) {
    console.error('Error:', error);
    alert('인증번호 발송 중 오류가 발생했습니다.');
    this.disabled = false;
  } finally {
    this.innerHTML = '<i class="bi bi-phone"></i> 인증번호 받기';
  }
});

// 인증번호 확인
document.getElementById('verifyCodeBtn').addEventListener('click', async function() {
  const code = document.getElementById('verificationCode').value;
  const phone = document.getElementById('phone').value;
  
  if (!code || code.length !== 6) {
    alert('6자리 인증번호를 입력해주세요.');
    return;
  }
  
  this.disabled = true;
  this.innerHTML = '<span class="spinner-border spinner-border-sm"></span> 확인 중...';
  
  try {
    const response = await fetch('/member/verify-phone', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ phone, code })
    });
    
    const data = await response.json();
    
    if (data.success && data.verified) {
      isPhoneVerified = true;
      
      // UI 업데이트
      clearInterval(timerInterval);
      document.getElementById('verificationSection').style.display = 'none';
      document.getElementById('sendCodeBtn').disabled = true;
      document.getElementById('submitBtn').disabled = false;
      
      // 성공 표시
      document.getElementById('phone').classList.add('is-valid');
      
      alert('✅ 휴대폰 인증이 완료되었습니다!');
    } else {
      alert(data.message || '인증번호가 일치하지 않습니다.');
      this.disabled = false;
    }
  } catch (error) {
    console.error('Error:', error);
    alert('인증 확인 중 오류가 발생했습니다.');
    this.disabled = false;
  } finally {
    this.innerHTML = '<i class="bi bi-check-circle"></i> 인증 확인';
  }
});

// 타이머 함수
function startTimer(seconds) {
  let remaining = seconds;
  const timerElement = document.getElementById('timer');
  
  timerInterval = setInterval(() => {
    const minutes = Math.floor(remaining / 60);
    const secs = remaining % 60;
    
    timerElement.textContent = `${minutes}:${secs < 10 ? '0' : ''}${secs}`;
    
    if (--remaining < 0) {
      clearInterval(timerInterval);
      timerElement.textContent = '시간 만료';
      timerElement.classList.remove('bg-warning');
      timerElement.classList.add('bg-danger');
      
      document.getElementById('sendCodeBtn').disabled = false;
      document.getElementById('phone').readOnly = false;
      document.getElementById('verificationSection').style.display = 'none';
      
      alert('인증 시간이 만료되었습니다. 다시 인증번호를 요청해주세요.');
    }
  }, 1000);
}

// 회원가입 폼 제출
document.getElementById('registerForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  
  if (!isPhoneVerified) {
    alert('휴대폰 인증을 완료해주세요.');
    return;
  }
  
  // 폼 데이터 수집 및 제출
  // ...
});
</script>
```

---

### 🧪 Phase 3: 통합 테스트 (1-2시간)

#### Step 3.1: 기능 테스트 체크리스트

**테스트 URL**: `https://kaiba.kiam.kr/test-signup`

- [ ] **페이지 로딩**
  - [ ] 회원가입 폼이 정상적으로 표시됨
  - [ ] 모든 입력 필드가 표시됨

- [ ] **인증번호 발송**
  - [ ] 휴대폰 번호 입력 (예: 010-1234-5678)
  - [ ] "인증번호 받기" 클릭
  - [ ] API 호출 성공 확인
  - [ ] 문자 수신 확인 (실제 휴대폰)
  - [ ] 인증번호 입력 필드 표시 확인
  - [ ] 타이머 카운트다운 확인

- [ ] **인증번호 확인**
  - [ ] 수신한 6자리 코드 입력
  - [ ] "인증 확인" 클릭
  - [ ] 인증 성공 메시지 확인
  - [ ] UI 상태 변경 확인 (버튼 비활성화 등)

- [ ] **에러 케이스 테스트**
  - [ ] 잘못된 전화번호 형식
  - [ ] 1분 이내 재발송 시도
  - [ ] 잘못된 인증번호 입력
  - [ ] 시간 만료 후 인증 시도

- [ ] **회원가입 완료**
  - [ ] 모든 필드 입력 완료
  - [ ] "회원가입" 버튼 클릭
  - [ ] `users_test` 테이블에 데이터 저장 확인
  - [ ] `phone_verified_at` 컬럼 값 확인

#### Step 3.2: DB 검증 쿼리

```sql
-- 테스트 인증 이력 확인
SELECT 
  id,
  phone,
  request_id,
  verification_code,
  verified_at,
  created_at
FROM phone_verifications_test
ORDER BY created_at DESC
LIMIT 10;

-- 테스트 회원 확인
SELECT 
  id,
  user_id,
  username,
  phone,
  phone_verified_at,
  created_at
FROM users_test
ORDER BY created_at DESC
LIMIT 10;
```

#### Step 3.3: 로그 모니터링

```bash
# Apache/PHP 에러 로그
tail -f /var/log/httpd/kaibiz_error.log | grep -i "phone\|verif"

# MySMS Auth 로그
cd /var/www/webapp/mysms-auth
pm2 logs mysms-auth-dev --lines 50

# MySQL 쿼리 로그 (선택)
sudo tail -f /var/lib/mysql/slow-query.log
```

---

### 🚀 Phase 4: 운영 배포 (30분)

#### Step 4.1: 배포 전 체크리스트

- [ ] 테스트 환경에서 모든 기능 정상 작동 확인
- [ ] 에러 로그 없음 확인
- [ ] 실제 문자 발송/인증 성공 확인
- [ ] DB 데이터 정상 저장 확인
- [ ] 보안 검토 완료

#### Step 4.2: 백업

```bash
cd /var/www/webapp/kaibiz

# 운영 파일 백업
BACKUP_DATE=$(date +%Y%m%d_%H%M%S)

cp app/Controllers/MemberController.php \
   app/Controllers/MemberController.php.backup_${BACKUP_DATE}

cp app/Services/PhoneVerificationService.php \
   app/Services/PhoneVerificationService.php.backup_${BACKUP_DATE}

cp app/Views/Pages/Member/register.php \
   app/Views/Pages/Member/register.php.backup_${BACKUP_DATE}

# 백업 확인
ls -lh app/Controllers/MemberController.php.backup_*
```

#### Step 4.3: 테스트 코드 → 운영 코드 이전

```bash
# 1. MemberController
cp app/Controllers/MemberControllerTest.php \
   app/Controllers/MemberController.php

# 클래스명 변경
sed -i 's/class MemberControllerTest/class MemberController/g' \
   app/Controllers/MemberController.php

# 테이블명 변경
sed -i "s/'users_test'/'users'/g" \
   app/Controllers/MemberController.php
sed -i "s/'phone_verifications_test'/'phone_verifications'/g" \
   app/Controllers/MemberController.php

# 2. PhoneVerificationService
cp app/Services/PhoneVerificationServiceTest.php \
   app/Services/PhoneVerificationService.php

sed -i 's/class PhoneVerificationServiceTest/class PhoneVerificationService/g' \
   app/Services/PhoneVerificationService.php
sed -i "s/'phone_verifications_test'/'phone_verifications'/g" \
   app/Services/PhoneVerificationService.php

# 3. View
cp app/Views/Pages/Member/register_test.php \
   app/Views/Pages/Member/register.php

# API 엔드포인트 경로 변경
sed -i 's|/test-signup/|/member/|g' \
   app/Views/Pages/Member/register.php
```

#### Step 4.4: Git 커밋 & 푸시

```bash
cd /var/www/webapp/kaibiz

# 변경 사항 확인
git status
git diff app/Controllers/MemberController.php

# 스테이징
git add app/Controllers/MemberController.php \
        app/Services/PhoneVerificationService.php \
        app/Views/Pages/Member/register.php

# 커밋
git commit -m "feat: 휴대폰 문자 인증 기능 활성화

- 회원가입 시 휴대폰 인증 필수화
- MySMS API 연동 완료
- 인증번호 발송/확인 구현
- 5분 타이머 기능 추가
- 실시간 유효성 검증 추가

테스트 완료:
- 인증번호 발송: ✅
- 인증번호 확인: ✅
- 회원가입 플로우: ✅
- 에러 처리: ✅

관련 문서:
- docs/KAIBA_SMS_AUTH_ROADMAP.md
- scripts/setup-test-signup.sh
"

# 푸시
git push origin genspark_ai_developer
```

#### Step 4.5: 운영 환경 검증

```bash
# 1. 페이지 접근 확인
curl -I https://kaiba.kiam.kr/member/register

# 2. API 엔드포인트 확인
curl -X POST https://kaiba.kiam.kr/member/send-verification-code \
  -H "Content-Type: application/json" \
  -d '{"phone":"010-0000-0000"}' \
  -w "\nHTTP Status: %{http_code}\n"

# 3. 실제 회원가입 테스트
# → 브라우저에서 직접 수행

# 4. DB 확인
mysql -h localhost -u kaibiz -p'onlyOpen12dbdb' kaibizdb \
  -e "SELECT COUNT(*) as total_users FROM users;"

# 5. 에러 로그 확인
tail -50 /var/log/httpd/kaibiz_error.log
```

---

## 5. 산출물 체크리스트

### 📋 문서

- [x] **로드맵 문서** (이 문서)
  - `/var/www/webapp/kaibiz/docs/KAIBA_SMS_AUTH_ROADMAP.md`

- [x] **테스트 환경 설계서**
  - `/var/www/webapp/kaibiz/docs/test-signup-architecture.md`

- [x] **빠른 시작 가이드**
  - `/var/www/webapp/kaibiz/docs/test-signup-quickstart.md`

- [x] **통합 가이드** (MySMS Auth)
  - `/var/www/webapp/mysms-auth/KAIBA_SMS_INTEGRATION_GUIDE.md`

- [x] **문제 해결 가이드**
  - `/var/www/webapp/mysms-auth/KAIBA_FIX_REPORT.md`

### 🛠️ 스크립트

- [x] **테스트 환경 자동 구축 스크립트**
  - `/var/www/webapp/kaibiz/scripts/setup-test-signup.sh`

- [x] **인증번호 확인 지원 스크립트**
  - `/var/www/webapp/kaibiz/scripts/check_verification_code.sh`

### 💻 코드

#### 백엔드

- [x] **MemberController.php**
  - 인증번호 발송 API: `sendVerificationCode()`
  - 인증번호 확인 API: `verifyPhone()`
  - 회원가입 처리: `register()` (휴대폰 인증 검증 포함)

- [x] **PhoneVerificationService.php**
  - MySMS API 래퍼: `sendVerificationCode()`, `verifyCode()`
  - 전화번호 정규화: `normalizePhone()`
  - 유효성 검증: `validatePhoneFormat()`

#### 프론트엔드

- [ ] **register_test.php** (진행 중)
  - 휴대폰 입력 UI
  - 인증번호 발송/확인 버튼
  - 5분 타이머
  - JavaScript 이벤트 핸들러

#### 데이터베이스

- [x] **phone_verifications 테이블**
  - Kaiba DB에 생성 완료

- [x] **users 테이블 수정**
  - `phone_verified_at` 컬럼 추가 완료

### 📊 아키텍처 다이어그램

- [x] **전체 시스템 아키텍처** (이 문서 2장)
- [x] **데이터 흐름도** (이 문서 3장)

### ✅ 테스트 결과

- [x] **MySMS API 테스트**
  - 인증번호 발송: ✅ (010-9999-0000, 010-8888-9999 등)
  - 인증번호 확인: ✅

- [ ] **Kaiba 통합 테스트** (진행 중)
  - 테스트 환경 구축 대기
  - 프론트엔드 구현 대기

---

## 📞 문의 및 지원

### 개발 관련

- **작성자**: 아리 (AI Developer)
- **작성일**: 2026-01-06
- **버전**: 1.0

### 시스템 관련

- **Kaiba 사이트**: https://kaiba.kiam.kr
- **MySMS Auth**: https://phone.kiam.kr
- **관리 페이지**: https://phone.kiam.kr/admin
- **개발사**: 온리원연구소
- **이메일**: support@kiam.kr

---

## 🎯 다음 단계 요약

### 즉시 실행 가능

```bash
# 1. 테스트 환경 구축
cd /var/www/webapp/kaibiz
bash scripts/setup-test-signup.sh

# 2. 브라우저에서 확인
# https://kaiba.kiam.kr/test-signup
```

### 우선순위

1. **[최우선]** 테스트 환경 구축 (`setup-test-signup.sh` 실행)
2. **[중요]** 프론트엔드 UI 완성 (`register_test.php`)
3. **[중요]** 통합 테스트 수행
4. **[필수]** 운영 배포

### 예상 소요 시간

| Phase | 작업 | 소요 시간 |
|-------|------|-----------|
| 1 | 테스트 환경 구축 | 1시간 |
| 2 | 프론트엔드 개발 | 2-3시간 |
| 3 | 통합 테스트 | 1-2시간 |
| 4 | 운영 배포 | 30분 |
| **총계** | | **4.5-6.5시간** |

---

## 🎉 완료 시 달성 사항

✅ Kaiba 사이트에 휴대폰 문자 인증 기능 완전 통합  
✅ 보안 강화된 회원가입 시스템  
✅ 안전한 테스트 환경 구축  
✅ 재사용 가능한 인증 인프라  
✅ 완벽한 문서화 및 유지보수 가능성

---

© 2026 OnlyOne Research Institute. All rights reserved.
