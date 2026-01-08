# 🔧 토큰 키 설정 가이드

## 📋 개요

Kaiba 시스템에서 실제 SMS 발송을 위해서는 **아이코드 토큰 키**가 필요합니다.

## 🎯 문제 상황

- ❌ 기존 `IcodeSmsService`: 토큰 없이 소켓 연결만 시도 → 타임아웃
- ✅ 신규 `IcodeSmsServiceV2`: 토큰 기반 JSON API 사용 → 실제 SMS 발송

## 🔑 토큰 키 획득 방법

### Option 1: kiam.kr DB에서 추출 (권장)

```bash
# gnuboard DB 접속
mysql -h localhost -u [DB_USER] -p gnuboard

# 토큰 키 조회
SELECT cf_icode_token_key FROM g5_config LIMIT 1;
```

### Option 2: 아이코드 관리자 페이지에서 확인

1. 아이코드 SMS 관리자 페이지 로그인
2. API 설정 > 토큰 키 확인

## ⚙️ 설정 방법

### 1. .env 파일 수정

```bash
cd /var/www//webapp/kaibiz
vi .env
```

### 2. 토큰 키 입력

```env
# 아이코드 SMS 설정
ICODE_TOKEN_KEY=실제_토큰_키_여기에_입력
ICODE_SENDER_PHONE=01025282697
```

### 3. 테스트

```bash
cd /var/www//webapp/kaibiz
curl -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \
  -H "Content-Type: application/json" \
  -d '{"phone": "010-1234-5678"}'
```

## 🔍 확인 사항

### 로그 확인

```bash
tail -f /var/log/php-fpm/kaibiz_error.log | grep -i "icode\|sms"
```

### 성공 로그 예시

```
[IcodeSmsServiceV2] Initialized with token key and sender: 01025282697
[IcodeSmsServiceV2] Socket connected to 211.172.232.124:9201
[IcodeSmsServiceV2] Sent 156 bytes
[IcodeSmsServiceV2] Response received: ...
[IcodeSmsServiceV2] SMS sent successfully: from=01025282697, to=01012345678
```

### 실패 로그 예시

```
[IcodeSmsServiceV2] Warning: ICODE_TOKEN_KEY not set in .env
[IcodeSmsServiceV2] Error: ICODE_TOKEN_KEY not configured
```

## 📊 시스템 구조

```
Kaiba (.env)
  └─ ICODE_TOKEN_KEY=토큰키
  └─ ICODE_SENDER_PHONE=01025282697
     ↓
PhoneVerificationServiceTest.php
  └─ new IcodeSmsServiceV2()
     ↓
IcodeSmsServiceV2.php
  └─ 토큰 기반 JSON API
  └─ 211.172.232.124:9201
     ↓
아이코드 SMS 게이트웨이
  └─ 실제 SMS 발송 ✅
  └─ 010-2528-2697로 발신
```

## 🚨 주의사항

1. **토큰 키는 민감 정보**
   - Git에 커밋하지 말 것
   - .env 파일은 .gitignore에 포함

2. **발신번호 010-2528-2697**
   - 이미 통신사 승인 완료
   - kiam.kr과 동일한 번호 사용

3. **포트 차이**
   - 구식 API: 7295
   - 토큰 기반 API: 9201 ⭐

## ✅ 다음 단계

1. [ ] 토큰 키 확보
2. [ ] .env 파일에 토큰 키 입력
3. [ ] 테스트 SMS 발송
4. [ ] 성공 시 다음 작업 진행

---

**작성:** Ari (AI Developer)  
**날짜:** 2026-01-07 19:00 KST  
**우선순위:** 🔴 긴급
