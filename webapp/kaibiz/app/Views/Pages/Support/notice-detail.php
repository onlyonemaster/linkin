<?php
$pageTitle = htmlspecialchars($notice['title']) . ' - 공지사항';
ob_start();
?>
<div class="notice-detail-page">
    <div class="container py-5">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">홈</a></li>
                <li class="breadcrumb-item"><a href="/support/notices">공지사항</a></li>
                <li class="breadcrumb-item active"><?= htmlspecialchars(mb_strimwidth($notice['title'], 0, 30, '...')) ?></li>
            </ol>
        </nav>

        <div class="card">
            <div class="card-header bg-white">
                <div class="mb-2">
                    <span class="badge badge-<?= $notice['category'] === '중요' ? 'danger' : 'info' ?>"><?= htmlspecialchars($notice['category']) ?></span>
                </div>
                <h2 class="mb-3"><?= htmlspecialchars($notice['title']) ?></h2>
                <div class="notice-meta text-muted">
                    <span><i class="far fa-calendar"></i> <?= date('Y-m-d H:i', strtotime($notice['published_at'])) ?></span>
                    <span class="ml-3"><i class="far fa-eye"></i> <?= number_format($notice['view_count']) ?></span>
                </div>
            </div>
            <div class="card-body">
                <div class="notice-content">
                    <?= nl2br(htmlspecialchars($notice['content'])) ?>
                </div>
            </div>
            <div class="card-footer bg-white">
                <div class="row">
                    <div class="col-md-6"><?php if ($prev): ?><a href="/support/notices/<?= $prev['id'] ?>" class="btn btn-outline-secondary"><i class="fas fa-chevron-left"></i> 이전 글</a><?php endif; ?></div>
                    <div class="col-md-6 text-right"><?php if ($next): ?><a href="/support/notices/<?= $next['id'] ?>" class="btn btn-outline-secondary">다음 글 <i class="fas fa-chevron-right"></i></a><?php endif; ?></div>
                </div>
                <div class="text-center mt-3">
                    <a href="/support/notices" class="btn btn-primary"><i class="fas fa-list"></i> 목록으로</a>
                </div>
            </div>
        </div>
    </div>
</div>
<style>
.notice-content { line-height: 1.8; font-size: 1.05rem; min-height: 300px; }
.notice-meta { font-size: 0.95rem; }
</style>
<?php $content = ob_get_clean(); require_once __DIR__ . '/../../Layouts/default.php'; ?>
