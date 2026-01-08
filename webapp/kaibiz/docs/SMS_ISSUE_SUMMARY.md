# 🚨 SMS 발송 문제 및 해결 방안

## 📊 현재 상황

### 문제:
- ✅ 코드는 정상 작동 (로그 확인)
- ✅ 소켓 연결 성공 (211.172.232.124:7295)
- ✅ 데이터 전송 성공 (56 bytes)
- ❌ **응답 대기 중 타임아웃**
- ❌ **실제 SMS 발송 안 됨**

### 로그 분석:
```
[07-Jan-2026 18:52:28] Socket connected to 211.172.232.124:7295
[07-Jan-2026 18:52:28] Sending message: from=01025282697, to=01023565329, length=56
[07-Jan-2026 18:52:28] Sent 56 bytes
→ 이후 응답 없음 (타임아웃)
```

---

## 🔍 원인 분석

### 가능한 원인:

1. **아이코드 서버 설정 문제** ⭐ 가능성 높음
   - 서버 IP/포트가 잘못됨
   - 또는 별도 인증 필요 (ID/PW, Token)
   - 기존 kiam.kr은 작동하는데 kaiba는 안 됨

2. **방화벽/네트워크 차단**
   - 아웃바운드 연결 차단
   - 특정 IP에서만 허용

3. **프로토콜 문제**
   - 데이터 형식이 잘못됨
   - 헤더나 추가 정보 필요

---

## 💡 해결 방안

### ⭐ 방안 A: 기존 kiam.kr SMS 함수 활용 (권장)

기존에 작동하는 krcc/kiam.kr의 SMS 발송 로직을 그대로 사용

```php
// PhoneVerificationServiceTest.php

// kiam.kr의 SMS 함수 include
define('_GNUBOARD_', true);
require_once('/var/www/html/app/config.php');
require_once('/var/www/html/app/lib/common.lib.php');

// 기존 함수 호출
$result = send_phone_verification_sms('01023565329', '123456');
```

**장점:**
- ✅ 이미 검증된 방법
- ✅ 010-2528-2697로 정상 발송
- ✅ krcc와 동일한 시스템

**단점:**
- ⚠️ kiam.kr 코드 의존성
- ⚠️ 함수명 확인 필요

---

### 방안 B: MySMS API에 실제 SMS 발송 로직 추가

phone.kiam.kr API를 수정하여 아이코드 SMS 연동

```php
// phone.kiam.kr /api/v1/send 엔드포인트
// kiam.kr의 SMS 함수 호출하도록 수정
```

**장점:**
- ✅ 근본적 해결
- ✅ API 설계 유지
- ✅ 모든 클라이언트 자동 혜택

**단점:**
- ⚠️ phone.kiam.kr 코드 위치 찾아야 함
- ⚠️ 시간 소요

---

### 방안 C: 아이코드 API 인증 정보 확인

DB에서 실제 아이코드 설정 가져오기

```sql
SELECT cf_icode_id, cf_icode_pw, cf_icode_token_key
FROM g5_config;
```

그 정보로 정식 API 호출

**장점:**
- ✅ 정식 방법
- ✅ 안정적

**단점:**
- ⚠️ DB 접근 권한 필요
- ⚠️ 아이코드 API 문서 필요

---

## 🚀 추천 단계

### 1단계: 기존 SMS 함수 찾기 (10분)
```bash
# kiam.kr에서 실제 SMS 발송하는 함수 찾기
grep -r "01025282697\|send.*sms.*phone" /var/www/html/app/ | grep function
```

### 2단계: kaiba에서 해당 함수 호출 (5분)
```php
// kiam.kr 환경 로드
define('_GNUBOARD_', true);
require_once('/var/www/html/app/config.php');

// SMS 발송
// (함수명 확인 후 호출)
```

### 3단계: 테스트 (2분)

### 4단계: 성공 시 정리 (10분)

---

## 📝 다음 조치

**즉시 필요:**
1. kiam.kr의 실제 SMS 발송 함수 찾기
2. 해당 함수를 kaiba에서 호출

**향후 개선:**
1. phone.kiam.kr API에 SMS Gateway 연동
2. 사이트별 전용 발신번호 설정

---

**작성자**: Ari (AI Developer)  
**작성일**: 2026-01-07 18:55 KST  
**우선순위**: 🔴 긴급
