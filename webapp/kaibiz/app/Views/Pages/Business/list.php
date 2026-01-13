<section class="py-5">
    <div class="container">
        <!-- 헤더 -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h1 class="fw-bold">
                    <i class="bi bi-briefcase text-success"></i> 비즈니스 프로젝트
                </h1>
                <p class="text-muted">AI 비즈니스 프로젝트에 참여하고 협업하세요</p>
            </div>
            <div class="col-md-4 text-end">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <a href="/business/register" class="btn btn-success me-2">
                        <i class="bi bi-plus-circle"></i> 프로젝트 등록
                    </a>
                    <a href="/business/my-proposals" class="btn btn-outline-success">
                        <i class="bi bi-list-check"></i> 내 제안
                    </a>
                <?php else: ?>
                    <a href="/member/login" class="btn btn-success">
                        <i class="bi bi-box-arrow-in-right"></i> 로그인
                    </a>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- 검색 및 필터 -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="/business/list">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="프로젝트명으로 검색..." 
                                   value="<?= htmlspecialchars($search ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="work_type" class="form-select">
                                <option value="">전체 근무형태</option>
                                <option value="remote" <?= ($workType ?? '') == 'remote' ? 'selected' : '' ?>>원격</option>
                                <option value="onsite" <?= ($workType ?? '') == 'onsite' ? 'selected' : '' ?>>상주</option>
                                <option value="hybrid" <?= ($workType ?? '') == 'hybrid' ? 'selected' : '' ?>>혼합</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">전체 상태</option>
                                <option value="open" <?= ($status ?? 'open') == 'open' ? 'selected' : '' ?>>모집중</option>
                                <option value="in_progress" <?= ($status ?? '') == 'in_progress' ? 'selected' : '' ?>>진행중</option>
                                <option value="completed" <?= ($status ?? '') == 'completed' ? 'selected' : '' ?>>완료</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> 검색
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- 프로젝트 목록 -->
        <?php if (empty($projects)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                현재 진행중인 비즈니스 프로젝트가 없습니다.
            </div>
            
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="text-center mt-4">
                    <a href="/business/register" class="btn btn-success btn-lg">
                        <i class="bi bi-plus-circle"></i> 첫 프로젝트 등록하기
                    </a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($projects as $project): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 hover-shadow">
                            <div class="card-body">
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
                                    <span class="<?= $statusClass ?>"><?= $statusText ?></span>
                                    
                                    <?php if ($project['priority'] === 'urgent'): ?>
                                        <span class="badge bg-danger ms-1">
                                            <i class="bi bi-exclamation-triangle"></i> 긴급
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($project['work_type']): ?>
                                        <?php
                                        $workTypeText = match($project['work_type']) {
                                            'remote' => '원격',
                                            'onsite' => '상주',
                                            'hybrid' => '혼합',
                                            default => ''
                                        };
                                        ?>
                                        <span class="badge bg-light text-dark ms-1"><?= $workTypeText ?></span>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- 프로젝트명 -->
                                <h5 class="card-title">
                                    <a href="/business/<?= $project['id'] ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($project['title']) ?>
                                    </a>
                                </h5>
                                
                                <!-- 설명 -->
                                <p class="card-text text-muted small">
                                    <?= htmlspecialchars(mb_substr($project['description'] ?? '', 0, 100)) ?>
                                    <?= mb_strlen($project['description'] ?? '') > 100 ? '...' : '' ?>
                                </p>
                                
                                <!-- 기술 스택 -->
                                <?php
                                $techStack = json_decode($project['tech_stack'] ?? '[]', true);
                                if (!empty($techStack) && is_array($techStack)):
                                ?>
                                    <div class="mb-3">
                                        <?php foreach (array_slice($techStack, 0, 3) as $tech): ?>
                                            <span class="badge bg-secondary small"><?= htmlspecialchars($tech) ?></span>
                                        <?php endforeach; ?>
                                        <?php if (count($techStack) > 3): ?>
                                            <span class="badge bg-secondary small">+<?= count($techStack) - 3 ?></span>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                                
                                <!-- 메타 정보 -->
                                <div class="small text-muted mb-3">
                                    <?php if ($project['budget_min'] && $project['budget_max']): ?>
                                        <div class="mb-1">
                                            <i class="bi bi-cash-stack"></i> 
                                            <?= number_format($project['budget_min']) ?>~<?= number_format($project['budget_max']) ?>원
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($project['deadline']): ?>
                                        <div class="mb-1">
                                            <i class="bi bi-calendar-event"></i> 
                                            마감: <?= date('Y-m-d', strtotime($project['deadline'])) ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div>
                                        <i class="bi bi-eye"></i> 조회 <?= $project['view_count'] ?>
                                        &nbsp;|&nbsp;
                                        <i class="bi bi-chat-dots"></i> 제안 <?= $project['proposal_count'] ?>
                                    </div>
                                </div>
                                
                                <!-- 액션 버튼 -->
                                <div class="d-grid">
                                    <a href="/business/<?= $project['id'] ?>" class="btn btn-outline-success">
                                        <i class="bi bi-eye"></i> 상세보기
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<style>
.hover-shadow {
    transition: all 0.3s ease;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
}
</style>
