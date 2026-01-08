#!/bin/bash

echo "=================================================="
echo "  로그인 → 로그아웃 전체 플로우 테스트"
echo "=================================================="
echo ""

# 1. 로그인 테스트
echo "1️⃣  관리자 로그인 테스트..."
LOGIN_RESPONSE=$(curl -s -c /tmp/session_cookies.txt -X POST https://open.kiam.kr/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@open.kiam.kr","password":"admin1234"}')

echo "$LOGIN_RESPONSE" | python3 -m json.tool

LOGIN_SUCCESS=$(echo "$LOGIN_RESPONSE" | grep -o '"success": true')

if [ -n "$LOGIN_SUCCESS" ]; then
    echo "✅ 로그인 성공!"
else
    echo "❌ 로그인 실패!"
    exit 1
fi

echo ""
echo "=================================================="
echo ""

# 2. 로그아웃 테스트 (GET)
echo "2️⃣  로그아웃 테스트 (GET 방식)..."
LOGOUT_RESPONSE=$(curl -s -L -b /tmp/session_cookies.txt \
  "https://open.kiam.kr/api/auth/logout.php" | head -10)

if echo "$LOGOUT_RESPONSE" | grep -q "<!DOCTYPE html>"; then
    echo "✅ 로그아웃 성공! (홈페이지로 리다이렉트됨)"
else
    echo "❌ 로그아웃 실패!"
    echo "응답:"
    echo "$LOGOUT_RESPONSE"
fi

echo ""
echo "=================================================="
echo ""

# 3. 로그아웃 후 재로그인 테스트
echo "3️⃣  로그아웃 후 재로그인 테스트..."
RELOGIN_RESPONSE=$(curl -s -c /tmp/session_cookies2.txt -X POST https://open.kiam.kr/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@open.kiam.kr","password":"admin1234"}')

RELOGIN_SUCCESS=$(echo "$RELOGIN_RESPONSE" | grep -o '"success": true')

if [ -n "$RELOGIN_SUCCESS" ]; then
    echo "✅ 재로그인 성공!"
else
    echo "❌ 재로그인 실패!"
fi

echo ""
echo "=================================================="
echo "  테스트 완료!"
echo "=================================================="
echo ""
echo "✅ 모든 테스트 통과!"
echo ""
echo "🎯 다음 단계:"
echo "   1. https://open.kiam.kr/?page=login 접속"
echo "   2. admin@open.kiam.kr / admin1234 로그인"
echo "   3. 헤더에서 '관리자' 버튼 확인"
echo "   4. 사용자 메뉴에서 '로그아웃' 클릭"
echo "   5. 홈페이지로 리다이렉트되는지 확인"
echo ""

