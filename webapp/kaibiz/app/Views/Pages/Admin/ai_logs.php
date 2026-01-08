<section class="py-4">
    <div class="container-fluid">
        <h1 class="fw-bold mb-4">
            <i class="bi bi-robot"></i> AI 사용 로그
        </h1>
        
        <!-- 필터 -->
        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="/admin/ai-logs">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <select name="feature" class="form-select">
                                <option value="">전체 기능</option>
                                <option value="chatbot" <?= ($feature ?? '') == 'chatbot' ? 'selected' : '' ?>>챗봇</option>
                                <option value="analysis" <?= ($feature ?? '') == 'analysis' ? 'selected' : '' ?>>분석</option>
                                <option value="matching" <?= ($feature ?? '') == 'matching' ? 'selected' : '' ?>>매칭</option>
                                <option value="copilot" <?= ($feature ?? '') == 'copilot' ? 'selected' : '' ?>>코파일럿</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <select name="status" class="form-select">
                                <option value="">전체 상태</option>
                                <option value="success" <?= ($status ?? '') == 'success' ? 'selected' : '' ?>>성공</option>
                                <option value="error" <?= ($status ?? '') == 'error' ? 'selected' : '' ?>>오류</option>
                                <option value="timeout" <?= ($status ?? '') == 'timeout' ? 'selected' : '' ?>>타임아웃</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-warning w-100">
                                <i class="bi bi-search"></i> 검색
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- 로그 목록 -->
        <div class="card">
            <div class="card-header bg-warning">
                <i class="bi bi-list"></i> 최근 로그 (최대 100개)
            </div>
            <div class="card-body p-0">
                <?php if (empty($logs)): ?>
                    <div class="p-4 text-center">
                        <i class="bi bi-info-circle"></i> 로그가 없습니다.
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0 small">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>사용자</th>
                                    <th>기능</th>
                                    <th>모델</th>
                                    <th>토큰 (P/C/T)</th>
                                    <th>비용 (USD)</th>
                                    <th>처리시간</th>
                                    <th>상태</th>
                                    <th>시간</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($logs as $log): ?>
                                    <tr>
                                        <td><?= $log['id'] ?></td>
                                        <td><?= htmlspecialchars($log['username'] ?? 'N/A') ?></td>
                                        <td>
                                            <?php
                                            $featureText = match($log['ai_feature']) {
                                                'chatbot' => '챗봇',
                                                'analysis' => '분석',
                                                'matching' => '매칭',
                                                'copilot' => '코파일럿',
                                                'report_generation' => '보고서',
                                                default => $log['ai_feature']
                                            };
                                            ?>
                                            <span class="badge bg-secondary"><?= $featureText ?></span>
                                        </td>
                                        <td><?= htmlspecialchars($log['model_used']) ?></td>
                                        <td>
                                            <?= $log['tokens_prompt'] ?? 0 ?>/<?= $log['tokens_completion'] ?? 0 ?>/<?= $log['tokens_total'] ?? 0 ?>
                                        </td>
                                        <td><?= $log['cost_usd'] ? number_format($log['cost_usd'], 6) : '0' ?></td>
                                        <td><?= $log['processing_time_ms'] ?? 0 ?>ms</td>
                                        <td>
                                            <?php
                                            $statusClass = match($log['status']) {
                                                'success' => 'badge bg-success',
                                                'error' => 'badge bg-danger',
                                                'timeout' => 'badge bg-warning text-dark',
                                                default => 'badge bg-secondary'
                                            };
                                            ?>
                                            <span class="<?= $statusClass ?>"><?= $log['status'] ?></span>
                                        </td>
                                        <td><?= date('m-d H:i', strtotime($log['created_at'])) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
