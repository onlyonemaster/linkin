<div class="container-fluid py-4">
    <h2 class="mb-4"><i class="bi bi-people"></i> CEO 클럽 회원 관리</h2>
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>기업명</th>
                            <th>대표자</th>
                            <th>이메일</th>
                            <th>업종</th>
                            <th>가입일</th>
                            <th>문서</th>
                            <th>매칭</th>
                            <th>액션</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($members)): ?>
                        <tr>
                            <td colspan="9" class="text-center py-4">회원이 없습니다</td>
                        </tr>
                        <?php else: ?>
                            <?php foreach ($members as $member): ?>
                            <tr>
                                <td><?= $member['id'] ?></td>
                                <td><?= htmlspecialchars($member['company_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($member['ceo_name'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($member['email'] ?? $member['user_email'] ?? '-') ?></td>
                                <td><?= htmlspecialchars($member['industry'] ?? '-') ?></td>
                                <td><?= date('Y-m-d', strtotime($member['created_at'])) ?></td>
                                <td><?= $member['document_count'] ?? 0 ?>건</td>
                                <td><?= $member['matching_count'] ?? 0 ?>건</td>
                                <td>
                                    <a href="/admin/ceo-club/members/<?= $member['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> 상세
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
