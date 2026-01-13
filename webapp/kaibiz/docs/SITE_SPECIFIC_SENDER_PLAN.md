# 📱 사이트별 전용 발신번호 설정 플랜

## 🎯 목표

**명확한 발신번호 분리로 운영 안정성 확보**

```
krcc.kiam.kr  → 010-2528-2697 (온리원연구소) 전용
kaiba.kiam.kr → 010-5564-6400 (보조폰) 전용
```

---

## 📊 구현 방법 분석

### 방법 1: MySMS API에서 발신번호 지정 지원 (권장) ⭐

**장점:**
- ✅ 가장 명확하고 깔끔한 방법
- ✅ 각 사이트가 원하는 발신번호를 명시적으로 지정
- ✅ 충돌 없이 독립적으로 운영

**구현 위치:**
```php
// app/Services/PhoneVerificationServiceTest.php
public function sendVerificationCode($phone, $purpose = 'register')
{
    // MySMS API 호출 시 sender_phone 파라미터 추가
    $response = $this->callMySMSAPI('/send', [
        'phone' => $phone,
        'sender_phone' => '01055646400',  // ⭐ kaiba 전용 발신번호
        'purpose' => $purpose
    ]);
}
```

**확인 필요:**
1. MySMS API `/send` 엔드포인트가 `sender_phone` 파라미터를 지원하는가?
2. API 문서 또는 실제 테스트로 확인

---

### 방법 2: MySMS Auth에서 API 키별 기본 발신번호 설정

**장점:**
- ✅ 각 사이트별로 별도의 API 키 사용
- ✅ 서버 측에서 자동으로 발신번호 매핑
- ✅ 클라이언트 코드 수정 불필요

**구조:**
```
API 키 1 (krcc용)  → 기본 발신번호: 010-2528-2697
API 키 2 (kaiba용) → 기본 발신번호: 010-5564-6400
```

**구현 위치:**
```sql
-- mysms_auth_dev.api_keys 테이블에 컬럼 추가
ALTER TABLE api_keys ADD COLUMN default_phone_number_id BIGINT(20);
ALTER TABLE api_keys ADD FOREIGN KEY (default_phone_number_id) 
  REFERENCES phone_numbers(id);
```

**설정:**
```sql
-- krcc용 API 키에 010-2528-2697 연결
UPDATE api_keys 
SET default_phone_number_id = 6  -- 010-2528-2697
WHERE key = 'mysms_xxxxxxxxxx_krcc';

-- kaiba용 API 키에 010-5564-6400 연결
UPDATE api_keys 
SET default_phone_number_id = 1  -- 010-5564-6400
WHERE key = 'mysms_ij706405cw6zfm2ozwv09ot4';
```

---

### 방법 3: 환경변수로 발신번호 지정 (가장 간단) ⭐⭐

**장점:**
- ✅ 가장 빠르고 간단한 구현
- ✅ 설정 변경이 쉬움 (.env 파일만 수정)
- ✅ 추가 API 수정 불필요

**구현:**

#### Step 1: .env에 발신번호 추가
```bash
# /var/www/webapp/kaibiz/.env (kaiba 사이트)
MYSMS_API_KEY=mysms_ij706405cw6zfm2ozwv09ot4
MYSMS_API_BASE_URL=https://phone.kiam.kr/api/v1
MYSMS_SENDER_PHONE=01055646400  # ⭐ kaiba 전용

# /var/www/webapp/krcc/.env (krcc 사이트)
MYSMS_API_KEY=mysms_xxxxxxxxxx_krcc
MYSMS_API_BASE_URL=https://phone.kiam.kr/api/v1
MYSMS_SENDER_PHONE=01025282697  # ⭐ krcc 전용
```

#### Step 2: PhoneVerificationService 수정
```php
// app/Services/PhoneVerificationServiceTest.php

class PhoneVerificationServiceTest
{
    private $apiKey;
    private $apiBaseUrl;
    private $senderPhone;  // ⭐ 추가
    
    public function __construct()
    {
        $this->apiKey = getenv('MYSMS_API_KEY') ?: '';
        $this->apiBaseUrl = getenv('MYSMS_API_BASE_URL') ?: 'https://phone.kiam.kr/api/v1';
        $this->senderPhone = getenv('MYSMS_SENDER_PHONE') ?: '';  // ⭐ 추가
    }
    
    public function sendVerificationCode($phone, $purpose = 'register')
    {
        // ... 기존 검증 로직 ...
        
        // API 호출
        $data = ['phone' => $phone];
        
        // 발신번호가 설정되어 있으면 추가
        if (!empty($this->senderPhone)) {
            $data['sender_phone'] = $this->senderPhone;  // ⭐ 추가
        }
        
        $response = $this->callMySMSAPI('/send', $data);
        
        // ... 나머지 로직 ...
    }
}
```

---

## 🚀 추천 구현 방법

### ⭐ **방법 3 (환경변수) 우선 구현** → 방법 1로 발전

**이유:**
1. 가장 빠르게 테스트 가능
2. MySMS API가 `sender_phone`을 지원하는지 확인 가능
3. 지원하지 않으면 방법 2로 전환

---

## 📝 구현 단계

### Phase 1: MySMS API 테스트 (5분)

```bash
# sender_phone 파라미터 지원 여부 확인
curl -X POST https://phone.kiam.kr/api/v1/send \
  -H "X-API-Key: mysms_ij706405cw6zfm2ozwv09ot4" \
  -H "Content-Type: application/json" \
  -d '{
    "phone": "010-6722-6400",
    "sender_phone": "01055646400"
  }'
```

**결과 확인:**
- ✅ 성공 → 방법 3으로 진행
- ❌ 실패 (파라미터 무시 또는 에러) → 방법 2 검토

---

### Phase 2: Kaiba 환경변수 설정 (2분)

```bash
# /var/www/webapp/kaibiz/.env
echo "MYSMS_SENDER_PHONE=01055646400" >> .env
```

---

### Phase 3: PhoneVerificationServiceTest 수정 (10분)

```php
// 1. __construct()에 senderPhone 추가
// 2. sendVerificationCode()에서 sender_phone 파라미터 전달
// 3. 로그에 사용된 발신번호 기록
```

---

### Phase 4: 테스트 (5분)

```bash
# kaiba.kiam.kr에서 회원가입 테스트
# 1. 인증번호 받기 클릭
# 2. DB에서 실제 발신번호 확인:

mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev -e "
SELECT 
    sl.request_id,
    sl.recipient_phone,
    sl.verification_code,
    pn.phone AS sender_phone,
    pn.alias,
    sl.sent_at
FROM sms_logs sl
JOIN phone_numbers pn ON sl.phone_number_id = pn.id
ORDER BY sl.sent_at DESC
LIMIT 1
"

# 기대 결과: sender_phone = 01055646400
```

---

### Phase 5: KRCC 사이트 적용 (선택)

**krcc.kiam.kr가 별도 코드베이스인 경우:**
```bash
# /var/www/webapp/krcc/.env
MYSMS_SENDER_PHONE=01025282697
```

**krcc.kiam.kr가 동일 코드베이스인 경우:**
- 도메인별 .env 파일 분리
- 또는 API 키별 설정 (방법 2)

---

## 🔍 검증 방법

### 1. 발신번호 확인 쿼리
```sql
-- 최근 발송 내역에서 발신번호 확인
SELECT 
    DATE_FORMAT(sl.sent_at, '%Y-%m-%d %H:%i:%s') AS sent_time,
    sl.recipient_phone AS 수신번호,
    pn.phone AS 발신번호,
    pn.alias AS 발신별칭,
    sl.verification_code AS 인증번호
FROM sms_logs sl
JOIN phone_numbers pn ON sl.phone_number_id = pn.id
WHERE sl.sent_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR)
ORDER BY sl.sent_at DESC;
```

### 2. 사이트별 발송 통계
```sql
-- 발신번호별 발송 건수
SELECT 
    pn.phone AS 발신번호,
    pn.alias AS 별칭,
    COUNT(*) AS 발송건수,
    COUNT(DISTINCT sl.recipient_phone) AS 수신자수
FROM sms_logs sl
JOIN phone_numbers pn ON sl.phone_number_id = pn.id
WHERE sl.sent_at >= DATE_SUB(NOW(), INTERVAL 1 DAY)
GROUP BY pn.phone, pn.alias;
```

---

## ⚠️ 주의사항

### 1. MySMS API 파라미터 확인 필수
- `sender_phone` 파라미터가 실제로 동작하는지 확인
- API 응답에서 사용된 발신번호 확인

### 2. 기존 시스템과의 관계
```
기존: kiam.kr SMS 시스템 (krcc 사용)
신규: phone.kiam.kr (MySMS Auth API)

→ krcc가 어느 시스템을 사용하는지 확인 필요
```

### 3. 발신번호 한도 관리
```
010-5564-6400: 일일 150건 / 월 2000건
010-2528-2697: 일일 150건 / 월 2000건

→ 사이트별로 독립적인 한도 적용
```

---

## 📊 예상 결과

### Before (현재)
```
kaiba 회원가입 → MySMS가 자동 선택 → 010-5564-6400 또는 다른 번호
krcc 회원가입 → kiam.kr 시스템 → 010-2528-2697
```

### After (목표)
```
kaiba 회원가입 → MySMS API → 010-5564-6400 (지정)
krcc 회원가입 → MySMS API → 010-2528-2697 (지정)
```

---

## 🎯 다음 단계

1. **즉시 실행**: Phase 1 (API 테스트)
2. **확인 후**: Phase 2-4 (구현 & 테스트)
3. **검증**: DB에서 발신번호 확인
4. **문서화**: 설정 가이드 작성

---

**작성자**: Ari (AI Developer)  
**작성일**: 2026-01-07 15:30 KST  
**버전**: 1.0
