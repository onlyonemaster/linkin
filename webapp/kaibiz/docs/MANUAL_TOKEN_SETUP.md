# 🔧 아이코드 토큰 수동 설정 가이드

## 📌 개요
MySQL 접근 권한 문제로 자동 조회가 불가능한 경우, 수동으로 토큰 키를 설정하는 방법입니다.

---

## 🎯 Step 1: kiam.kr에서 토큰 키 확인

### 방법 1: 관리자 페이지 (권장)
1. **URL 접속**: https://kiam.kr/app/adm/sms_admin/config.php
2. **로그인**: kiam.kr 관리자 계정
3. **토큰 키 복사**: "아이코드 토큰키(JSON버전)" 필드의 값 복사

### 방법 2: phpMyAdmin
1. **URL 접속**: https://kiam.kr/phpmyadmin/
2. **데이터베이스 선택**: `gnuboard`
3. **SQL 실행**:
   ```sql
   SELECT cf_icode_token_key, cf_icode_id, cf_icode_pw, cf_phone 
   FROM g5_config 
   LIMIT 1;
   ```
4. **cf_icode_token_key 값 복사**

### 방법 3: SSH 직접 접근 (서버 관리자)
```bash
# MySQL 접속 (실제 비밀번호로 교체)
mysql -u [실제_사용자] -p gnuboard

# 쿼리 실행
SELECT cf_icode_token_key FROM g5_config LIMIT 1;
```

---

## 🎯 Step 2: Kaiba .env에 토큰 설정

### 자동 설정 스크립트 사용 (권장)
```bash
cd /var/www//webapp/kaibiz
bash scripts/sync_icode_token.sh "복사한_토큰_키_여기에_붙여넣기"
```

### 수동 설정
```bash
cd /var/www//webapp/kaibiz
vi .env
```

다음 줄을 찾아서 수정:
```env
# 기존
ICODE_TOKEN_KEY=your_token_key_here_replace_with_actual_key

# 수정 후
ICODE_TOKEN_KEY=실제_토큰_키_값
```

저장 후 종료: `:wq`

---

## 🎯 Step 3: 설정 확인

```bash
cd /var/www//webapp/kaibiz
grep "ICODE_TOKEN_KEY" .env
```

출력 예시:
```
ICODE_TOKEN_KEY=abc123def456ghi789...
```

---

## 🎯 Step 4: SMS 발송 테스트

### 테스트 1: 간단한 SMS 발송
```bash
cd /var/www//webapp/kaibiz
curl -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \
  -H "Content-Type: application/json" \
  -d '{"phone":"010-2356-5329"}'
```

### 테스트 2: 로그 확인
```bash
# Kaiba 로그
tail -f storage/logs/laravel.log | grep -i "icode\|sms"

# PHP 에러 로그
tail -f /var/log/php-fpm/kaibiz_error.log | grep -i "icode\|sms"
```

---

## 🎯 Step 5: 발신번호 확인

현재 설정된 발신번호:
```bash
cd /var/www//webapp/kaibiz
grep "ICODE_SENDER_PHONE" .env
```

출력:
```
ICODE_SENDER_PHONE=01025282697
```

이 번호는 **온리원연구소 (kiam.kr 계정)**의 발신번호입니다.

---

## 🔍 예상 토큰 키 형식

아이코드 토큰 키는 일반적으로 다음과 같은 형식입니다:
- **길이**: 30~64자
- **구성**: 영문 대소문자 + 숫자
- **예시**: `AbC123dEf456GhI789JkL012MnO345PqR678`

---

## ⚠️ 주의사항

### 1. 토큰 키 보안
- **.env 파일은 절대 Git에 커밋하지 마세요**
- `.gitignore`에 `.env` 포함 확인
- 토큰 키 노출 시 즉시 재발급

### 2. 발신번호 확인
- 아이코드 계정에 등록된 발신번호만 사용 가능
- 미등록 번호 사용 시 발송 실패
- 현재: `010-2528-2697` (온리원연구소)

### 3. 서버 IP 확인
- 아이코드 토큰은 **서버 IP에 바인딩**됨
- Kaiba 서버 IP가 아이코드에 등록되어 있어야 함
- 확인 방법:
  ```bash
  curl -s https://api.ipify.org
  ```

---

## 🚀 성공 기준

다음 응답이 오면 성공:
```json
{
  "success": true,
  "message": "인증번호가 발송되었습니다",
  "request_id": "sms_1234567890abcdef",
  "expires_at": 1704627600,
  "expires_in": 180
}
```

---

## 🐛 문제 해결

### 문제 1: "ICODE_TOKEN_KEY not configured"
- **.env 파일 확인**: `grep ICODE_TOKEN_KEY .env`
- **값이 비어있거나 기본값인 경우**: Step 2 다시 수행
- **캐시 클리어** (Laravel):
  ```bash
  cd /var/www//webapp/kaibiz
  php artisan config:clear
  php artisan cache:clear
  ```

### 문제 2: "Connection timeout"
- **서버 IP 확인**: 아이코드에 등록되어 있는지 확인
- **방화벽 확인**: 9201 포트 아웃바운드 허용 여부
- **아이코드 서버 상태**: http://icodekorea.com 접속 확인

### 문제 3: "Invalid sender number"
- **발신번호 확인**: 아이코드 계정에 등록된 번호인지 확인
- **포맷 확인**: 하이픈 없이 `01025282697` 형식

---

## 📞 지원 문의

- **아이코드 고객센터**: http://icodekorea.com
- **Kaiba 개발팀**: [담당자 연락처]
- **긴급 문의**: [긴급 연락처]

---

## 📚 관련 문서

- [ICODE_TOKEN_SETUP.md](./ICODE_TOKEN_SETUP.md) - 토큰 설정 개요
- [ICODE_TOKEN_GENERATION.md](./ICODE_TOKEN_GENERATION.md) - 토큰 발급 프로세스
- [PHONE_PLATFORM_REDESIGN.md](./PHONE_PLATFORM_REDESIGN.md) - phone.kiam.kr 개편 설계
- [SMS_ISSUE_SUMMARY.md](./SMS_ISSUE_SUMMARY.md) - SMS 발송 문제 요약

---

**작성일**: 2026-01-07  
**버전**: 1.0  
**작성자**: GenSpark AI Developer
