<div class="container-fluid">
    <h1 class="fw-bold mb-4">
        <i class="bi bi-folder text-primary"></i> 프로젝트 통합 관리
    </h1>
    
    <!-- 통계 카드 -->
    <div class="row mb-4">
        <!-- 정책사업 통계 -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-text"></i> 정책사업
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-3">
                            <h3 class="fw-bold text-primary"><?= $policyStats['total'] ?></h3>
                            <small class="text-muted">전체</small>
                        </div>
                        <div class="col-3">
                            <h3 class="fw-bold text-success"><?= $policyStats['open'] ?></h3>
                            <small class="text-muted">진행중</small>
                        </div>
                        <div class="col-3">
                            <h3 class="fw-bold text-secondary"><?= $policyStats['closed'] ?></h3>
                            <small class="text-muted">종료</small>
                        </div>
                        <div class="col-3">
                            <h3 class="fw-bold text-info"><?= $policyStats['applications'] ?></h3>
                            <small class="text-muted">신청건</small>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="/admin/policy-projects" class="btn btn-primary">
                            <i class="bi bi-arrow-right"></i> 정책사업 관리
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- 비즈니스 프로젝트 통계 -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">
                        <i class="bi bi-briefcase"></i> 비즈니스 프로젝트
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-3">
                            <h3 class="fw-bold text-primary"><?= $businessStats['total'] ?></h3>
                            <small class="text-muted">전체</small>
                        </div>
                        <div class="col-3">
                            <h3 class="fw-bold text-success"><?= $businessStats['open'] ?></h3>
                            <small class="text-muted">모집중</small>
                        </div>
                        <div class="col-3">
                            <h3 class="fw-bold text-warning"><?= $businessStats['in_progress'] ?></h3>
                            <small class="text-muted">진행중</small>
                        </div>
                        <div class="col-3">
                            <h3 class="fw-bold text-info"><?= $businessStats['proposals'] ?></h3>
                            <small class="text-muted">제안건</small>
                        </div>
                    </div>
                    <div class="text-center mt-3">
                        <a href="/admin/business-projects" class="btn btn-info text-white">
                            <i class="bi bi-arrow-right"></i> 비즈니스 프로젝트 관리
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 최근 프로젝트 -->
    <div class="row">
        <!-- 최근 정책사업 -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> 최근 정책사업
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recentPolicyProjects)): ?>
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle"></i> 등록된 정책사업이 없습니다.
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recentPolicyProjects as $project): ?>
                                <a href="/admin/policy-projects/<?= $project['id'] ?>" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><?= htmlspecialchars($project['title']) ?></h6>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i> 
                                                <?= date('Y-m-d H:i', strtotime($project['created_at'])) ?>
                                            </small>
                                        </div>
                                        <span class="badge bg-<?= $project['status'] === 'open' ? 'success' : 'secondary' ?>">
                                            <?= $project['status'] === 'open' ? '진행중' : '종료' ?>
                                        </span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- 최근 비즈니스 프로젝트 -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-light">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history"></i> 최근 비즈니스 프로젝트
                    </h5>
                </div>
                <div class="card-body">
                    <?php if (empty($recentBusinessProjects)): ?>
                        <div class="alert alert-info mb-0">
                            <i class="bi bi-info-circle"></i> 등록된 비즈니스 프로젝트가 없습니다.
                        </div>
                    <?php else: ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($recentBusinessProjects as $project): ?>
                                <a href="/admin/business-projects/<?= $project['id'] ?>" 
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1"><?= htmlspecialchars($project['title']) ?></h6>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar"></i> 
                                                <?= date('Y-m-d H:i', strtotime($project['created_at'])) ?>
                                            </small>
                                        </div>
                                        <?php
                                        $statusMap = [
                                            'open' => ['class' => 'success', 'text' => '모집중'],
                                            'in_progress' => ['class' => 'warning', 'text' => '진행중'],
                                            'completed' => ['class' => 'secondary', 'text' => '완료'],
                                            'cancelled' => ['class' => 'danger', 'text' => '취소'],
                                        ];
                                        $status = $statusMap[$project['status']] ?? ['class' => 'secondary', 'text' => '종료'];
                                        ?>
                                        <span class="badge bg-<?= $status['class'] ?>">
                                            <?= $status['text'] ?>
                                        </span>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
