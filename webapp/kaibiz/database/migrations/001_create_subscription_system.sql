-- ========================================
-- phone.kiam.kr 전면 개편 마이그레이션
-- Phase 1: 요금제 및 결제 시스템
-- ========================================

USE mysms_auth_dev;

-- ========================================
-- 1. subscription_plans (요금제 정의)
-- ========================================
CREATE TABLE IF NOT EXISTS subscription_plans (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    plan_type ENUM('free', 'basic', 'professional', 'enterprise') UNIQUE NOT NULL,
    plan_name VARCHAR(100) NOT NULL,
    description TEXT,
    
    -- 한도
    max_phone_numbers INT NOT NULL COMMENT '등록 가능 휴대폰 수',
    daily_sms_limit INT NOT NULL COMMENT '일일 SMS 한도',
    monthly_sms_limit INT NOT NULL COMMENT '월간 SMS 한도',
    
    -- 가격
    monthly_price DECIMAL(10,2) NOT NULL COMMENT '월 요금',
    annual_price DECIMAL(10,2) COMMENT '연 요금 (할인)',
    
    -- 특징
    features JSON COMMENT '요금제 특징 ["기능1", "기능2"]',
    
    -- 상태
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_active_order (is_active, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='요금제 정의 테이블';

-- 기본 요금제 데이터 삽입
INSERT INTO subscription_plans (plan_type, plan_name, description, max_phone_numbers, daily_sms_limit, monthly_sms_limit, monthly_price, annual_price, features, display_order) VALUES
('free', '무료 플랜', '개인 테스트용 무료 플랜', 1, 10, 100, 0.00, 0.00, 
 '["1개 휴대폰 등록", "월 100건 제한", "기본 이메일 지원"]', 1),
('basic', '베이직', '소규모 사업자용 플랜', 3, 150, 2000, 29000.00, 290000.00,
 '["3개 휴대폰 등록", "월 2,000건", "이메일 지원", "API 문서"]', 2),
('professional', '프로페셔널', '중소기업용 플랜', 10, 500, 10000, 99000.00, 990000.00,
 '["10개 휴대폰 등록", "월 10,000건", "우선 지원", "통계 대시보드", "Webhook 지원"]', 3),
('enterprise', '엔터프라이즈', '대기업용 플랜', 100, 2000, 100000, 299000.00, 2990000.00,
 '["최대 100개 휴대폰", "월 100,000건", "전담 지원", "커스텀 기능", "SLA 보장"]', 4);

-- ========================================
-- 2. subscriptions (사용자 구독)
-- ========================================
CREATE TABLE IF NOT EXISTS subscriptions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    plan_type ENUM('free', 'basic', 'professional', 'enterprise') NOT NULL,
    plan_name VARCHAR(100) NOT NULL,
    
    -- 요금제 한도
    max_phone_numbers INT NOT NULL DEFAULT 1,
    daily_sms_limit INT NOT NULL DEFAULT 150,
    monthly_sms_limit INT NOT NULL DEFAULT 2000,
    
    -- 요금
    monthly_price DECIMAL(10,2) NOT NULL DEFAULT 0,
    
    -- 상태
    status ENUM('active', 'suspended', 'cancelled', 'expired') DEFAULT 'active',
    
    -- 기간
    start_date DATE NOT NULL,
    end_date DATE,
    next_billing_date DATE,
    
    -- 결제 정보
    payment_method ENUM('card', 'bank', 'virtual_account', 'free') DEFAULT 'free',
    pg_customer_id VARCHAR(100) COMMENT 'PG사 고객 ID (아임포트 등)',
    pg_subscription_id VARCHAR(100) COMMENT 'PG사 구독 ID',
    
    -- 자동 갱신
    auto_renew TINYINT(1) DEFAULT 1,
    
    -- 사용량 추적
    current_phone_count INT DEFAULT 0 COMMENT '현재 등록된 휴대폰 수',
    current_month_sms_count INT DEFAULT 0 COMMENT '이번 달 발송 건수',
    last_reset_date DATE COMMENT '월간 카운터 리셋 날짜',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_status (user_id, status),
    INDEX idx_end_date (end_date),
    INDEX idx_billing_date (next_billing_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='사용자 구독 정보';

-- ========================================
-- 3. payments (결제 내역)
-- ========================================
CREATE TABLE IF NOT EXISTS payments (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    subscription_id BIGINT,
    
    -- 결제 정보
    payment_type ENUM('subscription', 'recharge', 'upgrade') NOT NULL,
    amount DECIMAL(10,2) NOT NULL COMMENT '결제 금액',
    tax DECIMAL(10,2) DEFAULT 0 COMMENT '부가세',
    total_amount DECIMAL(10,2) NOT NULL COMMENT '총 금액',
    
    -- PG 정보
    pg_provider VARCHAR(50) COMMENT 'iamport, inicis 등',
    pg_transaction_id VARCHAR(100) UNIQUE COMMENT 'PG사 거래 ID',
    pg_receipt_url VARCHAR(500) COMMENT '영수증 URL',
    
    -- 결제 수단
    payment_method ENUM('card', 'bank', 'virtual_account', 'phone', 'free') NOT NULL,
    card_name VARCHAR(100) COMMENT '카드사명',
    card_number VARCHAR(20) COMMENT '카드번호 (마스킹)',
    
    -- 상태
    status ENUM('pending', 'completed', 'failed', 'cancelled', 'refunded') DEFAULT 'pending',
    
    -- 날짜
    payment_date TIMESTAMP NULL COMMENT '결제 완료 시각',
    cancelled_at TIMESTAMP NULL,
    refunded_at TIMESTAMP NULL,
    
    -- 메모
    memo TEXT,
    error_message TEXT COMMENT '결제 실패 사유',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (subscription_id) REFERENCES subscriptions(id) ON DELETE SET NULL,
    INDEX idx_user_date (user_id, payment_date),
    INDEX idx_pg_transaction (pg_transaction_id),
    INDEX idx_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
COMMENT='결제 내역';

-- ========================================
-- 결과 확인
-- ========================================
SELECT 
    'subscription_plans' as table_name, 
    COUNT(*) as row_count 
FROM subscription_plans
UNION ALL
SELECT 
    'subscriptions' as table_name, 
    COUNT(*) as row_count 
FROM subscriptions
UNION ALL
SELECT 
    'payments' as table_name, 
    COUNT(*) as row_count 
FROM payments;

SHOW TABLES LIKE '%subscription%';
SHOW TABLES LIKE 'payments';
