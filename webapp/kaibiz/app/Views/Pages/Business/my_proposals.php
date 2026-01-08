<section class="py-5">
    <div class="container">
        <h1 class="fw-bold mb-4">
            <i class="bi bi-list-check text-success"></i> 내 제안 내역
        </h1>
        
        <?php if (empty($proposals)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                아직 제안한 비즈니스 프로젝트가 없습니다.
            </div>
            
            <div class="text-center mt-4">
                <a href="/business/list" class="btn btn-success">
                    <i class="bi bi-search"></i> 프로젝트 찾아보기
                </a>
            </div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($proposals as $proposal): ?>
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-md-8">
                                        <h5 class="card-title">
                                            <a href="/business/<?= $proposal['project_id'] ?>" 
                                               class="text-decoration-none">
                                                <?= htmlspecialchars($proposal['project_title']) ?>
                                            </a>
                                        </h5>
                                        
                                        <div class="text-muted small mb-2">
                                            <i class="bi bi-calendar"></i> 
                                            제안일: <?= date('Y-m-d H:i', strtotime($proposal['created_at'])) ?>
                                            
                                            <?php if ($proposal['responded_at']): ?>
                                                &nbsp;|&nbsp;
                                                <i class="bi bi-reply"></i> 
                                                응답일: <?= date('Y-m-d H:i', strtotime($proposal['responded_at'])) ?>
                                            <?php endif; ?>
                                        </div>
                                        
                                        <?php
                                        $statusClass = match($proposal['status']) {
                                            'pending' => 'badge bg-warning text-dark',
                                            'accepted' => 'badge bg-success',
                                            'rejected' => 'badge bg-danger',
                                            'withdrawn' => 'badge bg-secondary',
                                            default => 'badge bg-secondary'
                                        };
                                        $statusText = match($proposal['status']) {
                                            'pending' => '검토중',
                                            'accepted' => '수락',
                                            'rejected' => '거절',
                                            'withdrawn' => '철회',
                                            default => '대기'
                                        };
                                        ?>
                                        <span class="<?= $statusClass ?>"><?= $statusText ?></span>
                                        
                                        <?php if ($proposal['proposed_budget']): ?>
                                            <span class="badge bg-light text-dark ms-2">
                                                <i class="bi bi-cash"></i> <?= number_format($proposal['proposed_budget']) ?>원
                                            </span>
                                        <?php endif; ?>
                                        
                                        <?php if ($proposal['proposed_duration']): ?>
                                            <span class="badge bg-light text-dark ms-2">
                                                <i class="bi bi-calendar-range"></i> <?= $proposal['proposed_duration'] ?>개월
                                            </span>
                                        <?php endif; ?>
                                        
                                        <!-- 제안 메시지 미리보기 -->
                                        <?php if ($proposal['message']): ?>
                                            <div class="alert alert-light mt-3 mb-0">
                                                <strong>제안 내용:</strong>
                                                <p class="mb-0 mt-2">
                                                    <?= htmlspecialchars(mb_substr($proposal['message'], 0, 150)) ?>
                                                    <?= mb_strlen($proposal['message']) > 150 ? '...' : '' ?>
                                                </p>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    
                                    <div class="col-md-4 text-end">
                                        <a href="/business/<?= $proposal['project_id'] ?>" 
                                           class="btn btn-outline-success">
                                            <i class="bi bi-eye"></i> 프로젝트 보기
                                        </a>
                                        
                                        <?php if ($proposal['status'] === 'pending'): ?>
                                            <button class="btn btn-outline-danger mt-2">
                                                <i class="bi bi-x-circle"></i> 제안 철회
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
