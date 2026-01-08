# 🔑 아이코드 토큰 키 확인 방법 (최종)

## 📌 현재 상황
- MySQL root 계정 직접 접근이 제한되어 있습니다
- 웹 기반 접근을 통해 토큰 키를 확인해야 합니다

---

## ✅ 방법 1: kiam.kr 관리자 페이지 (가장 쉬움) ⭐

### Step 1: 관리자 페이지 로그인
```
URL: https://kiam.kr/app/adm/
또는: https://kiam.kr/adm/
```

### Step 2: SMS 설정 페이지 접속
```
경로: SMS 관리 > SMS 기본설정
또는 직접 URL: https://kiam.kr/app/adm/sms_admin/config.php
```

### Step 3: 토큰 키 복사
- **"아이코드 토큰키(JSON버전)"** 필드 값 복사
- 형식: 30~64자 영문+숫자

---

## ✅ 방법 2: phpMyAdmin (권장)

### Step 1: phpMyAdmin 접속
```
URL: https://kiam.kr/phpmyadmin/
또는: http://222.239.248.226/phpmyadmin/
```

### Step 2: 로그인
```
사용자: root
비밀번호: onlyKiamdb12!@  (IAM 서버)
또는: onlyOpen12dbdb  (현재 서버)
```

### Step 3: SQL 실행
```sql
-- 데이터베이스 선택: gnuboard
SELECT 
  cf_icode_token_key AS '토큰키',
  cf_icode_id AS '아이코드ID',
  cf_phone AS '회신번호'
FROM g5_config 
LIMIT 1;
```

---

## ✅ 방법 3: SSH로 직접 조회 (IAM 서버)

### Step 1: IAM 서버 접속
```bash
ssh -p 10022 root@222.239.248.226
# 비밀번호: onlykiam12#$
```

### Step 2: MySQL 조회
```bash
mysql -u root -p'onlyKiamdb12!@' gnuboard -e "
SELECT 
  cf_icode_token_key,
  cf_icode_id,
  cf_phone 
FROM g5_config 
LIMIT 1;"
```

---

## 🚀 토큰 키 확인 후 즉시 설정

### 자동 설정 (권장)
```bash
# Kaiba 서버에서 실행
cd /var/www//webapp/kaibiz
bash scripts/sync_icode_token.sh "복사한_토큰_키"
```

### 수동 설정
```bash
cd /var/www//webapp/kaibiz
vi .env
# ICODE_TOKEN_KEY=여기에_붙여넣기
```

---

## 🧪 토큰 설정 후 즉시 테스트

### API 테스트
```bash
curl -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \
  -H "Content-Type: application/json" \
  -d '{"phone":"010-2356-5329"}'
```

### 예상 성공 응답
```json
{
  "success": true,
  "message": "인증번호가 발송되었습니다",
  "request_id": "sms_...",
  "expires_at": 1704627600
}
```

---

## 📞 도움이 필요하신 경우

### 문제 1: 관리자 페이지 접속 안 됨
- 관리자 계정 비밀번호 확인 필요
- 또는 서버 관리자에게 문의

### 문제 2: phpMyAdmin 접속 안 됨
- phpMyAdmin 설치 여부 확인
- 또는 SSH 직접 접속 사용

### 문제 3: SSH 접속 안 됨
- 방화벽 포트 10022 확인
- 비밀번호 재확인

---

## 💡 참고: 토큰 키 형식

**정상적인 토큰 키 예시**:
```
AbC123dEf456GhI789JkL012MnO345PqR678
```

**길이**: 30~64자  
**구성**: 영문 대소문자 + 숫자  
**특수문자**: 없음

---

## ⚠️ 보안 주의사항

1. **토큰 키 노출 금지**
   - Slack, 이메일 등에 공유 시 주의
   - Git에 절대 커밋하지 말 것

2. **토큰 키 변경 시**
   - Kaiba .env 파일도 함께 업데이트
   - 변경 후 반드시 테스트

3. **서버 IP 확인**
   - 아이코드 계정에 서버 IP 등록 필수
   - 미등록 시 SMS 발송 불가

---

**작성일**: 2026-01-08  
**작성자**: GenSpark AI Developer

---

## 🎯 다음 단계

1. ✅ 위 방법 중 하나로 토큰 키 확인
2. ✅ Kaiba .env에 설정
3. ✅ SMS 발송 테스트
4. ✅ 회원가입 테스트

**성공을 기원합니다! 🚀**
