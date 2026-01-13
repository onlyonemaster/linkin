<?php
/**
 * OnlyCode - Code Generation Error Page
 * AI 코드 생성 실패 시 에러 표시 및 재시도
 */

session_start();

// 로그인 체크
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_name = $_SESSION['name'] ?? 'User';
$user_role = $_SESSION['role'] ?? 'user';
$task_id = $_GET['task'] ?? 'unknown';
$error_message = $_GET['error'] ?? 'An unknown error occurred';
$error_details = $_GET['details'] ?? '';
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>코드 생성 실패 - OnlyCode</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --sidebar-width: 250px;
            --header-height: 60px;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f8f9fa;
        }
        
        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 20px 0;
            z-index: 1000;
        }
        
        .sidebar-logo {
            padding: 0 20px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
            margin-bottom: 20px;
        }
        
        .sidebar-logo h4 {
            margin: 0;
            font-weight: 700;
        }
        
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .sidebar-menu li {
            margin-bottom: 5px;
        }
        
        .sidebar-menu a {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: white;
            text-decoration: none;
            transition: all 0.3s;
        }
        
        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.2);
        }
        
        .sidebar-menu i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        
        /* Header */
        .header {
            position: fixed;
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            height: var(--header-height);
            background: white;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 30px;
            z-index: 999;
        }
        
        .user-info {
            display: flex;
            align-items: center;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            margin-right: 10px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            margin-top: var(--header-height);
            padding: 30px;
        }
        
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
        }
        
        .error-banner {
            background: linear-gradient(135deg, #dc3545 0%, #c82333 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            text-align: center;
            margin-bottom: 30px;
        }
        
        .error-icon {
            font-size: 4rem;
            margin-bottom: 15px;
            animation: shake 0.5s;
        }
        
        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-10px); }
            75% { transform: translateX(10px); }
        }
        
        .error-details {
            background: #f8d7da;
            border: 1px solid #f5c6cb;
            border-radius: 12px;
            padding: 20px;
            margin-top: 20px;
            color: #721c24;
        }
        
        .solution-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }
        
        .btn-gradient {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
        }
        
        .btn-gradient:hover {
            background: linear-gradient(135deg, #5568d3 0%, #663b8e 100%);
            color: white;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-logo">
            <h4><i class="fas fa-code"></i> OnlyCode</h4>
        </div>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fas fa-home"></i> 대시보드</a></li>
            <li><a href="projects.php"><i class="fas fa-folder"></i> 프로젝트</a></li>
            <li><a href="agents.php"><i class="fas fa-robot"></i> AI 에이전트</a></li>
            <li><a href="code.php" class="active"><i class="fas fa-code"></i> 코드 생성</a></li>
            <li><a href="memory.php"><i class="fas fa-brain"></i> 메모리</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> 설정</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> 로그아웃</a></li>
        </ul>
    </div>
    
    <!-- Header -->
    <div class="header">
        <h5><i class="fas fa-exclamation-triangle text-danger me-2"></i>코드 생성 실패</h5>
        <div class="user-info">
            <div class="user-avatar">
                <?= strtoupper(substr($user_name, 0, 1)) ?>
            </div>
            <div>
                <div style="font-weight: 600;"><?= htmlspecialchars($user_name) ?></div>
                <div style="font-size: 0.85rem; color: #6c757d;">
                    <?= $user_role === 'admin' ? '관리자' : '사용자' ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Error Banner -->
        <div class="error-banner">
            <div class="error-icon">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <h2>코드 생성이 실패했습니다</h2>
            <p class="mb-0"><?= htmlspecialchars($error_message) ?></p>
        </div>
        
        <!-- Action Buttons -->
        <div class="card">
            <div class="card-body text-center">
                <h5 class="mb-4">다음 조치를 선택하세요</h5>
                <div class="d-flex justify-content-center gap-3">
                    <button class="btn btn-gradient btn-lg" onclick="retryGeneration()">
                        <i class="fas fa-redo me-2"></i>다시 시도
                    </button>
                    <button class="btn btn-warning btn-lg" onclick="requestAIHelp()">
                        <i class="fas fa-robot me-2"></i>AI 협업 요청
                    </button>
                    <button class="btn btn-secondary btn-lg" onclick="editRequest()">
                        <i class="fas fa-edit me-2"></i>요청 수정
                    </button>
                    <button class="btn btn-outline-secondary btn-lg" onclick="goBack()">
                        <i class="fas fa-arrow-left me-2"></i>돌아가기
                    </button>
                </div>
            </div>
        </div>
        
        <?php if ($error_details): ?>
        <!-- Error Details -->
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3"><i class="fas fa-info-circle me-2"></i>상세 에러 정보</h5>
                <div class="error-details">
                    <pre style="margin: 0; white-space: pre-wrap; word-wrap: break-word; font-size: 0.9rem;"><?= htmlspecialchars($error_details) ?></pre>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Possible Solutions -->
        <div class="card">
            <div class="card-body">
                <h5 class="mb-4"><i class="fas fa-lightbulb me-2"></i>해결 방법</h5>
                
                <div class="solution-card">
                    <h6><i class="fas fa-check-circle me-2 text-primary"></i>1. 요청 내용 명확히 하기</h6>
                    <p class="mb-0 text-muted">요구사항을 더 구체적이고 명확하게 작성해보세요. 예: "사용자 로그인 기능" → "이메일과 비밀번호를 사용한 사용자 로그인 기능, bcrypt 암호화 적용"</p>
                </div>
                
                <div class="solution-card">
                    <h6><i class="fas fa-check-circle me-2 text-primary"></i>2. 기술 스택 명시</h6>
                    <p class="mb-0 text-muted">사용할 프로그래밍 언어, 프레임워크, 라이브러리를 명확히 지정하세요.</p>
                </div>
                
                <div class="solution-card">
                    <h6><i class="fas fa-check-circle me-2 text-primary"></i>3. AI 협업 요청</h6>
                    <p class="mb-0 text-muted">복잡한 요청인 경우 Generalist Agent (Claude)와 협업하여 해결할 수 있습니다. "AI 협업 요청" 버튼을 클릭하세요.</p>
                </div>
                
                <div class="solution-card">
                    <h6><i class="fas fa-check-circle me-2 text-primary"></i>4. 작업 분해</h6>
                    <p class="mb-0 text-muted">큰 프로젝트는 여러 개의 작은 작업으로 나누어 단계별로 생성하세요.</p>
                </div>
                
                <div class="solution-card">
                    <h6><i class="fas fa-check-circle me-2 text-primary"></i>5. 참고 자료 제공</h6>
                    <p class="mb-0 text-muted">기존 코드나 샘플 파일을 첨부하면 AI가 더 정확하게 이해할 수 있습니다.</p>
                </div>
            </div>
        </div>
        
        <!-- Support Contact -->
        <div class="card">
            <div class="card-body">
                <h5 class="mb-3"><i class="fas fa-headset me-2"></i>추가 지원이 필요하신가요?</h5>
                <p>계속해서 문제가 발생한다면 관리자에게 문의하세요:</p>
                <ul>
                    <li>이메일: support@kiam.kr</li>
                    <li>Task ID: <?= htmlspecialchars($task_id) ?></li>
                    <li>발생 시간: <?= date('Y-m-d H:i:s') ?></li>
                </ul>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const taskId = '<?= $task_id ?>';
        
        // 다시 시도
        function retryGeneration() {
            if (confirm('같은 요청으로 다시 시도하시겠습니까?')) {
                // TODO: Phase 3에서 실제 재시도 API 호출
                window.location.href = 'code_progress.php?task=' + taskId + '&retry=1';
            }
        }
        
        // AI 협업 요청 (Never Stuck)
        function requestAIHelp() {
            if (confirm('Generalist Agent (Claude)에게 협업을 요청하시겠습니까?\n\n추가 비용이 발생할 수 있습니다.')) {
                // TODO: Phase 4에서 구현
                alert('AI 협업 기능은 Phase 4에서 구현됩니다.');
            }
        }
        
        // 요청 수정
        function editRequest() {
            window.location.href = 'code.php?task=' + taskId + '&edit=1';
        }
        
        // 돌아가기
        function goBack() {
            window.location.href = 'dashboard.php';
        }
    </script>
</body>
</html>
