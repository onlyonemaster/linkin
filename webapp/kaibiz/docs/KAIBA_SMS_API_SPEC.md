# 📘 Kaiba 휴대폰 문자 인증 API 스펙

**버전**: 1.0  
**작성일**: 2026-01-06  
**기준 URL**: `https://kaiba.kiam.kr`

---

## 📋 목차

1. [개요](#1-개요)
2. [인증](#2-인증)
3. [공통 응답 형식](#3-공통-응답-형식)
4. [API 엔드포인트](#4-api-엔드포인트)
5. [에러 코드](#5-에러-코드)
6. [사용 예시](#6-사용-예시)

---

## 1. 개요

### 목적
Kaiba 사이트 회원가입 시 휴대폰 문자 인증을 제공하는 API

### 특징
- RESTful API
- JSON 기반 통신
- UTF-8 인코딩
- HTTPS 필수

### Base URL
```
https://kaiba.kiam.kr
```

---

## 2. 인증

### 세션 기반 인증 (선택)

일부 엔드포인트는 세션 쿠키를 사용합니다.

```
Cookie: PHPSESSID=abc123xyz456...
```

### API 키 불필요

Kaiba API는 내부적으로 MySMS API를 호출하며, API 키는 백엔드에서 관리됩니다.  
**클라이언트는 API 키를 전달할 필요 없음**.

---

## 3. 공통 응답 형식

### 성공 응답
```json
{
  "success": true,
  "message": "작업이 성공했습니다.",
  "data": {
    // 추가 데이터
  }
}
```

### 실패 응답
```json
{
  "success": false,
  "message": "오류 메시지",
  "error": "ERROR_CODE" // 선택적
}
```

### HTTP 상태 코드

| 코드 | 의미 |
|------|------|
| 200 | 성공 |
| 400 | 잘못된 요청 (입력 오류) |
| 401 | 인증 필요 |
| 404 | 리소스 없음 |
| 409 | 충돌 (중복 등) |
| 429 | 요청 제한 초과 |
| 500 | 서버 오류 |

---

## 4. API 엔드포인트

### 4.1. 아이디 중복 확인

사용자가 입력한 아이디가 사용 가능한지 확인합니다.

#### 요청

```
GET /member/check-userid?user_id={user_id}
```

**Parameters**:

| 이름 | 타입 | 필수 | 설명 |
|------|------|------|------|
| user_id | string | ✅ | 확인할 아이디 (최소 4자) |

**예시**:
```
GET /member/check-userid?user_id=testuser
```

#### 응답

**성공 (사용 가능)**:
```json
{
  "success": true,
  "available": true,
  "message": "사용 가능한 아이디입니다."
}
```

**실패 (중복)**:
```json
{
  "success": false,
  "available": false,
  "message": "이미 사용중인 아이디입니다."
}
```

**실패 (유효성 검증)**:
```json
{
  "success": false,
  "message": "아이디는 최소 4자 이상이어야 합니다."
}
```

---

### 4.2. 인증번호 발송

사용자의 휴대폰으로 인증번호를 발송합니다.

#### 요청

```
POST /member/send-verification-code
Content-Type: application/json
```

**Body**:
```json
{
  "phone": "010-1234-5678"
}
```

**Parameters**:

| 이름 | 타입 | 필수 | 설명 |
|------|------|------|------|
| phone | string | ✅ | 휴대폰 번호 (010-xxxx-xxxx 형식) |

#### 응답

**성공**:
```json
{
  "success": true,
  "message": "인증번호가 발송되었습니다.",
  "request_id": "req_abc123xyz456",
  "expires_at": "2026-01-06T12:35:00.000Z",
  "expires_in": 180
}
```

**Response Fields**:

| 필드 | 타입 | 설명 |
|------|------|------|
| success | boolean | 성공 여부 |
| message | string | 메시지 |
| request_id | string | 인증 요청 ID (인증 확인 시 사용) |
| expires_at | string | 만료 시간 (ISO 8601) |
| expires_in | integer | 남은 시간 (초) |

**실패 (유효성 검증)**:
```json
{
  "success": false,
  "message": "올바른 휴대폰 번호를 입력해주세요."
}
```

**실패 (재발송 제한)**:
```json
{
  "success": false,
  "message": "인증번호는 1분에 한 번만 요청할 수 있습니다."
}
```

**실패 (서버 오류)**:
```json
{
  "success": false,
  "message": "인증번호 발송에 실패했습니다.",
  "error": "INTERNAL_ERROR"
}
```

---

### 4.3. 인증번호 확인

사용자가 입력한 인증번호를 확인합니다.

#### 요청

```
POST /member/verify-phone
Content-Type: application/json
```

**Body**:
```json
{
  "phone": "010-1234-5678",
  "code": "123456"
}
```

**Parameters**:

| 이름 | 타입 | 필수 | 설명 |
|------|------|------|------|
| phone | string | ✅ | 휴대폰 번호 (발송 시 사용한 번호) |
| code | string | ✅ | 인증번호 (6자리 숫자) |

#### 응답

**성공**:
```json
{
  "success": true,
  "verified": true,
  "message": "휴대폰 인증이 완료되었습니다."
}
```

**Response Fields**:

| 필드 | 타입 | 설명 |
|------|------|------|
| success | boolean | 성공 여부 |
| verified | boolean | 인증 완료 여부 |
| message | string | 메시지 |

**실패 (인증번호 불일치)**:
```json
{
  "success": false,
  "verified": false,
  "message": "인증번호가 일치하지 않습니다."
}
```

**실패 (인증 요청 없음)**:
```json
{
  "success": false,
  "message": "인증 요청 내역이 없습니다. 먼저 인증번호를 요청해주세요."
}
```

**실패 (시간 만료)**:
```json
{
  "success": false,
  "message": "인증 시간이 만료되었습니다. 다시 요청해주세요."
}
```

**실패 (이미 인증 완료)**:
```json
{
  "success": false,
  "message": "이미 인증이 완료되었습니다."
}
```

---

### 4.4. 회원가입

휴대폰 인증이 완료된 사용자의 회원가입을 처리합니다.

#### 요청

```
POST /member/register
Content-Type: application/json
```

**Body**:
```json
{
  "user_id": "testuser",
  "username": "홍길동",
  "phone": "010-1234-5678",
  "password": "password123!"
}
```

**Parameters**:

| 이름 | 타입 | 필수 | 설명 |
|------|------|------|------|
| user_id | string | ✅ | 아이디 (최소 4자) |
| username | string | ✅ | 이름 (최소 2자) |
| phone | string | ✅ | 휴대폰 번호 (인증 완료된 번호) |
| password | string | ✅ | 비밀번호 (최소 8자) |

#### 응답

**성공**:
```json
{
  "success": true,
  "message": "회원가입이 완료되었습니다.",
  "redirect": "/member/mypage"
}
```

**Response Fields**:

| 필드 | 타입 | 설명 |
|------|------|------|
| success | boolean | 성공 여부 |
| message | string | 메시지 |
| redirect | string | 리다이렉트 URL |

**실패 (휴대폰 미인증)**:
```json
{
  "success": false,
  "message": "휴대폰 인증을 완료해주세요."
}
```

**실패 (아이디 중복)**:
```json
{
  "success": false,
  "message": "이미 사용중인 아이디입니다."
}
```

**실패 (휴대폰 번호 중복)**:
```json
{
  "success": false,
  "message": "이미 등록된 휴대폰 번호입니다."
}
```

**실패 (유효성 검증)**:
```json
{
  "success": false,
  "message": "비밀번호는 최소 8자 이상이어야 합니다."
}
```

**실패 (서버 오류)**:
```json
{
  "success": false,
  "message": "회원가입 중 오류가 발생했습니다.",
  "error": "INTERNAL_ERROR"
}
```

---

## 5. 에러 코드

### 5.1. 클라이언트 에러 (4xx)

| 코드 | 메시지 | 설명 |
|------|--------|------|
| INVALID_PHONE | 올바른 휴대폰 번호를 입력해주세요 | 전화번호 형식 오류 |
| RATE_LIMIT | 인증번호는 1분에 한 번만 요청할 수 있습니다 | 재발송 제한 |
| INVALID_CODE | 인증번호가 일치하지 않습니다 | 인증번호 불일치 |
| EXPIRED | 인증 시간이 만료되었습니다 | 인증 시간 초과 (3분) |
| NO_VERIFICATION | 인증 요청 내역이 없습니다 | 발송 이력 없음 |
| ALREADY_VERIFIED | 이미 인증이 완료되었습니다 | 중복 인증 시도 |
| DUPLICATE_USER_ID | 이미 사용중인 아이디입니다 | 아이디 중복 |
| DUPLICATE_PHONE | 이미 등록된 휴대폰 번호입니다 | 휴대폰 번호 중복 |
| NOT_VERIFIED | 휴대폰 인증을 완료해주세요 | 미인증 상태 |

### 5.2. 서버 에러 (5xx)

| 코드 | 메시지 | 설명 |
|------|--------|------|
| INTERNAL_ERROR | 서버 오류가 발생했습니다 | 일반 서버 오류 |
| DATABASE_ERROR | 데이터베이스 연결에 실패했습니다 | DB 접속 오류 |
| SMS_API_ERROR | 문자 발송 서비스에 오류가 발생했습니다 | MySMS API 오류 |

---

## 6. 사용 예시

### 6.1. 전체 회원가입 플로우

#### Step 1: 아이디 중복 확인

**요청**:
```bash
curl -X GET 'https://kaiba.kiam.kr/member/check-userid?user_id=testuser'
```

**응답**:
```json
{
  "success": true,
  "available": true,
  "message": "사용 가능한 아이디입니다."
}
```

---

#### Step 2: 인증번호 발송

**요청**:
```bash
curl -X POST https://kaiba.kiam.kr/member/send-verification-code \
  -H 'Content-Type: application/json' \
  -d '{"phone":"010-1234-5678"}'
```

**응답**:
```json
{
  "success": true,
  "message": "인증번호가 발송되었습니다.",
  "request_id": "req_abc123xyz456",
  "expires_at": "2026-01-06T12:35:00.000Z",
  "expires_in": 180
}
```

**실제 문자 메시지**:
```
[Kaiba] 인증번호는 [123456]입니다. 3분 이내에 입력해주세요.
```

---

#### Step 3: 인증번호 확인

**요청**:
```bash
curl -X POST https://kaiba.kiam.kr/member/verify-phone \
  -H 'Content-Type: application/json' \
  -d '{
    "phone":"010-1234-5678",
    "code":"123456"
  }'
```

**응답**:
```json
{
  "success": true,
  "verified": true,
  "message": "휴대폰 인증이 완료되었습니다."
}
```

---

#### Step 4: 회원가입

**요청**:
```bash
curl -X POST https://kaiba.kiam.kr/member/register \
  -H 'Content-Type: application/json' \
  -d '{
    "user_id":"testuser",
    "username":"홍길동",
    "phone":"010-1234-5678",
    "password":"password123!"
  }'
```

**응답**:
```json
{
  "success": true,
  "message": "회원가입이 완료되었습니다.",
  "redirect": "/member/mypage"
}
```

---

### 6.2. JavaScript 구현 예시

```javascript
// API 기본 설정
const API_BASE = 'https://kaiba.kiam.kr';

// 1. 아이디 중복 확인
async function checkUserId(userId) {
  const response = await fetch(`${API_BASE}/member/check-userid?user_id=${userId}`);
  const data = await response.json();
  return data.available;
}

// 2. 인증번호 발송
async function sendVerificationCode(phone) {
  const response = await fetch(`${API_BASE}/member/send-verification-code`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ phone })
  });
  
  const data = await response.json();
  
  if (data.success) {
    return {
      success: true,
      requestId: data.request_id,
      expiresIn: data.expires_in
    };
  } else {
    throw new Error(data.message);
  }
}

// 3. 인증번호 확인
async function verifyCode(phone, code) {
  const response = await fetch(`${API_BASE}/member/verify-phone`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ phone, code })
  });
  
  const data = await response.json();
  
  if (data.success && data.verified) {
    return true;
  } else {
    throw new Error(data.message);
  }
}

// 4. 회원가입
async function register(formData) {
  const response = await fetch(`${API_BASE}/member/register`, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(formData)
  });
  
  const data = await response.json();
  
  if (data.success) {
    window.location.href = data.redirect;
  } else {
    throw new Error(data.message);
  }
}

// 사용 예시
(async () => {
  try {
    // 1. 아이디 확인
    const isAvailable = await checkUserId('testuser');
    console.log('아이디 사용 가능:', isAvailable);
    
    // 2. 인증번호 발송
    const { requestId, expiresIn } = await sendVerificationCode('010-1234-5678');
    console.log('인증번호 발송 완료:', requestId);
    
    // 3. 사용자가 문자로 받은 코드 입력 (예: 123456)
    await verifyCode('010-1234-5678', '123456');
    console.log('인증 완료!');
    
    // 4. 회원가입
    await register({
      user_id: 'testuser',
      username: '홍길동',
      phone: '010-1234-5678',
      password: 'password123!'
    });
    
  } catch (error) {
    console.error('오류:', error.message);
  }
})();
```

---

### 6.3. React 구현 예시

```jsx
import { useState } from 'react';

function SignupForm() {
  const [phone, setPhone] = useState('');
  const [code, setCode] = useState('');
  const [isCodeSent, setIsCodeSent] = useState(false);
  const [isVerified, setIsVerified] = useState(false);
  const [timer, setTimer] = useState(180);

  // 인증번호 발송
  const handleSendCode = async () => {
    try {
      const response = await fetch('/member/send-verification-code', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ phone })
      });

      const data = await response.json();

      if (data.success) {
        setIsCodeSent(true);
        alert('인증번호가 발송되었습니다.');
        
        // 타이머 시작
        const interval = setInterval(() => {
          setTimer(prev => {
            if (prev <= 1) {
              clearInterval(interval);
              return 0;
            }
            return prev - 1;
          });
        }, 1000);
      } else {
        alert(data.message);
      }
    } catch (error) {
      console.error('Error:', error);
      alert('인증번호 발송 중 오류가 발생했습니다.');
    }
  };

  // 인증번호 확인
  const handleVerifyCode = async () => {
    try {
      const response = await fetch('/member/verify-phone', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ phone, code })
      });

      const data = await response.json();

      if (data.success && data.verified) {
        setIsVerified(true);
        alert('✅ 휴대폰 인증이 완료되었습니다!');
      } else {
        alert(data.message);
      }
    } catch (error) {
      console.error('Error:', error);
      alert('인증 확인 중 오류가 발생했습니다.');
    }
  };

  return (
    <div>
      <h2>회원가입</h2>
      
      {/* 휴대폰 번호 입력 */}
      <div>
        <label>휴대폰 번호</label>
        <input
          type="tel"
          value={phone}
          onChange={(e) => setPhone(e.target.value)}
          placeholder="010-1234-5678"
          disabled={isVerified}
        />
        <button onClick={handleSendCode} disabled={isCodeSent || isVerified}>
          인증번호 받기
        </button>
      </div>

      {/* 인증번호 입력 */}
      {isCodeSent && !isVerified && (
        <div>
          <label>인증번호</label>
          <input
            type="text"
            value={code}
            onChange={(e) => setCode(e.target.value)}
            placeholder="6자리 숫자"
            maxLength={6}
          />
          <button onClick={handleVerifyCode}>
            인증 확인
          </button>
          <span>{Math.floor(timer / 60)}:{String(timer % 60).padStart(2, '0')}</span>
        </div>
      )}

      {/* 인증 완료 표시 */}
      {isVerified && (
        <div style={{ color: 'green' }}>
          ✅ 휴대폰 인증 완료
        </div>
      )}

      {/* 나머지 회원가입 폼 */}
      {/* ... */}
    </div>
  );
}

export default SignupForm;
```

---

## 📝 추가 참고 사항

### Rate Limiting

- **인증번호 발송**: 동일 번호로 1분에 1회
- **인증번호 확인**: 제한 없음 (단, 5회 이상 실패 시 재발송 필요)

### 보안

- 모든 API는 HTTPS를 통해 호출되어야 합니다
- 비밀번호는 bcrypt로 해싱되어 저장됩니다
- 인증번호는 DB에 저장되지 않습니다 (MySMS API에서만 관리)
- 세션은 서버 측에서 관리됩니다

### 유효 기간

- **인증번호**: 발송 후 3분
- **인증 완료 상태**: 회원가입 완료 시까지 유효

---

© 2026 OnlyOne Research Institute. All rights reserved.
