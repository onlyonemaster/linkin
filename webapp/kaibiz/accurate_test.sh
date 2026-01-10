#!/bin/bash

echo "=================================="
echo "K-AIBA 시스템 정밀 점검"
echo "테스트 시작: $(date '+%Y-%m-%d %H:%M:%S')"
echo "=================================="
echo ""

TOTAL_TESTS=0
PASSED_TESTS=0
FAILED_TESTS=0

TEST_RESULTS=()

test_page() {
    local url=$1
    local name=$2
    local expected_status=${3:-200}
    
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    echo -n "[$TOTAL_TESTS] $name ... "
    
    response=$(curl -s -o /dev/null -w "%{http_code}" -L --max-redirs 0 "https://kaiba.kiam.kr${url}" 2>&1)
    
    if [ "$response" = "$expected_status" ]; then
        echo "✅ PASS (HTTP $response)"
        PASSED_TESTS=$((PASSED_TESTS + 1))
        TEST_RESULTS+=("✅ PASS - $name (HTTP $response)")
    else
        echo "❌ FAIL (HTTP $response, Expected: $expected_status)"
        FAILED_TESTS=$((FAILED_TESTS + 1))
        TEST_RESULTS+=("❌ FAIL - $name (HTTP $response, Expected: $expected_status)")
    fi
}

echo "🌐 메인 페이지"
echo "-----------------------------------"
test_page "/" "홈페이지"
test_page "/home" "홈(별칭)"
echo ""

echo "👤 회원 시스템 (CRITICAL)"
echo "-----------------------------------"
test_page "/member/register" "회원가입 페이지"
test_page "/member/login" "로그인 페이지"
test_page "/member/logout" "로그아웃"  302
test_page "/member/mypage" "마이페이지" 302
test_page "/member/profile" "프로필" 302
echo ""

echo "📋 정책 사업"
echo "-----------------------------------"
test_page "/policies" "정책 목록(구)"
test_page "/policy" "정책 목록"
test_page "/policy/list" "정책 목록 리스트"
test_page "/policy/apply" "정책 신청 목록"
echo ""

echo "💼 CEO 클럽"
echo "-----------------------------------"
test_page "/ceo-club" "CEO 클럽 메인"
test_page "/ceo-club/about" "CEO 클럽 소개"
test_page "/ceo-club/apply" "CEO 클럽 신청"
test_page "/ceo-club/dashboard" "CEO 대시보드" 302
echo ""

echo "🤝 매칭 시스템"
echo "-----------------------------------"
test_page "/matching" "매칭 메인"
test_page "/matching/proposals" "매칭 제안" 302
echo ""

echo "💡 사업 제안"
echo "-----------------------------------"
test_page "/business" "사업 메인"
test_page "/business/list" "사업 목록"
test_page "/business/register" "사업 등록" 302
echo ""

echo "🔐 관리자 시스템 (CRITICAL)"
echo "-----------------------------------"
test_page "/admin/login" "관리자 로그인"
test_page "/admin" "관리자 홈(리다이렉트)" 302
test_page "/admin/policy-sources" "정책 소스 관리" 302
echo ""

echo "=================================="
echo "테스트 완료: $(date '+%Y-%m-%d %H:%M:%S')"
echo "=================================="
echo ""
echo "📊 최종 결과"
echo "-----------------------------------"
echo "전체 테스트: $TOTAL_TESTS"
echo "✅ 통과: $PASSED_TESTS"
echo "❌ 실패: $FAILED_TESTS"
SUCCESS_RATE=$(awk "BEGIN {printf \"%.1f\", ($PASSED_TESTS/$TOTAL_TESTS)*100}")
echo "성공률: ${SUCCESS_RATE}%"
echo ""

if [ $FAILED_TESTS -eq 0 ]; then
    echo "🎉🎉🎉 모든 테스트 통과! 시스템 정상 작동 중!"
else
    echo "⚠️ 경고: $FAILED_TESTS 개의 테스트 실패"
    echo ""
    echo "실패한 테스트 목록:"
    for result in "${TEST_RESULTS[@]}"; do
        if [[ $result == *"❌"* ]]; then
            echo "  $result"
        fi
    done
fi

