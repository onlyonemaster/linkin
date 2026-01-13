<!-- Hero Section -->
<section class="hero-section py-5 bg-light">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">
                    AI기술로 시스템을 만든<br>
                    <span class="text-primary">한국AI비즈협회</span>
                </h1>
                <p class="lead text-muted mb-4">
                    한국AI비즈협회는 정책사업 중개, AI 프로젝트 매칭,<br>
                    CEO 네트워킹을 통해 AI 생태계를 만들어갑니다.
                </p>
                <div class="d-flex gap-3">
                    <a href="/member/register" class="btn btn-primary btn-lg">
                        <i class="bi bi-person-plus"></i> 회원가입
                    </a>
                    <a href="/about" class="btn btn-outline-primary btn-lg">
                        <i class="bi bi-info-circle"></i> 협회소개
                    </a>
                </div>
            </div>
            <div class="col-lg-6 text-center">
                <div class="hero-image-box">
                    <!-- 롤링 배경 이미지 -->
                    <div class="hero-bg-slider">
                        <div class="hero-bg-slide active" style="background-image: url('https://sspark.genspark.ai/cfimages?u1=x0Htl6b9Hjr2rZ32p1OthCE2Zd6izJ%2B9mR1sssUXJAOHSuJTSnQu8sWYrJxDkKODtHvq8pa2vM4BwO0X%2BXJa8XMcngmuqvSVEAOer9Trdgkd%2BLeToiUN%2BSZ6jRIl1tkxRz9OS3WGiVLn%2BWnbTeqD%2BRu5XVlHEVdwPQ%3D%3D&u2=M2MeAD6ROR9j7pXo&width=2560');"></div>
                        <div class="hero-bg-slide" style="background-image: url('https://sspark.genspark.ai/cfimages?u1=1aOY7N9njqok4C3Xb6cZN3pTKT5e44ZwrYors7Pj3ms7Z8EPYesFcBrCPszWA892TLoM9Pn6kg7hA0OhVhDRr9KvESrEzjYruxYfZfgLNjWKJ749GUS3OWXUlL5SrwzA8Hq9VRUdwKLezQgfjIaZZmL8R6j8Gc35XA%3D%3D&u2=RMQv5CgBOSZAQmc7&width=2560');"></div>
                        <div class="hero-bg-slide" style="background-image: url('https://sspark.genspark.ai/cfimages?u1=IoEPTRI3ztuochTERBzMwNAdqEdFMwtAraT8We9wuEwdtw2l8fgWAeohteVmG9CmZC6mwCW4dFKbQIUi05pxWYDfZHX0LkuNNk9JZZGAzydZCORIvFKdIDTxs1gDe1yeIme%2BwW%2FHCDkTlYxQfyjmNIfto6P66EKs%2BQ%3D%3D&u2=8UMcGQnxlDO1HImf&width=2560');"></div>
                    </div>
                    
                    <div class="hero-image-content">
                        <i class="bi bi-robot" style="font-size: 80px; color: white; margin-bottom: 20px;"></i>
                        <h3 style="color: white; font-weight: bold; margin-bottom: 10px;">AI Business Platform</h3>
                        <p style="color: rgba(255,255,255,0.9); font-size: 18px;">스마트한 비즈니스의 시작</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-section py-5">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-people-fill text-primary" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold mt-3 mb-1"><?= number_format($stats['total_members']) ?>+</h3>
                        <p class="text-muted">전체 회원</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-file-earmark-text-fill text-success" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold mt-3 mb-1"><?= number_format($stats['total_policy_projects']) ?></h3>
                        <p class="text-muted">진행중인 정책사업</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-briefcase-fill text-info" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold mt-3 mb-1"><?= number_format($stats['total_business_projects']) ?></h3>
                        <p class="text-muted">활성 비즈니스 프로젝트</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <i class="bi bi-star-fill text-warning" style="font-size: 3rem;"></i>
                        <h3 class="fw-bold mt-3 mb-1"><?= number_format($stats['total_ceo_members']) ?></h3>
                        <p class="text-muted">CEO 클럽 회원</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- AI Features Section -->
<section class="ai-features-section py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold mb-3">
                <i class="bi bi-magic text-primary"></i> AI로 작동하는 플랫폼
            </h2>
            <p class="lead text-muted">
                모든 기능에 AI가 통합되어 스마트하게 작동합니다
            </p>
        </div>
        
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-robot text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-3">AI 챗봇</h5>
                        <p class="text-muted">
                            24/7 실시간 질문 응답<br>
                            협회 정보, 사업 안내, 신청 도움
                        </p>
                        <span class="badge bg-primary">✨ AI</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-bar-chart-line-fill text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-3">AI 분석</h5>
                        <p class="text-muted">
                            신청서 자동 분석 및 요약<br>
                            강점/약점 평가, 점수 예측
                        </p>
                        <span class="badge bg-success">✨ AI</span>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center p-4">
                        <div class="mb-3">
                            <i class="bi bi-diagram-3-fill text-info" style="font-size: 3rem;"></i>
                        </div>
                        <h5 class="fw-bold mb-3">AI 매칭</h5>
                        <p class="text-muted">
                            프로젝트-개발자 스마트 매칭<br>
                            기술/경험 기반 추천 시스템
                        </p>
                        <span class="badge bg-info">✨ AI</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Latest Policy Projects -->
<section class="latest-policy-section py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">
                <i class="bi bi-file-earmark-text"></i> 최신 정책사업
            </h2>
            <a href="/policy/list" class="btn btn-outline-primary">
                전체보기 <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        
        <div class="row">
            <?php if (empty($latestPolicyProjects)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 진행중인 정책사업이 없습니다.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($latestPolicyProjects as $project): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <span class="badge bg-success mb-2">모집중</span>
                                <h5 class="card-title fw-bold">
                                    <?= htmlspecialchars($project['title']) ?>
                                </h5>
                                <p class="card-text text-muted small">
                                    <?= htmlspecialchars(mb_substr($project['description'] ?? '', 0, 100)) ?>...
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">
                                        <i class="bi bi-calendar"></i> 
                                        <?= date('Y-m-d', strtotime($project['application_end'])) ?>
                                    </small>
                                    <a href="/policy/<?= $project['id'] ?>" class="btn btn-sm btn-primary">
                                        상세보기
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Latest Business Projects -->
<section class="latest-business-section py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">
                <i class="bi bi-briefcase"></i> 최신 비즈니스 프로젝트
            </h2>
            <a href="/business/list" class="btn btn-outline-primary">
                전체보기 <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        
        <div class="row">
            <?php if (empty($latestBusinessProjects)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 진행중인 비즈니스 프로젝트가 없습니다.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($latestBusinessProjects as $project): ?>
                    <div class="col-md-4 mb-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <span class="badge bg-info mb-2">모집중</span>
                                <h5 class="card-title fw-bold">
                                    <?= htmlspecialchars($project['title']) ?>
                                </h5>
                                <p class="card-text text-muted small">
                                    <?= htmlspecialchars(mb_substr($project['description'] ?? '', 0, 100)) ?>...
                                </p>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">
                                        <i class="bi bi-cash"></i> 
                                        <?= number_format($project['budget_min'] ?? 0) ?>원~
                                    </small>
                                    <a href="/business/<?= $project['id'] ?>" class="btn btn-sm btn-info text-white">
                                        상세보기
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section py-5">
    <div class="container">
        <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #0066CC, #00D4FF);">
            <div class="card-body text-center text-white py-5">
                <h2 class="fw-bold mb-3">AI 비즈니스, 지금 시작하세요!</h2>
                <p class="lead mb-4">
                    정책사업 신청부터 프로젝트 매칭까지<br>
                    AI가 도와드립니다.
                </p>
                <div class="d-flex gap-3 justify-content-center">
                    <a href="/member/register" class="btn btn-light btn-lg">
                        <i class="bi bi-person-plus"></i> 무료 회원가입
                    </a>
                    <a href="/policy/list" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-search"></i> 사업 둘러보기
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<style>
.hero-section {
    min-height: 500px;
    display: flex;
    align-items: center;
}

.hero-image-box {
    width: 100%;
    max-width: 500px;
    height: 400px;
    margin: 0 auto;
    border-radius: 16px;
    box-shadow: 0 10px 40px rgba(0, 102, 204, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

/* 롤링 슬라이더 스타일 */
.hero-bg-slider {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 0;
}

.hero-bg-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
    opacity: 0;
    transition: opacity 1.5s ease-in-out;
}

.hero-bg-slide.active {
    opacity: 1;
}

/* 어두운 오버레이 추가 (텍스트 가독성) */
.hero-bg-slide::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, rgba(0, 102, 204, 0.7) 0%, rgba(0, 212, 255, 0.6) 100%);
}

.hero-image-box::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 30px 30px;
    animation: moveBackground 20s linear infinite;
}

@keyframes moveBackground {
    0% {
        transform: translate(0, 0);
    }
    100% {
        transform: translate(30px, 30px);
    }
}

.hero-image-content {
    position: relative;
    z-index: 1;
    text-align: center;
    padding: 40px;
}

.hero-image-box:hover {
    transform: translateY(-5px);
    box-shadow: 0 15px 50px rgba(0, 102, 204, 0.4);
    transition: all 0.3s ease;
}

.stats-section .card {
    transition: transform 0.3s;
}

.stats-section .card:hover {
    transform: translateY(-5px);
}

.ai-features-section .card {
    transition: all 0.3s;
}

.ai-features-section .card:hover {
    transform: translateY(-10px);
    box-shadow: 0 10px 30px rgba(0, 102, 204, 0.2) !important;
}

.card {
    transition: all 0.3s;
}

.card:hover {
    box-shadow: 0 5px 20px rgba(0,0,0,0.15) !important;
}
</style>

<script>
// 히어로 이미지 자동 롤링
(function() {
    const slides = document.querySelectorAll('.hero-bg-slide');
    let currentSlide = 0;
    
    function nextSlide() {
        // 현재 슬라이드 비활성화
        slides[currentSlide].classList.remove('active');
        
        // 다음 슬라이드로 이동
        currentSlide = (currentSlide + 1) % slides.length;
        
        // 새 슬라이드 활성화
        slides[currentSlide].classList.add('active');
    }
    
    // 5초마다 자동 전환
    setInterval(nextSlide, 5000);
})();
</script>
