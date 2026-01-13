<?php
/**
 * K-AIBA 관리자 - 핀매칭 신청 관리
 * 핀매칭 신청 및 매칭 결과 관리
 */
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">📌 핀매칭 신청 관리</h2>
                    <p class="text-muted">핀매칭 신청 및 자동 매칭 결과를 관리합니다</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 통계 카드 -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-dark border-primary">
                <div class="card-body text-white">
                    <h6 class="text-primary">전체 신청</h6>
                    <h2 class="mb-0"><?= number_format($stats['total'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-success">
                <div class="card-body text-white">
                    <h6 class="text-success">활성 신청</h6>
                    <h2 class="mb-0"><?= number_format($stats['active'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-warning">
                <div class="card-body text-white">
                    <h6 class="text-warning">매칭 결과</h6>
                    <h2 class="mb-0"><?= number_format($stats['results'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-info">
                <div class="card-body text-white">
                    <h6 class="text-info">평균 매칭 점수</h6>
                    <h2 class="mb-0"><?= number_format($stats['avg_score'] ?? 0, 1) ?>점</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- 필터 -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-body">
                    <form method="GET" action="/admin/pinmatching" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label text-white">상태</label>
                            <select name="status" class="form-select bg-dark text-white border-secondary">
                                <option value="">전체</option>
                                <option value="active" <?= ($filters['status'] ?? '') === 'active' ? 'selected' : '' ?>>활성</option>
                                <option value="paused" <?= ($filters['status'] ?? '') === 'paused' ? 'selected' : '' ?>>일시정지</option>
                                <option value="completed" <?= ($filters['status'] ?? '') === 'completed' ? 'selected' : '' ?>>완료</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-white">활성 여부</label>
                            <select name="is_active" class="form-select bg-dark text-white border-secondary">
                                <option value="">전체</option>
                                <option value="1" <?= ($filters['is_active'] ?? '') === '1' ? 'selected' : '' ?>>활성</option>
                                <option value="0" <?= ($filters['is_active'] ?? '') === '0' ? 'selected' : '' ?>>비활성</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white">검색</label>
                            <input type="text" name="search" class="form-control bg-dark text-white border-secondary" 
                                   placeholder="회사명, 이메일 검색" value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-white">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> 검색
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 핀매칭 신청 목록 -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-transparent border-secondary">
                    <h5 class="mb-0 text-white">핀매칭 신청 목록</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($applications)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 핀매칭 신청이 없습니다.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th style="width: 15%">회사명</th>
                                        <th style="width: 15%">담당자</th>
                                        <th style="width: 15%">이메일</th>
                                        <th style="width: 10%">상태</th>
                                        <th style="width: 10%">매칭 결과</th>
                                        <th style="width: 15%">신청일</th>
                                        <th style="width: 15%">작업</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($applications as $app): ?>
                                        <tr>
                                            <td><?= $app['id'] ?? '-' ?></td>
                                            <td>
                                                <strong><?= htmlspecialchars($app['company_name'] ?? '-') ?></strong>
                                            </td>
                                            <td>
                                                <?= htmlspecialchars($app['contact_name'] ?? '-') ?>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?= htmlspecialchars($app['contact_email'] ?? '-') ?></small>
                                            </td>
                                            <td>
                                                <?php
                                                $statusBadges = [
                                                    'active' => '<span class="badge bg-success">활성</span>',
                                                    'paused' => '<span class="badge bg-warning">일시정지</span>',
                                                    'completed' => '<span class="badge bg-secondary">완료</span>',
                                                    'cancelled' => '<span class="badge bg-danger">취소</span>',
                                                ];
                                                echo $statusBadges[$app['status'] ?? ''] ?? '<span class="badge bg-dark">알수없음</span>';
                                                ?>
                                            </td>
                                            <td>
                                                <?php
                                                $resultCount = $app['result_count'] ?? 0;
                                                if ($resultCount > 0) {
                                                    echo '<span class="badge bg-info">' . $resultCount . '건</span>';
                                                } else {
                                                    echo '<span class="text-muted">-</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= !empty($app['created_at']) ? date('Y-m-d H:i', strtotime($app['created_at'])) : '-' ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    <a href="/admin/pinmatching/<?= $app['id'] ?? 0 ?>" 
                                                       class="btn btn-outline-primary">
                                                        <i class="bi bi-eye"></i>
                                                    </a>
                                                    <?php if (!empty($app['is_paid'])): ?>
                                                        <button class="btn btn-outline-warning" 
                                                                onclick="toggleActive(<?= $app['id'] ?? 0 ?>, 0)">
                                                            <i class="bi bi-pause"></i>
                                                        </button>
                                                    <?php else: ?>
                                                        <button class="btn btn-outline-success" 
                                                                onclick="toggleActive(<?= $app['id'] ?? 0 ?>, 1)">
                                                            <i class="bi bi-play"></i>
                                                        </button>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- 페이징 -->
                        <?php if ($pagination['total_pages'] > 1): ?>
                            <nav class="mt-4">
                                <ul class="pagination justify-content-center">
                                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                        <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                            <a class="page-link bg-dark text-white border-secondary" 
                                               href="?page=<?= $i ?>&status=<?= $filters['status'] ?? '' ?>&is_active=<?= $filters['is_active'] ?? '' ?>&search=<?= urlencode($filters['search'] ?? '') ?>">
                                                <?= $i ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function toggleActive(appId, isActive) {
    if (!confirm(isActive ? '활성화하시겠습니까?' : '일시정지하시겠습니까?')) {
        return;
    }
    
    fetch(`/admin/pinmatching/${appId}/toggle`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ is_active: isActive })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        } else {
            alert('오류가 발생했습니다: ' + (data.message || '알 수 없는 오류'));
        }
    })
    .catch(error => {
        alert('오류가 발생했습니다: ' + error.message);
    });
}
</script>
