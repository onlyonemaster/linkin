<section class="py-5">
    <div class="container">
        <h1 class="fw-bold mb-4">
            <i class="bi bi-list-check text-primary"></i> 내 신청 내역
        </h1>
        
        <?php if (empty($applications)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                아직 신청한 정책사업이 없습니다.
            </div>
            
            <div class="text-center mt-4">
                <a href="/policy/list" class="btn btn-primary">
                    <i class="bi bi-search"></i> 정책사업 찾아보기
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($applications as $application): ?>
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="card-title">
                                            <a href="/policy/<?= $application['project_id'] ?>" 
                                               class="text-decoration-none">
                                                <?= htmlspecialchars($application['project_title']) ?>
                                            </a>
                                        </h5>
                                        
                                        <div class="text-muted small mb-2">
                                            <i class="bi bi-calendar"></i> 
                                            신청일: <?= date('Y-m-d H:i', strtotime($application['created_at'])) ?>
                                            
                                            <?php if ($application['submitted_at']): ?>
                                                &nbsp;|&nbsp;
                                                <i class="bi bi-send"></i> 
                                                제출일: <?= date('Y-m-d H:i', strtotime($application['submitted_at'])) ?>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <?php
                                        $statusClass = match($application['status']) {
                                            'draft' => 'badge bg-secondary',
                                            'submitted' => 'badge bg-info',
                                            'under_review' => 'badge bg-warning text-dark',
                                            'approved' => 'badge bg-success',
                                            'rejected' => 'badge bg-danger',
                                            'withdrawn' => 'badge bg-secondary',
                                            default => 'badge bg-secondary'
                                        };
                                        $statusText = match($application['status']) {
                                            'draft' => '임시저장',
                                            'submitted' => '제출완료',
                                            'under_review' => '심사중',
                                            'approved' => '승인',
                                            'rejected' => '반려',
                                            'withdrawn' => '철회',
                                            default => '대기'
                                        };
                                        ?>
                                        <span class="<?= $statusClass ?>"><?= $statusText ?></span>
                                        
                                        <?php if ($application['review_comment']): ?>
                                            <div class="alert alert-warning mt-3 mb-0">
                                                <strong>심사 의견:</strong>
                                                <p class="mb-0 mt-2"><?= htmlspecialchars($application['review_comment']) ?></p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-4 text-end">
                                        <a href="/policy/<?= $application['project_id'] ?>" 
                                           class="btn btn-outline-primary">
                                            <i class="bi bi-eye"></i> 프로젝트 보기
                                        </a>
                                        
                                        <?php if ($application['status'] === 'draft'): ?>
                                            <button class="btn btn-primary mt-2">
                                                <i class="bi bi-pencil"></i> 수정하기
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
