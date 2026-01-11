-- AI Pin & Fit 브라우저 데이터베이스 스키마
-- 데이터베이스: aiwebdb
-- 생성일: 2026-01-11

-- 사용자 테이블
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    uuid VARCHAR(36) UNIQUE NOT NULL COMMENT '사용자 고유 UUID',
    email VARCHAR(255) UNIQUE COMMENT '이메일 (선택)',
    username VARCHAR(100) COMMENT '사용자명',
    password_hash VARCHAR(255) COMMENT '비밀번호 해시',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '가입일',
    last_login TIMESTAMP NULL COMMENT '마지막 로그인',
    status ENUM('active', 'inactive', 'banned') DEFAULT 'active' COMMENT '계정 상태',
    INDEX idx_uuid (uuid),
    INDEX idx_email (email),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='사용자 기본 정보';

-- 사용자 프로필
CREATE TABLE IF NOT EXISTS user_profiles (
    user_id INT PRIMARY KEY,
    interests TEXT COMMENT 'JSON: 관심사 목록',
    work_context TEXT COMMENT 'JSON: 업무 맥락 정보',
    behavior_data TEXT COMMENT 'JSON: 행동 패턴 데이터',
    fit_preferences TEXT COMMENT 'JSON: FIT 선호도 설정',
    pin_preferences TEXT COMMENT 'JSON: PIN 선호도 설정',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '업데이트 일시',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='사용자 프로필 및 선호도';

-- 브라우저 버전 관리
CREATE TABLE IF NOT EXISTS browser_versions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    version VARCHAR(20) NOT NULL COMMENT '버전 번호 (예: 1.0.0)',
    platform ENUM('windows', 'mac', 'linux') NOT NULL COMMENT '플랫폼',
    download_url VARCHAR(500) NOT NULL COMMENT '다운로드 URL',
    file_size BIGINT COMMENT '파일 크기 (bytes)',
    release_notes TEXT COMMENT '릴리즈 노트',
    is_mandatory BOOLEAN DEFAULT FALSE COMMENT '필수 업데이트 여부',
    released_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '릴리즈 일시',
    INDEX idx_version_platform (version, platform),
    INDEX idx_released (released_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='브라우저 버전 정보';

-- 사용자 세션
CREATE TABLE IF NOT EXISTS user_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(500) NOT NULL COMMENT 'JWT 액세스 토큰',
    refresh_token VARCHAR(500) COMMENT 'JWT 리프레시 토큰',
    device_info TEXT COMMENT 'JSON: 디바이스 정보',
    ip_address VARCHAR(45) COMMENT 'IP 주소',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성 일시',
    expires_at TIMESTAMP COMMENT '만료 일시',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (token(100)),
    INDEX idx_user_id (user_id),
    INDEX idx_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='사용자 세션 관리';

-- 사용 통계 (요약 데이터만)
CREATE TABLE IF NOT EXISTS usage_statistics (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    date DATE NOT NULL COMMENT '통계 날짜',
    sites_visited INT DEFAULT 0 COMMENT '방문한 사이트 수',
    time_spent_minutes INT DEFAULT 0 COMMENT '사용 시간 (분)',
    ai_interactions INT DEFAULT 0 COMMENT 'AI 상호작용 횟수',
    fit_matches_accepted INT DEFAULT 0 COMMENT 'FIT 매칭 수락 수',
    pin_matches_accepted INT DEFAULT 0 COMMENT 'PIN 매칭 수락 수',
    projects_created INT DEFAULT 0 COMMENT '생성된 프로젝트 수',
    automation_runs INT DEFAULT 0 COMMENT '자동화 실행 횟수',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_date (user_id, date),
    INDEX idx_date (date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='일별 사용 통계';

-- FIT 매칭 로그
CREATE TABLE IF NOT EXISTS fit_matching_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    content_hash VARCHAR(64) COMMENT '콘텐츠 해시 (원본 아님)',
    content_type VARCHAR(50) COMMENT '콘텐츠 유형 (article, video, product 등)',
    fit_score DECIMAL(3,2) COMMENT 'FIT 점수 (0.00-1.00)',
    factors TEXT COMMENT 'JSON: 매칭 요소별 점수',
    shown BOOLEAN DEFAULT FALSE COMMENT '사용자에게 표시 여부',
    accepted BOOLEAN DEFAULT FALSE COMMENT '사용자 수락 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성 일시',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_created (user_id, created_at),
    INDEX idx_fit_score (fit_score)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='FIT 매칭 로그';

-- PIN 매칭 로그
CREATE TABLE IF NOT EXISTS pin_matching_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    content_hash VARCHAR(64) COMMENT '콘텐츠 해시',
    content_type VARCHAR(50) COMMENT '콘텐츠 유형',
    pin_score DECIMAL(3,2) COMMENT 'PIN 점수 (0.00-1.00)',
    timing_accuracy DECIMAL(3,2) COMMENT '타이밍 정확도',
    target_precision DECIMAL(3,2) COMMENT '타겟 정확도',
    shown BOOLEAN DEFAULT FALSE COMMENT '사용자에게 표시 여부',
    accepted BOOLEAN DEFAULT FALSE COMMENT '사용자 수락 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성 일시',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_created (user_id, created_at),
    INDEX idx_pin_score (pin_score)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='PIN 매칭 로그';

-- AI API 사용 로그
CREATE TABLE IF NOT EXISTS ai_api_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    api_provider ENUM('deepseek', 'claude', 'chatgpt', 'custom') NOT NULL COMMENT 'AI 제공자',
    request_type VARCHAR(50) COMMENT '요청 유형 (chat, analyze, suggest 등)',
    tokens_used INT COMMENT '사용된 토큰 수',
    response_time_ms INT COMMENT '응답 시간 (밀리초)',
    cost DECIMAL(10,6) COMMENT '비용',
    success BOOLEAN DEFAULT TRUE COMMENT '성공 여부',
    error_message TEXT COMMENT '에러 메시지',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성 일시',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_created (user_id, created_at),
    INDEX idx_api_created (api_provider, created_at),
    INDEX idx_success (success)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='AI API 사용 로그';

-- 기능 플래그 (A/B 테스트, 기능 ON/OFF)
CREATE TABLE IF NOT EXISTS feature_flags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    flag_name VARCHAR(100) UNIQUE NOT NULL COMMENT '플래그 이름',
    description TEXT COMMENT '설명',
    is_enabled BOOLEAN DEFAULT FALSE COMMENT '활성화 여부',
    rollout_percentage INT DEFAULT 0 COMMENT '롤아웃 비율 (0-100)',
    target_users TEXT COMMENT 'JSON: 타겟 유저 조건',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성 일시',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '업데이트 일시',
    INDEX idx_flag_name (flag_name),
    INDEX idx_enabled (is_enabled)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='기능 플래그';

-- 공지사항
CREATE TABLE IF NOT EXISTS announcements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL COMMENT '제목',
    content TEXT NOT NULL COMMENT '내용',
    type ENUM('info', 'warning', 'update', 'maintenance') DEFAULT 'info' COMMENT '공지 유형',
    target_version VARCHAR(20) COMMENT '대상 버전 (특정 버전에만 표시)',
    is_active BOOLEAN DEFAULT TRUE COMMENT '활성화 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성 일시',
    expires_at TIMESTAMP NULL COMMENT '만료 일시',
    INDEX idx_active_expires (is_active, expires_at),
    INDEX idx_type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='공지사항';

-- 사용자 피드백
CREATE TABLE IF NOT EXISTS user_feedback (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT,
    feedback_type ENUM('bug', 'feature', 'general', 'improvement') NOT NULL COMMENT '피드백 유형',
    title VARCHAR(200) NOT NULL COMMENT '제목',
    content TEXT NOT NULL COMMENT '내용',
    browser_version VARCHAR(20) COMMENT '브라우저 버전',
    status ENUM('new', 'in_progress', 'resolved', 'closed') DEFAULT 'new' COMMENT '처리 상태',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성 일시',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '업데이트 일시',
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_type_status (feedback_type, status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='사용자 피드백';

-- 초기 데이터 삽입

-- 기본 기능 플래그
INSERT INTO feature_flags (flag_name, description, is_enabled, rollout_percentage) VALUES
('voice_input', '음성 입력 기능', TRUE, 100),
('auto_translation', '자동 번역 기능', TRUE, 100),
('advanced_analytics', '고급 분석 기능', TRUE, 50),
('project_management', '프로젝트 단위 관리', TRUE, 100),
('automation_scripts', '자동화 스크립트', TRUE, 80),
('fit_pin_matching', 'FIT & PIN 매칭 엔진', TRUE, 100),
('ai_chat', 'AI 채팅 기능', TRUE, 100),
('data_vault', '개인 데이터 금고', TRUE, 100);

-- 환영 공지
INSERT INTO announcements (title, content, type, is_active) VALUES
('AI Pin & Fit 브라우저에 오신 것을 환영합니다', 
'나를 대신해 세상과 일하는 디지털 분신, AI Pin & Fit 브라우저와 함께 새로운 브라우징 경험을 시작하세요.', 
'info', 
TRUE);

-- 첫 버전 등록 (예시)
INSERT INTO browser_versions (version, platform, download_url, file_size, release_notes, is_mandatory) VALUES
('1.0.0', 'windows', '/downloads/PinFitBrowser_Windows_v1.0.0.exe', 0, '최초 릴리즈', FALSE),
('1.0.0', 'mac', '/downloads/PinFitBrowser_Mac_v1.0.0.dmg', 0, '최초 릴리즈', FALSE);

-- 스키마 버전 관리 테이블
CREATE TABLE IF NOT EXISTS schema_version (
    version VARCHAR(20) PRIMARY KEY,
    applied_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    description TEXT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO schema_version (version, description) VALUES
('1.0.0', '초기 데이터베이스 스키마');
