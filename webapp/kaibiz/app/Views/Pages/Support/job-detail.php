<?php
$pageTitle = htmlspecialchars($job['title']) . ' - 채용';
ob_start();
?>
<div class="job-detail-page"><div class="container py-5">
<nav aria-label="breadcrumb"><ol class="breadcrumb"><li class="breadcrumb-item"><a href="/">홈</a></li><li class="breadcrumb-item"><a href="/support/jobs">채용</a></li><li class="breadcrumb-item active"><?= htmlspecialchars(mb_strimwidth($job['title'], 0, 30, '...')) ?></li></ol></nav>
<div class="card"><div class="card-header bg-white">
<div class="mb-2"><span class="badge badge-primary"><?= htmlspecialchars($job['department']) ?></span><span class="badge badge-secondary ml-2"><?= htmlspecialchars($job['employment_type']) ?></span><?php if ($job['is_urgent']): ?><span class="badge badge-danger ml-2">긴급</span><?php endif; ?></div>
<h2 class="mb-3"><?= htmlspecialchars($job['title']) ?></h2>
<div class="job-meta text-muted"><span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($job['location']) ?></span><span class="ml-3"><i class="fas fa-briefcase"></i> <?= htmlspecialchars($job['experience']) ?></span><span class="ml-3"><i class="far fa-calendar"></i> ~<?= $job['deadline'] ? date('Y-m-d', strtotime($job['deadline'])) : '상시채용' ?></span></div>
</div>
<div class="card-body">
<h5><i class="fas fa-file-alt"></i> 직무 내용</h5><div class="job-section"><?= nl2br(htmlspecialchars($job['description'])) ?></div>
<h5 class="mt-4"><i class="fas fa-check-circle"></i> 자격 요건</h5><div class="job-section"><?= nl2br(htmlspecialchars($job['requirements'])) ?></div>
<?php if ($job['preferred_skills']): ?><h5 class="mt-4"><i class="fas fa-star"></i> 우대 사항</h5><div class="job-section"><?= nl2br(htmlspecialchars($job['preferred_skills'])) ?></div><?php endif; ?>
<?php if ($job['benefits']): ?><h5 class="mt-4"><i class="fas fa-gift"></i> 복리후생</h5><div class="job-section"><?= nl2br(htmlspecialchars($job['benefits'])) ?></div><?php endif; ?>
</div>
<div class="card-footer bg-white text-center">
<a href="/support/jobs/<?= $job['id'] ?>/apply" class="btn btn-primary btn-lg"><i class="fas fa-paper-plane"></i> 지원하기</a>
<a href="/support/jobs" class="btn btn-outline-secondary ml-2"><i class="fas fa-list"></i> 목록으로</a>
</div>
</div>
<?php if (!empty($relatedJobs)): ?>
<div class="mt-4"><h5>관련 채용 공고</h5><div class="row">
<?php foreach ($relatedJobs as $related): ?><div class="col-md-4 mb-3"><div class="card h-100"><div class="card-body"><h6 class="card-title"><a href="/support/jobs/<?= $related['id'] ?>"><?= htmlspecialchars($related['title']) ?></a></h6><p class="small text-muted"><?= htmlspecialchars($related['department']) ?> · <?= htmlspecialchars($related['employment_type']) ?></p></div></div></div><?php endforeach; ?>
</div></div>
<?php endif; ?>
</div></div>
<style>.job-section { line-height: 1.8; padding: 1rem; background-color: #f8f9fa; border-radius: 0.25rem; }</style>
<?php $content = ob_get_clean(); require_once __DIR__ . '/../../Layouts/default.php'; ?>
