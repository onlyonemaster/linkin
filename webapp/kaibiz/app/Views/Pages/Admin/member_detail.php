<section class="py-4">
    <div class="container-fluid">
        <div class="mb-3">
            <a href="/admin/members" class="btn btn-outline-warning btn-sm">
                <i class="bi bi-arrow-left"></i> 회원 목록
            </a>
        </div>
        
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="fw-bold mb-0">
                <i class="bi bi-person-circle"></i> 회원 상세 정보
            </h1>
            <button id="editBtn" class="btn btn-primary" onclick="toggleEditMode()">
                <i class="bi bi-pencil-square"></i> 정보 수정
            </button>
        </div>
        
        <div class="row g-4">
            <!-- 기본 정보 -->
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header bg-warning d-flex justify-content-between align-items-center">
                        <span><i class="bi bi-person-vcard"></i> 기본 정보</span>
                        <button id="saveBtn" class="btn btn-sm btn-success" onclick="saveMemberInfo()" style="display: none;">
                            <i class="bi bi-check-lg"></i> 저장
                        </button>
                    </div>
                    <div class="card-body">
                        <form id="memberForm">
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <th width="120">ID</th>
                                    <td><?= $user['id'] ?></td>
                                </tr>
                                <tr>
                                    <th>이메일</th>
                                    <td>
                                        <span class="view-mode"><?= htmlspecialchars($user['email']) ?></span>
                                        <input type="email" class="form-control form-control-sm edit-mode" name="email" value="<?= htmlspecialchars($user['email']) ?>" style="display: none;">
                                    </td>
                                </tr>
                                <tr>
                                    <th>이름</th>
                                    <td>
                                        <span class="view-mode"><?= htmlspecialchars($user['username']) ?></span>
                                        <input type="text" class="form-control form-control-sm edit-mode" name="username" value="<?= htmlspecialchars($user['username']) ?>" style="display: none;">
                                    </td>
                                </tr>
                                <tr>
                                    <th>연락처</th>
                                    <td>
                                        <span class="view-mode"><?= htmlspecialchars($user['phone'] ?? '-') ?></span>
                                        <input type="text" class="form-control form-control-sm edit-mode" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" placeholder="연락처 입력" style="display: none;">
                                    </td>
                                </tr>
                                <tr>
                                    <th>회원 유형</th>
                                    <td>
                                        <span class="view-mode">
                                            <?php
                                            $userTypeText = match($user['user_type']) {
                                                'individual' => '개인',
                                                'company' => '기업',
                                                'institution' => '기관',
                                                'partner' => '파트너',
                                                default => '알 수 없음'
                                            };
                                            echo $userTypeText;
                                            ?>
                                        </span>
                                        <select class="form-select form-select-sm edit-mode" name="user_type" style="display: none;">
                                            <option value="individual" <?= $user['user_type'] === 'individual' ? 'selected' : '' ?>>개인</option>
                                            <option value="company" <?= $user['user_type'] === 'company' ? 'selected' : '' ?>>기업</option>
                                            <option value="institution" <?= $user['user_type'] === 'institution' ? 'selected' : '' ?>>기관</option>
                                            <option value="partner" <?= $user['user_type'] === 'partner' ? 'selected' : '' ?>>파트너</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th>역할</th>
                                    <td>
                                        <span class="view-mode">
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
                                        </span>
                                        <select class="form-select form-select-sm edit-mode" name="role" style="display: none;">
                                            <option value="user" <?= $user['role'] === 'user' ? 'selected' : '' ?>>일반 회원</option>
                                            <option value="admin" <?= $user['role'] === 'admin' ? 'selected' : '' ?>>관리자</option>
                                            <option value="super_admin" <?= $user['role'] === 'super_admin' ? 'selected' : '' ?>>슈퍼 관리자</option>
                                        </select>
                                    </td>
                                </tr>
                                <tr>
                                    <th>상태</th>
                                    <td>
                                        <span class="view-mode">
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
                                        </span>
                                        <select class="form-select form-select-sm edit-mode" name="status" style="display: none;">
                                            <option value="active" <?= $user['status'] === 'active' ? 'selected' : '' ?>>활성</option>
                                            <option value="inactive" <?= $user['status'] === 'inactive' ? 'selected' : '' ?>>비활성</option>
                                            <option value="suspended" <?= $user['status'] === 'suspended' ? 'selected' : '' ?>>정지</option>
                                            <option value="withdrawn" <?= $user['status'] === 'withdrawn' ? 'selected' : '' ?>>탈퇴</option>
                                        </select>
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
                        </form>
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
let isEditMode = false;

// 수정 모드 토글
function toggleEditMode() {
    isEditMode = !isEditMode;
    
    const editBtn = document.getElementById('editBtn');
    const saveBtn = document.getElementById('saveBtn');
    const viewElements = document.querySelectorAll('.view-mode');
    const editElements = document.querySelectorAll('.edit-mode');
    
    if (isEditMode) {
        // 수정 모드 활성화
        editBtn.innerHTML = '<i class="bi bi-x-lg"></i> 취소';
        editBtn.classList.remove('btn-primary');
        editBtn.classList.add('btn-secondary');
        saveBtn.style.display = 'inline-block';
        
        viewElements.forEach(el => el.style.display = 'none');
        editElements.forEach(el => el.style.display = 'block');
    } else {
        // 수정 모드 비활성화
        editBtn.innerHTML = '<i class="bi bi-pencil-square"></i> 정보 수정';
        editBtn.classList.remove('btn-secondary');
        editBtn.classList.add('btn-primary');
        saveBtn.style.display = 'none';
        
        viewElements.forEach(el => el.style.display = 'inline');
        editElements.forEach(el => el.style.display = 'none');
    }
}

// 회원 정보 저장
async function saveMemberInfo() {
    if (!confirm('회원 정보를 수정하시겠습니까?')) {
        return;
    }
    
    const saveBtn = document.getElementById('saveBtn');
    const originalText = saveBtn.innerHTML;
    saveBtn.disabled = true;
    saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>저장 중...';
    
    try {
        const formData = new FormData(document.getElementById('memberForm'));
        
        const response = await fetch('/admin/members/<?= $user['id'] ?>/update', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('회원 정보가 수정되었습니다');
            window.location.reload();
        } else {
            alert(result.message || '회원 정보 수정에 실패했습니다');
            saveBtn.disabled = false;
            saveBtn.innerHTML = originalText;
        }
    } catch (error) {
        console.error('Error:', error);
        alert('오류가 발생했습니다');
        saveBtn.disabled = false;
        saveBtn.innerHTML = originalText;
    }
}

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
