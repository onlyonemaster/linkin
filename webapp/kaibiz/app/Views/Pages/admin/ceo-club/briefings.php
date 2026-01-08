<div class="container-fluid py-4">
    <h2 class="mb-4"><i class="bi bi-newspaper"></i> CEO 클럽 브리핑 관리</h2>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>회원</th>
                            <th>유형</th>
                            <th>제목</th>
                            <th>생성일</th>
                            <th>액션</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($briefings)): ?>
                        <tr>
                            <td colspan="6" class="text-center py-4">브리핑이 없습니다</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($briefings as $briefing): ?>
                            <tr>
                                <td><?= $briefing['id'] ?></td>
                                <td><?= htmlspecialchars($briefing['company_name'] ?? '전체') ?></td>
                                <td>
                                    <?php
                                    $types = ['DAILY' => '일일', 'WEEKLY' => '주간', 'MONTHLY' => '월간'];
                                    echo $types[$briefing['briefing_type'] ?? 'DAILY'] ?? '-';
                                    ?>
                                </td>
                                <td><?= htmlspecialchars($briefing['title'] ?? '-') ?></td>
                                <td><?= date('Y-m-d H:i', strtotime($briefing['generated_at'])) ?></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" onclick="viewBriefing(<?= $briefing['id'] ?>)">
                                        <i class="bi bi-eye"></i> 보기
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
