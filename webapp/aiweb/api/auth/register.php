<?php
/**
 * 사용자 등록 API (이메일 인증 포함)
 * POST /api/auth/register.php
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
require_once __DIR__ . '/../../includes/email.php';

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
    
    $email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
    if (!$email) {
        errorResponse('유효하지 않은 이메일 형식입니다', 400);
    }
    
    $password = $data['password'];
    if (strlen($password) < 8) {
        errorResponse('비밀번호는 최소 8자 이상이어야 합니다', 400);
    }
    
    $username = $data['username'] ?? null;
    
    // 인증 객체 생성
    $auth = new Auth();
    
    // 사용자 등록
    $result = $auth->register($email, $password, $username);
    $userId = $result['userId'];
    $verificationToken = $result['verificationToken'];
    
    // 이메일 발송
    $emailService = new EmailService();
    $emailSent = $emailService->sendVerificationEmail($email, $username, $verificationToken);
    
    if (!$emailSent) {
        writeLog("Failed to send verification email to: $email", 'warning');
    }
    
    successResponse([
        'userId' => $userId,
        'email' => $email,
        'emailSent' => $emailSent,
        'message' => '회원가입이 완료되었습니다. 이메일을 확인하여 인증을 완료해주세요.'
    ], '회원가입 성공');
    
} catch (Exception $e) {
    writeLog('Registration error: ' . $e->getMessage(), 'error');
    errorResponse($e->getMessage(), 400);
}
