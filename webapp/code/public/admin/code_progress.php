<?php
/**
 * OnlyCode - Code Generation Progress Page
 * AI 코드 생성 진행 상황 모니터링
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
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>코드 생성 중 - OnlyCode</title>
    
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
        
        .protocol-step {
            padding: 20px;
            border-radius: 12px;
            background: white;
            margin-bottom: 15px;
            transition: all 0.3s;
            border: 2px solid #e9ecef;
        }
        
        .protocol-step.active {
            border-color: #667eea;
            background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);
            transform: scale(1.02);
        }
        
        .protocol-step.completed {
            border-color: #28a745;
            background: rgba(40, 167, 69, 0.1);
        }
        
        .step-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: #e9ecef;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: #6c757d;
        }
        
        .step-icon.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            animation: pulse 2s infinite;
        }
        
        .step-icon.completed {
            background: #28a745;
            color: white;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .progress-bar-custom {
            height: 30px;
            border-radius: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width 0.5s;
        }
        
        .log-container {
            background: #1e1e1e;
            color: #d4d4d4;
            border-radius: 12px;
            padding: 20px;
            height: 400px;
            overflow-y: auto;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        
        .log-entry {
            margin-bottom: 8px;
            padding: 5px;
            border-left: 3px solid transparent;
            padding-left: 10px;
        }
        
        .log-entry.info {
            border-left-color: #667eea;
        }
        
        .log-entry.success {
            border-left-color: #28a745;
        }
        
        .log-entry.warning {
            border-left-color: #ffc107;
        }
        
        .log-entry.error {
            border-left-color: #dc3545;
        }
        
        .agent-badge {
            display: inline-block;
            padding: 3px 10px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-right: 8px;
        }
        
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid #f3f3f3;
            border-top: 3px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
        <h5><i class="fas fa-spinner fa-spin me-2"></i>AI 코드 생성 중...</h5>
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
        <!-- 전체 진행률 -->
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <h5 class="mb-1">전체 진행률</h5>
                        <p class="text-muted mb-0">Task ID: <?= htmlspecialchars($task_id) ?></p>
                    </div>
                    <div style="font-size: 2rem; font-weight: 700; color: #667eea;">
                        <span id="overallProgress">25</span>%
                    </div>
                </div>
                <div class="progress" style="height: 30px; border-radius: 15px;">
                    <div id="progressBar" class="progress-bar-custom" role="progressbar" style="width: 25%">
                    </div>
                </div>
                <div class="mt-3 text-center">
                    <small class="text-muted" id="currentStepText">Step 2/8: 요구사항 분석 중...</small>
                </div>
            </div>
        </div>
        
        <div class="row">
            <div class="col-lg-6">
                <!-- Protocol 0 단계 -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-4"><i class="fas fa-project-diagram me-2"></i>Protocol 0 단계</h5>
                        
                        <div class="protocol-step completed" id="step-receive">
                            <div class="d-flex align-items-center">
                                <div class="step-icon completed">
                                    <i class="fas fa-check"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">1. RECEIVE (요청 받기)</h6>
                                    <small class="text-muted">요청이 정상적으로 수신되었습니다</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="protocol-step active" id="step-understand">
                            <div class="d-flex align-items-center">
                                <div class="step-icon active">
                                    <div class="spinner"></div>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">2. UNDERSTAND (요구사항 분석)</h6>
                                    <small class="text-muted">AI가 요청을 이해하고 분석 중...</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="protocol-step" id="step-plan">
                            <div class="d-flex align-items-center">
                                <div class="step-icon">
                                    <i class="fas fa-sitemap"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">3. PLAN (작업 계획)</h6>
                                    <small class="text-muted">Planner Agent가 작업을 분해합니다</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="protocol-step" id="step-execute">
                            <div class="d-flex align-items-center">
                                <div class="step-icon">
                                    <i class="fas fa-code"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">4. EXECUTE (코드 생성)</h6>
                                    <small class="text-muted">Code Agent가 코드를 생성합니다</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="protocol-step" id="step-verify">
                            <div class="d-flex align-items-center">
                                <div class="step-icon">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">5. VERIFY (검증)</h6>
                                    <small class="text-muted">Verifier Agent가 코드를 검증합니다</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="protocol-step" id="step-handoff">
                            <div class="d-flex align-items-center">
                                <div class="step-icon">
                                    <i class="fas fa-users"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">6. HANDOFF (AI 협업)</h6>
                                    <small class="text-muted">필요시 Generalist Agent와 협업</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="protocol-step" id="step-memorize">
                            <div class="d-flex align-items-center">
                                <div class="step-icon">
                                    <i class="fas fa-brain"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">7. MEMORIZE (기억 저장)</h6>
                                    <small class="text-muted">Memory Agent가 작업을 기억합니다</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="protocol-step" id="step-report">
                            <div class="d-flex align-items-center">
                                <div class="step-icon">
                                    <i class="fas fa-flag-checkered"></i>
                                </div>
                                <div class="ms-3 flex-grow-1">
                                    <h6 class="mb-1">8. REPORT (완료 보고)</h6>
                                    <small class="text-muted">최종 결과를 보고합니다</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-6">
                <!-- 실시간 로그 -->
                <div class="card">
                    <div class="card-body">
                        <h5 class="mb-3"><i class="fas fa-terminal me-2"></i>실시간 작업 로그</h5>
                        <div class="log-container" id="logContainer">
                            <!-- 로그가 여기에 추가됩니다 -->
                        </div>
                        <div class="mt-3 text-end">
                            <button class="btn btn-sm btn-outline-secondary" onclick="clearLogs()">
                                <i class="fas fa-trash me-1"></i>로그 지우기
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // 시뮬레이션용 Protocol 0 단계
        const protocolSteps = [
            { id: 'receive', name: 'RECEIVE', duration: 1000 },
            { id: 'understand', name: 'UNDERSTAND', duration: 3000 },
            { id: 'plan', name: 'PLAN', duration: 4000 },
            { id: 'execute', name: 'EXECUTE', duration: 8000 },
            { id: 'verify', name: 'VERIFY', duration: 3000 },
            { id: 'handoff', name: 'HANDOFF', duration: 2000 },
            { id: 'memorize', name: 'MEMORIZE', duration: 2000 },
            { id: 'report', name: 'REPORT', duration: 1000 }
        ];
        
        let currentStep = 0;
        const totalSteps = protocolSteps.length;
        
        // 로그 추가 함수
        function addLog(message, type = 'info', agent = null) {
            const logContainer = document.getElementById('logContainer');
            const timestamp = new Date().toLocaleTimeString();
            
            let agentBadge = '';
            if (agent) {
                const agentColors = {
                    'Orchestrator': 'primary',
                    'Planner': 'success',
                    'Code': 'info',
                    'Verifier': 'warning',
                    'Memory': 'purple',
                    'Generalist': 'secondary'
                };
                agentBadge = `<span class="agent-badge bg-${agentColors[agent] || 'secondary'}">${agent}</span>`;
            }
            
            const logEntry = document.createElement('div');
            logEntry.className = `log-entry ${type}`;
            logEntry.innerHTML = `<span style="color: #888;">[${timestamp}]</span> ${agentBadge}${message}`;
            
            logContainer.appendChild(logEntry);
            logContainer.scrollTop = logContainer.scrollHeight;
        }
        
        // 로그 지우기
        function clearLogs() {
            document.getElementById('logContainer').innerHTML = '';
        }
        
        // 단계 업데이트 함수
        function updateStep(stepIndex) {
            if (stepIndex >= totalSteps) {
                // 완료
                document.getElementById('overallProgress').textContent = '100';
                document.getElementById('progressBar').style.width = '100%';
                document.getElementById('currentStepText').textContent = '코드 생성이 완료되었습니다!';
                
                addLog('✅ 코드 생성이 성공적으로 완료되었습니다!', 'success', 'Orchestrator');
                
                // 3초 후 결과 페이지로 이동
                setTimeout(() => {
                    window.location.href = 'code_result.php?task=<?= $task_id ?>';
                }, 3000);
                return;
            }
            
            const step = protocolSteps[stepIndex];
            const progress = Math.round(((stepIndex + 1) / totalSteps) * 100);
            
            // 진행률 업데이트
            document.getElementById('overallProgress').textContent = progress;
            document.getElementById('progressBar').style.width = progress + '%';
            document.getElementById('currentStepText').textContent = `Step ${stepIndex + 1}/${totalSteps}: ${step.name} 진행 중...`;
            
            // 이전 단계 완료 처리
            if (stepIndex > 0) {
                const prevStep = protocolSteps[stepIndex - 1];
                const prevElement = document.getElementById(`step-${prevStep.id}`);
                prevElement.classList.remove('active');
                prevElement.classList.add('completed');
                prevElement.querySelector('.step-icon').classList.remove('active');
                prevElement.querySelector('.step-icon').classList.add('completed');
                prevElement.querySelector('.step-icon').innerHTML = '<i class="fas fa-check"></i>';
            }
            
            // 현재 단계 활성화
            const currentElement = document.getElementById(`step-${step.id}`);
            currentElement.classList.add('active');
            currentElement.querySelector('.step-icon').classList.add('active');
            currentElement.querySelector('.step-icon').innerHTML = '<div class="spinner"></div>';
            
            // 로그 추가
            const agents = {
                'receive': 'Orchestrator',
                'understand': 'Orchestrator',
                'plan': 'Planner',
                'execute': 'Code',
                'verify': 'Verifier',
                'handoff': 'Generalist',
                'memorize': 'Memory',
                'report': 'Orchestrator'
            };
            
            addLog(`${step.name} 단계를 시작합니다...`, 'info', agents[step.id]);
            
            // 다음 단계로
            setTimeout(() => {
                addLog(`${step.name} 단계가 완료되었습니다.`, 'success', agents[step.id]);
                updateStep(stepIndex + 1);
            }, step.duration);
        }
        
        // 초기 로그
        addLog('🚀 코드 생성 작업을 시작합니다...', 'info', 'Orchestrator');
        addLog('📋 요청 내용을 분석하고 있습니다...', 'info', 'Orchestrator');
        
        // Protocol 0 시작
        setTimeout(() => {
            updateStep(0);
        }, 1000);
        
        // 추가 상세 로그 (시뮬레이션)
        setTimeout(() => {
            addLog('DeepSeek API에 연결 중...', 'info');
        }, 2000);
        
        setTimeout(() => {
            addLog('작업 분해를 시작합니다...', 'info', 'Planner');
        }, 5000);
        
        setTimeout(() => {
            addLog('3개의 하위 작업으로 분해되었습니다', 'success', 'Planner');
        }, 6000);
        
        setTimeout(() => {
            addLog('코드 생성을 시작합니다...', 'info', 'Code');
        }, 9000);
        
        setTimeout(() => {
            addLog('파일 1/3 생성 중: main.php', 'info', 'Code');
        }, 11000);
        
        setTimeout(() => {
            addLog('파일 2/3 생성 중: auth.php', 'info', 'Code');
        }, 13000);
        
        setTimeout(() => {
            addLog('파일 3/3 생성 중: config.php', 'info', 'Code');
        }, 15000);
        
        setTimeout(() => {
            addLog('코드 검증을 시작합니다...', 'info', 'Verifier');
        }, 17000);
        
        setTimeout(() => {
            addLog('✓ 문법 검사 통과', 'success', 'Verifier');
        }, 18000);
        
        setTimeout(() => {
            addLog('✓ 보안 검사 통과', 'success', 'Verifier');
        }, 19000);
        
        setTimeout(() => {
            addLog('작업 내용을 장기 기억에 저장합니다...', 'info', 'Memory');
        }, 20000);
    </script>
</body>
</html>
