<section class="py-5">
    <div class="container">
        <!-- 헤더 -->
        <div class="row mb-4">
            <div class="col-md-8">
                <h1 class="fw-bold">
                    <i class="bi bi-file-earmark-text text-primary"></i> 정책사업
                </h1>
                <p class="text-muted">정부 지원사업 정책을 한눈에 확인하고 원본 정보를 바로 확인하세요</p>
            </div>
            <div class="col-md-4 text-end">
                <span class="badge bg-primary fs-6">총 <?= number_format($total) ?>개</span>
            </div>
        </div>
        
        <!-- 검색 및 필터 -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="/policy/list">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control" 
                                   placeholder="정책사업명으로 검색..." 
                                   value="<?= htmlspecialchars($search ?? '') ?>">
                        </div>
                        
                        <!-- 🆕 분야 드롭다운 -->
                        <div class="col-md-3">
                            <select name="category" class="form-select">
                                <option value="">전체 분야</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= htmlspecialchars($cat['name']) ?>" 
                                            <?= ($category ?? '') == $cat['name'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="col-md-3">
                            <select name="organization" class="form-select">
                                <option value="">전체 담당기관</option>
                                <?php foreach ($organizations as $org): ?>
                                    <?php if (!empty($org['organization'])): ?>
                                        <option value="<?= htmlspecialchars($org['organization']) ?>" 
                                                <?= ($organization ?? '') == $org['organization'] ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($org['organization']) ?>
                                        </option>
                                    <?php endif; ?>
                                <?php endforeach; ?>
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
        
        <!-- 정책사업 카드 목록 -->
        <?php if (empty($policies)): ?>
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> 
                현재 등록된 정책사업이 없습니다.
            </div>
        <?php else: ?>
            <div class="row g-4 mb-4">
                <?php foreach ($policies as $policy): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card h-100 hover-shadow policy-card">
                            <div class="card-body">
                                <!-- 담당기관 & 분야 배지 -->
                                <div class="mb-2">
                                    <span class="badge bg-success">
                                        <?= htmlspecialchars($policy['organization'] ?? $policy['source']['name'] ?? '정부기관') ?>
                                    </span>
                                    
                                    <!-- 🆕 분야 배지 -->
                                    <?php if (!empty($policy['categories'])): ?>
                                        <?php foreach ($policy['categories'] as $cat): ?>
                                            <span class="badge ms-1" style="background-color: <?= $cat['color'] ?? '#9E9E9E' ?>">
                                                <i class="<?= $cat['icon'] ?? 'bi-tag' ?>"></i> <?= htmlspecialchars($cat['name']) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                    
                                    <!-- 🆕 모집 상태 배지 -->
                                    <?php
                                    $status = $policy['recruitment_status'] ?? 'ongoing';
                                    $daysRemaining = $policy['days_remaining'] ?? null;
                                    ?>
                                    
                                    <?php if ($status === 'closed'): ?>
                                        <span class="badge bg-secondary ms-1">
                                            <i class="bi bi-x-circle"></i> 마감
                                        </span>
                                    <?php elseif ($status === 'closing_today'): ?>
                                        <span class="badge bg-danger ms-1 fw-bold">
                                            <i class="bi bi-alarm"></i> 오늘 마감!
                                        </span>
                                    <?php elseif ($status === 'closing_soon'): ?>
                                        <span class="badge bg-warning text-dark ms-1">
                                            <i class="bi bi-clock"></i> D-<?= $daysRemaining ?>
                                        </span>
                                    <?php elseif ($status === 'open' && $daysRemaining !== null): ?>
                                        <span class="badge bg-info text-dark ms-1">
                                            <i class="bi bi-calendar-check"></i> 모집중 (D-<?= $daysRemaining ?>)
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-primary ms-1">
                                            <i class="bi bi-infinity"></i> 상시 모집
                                        </span>
                                    <?php endif; ?>
                                </div>
                                
                                <!-- 제목 -->
                                <h5 class="card-title mb-3">
                                    <?= htmlspecialchars($policy['title']) ?>
                                </h5>
                                
                                <!-- 요약 정보 -->
                                <?php if (!empty($policy['summary']) && strlen(trim($policy['summary'])) > 0): ?>
                                    <?php 
                                    // HTML 엔티티 디코딩 후 JavaScript 코드 필터링
                                    $summary = html_entity_decode($policy['summary'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                    $summary = strip_tags($summary);
                                    
                                    // JavaScript 패턴 제거
                                    $summary = preg_replace('/var\s+\w+\s*=/', '', $summary);
                                    $summary = preg_replace('/JSON\.parse/i', '', $summary);
                                    $summary = preg_replace('/function\s*\(/', '', $summary);
                                    $summary = preg_replace('/\[?\{\s*["\']?\w+["\']?\s*:\s*["\']?\w+["\']?/', '', $summary);
                                    $summary = preg_replace('/menuCode|menuNm|upperMenuCode|menuUrl|ppupYn|cnt/i', '', $summary);
                                    
                                    // ( 민원 null null N cnt 4 같은 패턴 제거
                                    $summary = preg_replace('/\(\s*\w+\s+null\s+null\s+\w+\s+\w+\s+\d+/', '', $summary);
                                    $summary = preg_replace('/\(\s*[가-힣]+\s+null/', '', $summary);
                                    $summary = preg_replace('/null\s+null/', '', $summary);
                                    
                                    // 연속된 따옴표, 공백, 특수문자 정리
                                    $summary = preg_replace('/["\';,:\[\]\{\}\(\)]+/', ' ', $summary);
                                    $summary = preg_replace('/\s+/', ' ', $summary);
                                    $summary = trim($summary);
                                    ?>
                                    <?php if (strlen($summary) > 20): ?>
                                        <p class="card-text text-muted small mb-3">
                                            <?= htmlspecialchars(mb_substr($summary, 0, 100)) ?>
                                            <?= mb_strlen($summary) > 100 ? '...' : '' ?>
                                        </p>
                                    <?php endif; ?>
                                <?php endif; ?>
                                
                                <!-- 메타 정보 -->
                                <div class="small text-muted mb-3">
                                    <?php if ($policy['start_date'] || $policy['end_date']): ?>
                                        <div class="mb-1">
                                            <i class="bi bi-calendar-range"></i> 
                                            <strong>기간:</strong> 
                                            <?php if ($policy['start_date']): ?>
                                                <?= date('Y-m-d', strtotime($policy['start_date'])) ?>
                                            <?php else: ?>
                                                미정
                                            <?php endif; ?>
                                            <?php if ($policy['end_date']): ?>
                                                ~ <?= date('Y-m-d', strtotime($policy['end_date'])) ?>
                                            <?php elseif ($policy['start_date']): ?>
                                                ~ 상시
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <?php if ($policy['target_audience']): ?>
                                        <div class="mb-1">
                                            <i class="bi bi-people"></i> 
                                            <?= htmlspecialchars(mb_substr($policy['target_audience'], 0, 30)) ?>
                                            <?= mb_strlen($policy['target_audience']) > 30 ? '...' : '' ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div>
                                        <i class="bi bi-calendar-check"></i> 
                                        공고일: <?= date('Y-m-d', strtotime($policy['collected_at'])) ?>
                                    </div>
                                </div>
                                
                                <!-- 액션 버튼 -->
                                <div class="d-flex gap-2">
                                    <!-- 상세보기 버튼 -->
                                    <button onclick="openPolicyModal('<?= htmlspecialchars($policy['original_url'], ENT_QUOTES) ?>', '<?= htmlspecialchars($policy['title'], ENT_QUOTES) ?>', '<?= $policy['id'] ?>')" 
                                            class="btn btn-outline-primary btn-sm flex-grow-1">
                                        <i class="bi bi-eye"></i> 상세보기
                                    </button>
                                    
                                    <!-- 신청하기 버튼 -->
                                    <?php if ($isLoggedIn ?? false): ?>
                                        <?php if (isset($myApplications[$policy['id']])): ?>
                                            <!-- 이미 신청한 경우 -->
                                            <button class="btn btn-secondary btn-sm flex-grow-1" disabled>
                                                <i class="bi bi-check-circle"></i> 신청완료
                                            </button>
                                        <?php else: ?>
                                            <!-- 신청 가능한 경우 -->
                                            <a href="/policy/apply/<?= $policy['id'] ?>" 
                                               class="btn btn-primary btn-sm flex-grow-1">
                                                <i class="bi bi-file-earmark-plus"></i> 신청하기
                                            </a>
                                        <?php endif; ?>
                                    <?php else: ?>
                                        <!-- 로그인하지 않은 경우 -->
                                        <a href="/member/login?redirect=<?= urlencode('/policy/apply/' . $policy['id']) ?>" 
                                           class="btn btn-primary btn-sm flex-grow-1">
                                            <i class="bi bi-file-earmark-plus"></i> 신청하기
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            
            <!-- 페이징 -->
            <?php if ($totalPages > 1): ?>
                <nav aria-label="페이지 네비게이션">
                    <ul class="pagination justify-content-center">
                        <!-- 이전 페이지 -->
                        <?php if ($page > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page - 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $organization ? '&organization=' . urlencode($organization) : '' ?>">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <!-- 페이지 번호 -->
                        <?php
                        $startPage = max(1, $page - 2);
                        $endPage = min($totalPages, $page + 2);
                        
                        for ($i = $startPage; $i <= $endPage; $i++):
                        ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $organization ? '&organization=' . urlencode($organization) : '' ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <!-- 다음 페이지 -->
                        <?php if ($page < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="?page=<?= $page + 1 ?><?= $search ? '&search=' . urlencode($search) : '' ?><?= $organization ? '&organization=' . urlencode($organization) : '' ?>">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        <?php endif; ?>
    </div>
</section>

<!-- 정책사업 상세보기 모달 -->
<div class="modal fade" id="policyModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="policyModalTitle">정책사업 상세</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="닫기"></button>
            </div>
            <div class="modal-body p-0">
                <iframe id="policyIframe" style="width:100%; height:100%; border:none;"></iframe>
            </div>
        </div>
    </div>
</div>

<style>
.hover-shadow {
    transition: all 0.3s ease;
    border: 1px solid #e0e0e0;
}

.hover-shadow:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15) !important;
    border-color: #007bff;
}

.policy-card .card-title {
    font-size: 1rem;
    font-weight: 600;
    line-height: 1.4;
    min-height: 2.8rem;
    overflow: hidden;
    text-overflow: ellipsis;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
}

.modal-fullscreen .modal-body {
    height: calc(100vh - 60px);
}

/* 정책 모달이 채팅창보다 위에 표시되도록 */
#policyModal {
    z-index: 10050 !important;
}

#policyModal .modal-backdrop {
    z-index: 10049 !important;
}

/* 모바일에서 모달이 전체 화면을 차지 */
@media (max-width: 768px) {
    #policyModal .modal-fullscreen {
        z-index: 10050;
    }
    
    #policyModal .modal-body {
        height: calc(100vh - 56px);
    }
}
</style>

<script>
// 정책사업 상세보기 모달 열기 (본문만 표시)
function openPolicyModal(originalUrl, title, policyId) {
    const modal = new bootstrap.Modal(document.getElementById('policyModal'));
    const iframe = document.getElementById('policyIframe');
    const modalTitle = document.getElementById('policyModalTitle');
    
    // 제목 설정
    modalTitle.textContent = title;
    
    // 본문만 추출된 프록시 URL 사용
    const cleanUrl = '/policies/' + policyId + '/clean';
    
    // iframe에 URL 로드
    iframe.src = cleanUrl;
    
    // 모달 열기
    modal.show();
    
    // 모달 닫힐 때 iframe 초기화
    document.getElementById('policyModal').addEventListener('hidden.bs.modal', function () {
        iframe.src = '';
    }, { once: true }); // 한 번만 실행
}
</script>
