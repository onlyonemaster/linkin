# 🚨 긴급 수정 플랜: 010-2528-2697로 SMS 발송

## 🎯 목표
kaiba 회원가입 시 실제로 문자가 발송되도록 즉시 수정

## 📊 현재 문제
```
kaiba → phone.kiam.kr API → DB만 저장 → ❌ 실제 SMS 발송 안 됨
```

## 💡 해결 방안 3가지

### 방안 1: phone.kiam.kr API 수정 (권장) ⭐
**phone.kiam.kr의 /send 엔드포인트에 실제 SMS 발송 로직 추가**

```php
// phone.kiam.kr API 수정 위치
POST /api/v1/send 처리 부분에 추가:

1. 인증번호 생성
2. DB 저장
3. ⭐ 아이코드 SMS 발송 추가:
   - 기존 kiam.kr의 아이코드 설정 사용
   - 발신번호: 010-2528-2697
   - 수신번호: 사용자 입력 번호
   - 내용: [Web발신] 인증번호: xxxxxx
4. 발송 결과 반환
```

**장점:**
- ✅ 근본적 해결
- ✅ 모든 클라이언트(kaiba, 향후 다른 사이트)가 자동으로 혜택
- ✅ API 설계 유지

**단점:**
- ⚠️ phone.kiam.kr 코드 위치 찾아야 함
- ⚠️ 서버 재시작 필요할 수 있음

---

### 방안 2: kaiba가 아이코드 직접 호출 (빠른 임시) ⚡
**kaiba의 PhoneVerificationServiceTest에서 아이코드 SMS 직접 호출**

```php
// app/Services/PhoneVerificationServiceTest.php 수정

public function sendVerificationCode($phone, $purpose = 'register') {
    // 1. 인증번호 생성
    $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
    
    // 2. 아이코드 SMS 발송 (기존 kiam.kr 설정 사용)
    require_once('/var/www/html/app/plugin/sms5/sms5.lib.php');
    $result = send_icode_sms(
        '01025282697',  // 발신번호
        $phone,          // 수신번호
        "[Web발신] 인증번호: {$code}"
    );
    
    // 3. DB 저장
    $this->db->table('phone_verifications_test')->insert([...]);
    
    return ['success' => true, ...];
}
```

**장점:**
- ✅ 즉시 구현 가능
- ✅ phone.kiam.kr 수정 불필요

**단점:**
- ❌ 임시 방편 (코드 중복)
- ❌ kaiba만 해결 (다른 사이트는 여전히 문제)

---

### 방안 3: phone.kiam.kr를 기존 SMS 시스템으로 프록시 (중간)
**phone.kiam.kr가 기존 아이코드 SMS를 래핑**

```php
// phone.kiam.kr /send 엔드포인트

POST /api/v1/send {
    "phone": "010-xxxx-xxxx"
}

→ 내부적으로:
  1. 아이코드 SMS 발송 (기존 시스템)
  2. DB 저장
  3. 결과 반환
```

**장점:**
- ✅ API 설계 유지
- ✅ 모든 클라이언트 자동 혜택
- ✅ 기존 시스템 재사용

---

## 🚀 추천 구현 순서

### Phase 1: 즉시 (5분) - 방안 2
kaiba만 빠르게 작동하도록 임시 수정

### Phase 2: 당일 (30분) - 방안 1 또는 3
phone.kiam.kr API 수정으로 근본 해결

### Phase 3: 향후 - 사이트별 전용 발신번호
- kaiba: 010-5564-6400
- krcc: 010-2528-2697
- 기타: 각 사이트별 전용 번호

---

## 📝 필요한 정보

1. **아이코드 설정 확인**
   ```bash
   # kiam.kr의 아이코드 ID/PW
   grep "cf_icode_id\|cf_icode_pw" /var/www/html/app/data/config.php
   ```

2. **phone.kiam.kr 코드 위치**
   - 아직 확인 안 됨
   - 별도 서버일 가능성

3. **SMS 발송 테스트**
   - 아이코드 API 직접 호출 테스트

---

**작성자**: Ari (AI Developer)  
**작성일**: 2026-01-07 17:40 KST  
**우선순위**: 🔴 긴급 (High)
