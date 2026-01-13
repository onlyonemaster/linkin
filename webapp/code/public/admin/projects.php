<?php
/**
 * OnlyCode Projects Page
 * 프로젝트 관리 페이지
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

$user_name = $_SESSION['name'] ?? 'User';
$user_role = $_SESSION['role'] ?? 'user';

// 프로젝트 목록 조회
$stmt = $db->query("SELECT project_id, name, description, status, created_at, updated_at FROM projects ORDER BY created_at DESC");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>프로젝트 - OnlyCode</title>
    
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
        
        /* Sidebar (동일) */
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
        
        .project-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
            margin-bottom: 20px;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        
        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }
        
        .btn-create {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 30px;
            border-radius: 10px;
            font-weight: 600;
            transition: transform 0.2s;
        }
        
        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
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
            <li><a href="projects.php" class="active"><i class="fas fa-folder"></i> 프로젝트</a></li>
            <li><a href="agents.php"><i class="fas fa-robot"></i> AI 에이전트</a></li>
            <li><a href="code.php"><i class="fas fa-code"></i> 코드 생성</a></li>
            <li><a href="memory.php"><i class="fas fa-brain"></i> 메모리</a></li>
            <li><a href="settings.php"><i class="fas fa-cog"></i> 설정</a></li>
            <li><a href="logout.php"><i class="fas fa-sign-out-alt"></i> 로그아웃</a></li>
        </ul>
    </div>
    
    <!-- Header -->
    <div class="header">
        <h5>프로젝트 관리</h5>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">프로젝트 목록</h4>
                <p class="text-muted mb-0">총 <?= count($projects) ?>개의 프로젝트</p>
            </div>
            <button class="btn btn-create" data-bs-toggle="modal" data-bs-target="#createProjectModal">
                <i class="fas fa-plus me-2"></i>새 프로젝트
            </button>
        </div>
        
        <?php if (empty($projects)): ?>
            <div class="text-center py-5">
                <i class="fas fa-folder-open fa-5x text-muted mb-4" style="opacity: 0.3;"></i>
                <h5>프로젝트가 없습니다</h5>
                <p class="text-muted">새 프로젝트 버튼을 클릭하여 프로젝트를 생성하세요</p>
            </div>
        <?php else: ?>
            <div class="row">
                <?php foreach ($projects as $project): ?>
                    <div class="col-md-6 col-lg-4 mb-4">
                        <div class="project-card">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h5 class="mb-0"><?= htmlspecialchars($project['name']) ?></h5>
                                <span class="badge bg-<?= $project['status'] === 'active' ? 'success' : ($project['status'] === 'completed' ? 'info' : 'secondary') ?>">
                                    <?= htmlspecialchars($project['status']) ?>
                                </span>
                            </div>
                            
                            <p class="text-muted mb-3">
                                <?= htmlspecialchars(substr($project['description'] ?? '설명 없음', 0, 100)) ?>
                                <?= strlen($project['description'] ?? '') > 100 ? '...' : '' ?>
                            </p>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>
                                    <?= date('Y-m-d H:i', strtotime($project['created_at'])) ?>
                                </small>
                                <a href="project_detail.php?id=<?= htmlspecialchars($project['project_id']) ?>" class="btn btn-sm btn-outline-primary">
                                    상세보기 <i class="fas fa-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
    
    <!-- Create Project Modal -->
    <div class="modal fade" id="createProjectModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content" style="border-radius: 15px; border: none;">
                <div class="modal-header" style="border-bottom: 1px solid #e9ecef;">
                    <h5 class="modal-title"><i class="fas fa-plus-circle me-2"></i>새 프로젝트 생성</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="../../index.php" method="POST" id="createProjectForm">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="projectName" class="form-label">프로젝트 이름 *</label>
                            <input type="text" class="form-control" id="projectName" name="name" required>
                        </div>
                        <div class="mb-3">
                            <label for="projectDescription" class="form-label">설명</label>
                            <textarea class="form-control" id="projectDescription" name="description" rows="3"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="projectLanguage" class="form-label">언어</label>
                            <select class="form-select" id="projectLanguage" name="language">
                                <option value="php">PHP</option>
                                <option value="python">Python</option>
                                <option value="javascript">JavaScript</option>
                                <option value="java">Java</option>
                                <option value="go">Go</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer" style="border-top: 1px solid #e9ecef;">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">취소</button>
                        <button type="submit" class="btn btn-create">생성</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // 프로젝트 생성 폼 제출
        document.getElementById('createProjectForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = {
                name: document.getElementById('projectName').value,
                description: document.getElementById('projectDescription').value,
                config: {
                    language: document.getElementById('projectLanguage').value
                }
            };
            
            try {
                const response = await fetch('/api/v1/projects', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('프로젝트가 생성되었습니다!');
                    location.reload();
                } else {
                    alert('프로젝트 생성 실패: ' + (result.error || '알 수 없는 오류'));
                }
            } catch (error) {
                alert('프로젝트 생성 중 오류가 발생했습니다: ' + error.message);
            }
        });
    </script>
</body>
</html>
