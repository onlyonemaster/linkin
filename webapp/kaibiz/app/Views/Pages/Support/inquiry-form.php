<?php
/**
 * 문의하기 등록 폼 페이지
 * 
 * @package    K-AIBA
 * @subpackage Views
 * @author     아리
 * @version    1.0
 * @date       2026-01-08
 */

$pageTitle = '문의 등록 - K-AIBA 고객지원';
ob_start();
?>

<div class="inquiry-form-page">
    <!-- 헤더 -->
    <div class="page-header">
        <div class="container">
            <h1><i class="fas fa-edit"></i> 문의 등록</h1>
            <p class="lead">궁금하신 사항을 상세히 작성해 주시면 빠르게 답변 드리겠습니다.</p>
        </div>
    </div>

    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <!-- 안내 사항 -->
                <div class="alert alert-info mb-4">
                    <h5 class="alert-heading"><i class="fas fa-info-circle"></i> 문의 전 확인해 주세요</h5>
                    <ul class="mb-0">
                        <li>자주 묻는 질문(FAQ)에서 답변을 먼저 확인해 보세요.</li>
                        <li>문의 내용을 상세히 작성하실수록 빠르고 정확한 답변이 가능합니다.</li>
                        <li>답변은 영업일 기준 1~2일 이내에 이메일로 전송됩니다.</li>
                    </ul>
                </div>

                <!-- 문의 폼 -->
                <div class="card">
                    <div class="card-body p-4">
                        <form id="inquiryForm" class="inquiry-form" onsubmit="return false;">
                            <!-- 카테고리 -->
                            <div class="form-group">
                                <label for="category">문의 유형 <span class="text-danger">*</span></label>
                                <select id="category" name="category" class="form-control" required>
                                    <option value="">선택해 주세요</option>
                                    <?php foreach ($categories as $key => $label): ?>
                                        <option value="<?= htmlspecialchars($key) ?>"><?= htmlspecialchars($label) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <!-- 제목 -->
                            <div class="form-group">
                                <label for="title">제목 <span class="text-danger">*</span></label>
                                <input type="text" id="title" name="title" class="form-control" 
                                       placeholder="문의 제목을 입력해 주세요" required>
                            </div>

                            <!-- 이름 -->
                            <div class="form-group">
                                <label for="name">이름 <span class="text-danger">*</span></label>
                                <input type="text" id="name" name="name" class="form-control" 
                                       placeholder="이름을 입력해 주세요" 
                                       value="<?= htmlspecialchars($currentUser['username'] ?? '') ?>" required>
                            </div>

                            <!-- 이메일 -->
                            <div class="form-group">
                                <label for="email">이메일 <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" class="form-control" 
                                       placeholder="답변 받으실 이메일을 입력해 주세요" 
                                       value="<?= htmlspecialchars($currentUser['email'] ?? '') ?>" required>
                                <small class="form-text text-muted">답변은 이 이메일로 전송됩니다.</small>
                            </div>

                            <!-- 전화번호 -->
                            <div class="form-group">
                                <label for="phone">전화번호</label>
                                <input type="tel" id="phone" name="phone" class="form-control" 
                                       placeholder="010-1234-5678">
                                <small class="form-text text-muted">긴급한 경우 연락 드릴 수 있습니다.</small>
                            </div>

                            <!-- 내용 -->
                            <div class="form-group">
                                <label for="content">문의 내용 <span class="text-danger">*</span></label>
                                <textarea id="content" name="content" class="form-control" rows="10" 
                                          placeholder="문의 내용을 상세히 작성해 주세요" required></textarea>
                                <small class="form-text text-muted">
                                    <span id="contentLength">0</span> / 2000자
                                </small>
                            </div>

                            <!-- 우선순위 -->
                            <div class="form-group">
                                <label for="priority">우선순위</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="priority" id="priority-normal" value="보통" checked>
                                    <label class="form-check-label" for="priority-normal">
                                        보통
                                    </label>
                                </div>
                                <div class="form-check">
                                    <input class="form-check-input" type="radio" name="priority" id="priority-urgent" value="긴급">
                                    <label class="form-check-label" for="priority-urgent">
                                        긴급 <small class="text-muted">(빠른 답변이 필요한 경우)</small>
                                    </label>
                                </div>
                            </div>

                            <!-- 개인정보 수집 동의 -->
                            <div class="form-group">
                                <div class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" id="agreePrivacy" required>
                                    <label class="custom-control-label" for="agreePrivacy">
                                        개인정보 수집 및 이용에 동의합니다 <span class="text-danger">*</span>
                                    </label>
                                </div>
                                <small class="form-text text-muted">
                                    수집된 정보는 문의 답변 목적으로만 사용되며, 답변 완료 후 6개월간 보관 후 파기됩니다.
                                </small>
                            </div>

                            <!-- 제출 버튼 -->
                            <div class="form-group text-center mt-4">
                                <button type="button" class="btn btn-secondary mr-2" onclick="history.back()">
                                    <i class="fas fa-arrow-left"></i> 취소
                                </button>
                                <button type="submit" class="btn btn-primary btn-lg" id="submitBtn">
                                    <i class="fas fa-paper-plane"></i> 문의 등록
                                </button>
                            </div>
                        </form>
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

.inquiry-form .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
}

.inquiry-form label {
    font-weight: 600;
    color: #333;
}

.inquiry-form .text-danger {
    font-weight: 700;
}

.btn-primary {
    background-color: #667eea;
    border-color: #667eea;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background-color: #5568d3;
    border-color: #5568d3;
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(102, 126, 234, 0.4);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('inquiryForm');
    const submitBtn = document.getElementById('submitBtn');
    const contentTextarea = document.getElementById('content');
    const contentLength = document.getElementById('contentLength');

    // 글자 수 카운터
    contentTextarea.addEventListener('input', function() {
        const length = this.value.length;
        contentLength.textContent = length;
        
        if (length > 2000) {
            contentLength.classList.add('text-danger');
            this.value = this.value.substring(0, 2000);
        } else {
            contentLength.classList.remove('text-danger');
        }
    });

    // 폼 제출
    form.addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(form);

        // 버튼 비활성화
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 등록 중...';

        try {
            const response = await fetch('/support/inquiry/submit', {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                alert(result.message);
                window.location.href = '/support/inquiry';
            } else {
                alert('오류: ' + result.message);
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> 문의 등록';
            }
        } catch (error) {
            console.error('Error:', error);
            alert('문의 등록 중 오류가 발생했습니다.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> 문의 등록';
        }
    });
});
</script>

<?php
$content = ob_get_clean();
require_once __DIR__ . '/../../Layouts/default.php';
?>
