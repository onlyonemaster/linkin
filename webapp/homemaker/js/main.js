// ====================================
// AI 코딩 맞춤형 교육 랜딩페이지
// JavaScript 인터랙션
// ====================================

// AOS 초기화
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 400,        // 800ms → 400ms (50% 빠르게)
        once: true,
        offset: 120,          // 120px (화면 하단에서 더 일찍 트리거)
        delay: 0,             // 즉시 시작
        easing: 'ease-out'    // 부드러운 이징
    });
});

// ==================== 
// 네비게이션 바
// ==================== 

// 스크롤 시 네비게이션 스타일 변경
window.addEventListener('scroll', function() {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
    
    // 스크롤 진행 표시기 업데이트
    updateProgressBar();
    
    // Sticky CTA 표시/숨김
    updateStickyCTA();
});

// 햄버거 메뉴 토글
const navbarBurger = document.getElementById('navbarBurger');
const navbarMenu = document.getElementById('navbarMenu');

navbarBurger.addEventListener('click', function() {
    navbarMenu.classList.toggle('active');
});

// 메뉴 항목 클릭 시 메뉴 닫기
const navbarItems = document.querySelectorAll('.navbar-item');
navbarItems.forEach(item => {
    item.addEventListener('click', function() {
        navbarMenu.classList.remove('active');
    });
});

// ==================== 
// 스크롤 진행 표시기
// ==================== 
function updateProgressBar() {
    const progressBar = document.getElementById('progress-bar');
    const windowHeight = window.innerHeight;
    const documentHeight = document.documentElement.scrollHeight;
    const scrollTop = window.scrollY;
    
    const progress = (scrollTop / (documentHeight - windowHeight)) * 100;
    progressBar.style.width = progress + '%';
}

// ==================== 
// Sticky CTA (모바일)
// ==================== 
function updateStickyCTA() {
    const stickyCta = document.getElementById('stickyCta');
    const heroSection = document.getElementById('hero');
    const applySection = document.getElementById('apply');
    
    if (!stickyCta) return;
    
    const heroBottom = heroSection.offsetTop + heroSection.offsetHeight;
    const applyTop = applySection.offsetTop;
    const scrollY = window.scrollY;
    
    // 히어로 섹션을 지나고, 신청 섹션 전까지만 표시
    if (scrollY > heroBottom && scrollY < applyTop - window.innerHeight) {
        stickyCta.style.display = 'block';
    } else {
        stickyCta.style.display = 'none';
    }
}

// ==================== 
// 부드러운 스크롤
// ==================== 
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            const offsetTop = target.offsetTop - 70; // 네비게이션 높이만큼 오프셋
            window.scrollTo({
                top: offsetTop,
                behavior: 'smooth'
            });
        }
    });
});

// ==================== 
// 신청 폼 모달
// ==================== 
function openApplicationModal(participationType = '') {
    const modal = document.getElementById('applicationModal');
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
    
    // 참여 방식이 지정된 경우 자동 선택
    if (participationType) {
        const radioInputs = document.querySelectorAll('input[name="participation_type"]');
        radioInputs.forEach(input => {
            if (input.value === participationType) {
                input.checked = true;
            }
        });
    }
}

function closeApplicationModal() {
    const modal = document.getElementById('applicationModal');
    modal.classList.remove('active');
    document.body.style.overflow = 'auto';
    
    // 폼 초기화
    const form = document.getElementById('applicationForm');
    const formSuccess = document.getElementById('formSuccess');
    form.style.display = 'flex';
    formSuccess.style.display = 'none';
    form.reset();
}

// ESC 키로 모달 닫기
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') {
        closeApplicationModal();
    }
});

// ==================== 
// 신청 폼 제출
// ==================== 
const applicationForm = document.getElementById('applicationForm');
applicationForm.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    // 폼 데이터 수집
    const formData = new FormData(this);
    const data = {
        name: formData.get('name'),
        email: formData.get('email'),
        phone: formData.get('phone'),
        occupation: formData.get('occupation'),
        participation_type: formData.get('participation_type'),
        goals: formData.get('goals') || '',
        status: 'pending'
    };
    
    // 유효성 검사
    if (!validateForm(data)) {
        return;
    }
    
    // 제출 버튼 비활성화
    const submitButton = this.querySelector('button[type="submit"]');
    const originalText = submitButton.textContent;
    submitButton.textContent = '신청 중...';
    submitButton.disabled = true;
    
    try {
        // API 호출 (homemaker용 독립 엔드포인트)
        const apiUrl = '/homemaker/api/tables/applications';
        
        const response = await fetch(apiUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(data)
        });
        
        if (!response.ok) {
            const errorData = await response.json().catch(() => ({}));
            console.error('API Error:', errorData);
            throw new Error(errorData.message || '신청 처리 중 오류가 발생했습니다.');
        }
        
        // 성공 메시지 표시
        applicationForm.style.display = 'none';
        document.getElementById('formSuccess').style.display = 'block';
        
        // 3초 후 모달 닫기
        setTimeout(() => {
            closeApplicationModal();
        }, 3000);
        
        // Google Analytics 이벤트 (있는 경우)
        if (typeof gtag !== 'undefined') {
            gtag('event', 'form_submit', {
                'event_category': 'Application',
                'event_label': data.participation_type
            });
        }
        
    } catch (error) {
        console.error('Error:', error);
        alert('신청 처리 중 오류가 발생했습니다. 다시 시도해주세요.');
        
        // 버튼 복구
        submitButton.textContent = originalText;
        submitButton.disabled = false;
    }
});

// ==================== 
// 폼 유효성 검사
// ==================== 
function validateForm(data) {
    // 이름 검증
    if (data.name.length < 2) {
        alert('이름을 2자 이상 입력해주세요.');
        return false;
    }
    
    // 이메일 검증
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(data.email)) {
        alert('올바른 이메일 주소를 입력해주세요.');
        return false;
    }
    
    // 전화번호 검증 (숫자와 하이픈만 허용)
    const phoneRegex = /^[0-9-]+$/;
    if (!phoneRegex.test(data.phone)) {
        alert('올바른 전화번호를 입력해주세요.');
        return false;
    }
    
    // 직업 선택 검증
    if (!data.occupation) {
        alert('직업/분야를 선택해주세요.');
        return false;
    }
    
    // 참여 방식 선택 검증
    if (!data.participation_type) {
        alert('희망 참여 방식을 선택해주세요.');
        return false;
    }
    
    return true;
}

// ==================== 
// 숫자 카운트업 애니메이션
// ==================== 
function animateValue(element, start, end, duration) {
    let startTimestamp = null;
    const step = (timestamp) => {
        if (!startTimestamp) startTimestamp = timestamp;
        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
        element.textContent = Math.floor(progress * (end - start) + start).toLocaleString('ko-KR');
        if (progress < 1) {
            window.requestAnimationFrame(step);
        }
    };
    window.requestAnimationFrame(step);
}

// ROI 섹션이 보일 때 숫자 애니메이션 실행
const roiSection = document.getElementById('roi');
if (roiSection) {
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                // 숫자가 있는 요소들에 애니메이션 적용
                // 예: animateValue(element, 0, 500, 1500);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });
    
    observer.observe(roiSection);
}

// ==================== 
// 스크롤 인디케이터 클릭
// ==================== 
const scrollIndicator = document.querySelector('.scroll-indicator');
if (scrollIndicator) {
    scrollIndicator.addEventListener('click', function() {
        const resultsSection = document.getElementById('results');
        if (resultsSection) {
            resultsSection.scrollIntoView({ behavior: 'smooth' });
        }
    });
}

// ==================== 
// 이미지 지연 로딩
// ==================== 
if ('IntersectionObserver' in window) {
    const imageObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const img = entry.target;
                if (img.dataset.src) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            }
        });
    });
    
    document.querySelectorAll('img[data-src]').forEach(img => {
        imageObserver.observe(img);
    });
}

// ==================== 
// 페이지 로드 완료 시
// ==================== 
window.addEventListener('load', function() {
    // 로딩 스피너 제거 (있는 경우)
    const loader = document.getElementById('loader');
    if (loader) {
        loader.style.display = 'none';
    }
    
    // 초기 진행바 업데이트
    updateProgressBar();
    
    // 초기 Sticky CTA 상태 업데이트
    updateStickyCTA();
});

// ==================== 
// 디버깅 정보 (개발 중에만)
// ==================== 
if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
    console.log('🔥 AI 코딩 맞춤형 교육 랜딩페이지');
    console.log('📊 개발 모드');
    
    // 뷰포트 크기 변경 감지
    window.addEventListener('resize', function() {
        console.log(`📐 뷰포트 크기: ${window.innerWidth}x${window.innerHeight}`);
    });
}

// ==================== 
// 전역 함수 노출 (HTML에서 사용)
// ==================== 
window.openApplicationModal = openApplicationModal;
window.closeApplicationModal = closeApplicationModal;

console.log('✅ JavaScript 로드 완료');
