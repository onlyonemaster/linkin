-- ROS Initial Database Schema Migration
-- Version: 1.0.0
-- Date: 2026-02-07
-- Description: Create all core tables for ROS

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

USE rosdb;

-- ============================================
-- 1. users (사용자)
-- ============================================
CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    timezone VARCHAR(50) DEFAULT 'Asia/Seoul',
    language VARCHAR(10) DEFAULT 'ko',
    settings JSON COMMENT '사용자 설정 (알림, UI 등)',
    is_active BOOLEAN DEFAULT TRUE,
    email_verified_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    last_login_at TIMESTAMP NULL,
    INDEX idx_email (email),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='사용자 계정 정보';

-- ============================================
-- 2. persons (인물)
-- ============================================
CREATE TABLE IF NOT EXISTS persons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(255),
    company VARCHAR(200),
    position VARCHAR(100),
    tags JSON COMMENT '태그 배열',
    profile_summary TEXT COMMENT 'AI 생성 인물 요약',
    
    -- 관계 상태
    relationship_stage ENUM('unaware', 'first_contact', 'acquaintance', 
                            'friend', 'collaboration', 'maintenance') 
                       DEFAULT 'first_contact',
    importance_level TINYINT DEFAULT 3 COMMENT '1(낮음) ~ 5(높음)',
    
    -- 메타 데이터
    first_met_date DATE,
    first_met_place VARCHAR(200),
    introduced_by VARCHAR(100),
    notes TEXT COMMENT '사용자 메모',
    
    -- 통계
    interaction_count INT DEFAULT 0,
    last_interaction_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_relationship_stage (relationship_stage),
    INDEX idx_last_interaction (last_interaction_at),
    INDEX idx_user_relationship (user_id, relationship_stage, last_interaction_at),
    FULLTEXT INDEX ft_name_company (name, company)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='관리 대상 인물 정보';

-- ============================================
-- 3. interactions (상호작용)
-- ============================================
CREATE TABLE IF NOT EXISTS interactions (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    person_id INT UNSIGNED NOT NULL,
    
    -- 상호작용 유형
    type ENUM('call', 'message', 'email', 'meeting', 'social', 'ai_generated') 
         NOT NULL,
    direction ENUM('inbound', 'outbound') NOT NULL,
    
    -- 내용
    subject VARCHAR(500),
    content TEXT,
    ai_generated_message TEXT COMMENT 'AI가 생성한 메시지',
    user_edited_message TEXT COMMENT '사용자가 수정한 메시지',
    
    -- 메타데이터
    location VARCHAR(200),
    sentiment ENUM('positive', 'neutral', 'negative') DEFAULT 'neutral',
    context JSON COMMENT '상황 정보',
    
    -- AI 분석
    ai_summary TEXT COMMENT 'AI가 요약한 내용',
    keywords JSON COMMENT '추출된 키워드',
    
    interaction_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (person_id) REFERENCES persons(id) ON DELETE CASCADE,
    INDEX idx_user_person (user_id, person_id),
    INDEX idx_type (type),
    INDEX idx_interaction_at (interaction_at),
    INDEX idx_user_person_date (user_id, person_id, interaction_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='인물과의 모든 상호작용 기록';

-- ============================================
-- 4. ai_memories (AI 메모리)
-- ============================================
CREATE TABLE IF NOT EXISTS ai_memories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    person_id INT UNSIGNED NOT NULL,
    
    -- 메모리 유형
    memory_type ENUM('relationship_summary', 'personality_analysis', 
                     'conversation_pattern', 'interest_analysis') NOT NULL,
    
    -- 내용
    content TEXT NOT NULL COMMENT 'AI 분석 결과',
    confidence_score DECIMAL(3,2) DEFAULT 0.50 COMMENT '신뢰도 0.00~1.00',
    
    -- 벡터 DB 참조
    embedding_id VARCHAR(255) COMMENT '벡터 DB의 임베딩 ID',
    
    -- 메타데이터
    source_interaction_ids JSON COMMENT '분석에 사용된 상호작용 ID들',
    metadata JSON,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NULL COMMENT '메모리 유효기간',
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (person_id) REFERENCES persons(id) ON DELETE CASCADE,
    INDEX idx_user_person (user_id, person_id),
    INDEX idx_memory_type (memory_type),
    INDEX idx_confidence (confidence_score)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='AI가 생성한 관계 요약 및 인사이트';

-- ============================================
-- 5. triggers (이벤트 트리거)
-- ============================================
CREATE TABLE IF NOT EXISTS triggers (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    person_id INT UNSIGNED NOT NULL,
    
    -- 트리거 정보
    intent ENUM('greeting', 'business', 'meeting', 'follow_up', 'introduction') 
           NOT NULL,
    context_note TEXT COMMENT '사용자 입력 상황 설명',
    
    -- AI 처리 결과
    ai_response JSON COMMENT 'AI가 반환한 전체 응답',
    generated_message TEXT,
    reasoning TEXT COMMENT 'AI의 판단 근거',
    
    -- 실행 여부
    executed BOOLEAN DEFAULT FALSE,
    executed_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (person_id) REFERENCES persons(id) ON DELETE CASCADE,
    INDEX idx_user_executed (user_id, executed),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='사용자가 생성한 트리거 이벤트 기록';

-- ============================================
-- 6. relationships (관계 연결)
-- ============================================
CREATE TABLE IF NOT EXISTS relationships (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    person_a_id INT UNSIGNED NOT NULL,
    person_b_id INT UNSIGNED NOT NULL,
    
    relationship_type ENUM('introduced_by', 'colleague', 'family', 
                           'friend', 'business_partner', 'other') 
                      DEFAULT 'other',
    description TEXT,
    strength TINYINT DEFAULT 1 COMMENT '관계 강도 1~5',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (person_a_id) REFERENCES persons(id) ON DELETE CASCADE,
    FOREIGN KEY (person_b_id) REFERENCES persons(id) ON DELETE CASCADE,
    UNIQUE KEY unique_relationship (user_id, person_a_id, person_b_id),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='인물 간의 관계 네트워크';

-- ============================================
-- 7. reminders (리마인더)
-- ============================================
CREATE TABLE IF NOT EXISTS reminders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    person_id INT UNSIGNED NOT NULL,
    
    reminder_type ENUM('one_time', 'recurring') DEFAULT 'one_time',
    frequency ENUM('daily', 'weekly', 'monthly', 'custom') NULL,
    custom_interval_days INT NULL,
    
    title VARCHAR(255) NOT NULL,
    description TEXT,
    
    next_reminder_at TIMESTAMP NOT NULL,
    last_reminded_at TIMESTAMP NULL,
    
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (person_id) REFERENCES persons(id) ON DELETE CASCADE,
    INDEX idx_next_reminder (next_reminder_at, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='자동/수동 리마인더 관리';

SET FOREIGN_KEY_CHECKS = 1;

-- Migration complete
SELECT 'ROS Initial Schema Migration Completed' AS status;
