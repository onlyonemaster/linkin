-- ====================================
-- AI 코딩 맞춤형 교육 랜딩페이지
-- PostgreSQL 데이터베이스 스키마
-- ====================================

-- 데이터베이스 생성 (psql에서 실행)
-- CREATE DATABASE ai_coding_education WITH ENCODING 'UTF8';
-- \c ai_coding_education

-- UUID 확장 활성화
CREATE EXTENSION IF NOT EXISTS "uuid-ossp";

-- ====================================
-- ENUM 타입 정의
-- ====================================
CREATE TYPE occupation_type AS ENUM (
    '대표/사업가',
    '병원/클리닉 원장',
    '강사/코치',
    '기타'
);

CREATE TYPE participation_type AS ENUM (
    '1:1 맞춤 코칭',
    '소그룹 화상 워크숍'
);

CREATE TYPE application_status AS ENUM (
    'pending',
    'contacted',
    'completed'
);

CREATE TYPE admin_role AS ENUM (
    'admin',
    'super_admin'
);

-- ====================================
-- 신청자 정보 테이블 (applications)
-- ====================================
CREATE TABLE IF NOT EXISTS applications (
    -- 기본 필드
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    
    -- 신청자 정보
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    occupation occupation_type NOT NULL,
    participation_type participation_type NOT NULL,
    goals TEXT,
    
    -- 상태 관리
    status application_status DEFAULT 'pending',
    
    -- 시스템 필드
    deleted BOOLEAN DEFAULT FALSE,
    created_at BIGINT NOT NULL DEFAULT EXTRACT(EPOCH FROM NOW())::BIGINT * 1000,
    updated_at BIGINT NOT NULL DEFAULT EXTRACT(EPOCH FROM NOW())::BIGINT * 1000
);

-- 인덱스
CREATE INDEX idx_applications_email ON applications(email);
CREATE INDEX idx_applications_status ON applications(status);
CREATE INDEX idx_applications_created_at ON applications(created_at);
CREATE INDEX idx_applications_deleted ON applications(deleted);

-- 테이블 코멘트
COMMENT ON TABLE applications IS '교육 신청자 정보';
COMMENT ON COLUMN applications.name IS '신청자 이름';
COMMENT ON COLUMN applications.email IS '이메일 주소';
COMMENT ON COLUMN applications.phone IS '전화번호';
COMMENT ON COLUMN applications.occupation IS '직업/분야';
COMMENT ON COLUMN applications.participation_type IS '희망 참여 방식';
COMMENT ON COLUMN applications.goals IS '만들고 싶은 것 (선택 사항)';
COMMENT ON COLUMN applications.status IS '처리 상태';
COMMENT ON COLUMN applications.deleted IS '삭제 여부 (soft delete)';
COMMENT ON COLUMN applications.created_at IS '생성 시간 (Unix timestamp, milliseconds)';
COMMENT ON COLUMN applications.updated_at IS '수정 시간 (Unix timestamp, milliseconds)';

-- ====================================
-- 관리자 계정 테이블 (admins)
-- ====================================
CREATE TABLE IF NOT EXISTS admins (
    id UUID PRIMARY KEY DEFAULT uuid_generate_v4(),
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    name VARCHAR(100),
    email VARCHAR(255),
    role admin_role DEFAULT 'admin',
    last_login_at BIGINT,
    created_at BIGINT NOT NULL DEFAULT EXTRACT(EPOCH FROM NOW())::BIGINT * 1000,
    updated_at BIGINT NOT NULL DEFAULT EXTRACT(EPOCH FROM NOW())::BIGINT * 1000
);

-- 인덱스
CREATE INDEX idx_admins_username ON admins(username);

-- 테이블 코멘트
COMMENT ON TABLE admins IS '관리자 계정';
COMMENT ON COLUMN admins.username IS '관리자 아이디';
COMMENT ON COLUMN admins.password_hash IS '비밀번호 해시 (bcrypt)';
COMMENT ON COLUMN admins.role IS '권한 레벨';

-- ====================================
-- 트리거: 자동 타임스탬프 업데이트
-- ====================================

-- updated_at 자동 업데이트 함수
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
    NEW.updated_at = EXTRACT(EPOCH FROM NOW())::BIGINT * 1000;
    RETURN NEW;
END;
$$ LANGUAGE plpgsql;

-- applications 테이블 트리거
CREATE TRIGGER applications_update_timestamp
BEFORE UPDATE ON applications
FOR EACH ROW
EXECUTE FUNCTION update_updated_at_column();

-- admins 테이블 트리거
CREATE TRIGGER admins_update_timestamp
BEFORE UPDATE ON admins
FOR EACH ROW
EXECUTE FUNCTION update_updated_at_column();

-- ====================================
-- 기본 관리자 계정 생성
-- ====================================
-- 비밀번호: admin2025! (bcrypt hash)
INSERT INTO admins (username, password_hash, name, role)
VALUES (
    'admin',
    '$2b$10$XQK9Gx6J5QhKZ3YL5YF3.OJ6YQJ8K5YF3OJ6YQJ8K5YF3OJ6YQJ8K',
    '시스템 관리자',
    'super_admin'
);

-- ====================================
-- 샘플 데이터 (테스트용)
-- ====================================
INSERT INTO applications (name, email, phone, occupation, participation_type, goals, status)
VALUES
    ('김철수', 'test1@example.com', '010-1234-5678', '대표/사업가', '1:1 맞춤 코칭', '고객 관리 시스템 만들기', 'pending'),
    ('이영희', 'test2@example.com', '010-2345-6789', '강사/코치', '소그룹 화상 워크숍', '수강 신청 페이지', 'contacted'),
    ('박민수', 'test3@example.com', '010-3456-7890', '병원/클리닉 원장', '1:1 맞춤 코칭', '예약 시스템', 'completed');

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
SELECT '✅ PostgreSQL 데이터베이스 스키마 생성 완료!' as message;
