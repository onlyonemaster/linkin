<?php
/**
 * K-AIBA 관리자 - AI 분석 결과 관리
 * AI 분석 결과 및 관련성 판단 관리
 */
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">🤖 AI 분석 결과 관리</h2>
                    <p class="text-muted">정책사업 AI 분석 결과 및 관련성 판단을 관리합니다</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 통계 카드 -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-dark border-primary">
                <div class="card-body text-white">
                    <h6 class="text-primary">전체 분석 결과</h6>
                    <h2 class="mb-0"><?= number_format($stats['total'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-success">
                <div class="card-body text-white">
                    <h6 class="text-success">관련 정책</h6>
                    <h2 class="mb-0"><?= number_format($stats['relevant'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-warning">
                <div class="card-body text-white">
                    <h6 class="text-warning">평균 관련도</h6>
                    <h2 class="mb-0"><?= number_format($stats['avg_score'] ?? 0, 1) ?>점</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-info">
                <div class="card-body text-white">
                    <h6 class="text-info">총 AI 비용</h6>
                    <h2 class="mb-0">$<?= number_format($stats['total_cost'] ?? 0, 2) ?></h2>
                </div>
            </div>
        </div>
    </div>

    <!-- 필터 -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-body">
                    <form method="GET" action="/admin/policy-analysis" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label text-white">관련성</label>
                            <select name="is_relevant" class="form-select bg-dark text-white border-secondary">
                                <option value="">전체</option>
                                <option value="1" <?= ($filters['is_relevant'] ?? '') === '1' ? 'selected' : '' ?>>관련</option>
                                <option value="0" <?= ($filters['is_relevant'] ?? '') === '0' ? 'selected' : '' ?>>비관련</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-white">관련도 점수</label>
                            <select name="score_range" class="form-select bg-dark text-white border-secondary">
                                <option value="">전체</option>
                                <option value="90-100" <?= ($filters['score_range'] ?? '') === '90-100' ? 'selected' : '' ?>>90점 이상</option>
                                <option value="80-89" <?= ($filters['score_range'] ?? '') === '80-89' ? 'selected' : '' ?>>80-89점</option>
                                <option value="70-79" <?= ($filters['score_range'] ?? '') === '70-79' ? 'selected' : '' ?>>70-79점</option>
                                <option value="0-69" <?= ($filters['score_range'] ?? '') === '0-69' ? 'selected' : '' ?>>70점 미만</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white">검색</label>
                            <input type="text" name="search" class="form-control bg-dark text-white border-secondary" 
                                   placeholder="제목 검색" value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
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

    <!-- 분석 결과 목록 -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-transparent border-secondary">
                    <h5 class="mb-0 text-white">AI 분석 결과 목록</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($results)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 분석 결과가 없습니다.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th style="width: 35%">제목</th>
                                        <th style="width: 10%">관련성</th>
                                        <th style="width: 10%">점수</th>
                                        <th style="width: 15%">카테고리</th>
                                        <th style="width: 10%">AI 모델</th>
                                        <th style="width: 15%">작업</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($results as $result): ?>
                                        <tr>
                                            <td><?= $result['id'] ?></td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 350px;" 
                                                     title="<?= htmlspecialchars($result['title'] ?? '제목 없음') ?>">
                                                    <?= htmlspecialchars($result['title'] ?? '제목 없음') ?>
                                                </div>
                                            </td>
                                            <td>
                                                <?php if ($result['is_relevant']): ?>
                                                    <span class="badge bg-success">관련</span>
                                                <?php else: ?>
                                                    <span class="badge bg-secondary">비관련</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <strong class="text-warning"><?= number_format($result['relevance_score'], 1) ?></strong>
                                            </td>
                                            <td>
                                                <?php
                                                $categories = json_decode($result['categories'] ?? '[]', true);
                                                if (!empty($categories)) {
                                                    echo '<small class="text-muted">' . htmlspecialchars(implode(', ', array_slice($categories, 0, 2))) . '</small>';
                                                } else {
                                                    echo '<small class="text-muted">-</small>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?= htmlspecialchars($result['ai_model'] ?? '-') ?></small>
                                            </td>
                                            <td>
                                                <a href="/admin/policy-analysis/<?= $result['id'] ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> 상세
                                                </a>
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
                                               href="?page=<?= $i ?>&is_relevant=<?= $filters['is_relevant'] ?? '' ?>&score_range=<?= $filters['score_range'] ?? '' ?>&search=<?= urlencode($filters['search'] ?? '') ?>">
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
