<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold mb-0">
            <i class="bi bi-file-earmark-text text-primary"></i> <?= htmlspecialchars($project['title']) ?>
        </h2>
        <a href="/admin/policy-projects" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> 목록으로
        </a>
    </div>
    
    <!-- 통계 카드 -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded p-3">
                                <i class="bi bi-clipboard-check text-primary fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-0">전체 신청</p>
                            <h4 class="mb-0"><?= $stats['total_applications'] ?>건</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-warning bg-opacity-10 rounded p-3">
                                <i class="bi bi-clock-history text-warning fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-0">심사 대기</p>
                            <h4 class="mb-0"><?= $stats['pending'] ?>건</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-success bg-opacity-10 rounded p-3">
                                <i class="bi bi-check-circle text-success fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-0">승인</p>
                            <h4 class="mb-0"><?= $stats['approved'] ?>건</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-danger bg-opacity-10 rounded p-3">
                                <i class="bi bi-x-circle text-danger fs-4"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="text-muted mb-0">반려</p>
                            <h4 class="mb-0"><?= $stats['rejected'] ?>건</h4>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 프로젝트 정보 -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="bi bi-info-circle"></i> 프로젝트 정보</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <p><strong>프로그램명:</strong> <?= htmlspecialchars($project['title']) ?></p>
                    <p><strong>기관:</strong> <?= htmlspecialchars($project['organization'] ?? '-') ?></p>
                    <p><strong>신청 기간:</strong> 
                        <?= date('Y-m-d', strtotime($project['start_date'])) ?> ~ 
                        <?= date('Y-m-d', strtotime($project['end_date'])) ?>
                    </p>
                </div>
                <div class="col-md-6">
                    <p><strong>예산:</strong> <?= number_format($project['budget'] ?? 0) ?>원</p>
                    <p><strong>상태:</strong> 
                        <?php
                        $statusBadge = [
                            'active' => 'success',
                            'inactive' => 'secondary',
                            'closed' => 'danger'
                        ];
                        $statusText = [
                            'active' => '진행중',
                            'inactive' => '대기',
                            'closed' => '마감'
                        ];
                        ?>
                        <span class="badge bg-<?= $statusBadge[$project['status']] ?? 'secondary' ?>">
                            <?= $statusText[$project['status']] ?? $project['status'] ?>
                        </span>
                    </p>
                    <p><strong>등록일:</strong> <?= date('Y-m-d H:i', strtotime($project['created_at'])) ?></p>
                </div>
            </div>
            <hr>
            <p><strong>설명:</strong></p>
            <p style="white-space: pre-wrap;"><?= htmlspecialchars($project['description']) ?></p>
        </div>
    </div>
    
    <!-- 신청 목록 -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0"><i class="bi bi-list"></i> 신청 목록 (<?= count($applications) ?>건)</h5>
        </div>
        <div class="card-body">
            <?php if (empty($applications)): ?>
                <div class="text-center py-5">
                    <i class="bi bi-inbox fs-1 text-muted"></i>
                    <p class="text-muted mt-3">아직 신청 내역이 없습니다</p>
                </div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>신청자</th>
                                <th>회사명</th>
                                <th>사업자번호</th>
                                <th>신청일</th>
                                <th>상태</th>
                                <th>AI 분석</th>
                                <th>관리</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($applications as $app): ?>
                                <tr>
                                    <td>
                                        <div>
                                            <strong><?= htmlspecialchars($app['username']) ?></strong>
                                            <br>
                                            <small class="text-muted"><?= htmlspecialchars($app['email']) ?></small>
                                        </div>
                                    </td>
                                    <td><?= htmlspecialchars($app['company_name'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($app['business_number'] ?? '-') ?></td>
                                    <td><?= date('Y-m-d H:i', strtotime($app['created_at'])) ?></td>
                                    <td>
                                        <?php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'approved' => 'success',
                                            'rejected' => 'danger'
                                        ];
                                        $statusTexts = [
                                            'pending' => '심사중',
                                            'approved' => '승인',
                                            'rejected' => '반려'
                                        ];
                                        ?>
                                        <span class="badge bg-<?= $statusColors[$app['status']] ?? 'secondary' ?>">
                                            <?= $statusTexts[$app['status']] ?? $app['status'] ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if ($app['ai_analysis']): ?>
                                            <button class="btn btn-sm btn-outline-primary" 
                                                    onclick="showAIAnalysis(<?= $app['id'] ?>)">
                                                <i class="bi bi-robot"></i> 분석 보기
                                            </button>
                                        <?php else: ?>
                                            <button class="btn btn-sm btn-outline-secondary" 
                                                    onclick="runAIAnalysis(<?= $app['id'] ?>)">
                                                <i class="bi bi-robot"></i> AI 분석
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($app['status'] === 'pending'): ?>
                                            <button class="btn btn-sm btn-success" 
                                                    onclick="updateStatus(<?= $app['id'] ?>, 'approved')">
                                                승인
                                            </button>
                                            <button class="btn btn-sm btn-danger" 
                                                    onclick="updateStatus(<?= $app['id'] ?>, 'rejected')">
                                                반려
                                            </button>
                                        <?php else: ?>
                                            <span class="text-muted small">처리 완료</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
// 상태 변경
async function updateStatus(applicationId, status) {
    const statusText = status === 'approved' ? '승인' : '반려';
    
    if (!confirm(`이 신청을 ${statusText}하시겠습니까?`)) {
        return;
    }
    
    const note = prompt('관리자 메모 (선택사항):');
    
    try {
        const response = await fetch(`/admin/policy-applications/${applicationId}/status`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: new URLSearchParams({
                application_id: applicationId,
                status: status,
                admin_note: note || ''
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert(result.message);
            location.reload();
        } else {
            alert(result.message || '처리 중 오류가 발생했습니다');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('네트워크 오류가 발생했습니다');
    }
}

// AI 분석 실행
async function runAIAnalysis(applicationId) {
    if (!confirm('AI 분석을 실행하시겠습니까? (비용이 발생할 수 있습니다)')) {
        return;
    }
    
    try {
        const response = await fetch('/api/ai/policy-analysis', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                project_id: <?= $project['id'] ?>,
                application_id: applicationId
            })
        });
        
        const result = await response.json();
        
        if (result.success) {
            alert('AI 분석이 완료되었습니다');
            location.reload();
        } else {
            alert(result.message || 'AI 분석 중 오류가 발생했습니다');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('네트워크 오류가 발생했습니다');
    }
}

// AI 분석 결과 보기
function showAIAnalysis(applicationId) {
    // TODO: 모달로 AI 분석 결과 표시
    alert('AI 분석 결과 모달 구현 예정');
}
</script>
