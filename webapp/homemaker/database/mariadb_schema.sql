-- MariaDB용 AI코딩 랜딩페이지 데이터베이스 스키마

USE wp_aicodinglanding;

-- 신청자 정보 테이블
CREATE TABLE IF NOT EXISTS applications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    phone VARCHAR(20),
    occupation VARCHAR(100),
    participation_type VARCHAR(50),
    goals TEXT,
    status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
);

-- 관리자 계정 테이블
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    full_name VARCHAR(100),
    role ENUM('superadmin', 'admin', 'moderator') DEFAULT 'admin',
    is_active BOOLEAN DEFAULT TRUE,
    last_login TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_username (username),
    INDEX idx_email (email)
);

-- 강의/세션 정보 테이블
CREATE TABLE IF NOT EXISTS sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    description TEXT,
    session_date DATE,
    start_time TIME,
    end_time TIME,
    max_participants INT DEFAULT 50,
    current_participants INT DEFAULT 0,
    status ENUM('scheduled', 'active', 'completed', 'cancelled') DEFAULT 'scheduled',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_date (session_date),
    INDEX idx_status (status)
);

-- 신청자-세션 연결 테이블
CREATE TABLE IF NOT EXISTS application_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    application_id INT,
    session_id INT,
    attendance_status ENUM('registered', 'attended', 'absent') DEFAULT 'registered',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (application_id) REFERENCES applications(id) ON DELETE CASCADE,
    FOREIGN KEY (session_id) REFERENCES sessions(id) ON DELETE CASCADE,
    UNIQUE KEY unique_application_session (application_id, session_id)
);

-- 기본 관리자 계정 생성 (비밀번호: admin2025!)
INSERT IGNORE INTO admins (username, password_hash, email, full_name, role) VALUES 
('admin', '$2b$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@aicoding.kiam.kr', '관리자', 'superadmin');

-- 샘플 신청자 데이터
INSERT IGNORE INTO applications (name, email, phone, occupation, participation_type, goals) VALUES 
('홍길동', 'hong@example.com', '010-1234-5678', '웹개발자', '기본과정', 'AI코딩 기술을 배워 수익모델을 구축하고 싶습니다.'),
('김철수', 'kim@example.com', '010-2345-6789', '프리랜서', '심화과정', '교육사업과 AI를 결합한 새로운 비즈니스를 창업하고 싶습니다.'),
('이영희', 'lee@example.com', '010-3456-7890', 'IT강사', '강사과정', 'AI코딩 강사로 활동하여 교육수익을 창출하고 싶습니다.'),
('박민수', 'park@example.com', '010-4567-8901', '예비창업자', '기본과정', 'AI를 활용한 스타트업을 준비 중입니다.'),
('정미영', 'jung@example.com', '010-5678-9012', '마케터', '심화과정', 'AI자동화 마케팅 시스템을 구축하여 고객사에 제공하고 싶습니다.');

-- 뷰 생성: 활성 신청자
CREATE OR REPLACE VIEW applications_active AS
SELECT * FROM applications 
WHERE is_active = TRUE 
ORDER BY created_at DESC;

-- 뷰 생성: 관리자 현황
CREATE OR REPLACE VIEW admin_summary AS
SELECT 
    role,
    COUNT(*) as total_admins,
    COUNT(CASE WHEN is_active = TRUE THEN 1 END) as active_admins
FROM admins 
GROUP BY role;

-- 기본 데이터 확인
SELECT 'applications' as table_name, COUNT(*) as count FROM applications
UNION ALL
SELECT 'admins', COUNT(*) FROM admins
UNION ALL  
SELECT 'sessions', COUNT(*) FROM sessions;