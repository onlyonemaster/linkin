/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.6.24-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: kreadingdb
-- ------------------------------------------------------
-- Server version	10.6.24-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `analytics`
--

DROP TABLE IF EXISTS `analytics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `analytics` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date` date NOT NULL,
  `page_views` int(11) DEFAULT 0,
  `unique_visitors` int(11) DEFAULT 0,
  `bounce_rate` decimal(5,2) DEFAULT NULL,
  `avg_session_duration` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_date` (`date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned DEFAULT NULL COMMENT '사용자 ID',
  `action` varchar(50) NOT NULL COMMENT '액션 (create, update, delete 등)',
  `resource_type` varchar(100) NOT NULL COMMENT '리소스 타입',
  `resource_id` bigint(20) unsigned DEFAULT NULL COMMENT '리소스 ID',
  `old_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT '변경 전 데이터' CHECK (json_valid(`old_data`)),
  `new_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT '변경 후 데이터' CHECK (json_valid(`new_data`)),
  `ip_address` varchar(45) DEFAULT NULL COMMENT 'IP 주소',
  `user_agent` text DEFAULT NULL COMMENT 'User Agent',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user` (`user_id`,`created_at`),
  KEY `idx_resource` (`resource_type`,`resource_id`),
  KEY `idx_action` (`action`,`created_at`),
  CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='감사 로그';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL COMMENT '배너 제목',
  `image_url` varchar(500) NOT NULL COMMENT '이미지 URL',
  `link_url` varchar(500) DEFAULT NULL COMMENT '링크 URL',
  `target` varchar(20) DEFAULT '_self' COMMENT '링크 타겟',
  `display_order` int(11) DEFAULT 0 COMMENT '표시 순서',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '활성화 여부',
  `display_start_at` timestamp NULL DEFAULT NULL COMMENT '노출 시작일',
  `display_end_at` timestamp NULL DEFAULT NULL COMMENT '노출 종료일',
  `created_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  KEY `idx_display` (`is_active`,`display_start_at`,`display_end_at`,`display_order`),
  CONSTRAINT `banners_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='배너';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `boards`
--

DROP TABLE IF EXISTS `boards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `boards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `content` text DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `author_id` int(11) DEFAULT NULL,
  `views` int(11) DEFAULT 0,
  `status` enum('draft','published','hidden') DEFAULT 'draft',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_category` (`category`),
  KEY `idx_author` (`author_id`),
  KEY `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL COMMENT '부모 카테고리 ID',
  `name` varchar(100) NOT NULL COMMENT '카테고리명',
  `slug` varchar(100) NOT NULL COMMENT 'URL 슬러그',
  `description` text DEFAULT NULL COMMENT '설명',
  `icon` varchar(100) DEFAULT NULL COMMENT '아이콘 (Font Awesome 등)',
  `color` varchar(20) DEFAULT NULL COMMENT '색상 (HEX)',
  `order_index` int(11) DEFAULT 0 COMMENT '정렬 순서',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '활성 상태',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_slug` (`slug`),
  KEY `idx_parent_id` (`parent_id`),
  KEY `idx_is_active` (`is_active`),
  CONSTRAINT `fk_categories_parent` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='카테고리';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `content_blocks`
--

DROP TABLE IF EXISTS `content_blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `content_blocks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `block_type` varchar(50) NOT NULL COMMENT '블록 타입 (text, image, video, html, widget)',
  `block_key` varchar(100) NOT NULL COMMENT '블록 고유 키 (재사용 식별자)',
  `title` varchar(255) NOT NULL COMMENT '블록 제목',
  `content` longtext DEFAULT NULL COMMENT '블록 내용',
  `content_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT '구조화된 콘텐츠 (JSON)' CHECK (json_valid(`content_json`)),
  `order_index` int(11) DEFAULT 0 COMMENT '정렬 순서',
  `is_reusable` tinyint(1) DEFAULT 1 COMMENT '재사용 가능 여부',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '활성 상태',
  `created_by` bigint(20) unsigned NOT NULL COMMENT '생성자 ID',
  `updated_by` bigint(20) unsigned DEFAULT NULL COMMENT '수정자 ID',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_block_key` (`block_key`),
  KEY `idx_block_type` (`block_type`),
  KEY `idx_is_reusable` (`is_reusable`),
  KEY `idx_created_by` (`created_by`),
  KEY `fk_content_blocks_updated_by` (`updated_by`),
  CONSTRAINT `fk_content_blocks_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `fk_content_blocks_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='콘텐츠 블록';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `events`
--

DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL COMMENT '행사명',
  `description` text DEFAULT NULL COMMENT '행사 설명',
  `content` longtext DEFAULT NULL COMMENT '상세 내용',
  `event_type` varchar(50) DEFAULT 'seminar' COMMENT '행사 유형 (seminar, workshop, contest, etc)',
  `location` varchar(255) DEFAULT NULL COMMENT '장소',
  `start_date` datetime DEFAULT NULL COMMENT '시작 일시',
  `end_date` datetime DEFAULT NULL COMMENT '종료 일시',
  `registration_start` datetime DEFAULT NULL COMMENT '신청 시작일',
  `registration_end` datetime DEFAULT NULL COMMENT '신청 마감일',
  `max_participants` int(11) DEFAULT 0 COMMENT '최대 참가자 수',
  `current_participants` int(11) DEFAULT 0 COMMENT '현재 참가자 수',
  `status` enum('upcoming','ongoing','completed','cancelled') DEFAULT 'upcoming' COMMENT '상태',
  `is_featured` tinyint(1) DEFAULT 0 COMMENT '주요 행사 여부',
  `created_by` bigint(20) unsigned NOT NULL COMMENT '생성자 ID',
  `updated_by` bigint(20) unsigned DEFAULT NULL COMMENT '수정자 ID',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  KEY `idx_event_type` (`event_type`),
  KEY `idx_status` (`status`),
  KEY `idx_start_date` (`start_date`),
  KEY `idx_is_featured` (`is_featured`),
  KEY `idx_created_by` (`created_by`),
  KEY `fk_events_updated_by` (`updated_by`),
  CONSTRAINT `fk_events_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `fk_events_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='행사 정보';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `files`
--

DROP TABLE IF EXISTS `files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `files` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `original_filename` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint(20) DEFAULT NULL,
  `mime_type` varchar(100) DEFAULT NULL,
  `uploader_id` int(11) DEFAULT NULL,
  `uploaded_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_uploader` (`uploader_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `images`
--

DROP TABLE IF EXISTS `images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `images` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL COMMENT '파일명',
  `original_filename` varchar(255) NOT NULL COMMENT '원본 파일명',
  `file_path` varchar(500) NOT NULL COMMENT '파일 경로',
  `file_url` varchar(500) NOT NULL COMMENT '파일 URL',
  `mime_type` varchar(100) DEFAULT NULL COMMENT 'MIME 타입',
  `file_size` bigint(20) DEFAULT 0 COMMENT '파일 크기 (bytes)',
  `width` int(11) DEFAULT NULL COMMENT '이미지 너비 (px)',
  `height` int(11) DEFAULT NULL COMMENT '이미지 높이 (px)',
  `alt_text` varchar(255) DEFAULT NULL COMMENT 'ALT 텍스트 (접근성)',
  `caption` text DEFAULT NULL COMMENT '캡션',
  `description` text DEFAULT NULL COMMENT '설명',
  `category` varchar(50) DEFAULT 'general' COMMENT '카테고리 (intro, activities, achievements 등)',
  `is_public` tinyint(1) DEFAULT 1 COMMENT '공개 여부',
  `uploaded_by` bigint(20) unsigned NOT NULL COMMENT '업로드자 ID',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  KEY `idx_filename` (`filename`),
  KEY `idx_category` (`category`),
  KEY `idx_uploaded_by` (`uploaded_by`),
  KEY `idx_is_public` (`is_public`),
  CONSTRAINT `fk_images_uploaded_by` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='이미지 관리';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `menus`
--

DROP TABLE IF EXISTS `menus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `menus` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint(20) unsigned DEFAULT NULL COMMENT '상위 메뉴 ID',
  `location` enum('header','footer') NOT NULL COMMENT '메뉴 위치',
  `label` varchar(100) NOT NULL COMMENT '메뉴명',
  `url` varchar(500) NOT NULL COMMENT '링크 URL',
  `target` varchar(20) DEFAULT '_self' COMMENT '링크 타겟 (_self, _blank)',
  `display_order` int(11) DEFAULT 0 COMMENT '표시 순서',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '활성화 여부',
  `is_protected` tinyint(1) DEFAULT 0 COMMENT '필수 메뉴 보호 여부',
  `protection_reason` varchar(255) DEFAULT NULL COMMENT '보호 사유',
  `protected_by` bigint(20) unsigned DEFAULT NULL COMMENT '보호 설정자',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `parent_id` (`parent_id`),
  KEY `protected_by` (`protected_by`),
  KEY `idx_location` (`location`,`is_active`,`display_order`),
  KEY `idx_protected` (`is_protected`,`is_active`),
  CONSTRAINT `menus_ibfk_1` FOREIGN KEY (`parent_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE,
  CONSTRAINT `menus_ibfk_2` FOREIGN KEY (`protected_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='메뉴';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notices`
--

DROP TABLE IF EXISTS `notices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notices` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL COMMENT '제목',
  `content` longtext DEFAULT NULL COMMENT '내용',
  `author` varchar(100) DEFAULT NULL COMMENT '작성자',
  `is_pinned` tinyint(1) DEFAULT 0 COMMENT '상단 고정 여부',
  `view_count` int(11) DEFAULT 0 COMMENT '조회수',
  `status` enum('draft','published','archived') DEFAULT 'published' COMMENT '상태',
  `published_at` timestamp NULL DEFAULT NULL COMMENT '게시일',
  `created_by` bigint(20) unsigned NOT NULL COMMENT '생성자 ID',
  `updated_by` bigint(20) unsigned DEFAULT NULL COMMENT '수정자 ID',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  KEY `idx_is_pinned` (`is_pinned`),
  KEY `idx_status` (`status`),
  KEY `idx_published_at` (`published_at`),
  KEY `idx_created_by` (`created_by`),
  KEY `fk_notices_updated_by` (`updated_by`),
  CONSTRAINT `fk_notices_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `fk_notices_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='공지사항';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notification_preferences`
--

DROP TABLE IF EXISTS `notification_preferences`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notification_preferences` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `notify_review_requested` tinyint(1) DEFAULT 1,
  `notify_expiring_soon` tinyint(1) DEFAULT 1,
  `notify_permission_expiring` tinyint(1) DEFAULT 1,
  `notify_resource_restored` tinyint(1) DEFAULT 0,
  `notify_resource_deleted` tinyint(1) DEFAULT 1,
  `email_review_requested` tinyint(1) DEFAULT 1,
  `email_expiring_soon` tinyint(1) DEFAULT 1,
  `email_permission_expiring` tinyint(1) DEFAULT 1,
  `email_resource_deleted` tinyint(1) DEFAULT 1,
  `enable_daily_digest` tinyint(1) DEFAULT 0,
  `daily_digest_time` time DEFAULT '09:00:00',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user` (`user_id`),
  CONSTRAINT `notification_preferences_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='알림 설정';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL COMMENT '알림 받을 사용자',
  `type` varchar(50) NOT NULL COMMENT 'review_requested, expiring_soon 등',
  `title` varchar(255) NOT NULL COMMENT '알림 제목',
  `message` text NOT NULL COMMENT '알림 내용',
  `related_type` varchar(100) DEFAULT NULL COMMENT '연관 리소스 타입',
  `related_id` bigint(20) unsigned DEFAULT NULL COMMENT '리소스 ID',
  `action_url` varchar(500) DEFAULT NULL COMMENT '클릭 시 이동할 URL',
  `action_text` varchar(100) DEFAULT NULL COMMENT '버튼 텍스트',
  `priority` enum('low','medium','high') DEFAULT 'medium',
  `read_at` timestamp NULL DEFAULT NULL COMMENT '읽은 일시',
  `is_read` tinyint(1) DEFAULT 0,
  `email_sent` tinyint(1) DEFAULT 0,
  `email_sent_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_read` (`user_id`,`is_read`,`created_at`),
  KEY `idx_type` (`type`,`created_at`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='알림';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `page_blocks`
--

DROP TABLE IF EXISTS `page_blocks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `page_blocks` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `page_id` bigint(20) unsigned NOT NULL COMMENT '페이지 ID',
  `block_id` bigint(20) unsigned NOT NULL COMMENT '블록 ID',
  `section` varchar(50) DEFAULT 'main' COMMENT '섹션 (main, sidebar, footer 등)',
  `order_index` int(11) DEFAULT 0 COMMENT '정렬 순서',
  `is_visible` tinyint(1) DEFAULT 1 COMMENT '표시 여부',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_page_block` (`page_id`,`block_id`,`section`),
  KEY `idx_page_id` (`page_id`),
  KEY `idx_block_id` (`block_id`),
  KEY `idx_section` (`section`),
  CONSTRAINT `fk_page_blocks_block` FOREIGN KEY (`block_id`) REFERENCES `content_blocks` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_page_blocks_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='페이지-블록 연결';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `page_categories`
--

DROP TABLE IF EXISTS `page_categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `page_categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `page_id` bigint(20) unsigned NOT NULL COMMENT '페이지 ID',
  `category_id` bigint(20) unsigned NOT NULL COMMENT '카테고리 ID',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_page_category` (`page_id`,`category_id`),
  KEY `idx_page_id` (`page_id`),
  KEY `idx_category_id` (`category_id`),
  CONSTRAINT `fk_page_categories_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_page_categories_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='페이지-카테고리 연결';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `page_tags`
--

DROP TABLE IF EXISTS `page_tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `page_tags` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `page_id` bigint(20) unsigned NOT NULL COMMENT '페이지 ID',
  `tag_id` bigint(20) unsigned NOT NULL COMMENT '태그 ID',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_page_tag` (`page_id`,`tag_id`),
  KEY `idx_page_id` (`page_id`),
  KEY `idx_tag_id` (`tag_id`),
  CONSTRAINT `fk_page_tags_page` FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_page_tags_tag` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='페이지-태그 연결';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL COMMENT '페이지 제목',
  `slug` varchar(255) NOT NULL COMMENT 'URL 슬러그',
  `content` longtext DEFAULT NULL COMMENT '페이지 내용 (HTML)',
  `meta_title` varchar(255) DEFAULT NULL COMMENT 'SEO 타이틀',
  `meta_description` text DEFAULT NULL COMMENT 'SEO 설명',
  `meta_keywords` varchar(500) DEFAULT NULL COMMENT 'SEO 키워드',
  `status` enum('draft','review','published') DEFAULT 'draft' COMMENT '상태',
  `is_published` tinyint(1) DEFAULT 0 COMMENT '공개 여부',
  `published_at` timestamp NULL DEFAULT NULL COMMENT '공개 일시',
  `created_by` bigint(20) unsigned NOT NULL COMMENT '작성자',
  `updated_by` bigint(20) unsigned DEFAULT NULL COMMENT '수정자',
  `reviewed_by` bigint(20) unsigned DEFAULT NULL COMMENT '검토자',
  `reviewed_at` timestamp NULL DEFAULT NULL COMMENT '검토 일시',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `updated_by` (`updated_by`),
  KEY `reviewed_by` (`reviewed_by`),
  KEY `idx_slug` (`slug`),
  KEY `idx_status` (`status`,`is_published`),
  KEY `idx_created_by` (`created_by`),
  CONSTRAINT `pages_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`),
  CONSTRAINT `pages_ibfk_2` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `pages_ibfk_3` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='페이지';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `preview_access_logs`
--

DROP TABLE IF EXISTS `preview_access_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `preview_access_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `preview_token_id` bigint(20) unsigned NOT NULL,
  `accessed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `access_granted` tinyint(1) DEFAULT 1 COMMENT '접근 허용 여부',
  `deny_reason` varchar(255) DEFAULT NULL COMMENT '거부 사유',
  PRIMARY KEY (`id`),
  KEY `idx_token_accessed` (`preview_token_id`,`accessed_at`),
  CONSTRAINT `preview_access_logs_ibfk_1` FOREIGN KEY (`preview_token_id`) REFERENCES `preview_tokens` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='미리보기 접근 로그';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `preview_tokens`
--

DROP TABLE IF EXISTS `preview_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `preview_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `resource_type` enum('page','post','banner') NOT NULL COMMENT '미리보기 대상 유형',
  `resource_id` bigint(20) unsigned NOT NULL COMMENT '대상 ID',
  `token` varchar(64) NOT NULL COMMENT 'SHA256 해시 토큰',
  `expires_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT '만료 일시',
  `max_views` int(11) DEFAULT NULL COMMENT '최대 조회 횟수',
  `view_count` int(11) DEFAULT 0 COMMENT '현재 조회 횟수',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '활성화 여부',
  `is_revoked` tinyint(1) DEFAULT 0 COMMENT '수동 취소 여부',
  `created_by` bigint(20) unsigned NOT NULL COMMENT '생성자',
  `created_for` varchar(255) DEFAULT NULL COMMENT '생성 목적',
  `last_accessed_at` timestamp NULL DEFAULT NULL COMMENT '마지막 접근 일시',
  `last_accessed_ip` varchar(45) DEFAULT NULL COMMENT '마지막 접근 IP',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `token` (`token`),
  KEY `created_by` (`created_by`),
  KEY `idx_token` (`token`,`is_active`),
  KEY `idx_resource` (`resource_type`,`resource_id`),
  KEY `idx_expires` (`expires_at`,`is_active`),
  CONSTRAINT `preview_tokens_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='미리보기 토큰';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '역할명 (영문)',
  `display_name` varchar(100) NOT NULL COMMENT '표시명 (한글)',
  `description` text DEFAULT NULL COMMENT '설명',
  `level` int(11) NOT NULL DEFAULT 0 COMMENT '권한 레벨 (숫자 높을수록 상위)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `idx_name` (`name`),
  KEY `idx_level` (`level`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='역할';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `setting_group` varchar(50) NOT NULL COMMENT '설정 그룹 (general, seo, email 등)',
  `setting_key` varchar(100) NOT NULL COMMENT '설정 키',
  `setting_value` longtext DEFAULT NULL COMMENT '설정 값',
  `setting_type` varchar(20) DEFAULT 'string' COMMENT '값 타입 (string, number, boolean, json)',
  `description` varchar(500) DEFAULT NULL COMMENT '설명',
  `is_public` tinyint(1) DEFAULT 0 COMMENT '공개 여부 (프론트엔드 노출)',
  `updated_by` bigint(20) unsigned DEFAULT NULL COMMENT '수정자 ID',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_setting` (`setting_group`,`setting_key`),
  KEY `idx_setting_group` (`setting_group`),
  KEY `idx_is_public` (`is_public`),
  KEY `fk_settings_updated_by` (`updated_by`),
  CONSTRAINT `fk_settings_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='시스템 설정';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `tags`
--

DROP TABLE IF EXISTS `tags`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tags` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL COMMENT '태그명',
  `slug` varchar(50) NOT NULL COMMENT 'URL 슬러그',
  `description` varchar(255) DEFAULT NULL COMMENT '설명',
  `usage_count` int(11) DEFAULT 0 COMMENT '사용 횟수',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() COMMENT '생성 시간',
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_slug` (`slug`),
  KEY `idx_usage_count` (`usage_count`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='태그';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `trash`
--

DROP TABLE IF EXISTS `trash`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `trash` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `resource_type` varchar(100) NOT NULL COMMENT '리소스 타입',
  `resource_id` bigint(20) unsigned NOT NULL COMMENT '리소스 ID',
  `resource_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL COMMENT '원본 데이터 (JSON)' CHECK (json_valid(`resource_data`)),
  `deleted_by` bigint(20) unsigned NOT NULL COMMENT '삭제자',
  `deleted_reason` varchar(500) DEFAULT NULL COMMENT '삭제 사유',
  `deleted_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' COMMENT '영구 삭제 예정일',
  PRIMARY KEY (`id`),
  KEY `idx_resource` (`resource_type`,`resource_id`),
  KEY `idx_expires` (`expires_at`),
  KEY `idx_deleted_by` (`deleted_by`,`deleted_at`),
  CONSTRAINT `trash_ibfk_1` FOREIGN KEY (`deleted_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='휴지통';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `user_roles`
--

DROP TABLE IF EXISTS `user_roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `role_id` int(10) unsigned NOT NULL,
  `granted_by` bigint(20) unsigned DEFAULT NULL COMMENT '권한 부여자',
  `expires_at` timestamp NULL DEFAULT NULL COMMENT '만료 일시 (NULL이면 무제한)',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_user_role` (`user_id`,`role_id`),
  KEY `role_id` (`role_id`),
  KEY `granted_by` (`granted_by`),
  KEY `idx_expires` (`expires_at`),
  CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `user_roles_ibfk_3` FOREIGN KEY (`granted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='사용자-역할 연결';
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL COMMENT '이메일 (로그인 ID)',
  `password` varchar(255) NOT NULL COMMENT '비밀번호 (해시)',
  `name` varchar(100) NOT NULL COMMENT '이름',
  `phone` varchar(20) DEFAULT NULL COMMENT '연락처',
  `is_active` tinyint(1) DEFAULT 1 COMMENT '활성화 여부',
  `last_login_at` timestamp NULL DEFAULT NULL COMMENT '마지막 로그인',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `provider` varchar(50) DEFAULT NULL COMMENT 'OAuth provider (google, kakao, local)',
  `provider_id` varchar(255) DEFAULT NULL COMMENT 'OAuth provider user ID',
  `profile_image` varchar(500) DEFAULT NULL COMMENT 'User profile image URL',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `idx_email` (`email`),
  KEY `idx_is_active` (`is_active`),
  KEY `idx_provider_id` (`provider`,`provider_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='사용자';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-04 14:14:42
