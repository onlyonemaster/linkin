-- ============================================================================
-- 휴대폰 인증 시스템 데이터베이스 마이그레이션
-- 작성일: 2026-01-04
-- 목적: phone_verifications 테이블 생성 및 users 테이블 수정
-- ============================================================================

-- 1. phone_verifications 테이블 생성
CREATE TABLE IF NOT EXISTS `phone_verifications` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  `phone` VARCHAR(20) NOT NULL COMMENT '휴대폰 번호 (010-1234-5678)',
  `code` VARCHAR(6) NOT NULL COMMENT '인증번호 (6자리)',
  `verified` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '인증 완료 여부 (0: 미완료, 1: 완료)',
  `attempts` INT NOT NULL DEFAULT 0 COMMENT '인증 시도 횟수',
  `ip_address` VARCHAR(45) NULL COMMENT '요청 IP 주소',
  `user_agent` VARCHAR(255) NULL COMMENT '사용자 에이전트',
  `expires_at` DATETIME NOT NULL COMMENT '만료 시간 (발송 후 3분)',
  `verified_at` DATETIME NULL COMMENT '인증 완료 시간',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  
  INDEX `idx_phone` (`phone`),
  INDEX `idx_phone_verified` (`phone`, `verified`),
  INDEX `idx_expires_at` (`expires_at`),
  INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='휴대폰 인증번호 관리';

-- 2. users 테이블에 phone_verified 컬럼 추가
ALTER TABLE `users` 
ADD COLUMN IF NOT EXISTS `phone_verified` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '휴대폰 인증 완료 여부' AFTER `phone`,
ADD COLUMN IF NOT EXISTS `phone_verified_at` DATETIME NULL COMMENT '휴대폰 인증 완료 시간' AFTER `phone_verified`;

-- 3. users 테이블 인덱스 추가 (없을 경우에만)
CREATE INDEX IF NOT EXISTS `idx_phone_verified` ON `users` (`phone_verified`);

-- 4. 마이그레이션 완료 확인
SELECT 'phone_verifications 테이블 생성 완료' AS status;
SELECT 'users 테이블 수정 완료' AS status;
