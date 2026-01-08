<?php
/**
 * 공지사항 목록 페이지
 */
$pageTitle = '공지사항 - K-AIBA';
ob_start();
?>
<div class="notices-page">
    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-bullhorn"></i> 공지사항</h1>
            <p class="lead">K-AIBA의 새로운 소식과 업데이트를 확인하세요.</p>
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
                            <li class="nav-item"><a class="nav-link active" href="/support/notices"><i class="fas fa-bullhorn"></i> 공지사항</a></li>
                            <li class="nav-item"><a class="nav-link" href="/support/jobs"><i class="fas fa-briefcase"></i> 채용</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-9">
                <?php if (!empty($pinnedNotices)): ?>
                    <h5 class="mb-3"><i class="fas fa-thumbtack text-danger"></i> 고정 공지</h5>
                    <?php foreach ($pinnedNotices as $notice): ?>
                        <div class="card mb-3 border-danger">
                            <div class="card-body">
                                <h5 class="card-title">
                                    <a href="/support/notices/<?= $notice['id'] ?>"><?= htmlspecialchars($notice['title']) ?></a>
                                </h5>
                                <p class="text-muted small"><?= date('Y-m-d', strtotime($notice['published_at'])) ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>
                    <hr class="my-4">
                <?php endif; ?>

                <?php if ($result['success'] && !empty($notices)): ?>
                    <?php foreach ($notices as $notice): ?>
                        <div class="card mb-3 notice-card">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="flex-grow-1">
                                        <div class="mb-2">
                                            <span class="badge badge-<?= $notice['category'] === '중요' ? 'danger' : 'info' ?>"><?= htmlspecialchars($notice['category']) ?></span>
                                        </div>
                                        <h5 class="card-title mb-2">
                                            <a href="/support/notices/<?= $notice['id'] ?>"><?= htmlspecialchars($notice['title']) ?></a>
                                        </h5>
                                        <?php if (!empty($notice['summary'])): ?>
                                            <p class="text-muted mb-2"><?= htmlspecialchars($notice['summary']) ?></p>
                                        <?php endif; ?>
                                        <p class="text-muted small">
                                            <i class="far fa-calendar"></i> <?= date('Y-m-d', strtotime($notice['published_at'])) ?>
                                            <span class="ml-3"><i class="far fa-eye"></i> <?= number_format($notice['view_count']) ?></span>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>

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
                    <div class="text-center py-5"><p class="text-muted">등록된 공지사항이 없습니다.</p></div>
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
.notice-card { transition: transform 0.3s ease; border-left: 4px solid #667eea; }
.notice-card:hover { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
.notice-card .card-title a { color: #333; text-decoration: none; }
.notice-card .card-title a:hover { color: #667eea; }
</style>
<?php $content = ob_get_clean(); require_once __DIR__ . '/../../Layouts/default.php'; ?>
