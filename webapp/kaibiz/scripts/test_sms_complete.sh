#!/bin/bash

##############################################
# Kaiba SMS 테스트 자동화 스크립트
# 관리자가 토큰 키를 입력하면 자동으로:
# 1. .env 파일에 토큰 설정
# 2. SMS 발송 테스트
# 3. 결과 확인 및 보고
##############################################

set -e  # 오류 발생 시 중단

# 색상 정의
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# 헤더
echo -e "${BLUE}╔═══════════════════════════════════════════════════════════════╗${NC}"
echo -e "${BLUE}║           Kaiba SMS 테스트 자동화 스크립트 v1.0             ║${NC}"
echo -e "${BLUE}╚═══════════════════════════════════════════════════════════════╝${NC}"
echo ""

# 작업 디렉토리
WORK_DIR="/var/www//webapp/kaibiz"
cd "$WORK_DIR"

echo -e "${YELLOW}📁 작업 디렉토리: $WORK_DIR${NC}"
echo ""

# Step 1: 토큰 키 입력
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo -e "${GREEN}Step 1: 아이코드 토큰 키 입력${NC}"
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo ""

echo "아이코드 토큰 키를 입력하세요:"
echo ""
echo "토큰 키 확인 방법:"
echo "  1) https://kiam.kr/app/adm/sms_admin/config.php 접속"
echo "  2) '아이코드 토큰키(JSON버전)' 값 복사"
echo "  또는"
echo "  3) MySQL: SELECT cf_icode_token_key FROM g5_config LIMIT 1;"
echo ""
echo -n "토큰 키 입력 (Enter로 건너뛰기): "
read TOKEN_KEY

if [ -z "$TOKEN_KEY" ]; then
    echo -e "${YELLOW}⚠ 토큰 키가 입력되지 않았습니다. 기존 설정을 사용합니다.${NC}"
else
    echo -e "${GREEN}✓ 토큰 키가 입력되었습니다 (길이: ${#TOKEN_KEY}자)${NC}"
    
    # .env 파일 백업
    if [ -f .env ]; then
        cp .env .env.backup.$(date +%Y%m%d_%H%M%S)
        echo -e "${GREEN}✓ .env 파일 백업 완료${NC}"
    fi
    
    # 토큰 키 설정
    if grep -q "^ICODE_TOKEN_KEY=" .env; then
        # 기존 값 교체
        sed -i "s|^ICODE_TOKEN_KEY=.*|ICODE_TOKEN_KEY=$TOKEN_KEY|" .env
        echo -e "${GREEN}✓ .env 파일에 토큰 키 설정 완료 (기존 값 교체)${NC}"
    else
        # 새로 추가
        echo "ICODE_TOKEN_KEY=$TOKEN_KEY" >> .env
        echo -e "${GREEN}✓ .env 파일에 토큰 키 설정 완료 (새로 추가)${NC}"
    fi
fi

echo ""

# Step 2: 현재 설정 확인
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo -e "${GREEN}Step 2: 현재 SMS 설정 확인${NC}"
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo ""

echo "📋 현재 SMS 설정:"
echo ""
grep -E "ICODE_TOKEN_KEY|ICODE_SENDER_PHONE|MYSMS_" .env | grep -v "^#" | while IFS= read -r line; do
    KEY=$(echo "$line" | cut -d'=' -f1)
    VALUE=$(echo "$line" | cut -d'=' -f2-)
    
    # 토큰 키는 앞 10자만 표시
    if [[ "$KEY" == "ICODE_TOKEN_KEY" ]] && [[ ${#VALUE} -gt 10 ]]; then
        VALUE="${VALUE:0:10}...******"
    fi
    
    echo "  $KEY = $VALUE"
done

echo ""

# Step 3: SMS 발송 테스트
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo -e "${GREEN}Step 3: SMS 발송 테스트${NC}"
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo ""

echo -n "테스트 휴대폰 번호 입력 (예: 010-1234-5678): "
read TEST_PHONE

if [ -z "$TEST_PHONE" ]; then
    TEST_PHONE="010-2356-5329"
    echo -e "${YELLOW}⚠ 기본 번호 사용: $TEST_PHONE${NC}"
fi

echo ""
echo "📤 SMS 발송 중..."
echo ""

# API 호출
RESPONSE=$(curl -s -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \
  -H "Content-Type: application/json" \
  -d "{\"phone\":\"$TEST_PHONE\"}")

echo "📥 응답 결과:"
echo "$RESPONSE" | python3 -m json.tool 2>/dev/null || echo "$RESPONSE"
echo ""

# 성공 여부 확인
if echo "$RESPONSE" | grep -q '"success":true' || echo "$RESPONSE" | grep -q '"success": true'; then
    echo -e "${GREEN}✓ SMS 발송 성공!${NC}"
    
    # request_id 추출
    REQUEST_ID=$(echo "$RESPONSE" | grep -o '"request_id":"[^"]*"' | cut -d'"' -f4)
    if [ ! -z "$REQUEST_ID" ]; then
        echo -e "${GREEN}✓ Request ID: $REQUEST_ID${NC}"
    fi
    
    SUCCESS=true
else
    echo -e "${RED}✗ SMS 발송 실패${NC}"
    SUCCESS=false
fi

echo ""

# Step 4: DB 확인
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo -e "${GREEN}Step 4: 데이터베이스 확인${NC}"
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo ""

echo "📊 최근 인증번호 발송 이력 (최근 5건):"
echo ""

mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev -e "
SELECT 
    phone,
    verification_code AS code,
    purpose,
    CASE 
        WHEN verified = 1 THEN 'Y'
        ELSE 'N'
    END AS verified,
    FROM_UNIXTIME(expires_at) AS expires,
    created_at
FROM phone_verifications_test
ORDER BY created_at DESC
LIMIT 5" 2>/dev/null || echo "DB 조회 실패"

echo ""

# Step 5: 로그 확인
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo -e "${GREEN}Step 5: 최근 로그 확인${NC}"
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo ""

echo "📝 Laravel 로그 (최근 10줄):"
echo ""
if [ -f storage/logs/laravel.log ]; then
    tail -10 storage/logs/laravel.log | grep -i "icode\|sms" || echo "(SMS 관련 로그 없음)"
else
    echo "(로그 파일 없음)"
fi

echo ""

# 최종 요약
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo -e "${GREEN}최종 테스트 결과${NC}"
echo -e "${BLUE}═══════════════════════════════════════════════════════════════${NC}"
echo ""

if [ "$SUCCESS" = true ]; then
    echo -e "${GREEN}✓ SMS 발송 테스트 성공!${NC}"
    echo ""
    echo "다음 단계:"
    echo "  1. 휴대폰에서 SMS 수신 확인"
    echo "  2. 인증번호를 웹 페이지에 입력"
    echo "  3. 회원가입 완료"
    echo ""
    echo "웹 테스트 URL: https://kaiba.kiam.kr/test-signup"
else
    echo -e "${RED}✗ SMS 발송 테스트 실패${NC}"
    echo ""
    echo "문제 해결:"
    echo "  1. 토큰 키가 올바른지 확인"
    echo "  2. .env 파일 확인: grep ICODE_TOKEN_KEY .env"
    echo "  3. 로그 확인: tail -f storage/logs/laravel.log"
    echo "  4. 아이코드 계정 잔액 확인"
    echo ""
    echo "상세 가이드: docs/COMPLETE_SMS_TEST_GUIDE.md"
fi

echo ""
echo -e "${BLUE}╚═══════════════════════════════════════════════════════════════╝${NC}"
echo ""

exit 0
