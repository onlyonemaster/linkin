<section class="py-5">
    <div class="container">
        <!-- 뒤로가기 -->
        <div class="mb-3">
            <a href="/business/list" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> 목록으로
            </a>
        </div>
        
        <!-- 프로젝트 헤더 -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-8">
                        <!-- 상태 배지 -->
                        <div class="mb-2">
                            <?php
                            $statusClass = match($project['status']) {
                                'open' => 'badge bg-success',
                                'in_progress' => 'badge bg-info',
                                'completed' => 'badge bg-primary',
                                'cancelled' => 'badge bg-secondary',
                                default => 'badge bg-secondary'
                            };
                            $statusText = match($project['status']) {
                                'open' => '모집중',
                                'in_progress' => '진행중',
                                'completed' => '완료',
                                'cancelled' => '취소',
                                default => '대기'
                            };
                            ?>
                            <span class="<?= $statusClass ?> fs-6"><?= $statusText ?></span>
                            
                            <?php if ($project['priority'] === 'urgent'): ?>
                                <span class="badge bg-danger fs-6 ms-2">
                                    <i class="bi bi-exclamation-triangle"></i> 긴급
                                </span>
                            <?php endif; ?>
                            
                            <?php if ($project['work_type']): ?>
                                <?php
                                $workTypeText = match($project['work_type']) {
                                    'remote' => '원격 근무',
                                    'onsite' => '상주 근무',
                                    'hybrid' => '혼합 근무',
                                    default => ''
                                };
                                ?>
                                <span class="badge bg-light text-dark ms-2"><?= $workTypeText ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <!-- 프로젝트명 -->
                        <h1 class="fw-bold mb-3"><?= htmlspecialchars($project['title']) ?></h1>
                        
                        <!-- 메타 정보 -->
                        <div class="text-muted">
                            <span><i class="bi bi-person"></i> <?= htmlspecialchars($project['client_name']) ?></span>
                            &nbsp;|&nbsp;
                            <span><i class="bi bi-eye"></i> 조회 <?= $project['view_count'] ?></span>
                            &nbsp;|&nbsp;
                            <span><i class="bi bi-chat-dots"></i> 제안 <?= $project['proposal_count'] ?></span>
                            &nbsp;|&nbsp;
                            <span><i class="bi bi-calendar"></i> <?= date('Y-m-d', strtotime($project['created_at'])) ?></span>
                        </div>
                    </div>
                    
                    <div class="col-md-4 text-end">
                        <?php if ($hasProposed): ?>
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="bi bi-check-circle"></i> 제안 완료
                            </button>
                            <?php if ($myProposal): ?>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        제안일: <?= date('Y-m-d', strtotime($myProposal['created_at'])) ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                        <?php elseif ($project['status'] === 'open'): ?>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <?php if ($project['client_id'] == $_SESSION['user_id']): ?>
                                    <button class="btn btn-secondary btn-lg" disabled>
                                        <i class="bi bi-person-check"></i> 내 프로젝트
                                    </button>
                                <?php else: ?>
                                    <a href="/business/propose/<?= $project['id'] ?>" class="btn btn-success btn-lg">
                                        <i class="bi bi-send"></i> 제안하기
                                    </a>
                                <?php endif; ?>
                            <?php else: ?>
                                <a href="/member/login" class="btn btn-success btn-lg">
                                    <i class="bi bi-box-arrow-in-right"></i> 로그인 후 제안
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="bi bi-x-circle"></i> 마감됨
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="row">
            <!-- 메인 컨텐츠 -->
            <div class="col-md-8">
                <!-- 프로젝트 설명 -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <i class="bi bi-file-text"></i> 프로젝트 설명
                    </div>
                    <div class="card-body">
                        <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($project['description'] ?? '설명이 없습니다.') ?></p>
                    </div>
                </div>
                
                <!-- 요구사항 -->
                <?php if ($project['requirements']): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-warning">
                            <i class="bi bi-clipboard-check"></i> 요구사항
                        </div>
                        <div class="card-body">
                            <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($project['requirements']) ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- 기술 스택 -->
                <?php
                $techStack = json_decode($project['tech_stack'] ?? '[]', true);
                if (!empty($techStack) && is_array($techStack)):
                ?>
                    <div class="card mb-4">
                        <div class="card-header bg-primary text-white">
                            <i class="bi bi-code-slash"></i> 기술 스택
                        </div>
                        <div class="card-body">
                            <?php foreach ($techStack as $tech): ?>
                                <span class="badge bg-secondary me-2 mb-2"><?= htmlspecialchars($tech) ?></span>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- 최근 제안 -->
                <?php if (!empty($recentProposals)): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <i class="bi bi-chat-dots"></i> 최근 제안 (<?= count($recentProposals) ?>개)
                        </div>
                        <div class="card-body">
                            <div class="list-group">
                                <?php foreach ($recentProposals as $proposal): ?>
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between">
                                            <strong><?= htmlspecialchars($proposal['username']) ?></strong>
                                            <small class="text-muted">
                                                <?= date('Y-m-d H:i', strtotime($proposal['created_at'])) ?>
                                            </small>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- 사이드바 -->
            <div class="col-md-4">
                <!-- 프로젝트 정보 -->
                <div class="card mb-4">
                    <div class="card-header bg-light">
                        <i class="bi bi-info-circle"></i> 프로젝트 정보
                    </div>
                    <div class="card-body">
                        <?php if ($project['budget_min'] && $project['budget_max']): ?>
                            <div class="mb-3">
                                <strong><i class="bi bi-cash-stack"></i> 예산</strong>
                                <div class="text-success fw-bold fs-6">
                                    <?= number_format($project['budget_min']) ?>원
                                    ~
                                    <?= number_format($project['budget_max']) ?>원
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($project['duration_months']): ?>
                            <div class="mb-3">
                                <strong><i class="bi bi-calendar-range"></i> 예상 기간</strong>
                                <div><?= $project['duration_months'] ?>개월</div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($project['start_date']): ?>
                            <div class="mb-3">
                                <strong><i class="bi bi-calendar-event"></i> 시작일</strong>
                                <div><?= date('Y-m-d', strtotime($project['start_date'])) ?></div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($project['deadline']): ?>
                            <div class="mb-3">
                                <strong><i class="bi bi-calendar-x"></i> 마감일</strong>
                                <div><?= date('Y-m-d', strtotime($project['deadline'])) ?></div>
                                
                                <?php
                                $today = new DateTime();
                                $deadline = new DateTime($project['deadline']);
                                $diff = $today->diff($deadline);
                                if ($diff->invert == 0):
                                ?>
                                    <div class="alert alert-warning mt-2 mb-0 p-2 small">
                                        <i class="bi bi-clock"></i> <strong>D-<?= $diff->days ?></strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($project['team_size']): ?>
                            <div class="mb-3">
                                <strong><i class="bi bi-people"></i> 팀 규모</strong>
                                <div><?= $project['team_size'] ?>명</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- 액션 버튼 -->
                <div class="d-grid gap-2">
                    <?php if ($hasProposed): ?>
                        <button class="btn btn-secondary" disabled>
                            <i class="bi bi-check-circle"></i> 제안 완료
                        </button>
                    <?php elseif ($project['status'] === 'open'): ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <?php if ($project['client_id'] == $_SESSION['user_id']): ?>
                                <button class="btn btn-secondary" disabled>
                                    <i class="bi bi-person-check"></i> 내 프로젝트
                                </button>
                            <?php else: ?>
                                <a href="/business/propose/<?= $project['id'] ?>" class="btn btn-success">
                                    <i class="bi bi-send"></i> 제안하기
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="/member/login" class="btn btn-success">
                                <i class="bi bi-box-arrow-in-right"></i> 로그인 후 제안
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled>
                            <i class="bi bi-x-circle"></i> 마감됨
                        </button>
                    <?php endif; ?>
                    
                    <a href="/business/list" class="btn btn-outline-secondary">
                        <i class="bi bi-list"></i> 목록으로
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
