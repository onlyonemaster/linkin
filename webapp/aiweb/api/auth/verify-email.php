<?php
/**
 * 이메일 인증 API
 * GET /api/auth/verify-email.php?token=xxx
 */

header('Content-Type: application/json; charset=utf-8');

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/email.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
        errorResponse('GET 요청만 허용됩니다', 405);
    }
    
    $token = $_GET['token'] ?? '';
    
    if (empty($token)) {
        errorResponse('인증 토큰이 필요합니다', 400);
    }
    
    // 인증 처리
    $auth = new Auth();
    $result = $auth->verifyEmail($token);
    
    // 환영 이메일 발송
    $emailService = new EmailService();
    $emailService->sendWelcomeEmail($result['email'], $result['username']);
    
    // 브라우저로 응답 (리다이렉트 또는 JSON)
    if (isset($_GET['format']) && $_GET['format'] === 'json') {
        successResponse([
            'userId' => $result['userId'],
            'email' => $result['email']
        ], '이메일 인증이 완료되었습니다');
    } else {
        // HTML 응답 (사용자 친화적)
        ?>
        <!DOCTYPE html>
        <html lang="ko">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>이메일 인증 완료 - AI Pin & Fit</title>
            <style>
                body {
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    min-height: 100vh;
                    margin: 0;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                }
                .container {
                    background: white;
                    padding: 40px;
                    border-radius: 15px;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                    text-align: center;
                    max-width: 500px;
                }
                .success-icon {
                    font-size: 64px;
                    margin-bottom: 20px;
                }
                h1 {
                    color: #667eea;
                    margin-bottom: 10px;
                }
                p {
                    color: #666;
                    line-height: 1.6;
                }
                .btn {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 12px 30px;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    color: white;
                    text-decoration: none;
                    border-radius: 50px;
                    font-weight: 600;
                }
                .btn:hover {
                    opacity: 0.9;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="success-icon">✅</div>
                <h1>이메일 인증 완료!</h1>
                <p><strong><?php echo htmlspecialchars($result['email']); ?></strong></p>
                <p>이메일 인증이 성공적으로 완료되었습니다.<br>이제 AI Pin & Fit 브라우저의 모든 기능을 사용할 수 있습니다.</p>
                <a href="https://aiweb.kiam.kr" class="btn">홈페이지로 이동</a>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
    
} catch (Exception $e) {
    writeLog('Email verification error: ' . $e->getMessage(), 'error');
    
    // HTML 에러 응답
    if (!isset($_GET['format']) || $_GET['format'] !== 'json') {
        ?>
        <!DOCTYPE html>
        <html lang="ko">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>인증 실패 - AI Pin & Fit</title>
            <style>
                body {
                    font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    min-height: 100vh;
                    margin: 0;
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                }
                .container {
                    background: white;
                    padding: 40px;
                    border-radius: 15px;
                    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
                    text-align: center;
                    max-width: 500px;
                }
                .error-icon {
                    font-size: 64px;
                    margin-bottom: 20px;
                }
                h1 {
                    color: #ef4444;
                    margin-bottom: 10px;
                }
                p {
                    color: #666;
                    line-height: 1.6;
                }
                .btn {
                    display: inline-block;
                    margin-top: 20px;
                    padding: 12px 30px;
                    background: #667eea;
                    color: white;
                    text-decoration: none;
                    border-radius: 50px;
                    font-weight: 600;
                }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="error-icon">❌</div>
                <h1>인증 실패</h1>
                <p><?php echo htmlspecialchars($e->getMessage()); ?></p>
                <a href="https://aiweb.kiam.kr" class="btn">홈페이지로 이동</a>
            </div>
        </body>
        </html>
        <?php
        exit;
    }
    
    errorResponse($e->getMessage(), 400);
}
