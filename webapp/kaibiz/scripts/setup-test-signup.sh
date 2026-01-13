#!/bin/bash
# ================================================================
# 회원가입 테스트 환경 자동 구축 스크립트
# ================================================================

set -e  # 에러 발생 시 중단

echo "🚀 회원가입 테스트 환경 구축 시작..."
echo ""

# 작업 디렉토리 확인
KAIBIZ_DIR="/var/www/webapp/kaibiz"
cd "$KAIBIZ_DIR"

# ================================================================
# Step 1: 테스트 파일 생성 (원본 복사)
# ================================================================
echo "📂 Step 1: 테스트 파일 생성 중..."

# 1-1. Controller 복사
if [ -f "app/Controllers/MemberController.php" ]; then
    cp app/Controllers/MemberController.php \
       app/Controllers/MemberControllerTest.php
    echo "  ✅ MemberControllerTest.php 생성"
else
    echo "  ❌ MemberController.php 파일을 찾을 수 없습니다"
    exit 1
fi

# 1-2. Service 복사
if [ -f "app/Services/PhoneVerificationService.php" ]; then
    cp app/Services/PhoneVerificationService.php \
       app/Services/PhoneVerificationServiceTest.php
    echo "  ✅ PhoneVerificationServiceTest.php 생성"
else
    echo "  ❌ PhoneVerificationService.php 파일을 찾을 수 없습니다"
    exit 1
fi

# 1-3. View 복사
if [ -f "app/Views/Pages/Member/register.php" ]; then
    cp app/Views/Pages/Member/register.php \
       app/Views/Pages/Member/register_test.php
    echo "  ✅ register_test.php 생성"
else
    echo "  ❌ register.php 파일을 찾을 수 없습니다"
    exit 1
fi

echo ""

# ================================================================
# Step 2: 테스트 파일 수정 (클래스명, 테이블명)
# ================================================================
echo "🔧 Step 2: 테스트 파일 수정 중..."

# 2-1. MemberControllerTest.php 수정
echo "  → MemberControllerTest.php 수정..."
sed -i 's/class MemberController/class MemberControllerTest/g' \
    app/Controllers/MemberControllerTest.php
echo "    ✓ 클래스명 변경: MemberController → MemberControllerTest"

# 2-2. PhoneVerificationServiceTest.php 수정
echo "  → PhoneVerificationServiceTest.php 수정..."
sed -i 's/class PhoneVerificationService/class PhoneVerificationServiceTest/g' \
    app/Services/PhoneVerificationServiceTest.php
echo "    ✓ 클래스명 변경: PhoneVerificationService → PhoneVerificationServiceTest"

echo ""

# ================================================================
# Step 3: 테스트 전용 테이블 생성
# ================================================================
echo "🗄️  Step 3: 테스트 전용 테이블 생성 중..."

mysql -u kaibiz -p'onlyOpen12dbdb' kaibizdb << 'EOF'
-- users_test 테이블 생성
CREATE TABLE IF NOT EXISTS users_test LIKE users;

-- phone_verifications_test 테이블 생성
CREATE TABLE IF NOT EXISTS phone_verifications_test LIKE phone_verifications;

-- 확인
SELECT 
    'users_test' as table_name, 
    COUNT(*) as row_count 
FROM users_test
UNION ALL
SELECT 
    'phone_verifications_test', 
    COUNT(*) 
FROM phone_verifications_test;
EOF

echo "  ✅ 테스트 테이블 생성 완료"
echo ""

# ================================================================
# Step 4: 테스트 진입점 생성
# ================================================================
echo "🌐 Step 4: 테스트 진입점 생성 중..."

cat > public/test-signup.php << 'EOF_ENTRY_POINT'
<?php
/**
 * 회원가입 테스트 전용 진입점
 * URL: https://kaiba.kiam.kr/test-signup
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 */

// 부트스트랩 로드
require_once __DIR__ . '/../config/bootstrap.php';

// IP 화이트리스트 (선택)
// $allowedIPs = ['127.0.0.1', '::1'];
// if (!in_array($_SERVER['REMOTE_ADDR'], $allowedIPs)) {
//     http_response_code(403);
//     die('Access Denied');
// }

// 테스트 컨트롤러 로드
require_once APP_PATH . '/Controllers/MemberControllerTest.php';
require_once APP_PATH . '/Services/PhoneVerificationServiceTest.php';

use App\Controllers\MemberControllerTest;
use App\Services\Core\Database;

// DB 연결
$db = Database::getInstance();

// URI 파싱
$requestUri = $_SERVER['REQUEST_URI'];
$requestMethod = $_SERVER['REQUEST_METHOD'];

// 쿼리스트링 제거
$uri = strtok($requestUri, '?');

// 컨트롤러 초기화
$controller = new MemberControllerTest($db);

// 라우팅
if ($uri === '/test-signup' || $uri === '/test-signup/') {
    // GET: 회원가입 폼 표시
    if ($requestMethod === 'GET') {
        include APP_PATH . '/Views/Layouts/header.php';
        include APP_PATH . '/Views/Pages/Member/register_test.php';
        include APP_PATH . '/Views/Layouts/footer.php';
    }
    // POST: 회원가입 처리
    elseif ($requestMethod === 'POST') {
        $controller->register();
    }
}
// API: 아이디 중복 확인
elseif ($uri === '/test-signup/check-userid') {
    $controller->checkUserId();
}
// API: 인증번호 발송
elseif ($uri === '/test-signup/send-verification-code') {
    $controller->sendVerificationCode();
}
// API: 인증번호 확인
elseif ($uri === '/test-signup/verify-phone') {
    $controller->verifyPhone();
}
// 404
else {
    http_response_code(404);
    echo json_encode(['error' => 'Not Found']);
}
EOF_ENTRY_POINT

echo "  ✅ public/test-signup.php 생성 완료"
echo ""

# ================================================================
# Step 5: register_test.php API 엔드포인트 수정
# ================================================================
echo "🎨 Step 5: register_test.php 수정 중..."

# API 엔드포인트를 테스트 버전으로 변경
sed -i "s|'/member/check-userid'|'/test-signup/check-userid'|g" \
    app/Views/Pages/Member/register_test.php

sed -i "s|'/member/send-verification-code'|'/test-signup/send-verification-code'|g" \
    app/Views/Pages/Member/register_test.php

sed -i "s|'/member/verify-phone'|'/test-signup/verify-phone'|g" \
    app/Views/Pages/Member/register_test.php

sed -i "s|'/member/register'|'/test-signup'|g" \
    app/Views/Pages/Member/register_test.php

# 페이지 타이틀에 "테스트" 추가
sed -i 's/<h2 class="fw-bold mt-3">회원가입<\/h2>/<h2 class="fw-bold mt-3">회원가입 테스트<\/h2>\n                            <div class="alert alert-warning mt-3">\n                                <i class="bi bi-exclamation-triangle"><\/i> <strong>테스트 환경<\/strong> - 개발\/테스트 전용 페이지입니다\n                            <\/div>/g' \
    app/Views/Pages/Member/register_test.php

echo "  ✅ register_test.php API 엔드포인트 변경 완료"
echo ""

# ================================================================
# Step 6: 결과 요약
# ================================================================
echo "✨ 테스트 환경 구축 완료!"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "📁 생성된 파일:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  ✅ app/Controllers/MemberControllerTest.php"
echo "  ✅ app/Services/PhoneVerificationServiceTest.php"
echo "  ✅ app/Views/Pages/Member/register_test.php"
echo "  ✅ public/test-signup.php"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "🗄️  생성된 테이블:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  ✅ users_test"
echo "  ✅ phone_verifications_test"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "🌐 테스트 URL:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  🧪 테스트: https://kaiba.kiam.kr/test-signup"
echo "  ✅ 운영:   https://kaiba.kiam.kr/member/register"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "📋 다음 단계:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  1. 테스트 파일 수정 (휴대폰 인증 로직 활성화)"
echo "  2. https://kaiba.kiam.kr/test-signup 접속하여 테스트"
echo "  3. 문제 없으면 운영 배포"
echo ""
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "📖 문서:"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  docs/test-signup-architecture.md"
echo ""
echo "✅ 모든 작업 완료!"
