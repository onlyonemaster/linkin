<section class="py-4">
    <div class="container-fluid">
        <h1 class="fw-bold mb-4">
            <i class="bi bi-people"></i> 회원 관리
        </h1>
        
        <!-- 검색 및 필터 -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="/admin/members">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="회원명으로 검색..." 
                                   value="<?= htmlspecialchars($search ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="role" class="form-select">
                                <option value="">전체 역할</option>
                                <option value="user" <?= ($role ?? '') == 'user' ? 'selected' : '' ?>>일반 회원</option>
                                <option value="admin" <?= ($role ?? '') == 'admin' ? 'selected' : '' ?>>관리자</option>
                                <option value="super_admin" <?= ($role ?? '') == 'super_admin' ? 'selected' : '' ?>>슈퍼 관리자</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">전체 상태</option>
                                <option value="active" <?= ($status ?? '') == 'active' ? 'selected' : '' ?>>활성</option>
                                <option value="inactive" <?= ($status ?? '') == 'inactive' ? 'selected' : '' ?>>비활성</option>
                                <option value="suspended" <?= ($status ?? '') == 'suspended' ? 'selected' : '' ?>>정지</option>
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
        
        <!-- 회원 목록 -->
        <div class="card">
            <div class="card-header bg-warning">
                <i class="bi bi-list"></i> 전체 회원 (<?= count($users) ?>명)
            </div>
            <div class="card-body p-0">
                <?php if (empty($users)): ?>
                    <div class="p-4 text-center">
                        <i class="bi bi-info-circle"></i> 회원이 없습니다.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>이메일</th>
                                    <th>이름</th>
                                    <th>연락처</th>
                                    <th>역할</th>
                                    <th>상태</th>
                                    <th>가입일</th>
                                    <th>액션</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= $user['id'] ?></td>
                                        <td><?= htmlspecialchars($user['email']) ?></td>
                                        <td><?= htmlspecialchars($user['username']) ?></td>
                                        <td><?= htmlspecialchars($user['phone'] ?? '-') ?></td>
                                        <td>
                                            <?php
                                            $roleClass = match($user['role']) {
                                                'super_admin' => 'badge bg-danger',
                                                'admin' => 'badge bg-warning text-dark',
                                                default => 'badge bg-secondary'
                                            };
                                            $roleText = match($user['role']) {
                                                'super_admin' => '슈퍼 관리자',
                                                'admin' => '관리자',
                                                default => '일반 회원'
                                            };
                                            ?>
                                            <span class="<?= $roleClass ?>"><?= $roleText ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $statusClass = match($user['status']) {
                                                'active' => 'badge bg-success',
                                                'inactive' => 'badge bg-secondary',
                                                'suspended' => 'badge bg-danger',
                                                'withdrawn' => 'badge bg-dark',
                                                default => 'badge bg-secondary'
                                            };
                                            $statusText = match($user['status']) {
                                                'active' => '활성',
                                                'inactive' => '비활성',
                                                'suspended' => '정지',
                                                'withdrawn' => '탈퇴',
                                                default => '알 수 없음'
                                            };
                                            ?>
                                            <span class="<?= $statusClass ?>"><?= $statusText ?></span>
                                        </td>
                                        <td><?= date('Y-m-d', strtotime($user['created_at'])) ?></td>
                                        <td>
                                            <a href="/admin/members/<?= $user['id'] ?>" 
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
