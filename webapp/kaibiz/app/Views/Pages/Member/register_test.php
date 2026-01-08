<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body p-5">
                        <div class="text-center mb-4">
                            <i class="bi bi-person-plus-fill text-primary" style="font-size: 4rem;"></i>
                            <h2 class="fw-bold mt-3">회원가입 테스트</h2>
                            <div class="alert alert-warning mt-3">
                                <i class="bi bi-exclamation-triangle"></i> <strong>테스트 환경</strong> - 개발/테스트 전용 (휴대폰 인증 활성화)
                            </div>
                            <p class="text-muted">한국AI비즈협회 플랫폼</p>
                        </div>
                        
                        <form id="registerForm">
                            <!-- 1. 아이디 -->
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
                            
                            <!-- 3. 휴대폰 번호 + 인증 -->
                            <div class="mb-3">
                                <label class="form-label">휴대폰 번호 * <span class="text-danger">(인증 필수)</span></label>
                                <div class="input-group">
                                    <input type="tel" name="phone" id="phone" class="form-control" 
                                           placeholder="010-1234-5678" required>
                                    <button type="button" class="btn btn-primary" id="sendCodeBtn">
                                        <i class="bi bi-phone"></i> 인증번호 받기
                                    </button>
                                </div>
                                <div id="phoneFeedback" class="form-text"></div>
                            </div>
                            
                            <!-- 인증번호 입력 (초기 숨김) -->
                            <div id="verificationSection" class="mb-3" style="display: none;">
                                <label class="form-label">인증번호 *</label>
                                <div class="input-group">
                                    <input type="text" id="verificationCode" class="form-control" 
                                           placeholder="6자리 숫자" maxlength="6">
                                    <button type="button" class="btn btn-success" id="verifyCodeBtn">
                                        <i class="bi bi-check-circle"></i> 인증 확인
                                    </button>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-2">
                                    <small class="text-muted">
                                        <i class="bi bi-info-circle"></i> 인증번호가 문자로 발송되었습니다
                                    </small>
                                    <span id="timer" class="badge bg-warning text-dark">3:00</span>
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
                                <button type="submit" class="btn btn-secondary btn-lg" id="submitBtn" disabled>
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
// K-AIBA 회원가입 폼 (테스트 환경 - 휴대폰 인증 활성화)
// MySMS Auth API 연동
// ===============================================

// 전역 상태
let userIdChecked = false;
let phoneVerified = false;
let currentRequestId = null;
let timerInterval = null;

// -----------------------------------------------
// 0. 휴대폰 번호 자동 포맷팅
// -----------------------------------------------
document.getElementById('phone').addEventListener('input', function(e) {
    let value = e.target.value.replace(/[^0-9]/g, '');
    
    if (value.length <= 3) {
        e.target.value = value;
    } else if (value.length <= 7) {
        e.target.value = value.substring(0, 3) + '-' + value.substring(3);
    } else {
        e.target.value = value.substring(0, 3) + '-' + value.substring(3, 7) + '-' + value.substring(7, 11);
    }
    
    // 휴대폰 번호 변경 시 인증 초기화
    if (phoneVerified) {
        phoneVerified = false;
        document.getElementById('phoneFeedback').innerHTML = '<span class="text-warning"><i class="bi bi-exclamation-circle"></i> 번호가 변경되었습니다. 다시 인증해주세요.</span>';
        checkFormReady();
    }
});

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
        const response = await fetch(`/test-signup/check-userid?user_id=${encodeURIComponent(userId)}`);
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

// -----------------------------------------------
// 2. 인증번호 발송
// -----------------------------------------------
document.getElementById('sendCodeBtn').addEventListener('click', async () => {
    const phone = document.getElementById('phone').value.trim();
    const feedback = document.getElementById('phoneFeedback');
    const btn = document.getElementById('sendCodeBtn');
    
    // 휴대폰 번호 형식 검증
    if (!phone || !/^010-\d{4}-\d{4}$/.test(phone)) {
        feedback.innerHTML = '<span class="text-danger"><i class="bi bi-x-circle"></i> 올바른 휴대폰 번호를 입력해주세요 (예: 010-1234-5678)</span>';
        return;
    }
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> 발송 중...';
    
    try {
        const response = await fetch('/test-signup/send-verification-code', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone })
        });
        
        const result = await response.json();
        
        if (result.success) {
            currentRequestId = result.request_id;
            
            // 인증번호 입력 섹션 표시
            document.getElementById('verificationSection').style.display = 'block';
            document.getElementById('phone').readOnly = true;
            
            // 피드백 업데이트
            feedback.innerHTML = '<span class="text-success"><i class="bi bi-check-circle"></i> 인증번호가 발송되었습니다</span>';
            
            // 타이머 시작 (180초 = 3분)
            startTimer(180);
            
            // 성공 알림
            alert('인증번호가 발송되었습니다. (3분 유효)');
        } else {
            feedback.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle"></i> ${result.message || '인증번호 발송에 실패했습니다'}</span>`;
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-phone"></i> 인증번호 받기';
        }
    } catch (error) {
        feedback.innerHTML = '<span class="text-danger"><i class="bi bi-exclamation-triangle"></i> 인증번호 발송 중 오류가 발생했습니다</span>';
        console.error('인증번호 발송 오류:', error);
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-phone"></i> 인증번호 받기';
    }
});

// -----------------------------------------------
// 3. 인증번호 확인
// -----------------------------------------------
document.getElementById('verifyCodeBtn').addEventListener('click', async () => {
    const code = document.getElementById('verificationCode').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const btn = document.getElementById('verifyCodeBtn');
    const feedback = document.getElementById('phoneFeedback');
    
    if (!code || code.length !== 6) {
        alert('6자리 인증번호를 입력해주세요');
        return;
    }
    
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> 확인 중...';
    
    try {
        const response = await fetch('/test-signup/verify-phone', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ phone, code })
        });
        
        const result = await response.json();
        
        if (result.success && result.verified) {
            phoneVerified = true;
            
            // 타이머 정지
            if (timerInterval) {
                clearInterval(timerInterval);
            }
            
            // UI 업데이트
            document.getElementById('verificationSection').style.display = 'none';
            document.getElementById('sendCodeBtn').disabled = true;
            document.getElementById('phone').classList.add('is-valid');
            
            // 피드백 업데이트
            feedback.innerHTML = '<span class="text-success"><i class="bi bi-check-circle-fill"></i> ✅ 휴대폰 인증이 완료되었습니다!</span>';
            
            // 폼 제출 가능 여부 체크
            checkFormReady();
            
            // 성공 알림
            alert('✅ 휴대폰 인증이 완료되었습니다!');
        } else {
            feedback.innerHTML = `<span class="text-danger"><i class="bi bi-x-circle"></i> ${result.message || '인증번호가 일치하지 않습니다'}</span>`;
            btn.disabled = false;
            btn.innerHTML = '<i class="bi bi-check-circle"></i> 인증 확인';
        }
    } catch (error) {
        feedback.innerHTML = '<span class="text-danger"><i class="bi bi-exclamation-triangle"></i> 인증 확인 중 오류가 발생했습니다</span>';
        console.error('인증 확인 오류:', error);
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check-circle"></i> 인증 확인';
    }
});

// -----------------------------------------------
// 4. 타이머 함수
// -----------------------------------------------
function startTimer(seconds) {
    let remaining = seconds;
    const timerElement = document.getElementById('timer');
    
    timerInterval = setInterval(() => {
        const minutes = Math.floor(remaining / 60);
        const secs = remaining % 60;
        
        timerElement.textContent = `${minutes}:${secs < 10 ? '0' : ''}${secs}`;
        
        if (--remaining < 0) {
            clearInterval(timerInterval);
            timerElement.textContent = '시간 만료';
            timerElement.classList.remove('bg-warning');
            timerElement.classList.add('bg-danger');
            
            // UI 복원
            document.getElementById('sendCodeBtn').disabled = false;
            document.getElementById('sendCodeBtn').innerHTML = '<i class="bi bi-arrow-repeat"></i> 재발송';
            document.getElementById('phone').readOnly = false;
            document.getElementById('verificationSection').style.display = 'none';
            
            alert('인증 시간이 만료되었습니다. 다시 인증번호를 요청해주세요.');
        }
    }, 1000);
}

// -----------------------------------------------
// 5. 폼 제출 가능 여부 체크
// -----------------------------------------------
function checkFormReady() {
    const submitBtn = document.getElementById('submitBtn');
    const agree = document.getElementById('agree').checked;
    
    // 아이디 중복확인 + 휴대폰 인증 + 약관 동의
    const isReady = userIdChecked && phoneVerified && agree;
    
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
// 6. 회원가입 제출
// -----------------------------------------------
document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // 최종 검증
    if (!userIdChecked) {
        alert('아이디 중복 확인이 필요합니다');
        document.getElementById('userId').focus();
        return;
    }
    
    if (!phoneVerified) {
        alert('휴대폰 인증이 필요합니다');
        document.getElementById('phone').focus();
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
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> 가입 중...';
    
    try {
        // 회원가입 데이터 구성
        const signupData = {
            user_id: formData.get('user_id'),
            username: formData.get('username'),
            phone: formData.get('phone'),
            password: password,
            phone_verified: true
        };
        
        const response = await fetch('/test-signup', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(signupData)
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('✅ 회원가입이 완료되었습니다!');
            
            // 리다이렉트
            if (result.redirect) {
                window.location.href = result.redirect;
            } else {
                window.location.href = '/member/login';
            }
        } else {
            alert(result.message || '회원가입에 실패했습니다');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> 가입하기';
        }
    } catch (error) {
        alert('회원가입 중 오류가 발생했습니다');
        console.error('회원가입 오류:', error);
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="bi bi-check-circle"></i> 가입하기';
    }
});

// 페이지 로드 시 초기 상태 설정
document.addEventListener('DOMContentLoaded', () => {
    checkFormReady();
});
</script>
