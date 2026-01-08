# HTML 파일 생성 가이드

## index.html 구조

아래 구조로 `index.html`을 생성하세요:

```html
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI코딩 매칭세미나 | 기업대표 전용</title>
    <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+KR:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- 1. HERO 섹션 -->
    <section class="hero-section">
        <div class="container">
            <div class="hero-content">
                <p class="hero-subtitle">AI CODING MATCHING SEMINAR</p>
                <h1 class="hero-title">
                    AI코더와 바로 연결되는<br>
                    <span class="gradient-text">기업대표 전용 AI코딩 매칭세미나</span>
                </h1>
                <p class="hero-description">
                    개발비는 1/10, 속도는 10배<br>
                    AI코딩으로 사이트·솔루션·시스템을 직접 만들고,<br>
                    검증된 AI코더와 현장에서 바로 매칭됩니다.
                </p>
                <a href="#" class="cta-button open-modal">👉 AI코딩 매칭세미나 신청하기</a>
                <div class="hero-info">
                    <div class="hero-info-item">
                        <span class="hero-info-icon">📅</span>
                        <span>2025년 1월 25일 (토) 14:00</span>
                    </div>
                    <div class="hero-info-item">
                        <span class="hero-info-icon">📍</span>
                        <span>서울 강남구 (별도 안내)</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 2. 공감 섹션 -->
    <section class="section" style="background: linear-gradient(180deg, #000000 0%, #0a0a0a 100%);">
        <div class="container">
            <h2 class="section-title">대표님, <span class="gradient-text">이런 고민</span> 있으시죠?</h2>
            <div class="grid-4">
                <div class="pain-point">
                    <div class="pain-point-icon">💸</div>
                    <h3 class="pain-point-title">개발 외주 비용이 너무 비싸다</h3>
                    <p class="pain-point-quote">"5천만 원? 우리 스타트업엔 무리야..."</p>
                </div>
                <div class="pain-point">
                    <div class="pain-point-icon">🤯</div>
                    <h3 class="pain-point-title">개발자와 소통이 안 된다</h3>
                    <p class="pain-point-quote">"요청한 건데 왜 이렇게 나와?"</p>
                </div>
                <div class="pain-point">
                    <div class="pain-point-icon">⏰</div>
                    <h3 class="pain-point-title">기획은 있는데 구현이 안 된다</h3>
                    <p class="pain-point-quote">"경쟁사는 벌써 출시했는데..."</p>
                </div>
                <div class="pain-point">
                    <div class="pain-point-icon">🐌</div>
                    <h3 class="pain-point-title">솔루션 하나 만드는데 몇 달씩</h3>
                    <p class="pain-point-quote">"시장 기회를 놓치고 있어요"</p>
                </div>
            </div>
            <p class="section-subtitle" style="margin-top: 40px; font-size: clamp(24px, 4vw, 36px); font-weight: 700;">
                ↓<br>
                <span class="gradient-text">AI코딩은 이 문제를 한 번에 해결합니다</span>
            </p>
        </div>
    </section>

    <!-- 3. 가치 제시 섹션 -->
    <!-- PROJECT_PLAN.md 참조하여 추가 -->

    <!-- 4. 실사례 섹션 -->
    <!-- PROJECT_PLAN.md 참조하여 추가 -->

    <!-- 5. 세미나 구성 섹션 -->
    <!-- PROJECT_PLAN.md 참조하여 추가 -->

    <!-- 6. 타겟 명확화 섹션 -->
    <!-- PROJECT_PLAN.md 참조하여 추가 -->

    <!-- 7. 참여 혜택 섹션 -->
    <!-- PROJECT_PLAN.md 참조하여 추가 -->

    <!-- 8. 신청 섹션 -->
    <section class="apply-section">
        <div class="container">
            <h2 class="section-title">AI코딩으로 사업 속도를 바꿀 기회</h2>
            <p class="section-subtitle">
                개발은 더 이상 비용이 아닙니다.<br>
                이제는 대표님의 경쟁력입니다.
            </p>
            <div class="apply-info">
                <div class="apply-info-item">
                    <span>📅</span>
                    <span>일시: 2025년 1월 25일 (토) 14:00</span>
                </div>
                <div class="apply-info-item">
                    <span>📍</span>
                    <span>장소: 서울 강남구 (별도 안내)</span>
                </div>
                <div class="apply-info-item">
                    <span>💰</span>
                    <span>참가비: 무료 (선착순 50명)</span>
                </div>
            </div>
            <a href="#" class="cta-button open-modal" style="font-size: clamp(20px, 4vw, 28px); padding: 20px 60px;">지금 바로 신청하기</a>
            <p class="remaining-seats">⚡ 남은 자리: <span class="remaining-seats-number">50</span>석</p>
        </div>
    </section>

    <!-- 9. Footer -->
    <footer class="footer">
        <div class="container">
            <p class="footer-tagline">
                보고만 가는 세미나가 아닙니다.<br>
                만들고, 만나고, 계약까지 이어지는<br>
                <span class="gradient-text">AI코딩 매칭세미나</span>입니다.
            </p>
            <div class="footer-divider"></div>
            <div class="footer-contact">
                <p class="footer-info">주최: AI코딩허브협회</p>
                <p class="footer-info">문의: contact@aicodinghub.kr</p>
                <p class="footer-info">전화: 02-1234-5678</p>
            </div>
            <p class="footer-copyright">© 2025 AI코딩허브협회. All rights reserved.</p>
        </div>
    </footer>

    <!-- 신청 모달 -->
    <div class="modal" id="applicationModal">
        <div class="modal-content">
            <button class="modal-close">×</button>
            <h2 class="modal-title">🎯 AI코딩 매칭세미나 신청</h2>
            <form id="applicationForm">
                <div class="form-group">
                    <label class="form-label form-label-required">이름</label>
                    <input type="text" class="form-input" id="name" required>
                </div>
                <div class="form-group">
                    <label class="form-label form-label-required">회사명</label>
                    <input type="text" class="form-input" id="company" required>
                </div>
                <div class="form-group">
                    <label class="form-label form-label-required">직책</label>
                    <select class="form-select" id="position" required>
                        <option value="">선택하세요</option>
                        <option value="대표이사">대표이사</option>
                        <option value="임원">임원</option>
                        <option value="팀장">팀장</option>
                        <option value="기타">기타</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label form-label-required">연락처</label>
                    <input type="tel" class="form-input" id="phone" placeholder="010-0000-0000" required>
                </div>
                <div class="form-group">
                    <label class="form-label form-label-required">이메일</label>
                    <input type="email" class="form-input" id="email" required>
                </div>
                <div class="form-group">
                    <label class="form-label">관심 분야 (선택)</label>
                    <div class="form-checkbox-group">
                        <div class="form-checkbox-item">
                            <input type="checkbox" class="form-checkbox" name="interests" value="홈페이지/쇼핑몰">
                            <label>홈페이지/쇼핑몰</label>
                        </div>
                        <div class="form-checkbox-item">
                            <input type="checkbox" class="form-checkbox" name="interests" value="예약시스템">
                            <label>예약시스템</label>
                        </div>
                        <div class="form-checkbox-item">
                            <input type="checkbox" class="form-checkbox" name="interests" value="CRM/관리솔루션">
                            <label>CRM/관리솔루션</label>
                        </div>
                        <div class="form-checkbox-item">
                            <input type="checkbox" class="form-checkbox" name="interests" value="업무자동화">
                            <label>업무자동화</label>
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label class="form-label">기대사항 (선택)</label>
                    <textarea class="form-textarea" id="expectations" placeholder="세미나에서 기대하시는 내용을 자유롭게 작성해주세요"></textarea>
                </div>
                <div class="form-agreement">
                    <input type="checkbox" class="form-checkbox" id="agreement" required>
                    <label for="agreement">개인정보 수집 및 이용에 동의합니다 (필수)</label>
                </div>
                <button type="submit" class="form-submit">신청 완료하기</button>
            </form>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>
```

## 간소화된 버전 사용

전체 HTML을 작성하는 대신, PROJECT_PLAN.md에 있는 구조를 참조하여:

1. **기본 섹션만 있는 간단한 버전** 만들기
2. **또는 기존 ailanding_251213 복사**하여 내용만 교체

어느 방법을 선호하시나요?
