-- ============================================
-- AI vs CEO 경영대결 시스템
-- 데이터베이스 마이그레이션
-- ============================================
-- 작성: 아리 (AI Developer)
-- 날짜: 2026-01-08
-- 버전: 1.0
-- ============================================

USE kaibizdb;

-- ============================================
-- 1. battle_seasons (시즌)
-- ============================================
CREATE TABLE IF NOT EXISTS battle_seasons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL COMMENT '시즌 이름',
    description TEXT COMMENT '시즌 설명',
    start_date DATE NOT NULL COMMENT '시작일',
    end_date DATE NOT NULL COMMENT '종료일',
    status ENUM('upcoming', 'active', 'completed') DEFAULT 'upcoming' COMMENT '상태',
    total_rounds INT DEFAULT 12 COMMENT '총 라운드 수',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_status (status),
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='대결 시즌';

-- ============================================
-- 2. battle_rounds (라운드/주차)
-- ============================================
CREATE TABLE IF NOT EXISTS battle_rounds (
    id INT PRIMARY KEY AUTO_INCREMENT,
    season_id INT NOT NULL COMMENT '시즌 ID',
    round_number INT NOT NULL COMMENT '라운드 번호',
    title VARCHAR(200) NOT NULL COMMENT '라운드 제목',
    category VARCHAR(50) NOT NULL COMMENT '카테고리 (위기관리, 성장전략 등)',
    scenario TEXT NOT NULL COMMENT '시나리오 설명',
    scenario_details JSON COMMENT '시나리오 상세 정보',
    
    -- 일정
    submission_start DATETIME NOT NULL COMMENT '전략 제출 시작',
    submission_end DATETIME NOT NULL COMMENT '전략 제출 마감',
    voting_start DATETIME NOT NULL COMMENT '투표 시작',
    voting_end DATETIME NOT NULL COMMENT '투표 마감',
    result_announced_at DATETIME COMMENT '결과 발표 시간',
    
    -- 보상
    xp_reward INT DEFAULT 500 COMMENT 'XP 보상',
    diamond_reward INT DEFAULT 20 COMMENT '다이아 보상',
    badge_code VARCHAR(50) COMMENT '배지 코드',
    
    -- 상태
    status ENUM('upcoming', 'submission', 'voting', 'completed') DEFAULT 'upcoming' COMMENT '진행 상태',
    
    -- 특별 라운드
    is_special BOOLEAN DEFAULT FALSE COMMENT '특별 라운드 여부',
    special_type VARCHAR(50) COMMENT '특별 라운드 유형',
    
    -- 통계
    total_submissions INT DEFAULT 0 COMMENT '총 제출 수',
    total_votes INT DEFAULT 0 COMMENT '총 투표 수',
    ai_votes INT DEFAULT 0 COMMENT 'AI 득표 수',
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_season (season_id),
    INDEX idx_status (status),
    INDEX idx_submission_dates (submission_start, submission_end),
    INDEX idx_voting_dates (voting_start, voting_end),
    FOREIGN KEY (season_id) REFERENCES battle_seasons(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='대결 라운드';

-- ============================================
-- 3. battle_strategies (전략 제출)
-- ============================================
CREATE TABLE IF NOT EXISTS battle_strategies (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    round_id INT NOT NULL COMMENT '라운드 ID',
    user_id BIGINT UNSIGNED COMMENT '사용자 ID (AI는 NULL)',
    
    -- 전략 내용
    title VARCHAR(200) NOT NULL COMMENT '전략 제목',
    immediate_action TEXT COMMENT '즉각 조치 (1주일)',
    short_term_strategy TEXT COMMENT '단기 전략 (1개월)',
    mid_term_strategy TEXT COMMENT '중기 전략 (3개월)',
    expected_results TEXT COMMENT '예상 결과',
    risk_management TEXT COMMENT '리스크 관리',
    
    -- 메타 정보
    is_ai_strategy BOOLEAN DEFAULT FALSE COMMENT 'AI 전략 여부',
    strategy_style ENUM('aggressive', 'balanced', 'conservative') COMMENT '전략 스타일',
    word_count INT COMMENT '글자 수',
    
    -- AI 분석 (제출 시 자동 분석)
    ai_score_feasibility INT COMMENT 'AI 점수: 실현가능성',
    ai_score_specificity INT COMMENT 'AI 점수: 구체성',
    ai_score_creativity INT COMMENT 'AI 점수: 창의성',
    ai_score_risk_management INT COMMENT 'AI 점수: 리스크관리',
    ai_feedback TEXT COMMENT 'AI 피드백',
    
    -- 통계
    votes INT DEFAULT 0 COMMENT '득표 수',
    views INT DEFAULT 0 COMMENT '조회 수',
    comments_count INT DEFAULT 0 COMMENT '댓글 수',
    share_count INT DEFAULT 0 COMMENT '공유 수',
    
    -- 상태
    status ENUM('draft', 'submitted', 'published') DEFAULT 'draft' COMMENT '상태',
    submitted_at DATETIME COMMENT '제출 시간',
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_round (round_id),
    INDEX idx_user (user_id),
    INDEX idx_is_ai (is_ai_strategy),
    INDEX idx_status (status),
    INDEX idx_votes (votes DESC),
    FULLTEXT idx_content (title, immediate_action, short_term_strategy),
    FOREIGN KEY (round_id) REFERENCES battle_rounds(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='전략 제출';

-- ============================================
-- 4. battle_votes (투표)
-- ============================================
CREATE TABLE IF NOT EXISTS battle_votes (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    round_id INT NOT NULL COMMENT '라운드 ID',
    voter_user_id BIGINT UNSIGNED NOT NULL COMMENT '투표자 ID',
    strategy_id BIGINT NOT NULL COMMENT '전략 ID',
    
    -- 투표 정보
    vote_type ENUM('ai', 'human', 'neutral') NOT NULL COMMENT '투표 유형',
    vote_weight DECIMAL(3,2) DEFAULT 1.00 COMMENT '투표 가중치',
    
    -- 피드백 (선택)
    comment TEXT COMMENT '댓글',
    rating_feasibility INT COMMENT '평가: 실현가능성',
    rating_creativity INT COMMENT '평가: 창의성',
    rating_clarity INT COMMENT '평가: 명확성',
    
    voted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_vote (round_id, voter_user_id),
    INDEX idx_round (round_id),
    INDEX idx_voter (voter_user_id),
    INDEX idx_strategy (strategy_id),
    FOREIGN KEY (round_id) REFERENCES battle_rounds(id) ON DELETE CASCADE,
    FOREIGN KEY (voter_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (strategy_id) REFERENCES battle_strategies(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='투표';

-- ============================================
-- 5. battle_results (대결 결과)
-- ============================================
CREATE TABLE IF NOT EXISTS battle_results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    round_id INT NOT NULL UNIQUE COMMENT '라운드 ID',
    
    -- AI 전략
    ai_strategy_id BIGINT NOT NULL COMMENT 'AI 전략 ID',
    ai_votes INT DEFAULT 0 COMMENT 'AI 득표',
    ai_vote_percentage DECIMAL(5,2) COMMENT 'AI 득표율',
    
    -- 인간 승자 (최다 득표 CEO)
    winner_strategy_id BIGINT COMMENT '승자 전략 ID',
    winner_user_id BIGINT UNSIGNED COMMENT '승자 사용자 ID',
    winner_votes INT DEFAULT 0 COMMENT '승자 득표',
    winner_vote_percentage DECIMAL(5,2) COMMENT '승자 득표율',
    
    -- 결과
    total_votes INT DEFAULT 0 COMMENT '총 투표 수',
    result ENUM('ai_win', 'human_win', 'tie') NOT NULL COMMENT '승부 결과',
    
    -- 통계
    total_participants INT DEFAULT 0 COMMENT '총 참가자',
    voter_count INT DEFAULT 0 COMMENT '투표자 수',
    comment_count INT DEFAULT 0 COMMENT '댓글 수',
    
    -- 인사이트
    popular_strategy_style VARCHAR(50) COMMENT '인기 전략 스타일',
    average_word_count INT COMMENT '평균 글자 수',
    key_success_factors JSON COMMENT '성공 요인',
    
    announced_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_round (round_id),
    INDEX idx_result (result),
    FOREIGN KEY (round_id) REFERENCES battle_rounds(id) ON DELETE CASCADE,
    FOREIGN KEY (ai_strategy_id) REFERENCES battle_strategies(id),
    FOREIGN KEY (winner_strategy_id) REFERENCES battle_strategies(id),
    FOREIGN KEY (winner_user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='대결 결과';

-- ============================================
-- 6. battle_user_stats (사용자 전적)
-- ============================================
CREATE TABLE IF NOT EXISTS battle_user_stats (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL UNIQUE COMMENT '사용자 ID',
    season_id INT COMMENT '시즌 ID',
    
    -- 전적
    total_battles INT DEFAULT 0 COMMENT '총 대결 수',
    wins INT DEFAULT 0 COMMENT '승리',
    losses INT DEFAULT 0 COMMENT '패배',
    ties INT DEFAULT 0 COMMENT '무승부',
    win_rate DECIMAL(5,2) DEFAULT 0.00 COMMENT '승률',
    
    -- 연속 기록
    current_streak INT DEFAULT 0 COMMENT '현재 연승',
    best_streak INT DEFAULT 0 COMMENT '최고 연승',
    
    -- 득표
    total_votes INT DEFAULT 0 COMMENT '총 득표',
    best_vote_count INT DEFAULT 0 COMMENT '최고 득표',
    best_vote_percentage DECIMAL(5,2) DEFAULT 0.00 COMMENT '최고 득표율',
    average_vote_percentage DECIMAL(5,2) DEFAULT 0.00 COMMENT '평균 득표율',
    
    -- 카테고리별 승률
    category_stats JSON COMMENT '카테고리별 통계',
    
    -- 전략 스타일
    preferred_style VARCHAR(50) COMMENT '선호 스타일',
    style_distribution JSON COMMENT '스타일 분포',
    
    -- 랭킹
    current_rank INT COMMENT '현재 순위',
    best_rank INT COMMENT '최고 순위',
    rank_tier VARCHAR(20) COMMENT '등급 (Bronze, Silver 등)',
    
    -- 보상 누적
    total_xp_earned INT DEFAULT 0 COMMENT '총 획득 XP',
    total_diamonds_earned INT DEFAULT 0 COMMENT '총 획득 다이아',
    badges_earned JSON COMMENT '획득 배지',
    
    -- 활동
    total_comments INT DEFAULT 0 COMMENT '총 댓글 수',
    total_votes_given INT DEFAULT 0 COMMENT '총 투표 수',
    
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_user (user_id),
    INDEX idx_season (season_id),
    INDEX idx_win_rate (win_rate DESC),
    INDEX idx_rank (current_rank),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (season_id) REFERENCES battle_seasons(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='사용자 전적';

-- ============================================
-- 7. battle_comments (댓글)
-- ============================================
CREATE TABLE IF NOT EXISTS battle_comments (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    strategy_id BIGINT NOT NULL COMMENT '전략 ID',
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    parent_id BIGINT COMMENT '부모 댓글 ID',
    
    content TEXT NOT NULL COMMENT '댓글 내용',
    
    -- 평가
    is_helpful BOOLEAN DEFAULT FALSE COMMENT '유용함 여부',
    helpful_count INT DEFAULT 0 COMMENT '유용함 수',
    
    -- 상태
    status ENUM('active', 'deleted') DEFAULT 'active' COMMENT '상태',
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_strategy (strategy_id),
    INDEX idx_user (user_id),
    INDEX idx_parent (parent_id),
    INDEX idx_helpful (helpful_count DESC),
    FOREIGN KEY (strategy_id) REFERENCES battle_strategies(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES battle_comments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='댓글';

-- ============================================
-- 뷰(View) 생성
-- ============================================

-- 1. 현재 라운드 정보
CREATE OR REPLACE VIEW view_current_round AS
SELECT 
    r.*,
    s.name as season_name,
    CASE 
        WHEN NOW() < r.submission_start THEN 'upcoming'
        WHEN NOW() BETWEEN r.submission_start AND r.submission_end THEN 'submission'
        WHEN NOW() BETWEEN r.voting_start AND r.voting_end THEN 'voting'
        ELSE 'completed'
    END as current_status,
    TIMESTAMPDIFF(SECOND, NOW(), r.submission_end) as submission_time_left,
    TIMESTAMPDIFF(SECOND, NOW(), r.voting_end) as voting_time_left
FROM battle_rounds r
JOIN battle_seasons s ON r.season_id = s.id
WHERE r.status != 'completed'
ORDER BY r.round_number ASC
LIMIT 1;

-- 2. 리더보드
CREATE OR REPLACE VIEW view_battle_leaderboard AS
SELECT 
    u.id,
    u.username,
    -- u.avatar_url,
    s.total_battles,
    s.wins,
    s.losses,
    s.win_rate,
    s.current_streak,
    s.total_votes,
    s.average_vote_percentage,
    s.current_rank,
    s.rank_tier,
    s.total_xp_earned,
    RANK() OVER (ORDER BY s.win_rate DESC, s.wins DESC, s.total_votes DESC) as calculated_rank
FROM battle_user_stats s
JOIN users u ON s.user_id = u.id
WHERE s.total_battles >= 1
ORDER BY calculated_rank ASC;

-- 3. 라운드 상세 통계
CREATE OR REPLACE VIEW view_round_stats AS
SELECT 
    r.id as round_id,
    r.title,
    r.category,
    r.status,
    COUNT(DISTINCT st.id) as total_strategies,
    COUNT(DISTINCT CASE WHEN st.is_ai_strategy = 0 THEN st.id END) as human_strategies,
    COUNT(DISTINCT v.id) as total_votes,
    AVG(st.word_count) as avg_word_count,
    MAX(st.votes) as max_votes,
    res.result,
    res.winner_user_id
FROM battle_rounds r
LEFT JOIN battle_strategies st ON r.id = st.round_id
LEFT JOIN battle_votes v ON r.id = v.round_id
LEFT JOIN battle_results res ON r.id = res.round_id
GROUP BY r.id;

-- ============================================
-- 트리거(Trigger) 생성
-- ============================================

-- 1. 전략 제출 시 통계 업데이트
DELIMITER //

DROP TRIGGER IF EXISTS after_strategy_submit//

CREATE TRIGGER after_strategy_submit
AFTER INSERT ON battle_strategies
FOR EACH ROW
BEGIN
    IF NEW.status = 'submitted' OR NEW.status = 'published' THEN
        -- 라운드 통계 업데이트
        UPDATE battle_rounds 
        SET total_submissions = total_submissions + 1
        WHERE id = NEW.round_id;
        
        -- 사용자 전적 업데이트 (AI 제외)
        IF NEW.user_id IS NOT NULL THEN
            INSERT INTO battle_user_stats (user_id, total_battles)
            VALUES (NEW.user_id, 1)
            ON DUPLICATE KEY UPDATE total_battles = total_battles + 1;
        END IF;
    END IF;
END//

DELIMITER ;

-- 2. 투표 시 득표수 업데이트
DELIMITER //

DROP TRIGGER IF EXISTS after_vote_cast//

CREATE TRIGGER after_vote_cast
AFTER INSERT ON battle_votes
FOR EACH ROW
BEGIN
    -- 전략 득표수 업데이트
    UPDATE battle_strategies
    SET votes = votes + NEW.vote_weight
    WHERE id = NEW.strategy_id;
    
    -- 라운드 투표 통계 업데이트
    UPDATE battle_rounds
    SET total_votes = total_votes + 1,
        ai_votes = CASE 
            WHEN NEW.vote_type = 'ai' THEN ai_votes + 1 
            ELSE ai_votes 
        END
    WHERE id = NEW.round_id;
END//

DELIMITER ;

-- 3. 결과 발표 시 사용자 전적 업데이트
DELIMITER //

DROP TRIGGER IF EXISTS after_result_announcement//

CREATE TRIGGER after_result_announcement
AFTER INSERT ON battle_results
FOR EACH ROW
BEGIN
    -- 승자 통계 업데이트
    IF NEW.winner_user_id IS NOT NULL THEN
        UPDATE battle_user_stats
        SET 
            wins = wins + 1,
            win_rate = (wins * 100.0 / total_battles),
            current_streak = current_streak + 1,
            best_streak = GREATEST(best_streak, current_streak + 1),
            best_vote_count = GREATEST(best_vote_count, NEW.winner_votes),
            best_vote_percentage = GREATEST(best_vote_percentage, NEW.winner_vote_percentage),
            total_votes = total_votes + NEW.winner_votes,
            total_xp_earned = total_xp_earned + (SELECT xp_reward FROM battle_rounds WHERE id = NEW.round_id),
            total_diamonds_earned = total_diamonds_earned + (SELECT diamond_reward FROM battle_rounds WHERE id = NEW.round_id)
        WHERE user_id = NEW.winner_user_id;
    END IF;
    
    -- 패자들 스트릭 초기화 (AI 제외)
    UPDATE battle_user_stats s
    JOIN battle_strategies st ON s.user_id = st.user_id
    SET s.current_streak = 0,
        s.losses = s.losses + 1,
        s.win_rate = (s.wins * 100.0 / s.total_battles)
    WHERE st.round_id = NEW.round_id 
      AND st.user_id != NEW.winner_user_id
      AND st.is_ai_strategy = FALSE;
END//

DELIMITER ;

-- ============================================
-- 초기 데이터 삽입
-- ============================================

-- 시즌 1 생성
INSERT INTO battle_seasons (name, description, start_date, end_date, status) VALUES
('시즌 1: 위기를 기회로', 'K-AIBA 첫 시즌! CEO들의 위기 대응 능력을 테스트합니다.', '2026-01-13', '2026-04-06', 'active')
ON DUPLICATE KEY UPDATE name = name;

-- Week 1 라운드 생성
INSERT INTO battle_rounds (
    season_id, round_number, title, category, scenario, 
    scenario_details,
    submission_start, submission_end, 
    voting_start, voting_end,
    xp_reward, diamond_reward, status
) VALUES (
    1, 1, '핵심 인력 이탈 위기', '위기 관리',
    '당신은 AI 소프트웨어 스타트업의 CEO입니다. 회사는 시리즈 A 투자를 받은 지 6개월이 지났으며, 현재 직원 15명, 런웨이는 8개월 남았습니다.

주요 문제:
1. 핵심 개발자 2명이 경쟁사로 이직했습니다
2. 주요 고객사가 계약 해지를 통보했습니다
3. 캐시플로우가 예상보다 빠르게 감소하고 있습니다

이 위기를 극복하기 위한 당신의 3개월 전략은?',
    JSON_OBJECT(
        'company_size', 15,
        'runway_months', 8,
        'monthly_revenue', 50000,
        'monthly_burn', 80000,
        'cash_balance', 640000,
        'problems', JSON_ARRAY('핵심 개발자 2명 이직', '주요 고객사 계약 해지', '캐시플로우 악화')
    ),
    '2026-01-13 09:00:00', '2026-01-17 18:00:00',
    '2026-01-18 09:00:00', '2026-01-20 23:59:59',
    500, 20, 'upcoming'
)
ON DUPLICATE KEY UPDATE title = title;

-- ============================================
-- 완료 메시지
-- ============================================
SELECT '✅ AI vs CEO 경영대결 데이터베이스 마이그레이션 완료!' as message;
SELECT '- 7개 테이블 생성' as status;
SELECT '- 3개 뷰 생성' as status;
SELECT '- 3개 트리거 생성' as status;
SELECT '- 시즌 1, Week 1 라운드 생성' as status;
