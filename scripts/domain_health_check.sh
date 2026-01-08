#!/bin/bash

##############################################
# 도메인 교차 접근 방지 종합 모니터링 스크립트
# 작성자: AI Developer
# 날짜: 2026-01-06
# 목적: 모든 kiam.kr 도메인의 격리 상태 검증
##############################################

# 색상 코드
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}=========================================="
echo "🔒 도메인 격리 상태 종합 점검"
echo "==========================================${NC}"
echo ""

# 1. Apache VirtualHost 설정 확인
echo -e "${YELLOW}1️⃣ Apache VirtualHost 설정 확인${NC}"
echo "-------------------------------------------"
httpd -S 2>&1 | grep -E "port (80|443)" | grep -E "aicod|aimemo|aimatch" | while read line; do
    echo "  $line"
done
echo ""

# 2. 각 도메인의 DocumentRoot 확인
echo -e "${YELLOW}2️⃣ DocumentRoot 정확성 검증${NC}"
echo "-------------------------------------------"
domains=("aicod.kiam.kr:/var/www/webapp/aicoding1223" "aimemo.kiam.kr:/var/www/webapp/aimemo" "aimatch.kiam.kr:/var/www/open/aimatch/frontend/dist")

for domain_path in "${domains[@]}"; do
    domain="${domain_path%%:*}"
    path="${domain_path##*:}"
    
    if [ -d "$path" ]; then
        echo -e "  ${GREEN}✓${NC} $domain → $path"
    else
        echo -e "  ${RED}✗${NC} $domain → $path (디렉토리 없음!)"
    fi
done
echo ""

# 3. 보안 헤더 검증
echo -e "${YELLOW}3️⃣ 보안 헤더 검증 (교차 도메인 방지)${NC}"
echo "-------------------------------------------"
for domain in "aicod.kiam.kr" "aimemo.kiam.kr" "aimatch.kiam.kr"; do
    echo -e "  ${BLUE}$domain${NC}"
    
    # CSP 헤더 확인
    csp=$(curl -sI "https://$domain/" 2>&1 | grep -i "content-security-policy:" | head -1)
    if [ ! -z "$csp" ]; then
        # CSP에 자신의 도메인만 허용하는지 확인
        if echo "$csp" | grep -q "$domain"; then
            echo -e "    ${GREEN}✓${NC} CSP: 자신의 도메인으로 제한됨"
        else
            echo -e "    ${YELLOW}⚠${NC} CSP: 도메인 제한 없음"
        fi
    else
        echo -e "    ${RED}✗${NC} CSP: 헤더 없음"
    fi
    
    # Cache-Control 확인
    cache=$(curl -sI "https://$domain/admin.html" 2>&1 | grep -i "cache-control:" | head -1)
    if echo "$cache" | grep -q "no-cache"; then
        echo -e "    ${GREEN}✓${NC} Cache: no-cache 설정됨"
    else
        echo -e "    ${YELLOW}⚠${NC} Cache: 캐싱 허용됨"
    fi
    
    echo ""
done

# 4. 실제 페이지 응답 테스트
echo -e "${YELLOW}4️⃣ 실제 페이지 응답 검증${NC}"
echo "-------------------------------------------"
test_results=()

# aicod.kiam.kr 테스트
aicod_title=$(curl -sL "https://aicod.kiam.kr/admin.html" 2>&1 | grep -o "<title>[^<]*</title>" | head -1)
expected_aicod="<title>관리자 대시보드 - AI 코딩 맞춤형 교육</title>"
if [ "$aicod_title" == "$expected_aicod" ]; then
    echo -e "  ${GREEN}✓${NC} aicod.kiam.kr/admin.html: 올바른 페이지"
    test_results+=("PASS")
else
    echo -e "  ${RED}✗${NC} aicod.kiam.kr/admin.html: 잘못된 페이지"
    echo "    예상: $expected_aicod"
    echo "    실제: $aicod_title"
    test_results+=("FAIL")
fi

# aimemo.kiam.kr 테스트
aimemo_title=$(curl -sL "https://aimemo.kiam.kr/admin.html" 2>&1 | grep -o "<title>[^<]*</title>" | head -1)
expected_aimemo="<title>관리자 패널 - Remindless</title>"
if [ "$aimemo_title" == "$expected_aimemo" ]; then
    echo -e "  ${GREEN}✓${NC} aimemo.kiam.kr/admin.html: 올바른 페이지"
    test_results+=("PASS")
else
    echo -e "  ${RED}✗${NC} aimemo.kiam.kr/admin.html: 잘못된 페이지"
    echo "    예상: $expected_aimemo"
    echo "    실제: $aimemo_title"
    test_results+=("FAIL")
fi

echo ""

# 5. 파일 무결성 검증
echo -e "${YELLOW}5️⃣ 파일 무결성 검증${NC}"
echo "-------------------------------------------"
aicod_md5=$(md5sum /var/www/webapp/aicoding1223/admin.html 2>/dev/null | awk '{print $1}')
aimemo_md5=$(md5sum /var/www/webapp/aimemo/admin.html 2>/dev/null | awk '{print $1}')

if [ "$aicod_md5" != "$aimemo_md5" ] && [ ! -z "$aicod_md5" ] && [ ! -z "$aimemo_md5" ]; then
    echo -e "  ${GREEN}✓${NC} aicod와 aimemo admin.html 파일이 서로 다름 (정상)"
    echo "    aicod:  $aicod_md5"
    echo "    aimemo: $aimemo_md5"
else
    echo -e "  ${RED}✗${NC} 파일이 동일하거나 존재하지 않음 (비정상!)"
fi
echo ""

# 6. 최종 결과
echo -e "${BLUE}=========================================="
echo "📊 최종 검증 결과"
echo "==========================================${NC}"

fail_count=$(printf '%s\n' "${test_results[@]}" | grep -c "FAIL")
if [ "$fail_count" -eq 0 ]; then
    echo -e "${GREEN}✅ 모든 테스트 통과! 도메인 격리가 정상적으로 작동합니다.${NC}"
else
    echo -e "${RED}❌ $fail_count 개의 테스트 실패! 추가 점검이 필요합니다.${NC}"
fi

echo ""
echo -e "${YELLOW}📝 권장 사항:${NC}"
echo "  1. 브라우저 캐시 완전 삭제 (Ctrl+Shift+Delete / Cmd+Shift+Delete)"
echo "  2. 시크릿/프라이빗 모드에서 테스트"
echo "  3. 다른 브라우저에서 테스트"
echo "  4. DNS 캐시 삭제: sudo systemd-resolve --flush-caches (Linux)"
echo ""
