# 도메인 변경 절차: kaibiz.kiam.kr → kaiba.kiam.kr

**작성일**: 2026-01-05
**작업**: kaibiz.kiam.kr을 kaiba.kiam.kr로 변경
**목표**: 무중단, 무오류 도메인 변경

---

## 📋 사전 준비 체크리스트

### 1. 현재 상태 확인
- [ ] 현재 도메인: kaibiz.kiam.kr
- [ ] 새 도메인: kaiba.kiam.kr
- [ ] DNS 설정 권한 확보
- [ ] 서버 관리자 권한 확보
- [ ] 백업 완료 여부 확인

### 2. 영향 받는 항목
- [ ] Apache VirtualHost 설정
- [ ] 데이터베이스 설정 (.env)
- [ ] 세션/쿠키 도메인
- [ ] 외부 API 콜백 URL
- [ ] 소셜 로그인 리다이렉트 URL
- [ ] 이메일 발송 링크
- [ ] 하드코딩된 URL

---

## 🔍 1단계: 현재 설정 확인 및 백업

### 1.1 Apache 설정 확인
```bash
# 현재 VirtualHost 설정 확인
cat /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf

# 백업
sudo cp /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf \
        /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf.backup
```

### 1.2 .env 파일 확인
```bash
# 현재 설정 확인
grep "APP_URL\|APP_NAME\|DOMAIN" /var/www/webapp/kaibiz/.env

# 백업
cp /var/www/webapp/kaibiz/.env \
   /var/www/webapp/kaibiz/.env.backup_before_domain_change
```

### 1.3 하드코딩된 URL 확인
```bash
# PHP 파일에서 kaibiz.kiam.kr 검색
cd /var/www/webapp/kaibiz
grep -r "kaibiz\.kiam\.kr" app/ public/ --include="*.php"

# JavaScript 파일에서 검색
grep -r "kaibiz\.kiam\.kr" public/js/ --include="*.js"
```

### 1.4 데이터베이스 확인
```sql
-- URL이 저장된 테이블 확인
SELECT TABLE_NAME, COLUMN_NAME 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_SCHEMA = 'kaibiz' 
  AND (COLUMN_NAME LIKE '%url%' OR COLUMN_NAME LIKE '%domain%');

-- 실제 데이터 확인
SELECT * FROM users WHERE email LIKE '%kaibiz.kiam.kr%' LIMIT 5;
SELECT * FROM policy_raw_data WHERE original_url LIKE '%kaibiz.kiam.kr%' LIMIT 5;
```

---

## 🛠️ 2단계: DNS 설정 (가장 먼저!)

### 2.1 새 도메인 DNS 레코드 추가
```
도메인: kaiba.kiam.kr
타입: A 레코드
값: [서버 IP 주소]
TTL: 300 (5분, 테스트용)
```

### 2.2 DNS 전파 확인
```bash
# DNS 확인 (여러 번 실행)
nslookup kaiba.kiam.kr
dig kaiba.kiam.kr

# 서버에서 직접 확인
ping kaiba.kiam.kr
```

**⚠️ 중요**: DNS가 완전히 전파될 때까지 대기 (5분~1시간)

---

## 🔧 3단계: Apache VirtualHost 설정

### 3.1 새 VirtualHost 파일 생성
```bash
# 새 설정 파일 생성
sudo nano /etc/httpd/conf.d/010-kaiba.kiam.kr.conf
```

### 3.2 설정 내용 (새 파일)
```apache
<VirtualHost *:80>
    ServerName kaiba.kiam.kr
    ServerAlias www.kaiba.kiam.kr
    DocumentRoot /var/www/webapp/kaibiz/public

    <Directory /var/www/webapp/kaibiz/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
        
        # URL Rewriting
        RewriteEngine On
        RewriteCond %{REQUEST_FILENAME} !-f
        RewriteCond %{REQUEST_FILENAME} !-d
        RewriteRule ^(.*)$ index.php?url=$1 [QSA,L]
    </Directory>

    # PHP 설정
    <FilesMatch \.php$>
        SetHandler "proxy:unix:/run/php-fpm/www.sock|fcgi://localhost"
    </FilesMatch>

    # 로그
    ErrorLog /var/log/httpd/kaiba_error.log
    CustomLog /var/log/httpd/kaiba_access.log combined

    # HTTPS 리다이렉트 (SSL 설정 후 주석 해제)
    # RewriteEngine On
    # RewriteCond %{HTTPS} off
    # RewriteRule ^(.*)$ https://%{HTTP_HOST}%{REQUEST_URI} [L,R=301]
</VirtualHost>
```

### 3.3 구 도메인 리다이렉트 설정 (옵션)
```bash
# 기존 파일 수정
sudo nano /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf
```

맨 위에 추가:
```apache
# 새 도메인으로 리다이렉트
<VirtualHost *:80>
    ServerName kaibiz.kiam.kr
    ServerAlias www.kaibiz.kiam.kr
    
    RewriteEngine On
    RewriteRule ^(.*)$ http://kaiba.kiam.kr$1 [R=301,L]
</VirtualHost>
```

### 3.4 설정 테스트
```bash
# 문법 체크
sudo apachectl configtest

# 결과가 "Syntax OK"인지 확인
```

---

## ⚙️ 4단계: 애플리케이션 설정 변경

### 4.1 .env 파일 수정
```bash
cd /var/www/webapp/kaibiz
nano .env
```

변경할 내용:
```env
# Before
APP_NAME="한국AI비즈협회"
APP_URL="https://kaibiz.kiam.kr"
SESSION_DOMAIN="kaibiz.kiam.kr"
COOKIE_DOMAIN=".kaibiz.kiam.kr"

# After
APP_NAME="한국AI비즈협회"
APP_URL="https://kaiba.kiam.kr"
SESSION_DOMAIN="kaiba.kiam.kr"
COOKIE_DOMAIN=".kaiba.kiam.kr"
```

### 4.2 하드코딩된 URL 일괄 변경 (신중하게!)
```bash
cd /var/www/webapp/kaibiz

# 확인 (실행하지 말고 먼저 확인!)
grep -r "kaibiz\.kiam\.kr" app/ public/ --include="*.php"

# 변경이 필요한 경우에만 (매우 신중!)
# find app/ -name "*.php" -exec sed -i 's/kaibiz\.kiam\.kr/kaiba.kiam.kr/g' {} +
```

**⚠️ 주의**: 자동 변경은 위험! 수동으로 하나씩 확인 후 변경 권장

---

## 🗄️ 5단계: 데이터베이스 업데이트 (필요시)

### 5.1 URL 포함 데이터 확인
```sql
USE kaibiz;

-- 사용자 이메일 확인
SELECT id, email, username 
FROM users 
WHERE email LIKE '%kaibiz.kiam.kr%';

-- 정책 URL 확인
SELECT id, title, original_url 
FROM policy_raw_data 
WHERE original_url LIKE '%kaibiz.kiam.kr%' 
LIMIT 10;
```

### 5.2 필요시 업데이트 (신중하게!)
```sql
-- 백업 먼저!
CREATE TABLE users_backup_20260105 AS SELECT * FROM users;

-- URL 업데이트 (필요한 경우에만)
-- UPDATE policy_raw_data 
-- SET original_url = REPLACE(original_url, 'kaibiz.kiam.kr', 'kaiba.kiam.kr')
-- WHERE original_url LIKE '%kaibiz.kiam.kr%';
```

---

## 🔐 6단계: SSL 인증서 설정

### 6.1 Let's Encrypt 인증서 발급
```bash
# 새 도메인 인증서 발급
sudo certbot --apache -d kaiba.kiam.kr -d www.kaiba.kiam.kr

# 또는 수동 설정
sudo certbot certonly --webroot \
  -w /var/www/webapp/kaibiz/public \
  -d kaiba.kiam.kr \
  -d www.kaiba.kiam.kr
```

### 6.2 HTTPS VirtualHost 생성 (자동 생성될 수도 있음)
certbot이 자동으로 생성하지 않으면:
```bash
sudo nano /etc/httpd/conf.d/010-kaiba.kiam.kr-le-ssl.conf
```

---

## 🚀 7단계: Apache 재시작 및 테스트

### 7.1 Apache 재시작
```bash
# 설정 테스트
sudo apachectl configtest

# 재시작
sudo systemctl restart httpd

# 상태 확인
sudo systemctl status httpd
```

### 7.2 기본 접속 테스트
```bash
# HTTP 테스트
curl -I http://kaiba.kiam.kr

# HTTPS 테스트 (SSL 설정 후)
curl -I https://kaiba.kiam.kr

# 구 도메인 리다이렉트 테스트
curl -I http://kaibiz.kiam.kr
```

### 7.3 브라우저 테스트
- [ ] http://kaiba.kiam.kr 접속
- [ ] https://kaiba.kiam.kr 접속 (SSL 설정 후)
- [ ] 로그인 테스트
- [ ] 세션/쿠키 작동 확인
- [ ] 주요 페이지 확인
  - [ ] 홈페이지
  - [ ] 정책사업
  - [ ] 비즈니스 매칭
  - [ ] CEO 클럽
  - [ ] 관리자 페이지

---

## 🔄 8단계: Git 커밋 및 배포

### 8.1 변경 사항 커밋
```bash
cd /var/www/webapp/kaibiz

# 변경된 파일 확인
git status

# .env는 커밋하지 않음 (이미 .gitignore에 있음)
# 다른 변경사항만 커밋
git add [변경된 파일들]
git commit -m "feat: 도메인 변경 kaibiz.kiam.kr → kaiba.kiam.kr

- Apache VirtualHost 설정 업데이트
- 하드코딩된 URL 수정 (있는 경우)
- 문서 업데이트

도메인 변경일: 2026-01-05"

git push origin genspark_ai_developer
```

---

## 📝 9단계: 문서화 및 사후 관리

### 9.1 변경 사항 문서화
```bash
# 변경 사항 기록
cat > /var/www/webapp/kaibiz/docs/DOMAIN_CHANGE_LOG.md << 'DOC'
# 도메인 변경 로그

## 변경 정보
- 변경일: 2026-01-05
- 이전 도메인: kaibiz.kiam.kr
- 신규 도메인: kaiba.kiam.kr
- 작업자: [이름]

## 변경 항목
- [ ] DNS 설정
- [ ] Apache VirtualHost
- [ ] .env 파일
- [ ] SSL 인증서
- [ ] 데이터베이스 (필요시)

## 테스트 결과
- [ ] HTTP 접속: 정상
- [ ] HTTPS 접속: 정상
- [ ] 리다이렉트: 정상
- [ ] 로그인: 정상
- [ ] 세션: 정상

## 롤백 계획
백업 위치: /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf.backup
DOC
```

### 9.2 모니터링 (48시간)
- [ ] 에러 로그 확인: `tail -f /var/log/httpd/kaiba_error.log`
- [ ] 접속 로그 확인: `tail -f /var/log/httpd/kaiba_access.log`
- [ ] 구 도메인 트래픽 모니터링
- [ ] 세션 문제 없는지 확인

### 9.3 구 도메인 유지 기간
**권장**: 최소 1개월~3개월간 리다이렉트 유지
- 검색엔진 인덱스 업데이트
- 사용자 북마크 업데이트
- 외부 링크 업데이트

---

## 🔙 10단계: 롤백 계획

### 문제 발생 시 즉시 롤백
```bash
# 1. Apache 설정 복원
sudo cp /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf.backup \
        /etc/httpd/conf.d/010-kaibiz.kiam.kr.conf
sudo rm /etc/httpd/conf.d/010-kaiba.kiam.kr.conf

# 2. .env 복원
cp /var/www/webapp/kaibiz/.env.backup_before_domain_change \
   /var/www/webapp/kaibiz/.env

# 3. Apache 재시작
sudo systemctl restart httpd

# 4. 확인
curl -I https://kaibiz.kiam.kr
```

---

## ✅ 최종 체크리스트

### 변경 전
- [ ] 백업 완료 (Apache, .env, DB)
- [ ] DNS 설정 완료
- [ ] SSL 인증서 계획 수립
- [ ] 영향 범위 파악

### 변경 중
- [ ] Apache VirtualHost 생성
- [ ] .env 파일 업데이트
- [ ] 하드코딩 URL 수정
- [ ] SSL 인증서 발급
- [ ] Apache 재시작

### 변경 후
- [ ] 신규 도메인 접속 확인
- [ ] 구 도메인 리다이렉트 확인
- [ ] 로그인/세션 테스트
- [ ] 주요 기능 테스트
- [ ] 에러 로그 모니터링
- [ ] Git 커밋 및 문서화

---

## 📞 문제 발생 시 연락처

- 서버 관리자: [연락처]
- DNS 관리자: [연락처]
- 백업 위치: /var/www/webapp/kaibiz_backup_[날짜]

---

## 💡 팁

1. **DNS 먼저**: DNS 설정이 완료되고 전파된 후에 다른 작업 시작
2. **리다이렉트 유지**: 구 도메인을 최소 1개월간 유지하며 301 리다이렉트
3. **SSL 필수**: 반드시 HTTPS 설정 완료
4. **세션 주의**: 도메인 변경 시 사용자가 자동 로그아웃될 수 있음
5. **모니터링**: 변경 후 48시간 집중 모니터링

