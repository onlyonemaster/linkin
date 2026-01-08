# CEO 클럽 시스템 배포 가이드

> **작성일**: 2026-01-04  
> **버전**: v1.0  
> **작성자**: 아리 (AI Developer, Genspark AI)

---

## 📋 시스템 요구사항

### 서버 환경
- **OS**: Linux (Ubuntu 22.04 LTS 권장)
- **웹서버**: Nginx 1.18+ 또는 Apache 2.4+
- **PHP**: 8.1 이상
- **데이터베이스**: MySQL 8.0 이상
- **메모리**: 최소 4GB RAM
- **디스크**: 최소 20GB 여유 공간

### PHP 확장
```bash
- php-mysql
- php-mbstring
- php-xml
- php-curl
- php-zip
- php-gd
- php-json
```

### 외부 도구
```bash
- pdftotext (poppler-utils)
- LibreOffice (문서 변환)
- Git
```

---

## 🚀 배포 단계

### 1. 서버 준비

```bash
# 시스템 업데이트
sudo apt update && sudo apt upgrade -y

# PHP 8.1 설치
sudo apt install -y php8.1-fpm php8.1-mysql php8.1-mbstring php8.1-xml php8.1-curl php8.1-zip php8.1-gd

# 문서 처리 도구 설치
sudo apt install -y poppler-utils libreoffice

# Nginx 설치
sudo apt install -y nginx

# MySQL 설치
sudo apt install -y mysql-server
```

### 2. 데이터베이스 설정

```bash
# MySQL 접속
sudo mysql -u root -p

# 데이터베이스 및 사용자 생성
CREATE DATABASE kaibizdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'kaibiz_user'@'localhost' IDENTIFIED BY 'STRONG_PASSWORD_HERE';
GRANT ALL PRIVILEGES ON kaibizdb.* TO 'kaibiz_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;

# 기본 스키마 적용
mysql -u kaibiz_user -p kaibizdb < /var/www/webapp/kaibiz/database/schema.sql

# CEO 클럽 테이블 생성
mysql -u kaibiz_user -p kaibizdb < /var/www/webapp/kaibiz/database/migrations/002_create_ceo_club_tables.sql
```

### 3. 프로젝트 설정

```bash
# 프로젝트 디렉토리로 이동
cd /var/www/webapp/kaibiz

# 환경 설정 파일 복사
cp .env.example .env

# 환경 변수 편집
nano .env
```

#### .env 주요 설정

```env
# 데이터베이스
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kaibizdb
DB_USER=kaibiz_user
DB_PASSWORD=YOUR_PASSWORD

# DeepSeek AI
DEEPSEEK_API_KEY=sk-xxxxxxxxxxxxx
DEEPSEEK_API_URL=https://api.deepseek.com/v1

# 파일 업로드
UPLOAD_MAX_SIZE=52428800
UPLOAD_PATH=/var/www/webapp/kaibiz/public/uploads

# 이메일 (선택)
MAIL_HOST=smtp.example.com
MAIL_PORT=587
MAIL_USERNAME=noreply@kaibiz.kiam.kr
MAIL_PASSWORD=YOUR_MAIL_PASSWORD
```

### 4. 권한 설정

```bash
# 디렉토리 권한
sudo chown -R www-data:www-data /var/www/webapp/kaibiz
sudo chmod -R 755 /var/www/webapp/kaibiz

# 업로드 디렉토리
sudo mkdir -p /var/www/webapp/kaibiz/public/uploads/ceo-documents
sudo chown -R www-data:www-data /var/www/webapp/kaibiz/public/uploads
sudo chmod -R 775 /var/www/webapp/kaibiz/public/uploads

# 로그 디렉토리
sudo mkdir -p /var/www/webapp/kaibiz/storage/logs
sudo chown -R www-data:www-data /var/www/webapp/kaibiz/storage
sudo chmod -R 775 /var/www/webapp/kaibiz/storage

# CLI 스크립트 실행 권한
chmod +x /var/www/webapp/kaibiz/bin/*.php
```

### 5. Nginx 설정

```nginx
# /etc/nginx/sites-available/kaibiz.conf

server {
    listen 80;
    listen [::]:80;
    server_name kaibiz.kiam.kr;
    
    # HTTPS로 리다이렉트
    return 301 https://$server_name$request_uri;
}

server {
    listen 443 ssl http2;
    listen [::]:443 ssl http2;
    server_name kaibiz.kiam.kr;
    
    root /var/www/webapp/kaibiz/public;
    index index.php index.html;
    
    # SSL 인증서
    ssl_certificate /var/www/kiam_ssl/cert.pem;
    ssl_certificate_key /var/www/kiam_ssl/privkey.pem;
    
    # 보안 헤더
    add_header X-Frame-Options "SAMEORIGIN" always;
    add_header X-Content-Type-Options "nosniff" always;
    add_header X-XSS-Protection "1; mode=block" always;
    
    # 파일 업로드 크기
    client_max_body_size 50M;
    
    # PHP 처리
    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }
    
    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
        include fastcgi_params;
    }
    
    # 정적 파일 캐싱
    location ~* \.(jpg|jpeg|png|gif|ico|css|js)$ {
        expires 1y;
        add_header Cache-Control "public, immutable";
    }
    
    # .ht 파일 차단
    location ~ /\.ht {
        deny all;
    }
}
```

```bash
# 설정 활성화
sudo ln -s /etc/nginx/sites-available/kaibiz.conf /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl reload nginx
```

### 6. Cron 작업 설정

```bash
# Cron 편집
sudo crontab -e

# 다음 내용 추가
# CEO 클럽 자동화 작업

# 매일 오전 7시: 일일 브리핑 생성
0 7 * * * cd /var/www/webapp/kaibiz && /usr/bin/php bin/generate-ceo-briefings.php daily >> /var/www/webapp/kaibiz/storage/logs/briefing-daily.log 2>&1

# 매주 월요일 오전 8시: 주간 브리핑 생성
0 8 * * 1 cd /var/www/webapp/kaibiz && /usr/bin/php bin/generate-ceo-briefings.php weekly >> /var/www/webapp/kaibiz/storage/logs/briefing-weekly.log 2>&1

# 매일 자정: 관심사 만료 처리
0 0 * * * cd /var/www/webapp/kaibiz && /usr/bin/php bin/expire-old-interests.php >> /var/www/webapp/kaibiz/storage/logs/expire-interests.log 2>&1

# 매시간: 정책 상태 업데이트 (선택)
0 * * * * cd /var/www/webapp/kaibiz && /usr/bin/php bin/update-policy-status.php >> /var/www/webapp/kaibiz/storage/logs/policy-update.log 2>&1
```

---

## ✅ 배포 확인

### 1. 웹 접속 테스트
```bash
curl -I https://kaibiz.kiam.kr
# HTTP/2 200 확인
```

### 2. 데이터베이스 연결 테스트
```bash
cd /var/www/webapp/kaibiz
php -r "
require_once 'config/database.php';
\$db = new PDO('mysql:host=127.0.0.1;dbname=kaibizdb', 'kaibiz_user', 'PASSWORD');
echo 'DB Connection OK';
"
```

### 3. 문서 분석 테스트
```bash
cd /var/www/webapp/kaibiz
php bin/analyze-ceo-document.php 1
# "문서 분석 완료" 메시지 확인
```

### 4. 브리핑 생성 테스트
```bash
cd /var/www/webapp/kaibiz
php bin/generate-ceo-briefings.php daily
# "브리핑 생성 완료" 메시지 확인
```

---

## 🔒 보안 체크리스트

- [ ] `.env` 파일 권한 600으로 설정
- [ ] 데이터베이스 비밀번호 강력하게 설정
- [ ] DeepSeek API 키 보안 관리
- [ ] SSL 인증서 유효성 확인
- [ ] 방화벽 설정 (80, 443 포트만 허용)
- [ ] SSH 키 기반 인증 설정
- [ ] fail2ban 설정 (무차별 대입 공격 방지)
- [ ] 정기 백업 스케줄 설정

---

## 🔧 트러블슈팅

### 문제 1: 파일 업로드 실패
```bash
# PHP 설정 확인
sudo nano /etc/php/8.1/fpm/php.ini

# 다음 값 확인/수정
upload_max_filesize = 50M
post_max_size = 50M
max_execution_time = 300

# PHP-FPM 재시작
sudo systemctl restart php8.1-fpm
```

### 문제 2: 문서 분석 실패
```bash
# pdftotext 설치 확인
which pdftotext

# LibreOffice 설치 확인
which libreoffice

# 재설치
sudo apt install --reinstall poppler-utils libreoffice
```

### 문제 3: Cron 작업 실행 안 됨
```bash
# Cron 로그 확인
grep CRON /var/log/syslog

# 직접 실행 테스트
cd /var/www/webapp/kaibiz
sudo -u www-data /usr/bin/php bin/generate-ceo-briefings.php daily
```

### 문제 4: 데이터베이스 연결 실패
```bash
# MySQL 서비스 상태 확인
sudo systemctl status mysql

# 연결 테스트
mysql -u kaibiz_user -p -h 127.0.0.1 kaibizdb

# 권한 재확인
GRANT ALL PRIVILEGES ON kaibizdb.* TO 'kaibiz_user'@'localhost';
FLUSH PRIVILEGES;
```

---

## 📊 모니터링

### 로그 위치
```
/var/www/webapp/kaibiz/storage/logs/
├── briefing-daily.log          # 일일 브리핑 생성 로그
├── briefing-weekly.log         # 주간 브리핑 생성 로그
├── expire-interests.log        # 관심사 만료 로그
├── policy-update.log           # 정책 업데이트 로그
├── error.log                   # PHP 에러 로그
└── access.log                  # 액세스 로그
```

### 로그 로테이션
```bash
# /etc/logrotate.d/kaibiz
/var/www/webapp/kaibiz/storage/logs/*.log {
    daily
    rotate 14
    compress
    delaycompress
    missingok
    notifempty
    create 0640 www-data www-data
}
```

---

## 🔄 업데이트 절차

### Git Pull 방식
```bash
cd /var/www/webapp/kaibiz

# 백업
tar -czf ../backup-$(date +%Y%m%d).tar.gz .

# Pull
git pull origin main

# 데이터베이스 마이그레이션 (필요시)
mysql -u kaibiz_user -p kaibizdb < database/migrations/NEW_MIGRATION.sql

# 권한 재설정
sudo chown -R www-data:www-data .

# 캐시 클리어 (필요시)
rm -rf storage/cache/*

# 서비스 재시작
sudo systemctl reload php8.1-fpm
sudo systemctl reload nginx
```

---

## 📞 지원 및 문의

- **GitHub**: https://github.com/onlyonemain/openserver
- **PR**: https://github.com/onlyonemain/openserver/compare/main...genspark_ai_developer
- **이메일**: dev@kaibiz.kiam.kr

---

**배포 성공을 기원합니다! 🚀**
