<!-- Hero Section -->
<section class="py-5 bg-gradient-to-br from-blue-600 to-purple-700 text-white">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 mb-4 mb-lg-0">
                <h1 class="display-4 fw-bold mb-4">
                    <i class="bi bi-trophy-fill"></i> CEO 클럽
                </h1>
                <p class="lead mb-4">
                    AI 기반 정책 매칭과 개인화된 브리핑으로<br>
                    경영 의사결정을 지원하는 프리미엄 서비스
                </p>
                <div class="d-flex gap-3">
                    <a href="/ceo-club/apply" class="btn btn-light btn-lg">
                        <i class="bi bi-pencil-square"></i> 회원 가입
                    </a>
                    <a href="/ceo-club/about" class="btn btn-outline-light btn-lg">
                        <i class="bi bi-info-circle"></i> 더 알아보기
                    </a>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card bg-white bg-opacity-10 border-0 backdrop-blur">
                    <div class="card-body p-4">
                        <h3 class="text-white mb-4">
                            <i class="bi bi-bar-chart-fill"></i> 실시간 통계
                        </h3>
                        <div class="row g-3">
                            <div class="col-6">
                                <div class="text-center p-3 rounded bg-white bg-opacity-20">
                                    <h2 class="display-5 fw-bold"><?= number_format($stats['total_members'] ?? 0) ?></h2>
                                    <p class="mb-0">전체 회원</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 rounded bg-white bg-opacity-20">
                                    <h2 class="display-5 fw-bold"><?= number_format($stats['active_projects'] ?? 0) ?></h2>
                                    <p class="mb-0">활성 프로젝트</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 rounded bg-white bg-opacity-20">
                                    <h2 class="display-5 fw-bold"><?= number_format($stats['upcoming_meetings'] ?? 0) ?></h2>
                                    <p class="mb-0">예정 미팅</p>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="text-center p-3 rounded bg-white bg-opacity-20">
                                    <h2 class="display-5 fw-bold"><?= number_format($stats['total_briefings'] ?? 0) ?></h2>
                                    <p class="mb-0">AI 브리핑</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 핵심 기능 섹션 -->
<section class="py-5">
    <div class="container">
        <h2 class="text-center fw-bold mb-5">
            <i class="bi bi-stars"></i> 핵심 기능
        </h2>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-4">
                            <i class="bi bi-search text-primary" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3">AI 정책 매칭</h4>
                        <p class="text-muted">
                            6차원 매칭 알고리즘으로 기업에 최적화된 정책사업을 자동으로 추천합니다.
                        </p>
                        <a href="/ceo-club/matching" class="btn btn-outline-primary">
                            바로가기 <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-4">
                            <i class="bi bi-newspaper text-success" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3">일일/주간 브리핑</h4>
                        <p class="text-muted">
                            매일 아침 맞춤형 정책 브리핑과 주간 트렌드 리포트를 받아보세요.
                        </p>
                        <a href="/ceo-club/briefing" class="btn btn-outline-success">
                            바로가기 <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body text-center p-4">
                        <div class="mb-4">
                            <i class="bi bi-robot text-warning" style="font-size: 3rem;"></i>
                        </div>
                        <h4 class="fw-bold mb-3">AI 비서</h4>
                        <p class="text-muted">
                            24/7 AI 비서가 정책, 사업, 신청 절차 등 모든 질문에 답변합니다.
                        </p>
                        <a href="/ceo-club/ai-assistant" class="btn btn-outline-warning">
                            바로가기 <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 최근 브리핑 섹션 -->
<?php if (!empty($latestBriefings)): ?>
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="fw-bold mb-4">
            <i class="bi bi-newspaper"></i> 최근 브리핑
        </h2>
        <div class="row g-4">
            <?php foreach ($latestBriefings as $briefing): ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="badge bg-primary"><?= htmlspecialchars($briefing['briefing_type'] ?? '일일') ?></span>
                            <small class="text-muted"><?= date('Y-m-d', strtotime($briefing['generated_at'])) ?></small>
                        </div>
                        <h5 class="fw-bold mb-3"><?= htmlspecialchars($briefing['title'] ?? '브리핑') ?></h5>
                        <p class="text-muted small">
                            <?= mb_substr(strip_tags($briefing['summary'] ?? ''), 0, 100) ?>...
                        </p>
                        <a href="/ceo-club/briefing#briefing-<?= $briefing['id'] ?>" class="btn btn-sm btn-outline-primary">
                            자세히 보기 <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center mt-4">
            <a href="/ceo-club/briefing" class="btn btn-primary">
                모든 브리핑 보기 <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- 예정된 미팅 섹션 -->
<?php if (!empty($upcomingMeetings)): ?>
<section class="py-5">
    <div class="container">
        <h2 class="fw-bold mb-4">
            <i class="bi bi-calendar-event"></i> 예정된 미팅
        </h2>
        <div class="row g-4">
            <?php foreach ($upcomingMeetings as $meeting): ?>
            <div class="col-md-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-start mb-3">
                            <div class="flex-shrink-0">
                                <div class="bg-primary text-white rounded p-2 text-center" style="width: 60px;">
                                    <div class="fs-4 fw-bold"><?= date('d', strtotime($meeting['meeting_date'])) ?></div>
                                    <div class="small"><?= date('M', strtotime($meeting['meeting_date'])) ?></div>
                                </div>
                            </div>
                            <div class="flex-grow-1 ms-3">
                                <h5 class="fw-bold mb-2"><?= htmlspecialchars($meeting['title'] ?? '미팅') ?></h5>
                                <p class="text-muted small mb-0">
                                    <i class="bi bi-clock"></i> <?= date('H:i', strtotime($meeting['meeting_date'])) ?>
                                </p>
                            </div>
                        </div>
                        <p class="text-muted small">
                            <?= mb_substr(htmlspecialchars($meeting['description'] ?? ''), 0, 80) ?>...
                        </p>
                        <a href="#" class="btn btn-sm btn-outline-primary w-100">
                            참가 신청 <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA 섹션 -->
<section class="py-5 bg-gradient-to-br from-blue-600 to-purple-700 text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-4">지금 바로 CEO 클럽에 가입하세요</h2>
        <p class="lead mb-4">AI 기반 맞춤형 정책 매칭과 브리핑으로 경영을 한 단계 업그레이드하세요</p>
        <a href="/ceo-club/apply" class="btn btn-light btn-lg">
            <i class="bi bi-pencil-square"></i> 지금 신청하기
        </a>
    </div>
</section>

<style>
    .bg-gradient-to-br {
        background: linear-gradient(to bottom right, var(--bs-blue), var(--bs-purple));
    }
    .backdrop-blur {
        backdrop-filter: blur(10px);
    }
    .bg-opacity-10 {
        --bs-bg-opacity: 0.1;
    }
    .bg-opacity-20 {
        --bs-bg-opacity: 0.2;
    }
</style>
