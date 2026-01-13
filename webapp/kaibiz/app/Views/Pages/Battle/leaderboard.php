<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>리더보드 - AI vs CEO 경영대결</title>
    <link rel="stylesheet" href="/css/app.css">
    <style>
        .battle-leaderboard-page {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }

        .leaderboard-container {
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
            text-align: center;
        }

        .page-header h1 {
            color: #667eea;
            font-size: 2.5rem;
            font-weight: bold;
            margin-bottom: 0.5rem;
        }

        .page-header p {
            color: #6c757d;
            font-size: 1.125rem;
        }

        .leaderboard-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }

        .leaderboard-table {
            width: 100%;
            border-collapse: collapse;
        }

        .leaderboard-table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .leaderboard-table th {
            padding: 1rem;
            text-align: left;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
        }

        .leaderboard-table th:first-child {
            border-radius: 8px 0 0 0;
        }

        .leaderboard-table th:last-child {
            border-radius: 0 8px 0 0;
        }

        .leaderboard-table tbody tr {
            border-bottom: 1px solid #e9ecef;
            transition: all 0.3s;
        }

        .leaderboard-table tbody tr:hover {
            background: #f8f9fa;
        }

        .leaderboard-table tbody tr.top-3 {
            background: linear-gradient(90deg, #fff3cd 0%, #ffffff 100%);
        }

        .leaderboard-table td {
            padding: 1.25rem 1rem;
        }

        .rank-cell {
            text-align: center;
            width: 80px;
        }

        .rank-number {
            font-size: 1.5rem;
            font-weight: bold;
            color: #495057;
        }

        .rank-medal {
            font-size: 2rem;
        }

        .ceo-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .ceo-avatar {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 1.125rem;
        }

        .ceo-details {
            flex: 1;
        }

        .ceo-name {
            font-weight: 600;
            color: #212529;
            margin-bottom: 0.25rem;
        }

        .ceo-level {
            font-size: 0.875rem;
            color: #6c757d;
        }

        .stat-value {
            font-size: 1.125rem;
            font-weight: 600;
            color: #212529;
        }

        .win-rate {
            color: #28a745;
        }

        .win-rate.low {
            color: #dc3545;
        }

        .streak-badge {
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-block;
        }

        .xp-badge {
            background: linear-gradient(135deg, #ffd89b 0%, #19547b 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-block;
        }

        @media (max-width: 768px) {
            .page-header h1 {
                font-size: 1.75rem;
            }

            .leaderboard-table {
                font-size: 0.875rem;
            }

            .leaderboard-table th,
            .leaderboard-table td {
                padding: 0.75rem 0.5rem;
            }

            .ceo-info {
                flex-direction: column;
                align-items: flex-start;
            }

            .ceo-avatar {
                width: 36px;
                height: 36px;
                font-size: 1rem;
            }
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
    </style>
</head>
<body>
    <div class="battle-leaderboard-page">
        <div class="leaderboard-container">
            <!-- 페이지 헤더 -->
            <div class="page-header">
                <h1>🏆 경영대결 리더보드</h1>
                <p>최고의 전략가들과 경쟁하세요!</p>
            </div>

            <!-- 리더보드 -->
            <div class="leaderboard-card">
                <table class="leaderboard-table">
                    <thead>
                        <tr>
                            <th>순위</th>
                            <th>CEO</th>
                            <th class="text-center">승률</th>
                            <th class="text-center">승/패</th>
                            <th class="text-center">연승</th>
                            <th class="text-center">XP</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($leaderboard)): ?>
                        <tr>
                            <td colspan="6" style="text-align: center; padding: 3rem; color: #6c757d;">
                                아직 참가자가 없습니다. 첫 번째 전략가가 되어보세요!
                            </td>
                        </tr>
                        <?php else: ?>
                        <?php foreach ($leaderboard as $index => $user): ?>
                        <tr class="<?php echo $index < 3 ? 'top-3' : ''; ?>">
                            <td class="rank-cell">
                                <?php if ($index === 0): ?>
                                    <span class="rank-medal">🥇</span>
                                <?php elseif ($index === 1): ?>
                                    <span class="rank-medal">🥈</span>
                                <?php elseif ($index === 2): ?>
                                    <span class="rank-medal">🥉</span>
                                <?php else: ?>
                                    <span class="rank-number"><?php echo $index + 1; ?></span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="ceo-info">
                                    <div class="ceo-avatar">
                                        <?php echo mb_substr($user['username'], 0, 1); ?>
                                    </div>
                                    <div class="ceo-details">
                                        <div class="ceo-name">
                                            <?php echo htmlspecialchars($user['username']); ?>
                                        </div>
                                        <div class="ceo-level">
                                            <?php 
                                            $levelTitles = [
                                                'Bronze' => 'Bronze 브론즈',
                                                'Silver' => 'Silver 실버',
                                                'Gold' => 'Gold 골드',
                                                'Platinum' => 'Platinum 플래티넘',
                                                'Diamond' => 'Diamond 다이아',
                                                'Master' => 'Master 마스터',
                                            ];
                                            echo $levelTitles[$user['rank_tier']] ?? $user['rank_tier'];
                                            ?>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <span class="stat-value win-rate <?php echo $user['win_rate'] < 50 ? 'low' : ''; ?>">
                                    <?php echo number_format($user['win_rate'], 1); ?>%
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="stat-value">
                                    <?php echo $user['wins']; ?> / <?php echo $user['losses']; ?>
                                </span>
                            </td>
                            <td class="text-center">
                                <?php if ($user['current_streak'] > 0): ?>
                                <span class="streak-badge">
                                    🔥 <?php echo $user['current_streak']; ?>연승
                                </span>
                                <?php else: ?>
                                <span style="color: #6c757d;">-</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <span class="xp-badge">
                                    <?php echo number_format($user['total_xp_earned']); ?> XP
                                </span>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>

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
