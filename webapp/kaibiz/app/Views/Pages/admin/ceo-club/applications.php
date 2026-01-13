<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col">
            <h2 class="mb-0"><i class="bi bi-file-earmark-check"></i> CEO 클럽 신청 관리</h2>
            <p class="text-muted">회원 신청을 검토하고 승인/거부할 수 있습니다</p>
        </div>
    </div>

    <!-- 필터 -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">상태</label>
                    <select name="status" class="form-select">
                        <option value="all" <?= ($status ?? 'all') == 'all' ? 'selected' : '' ?>>전체</option>
                        <option value="pending" <?= ($status ?? '') == 'pending' ? 'selected' : '' ?>>검토 대기</option>
                        <option value="approved" <?= ($status ?? '') == 'approved' ? 'selected' : '' ?>>승인됨</option>
                        <option value="rejected" <?= ($status ?? '') == 'rejected' ? 'selected' : '' ?>>거부됨</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">검색</label>
                    <input type="text" name="search" class="form-control" 
                           placeholder="기업명, 대표자명, 이메일" 
                           value="<?= htmlspecialchars($search ?? '') ?>">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search"></i> 검색
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- 신청 목록 -->
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>기업명</th>
                            <th>대표자</th>
                            <th>업종</th>
                            <th>기업규모</th>
                            <th>신청일</th>
                            <th>상태</th>
                            <th>액션</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($applications)): ?>
                        <tr>
                            <td colspan="8" class="text-center py-4">
                                <i class="bi bi-inbox fs-1 text-muted"></i>
                                <p class="text-muted">신청 내역이 없습니다</p>
                            </td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($applications as $app): ?>
                            <tr>
                                <td><?= $app['id'] ?></td>
                                <td><?= htmlspecialchars($app['company_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($app['ceo_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($app['industry'] ?? '-') ?></td>
                                <td>
                                    <?php
                                    $sizes = ['MICRO' => '소기업', 'SMALL' => '중소기업', 'MEDIUM' => '중견기업', 'LARGE' => '대기업'];
                                    echo $sizes[$app['company_size'] ?? 'SMALL'] ?? '-';
                                    ?>
                                </td>
                                <td><?= date('Y-m-d', strtotime($app['created_at'])) ?></td>
                                <td>
                                    <?php
                                    $badges = [
                                        'PENDING' => '<span class="badge bg-warning">검토 대기</span>',
                                        'APPROVED' => '<span class="badge bg-success">승인됨</span>',
                                        'REJECTED' => '<span class="badge bg-danger">거부됨</span>',
                                        'ACTIVE' => '<span class="badge bg-success">활성</span>'
                                    ];
                                    echo $badges[$app['status']] ?? '-';
                                    ?>
                                </td>
                                <td>
                                    <a href="/admin/ceo-club/applications/<?= $app['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> 상세
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
