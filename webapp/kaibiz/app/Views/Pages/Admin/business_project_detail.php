<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-briefcase text-primary"></i> <?= htmlspecialchars($project['title'] ?? '비즈니스 프로젝트') ?>
        </h2>
        <a href="/admin/business-projects" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> 목록으로
        </a>
    </div>
    
    <!-- 통계 카드 -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded p-3">
                                <i class="bi bi-folder-check text-info fs-4"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">전체 제안</h6>
                            <h4 class="mb-0 fw-bold"><?= $stats['total_proposals'] ?? 0 ?> 건</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded p-3">
                                <i class="bi bi-check-circle text-success fs-4"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">승인된 제안</h6>
                            <h4 class="mb-0 fw-bold"><?= $stats['approved_proposals'] ?? 0 ?> 건</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded p-3">
                                <i class="bi bi-hourglass-split text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="ms-3">
                            <h6 class="text-muted mb-1">대기 중인 제안</h6>
                            <h4 class="mb-0 fw-bold"><?= $stats['pending_proposals'] ?? 0 ?> 건</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 프로젝트 기본 정보 -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-info-circle text-primary"></i> 프로젝트 기본 정보
            </h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="border-start border-4 border-primary ps-3">
                        <h6 class="text-muted mb-1">프로젝트명</h6>
                        <p class="mb-0 fw-semibold"><?= htmlspecialchars($project['title']) ?></p>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border-start border-4 border-success ps-3">
                        <h6 class="text-muted mb-1">상태</h6>
                        <span class="badge bg-<?= $project['status'] === 'active' ? 'success' : ($project['status'] === 'pending' ? 'warning' : 'secondary') ?>">
                            <?= $project['status'] === 'active' ? '진행중' : ($project['status'] === 'pending' ? '검토중' : ($project['status'] === 'completed' ? '완료' : '종료')) ?>
                        </span>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border-start border-4 border-info ps-3">
                        <h6 class="text-muted mb-1">등록일</h6>
                        <p class="mb-0"><?= date('Y-m-d', strtotime($project['created_at'])) ?></p>
                    </div>
                </div>
            </div>
            
            <hr class="my-3">
            
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="border-start border-4 border-secondary ps-3">
                        <h6 class="text-muted mb-1">프로젝트 유형</h6>
                        <p class="mb-0"><?= htmlspecialchars($project['project_type'] ?? '일반') ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border-start border-4 border-warning ps-3">
                        <h6 class="text-muted mb-1">예산 범위</h6>
                        <p class="mb-0"><?= !empty($project['budget_range']) ? htmlspecialchars($project['budget_range']) : '미정' ?></p>
                    </div>
                </div>
            </div>
            
            <hr class="my-3">
            
            <div class="row g-3">
                <div class="col-12">
                    <h6 class="text-muted mb-2">프로젝트 설명</h6>
                    <div class="bg-light rounded p-3">
                        <p class="mb-0"><?= nl2br(htmlspecialchars($project['description'])) ?></p>
                    </div>
                </div>
            </div>
            
            <hr class="my-3">
            
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="border-start border-4 border-danger ps-3">
                        <h6 class="text-muted mb-1">필요 기술</h6>
                        <p class="mb-0"><?= !empty($project['required_skills']) ? htmlspecialchars($project['required_skills']) : '미정' ?></p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="border-start border-4 border-dark ps-3">
                        <h6 class="text-muted mb-1">프로젝트 기간</h6>
                        <p class="mb-0"><?= !empty($project['duration']) ? htmlspecialchars($project['duration']) : '미정' ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 제안 목록 -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-bottom">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-envelope-paper text-primary"></i> 제안 목록 (<?= count($proposals) ?>개)
            </h5>
        </div>
        <div class="card-body">
            <?php if (!empty($proposals)): ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>제안자</th>
                            <th>제안 내용</th>
                            <th>제안 금액</th>
                            <th>기간</th>
                            <th>상태</th>
                            <th>제안일</th>
                            <th>관리</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($proposals as $proposal): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="ms-2">
                                        <div class="fw-semibold"><?= htmlspecialchars($proposal['username'] ?? '알 수 없음') ?></div>
                                        <small class="text-muted"><?= htmlspecialchars($proposal['email'] ?? '') ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="max-width: 300px; overflow: hidden; text-overflow: ellipsis;">
                                    <?= htmlspecialchars(mb_substr($proposal['proposal_message'] ?? '', 0, 100)) ?>
                                    <?= mb_strlen($proposal['proposal_message'] ?? '') > 100 ? '...' : '' ?>
                                </div>
                            </td>
                            <td>
                                <?php if (!empty($proposal['proposal_amount'])): ?>
                                    <strong><?= number_format($proposal['proposal_amount']) ?> 원</strong>
                                <?php else: ?>
                                    <span class="text-muted">미정</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($proposal['proposal_duration'])): ?>
                                    <?= htmlspecialchars($proposal['proposal_duration']) ?> 일
                                <?php else: ?>
                                    <span class="text-muted">미정</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-<?= $proposal['status'] === 'approved' ? 'success' : ($proposal['status'] === 'pending' ? 'warning' : 'secondary') ?>">
                                    <?= $proposal['status'] === 'approved' ? '승인' : ($proposal['status'] === 'pending' ? '대기중' : '거절') ?>
                                </span>
                            </td>
                            <td><?= date('Y-m-d', strtotime($proposal['created_at'])) ?></td>
                            <td>
                                <?php if ($proposal['status'] === 'pending'): ?>
                                <div class="btn-group btn-group-sm" role="group">
                                    <button class="btn btn-success update-status" 
                                            data-id="<?= $proposal['id'] ?>" 
                                            data-status="approved">
                                        <i class="bi bi-check-circle"></i> 승인
                                    </button>
                                    <button class="btn btn-danger update-status" 
                                            data-id="<?= $proposal['id'] ?>" 
                                            data-status="rejected">
                                        <i class="bi bi-x-circle"></i> 거절
                                    </button>
                                </div>
                                <?php else: ?>
                                <span class="text-muted"><i class="bi bi-check-lg"></i> 처리 완료</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="alert alert-info mb-0">
                <i class="bi bi-info-circle"></i> 아직 제안이 없습니다.
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
$(document).ready(function() {
    // 제안 상태 업데이트
    $('.update-status').on('click', function() {
        const proposalId = $(this).data('id');
        const newStatus = $(this).data('status');
        const statusText = newStatus === 'approved' ? '승인' : '거절';
        
        if (!confirm(`이 제안을 ${statusText}하시겠습니까?`)) {
            return;
        }
        
        $.ajax({
            url: `/admin/business-proposals/${proposalId}/status`,
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({ status: newStatus }),
            success: function(response) {
                if (response.success) {
                    alert('상태가 업데이트되었습니다.');
                    location.reload();
                } else {
                    alert(response.message || '상태 업데이트에 실패했습니다.');
                }
            },
            error: function() {
                alert('서버 오류가 발생했습니다.');
            }
        });
    });
});
</script>
