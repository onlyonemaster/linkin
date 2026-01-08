#!/bin/bash
# ====================================
# AI 코딩 맞춤형 교육 랜딩페이지
# 빠른 배포 스크립트 (Ubuntu/Debian)
# ====================================

set -e  # 오류 발생 시 스크립트 종료

echo "╔═══════════════════════════════════════════════════╗"
echo "║   🚀 AI 코딩 교육 랜딩페이지 배포 시작          ║"
echo "╚═══════════════════════════════════════════════════╝"
echo ""

# 색상 정의
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 변수 설정
PROJECT_DIR="/var/www/ai-coding-education"
DB_NAME="ai_coding_education"
DB_USER="aicodinguser"
DB_PASSWORD="your_db_password_here"
MYSQL_ROOT_PASSWORD=""

# ====================================
# 1. 시스템 업데이트
# ====================================
echo -e "${YELLOW}[1/10] 시스템 업데이트 중...${NC}"
apt update && apt upgrade -y
echo -e "${GREEN}✅ 시스템 업데이트 완료${NC}"
echo ""

# ====================================
# 2. 기본 도구 설치
# ====================================
echo -e "${YELLOW}[2/10] 기본 도구 설치 중...${NC}"
apt install -y git curl wget vim unzip
echo -e "${GREEN}✅ 기본 도구 설치 완료${NC}"
echo ""

# ====================================
# 3. Node.js 설치
# ====================================
echo -e "${YELLOW}[3/10] Node.js 설치 중...${NC}"
curl -fsSL https://deb.nodesource.com/setup_18.x | bash -
apt install -y nodejs
echo "Node.js 버전: $(node --version)"
echo "NPM 버전: $(npm --version)"
echo -e "${GREEN}✅ Node.js 설치 완료${NC}"
echo ""

# ====================================
# 4. PM2 설치
# ====================================
echo -e "${YELLOW}[4/10] PM2 프로세스 관리자 설치 중...${NC}"
npm install -g pm2
echo -e "${GREEN}✅ PM2 설치 완료${NC}"
echo ""

# ====================================
# 5. MySQL 설치
# ====================================
echo -e "${YELLOW}[5/10] MySQL 설치 중...${NC}"
apt install -y mysql-server

# MySQL 비밀번호 입력 받기
if [ -z "$MYSQL_ROOT_PASSWORD" ]; then
    echo -e "${YELLOW}MySQL root 비밀번호를 입력하세요:${NC}"
    read -s MYSQL_ROOT_PASSWORD
fi

echo -e "${GREEN}✅ MySQL 설치 완료${NC}"
echo ""

# ====================================
# 6. 데이터베이스 생성
# ====================================
echo -e "${YELLOW}[6/10] 데이터베이스 생성 중...${NC}"
mysql -u root -p"$MYSQL_ROOT_PASSWORD" <<EOF
CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS '$DB_USER'@'localhost' IDENTIFIED BY '$DB_PASSWORD';
GRANT ALL PRIVILEGES ON $DB_NAME.* TO '$DB_USER'@'localhost';
FLUSH PRIVILEGES;
EOF
echo -e "${GREEN}✅ 데이터베이스 생성 완료${NC}"
echo ""

# ====================================
# 7. 데이터베이스 스키마 적용
# ====================================
echo -e "${YELLOW}[7/10] 데이터베이스 스키마 적용 중...${NC}"
if [ -f "$PROJECT_DIR/database/schema.sql" ]; then
    mysql -u $DB_USER -p"$DB_PASSWORD" $DB_NAME < "$PROJECT_DIR/database/schema.sql"
    echo -e "${GREEN}✅ 스키마 적용 완료${NC}"
else
    echo -e "${RED}❌ 스키마 파일을 찾을 수 없습니다: $PROJECT_DIR/database/schema.sql${NC}"
    exit 1
fi
echo ""

# ====================================
# 8. 백엔드 설정
# ====================================
echo -e "${YELLOW}[8/10] 백엔드 API 서버 설정 중...${NC}"
cd "$PROJECT_DIR/backend"

# 의존성 패키지 설치
npm install

# .env 파일 생성
cat > .env <<EOF
# 데이터베이스 설정
DB_TYPE=mysql
MYSQL_HOST=localhost
MYSQL_PORT=3306
MYSQL_USER=$DB_USER
MYSQL_PASSWORD=$DB_PASSWORD
MYSQL_DATABASE=$DB_NAME

# 서버 설정
PORT=3000
NODE_ENV=production

# CORS 허용 도메인
CORS_ORIGIN=http://172.233.72.208

# JWT 설정
JWT_SECRET=$(openssl rand -hex 32)
JWT_EXPIRES_IN=2h

# bcrypt salt rounds
BCRYPT_ROUNDS=10
EOF

# DB 초기화
npm run init-db

echo -e "${GREEN}✅ 백엔드 설정 완료${NC}"
echo ""

# ====================================
# 9. Nginx 설치 및 설정
# ====================================
echo -e "${YELLOW}[9/10] Nginx 웹서버 설정 중...${NC}"
apt install -y nginx

# Nginx 설정 복사
cp "$PROJECT_DIR/server/nginx.conf" /etc/nginx/sites-available/ai-coding-education
ln -sf /etc/nginx/sites-available/ai-coding-education /etc/nginx/sites-enabled/
rm -f /etc/nginx/sites-enabled/default

# Nginx 설정 테스트
nginx -t

# Nginx 재시작
systemctl restart nginx
systemctl enable nginx

echo -e "${GREEN}✅ Nginx 설정 완료${NC}"
echo ""

# ====================================
# 10. 서비스 시작
# ====================================
echo -e "${YELLOW}[10/10] 서비스 시작 중...${NC}"

# 백엔드 서버 시작
cd "$PROJECT_DIR/backend"
pm2 start server.js --name "ai-coding-api"
pm2 save
pm2 startup

# Systemd 서비스 등록
cp "$PROJECT_DIR/server/ai-coding-api.service" /etc/systemd/system/
systemctl daemon-reload
systemctl enable ai-coding-api.service

echo -e "${GREEN}✅ 서비스 시작 완료${NC}"
echo ""

# ====================================
# 완료
# ====================================
echo ""
echo "╔═══════════════════════════════════════════════════╗"
echo "║   🎉 배포 완료!                                  ║"
echo "╠═══════════════════════════════════════════════════╣"
echo "║   접속 URL:                                      ║"
echo "║   - 메인: http://172.233.72.208/                ║"
echo "║   - 관리자: http://172.233.72.208/login.html    ║"
echo "║   - API: http://172.233.72.208/api/health       ║"
echo "╠═══════════════════════════════════════════════════╣"
echo "║   관리자 계정:                                   ║"
echo "║   - ID: admin                                    ║"
echo "║   - PW: admin2025!                               ║"
echo "╚═══════════════════════════════════════════════════╝"
echo ""

# 서비스 상태 확인
echo -e "${YELLOW}서비스 상태:${NC}"
pm2 status
systemctl status nginx --no-pager

echo ""
echo -e "${GREEN}✅ 모든 설정이 완료되었습니다!${NC}"
echo -e "${YELLOW}⚠️ 보안을 위해 관리자 비밀번호와 JWT_SECRET을 변경하세요!${NC}"
