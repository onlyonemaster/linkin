# 📱 문자 인증 임시 해결방법

## 현재 상황
- MySMS API가 서버 오류 (HTTP 500)를 반환 중
- 실제 SMS는 발송되지만, API 응답에서 인증번호를 받을 수 없음
- 사용자가 받은 인증번호를 입력해도 "일치하지 않음" 오류 발생

## 원인
- MySMS API가 `code`를 응답에 포함하지 않음 (보안상)
- DB에 `verification_code`가 null로 저장됨
- 로컬 검증 시 비교할 코드가 없음

## 임시 해결방법 (관리자용)

### 1. 사용자가 문자 받은 후 직접 DB에 코드 입력

```sql
-- 1. 사용자 휴대폰 번호 확인
SELECT id, phone, verification_code, created_at 
FROM phone_verifications 
WHERE phone = '010-XXXX-XXXX'
ORDER BY created_at DESC 
LIMIT 1;

-- 2. 사용자가 받은 인증번호를 DB에 업데이트
UPDATE phone_verifications 
SET verification_code = '실제받은인증번호'
WHERE phone = '010-XXXX-XXXX'
  AND verification_code IS NULL
ORDER BY created_at DESC 
LIMIT 1;

-- 3. 확인
SELECT phone, verification_code, 
       DATE_FORMAT(expires_at, '%H:%i:%s') as expires_time
FROM phone_verifications 
WHERE phone = '010-XXXX-XXXX'
ORDER BY created_at DESC 
LIMIT 1;
```

### 2. 자동 테스트 인증번호 생성 (개발/테스트용)

```sql
-- 테스트용 인증번호 자동 생성
DELETE FROM phone_verifications WHERE phone = '010-TEST-NUMBER';

INSERT INTO phone_verifications (
    phone, request_id, verification_code, purpose, 
    expires_at, ip_address, created_at
) VALUES (
    '010-TEST-NUMBER',
    CONCAT('test_', UNIX_TIMESTAMP()),
    LPAD(FLOOR(RAND() * 1000000), 6, '0'),  -- 랜덤 6자리
    'register',
    DATE_ADD(NOW(), INTERVAL 10 MINUTE),
    '127.0.0.1',
    NOW()
);

-- 생성된 인증번호 확인
SELECT phone, verification_code, 
       DATE_FORMAT(expires_at, '%H:%i:%s') as expires_time
FROM phone_verifications 
WHERE phone = '010-TEST-NUMBER';
```

## 근본 해결방법

### Option 1: MySMS API 서버 수정
MySMS API가 응답에 `code`를 포함하도록 수정:
```json
{
  "success": true,
  "data": {
    "request_id": "req_xxx",
    "code": "123456",  // ← 이 필드 추가 필요
    "expires_in": 300
  }
}
```

### Option 2: Webhook 방식 도입
MySMS가 SMS 발송 후 Kaiba 서버로 인증번호를 전달:
```
MySMS → POST https://kaiba.kiam.kr/api/sms-webhook
{
  "request_id": "req_xxx",
  "phone": "010-1234-5678",
  "code": "123456"
}
```

### Option 3: 순수 API 검증 (권장)
로컬 검증을 제거하고, MySMS `/verify` API만 사용:
- DB에 `verification_code` 저장하지 않음
- 사용자 입력 → 바로 MySMS `/verify` API 호출
- MySMS 서버가 검증 결과 반환

## 테스트 시나리오

### 시나리오 1: 수동 DB 업데이트
1. 사용자가 회원가입 페이지에서 "인증번호 받기" 클릭
2. SMS 수신 (예: 123456)
3. 관리자가 DB에 해당 번호 입력:
   ```sql
   UPDATE phone_verifications 
   SET verification_code = '123456'
   WHERE phone = '010-XXXX-XXXX' AND verification_code IS NULL;
   ```
4. 사용자가 인증번호 입력 → ✅ 인증 성공

### 시나리오 2: 테스트 데이터 사용
1. DB에 테스트 데이터 생성 (위 SQL 참고)
2. 생성된 인증번호 확인
3. 회원가입 폼에 해당 번호 입력
4. ✅ 인증 성공

---

**작성일**: 2026-01-06  
**상태**: MySMS API 서버 오류로 인한 임시 해결방법
