# 🧪 Kaiba SMS 발송 완전 테스트 가이드

## 📌 개요
이 문서는 Kaiba 테스트 회원가입 페이지 (https://kaiba.kiam.kr/test-signup)에서  
**휴대폰 인증번호 발송 → 검증 → 회원가입 완료**까지의 전체 흐름을 테스트하는 가이드입니다.

---

## 🎯 사전 준비사항 (필수)

### 1. 아이코드 토큰 키 설정
관리자가 **kiam.kr에서 토큰 키를 확인**하여 Kaiba .env에 설정해야 합니다.

#### 방법 1: kiam.kr 관리자 페이지
1. URL 접속: https://kiam.kr/app/adm/sms_admin/config.php
2. "아이코드 토큰키(JSON버전)" 필드 값 복사
3. Kaiba 서버에서 실행:
   ```bash
   cd /var/www//webapp/kaibiz
   bash scripts/sync_icode_token.sh "복사한_토큰_키"
   ```

#### 방법 2: phpMyAdmin
1. URL 접속: https://kiam.kr/phpmyadmin/
2. 데이터베이스 `gnuboard` 선택
3. SQL 실행:
   ```sql
   SELECT cf_icode_token_key FROM g5_config LIMIT 1;
   ```
4. 토큰 키 복사 후 위의 스크립트 실행

### 2. 발신번호 확인
현재 설정된 발신번호:
```bash
cd /var/www//webapp/kaibiz
grep "ICODE_SENDER_PHONE" .env
```

출력: `ICODE_SENDER_PHONE=01025282697` (온리원연구소)

### 3. DB 마이그레이션 확인
```bash
cd /var/www//webapp/kaibiz
mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev -e "SHOW TABLES LIKE 'sms_queue'"
```

출력에 `sms_queue` 테이블이 있어야 합니다.

---

## 🚀 테스트 시나리오

### 시나리오 1: API 직접 호출 (개발자 테스트)

#### Step 1: 인증번호 발송
```bash
curl -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \
  -H "Content-Type: application/json" \
  -d '{"phone":"010-2356-5329"}'
```

**예상 성공 응답**:
```json
{
  "success": true,
  "message": "인증번호가 발송되었습니다",
  "request_id": "sms_1234567890abcdef",
  "expires_at": 1704627600,
  "expires_in": 180
}
```

**예상 실패 응답** (토큰 미설정):
```json
{
  "success": false,
  "message": "ICODE_TOKEN_KEY not configured"
}
```

#### Step 2: 로그 확인
```bash
# Laravel 로그
tail -f /var/www//webapp/kaibiz/storage/logs/laravel.log | grep -i "icode\|sms"

# PHP 에러 로그
tail -f /var/log/php-fpm/kaibiz_error.log | grep -i "icode\|sms"
```

#### Step 3: DB 확인
```bash
mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev -e "
SELECT 
  phone,
  verification_code,
  purpose,
  expires_at,
  created_at
FROM phone_verifications_test
ORDER BY created_at DESC
LIMIT 5"
```

#### Step 4: 인증번호 검증
```bash
# 위 DB 조회에서 확인한 인증번호 사용
curl -X POST https://kaiba.kiam.kr/test-signup/verify-code \
  -H "Content-Type: application/json" \
  -d '{
    "phone":"010-2356-5329",
    "code":"123456",
    "request_id":"sms_1234567890abcdef"
  }'
```

**예상 성공 응답**:
```json
{
  "success": true,
  "message": "인증번호가 확인되었습니다"
}
```

---

### 시나리오 2: 웹 UI 테스트 (사용자 관점)

#### Step 1: 회원가입 페이지 접속
1. URL 접속: https://kaiba.kiam.kr/test-signup
2. 회원가입 폼 확인

#### Step 2: 휴대폰 인증
1. 휴대폰 번호 입력: `010-2356-5329`
2. "인증번호 받기" 버튼 클릭
3. SMS 수신 대기 (약 5~10초)
4. 받은 인증번호 6자리 입력
5. "인증하기" 버튼 클릭

#### Step 3: 회원정보 입력
1. 이메일 입력
2. 비밀번호 입력
3. 이름 입력
4. "가입하기" 버튼 클릭

#### Step 4: 가입 완료 확인
- "회원가입이 완료되었습니다" 메시지 확인
- 로그인 페이지로 이동

---

## 🔍 상세 테스트 체크리스트

### ✅ Phase 1: 환경 설정 검증
- [ ] `.env` 파일에 `ICODE_TOKEN_KEY` 설정됨
- [ ] `ICODE_SENDER_PHONE=01025282697` 확인
- [ ] `MYSMS_API_KEY=mysms_ij706405cw6zfm2ozwv09ot4` 확인
- [ ] DB 마이그레이션 완료 (`sms_queue`, `phone_verifications_test` 테이블 존재)

### ✅ Phase 2: SMS 발송 테스트
- [ ] API 호출 시 200 OK 응답
- [ ] `success: true` 응답 받음
- [ ] `request_id` 생성됨
- [ ] `expires_at` 시간 설정됨 (3분 후)
- [ ] 실제 SMS 수신 확인

### ✅ Phase 3: 인증번호 검증 테스트
- [ ] 올바른 인증번호 입력 시 성공
- [ ] 잘못된 인증번호 입력 시 실패
- [ ] 만료된 인증번호 입력 시 실패 (3분 경과)
- [ ] 사용된 인증번호 재사용 시 실패

### ✅ Phase 4: 회원가입 완료 테스트
- [ ] DB에 회원 정보 저장됨
- [ ] 인증 완료 상태 기록됨
- [ ] 로그인 가능

### ✅ Phase 5: 로그 및 모니터링
- [ ] Laravel 로그에 SMS 발송 기록
- [ ] PHP 에러 로그에 오류 없음
- [ ] DB에 `phone_verifications_test` 레코드 생성
- [ ] `sms_queue` 테이블에 발송 이력 (선택사항)

---

## 🐛 문제 해결

### 문제 1: "ICODE_TOKEN_KEY not configured"
**원인**: `.env` 파일에 아이코드 토큰 키가 설정되지 않음

**해결**:
```bash
cd /var/www//webapp/kaibiz
vi .env
# ICODE_TOKEN_KEY=your_token_key_here_replace_with_actual_key
# 위 줄을 실제 토큰 키로 수정
```

### 문제 2: "Connection timeout"
**원인**: 아이코드 서버 연결 실패

**해결**:
1. 서버 IP가 아이코드에 등록되어 있는지 확인
2. 방화벽에서 9201 포트 아웃바운드 허용
3. 아이코드 서버 상태 확인: http://icodekorea.com

### 문제 3: "Invalid sender number"
**원인**: 발신번호가 아이코드 계정에 등록되지 않음

**해결**:
1. 아이코드 계정에서 발신번호 등록 상태 확인
2. `.env`의 `ICODE_SENDER_PHONE` 확인
3. 등록된 번호로 변경

### 문제 4: SMS 수신 안 됨
**원인**: 
- 아이코드 계정 잔액 부족
- 수신 번호 차단
- 통신사 스팸 필터

**해결**:
1. 아이코드 계정 잔액 확인
2. 다른 번호로 테스트
3. 통신사에 스팸 해제 요청

### 문제 5: DB 연결 오류
**원인**: MySQL 연결 정보 오류

**해결**:
```bash
cd /var/www//webapp/kaibiz
php artisan config:clear
php artisan cache:clear
```

---

## 📊 테스트 데이터 예시

### 성공 케이스
```json
{
  "phone": "010-2356-5329",
  "code": "123456",
  "request_id": "sms_abc123def456",
  "purpose": "register"
}
```

### 실패 케이스 1: 잘못된 인증번호
```json
{
  "phone": "010-2356-5329",
  "code": "999999",
  "request_id": "sms_abc123def456"
}
```

### 실패 케이스 2: 만료된 인증번호
```json
{
  "phone": "010-2356-5329",
  "code": "123456",
  "request_id": "sms_old_expired"
}
```

---

## 📈 성능 지표

### 목표
- **SMS 발송 시간**: 3초 이내
- **인증번호 검증 시간**: 1초 이내
- **전체 회원가입 완료 시간**: 30초 이내

### 모니터링
```bash
# API 응답 시간 측정
time curl -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \
  -H "Content-Type: application/json" \
  -d '{"phone":"010-2356-5329"}'
```

---

## 🔐 보안 체크리스트

- [ ] `.env` 파일이 Git에 커밋되지 않음 (`.gitignore` 확인)
- [ ] 아이코드 토큰 키 노출되지 않음
- [ ] API 엔드포인트에 CSRF 보호 적용
- [ ] 인증번호 재발송 제한 (1분 간격)
- [ ] 인증 시도 횟수 제한 (5회)
- [ ] 인증번호 만료 시간 적절 (3분)

---

## 📞 지원 문의

### 긴급 문제 발생 시
1. **Laravel 로그 확인**: `/var/www//webapp/kaibiz/storage/logs/laravel.log`
2. **PHP 에러 로그 확인**: `/var/log/php-fpm/kaibiz_error.log`
3. **DB 상태 확인**: MySQL 연결 및 테이블 조회
4. **아이코드 고객센터**: http://icodekorea.com

### 개발팀 문의
- **이메일**: [개발팀 이메일]
- **Slack**: [개발팀 Slack 채널]
- **GitHub Issues**: https://github.com/onlyonemain/openserver/issues

---

## 📚 관련 문서

- [MANUAL_TOKEN_SETUP.md](./MANUAL_TOKEN_SETUP.md) - 토큰 수동 설정 가이드
- [ICODE_TOKEN_SETUP.md](./ICODE_TOKEN_SETUP.md) - 토큰 설정 개요
- [PHONE_PLATFORM_REDESIGN.md](./PHONE_PLATFORM_REDESIGN.md) - phone.kiam.kr 개편 설계
- [SMS_ISSUE_SUMMARY.md](./SMS_ISSUE_SUMMARY.md) - SMS 발송 문제 요약

---

**작성일**: 2026-01-08  
**버전**: 1.0  
**작성자**: GenSpark AI Developer  
**최종 업데이트**: 2026-01-08

---

## 🎉 테스트 완료 후

테스트가 완료되면 다음을 확인하세요:

1. ✅ SMS 발송 성공
2. ✅ 인증번호 검증 성공
3. ✅ 회원가입 완료
4. ✅ 로그에 오류 없음
5. ✅ DB에 데이터 정상 저장

**축하합니다! 🎉 Kaiba SMS 인증 시스템이 정상 작동합니다!**
