<section class="py-5">
    <div class="container">
        <!-- 뒤로가기 -->
        <div class="mb-3">
            <a href="/business/<?= $project['id'] ?>" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> 프로젝트로 돌아가기
            </a>
        </div>
        
        <!-- 헤더 -->
        <div class="card mb-4">
            <div class="card-body">
                <h1 class="fw-bold mb-2">
                    <i class="bi bi-send text-success"></i> 프로젝트 제안
                </h1>
                <h5 class="text-muted"><?= htmlspecialchars($project['title']) ?></h5>
            </div>
        </div>
        
        <!-- 제안 폼 -->
        <form id="proposeForm">
            <!-- 제안 메시지 -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <i class="bi bi-chat-text"></i> 제안 메시지
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label">제안 내용 *</label>
                            <textarea name="message" class="form-control" rows="8" 
                                      placeholder="프로젝트에 대한 관심사와 제안 내용을 작성해주세요.&#10;&#10;- 프로젝트를 수행할 수 있는 역량&#10;- 유사 프로젝트 경험&#10;- 프로젝트 접근 방법&#10;- 기대 효과 등" 
                                      required minlength="100"></textarea>
                            <small class="text-muted">최소 100자 이상 작성해주세요</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- 제안 조건 -->
            <div class="card mb-4">
                <div class="card-header bg-warning">
                    <i class="bi bi-cash-coin"></i> 제안 조건
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">제안 금액 (원)</label>
                            <input type="number" name="proposed_budget" class="form-control" 
                                   placeholder="30000000" min="0">
                            <small class="text-muted">
                                <?php if ($project['budget_min'] && $project['budget_max']): ?>
                                    클라이언트 예산: <?= number_format($project['budget_min']) ?>~<?= number_format($project['budget_max']) ?>원
                                <?php endif; ?>
                            </small>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="form-label">제안 기간 (개월)</label>
                            <input type="number" name="proposed_duration" class="form-control" 
                                   placeholder="6" min="1" max="24">
                            <small class="text-muted">
                                <?php if ($project['duration_months']): ?>
                                    클라이언트 예상 기간: <?= $project['duration_months'] ?>개월
                                <?php endif; ?>
                            </small>
                        </div>
                        
                        <div class="col-md-12">
                            <label class="form-label">포트폴리오 URL</label>
                            <input type="url" name="portfolio_url" class="form-control" 
                                   placeholder="https://portfolio.example.com">
                            <small class="text-muted">관련 프로젝트 포트폴리오나 GitHub 링크</small>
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
                            <strong>제안 제출 시 개인정보 제공에 동의합니다 *</strong>
                            <div class="small text-muted mt-2">
                                제안 시 제공된 정보는 프로젝트 매칭 및 협의를 위해서만 사용되며,
                                클라이언트에게 전달됩니다.
                            </div>
                        </label>
                    </div>
                </div>
            </div>
            
            <!-- 제출 버튼 -->
            <div class="d-flex justify-content-between">
                <a href="/business/<?= $project['id'] ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-x-circle"></i> 취소
                </a>
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="bi bi-check-circle"></i> 제안하기
                </button>
            </div>
        </form>
    </div>
</section>

<script>
document.getElementById('proposeForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    
    // 제안 내용 길이 검증
    const message = e.target.message.value;
    if (message.length < 100) {
        alert('제안 내용은 최소 100자 이상 작성해주세요');
        return;
    }
    
    const formData = new FormData(e.target);
    
    // 로딩 표시
    const submitBtn = e.target.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>처리중...';
    
    try {
        const response = await fetch('/business/propose/<?= $project['id'] ?>', {
            method: 'POST',
            body: formData
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('제안이 완료되었습니다!');
            window.location.href = result.redirect || '/business/<?= $project['id'] ?>';
        } else {
            alert(result.message || '제안에 실패했습니다');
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
