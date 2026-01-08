<section class="py-5">
    <div class="container">
        <h1 class="fw-bold mb-4">
            <i class="bi bi-person-circle"></i> 마이페이지
        </h1>
        
        <div class="row g-4">
            <!-- 사이드바 -->
            <div class="col-md-3">
                <div class="list-group">
                    <a href="/member/mypage" class="list-group-item list-group-item-action active">
                        <i class="bi bi-house-door"></i> 대시보드
                    </a>
                    <a href="/member/profile" class="list-group-item list-group-item-action">
                        <i class="bi bi-person"></i> 프로필 수정
                    </a>
                    <a href="/policy/list" class="list-group-item list-group-item-action">
                        <i class="bi bi-file-earmark-text"></i> 정책사업 신청
                    </a>
                    <a href="/business/list" class="list-group-item list-group-item-action">
                        <i class="bi bi-briefcase"></i> 비즈니스 프로젝트
                    </a>
                    <a href="/member/logout" class="list-group-item list-group-item-action text-danger">
                        <i class="bi bi-box-arrow-right"></i> 로그아웃
                    </a>
                </div>
            </div>
            
            <!-- 메인 컨텐츠 -->
            <div class="col-md-9">
                <!-- 환영 메시지 -->
                <div class="card mb-4 border-primary">
                    <div class="card-body">
                        <h5 class="card-title">
                            <i class="bi bi-emoji-smile text-primary"></i> 
                            환영합니다, <?= htmlspecialchars($user['username']) ?>님!
                        </h5>
                        <p class="card-text mb-0">
                            <small class="text-muted">
                                <i class="bi bi-envelope"></i> <?= htmlspecialchars($user['email']) ?>
                                &nbsp;&nbsp;|&nbsp;&nbsp;
                                <i class="bi bi-calendar"></i> 가입일: <?= date('Y-m-d', strtotime($user['created_at'])) ?>
                            </small>
                        </p>
                    </div>
                </div>
                
                <!-- 활동 통계 -->
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-file-earmark-text text-primary" style="font-size: 2.5rem;"></i>
                                <h3 class="fw-bold mt-2 mb-0"><?= $stats['policy_applications'] ?></h3>
                                <p class="text-muted mb-0">정책사업 신청</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-briefcase text-success" style="font-size: 2.5rem;"></i>
                                <h3 class="fw-bold mt-2 mb-0"><?= $stats['business_proposals'] ?></h3>
                                <p class="text-muted mb-0">비즈니스 제안</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card text-center">
                            <div class="card-body">
                                <i class="bi bi-robot text-info" style="font-size: 2.5rem;"></i>
                                <h3 class="fw-bold mt-2 mb-0"><?= $stats['ai_chat_count'] ?></h3>
                                <p class="text-muted mb-0">AI 챗봇 사용</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- 최근 정책사업 신청 -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <i class="bi bi-file-earmark-text"></i> 최근 정책사업 신청
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentPolicyApplications)): ?>
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i> 
                                아직 신청한 정책사업이 없습니다.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>프로젝트명</th>
                                            <th>신청일</th>
                                            <th>상태</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentPolicyApplications as $app): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($app['project_name']) ?></td>
                                                <td><?= date('Y-m-d', strtotime($app['created_at'])) ?></td>
                                                <td>
                                                    <?php
                                                    $statusClass = match($app['status']) {
                                                        'submitted' => 'badge bg-info',
                                                        'approved' => 'badge bg-success',
                                                        'rejected' => 'badge bg-danger',
                                                        default => 'badge bg-secondary'
                                                    };
                                                    $statusText = match($app['status']) {
                                                        'submitted' => '제출',
                                                        'approved' => '승인',
                                                        'rejected' => '거절',
                                                        default => '대기'
                                                    };
                                                    ?>
                                                    <span class="<?= $statusClass ?>"><?= $statusText ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- 최근 비즈니스 제안 -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <i class="bi bi-briefcase"></i> 최근 비즈니스 제안
                    </div>
                    <div class="card-body">
                        <?php if (empty($recentBusinessProposals)): ?>
                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle"></i> 
                                아직 제안한 비즈니스 프로젝트가 없습니다.
                            </div>
                        <?php else: ?>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>프로젝트명</th>
                                            <th>제안일</th>
                                            <th>상태</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($recentBusinessProposals as $proposal): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($proposal['project_name']) ?></td>
                                                <td><?= date('Y-m-d', strtotime($proposal['created_at'])) ?></td>
                                                <td>
                                                    <?php
                                                    $statusClass = match($proposal['status']) {
                                                        'submitted' => 'badge bg-info',
                                                        'matched' => 'badge bg-success',
                                                        'rejected' => 'badge bg-danger',
                                                        default => 'badge bg-secondary'
                                                    };
                                                    $statusText = match($proposal['status']) {
                                                        'submitted' => '제출',
                                                        'matched' => '매칭',
                                                        'rejected' => '거절',
                                                        default => '대기'
                                                    };
                                                    ?>
                                                    <span class="<?= $statusClass ?>"><?= $statusText ?></span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- 빠른 작업 -->
                <div class="card">
                    <div class="card-header bg-light">
                        <i class="bi bi-lightning"></i> 빠른 작업
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <a href="/policy/list" class="btn btn-outline-primary w-100">
                                    <i class="bi bi-file-earmark-plus"></i> 정책사업 신청
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/business/register" class="btn btn-outline-success w-100">
                                    <i class="bi bi-briefcase-fill"></i> 프로젝트 등록
                                </a>
                            </div>
                            <div class="col-md-4">
                                <a href="/member/profile" class="btn btn-outline-secondary w-100">
                                    <i class="bi bi-person-gear"></i> 프로필 수정
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
