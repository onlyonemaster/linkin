<?php
/**
 * 이메일 전송 클래스
 * PHPMailer를 사용한 이메일 발송
 */

require_once __DIR__ . '/config.php';

class EmailService {
    private $mailer;
    private $fromEmail;
    private $fromName;
    
    public function __construct() {
        $this->fromEmail = env('MAIL_FROM_ADDRESS', 'noreply@aiweb.kiam.kr');
        $this->fromName = env('MAIL_FROM_NAME', 'AI Pin & Fit Browser');
        
        // PHP 기본 mail() 함수 사용 (간단한 방식)
        // 프로덕션에서는 PHPMailer나 다른 SMTP 라이브러리 사용 권장
    }
    
    /**
     * 이메일 발송 (기본 mail 함수 사용)
     */
    public function send($to, $subject, $body, $isHtml = true) {
        $headers = [];
        $headers[] = "From: {$this->fromName} <{$this->fromEmail}>";
        $headers[] = "Reply-To: {$this->fromEmail}";
        $headers[] = "X-Mailer: PHP/" . phpversion();
        
        if ($isHtml) {
            $headers[] = "MIME-Version: 1.0";
            $headers[] = "Content-Type: text/html; charset=UTF-8";
        } else {
            $headers[] = "Content-Type: text/plain; charset=UTF-8";
        }
        
        $headersString = implode("\r\n", $headers);
        
        // 이메일 발송
        $success = mail($to, $subject, $body, $headersString);
        
        if ($success) {
            writeLog("Email sent to: $to, subject: $subject", 'info');
        } else {
            writeLog("Email failed to: $to, subject: $subject", 'error');
        }
        
        return $success;
    }
    
    /**
     * 이메일 인증 메일 발송
     */
    public function sendVerificationEmail($email, $username, $verificationToken) {
        $verificationUrl = BASE_URL . "/api/auth/verify-email.php?token=" . urlencode($verificationToken);
        
        $subject = "[AI Pin & Fit] 이메일 인증을 완료해주세요";
        
        $body = $this->getVerificationEmailTemplate($username, $verificationUrl);
        
        return $this->send($email, $subject, $body, true);
    }
    
    /**
     * 이메일 인증 템플릿
     */
    private function getVerificationEmailTemplate($username, $verificationUrl) {
        $displayName = $username ?: '회원';
        
        return <<<HTML
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .container {
            background: #f9fafb;
            border-radius: 10px;
            padding: 30px;
            margin: 20px 0;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 10px;
        }
        .content {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .btn {
            display: inline-block;
            padding: 14px 28px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 50px;
            font-weight: 600;
            margin: 20px 0;
            text-align: center;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            color: #6b7280;
            font-size: 14px;
        }
        .warning {
            background: #fef3c7;
            border-left: 4px solid #f59e0b;
            padding: 12px;
            margin: 20px 0;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">AI Pin & Fit 브라우저</div>
            <p>나를 대신해 세상과 일하는 디지털 분신</p>
        </div>
        
        <div class="content">
            <h2>안녕하세요, {$displayName}님! 👋</h2>
            
            <p>AI Pin & Fit 브라우저 회원가입을 환영합니다!</p>
            
            <p>아래 버튼을 클릭하여 이메일 인증을 완료해주세요.</p>
            
            <div style="text-align: center;">
                <a href="{$verificationUrl}" class="btn">이메일 인증하기</a>
            </div>
            
            <div class="warning">
                <strong>⚠️ 주의사항</strong><br>
                • 이 링크는 24시간 동안만 유효합니다.<br>
                • 본인이 가입하지 않았다면 이 메일을 무시하세요.
            </div>
            
            <p style="margin-top: 20px; font-size: 14px; color: #6b7280;">
                버튼이 작동하지 않는 경우, 아래 링크를 복사하여 브라우저에 직접 붙여넣으세요:<br>
                <a href="{$verificationUrl}" style="color: #667eea; word-break: break-all;">{$verificationUrl}</a>
            </p>
        </div>
        
        <div class="footer">
            <p>이 메일은 AI Pin & Fit 브라우저에서 자동으로 발송되었습니다.</p>
            <p>문의: dev@aiweb.kiam.kr</p>
        </div>
    </div>
</body>
</html>
HTML;
    }
    
    /**
     * 비밀번호 재설정 메일 발송
     */
    public function sendPasswordResetEmail($email, $username, $resetToken) {
        $resetUrl = BASE_URL . "/reset-password?token=" . urlencode($resetToken);
        
        $subject = "[AI Pin & Fit] 비밀번호 재설정 요청";
        
        $displayName = $username ?: '회원';
        
        $body = <<<HTML
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
        .btn { display: inline-block; padding: 14px 28px; background: #667eea; color: white; text-decoration: none; border-radius: 50px; }
    </style>
</head>
<body>
    <h2>비밀번호 재설정 요청</h2>
    <p>안녕하세요, {$displayName}님!</p>
    <p>비밀번호 재설정을 요청하셨습니다. 아래 버튼을 클릭하여 새 비밀번호를 설정하세요.</p>
    <p><a href="{$resetUrl}" class="btn">비밀번호 재설정하기</a></p>
    <p style="color: #666;">이 링크는 1시간 동안만 유효합니다.</p>
    <p style="font-size: 14px; color: #999;">본인이 요청하지 않았다면 이 메일을 무시하세요.</p>
</body>
</html>
HTML;
        
        return $this->send($email, $subject, $body, true);
    }
    
    /**
     * 환영 메일 발송 (인증 완료 후)
     */
    public function sendWelcomeEmail($email, $username) {
        $subject = "[AI Pin & Fit] 환영합니다! 🎉";
        
        $displayName = $username ?: '회원';
        
        $body = <<<HTML
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <style>
        body { font-family: sans-serif; max-width: 600px; margin: 0 auto; padding: 20px; }
        .feature { background: #f9fafb; padding: 15px; margin: 10px 0; border-radius: 8px; }
    </style>
</head>
<body>
    <h2>AI Pin & Fit 브라우저에 오신 것을 환영합니다! 🎉</h2>
    <p>안녕하세요, {$displayName}님!</p>
    <p>이메일 인증이 완료되었습니다. 이제 AI Pin & Fit 브라우저의 모든 기능을 사용할 수 있습니다.</p>
    
    <h3>주요 기능:</h3>
    <div class="feature">🎯 <strong>FIT 매칭</strong> - 당신에게 맞는 정보만 선별</div>
    <div class="feature">📍 <strong>PIN 매칭</strong> - 정확한 타이밍에 정확한 내용 전달</div>
    <div class="feature">🤖 <strong>AI 비서</strong> - 대화로 모든 작업 수행</div>
    <div class="feature">📊 <strong>대시보드</strong> - 모든 기록을 한눈에</div>
    
    <p style="margin-top: 20px;">
        <a href="https://aiweb.kiam.kr/downloads/" style="display: inline-block; padding: 12px 24px; background: #667eea; color: white; text-decoration: none; border-radius: 50px;">브라우저 다운로드</a>
    </p>
    
    <p style="color: #666; margin-top: 30px;">문의사항이 있으시면 dev@aiweb.kiam.kr로 연락주세요.</p>
</body>
</html>
HTML;
        
        return $this->send($email, $subject, $body, true);
    }
}
