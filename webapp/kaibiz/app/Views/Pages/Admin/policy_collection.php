<?php
/**
 * K-AIBA 관리자 - 수집 데이터 관리
 * 자동 수집된 정책사업 원본 데이터 관리
 */
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">📦 수집 데이터 관리</h2>
                    <p class="text-muted">자동 수집된 정책사업 원본 데이터를 관리합니다</p>
                </div>
            </div>
        </div>
    </div>

    <!-- 통계 카드 -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-dark border-primary">
                <div class="card-body text-white">
                    <h6 class="text-primary">전체 수집 데이터</h6>
                    <h2 class="mb-0"><?= number_format($stats['total'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-secondary">
                <div class="card-body text-white">
                    <h6 class="text-secondary">대기 중</h6>
                    <h2 class="mb-0"><?= number_format($stats['pending'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-success">
                <div class="card-body text-white">
                    <h6 class="text-success">분석 완료</h6>
                    <h2 class="mb-0"><?= number_format($stats['analyzed'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-dark border-warning">
                <div class="card-body text-white">
                    <h6 class="text-warning">중복</h6>
                    <h2 class="mb-0"><?= number_format($stats['duplicate'] ?? 0) ?>건</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- 필터 -->
    <div class="row mb-3">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-body">
                    <form method="GET" action="/admin/policy-collection" class="row g-3">
                        <div class="col-md-3">
                            <label class="form-label text-white">상태</label>
                            <select name="status" class="form-select bg-dark text-white border-secondary">
                                <option value="">전체</option>
                                <option value="pending" <?= ($filters['status'] ?? '') === 'pending' ? 'selected' : '' ?>>대기</option>
                                <option value="analyzing" <?= ($filters['status'] ?? '') === 'analyzing' ? 'selected' : '' ?>>분석중</option>
                                <option value="analyzed" <?= ($filters['status'] ?? '') === 'analyzed' ? 'selected' : '' ?>>분석완료</option>
                                <option value="duplicate" <?= ($filters['status'] ?? '') === 'duplicate' ? 'selected' : '' ?>>중복</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label text-white">소스</label>
                            <select name="source_id" class="form-select bg-dark text-white border-secondary">
                                <option value="">전체</option>
                                <?php foreach ($sources as $source): ?>
                                    <option value="<?= $source['id'] ?>" <?= ($filters['source_id'] ?? '') == $source['id'] ? 'selected' : '' ?>>
                                        <?= htmlspecialchars($source['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label text-white">검색</label>
                            <input type="text" name="search" class="form-control bg-dark text-white border-secondary" 
                                   placeholder="제목 검색" value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                        </div>
                        <div class="col-md-2">
                            <label class="form-label text-white">&nbsp;</label>
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search"></i> 검색
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- 수집 데이터 목록 -->
    <div class="row">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-transparent border-secondary">
                    <h5 class="mb-0 text-white">수집 데이터 목록</h5>
                </div>
                <div class="card-body">
                    <?php if (empty($data)): ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle"></i> 수집된 데이터가 없습니다.
                        </div>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th style="width: 5%">ID</th>
                                        <th style="width: 15%">기간</th>
                                        <th style="width: 35%">제목</th>
                                        <th style="width: 12%">소스</th>
                                        <th style="width: 8%">상태</th>
                                        <th style="width: 12%">수집 시간</th>
                                        <th style="width: 13%">작업</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($data as $item): ?>
                                        <?php
                                        // 기간 정보 추출
                                        $periodText = '-';
                                        
                                        // content에서 날짜 추출 시도 (YYYY년 MM월 DD일 또는 YYYY-MM-DD 형식)
                                        if (!empty($item['content'])) {
                                            // 마감일/종료일 등의 키워드가 있는 날짜 찾기
                                            if (preg_match('/(?:마감|종료|신청|접수).*?(\d{4})[-년\s]+(\d{1,2})[-월\s]+(\d{1,2})/u', $item['content'], $matches)) {
                                                $year = $matches[1];
                                                $month = str_pad($matches[2], 2, '0', STR_PAD_LEFT);
                                                $day = str_pad($matches[3], 2, '0', STR_PAD_LEFT);
                                                $endDate = "{$year}-{$month}-{$day}";
                                                
                                                // 시작일은 수집일 또는 현재일
                                                $startDate = date('Y-m-d', strtotime($item['collected_at']));
                                                $periodText = date('m/d', strtotime($startDate)) . ' ~ ' . date('m/d', strtotime($endDate));
                                            } else {
                                                // 기본값: 수집일 + 1개월
                                                $startDate = date('Y-m-d', strtotime($item['collected_at']));
                                                $endDate = date('Y-m-d', strtotime($startDate . ' +1 month'));
                                                $periodText = '<small class="text-muted">' . date('m/d', strtotime($startDate)) . ' ~ ' . date('m/d', strtotime($endDate)) . '</small>';
                                            }
                                        }
                                        ?>
                                        <tr>
                                            <td><?= $item['id'] ?></td>
                                            <td>
                                                <small class="text-info">
                                                    <?= $periodText ?>
                                                </small>
                                            </td>
                                            <td>
                                                <div class="text-truncate" style="max-width: 350px;" 
                                                     title="<?= htmlspecialchars($item['title']) ?>">
                                                    <?= htmlspecialchars($item['title']) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?= htmlspecialchars($item['source_name'] ?? '알 수 없음') ?></small>
                                            </td>
                                            <td>
                                                <?php
                                                $badges = [
                                                    'pending' => '<span class="badge bg-secondary">대기</span>',
                                                    'analyzing' => '<span class="badge bg-info">분석중</span>',
                                                    'analyzed' => '<span class="badge bg-success">분석완료</span>',
                                                    'approved' => '<span class="badge bg-primary">승인</span>',
                                                    'rejected' => '<span class="badge bg-danger">거절</span>',
                                                    'duplicate' => '<span class="badge bg-warning">중복</span>',
                                                ];
                                                echo $badges[$item['status']] ?? '<span class="badge bg-dark">알수없음</span>';
                                                ?>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= date('Y-m-d H:i', strtotime($item['collected_at'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <a href="/admin/policy-collection/<?= $item['id'] ?>" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i> 상세
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <!-- 페이징 -->
                        <?php if ($pagination['total_pages'] > 1): ?>
                            <nav class="mt-4">
                                <ul class="pagination justify-content-center">
                                    <?php for ($i = 1; $i <= $pagination['total_pages']; $i++): ?>
                                        <li class="page-item <?= $i === $pagination['current_page'] ? 'active' : '' ?>">
                                            <a class="page-link bg-dark text-white border-secondary" 
                                               href="?page=<?= $i ?>&status=<?= $filters['status'] ?? '' ?>&source_id=<?= $filters['source_id'] ?? '' ?>&search=<?= urlencode($filters['search'] ?? '') ?>">
                                                <?= $i ?>
                                            </a>
                                        </li>
                                    <?php endfor; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
