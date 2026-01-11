#!/bin/bash

# AI Pin & Fit 브라우저 프로젝트 설치 스크립트

echo "======================================"
echo "AI Pin & Fit 브라우저 설치 시작"
echo "======================================"
echo ""

# 색상 코드
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# 프로젝트 경로
PROJECT_PATH="/var/www/webapp/aiweb"
DB_NAME="aiwebdb"

# 1. 데이터베이스 생성 확인
echo -e "${YELLOW}[1/5] 데이터베이스 확인 중...${NC}"
DB_EXISTS=$(mysql -u root -e "SHOW DATABASES LIKE '$DB_NAME';" | grep "$DB_NAME")

if [ -z "$DB_EXISTS" ]; then
    echo -e "${GREEN}데이터베이스 생성 중...${NC}"
    mysql -u root -e "CREATE DATABASE $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓ 데이터베이스 생성 완료${NC}"
    else
        echo -e "${RED}✗ 데이터베이스 생성 실패${NC}"
        exit 1
    fi
else
    echo -e "${GREEN}✓ 데이터베이스가 이미 존재합니다${NC}"
fi

# 2. 스키마 적용
echo ""
echo -e "${YELLOW}[2/5] 데이터베이스 스키마 적용 중...${NC}"
if [ -f "$PROJECT_PATH/sql/schema.sql" ]; then
    mysql -u root $DB_NAME < "$PROJECT_PATH/sql/schema.sql"
    if [ $? -eq 0 ]; then
        echo -e "${GREEN}✓ 스키마 적용 완료${NC}"
    else
        echo -e "${RED}✗ 스키마 적용 실패${NC}"
        exit 1
    fi
else
    echo -e "${RED}✗ schema.sql 파일을 찾을 수 없습니다${NC}"
    exit 1
fi

# 3. 디렉토리 권한 설정
echo ""
echo -e "${YELLOW}[3/5] 디렉토리 권한 설정 중...${NC}"
chmod -R 755 "$PROJECT_PATH"
chmod -R 777 "$PROJECT_PATH/public/downloads"

# 로그 디렉토리 생성
mkdir -p /var/log/aiweb
chmod 777 /var/log/aiweb

echo -e "${GREEN}✓ 권한 설정 완료${NC}"

# 4. Apache 설정 확인
echo ""
echo -e "${YELLOW}[4/5] Apache 설정 확인 중...${NC}"

VHOST_FILE="/etc/httpd/conf.d/aiweb.kiam.kr.conf"

if [ ! -f "$VHOST_FILE" ]; then
    echo -e "${YELLOW}Apache 가상 호스트 설정이 필요합니다${NC}"
    echo ""
    echo "다음 내용으로 $VHOST_FILE 파일을 생성하세요:"
    echo ""
    echo "--------------------------------------------"
    cat << 'EOF'
<VirtualHost *:443>
    ServerName aiweb.kiam.kr
    DocumentRoot /var/www/webapp/aiweb/public
    
    SSLEngine on
    SSLCertificateFile /var/www/kiam_ssl/certificate.crt
    SSLCertificateKeyFile /var/www/kiam_ssl/private.key
    SSLCertificateChainFile /var/www/kiam_ssl/ca_bundle.crt
    
    <Directory /var/www/webapp/aiweb/public>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    <Directory /var/www/webapp/aiweb/api>
        Options -Indexes
        AllowOverride None
        Require all granted
    </Directory>
    
    ErrorLog /var/log/httpd/aiweb_error.log
    CustomLog /var/log/httpd/aiweb_access.log combined
</VirtualHost>

<VirtualHost *:80>
    ServerName aiweb.kiam.kr
    Redirect permanent / https://aiweb.kiam.kr/
</VirtualHost>
EOF
    echo "--------------------------------------------"
    echo ""
else
    echo -e "${GREEN}✓ Apache 설정 파일이 존재합니다${NC}"
fi

# 5. 설치 완료
echo ""
echo -e "${YELLOW}[5/5] 설치 마무리 중...${NC}"

# Apache 재시작
systemctl restart httpd
if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Apache 재시작 완료${NC}"
else
    echo -e "${YELLOW}⚠ Apache 재시작 실패 (수동으로 재시작하세요)${NC}"
fi

echo ""
echo "======================================"
echo -e "${GREEN}설치 완료!${NC}"
echo "======================================"
echo ""
echo "접속 정보:"
echo "  - URL: https://aiweb.kiam.kr"
echo "  - API: https://aiweb.kiam.kr/api"
echo "  - DB: $DB_NAME"
echo ""
echo "다음 단계:"
echo "  1. Apache 가상 호스트 설정 (필요시)"
echo "  2. 브라우저 소프트웨어 개발 시작"
echo "  3. API 테스트"
echo ""
echo "설정 파일 위치:"
echo "  - PHP 설정: $PROJECT_PATH/includes/config.php"
echo "  - DB 스키마: $PROJECT_PATH/sql/schema.sql"
echo ""
echo "로그 위치:"
echo "  - 애플리케이션: /var/log/aiweb/"
echo "  - Apache: /var/log/httpd/"
echo ""
