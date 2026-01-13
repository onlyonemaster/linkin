<!-- Profile Header -->
<section class="py-4 bg-light">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0">
                <li class="breadcrumb-item"><a href="/ceo-club">CEO 클럽</a></li>
                <li class="breadcrumb-item active">내 프로필</li>
            </ol>
        </nav>
    </div>
</section>

<!-- Profile Content -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <!-- 사이드바 -->
            <div class="col-md-3 mb-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">내 정보</h5>
                        <nav class="nav flex-column">
                            <a class="nav-link active" href="/ceo-club/profile">
                                <i class="bi bi-person"></i> 프로필
                            </a>
                            <a class="nav-link" href="/ceo-club/dashboard">
                                <i class="bi bi-speedometer2"></i> 대시보드
                            </a>
                            <a class="nav-link" href="/ceo-club/matching">
                                <i class="bi bi-search"></i> 정책 매칭
                            </a>
                            <a class="nav-link" href="/ceo-club/briefing">
                                <i class="bi bi-newspaper"></i> 브리핑
                            </a>
                        </nav>
                    </div>
                </div>
            </div>

            <!-- 메인 컨텐츠 -->
            <div class="col-md-9">
                <div class="card">
                    <div class="card-body">
                        <h3 class="fw-bold mb-4">
                            <i class="bi bi-person-badge"></i> 내 프로필
                        </h3>

                        <form method="POST" action="/api/ceo-club/profile/update">
                            <div class="row g-3">
                                <!-- 기업 정보 -->
                                <div class="col-12">
                                    <h5 class="fw-bold mb-3">기업 정보</h5>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">기업명</label>
                                    <input type="text" class="form-control" name="company_name" 
                                           value="<?= htmlspecialchars($ceoMember['company_name'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">대표자명</label>
                                    <input type="text" class="form-control" name="ceo_name" 
                                           value="<?= htmlspecialchars($ceoMember['ceo_name'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">업종</label>
                                    <select class="form-select" name="industry" required>
                                        <option value="">선택하세요</option>
                                        <option value="제조업" <?= ($ceoMember['industry'] ?? '') == '제조업' ? 'selected' : '' ?>>제조업</option>
                                        <option value="IT/소프트웨어" <?= ($ceoMember['industry'] ?? '') == 'IT/소프트웨어' ? 'selected' : '' ?>>IT/소프트웨어</option>
                                        <option value="서비스업" <?= ($ceoMember['industry'] ?? '') == '서비스업' ? 'selected' : '' ?>>서비스업</option>
                                        <option value="유통/물류" <?= ($ceoMember['industry'] ?? '') == '유통/물류' ? 'selected' : '' ?>>유통/물류</option>
                                        <option value="기타" <?= ($ceoMember['industry'] ?? '') == '기타' ? 'selected' : '' ?>>기타</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">기업 규모</label>
                                    <select class="form-select" name="company_size" required>
                                        <option value="">선택하세요</option>
                                        <option value="MICRO" <?= ($ceoMember['company_size'] ?? '') == 'MICRO' ? 'selected' : '' ?>>소기업 (직원 10인 미만)</option>
                                        <option value="SMALL" <?= ($ceoMember['company_size'] ?? '') == 'SMALL' ? 'selected' : '' ?>>중소기업 (10-50인)</option>
                                        <option value="MEDIUM" <?= ($ceoMember['company_size'] ?? '') == 'MEDIUM' ? 'selected' : '' ?>>중견기업 (50-300인)</option>
                                        <option value="LARGE" <?= ($ceoMember['company_size'] ?? '') == 'LARGE' ? 'selected' : '' ?>>대기업 (300인 이상)</option>
                                    </select>
                                </div>

                                <!-- 연락처 정보 -->
                                <div class="col-12 mt-4">
                                    <h5 class="fw-bold mb-3">연락처 정보</h5>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">전화번호</label>
                                    <input type="tel" class="form-control" name="phone" 
                                           value="<?= htmlspecialchars($ceoMember['phone'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label">이메일</label>
                                    <input type="email" class="form-control" name="email" 
                                           value="<?= htmlspecialchars($ceoMember['email'] ?? '') ?>" required>
                                </div>

                                <!-- AI 준비도 -->
                                <div class="col-12 mt-4">
                                    <h5 class="fw-bold mb-3">AI 준비도</h5>
                                </div>
                                <div class="col-12">
                                    <label class="form-label">AI 준비도 레벨 (<?= $ceoMember['ai_readiness_level'] ?? 50 ?>%)</label>
                                    <input type="range" class="form-range" name="ai_readiness_level" 
                                           min="0" max="100" value="<?= $ceoMember['ai_readiness_level'] ?? 50 ?>" 
                                           oninput="this.previousElementSibling.textContent = 'AI 준비도 레벨 (' + this.value + '%)'">
                                    <small class="text-muted">AI 도입 및 활용 준비 정도를 나타냅니다</small>
                                </div>

                                <div class="col-12 mt-4">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-check-circle"></i> 저장하기
                                    </button>
                                    <a href="/ceo-club/dashboard" class="btn btn-outline-secondary">
                                        <i class="bi bi-x-circle"></i> 취소
                                    </a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
