<section class="py-5">
    <div class="container">
        <h1 class="fw-bold mb-4">
            <i class="bi bi-shield-lock"></i> 비밀번호 변경
        </h1>
        
        <div class="row g-4">
            <!-- 사이드바 -->
            <div class="col-md-3">
                <div class="list-group">
                    <a href="/member/mypage" class="list-group-item list-group-item-action">
                        <i class="bi bi-house-door"></i> 대시보드
                    </a>
                    <a href="/member/profile" class="list-group-item list-group-item-action">
                        <i class="bi bi-person"></i> 프로필 수정
                    </a>
                    <a href="/member/profile/password" class="list-group-item list-group-item-action active">
                        <i class="bi bi-shield-lock"></i> 비밀번호 변경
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
                <!-- 비밀번호 변경 -->
                <div class="card">
                    <div class="card-header bg-warning">
                        <i class="bi bi-shield-lock"></i> 비밀번호 변경
                    </div>
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 
                            보안을 위해 정기적으로 비밀번호를 변경하는 것을 권장합니다.
                        </div>
                        
                        <form id="passwordForm">
                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label">현재 비밀번호 *</label>
                                    <input type="password" name="current_password" class="form-control" 
                                           placeholder="현재 사용 중인 비밀번호를 입력하세요" required>
                                </div>
                                
                                <div class="col-md-12">
                                    <label class="form-label">새 비밀번호 * (최소 8자)</label>
                                    <input type="password" name="new_password" class="form-control" 
                                           placeholder="새로운 비밀번호를 입력하세요 (최소 8자)"
                                           minlength="8" required>
                                    <small class="text-muted">
                                        영문, 숫자, 특수문자를 조합하여 8자 이상 입력하세요
                                    </small>
                                </div>
                                
                                <div class="col-md-12">
                                    <label class="form-label">새 비밀번호 확인 *</label>
                                    <input type="password" name="new_password_confirm" class="form-control" 
                                           placeholder="새 비밀번호를 다시 입력하세요"
                                           minlength="8" required>
                                </div>
                                
                                <div class="col-md-12 mt-4">
                                    <button type="submit" class="btn btn-warning btn-lg">
                                        <i class="bi bi-key"></i> 비밀번호 변경
                                    </button>
                                    <a href="/member/profile" class="btn btn-secondary btn-lg ms-2">
                                        <i class="bi bi-x-circle"></i> 취소
                                    </a>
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
// 비밀번호 변경
document.getElementById('passwordForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const newPassword = formData.get('new_password');
    const newPasswordConfirm = formData.get('new_password_confirm');
    
    // 비밀번호 확인
    if (newPassword !== newPasswordConfirm) {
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
            window.location.href = '/member/profile';
        } else {
            alert(result.message || '비밀번호 변경에 실패했습니다');
        }
    } catch (error) {
        alert('오류가 발생했습니다');
        console.error(error);
    }
});
</script>
