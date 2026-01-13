-- 한국AI코딩허브협회 데이터베이스 생성
CREATE DATABASE IF NOT EXISTS korea_aihub CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE korea_aihub;

-- 회원 기본 정보
CREATE TABLE IF NOT EXISTS members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    member_type ENUM('individual', 'team', 'company', 'education') NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20),
    status ENUM('active', 'pending', 'suspended') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_member_type (member_type),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 개인 개발자 프로필
CREATE TABLE IF NOT EXISTS developer_profiles (
    profile_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    skills JSON,
    experience_years INT DEFAULT 0,
    portfolio_url VARCHAR(255),
    github_url VARCHAR(255),
    level ENUM('beginner', 'junior', 'intermediate', 'advanced', 'expert') DEFAULT 'beginner',
    certification JSON,
    bio TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    INDEX idx_member_id (member_id),
    INDEX idx_level (level)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 기업 프로필
CREATE TABLE IF NOT EXISTS company_profiles (
    profile_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    company_name VARCHAR(200) NOT NULL,
    business_number VARCHAR(50),
    industry VARCHAR(100),
    company_size ENUM('startup', 'small', 'medium', 'large'),
    website VARCHAR(255),
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    INDEX idx_member_id (member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 팀 정보
CREATE TABLE IF NOT EXISTS teams (
    team_id INT AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(100) NOT NULL,
    leader_member_id INT NOT NULL,
    description TEXT,
    team_size INT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (leader_member_id) REFERENCES members(member_id),
    INDEX idx_leader (leader_member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 팀 멤버
CREATE TABLE IF NOT EXISTS team_members (
    team_member_id INT AUTO_INCREMENT PRIMARY KEY,
    team_id INT NOT NULL,
    member_id INT NOT NULL,
    role VARCHAR(50),
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (team_id) REFERENCES teams(team_id) ON DELETE CASCADE,
    FOREIGN KEY (member_id) REFERENCES members(member_id) ON DELETE CASCADE,
    UNIQUE KEY unique_team_member (team_id, member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 프로젝트
CREATE TABLE IF NOT EXISTS projects (
    project_id INT AUTO_INCREMENT PRIMARY KEY,
    company_member_id INT NOT NULL,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    budget DECIMAL(15, 2),
    start_date DATE,
    end_date DATE,
    status ENUM('open', 'in_progress', 'completed', 'cancelled') DEFAULT 'open',
    required_skills JSON,
    difficulty ENUM('easy', 'medium', 'hard', 'expert') DEFAULT 'medium',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (company_member_id) REFERENCES members(member_id),
    INDEX idx_status (status),
    INDEX idx_company (company_member_id),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 프로젝트 매칭
CREATE TABLE IF NOT EXISTS project_matches (
    match_id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    developer_member_id INT,
    team_id INT,
    match_score DECIMAL(5, 2),
    status ENUM('pending', 'accepted', 'rejected') DEFAULT 'pending',
    matched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
    FOREIGN KEY (developer_member_id) REFERENCES members(member_id),
    FOREIGN KEY (team_id) REFERENCES teams(team_id),
    INDEX idx_project (project_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 교육 과정
CREATE TABLE IF NOT EXISTS courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(200) NOT NULL,
    provider_member_id INT,
    description TEXT,
    duration_hours INT,
    level ENUM('beginner', 'intermediate', 'advanced'),
    certification_available BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (provider_member_id) REFERENCES members(member_id),
    INDEX idx_provider (provider_member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 수료 정보
CREATE TABLE IF NOT EXISTS course_completions (
    completion_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    member_id INT NOT NULL,
    completed_at DATE,
    certificate_number VARCHAR(50),
    score INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (course_id) REFERENCES courses(course_id),
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    UNIQUE KEY unique_completion (course_id, member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 인증 및 등급
CREATE TABLE IF NOT EXISTS certifications (
    cert_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    cert_type ENUM('developer', 'instructor', 'team', 'center'),
    cert_level VARCHAR(50),
    issued_date DATE,
    expiry_date DATE,
    cert_number VARCHAR(100) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    INDEX idx_member (member_id),
    INDEX idx_type (cert_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 페스티벌/이벤트
CREATE TABLE IF NOT EXISTS festivals (
    festival_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    event_date DATE,
    location VARCHAR(200),
    capacity INT,
    registration_start DATE,
    registration_end DATE,
    status ENUM('upcoming', 'open', 'closed', 'completed') DEFAULT 'upcoming',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_status (status),
    INDEX idx_date (event_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 페스티벌 참가 신청
CREATE TABLE IF NOT EXISTS festival_registrations (
    registration_id INT AUTO_INCREMENT PRIMARY KEY,
    festival_id INT NOT NULL,
    member_id INT NOT NULL,
    participant_type ENUM('individual', 'team', 'company'),
    team_id INT,
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (festival_id) REFERENCES festivals(festival_id),
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    FOREIGN KEY (team_id) REFERENCES teams(team_id),
    UNIQUE KEY unique_registration (festival_id, member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 게시판
CREATE TABLE IF NOT EXISTS boards (
    board_id INT AUTO_INCREMENT PRIMARY KEY,
    board_type ENUM('notice', 'news', 'qna', 'free', 'project_recruit', 'study') NOT NULL,
    title VARCHAR(200) NOT NULL,
    content TEXT,
    author_member_id INT NOT NULL,
    views INT DEFAULT 0,
    likes INT DEFAULT 0,
    status ENUM('active', 'hidden', 'deleted') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (author_member_id) REFERENCES members(member_id),
    INDEX idx_board_type (board_type),
    INDEX idx_author (author_member_id),
    INDEX idx_created (created_at),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 댓글
CREATE TABLE IF NOT EXISTS comments (
    comment_id INT AUTO_INCREMENT PRIMARY KEY,
    board_id INT NOT NULL,
    author_member_id INT NOT NULL,
    content TEXT,
    parent_comment_id INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (board_id) REFERENCES boards(board_id) ON DELETE CASCADE,
    FOREIGN KEY (author_member_id) REFERENCES members(member_id),
    FOREIGN KEY (parent_comment_id) REFERENCES comments(comment_id),
    INDEX idx_board (board_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 관리자
CREATE TABLE IF NOT EXISTS admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    role ENUM('super', 'manager', 'editor') DEFAULT 'editor',
    permissions JSON,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    INDEX idx_member (member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 파일 업로드
CREATE TABLE IF NOT EXISTS uploads (
    upload_id INT AUTO_INCREMENT PRIMARY KEY,
    member_id INT NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_type VARCHAR(50),
    file_size INT,
    upload_type ENUM('profile', 'portfolio', 'document', 'image', 'other') DEFAULT 'other',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (member_id) REFERENCES members(member_id),
    INDEX idx_member (member_id),
    INDEX idx_type (upload_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 초기 관리자 계정 생성 (비밀번호: admin123! - 반드시 변경 필요)
INSERT INTO members (member_type, email, password, name, phone, status) VALUES
('individual', 'admin@open.kiam.kr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '관리자', '010-0000-0000', 'active');

-- 테스트 데이터 삽입
INSERT INTO festivals (title, description, event_date, location, capacity, registration_start, registration_end, status) VALUES
('2025 AI 코딩 페스티벌', '전국 최대 규모의 AI 코딩 페스티벌! 기업, 개발자, 교육기관이 한자리에 모입니다.', '2025-06-15', '서울 코엑스', 500, '2025-04-01', '2025-06-10', 'upcoming');

INSERT INTO boards (board_type, title, content, author_member_id, status) VALUES
('notice', '한국AI코딩허브협회 공식 출범!', '한국AI코딩허브협회가 공식 출범했습니다. AI코딩 생태계를 연결하는 허브가 되겠습니다.', 1, 'active'),
('notice', '회원 가입을 환영합니다', '개인 개발자, 기업, 교육기관 모두 회원 가입이 가능합니다. 지금 바로 참여하세요!', 1, 'active');

SELECT 'Database and tables created successfully!' AS Result;
