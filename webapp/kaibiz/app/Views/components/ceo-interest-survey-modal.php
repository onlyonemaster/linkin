<!-- CEO 관심사 설문 모달 -->
<div class="modal fade" id="ceoInterestSurveyModal" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="ceoInterestSurveyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <!-- 헤더 -->
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="ceoInterestSurveyModalLabel">
                    <i class="bi bi-stars"></i>
                    안녕하세요, <span id="ceoDashboardName"></span>님! 👋
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close" id="skipSurvey"></button>
            </div>
            
            <!-- 바디 -->
            <div class="modal-body p-4">
                <!-- 인트로 -->
                <div class="alert alert-info mb-4">
                    <i class="bi bi-info-circle-fill"></i>
                    <strong>30초만 투자하세요!</strong><br>
                    최신 정책/정보를 정확하게 추천해드리기 위해 현재 관심사를 알려주세요.
                </div>
                
                <!-- 설문 폼 -->
                <form id="interestSurveyForm">
                    <!-- 기술 분야 -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-cpu"></i>
                            현재 관심있는 기술 분야 (복수 선택 가능)
                        </h6>
                        <div class="row g-2" id="techInterests">
                            <!-- AI로 동적 생성 -->
                        </div>
                    </div>
                    
                    <!-- 정책 분야 -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-briefcase"></i>
                            필요한 정책 지원 (복수 선택 가능)
                        </h6>
                        <div class="row g-2" id="policyInterests">
                            <!-- AI로 동적 생성 -->
                        </div>
                    </div>
                    
                    <!-- 경영 과제 -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-exclamation-triangle"></i>
                            현재 직면한 경영 과제 (복수 선택 가능)
                        </h6>
                        <div class="row g-2" id="challengeInterests">
                            <!-- AI로 동적 생성 -->
                        </div>
                    </div>
                    
                    <!-- 사업 목표 -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-3">
                            <i class="bi bi-trophy"></i>
                            올해의 주요 목표 (최대 3개)
                        </h6>
                        <div class="row g-2" id="goalInterests">
                            <!-- AI로 동적 생성 -->
                        </div>
                    </div>
                </form>
                
                <!-- 진행률 표시 -->
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar" role="progressbar" id="surveyProgress" style="width: 0%"></div>
                </div>
                <small class="text-muted">
                    <span id="selectedCount">0</span>개 선택됨 (권장: 3-6개)
                </small>
            </div>
            
            <!-- 푸터 -->
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" id="skipForNow">
                    <i class="bi bi-clock"></i>
                    다음에 하기 (3일 후)
                </button>
                <button type="button" class="btn btn-primary" id="submitInterests" disabled>
                    <i class="bi bi-check-circle"></i>
                    완료
                </button>
            </div>
        </div>
    </div>
</div>

<style>
    .interest-checkbox {
        display: none;
    }
    
    .interest-label {
        display: block;
        padding: 12px 16px;
        border: 2px solid #dee2e6;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        text-align: center;
        font-size: 14px;
        background: white;
    }
    
    .interest-label:hover {
        border-color: #0d6efd;
        background: rgba(13, 110, 253, 0.05);
    }
    
    .interest-checkbox:checked + .interest-label {
        border-color: #0d6efd;
        background: #0d6efd;
        color: white;
        font-weight: bold;
    }
    
    .interest-label.recommended {
        border-color: #ffc107;
        background: rgba(255, 193, 7, 0.1);
    }
    
    .interest-label.recommended::after {
        content: " ⭐";
    }
</style>

<script>
/**
 * CEO 관심사 설문 모달 관리
 */
class CEOInterestSurvey {
    constructor() {
        this.modal = null;
        this.selectedInterests = [];
        this.surveyData = null;
        this.minSelections = 3;
        this.maxSelections = 10;
        
        this.init();
    }
    
    async init() {
        this.modal = new bootstrap.Modal(document.getElementById('ceoInterestSurveyModal'));
        
        // 이벤트 리스너
        document.getElementById('submitInterests').addEventListener('click', () => this.submit());
        document.getElementById('skipForNow').addEventListener('click', () => this.skip());
        document.getElementById('skipSurvey').addEventListener('click', () => this.skip());
        
        // CEO 대시보드 진입 시 자동 실행
        if (this.shouldShowSurvey()) {
            await this.load();
        }
    }
    
    shouldShowSurvey() {
        // CEO 클럽 대시보드 페이지인지 확인
        return window.location.pathname === '/ceo-club/dashboard';
    }
    
    async load() {
        try {
            // 서버에서 설문 데이터 로드
            const response = await fetch('/api/ceo-club/interest-survey');
            const result = await response.json();
            
            if (!result.success) {
                throw new Error(result.message);
            }
            
            this.surveyData = result.survey;
            
            // 7일 이상 경과했거나 처음이면 모달 표시
            if (result.needs_update) {
                this.render();
                this.modal.show();
            }
            
        } catch (error) {
            console.error('설문 로드 오류:', error);
        }
    }
    
    render() {
        if (!this.surveyData) return;
        
        // CEO 이름 표시
        if (this.surveyData.ceo_name) {
            document.getElementById('ceoDashboardName').textContent = this.surveyData.ceo_name;
        }
        
        // 질문 렌더링
        this.renderQuestions('techInterests', this.surveyData.questions.technologies);
        this.renderQuestions('policyInterests', this.surveyData.questions.policy_types);
        this.renderQuestions('challengeInterests', this.surveyData.questions.challenges);
        this.renderQuestions('goalInterests', this.surveyData.questions.goals);
    }
    
    renderQuestions(containerId, options) {
        const container = document.getElementById(containerId);
        container.innerHTML = '';
        
        options.forEach((option, index) => {
            const col = document.createElement('div');
            col.className = 'col-md-4 col-sm-6';
            
            const id = `${containerId}_${index}`;
            const isRecommended = option.recommended || false;
            
            col.innerHTML = `
                <input type="checkbox" 
                       class="interest-checkbox" 
                       id="${id}" 
                       name="${containerId}[]" 
                       value="${option.value}"
                       data-category="${containerId}">
                <label for="${id}" class="interest-label ${isRecommended ? 'recommended' : ''}">
                    ${option.label}
                </label>
            `;
            
            container.appendChild(col);
            
            // 체크박스 이벤트
            col.querySelector('input').addEventListener('change', (e) => {
                this.onCheckboxChange(e.target);
            });
        });
    }
    
    onCheckboxChange(checkbox) {
        const value = checkbox.value;
        const category = checkbox.dataset.category;
        
        if (checkbox.checked) {
            this.selectedInterests.push({ category, value });
        } else {
            this.selectedInterests = this.selectedInterests.filter(
                item => !(item.category === category && item.value === value)
            );
        }
        
        this.updateProgress();
    }
    
    updateProgress() {
        const count = this.selectedInterests.length;
        
        // 카운트 업데이트
        document.getElementById('selectedCount').textContent = count;
        
        // 진행률 바 업데이트
        const progress = Math.min((count / this.minSelections) * 100, 100);
        document.getElementById('surveyProgress').style.width = progress + '%';
        
        // 진행률에 따른 색상 변경
        const progressBar = document.getElementById('surveyProgress');
        if (progress < 50) {
            progressBar.className = 'progress-bar bg-danger';
        } else if (progress < 100) {
            progressBar.className = 'progress-bar bg-warning';
        } else {
            progressBar.className = 'progress-bar bg-success';
        }
        
        // 제출 버튼 활성화
        const submitBtn = document.getElementById('submitInterests');
        submitBtn.disabled = count < this.minSelections;
        
        // 너무 많이 선택한 경우 경고
        if (count > this.maxSelections) {
            alert(`최대 ${this.maxSelections}개까지만 선택 가능합니다.`);
            // 마지막 선택 취소
            const lastCheckbox = document.querySelector(`input[value="${this.selectedInterests[count - 1].value}"]`);
            if (lastCheckbox) {
                lastCheckbox.checked = false;
                this.selectedInterests.pop();
                this.updateProgress();
            }
        }
    }
    
    async submit() {
        if (this.selectedInterests.length < this.minSelections) {
            alert(`최소 ${this.minSelections}개 이상 선택해주세요.`);
            return;
        }
        
        try {
            // 카테고리별로 그룹화
            const interests = {
                technologies: [],
                policy_types: [],
                challenges: [],
                goals: []
            };
            
            this.selectedInterests.forEach(item => {
                const category = item.category.replace('Interests', '');
                if (category === 'tech') {
                    interests.technologies.push(item.value);
                } else if (category === 'policy') {
                    interests.policy_types.push(item.value);
                } else if (category === 'challenge') {
                    interests.challenges.push(item.value);
                } else if (category === 'goal') {
                    interests.goals.push(item.value);
                }
            });
            
            // 서버로 전송
            const response = await fetch('/api/ceo-club/update-interests', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({ interests })
            });
            
            const result = await response.json();
            
            if (result.success) {
                // 성공 메시지
                this.showSuccessMessage();
                
                // 모달 닫기
                setTimeout(() => {
                    this.modal.hide();
                    
                    // 페이지 새로고침 (매칭 정책 업데이트 반영)
                    window.location.reload();
                }, 2000);
            } else {
                alert('저장 실패: ' + result.message);
            }
            
        } catch (error) {
            console.error('관심사 저장 오류:', error);
            alert('저장 중 오류가 발생했습니다.');
        }
    }
    
    skip() {
        // 3일 후 다시 표시하도록 쿠키 설정
        const expires = new Date();
        expires.setDate(expires.getDate() + 3);
        document.cookie = `ceo_survey_skip=1; expires=${expires.toUTCString()}; path=/`;
        
        this.modal.hide();
    }
    
    showSuccessMessage() {
        // 모달 내용을 성공 메시지로 변경
        const modalBody = document.querySelector('#ceoInterestSurveyModal .modal-body');
        modalBody.innerHTML = `
            <div class="text-center py-5">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 64px;"></i>
                <h4 class="mt-3">감사합니다!</h4>
                <p class="text-muted">
                    선택하신 관심사를 바탕으로<br>
                    맞춤 정책과 콘텐츠를 추천해드리겠습니다.
                </p>
            </div>
        `;
        
        // 푸터 숨기기
        document.querySelector('#ceoInterestSurveyModal .modal-footer').style.display = 'none';
    }
}

// 초기화
document.addEventListener('DOMContentLoaded', () => {
    // CEO 클럽 대시보드에서만 실행
    if (window.location.pathname === '/ceo-club/dashboard') {
        window.ceoInterestSurvey = new CEOInterestSurvey();
    }
});
</script>
