<?php
/**
 * 로그인 API
 * POST /api/auth/login.php
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        errorResponse('POST 요청만 허용됩니다', 405);
    }
    
    // 요청 데이터 파싱
    $data = json_decode(file_get_contents('php://input'), true);
    
    // 필수 필드 검증
    if (empty($data['email']) || empty($data['password'])) {
        errorResponse('이메일과 비밀번호는 필수입니다', 400);
    }
    
    $email = $data['email'];
    $password = $data['password'];
    
    // 인증 객체 생성
    $auth = new Auth();
    
    // 로그인
    $result = $auth->login($email, $password);
    
    // 사용자 역할 조회
    $db = getDB();
    $stmt = $db->prepare("SELECT role, username, email_verified FROM users WHERE id = ?");
    $stmt->execute([$result['userId']]);
    $userInfo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    successResponse([
        'userId' => $result['userId'],
        'uuid' => $result['uuid'],
        'token' => $result['token'],
        'refreshToken' => $result['refreshToken'],
        'role' => $userInfo['role'],
        'username' => $userInfo['username'],
        'email_verified' => $userInfo['email_verified']
    ], '로그인 성공');
    
} catch (Exception $e) {
    writeLog('Login error: ' . $e->getMessage(), 'warning');
    errorResponse($e->getMessage(), 401);
}
