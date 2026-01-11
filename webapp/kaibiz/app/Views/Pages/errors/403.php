<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="text-center mb-4">
                <i class="bi bi-shield-x text-danger" style="font-size: 5rem;"></i>
            </div>
            
            <div class="card border-danger">
                <div class="card-header bg-danger text-white">
                    <h4 class="mb-0">
                        <i class="bi bi-exclamation-triangle"></i> 403 - 접근 거부
                    </h4>
                </div>
                <div class="card-body text-center">
                    <h5 class="card-title">이 페이지에 접근할 권한이 없습니다</h5>
                    <p class="card-text text-muted">
                        <?= $message ?? '요청하신 기능에 접근할 수 있는 권한이 없습니다.' ?>
                    </p>
                    
                    <?php if (isset($permission)): ?>
                        <div class="alert alert-warning mt-3">
                            <small>
                                <i class="bi bi-info-circle"></i> 
                                필요한 권한: <code><?= htmlspecialchars($permission) ?></code>
                            </small>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mt-4">
                        <a href="javascript:history.back()" class="btn btn-outline-secondary me-2">
                            <i class="bi bi-arrow-left"></i> 이전 페이지
                        </a>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="/admin" class="btn btn-warning">
                                <i class="bi bi-house"></i> 관리자 홈
                            </a>
                        <?php else: ?>
                            <a href="/" class="btn btn-primary">
                                <i class="bi bi-house"></i> 홈으로
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="card-footer text-muted text-center">
                    <small>
                        권한이 필요하신 경우 관리자에게 문의하세요.
                    </small>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <p class="text-muted">
                    <small>
                        <i class="bi bi-question-circle"></i> 
                        권한 문의: 
                        <a href="mailto:admin@kaiba.kiam.kr">admin@kaiba.kiam.kr</a>
                    </small>
                </p>
            </div>
        </div>
    </div>
</div>
