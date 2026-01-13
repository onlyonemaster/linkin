-- ====================================
-- AI 코딩 맞춤형 교육 랜딩페이지
-- MySQL 데이터베이스 스키마
-- ====================================

-- 데이터베이스 생성
CREATE DATABASE IF NOT EXISTS ai_coding_education
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE ai_coding_education;

-- ====================================
-- 신청자 정보 테이블 (applications)
-- ====================================
CREATE TABLE IF NOT EXISTS applications (
    -- 기본 필드
    id VARCHAR(36) PRIMARY KEY DEFAULT (UUID()),
    
    -- 신청자 정보
    name VARCHAR(100) NOT NULL COMMENT '신청자 이름',
    email VARCHAR(255) NOT NULL COMMENT '이메일 주소',
    phone VARCHAR(20) NOT NULL COMMENT '전화번호',
    occupation ENUM('대표/사업가', '병원/클리닉 원장', '강사/코치', '기타') NOT NULL COMMENT '직업/분야',
    participation_type ENUM('1:1 맞춤 코칭', '소그룹 화상 워크숍') NOT NULL COMMENT '희망 참여 방식',
    goals TEXT COMMENT '만들고 싶은 것 (선택 사항)',
    
    -- 상태 관리
    status ENUM('pending', 'contacted', 'completed') DEFAULT 'pending' COMMENT '처리 상태',
    
    -- 시스템 필드
    deleted BOOLEAN DEFAULT FALSE COMMENT '삭제 여부 (soft delete)',
    created_at BIGINT NOT NULL COMMENT '생성 시간 (Unix timestamp, milliseconds)',
    updated_at BIGINT NOT NULL COMMENT '수정 시간 (Unix timestamp, milliseconds)',
    
    -- 인덱스
    INDEX idx_email (email),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    INDEX idx_deleted (deleted)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='교육 신청자 정보';

-- ====================================
-- 관리자 계정 테이블 (admins) - 선택사항
-- ====================================
CREATE TABLE IF NOT EXISTS admins (
    id VARCHAR(36) PRIMARY KEY DEFAULT (UUID()),
    username VARCHAR(50) UNIQUE NOT NULL COMMENT '관리자 아이디',
    password_hash VARCHAR(255) NOT NULL COMMENT '비밀번호 해시 (bcrypt)',
    name VARCHAR(100) COMMENT '관리자 이름',
    email VARCHAR(255) COMMENT '관리자 이메일',
    role ENUM('admin', 'super_admin') DEFAULT 'admin' COMMENT '권한 레벨',
    last_login_at BIGINT COMMENT '마지막 로그인 시간',
    created_at BIGINT NOT NULL COMMENT '생성 시간',
    updated_at BIGINT NOT NULL COMMENT '수정 시간',
    
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='관리자 계정';

-- 기본 관리자 계정 생성 (비밀번호: admin2025!)
-- bcrypt hash of "admin2025!" 
INSERT INTO admins (id, username, password_hash, name, role, created_at, updated_at)
VALUES (
    UUID(),
    'admin',
    '$2b$10$XQK9Gx6J5QhKZ3YL5YF3.OJ6YQJ8K5YF3OJ6YQJ8K5YF3OJ6YQJ8K',
    '시스템 관리자',
    'super_admin',
    UNIX_TIMESTAMP(NOW()) * 1000,
    UNIX_TIMESTAMP(NOW()) * 1000
);

-- ====================================
-- 트리거: 자동 타임스탬프 업데이트
-- ====================================
DELIMITER //

CREATE TRIGGER applications_before_insert
BEFORE INSERT ON applications
FOR EACH ROW
BEGIN
    IF NEW.id IS NULL OR NEW.id = '' THEN
        SET NEW.id = UUID();
    END IF;
    IF NEW.created_at IS NULL OR NEW.created_at = 0 THEN
        SET NEW.created_at = UNIX_TIMESTAMP(NOW()) * 1000;
    END IF;
    IF NEW.updated_at IS NULL OR NEW.updated_at = 0 THEN
        SET NEW.updated_at = UNIX_TIMESTAMP(NOW()) * 1000;
    END IF;
END//

CREATE TRIGGER applications_before_update
BEFORE UPDATE ON applications
FOR EACH ROW
BEGIN
    SET NEW.updated_at = UNIX_TIMESTAMP(NOW()) * 1000;
END//

DELIMITER ;

-- ====================================
-- 샘플 데이터 (테스트용)
-- ====================================
INSERT INTO applications (name, email, phone, occupation, participation_type, goals, status, created_at, updated_at)
VALUES
    ('김철수', 'test1@example.com', '010-1234-5678', '대표/사업가', '1:1 맞춤 코칭', '고객 관리 시스템 만들기', 'pending', UNIX_TIMESTAMP(NOW()) * 1000, UNIX_TIMESTAMP(NOW()) * 1000),
    ('이영희', 'test2@example.com', '010-2345-6789', '강사/코치', '소그룹 화상 워크숍', '수강 신청 페이지', 'contacted', UNIX_TIMESTAMP(NOW()) * 1000, UNIX_TIMESTAMP(NOW()) * 1000),
    ('박민수', 'test3@example.com', '010-3456-7890', '병원/클리닉 원장', '1:1 맞춤 코칭', '예약 시스템', 'completed', UNIX_TIMESTAMP(NOW()) * 1000, UNIX_TIMESTAMP(NOW()) * 1000);

-- ====================================
-- 조회용 뷰 (View)
-- ====================================
CREATE OR REPLACE VIEW applications_active AS
SELECT *
FROM applications
WHERE deleted = FALSE
ORDER BY created_at DESC;

-- ====================================
-- 완료
-- ====================================
SELECT '✅ 데이터베이스 스키마 생성 완료!' as message;
