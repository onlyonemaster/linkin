# OnlyCode 프로젝트 셋업 가이드

> **빠른 시작 가이드**

---

## 🎯 프로젝트 개요

- **프로젝트명**: OnlyCode
- **도메인**: https://onlycode.kiam.kr
- **경로**: /var/www/webapp/code
- **데이터베이스**: codedb (MariaDB)
- **기술 스택**: Apache + PHP 8.x + MariaDB

---

## ⚡ 빠른 설치 (5단계)

### 1️⃣ 환경 확인

```bash
# Apache 확인
apachectl -v

# PHP 확인  
php -v

# MariaDB 확인
mysql --version

# Nginx 없는지 확인 (있으면 제거!)
systemctl status nginx
```

### 2️⃣ 프로젝트 생성

```bash
# 디렉토리 생성
mkdir -p /var/www/webapp/code/{public,src,config,storage/{logs,cache,memory},database}

# 권한 설정
chown -R www-data:www-data /var/www/webapp/code
chmod -R 755 /var/www/webapp/code
chmod -R 775 /var/www/webapp/code/storage
```

### 3️⃣ 데이터베이스 생성

```bash
# MariaDB 접속
mysql -u root -p

# 데이터베이스 및 사용자 생성
CREATE DATABASE codedb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'onlycode_user'@'localhost' IDENTIFIED BY 'YOUR_PASSWORD';
GRANT ALL PRIVILEGES ON codedb.* TO 'onlycode_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

### 4️⃣ Apache 설정

```bash
# VirtualHost 생성
nano /etc/apache2/sites-available/onlycode.conf
```

다음 내용 추가:
```apache
<VirtualHost *:443>
    ServerName onlycode.kiam.kr
    DocumentRoot /var/www/webapp/code/public
    
    SSLEngine on
    SSLCertificateFile /var/www/kiam_ssl/cert.pem
    SSLCertificateKeyFile /var/www/kiam_ssl/key.pem
    SSLCertificateChainFile /var/www/kiam_ssl/chain.pem
    
    <Directory /var/www/webapp/code/public>
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/onlycode_error.log
    CustomLog ${APACHE_LOG_DIR}/onlycode_access.log combined
</VirtualHost>

<VirtualHost *:80>
    ServerName onlycode.kiam.kr
    Redirect permanent / https://onlycode.kiam.kr/
</VirtualHost>
```

```bash
# 사이트 활성화
a2ensite onlycode
a2enmod rewrite ssl headers
systemctl restart apache2
```

### 5️⃣ 환경 변수 설정

```bash
# .env 파일 생성
cat > /var/www/webapp/code/.env << 'ENVEOF'
# 애플리케이션
APP_ENV=production
APP_URL=https://onlycode.kiam.kr

# 데이터베이스
DB_HOST=localhost
DB_DATABASE=codedb
DB_USERNAME=onlycode_user
DB_PASSWORD=YOUR_PASSWORD

# API 키
DEEPSEEK_API_KEY=sk-50bd9958ccc546b7a8307019c36a0524
PEXELS_API_KEY=xbPJrrW1QIRS34CUdMpYDHNLMCrkj3lin1veCs8iQwOsFVCk49USG0C5

# SSL
SSL_CERT_PATH=/var/www/kiam_ssl/cert.pem
ENVEOF

# 권한 설정
chmod 600 /var/www/webapp/code/.env
```

---

## ✅ 설치 확인

```bash
# 1. Apache 상태
systemctl status apache2

# 2. PHP 동작 테스트
echo "<?php phpinfo(); ?>" > /var/www/webapp/code/public/info.php
curl https://onlycode.kiam.kr/info.php

# 3. DB 연결 테스트
mysql -u onlycode_user -p codedb -e "SELECT 1;"

# 4. API 키 테스트
curl https://api.deepseek.com/v1/models \
  -H "Authorization: Bearer sk-50bd9958ccc546b7a8307019c36a0524"
```

---

## 📚 다음 단계

1. **설계 문서 읽기**
   - [00_환경설정.md](./00_환경설정.md) - 상세 환경 설정
   - [00_전체개요.md](./00_전체개요.md) - 시스템 개요
   - [13_기술스택_상세.md](./13_기술스택_상세.md) - 기술 스택

2. **개발 시작**
   - Composer 설치 및 의존성 설치
   - 데이터베이스 스키마 생성
   - 코어 시스템 개발

---

## 🚨 주의사항

### ❌ 절대 금지
- **Nginx 설치 금지!** 이 프로젝트는 Apache 전용입니다.
- `.env` 파일 외부 노출 금지
- API 키 공개 금지

### ✅ 권장사항
- 정기적인 백업
- 로그 모니터링
- 보안 업데이트

---

## 📞 문제 해결

### Apache 시작 안됨
```bash
# 에러 로그 확인
tail -f /var/log/apache2/error.log

# 설정 테스트
apachectl configtest
```

### PHP 동작 안함
```bash
# PHP 모듈 확인
apache2ctl -M | grep php

# 모듈 활성화
a2enmod php8.x
systemctl restart apache2
```

### 데이터베이스 연결 실패
```bash
# MariaDB 상태 확인
systemctl status mariadb

# 사용자 권한 확인
mysql -u root -p -e "SELECT User, Host FROM mysql.user;"
```

---

**문서 버전**: v1.0  
**작성일**: 2026-01-14  
**최종 수정**: 프로젝트 환경 적용
