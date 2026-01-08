<section class="py-5">
    <div class="container">
        <!-- 뒤로가기 -->
        <div class="mb-3">
            <a href="/policy/<?= $project['id'] ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> 프로젝트로 돌아가기
            </a>
        </div>
        
        <!-- 헤더 -->
        <div class="card mb-4">
            <div class="card-body">
                <h1 class="fw-bold mb-2">
                    <i class="bi bi-pencil-square text-primary"></i> 정책사업 신청
                </h1>
                <h5 class="text-muted"><?= htmlspecialchars($project['title']) ?></h5>
            </div>
        </div>
        
        <!-- 신청 폼 -->
        <form id="applyForm">
            <!-- 기업 정보 -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-building"></i> 기업 정보
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">회사명 *</label>
                            <input type="text" name="company_name" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">사업자등록번호 *</label>
                            <input type="text" name="business_number" class="form-control" 
                                   placeholder="000-00-00000" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">대표자명 *</label>
                            <input type="text" name="representative" class="form-control" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">담당자명 *</label>
                            <input type="text" name="contact_person" class="form-control" 
                                   value="<?= htmlspecialchars($currentUser['username']) ?>" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">담당자 연락처 *</label>
                            <input type="tel" name="contact_phone" class="form-control" 
                                   value="<?= htmlspecialchars($currentUser['phone'] ?? '') ?>"
                                   placeholder="010-0000-0000" required>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">담당자 이메일 *</label>
                            <input type="email" name="contact_email" class="form-control" 
                                   value="<?= htmlspecialchars($currentUser['email']) ?>" required>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 프로젝트 계획 -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-file-text"></i> 프로젝트 계획
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">프로젝트 개요 *</label>
                            <textarea name="project_overview" class="form-control" rows="4" 
                                      placeholder="프로젝트의 개요와 필요성을 간략히 설명해주세요" required></textarea>
                            <small class="text-muted">최소 100자 이상 작성해주세요</small>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">프로젝트 목표 *</label>
                            <textarea name="project_goal" class="form-control" rows="4" 
                                      placeholder="달성하고자 하는 구체적인 목표를 작성해주세요" required></textarea>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">기대 효과 *</label>
                            <textarea name="expected_outcome" class="form-control" rows="4" 
                                      placeholder="프로젝트 완료 후 기대되는 효과를 작성해주세요" required></textarea>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">예산 계획 *</label>
                            <textarea name="budget_plan" class="form-control" rows="6" 
                                      placeholder="항목별 예산 계획을 작성해주세요&#10;예시:&#10;- 인건비: 50,000,000원&#10;- 재료비: 30,000,000원&#10;- 운영비: 20,000,000원" required></textarea>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 약관 동의 -->
            <div class="card mb-4">
                <div class="card-body">
                    <div class="form-check">
                        <input type="checkbox" class="form-check-input" id="agree" required>
                        <label class="form-check-label" for="agree">
                            <strong>개인정보 수집 및 이용에 동의합니다 *</strong>
                            <div class="small text-muted mt-2">
                                수집된 정보는 정책사업 신청 처리 및 심사를 위해서만 사용되며,
                                관련 법령에 따라 안전하게 관리됩니다.
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- 제출 버튼 -->
            <div class="d-flex justify-content-between">
                <a href="/policy/<?= $project['id'] ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> 취소
                </a>
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-check-circle"></i> 신청하기
                </button>
            </div>
        </form>
    </div>
</section>

<script>
document.getElementById('applyForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // 프로젝트 개요 길이 검증
    const overview = e.target.project_overview.value;
    if (overview.length < 100) {
        alert('프로젝트 개요는 최소 100자 이상 작성해주세요');
        return;
    }
    
    const formData = new FormData(e.target);
    
    // 로딩 표시
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>처리중...';
    
    try {
        const response = await fetch('/policy/apply/<?= $project['id'] ?>', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('신청이 완료되었습니다!');
            window.location.href = result.redirect || '/policy/<?= $project['id'] ?>';
        } else {
            alert(result.message || '신청에 실패했습니다');
            submitBtn.disabled = false;
            submitBtn.innerHTML = originalText;
        }
    } catch (error) {
        alert('오류가 발생했습니다');
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});
</script>
