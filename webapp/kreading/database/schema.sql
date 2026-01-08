-- ============================================================
-- 국민AI역량진흥문화원 웹사이트 '아리'
-- 데이터베이스 추가 테이블 스키마
-- ============================================================
-- 작성일: 2025-12-28
-- 데이터베이스: kreadingdb
-- DBMS: MariaDB 10.6.24
-- ============================================================

-- 데이터베이스 선택
USE kreadingdb;

-- ============================================================
-- 1. content_blocks (콘텐츠 블록)
-- 목적: 페이지 내 재사용 가능한 콘텐츠 블록 관리
-- ============================================================

CREATE TABLE IF NOT EXISTS `content_blocks` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `block_type` VARCHAR(50) NOT NULL COMMENT '블록 타입 (text, image, video, html, widget)',
  `block_key` VARCHAR(100) NOT NULL COMMENT '블록 고유 키 (재사용 식별자)',
  `title` VARCHAR(255) NOT NULL COMMENT '블록 제목',
  `content` LONGTEXT NULL COMMENT '블록 내용',
  `content_json` JSON NULL COMMENT '구조화된 콘텐츠 (JSON)',
  `order_index` INT(11) DEFAULT 0 COMMENT '정렬 순서',
  `is_reusable` TINYINT(1) DEFAULT 1 COMMENT '재사용 가능 여부',
  `is_active` TINYINT(1) DEFAULT 1 COMMENT '활성 상태',
  `created_by` BIGINT(20) UNSIGNED NOT NULL COMMENT '생성자 ID',
  `updated_by` BIGINT(20) UNSIGNED NULL COMMENT '수정자 ID',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_block_key` (`block_key`),
  KEY `idx_block_type` (`block_type`),
  KEY `idx_is_reusable` (`is_reusable`),
  KEY `idx_created_by` (`created_by`),
  CONSTRAINT `fk_content_blocks_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `fk_content_blocks_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='콘텐츠 블록';

-- ============================================================
-- 2. page_blocks (페이지-블록 연결)
-- 목적: 페이지와 콘텐츠 블록의 연결 관계
-- ============================================================

CREATE TABLE IF NOT EXISTS `page_blocks` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_id` BIGINT(20) UNSIGNED NOT NULL COMMENT '페이지 ID',
  `block_id` BIGINT(20) UNSIGNED NOT NULL COMMENT '블록 ID',
  `section` VARCHAR(50) DEFAULT 'main' COMMENT '섹션 (main, sidebar, footer 등)',
  `order_index` INT(11) DEFAULT 0 COMMENT '정렬 순서',
  `is_visible` TINYINT(1) DEFAULT 1 COMMENT '표시 여부',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_page_block` (`page_id`, `block_id`, `section`),
  KEY `idx_page_id` (`page_id`),
  KEY `idx_block_id` (`block_id`),
  KEY `idx_section` (`section`),
  CONSTRAINT `fk_page_blocks_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_page_blocks_block` FOREIGN KEY (`block_id`) REFERENCES `content_blocks` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='페이지-블록 연결';

-- ============================================================
-- 3. images (이미지 관리)
-- 목적: 업로드된 이미지 메타데이터 관리
-- ============================================================

CREATE TABLE IF NOT EXISTS `images` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `filename` VARCHAR(255) NOT NULL COMMENT '파일명',
  `original_filename` VARCHAR(255) NOT NULL COMMENT '원본 파일명',
  `file_path` VARCHAR(500) NOT NULL COMMENT '파일 경로',
  `file_url` VARCHAR(500) NOT NULL COMMENT '파일 URL',
  `mime_type` VARCHAR(100) NULL COMMENT 'MIME 타입',
  `file_size` BIGINT(20) DEFAULT 0 COMMENT '파일 크기 (bytes)',
  `width` INT(11) NULL COMMENT '이미지 너비 (px)',
  `height` INT(11) NULL COMMENT '이미지 높이 (px)',
  `alt_text` VARCHAR(255) NULL COMMENT 'ALT 텍스트 (접근성)',
  `caption` TEXT NULL COMMENT '캡션',
  `description` TEXT NULL COMMENT '설명',
  `category` VARCHAR(50) DEFAULT 'general' COMMENT '카테고리 (intro, activities, achievements 등)',
  `is_public` TINYINT(1) DEFAULT 1 COMMENT '공개 여부',
  `uploaded_by` BIGINT(20) UNSIGNED NOT NULL COMMENT '업로드자 ID',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  KEY `idx_filename` (`filename`),
  KEY `idx_category` (`category`),
  KEY `idx_uploaded_by` (`uploaded_by`),
  KEY `idx_is_public` (`is_public`),
  CONSTRAINT `fk_images_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='이미지 관리';

-- ============================================================
-- 4. settings (시스템 설정)
-- 목적: 사이트 전반 설정 (key-value 저장소)
-- ============================================================

CREATE TABLE IF NOT EXISTS `settings` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_group` VARCHAR(50) NOT NULL COMMENT '설정 그룹 (general, seo, email 등)',
  `setting_key` VARCHAR(100) NOT NULL COMMENT '설정 키',
  `setting_value` LONGTEXT NULL COMMENT '설정 값',
  `setting_type` VARCHAR(20) DEFAULT 'string' COMMENT '값 타입 (string, number, boolean, json)',
  `description` VARCHAR(500) NULL COMMENT '설명',
  `is_public` TINYINT(1) DEFAULT 0 COMMENT '공개 여부 (프론트엔드 노출)',
  `updated_by` BIGINT(20) UNSIGNED NULL COMMENT '수정자 ID',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_setting` (`setting_group`, `setting_key`),
  KEY `idx_setting_group` (`setting_group`),
  KEY `idx_is_public` (`is_public`),
  CONSTRAINT `fk_settings_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='시스템 설정';

-- ============================================================
-- 5. categories (카테고리)
-- 목적: 페이지/게시글 분류 (계층 구조 지원)
-- ============================================================

CREATE TABLE IF NOT EXISTS `categories` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `parent_id` BIGINT(20) UNSIGNED NULL COMMENT '부모 카테고리 ID',
  `name` VARCHAR(100) NOT NULL COMMENT '카테고리명',
  `slug` VARCHAR(100) NOT NULL COMMENT 'URL 슬러그',
  `description` TEXT NULL COMMENT '설명',
  `icon` VARCHAR(100) NULL COMMENT '아이콘 (Font Awesome 등)',
  `color` VARCHAR(20) NULL COMMENT '색상 (HEX)',
  `order_index` INT(11) DEFAULT 0 COMMENT '정렬 순서',
  `is_active` TINYINT(1) DEFAULT 1 COMMENT '활성 상태',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_slug` (`slug`),
  KEY `idx_parent_id` (`parent_id`),
  KEY `idx_is_active` (`is_active`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='카테고리';

-- ============================================================
-- 6. page_categories (페이지-카테고리 연결)
-- 목적: 페이지와 카테고리의 다대다 관계
-- ============================================================

CREATE TABLE IF NOT EXISTS `page_categories` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_id` BIGINT(20) UNSIGNED NOT NULL COMMENT '페이지 ID',
  `category_id` BIGINT(20) UNSIGNED NOT NULL COMMENT '카테고리 ID',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_page_category` (`page_id`, `category_id`),
  KEY `idx_page_id` (`page_id`),
  KEY `idx_category_id` (`category_id`),
  CONSTRAINT `fk_page_categories_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_page_categories_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='페이지-카테고리 연결';

-- ============================================================
-- 7. tags (태그)
-- 목적: 페이지/게시글 태깅
-- ============================================================

CREATE TABLE IF NOT EXISTS `tags` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(50) NOT NULL COMMENT '태그명',
  `slug` VARCHAR(50) NOT NULL COMMENT 'URL 슬러그',
  `description` VARCHAR(255) NULL COMMENT '설명',
  `usage_count` INT(11) DEFAULT 0 COMMENT '사용 횟수',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_slug` (`slug`),
  KEY `idx_usage_count` (`usage_count`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='태그';

-- ============================================================
-- 8. page_tags (페이지-태그 연결)
-- 목적: 페이지와 태그의 다대다 관계
-- ============================================================

CREATE TABLE IF NOT EXISTS `page_tags` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `page_id` BIGINT(20) UNSIGNED NOT NULL COMMENT '페이지 ID',
  `tag_id` BIGINT(20) UNSIGNED NOT NULL COMMENT '태그 ID',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_page_tag` (`page_id`, `tag_id`),
  KEY `idx_page_id` (`page_id`),
  KEY `idx_tag_id` (`tag_id`),
  CONSTRAINT `fk_page_tags_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_page_tags_tag` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='페이지-태그 연결';

-- ============================================================
-- 완료 메시지
-- ============================================================

SELECT '✅ 추가 테이블 스키마 생성 완료!' AS status,
       '8개 테이블 생성: content_blocks, page_blocks, images, settings, categories, page_categories, tags, page_tags' AS message;
