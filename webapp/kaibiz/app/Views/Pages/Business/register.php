<section class="py-5">
    <div class="container">
        <!-- 헤더 -->
        <div class="card mb-4">
            <div class="card-body">
                <h1 class="fw-bold mb-2">
                    <i class="bi bi-plus-circle text-success"></i> 비즈니스 프로젝트 등록
                </h1>
                <p class="text-muted mb-0">프로젝트 정보를 입력하고 최적의 파트너를 찾아보세요</p>
            </div>
        </div>
        
        <!-- 등록 폼 -->
        <form id="registerForm">
            <!-- 기본 정보 -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-info-circle"></i> 기본 정보
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">프로젝트명 *</label>
                            <input type="text" name="title" class="form-control" 
                                   placeholder="예: AI 챗봇 개발 프로젝트" required minlength="10">
                            <small class="text-muted">최소 10자 이상</small>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">프로젝트 설명 *</label>
                            <textarea name="description" class="form-control" rows="5" 
                                      placeholder="프로젝트의 목적, 배경, 주요 기능 등을 상세히 작성해주세요" 
                                      required minlength="50"></textarea>
                            <small class="text-muted">최소 50자 이상</small>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">요구사항</label>
                            <textarea name="requirements" class="form-control" rows="4" 
                                      placeholder="프로젝트 수행을 위한 기술적 요구사항, 제약사항 등을 작성해주세요"></textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 기술 정보 -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-code-slash"></i> 기술 정보
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">기술 스택</label>
                            <input type="text" name="tech_stack" class="form-control" 
                                   placeholder="예: Python, TensorFlow, React, Node.js (콤마로 구분)">
                            <small class="text-muted">사용할 기술 스택을 콤마로 구분하여 입력하세요</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 예산 및 일정 -->
            <div class="card mb-4">
                <div class="card-header bg-warning">
                    <i class="bi bi-cash-coin"></i> 예산 및 일정
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">최소 예산 (원)</label>
                            <input type="number" name="budget_min" class="form-control" 
                                   placeholder="10000000" min="0">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">최대 예산 (원)</label>
                            <input type="number" name="budget_max" class="form-control" 
                                   placeholder="50000000" min="0">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">시작 희망일</label>
                            <input type="date" name="start_date" class="form-control">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">마감일</label>
                            <input type="date" name="deadline" class="form-control">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">예상 기간 (개월)</label>
                            <input type="number" name="duration_months" class="form-control" 
                                   placeholder="6" min="1" max="24">
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">팀 규모 (명)</label>
                            <input type="number" name="team_size" class="form-control" 
                                   placeholder="5" min="1" max="100">
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 근무 조건 -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <i class="bi bi-geo-alt"></i> 근무 조건
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">근무 형태 *</label>
                            <select name="work_type" class="form-select" required>
                                <option value="hybrid" selected>혼합 (원격+상주)</option>
                                <option value="remote">원격 근무</option>
                                <option value="onsite">상주 근무</option>
                            </select>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">우선순위</label>
                            <select name="priority" class="form-select">
                                <option value="medium" selected>보통</option>
                                <option value="low">낮음</option>
                                <option value="high">높음</option>
                                <option value="urgent">긴급</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 제출 버튼 -->
            <div class="d-flex justify-content-between">
                <a href="/business/list" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> 취소
                </a>
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="bi bi-check-circle"></i> 프로젝트 등록
                </button>
            </div>
        </form>
    </div>
</section>

<script>
document.getElementById('registerForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // 제목 길이 검증
    const title = e.target.title.value;
    if (title.length < 10) {
        alert('프로젝트명은 최소 10자 이상 입력해주세요');
        return;
    }
    
    // 설명 길이 검증
    const description = e.target.description.value;
    if (description.length < 50) {
        alert('프로젝트 설명은 최소 50자 이상 입력해주세요');
        return;
    }
    
    const formData = new FormData(e.target);
    
    // 로딩 표시
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>등록중...';
    
    try {
        const response = await fetch('/business/register', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('프로젝트가 등록되었습니다!');
            window.location.href = result.redirect || '/business/list';
        } else {
            alert(result.message || '프로젝트 등록에 실패했습니다');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        alert('오류가 발생했습니다');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});

// 오늘 날짜를 최소값으로 설정
const today = new Date().toISOString().split('T')[0];
document.querySelectorAll('input[type="date"]').forEach(input => {
    input.min = today;
});
</script>
