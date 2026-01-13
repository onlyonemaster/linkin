#!/bin/bash

echo "========================================="
echo "홈 페이지 세션 테스트"
echo "========================================="

# Login
echo "1️⃣ 관리자 로그인..."
LOGIN=$(curl -s -c /tmp/test_cookies.txt -X POST https://open.kiam.kr/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@open.kiam.kr","password":"admin1234"}')

echo "$LOGIN" | grep -q "success.*true" && echo "✅ 로그인 성공" || echo "❌ 로그인 실패"

# Access home
echo ""
echo "2️⃣ 홈 페이지 접근 (세션 포함)..."
HOME=$(curl -s -b /tmp/test_cookies.txt "https://open.kiam.kr/")

echo "HTML 체크:"
echo "$HOME" | grep -q "관리자" && echo "  ✅ 관리자 버튼 있음" || echo "  ❌ 관리자 버튼 없음"
echo "$HOME" | grep -q "user-circle" && echo "  ✅ 사용자 아이콘 있음" || echo "  ❌ 사용자 아이콘 없음"
echo "$HOME" | grep -q "fas fa-sign-in-alt" && echo "  ❌ 로그인 버튼 있음 (문제!)" || echo "  ✅ 로그인 버튼 없음"

rm -f /tmp/test_cookies.txt
