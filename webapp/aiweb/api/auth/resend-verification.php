<?php
/**
 * 이메일 인증 재발송 API
 * POST /api/auth/resend-verification.php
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
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['email'])) {
        errorResponse('이메일은 필수입니다', 400);
    }
    
    $email = filter_var($data['email'], FILTER_VALIDATE_EMAIL);
    if (!$email) {
        errorResponse('유효하지 않은 이메일 형식입니다', 400);
    }
    
    // 인증 객체 생성
    $auth = new Auth();
    $result = $auth->resendVerificationEmail($email);
    
    // 이메일 발송
    $emailService = new EmailService();
    $emailSent = $emailService->sendVerificationEmail(
        $email, 
        $result['username'], 
        $result['verificationToken']
    );
    
    if (!$emailSent) {
        writeLog("Failed to resend verification email to: $email", 'warning');
    }
    
    successResponse([
        'email' => $email,
        'emailSent' => $emailSent
    ], '인증 이메일이 재발송되었습니다');
    
} catch (Exception $e) {
    writeLog('Resend verification error: ' . $e->getMessage(), 'error');
    errorResponse($e->getMessage(), 400);
}
