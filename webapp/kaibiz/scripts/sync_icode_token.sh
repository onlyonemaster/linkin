#!/bin/bash

##############################################################################
# 아이코드 토큰 키 동기화 스크립트
# kiam.kr → Kaiba 자동 설정
##############################################################################

set -e

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
KAIBA_ROOT="$(dirname "$SCRIPT_DIR")"
ENV_FILE="$KAIBA_ROOT/.env"

echo "========================================="
echo "아이코드 토큰 키 동기화"
echo "========================================="
echo ""

# 인자로 토큰 키가 제공되었는지 확인
if [ -n "$1" ]; then
    TOKEN_KEY="$1"
    echo "✅ 입력받은 토큰 키: ${TOKEN_KEY:0:10}...${TOKEN_KEY: -10}"
    echo ""
else
    # Step 1: kiam.kr에서 토큰 키 조회
    echo "[1/4] kiam.kr 토큰 키 조회 중..."
    echo ""

    # MySQL 접근 시도
    MYSQL_USER="root"
    MYSQL_PASS="onlyOpen12dbdb"
    MYSQL_DB="gnuboard"

    # 토큰 조회 쿼리
    TOKEN_QUERY="SELECT cf_icode_token_key FROM g5_config LIMIT 1"

    # MySQL 실행
    TOKEN_KEY=$(mysql -h localhost -u "$MYSQL_USER" -p"$MYSQL_PASS" "$MYSQL_DB" -s -N -e "$TOKEN_QUERY" 2>/dev/null || echo "")

    if [ -z "$TOKEN_KEY" ]; then
        echo "❌ 오류: kiam.kr에서 토큰 키를 가져올 수 없습니다."
        echo ""
        echo "다음 중 하나를 시도하세요:"
        echo ""
        echo "1) kiam.kr 관리자 페이지에서 수동 확인:"
        echo "   https://kiam.kr/app/adm/sms_admin/config.php"
        echo "   → '아이코드 토큰키(JSON버전)' 복사"
        echo ""
        echo "2) MySQL 직접 접속:"
        echo "   mysql -u root -p gnuboard"
        echo "   SELECT cf_icode_token_key FROM g5_config;"
        echo ""
        echo "3) 토큰 키를 직접 입력:"
        echo "   bash scripts/sync_icode_token.sh YOUR_TOKEN_KEY_HERE"
        echo ""
        exit 1
    fi

    echo "✅ 토큰 키 발견: ${TOKEN_KEY:0:10}...${TOKEN_KEY: -10}"
    echo ""
fi

# Step 2: .env 파일 백업
echo "[2/4] .env 파일 백업 중..."
if [ -f "$ENV_FILE" ]; then
    cp "$ENV_FILE" "$ENV_FILE.backup.$(date +%Y%m%d_%H%M%S)"
    echo "✅ 백업 완료: $ENV_FILE.backup.$(date +%Y%m%d_%H%M%S)"
else
    echo "⚠️  .env 파일이 없습니다. 새로 생성합니다."
fi
echo ""

# Step 3: .env 파일에 토큰 키 설정
echo "[3/4] .env 파일 업데이트 중..."

# 기존 ICODE_TOKEN_KEY 라인 제거
if grep -q "^ICODE_TOKEN_KEY=" "$ENV_FILE" 2>/dev/null; then
    sed -i "/^ICODE_TOKEN_KEY=/d" "$ENV_FILE"
    echo "   - 기존 토큰 키 제거"
fi

# 새 토큰 키 추가
echo "" >> "$ENV_FILE"
echo "# 아이코드 SMS 설정 (kiam.kr 자동 동기화)" >> "$ENV_FILE"
echo "ICODE_TOKEN_KEY=$TOKEN_KEY" >> "$ENV_FILE"
echo "ICODE_SENDER_PHONE=01025282697" >> "$ENV_FILE"

echo "✅ 토큰 키 설정 완료"
echo ""

# Step 4: 설정 확인
echo "[4/4] 설정 확인..."
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "📋 설정 완료"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "토큰 키: ${TOKEN_KEY:0:15}...${TOKEN_KEY: -15}"
echo "발신번호: 010-2528-2697 (온리원연구소)"
echo "ENV 파일: $ENV_FILE"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

# Step 5: 테스트 안내
echo "🧪 테스트 방법:"
echo ""
echo "1) 테스트 SMS 발송:"
echo "   curl -X POST https://kaiba.kiam.kr/test-signup/send-verification-code \\"
echo "     -H 'Content-Type: application/json' \\"
echo "     -d '{\"phone\": \"010-2356-5329\"}'"
echo ""
echo "2) 로그 확인:"
echo "   tail -f /var/log/php-fpm/kaibiz_error.log | grep -i 'icode\|sms'"
echo ""
echo "3) 회원가입 테스트:"
echo "   https://kaiba.kiam.kr/test-signup"
echo ""

echo "✅ 동기화 완료!"
echo ""
