<!DOCTYPE html>
<html lang="ko" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $pageDescription ?? 'K-AIBA 관리 시스템' ?>">
    <title><?= $pageTitle ?? '관리자' ?> | K-AIBA Admin</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
    
    <!-- Bootstrap 5.3 CSS (Dark Theme) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <!-- Google Fonts: Pretendard -->
    <link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css" />
    
    <style>
        :root {
            --admin-primary: #ffc107;
            --admin-secondary: #6c757d;
            --admin-dark: #212529;
            --admin-light: #343a40;
        }
        
        body {
            font-family: 'Pretendard', -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
            background: var(--admin-dark);
            color: #fff;
        }
        
        .admin-navbar {
            background: var(--admin-light);
            border-bottom: 3px solid var(--admin-primary);
        }
        
        .admin-navbar .navbar-brand {
            color: var(--admin-primary) !important;
            font-weight: 700;
        }
        
        .admin-sidebar {
            background: var(--admin-light);
            min-height: calc(100vh - 60px);
            border-right: 1px solid rgba(255, 193, 7, 0.2);
        }
        
        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 5px;
            font-size: 1rem;
            font-weight: 500;
        }
        
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(255, 193, 7, 0.1);
            color: var(--admin-primary);
        }
        
        .admin-sidebar .nav-link i {
            width: 20px;
            margin-right: 8px;
        }
        
        .admin-sidebar .nav-link.ps-4 {
            font-size: 0.95rem;
            font-weight: 400;
        }
        
        .admin-content {
            padding: 30px;
        }
        
        .stat-card {
            background: var(--admin-light);
            border-left: 4px solid var(--admin-primary);
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
        }
        
        .stat-card h3 {
            font-size: 2rem;
            color: var(--admin-primary);
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0;
        }
        
        .admin-table {
            background: var(--admin-light);
            border-radius: 8px;
        }
        
        .admin-table th {
            background: rgba(255, 193, 7, 0.1);
            color: var(--admin-primary);
            border-bottom: 2px solid var(--admin-primary);
        }
    </style>
</head>
<body>
    <!-- Admin Navbar -->
    <nav class="navbar navbar-expand-lg admin-navbar sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand" href="/admin">
                <i class="bi bi-shield-lock-fill"></i> K-AIBA Admin
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="adminNavbar">
                <ul class="navbar-nav ms-auto">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i>
                                <?= htmlspecialchars($_SESSION['username'] ?? 'Admin') ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/"><i class="bi bi-house"></i> 사이트 홈</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger" href="/admin/logout"><i class="bi bi-box-arrow-right"></i> 로그아웃</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/admin/login">
                                <i class="bi bi-box-arrow-in-right"></i> 로그인
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar (if logged in) -->
            <?php if (isset($_SESSION['user_id'])): 
                // 권한 체크 헬퍼 함수
                $db = new \App\Services\Core\Database();
                $user = $db->table('users')->where('id', $_SESSION['user_id'])->first();
                
                $hasPermission = function($permission) use ($user) {
                    if (!$user) return false;
                    if ($user['role'] === 'super_admin') return true;
                    if ($permission === 'admin_access') return in_array($user['role'], ['admin', 'super_admin']);
                    
                    $permissions = json_decode($user['permissions'] ?? '{}', true);
                    if ($user['role'] === 'admin' && empty($permissions)) {
                        return $permission !== 'system_settings';
                    }
                    
                    return $permissions[$permission] ?? false;
                };
            ?>
                <div class="col-md-2 admin-sidebar p-3">
                    <nav class="nav flex-column">
                        <?php if ($hasPermission('dashboard')): ?>
                        <a class="nav-link active" href="/admin">
                            <i class="bi bi-speedometer2"></i> 대시보드
                        </a>
                        <?php endif; ?>
                        
                        <?php if ($hasPermission('members')): ?>
                        <a class="nav-link" href="/admin/members">
                            <i class="bi bi-people"></i> 회원 관리
                        </a>
                        <?php endif; ?>
                        
                        <?php if ($hasPermission('projects')): ?>
                        <a class="nav-link" href="/admin/projects">
                            <i class="bi bi-folder"></i> 프로젝트 관리
                        </a>
                        <?php endif; ?>
                        
                        <?php if ($hasPermission('dashboard')): ?>
                        <a class="nav-link" href="/admin/payments">
                            <i class="bi bi-credit-card"></i> 결제 관리
                        </a>
                        <a class="nav-link" href="/admin/settlements">
                            <i class="bi bi-cash-stack"></i> 정산 관리
                        </a>
                        <?php endif; ?>
                        
                        <?php if ($hasPermission('ceo_club') || $hasPermission('policy_sources') || $hasPermission('dashboard')): ?>
                        <hr class="my-2" style="border-color: rgba(255,193,7,0.2);">
                        <?php endif; ?>
                        
                        <!-- CEO 클럽 관리 -->
                        <?php if ($hasPermission('ceo_club')): ?>
                        <a class="nav-link d-flex justify-content-between align-items-center" 
                           data-bs-toggle="collapse" href="#ceoClubMenu" role="button" aria-expanded="false">
                            <span><i class="bi bi-trophy-fill"></i> CEO 클럽 관리</span>
                            <i class="bi bi-chevron-down"></i>
                        </a>
                        <div class="collapse" id="ceoClubMenu">
                            <a class="nav-link ps-4" href="/admin/ceo-club">
                                <i class="bi bi-speedometer2"></i> CEO 클럽 대시보드
                            </a>
                            <a class="nav-link ps-4" href="/admin/ceo-club/applications">
                                <i class="bi bi-file-earmark-check"></i> 신청 관리
                            </a>
                            <a class="nav-link ps-4" href="/admin/ceo-club/members">
                                <i class="bi bi-people"></i> 회원 관리
                            </a>
                            <a class="nav-link ps-4" href="/admin/ceo-club/documents">
                                <i class="bi bi-file-pdf"></i> 문서 관리
                            </a>
                            <a class="nav-link ps-4" href="/admin/ceo-club/briefings">
                                <i class="bi bi-newspaper"></i> 브리핑 관리
                            </a>
                            <a class="nav-link ps-4" href="/admin/ceo-club/statistics">
                                <i class="bi bi-bar-chart"></i> 통계 분석
                            </a>
                        </div>
                        <hr class="my-2" style="border-color: rgba(255,193,7,0.2);">
                        <?php endif; ?>
                        
                        <!-- AI 시스템 -->
                        <?php if ($hasPermission('dashboard')): ?>
                        <a class="nav-link d-flex justify-content-between align-items-center" 
                           data-bs-toggle="collapse" href="#aiSystemMenu" role="button" aria-expanded="false">
                            <span><i class="bi bi-robot"></i> AI 시스템</span>
                            <i class="bi bi-chevron-down"></i>
                        </a>
                        <div class="collapse" id="aiSystemMenu">
                            <a class="nav-link ps-4" href="/admin/ai/logs">
                                <i class="bi bi-file-text"></i> AI 로그
                            </a>
                            <a class="nav-link ps-4" href="/admin/ai/cost">
                                <i class="bi bi-currency-dollar"></i> AI 비용
                            </a>
                            <a class="nav-link ps-4" href="/admin/ai/prompts">
                                <i class="bi bi-chat-square-text"></i> AI 프롬프트
                            </a>
                        </div>
                        <hr class="my-2" style="border-color: rgba(255,193,7,0.2);">
                        <?php endif; ?>
                        
                        <!-- 자동 수집 시스템 -->
                        <?php if ($hasPermission('policy_sources')): ?>
                        <a class="nav-link d-flex justify-content-between align-items-center" 
                           data-bs-toggle="collapse" href="#collectionSystemMenu" role="button" aria-expanded="true">
                            <span><i class="bi bi-download"></i> 자동 수집 시스템</span>
                            <i class="bi bi-chevron-down"></i>
                        </a>
                        <div class="collapse show" id="collectionSystemMenu">
                            <a class="nav-link ps-4" href="/admin/policy-sources">
                                <i class="bi bi-link-45deg"></i> 정책 소스 관리
                            </a>
                            <?php if ($hasPermission('system_settings')): ?>
                            <a class="nav-link ps-4" href="/admin/system-settings">
                                <i class="bi bi-gear"></i> 시스템 설정
                            </a>
                            <?php endif; ?>
                            <?php if ($hasPermission('policy_collection')): ?>
                            <a class="nav-link ps-4" href="/admin/policy-collection">
                                <i class="bi bi-database"></i> 수집 데이터 관리
                            </a>
                            <a class="nav-link ps-4" href="/admin/policy-analysis">
                                <i class="bi bi-graph-up"></i> AI 분석 결과
                            </a>
                            <a class="nav-link ps-4" href="/admin/pinmatching">
                                <i class="bi bi-pin-map"></i> 핀매칭 관리
                            </a>
                            <a class="nav-link ps-4" href="/admin/collection-logs">
                                <i class="bi bi-clock-history"></i> 수집 로그
                            </a>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                    </nav>
                </div>
                <div class="col-md-10 admin-content">
                    <?= $content ?>
                </div>
            <?php else: ?>
                <div class="col-12">
                    <?= $content ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
