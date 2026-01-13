#!/bin/bash

echo "========================================="
echo "페스티벌 페이지 세션 테스트"
echo "========================================="
echo ""

# Test 1: Login first
echo "1️⃣ 관리자 로그인 테스트..."
LOGIN_RESPONSE=$(curl -s -c /tmp/cookies.txt -X POST https://open.kiam.kr/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@open.kiam.kr","password":"admin1234"}')

echo "$LOGIN_RESPONSE" | grep -q "success.*true" && echo "✅ 로그인 성공" || echo "❌ 로그인 실패"
echo ""

# Test 2: Access festival page with session
echo "2️⃣ 페스티벌 페이지 접근 (세션 포함)..."
FESTIVAL_PAGE=$(curl -s -b /tmp/cookies.txt "https://open.kiam.kr/?page=festival")

if echo "$FESTIVAL_PAGE" | grep -q "관리자"; then
    echo "✅ 관리자 버튼 표시됨"
else
    echo "❌ 관리자 버튼 없음"
fi

if echo "$FESTIVAL_PAGE" | grep -q "로그아웃"; then
    echo "✅ 로그아웃 링크 표시됨"
else
    echo "❌ 로그아웃 링크 없음"
fi

if echo "$FESTIVAL_PAGE" | grep -q "fas fa-user-circle"; then
    echo "✅ 사용자 아이콘 표시됨"
else
    echo "❌ 사용자 아이콘 없음"
fi

# Check if login button is shown (should NOT be shown)
if echo "$FESTIVAL_PAGE" | grep -q "fas fa-sign-in-alt.*로그인"; then
    echo "❌ 로그인 버튼이 여전히 표시됨 (문제!)"
else
    echo "✅ 로그인 버튼 숨겨짐 (정상)"
fi

echo ""
echo "========================================="
echo "테스트 완료"
echo "========================================="

# Cleanup
rm -f /tmp/cookies.txt
