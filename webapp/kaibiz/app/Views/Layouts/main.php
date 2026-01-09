<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="<?= $pageDescription ?? 'AI 기반 비즈니스 플랫폼' ?>">
    <title><?= $pageTitle ?? '한국AI비즈협회' ?> | K-AIBA</title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/images/favicon.svg">
    
    <!-- Bootstrap 5.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css">
    
    <!-- Google Fonts: Pretendard -->
    <link rel="stylesheet" as="style" crossorigin href="https://cdn.jsdelivr.net/gh/orioncactus/pretendard@v1.3.9/dist/web/static/pretendard.min.css" />
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/css/main.css">
    
    <style>
        :root {
            --primary: #0066CC;
            --secondary: #00D4FF;
            --success: #00C853;
            --danger: #FF5252;
            --warning: #FFB300;
            --dark: #1A1A2E;
            --light: #F8F9FA;
        }
        
        body {
            font-family: 'Pretendard', -apple-system, BlinkMacSystemFont, system-ui, sans-serif;
            color: #333;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: var(--primary) !important;
        }
        
        .nav-link {
            font-weight: 500;
            color: #333 !important;
            transition: color 0.3s;
        }
        
        .nav-link:hover {
            color: var(--primary) !important;
        }
        
        .dropdown-menu {
            border: none;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
            border-radius: 8px;
            padding: 0.5rem 0;
        }
        
        /* 모바일에서 드롭다운 메뉴 우측 정렬 */
        @media (max-width: 991.98px) {
            .dropdown-menu {
                text-align: right;
                right: 0;
                left: auto;
            }
            
            .navbar-collapse {
                text-align: right;
            }
            
            .navbar-nav {
                align-items: flex-end;
            }
            
            .nav-item {
                text-align: right;
            }
            
            .dropdown-item {
                text-align: right;
            }
        }
        
        .dropdown-item {
            padding: 0.6rem 1.5rem;
            transition: all 0.2s;
        }
        
        .dropdown-item:hover {
            background: var(--primary);
            color: white;
        }
        
        .dropdown-item i {
            margin-right: 8px;
            width: 20px;
            display: inline-block;
        }
        
        .dropdown-divider {
            margin: 0.5rem 0;
        }
        
        .nav-item-header {
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .btn-primary {
            background: var(--primary);
            border: none;
        }
        
        .btn-primary:hover {
            background: #0052A3;
        }
        
        .btn-ai {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            color: white;
        }
        
        .btn-ai:hover {
            opacity: 0.9;
        }
        
        footer {
            background: var(--dark);
            color: white;
            padding: 3rem 0 1rem;
            margin-top: 5rem;
        }
        
        footer a {
            color: white;
            text-decoration: none;
        }
        
        footer a:hover {
            color: var(--secondary);
        }
        
        /* Bootstrap Modal과 Chatbot의 z-index 충돌 방지 */
        .modal-backdrop.show {
            z-index: 10049 !important;
        }
        
        .modal.show {
            z-index: 10050 !important;
        }
    </style>
</head>
<body>
    <!-- Header / Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top">
        <div class="container">
            <a class="navbar-brand" href="/">
                <img src="/images/logo-horizontal-blue.png" alt="한국 AI비즈협회" style="height: 60px; width: auto;">
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="/about">협회소개</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            정책사업
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/policy/list">전체사업</a></li>
                            <li><a class="dropdown-item" href="/policy/apply">사업신청</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            비즈니스
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/business/list">프로젝트 찾기</a></li>
                            <li><a class="dropdown-item" href="/business/register">프로젝트 등록</a></li>
                            <li><a class="dropdown-item" href="/matching">매칭 서비스</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-trophy-fill"></i> CEO 클럽
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/ceo-club"><i class="bi bi-house-fill"></i> 클럽 홈</a></li>
                            <li><a class="dropdown-item" href="/ceo-club/about"><i class="bi bi-info-circle-fill"></i> 클럽 소개</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/ceo-club/apply"><i class="bi bi-pencil-square"></i> 회원 신청</a></li>
                            <li><a class="dropdown-item" href="/ceo-club/dashboard"><i class="bi bi-speedometer2"></i> 대시보드</a></li>
                            <li><a class="dropdown-item" href="/ceo-club/profile"><i class="bi bi-person-badge"></i> 내 프로필</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/ceo-club/matching"><i class="bi bi-search"></i> 정책 매칭</a></li>
                            <li><a class="dropdown-item" href="/ceo-club/briefing"><i class="bi bi-newspaper"></i> AI 브리핑</a></li>
                            <li><a class="dropdown-item" href="/ceo-club/ai-assistant"><i class="bi bi-robot"></i> AI 비서</a></li>
                        </ul>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="/community">커뮤니티</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-trophy"></i> AI vs CEO
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/battle"><i class="bi bi-house"></i> 메인</a></li>
                            <li><a class="dropdown-item" href="/battle/submit"><i class="bi bi-pencil-square"></i> 전략 제출</a></li>
                            <li><a class="dropdown-item" href="/battle/vote"><i class="bi bi-hand-thumbs-up"></i> 투표하기</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="/battle/leaderboard"><i class="bi bi-bar-chart"></i> 리더보드</a></li>
                            <li><a class="dropdown-item" href="/battle/my-stats"><i class="bi bi-graph-up"></i> 내 전적</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                            <i class="bi bi-headset"></i> 회원지원
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="/support/inquiry"><i class="bi bi-question-circle"></i> 문의하기</a></li>
                            <li><a class="dropdown-item" href="/support/faq"><i class="bi bi-info-circle"></i> FAQ</a></li>
                            <li><a class="dropdown-item" href="/support/notices"><i class="bi bi-megaphone"></i> 공지사항</a></li>
                            <li><a class="dropdown-item" href="/support/jobs"><i class="bi bi-briefcase"></i> 채용</a></li>
                        </ul>
                    </li>
                    
                    <?php if ($currentUser): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle"></i> <?= htmlspecialchars($currentUser['username']) ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="/member/mypage"><i class="bi bi-house"></i> 마이페이지</a></li>
                                <li><a class="dropdown-item" href="/member/profile"><i class="bi bi-person"></i> 프로필 수정</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <?php if (in_array($currentUser['role'], ['admin', 'super_admin'])): ?>
                                    <li class="nav-item-header px-3 py-2 text-muted small fw-bold">관리자 메뉴</li>
                                    <li><a class="dropdown-item" href="/admin"><i class="bi bi-speedometer2"></i> 관리자 홈</a></li>
                                    <li><a class="dropdown-item" href="/admin/ceo-club"><i class="bi bi-trophy"></i> CEO 클럽 관리</a></li>
                                    <li><a class="dropdown-item" href="/admin/members"><i class="bi bi-people"></i> 회원 관리</a></li>
                                    <li><a class="dropdown-item" href="/admin/policy-projects"><i class="bi bi-briefcase"></i> 정책사업 관리</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                <?php endif; ?>
                                <li><a class="dropdown-item text-danger" href="/member/logout"><i class="bi bi-box-arrow-right"></i> 로그아웃</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item">
                            <a class="nav-link" href="/member/login">로그인</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary btn-sm ms-2" href="/member/register">회원가입</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
    
    <!-- Main Content -->
    <main>
        <?= $content ?>
    </main>
    
    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="mb-3">
                        <img src="/images/logo-horizontal-gold.png" alt="한국 AI비즈협회" style="height: 80px; width: auto;">
                    </div>
                    <p class="text-white-50">
                        AI 기반 비즈니스 플랫폼으로<br>
                        혁신적인 AI 생태계를 만들어갑니다.
                    </p>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold mb-3">협회</h6>
                    <ul class="list-unstyled">
                        <li><a href="/about">소개</a></li>
                        <li><a href="/about/organization">조직도</a></li>
                        <li><a href="/about/business">사업소개</a></li>
                    </ul>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold mb-3">서비스</h6>
                    <ul class="list-unstyled">
                        <li><a href="/policy">정책사업</a></li>
                        <li><a href="/business">비즈니스</a></li>
                        <li><a href="/ceo-club">CEO 클럽</a></li>
                    </ul>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold mb-3">회원지원</h6>
                    <ul class="list-unstyled">
                        <li><a href="/support">문의하기</a></li>
                        <li><a href="/resources">자료실</a></li>
                        <li><a href="/community">커뮤니티</a></li>
                    </ul>
                </div>
                
                <div class="col-md-2 mb-4">
                    <h6 class="fw-bold mb-3">문의</h6>
                    <p class="text-white-50 small">
                        <i class="bi bi-telephone"></i> 02-1234-5678<br>
                        <i class="bi bi-envelope"></i> info@kaiba.kiam.kr<br>
                        <i class="bi bi-clock"></i> 평일 09:00-18:00
                    </p>
                </div>
            </div>
            
            <hr class="border-secondary">
            
            <div class="row">
                <div class="col-md-6 text-white-50 small">
                    &copy; 2026 한국AI비즈협회. All rights reserved.
                </div>
                <div class="col-md-6 text-end text-white-50 small">
                    <a href="/privacy">개인정보처리방침</a> | 
                    <a href="/terms">이용약관</a>
                </div>
            </div>
        </div>
    </footer>
    
    <!-- AI Chatbot Button (Floating) -->
    <div id="ai-chatbot-container"></div>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- AI Chatbot JS -->
    <script src="/js/chatbot.js"></script>
    
    <!-- Custom JS -->
    <script>
        // 전역 변수
        window.KAIBIZ = {
            appUrl: '<?= $appUrl ?>',
            currentPage: '<?= $_SERVER['REQUEST_URI'] ?? '/' ?>',
            isLoggedIn: <?= $currentUser ? 'true' : 'false' ?>,
            csrfToken: '<?= $_SESSION['csrf_token'] ?? '' ?>',
        };
    </script>
</body>
</html>
