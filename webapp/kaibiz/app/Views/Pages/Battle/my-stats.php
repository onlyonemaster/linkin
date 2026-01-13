<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>내 전적 - AI vs CEO 경영대결</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        .battle-stats-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1rem;
        }

        .stats-header {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .stats-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 2.5rem;
            font-weight: bold;
        }

        .stats-info {
            flex: 1;
        }

        .stats-name {
            font-size: 2rem;
            font-weight: bold;
            color: #212529;
            margin-bottom: 0.5rem;
        }

        .stats-level {
            font-size: 1.25rem;
            color: #667eea;
            margin-bottom: 1rem;
        }

        .stats-rank {
            font-size: 1rem;
            color: #6c757d;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .stat-card-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1rem;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        .stat-icon.purple {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .stat-icon.green {
            background: linear-gradient(135deg, #56ab2f 0%, #a8e063 100%);
        }

        .stat-icon.red {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
        }

        .stat-icon.orange {
            background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
        }

        .stat-title {
            font-size: 0.875rem;
            color: #6c757d;
            text-transform: uppercase;
            font-weight: 600;
        }

        .stat-value {
            font-size: 2.5rem;
            font-weight: bold;
            color: #212529;
        }

        .stat-label {
            font-size: 0.875rem;
            color: #6c757d;
            margin-top: 0.5rem;
        }

        .history-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .history-header {
            font-size: 1.5rem;
            font-weight: bold;
            color: #212529;
            margin-bottom: 1.5rem;
        }

        .history-item {
            border-left: 4px solid #667eea;
            padding-left: 1.5rem;
            margin-bottom: 2rem;
            position: relative;
        }

        .history-item::before {
            content: '';
            position: absolute;
            left: -8px;
            top: 0;
            width: 12px;
            height: 12px;
            background: #667eea;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 0 2px #667eea;
        }

        .history-date {
            font-size: 0.875rem;
            color: #6c757d;
            margin-bottom: 0.5rem;
        }

        .history-title {
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.5rem;
        }

        .history-result {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .history-result.win {
            background: #d4edda;
            color: #155724;
        }

        .history-result.lose {
            background: #f8d7da;
            color: #721c24;
        }

        .back-button {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            margin-top: 2rem;
            transition: all 0.3s;
        }

        .back-button:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        @media (max-width: 768px) {
            .stats-header {
                flex-direction: column;
                text-align: center;
            }

            .stats-avatar {
                width: 80px;
                height: 80px;
                font-size: 2rem;
            }

            .stats-name {
                font-size: 1.5rem;
            }

            .stat-value {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="battle-stats-page">
        <div class="stats-container">
            <!-- 사용자 정보 -->
            <div class="stats-header">
                <div class="stats-avatar">
                    <?php echo mb_substr($stats['username'] ?? '?', 0, 1); ?>
                </div>
                <div class="stats-info">
                    <div class="stats-name">
                        <?php echo htmlspecialchars($stats['username'] ?? ''); ?>
                    </div>
                    <div class="stats-level">
                        <?php 
                        $levelTitles = [
                            'Bronze' => '🥉 Bronze 브론즈',
                            'Silver' => '🥈 Silver 실버',
                            'Gold' => '🥇 Gold 골드',
                            'Platinum' => '💎 Platinum 플래티넘',
                            'Diamond' => '💠 Diamond 다이아',
                            'Master' => '👑 Master 마스터',
                        ];
                        echo $levelTitles[$stats['rank_tier'] ?? 'Bronze'] ?? 'Bronze';
                        ?>
                    </div>
                    <div class="stats-rank">
                        전체 랭킹: <?php echo $stats['current_rank'] ?? '-'; ?>위
                    </div>
                </div>
            </div>

            <!-- 통계 카드들 -->
            <div class="stats-grid">
                <!-- 총 대결 수 -->
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon purple">
                            ⚔️
                        </div>
                        <div class="stat-title">총 대결</div>
                    </div>
                    <div class="stat-value">
                        <?php echo $stats['total_battles'] ?? 0; ?>
                    </div>
                    <div class="stat-label">참여한 경영대결 수</div>
                </div>

                <!-- 승률 -->
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon green">
                            📈
                        </div>
                        <div class="stat-title">승률</div>
                    </div>
                    <div class="stat-value">
                        <?php echo number_format($stats['win_rate'] ?? 0, 1); ?>%
                    </div>
                    <div class="stat-label">
                        <?php echo $stats['wins'] ?? 0; ?>승 <?php echo $stats['losses'] ?? 0; ?>패
                    </div>
                </div>

                <!-- 최고 연승 -->
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon red">
                            🔥
                        </div>
                        <div class="stat-title">최고 연승</div>
                    </div>
                    <div class="stat-value">
                        <?php echo $stats['max_streak'] ?? 0; ?>
                    </div>
                    <div class="stat-label">
                        현재 연승: <?php echo $stats['current_streak'] ?? 0; ?>
                    </div>
                </div>

                <!-- 총 XP -->
                <div class="stat-card">
                    <div class="stat-card-header">
                        <div class="stat-icon orange">
                            ⭐
                        </div>
                        <div class="stat-title">총 XP</div>
                    </div>
                    <div class="stat-value">
                        <?php echo number_format($stats['total_xp_earned'] ?? 0); ?>
                    </div>
                    <div class="stat-label">획득한 경험치</div>
                </div>
            </div>

            <!-- 대결 이력 -->
            <div class="history-card">
                <div class="history-header">
                    📜 대결 이력
                </div>

                <?php if (empty($history)): ?>
                <div style="text-align: center; padding: 3rem; color: #6c757d;">
                    아직 참여한 대결이 없습니다.<br>
                    첫 번째 전략을 제출해보세요!
                </div>
                <?php else: ?>
                <?php foreach ($history as $item): ?>
                <div class="history-item">
                    <div class="history-date">
                        <?php echo date('Y년 m월 d일', strtotime($item['date'] ?? 'now')); ?>
                    </div>
                    <div class="history-title">
                        <?php echo htmlspecialchars($item['title'] ?? ''); ?>
                    </div>
                    <div style="margin-top: 0.5rem;">
                        <span class="history-result <?php echo $item['result'] === 'win' ? 'win' : 'lose'; ?>">
                            <?php echo $item['result'] === 'win' ? '✅ 승리' : '❌ 패배'; ?>
                        </span>
                        <span style="margin-left: 1rem; color: #6c757d; font-size: 0.875rem;">
                            득표율: <?php echo number_format($item['vote_percentage'] ?? 0, 1); ?>%
                        </span>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php endif; ?>

                <div style="text-align: center;">
                    <a href="/battle" class="back-button">
                        ← 메인으로 돌아가기
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
