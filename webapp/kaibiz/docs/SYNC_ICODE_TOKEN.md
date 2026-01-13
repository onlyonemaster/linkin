# 🔐 아이코드 토큰 키 자동 설정 스크립트

## 📋 개요

kiam.kr의 아이코드 토큰 키를 Kaiba로 자동 복사하는 스크립트입니다.

## 🎯 작동 방식

1. kiam.kr의 `g5_config` 테이블에서 `cf_icode_token_key` 조회
2. Kaiba의 `.env` 파일에 자동 설정
3. 설정 완료 후 테스트 SMS 발송

## 📝 사용 방법

### Step 1: 스크립트 실행

```bash
cd /var/www//webapp/kaibiz
bash scripts/sync_icode_token.sh
```

### Step 2: 결과 확인

```bash
# .env 파일 확인
grep ICODE_TOKEN_KEY .env

# 테스트 SMS 발송
curl -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \
  -H "Content-Type: application/json" \
  -d '{"phone": "010-2356-5329"}'
```

## 🔧 수동 설정 방법

### 방법 1: kiam.kr 관리자 페이지에서 복사

1. **kiam.kr 관리자 로그인**
   ```
   URL: https://kiam.kr/app/adm/
   ```

2. **SMS 기본설정 메뉴 접근**
   ```
   경로: SMS 관리 → SMS 기본설정
   URL: https://kiam.kr/app/adm/sms_admin/config.php
   ```

3. **토큰 키 복사**
   ```
   화면에서 "아이코드 토큰키(JSON버전)" 필드 값 복사
   ```

4. **Kaiba .env에 붙여넣기**
   ```bash
   cd /var/www//webapp/kaibiz
   vi .env
   # ICODE_TOKEN_KEY=복사한_토큰_키
   ```

### 방법 2: DB 직접 조회 (MySQL root 접근 가능 시)

```bash
# kiam.kr DB에서 토큰 조회
mysql -u root -p gnuboard << 'SQL'
SELECT 
    cf_icode_token_key AS 토큰키,
    cf_icode_id AS 아이코드ID,
    cf_phone AS 회신번호,
    cf_icode_server_ip AS 서버IP,
    cf_icode_server_port AS 포트
FROM g5_config 
LIMIT 1;
SQL

# 출력된 토큰을 복사해서 Kaiba .env에 설정
cd /var/www//webapp/kaibiz
echo "ICODE_TOKEN_KEY=복사한_토큰" >> .env
```

### 방법 3: PHP 스크립트 사용

```bash
cd /var/www//webapp/kaibiz
php scripts/get_icode_token.php
```

## 📊 설정 확인 체크리스트

- [ ] kiam.kr SMS 설정에 토큰 키가 존재하는지 확인
- [ ] 토큰 키가 비어있지 않은지 확인
- [ ] Kaiba .env 파일에 토큰 키 설정
- [ ] 발신번호 설정: `ICODE_SENDER_PHONE=01025282697`
- [ ] PHP-FPM 재시작 (선택사항)
- [ ] 테스트 SMS 발송 성공 확인

## 🚨 주의사항

### 1. 토큰 키가 없는 경우

kiam.kr에서 토큰 키가 설정되지 않았다면:

1. **아이코드 웹사이트에서 발급**
   ```
   URL: https://www.icodekorea.com
   경로: 로그인 → 토큰키 관리 → 토큰키 생성
   ```

2. **서버 IP 입력 필수**
   ```bash
   # 서버 IP 확인
   hostname -I
   # 또는
   curl ifconfig.me
   ```

3. **kiam.kr에 토큰 키 등록**
   ```
   kiam.kr 관리자 → SMS 기본설정 → 아이코드 토큰키 입력 → 저장
   ```

### 2. 발신번호 매핑

```
kiam.kr 시스템:
- 회신번호: 010-2528-2697 (온리원연구소)
- 앱 설치 폰: 010-5564-6400 (보조폰)

Kaiba 설정:
- ICODE_SENDER_PHONE=01025282697
- 010-2528-2697로 SMS 발송
```

### 3. 보안 고려사항

```bash
# .env 파일 권한 확인
ls -la /var/www//webapp/kaibiz/.env
# -rw-r----- 1 apache apache (권장)

# Git에 커밋되지 않도록 확인
cd /var/www//webapp/kaibiz
git status .env
# Changes not staged for commit (정상)
```

## 🔍 트러블슈팅

### 문제 1: 토큰 키를 찾을 수 없음

```bash
# kiam.kr g5_config 테이블 확인
mysql -u root -p gnuboard -e "DESCRIBE g5_config" | grep token
# cf_icode_token_key 컬럼이 있는지 확인

# 컬럼이 없으면 추가
mysql -u root -p gnuboard << 'SQL'
ALTER TABLE g5_config 
ADD COLUMN cf_icode_token_key VARCHAR(100) NOT NULL DEFAULT '' 
AFTER cf_icode_server_port;
SQL
```

### 문제 2: MySQL 접근 권한 없음

```bash
# 관리자에게 다음 정보 요청:
# 1. kiam.kr 관리자 페이지 접속 권한
# 2. SMS 기본설정 화면 스크린샷 (토큰 키 포함)
# 3. 또는 g5_config.cf_icode_token_key 값 직접 조회
```

### 문제 3: 토큰 키는 있는데 SMS가 안 감

```bash
# 1. 서버 IP 확인
curl ifconfig.me

# 2. 아이코드에 등록된 서버 IP와 일치하는지 확인
# (아이코드 웹사이트 → 토큰키 관리에서 확인)

# 3. 포트 확인
# 토큰 기반: 9201
# 구버전: 7295/7296

# 4. 로그 확인
tail -f /var/log/php-fpm/kaibiz_error.log | grep -i "icode\|sms"
```

## 📋 다음 단계

1. [ ] kiam.kr에서 토큰 키 확인
2. [ ] Kaiba .env에 토큰 키 설정
3. [ ] 테스트 SMS 발송
4. [ ] 성공 시 문서화 완료

---

**작성자:** Ari (AI Developer)  
**작성일:** 2026-01-07  
**버전:** 1.0
