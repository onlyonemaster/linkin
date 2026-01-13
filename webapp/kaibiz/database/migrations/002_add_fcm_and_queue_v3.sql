-- ========================================
-- phone.kiam.kr Phase 1 마이그레이션 #2 (v3)
-- phone_numbers 테이블에 FCM 토큰 추가
-- sms_queue 테이블 생성
-- ========================================

USE mysms_auth_dev;

-- ========================================
-- 1. phone_numbers 테이블 수정 (FCM 토큰 추가)
-- ========================================

-- fcm_token 컬럼 추가 (존재하지 않을 때만)
ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS fcm_token VARCHAR(255) NULL AFTER phone;

-- fcm_token_updated_at 컬럼 추가
ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS fcm_token_updated_at TIMESTAMP NULL AFTER fcm_token;

-- fcm_verified 컬럼 추가
ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS fcm_verified TINYINT(1) DEFAULT 0 AFTER fcm_token_updated_at;

-- fcm_last_sync_at 컬럼 추가
ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS fcm_last_sync_at TIMESTAMP NULL AFTER fcm_verified;

-- kiam_member_id 컬럼 추가 (kiam.kr의 mem_id)
ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS kiam_member_id VARCHAR(50) NULL AFTER fcm_last_sync_at;

-- kiam_app_version 컬럼 추가
ALTER TABLE phone_numbers 
ADD COLUMN IF NOT EXISTS kiam_app_version VARCHAR(20) NULL AFTER kiam_member_id;

-- 인덱스 추가
CREATE INDEX IF NOT EXISTS idx_fcm_token ON phone_numbers(fcm_token);
CREATE INDEX IF NOT EXISTS idx_kiam_member_id ON phone_numbers(kiam_member_id);

-- ========================================
-- 2. sms_queue 테이블 생성
-- ========================================

CREATE TABLE IF NOT EXISTS sms_queue (
  id BIGINT(20) NOT NULL AUTO_INCREMENT,
  api_key_id BIGINT(20) NOT NULL COMMENT 'api_keys.id',
  phone_number_id BIGINT(20) NOT NULL COMMENT 'phone_numbers.id',
  recipient_phone VARCHAR(20) NOT NULL COMMENT '수신자 번호',
  message TEXT NOT NULL COMMENT '메시지 내용',
  fcm_token VARCHAR(255) NULL COMMENT 'FCM 푸시 토큰',
  
  -- 발송 상태
  status ENUM('pending', 'sent', 'delivered', 'failed', 'cancelled') NOT NULL DEFAULT 'pending',
  
  -- 발송 시도
  send_attempts INT(11) DEFAULT 0 COMMENT '발송 시도 횟수',
  max_attempts INT(11) DEFAULT 3 COMMENT '최대 시도 횟수',
  
  -- 시간 정보
  scheduled_at TIMESTAMP NULL COMMENT '예약 발송 시간',
  sent_at TIMESTAMP NULL COMMENT '실제 발송 시간',
  delivered_at TIMESTAMP NULL COMMENT '수신 확인 시간',
  failed_at TIMESTAMP NULL COMMENT '실패 시간',
  
  -- 에러 정보
  error_code VARCHAR(50) NULL,
  error_message TEXT NULL,
  
  -- FCM 푸시 정보
  fcm_message_id VARCHAR(255) NULL COMMENT 'FCM 메시지 ID',
  fcm_sent_at TIMESTAMP NULL COMMENT 'FCM 푸시 전송 시간',
  fcm_response TEXT NULL COMMENT 'FCM 응답',
  
  -- kiam.kr SMS 시스템 연동
  kiam_mms_idx BIGINT(20) NULL COMMENT 'Gn_MMS.idx',
  kiam_push_idx BIGINT(20) NULL COMMENT 'Gn_MMS_PUSH.idx',
  
  -- 메타데이터
  request_data JSON NULL COMMENT '원본 요청 데이터',
  response_data JSON NULL COMMENT '응답 데이터',
  
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  
  PRIMARY KEY (id),
  INDEX idx_api_key_id (api_key_id),
  INDEX idx_phone_number_id (phone_number_id),
  INDEX idx_recipient_phone (recipient_phone),
  INDEX idx_status (status),
  INDEX idx_scheduled_at (scheduled_at),
  INDEX idx_created_at (created_at),
  INDEX idx_fcm_token (fcm_token),
  INDEX idx_kiam_mms_idx (kiam_mms_idx)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='SMS 발송 큐 (FCM 푸시 기반)';

-- ========================================
-- 3. fcm_sync_log 테이블 생성 (FCM 토큰 동기화 로그)
-- ========================================

CREATE TABLE IF NOT EXISTS fcm_sync_log (
  id BIGINT(20) NOT NULL AUTO_INCREMENT,
  phone_number_id BIGINT(20) NOT NULL COMMENT 'phone_numbers.id',
  phone VARCHAR(20) NOT NULL,
  
  -- 동기화 정보
  sync_type ENUM('auto', 'manual', 'api') NOT NULL DEFAULT 'auto',
  
  -- kiam.kr DB 조회 결과
  kiam_member_id VARCHAR(50) NULL,
  fcm_token VARCHAR(255) NULL,
  app_version VARCHAR(20) NULL,
  last_activity TIMESTAMP NULL,
  
  -- 동기화 상태
  sync_status ENUM('success', 'failed', 'partial') NOT NULL,
  error_message TEXT NULL,
  
  -- 메타데이터
  request_data JSON NULL,
  response_data JSON NULL,
  
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  
  PRIMARY KEY (id),
  INDEX idx_phone_number_id (phone_number_id),
  INDEX idx_phone (phone),
  INDEX idx_sync_status (sync_status),
  INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='FCM 토큰 동기화 로그';

-- ========================================
-- 4. 초기 데이터 확인
-- ========================================

-- 현재 등록된 발신번호 조회
SELECT 
  id,
  user_id,
  phone,
  fcm_token,
  verified,
  status,
  created_at
FROM phone_numbers
ORDER BY created_at DESC
LIMIT 10;

-- 구독 정보 조회
SELECT 
  u.name AS user_name,
  pn.phone,
  pn.fcm_token,
  s.plan_type,
  s.status AS subscription_status
FROM phone_numbers pn
JOIN users u ON pn.user_id = u.id
LEFT JOIN subscriptions s ON u.id = s.user_id
ORDER BY pn.created_at DESC
LIMIT 10;
