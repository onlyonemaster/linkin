<section class="py-5">
    <div class="container">
        <!-- 헤더 -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h1 class="fw-bold">
                    <i class="bi bi-file-earmark-text text-primary"></i> 정책사업
                </h1>
                <p class="text-muted">정부 지원사업 및 정책 프로젝트를 확인하고 신청하세요</p>
            </div>
            <div class="col-md-4 text-end">
                <a href="/policy/my-applications" class="btn btn-outline-primary">
                    <i class="bi bi-list-check"></i> 내 신청 내역
                </a>
            </div>
        </div>
        
        <!-- 검색 및 필터 -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="/policy/list">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="프로젝트명으로 검색..." 
                                   value="<?= htmlspecialchars($search ?? '') ?>">
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select">
                                <option value="">전체 카테고리</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" 
                                            <?= ($category ?? '') == $cat['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['category_name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="status" class="form-select">
                                <option value="">전체 상태</option>
                                <option value="open" <?= ($status ?? 'open') == 'open' ? 'selected' : '' ?>>모집중</option>
                                <option value="closed" <?= ($status ?? '') == 'closed' ? 'selected' : '' ?>>마감</option>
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
                현재 진행중인 정책사업이 없습니다.
            </div>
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
                                    <span class="<?= $statusClass ?>"><?= $statusText ?></span>
                                    
                                    <?php if ($project['application_end']): ?>
                                        <?php
                                        $today = new DateTime();
                                        $endDate = new DateTime($project['application_end']);
                                        $diff = $today->diff($endDate);
                                        if ($diff->invert == 0 && $diff->days <= 7):
                                        ?>
                                            <span class="badge bg-warning text-dark ms-1">
                                                <i class="bi bi-clock"></i> D-<?= $diff->days ?>
                                            </span>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- 프로젝트명 -->
                                <h5 class="card-title">
                                    <a href="/policy/<?= $project['id'] ?>" class="text-decoration-none text-dark">
                                        <?= htmlspecialchars($project['title']) ?>
                                    </a>
                                </h5>
                                
                                <!-- 설명 -->
                                <p class="card-text text-muted small">
                                    <?= htmlspecialchars(mb_substr($project['description'] ?? '', 0, 100)) ?>
                                    <?= mb_strlen($project['description'] ?? '') > 100 ? '...' : '' ?>
                                </p>
                                
                                <!-- 메타 정보 -->
                                <div class="small text-muted mb-3">
                                    <?php if ($project['budget']): ?>
                                        <div class="mb-1">
                                            <i class="bi bi-cash-stack"></i> 
                                            예산: <?= number_format($project['budget']) ?>원
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($project['application_end']): ?>
                                        <div class="mb-1">
                                            <i class="bi bi-calendar-event"></i> 
                                            마감: <?= date('Y-m-d', strtotime($project['application_end'])) ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div>
                                        <i class="bi bi-eye"></i> 조회 <?= $project['view_count'] ?>
                                        &nbsp;|&nbsp;
                                        <i class="bi bi-file-earmark-text"></i> 신청 <?= $project['application_count'] ?>
                                    </div>
                                </div>
                                
                                <!-- 액션 버튼 -->
                                <div class="d-grid">
                                    <a href="/policy/<?= $project['id'] ?>" class="btn btn-outline-primary">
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
