-- ====================================
-- AI 코딩 맞춤형 교육 랜딩페이지
-- SQLite 데이터베이스 스키마
-- ====================================

-- applications 테이블 생성
CREATE TABLE IF NOT EXISTS applications (
    id TEXT PRIMARY KEY,
    name TEXT NOT NULL,
    email TEXT NOT NULL,
    phone TEXT NOT NULL,
    occupation TEXT NOT NULL CHECK (occupation IN ('대표/사업가', '병원/클리닉 원장', '강사/코치', '기타')),
    participation_type TEXT NOT NULL CHECK (participation_type IN ('1:1 맞춤 코칭', '소그룹 화상 워크숍')),
    goals TEXT,
    status TEXT DEFAULT 'pending' CHECK (status IN ('pending', 'contacted', 'completed')),
    deleted BOOLEAN DEFAULT FALSE,
    created_at INTEGER NOT NULL,
    updated_at INTEGER NOT NULL
);

-- admins 테이블 생성
CREATE TABLE IF NOT EXISTS admins (
    id TEXT PRIMARY KEY,
    username TEXT UNIQUE NOT NULL,
    password_hash TEXT NOT NULL,
    name TEXT,
    email TEXT,
    role TEXT DEFAULT 'admin' CHECK (role IN ('admin', 'super_admin')),
    last_login_at INTEGER,
    created_at INTEGER NOT NULL,
    updated_at INTEGER NOT NULL
);

-- 기본 관리자 계정 생성 (비밀번호: admin2025!)
-- 주의: 실제 운영시 보안을 위해 비밀번호를 변경하세요
INSERT OR IGNORE INTO admins (id, username, password_hash, name, role, created_at, updated_at)
VALUES (
    'admin-001',
    'admin',
    '$2b$10$XQK9Gx6J5QhKZ3YL5YF3.OJ6YQJ8K5YF3OJ6YQJ8K5YF3OJ6YQJ8K',
    '시스템 관리자',
    'super_admin',
    strftime('%s', 'now') * 1000,
    strftime('%s', 'now') * 1000
);

-- 샘플 데이터
INSERT OR IGNORE INTO applications (id, name, email, phone, occupation, participation_type, goals, status, created_at, updated_at)
VALUES 
    ('app-001', '김철수', 'test1@example.com', '010-1234-5678', '대표/사업가', '1:1 맞춤 코칭', '고객 관리 시스템 만들기', 'pending', strftime('%s', 'now') * 1000, strftime('%s', 'now') * 1000),
    ('app-002', '이영희', 'test2@example.com', '010-2345-6789', '강사/코치', '소그룹 화상 워크숍', '수강 신청 페이지', 'contacted', strftime('%s', 'now') * 1000, strftime('%s', 'now') * 1000),
    ('app-003', '박민수', 'test3@example.com', '010-3456-7890', '병원/클리닉 원장', '1:1 맞춤 코칭', '예약 시스템', 'completed', strftime('%s', 'now') * 1000, strftime('%s', 'now') * 1000);

-- 인덱스 생성
CREATE INDEX IF NOT EXISTS idx_applications_email ON applications(email);
CREATE INDEX IF NOT EXISTS idx_applications_status ON applications(status);
CREATE INDEX IF NOT EXISTS idx_applications_created_at ON applications(created_at);
CREATE INDEX IF NOT EXISTS idx_applications_deleted ON applications(deleted);

CREATE INDEX IF NOT EXISTS idx_admins_username ON admins(username);

-- 조회용 뷰 생성
CREATE VIEW IF NOT EXISTS applications_active AS
SELECT id, name, email, phone, occupation, participation_type, goals, status, created_at, updated_at
FROM applications
WHERE deleted = FALSE
ORDER BY created_at DESC;

-- 완료 메시지
SELECT '✅ SQLite 데이터베이스 스키마 생성 완료!' as message;