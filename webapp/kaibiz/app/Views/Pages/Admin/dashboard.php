<div class="container-fluid">
    <h1 class="fw-bold mb-4">
        <i class="bi bi-speedometer2 text-warning"></i> 관리자 대시보드
    </h1>
    
    <!-- 통계 카드 -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <h3 class="mb-0">
                    <?php
                    $db = new \App\Services\Core\Database();
                    echo $db->table('users')->count();
                    ?>
                </h3>
                <p class="mb-0">
                    <i class="bi bi-people"></i> 전체 회원
                </p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <h3 class="mb-0">
                    <?php
                    echo $db->table('policy_projects')->count();
                    ?>
                </h3>
                <p class="mb-0">
                    <i class="bi bi-file-earmark-text"></i> 정책사업
                </p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <h3 class="mb-0">
                    <?php
                    echo $db->table('business_projects')->count();
                    ?>
                </h3>
                <p class="mb-0">
                    <i class="bi bi-briefcase"></i> 비즈니스 프로젝트
                </p>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="stat-card">
                <h3 class="mb-0">
                    <?php
                    echo $db->table('ai_usage_logs')->count();
                    ?>
                </h3>
                <p class="mb-0">
                    <i class="bi bi-robot"></i> AI 사용 건수
                </p>
            </div>
        </div>
    </div>
    
    <!-- 차트 섹션 -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-transparent border-warning">
                    <h5 class="mb-0">
                        <i class="bi bi-graph-up text-warning"></i> 회원 가입 추이 (최근 7일)
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="memberChart" height="250"></canvas>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-dark border-warning">
                <div class="card-header bg-transparent border-warning">
                    <h5 class="mb-0">
                        <i class="bi bi-pie-chart text-warning"></i> AI 기능별 사용 현황
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="aiFeatureChart" height="250"></canvas>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 최근 활동 -->
    <div class="row">
        <div class="col-md-6">
            <div class="card bg-dark border-warning mb-4">
                <div class="card-header bg-transparent border-warning">
                    <h5 class="mb-0">
                        <i class="bi bi-person-plus text-warning"></i> 최근 가입 회원
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $recentUsers = $db->table('users')
                        ->orderBy('created_at', 'DESC')
                        ->limit(5)
                        ->get();
                    ?>
                    
                    <?php if (empty($recentUsers)): ?>
                        <p class="text-muted">최근 가입 회원이 없습니다.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-hover">
                                <thead>
                                    <tr>
                                        <th>이름</th>
                                        <th>이메일</th>
                                        <th>가입일</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentUsers as $user): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($user['username']) ?></td>
                                            <td><?= htmlspecialchars($user['email']) ?></td>
                                            <td><?= date('Y-m-d', strtotime($user['created_at'])) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <div class="col-md-6">
            <div class="card bg-dark border-warning mb-4">
                <div class="card-header bg-transparent border-warning">
                    <h5 class="mb-0">
                        <i class="bi bi-robot text-warning"></i> AI 사용 현황
                    </h5>
                </div>
                <div class="card-body">
                    <?php
                    $aiStats = [
                        'today' => $db->table('ai_usage_logs')
                            ->where('DATE(created_at)', date('Y-m-d'))
                            ->count(),
                        'week' => $db->table('ai_usage_logs')
                            ->where('created_at', '>=', date('Y-m-d', strtotime('-7 days')))
                            ->count(),
                        'month' => $db->table('ai_usage_logs')
                            ->where('created_at', '>=', date('Y-m-d', strtotime('-30 days')))
                            ->count(),
                    ];
                    ?>
                    
                    <div class="row text-center">
                        <div class="col-4">
                            <h3 class="text-warning"><?= $aiStats['today'] ?></h3>
                            <p class="text-muted mb-0">오늘</p>
                        </div>
                        <div class="col-4">
                            <h3 class="text-warning"><?= $aiStats['week'] ?></h3>
                            <p class="text-muted mb-0">최근 7일</p>
                        </div>
                        <div class="col-4">
                            <h3 class="text-warning"><?= $aiStats['month'] ?></h3>
                            <p class="text-muted mb-0">최근 30일</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 자동 수집 시스템 통계 -->
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="mb-3">
                <i class="bi bi-download text-warning"></i> 자동 정책사업 수집 시스템
            </h4>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-dark border-info">
                <div class="card-body">
                    <h6 class="text-info"><i class="bi bi-link-45deg"></i> 정책 소스</h6>
                    <h2 class="mb-0">
                        <?php
                        $activeSources = $db->table('policy_sources')->where('is_active', 1)->count();
                        $totalSources = $db->table('policy_sources')->count();
                        echo "{$activeSources}/{$totalSources}";
                        ?>
                    </h2>
                    <small class="text-muted">활성/전체</small>
                    <div class="mt-2">
                        <a href="/admin/policy-sources" class="btn btn-sm btn-outline-info">
                            관리 <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-dark border-success">
                <div class="card-body">
                    <h6 class="text-success"><i class="bi bi-database"></i> 수집 데이터</h6>
                    <h2 class="mb-0">
                        <?php
                        $collectedData = $db->table('policy_raw_data')->count();
                        echo number_format($collectedData);
                        ?>
                    </h2>
                    <small class="text-muted">
                        <?php
                        $pendingData = $db->table('policy_raw_data')->where('status', 'pending')->count();
                        echo "대기 중: {$pendingData}건";
                        ?>
                    </small>
                    <div class="mt-2">
                        <a href="/admin/policy-collection" class="btn btn-sm btn-outline-success">
                            관리 <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-dark border-warning">
                <div class="card-body">
                    <h6 class="text-warning"><i class="bi bi-graph-up"></i> AI 분석 완료</h6>
                    <h2 class="mb-0">
                        <?php
                        $analyzedData = $db->table('policy_analysis_results')->count();
                        echo number_format($analyzedData);
                        ?>
                    </h2>
                    <small class="text-muted">
                        <?php
                        $relevantCount = $db->table('policy_analysis_results')->where('is_relevant', 1)->count();
                        echo "관련: {$relevantCount}건";
                        ?>
                    </small>
                    <div class="mt-2">
                        <a href="/admin/policy-analysis" class="btn btn-sm btn-outline-warning">
                            관리 <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card bg-dark border-danger">
                <div class="card-body">
                    <h6 class="text-danger"><i class="bi bi-pin-map"></i> 핀매칭 신청</h6>
                    <h2 class="mb-0">
                        <?php
                        $pinmatchingApps = $db->table('pinmatching_applications')->count();
                        echo number_format($pinmatchingApps);
                        ?>
                    </h2>
                    <small class="text-muted">
                        <?php
                        $activeApps = $db->table('pinmatching_applications')->where('status', 'active')->count();
                        echo "활성: {$activeApps}건";
                        ?>
                    </small>
                    <div class="mt-2">
                        <a href="/admin/pinmatching" class="btn btn-sm btn-outline-danger">
                            관리 <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 최근 수집 로그 -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-dark border-secondary">
                <div class="card-header bg-transparent border-secondary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history text-secondary"></i> 최근 수집 로그
                    </h5>
                    <a href="/admin/collection-logs" class="btn btn-sm btn-outline-secondary">
                        전체 보기 <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body">
                    <?php
                    $recentLogs = $db->table('policy_collection_logs')
                        ->select('policy_collection_logs.*', 'policy_sources.name as source_name')
                        ->leftJoin('policy_sources', 'policy_collection_logs.source_id', '=', 'policy_sources.id')
                        ->orderBy('collected_at', 'DESC')
                        ->limit(5)
                        ->get();
                    ?>
                    
                    <?php if (empty($recentLogs)): ?>
                        <p class="text-muted mb-0">아직 수집 로그가 없습니다.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>소스</th>
                                        <th>상태</th>
                                        <th>발견</th>
                                        <th>신규</th>
                                        <th>중복</th>
                                        <th>수집 시간</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentLogs as $log): ?>
                                        <tr>
                                            <td>
                                                <strong><?= htmlspecialchars($log['source_name']) ?></strong>
                                            </td>
                                            <td>
                                                <?php if ($log['status'] === 'success'): ?>
                                                    <span class="badge bg-success">성공</span>
                                                <?php else: ?>
                                                    <span class="badge bg-danger">실패</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?= $log['items_found'] ?>건</td>
                                            <td class="text-success"><?= $log['items_new'] ?>건</td>
                                            <td class="text-warning"><?= $log['items_duplicate'] ?>건</td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= date('m-d H:i', strtotime($log['collected_at'])) ?>
                                                </small>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 최근 수집 데이터 -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-dark border-primary">
                <div class="card-header bg-transparent border-primary d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-text text-primary"></i> 최근 수집된 정책 데이터
                    </h5>
                    <a href="/admin/policy-collection" class="btn btn-sm btn-outline-primary">
                        전체 보기 <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
                <div class="card-body">
                    <?php
                    $recentPolicyData = $db->table('policy_raw_data')
                        ->select('policy_raw_data.*', 'policy_sources.name as source_name')
                        ->leftJoin('policy_sources', 'policy_raw_data.source_id', '=', 'policy_sources.id')
                        ->orderBy('collected_at', 'DESC')
                        ->limit(10)
                        ->get();
                    ?>
                    
                    <?php if (empty($recentPolicyData)): ?>
                        <p class="text-muted mb-0">아직 수집된 데이터가 없습니다.</p>
                    <?php else: ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-sm table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 40%">제목</th>
                                        <th>소스</th>
                                        <th>상태</th>
                                        <th>수집 시간</th>
                                        <th>작업</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recentPolicyData as $data): ?>
                                        <tr>
                                            <td>
                                                <div class="text-truncate" style="max-width: 400px;" title="<?= htmlspecialchars($data['title']) ?>">
                                                    <?= htmlspecialchars($data['title']) ?>
                                                </div>
                                            </td>
                                            <td>
                                                <small class="text-muted"><?= htmlspecialchars($data['source_name']) ?></small>
                                            </td>
                                            <td>
                                                <?php
                                                $statusBadge = [
                                                    'pending' => '<span class="badge bg-secondary">대기</span>',
                                                    'analyzing' => '<span class="badge bg-info">분석중</span>',
                                                    'analyzed' => '<span class="badge bg-success">분석완료</span>',
                                                    'approved' => '<span class="badge bg-primary">승인</span>',
                                                    'rejected' => '<span class="badge bg-danger">거절</span>',
                                                    'duplicate' => '<span class="badge bg-warning">중복</span>',
                                                ];
                                                echo $statusBadge[$data['status']] ?? '<span class="badge bg-dark">알수없음</span>';
                                                ?>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    <?= date('m-d H:i', strtotime($data['collected_at'])) ?>
                                                </small>
                                            </td>
                                            <td>
                                                <a href="/admin/policy-collection/<?= $data['id'] ?>" class="btn btn-sm btn-outline-primary">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 빠른 링크 -->
    <div class="row">
        <div class="col-12">
            <h5 class="mb-3"><i class="bi bi-lightning-charge text-warning"></i> 빠른 작업</h5>
            <div class="d-flex gap-2 flex-wrap">
                <a href="/admin/members" class="btn btn-outline-warning">
                    <i class="bi bi-people"></i> 회원 관리
                </a>
                <a href="/admin/projects" class="btn btn-outline-warning">
                    <i class="bi bi-folder"></i> 프로젝트 관리
                </a>
                <a href="/admin/payments" class="btn btn-outline-warning">
                    <i class="bi bi-credit-card"></i> 결제 관리
                </a>
                <a href="/admin/policy-sources" class="btn btn-outline-info">
                    <i class="bi bi-link-45deg"></i> 정책 소스
                </a>
                <a href="/admin/policy-collection" class="btn btn-outline-success">
                    <i class="bi bi-database"></i> 수집 데이터
                </a>
                <a href="/admin/ai/logs" class="btn btn-outline-warning">
                    <i class="bi bi-robot"></i> AI 로그
                </a>
                <a href="/admin/ai/cost" class="btn btn-outline-warning">
                    <i class="bi bi-currency-dollar"></i> AI 비용
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
// 회원 가입 추이 차트
<?php
$memberTrend = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-{$i} days"));
    $count = $db->table('users')
        ->where('DATE(created_at)', $date)
        ->count();
    $memberTrend[] = [
        'date' => date('m/d', strtotime($date)),
        'count' => $count
    ];
}
?>
const memberCtx = document.getElementById('memberChart');
const memberChart = new Chart(memberCtx, {
    type: 'line',
    data: {
        labels: <?= json_encode(array_column($memberTrend, 'date')) ?>,
        datasets: [{
            label: '신규 가입',
            data: <?= json_encode(array_column($memberTrend, 'count')) ?>,
            borderColor: 'rgb(255, 193, 7)',
            backgroundColor: 'rgba(255, 193, 7, 0.1)',
            tension: 0.3,
            fill: true
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                labels: { color: '#fff' }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#fff',
                    precision: 0
                },
                grid: { color: 'rgba(255, 255, 255, 0.1)' }
            },
            x: {
                ticks: { color: '#fff' },
                grid: { color: 'rgba(255, 255, 255, 0.1)' }
            }
        }
    }
});

// AI 기능별 사용 현황 차트
<?php
$aiFeatureStats = $db->execute(
    "SELECT ai_feature, COUNT(*) as count 
     FROM ai_usage_logs 
     WHERE ai_feature IS NOT NULL 
     GROUP BY ai_feature"
);
?>
const aiFeatureCtx = document.getElementById('aiFeatureChart');
const aiFeatureChart = new Chart(aiFeatureCtx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_column($aiFeatureStats ?: [], 'ai_feature')) ?>,
        datasets: [{
            label: '사용 건수',
            data: <?= json_encode(array_column($aiFeatureStats ?: [], 'count')) ?>,
            backgroundColor: [
                'rgba(255, 99, 132, 0.8)',
                'rgba(54, 162, 235, 0.8)',
                'rgba(255, 206, 86, 0.8)',
                'rgba(75, 192, 192, 0.8)',
                'rgba(153, 102, 255, 0.8)',
            ],
            borderColor: [
                'rgba(255, 99, 132, 1)',
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                position: 'right',
                labels: { color: '#fff' }
            }
        }
    }
});
</script>
