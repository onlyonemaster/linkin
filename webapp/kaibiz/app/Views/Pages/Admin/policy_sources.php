<?php
/**
 * K-AIBA 관리자 - 정책 소스 관리
 * 자동 정책사업 수집 시스템 소스 관리
 */
?>

<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="mb-1">🔗 정책 소스 관리</h2>
                    <p class="text-muted">자동 수집할 정책사업 소스를 관리합니다</p>
                </div>
                <div>
                    <button onclick="findAllListUrls()" class="btn btn-info me-2">
                        <i class="bi bi-search"></i> 리스트 URL 자동 발견
                    </button>
                    <button onclick="collectSamples()" class="btn btn-success me-2">
                        <i class="bi bi-download"></i> 샘플 수집 (각 3개)
                    </button>
                    <a href="/admin/policy-sources/create" class="btn btn-primary">
                        <i class="bi bi-plus-circle"></i> 소스 추가
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- 통계 카드 -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">전체 소스</h5>
                    <h2 class="mb-0"><?= count($sources) ?>개</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">활성 소스</h5>
                    <h2 class="mb-0"><?= count(array_filter($sources, fn($s) => $s['is_active'])) ?>개</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">크롤링</h5>
                    <h2 class="mb-0"><?= count(array_filter($sources, fn($s) => $s['type'] === 'crawling')) ?>개</h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <h5 class="card-title">API/검색</h5>
                    <h2 class="mb-0"><?= count(array_filter($sources, fn($s) => in_array($s['type'], ['api', 'search', 'rss']))) ?>개</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- 정책 소스 목록 -->
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">정책 소스 목록</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">ID</th>
                            <th width="15%">소스명</th>
                            <th width="10%">수집 타입</th>
                            <th width="25%">URL</th>
                            <th width="10%">상태</th>
                            <th width="10%">수집 성공</th>
                            <th width="10%">마지막 수집</th>
                            <th width="15%">관리</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($sources)): ?>
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    등록된 정책 소스가 없습니다
                                </td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($sources as $source): ?>
                                <tr>
                                    <td><?= $source['id'] ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($source['name']) ?></strong>
                                    </td>
                                    <td>
                                        <?php
                                        $typeLabels = [
                                            'crawling' => '<span class="badge bg-info">크롤링</span>',
                                            'api' => '<span class="badge bg-success">API</span>',
                                            'rss' => '<span class="badge bg-warning">RSS</span>',
                                            'search' => '<span class="badge bg-primary">검색</span>',
                                        ];
                                        echo $typeLabels[$source['type']] ?? $source['type'];
                                        ?>
                                    </td>
                                    <td>
                                        <?php if (!empty($source['policy_list_url'])): ?>
                                            <small class="text-primary text-truncate d-block" 
                                                   style="max-width: 250px;" 
                                                   title="정책 리스트 페이지">
                                                📋 <?= htmlspecialchars($source['policy_list_url']) ?>
                                            </small>
                                            <small class="text-muted text-truncate d-block" 
                                                   style="max-width: 250px; font-size: 0.75rem;" 
                                                   title="메인 URL">
                                                🏠 <?= htmlspecialchars($source['url']) ?>
                                            </small>
                                        <?php else: ?>
                                            <small class="text-muted text-truncate d-block" style="max-width: 250px;">
                                                <?= htmlspecialchars($source['url']) ?>
                                            </small>
                                            <small class="text-warning" style="font-size: 0.7rem;">⚠️ 리스트 URL 미설정</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <?php if ($source['is_active']): ?>
                                            <span class="badge bg-success">활성</span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">비활성</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong class="text-success"><?= $source['success_count'] ?></strong> / 
                                        <span class="text-danger"><?= $source['fail_count'] ?></span>
                                    </td>
                                    <td>
                                        <?php if ($source['last_collected_at']): ?>
                                            <small><?= date('m-d H:i', strtotime($source['last_collected_at'])) ?></small>
                                        <?php else: ?>
                                            <small class="text-muted">미수집</small>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="/admin/policy-sources/<?= $source['id'] ?>" 
                                               class="btn btn-outline-primary" title="상세보기">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-success"
                                                    onclick="collectSource(<?= $source['id'] ?>)"
                                                    title="수동 수집">
                                                <i class="bi bi-download"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-<?= $source['is_active'] ? 'secondary' : 'success' ?>"
                                                    onclick="toggleSource(<?= $source['id'] ?>)"
                                                    title="<?= $source['is_active'] ? '비활성화' : '활성화' ?>">
                                                <i class="bi bi-<?= $source['is_active'] ? 'pause' : 'play' ?>-fill"></i>
                                            </button>
                                            <button type="button" 
                                                    class="btn btn-outline-danger"
                                                    onclick="deleteSource(<?= $source['id'] ?>, '<?= htmlspecialchars($source['name'], ENT_QUOTES) ?>')"
                                                    title="삭제">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- 최근 수집 로그 -->
    <?php if (!empty($sources)): ?>
        <div class="card mt-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">최근 수집 로그</h5>
                <a href="/admin/collection-logs" class="btn btn-sm btn-outline-primary">
                    전체 로그 보기
                </a>
            </div>
            <div class="card-body">
                <?php foreach ($sources as $source): ?>
                    <?php if (!empty($source['recent_logs'])): ?>
                        <div class="mb-3">
                            <h6 class="text-primary"><?= htmlspecialchars($source['name']) ?></h6>
                            <div class="list-group list-group-flush">
                                <?php foreach (array_slice($source['recent_logs'], 0, 3) as $log): ?>
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        <div>
                                            <span class="badge bg-<?= $log['status'] === 'success' ? 'success' : 'danger' ?>">
                                                <?= $log['status'] ?>
                                            </span>
                                            <small class="ms-2">
                                                발견: <?= $log['items_found'] ?> | 
                                                신규: <?= $log['items_new'] ?> | 
                                                중복: <?= $log['items_duplicate'] ?>
                                            </small>
                                        </div>
                                        <small class="text-muted">
                                            <?= date('Y-m-d H:i:s', strtotime($log['collected_at'])) ?>
                                        </small>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</div>

<script>
function toggleSource(sourceId) {
    if (!confirm('소스의 활성화 상태를 변경하시겠습니까?')) return;
    
    fetch(`/admin/policy-sources/${sourceId}/toggle`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= $_SESSION['csrf_token'] ?? '' ?>'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert('오류가 발생했습니다');
    });
}

function collectSource(sourceId) {
    if (!confirm('이 소스에서 데이터를 수집하시겠습니까?\n수집 작업이 백그라운드에서 실행됩니다.')) return;
    
    fetch(`/admin/policy-sources/${sourceId}/collect`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= $_SESSION['csrf_token'] ?? '' ?>'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message + '\n\n수집 결과는 잠시 후 확인할 수 있습니다.');
        } else {
            alert(data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert('오류가 발생했습니다');
    });
}

function deleteSource(sourceId, sourceName) {
    if (!confirm(`'${sourceName}' 소스를 삭제하시겠습니까?\n\n이 작업은 되돌릴 수 없습니다.`)) return;
    
    fetch(`/admin/policy-sources/${sourceId}/delete`, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= $_SESSION['csrf_token'] ?? '' ?>'
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message);
            location.reload();
        } else {
            alert(data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert('오류가 발생했습니다');
    });
}

// 모든 소스의 리스트 URL 자동 발견
function findAllListUrls() {
    if (!confirm('모든 소스에서 정책사업 리스트 URL을 자동으로 찾습니다.\n\n이 작업은 몇 분이 소요될 수 있습니다.\n진행하시겠습니까?')) {
        return;
    }
    
    // 로딩 표시
    const originalText = event.target.innerHTML;
    event.target.disabled = true;
    event.target.innerHTML = '<i class="bi bi-hourglass-split"></i> 처리중...';
    
    fetch('/admin/policy-sources/find-all-list-urls', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= $_SESSION['csrf_token'] ?? '' ?>'
        }
    })
    .then(res => res.json())
    .then(data => {
        event.target.disabled = false;
        event.target.innerHTML = originalText;
        
        if (data.success) {
            let message = data.message + '\n\n';
            if (data.data && data.data.details) {
                message += '상세 결과:\n';
                data.data.details.forEach(item => {
                    if (item.status === 'found') {
                        message += `✅ ${item.name}: ${item.url} (신뢰도 ${item.confidence}%)\n`;
                    } else {
                        message += `❌ ${item.name}: 실패\n`;
                    }
                });
            }
            alert(message);
            location.reload();
        } else {
            alert('오류: ' + data.message);
        }
    })
    .catch(err => {
        event.target.disabled = false;
        event.target.innerHTML = originalText;
        console.error(err);
        alert('오류가 발생했습니다: ' + err.message);
    });
}

// 샘플 수집 (각 소스별 3개)
function collectSamples() {
    if (!confirm('모든 활성 소스에서 샘플을 수집합니다 (각 소스당 3개).\n\n이 작업은 10-15분이 소요될 수 있습니다.\n진행하시겠습니까?')) {
        return;
    }
    
    // 로딩 표시
    const originalText = event.target.innerHTML;
    event.target.disabled = true;
    event.target.innerHTML = '<i class="bi bi-hourglass-split"></i> 수집중...';
    
    fetch('/admin/policy-sources/collect-samples', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '<?= $_SESSION['csrf_token'] ?? '' ?>'
        }
    })
    .then(res => res.json())
    .then(data => {
        event.target.disabled = false;
        event.target.innerHTML = originalText;
        
        if (data.success) {
            let message = data.message + '\n\n';
            if (data.data && data.data.details) {
                message += '소스별 수집 결과:\n';
                data.data.details.forEach(item => {
                    if (item.status === 'success') {
                        message += `✅ ${item.source_name}: 발견 ${item.found}개, 신규 ${item.new}개, 중복 ${item.duplicate}개\n`;
                    } else {
                        message += `❌ ${item.source_name}: ${item.error || '실패'}\n`;
                    }
                });
            }
            alert(message);
            location.reload();
        } else {
            alert('오류: ' + data.message);
        }
    })
    .catch(err => {
        event.target.disabled = false;
        event.target.innerHTML = originalText;
        console.error(err);
        alert('오류가 발생했습니다: ' + err.message);
    });
}
</script>
