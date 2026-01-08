<section class="py-4">
    <div class="container-fluid">
        <div class="mb-3">
            <a href="/admin/members" class="btn btn-outline-warning btn-sm">
                <i class="bi bi-arrow-left"></i> 회원 목록
            </a>
        </div>
        
        <h1 class="fw-bold mb-4">
            <i class="bi bi-person-circle"></i> 회원 상세 정보
        </h1>
        
        <div class="row g-4">
            <!-- 기본 정보 -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning">
                        <i class="bi bi-person-vcard"></i> 기본 정보
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <th width="120">ID</th>
                                <td><?= $user['id'] ?></td>
                            </tr>
                            <tr>
                                <th>이메일</th>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                            </tr>
                            <tr>
                                <th>이름</th>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                            </tr>
                            <tr>
                                <th>연락처</th>
                                <td><?= htmlspecialchars($user['phone'] ?? '-') ?></td>
                            </tr>
                            <tr>
                                <th>역할</th>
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
                            </tr>
                            <tr>
                                <th>상태</th>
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
                            </tr>
                            <tr>
                                <th>가입일</th>
                                <td><?= date('Y-m-d H:i', strtotime($user['created_at'])) ?></td>
                            </tr>
                            <?php if ($user['last_login_at']): ?>
                                <tr>
                                    <th>최근 로그인</th>
                                    <td><?= date('Y-m-d H:i', strtotime($user['last_login_at'])) ?></td>
                                </tr>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- 활동 통계 -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <i class="bi bi-graph-up"></i> 활동 통계
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-md-4">
                                <div class="border rounded p-3 mb-3">
                                    <h3 class="text-primary mb-0"><?= $userStats['policy_applications'] ?></h3>
                                    <small class="text-muted">정책사업 신청</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 mb-3">
                                    <h3 class="text-success mb-0"><?= $userStats['business_proposals'] ?></h3>
                                    <small class="text-muted">비즈니스 제안</small>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="border rounded p-3 mb-3">
                                    <h3 class="text-info mb-0"><?= $userStats['ai_usage'] ?></h3>
                                    <small class="text-muted">AI 사용</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- 관리 액션 -->
                <div class="card mt-4">
                    <div class="card-header bg-danger text-white">
                        <i class="bi bi-tools"></i> 관리 액션
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <?php if ($user['status'] === 'active'): ?>
                                <button class="btn btn-warning" onclick="updateStatus(<?= $user['id'] ?>, 'suspended')">
                                    <i class="bi bi-slash-circle"></i> 회원 정지
                                </button>
                            <?php elseif ($user['status'] === 'suspended'): ?>
                                <button class="btn btn-success" onclick="updateStatus(<?= $user['id'] ?>, 'active')">
                                    <i class="bi bi-check-circle"></i> 정지 해제
                                </button>
                            <?php endif; ?>
                            
                            <button class="btn btn-outline-danger" disabled>
                                <i class="bi bi-trash"></i> 회원 삭제 (준비중)
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
async function updateStatus(userId, status) {
    if (!confirm('정말 회원 상태를 변경하시겠습니까?')) {
        return;
    }
    
    try {
        const response = await fetch(`/admin/members/${userId}/status`, {
            method: 'POST',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: `status=${status}`
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('상태가 변경되었습니다');
            window.location.reload();
        } else {
            alert(result.message || '상태 변경에 실패했습니다');
        }
    } catch (error) {
        alert('오류가 발생했습니다');
    }
}
</script>
