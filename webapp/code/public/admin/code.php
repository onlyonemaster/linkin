<?php
/**
 * OnlyCode - Code Generation Page
 * AI를 통한 코드 생성 요청 페이지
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
$stmt = $db->query("SELECT project_id, name FROM projects WHERE status = 'active' ORDER BY name");
$projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>코드 생성 - OnlyCode</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- TinyMCE -->
    <script src="https://cdn.tiny.mce.com/1/tinymce/6/tinymce.min.js" referrerpolicy="origin"></script>
    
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
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #e9ecef;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px 25px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .btn-generate {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            color: white;
            padding: 12px 40px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: transform 0.2s;
        }
        
        .btn-generate:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.3);
            color: white;
        }
        
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            padding: 10px 15px;
        }
        
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .badge-tech {
            padding: 8px 15px;
            margin: 5px;
            border-radius: 20px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .badge-tech:hover {
            transform: scale(1.05);
        }
        
        .badge-tech.selected {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .info-box {
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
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
        <h5><i class="fas fa-magic me-2"></i>AI 코드 생성</h5>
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
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="fas fa-magic me-2"></i>코드 생성 요청</h5>
                    </div>
                    <div class="card-body">
                        <div class="info-box">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Protocol 0 자동화</strong><br>
                            요청을 입력하면 AI Orchestrator가 자동으로 작업을 분배하고,
                            Planner, Code Agent, Verifier가 협업하여 완벽한 코드를 생성합니다.
                        </div>
                        
                        <form id="codeGenerateForm">
                            <!-- 프로젝트 선택 -->
                            <div class="mb-4">
                                <label for="projectSelect" class="form-label">
                                    <i class="fas fa-folder me-1"></i>프로젝트 선택
                                </label>
                                <select class="form-select" id="projectSelect" name="project_id" required>
                                    <option value="">프로젝트를 선택하세요</option>
                                    <?php foreach ($projects as $project): ?>
                                        <option value="<?= htmlspecialchars($project['project_id']) ?>">
                                            <?= htmlspecialchars($project['name']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            
                            <!-- 요청 제목 -->
                            <div class="mb-4">
                                <label for="requestTitle" class="form-label">
                                    <i class="fas fa-heading me-1"></i>요청 제목
                                </label>
                                <input type="text" class="form-control" id="requestTitle" name="title" 
                                       placeholder="예: 사용자 인증 시스템 구현" required>
                            </div>
                            
                            <!-- 요청 내용 -->
                            <div class="mb-4">
                                <label for="requestContent" class="form-label">
                                    <i class="fas fa-file-alt me-1"></i>요청 내용 (자세히 작성할수록 좋습니다)
                                </label>
                                <textarea id="requestContent" name="content"></textarea>
                            </div>
                            
                            <!-- 기술 스택 -->
                            <div class="mb-4">
                                <label class="form-label">
                                    <i class="fas fa-layer-group me-1"></i>기술 스택 선택
                                </label>
                                <div id="techStack">
                                    <span class="badge badge-tech bg-secondary" data-tech="php">PHP</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="python">Python</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="javascript">JavaScript</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="typescript">TypeScript</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="java">Java</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="go">Go</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="react">React</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="vue">Vue.js</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="laravel">Laravel</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="django">Django</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="nodejs">Node.js</span>
                                    <span class="badge badge-tech bg-secondary" data-tech="mysql">MySQL</span>
                                </div>
                                <input type="hidden" id="selectedTechs" name="tech_stack" value="">
                            </div>
                            
                            <!-- 우선순위 -->
                            <div class="mb-4">
                                <label for="priority" class="form-label">
                                    <i class="fas fa-flag me-1"></i>우선순위
                                </label>
                                <select class="form-select" id="priority" name="priority">
                                    <option value="low">낮음 (Low)</option>
                                    <option value="normal" selected>보통 (Normal)</option>
                                    <option value="high">높음 (High)</option>
                                    <option value="urgent">긴급 (Urgent)</option>
                                </select>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-generate">
                                    <i class="fas fa-rocket me-2"></i>
                                    AI에게 코드 생성 요청하기
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4">
                <!-- Protocol 0 플로우 -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-project-diagram me-2"></i>Protocol 0 워크플로우</h6>
                    </div>
                    <div class="card-body">
                        <?php
                        $steps = [
                            ['icon' => 'fa-inbox', 'title' => 'RECEIVE', 'desc' => '요청 받기'],
                            ['icon' => 'fa-lightbulb', 'title' => 'UNDERSTAND', 'desc' => '요구사항 분석'],
                            ['icon' => 'fa-sitemap', 'title' => 'PLAN', 'desc' => '작업 계획'],
                            ['icon' => 'fa-code', 'title' => 'EXECUTE', 'desc' => '코드 생성'],
                            ['icon' => 'fa-check-circle', 'title' => 'VERIFY', 'desc' => '검증'],
                            ['icon' => 'fa-users', 'title' => 'HANDOFF', 'desc' => 'AI 협업'],
                            ['icon' => 'fa-brain', 'title' => 'MEMORIZE', 'desc' => '기억 저장'],
                            ['icon' => 'fa-flag-checkered', 'title' => 'REPORT', 'desc' => '완료 보고']
                        ];
                        foreach ($steps as $step):
                        ?>
                            <div class="d-flex align-items-center mb-3 pb-3 border-bottom">
                                <div style="width: 40px; height: 40px; border-radius: 50%; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; display: flex; align-items: center; justify-content: center; margin-right: 15px;">
                                    <i class="fas <?= $step['icon'] ?>"></i>
                                </div>
                                <div>
                                    <div style="font-weight: 600; font-size: 0.9rem;"><?= $step['title'] ?></div>
                                    <div style="font-size: 0.8rem; color: #6c757d;"><?= $step['desc'] ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <!-- AI 에이전트 -->
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0"><i class="fas fa-robot me-2"></i>참여 AI 에이전트</h6>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <i class="fas fa-crown text-primary me-2"></i>
                            <strong>Orchestrator</strong>
                            <div class="text-muted small">전체 작업 조율</div>
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-sitemap text-success me-2"></i>
                            <strong>Planner</strong>
                            <div class="text-muted small">작업 분해 및 계획</div>
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-code text-info me-2"></i>
                            <strong>Code Agent</strong>
                            <div class="text-muted small">실제 코드 생성</div>
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-check-circle text-warning me-2"></i>
                            <strong>Verifier</strong>
                            <div class="text-muted small">코드 검증 및 품질 체크</div>
                        </div>
                        <div class="mb-3">
                            <i class="fas fa-brain text-purple me-2"></i>
                            <strong>Memory</strong>
                            <div class="text-muted small">과거 작업 기억 활용</div>
                        </div>
                        <div class="mb-0">
                            <i class="fas fa-users text-secondary me-2"></i>
                            <strong>Generalist (Claude)</strong>
                            <div class="text-muted small">막힐 때 협업 지원</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // TinyMCE 초기화
        tinymce.init({
            selector: '#requestContent',
            height: 400,
            menubar: false,
            plugins: [
                'advlist', 'autolink', 'lists', 'link', 'image', 'charmap',
                'anchor', 'searchreplace', 'visualblocks', 'code', 'fullscreen',
                'insertdatetime', 'media', 'table', 'preview', 'help', 'wordcount'
            ],
            toolbar: 'undo redo | blocks | ' +
                'bold italic forecolor | alignleft aligncenter ' +
                'alignright alignjustify | bullist numlist outdent indent | ' +
                'removeformat | code | help',
            content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:14px }',
            placeholder: '원하는 코드를 자세히 설명해주세요...\n\n예시:\n- 사용자 로그인 기능을 구현해주세요\n- 이메일과 비밀번호로 인증합니다\n- 세션을 사용하여 로그인 상태를 유지합니다\n- bcrypt로 비밀번호를 암호화합니다'
        });
        
        // 기술 스택 선택
        const techBadges = document.querySelectorAll('.badge-tech');
        const selectedTechs = new Set();
        
        techBadges.forEach(badge => {
            badge.addEventListener('click', function() {
                const tech = this.dataset.tech;
                
                if (selectedTechs.has(tech)) {
                    selectedTechs.delete(tech);
                    this.classList.remove('selected');
                    this.classList.add('bg-secondary');
                } else {
                    selectedTechs.add(tech);
                    this.classList.add('selected');
                    this.classList.remove('bg-secondary');
                }
                
                document.getElementById('selectedTechs').value = Array.from(selectedTechs).join(',');
            });
        });
        
        // 폼 제출
        document.getElementById('codeGenerateForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const content = tinymce.get('requestContent').getContent();
            
            if (!content || content.trim() === '') {
                alert('요청 내용을 입력해주세요.');
                return;
            }
            
            const formData = {
                project_id: document.getElementById('projectSelect').value,
                title: document.getElementById('requestTitle').value,
                content: content,
                tech_stack: document.getElementById('selectedTechs').value.split(',').filter(t => t),
                priority: document.getElementById('priority').value
            };
            
            if (!formData.project_id) {
                alert('프로젝트를 선택해주세요.');
                return;
            }
            
            // TODO: API 호출하여 코드 생성 요청
            console.log('Code Generation Request:', formData);
            
            // 진행 상황 페이지로 이동
            // 실제로는 task_id를 받아서 전달
            const taskId = 'task_' + Date.now();
            sessionStorage.setItem('currentTask', JSON.stringify(formData));
            window.location.href = 'code_progress.php?task=' + taskId;
        });
    </script>
</body>
</html>
