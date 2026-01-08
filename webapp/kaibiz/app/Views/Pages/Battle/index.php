<div class="battle-container">
    <!-- 헤더 -->
    <div class="battle-header text-center mb-5">
        <h1 class="display-4 fw-bold mb-3">
            🤖 <span class="text-primary">AI</span> vs 👨‍💼 <span class="text-success">CEO</span> 경영대결
        </h1>
        <p class="lead text-muted">
            당신은 AI보다 현명한가? 실전 비즈니스 시나리오로 경쟁하세요!
        </p>
    </div>

    <?php if ($currentRound): ?>
        <!-- 현재 라운드 정보 -->
        <div class="current-round-card card shadow-lg mb-5">
            <div class="card-body p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <div class="d-flex align-items-center mb-3">
                            <span class="badge bg-primary fs-6 me-2">Week <?= $currentRound['round_number'] ?></span>
                            <span class="badge bg-info fs-6"><?= htmlspecialchars($currentRound['category']) ?></span>
                        </div>
                        <h2 class="h3 fw-bold mb-3">
                            <?= htmlspecialchars($currentRound['title']) ?>
                        </h2>
                        <p class="text-muted mb-3">
                            <?= nl2br(htmlspecialchars(mb_substr($currentRound['scenario'], 0, 150))) ?>...
                        </p>
                        
                        <!-- 현재 상태 -->
                        <?php if ($currentRound['current_status'] === 'submission'): ?>
                            <div class="alert alert-warning mb-3">
                                <i class="bi bi-clock"></i>
                                <strong>전략 제출 마감:</strong> 
                                <?= date('Y-m-d H:i', strtotime($currentRound['submission_end'])) ?>
                                <span class="ms-2">(남은 시간: <span id="countdown-timer" data-end="<?= strtotime($currentRound['submission_end']) ?>"></span>)</span>
                            </div>
                            <a href="/battle/submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-pencil-square"></i> 전략 제출하기
                            </a>
                        <?php elseif ($currentRound['current_status'] === 'voting'): ?>
                            <div class="alert alert-success mb-3">
                                <i class="bi bi-check2-circle"></i>
                                <strong>투표 진행 중!</strong>
                                투표 마감: <?= date('Y-m-d H:i', strtotime($currentRound['voting_end'])) ?>
                            </div>
                            <a href="/battle/vote" class="btn btn-success btn-lg">
                                <i class="bi bi-hand-thumbs-up"></i> 투표하러 가기
                            </a>
                        <?php else: ?>
                            <div class="alert alert-info mb-3">
                                <i class="bi bi-info-circle"></i>
                                라운드 시작 예정: <?= date('Y-m-d H:i', strtotime($currentRound['submission_start'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- 현재 참가 현황 -->
                        <div class="stats-card bg-light p-4 rounded">
                            <h5 class="fw-bold mb-3">📊 참가 현황</h5>
                            <div class="mb-2">
                                <i class="bi bi-people"></i>
                                <strong>제출:</strong> 
                                <span class="text-primary"><?= $currentRound['total_submissions'] ?? 0 ?>명</span>
                            </div>
                            <div class="mb-2">
                                <i class="bi bi-hand-thumbs-up"></i>
                                <strong>투표:</strong> 
                                <span class="text-success"><?= $currentRound['total_votes'] ?? 0 ?>표</span>
                            </div>
                            <div>
                                <i class="bi bi-gem"></i>
                                <strong>보상:</strong> 
                                <span class="text-warning"><?= $currentRound['xp_reward'] ?> XP + <?= $currentRound['diamond_reward'] ?> 다이아</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php else: ?>
        <!-- 라운드가 없을 때 -->
        <div class="alert alert-info text-center">
            <h4>🚀 곧 새로운 라운드가 시작됩니다!</h4>
            <p>첫 번째 경영대결을 기대해주세요.</p>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- 내 전적 -->
        <?php if ($userStats): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-4">
                            <i class="bi bi-trophy"></i> 내 전적
                        </h5>
                        
                        <div class="text-center mb-4">
                            <div class="rank-badge display-4 mb-2">
                                <?php
                                $tier = $userStats['rank_tier'] ?? 'Bronze';
                                $icons = [
                                    'Bronze' => '🥉',
                                    'Silver' => '🥈',
                                    'Gold' => '🥇',
                                    'Platinum' => '💎',
                                    'Diamond' => '👑',
                                    'Master' => '🌟'
                                ];
                                echo $icons[$tier] ?? '🥉';
                                ?>
                            </div>
                            <h6 class="text-muted"><?= htmlspecialchars($tier) ?> Strategist</h6>
                        </div>
                        
                        <div class="stats-grid">
                            <div class="stat-item mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>총 대결</span>
                                    <strong class="text-primary"><?= $userStats['total_battles'] ?? 0 ?>회</strong>
                                </div>
                            </div>
                            <div class="stat-item mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>승률</span>
                                    <strong class="text-success"><?= number_format($userStats['win_rate'] ?? 0, 1) ?>%</strong>
                                </div>
                            </div>
                            <div class="stat-item mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>연승</span>
                                    <strong class="text-warning"><?= $userStats['current_streak'] ?? 0 ?>회 🔥</strong>
                                </div>
                            </div>
                            <div class="stat-item mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span>순위</span>
                                    <strong class="text-info"><?= $userStats['current_rank'] ?? '-' ?>위</strong>
                                </div>
                            </div>
                        </div>
                        
                        <a href="/battle/my-stats" class="btn btn-outline-primary w-100 mt-3">
                            상세 전적 보기
                        </a>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body text-center">
                        <h5 class="card-title fw-bold mb-4">
                            <i class="bi bi-trophy"></i> 내 전적
                        </h5>
                        <p class="text-muted">아직 참가하지 않으셨습니다.</p>
                        <?php if ($currentUser): ?>
                            <a href="/battle/submit" class="btn btn-primary">첫 전략 제출하기</a>
                        <?php else: ?>
                            <a href="/member/login" class="btn btn-primary">로그인하고 시작하기</a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- 리더보드 TOP 10 -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="card-title fw-bold mb-0">
                            <i class="bi bi-bar-chart"></i> 리더보드 TOP 10
                        </h5>
                        <a href="/battle/leaderboard" class="btn btn-sm btn-outline-secondary">전체 보기</a>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th width="60">순위</th>
                                    <th>CEO</th>
                                    <th class="text-center">승률</th>
                                    <th class="text-center">승리</th>
                                    <th class="text-center">연승</th>
                                    <th class="text-center">총 XP</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($leaderboard)): ?>
                                    <?php foreach (array_slice($leaderboard, 0, 10) as $index => $player): ?>
                                        <tr>
                                            <td class="fw-bold">
                                                <?php
                                                if ($index === 0) echo '🥇';
                                                elseif ($index === 1) echo '🥈';
                                                elseif ($index === 2) echo '🥉';
                                                else echo ($index + 1);
                                                ?>
                                            </td>
                                            <td>
                                                <strong><?= htmlspecialchars($player['username']) ?></strong>
                                                <small class="text-muted d-block"><?= $player['rank_tier'] ?? 'Bronze' ?></small>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge bg-success"><?= number_format($player['win_rate'], 1) ?>%</span>
                                            </td>
                                            <td class="text-center"><?= $player['wins'] ?>승</td>
                                            <td class="text-center">
                                                <?php if ($player['current_streak'] > 0): ?>
                                                    <span class="text-warning"><?= $player['current_streak'] ?>🔥</span>
                                                <?php else: ?>
                                                    -
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-center"><?= number_format($player['total_xp_earned']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">
                                            아직 참가자가 없습니다.
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- 게임 방법 안내 -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-light shadow-sm">
                <div class="card-body">
                    <h4 class="fw-bold mb-4 text-center">🎮 게임 방법</h4>
                    <div class="row">
                        <div class="col-md-3 text-center mb-3">
                            <div class="step-icon mb-3">📋</div>
                            <h6 class="fw-bold">1. 시나리오 확인</h6>
                            <p class="small text-muted">매주 새로운 비즈니스<br>위기 상황 제시</p>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="step-icon mb-3">✍️</div>
                            <h6 class="fw-bold">2. 전략 제출</h6>
                            <p class="small text-muted">나만의 해결 전략을<br>작성하고 제출</p>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="step-icon mb-3">🗳️</div>
                            <h6 class="fw-bold">3. 커뮤니티 투표</h6>
                            <p class="small text-muted">AI vs CEO 전략 중<br>더 나은 것에 투표</p>
                        </div>
                        <div class="col-md-3 text-center mb-3">
                            <div class="step-icon mb-3">🏆</div>
                            <h6 class="fw-bold">4. 보상 획득</h6>
                            <p class="small text-muted">승리 시 XP, 다이아<br>배지 획득</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.battle-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
}

.battle-header {
    padding: 2rem 0;
    border-bottom: 3px solid #e9ecef;
}

.current-round-card {
    border: none;
    border-radius: 1rem;
    overflow: hidden;
}

.current-round-card .card-body {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
}

.current-round-card .badge {
    padding: 0.5rem 1rem;
}

.current-round-card .alert {
    background: rgba(255, 255, 255, 0.2);
    border: 1px solid rgba(255, 255, 255, 0.3);
    color: white;
}

.stats-card {
    background: rgba(255, 255, 255, 0.95) !important;
}

.step-icon {
    font-size: 3rem;
}

.rank-badge {
    font-size: 4rem !important;
}

@media (max-width: 768px) {
    .battle-container {
        padding: 1rem;
    }
    
    .battle-header h1 {
        font-size: 1.5rem;
    }
}
</style>

<script>
// 카운트다운 타이머
function updateCountdown() {
    const timer = document.getElementById('countdown-timer');
    if (!timer) return;
    
    const endTime = parseInt(timer.dataset.end) * 1000;
    const now = Date.now();
    const diff = endTime - now;
    
    if (diff <= 0) {
        timer.textContent = '마감됨';
        return;
    }
    
    const hours = Math.floor(diff / (1000 * 60 * 60));
    const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
    const seconds = Math.floor((diff % (1000 * 60)) / 1000);
    
    timer.textContent = `${hours}시간 ${minutes}분 ${seconds}초`;
}

// 1초마다 업데이트
setInterval(updateCountdown, 1000);
updateCountdown();
</script>
