<div class="container-fluid py-4">
    <h2 class="mb-4"><i class="bi bi-bar-chart"></i> CEO 클럽 통계</h2>
    
    <!-- 전체 통계 -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">전체 회원</h5>
                    <p class="display-4"><?= number_format($stats['total_members'] ?? 0) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">활성 회원</h5>
                    <p class="display-4"><?= number_format($stats['active_members'] ?? 0) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">총 문서</h5>
                    <p class="display-4"><?= number_format($stats['total_documents'] ?? 0) ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h5 class="card-title">평균 매칭 점수</h5>
                    <p class="display-4"><?= number_format($stats['avg_matching_score'] ?? 0, 1) ?></p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 월별 가입 통계 -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">월별 가입 통계</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>월</th>
                                <th>가입 수</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (($monthlyStats ?? []) as $stat): ?>
                            <tr>
                                <td><?= $stat['month'] ?></td>
                                <td><?= number_format($stat['count']) ?>명</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">업종별 분포</h5>
                </div>
                <div class="card-body">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>업종</th>
                                <th>회원 수</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach (($industryStats ?? []) as $stat): ?>
                            <tr>
                                <td><?= htmlspecialchars($stat['industry']) ?></td>
                                <td><?= number_format($stat['count']) ?>명</td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
