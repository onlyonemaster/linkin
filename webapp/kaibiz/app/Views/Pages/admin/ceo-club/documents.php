<div class="container-fluid py-4">
    <h2 class="mb-4"><i class="bi bi-file-earmark-text"></i> CEO 클럽 문서 관리</h2>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>기업</th>
                            <th>파일명</th>
                            <th>파일 크기</th>
                            <th>업로드일</th>
                            <th>분석 상태</th>
                            <th>액션</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($documents)): ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">문서가 없습니다</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($documents as $doc): ?>
                            <tr>
                                <td><?= $doc['id'] ?></td>
                                <td><?= htmlspecialchars($doc['company_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($doc['file_name'] ?? '-') ?></td>
                                <td><?= number_format($doc['file_size'] ?? 0) ?> bytes</td>
                                <td><?= date('Y-m-d H:i', strtotime($doc['uploaded_at'])) ?></td>
                                <td>
                                    <?php
                                    $badges = [
                                        'PENDING' => '<span class="badge bg-secondary">대기</span>',
                                        'PROCESSING' => '<span class="badge bg-warning">처리중</span>',
                                        'COMPLETED' => '<span class="badge bg-success">완료</span>',
                                        'FAILED' => '<span class="badge bg-danger">실패</span>'
                                    ];
                                    echo $badges[$doc['analysis_status'] ?? 'PENDING'] ?? '-';
                                    ?>
                                </td>
                                <td>
                                    <a href="<?= $doc['file_path'] ?? '#' ?>" class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="bi bi-download"></i> 다운로드
                                    </a>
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
