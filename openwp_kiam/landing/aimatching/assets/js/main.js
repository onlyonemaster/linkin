/**
 * AI코딩 매칭세미나 메인 JavaScript
 */

// 전역 변수
let remainingSeats = 50;

// DOM 로드 완료 시 초기화
document.addEventListener('DOMContentLoaded', function() {
    initScrollAnimations();
    initModal();
    initForm();
    loadRemainingSeats();
});

/**
 * 스크롤 애니메이션 초기화
 */
function initScrollAnimations() {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, {
        threshold: 0.1
    });

    // 애니메이션 대상 요소들
    const targets = document.querySelectorAll('.section, .card, .pain-point, .case-card');
    targets.forEach(target => observer.observe(target));
}

/**
 * 모달 초기화
 */
function initModal() {
    const modal = document.getElementById('applicationModal');
    const openButtons = document.querySelectorAll('.open-modal');
    const closeButton = document.querySelector('.modal-close');

    // 모달 열기
    openButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
        });
    });

    // 모달 닫기
    if (closeButton) {
        closeButton.addEventListener('click', function() {
            closeModal();
        });
    }

    // 모달 배경 클릭 시 닫기
    modal.addEventListener('click', function(e) {
        if (e.target === modal) {
            closeModal();
        }
    });

    // ESC 키로 닫기
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && modal.classList.contains('active')) {
            closeModal();
        }
    });
}

/**
 * 모달 닫기
 */
function closeModal() {
    const modal = document.getElementById('applicationModal');
    modal.classList.remove('active');
    document.body.style.overflow = '';
}

/**
 * 폼 초기화
 */
function initForm() {
    const form = document.getElementById('applicationForm');
    
    if (form) {
        form.addEventListener('submit', handleFormSubmit);
    }

    // 전화번호 자동 포맷팅
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^0-9]/g, '');
            
            if (value.length > 3 && value.length <= 7) {
                value = value.slice(0, 3) + '-' + value.slice(3);
            } else if (value.length > 7) {
                value = value.slice(0, 3) + '-' + value.slice(3, 7) + '-' + value.slice(7, 11);
            }
            
            e.target.value = value;
        });
    }
}

/**
 * 폼 제출 처리
 */
async function handleFormSubmit(e) {
    e.preventDefault();

    const form = e.target;
    const submitButton = form.querySelector('.form-submit');
    const originalText = submitButton.textContent;

    // 유효성 검사
    if (!validateForm(form)) {
        return;
    }

    // 개인정보 동의 확인
    const agreement = document.getElementById('agreement');
    if (!agreement.checked) {
        showAlert('개인정보 수집 및 이용에 동의해주세요.', 'error');
        return;
    }

    // 버튼 비활성화 및 로딩 표시
    submitButton.disabled = true;
    submitButton.innerHTML = '<span class="loading-spinner"></span> 신청 중...';

    try {
        // 폼 데이터 수집
        const formData = {
            name: document.getElementById('name').value.trim(),
            company: document.getElementById('company').value.trim(),
            position: document.getElementById('position').value,
            phone: document.getElementById('phone').value.trim(),
            email: document.getElementById('email').value.trim(),
            seminar_date: document.getElementById('seminarDate').value,
            participation_method: document.getElementById('participationMethod').value,
            interests: getSelectedInterests(),
            expectations: document.getElementById('expectations').value.trim()
        };

        // API 호출
        const response = await fetch('submit.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(formData)
        });

        const result = await response.json();

        if (result.success) {
            // 성공
            showSuccessModal();
            form.reset();
            closeModal();
            
            // 남은 좌석 수 업데이트
            loadRemainingSeats();
        } else {
            // 실패
            showAlert(result.message || '신청에 실패했습니다. 다시 시도해주세요.', 'error');
        }

    } catch (error) {
        console.error('Submit error:', error);
        showAlert('네트워크 오류가 발생했습니다. 다시 시도해주세요.', 'error');
    } finally {
        // 버튼 복원
        submitButton.disabled = false;
        submitButton.textContent = originalText;
    }
}

/**
 * 폼 유효성 검사
 */
function validateForm(form) {
    const name = document.getElementById('name').value.trim();
    const company = document.getElementById('company').value.trim();
    const position = document.getElementById('position').value;
    const phone = document.getElementById('phone').value.trim();
    const email = document.getElementById('email').value.trim();
    const participationMethod = document.getElementById('participationMethod').value;

    // 이름 검증
    if (name.length < 2) {
        showAlert('이름을 정확히 입력해주세요.', 'error');
        return false;
    }

    // 회사명 검증
    if (company.length < 2) {
        showAlert('회사명을 정확히 입력해주세요.', 'error');
        return false;
    }

    // 직책 검증
    if (!position) {
        showAlert('직책을 선택해주세요.', 'error');
        return false;
    }

    // 참여방법 검증
    if (!participationMethod) {
        showAlert('참여방법을 선택해주세요.', 'error');
        return false;
    }

    // 전화번호 검증
    const phoneRegex = /^01[0-9]-[0-9]{4}-[0-9]{4}$/;
    if (!phoneRegex.test(phone)) {
        showAlert('전화번호를 정확히 입력해주세요. (예: 010-1234-5678)', 'error');
        return false;
    }

    // 이메일 검증
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        showAlert('이메일 주소를 정확히 입력해주세요.', 'error');
        return false;
    }

    return true;
}

/**
 * 선택된 관심 분야 가져오기
 */
function getSelectedInterests() {
    const checkboxes = document.querySelectorAll('input[name="interests"]:checked');
    const interests = [];
    
    checkboxes.forEach(checkbox => {
        interests.push(checkbox.value);
    });
    
    // 기타 입력값 추가
    const otherInput = document.getElementById('interests-other');
    if (otherInput && otherInput.value.trim()) {
        interests.push(`기타: ${otherInput.value.trim()}`);
    }
    
    return interests;
}

/**
 * 남은 좌석 수 로드
 */
async function loadRemainingSeats() {
    try {
        const response = await fetch('get_remaining_seats.php', {
            method: 'GET',
            headers: {
                'Content-Type': 'application/json'
            }
        });

        const result = await response.json();

        if (result.success && result.remainingSeats !== undefined) {
            remainingSeats = result.remainingSeats;
            updateRemainingSeatsDisplay();
        }
    } catch (error) {
        console.error('Load seats error:', error);
        // 오류 발생 시 기본값 유지
    }
}

/**
 * 남은 좌석 표시 업데이트
 */
function updateRemainingSeatsDisplay() {
    const elements = document.querySelectorAll('.remaining-seats-number');
    elements.forEach(el => {
        el.textContent = remainingSeats;
    });
}

/**
 * 알림 표시
 */
function showAlert(message, type = 'info') {
    // 기존 알림 제거
    const existingAlert = document.querySelector('.alert');
    if (existingAlert) {
        existingAlert.remove();
    }

    // 알림 생성
    const alert = document.createElement('div');
    alert.className = `alert alert-${type}`;
    alert.style.cssText = `
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        background: ${type === 'error' ? '#EF4444' : '#10B981'};
        color: white;
        padding: 16px 24px;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
        z-index: 10000;
        font-weight: 600;
        max-width: 90%;
        text-align: center;
        animation: slideDown 0.3s ease;
    `;
    alert.textContent = message;

    document.body.appendChild(alert);

    // 3초 후 자동 제거
    setTimeout(() => {
        alert.style.animation = 'slideUp 0.3s ease';
        setTimeout(() => alert.remove(), 300);
    }, 3000);
}

/**
 * 성공 모달 표시
 */
function showSuccessModal() {
    const successModal = document.createElement('div');
    successModal.className = 'modal active';
    successModal.innerHTML = `
        <div class="modal-content" style="text-align: center; max-width: 500px;">
            <div style="font-size: 64px; margin-bottom: 20px;">✅</div>
            <h2 style="font-size: 32px; margin-bottom: 16px;">신청이 완료되었습니다!</h2>
            <p style="color: var(--text-secondary); margin-bottom: 24px;">
                세미나 상세 정보를 이메일로 발송해드렸습니다.<br>
                문자로도 안내해드립니다.
            </p>
            <button onclick="this.closest('.modal').remove(); document.body.style.overflow='';" 
                    class="cta-button" style="padding: 12px 32px;">
                확인
            </button>
        </div>
    `;

    document.body.appendChild(successModal);
    document.body.style.overflow = 'hidden';

    // 5초 후 자동 닫기
    setTimeout(() => {
        successModal.remove();
        document.body.style.overflow = '';
    }, 5000);
}

// CSS 애니메이션 추가
const style = document.createElement('style');
style.textContent = `
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
    }

    @keyframes slideUp {
        from {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }
        to {
            opacity: 0;
            transform: translateX(-50%) translateY(-20px);
        }
    }
`;
document.head.appendChild(style);
