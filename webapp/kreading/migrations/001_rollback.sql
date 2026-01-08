-- ============================================================================
-- 휴대폰 인증 시스템 롤백 SQL
-- 작성일: 2026-01-04
-- 목적: phone_verifications 테이블 삭제 및 users 테이블 원복
-- ============================================================================

-- 1. users 테이블에서 추가된 컬럼 제거
ALTER TABLE `users` 
DROP INDEX IF EXISTS `idx_phone_verified`,
DROP COLUMN IF EXISTS `phone_verified_at`,
DROP COLUMN IF EXISTS `phone_verified`;

-- 2. phone_verifications 테이블 삭제
DROP TABLE IF EXISTS `phone_verifications`;

-- 3. 롤백 완료 확인
SELECT 'phone_verifications 테이블 삭제 완료' AS status;
SELECT 'users 테이블 원복 완료' AS status;
