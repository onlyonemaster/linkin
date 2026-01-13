<?php
/**
 * K-AIBA 관리자 - 수집 로그
 * 정책사업 자동 수집 로그 관리
 */
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">📝 수집 로그</h2>
                    <p class="text-muted">정책사업 자동 수집 로그를 확인합니다</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 통계 카드 -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-dark border-primary">
                <div class="card-body text-white">
                    <h6 class="text-primary">전체 로그</h6>
                    <h2 class="mb-0"><?= number_format($stats['total'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-success">
                <div class="card-body text-white">
                    <h6 class="text-success">성공</h6>
                    <h2 class="mb-0"><?= number_format($stats['success'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-danger">
                <div class="card-body text-white">
                    <h6 class="text-danger">실패</h6>
                    <h2 class="mb-0"><?= number_format($stats['failed'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-info">
                <div class="card-body text-white">
                    <h6 class="text-info">오늘 수집</h6>
                    <h2 class="mb-0"><?= number_format($stats['today'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- 필터 -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-body">
                    <form method="GET" action="/admin/collection-logs" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label text-white">상태</label>
                            <select name="status" class="form-select bg-dark text-white border-secondary">
                                <option value="">전체</option>
                                <option value="success" <?= ($filters['status'] ?? '') === 'success' ? 'selected' : '' ?>>성공</option>
                                <option value="failed" <?= ($filters['status'] ?? '') === 'failed' ? 'selected' : '' ?>>실패</option>
                                <option value="partial" <?= ($filters['status'] ?? '') === 'partial' ? 'selected' : '' ?>>부분 성공</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-white">소스</label>
                            <select name="source_id" class="form-select bg-dark text-white border-secondary">
                                <option value="">전체</option>
                                <?php foreach ($sources as $source): ?>
                                    <option value="<?= $source['id'] ?>" <?= ($filters['source_id'] ?? '') == $source['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($source['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white">기간</label>
                            <select name="period" class="form-select bg-dark text-white border-secondary">
                                <option value="">전체</option>
                                <option value="today" <?= ($filters['period'] ?? '') === 'today' ? 'selected' : '' ?>>오늘</option>
                                <option value="week" <?= ($filters['period'] ?? '') === 'week' ? 'selected' : '' ?>>최근 7일</option>
                                <option value="month" <?= ($filters['period'] ?? '') === 'month' ? 'selected' : '' ?>>최근 30일</option>
                            </select>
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

    <!-- 수집 로그 목록 -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-transparent border-secondary">
                    <h5 class="mb-0 text-white">수집 로그 목록</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($logs)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 수집 로그가 없습니다.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th style="width: 20%">소스</th>
                                        <th style="width: 10%">상태</th>
                                        <th style="width: 10%">발견</th>
                                        <th style="width: 10%">신규</th>
                                        <th style="width: 10%">중복</th>
                                        <th style="width: 10%">실행 시간</th>
                                        <th style="width: 15%">수집 시간</th>
                                        <th style="width: 10%">작업</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($logs as $log): ?>
                                        <tr>
                                            <td><?= $log['id'] ?></td>
                                            <td>
                                                <strong><?= htmlspecialchars($log['source_name'] ?? '알 수 없음') ?></strong>
                                            </td>
                                            <td>
                                                <?php
                                                $statusBadges = [
                                                    'success' => '<span class="badge bg-success">성공</span>',
                                                    'failed' => '<span class="badge bg-danger">실패</span>',
                                                    'partial' => '<span class="badge bg-warning">부분</span>',
                                                ];
                                                echo $statusBadges[$log['status']] ?? '<span class="badge bg-dark">알수없음</span>';
                                                ?>
                                            </td>
                                            <td>
                                                <span class="text-info"><?= number_format($log['items_found'] ?? 0) ?>건</span>
                                            </td>
                                            <td>
                                                <span class="text-success"><?= number_format($log['items_new'] ?? 0) ?>건</span>
                                            </td>
                                            <td>
                                                <span class="text-warning"><?= number_format($log['items_duplicate'] ?? 0) ?>건</span>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?= number_format($log['execution_time'] ?? 0) ?>ms</small>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= date('Y-m-d H:i:s', strtotime($log['collected_at'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <?php if (!empty($log['error_message'])): ?>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            onclick="showError(<?= htmlspecialchars(json_encode($log['error_message'])) ?>)">
                                                        <i class="bi bi-exclamation-circle"></i> 오류
                                                    </button>
                                                <?php else: ?>
                                                    <span class="text-muted">-</span>
                                                <?php endif; ?>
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
                                               href="?page=<?= $i ?>&status=<?= $filters['status'] ?? '' ?>&source_id=<?= $filters['source_id'] ?? '' ?>&period=<?= $filters['period'] ?? '' ?>">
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

<!-- 오류 메시지 모달 -->
<div class="modal fade" id="errorModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header border-danger">
                <h5 class="modal-title">
                    <i class="bi bi-exclamation-triangle text-danger"></i> 오류 메시지
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <pre id="errorMessage" class="text-danger" style="white-space: pre-wrap;"></pre>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">닫기</button>
            </div>
        </div>
    </div>
</div>

<script>
function showError(message) {
    document.getElementById('errorMessage').textContent = message;
    const modal = new bootstrap.Modal(document.getElementById('errorModal'));
    modal.show();
}
</script>
