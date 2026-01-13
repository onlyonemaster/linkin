#!/bin/bash

echo "=================================="
echo "K-AIBA 시스템 전체 점검"
echo "테스트 시작: $(date '+%Y-%m-%d %H:%M:%S')"
echo "=================================="
echo ""

TOTAL_TESTS=0
PASSED_TESTS=0
FAILED_TESTS=0
WARNINGS=0

# 테스트 결과 저장
TEST_RESULTS=""

# 테스트 함수
test_page() {
    local url=$1
    local name=$2
    local expected_status=${3:-200}
    
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    echo -n "[$TOTAL_TESTS] $name ... "
    
    response=$(curl -s -o /dev/null -w "%{http_code}" -L "https://kaiba.kiam.kr${url}" 2>&1)
    
    if [ "$response" = "$expected_status" ]; then
        echo "✅ PASS (HTTP $response)"
        PASSED_TESTS=$((PASSED_TESTS + 1))
        TEST_RESULTS="${TEST_RESULTS}✅ [$TOTAL_TESTS] $name - HTTP $response\n"
    else
        echo "❌ FAIL (HTTP $response, Expected: $expected_status)"
        FAILED_TESTS=$((FAILED_TESTS + 1))
        TEST_RESULTS="${TEST_RESULTS}❌ [$TOTAL_TESTS] $name - HTTP $response (Expected: $expected_status)\n"
    fi
}

echo "🌐 공개 페이지 테스트"
echo "-----------------------------------"
test_page "/" "홈페이지"
test_page "/about" "소개 페이지"
test_page "/services" "서비스 페이지"
test_page "/contact" "문의 페이지"
echo ""

echo "👤 회원 관련 페이지 테스트"
echo "-----------------------------------"
test_page "/signup" "회원가입 페이지"
test_page "/login" "로그인 페이지"
test_page "/logout" "로그아웃" 302
echo ""

echo "📋 정책 페이지 테스트"
echo "-----------------------------------"
test_page "/policies" "정책 목록 (구버전)"
test_page "/policy/list" "정책 목록 (신버전)"
test_page "/policy/search" "정책 검색"
echo ""

echo "💼 CEO 클럽 페이지 테스트"
echo "-----------------------------------"
test_page "/ceo-club" "CEO 클럽 메인"
test_page "/ceo-club/matching" "CEO 매칭"
test_page "/ceo-club/battle" "CEO 배틀"
echo ""

echo "🤖 AI 서비스 페이지 테스트"
echo "-----------------------------------"
test_page "/chatbot" "챗봇 페이지"
test_page "/ai-survey" "AI 설문"
echo ""

echo "🔐 관리자 페이지 테스트"
echo "-----------------------------------"
test_page "/admin/login" "관리자 로그인"
test_page "/admin/dashboard" "관리자 대시보드" 302
test_page "/admin/policy-sources" "정책 소스 관리" 302
test_page "/admin/users" "회원 관리" 302
echo ""

echo "📊 API 엔드포인트 테스트"
echo "-----------------------------------"
test_page "/api/policies" "정책 API"
test_page "/api/chatbot" "챗봇 API" 405
echo ""

echo "=================================="
echo "테스트 완료: $(date '+%Y-%m-%d %H:%M:%S')"
echo "=================================="
echo ""
echo "📊 테스트 결과 요약"
echo "-----------------------------------"
echo "전체 테스트: $TOTAL_TESTS"
echo "통과: $PASSED_TESTS ✅"
echo "실패: $FAILED_TESTS ❌"
echo "성공률: $(awk "BEGIN {printf \"%.1f\", ($PASSED_TESTS/$TOTAL_TESTS)*100}")%"
echo ""

if [ $FAILED_TESTS -eq 0 ]; then
    echo "🎉 모든 테스트 통과!"
else
    echo "⚠️  $FAILED_TESTS 개의 테스트 실패"
    echo ""
    echo "실패한 테스트:"
    echo -e "$TEST_RESULTS" | grep "❌"
fi

echo ""
echo "상세 결과:"
echo -e "$TEST_RESULTS"

