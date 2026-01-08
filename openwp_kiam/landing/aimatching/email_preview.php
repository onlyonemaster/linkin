<?php
/**
 * 관리자용 이메일 미리보기 및 복사 기능
 */

require_once 'config.php';

// 관리자 인증
session_start();
$admin_password = ADMIN_PASSWORD;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_password'])) {
    if ($_POST['admin_password'] === $admin_password) {
        $_SESSION['admin_authenticated'] = true;
    } else {
        $error = '비밀번호가 올바르지 않습니다.';
    }
}

$is_authenticated = isset($_SESSION['admin_authenticated']) && $_SESSION['admin_authenticated'] === true;

// 신청자 ID로 이메일 내용 생성
$applicant = null;
$email_content = '';

if ($is_authenticated && isset($_GET['id'])) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare("SELECT * FROM wp_aimatching_applicants WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $applicant = $stmt->fetch();
    
    if ($applicant) {
        // 세미나 날짜 포맷팅
        $seminar_date_formatted = '';
        if ($applicant['seminar_date'] === '2025-12-19') {
            $seminar_date_formatted = '2025년 12월 19일(금) 19:00-22:00 (1회차)';
        } elseif ($applicant['seminar_date'] === '2025-12-26') {
            $seminar_date_formatted = '2025년 12월 26일(금) 19:00-22:00 (2회차)';
        }
        
        $title_suffix = ($applicant['position'] === '대표이사') ? ' 대표님' : ' 님';
        
        // 이메일 제목
        $email_subject = '[AI코딩 매칭세미나] 신청이 완료되었습니다';
        
        // 이메일 본문
        $email_content = <<<TEXT
안녕하세요, {$applicant['name']}{$title_suffix}

AI코딩 매칭세미나 신청이 정상적으로 완료되었습니다.

━━━━━━━━━━━━━━━━━━━━━━━━━━
📅 세미나 정보
━━━━━━━━━━━━━━━━━━━━━━━━━━

📅 일시: {$seminar_date_formatted}
📍 장소: 서울 강남구 선정릉역 2번출구 
        서울벤처대학원대학교 202호
💰 참가비: 무료

━━━━━━━━━━━━━━━━━━━━━━━━━━
📋 신청 정보
━━━━━━━━━━━━━━━━━━━━━━━━━━

• 이름: {$applicant['name']}
• 회사: {$applicant['company']}
• 직책: {$applicant['position']}
• 참여 방식: {$applicant['participation_method']}

━━━━━━━━━━━━━━━━━━━━━━━━━━
💡 참여 안내
━━━━━━━━━━━━━━━━━━━━━━━━━━

• 세미나 시작 10분 전까지 입장해주세요
• 현장 참여자: 명함을 준비해주시면 더욱 좋습니다
• 화상 참여자: 세미나 당일 링크를 별도로 발송해드립니다

세미나 당일 뵙겠습니다! 🚀

━━━━━━━━━━━━━━━━━━━━━━━━━━
📞 문의처
━━━━━━━━━━━━━━━━━━━━━━━━━━

주최: 서울벤처대학원대학교
이메일: 1pageboook@naver.com
전화: 010-5806-3050
TEXT;
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>이메일 미리보기 - AI코딩 매칭세미나</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Noto Sans KR', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px;
        }
        
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }
        
        .header {
            background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%);
            padding: 30px;
            text-align: center;
            color: white;
        }
        
        .header h1 {
            font-size: 28px;
            margin-bottom: 10px;
        }
        
        .content {
            padding: 40px;
        }
        
        .login-form {
            max-width: 400px;
            margin: 0 auto;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
        }
        
        .form-input {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 16px;
            transition: border-color 0.3s;
        }
        
        .form-input:focus {
            outline: none;
            border-color: #8B5CF6;
        }
        
        .btn {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s;
        }
        
        .btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-secondary {
            background: #6b7280;
            margin-left: 10px;
        }
        
        .applicant-info {
            background: #f3f4f6;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
        }
        
        .applicant-info h2 {
            color: #8B5CF6;
            margin-bottom: 15px;
            font-size: 20px;
        }
        
        .info-row {
            display: flex;
            padding: 8px 0;
            border-bottom: 1px solid #e5e7eb;
        }
        
        .info-row:last-child {
            border-bottom: none;
        }
        
        .info-label {
            font-weight: 600;
            color: #6b7280;
            width: 100px;
        }
        
        .info-value {
            color: #1f2937;
        }
        
        .email-preview {
            background: #fafafa;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 20px;
            position: relative;
        }
        
        .email-subject {
            background: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            border: 2px solid #8B5CF6;
        }
        
        .email-subject strong {
            color: #8B5CF6;
            display: block;
            margin-bottom: 8px;
        }
        
        .email-body {
            background: white;
            padding: 30px;
            border-radius: 8px;
            white-space: pre-wrap;
            font-family: monospace;
            font-size: 14px;
            line-height: 1.8;
            max-height: 500px;
            overflow-y: auto;
        }
        
        .copy-buttons {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }
        
        .success-message {
            background: #10b981;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            display: none;
        }
        
        .error-message {
            background: #ef4444;
            color: white;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: #8B5CF6;
            text-decoration: none;
            font-weight: 600;
        }
        
        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📧 이메일 미리보기</h1>
            <p>AI코딩 매칭세미나</p>
        </div>
        
        <div class="content">
            <?php if (!$is_authenticated): ?>
                <div class="login-form">
                    <h2 style="margin-bottom: 20px; color: #1f2937;">관리자 인증</h2>
                    <?php if (isset($error)): ?>
                        <div class="error-message"><?php echo $error; ?></div>
                    <?php endif; ?>
                    <form method="POST">
                        <div class="form-group">
                            <label class="form-label">비밀번호</label>
                            <input type="password" name="admin_password" class="form-input" required autofocus>
                        </div>
                        <button type="submit" class="btn">로그인</button>
                    </form>
                    <a href="admin_login.php" class="back-link">← 관리자 페이지로 돌아가기</a>
                </div>
            <?php elseif ($applicant): ?>
                <div id="successMessage" class="success-message">
                    ✅ 클립보드에 복사되었습니다!
                </div>
                
                <div class="applicant-info">
                    <h2>📋 신청자 정보</h2>
                    <div class="info-row">
                        <span class="info-label">이름:</span>
                        <span class="info-value"><?php echo htmlspecialchars($applicant['name']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">이메일:</span>
                        <span class="info-value"><strong><?php echo htmlspecialchars($applicant['email']); ?></strong></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">회사:</span>
                        <span class="info-value"><?php echo htmlspecialchars($applicant['company']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">직책:</span>
                        <span class="info-value"><?php echo htmlspecialchars($applicant['position']); ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">참여 방식:</span>
                        <span class="info-value"><?php echo htmlspecialchars($applicant['participation_method']); ?></span>
                    </div>
                </div>
                
                <div class="email-preview">
                    <div class="email-subject">
                        <strong>제목:</strong>
                        <span id="emailSubject"><?php echo $email_subject; ?></span>
                    </div>
                    
                    <div class="email-body" id="emailBody"><?php echo htmlspecialchars($email_content); ?></div>
                    
                    <div class="copy-buttons">
                        <button class="btn" onclick="copySubject()">📋 제목 복사</button>
                        <button class="btn" onclick="copyBody()">📋 본문 복사</button>
                        <button class="btn" onclick="copyAll()">📋 제목+본문 모두 복사</button>
                    </div>
                </div>
                
                <a href="admin_login.php" class="back-link">← 관리자 페이지로 돌아가기</a>
            <?php else: ?>
                <div class="error-message">신청자를 찾을 수 없습니다.</div>
                <a href="admin_login.php" class="back-link">← 관리자 페이지로 돌아가기</a>
            <?php endif; ?>
        </div>
    </div>
    
    <script>
        function showSuccess() {
            const message = document.getElementById('successMessage');
            message.style.display = 'block';
            setTimeout(() => {
                message.style.display = 'none';
            }, 3000);
        }
        
        function copySubject() {
            const subject = document.getElementById('emailSubject').textContent;
            navigator.clipboard.writeText(subject).then(() => {
                showSuccess();
            });
        }
        
        function copyBody() {
            const body = document.getElementById('emailBody').textContent;
            navigator.clipboard.writeText(body).then(() => {
                showSuccess();
            });
        }
        
        function copyAll() {
            const subject = document.getElementById('emailSubject').textContent;
            const body = document.getElementById('emailBody').textContent;
            const all = subject + '\n\n' + body;
            navigator.clipboard.writeText(all).then(() => {
                showSuccess();
            });
        }
    </script>
</body>
</html>
