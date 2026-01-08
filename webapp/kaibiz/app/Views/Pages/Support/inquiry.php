<?php
/**
 * 문의하기 목록 페이지
 * 
 * @package    K-AIBA
 * @subpackage Views
 * @author     아리
 * @version    1.0
 * @date       2026-01-08
 */

$pageTitle = '문의하기 - K-AIBA 고객지원';
ob_start();
?>

<div class="inquiry-page">
    <!-- 헤더 -->
    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-question-circle"></i> 문의하기</h1>
            <p class="lead">궁금하신 사항이나 도움이 필요하신 경우 언제든지 문의해 주세요.</p>
        </div>
    </div>

    <div class="container py-5">
        <div class="row">
            <!-- 사이드바 -->
            <div class="col-lg-3 mb-4">
                <div class="support-sidebar card">
                    <div class="card-body">
                        <h5 class="card-title">고객지원 메뉴</h5>
                        <ul class="nav flex-column">
                            <li class="nav-item">
                                <a class="nav-link active" href="/support/inquiry">
                                    <i class="fas fa-question-circle"></i> 문의하기
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/support/faq">
                                    <i class="fas fa-info-circle"></i> FAQ
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/support/notices">
                                    <i class="fas fa-bullhorn"></i> 공지사항
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="/support/jobs">
                                    <i class="fas fa-briefcase"></i> 채용
                                </a>
                            </li>
                        </ul>

                        <hr class="my-3">

                        <a href="/support/inquiry/form" class="btn btn-primary btn-block">
                            <i class="fas fa-plus"></i> 새 문의 등록
                        </a>
                    </div>
                </div>
            </div>

            <!-- 메인 콘텐츠 -->
            <div class="col-lg-9">
                <!-- 필터 -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="/support/inquiry" class="inquiry-filter-form">
                            <div class="row">
                                <div class="col-md-3">
                                    <select name="category" class="form-control">
                                        <option value="">전체 카테고리</option>
                                        <?php foreach ($categories as $key => $label): ?>
                                            <option value="<?= htmlspecialchars($key) ?>" 
                                                <?= ($filters['category'] ?? '') === $key ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($label) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <select name="status" class="form-control">
                                        <option value="">전체 상태</option>
                                        <option value="대기" <?= ($filters['status'] ?? '') === '대기' ? 'selected' : '' ?>>대기</option>
                                        <option value="처리중" <?= ($filters['status'] ?? '') === '처리중' ? 'selected' : '' ?>>처리중</option>
                                        <option value="답변완료" <?= ($filters['status'] ?? '') === '답변완료' ? 'selected' : '' ?>>답변완료</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="제목 또는 내용 검색" 
                                           value="<?= htmlspecialchars($filters['search'] ?? '') ?>">
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-primary btn-block">
                                        <i class="fas fa-search"></i> 검색
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- 문의 목록 -->
                <?php if ($result['success'] && !empty($result['inquiries'])): ?>
                    <div class="inquiry-list">
                        <?php foreach ($result['inquiries'] as $inquiry): ?>
                            <div class="card mb-3 inquiry-card">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <span class="badge badge-<?= $inquiry['status'] === '답변완료' ? 'success' : ($inquiry['status'] === '처리중' ? 'warning' : 'secondary') ?>">
                                                    <?= htmlspecialchars($inquiry['status']) ?>
                                                </span>
                                                <span class="badge badge-info ml-2">
                                                    <?= htmlspecialchars($inquiry['category']) ?>
                                                </span>
                                                <?php if ($inquiry['priority'] === '긴급'): ?>
                                                    <span class="badge badge-danger ml-2">긴급</span>
                                                <?php endif; ?>
                                            </div>
                                            <h5 class="card-title mb-2">
                                                <a href="/support/inquiry/<?= $inquiry['id'] ?>">
                                                    <?= htmlspecialchars($inquiry['title']) ?>
                                                </a>
                                            </h5>
                                            <p class="text-muted small mb-2">
                                                <?= htmlspecialchars(mb_strimwidth(strip_tags($inquiry['content']), 0, 100, '...')) ?>
                                            </p>
                                            <div class="inquiry-meta text-muted small">
                                                <i class="far fa-calendar"></i> <?= date('Y-m-d H:i', strtotime($inquiry['created_at'])) ?>
                                                <?php if ($inquiry['reply_count'] > 0): ?>
                                                    <span class="ml-3">
                                                        <i class="far fa-comment"></i> 답변 <?= $inquiry['reply_count'] ?>건
                                                    </span>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- 페이지네이션 -->
                    <?php if ($result['pagination']['total_pages'] > 1): ?>
                        <nav aria-label="문의 목록 페이지네이션">
                            <ul class="pagination justify-content-center">
                                <?php for ($i = 1; $i <= $result['pagination']['total_pages']; $i++): ?>
                                    <li class="page-item <?= $i === $result['pagination']['current_page'] ? 'active' : '' ?>">
                                        <a class="page-link" href="?page=<?= $i ?>&<?= http_build_query($filters) ?>">
                                            <?= $i ?>
                                        </a>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </nav>
                    <?php endif; ?>

                <?php elseif ($result['success']): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                        <p class="text-muted">등록된 문의가 없습니다.</p>
                        <a href="/support/inquiry/form" class="btn btn-primary mt-3">
                            <i class="fas fa-plus"></i> 첫 문의 등록하기
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        문의 목록을 불러오는 중 오류가 발생했습니다.
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.page-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    padding: 3rem 0;
    margin-bottom: 0;
}

.page-header h1 {
    font-size: 2.5rem;
    font-weight: 700;
    margin-bottom: 0.5rem;
}

.support-sidebar .nav-link {
    color: #495057;
    padding: 0.75rem 1rem;
    border-radius: 0.25rem;
    margin-bottom: 0.25rem;
    transition: all 0.3s ease;
}

.support-sidebar .nav-link:hover {
    background-color: #f8f9fa;
    color: #667eea;
}

.support-sidebar .nav-link.active {
    background-color: #667eea;
    color: white;
}

.support-sidebar .nav-link i {
    width: 20px;
    margin-right: 0.5rem;
}

.inquiry-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border-left: 4px solid #667eea;
}

.inquiry-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.inquiry-card .card-title a {
    color: #333;
    text-decoration: none;
}

.inquiry-card .card-title a:hover {
    color: #667eea;
}

.badge {
    padding: 0.35em 0.65em;
    font-size: 0.875rem;
}

.inquiry-meta i {
    color: #6c757d;
}
</style>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../Layouts/default.php';
?>
