# 🗄️ 커뮤니티 데이터베이스 스키마 설계

## 📋 테이블 구조

### 1. users 테이블 (확장)
```sql
-- 기존 users 테이블에 컬럼 추가
ALTER TABLE users ADD COLUMN level INT DEFAULT 1;
ALTER TABLE users ADD COLUMN xp INT DEFAULT 0;
ALTER TABLE users ADD COLUMN diamonds INT DEFAULT 0;
ALTER TABLE users ADD COLUMN streak_days INT DEFAULT 0;
ALTER TABLE users ADD COLUMN last_login_date DATE;
ALTER TABLE users ADD COLUMN total_posts INT DEFAULT 0;
ALTER TABLE users ADD COLUMN total_comments INT DEFAULT 0;
ALTER TABLE users ADD COLUMN total_likes INT DEFAULT 0;
ALTER TABLE users ADD COLUMN profile_completion INT DEFAULT 0;
ALTER TABLE users ADD COLUMN bio TEXT;
ALTER TABLE users ADD COLUMN avatar_url VARCHAR(500);
ALTER TABLE users ADD COLUMN theme VARCHAR(50) DEFAULT 'default';
```

---

### 2. posts (게시글)
```sql
CREATE TABLE posts (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    category VARCHAR(50) NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    images JSON,
    tags JSON,
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    comments_count INT DEFAULT 0,
    status ENUM('draft', 'published', 'deleted') DEFAULT 'published',
    is_pinned BOOLEAN DEFAULT FALSE,
    pin_expires_at DATETIME,
    ai_generated BOOLEAN DEFAULT FALSE,
    ai_score FLOAT,
    published_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_category (category),
    INDEX idx_published (published_at),
    INDEX idx_views (views),
    INDEX idx_likes (likes),
    FULLTEXT idx_search (title, content)
);
```

---

### 3. comments (댓글)
```sql
CREATE TABLE comments (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    post_id BIGINT NOT NULL,
    user_id BIGINT NOT NULL,
    parent_id BIGINT,
    content TEXT NOT NULL,
    likes INT DEFAULT 0,
    ai_generated BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'deleted') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_post_id (post_id),
    INDEX idx_user_id (user_id),
    INDEX idx_parent_id (parent_id),
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE
);
```

---

### 4. likes (좋아요)
```sql
CREATE TABLE likes (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    target_type ENUM('post', 'comment') NOT NULL,
    target_id BIGINT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_like (user_id, target_type, target_id),
    INDEX idx_target (target_type, target_id)
);
```

---

### 5. user_levels (레벨 정보)
```sql
CREATE TABLE user_levels (
    level INT PRIMARY KEY,
    xp_required INT NOT NULL,
    title VARCHAR(50) NOT NULL,
    tier VARCHAR(20) NOT NULL,
    badge_url VARCHAR(500),
    rewards JSON,
    
    INDEX idx_xp (xp_required)
);

-- 초기 데이터
INSERT INTO user_levels (level, xp_required, title, tier) VALUES
(1, 0, 'Newbie CEO', 'Bronze'),
(5, 500, 'Rising CEO', 'Bronze'),
(10, 1500, 'Bronze CEO', 'Bronze'),
(15, 3000, 'Active CEO', 'Silver'),
(20, 5000, 'Silver CEO', 'Silver'),
(30, 10000, 'Gold CEO', 'Gold'),
(50, 25000, 'Platinum CEO', 'Platinum'),
(75, 50000, 'Diamond CEO', 'Diamond'),
(100, 100000, 'Master CEO', 'Master');
```

---

### 6. badges (배지)
```sql
CREATE TABLE badges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    icon_url VARCHAR(500),
    rarity ENUM('common', 'rare', 'epic', 'legendary') DEFAULT 'common',
    xp_reward INT DEFAULT 0,
    diamond_reward INT DEFAULT 0,
    condition_type VARCHAR(50),
    condition_value JSON,
    is_active BOOLEAN DEFAULT TRUE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- 초기 배지
INSERT INTO badges (code, name, description, category, rarity, xp_reward, diamond_reward) VALUES
('first_login', '첫 발자국', '첫 로그인을 완료했습니다', 'beginner', 'common', 10, 1),
('first_post', '첫 글쓰기', '첫 게시글을 작성했습니다', 'beginner', 'common', 50, 2),
('first_comment', '첫 대화', '첫 댓글을 작성했습니다', 'beginner', 'common', 20, 1),
('week_streak', '일주일 연속', '7일 연속 로그인했습니다', 'activity', 'rare', 100, 5),
('month_streak', '한 달 개근', '30일 연속 로그인했습니다', 'activity', 'epic', 500, 20),
('post_10', '지식 공유자', '게시글 10개를 작성했습니다', 'content', 'rare', 200, 10),
('comment_50', '아이디어 뱅크', '댓글 50개를 작성했습니다', 'content', 'rare', 300, 15),
('like_100', '인기왕', '좋아요 100개를 받았습니다', 'social', 'epic', 400, 20),
('first_match', '첫 매칭', '첫 비즈니스 매칭을 성사했습니다', 'business', 'rare', 200, 10),
('ai_chat_10', 'AI 초보', 'AI 챗봇과 10회 대화했습니다', 'ai', 'common', 50, 5);
```

---

### 7. user_badges (사용자 배지)
```sql
CREATE TABLE user_badges (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    badge_id INT NOT NULL,
    earned_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_displayed BOOLEAN DEFAULT TRUE,
    
    UNIQUE KEY unique_user_badge (user_id, badge_id),
    INDEX idx_user_id (user_id),
    FOREIGN KEY (badge_id) REFERENCES badges(id)
);
```

---

### 8. daily_missions (일일 미션)
```sql
CREATE TABLE daily_missions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    mission_type VARCHAR(50),
    target_count INT DEFAULT 1,
    xp_reward INT DEFAULT 30,
    diamond_reward INT DEFAULT 1,
    is_active BOOLEAN DEFAULT TRUE,
    weight INT DEFAULT 1
);

-- 초기 미션
INSERT INTO daily_missions (code, title, description, mission_type, target_count, xp_reward, diamond_reward) VALUES
('daily_ai_chat', 'AI와 대화하기', 'AI 챗봇과 5분 이상 대화하세요', 'ai_chat', 1, 30, 1),
('daily_post', '게시글 작성하기', '오늘의 비즈니스 고민을 공유하세요', 'create_post', 1, 50, 2),
('daily_comment_3', '댓글 3개 달기', '다른 CEO들에게 조언해주세요', 'create_comment', 3, 30, 1),
('daily_like_5', '좋아요 5개 누르기', '좋은 글에 공감을 표현하세요', 'give_like', 5, 20, 1);
```

---

### 9. user_daily_missions (사용자 일일 미션)
```sql
CREATE TABLE user_daily_missions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    mission_id INT NOT NULL,
    date DATE NOT NULL,
    progress INT DEFAULT 0,
    is_completed BOOLEAN DEFAULT FALSE,
    completed_at DATETIME,
    
    UNIQUE KEY unique_user_mission_date (user_id, mission_id, date),
    INDEX idx_user_date (user_id, date),
    FOREIGN KEY (mission_id) REFERENCES daily_missions(id)
);
```

---

### 10. weekly_challenges (주간 챌린지)
```sql
CREATE TABLE weekly_challenges (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    challenge_type VARCHAR(50),
    target_count INT,
    xp_reward INT DEFAULT 500,
    diamond_reward INT DEFAULT 10,
    badge_id INT,
    is_active BOOLEAN DEFAULT TRUE,
    
    INDEX idx_dates (start_date, end_date),
    FOREIGN KEY (badge_id) REFERENCES badges(id)
);
```

---

### 11. user_weekly_challenges (사용자 주간 챌린지)
```sql
CREATE TABLE user_weekly_challenges (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    challenge_id INT NOT NULL,
    progress INT DEFAULT 0,
    is_completed BOOLEAN DEFAULT FALSE,
    completed_at DATETIME,
    
    UNIQUE KEY unique_user_challenge (user_id, challenge_id),
    INDEX idx_user_id (user_id),
    FOREIGN KEY (challenge_id) REFERENCES weekly_challenges(id)
);
```

---

### 12. user_activities (활동 로그)
```sql
CREATE TABLE user_activities (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    activity_type VARCHAR(50) NOT NULL,
    activity_data JSON,
    xp_earned INT DEFAULT 0,
    diamonds_earned INT DEFAULT 0,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_activity_type (activity_type),
    INDEX idx_created_at (created_at)
);
```

---

### 13. rankings (랭킹)
```sql
CREATE TABLE rankings (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    ranking_type ENUM('daily', 'weekly', 'monthly', 'all_time') NOT NULL,
    period VARCHAR(20),
    score INT NOT NULL,
    rank_position INT NOT NULL,
    calculated_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_type_period (ranking_type, period),
    INDEX idx_rank (rank_position),
    UNIQUE KEY unique_user_ranking (user_id, ranking_type, period)
);
```

---

### 14. ai_conversations (AI 대화 기록)
```sql
CREATE TABLE ai_conversations (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    session_id VARCHAR(100),
    message_type ENUM('user', 'ai') NOT NULL,
    message TEXT NOT NULL,
    context JSON,
    tokens_used INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_session_id (session_id),
    INDEX idx_created_at (created_at)
);
```

---

### 15. ai_recommendations (AI 추천)
```sql
CREATE TABLE ai_recommendations (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    recommendation_type VARCHAR(50),
    target_type VARCHAR(50),
    target_id BIGINT,
    reason TEXT,
    score FLOAT,
    is_accepted BOOLEAN,
    accepted_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME,
    
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
);
```

---

### 16. notifications (알림)
```sql
CREATE TABLE notifications (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    notification_type VARCHAR(50) NOT NULL,
    title VARCHAR(200),
    message TEXT,
    data JSON,
    is_read BOOLEAN DEFAULT FALSE,
    read_at DATETIME,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_created_at (created_at)
);
```

---

### 17. diamond_transactions (다이아 거래)
```sql
CREATE TABLE diamond_transactions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    amount INT NOT NULL,
    transaction_type ENUM('earn', 'spend') NOT NULL,
    source VARCHAR(100),
    description TEXT,
    balance_after INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_created_at (created_at)
);
```

---

### 18. store_items (스토어 아이템)
```sql
CREATE TABLE store_items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    code VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    category VARCHAR(50),
    price INT NOT NULL,
    image_url VARCHAR(500),
    item_type VARCHAR(50),
    item_data JSON,
    is_available BOOLEAN DEFAULT TRUE,
    stock INT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);
```

---

### 19. user_purchases (사용자 구매)
```sql
CREATE TABLE user_purchases (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    item_id INT NOT NULL,
    price INT NOT NULL,
    purchased_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    expires_at DATETIME,
    
    INDEX idx_user_id (user_id),
    FOREIGN KEY (item_id) REFERENCES store_items(id)
);
```

---

### 20. user_streaks (스트릭 기록)
```sql
CREATE TABLE user_streaks (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    streak_date DATE NOT NULL,
    activity_types JSON,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    UNIQUE KEY unique_user_date (user_id, streak_date),
    INDEX idx_user_id (user_id)
);
```

---

## 🔧 인덱스 최적화

```sql
-- 성능 향상을 위한 추가 인덱스
CREATE INDEX idx_posts_hot ON posts(likes DESC, views DESC, published_at DESC);
CREATE INDEX idx_users_ranking ON users(xp DESC, level DESC);
CREATE INDEX idx_comments_recent ON comments(post_id, created_at DESC);
```

---

## 📊 뷰 (View) 생성

### 사용자 통계 뷰
```sql
CREATE VIEW user_statistics AS
SELECT 
    u.id,
    u.username,
    u.level,
    u.xp,
    u.diamonds,
    u.streak_days,
    u.total_posts,
    u.total_comments,
    u.total_likes,
    COUNT(DISTINCT ub.badge_id) as badge_count,
    COALESCE(r.rank_position, 999999) as current_rank
FROM users u
LEFT JOIN user_badges ub ON u.id = ub.user_id
LEFT JOIN rankings r ON u.id = r.user_id 
    AND r.ranking_type = 'weekly' 
    AND r.period = DATE_FORMAT(NOW(), '%Y-W%u')
GROUP BY u.id;
```

---

## 🚀 초기 데이터 설정

```sql
-- 설정 테이블
CREATE TABLE settings (
    key_name VARCHAR(100) PRIMARY KEY,
    value TEXT,
    description TEXT,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 초기 설정
INSERT INTO settings (key_name, value, description) VALUES
('xp_post', '50', '게시글 작성 시 획득 XP'),
('xp_comment', '20', '댓글 작성 시 획득 XP'),
('xp_like', '5', '좋아요 받을 때 획득 XP'),
('xp_daily_login', '10', '일일 로그인 시 획득 XP'),
('diamond_daily_login', '1', '일일 로그인 시 획득 다이아'),
('streak_protection_cost', '30', '스트릭 보호 비용 (다이아)'),
('pin_post_cost', '20', '게시글 상단 고정 비용 (다이아)'),
('pin_post_duration', '24', '게시글 상단 고정 시간 (시간)');
```

---

## 🔄 마이그레이션 스크립트

```sql
-- 전체 마이그레이션 실행
SOURCE /var/www/webapp/kaibiz/database/migrations/community_tables.sql;
```

---

**작성**: 아리 (AI Developer)  
**날짜**: 2026-01-07  
**버전**: 1.0  
**상태**: 스키마 설계 완료
