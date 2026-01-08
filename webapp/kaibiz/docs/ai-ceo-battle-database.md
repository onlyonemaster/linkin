# 🗄️ AI vs CEO 경영대결 - 데이터베이스 스키마

## 📋 테이블 구조 (7개)

---

## 1. battle_seasons (시즌)

### 설명
대결 시즌을 관리하는 테이블 (시즌 1, 시즌 2...)

### 구조
```sql
CREATE TABLE battle_seasons (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    status ENUM('upcoming', 'active', 'completed') DEFAULT 'upcoming',
    total_rounds INT DEFAULT 12,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_status (status),
    INDEX idx_dates (start_date, end_date)
);
```

### 초기 데이터
```sql
INSERT INTO battle_seasons (name, description, start_date, end_date, status) VALUES
('시즌 1: 위기를 기회로', '첫 시즌! CEO들의 위기 대응 능력을 테스트합니다.', '2026-01-06', '2026-03-30', 'active');
```

---

## 2. battle_rounds (라운드/주차)

### 설명
각 주차별 대결 정보

### 구조
```sql
CREATE TABLE battle_rounds (
    id INT PRIMARY KEY AUTO_INCREMENT,
    season_id INT NOT NULL,
    round_number INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    category VARCHAR(50) NOT NULL,
    scenario TEXT NOT NULL,
    scenario_details JSON,
    
    -- 일정
    submission_start DATETIME NOT NULL,
    submission_end DATETIME NOT NULL,
    voting_start DATETIME NOT NULL,
    voting_end DATETIME NOT NULL,
    result_announced_at DATETIME,
    
    -- 보상
    xp_reward INT DEFAULT 500,
    diamond_reward INT DEFAULT 20,
    badge_code VARCHAR(50),
    
    -- 상태
    status ENUM('upcoming', 'submission', 'voting', 'completed') DEFAULT 'upcoming',
    
    -- 특별 라운드
    is_special BOOLEAN DEFAULT FALSE,
    special_type VARCHAR(50),
    
    -- 통계
    total_submissions INT DEFAULT 0,
    total_votes INT DEFAULT 0,
    ai_votes INT DEFAULT 0,
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_season (season_id),
    INDEX idx_status (status),
    INDEX idx_submission_dates (submission_start, submission_end),
    INDEX idx_voting_dates (voting_start, voting_end),
    FOREIGN KEY (season_id) REFERENCES battle_seasons(id) ON DELETE CASCADE
);
```

### 예시 데이터
```sql
INSERT INTO battle_rounds (
    season_id, round_number, title, category, scenario, 
    scenario_details,
    submission_start, submission_end, 
    voting_start, voting_end,
    xp_reward, diamond_reward, badge_code, status
) VALUES (
    1, 1, '핵심 인력 이탈 위기', '위기 관리',
    '당신은 AI 소프트웨어 스타트업의 CEO입니다. 회사는 시리즈 A 투자를 받은 지 6개월이 지났으며...',
    JSON_OBJECT(
        'company_size', 15,
        'runway_months', 8,
        'monthly_revenue', 50000,
        'monthly_burn', 80000,
        'problems', JSON_ARRAY('핵심 개발자 2명 이직', '주요 고객사 계약 해지', '캐시플로우 악화')
    ),
    '2026-01-06 09:00:00', '2026-01-10 18:00:00',
    '2026-01-11 09:00:00', '2026-01-13 23:59:59',
    500, 20, 'first_battle_win', 'submission'
);
```

---

## 3. battle_strategies (전략 제출)

### 설명
CEO들이 제출한 전략과 AI 전략

### 구조
```sql
CREATE TABLE battle_strategies (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    round_id INT NOT NULL,
    user_id BIGINT,
    
    -- 전략 내용
    title VARCHAR(200) NOT NULL,
    immediate_action TEXT,
    short_term_strategy TEXT,
    mid_term_strategy TEXT,
    expected_results TEXT,
    risk_management TEXT,
    
    -- 메타 정보
    is_ai_strategy BOOLEAN DEFAULT FALSE,
    strategy_style ENUM('aggressive', 'balanced', 'conservative'),
    word_count INT,
    
    -- AI 분석 (제출 시 자동 분석)
    ai_score_feasibility INT,
    ai_score_specificity INT,
    ai_score_creativity INT,
    ai_score_risk_management INT,
    ai_feedback TEXT,
    
    -- 통계
    votes INT DEFAULT 0,
    views INT DEFAULT 0,
    comments_count INT DEFAULT 0,
    share_count INT DEFAULT 0,
    
    -- 상태
    status ENUM('draft', 'submitted', 'published') DEFAULT 'draft',
    submitted_at DATETIME,
    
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
);
```

---

## 4. battle_votes (투표)

### 설명
CEO들의 투표 기록

### 구조
```sql
CREATE TABLE battle_votes (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    round_id INT NOT NULL,
    voter_user_id BIGINT NOT NULL,
    strategy_id BIGINT NOT NULL,
    
    -- 투표 정보
    vote_type ENUM('ai', 'human', 'neutral') NOT NULL,
    vote_weight DECIMAL(3,2) DEFAULT 1.00,
    
    -- 피드백 (선택)
    comment TEXT,
    rating_feasibility INT,
    rating_creativity INT,
    rating_clarity INT,
    
    voted_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_vote (round_id, voter_user_id),
    INDEX idx_round (round_id),
    INDEX idx_voter (voter_user_id),
    INDEX idx_strategy (strategy_id),
    FOREIGN KEY (round_id) REFERENCES battle_rounds(id) ON DELETE CASCADE,
    FOREIGN KEY (voter_user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (strategy_id) REFERENCES battle_strategies(id) ON DELETE CASCADE
);
```

---

## 5. battle_results (대결 결과)

### 설명
각 라운드의 최종 결과

### 구조
```sql
CREATE TABLE battle_results (
    id INT PRIMARY KEY AUTO_INCREMENT,
    round_id INT NOT NULL UNIQUE,
    
    -- AI 전략
    ai_strategy_id BIGINT NOT NULL,
    ai_votes INT DEFAULT 0,
    ai_vote_percentage DECIMAL(5,2),
    
    -- 인간 승자 (최다 득표 CEO)
    winner_strategy_id BIGINT,
    winner_user_id BIGINT,
    winner_votes INT DEFAULT 0,
    winner_vote_percentage DECIMAL(5,2),
    
    -- 결과
    total_votes INT DEFAULT 0,
    result ENUM('ai_win', 'human_win', 'tie') NOT NULL,
    
    -- 통계
    total_participants INT DEFAULT 0,
    voter_count INT DEFAULT 0,
    comment_count INT DEFAULT 0,
    
    -- 인사이트
    popular_strategy_style VARCHAR(50),
    average_word_count INT,
    key_success_factors JSON,
    
    announced_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_round (round_id),
    INDEX idx_result (result),
    FOREIGN KEY (round_id) REFERENCES battle_rounds(id) ON DELETE CASCADE,
    FOREIGN KEY (ai_strategy_id) REFERENCES battle_strategies(id),
    FOREIGN KEY (winner_strategy_id) REFERENCES battle_strategies(id),
    FOREIGN KEY (winner_user_id) REFERENCES users(id)
);
```

---

## 6. battle_user_stats (사용자 전적)

### 설명
각 CEO의 누적 전적 및 통계

### 구조
```sql
CREATE TABLE battle_user_stats (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL UNIQUE,
    season_id INT,
    
    -- 전적
    total_battles INT DEFAULT 0,
    wins INT DEFAULT 0,
    losses INT DEFAULT 0,
    ties INT DEFAULT 0,
    win_rate DECIMAL(5,2) DEFAULT 0.00,
    
    -- 연속 기록
    current_streak INT DEFAULT 0,
    best_streak INT DEFAULT 0,
    
    -- 득표
    total_votes INT DEFAULT 0,
    best_vote_count INT DEFAULT 0,
    best_vote_percentage DECIMAL(5,2) DEFAULT 0.00,
    average_vote_percentage DECIMAL(5,2) DEFAULT 0.00,
    
    -- 카테고리별 승률
    category_stats JSON,
    
    -- 전략 스타일
    preferred_style VARCHAR(50),
    style_distribution JSON,
    
    -- 랭킹
    current_rank INT,
    best_rank INT,
    rank_tier VARCHAR(20),
    
    -- 보상 누적
    total_xp_earned INT DEFAULT 0,
    total_diamonds_earned INT DEFAULT 0,
    badges_earned JSON,
    
    -- 활동
    total_comments INT DEFAULT 0,
    total_votes_given INT DEFAULT 0,
    
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_user (user_id),
    INDEX idx_season (season_id),
    INDEX idx_win_rate (win_rate DESC),
    INDEX idx_rank (current_rank),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (season_id) REFERENCES battle_seasons(id)
);
```

---

## 7. battle_comments (댓글)

### 설명
전략에 대한 댓글

### 구조
```sql
CREATE TABLE battle_comments (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    strategy_id BIGINT NOT NULL,
    user_id BIGINT NOT NULL,
    parent_id BIGINT,
    
    content TEXT NOT NULL,
    
    -- 평가
    is_helpful BOOLEAN DEFAULT FALSE,
    helpful_count INT DEFAULT 0,
    
    -- 상태
    status ENUM('active', 'deleted') DEFAULT 'active',
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_strategy (strategy_id),
    INDEX idx_user (user_id),
    INDEX idx_parent (parent_id),
    INDEX idx_helpful (helpful_count DESC),
    FOREIGN KEY (strategy_id) REFERENCES battle_strategies(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES battle_comments(id) ON DELETE CASCADE
);
```

---

## 📊 뷰 (View) 생성

### 1. 현재 라운드 정보
```sql
CREATE VIEW view_current_round AS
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
```

### 2. 리더보드
```sql
CREATE VIEW view_battle_leaderboard AS
SELECT 
    u.id,
    u.username,
    u.avatar_url,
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
WHERE s.total_battles >= 3
ORDER BY calculated_rank ASC;
```

### 3. 라운드 상세 통계
```sql
CREATE VIEW view_round_stats AS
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
```

---

## 🔧 인덱스 최적화

```sql
-- 성능 향상을 위한 복합 인덱스
CREATE INDEX idx_round_user ON battle_strategies(round_id, user_id);
CREATE INDEX idx_round_votes ON battle_strategies(round_id, votes DESC);
CREATE INDEX idx_user_stats ON battle_user_stats(user_id, season_id);

-- 풀텍스트 검색 인덱스
CREATE FULLTEXT INDEX idx_strategy_search ON battle_strategies(title, immediate_action, short_term_strategy);
```

---

## 🔄 트리거 (Trigger)

### 1. 전략 제출 시 통계 업데이트
```sql
DELIMITER //

CREATE TRIGGER after_strategy_submit
AFTER INSERT ON battle_strategies
FOR EACH ROW
BEGIN
    IF NEW.status = 'submitted' THEN
        -- 라운드 통계 업데이트
        UPDATE battle_rounds 
        SET total_submissions = total_submissions + 1
        WHERE id = NEW.round_id;
        
        -- 사용자 전적 업데이트
        INSERT INTO battle_user_stats (user_id, total_battles)
        VALUES (NEW.user_id, 1)
        ON DUPLICATE KEY UPDATE total_battles = total_battles + 1;
    END IF;
END//

DELIMITER ;
```

### 2. 투표 시 득표수 업데이트
```sql
DELIMITER //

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
```

### 3. 결과 발표 시 사용자 전적 업데이트
```sql
DELIMITER //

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
    
    -- 패자들 스트릭 초기화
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
```

---

## 📊 초기 설정 데이터

### 시즌 1 라운드 생성
```sql
-- Week 1
INSERT INTO battle_rounds (season_id, round_number, title, category, scenario, submission_start, submission_end, voting_start, voting_end) VALUES
(1, 1, '핵심 인력 이탈 위기', '위기 관리', 
'당신은 AI 소프트웨어 스타트업의 CEO입니다...', 
'2026-01-06 09:00:00', '2026-01-10 18:00:00', '2026-01-11 09:00:00', '2026-01-13 23:59:59');

-- Week 2
INSERT INTO battle_rounds (season_id, round_number, title, category, scenario, submission_start, submission_end, voting_start, voting_end) VALUES
(1, 2, '시리즈 A 투자 유치', '성장 전략',
'런웨이 6개월 남았습니다. 시리즈 A 투자를 성공시켜야 합니다...',
'2026-01-13 09:00:00', '2026-01-17 18:00:00', '2026-01-18 09:00:00', '2026-01-20 23:59:59');

-- Week 3
INSERT INTO battle_rounds (season_id, round_number, title, category, scenario, submission_start, submission_end, voting_start, voting_end) VALUES
(1, 3, '제한된 예산 마케팅', '마케팅',
'마케팅 예산이 월 $5,000뿐입니다. 최대 효과를 내야 합니다...',
'2026-01-20 09:00:00', '2026-01-24 18:00:00', '2026-01-25 09:00:00', '2026-01-27 23:59:59');
```

---

## 🔍 주요 쿼리 예시

### 1. 현재 진행 중인 라운드 조회
```sql
SELECT * FROM view_current_round;
```

### 2. 리더보드 TOP 10
```sql
SELECT * FROM view_battle_leaderboard LIMIT 10;
```

### 3. 특정 라운드의 모든 전략 조회 (득표순)
```sql
SELECT 
    s.*,
    u.username,
    u.avatar_url,
    COUNT(DISTINCT c.id) as comment_count
FROM battle_strategies s
LEFT JOIN users u ON s.user_id = u.id
LEFT JOIN battle_comments c ON s.id = c.strategy_id
WHERE s.round_id = 1 
  AND s.status = 'published'
GROUP BY s.id
ORDER BY s.votes DESC, s.created_at ASC;
```

### 4. 사용자의 전체 전적 조회
```sql
SELECT 
    s.*,
    (SELECT COUNT(*) FROM battle_strategies WHERE user_id = s.user_id AND status = 'submitted') as total_submissions,
    (SELECT AVG(votes) FROM battle_strategies WHERE user_id = s.user_id) as avg_votes
FROM battle_user_stats s
WHERE s.user_id = 123;
```

### 5. 카테고리별 승률 분석
```sql
SELECT 
    r.category,
    COUNT(*) as total_rounds,
    SUM(CASE WHEN res.result = 'ai_win' THEN 1 ELSE 0 END) as ai_wins,
    SUM(CASE WHEN res.result = 'human_win' THEN 1 ELSE 0 END) as human_wins,
    ROUND(SUM(CASE WHEN res.result = 'ai_win' THEN 1 ELSE 0 END) * 100.0 / COUNT(*), 2) as ai_win_rate
FROM battle_rounds r
LEFT JOIN battle_results res ON r.id = res.round_id
WHERE r.status = 'completed'
GROUP BY r.category
ORDER BY ai_win_rate DESC;
```

---

## 🚀 마이그레이션 스크립트

```bash
# 마이그레이션 실행
cd /var/www/webapp/kaibiz
mysql -u root -p kaibizdb < database/migrations/battle_system.sql
```

---

## 📝 데이터 예시

### 완성된 라운드 데이터 예시
```json
{
  "round": {
    "id": 1,
    "title": "핵심 인력 이탈 위기",
    "category": "위기 관리",
    "status": "completed",
    "total_submissions": 47,
    "total_votes": 156
  },
  "ai_strategy": {
    "id": 1,
    "title": "3단계 위기 대응 프레임워크",
    "votes": 72,
    "vote_percentage": 46.2
  },
  "winner": {
    "id": 2,
    "user_id": 123,
    "username": "김철수",
    "title": "인력 위기를 성장 기회로",
    "votes": 84,
    "vote_percentage": 53.8
  },
  "result": "human_win"
}
```

---

**작성**: 아리 (AI Developer)  
**날짜**: 2026-01-07  
**버전**: 1.0  
**상태**: 데이터베이스 스키마 완성
