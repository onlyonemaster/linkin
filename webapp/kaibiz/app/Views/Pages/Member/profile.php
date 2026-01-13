<section class="py-5">
    <div class="container">
        <h1 class="fw-bold mb-4">
            <i class="bi bi-person-gear"></i> 프로필 수정
        </h1>
        
        <div class="row g-4">
            <!-- 사이드바 -->
            <div class="col-md-3">
                <div class="list-group">
                    <a href="/member/mypage" class="list-group-item list-group-item-action">
                        <i class="bi bi-house-door"></i> 대시보드
                    </a>
                    <a href="/member/profile" class="list-group-item list-group-item-action active">
                        <i class="bi bi-person"></i> 프로필 수정
                    </a>
                    <a href="/policy/list" class="list-group-item list-group-item-action">
                        <i class="bi bi-file-earmark-text"></i> 정책사업 신청
                    </a>
                    <a href="/business/list" class="list-group-item list-group-item-action">
                        <i class="bi bi-briefcase"></i> 비즈니스 프로젝트
                    </a>
                    <a href="/member/logout" class="list-group-item list-group-item-action text-danger">
                        <i class="bi bi-box-arrow-right"></i> 로그아웃
                    </a>
                </div>
            </div>
            
            <!-- 메인 컨텐츠 -->
            <div class="col-md-9">
                <!-- 기본 정보 -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <i class="bi bi-person-vcard"></i> 기본 정보
                    </div>
                    <div class="card-body">
                        <form id="profileForm">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label">이메일</label>
                                    <input type="email" name="email" class="form-control" 
                                           value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>"
                                           placeholder="example@email.com">
                                    <small class="text-muted">알림을 받을 이메일 주소 (선택)</small>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">이름 *</label>
                                    <input type="text" name="username" class="form-control" 
                                           value="<?= htmlspecialchars($currentUser['username']) ?>" required>
                                </div>
                                
                                <div class="col-md-12">
                                    <label class="form-label">연락처</label>
                                    <input type="tel" name="phone" class="form-control" 
                                           value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>"
                                           placeholder="010-1234-5678">
                                </div>
                                
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> 수정 저장
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                
                <!-- 비밀번호 변경 -->
                <div class="card">
                    <div class="card-header bg-warning">
                        <i class="bi bi-shield-lock"></i> 비밀번호 변경
                    </div>
                    <div class="card-body">
                        <form id="passwordForm">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">현재 비밀번호 *</label>
                                    <input type="password" name="current_password" class="form-control" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">새 비밀번호 * (최소 8자)</label>
                                    <input type="password" name="new_password" class="form-control" 
                                           minlength="8" required>
                                </div>
                                
                                <div class="col-md-6">
                                    <label class="form-label">새 비밀번호 확인 *</label>
                                    <input type="password" name="new_password_confirm" class="form-control" 
                                           minlength="8" required>
                                </div>
                                
                                <div class="col-md-12">
                                    <button type="submit" class="btn btn-warning">
                                        <i class="bi bi-key"></i> 비밀번호 변경
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// 프로필 수정
document.getElementById('profileForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    
    try {
        const response = await fetch('/member/profile/update', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('프로필이 수정되었습니다!');
            window.location.reload();
        } else {
            alert(result.message || '프로필 수정에 실패했습니다');
        }
    } catch (error) {
        alert('오류가 발생했습니다');
    }
});

// 비밀번호 변경
document.getElementById('passwordForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    
    // 비밀번호 확인
    if (formData.get('new_password') !== formData.get('new_password_confirm')) {
        alert('새 비밀번호가 일치하지 않습니다');
        return;
    }
    
    try {
        const response = await fetch('/member/profile/password', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('비밀번호가 변경되었습니다!');
            e.target.reset();
        } else {
            alert(result.message || '비밀번호 변경에 실패했습니다');
        }
    } catch (error) {
        alert('오류가 발생했습니다');
    }
});
</script>
