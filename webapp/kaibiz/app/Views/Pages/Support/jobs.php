<?php
$pageTitle = '채용 - K-AIBA';
ob_start();
?>
<div class="jobs-page">
    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-briefcase"></i> 채용 정보</h1>
            <p class="lead">K-AIBA와 함께 성장할 인재를 찾습니다.</p>
        </div>
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-lg-3 mb-4">
                <div class="support-sidebar card">
                    <div class="card-body">
                        <h5 class="card-title">고객지원 메뉴</h5>
                        <ul class="nav flex-column">
                            <li class="nav-item"><a class="nav-link" href="/support/inquiry"><i class="fas fa-question-circle"></i> 문의하기</a></li>
                            <li class="nav-item"><a class="nav-link" href="/support/faq"><i class="fas fa-info-circle"></i> FAQ</a></li>
                            <li class="nav-item"><a class="nav-link" href="/support/notices"><i class="fas fa-bullhorn"></i> 공지사항</a></li>
                            <li class="nav-item"><a class="nav-link active" href="/support/jobs"><i class="fas fa-briefcase"></i> 채용</a></li>
                        </ul>
                        <hr class="my-3">
                        <div class="text-center">
                            <h6>총 채용 공고</h6>
                            <h3 class="text-primary"><?= number_format($stats['total_jobs']) ?>개</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <?php if (!empty($urgentJobs)): ?>
                    <div class="alert alert-warning"><h5><i class="fas fa-exclamation-triangle"></i> 긴급 채용</h5></div>
                    <div class="row mb-4">
                        <?php foreach ($urgentJobs as $job): ?>
                            <div class="col-md-4 mb-3">
                                <div class="card h-100 border-warning">
                                    <div class="card-body">
                                        <span class="badge badge-danger mb-2">긴급</span>
                                        <h6 class="card-title"><a href="/support/jobs/<?= $job['id'] ?>"><?= htmlspecialchars($job['title']) ?></a></h6>
                                        <p class="small text-muted mb-1"><?= htmlspecialchars($job['department']) ?> · <?= htmlspecialchars($job['employment_type']) ?></p>
                                        <p class="small text-muted"><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location']) ?></p>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>

                <?php if ($result['success'] && !empty($jobs)): ?>
                    <div class="row">
                        <?php foreach ($jobs as $job): ?>
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 job-card">
                                    <div class="card-body">
                                        <div class="mb-2">
                                            <span class="badge badge-primary"><?= htmlspecialchars($job['department']) ?></span>
                                            <span class="badge badge-secondary"><?= htmlspecialchars($job['employment_type']) ?></span>
                                        </div>
                                        <h5 class="card-title mb-2">
                                            <a href="/support/jobs/<?= $job['id'] ?>"><?= htmlspecialchars($job['title']) ?></a>
                                        </h5>
                                        <p class="text-muted small mb-2">
                                            <i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location']) ?>
                                            <span class="ml-3"><i class="fas fa-briefcase"></i> <?= htmlspecialchars($job['experience']) ?></span>
                                        </p>
                                        <p class="text-muted small">
                                            <i class="far fa-clock"></i> 
                                            <?php if ($job['days_left'] > 0): ?>
                                                마감 <?= $job['days_left'] ?>일 전
                                            <?php else: ?>
                                                상시 채용
                                            <?php endif; ?>
                                        </p>
                                        <a href="/support/jobs/<?= $job['id'] ?>/apply" class="btn btn-outline-primary btn-sm mt-2">지원하기</a>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <?php if ($pagination['total_pages'] > 1): ?>
                        <nav><ul class="pagination justify-content-center">
                            <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                        </ul></nav>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="text-center py-5"><p class="text-muted">현재 채용중인 공고가 없습니다.</p></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<style>
.page-header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 3rem 0; }
.page-header h1 { font-size: 2.5rem; font-weight: 700; margin-bottom: 0.5rem; }
.support-sidebar .nav-link { color: #495057; padding: 0.75rem 1rem; border-radius: 0.25rem; margin-bottom: 0.25rem; }
.support-sidebar .nav-link.active { background-color: #667eea; color: white; }
.job-card { transition: transform 0.3s ease; border-left: 4px solid #667eea; }
.job-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.job-card .card-title a { color: #333; text-decoration: none; }
.job-card .card-title a:hover { color: #667eea; }
</style>
<?php $content = ob_get_clean(); require_once __DIR__ . '/../../Layouts/default.php'; ?>
