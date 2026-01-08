<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>투표하기 - AI vs CEO 경영대결</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        .battle-vote-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .vote-container {
            max-width: 1200px;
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
            text-align: center;
        }

        .info-label {
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 0.25rem;
        }

        .info-value {
            font-size: 1.25rem;
            font-weight: 600;
            color: #212529;
        }

        .strategies-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(500px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .strategy-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            transition: all 0.3s;
            cursor: pointer;
            position: relative;
        }

        .strategy-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 16px rgba(0,0,0,0.15);
        }

        .strategy-card.selected {
            border: 3px solid #667eea;
            box-shadow: 0 8px 16px rgba(102, 126, 234, 0.3);
        }

        .strategy-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e9ecef;
        }

        .strategy-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-badge {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .author-badge.ai {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .author-badge.human {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .author-info h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.25rem;
        }

        .author-info p {
            font-size: 0.875rem;
            color: #6c757d;
            margin: 0;
        }

        .strategy-stats {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .stat-item {
            display: flex;
            align-items: center;
            gap: 0.25rem;
            font-size: 0.875rem;
            color: #6c757d;
        }

        .strategy-content {
            margin-bottom: 1.5rem;
        }

        .content-section {
            margin-bottom: 1.5rem;
        }

        .content-section:last-child {
            margin-bottom: 0;
        }

        .section-title {
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-content {
            color: #495057;
            line-height: 1.6;
            font-size: 0.9375rem;
        }

        .section-content.collapsed {
            max-height: 100px;
            overflow: hidden;
            position: relative;
        }

        .section-content.collapsed::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 40px;
            background: linear-gradient(to bottom, transparent, white);
        }

        .read-more-btn {
            background: none;
            border: none;
            color: #667eea;
            font-weight: 600;
            cursor: pointer;
            padding: 0.5rem 0;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .read-more-btn:hover {
            color: #764ba2;
        }

        .vote-button {
            width: 100%;
            padding: 1rem;
            border: 2px solid #667eea;
            background: white;
            color: #667eea;
            border-radius: 8px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .vote-button:hover {
            background: #667eea;
            color: white;
        }

        .vote-button.voted {
            background: #667eea;
            color: white;
            border-color: #667eea;
        }

        .vote-button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .vote-summary {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .vote-summary h2 {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 1.5rem;
            color: #212529;
        }

        .vote-bars {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .vote-bar-item {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .vote-bar-label {
            min-width: 120px;
            font-weight: 600;
            color: #212529;
        }

        .vote-bar {
            flex: 1;
            height: 40px;
            background: #e9ecef;
            border-radius: 8px;
            position: relative;
            overflow: hidden;
        }

        .vote-bar-fill {
            height: 100%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            transition: width 0.5s ease;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 1rem;
            color: white;
            font-weight: 600;
        }

        .vote-bar-fill.human {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .vote-count {
            min-width: 80px;
            text-align: right;
            font-weight: 600;
            color: #495057;
        }

        .alert {
            padding: 1rem 1.5rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-info {
            background: #d1ecf1;
            border: 1px solid #17a2b8;
            color: #0c5460;
        }

        .alert-success {
            background: #d4edda;
            border: 1px solid #28a745;
            color: #155724;
        }

        @media (max-width: 768px) {
            .strategies-grid {
                grid-template-columns: 1fr;
            }

            .vote-bar-item {
                flex-direction: column;
                align-items: stretch;
            }

            .vote-bar-label,
            .vote-count {
                text-align: left;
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

        .selected-badge {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 40px;
            height: 40px;
            background: #667eea;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
            box-shadow: 0 4px 8px rgba(102, 126, 234, 0.3);
        }
    </style>
</head>
<body>
    <div class="battle-vote-page">
        <div class="vote-container">
            <!-- 페이지 헤더 -->
            <div class="page-header">
                <h1>🗳️ 투표하기</h1>
                <p style="color: #6c757d; margin-bottom: 1rem;">
                    AI와 인간 CEO의 전략을 비교하고 더 나은 전략에 투표하세요!
                </p>
                
                <div class="round-info">
                    <div class="info-item">
                        <div class="info-label">라운드</div>
                        <div class="info-value">Week <?php echo htmlspecialchars($round['round_number'] ?? '1'); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">시나리오</div>
                        <div class="info-value"><?php echo htmlspecialchars($round['title'] ?? ''); ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">투표 마감</div>
                        <div class="info-value" id="voteDeadline">
                            <?php 
                            $deadline = new DateTime($round['voting_end'] ?? 'now');
                            echo $deadline->format('m월 d일 H:i');
                            ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">참여자</div>
                        <div class="info-value"><?php echo htmlspecialchars($round['total_participants'] ?? '0'); ?>명</div>
                    </div>
                </div>
            </div>

            <?php if (isset($userVote)): ?>
            <div class="alert alert-success">
                <span style="font-size: 1.5rem;">✅</span>
                <span>투표해주셔서 감사합니다! 다른 CEO들의 전략도 둘러보세요.</span>
            </div>
            <?php else: ?>
            <div class="alert alert-info">
                <span style="font-size: 1.5rem;">ℹ️</span>
                <span>각 전략을 신중히 검토하고 더 나은 전략에 투표해주세요. 투표 후 +10 XP를 받습니다!</span>
            </div>
            <?php endif; ?>

            <!-- 현재 투표 현황 -->
            <?php if (isset($voteStats) && $voteStats['total_votes'] > 0): ?>
            <div class="vote-summary">
                <h2>📊 현재 투표 현황</h2>
                <div class="vote-bars">
                    <?php foreach ($strategies as $strategy): ?>
                    <div class="vote-bar-item">
                        <div class="vote-bar-label">
                            <?php if ($strategy['is_ai']): ?>
                                🤖 AI 아리
                            <?php else: ?>
                                👤 <?php echo htmlspecialchars($strategy['username']); ?>
                            <?php endif; ?>
                        </div>
                        <div class="vote-bar">
                            <div class="vote-bar-fill <?php echo $strategy['is_ai'] ? 'ai' : 'human'; ?>" 
                                 style="width: <?php echo $strategy['vote_percentage']; ?>%;">
                                <?php if ($strategy['vote_percentage'] > 15): ?>
                                    <?php echo number_format($strategy['vote_percentage'], 1); ?>%
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="vote-count">
                            <?php echo $strategy['votes']; ?>표
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- 전략 카드들 -->
            <div class="strategies-grid">
                <?php foreach ($strategies as $strategy): ?>
                <div class="strategy-card" id="strategy-<?php echo $strategy['id']; ?>" 
                     data-strategy-id="<?php echo $strategy['id']; ?>"
                     <?php if (isset($userVote) && $userVote['strategy_id'] == $strategy['id']): ?>class="strategy-card selected"<?php endif; ?>>
                    
                    <?php if (isset($userVote) && $userVote['strategy_id'] == $strategy['id']): ?>
                    <div class="selected-badge">✓</div>
                    <?php endif; ?>

                    <!-- 전략 헤더 -->
                    <div class="strategy-header">
                        <div class="strategy-author">
                            <div class="author-badge <?php echo $strategy['is_ai'] ? 'ai' : 'human'; ?>">
                                <?php echo $strategy['is_ai'] ? '🤖' : '👤'; ?>
                            </div>
                            <div class="author-info">
                                <h3>
                                    <?php if ($strategy['is_ai']): ?>
                                        AI 아리
                                    <?php else: ?>
                                        <?php echo htmlspecialchars($strategy['username']); ?>
                                    <?php endif; ?>
                                </h3>
                                <p>
                                    <?php if ($strategy['is_ai']): ?>
                                        인공지능 전략가
                                    <?php else: ?>
                                        <?php echo htmlspecialchars($strategy['user_type'] ?? 'CEO'); ?>
                                    <?php endif; ?>
                                </p>
                            </div>
                        </div>
                        <div class="strategy-stats">
                            <div class="stat-item">
                                <span>👁️</span>
                                <span><?php echo $strategy['views']; ?></span>
                            </div>
                            <div class="stat-item">
                                <span>💬</span>
                                <span><?php echo $strategy['comments_count']; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- 전략 내용 -->
                    <div class="strategy-content">
                        <div class="content-section">
                            <div class="section-title">
                                <span>1️⃣</span>
                                <span>상황 분석</span>
                            </div>
                            <div class="section-content collapsed" data-section="analysis">
                                <?php echo nl2br(htmlspecialchars($strategy['situation_analysis'])); ?>
                            </div>
                            <button class="read-more-btn" onclick="toggleSection(this, 'analysis')">
                                <span>더 보기</span>
                                <span>▼</span>
                            </button>
                        </div>

                        <div class="content-section">
                            <div class="section-title">
                                <span>2️⃣</span>
                                <span>핵심 전략</span>
                            </div>
                            <div class="section-content collapsed" data-section="strategy">
                                <?php echo nl2br(htmlspecialchars($strategy['core_strategy'])); ?>
                            </div>
                            <button class="read-more-btn" onclick="toggleSection(this, 'strategy')">
                                <span>더 보기</span>
                                <span>▼</span>
                            </button>
                        </div>

                        <div class="content-section">
                            <div class="section-title">
                                <span>3️⃣</span>
                                <span>실행 계획</span>
                            </div>
                            <div class="section-content collapsed" data-section="plan">
                                <?php echo nl2br(htmlspecialchars($strategy['action_plan'])); ?>
                            </div>
                            <button class="read-more-btn" onclick="toggleSection(this, 'plan')">
                                <span>더 보기</span>
                                <span>▼</span>
                            </button>
                        </div>
                    </div>

                    <!-- 투표 버튼 -->
                    <button class="vote-button <?php echo isset($userVote) && $userVote['strategy_id'] == $strategy['id'] ? 'voted' : ''; ?>" 
                            onclick="voteStrategy(<?php echo $strategy['id']; ?>)"
                            <?php echo isset($userVote) ? 'disabled' : ''; ?>>
                        <?php if (isset($userVote) && $userVote['strategy_id'] == $strategy['id']): ?>
                            <span>✅</span>
                            <span>투표 완료</span>
                        <?php else: ?>
                            <span>🗳️</span>
                            <span>이 전략에 투표하기</span>
                        <?php endif; ?>
                    </button>

                    <!-- 상세보기 링크 -->
                    <a href="/battle/strategy/<?php echo $strategy['id']; ?>" 
                       style="display: block; text-align: center; margin-top: 0.5rem; color: #667eea; text-decoration: none; font-size: 0.875rem;">
                        전체 전략 보기 →
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- 로딩 오버레이 -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-content">
            <div class="spinner"></div>
            <div style="font-size: 1.125rem; font-weight: 600; margin-bottom: 0.5rem;">투표 처리 중...</div>
            <div style="color: #6c757d; font-size: 0.875rem;">잠시만 기다려주세요</div>
        </div>
    </div>

    <script>
        // 섹션 토글
        function toggleSection(button, sectionName) {
            const card = button.closest('.strategy-card');
            const section = card.querySelector(`[data-section="${sectionName}"]`);
            const isCollapsed = section.classList.contains('collapsed');
            
            if (isCollapsed) {
                section.classList.remove('collapsed');
                button.innerHTML = '<span>접기</span><span>▲</span>';
            } else {
                section.classList.add('collapsed');
                button.innerHTML = '<span>더 보기</span><span>▼</span>';
            }
        }

        // 투표하기
        function voteStrategy(strategyId) {
            if (!confirm('이 전략에 투표하시겠습니까?\n투표 후에는 변경할 수 없습니다.')) {
                return;
            }

            // 로딩 표시
            document.getElementById('loadingOverlay').classList.add('active');

            // 투표 API 호출
            fetch('/battle/vote', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    strategy_id: strategyId
                })
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('loadingOverlay').classList.remove('active');
                
                if (data.success) {
                    alert('투표해주셔서 감사합니다! +10 XP를 획득했습니다.');
                    location.reload();
                } else {
                    alert(data.message || '투표 처리 중 오류가 발생했습니다.');
                }
            })
            .catch(error => {
                document.getElementById('loadingOverlay').classList.remove('active');
                console.error('Error:', error);
                alert('투표 처리 중 오류가 발생했습니다.');
            });
        }

        // 실시간 카운트다운
        function updateCountdown() {
            const deadlineElement = document.getElementById('voteDeadline');
            if (!deadlineElement) return;

            const deadlineText = deadlineElement.textContent;
            // 카운트다운 로직은 필요시 추가
        }

        // 페이지 로드 시 실행
        document.addEventListener('DOMContentLoaded', function() {
            updateCountdown();
            setInterval(updateCountdown, 60000); // 1분마다 업데이트
        });
    </script>
</body>
</html>
