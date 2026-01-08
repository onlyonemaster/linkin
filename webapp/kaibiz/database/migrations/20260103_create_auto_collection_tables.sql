-- ==================================================
-- K-AIBA Platform - Auto Collection System Tables
-- Phase 2: Database Schema
-- Created: 2026-01-03
-- ==================================================

-- 1. 정책사업 수집 소스 관리 테이블
CREATE TABLE IF NOT EXISTS `policy_sources` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL COMMENT '소스명',
    `type` ENUM('api', 'crawling', 'rss', 'search') NOT NULL COMMENT '수집 방식',
    `url` TEXT NOT NULL COMMENT '수집 URL',
    `config` JSON NULL COMMENT '설정 정보 (API 키, 파라미터 등)',
    `keywords` JSON NULL COMMENT '검색 키워드 목록',
    `is_active` BOOLEAN DEFAULT TRUE COMMENT '활성화 여부',
    `collect_interval` INT DEFAULT 86400 COMMENT '수집 주기 (초)',
    `last_collected_at` DATETIME NULL COMMENT '마지막 수집 시간',
    `success_count` INT DEFAULT 0 COMMENT '성공 횟수',
    `fail_count` INT DEFAULT 0 COMMENT '실패 횟수',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_type` (`type`),
    INDEX `idx_is_active` (`is_active`),
    INDEX `idx_last_collected` (`last_collected_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='정책사업 수집 소스';

-- 2. 원본 데이터 임시 저장 테이블
CREATE TABLE IF NOT EXISTS `policy_raw_data` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `source_id` INT UNSIGNED NOT NULL COMMENT '수집 소스 ID',
    `url_hash` VARCHAR(64) NOT NULL COMMENT 'URL 해시 (중복 체크용)',
    `original_url` TEXT NOT NULL COMMENT '원본 URL',
    `title` VARCHAR(500) NOT NULL COMMENT '제목',
    `content` LONGTEXT NULL COMMENT '원본 내용',
    `html` LONGTEXT NULL COMMENT '원본 HTML',
    `metadata` JSON NULL COMMENT '메타데이터',
    `status` ENUM('pending', 'analyzing', 'analyzed', 'approved', 'rejected', 'duplicate') DEFAULT 'pending' COMMENT '처리 상태',
    `collected_at` DATETIME NOT NULL COMMENT '수집 시간',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`source_id`) REFERENCES `policy_sources`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `uk_url_hash` (`url_hash`),
    INDEX `idx_status` (`status`),
    INDEX `idx_collected_at` (`collected_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='정책사업 원본 데이터';

-- 3. AI 분석 결과 테이블
CREATE TABLE IF NOT EXISTS `policy_analysis_results` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `raw_data_id` INT UNSIGNED NOT NULL COMMENT '원본 데이터 ID',
    `relevance_score` DECIMAL(5,2) DEFAULT 0.00 COMMENT '관련성 점수 (0-100)',
    `is_relevant` BOOLEAN DEFAULT FALSE COMMENT '관련성 여부',
    `extracted_data` JSON NULL COMMENT '추출된 정보 (사업명, 예산, 기간 등)',
    `categories` JSON NULL COMMENT '자동 분류 카테고리',
    `tags` JSON NULL COMMENT '태그',
    `summary` TEXT NULL COMMENT 'AI 생성 요약',
    `ai_model` VARCHAR(50) NULL COMMENT '사용된 AI 모델',
    `tokens_used` INT DEFAULT 0 COMMENT '사용된 토큰 수',
    `cost_usd` DECIMAL(10,6) DEFAULT 0.000000 COMMENT '비용 (USD)',
    `analyzed_at` DATETIME NOT NULL COMMENT '분석 시간',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`raw_data_id`) REFERENCES `policy_raw_data`(`id`) ON DELETE CASCADE,
    INDEX `idx_relevance_score` (`relevance_score`),
    INDEX `idx_is_relevant` (`is_relevant`),
    INDEX `idx_analyzed_at` (`analyzed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='AI 분석 결과';

-- 4. 수집 로그 테이블
CREATE TABLE IF NOT EXISTS `policy_collection_logs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `source_id` INT UNSIGNED NOT NULL COMMENT '소스 ID',
    `status` ENUM('success', 'failed', 'partial') NOT NULL COMMENT '수집 상태',
    `items_found` INT DEFAULT 0 COMMENT '발견된 항목 수',
    `items_new` INT DEFAULT 0 COMMENT '신규 항목 수',
    `items_duplicate` INT DEFAULT 0 COMMENT '중복 항목 수',
    `error_message` TEXT NULL COMMENT '오류 메시지',
    `execution_time` INT DEFAULT 0 COMMENT '실행 시간 (초)',
    `collected_at` DATETIME NOT NULL COMMENT '수집 시간',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`source_id`) REFERENCES `policy_sources`(`id`) ON DELETE CASCADE,
    INDEX `idx_status` (`status`),
    INDEX `idx_collected_at` (`collected_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='수집 로그';

-- 5. 기존 policy_projects 테이블에 필드 추가
ALTER TABLE `policy_projects` 
ADD COLUMN IF NOT EXISTS `source_type` ENUM('manual', 'auto') DEFAULT 'manual' COMMENT '등록 방식' AFTER `status`,
ADD COLUMN IF NOT EXISTS `raw_data_id` INT UNSIGNED NULL COMMENT '원본 데이터 ID' AFTER `source_type`,
ADD COLUMN IF NOT EXISTS `analysis_id` INT UNSIGNED NULL COMMENT '분석 결과 ID' AFTER `raw_data_id`,
ADD COLUMN IF NOT EXISTS `reviewed_at` DATETIME NULL COMMENT '검토 완료 시간' AFTER `created_at`,
ADD COLUMN IF NOT EXISTS `reviewed_by` INT UNSIGNED NULL COMMENT '검토자 ID' AFTER `reviewed_at`,
ADD INDEX IF NOT EXISTS `idx_source_type` (`source_type`),
ADD INDEX IF NOT EXISTS `idx_reviewed_at` (`reviewed_at`);

-- 6. 핀매칭 신청 테이블
CREATE TABLE IF NOT EXISTS `pinmatching_applications` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NOT NULL COMMENT '회원 ID',
    `company_name` VARCHAR(200) NOT NULL COMMENT '업체명',
    `business_number` VARCHAR(20) NULL COMMENT '사업자등록번호',
    `contact_name` VARCHAR(100) NOT NULL COMMENT '담당자명',
    `contact_phone` VARCHAR(20) NOT NULL COMMENT '연락처',
    `contact_email` VARCHAR(100) NOT NULL COMMENT '이메일',
    `company_info` JSON NULL COMMENT '업체 정보',
    `needs_info` JSON NULL COMMENT '필요 정보',
    `interest_info` JSON NULL COMMENT '관심 정보',
    `status` ENUM('active', 'paused', 'cancelled') DEFAULT 'active' COMMENT '상태',
    `is_paid` BOOLEAN DEFAULT FALSE COMMENT '유료 전환 여부',
    `last_matched_at` DATETIME NULL COMMENT '마지막 매칭 시간',
    `match_count` INT DEFAULT 0 COMMENT '매칭 횟수',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_status` (`status`),
    INDEX `idx_is_paid` (`is_paid`),
    INDEX `idx_last_matched_at` (`last_matched_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='핀매칭 신청';

-- 7. 핀매칭 결과 테이블
CREATE TABLE IF NOT EXISTS `pinmatching_results` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `application_id` INT UNSIGNED NOT NULL COMMENT '신청 ID',
    `policy_project_id` BIGINT UNSIGNED NOT NULL COMMENT '정책사업 ID',
    `match_score` DECIMAL(5,2) DEFAULT 0.00 COMMENT '매칭 점수 (0-100)',
    `match_reason` TEXT NULL COMMENT '매칭 사유',
    `status` ENUM('pending', 'sent', 'read', 'applied') DEFAULT 'pending' COMMENT '상태',
    `sent_at` DATETIME NULL COMMENT '전송 시간',
    `read_at` DATETIME NULL COMMENT '읽은 시간',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`application_id`) REFERENCES `pinmatching_applications`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`policy_project_id`) REFERENCES `policy_projects`(`id`) ON DELETE CASCADE,
    INDEX `idx_status` (`status`),
    INDEX `idx_match_score` (`match_score`),
    INDEX `idx_sent_at` (`sent_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='핀매칭 결과';

-- 8. SMS 발송 로그 테이블
CREATE TABLE IF NOT EXISTS `sms_logs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` BIGINT UNSIGNED NULL COMMENT '회원 ID',
    `phone_number` VARCHAR(20) NOT NULL COMMENT '수신 번호',
    `message` TEXT NOT NULL COMMENT '메시지 내용',
    `type` VARCHAR(50) NOT NULL COMMENT '유형 (pinmatching, notification 등)',
    `reference_id` INT UNSIGNED NULL COMMENT '참조 ID',
    `status` ENUM('pending', 'sent', 'failed') DEFAULT 'pending' COMMENT '발송 상태',
    `provider` VARCHAR(50) NULL COMMENT 'SMS 제공사',
    `provider_message_id` VARCHAR(100) NULL COMMENT '제공사 메시지 ID',
    `error_message` TEXT NULL COMMENT '오류 메시지',
    `sent_at` DATETIME NULL COMMENT '발송 시간',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_type` (`type`),
    INDEX `idx_sent_at` (`sent_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='SMS 발송 로그';

-- ==================================================
-- 초기 데이터 삽입
-- ==================================================

-- 기본 정책사업 수집 소스
INSERT INTO `policy_sources` (`name`, `type`, `url`, `keywords`, `is_active`, `collect_interval`) VALUES
('중소벤처기업부', 'crawling', 'https://www.mss.go.kr/', '["중소기업", "벤처기업", "지원사업", "R&D"]', TRUE, 86400),
('K-Startup', 'crawling', 'https://www.k-startup.go.kr/', '["창업지원", "스타트업", "지원사업"]', TRUE, 86400),
('NIPA (정보통신산업진흥원)', 'crawling', 'https://www.nipa.kr/', '["ICT", "AI", "정보통신", "지원사업"]', TRUE, 86400),
('정부24', 'search', 'https://www.gov.kr/', '["사업공고", "지원사업"]', TRUE, 86400);
