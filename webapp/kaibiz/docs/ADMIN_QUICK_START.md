# 🚀 관리자용 SMS 테스트 빠른 가이드

## ⚡ 3분 안에 테스트 완료하기

---

## 📌 준비물

1. **아이코드 토큰 키** (필수)
2. **테스트용 휴대폰 번호** (SMS 수신 가능한 번호)
3. **서버 SSH 접속** (선택사항, 웹으로도 가능)

---

## 🎯 방법 1: 자동화 스크립트 (권장, 3분)

### Step 1: 서버 접속
```bash
ssh root@222.239.248.226 -p 10022
# 또는 현재 서버에서 바로
```

### Step 2: 스크립트 실행
```bash
cd /var/www//webapp/kaibiz
bash scripts/test_sms_complete.sh
```

### Step 3: 대화형 입력
```
1. 토큰 키 입력: [kiam.kr에서 복사한 토큰 키 붙여넣기]
2. 테스트 번호 입력: 010-1234-5678
3. 결과 확인: ✓ SMS 발송 성공!
```

**끝!** 🎉

---

## 🎯 방법 2: 수동 설정 (5분)

### Step 1: 토큰 키 확인
**방법 A: 관리자 페이지**
1. https://kiam.kr/app/adm/sms_admin/config.php 접속
2. "아이코드 토큰키(JSON버전)" 값 복사

**방법 B: MySQL 직접 조회**
```bash
mysql -h localhost -u root -p gnuboard
# 비밀번호 입력

SELECT cf_icode_token_key FROM g5_config LIMIT 1;
```

### Step 2: Kaiba에 토큰 설정
```bash
cd /var/www//webapp/kaibiz

# 방법 A: 자동 스크립트
bash scripts/sync_icode_token.sh "복사한_토큰_키"

# 방법 B: 수동 편집
vi .env
# ICODE_TOKEN_KEY=복사한_토큰_키
# :wq (저장)
```

### Step 3: SMS 발송 테스트
```bash
curl -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \
  -H "Content-Type: application/json" \
  -d '{"phone":"010-1234-5678"}'
```

**예상 성공 응답:**
```json
{
  "success": true,
  "message": "인증번호가 발송되었습니다",
  "request_id": "sms_...",
  "expires_at": 1704627600
}
```

### Step 4: 웹 UI 테스트
1. https://kaiba.kiam.kr/test-signup 접속
2. 휴대폰 번호 입력
3. "인증번호 받기" 클릭
4. SMS 수신 확인
5. 인증번호 입력 및 검증
6. 회원가입 완료!

---

## 🎯 방법 3: 웹 UI만 사용 (가장 간단, 1분)

### 조건
- 토큰 키가 이미 .env에 설정되어 있어야 함

### 절차
1. https://kaiba.kiam.kr/test-signup 접속
2. 휴대폰 번호 입력: `010-1234-5678`
3. "인증번호 받기" 클릭
4. SMS 수신 (5~10초)
5. 인증번호 입력
6. "인증하기" 클릭
7. 회원정보 입력 (이메일, 비밀번호, 이름)
8. "가입하기" 클릭
9. **완료!** 🎉

---

## 🔍 토큰 키 확인 방법 (상세)

### 방법 1: kiam.kr 관리자 페이지 (가장 쉬움)
```
1. 브라우저에서 https://kiam.kr/app/adm/sms_admin/config.php 접속
2. kiam.kr 관리자 계정으로 로그인
3. "SMS 기본설정" 페이지에서 아래로 스크롤
4. "아이코드 토큰키(JSON버전)" 입력 필드 찾기
5. 값 전체 선택 (Ctrl+A) 및 복사 (Ctrl+C)
```

### 방법 2: phpMyAdmin
```
1. https://kiam.kr/phpmyadmin/ 접속
2. 로그인
3. 좌측에서 "gnuboard" 데이터베이스 선택
4. 상단 "SQL" 탭 클릭
5. 다음 쿼리 입력 및 실행:
   SELECT cf_icode_token_key FROM g5_config LIMIT 1;
6. 결과에서 토큰 키 복사
```

### 방법 3: SSH + MySQL CLI
```bash
# 서버 접속
ssh root@222.239.248.226 -p 10022

# MySQL 접속 (비밀번호: onlyKiamdb12!@)
mysql -u root -p gnuboard

# 쿼리 실행
SELECT cf_icode_token_key FROM g5_config LIMIT 1;

# 결과 복사
```

---

## 🐛 문제 해결

### ❌ 문제: "ICODE_TOKEN_KEY not configured"
**원인**: .env 파일에 토큰 키가 설정되지 않음

**해결**:
```bash
cd /var/www//webapp/kaibiz
grep ICODE_TOKEN_KEY .env

# 값이 "your_token_key_here_replace_with_actual_key"이면 설정 필요
bash scripts/sync_icode_token.sh "실제_토큰_키"
```

---

### ❌ 문제: "Connection timeout"
**원인**: 아이코드 서버 연결 실패

**해결**:
1. 서버 IP가 아이코드에 등록되어 있는지 확인
2. 방화벽에서 9201 포트 아웃바운드 허용
3. 아이코드 서버 상태: http://icodekorea.com

---

### ❌ 문제: SMS 수신 안 됨
**원인**: 
- 아이코드 계정 잔액 부족
- 수신 번호 차단
- 통신사 스팸 필터

**해결**:
1. 아이코드 계정 잔액 확인
2. 다른 번호로 테스트
3. 통신사에 스팸 해제 요청

---

### ❌ 문제: "Invalid sender number"
**원인**: 발신번호가 아이코드 계정에 등록되지 않음

**해결**:
1. 현재 발신번호 확인:
   ```bash
   cd /var/www//webapp/kaibiz
   grep ICODE_SENDER_PHONE .env
   ```
2. 아이코드 계정에서 발신번호 등록 확인
3. 등록된 번호로 변경

---

## 📊 테스트 결과 확인

### DB 확인
```bash
cd /var/www//webapp/kaibiz
mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev -e "
SELECT 
    phone,
    verification_code,
    purpose,
    verified,
    FROM_UNIXTIME(expires_at) AS expires,
    created_at
FROM phone_verifications_test
ORDER BY created_at DESC
LIMIT 5"
```

### 로그 확인
```bash
# Laravel 로그
tail -f /var/www//webapp/kaibiz/storage/logs/laravel.log | grep -i "icode\|sms"

# PHP 에러 로그
tail -f /var/log/php-fpm/kaibiz_error.log | grep -i "icode\|sms"
```

---

## 📈 성공 기준

### ✅ SMS 발송 성공
- API 응답: `"success": true`
- DB에 레코드 생성
- 휴대폰 SMS 수신
- 로그에 오류 없음

### ✅ 인증번호 검증 성공
- 올바른 인증번호 입력 → 성공
- 잘못된 인증번호 → 실패
- 만료된 인증번호 → 실패

### ✅ 회원가입 완료
- DB에 회원 정보 저장
- 인증 완료 상태 기록
- 로그인 가능

---

## 📞 지원

### 긴급 문의
- **아이코드 고객센터**: http://icodekorea.com
- **전화**: [고객센터 번호]

### 개발팀 문의
- **이메일**: [개발팀 이메일]
- **GitHub Issues**: https://github.com/onlyonemain/openserver/issues

---

## 📚 상세 문서

- [COMPLETE_SMS_TEST_GUIDE.md](./COMPLETE_SMS_TEST_GUIDE.md) - 완전 테스트 가이드
- [MANUAL_TOKEN_SETUP.md](./MANUAL_TOKEN_SETUP.md) - 토큰 수동 설정
- [FINAL_IMPLEMENTATION_REPORT.md](./FINAL_IMPLEMENTATION_REPORT.md) - 최종 구현 보고서

---

## 🎉 테스트 완료 후

**축하합니다!** 🎊

Kaiba SMS 인증 시스템이 정상 작동합니다!

다음 단계:
1. ✅ SMS 발송 테스트 완료
2. ✅ 인증번호 검증 완료
3. ✅ 회원가입 완료
4. 📋 Production 배포 준비
5. 📋 phone.kiam.kr 개편 착수 (13일)

---

**작성일**: 2026-01-08  
**버전**: 1.0  
**작성자**: GenSpark AI Developer

---

## 🔥 빠른 시작 (복사해서 실행)

```bash
# 원클릭 테스트
cd /var/www//webapp/kaibiz && bash scripts/test_sms_complete.sh
```

**그게 전부입니다!** 🚀
