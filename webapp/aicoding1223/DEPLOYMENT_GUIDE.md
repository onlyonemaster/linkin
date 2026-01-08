# 🚀 외부 서버 배포 가이드
# AI 코딩 맞춤형 교육 랜딩페이지

서버 IP: **172.233.72.208**  
비밀번호: **onlyIamOpen12!!**

---

## 📋 목차

1. [시스템 요구사항](#1-시스템-요구사항)
2. [서버 접속 및 초기 설정](#2-서버-접속-및-초기-설정)
3. [Node.js 설치](#3-nodejs-설치)
4. [MySQL 설치 및 설정](#4-mysql-설치-및-설정)
5. [프로젝트 파일 업로드](#5-프로젝트-파일-업로드)
6. [백엔드 API 서버 설정](#6-백엔드-api-서버-설정)
7. [데이터베이스 초기화](#7-데이터베이스-초기화)
8. [Nginx 웹서버 설정](#8-nginx-웹서버-설정)
9. [서비스 시작 및 확인](#9-서비스-시작-및-확인)
10. [트러블슈팅](#10-트러블슈팅)

---

## 1. 시스템 요구사항

### 필수 소프트웨어
- **OS**: Ubuntu 20.04 LTS 이상 또는 CentOS 8 이상
- **Node.js**: v16.0.0 이상
- **MySQL**: 8.0 이상 또는 **PostgreSQL**: 13 이상
- **Nginx**: 1.18 이상
- **메모리**: 최소 2GB RAM (권장 4GB)
- **디스크**: 최소 10GB 여유 공간

---

## 2. 서버 접속 및 초기 설정

### 2.1 SSH 접속
```bash
ssh root@172.233.72.208
# 비밀번호: onlyIamOpen12!!
```

### 2.2 시스템 업데이트
```bash
apt update && apt upgrade -y  # Ubuntu/Debian
# 또는
yum update -y  # CentOS
```

### 2.3 기본 도구 설치
```bash
apt install -y git curl wget vim unzip
```

---

## 3. Node.js 설치

### 3.1 NodeSource 저장소 추가 (Ubuntu)
```bash
curl -fsSL https://deb.nodesource.com/setup_18.x | bash -
apt install -y nodejs
```

### 3.2 설치 확인
```bash
node --version  # v18.x.x 확인
npm --version   # 9.x.x 확인
```

### 3.3 PM2 설치 (프로세스 관리자)
```bash
npm install -g pm2
```

---

## 4. MySQL 설치 및 설정

### 4.1 MySQL 설치
```bash
apt install -y mysql-server
```

### 4.2 MySQL 보안 설정
```bash
mysql_secure_installation
```
- Root 비밀번호 설정: `your_mysql_password`
- 익명 사용자 제거: Y
- 원격 root 로그인 차단: Y
- 테스트 데이터베이스 제거: Y
- 권한 테이블 새로고침: Y

### 4.3 MySQL 접속 및 데이터베이스 생성
```bash
mysql -u root -p
```

MySQL 프롬프트에서:
```sql
CREATE DATABASE ai_coding_education CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'aicodinguser'@'localhost' IDENTIFIED BY 'your_db_password';
GRANT ALL PRIVILEGES ON ai_coding_education.* TO 'aicodinguser'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

---

## 5. 프로젝트 파일 업로드

### 5.1 디렉토리 생성
```bash
mkdir -p /var/www/ai-coding-education
cd /var/www/ai-coding-education
```

### 5.2 파일 업로드 방법

#### 방법 A: SCP 사용 (로컬에서 실행)
```bash
# 프론트엔드 파일
scp -r ./index.html ./login.html ./admin.html ./css ./js root@172.233.72.208:/var/www/ai-coding-education/frontend/

# 백엔드 파일
scp -r ./backend root@172.233.72.208:/var/www/ai-coding-education/

# 데이터베이스 스크립트
scp -r ./database root@172.233.72.208:/var/www/ai-coding-education/
```

#### 방법 B: SFTP 또는 FTP 클라이언트 사용
- FileZilla, WinSCP 등 사용
- 호스트: `172.233.72.208`
- 사용자: `root`
- 비밀번호: `onlyIamOpen12!!`
- 포트: `22`

### 5.3 파일 구조 확인
```bash
tree /var/www/ai-coding-education
```

예상 구조:
```
/var/www/ai-coding-education/
├── frontend/
│   ├── index.html
│   ├── login.html
│   ├── admin.html
│   ├── css/
│   │   └── style.css
│   └── js/
│       ├── main.js
│       └── config.js
├── backend/
│   ├── server.js
│   ├── package.json
│   ├── .env.example
│   ├── config/
│   ├── routes/
│   └── scripts/
└── database/
    ├── schema.sql
    └── schema_postgresql.sql
```

---

## 6. 백엔드 API 서버 설정

### 6.1 백엔드 디렉토리로 이동
```bash
cd /var/www/ai-coding-education/backend
```

### 6.2 의존성 패키지 설치
```bash
npm install
```

### 6.3 환경 변수 설정
```bash
cp .env.example .env
vim .env
```

`.env` 파일 내용:
```ini
# 데이터베이스 타입
DB_TYPE=mysql

# MySQL 설정
MYSQL_HOST=localhost
MYSQL_PORT=3306
MYSQL_USER=aicodinguser
MYSQL_PASSWORD=your_db_password
MYSQL_DATABASE=ai_coding_education

# 서버 설정
PORT=3000
NODE_ENV=production

# CORS 허용 도메인
CORS_ORIGIN=http://172.233.72.208

# JWT 설정
JWT_SECRET=your-super-secret-jwt-key-change-this-in-production-random-string-12345
JWT_EXPIRES_IN=2h

# bcrypt salt rounds
BCRYPT_ROUNDS=10
```

**⚠️ 중요**: `JWT_SECRET`을 반드시 복잡한 무작위 문자열로 변경하세요!

---

## 7. 데이터베이스 초기화

### 7.1 스키마 적용
```bash
cd /var/www/ai-coding-education
mysql -u aicodinguser -p ai_coding_education < database/schema.sql
```

### 7.2 데이터 초기화 스크립트 실행
```bash
cd backend
npm run init-db
```

출력 확인:
```
✅ 관리자 계정 생성 완료 (ID: admin, PW: admin2025!)
✅ 샘플 데이터 3개 생성 완료
🎉 데이터베이스 초기화 완료!
```

---

## 8. Nginx 웹서버 설정

### 8.1 Nginx 설치
```bash
apt install -y nginx
```

### 8.2 Nginx 설정 파일 복사
```bash
cp /var/www/ai-coding-education/server/nginx.conf /etc/nginx/sites-available/ai-coding-education
```

### 8.3 심볼릭 링크 생성
```bash
ln -s /etc/nginx/sites-available/ai-coding-education /etc/nginx/sites-enabled/
```

### 8.4 기본 설정 비활성화 (선택사항)
```bash
rm /etc/nginx/sites-enabled/default
```

### 8.5 Nginx 설정 테스트
```bash
nginx -t
```

출력:
```
nginx: configuration file /etc/nginx/nginx.conf test is successful
```

### 8.6 Nginx 재시작
```bash
systemctl restart nginx
systemctl enable nginx
```

---

## 9. 서비스 시작 및 확인

### 9.1 PM2로 백엔드 서버 시작
```bash
cd /var/www/ai-coding-education/backend
pm2 start server.js --name "ai-coding-api"
pm2 save
pm2 startup
```

### 9.2 서비스 상태 확인
```bash
pm2 status
pm2 logs ai-coding-api
```

### 9.3 포트 확인
```bash
netstat -tuln | grep 3000  # 백엔드 API
netstat -tuln | grep 80    # Nginx
```

### 9.4 서비스 자동 시작 설정 (Systemd)
```bash
cp /var/www/ai-coding-education/server/ai-coding-api.service /etc/systemd/system/
systemctl daemon-reload
systemctl enable ai-coding-api.service
systemctl start ai-coding-api.service
systemctl status ai-coding-api.service
```

---

## 10. 배포 완료 및 접속 테스트

### 10.1 웹 브라우저에서 접속

- **메인 페이지**: http://172.233.72.208/
- **관리자 로그인**: http://172.233.72.208/login.html
- **관리자 대시보드**: http://172.233.72.208/admin.html
- **API 헬스 체크**: http://172.233.72.208/api/health

### 10.2 관리자 로그인 정보

- **ID**: `admin`
- **비밀번호**: `admin2025!`

### 10.3 테스트 신청하기

1. 메인 페이지에서 "AI 코딩 맞춤형 교육 신청하기" 버튼 클릭
2. 폼 작성 후 제출
3. 관리자 페이지에서 신청 내역 확인

---

## 11. 트러블슈팅

### 11.1 백엔드 API 서버가 시작되지 않을 때

```bash
# 로그 확인
pm2 logs ai-coding-api

# 포트 사용 확인
lsof -i :3000

# 데이터베이스 연결 확인
mysql -u aicodinguser -p ai_coding_education -e "SHOW TABLES;"
```

### 11.2 Nginx 403 Forbidden 오류

```bash
# 파일 권한 확인
chmod -R 755 /var/www/ai-coding-education/frontend
chown -R www-data:www-data /var/www/ai-coding-education/frontend

# SELinux 비활성화 (CentOS)
setenforce 0
```

### 11.3 CORS 오류 발생 시

`.env` 파일에서 `CORS_ORIGIN` 확인:
```ini
CORS_ORIGIN=http://172.233.72.208,http://localhost
```

백엔드 재시작:
```bash
pm2 restart ai-coding-api
```

### 11.4 데이터베이스 연결 오류

```bash
# MySQL 상태 확인
systemctl status mysql

# MySQL 재시작
systemctl restart mysql

# 데이터베이스 사용자 권한 확인
mysql -u root -p -e "SHOW GRANTS FOR 'aicodinguser'@'localhost';"
```

---

## 12. 유지보수 및 업데이트

### 12.1 백엔드 코드 업데이트
```bash
cd /var/www/ai-coding-education/backend
git pull  # Git 사용 시
npm install
pm2 restart ai-coding-api
```

### 12.2 프론트엔드 파일 업데이트
```bash
# 로컬에서 업로드 후
systemctl reload nginx
```

### 12.3 로그 확인
```bash
# 백엔드 로그
pm2 logs ai-coding-api

# Nginx 로그
tail -f /var/log/nginx/ai-coding-education-access.log
tail -f /var/log/nginx/ai-coding-education-error.log
```

### 12.4 백업
```bash
# 데이터베이스 백업
mysqldump -u aicodinguser -p ai_coding_education > backup_$(date +%Y%m%d).sql

# 파일 백업
tar -czf ai-coding-backup_$(date +%Y%m%d).tar.gz /var/www/ai-coding-education
```

---

## 13. 보안 강화 (권장)

### 13.1 방화벽 설정
```bash
ufw allow 22   # SSH
ufw allow 80   # HTTP
ufw allow 443  # HTTPS
ufw enable
```

### 13.2 SSL 인증서 설치 (Let's Encrypt)
```bash
apt install -y certbot python3-certbot-nginx
certbot --nginx -d yourdomain.com
```

### 13.3 SSH 보안 강화
```bash
vim /etc/ssh/sshd_config
```
- `PermitRootLogin no` (root 로그인 차단)
- `PasswordAuthentication no` (키 기반 인증만 허용)

---

## 📞 문의 및 지원

배포 과정에서 문제가 발생하면:
- 로그 파일 확인
- 에러 메시지 복사
- 서버 환경 정보 수집

---

✅ **배포 완료!** 이제 `http://172.233.72.208`에서 랜딩페이지가 정상 작동합니다! 🎉
