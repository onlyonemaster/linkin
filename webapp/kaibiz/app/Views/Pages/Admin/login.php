<section class="py-5 bg-dark text-white min-vh-100 d-flex align-items-center">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="card bg-secondary text-white shadow">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-shield-lock-fill text-warning" style="font-size: 4rem;"></i>
                            <h2 class="fw-bold mt-3">관리자 로그인</h2>
                            <p class="text-light">K-AIBA 관리 시스템</p>
                        </div>
                        
                        <form id="adminLoginForm">
                            <div class="mb-3">
                                <label class="form-label">관리자 이메일</label>
                                <input type="email" name="email" class="form-control" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">비밀번호</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            
                            <div class="d-grid">
                                <button type="submit" class="btn btn-warning btn-lg text-dark fw-bold">
                                    <i class="bi bi-shield-check"></i> 로그인
                                </button>
                            </div>
                        </form>
                        
                        <hr class="my-4 border-light">
                        
                        <div class="text-center">
                            <a href="/" class="text-light">
                                <i class="bi bi-house"></i> 메인 페이지로 돌아가기
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('adminLoginForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(e.target);
    
    try {
        const response = await fetch('/admin/login', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            window.location.href = result.redirect || '/admin';
        } else {
            alert(result.message || '로그인에 실패했습니다');
        }
    } catch (error) {
        alert('오류가 발생했습니다');
    }
});
</script>
