<section class="py-4">
    <div class="container-fluid">
        <h1 class="fw-bold mb-4">
            <i class="bi bi-cash-coin"></i> AI 비용 분석
        </h1>
        
        <!-- 비용 요약 -->
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-calendar-day text-primary" style="font-size: 2.5rem;"></i>
                        <h3 class="fw-bold mt-2 mb-0 text-primary">$<?= number_format($todayCost, 2) ?></h3>
                        <p class="text-muted mb-0">오늘 비용</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-calendar-month text-success" style="font-size: 2.5rem;"></i>
                        <h3 class="fw-bold mt-2 mb-0 text-success">$<?= number_format($monthCost, 2) ?></h3>
                        <p class="text-muted mb-0">이번 달 비용</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="bi bi-cash-stack text-warning" style="font-size: 2.5rem;"></i>
                        <h3 class="fw-bold mt-2 mb-0 text-warning">$<?= number_format($totalCost, 2) ?></h3>
                        <p class="text-muted mb-0">총 누적 비용</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- 기능별 비용 -->
        <div class="card">
            <div class="card-header bg-warning">
                <i class="bi bi-pie-chart"></i> 기능별 비용 분석
            </div>
            <div class="card-body">
                <?php if (empty($costByFeature)): ?>
                    <div class="text-center p-4">
                        <i class="bi bi-info-circle"></i> 비용 데이터가 없습니다.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-dark">
                                <tr>
                                    <th>AI 기능</th>
                                    <th>사용 횟수</th>
                                    <th>총 비용 (USD)</th>
                                    <th>평균 비용</th>
                                    <th>비율</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($costByFeature as $item): ?>
                                    <tr>
                                        <td>
                                            <?php
                                            $featureText = match($item['ai_feature']) {
                                                'chatbot' => '챗봇',
                                                'analysis' => '분석',
                                                'matching' => '매칭',
                                                'copilot' => '코파일럿',
                                                'report_generation' => '보고서 생성',
                                                default => $item['ai_feature']
                                            };
                                            ?>
                                            <strong><?= $featureText ?></strong>
                                        </td>
                                        <td><?= number_format($item['count']) ?>회</td>
                                        <td>$<?= number_format($item['total_cost'], 4) ?></td>
                                        <td>$<?= number_format($item['total_cost'] / $item['count'], 6) ?></td>
                                        <td>
                                            <?php
                                            $percentage = $totalCost > 0 ? ($item['total_cost'] / $totalCost * 100) : 0;
                                            ?>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-warning" role="progressbar" 
                                                     style="width: <?= $percentage ?>%">
                                                    <?= number_format($percentage, 1) ?>%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot class="table-light">
                                <tr>
                                    <th>합계</th>
                                    <th>
                                        <?php
                                        $totalCount = array_sum(array_column($costByFeature, 'count'));
                                        echo number_format($totalCount);
                                        ?>회
                                    </th>
                                    <th>$<?= number_format($totalCost, 4) ?></th>
                                    <th>-</th>
                                    <th>100%</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- 비용 절감 팁 -->
        <div class="card mt-4">
            <div class="card-header bg-info text-white">
                <i class="bi bi-lightbulb"></i> 비용 최적화 팁
            </div>
            <div class="card-body">
                <ul class="mb-0">
                    <li>응답 길이를 줄여 토큰 사용량을 최적화하세요</li>
                    <li>캐싱을 활용하여 동일한 요청을 반복하지 않도록 하세요</li>
                    <li>프롬프트를 최적화하여 더 짧고 명확한 지시를 제공하세요</li>
                    <li>사용량이 많은 시간대를 피하여 API 호출을 분산하세요</li>
                    <li>정기적으로 비용을 모니터링하고 예산 알림을 설정하세요</li>
                </ul>
            </div>
        </div>
    </div>
</section>
