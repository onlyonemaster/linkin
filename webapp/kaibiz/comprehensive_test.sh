#!/bin/bash

# K-AIBA 시스템 종합 테스트 스크립트
# 작성일: 2026-01-10
# 작성자: 아리 (AI Developer)

echo "============================================"
echo "K-AIBA 시스템 종합 테스트 시작"
echo "테스트 시작 시간: $(date '+%Y-%m-%d %H:%M:%S')"
echo "============================================"
echo ""

TOTAL_TESTS=0
PASSED_TESTS=0
FAILED_TESTS=0
CRITICAL_ISSUES=0

TEST_RESULTS=()

# 테스트 함수
test_page() {
    local test_name="$1"
    local url="$2"
    local expected_status="$3"
    local is_critical="$4"  # yes or no
    
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    echo "[$TOTAL_TESTS] 테스트: $test_name"
    echo "   URL: $url"
    echo "   기대 상태: $expected_status"
    
    # HTTP 상태 코드 확인
    status=$(curl -s -o /dev/null -w "%{http_code}" --max-time 10 "$url" 2>/dev/null)
    
    if [ "$status" = "$expected_status" ]; then
        echo "   결과: ✅ 통과 (HTTP $status)"
        PASSED_TESTS=$((PASSED_TESTS + 1))
        TEST_RESULTS+=("✅ $test_name - HTTP $status")
    else
        echo "   결과: ❌ 실패 (HTTP $status, 기대: $expected_status)"
        FAILED_TESTS=$((FAILED_TESTS + 1))
        TEST_RESULTS+=("❌ $test_name - HTTP $status (기대: $expected_status)")
        
        if [ "$is_critical" = "yes" ]; then
            CRITICAL_ISSUES=$((CRITICAL_ISSUES + 1))
            echo "   ⚠️  심각: 이 페이지는 핵심 기능입니다!"
        fi
    fi
    echo ""
}

# 테스트 함수 (응답 본문 확인)
test_page_content() {
    local test_name="$1"
    local url="$2"
    local search_text="$3"
    local is_critical="$4"
    
    TOTAL_TESTS=$((TOTAL_TESTS + 1))
    
    echo "[$TOTAL_TESTS] 테스트: $test_name"
    echo "   URL: $url"
    echo "   검색어: $search_text"
    
    response=$(curl -s --max-time 10 "$url" 2>/dev/null)
    
    if echo "$response" | grep -q "$search_text"; then
        echo "   결과: ✅ 통과 (콘텐츠 확인됨)"
        PASSED_TESTS=$((PASSED_TESTS + 1))
        TEST_RESULTS+=("✅ $test_name - 콘텐츠 확인")
    else
        echo "   결과: ❌ 실패 (콘텐츠 없음)"
        FAILED_TESTS=$((FAILED_TESTS + 1))
        TEST_RESULTS+=("❌ $test_name - 콘텐츠 없음")
        
        if [ "$is_critical" = "yes" ]; then
            CRITICAL_ISSUES=$((CRITICAL_ISSUES + 1))
            echo "   ⚠️  심각: 이 기능은 핵심입니다!"
        fi
    fi
    echo ""
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "1. 홈 & 기본 페이지 테스트"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
test_page "메인 페이지" "https://kaiba.kiam.kr/" "200" "yes"
test_page "홈 페이지" "https://kaiba.kiam.kr/home" "200" "no"
test_page_content "메인 페이지 내용" "https://kaiba.kiam.kr/" "K-AIBA" "yes"

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "2. 회원 시스템 테스트 (핵심 기능)"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
test_page "회원가입 페이지" "https://kaiba.kiam.kr/member/register" "200" "yes"
test_page "로그인 페이지" "https://kaiba.kiam.kr/member/login" "200" "yes"
test_page "로그아웃" "https://kaiba.kiam.kr/member/logout" "302" "no"
test_page "마이페이지" "https://kaiba.kiam.kr/member/mypage" "302" "no"
test_page "프로필" "https://kaiba.kiam.kr/member/profile" "302" "no"
test_page_content "회원가입 폼 확인" "https://kaiba.kiam.kr/member/register" "회원가입" "yes"
test_page_content "로그인 폼 확인" "https://kaiba.kiam.kr/member/login" "로그인" "yes"

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "3. 정책사업 시스템 테스트"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
test_page "정책 목록" "https://kaiba.kiam.kr/policies" "200" "no"
test_page "정책 목록 (list)" "https://kaiba.kiam.kr/policies/list" "200" "no"
test_page "정책 목록 (policy)" "https://kaiba.kiam.kr/policy" "200" "no"
test_page "정책 신청 목록" "https://kaiba.kiam.kr/policy/apply" "200" "no"

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "4. CEO 클럽 테스트"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
test_page "CEO 클럽 메인" "https://kaiba.kiam.kr/ceo-club" "200" "no"
test_page "CEO 클럽 소개" "https://kaiba.kiam.kr/ceo-club/about" "200" "no"
test_page "CEO 클럽 신청" "https://kaiba.kiam.kr/ceo-club/apply" "200" "no"
test_page "CEO 클럽 대시보드" "https://kaiba.kiam.kr/ceo-club/dashboard" "302" "no"

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "5. 매칭 시스템 테스트"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
test_page "매칭 메인" "https://kaiba.kiam.kr/matching" "200" "no"
test_page "매칭 제안" "https://kaiba.kiam.kr/matching/proposals" "302" "no"

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "6. 비즈니스 시스템 테스트"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
test_page "비즈니스 메인" "https://kaiba.kiam.kr/business" "200" "no"
test_page "비즈니스 목록" "https://kaiba.kiam.kr/business/list" "200" "no"

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "7. 관리자 시스템 테스트 (핵심 기능)"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
test_page "관리자 로그인" "https://kaiba.kiam.kr/admin/login" "200" "yes"
test_page "관리자 홈" "https://kaiba.kiam.kr/admin" "302" "yes"
test_page "관리자 대시보드" "https://kaiba.kiam.kr/admin/dashboard" "302" "no"
test_page "사용자 관리" "https://kaiba.kiam.kr/admin/users" "302" "no"
test_page "정책 소스 관리" "https://kaiba.kiam.kr/admin/policy-sources" "302" "yes"
test_page "정책 소스 수정" "https://kaiba.kiam.kr/admin/policy-sources/32/edit" "302" "yes"

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "8. 데이터베이스 무결성 테스트"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"

# 데이터베이스 테스트
echo "[$(($TOTAL_TESTS + 1))] 테스트: 데이터베이스 연결"
TOTAL_TESTS=$((TOTAL_TESTS + 1))
if mysql -u kaibiz -ponlyOpen12dbdb kaibizdb -e "SELECT 1" >/dev/null 2>&1; then
    echo "   결과: ✅ 통과 (DB 연결 성공)"
    PASSED_TESTS=$((PASSED_TESTS + 1))
    TEST_RESULTS+=("✅ 데이터베이스 연결")
else
    echo "   결과: ❌ 실패 (DB 연결 실패)"
    FAILED_TESTS=$((FAILED_TESTS + 1))
    CRITICAL_ISSUES=$((CRITICAL_ISSUES + 1))
    TEST_RESULTS+=("❌ 데이터베이스 연결")
fi
echo ""

echo "[$(($TOTAL_TESTS + 1))] 테스트: users 테이블 데이터 확인"
TOTAL_TESTS=$((TOTAL_TESTS + 1))
user_count=$(mysql -u kaibiz -ponlyOpen12dbdb kaibizdb -sNe "SELECT COUNT(*) FROM users" 2>/dev/null)
if [ "$user_count" -gt 0 ]; then
    echo "   결과: ✅ 통과 (사용자 $user_count 명)"
    PASSED_TESTS=$((PASSED_TESTS + 1))
    TEST_RESULTS+=("✅ users 테이블 - $user_count 명")
else
    echo "   결과: ❌ 실패 (사용자 데이터 없음)"
    FAILED_TESTS=$((FAILED_TESTS + 1))
    TEST_RESULTS+=("❌ users 테이블 - 데이터 없음")
fi
echo ""

echo "[$(($TOTAL_TESTS + 1))] 테스트: users_test 테이블 데이터 확인"
TOTAL_TESTS=$((TOTAL_TESTS + 1))
users_test_count=$(mysql -u kaibiz -ponlyOpen12dbdb kaibizdb -sNe "SELECT COUNT(*) FROM users_test" 2>/dev/null)
if [ "$users_test_count" -ge 0 ]; then
    echo "   결과: ✅ 통과 (테스트 사용자 $users_test_count 명)"
    PASSED_TESTS=$((PASSED_TESTS + 1))
    TEST_RESULTS+=("✅ users_test 테이블 - $users_test_count 명")
    
    if [ "$users_test_count" -gt 0 ]; then
        echo "   ⚠️  주의: users_test 테이블에 데이터가 있습니다 (마이그레이션 후 확인 필요)"
    fi
else
    echo "   결과: ❌ 실패 (테이블 조회 실패)"
    FAILED_TESTS=$((FAILED_TESTS + 1))
    TEST_RESULTS+=("❌ users_test 테이블 조회 실패")
fi
echo ""

echo "[$(($TOTAL_TESTS + 1))] 테스트: policy_sources 테이블 확인"
TOTAL_TESTS=$((TOTAL_TESTS + 1))
policy_sources_count=$(mysql -u kaibiz -ponlyOpen12dbdb kaibizdb -sNe "SELECT COUNT(*) FROM policy_sources WHERE is_active = 1" 2>/dev/null)
if [ "$policy_sources_count" -ge 0 ]; then
    echo "   결과: ✅ 통과 (활성 소스 $policy_sources_count 개)"
    PASSED_TESTS=$((PASSED_TESTS + 1))
    TEST_RESULTS+=("✅ policy_sources - 활성 $policy_sources_count 개")
else
    echo "   결과: ❌ 실패 (테이블 조회 실패)"
    FAILED_TESTS=$((FAILED_TESTS + 1))
    TEST_RESULTS+=("❌ policy_sources 조회 실패")
fi
echo ""

echo ""
echo "============================================"
echo "테스트 결과 요약"
echo "============================================"
echo ""
echo "총 테스트: $TOTAL_TESTS"
echo "✅ 통과: $PASSED_TESTS"
echo "❌ 실패: $FAILED_TESTS"
echo "⚠️  심각한 문제: $CRITICAL_ISSUES"
echo ""
echo "성공률: $(awk "BEGIN {printf \"%.1f\", ($PASSED_TESTS/$TOTAL_TESTS)*100}")%"
echo ""

if [ $CRITICAL_ISSUES -gt 0 ]; then
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
    echo "⚠️  심각: $CRITICAL_ISSUES 개의 핵심 기능에 문제가 있습니다!"
    echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
    echo ""
fi

echo "상세 결과:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
for result in "${TEST_RESULTS[@]}"; do
    echo "$result"
done
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""

echo "테스트 종료 시간: $(date '+%Y-%m-%d %H:%M:%S')"
echo ""

# 종합 판정
if [ $CRITICAL_ISSUES -gt 0 ]; then
    echo "🚨 종합 판정: 시스템에 심각한 문제가 있습니다!"
    echo "   → 즉시 수정이 필요한 핵심 기능: $CRITICAL_ISSUES 개"
    exit 1
elif [ $FAILED_TESTS -gt 0 ]; then
    echo "⚠️  종합 판정: 시스템이 대체로 정상이나 일부 문제가 있습니다."
    echo "   → 확인이 필요한 기능: $FAILED_TESTS 개"
    exit 0
else
    echo "✅ 종합 판정: 모든 테스트 통과! 시스템이 정상입니다."
    exit 0
fi
