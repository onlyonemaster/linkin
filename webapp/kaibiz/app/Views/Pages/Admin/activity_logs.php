<?php
/**
 * 관리자 활동 로그 페이지
 */
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="K-AIBA 관리 시스템">
    <title><?= htmlspecialchars($pageTitle ?? '관리자') ?> | K-AIBA Admin</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <!-- Pretendard Font -->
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
        }
        
        .admin-sidebar .nav-link:hover,
        .admin-sidebar .nav-link.active {
            background: rgba(255, 193, 7, 0.1);
            color: var(--admin-primary);
        }
        
        .admin-content {
            padding: 30px;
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
        
        .badge-action {
            font-size: 0.75rem;
            padding: 0.35em 0.65em;
        }
    </style>
</head>
<body>
    <!-- Admin Navbar -->
    <nav class="navbar admin-navbar">
        <div class="container-fluid">
            <a class="navbar-brand" href="/admin">
                <i class="bi bi-shield-lock-fill"></i> K-AIBA Admin
            </a>
            <div class="d-flex align-items-center">
                <span class="text-white me-3">
                    <i class="bi bi-person-circle"></i> <?= htmlspecialchars($currentUser['username'] ?? 'Admin') ?>
                </span>
                <div class="dropdown">
                    <button class="btn btn-warning dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="bi bi-gear-fill"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="/admin"><i class="bi bi-speedometer2"></i> 대시보드</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/admin/logout"><i class="bi bi-box-arrow-right"></i> 로그아웃</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 admin-sidebar p-3">
                <nav class="nav flex-column">
                    <a class="nav-link" href="/admin">
                        <i class="bi bi-speedometer2"></i> 대시보드
                    </a>
                    <a class="nav-link" href="/admin/members">
                        <i class="bi bi-people"></i> 회원 관리
                    </a>
                    <a class="nav-link" href="/admin/policy-projects">
                        <i class="bi bi-file-earmark-text"></i> 정책사업
                    </a>
                    <a class="nav-link" href="/admin/business-projects">
                        <i class="bi bi-briefcase"></i> 비즈니스
                    </a>
                    <a class="nav-link" href="/admin/ai/logs">
                        <i class="bi bi-robot"></i> AI 로그
                    </a>
                    <a class="nav-link" href="/admin/ai/cost">
                        <i class="bi bi-currency-dollar"></i> AI 비용
                    </a>
                    <a class="nav-link active" href="/admin/activity-logs">
                        <i class="bi bi-clock-history"></i> 활동 로그
                    </a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 admin-content">
                <h2 class="mb-4">
                    <i class="bi bi-clock-history text-warning"></i> <?= htmlspecialchars($pageTitle ?? '활동 로그') ?>
                </h2>

                <!-- 로그 목록 -->
                <div class="card admin-table">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="bi bi-list"></i> 최근 활동 (최대 100개)
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <?php if (empty($logs)): ?>
                            <div class="alert alert-info m-3">
                                <i class="bi bi-info-circle"></i> 활동 로그가 없습니다.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-dark table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>시간</th>
                                            <th>관리자</th>
                                            <th>작업</th>
                                            <th>대상</th>
                                            <th>설명</th>
                                            <th>IP</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($logs as $log): ?>
                                            <tr>
                                                <td>
                                                    <small><?= date('Y-m-d H:i:s', strtotime($log['created_at'])) ?></small>
                                                </td>
                                                <td>
                                                    <strong><?= htmlspecialchars($log['admin_name'] ?? 'Unknown') ?></strong>
                                                </td>
                                                <td>
                                                    <?php
                                                    $actionBadge = [
                                                        'admin_login' => 'success',
                                                        'admin_logout' => 'secondary',
                                                        'update_user_status' => 'warning',
                                                        'view_member' => 'info',
                                                    ];
                                                    $badge = $actionBadge[$log['action']] ?? 'primary';
                                                    ?>
                                                    <span class="badge bg-<?= $badge ?> badge-action">
                                                        <?= htmlspecialchars($log['action']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if ($log['target_type'] && $log['target_id']): ?>
                                                        <?= htmlspecialchars($log['target_type']) ?> #<?= $log['target_id'] ?>
                                                    <?php else: ?>
                                                        <span class="text-muted">-</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td><?= htmlspecialchars($log['description'] ?? '') ?></td>
                                                <td>
                                                    <small class="text-muted"><?= htmlspecialchars($log['ip_address'] ?? '-') ?></small>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
