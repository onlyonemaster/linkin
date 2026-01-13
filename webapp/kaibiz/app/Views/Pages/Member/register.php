<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus-fill text-primary" style="font-size: 4rem;"></i>
                            <h2 class="fw-bold mt-3">회원가입</h2>
                            <p class="text-muted">한국AI비즈협회 플랫폼</p>
                        </div>
                        
                        <form id="registerForm">
                            <!-- 1. 아이디 (신규) -->
                            <div class="mb-3">
                                <label class="form-label">아이디 * <span class="text-muted">(4자 이상)</span></label>
                                <div class="input-group">
                                    <input type="text" name="user_id" id="userId" class="form-control" 
                                           minlength="4" required placeholder="영문, 숫자 조합">
                                    <button type="button" class="btn btn-outline-secondary" 
                                            id="checkUserIdBtn">중복확인</button>
                                </div>
                                <div id="userIdFeedback" class="form-text"></div>
                            </div>
                            
                            <!-- 2. 이름 -->
                            <div class="mb-3">
                                <label class="form-label">이름 *</label>
                                <input type="text" name="username" class="form-control" required 
                                       placeholder="실명을 입력하세요">
                            </div>
                            
                            <!-- 3. 휴대폰 번호 (선택사항) -->
                            <div class="mb-3">
                                <label class="form-label">휴대폰 번호 <span class="text-muted">(선택사항)</span></label>
                                <input type="tel" name="phone" id="phone" class="form-control" 
                                       placeholder="010-1234-5678">
                                <div class="form-text text-muted">
                                    <i class="bi bi-info-circle"></i> 휴대폰 번호는 선택사항입니다
                                </div>
                            </div>
                            
                            <!-- 4. 비밀번호 -->
                            <div class="mb-3">
                                <label class="form-label">비밀번호 * <span class="text-muted">(최소 8자)</span></label>
                                <input type="password" name="password" id="password" class="form-control" 
                                       minlength="8" required placeholder="영문, 숫자, 특수문자 조합">
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">비밀번호 확인 *</label>
                                <input type="password" name="password_confirm" id="passwordConfirm" 
                                       class="form-control" required placeholder="비밀번호 재입력">
                            </div>
                            
                            <!-- 5. 약관 동의 -->
                            <div class="mb-3 form-check">
                                <input type="checkbox" class="form-check-input" id="agree" required>
                                <label class="form-check-label" for="agree">
                                    <a href="#" target="_blank">이용약관</a> 및 
                                    <a href="#" target="_blank">개인정보처리방침</a>에 동의합니다 *
                                </label>
                            </div>
                            
                            <!-- 6. 가입 버튼 -->
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn" disabled>
                                    <i class="bi bi-check-circle"></i> 가입하기
                                </button>
                            </div>
                            
                            <div class="mt-3 text-center">
                                <small class="text-muted">
                                    * 표시는 필수 입력 항목입니다
                                </small>
                            </div>
                        </form>
                        
                        <hr class="my-4">
                        
                        <div class="text-center">
                            <p>
                                이미 계정이 있으신가요? 
                                <a href="/member/login" class="fw-bold">로그인</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
// ===============================================
// K-AIBA 회원가입 폼 (아이디 기반 + 휴대폰 인증)
// MySMS Auth API 연동
// ===============================================

// 전역 상태
let userIdChecked = false;

// -----------------------------------------------
// 1. 아이디 중복 확인
// -----------------------------------------------
document.getElementById('checkUserIdBtn').addEventListener('click', async () => {
    const userId = document.getElementById('userId').value.trim();
    const feedback = document.getElementById('userIdFeedback');
    const btn = document.getElementById('checkUserIdBtn');
    
    if (userId.length < 4) {
        feedback.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle"></i> 아이디는 4자 이상이어야 합니다</span>';
        return;
    }
    
    btn.disabled = true;
    btn.textContent = '확인 중...';
    
    try {
        const response = await fetch(`/member/check-userid?user_id=${encodeURIComponent(userId)}`);
        const result = await response.json();
        
        if (result.available) {
            feedback.innerHTML = '<span class="text-success"><i class="bi bi-check-circle-fill"></i> 사용 가능한 아이디입니다</span>';
            userIdChecked = true;
        } else {
            feedback.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle-fill"></i> 이미 사용중인 아이디입니다</span>';
            userIdChecked = false;
        }
        
        checkFormReady();
    } catch (error) {
        feedback.innerHTML = '<span class="text-danger"><i class="bi bi-exclamation-triangle"></i> 오류가 발생했습니다</span>';
        console.error('아이디 중복 확인 오류:', error);
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-arrow-repeat"></i> 재확인';
    }
});

// 아이디 입력 시 중복확인 초기화
document.getElementById('userId').addEventListener('input', () => {
    userIdChecked = false;
    document.getElementById('userIdFeedback').innerHTML = '';
    document.getElementById('checkUserIdBtn').innerHTML = '중복확인';
    checkFormReady();
});

// 휴대폰 인증 기능 임시 비활성화

// -----------------------------------------------
// 2. 폼 제출 가능 여부 체크
// -----------------------------------------------
function checkFormReady() {
    const submitBtn = document.getElementById('submitBtn');
    const agree = document.getElementById('agree').checked;
    
    // 아이디 중복확인 + 약관 동의 (휴대폰 인증 제외)
    const isReady = userIdChecked && agree;
    
    submitBtn.disabled = !isReady;
    
    if (isReady) {
        submitBtn.classList.remove('btn-secondary');
        submitBtn.classList.add('btn-primary');
    } else {
        submitBtn.classList.remove('btn-primary');
        submitBtn.classList.add('btn-secondary');
    }
}

// 약관 동의 체크박스 변경 시
document.getElementById('agree').addEventListener('change', checkFormReady);

// -----------------------------------------------
// 3. 회원가입 제출
// -----------------------------------------------
document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // 최종 검증
    if (!userIdChecked) {
        alert('아이디 중복 확인이 필요합니다');
        document.getElementById('userId').focus();
        return;
    }
    
    const formData = new FormData(e.target);
    
    // 비밀번호 확인
    const password = formData.get('password');
    const passwordConfirm = formData.get('password_confirm');
    
    if (password !== passwordConfirm) {
        alert('비밀번호가 일치하지 않습니다');
        document.getElementById('passwordConfirm').focus();
        return;
    }
    
    // 제출 버튼 비활성화
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> 가입 처리 중...';
    
    try {
        const response = await fetch('/member/register', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('🎉 회원가입이 완료되었습니다!\n환영합니다!');
            window.location.href = result.redirect || '/member/mypage';
        } else {
            alert(result.message || '회원가입에 실패했습니다');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> 가입하기';
        }
    } catch (error) {
        alert('오류가 발생했습니다. 다시 시도해주세요.');
        console.error('회원가입 오류:', error);
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> 가입하기';
    }
});

// 초기화
checkFormReady();
</script>

<style>
#verificationCodeArea {
    animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-control:disabled,
.form-control[readonly] {
    cursor: not-allowed;
}

#submitBtn:disabled {
    cursor: not-allowed;
    opacity: 0.6;
}

/* 체크박스 강조 스타일 */
.form-check-input {
    width: 1.25em;
    height: 1.25em;
    border: 2px solid #6c757d !important;
    border-radius: 0.25em;
}

.form-check-input:hover {
    border-color: #0d6efd !important;
    cursor: pointer;
}

.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd !important;
}

.form-check-input:focus {
    border-color: #0d6efd !important;
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}
</style>
