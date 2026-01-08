<section class="py-5">
    <div class="container">
        <!-- 뒤로가기 -->
        <div class="mb-3">
            <a href="/policy/list" class="btn btn-outline-secondary btn-sm">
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
                                'closed' => 'badge bg-secondary',
                                'in_progress' => 'badge bg-info',
                                'completed' => 'badge bg-primary',
                                default => 'badge bg-secondary'
                            };
                            $statusText = match($project['status']) {
                                'open' => '모집중',
                                'closed' => '마감',
                                'in_progress' => '진행중',
                                'completed' => '완료',
                                default => '대기'
                            };
                            ?>
                            <span class="<?= $statusClass ?> fs-6"><?= $statusText ?></span>
                            <span class="badge bg-light text-dark ms-2"><?= htmlspecialchars($project['category_name']) ?></span>
                        </div>
                        
                        <!-- 프로젝트명 -->
                        <h1 class="fw-bold mb-3"><?= htmlspecialchars($project['title']) ?></h1>
                        
                        <!-- 메타 정보 -->
                        <div class="text-muted">
                            <span><i class="bi bi-eye"></i> 조회 <?= $project['view_count'] ?></span>
                            &nbsp;|&nbsp;
                            <span><i class="bi bi-file-earmark-text"></i> 신청 <?= $project['application_count'] ?></span>
                            &nbsp;|&nbsp;
                            <span><i class="bi bi-calendar"></i> <?= date('Y-m-d', strtotime($project['created_at'])) ?></span>
                        </div>
                    </div>
                    
                    <div class="col-md-4 text-end">
                        <?php if ($hasApplied): ?>
                            <button class="btn btn-secondary btn-lg" disabled>
                                <i class="bi bi-check-circle"></i> 신청 완료
                            </button>
                            <?php if ($myApplication): ?>
                                <div class="mt-2">
                                    <small class="text-muted">
                                        신청일: <?= date('Y-m-d', strtotime($myApplication['created_at'])) ?>
                                    </small>
                                </div>
                            <?php endif; ?>
                        <?php elseif ($project['status'] === 'open'): ?>
                            <?php if (isset($_SESSION['user_id'])): ?>
                                <a href="/policy/apply/<?= $project['id'] ?>" class="btn btn-primary btn-lg">
                                    <i class="bi bi-pencil-square"></i> 신청하기
                                </a>
                            <?php else: ?>
                                <a href="/member/login" class="btn btn-primary btn-lg">
                                    <i class="bi bi-box-arrow-in-right"></i> 로그인 후 신청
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
                    <div class="card-header bg-primary text-white">
                        <i class="bi bi-file-text"></i> 프로젝트 설명
                    </div>
                    <div class="card-body">
                        <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($project['description'] ?? '설명이 없습니다.') ?></p>
                    </div>
                </div>
                
                <!-- 프로젝트 목표 -->
                <?php if ($project['objectives']): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-success text-white">
                            <i class="bi bi-bullseye"></i> 프로젝트 목표
                        </div>
                        <div class="card-body">
                            <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($project['objectives']) ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- 지원 요건 -->
                <?php if ($project['requirements']): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-warning">
                            <i class="bi bi-clipboard-check"></i> 지원 요건
                        </div>
                        <div class="card-body">
                            <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($project['requirements']) ?></p>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- 필요 서류 -->
                <?php if ($project['documents_required']): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-info text-white">
                            <i class="bi bi-files"></i> 제출 서류
                        </div>
                        <div class="card-body">
                            <?php
                            $documents = json_decode($project['documents_required'], true);
                            if (is_array($documents)):
                            ?>
                                <ul class="mb-0">
                                    <?php foreach ($documents as $doc): ?>
                                        <li><?= htmlspecialchars($doc) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php else: ?>
                                <p class="mb-0" style="white-space: pre-wrap;"><?= htmlspecialchars($project['documents_required']) ?></p>
                            <?php endif; ?>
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
                        <?php if ($project['budget']): ?>
                            <div class="mb-3">
                                <strong><i class="bi bi-cash-stack"></i> 예산</strong>
                                <div class="text-primary fw-bold fs-5">
                                    <?= number_format($project['budget']) ?>원
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($project['start_date'] && $project['end_date']): ?>
                            <div class="mb-3">
                                <strong><i class="bi bi-calendar-range"></i> 사업 기간</strong>
                                <div>
                                    <?= date('Y-m-d', strtotime($project['start_date'])) ?>
                                    ~
                                    <?= date('Y-m-d', strtotime($project['end_date'])) ?>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($project['application_start'] && $project['application_end']): ?>
                            <div class="mb-3">
                                <strong><i class="bi bi-calendar-event"></i> 신청 기간</strong>
                                <div>
                                    <?= date('Y-m-d', strtotime($project['application_start'])) ?>
                                    ~
                                    <?= date('Y-m-d', strtotime($project['application_end'])) ?>
                                </div>
                                
                                <?php
                                $today = new DateTime();
                                $endDate = new DateTime($project['application_end']);
                                $diff = $today->diff($endDate);
                                if ($diff->invert == 0):
                                ?>
                                    <div class="alert alert-warning mt-2 mb-0 p-2 small">
                                        <i class="bi bi-clock"></i> <strong>D-<?= $diff->days ?></strong>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- 담당자 정보 -->
                <?php if ($project['contact_person'] || $project['contact_email'] || $project['contact_phone']): ?>
                    <div class="card mb-4">
                        <div class="card-header bg-light">
                            <i class="bi bi-person-lines-fill"></i> 담당자 정보
                        </div>
                        <div class="card-body">
                            <?php if ($project['contact_person']): ?>
                                <div class="mb-2">
                                    <strong>담당자</strong>
                                    <div><?= htmlspecialchars($project['contact_person']) ?></div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($project['contact_phone']): ?>
                                <div class="mb-2">
                                    <strong>전화</strong>
                                    <div>
                                        <a href="tel:<?= htmlspecialchars($project['contact_phone']) ?>">
                                            <?= htmlspecialchars($project['contact_phone']) ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            
                            <?php if ($project['contact_email']): ?>
                                <div>
                                    <strong>이메일</strong>
                                    <div>
                                        <a href="mailto:<?= htmlspecialchars($project['contact_email']) ?>">
                                            <?= htmlspecialchars($project['contact_email']) ?>
                                        </a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- 액션 버튼 -->
                <div class="d-grid gap-2">
                    <?php if ($hasApplied): ?>
                        <button class="btn btn-secondary" disabled>
                            <i class="bi bi-check-circle"></i> 신청 완료
                        </button>
                    <?php elseif ($project['status'] === 'open'): ?>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="/policy/apply/<?= $project['id'] ?>" class="btn btn-primary">
                                <i class="bi bi-pencil-square"></i> 신청하기
                            </a>
                        <?php else: ?>
                            <a href="/member/login" class="btn btn-primary">
                                <i class="bi bi-box-arrow-in-right"></i> 로그인 후 신청
                            </a>
                        <?php endif; ?>
                    <?php else: ?>
                        <button class="btn btn-secondary" disabled>
                            <i class="bi bi-x-circle"></i> 마감됨
                        </button>
                    <?php endif; ?>
                    
                    <a href="/policy/list" class="btn btn-outline-secondary">
                        <i class="bi bi-list"></i> 목록으로
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
