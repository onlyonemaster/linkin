<section class="py-4">
    <div class="container-fluid">
        <h1 class="fw-bold mb-4">
            <i class="bi bi-briefcase"></i> 비즈니스 프로젝트 관리
        </h1>
        
        <!-- 검색 및 필터 -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="/admin/business-projects">
                    <div class="row g-3">
                        <div class="col-md-8">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="프로젝트명으로 검색..." 
                                   value="<?= htmlspecialchars($search ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">전체 상태</option>
                                <option value="open" <?= ($status ?? '') == 'open' ? 'selected' : '' ?>>모집중</option>
                                <option value="in_progress" <?= ($status ?? '') == 'in_progress' ? 'selected' : '' ?>>진행중</option>
                                <option value="completed" <?= ($status ?? '') == 'completed' ? 'selected' : '' ?>>완료</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-search"></i> 검색
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- 프로젝트 목록 -->
        <div class="card">
            <div class="card-header bg-warning">
                <i class="bi bi-list"></i> 비즈니스 프로젝트 목록 (<?= count($projects) ?>개)
            </div>
            <div class="card-body p-0">
                <?php if (empty($projects)): ?>
                    <div class="p-4 text-center">
                        <i class="bi bi-info-circle"></i> 프로젝트가 없습니다.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>프로젝트명</th>
                                    <th>예산</th>
                                    <th>기간</th>
                                    <th>제안 수</th>
                                    <th>조회수</th>
                                    <th>근무형태</th>
                                    <th>상태</th>
                                    <th>등록일</th>
                                    <th>액션</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $project): ?>
                                    <tr>
                                        <td><?= $project['id'] ?></td>
                                        <td>
                                            <a href="/business/<?= $project['id'] ?>" target="_blank" 
                                               class="text-decoration-none">
                                                <?= htmlspecialchars(mb_substr($project['title'], 0, 40)) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?php if ($project['budget_min'] && $project['budget_max']): ?>
                                                <?= number_format($project['budget_min'] / 1000000) ?>M
                                                ~
                                                <?= number_format($project['budget_max'] / 1000000) ?>M
                                            <?php else: ?>
                                                -
                                            <?php endif; ?>
                                        </td>
                                        <td><?= $project['duration_months'] ? $project['duration_months'] . '개월' : '-' ?></td>
                                        <td><?= $project['proposal_count'] ?></td>
                                        <td><?= $project['view_count'] ?></td>
                                        <td>
                                            <?php
                                            $workTypeText = match($project['work_type']) {
                                                'remote' => '원격',
                                                'onsite' => '상주',
                                                'hybrid' => '혼합',
                                                default => '-'
                                            };
                                            ?>
                                            <span class="badge bg-light text-dark"><?= $workTypeText ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClass = match($project['status']) {
                                                'open' => 'badge bg-success',
                                                'in_progress' => 'badge bg-info',
                                                'completed' => 'badge bg-primary',
                                                'cancelled' => 'badge bg-secondary',
                                                default => 'badge bg-secondary'
                                            };
                                            $statusText = match($project['status']) {
                                                'open' => '모집중',
                                                'in_progress' => '진행중',
                                                'completed' => '완료',
                                                'cancelled' => '취소',
                                                default => '대기'
                                            };
                                            ?>
                                            <span class="<?= $statusClass ?>"><?= $statusText ?></span>
                                        </td>
                                        <td><?= date('Y-m-d', strtotime($project['created_at'])) ?></td>
                                        <td>
                                            <a href="/business/<?= $project['id'] ?>" target="_blank" 
                                               class="btn btn-sm btn-outline-warning">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
