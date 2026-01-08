<?php
$pageTitle = '지원하기 - ' . htmlspecialchars($job['title']);
ob_start();
?>
<div class="job-apply-page"><div class="container py-5">
<h2 class="mb-4"><i class="fas fa-paper-plane"></i> 입사 지원</h2>
<div class="alert alert-info mb-4"><h5 class="alert-heading">지원 안내</h5><ul class="mb-0"><li>모든 항목은 필수 입력입니다.</li><li>이력서는 PDF 형식으로 업로드해 주세요.</li><li>지원 후 확인 이메일이 발송됩니다.</li></ul></div>
<div class="card mb-4 bg-light"><div class="card-body"><h5><?= htmlspecialchars($job['title']) ?></h5><p class="text-muted mb-0"><?= htmlspecialchars($job['department']) ?> · <?= htmlspecialchars($job['employment_type']) ?> · <?= htmlspecialchars($job['location']) ?></p></div></div>
<div class="card"><div class="card-body p-4">
<form id="jobApplicationForm" enctype="multipart/form-data" onsubmit="return false;">
<h5 class="mb-3">기본 정보</h5>
<div class="form-group"><label>이름 <span class="text-danger">*</span></label><input type="text" name="name" class="form-control" required></div>
<div class="form-group"><label>이메일 <span class="text-danger">*</span></label><input type="email" name="email" class="form-control" required></div>
<div class="form-group"><label>전화번호 <span class="text-danger">*</span></label><input type="tel" name="phone" class="form-control" placeholder="010-1234-5678" required></div>
<hr class="my-4">
<h5 class="mb-3">학력 및 경력</h5>
<div class="form-group"><label>최종 학력 <span class="text-danger">*</span></label><select name="education" class="form-control" required><option value="">선택</option><option>고졸</option><option>전문대졸</option><option>대졸(4년)</option><option>석사</option><option>박사</option></select></div>
<div class="form-group"><label>경력 <span class="text-danger">*</span></label><input type="text" name="experience" class="form-control" placeholder="예: 5년" required></div>
<div class="form-group"><label>경력 사항</label><textarea name="career_description" class="form-control" rows="5" placeholder="주요 경력을 간략히 작성해 주세요"></textarea></div>
<hr class="my-4">
<h5 class="mb-3">지원 서류</h5>
<div class="form-group"><label>자기소개서</label><textarea name="cover_letter" class="form-control" rows="8" placeholder="지원 동기와 포부를 작성해 주세요"></textarea></div>
<div class="form-group"><label>이력서 파일 (PDF)</label><input type="file" name="resume" class="form-control-file" accept=".pdf"></div>
<div class="form-group"><label>포트폴리오 URL</label><input type="url" name="portfolio_url" class="form-control" placeholder="https://"></div>
<hr class="my-4">
<div class="form-group"><div class="custom-control custom-checkbox"><input type="checkbox" class="custom-control-input" id="agreePrivacy" required><label class="custom-control-label" for="agreePrivacy">개인정보 수집 및 이용에 동의합니다 <span class="text-danger">*</span></label></div></div>
<div class="form-group text-center mt-4"><button type="button" class="btn btn-secondary mr-2" onclick="history.back()">취소</button><button type="submit" class="btn btn-primary btn-lg" id="submitBtn"><i class="fas fa-paper-plane"></i> 지원하기</button></div>
</form>
</div></div>
</div></div>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('jobApplicationForm');
    const submitBtn = document.getElementById('submitBtn');
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        const formData = new FormData(form);
        
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> 제출 중...';
        
        try {
            const response = await fetch('/support/jobs/<?= $job['id'] ?>/apply', {
                method: 'POST',
                body: formData
            });
            const result = await response.json();
            
            if (result.success) {
                alert(result.message);
                window.location.href = '/support/jobs';
            } else {
                alert('오류: ' + result.message);
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> 지원하기';
            }
        } catch (error) {
            alert('지원 중 오류가 발생했습니다.');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane"></i> 지원하기';
        }
    });
});
</script>
<?php $content = ob_get_clean(); require_once __DIR__ . '/../../Layouts/default.php'; ?>
