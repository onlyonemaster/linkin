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
$db = Database::getConnection();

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
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>회원가입 테스트 - K-AIBA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
    <!-- 테스트 환경 배너 -->
    <div class="alert alert-warning text-center mb-0" role="alert">
        <i class="bi bi-exclamation-triangle"></i>
        <strong>테스트 환경</strong> - 이 페이지는 개발/테스트 전용입니다
    </div>
    
    <?php include APP_PATH . '/Views/Pages/Member/register_test.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
<?php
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
