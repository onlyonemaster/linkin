<?php
/**
 * OnlyCode Login Page
 * 관리자 및 사용자 로그인
 */

session_start();

// 이미 로그인된 경우 대시보드로 리다이렉트
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

// 에러 메시지
$error = '';

// 로그인 처리
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_once __DIR__ . '/../../src/Core/Application.php';
    
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        $error = '이메일과 비밀번호를 입력해주세요.';
    } else {
        try {
            $app = new \OnlyCode\Core\Application();
            $db = $app->getDatabase();
            
            // 사용자 조회
            $stmt = $db->prepare("SELECT user_id, email, password_hash, name, role, status FROM users WHERE email = ? AND status = 'active'");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            if ($user && password_verify($password, $user['password_hash'])) {
                // 로그인 성공
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['name'] = $user['name'];
                $_SESSION['role'] = $user['role'];
                
                // 마지막 로그인 시간 업데이트
                $stmt = $db->prepare("UPDATE users SET last_login_at = NOW() WHERE user_id = ?");
                $stmt->execute([$user['user_id']]);
                
                // 세션 저장 (user_sessions 테이블)
                $session_id = session_id();
                $stmt = $db->prepare("INSERT INTO user_sessions (session_id, user_id, ip_address, user_agent, expires_at) VALUES (?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))");
                $stmt->execute([
                    $session_id,
                    $user['user_id'],
                    $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
                    $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown'
                ]);
                
                header('Location: dashboard.php');
                exit;
            } else {
                $error = '이메일 또는 비밀번호가 올바르지 않습니다.';
            }
        } catch (Exception $e) {
            $error = '로그인 처리 중 오류가 발생했습니다: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>로그인 - OnlyCode</title>
    
    <!-- Bootstrap 5 CSS (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 (CDN) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            width: 100%;
            max-width: 900px;
            display: flex;
        }
        
        .login-left {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 40px;
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .login-left h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 20px;
        }
        
        .login-left p {
            font-size: 1.1rem;
            opacity: 0.9;
            line-height: 1.6;
        }
        
        .login-right {
            padding: 60px 40px;
            flex: 1;
        }
        
        .login-right h2 {
            font-size: 1.8rem;
            font-weight: 600;
            margin-bottom: 30px;
            color: #333;
        }
        
        .form-control {
            height: 50px;
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 0 20px;
            font-size: 1rem;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-login {
            height: 50px;
            border-radius: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .feature-icon {
            width: 60px;
            height: 60px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }
        
        .features {
            margin-top: 40px;
        }
        
        .feature-item {
            display: flex;
            align-items: start;
            margin-bottom: 20px;
        }
        
        .feature-item i {
            margin-right: 15px;
            font-size: 1.5rem;
            margin-top: 3px;
        }
        
        @media (max-width: 768px) {
            .login-container {
                flex-direction: column;
            }
            
            .login-left {
                padding: 40px 30px;
            }
            
            .login-right {
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- 왼쪽: 브랜딩 -->
        <div class="login-left">
            <div class="feature-icon">
                <i class="fas fa-code"></i>
            </div>
            <h1>OnlyCode</h1>
            <p>AI가 AI를 조직하여 코드를 만드는 혁신적인 플랫폼</p>
            
            <div class="features">
                <div class="feature-item">
                    <i class="fas fa-robot"></i>
                    <div>
                        <strong>Never Stuck</strong><br>
                        AI가 막히면 다른 AI에게 도움 요청
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-brain"></i>
                    <div>
                        <strong>영구 기억</strong><br>
                        모든 작업을 기억하고 학습합니다
                    </div>
                </div>
                <div class="feature-item">
                    <i class="fas fa-users"></i>
                    <div>
                        <strong>자동 협업</strong><br>
                        Orchestrator가 6개 AI 에이전트 조직
                    </div>
                </div>
            </div>
        </div>
        
        <!-- 오른쪽: 로그인 폼 -->
        <div class="login-right">
            <h2>로그인</h2>
            
            <?php if ($error): ?>
                <div class="alert alert-danger" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="mb-3">
                    <label for="email" class="form-label">이메일</label>
                    <input type="email" class="form-control" id="email" name="email" 
                           placeholder="admin@onlycode.kr" required autofocus>
                </div>
                
                <div class="mb-4">
                    <label for="password" class="form-label">비밀번호</label>
                    <input type="password" class="form-control" id="password" name="password" 
                           placeholder="비밀번호를 입력하세요" required>
                </div>
                
                <div class="d-grid">
                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt me-2"></i>
                        로그인
                    </button>
                </div>
            </form>
            
            <div class="mt-4 text-center text-muted">
                <small>
                    <i class="fas fa-info-circle me-1"></i>
                    테스트 계정: admin@onlycode.kr / OnlyCode2026!@
                </small>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap 5 JS (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
