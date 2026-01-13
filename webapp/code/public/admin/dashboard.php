<?php
/**
 * OnlyCode Dashboard
 * 관리자 대시보드 메인 페이지
 */

session_start();

// 로그인 체크
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/../../src/Core/Application.php';

$app = new \OnlyCode\Core\Application();
$db = $app->getDatabase();

// 사용자 정보
$user_name = $_SESSION['name'] ?? 'User';
$user_role = $_SESSION['role'] ?? 'user';

// AI 에이전트 상태 조회
$stmt = $db->query("SELECT agent_id, role, capabilities, status FROM agents ORDER BY FIELD(role, 'orchestrator', 'planner', 'code', 'verifier', 'memory', 'generalist')");
$agents = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 프로젝트 통계
$stmt = $db->query("SELECT COUNT(*) as total FROM projects");
$total_projects = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $db->query("SELECT COUNT(*) as active FROM projects WHERE status = 'active'");
$active_projects = $stmt->fetch(PDO::FETCH_ASSOC)['active'];

$stmt = $db->query("SELECT COUNT(*) as completed FROM projects WHERE status = 'completed'");
$completed_projects = $stmt->fetch(PDO::FETCH_ASSOC)['completed'];

// 최근 프로젝트
$stmt = $db->query("SELECT project_id, name, status, created_at FROM projects ORDER BY created_at DESC LIMIT 5");
$recent_projects = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 에이전트 아이콘 매핑
$agent_icons = [
    'orchestrator' => 'fas fa-crown',
    'planner' => 'fas fa-sitemap',
    'code' => 'fas fa-code',
    'verifier' => 'fas fa-check-circle',
    'memory' => 'fas fa-brain',
    'generalist' => 'fas fa-users'
];

// 에이전트 색상 매핑
$agent_colors = [
    'orchestrator' => 'primary',
    'planner' => 'success',
    'code' => 'info',
    'verifier' => 'warning',
    'memory' => 'purple',
    'generalist' => 'secondary'
];
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>대시보드 - OnlyCode</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    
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
        
        .header h5 {
            margin: 0;
            font-weight: 600;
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
        
        /* Cards */
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .stat-card h3 {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: #6c757d;
            margin: 0;
            font-size: 0.9rem;
        }
        
        .agent-card {
            background: white;
            border-radius: 15px;
            padding: 20px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }
        
        .agent-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-right: 15px;
        }
        
        .bg-purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        
        .badge-status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .badge-active {
            background: #d4edda;
            color: #155724;
        }
        
        .table-recent {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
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
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> 대시보드</a></li>
            <li><a href="projects.php"><i class="fas fa-folder"></i> 프로젝트</a></li>
            <li><a href="agents.php"><i class="fas fa-robot"></i> AI 에이전트</a></li>
            <li><a href="code.php"><i class="fas fa-code"></i> 코드 생성</a></li>
            <li><a href="memory.php"><i class="fas fa-brain"></i> 메모리</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> 설정</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> 로그아웃</a></li>
        </ul>
    </div>
    
    <!-- Header -->
    <div class="header">
        <h5>대시보드</h5>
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
        <!-- 통계 카드 -->
        <div class="row mb-4">
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-primary"><?= $total_projects ?></h3>
                            <p>전체 프로젝트</p>
                        </div>
                        <i class="fas fa-folder fa-3x text-primary" style="opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-success"><?= $active_projects ?></h3>
                            <p>활성 프로젝트</p>
                        </div>
                        <i class="fas fa-play-circle fa-3x text-success" style="opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-3">
                <div class="stat-card">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h3 class="text-info"><?= $completed_projects ?></h3>
                            <p>완료 프로젝트</p>
                        </div>
                        <i class="fas fa-check-circle fa-3x text-info" style="opacity: 0.2;"></i>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- AI 에이전트 상태 -->
            <div class="col-md-6 mb-4">
                <div style="background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);">
                    <h5 class="mb-3"><i class="fas fa-robot me-2"></i>AI 에이전트 상태</h5>
                    <?php foreach ($agents as $agent): ?>
                        <div class="agent-card">
                            <div class="agent-icon bg-<?= $agent_colors[$agent['role']] ?? 'secondary' ?>">
                                <i class="<?= $agent_icons[$agent['role']] ?? 'fas fa-robot' ?>"></i>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <strong><?= ucfirst($agent['role']) ?></strong>
                                        <div style="font-size: 0.85rem; color: #6c757d;">
                                            <?= htmlspecialchars($agent['capabilities']) ?>
                                        </div>
                                    </div>
                                    <span class="badge-status badge-active">
                                        <?= $agent['status'] === 'active' ? '활성' : '비활성' ?>
                                    </span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            
            <!-- 최근 프로젝트 -->
            <div class="col-md-6 mb-4">
                <div class="table-recent">
                    <h5 class="mb-3"><i class="fas fa-history me-2"></i>최근 프로젝트</h5>
                    <?php if (empty($recent_projects)): ?>
                        <div class="text-center text-muted py-5">
                            <i class="fas fa-folder-open fa-3x mb-3" style="opacity: 0.3;"></i>
                            <p>아직 프로젝트가 없습니다</p>
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>프로젝트명</th>
                                        <th>상태</th>
                                        <th>생성일</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_projects as $project): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($project['name']) ?></td>
                                            <td>
                                                <span class="badge bg-<?= $project['status'] === 'active' ? 'success' : 'secondary' ?>">
                                                    <?= htmlspecialchars($project['status']) ?>
                                                </span>
                                            </td>
                                            <td><?= date('Y-m-d H:i', strtotime($project['created_at'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Protocol 0 플로우 -->
        <div class="row">
            <div class="col-12">
                <div style="background: white; border-radius: 15px; padding: 25px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);">
                    <h5 class="mb-4"><i class="fas fa-project-diagram me-2"></i>Protocol 0 워크플로우</h5>
                    <div class="d-flex flex-wrap justify-content-between">
                        <?php
                        $steps = [
                            ['icon' => 'fa-inbox', 'title' => 'RECEIVE', 'desc' => '요청 받기'],
                            ['icon' => 'fa-lightbulb', 'title' => 'UNDERSTAND', 'desc' => '분석'],
                            ['icon' => 'fa-sitemap', 'title' => 'PLAN', 'desc' => '계획'],
                            ['icon' => 'fa-code', 'title' => 'EXECUTE', 'desc' => '실행'],
                            ['icon' => 'fa-check-circle', 'title' => 'VERIFY', 'desc' => '검증'],
                            ['icon' => 'fa-users', 'title' => 'HANDOFF', 'desc' => '협업'],
                            ['icon' => 'fa-brain', 'title' => 'MEMORIZE', 'desc' => '기억'],
                            ['icon' => 'fa-flag-checkered', 'title' => 'REPORT', 'desc' => '완료']
                        ];
                        foreach ($steps as $index => $step):
                        ?>
                            <div class="text-center" style="flex: 1; min-width: 100px;">
                                <div style="width: 60px; height: 60px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-size: 1.5rem;">
                                    <i class="fas <?= $step['icon'] ?>"></i>
                                </div>
                                <div style="font-weight: 600; font-size: 0.9rem;"><?= $step['title'] ?></div>
                                <div style="font-size: 0.75rem; color: #6c757d;"><?= $step['desc'] ?></div>
                            </div>
                            <?php if ($index < count($steps) - 1): ?>
                                <div style="display: flex; align-items: center; padding: 0 10px;">
                                    <i class="fas fa-arrow-right text-muted"></i>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // 실시간 업데이트 (5초마다)
        setInterval(function() {
            // TODO: AJAX로 에이전트 상태 업데이트
        }, 5000);
    </script>
</body>
</html>
