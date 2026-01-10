<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? '정책 신청') ?> - K-AIBA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .policy-card {
            transition: transform 0.2s, box-shadow 0.2s;
            height: 100%;
        }
        .policy-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .badge-applied {
            background-color: #28a745;
            color: white;
        }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../../Components/Navbar.php'; ?>
    
    <div class="container my-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">
                    <i class="bi bi-file-earmark-check"></i> 정책 신청
                </h1>
                <p class="text-muted">관심있는 정책사업에 신청하실 수 있습니다.</p>
            </div>
        </div>
        
        <div class="row g-4 mt-3">
            <?php if (empty($policies)): ?>
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle"></i> 현재 신청 가능한 정책이 없습니다.
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($policies as $policy): ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card policy-card h-100">
                            <?php if (isset($myApplications[$policy['id']])): ?>
                                <div class="position-absolute top-0 end-0 m-2">
                                    <span class="badge badge-applied">
                                        <i class="bi bi-check-circle"></i> 신청완료
                                    </span>
                                </div>
                            <?php endif; ?>
                            
                            <div class="card-body">
                                <h5 class="card-title">
                                    <?= htmlspecialchars($policy['title'] ?? '제목 없음') ?>
                                </h5>
                                <p class="card-text text-muted small">
                                    <i class="bi bi-building"></i> 
                                    <?= htmlspecialchars($policy['organization'] ?? '정보 없음') ?>
                                </p>
                                <p class="card-text">
                                    <?= htmlspecialchars(mb_substr($policy['summary'] ?? $policy['content'] ?? '내용 없음', 0, 100)) ?>...
                                </p>
                            </div>
                            
                            <div class="card-footer bg-white border-top-0">
                                <div class="d-flex gap-2">
                                    <a href="/policy/<?= $policy['id'] ?>" 
                                       class="btn btn-sm btn-outline-primary flex-grow-1"
                                       target="_blank">
                                        <i class="bi bi-eye"></i> 상세보기
                                    </a>
                                    
                                    <?php if (isset($myApplications[$policy['id']])): ?>
                                        <button class="btn btn-sm btn-secondary flex-grow-1" disabled>
                                            <i class="bi bi-check"></i> 신청완료
                                        </button>
                                    <?php else: ?>
                                        <a href="/policy/apply/<?= $policy['id'] ?>" 
                                           class="btn btn-sm btn-primary flex-grow-1">
                                            <i class="bi bi-file-earmark-plus"></i> 신청하기
                                        </a>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <?php if ($totalPages > 1): ?>
            <nav class="mt-5">
                <ul class="pagination justify-content-center">
                    <?php if ($page > 1): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $page - 1 ?>">이전</a>
                        </li>
                    <?php endif; ?>
                    
                    <?php for ($i = max(1, $page - 2); $i <= min($totalPages, $page + 2); $i++): ?>
                        <li class="page-item <?= $i === $page ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    
                    <?php if ($page < $totalPages): ?>
                        <li class="page-item">
                            <a class="page-link" href="?page=<?= $page + 1 ?>">다음</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </nav>
        <?php endif; ?>
    </div>
    
    <?php include __DIR__ . '/../../Components/Footer.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
