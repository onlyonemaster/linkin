<?php
/**
 * FAQ 페이지
 * 
 * @package    K-AIBA
 * @subpackage Views
 * @author     아리
 * @version    1.0
 * @date       2026-01-08
 */

$pageTitle = 'FAQ - K-AIBA 고객지원';
ob_start();
?>

<div class="faq-page">
    <!-- 헤더 -->
    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-info-circle"></i> 자주 묻는 질문 (FAQ)</h1>
            <p class="lead">자주 묻는 질문과 답변을 확인하세요.</p>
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
                                <a class="nav-link" href="/support/inquiry">
                                    <i class="fas fa-question-circle"></i> 문의하기
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="/support/faq">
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

                        <!-- 카테고리 필터 -->
                        <?php if (!empty($categories)): ?>
                            <hr class="my-3">
                            <h6>카테고리</h6>
                            <ul class="list-unstyled">
                                <li>
                                    <a href="/support/faq" class="d-block py-1 <?= empty($category) ? 'text-primary font-weight-bold' : 'text-dark' ?>">
                                        전체 (<?= array_sum(array_column($categories, 'count')) ?>)
                                    </a>
                                </li>
                                <?php foreach ($categories as $cat): ?>
                                    <li>
                                        <a href="?category=<?= urlencode($cat['category']) ?>" 
                                           class="d-block py-1 <?= $category === $cat['category'] ? 'text-primary font-weight-bold' : 'text-dark' ?>">
                                            <?= htmlspecialchars($cat['category']) ?> (<?= $cat['count'] ?>)
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- 인기 FAQ -->
                <?php if (!empty($popularFAQs)): ?>
                    <div class="card mt-3">
                        <div class="card-body">
                            <h6 class="card-title">인기 FAQ</h6>
                            <ul class="list-unstyled mb-0 popular-faq-list">
                                <?php foreach ($popularFAQs as $popular): ?>
                                    <li class="mb-2">
                                        <a href="#faq-<?= $popular['id'] ?>" class="text-dark small">
                                            <i class="fas fa-fire text-danger"></i>
                                            <?= htmlspecialchars(mb_strimwidth($popular['question'], 0, 40, '...')) ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- 메인 콘텐츠 -->
            <div class="col-lg-9">
                <!-- 검색 -->
                <div class="card mb-4">
                    <div class="card-body">
                        <form method="GET" action="/support/faq" class="faq-search-form">
                            <div class="input-group input-group-lg">
                                <input type="text" name="search" class="form-control" 
                                       placeholder="궁금한 내용을 검색하세요..." 
                                       value="<?= htmlspecialchars($search ?? '') ?>">
                                <div class="input-group-append">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="fas fa-search"></i> 검색
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- FAQ 목록 -->
                <?php if ($result['success'] && !empty($grouped)): ?>
                    <?php foreach ($grouped as $catName => $categoryFAQs): ?>
                        <div class="faq-category mb-4">
                            <h4 class="category-title">
                                <i class="fas fa-folder-open text-primary"></i>
                                <?= htmlspecialchars($catName) ?>
                            </h4>
                            
                            <div class="accordion" id="accordion-<?= md5($catName) ?>">
                                <?php foreach ($categoryFAQs as $index => $faq): ?>
                                    <div class="card faq-item" id="faq-<?= $faq['id'] ?>">
                                        <div class="card-header" id="heading-<?= $faq['id'] ?>">
                                            <h5 class="mb-0">
                                                <button class="btn btn-link collapsed" type="button" 
                                                        data-toggle="collapse" 
                                                        data-target="#collapse-<?= $faq['id'] ?>" 
                                                        aria-expanded="false" 
                                                        aria-controls="collapse-<?= $faq['id'] ?>">
                                                    <i class="fas fa-chevron-right mr-2"></i>
                                                    <?= htmlspecialchars($faq['question']) ?>
                                                    <span class="badge badge-info badge-pill ml-2">
                                                        <i class="far fa-eye"></i> <?= number_format($faq['view_count']) ?>
                                                    </span>
                                                </button>
                                            </h5>
                                        </div>
                                        <div id="collapse-<?= $faq['id'] ?>" 
                                             class="collapse" 
                                             aria-labelledby="heading-<?= $faq['id'] ?>" 
                                             data-parent="#accordion-<?= md5($catName) ?>">
                                            <div class="card-body">
                                                <?= nl2br(htmlspecialchars($faq['answer'])) ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>

                <?php elseif ($result['success']): ?>
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <p class="text-muted">검색 결과가 없습니다.</p>
                        <a href="/support/faq" class="btn btn-primary mt-3">
                            <i class="fas fa-redo"></i> 전체 FAQ 보기
                        </a>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        FAQ 목록을 불러오는 중 오류가 발생했습니다.
                    </div>
                <?php endif; ?>

                <!-- 문의하기 안내 -->
                <div class="card bg-light mt-4">
                    <div class="card-body text-center">
                        <h5><i class="fas fa-headset"></i> 원하는 답변을 찾지 못하셨나요?</h5>
                        <p class="text-muted mb-3">문의하기를 통해 직접 문의해 주세요.</p>
                        <a href="/support/inquiry/form" class="btn btn-primary">
                            <i class="fas fa-question-circle"></i> 문의하기
                        </a>
                    </div>
                </div>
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

.category-title {
    color: #333;
    font-size: 1.5rem;
    font-weight: 600;
    margin-bottom: 1rem;
    padding-bottom: 0.5rem;
    border-bottom: 2px solid #667eea;
}

.faq-item {
    margin-bottom: 0.5rem;
    border: none;
    border-left: 3px solid #667eea;
}

.faq-item .card-header {
    background-color: #f8f9fa;
    border: none;
    padding: 0;
}

.faq-item .btn-link {
    width: 100%;
    text-align: left;
    text-decoration: none;
    color: #333;
    padding: 1rem;
    font-weight: 500;
    display: flex;
    align-items: center;
}

.faq-item .btn-link:hover {
    color: #667eea;
    background-color: #fff;
}

.faq-item .btn-link i.fa-chevron-right {
    transition: transform 0.3s ease;
}

.faq-item .btn-link:not(.collapsed) i.fa-chevron-right {
    transform: rotate(90deg);
}

.faq-item .card-body {
    background-color: white;
    padding: 1.5rem;
    line-height: 1.8;
}

.popular-faq-list li a {
    transition: color 0.3s ease;
}

.popular-faq-list li a:hover {
    color: #667eea !important;
}
</style>

<script>
// FAQ 아코디언 애니메이션
document.addEventListener('DOMContentLoaded', function() {
    const faqButtons = document.querySelectorAll('.faq-item .btn-link');
    
    faqButtons.forEach(button => {
        button.addEventListener('click', function() {
            // 모든 열려있는 아코디언 닫기 (같은 카테고리 내에서)
            const parent = this.closest('.accordion');
            const openItems = parent.querySelectorAll('.btn-link:not(.collapsed)');
            
            openItems.forEach(item => {
                if (item !== this) {
                    item.classList.add('collapsed');
                }
            });
        });
    });
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../Layouts/default.php';
?>
