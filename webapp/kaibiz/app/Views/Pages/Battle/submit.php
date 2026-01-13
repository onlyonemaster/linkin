<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>전략 제출 - AI vs CEO 경영대결</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        .battle-submit-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .submit-container {
            max-width: 900px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .page-header {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .page-header h1 {
            color: #667eea;
            font-size: 2rem;
            font-weight: bold;
            margin-bottom: 1rem;
        }

        .round-info {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .info-item {
            background: #f8f9fa;
            padding: 1rem;
            border-radius: 8px;
        }

        .info-label {
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1.125rem;
            font-weight: 600;
            color: #212529;
        }

        .scenario-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .scenario-card h2 {
            color: #212529;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .scenario-content {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            line-height: 1.8;
            color: #495057;
        }

        .strategy-form-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .form-section {
            margin-bottom: 2rem;
        }

        .form-section:last-child {
            margin-bottom: 0;
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .section-number {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.125rem;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #212529;
            flex: 1;
        }

        .char-count {
            font-size: 0.875rem;
            color: #6c757d;
        }

        .char-count.warning {
            color: #ffc107;
        }

        .char-count.danger {
            color: #dc3545;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            color: #495057;
            font-weight: 500;
            font-size: 0.875rem;
        }

        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 2px solid #e9ecef;
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        .ai-helper-box {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1.5rem;
            border-radius: 12px;
            margin-top: 1rem;
        }

        .ai-helper-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .ai-helper-title {
            font-weight: 600;
            font-size: 1.125rem;
        }

        .ai-helper-content {
            line-height: 1.6;
            opacity: 0.95;
        }

        .ai-helper-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            margin-top: 1rem;
            transition: all 0.3s;
        }

        .ai-helper-btn:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        .submit-actions {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 2px solid #e9ecef;
        }

        .btn {
            padding: 1rem 2rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            border: none;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            flex: 1;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(102, 126, 234, 0.3);
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-warning {
            background: #fff3cd;
            border: 1px solid #ffc107;
            color: #856404;
        }

        .alert-info {
            background: #d1ecf1;
            border: 1px solid #17a2b8;
            color: #0c5460;
        }

        .tips-card {
            background: #f8f9fa;
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 2rem;
        }

        .tips-title {
            font-weight: 600;
            color: #212529;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .tips-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .tips-list li {
            padding: 0.5rem 0;
            padding-left: 1.5rem;
            position: relative;
            color: #495057;
            line-height: 1.6;
        }

        .tips-list li:before {
            content: "💡";
            position: absolute;
            left: 0;
        }

        @media (max-width: 768px) {
            .battle-submit-page {
                padding: 1rem 0;
            }

            .page-header h1 {
                font-size: 1.5rem;
            }

            .round-info {
                grid-template-columns: 1fr;
            }

            .submit-actions {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            z-index: 9999;
            align-items: center;
            justify-content: center;
        }

        .loading-overlay.active {
            display: flex;
        }

        .loading-content {
            background: white;
            padding: 2rem;
            border-radius: 16px;
            text-align: center;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="battle-submit-page">
        <div class="submit-container">
            <!-- 페이지 헤더 -->
            <div class="page-header">
                <h1>⚔️ 전략 제출</h1>
                <p style="color: #6c757d; margin-bottom: 1rem;">
                    AI와 경영대결을 펼칠 전략을 제출하세요. 커뮤니티 투표로 승부가 결정됩니다!
                </p>
                
                <div class="round-info">
                    <div class="info-item">
                        <div class="info-label">라운드</div>
                        <div class="info-value">Week <?php echo htmlspecialchars($round['round_number'] ?? '1'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">카테고리</div>
                        <div class="info-value"><?php echo htmlspecialchars($round['category'] ?? '위기 관리'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">제출 마감</div>
                        <div class="info-value">
                            <?php 
                            $deadline = new DateTime($round['submission_end'] ?? 'now');
                            echo $deadline->format('m월 d일 H:i');
                            ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">보상</div>
                        <div class="info-value">+100 XP 🔷</div>
                    </div>
                </div>
            </div>

            <?php if (isset($error)): ?>
            <div class="alert alert-warning">
                <span style="font-size: 1.5rem;">⚠️</span>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
            <?php endif; ?>

            <?php if (isset($hasSubmitted) && $hasSubmitted): ?>
            <div class="alert alert-info">
                <span style="font-size: 1.5rem;">✅</span>
                <span>이미 이번 라운드에 전략을 제출하셨습니다. 투표 페이지에서 다른 CEO들의 전략을 확인해보세요!</span>
            </div>
            <?php else: ?>

            <!-- 시나리오 카드 -->
            <div class="scenario-card">
                <h2>
                    <span style="font-size: 1.5rem;">📋</span>
                    <?php echo htmlspecialchars($round['title'] ?? ''); ?>
                </h2>
                <div class="scenario-content">
                    <?php echo nl2br(htmlspecialchars($round['scenario'] ?? '')); ?>
                </div>
            </div>

            <!-- 전략 제출 폼 -->
            <form id="strategyForm" method="POST" action="/battle/strategy/submit">
                <div class="strategy-form-card">
                    <input type="hidden" name="round_id" value="<?php echo htmlspecialchars($round['id'] ?? ''); ?>">

                    <!-- 1. 상황 분석 -->
                    <div class="form-section">
                        <div class="section-header">
                            <div class="section-number">1</div>
                            <div class="section-title">상황 분석</div>
                            <div class="char-count">
                                <span id="analysis-count">0</span> / 1000자
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                현재 상황을 어떻게 분석하시나요? (필수)
                            </label>
                            <textarea 
                                class="form-control" 
                                name="situation_analysis" 
                                id="situation_analysis"
                                maxlength="1000"
                                required
                                placeholder="예: 핵심 인력의 이탈은 단순한 인사 문제가 아닌 조직 문화와 리더십의 문제입니다..."
                            ></textarea>
                        </div>
                    </div>

                    <!-- 2. 핵심 전략 -->
                    <div class="form-section">
                        <div class="section-header">
                            <div class="section-number">2</div>
                            <div class="section-title">핵심 전략</div>
                            <div class="char-count">
                                <span id="strategy-count">0</span> / 1500자
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                이 문제를 해결하기 위한 핵심 전략은 무엇인가요? (필수)
                            </label>
                            <textarea 
                                class="form-control" 
                                name="core_strategy" 
                                id="core_strategy"
                                maxlength="1500"
                                required
                                placeholder="예: 1) 즉시 1:1 면담을 통한 이탈 원인 파악 2) 보상 체계 재설계 3) 경력 개발 프로그램 도입..."
                            ></textarea>
                        </div>
                    </div>

                    <!-- 3. 실행 계획 -->
                    <div class="form-section">
                        <div class="section-header">
                            <div class="section-number">3</div>
                            <div class="section-title">실행 계획</div>
                            <div class="char-count">
                                <span id="plan-count">0</span> / 1500자
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                구체적인 실행 계획과 타임라인을 제시해주세요 (필수)
                            </label>
                            <textarea 
                                class="form-control" 
                                name="action_plan" 
                                id="action_plan"
                                maxlength="1500"
                                required
                                placeholder="예: 1주차: 전 직원 설문조사 실시, 2주차: 핵심 인력 개별 면담, 3주차: 개선안 수립..."
                            ></textarea>
                        </div>
                    </div>

                    <!-- 4. 예상 결과 -->
                    <div class="form-section">
                        <div class="section-header">
                            <div class="section-number">4</div>
                            <div class="section-title">예상 결과</div>
                            <div class="char-count">
                                <span id="outcome-count">0</span> / 800자
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                이 전략의 예상 결과와 효과는 무엇인가요? (필수)
                            </label>
                            <textarea 
                                class="form-control" 
                                name="expected_outcome" 
                                id="expected_outcome"
                                maxlength="800"
                                required
                                placeholder="예: 3개월 내 이직률 50% 감소, 직원 만족도 30% 향상, 핵심 인재 유지율 90% 이상..."
                            ></textarea>
                        </div>
                    </div>

                    <!-- 5. 리스크 관리 -->
                    <div class="form-section">
                        <div class="section-header">
                            <div class="section-number">5</div>
                            <div class="section-title">리스크 관리</div>
                            <div class="char-count">
                                <span id="risk-count">0</span> / 800자
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                예상되는 리스크와 대응 방안은? (필수)
                            </label>
                            <textarea 
                                class="form-control" 
                                name="risk_management" 
                                id="risk_management"
                                maxlength="800"
                                required
                                placeholder="예: 리스크 1: 예산 부족 → 대응: 단계적 도입으로 초기 비용 최소화..."
                            ></textarea>
                        </div>
                    </div>

                    <!-- 6. 차별화 포인트 -->
                    <div class="form-section">
                        <div class="section-header">
                            <div class="section-number">6</div>
                            <div class="section-title">차별화 포인트</div>
                            <div class="char-count">
                                <span id="differentiator-count">0</span> / 500자
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-label">
                                이 전략이 다른 접근법과 차별화되는 점은? (선택)
                            </label>
                            <textarea 
                                class="form-control" 
                                name="differentiator" 
                                id="differentiator"
                                maxlength="500"
                                placeholder="예: 일반적인 보상 인상이 아닌, 개인별 맞춤 경력 개발 프로그램을 통한 내재적 동기 부여..."
                            ></textarea>
                        </div>
                    </div>

                    <!-- AI 도우미 -->
                    <div class="ai-helper-box">
                        <div class="ai-helper-header">
                            <span style="font-size: 1.5rem;">🤖</span>
                            <div class="ai-helper-title">AI 전략 도우미</div>
                        </div>
                        <div class="ai-helper-content">
                            막막하신가요? AI 비서 '아리'가 전략 작성을 도와드립니다. 
                            업종별 맞춤 조언과 실제 사례를 받아보세요!
                        </div>
                        <button type="button" class="ai-helper-btn" onclick="openAIChatbot()">
                            💬 AI 비서와 상담하기
                        </button>
                    </div>

                    <!-- 제출 버튼 -->
                    <div class="submit-actions">
                        <button type="submit" class="btn btn-primary">
                            ⚔️ 전략 제출하고 AI와 대결하기
                        </button>
                        <a href="/battle" class="btn btn-secondary">취소</a>
                    </div>

                    <!-- 작성 팁 -->
                    <div class="tips-card">
                        <div class="tips-title">
                            <span>📝</span>
                            <span>작성 팁</span>
                        </div>
                        <ul class="tips-list">
                            <li>구체적인 수치와 데이터를 활용하면 설득력이 높아집니다</li>
                            <li>실제 경험과 사례를 포함하면 공감을 얻기 쉽습니다</li>
                            <li>단계별 실행 계획이 명확할수록 좋은 평가를 받습니다</li>
                            <li>리스크에 대한 솔직한 인정과 대응 방안이 중요합니다</li>
                            <li>AI와의 차별화를 위해 인간적 통찰력을 강조하세요</li>
                        </ul>
                    </div>
                </div>
            </form>

            <?php endif; ?>
        </div>
    </div>

    <!-- 로딩 오버레이 -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <div class="spinner"></div>
            <div style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;">전략 제출 중...</div>
            <div style="color: #6c757d; font-size: 0.875rem;">잠시만 기다려주세요</div>
        </div>
    </div>

    <script>
        // 글자 수 카운터
        const textareas = [
            { id: 'situation_analysis', countId: 'analysis-count' },
            { id: 'core_strategy', countId: 'strategy-count' },
            { id: 'action_plan', countId: 'plan-count' },
            { id: 'expected_outcome', countId: 'outcome-count' },
            { id: 'risk_management', countId: 'risk-count' },
            { id: 'differentiator', countId: 'differentiator-count' }
        ];

        textareas.forEach(({ id, countId }) => {
            const textarea = document.getElementById(id);
            const counter = document.getElementById(countId);
            
            textarea.addEventListener('input', function() {
                const length = this.value.length;
                const maxLength = parseInt(this.getAttribute('maxlength'));
                counter.textContent = length;
                
                // 글자 수에 따라 색상 변경
                counter.parentElement.classList.remove('warning', 'danger');
                if (length > maxLength * 0.9) {
                    counter.parentElement.classList.add('danger');
                } else if (length > maxLength * 0.7) {
                    counter.parentElement.classList.add('warning');
                }
            });
        });

        // 폼 제출
        document.getElementById('strategyForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // 필수 필드 검증
            const requiredFields = [
                'situation_analysis',
                'core_strategy',
                'action_plan',
                'expected_outcome',
                'risk_management'
            ];
            
            let isValid = true;
            let firstEmptyField = null;
            
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (!field.value.trim()) {
                    isValid = false;
                    field.style.borderColor = '#dc3545';
                    if (!firstEmptyField) {
                        firstEmptyField = field;
                    }
                } else {
                    field.style.borderColor = '#e9ecef';
                }
            });
            
            if (!isValid) {
                alert('필수 항목을 모두 작성해주세요!');
                if (firstEmptyField) {
                    firstEmptyField.focus();
                }
                return;
            }
            
            // 확인 메시지
            if (!confirm('전략을 제출하시겠습니까?\n제출 후에는 수정할 수 없습니다.')) {
                return;
            }
            
            // 로딩 표시
            document.getElementById('loadingOverlay').classList.add('active');
            
            // 폼 제출
            this.submit();
        });

        // AI 챗봇 열기
        function openAIChatbot() {
            // AI 챗봇 모달 열기 (기존 AI 챗봇 시스템 활용)
            if (window.openAIChat) {
                window.openAIChat();
            } else {
                alert('AI 챗봇 기능을 준비 중입니다.');
            }
        }

        // 페이지 이탈 경고
        let formChanged = false;
        textareas.forEach(({ id }) => {
            document.getElementById(id).addEventListener('input', function() {
                formChanged = true;
            });
        });

        window.addEventListener('beforeunload', function(e) {
            if (formChanged) {
                e.preventDefault();
                e.returnValue = '작성 중인 내용이 있습니다. 페이지를 나가시겠습니까?';
            }
        });

        document.getElementById('strategyForm').addEventListener('submit', function() {
            formChanged = false;
        });
    </script>
</body>
</html>
