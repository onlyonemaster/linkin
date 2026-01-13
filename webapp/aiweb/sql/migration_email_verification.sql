-- 이메일 인증 시스템 추가
-- 실행일: 2026-01-12

-- users 테이블에 이메일 인증 컬럼 추가
ALTER TABLE users 
ADD COLUMN email_verified BOOLEAN DEFAULT FALSE COMMENT '이메일 인증 여부',
ADD COLUMN email_verification_token VARCHAR(100) COMMENT '이메일 인증 토큰',
ADD COLUMN email_verification_token_expires TIMESTAMP NULL COMMENT '인증 토큰 만료 시각',
ADD COLUMN email_verified_at TIMESTAMP NULL COMMENT '이메일 인증 완료 시각';

-- 인덱스 추가
ALTER TABLE users 
ADD INDEX idx_email_verification_token (email_verification_token),
ADD INDEX idx_email_verified (email_verified);

-- 기존 사용자는 인증된 것으로 처리 (선택사항)
-- UPDATE users SET email_verified = TRUE, email_verified_at = NOW() WHERE email IS NOT NULL;
