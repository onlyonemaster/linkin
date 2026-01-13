<?php
/**
 * K-AIBA 관리자 - 정책 소스 상세보기
 */
?>

<div class="container-fluid py-4">
    <!-- 헤더 -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">
                        <i class="bi bi-info-circle"></i> 정책 소스 상세
                    </h2>
                    <p class="text-muted"><?= htmlspecialchars($source['name']) ?></p>
                </div>
                <div>
                    <a href="/admin/policy-sources" class="btn btn-secondary">
                        <i class="bi bi-arrow-left"></i> 목록으로
                    </a>
                    <a href="/admin/policy-sources/<?= $source['id'] ?>/edit" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> 수정
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- 기본 정보 -->
        <div class="col-lg-8">
            <div class="card bg-dark border-primary mb-4">
                <div class="card-header bg-transparent border-primary">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-info-circle"></i> 기본 정보
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="text-muted small">소스 이름</label>
                            <p class="text-white mb-0"><?= htmlspecialchars($source['name']) ?></p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="text-muted small">소스 타입</label>
                            <p class="text-white mb-0">
                                <?php
                                $typeLabels = [
                                    'crawling' => '크롤링 (Crawling)',
                                    'api' => 'API',
                                    'rss' => 'RSS',
                                    'search' => '검색 (Search)'
                                ];
                                echo $typeLabels[$source['type']] ?? $source['type'];
                                ?>
                            </p>
                        </div>
                        
                        <div class="col-12">
                            <label class="text-muted small">메인 URL</label>
                            <p class="text-white mb-0">
                                <a href="<?= htmlspecialchars($source['url']) ?>" target="_blank" class="text-primary">
                                    🏠 <?= htmlspecialchars($source['url']) ?>
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </p>
                        </div>
                        
                        <?php if (!empty($source['policy_list_url'])): ?>
                        <div class="col-12">
                            <label class="text-muted small">정책 리스트 페이지 URL <span class="badge bg-info">AI 수집용</span></label>
                            <p class="text-white mb-0">
                                <a href="<?= htmlspecialchars($source['policy_list_url']) ?>" target="_blank" class="text-success">
                                    📋 <?= htmlspecialchars($source['policy_list_url']) ?>
                                    <i class="bi bi-box-arrow-up-right"></i>
                                </a>
                            </p>
                            <?php if (!empty($source['list_url_found_at']) && !empty($source['list_url_confidence'])): ?>
                            <small class="text-muted">
                                발견일: <?= date('Y-m-d H:i', strtotime($source['list_url_found_at'])) ?> | 
                                신뢰도: <?= $source['list_url_confidence'] ?>%
                            </small>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                        <div class="col-md-6">
                            <label class="text-muted small">상태</label>
                            <p class="mb-0">
                                <?php if ($source['is_active']): ?>
                                    <span class="badge bg-success">활성</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">비활성</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="text-muted small">수집 간격</label>
                            <p class="text-white mb-0">
                                <?= number_format($source['collect_interval'] / 3600, 1) ?>시간
                                <small class="text-muted">(<?= number_format($source['collect_interval']) ?>초)</small>
                            </p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="text-muted small">마지막 수집</label>
                            <p class="text-white mb-0">
                                <?php if ($source['last_collected_at']): ?>
                                    <?= date('Y-m-d H:i:s', strtotime($source['last_collected_at'])) ?>
                                <?php else: ?>
                                    <span class="text-muted">수집 이력 없음</span>
                                <?php endif; ?>
                            </p>
                        </div>
                        
                        <div class="col-md-6">
                            <label class="text-muted small">등록일</label>
                            <p class="text-white mb-0">
                                <?= date('Y-m-d H:i:s', strtotime($source['created_at'])) ?>
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 키워드 -->
            <div class="card bg-dark border-info mb-4">
                <div class="card-header bg-transparent border-info">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-tags"></i> 필터링 키워드
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $keywords = json_decode($source['keywords'], true);
                    if ($keywords && is_array($keywords) && count($keywords) > 0):
                    ?>
                        <div class="d-flex flex-wrap gap-2">
                            <?php foreach ($keywords as $keyword): ?>
                                <span class="badge bg-primary"><?= htmlspecialchars($keyword) ?></span>
                            <?php endforeach; ?>
                        </div>
                        <small class="text-muted mt-2 d-block">총 <?= count($keywords) ?>개 키워드</small>
                    <?php else: ?>
                        <p class="text-muted mb-0">등록된 키워드가 없습니다.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 고급 설정 -->
            <div class="card bg-dark border-secondary mb-4">
                <div class="card-header bg-transparent border-secondary">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-gear"></i> 고급 설정
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($source['config']): ?>
                        <pre class="bg-black text-white p-3 rounded" style="max-height: 400px; overflow-y: auto;"><code><?= htmlspecialchars(json_encode(json_decode($source['config']), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)) ?></code></pre>
                    <?php else: ?>
                        <p class="text-muted mb-0">고급 설정이 없습니다.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- 통계 및 수집 로그 -->
        <div class="col-lg-4">
            <!-- 통계 -->
            <div class="card bg-dark border-success mb-4">
                <div class="card-header bg-transparent border-success">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-bar-chart"></i> 수집 통계
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3 text-center">
                        <div class="col-6">
                            <div class="p-3 bg-success bg-opacity-10 rounded">
                                <h3 class="text-success mb-1"><?= number_format($source['success_count']) ?></h3>
                                <small class="text-muted">성공</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-3 bg-danger bg-opacity-10 rounded">
                                <h3 class="text-danger mb-1"><?= number_format($source['fail_count']) ?></h3>
                                <small class="text-muted">실패</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="p-3 bg-primary bg-opacity-10 rounded">
                                <h3 class="text-primary mb-1">
                                    <?php 
                                    $total = $source['success_count'] + $source['fail_count'];
                                    $successRate = $total > 0 ? round(($source['success_count'] / $total) * 100, 1) : 0;
                                    echo $successRate;
                                    ?>%
                                </h3>
                                <small class="text-muted">성공률</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 액션 -->
            <div class="card bg-dark border-warning mb-4">
                <div class="card-header bg-transparent border-warning">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-lightning"></i> 액션
                    </h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-warning" onclick="collectNow(<?= $source['id'] ?>)">
                            <i class="bi bi-play-circle"></i> 지금 수집
                        </button>
                        <button type="button" class="btn btn-<?= $source['is_active'] ? 'secondary' : 'success' ?>" 
                                onclick="toggleSource(<?= $source['id'] ?>)">
                            <i class="bi bi-<?= $source['is_active'] ? 'pause-circle' : 'play-circle' ?>"></i>
                            <?= $source['is_active'] ? '비활성화' : '활성화' ?>
                        </button>
                        <a href="/admin/policy-sources/<?= $source['id'] ?>/edit" class="btn btn-primary">
                            <i class="bi bi-pencil"></i> 수정
                        </a>
                        <button type="button" class="btn btn-danger" onclick="deleteSource(<?= $source['id'] ?>)">
                            <i class="bi bi-trash"></i> 삭제
                        </button>
                    </div>
                </div>
            </div>

            <!-- 최근 수집 로그 -->
            <div class="card bg-dark border-info">
                <div class="card-header bg-transparent border-info">
                    <h5 class="mb-0 text-white">
                        <i class="bi bi-clock-history"></i> 최근 수집 로그
                    </h5>
                </div>
                <div class="card-body">
                    <?php if ($logs && count($logs) > 0): ?>
                        <div class="list-group list-group-flush">
                            <?php foreach ($logs as $log): ?>
                                <div class="list-group-item bg-transparent border-secondary p-2 mb-2">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <?php if ($log['status'] === 'success'): ?>
                                                <span class="badge bg-success">성공</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">실패</span>
                                            <?php endif; ?>
                                            <small class="text-muted d-block mt-1">
                                                <?= date('Y-m-d H:i', strtotime($log['collected_at'])) ?>
                                            </small>
                                        </div>
                                        <div class="text-end">
                                            <small class="text-white">
                                                발견: <?= $log['items_found'] ?> / 
                                                신규: <?= $log['items_new'] ?>
                                            </small>
                                        </div>
                                    </div>
                                    <?php if ($log['error_message']): ?>
                                        <small class="text-danger d-block mt-1">
                                            <?= htmlspecialchars($log['error_message']) ?>
                                        </small>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <a href="/admin/collection-logs?source_id=<?= $source['id'] ?>" class="btn btn-sm btn-outline-info w-100 mt-2">
                            전체 로그 보기
                        </a>
                    <?php else: ?>
                        <p class="text-muted text-center mb-0">수집 로그가 없습니다.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// 지금 수집
function collectNow(sourceId) {
    if (!confirm('이 소스에서 지금 수집을 시작하시겠습니까?')) {
        return;
    }
    
    fetch(`/admin/policy-sources/${sourceId}/collect`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('수집이 시작되었습니다. 수집 로그에서 진행상황을 확인하세요.');
            setTimeout(() => {
                location.reload();
            }, 1000);
        } else {
            alert('수집 시작 중 오류가 발생했습니다: ' + (data.message || '알 수 없는 오류'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('수집 시작 중 오류가 발생했습니다.');
    });
}

// 소스 활성화/비활성화
function toggleSource(sourceId) {
    fetch(`/admin/policy-sources/${sourceId}/toggle`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(data.message || '상태가 변경되었습니다.');
            location.reload();
        } else {
            alert('상태 변경 중 오류가 발생했습니다: ' + (data.message || '알 수 없는 오류'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('상태 변경 중 오류가 발생했습니다.');
    });
}

// 소스 삭제
function deleteSource(sourceId) {
    if (!confirm('정말 이 소스를 삭제하시겠습니까?\n\n관련된 수집 데이터와 로그도 함께 삭제됩니다.')) {
        return;
    }
    
    if (!confirm('삭제된 데이터는 복구할 수 없습니다.\n\n정말 삭제하시겠습니까?')) {
        return;
    }
    
    fetch(`/admin/policy-sources/${sourceId}/delete`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('소스가 삭제되었습니다.');
            location.href = '/admin/policy-sources';
        } else {
            alert('삭제 중 오류가 발생했습니다: ' + (data.message || '알 수 없는 오류'));
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('삭제 중 오류가 발생했습니다.');
    });
}
</script>
