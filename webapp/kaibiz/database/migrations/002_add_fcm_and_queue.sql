-- ========================================
-- phone.kiam.kr Phase 1 마이그레이션 #2
-- phone_numbers 테이블에 FCM 토큰 추가
-- ========================================

USE mysms_auth_dev;

-- ========================================
-- 1. phone_numbers 테이블 수정 (FCM 토큰 추가)
-- ========================================

-- FCM 토큰 관련 컬럼 추가
ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS fcm_token VARCHAR(255) AFTER phone 
    COMMENT 'Google FCM 토큰 (kiam.kr 앱에서 가져옴)';

ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS fcm_token_updated_at TIMESTAMP NULL AFTER fcm_token
    COMMENT 'FCM 토큰 마지막 업데이트 시각';

ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS kiam_member_id VARCHAR(20) AFTER fcm_token_updated_at
    COMMENT 'kiam.kr 회원 ID (Gn_MMS_Number.mem_id)';

ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS app_version VARCHAR(20) AFTER kiam_member_id
    COMMENT 'kiam.kr 앱 버전';

ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS last_active_at TIMESTAMP NULL AFTER app_version
    COMMENT '앱 마지막 활동 시각';

-- 인덱스 추가
ALTER TABLE phone_numbers 
ADD INDEX IF NOT EXISTS idx_fcm_token (fcm_token);

ALTER TABLE phone_numbers 
ADD INDEX IF NOT EXISTS idx_kiam_member (kiam_member_id);

-- ========================================
-- 2. api_keys 테이블 수정
-- ========================================

ALTER TABLE api_keys 
ADD COLUMN IF NOT EXISTS default_sender_phone_id BIGINT AFTER domain
    COMMENT '기본 발신번호 ID';

ALTER TABLE api_keys 
ADD COLUMN IF NOT EXISTS webhook_url VARCHAR(500) AFTER default_sender_phone_id
    COMMENT '발송 결과 콜백 URL';

ALTER TABLE api_keys 
ADD COLUMN IF NOT EXISTS ip_whitelist TEXT AFTER webhook_url
    COMMENT 'IP 화이트리스트 (JSON 배열)';

-- 외래키 추가 (이미 있으면 무시)
SET @fk_exists = (SELECT COUNT(*) FROM information_schema.KEY_COLUMN_USAGE 
                  WHERE TABLE_SCHEMA = 'mysms_auth_dev' 
                  AND TABLE_NAME = 'api_keys' 
                  AND CONSTRAINT_NAME = 'fk_api_keys_phone');

SET @sql = IF(@fk_exists = 0,
    'ALTER TABLE api_keys ADD CONSTRAINT fk_api_keys_phone 
     FOREIGN KEY (default_sender_phone_id) REFERENCES phone_numbers(id) ON DELETE SET NULL',
    'SELECT "Foreign key already exists"');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- ========================================
-- 3. sms_queue 테이블 생성 (FCM 푸시 큐)
-- ========================================

CREATE TABLE IF NOT EXISTS sms_queue (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    request_id VARCHAR(32) UNIQUE NOT NULL COMMENT '발송 요청 ID',
    
    -- 사용자 정보
    user_id BIGINT NOT NULL,
    api_key_id BIGINT NOT NULL,
    phone_number_id BIGINT NOT NULL COMMENT '발신번호 ID',
    
    -- 메시지 정보
    recipient_phone VARCHAR(20) NOT NULL COMMENT '수신자 전화번호',
    message TEXT NOT NULL COMMENT '메시지 내용',
    
    -- FCM 정보
    fcm_token VARCHAR(255) NOT NULL COMMENT 'FCM 토큰',
    fcm_push_sent_at TIMESTAMP NULL COMMENT 'FCM 푸시 전송 시각',
    fcm_response TEXT COMMENT 'FCM 응답',
    
    -- kiam.kr 연동
    kiam_gn_mms_idx INT COMMENT 'kiam.kr Gn_MMS 테이블 idx',
    
    -- 상태
    status ENUM('pending', 'fcm_sent', 'delivered', 'failed') DEFAULT 'pending',
    error_message TEXT COMMENT '오류 메시지',
    
    -- 시간
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sent_at TIMESTAMP NULL COMMENT '실제 발송 시각',
    delivered_at TIMESTAMP NULL COMMENT '전달 완료 시각',
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (api_key_id) REFERENCES api_keys(id) ON DELETE CASCADE,
    FOREIGN KEY (phone_number_id) REFERENCES phone_numbers(id) ON DELETE CASCADE,
    
    INDEX idx_status_created (status, created_at),
    INDEX idx_fcm_token (fcm_token),
    INDEX idx_request_id (request_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='SMS 발송 큐 (FCM 푸시 관리)';

-- ========================================
-- 4. subscriptions 테이블 업데이트 (기존 데이터 유지)
-- ========================================

-- 새 컬럼 추가
ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS plan_name VARCHAR(100) AFTER plan_type
    COMMENT '요금제 이름';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS max_phone_numbers INT DEFAULT 1 AFTER plan_name
    COMMENT '등록 가능 휴대폰 수';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS daily_sms_limit INT DEFAULT 150 AFTER max_phone_numbers
    COMMENT '일일 SMS 한도';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS monthly_sms_limit INT DEFAULT 2000 AFTER daily_sms_limit
    COMMENT '월간 SMS 한도';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS start_date DATE AFTER monthly_sms_limit
    COMMENT '구독 시작일';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS end_date DATE AFTER start_date
    COMMENT '구독 종료일';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS next_billing_date DATE AFTER end_date
    COMMENT '다음 결제일';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS payment_method ENUM('card','bank','virtual_account','free') DEFAULT 'free' AFTER next_billing_date;

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS pg_customer_id VARCHAR(100) AFTER payment_method
    COMMENT 'PG사 고객 ID';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS pg_subscription_id VARCHAR(100) AFTER pg_customer_id
    COMMENT 'PG사 구독 ID';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS current_phone_count INT DEFAULT 0 AFTER pg_subscription_id
    COMMENT '현재 등록된 휴대폰 수';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS current_month_sms_count INT DEFAULT 0 AFTER current_phone_count
    COMMENT '이번 달 발송 건수';

ALTER TABLE subscriptions 
ADD COLUMN IF NOT EXISTS last_reset_date DATE AFTER current_month_sms_count
    COMMENT '월간 카운터 리셋 날짜';

-- 기존 데이터 업데이트
UPDATE subscriptions s
JOIN subscription_plans sp ON s.plan_type = sp.plan_type
SET 
    s.plan_name = sp.plan_name,
    s.max_phone_numbers = sp.max_phone_numbers,
    s.daily_sms_limit = sp.daily_sms_limit,
    s.monthly_sms_limit = sp.monthly_sms_limit,
    s.start_date = DATE(s.started_at),
    s.end_date = IF(s.expires_at IS NOT NULL, DATE(s.expires_at), NULL),
    s.current_phone_count = s.phone_count
WHERE s.plan_name IS NULL;

-- ========================================
-- 결과 확인
-- ========================================

SELECT 'phone_numbers' as table_name, 
       COUNT(*) as total_rows,
       SUM(CASE WHEN fcm_token IS NOT NULL THEN 1 ELSE 0 END) as with_fcm_token
FROM phone_numbers

UNION ALL

SELECT 'api_keys' as table_name,
       COUNT(*) as total_rows,
       SUM(CASE WHEN default_sender_phone_id IS NOT NULL THEN 1 ELSE 0 END) as with_default_sender
FROM api_keys

UNION ALL

SELECT 'sms_queue' as table_name,
       COUNT(*) as total_rows,
       0 as extra_info
FROM sms_queue

UNION ALL

SELECT 'subscriptions' as table_name,
       COUNT(*) as total_rows,
       SUM(CASE WHEN plan_name IS NOT NULL THEN 1 ELSE 0 END) as with_plan_name
FROM subscriptions;

-- 테이블 구조 확인
SHOW CREATE TABLE phone_numbers\G
SHOW CREATE TABLE sms_queue\G
