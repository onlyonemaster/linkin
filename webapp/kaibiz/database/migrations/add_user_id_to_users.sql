-- K-AIBA 회원가입 시스템 변경: users 테이블 마이그레이션
-- 작성자: 아리 (AI Developer)
-- 일시: 2026-01-06

-- Step 1: user_id 컬럼 추가 (로그인 아이디)
ALTER TABLE users 
ADD COLUMN user_id VARCHAR(50) AFTER id;

-- Step 2: 기존 데이터에 임시 user_id 생성 (기존 회원용)
UPDATE users 
SET user_id = CONCAT('user', id) 
WHERE user_id IS NULL OR user_id = '';

-- Step 3: user_id를 NOT NULL + UNIQUE로 설정
ALTER TABLE users 
MODIFY COLUMN user_id VARCHAR(50) NOT NULL,
ADD UNIQUE KEY unique_user_id (user_id);

-- Step 4: phone_verified_at 컬럼 추가
ALTER TABLE users 
ADD COLUMN phone_verified_at TIMESTAMP NULL AFTER phone;

-- Step 5: phone을 NOT NULL로 변경 (필수 필드)
ALTER TABLE users 
MODIFY COLUMN phone VARCHAR(20) NOT NULL;

-- Step 6: email을 NULL 허용으로 변경 (선택 필드로 전환)
ALTER TABLE users 
MODIFY COLUMN email VARCHAR(255) NULL,
DROP INDEX email;  -- UNIQUE 제약조건 제거

-- 인덱스 추가
CREATE INDEX idx_user_id ON users(user_id);
CREATE INDEX idx_phone ON users(phone);

-- 완료 메시지
SELECT 'users 테이블 마이그레이션 완료!' as message;
