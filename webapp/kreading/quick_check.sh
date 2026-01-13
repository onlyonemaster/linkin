#!/bin/bash

################################################################################
# 서비스 상태 빠른 점검 스크립트
# 사용법: ./quick_check.sh
################################################################################

# 색상
GREEN='\033[0;32m'
RED='\033[0;31m'
YELLOW='\033[1;33m'
NC='\033[0m'

echo "========================================="
echo "서비스 상태 빠른 점검"
echo "========================================="
echo ""

# 1. 웹서버 상태
echo "### 웹서버 상태 ###"
if systemctl is-active --quiet httpd; then
    echo -e "${GREEN}✓ Apache: 실행 중${NC}"
else
    echo -e "${RED}✗ Apache: 중지됨${NC}"
fi

if systemctl is-active --quiet nginx; then
    echo -e "${YELLOW}⚠ Nginx: 실행 중 (제거 권장)${NC}"
else
    echo -e "${GREEN}✓ Nginx: 중지됨 (정상)${NC}"
fi
echo ""

# 2. 포트 리스닝
echo "### 포트 리스닝 ###"
netstat -tlnp 2>/dev/null | grep -E ":80 |:443 " | awk '{print $4, $7}' | sed 's/:::/* (IPv6):/g' | sed 's/0.0.0.0:/* (IPv4):/g'
echo ""

# 3. 도메인 테스트
echo "### 도메인 HTTPS 테스트 ###"
for domain in krcc.kiam.kr mis.kiam.kr makeup.kiam.kr openwp.kiam.kr cleanpad.kiam.kr open.kiam.kr onlyreader.kiam.kr; do
    if curl -sI --max-time 3 "https://$domain" 2>&1 | grep -q "HTTP"; then
        echo -e "${GREEN}✓${NC} $domain"
    else
        echo -e "${RED}✗${NC} $domain"
    fi
done
echo ""

# 4. PM2 프로세스
echo "### PM2 프로세스 (상위 5개) ###"
pm2 list 2>/dev/null | grep -E "online|stopped|errored" | head -5
echo ""

# 5. SSL 인증서 만료일
echo "### Wildcard 인증서 만료일 ###"
if [ -f "/var/www/kiam_ssl/fullchain.pem" ]; then
    EXPIRY=$(openssl x509 -in /var/www/kiam_ssl/fullchain.pem -noout -enddate | cut -d= -f2)
    DAYS=$(($(date -d "$EXPIRY" +%s) - $(date +%s)))
    DAYS=$((DAYS / 86400))
    
    if [ $DAYS -lt 30 ]; then
        echo -e "${RED}⚠ 만료일: $EXPIRY (${DAYS}일 남음)${NC}"
    else
        echo -e "${GREEN}✓ 만료일: $EXPIRY (${DAYS}일 남음)${NC}"
    fi
else
    echo -e "${YELLOW}⚠ 인증서 파일을 찾을 수 없습니다${NC}"
fi
echo ""

echo "========================================="
echo "점검 완료!"
echo "========================================="
