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
-- Dumping data for table `analytics`
--

LOCK TABLES `analytics` WRITE;
/*!40000 ALTER TABLE `analytics` DISABLE KEYS */;
/*!40000 ALTER TABLE `analytics` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `boards`
--

LOCK TABLES `boards` WRITE;
/*!40000 ALTER TABLE `boards` DISABLE KEYS */;
/*!40000 ALTER TABLE `boards` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,NULL,'기관 소개','intro','기관 소개 페이지','fa-building','#3B82F6',1,1,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(2,NULL,'비전 및 미션','vision','비전 및 미션','fa-lightbulb','#10B981',2,1,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(3,NULL,'조직도','organization','조직 구조','fa-sitemap','#6366F1',3,1,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(4,NULL,'주요 활동','activities','프로그램 및 활동','fa-hands-helping','#F59E0B',4,1,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(5,NULL,'실적 및 성과','achievements','사업 실적','fa-trophy','#EF4444',5,1,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(6,NULL,'공지사항','notices','공지사항','fa-bullhorn','#8B5CF6',6,1,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(7,NULL,'자료실','resources','자료 다운로드','fa-folder-open','#06B6D4',7,1,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(8,NULL,'문의하기','contact','문의 및 연락처','fa-envelope','#EC4899',8,1,'2025-12-28 17:57:58','2025-12-28 17:57:58');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `content_blocks`
--

LOCK TABLES `content_blocks` WRITE;
/*!40000 ALTER TABLE `content_blocks` DISABLE KEYS */;
INSERT INTO `content_blocks` VALUES (1,'text','hero_title','히어로 섹션 제목','<h1>AI가 일하는 시대,<br>인간은 방향을 설계합니다</h1>',NULL,1,1,1,1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(2,'text','hero_subtitle','히어로 섹션 부제목','<p>국민AI역량진흥문화원은 미래 사회를 준비하는 AI 역량 교육을 제공합니다</p>',NULL,2,1,1,1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(3,'widget','statistics','통계 위젯','{\"total_programs\": 50, \"total_students\": 10000, \"total_certificates\": 5000, \"satisfaction_rate\": 98}',NULL,3,1,1,1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58');
/*!40000 ALTER TABLE `content_blocks` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `events`
--

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,'AI 시대의 교육 혁신 세미나','AI 기술이 교육 현장에 미치는 영향과 미래 교육 방향을 논의하는 세미나','<h2>행사 개요</h2>\n    <p>AI 시대의 교육 혁신을 주제로 전문가들과 함께 미래 교육의 방향을 모색하는 세미나입니다.</p>\n    \n    <h3>프로그램</h3>\n    <ul>\n        <li><strong>14:00~14:30</strong> 등록 및 개회</li>\n        <li><strong>14:30~15:30</strong> 기조 강연: AI와 교육의 미래</li>\n        <li><strong>15:30~16:00</strong> 휴식</li>\n        <li><strong>16:00~17:00</strong> 패널 토론: AI 시대 교육 현장의 변화</li>\n        <li><strong>17:00~17:30</strong> 질의응답 및 폐회</li>\n    </ul>\n    \n    <h3>연사</h3>\n    <ul>\n        <li>김AI 교수 (서울대학교 AI 연구소)</li>\n        <li>이교육 박사 (한국교육개발원)</li>\n        <li>박미래 센터장 (미래교육연구센터)</li>\n    </ul>\n    \n    <h3>참가 혜택</h3>\n    <ul>\n        <li>세미나 자료집 제공</li>\n        <li>참가 인증서 발급</li>\n        <li>네트워킹 기회</li>\n    </ul>','seminar','국민AI역량진흥문화원 대강당','2026-01-18 03:00:29','2026-01-18 03:00:29','2025-12-29 03:00:29','2026-01-13 03:00:29',100,45,'upcoming',1,1,1,'2025-12-28 18:00:29','2025-12-28 18:00:29'),(2,'AI 활용 실습 워크샵','실제 AI 도구를 활용한 실습 중심의 워크샵','<h2>워크샵 개요</h2>\n    <p>다양한 AI 도구를 직접 사용해보고 실무에 적용하는 방법을 배우는 실습 중심 워크샵입니다.</p>\n    \n    <h3>워크샵 내용</h3>\n    <ul>\n        <li>ChatGPT 활용 실습</li>\n        <li>AI 이미지 생성 도구 활용</li>\n        <li>AI 기반 데이터 분석</li>\n        <li>업무 자동화 실습</li>\n    </ul>\n    \n    <h3>준비물</h3>\n    <ul>\n        <li>노트북 (필수)</li>\n        <li>필기도구</li>\n    </ul>\n    \n    <h3>대상</h3>\n    <p>AI 도구 활용에 관심 있는 누구나</p>\n    \n    <h3>참가비</h3>\n    <p>50,000원 (교재비 포함)</p>','workshop','국민AI역량진흥문화원 실습실','2026-01-28 03:00:29','2026-01-28 03:00:29','2025-12-29 03:00:29','2026-01-23 03:00:29',30,12,'upcoming',1,1,1,'2025-12-28 18:00:29','2025-12-28 18:00:29'),(3,'제1회 AI 활용 아이디어 공모전','AI를 활용한 창의적인 아이디어를 발굴하는 공모전','<h2>공모 개요</h2>\n    <p>AI 기술을 활용하여 사회 문제를 해결하거나 일상을 개선할 수 있는 창의적인 아이디어를 모집합니다.</p>\n    \n    <h3>공모 분야</h3>\n    <ul>\n        <li>교육 분야 AI 활용</li>\n        <li>생활 편의 AI 서비스</li>\n        <li>사회 문제 해결</li>\n        <li>비즈니스 혁신</li>\n    </ul>\n    \n    <h3>참가 자격</h3>\n    <p>개인 또는 팀 (팀당 최대 5인)</p>\n    \n    <h3>시상 내역</h3>\n    <ul>\n        <li><strong>대상 (1팀):</strong> 상금 300만원 + 상장</li>\n        <li><strong>최우수상 (2팀):</strong> 상금 150만원 + 상장</li>\n        <li><strong>우수상 (3팀):</strong> 상금 50만원 + 상장</li>\n        <li><strong>장려상 (10팀):</strong> 상품권 10만원 + 상장</li>\n    </ul>\n    \n    <h3>일정</h3>\n    <ul>\n        <li><strong>접수 기간:</strong> 2025년 1월 1일 ~ 2월 28일</li>\n        <li><strong>1차 심사:</strong> 2025년 3월 1일 ~ 3월 15일</li>\n        <li><strong>2차 발표:</strong> 2025년 3월 25일</li>\n        <li><strong>시상식:</strong> 2025년 4월 5일</li>\n    </ul>\n    \n    <h3>제출 방법</h3>\n    <p>이메일: contest@krcc.kiam.kr</p>\n    <p>제출 서류: 아이디어 기획서 (PDF 형식, 10페이지 이내)</p>','contest','온라인 + 오프라인','2025-04-05 14:00:00','2025-04-05 17:00:00','2025-12-29 03:00:29','2025-02-28 23:59:59',0,78,'upcoming',1,1,1,'2025-12-28 18:00:29','2025-12-28 18:00:29'),(4,'독서 지도사 자격증 과정','전문 독서 지도사 양성을 위한 자격증 과정','<h2>과정 소개</h2>\n    <p>체계적인 이론 교육과 실습을 통해 전문 독서 지도사를 양성하는 자격증 과정입니다.</p>\n    \n    <h3>교육 내용</h3>\n    <ul>\n        <li>독서 교육의 이해</li>\n        <li>발달 단계별 독서 지도</li>\n        <li>독서 치료의 이론과 실제</li>\n        <li>독서 토론 진행법</li>\n        <li>독서 프로그램 기획 및 운영</li>\n    </ul>\n    \n    <h3>교육 기간</h3>\n    <p>8주 과정 (매주 토요일 10:00~17:00, 총 48시간)</p>\n    \n    <h3>자격 요건</h3>\n    <ul>\n        <li>4년제 대학 졸업 이상 또는 동등 학력</li>\n        <li>교육 관련 경력 우대</li>\n    </ul>\n    \n    <h3>수료 요건</h3>\n    <ul>\n        <li>출석률 80% 이상</li>\n        <li>최종 시험 합격 (70점 이상)</li>\n        <li>실습 과제 제출</li>\n    </ul>\n    \n    <h3>자격증 발급</h3>\n    <p>과정 수료 시 독서 지도사 2급 자격증 발급</p>','certification','국민AI역량진흥문화원','2026-02-12 03:00:29','2026-04-09 03:00:29','2025-12-29 03:00:29','2026-02-07 03:00:29',25,8,'upcoming',0,1,1,'2025-12-28 18:00:29','2025-12-28 18:00:29');
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `files`
--

LOCK TABLES `files` WRITE;
/*!40000 ALTER TABLE `files` DISABLE KEYS */;
/*!40000 ALTER TABLE `files` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `images`
--

LOCK TABLES `images` WRITE;
/*!40000 ALTER TABLE `images` DISABLE KEYS */;
/*!40000 ALTER TABLE `images` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `menus`
--

LOCK TABLES `menus` WRITE;
/*!40000 ALTER TABLE `menus` DISABLE KEYS */;
INSERT INTO `menus` VALUES (1,NULL,'header','법인 소개','/about','_self',1,1,1,'법인 필수 정보 제공',NULL,'2025-12-28 07:51:15','2025-12-28 07:51:15'),(2,NULL,'header','사업 안내','/business','_self',2,1,0,NULL,NULL,'2025-12-28 07:51:15','2025-12-28 07:51:15'),(3,NULL,'header','공지사항','/notice','_self',3,1,0,NULL,NULL,'2025-12-28 07:51:15','2025-12-28 07:51:15'),(4,NULL,'header','공시/투명경영','/disclosure','_self',4,1,1,'공익법인 법적 의무',NULL,'2025-12-28 07:51:15','2025-12-28 07:51:15'),(5,NULL,'header','후원하기','/support','_self',5,1,1,'기부금 모집 필수',NULL,'2025-12-28 07:51:15','2025-12-28 07:51:15'),(6,NULL,'footer','개인정보처리방침','/privacy','_self',1,1,1,'법적 의무 페이지',NULL,'2025-12-28 07:51:15','2025-12-28 07:51:15'),(7,NULL,'footer','이용약관','/terms','_self',2,1,1,'법적 의무 페이지',NULL,'2025-12-28 07:51:15','2025-12-28 07:51:15'),(8,NULL,'footer','이메일무단수집거부','/email-policy','_self',3,1,0,NULL,NULL,'2025-12-28 07:51:15','2025-12-28 07:51:15'),(9,NULL,'header','기관 소개','/about','_self',1,1,1,'법인 필수 메뉴',NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(10,NULL,'header','프로그램 안내','/programs','_self',2,1,1,'법인 필수 메뉴',NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(11,NULL,'header','공지사항','/notices','_self',3,1,0,NULL,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(12,NULL,'header','자료실','/resources','_self',4,1,0,NULL,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(13,NULL,'header','문의하기','/contact','_self',5,1,1,'법인 필수 메뉴',NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(14,NULL,'footer','개인정보처리방침','/privacy','_self',1,1,1,'법적 필수 메뉴',NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(15,NULL,'footer','이용약관','/terms','_self',2,1,1,'법적 필수 메뉴',NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(16,NULL,'footer','사이트맵','/sitemap','_self',3,1,0,NULL,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(17,NULL,'footer','FAQ','/faq','_self',4,1,0,NULL,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58');
/*!40000 ALTER TABLE `menus` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `notices`
--

LOCK TABLES `notices` WRITE;
/*!40000 ALTER TABLE `notices` DISABLE KEYS */;
INSERT INTO `notices` VALUES (1,'국민AI역량진흥문화원 웹사이트 오픈 안내','<p>안녕하세요. 국민AI역량진흥문화원입니다.</p>\n    <p>우리 문화원의 공식 웹사이트가 새롭게 오픈하였습니다.</p>\n    \n    <h3>주요 기능</h3>\n    <ul>\n        <li>프로그램 안내 및 신청</li>\n        <li>교육 자료 다운로드</li>\n        <li>온라인 학습 지원</li>\n        <li>문의 및 상담</li>\n    </ul>\n    \n    <p>많은 관심과 이용 부탁드립니다.</p>\n    <p>감사합니다.</p>','관리자',1,0,'published','2025-12-28 18:00:29',1,1,'2025-12-28 18:00:29','2025-12-28 18:00:29'),(2,'2025년 제1기 AI 리터러시 교육 수강생 모집','<p>2025년 제1기 AI 리터러시 교육 과정 수강생을 모집합니다.</p>\n    \n    <h3>교육 개요</h3>\n    <ul>\n        <li><strong>교육 기간:</strong> 2025년 1월 15일 ~ 2월 12일 (4주, 총 16시간)</li>\n        <li><strong>교육 일정:</strong> 매주 화요일, 목요일 19:00~21:00</li>\n        <li><strong>교육 장소:</strong> 국민AI역량진흥문화원 강의실</li>\n        <li><strong>모집 인원:</strong> 30명</li>\n        <li><strong>수강료:</strong> 무료</li>\n    </ul>\n    \n    <h3>신청 방법</h3>\n    <p>홈페이지 문의하기 또는 전화 신청</p>\n    <p><strong>신청 기간:</strong> 2024년 12월 28일 ~ 2025년 1월 10일</p>\n    \n    <h3>문의</h3>\n    <p>전화: 02-XXXX-XXXX</p>\n    <p>이메일: contact@krcc.kiam.kr</p>','교육팀',1,0,'published','2025-12-28 18:00:29',1,1,'2025-12-28 18:00:29','2025-12-28 18:00:29'),(3,'독서교육 프로그램 안내','<p>독서 능력 향상과 비판적 사고력 개발을 위한 독서교육 프로그램을 운영합니다.</p>\n    \n    <h3>프로그램 특징</h3>\n    <ul>\n        <li>수준별 맞춤 교육</li>\n        <li>다양한 장르 도서 활용</li>\n        <li>토론 및 발표 중심</li>\n        <li>독서 습관 형성 지원</li>\n    </ul>\n    \n    <h3>과정 안내</h3>\n    <ul>\n        <li><strong>입문 과정:</strong> 기초 읽기 능력 향상 (4주)</li>\n        <li><strong>중급 과정:</strong> 비판적 읽기와 분석 (6주)</li>\n        <li><strong>고급 과정:</strong> 심화 독서와 논술 (8주)</li>\n    </ul>\n    \n    <p>자세한 사항은 프로그램 안내 페이지를 참고하시거나 문의해 주시기 바랍니다.</p>','교육팀',0,0,'published','2025-12-25 18:00:29',1,1,'2025-12-28 18:00:29','2025-12-28 18:00:29'),(4,'설 연휴 휴무 안내','<p>설 명절 연휴 기간 동안 문화원 운영이 다음과 같이 변경됩니다.</p>\n    \n    <h3>휴무 기간</h3>\n    <p>2025년 1월 28일(화) ~ 1월 30일(목)</p>\n    \n    <h3>정상 운영</h3>\n    <p>2025년 1월 31일(금)부터 정상 운영</p>\n    \n    <p>휴무 기간 중 긴급 문의사항은 이메일로 보내주시기 바랍니다.</p>\n    <p>이메일: contact@krcc.kiam.kr</p>\n    \n    <p>행복한 명절 보내시기 바랍니다.</p>','관리자',0,0,'published','2025-12-21 18:00:29',1,1,'2025-12-28 18:00:29','2025-12-28 18:00:29'),(5,'개인정보처리방침 개정 안내','<p>개인정보 보호를 위한 개인정보처리방침이 다음과 같이 개정되었습니다.</p>\n    \n    <h3>주요 개정 내용</h3>\n    <ul>\n        <li>개인정보 수집 항목 명확화</li>\n        <li>보유 및 이용 기간 구체화</li>\n        <li>개인정보 파기 절차 상세화</li>\n    </ul>\n    \n    <h3>시행일</h3>\n    <p>2025년 1월 1일부터 시행</p>\n    \n    <p>개정된 개인정보처리방침 전문은 하단 링크에서 확인하실 수 있습니다.</p>\n    <p><a href=\"/privacy\">개인정보처리방침 보기</a></p>','관리자',0,0,'published','2025-12-14 18:00:29',1,1,'2025-12-28 18:00:29','2025-12-28 18:00:29');
/*!40000 ALTER TABLE `notices` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `notification_preferences`
--

LOCK TABLES `notification_preferences` WRITE;
/*!40000 ALTER TABLE `notification_preferences` DISABLE KEYS */;
INSERT INTO `notification_preferences` VALUES (1,1,1,1,1,0,1,1,1,1,1,0,'09:00:00','2025-12-28 07:51:15');
/*!40000 ALTER TABLE `notification_preferences` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `page_blocks`
--

LOCK TABLES `page_blocks` WRITE;
/*!40000 ALTER TABLE `page_blocks` DISABLE KEYS */;
/*!40000 ALTER TABLE `page_blocks` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `page_categories`
--

LOCK TABLES `page_categories` WRITE;
/*!40000 ALTER TABLE `page_categories` DISABLE KEYS */;
/*!40000 ALTER TABLE `page_categories` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `page_tags`
--

LOCK TABLES `page_tags` WRITE;
/*!40000 ALTER TABLE `page_tags` DISABLE KEYS */;
/*!40000 ALTER TABLE `page_tags` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'법인 소개','about','<h1>국민AI역량진흥문화원</h1>\n<p>AI가 일하는 시대, 인간은 방향을 설계합니다.</p>\n<h2>설립 목적</h2>\n<p>단순한 기술 사용자를 넘어, AI를 통해 문제를 정의하고 새로운 가치를 창출하는 주체적인 인간 역량을 진흥합니다.</p>',NULL,NULL,NULL,'published',1,'2025-12-28 07:51:15',1,NULL,NULL,NULL,'2025-12-28 07:51:15','2025-12-28 17:59:20'),(2,'공시/투명경영','disclosure','<h1>공시 정보</h1>\n<p>사단법인 국민AI역량진흥문화원의 투명한 운영을 위한 공시 정보입니다.</p>\n<h2>법인 정보</h2>\n<ul>\n<li>법인명: 사단법인 국민AI역량진흥문화원</li>\n<li>이사장: 송조은</li>\n<li>설립일: 2011년 9월 20일</li>\n</ul>',NULL,NULL,NULL,'published',1,'2025-12-28 07:51:15',1,NULL,NULL,NULL,'2025-12-28 07:51:15','2025-12-28 07:51:15'),(3,'개인정보처리방침','privacy','<h1>개인정보처리방침</h1>\n<p>국민AI역량진흥문화원은 개인정보 보호법에 따라 이용자의 개인정보 보호 및 권익을 보호하고 개인정보와 관련한 이용자의 고충을 원활하게 처리할 수 있도록 다음과 같은 처리방침을 두고 있습니다.</p>',NULL,NULL,NULL,'published',1,'2025-12-28 07:51:15',1,NULL,NULL,NULL,'2025-12-28 07:51:15','2025-12-28 17:59:20'),(4,'홈','home','<section class=\"hero\">\n        <h1>AI가 일하는 시대, 인간은 방향을 설계합니다</h1>\n        <p>국민AI역량진흥문화원은 미래 사회를 준비하는 AI 역량 교육을 제공합니다</p>\n        <div class=\"cta-buttons\">\n            <a href=\"/programs\" class=\"btn btn-primary\">프로그램 보기</a>\n            <a href=\"/about\" class=\"btn btn-secondary\">기관 소개</a>\n        </div>\n    </section>\n    \n    <section class=\"intro\">\n        <h2>국민AI역량진흥문화원 소개</h2>\n        <p>우리 기관은 대한민국 국민의 AI 역량 강화를 위해 설립된 비영리 문화원입니다.</p>\n        <ul>\n            <li><strong>비전:</strong> AI 시대 국민 역량 강화</li>\n            <li><strong>미션:</strong> 체계적인 교육과 연구로 국민의 인지 능력 향상</li>\n            <li><strong>핵심 가치:</strong> 혁신, 협력, 성장</li>\n        </ul>\n    </section>\n    \n    <section class=\"programs\">\n        <h2>주요 프로그램</h2>\n        <div class=\"program-grid\">\n            <div class=\"program-card\">\n                <h3>AI 리터러시 교육</h3>\n                <p>AI 기본 개념부터 실전 활용까지 체계적인 교육 프로그램</p>\n            </div>\n            <div class=\"program-card\">\n                <h3>독서 교육</h3>\n                <p>읽기 능력 향상과 비판적 사고력 개발 프로그램</p>\n            </div>\n            <div class=\"program-card\">\n                <h3>인지 개발</h3>\n                <p>과학적 근거 기반의 인지 능력 향상 프로그램</p>\n            </div>\n            <div class=\"program-card\">\n                <h3>전문가 양성</h3>\n                <p>AI 역량 교육 전문가 양성 과정</p>\n            </div>\n        </div>\n    </section>\n    \n    <section class=\"statistics\">\n        <h2>실적 및 성과</h2>\n        <div class=\"stats-grid\">\n            <div class=\"stat-item\">\n                <div class=\"stat-number\">50+</div>\n                <div class=\"stat-label\">운영 프로그램</div>\n            </div>\n            <div class=\"stat-item\">\n                <div class=\"stat-number\">10,000+</div>\n                <div class=\"stat-label\">교육 수료자</div>\n            </div>\n            <div class=\"stat-item\">\n                <div class=\"stat-number\">5,000+</div>\n                <div class=\"stat-label\">자격증 발급</div>\n            </div>\n            <div class=\"stat-item\">\n                <div class=\"stat-number\">98%</div>\n                <div class=\"stat-label\">만족도</div>\n            </div>\n        </div>\n    </section>\n    \n    <section class=\"news\">\n        <h2>최신 소식</h2>\n        <p>기관의 최신 소식과 행사 정보를 확인하세요.</p>\n        <a href=\"/notices\" class=\"btn\">공지사항 보기</a>\n    </section>','국민AI역량진흥문화원 - AI 역량 교육의 선도기관','AI 시대를 선도하는 국민 역량 진흥 기관. AI 리터러시, 독서교육, 인지개발 프로그램 제공.','AI교육,역량강화,독서교육,인지개발,국민교육','published',1,'2025-12-28 17:59:20',1,1,NULL,NULL,'2025-12-28 17:59:20','2025-12-28 17:59:20'),(6,'프로그램 안내','programs','<section class=\"page-header\">\n        <h1>프로그램 안내</h1>\n        <p>다양한 교육 프로그램을 만나보세요</p>\n    </section>\n    \n    <section class=\"program-intro\">\n        <p>국민AI역량진흥문화원은 AI 시대에 필요한 역량을 체계적으로 개발할 수 있는 다양한 교육 프로그램을 운영하고 있습니다.</p>\n    </section>\n    \n    <section class=\"program-category\">\n        <h2>AI 리터러시 교육</h2>\n        <div class=\"program-details\">\n            <h3>프로그램 개요</h3>\n            <p>AI의 기본 개념부터 실생활 활용까지, 누구나 쉽게 배울 수 있는 AI 교육 프로그램입니다.</p>\n            \n            <h3>교육 대상</h3>\n            <ul>\n                <li>AI에 관심 있는 일반 국민</li>\n                <li>기업 임직원</li>\n                <li>교육 관계자</li>\n                <li>학생 및 청소년</li>\n            </ul>\n            \n            <h3>교육 내용</h3>\n            <ul>\n                <li>AI 기본 개념 및 원리</li>\n                <li>AI 활용 실습</li>\n                <li>AI 윤리와 사회적 영향</li>\n                <li>산업별 AI 적용 사례</li>\n            </ul>\n            \n            <h3>교육 기간</h3>\n            <p>기본 과정: 4주 (주 2회, 총 16시간)</p>\n            \n            <h3>수료 혜택</h3>\n            <ul>\n                <li>수료증 발급</li>\n                <li>우수 수료자 시상</li>\n                <li>심화 과정 우선 등록</li>\n            </ul>\n        </div>\n    </section>\n    \n    <section class=\"program-category\">\n        <h2>독서 교육 프로그램</h2>\n        <div class=\"program-details\">\n            <h3>프로그램 개요</h3>\n            <p>읽기 능력 향상과 비판적 사고력 개발을 목표로 하는 체계적인 독서 교육 프로그램입니다.</p>\n            \n            <h3>프로그램 특징</h3>\n            <ul>\n                <li>수준별 맞춤 교육</li>\n                <li>다양한 장르의 도서 활용</li>\n                <li>토론 및 발표 중심 수업</li>\n                <li>독서 습관 형성 지원</li>\n            </ul>\n            \n            <h3>교육 과정</h3>\n            <ul>\n                <li>입문 과정: 기초 읽기 능력 향상</li>\n                <li>중급 과정: 비판적 읽기와 분석</li>\n                <li>고급 과정: 심화 독서와 논술</li>\n            </ul>\n        </div>\n    </section>\n    \n    <section class=\"program-category\">\n        <h2>인지 개발 프로그램</h2>\n        <div class=\"program-details\">\n            <h3>프로그램 개요</h3>\n            <p>과학적 근거 기반의 인지 능력 향상 훈련 프로그램입니다.</p>\n            \n            <h3>훈련 영역</h3>\n            <ul>\n                <li>주의력 및 집중력</li>\n                <li>기억력 및 학습 능력</li>\n                <li>문제 해결 능력</li>\n                <li>창의적 사고력</li>\n            </ul>\n            \n            <h3>프로그램 방법</h3>\n            <ul>\n                <li>개인별 인지 능력 평가</li>\n                <li>맞춤형 훈련 프로그램 설계</li>\n                <li>정기적 진도 평가 및 피드백</li>\n                <li>게임화된 학습 도구 활용</li>\n            </ul>\n        </div>\n    </section>\n    \n    <section class=\"program-category\">\n        <h2>전문가 양성 과정</h2>\n        <div class=\"program-details\">\n            <h3>프로그램 개요</h3>\n            <p>AI 역량 교육 전문가를 양성하는 심화 교육 과정입니다.</p>\n            \n            <h3>자격 요건</h3>\n            <ul>\n                <li>관련 분야 학사 학위 이상</li>\n                <li>교육 경험 또는 관련 업무 경험</li>\n                <li>AI 기초 지식</li>\n            </ul>\n            \n            <h3>교육 내용</h3>\n            <ul>\n                <li>AI 교육 방법론</li>\n                <li>교육 프로그램 설계</li>\n                <li>평가 및 피드백 기법</li>\n                <li>교수 실습</li>\n            </ul>\n            \n            <h3>자격증 발급</h3>\n            <p>과정 수료 시 AI 역량 교육 전문가 자격증 발급</p>\n        </div>\n    </section>\n    \n    <section class=\"program-registration\">\n        <h2>프로그램 신청</h2>\n        <p>관심 있는 프로그램에 대한 자세한 정보는 문의하기를 통해 확인하실 수 있습니다.</p>\n        <div class=\"cta-buttons\">\n            <a href=\"/contact\" class=\"btn btn-primary\">문의하기</a>\n            <a href=\"/notices\" class=\"btn btn-secondary\">공지사항</a>\n        </div>\n    </section>','프로그램 안내 - 국민AI역량진흥문화원','국민AI역량진흥문화원의 AI 리터러시, 독서교육, 인지개발, 전문가 양성 프로그램을 소개합니다.','AI교육,프로그램,독서교육,인지개발,전문가양성','published',1,'2025-12-28 17:59:20',1,1,NULL,NULL,'2025-12-28 17:59:20','2025-12-28 17:59:20'),(8,'이용약관','terms','<section class=\"page-header\">\n        <h1>이용약관</h1>\n        <p>국민AI역량진흥문화원 웹사이트 이용약관입니다.</p>\n    </section>\n    \n    <section class=\"terms-content\">\n        <h2>제1조 (목적)</h2>\n        <p>이 약관은 국민AI역량진흥문화원(이하 \"문화원\")이 제공하는 모든 서비스의 이용조건 및 절차, 이용자와 문화원의 권리, 의무 및 책임사항을 규정함을 목적으로 합니다.</p>\n        \n        <h2>제2조 (정의)</h2>\n        <ul>\n            <li>\"서비스\"란 문화원이 제공하는 모든 교육 및 온라인 서비스를 의미합니다.</li>\n            <li>\"이용자\"란 본 약관에 따라 문화원이 제공하는 서비스를 받는 회원 및 비회원을 말합니다.</li>\n            <li>\"회원\"이란 문화원에 개인정보를 제공하여 회원등록을 한 자를 말합니다.</li>\n        </ul>\n        \n        <h2>제3조 (약관의 효력 및 변경)</h2>\n        <p>본 약관은 서비스 화면에 게시하거나 기타의 방법으로 공지함으로써 효력이 발생합니다.</p>\n        \n        <h2>제4조 (이용계약의 성립)</h2>\n        <p>이용계약은 이용자가 본 약관에 동의하고 서비스 이용신청을 완료함으로써 성립됩니다.</p>\n        \n        <h2>제5조 (서비스의 제공)</h2>\n        <p>문화원은 다음과 같은 서비스를 제공합니다:</p>\n        <ul>\n            <li>AI 역량 교육 프로그램</li>\n            <li>독서 교육 프로그램</li>\n            <li>인지 개발 프로그램</li>\n            <li>전문가 양성 과정</li>\n            <li>온라인 학습 자료 제공</li>\n            <li>기타 문화원이 정하는 서비스</li>\n        </ul>\n        \n        <h2>제6조 (서비스의 중단)</h2>\n        <p>문화원은 다음의 경우 서비스 제공을 일시적으로 중단할 수 있습니다:</p>\n        <ul>\n            <li>시스템 정기점검, 서버 증설 및 교체 시</li>\n            <li>국가비상사태, 정전, 서비스 설비의 장애 또는 서비스 이용의 폭주 등으로 정상적인 서비스 제공이 불가능할 경우</li>\n        </ul>\n        \n        <h2>제7조 (이용자의 의무)</h2>\n        <p>이용자는 다음 행위를 하여서는 안 됩니다:</p>\n        <ul>\n            <li>신청 또는 변경 시 허위 내용의 등록</li>\n            <li>타인의 정보 도용</li>\n            <li>문화원에 게시된 정보의 무단 변경</li>\n            <li>문화원이 정한 정보 이외의 정보(컴퓨터 프로그램 등) 등의 송신 또는 게시</li>\n            <li>문화원 및 기타 제3자의 저작권 등 지적재산권에 대한 침해</li>\n            <li>문화원 및 기타 제3자의 명예를 손상시키거나 업무를 방해하는 행위</li>\n        </ul>\n        \n        <h2>제8조 (저작권의 귀속 및 이용제한)</h2>\n        <p>문화원이 작성한 저작물에 대한 저작권 기타 지적재산권은 문화원에 귀속합니다.</p>\n        \n        <h2>제9조 (분쟁해결)</h2>\n        <p>본 약관과 관련하여 발생한 분쟁에 대해서는 대한민국 법을 적용하며, 소송이 필요한 경우 문화원의 소재지를 관할하는 법원을 전속관할로 합니다.</p>\n        \n        <p class=\"update-date\"><strong>시행일:</strong> 2024년 1월 1일</p>\n        <p class=\"update-date\"><strong>최종 수정일:</strong> 2024년 12월 28일</p>\n    </section>','이용약관 - 국민AI역량진흥문화원','국민AI역량진흥문화원 이용약관','이용약관,서비스약관','published',1,'2025-12-28 17:59:20',1,1,NULL,NULL,'2025-12-28 17:59:20','2025-12-28 17:59:20');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `preview_access_logs`
--

LOCK TABLES `preview_access_logs` WRITE;
/*!40000 ALTER TABLE `preview_access_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `preview_access_logs` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `preview_tokens`
--

LOCK TABLES `preview_tokens` WRITE;
/*!40000 ALTER TABLE `preview_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `preview_tokens` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'super_admin','최고 관리자','모든 권한을 가진 최고 관리자',100,'2025-12-28 07:51:15'),(2,'content_manager','콘텐츠 관리자','콘텐츠 생성/수정/삭제 권한',50,'2025-12-28 07:51:15'),(3,'temp_editor','임시 편집자','제한된 편집 권한 (검토 필요)',20,'2025-12-28 07:51:15'),(4,'viewer','조회자','읽기 전용 권한',10,'2025-12-28 07:51:15'),(5,'admin','관리자','콘텐츠 및 사용자 관리',7,'2025-12-28 17:57:58'),(6,'editor','에디터','콘텐츠 작성 및 수정',5,'2025-12-28 17:57:58'),(7,'reviewer','검토자','콘텐츠 검토 및 승인',3,'2025-12-28 17:57:58');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'general','site_name','국민독서인지문화원','string','사이트 이름',1,NULL,'2025-12-28 17:57:58','2025-12-28 21:13:05'),(2,'general','site_name_en','문화체육관광부 산하법인','string','사이트 영문 이름',1,NULL,'2025-12-28 17:57:58','2026-01-03 15:23:57'),(3,'general','site_description','AI기술을 활용하여 AI시대를 이끌어 가는 미션을 가지고 있습니다. ','string','사이트 설명',1,NULL,'2025-12-28 17:57:58','2025-12-28 20:34:09'),(4,'general','site_logo','/assets/images/logo.png','string','사이트 로고',1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(5,'general','site_favicon','/assets/images/favicon.ico','string','파비콘',1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(6,'general','contact_email','1pagebook@naver.com','string','연락처 이메일',1,NULL,'2025-12-28 17:57:58','2026-01-03 16:59:00'),(7,'general','contact_phone','031-764-1883','string','연락처 전화번호',1,NULL,'2025-12-28 17:57:58','2025-12-28 20:34:09'),(8,'general','address','서울시 송파구 양재대로 60길 3-17','string','주소',1,NULL,'2025-12-28 17:57:58','2025-12-28 20:34:09'),(9,'general','business_hours','평일 09:00 - 18:00','string','운영 시간',1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(10,'general','timezone','Asia/Seoul','string','시간대',0,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(11,'seo','meta_title','국민AI역량진흥문화원','string','SEO 메타 제목',1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(12,'seo','meta_description','AI 시대를 선도하는 국민 역량 진흥 기관','string','SEO 메타 설명',1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(13,'seo','meta_keywords','AI역량,국민교육,독서교육,인지개발','string','SEO 키워드',1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(14,'site','maintenance_mode','0','boolean',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(15,'site','allow_registration','1','boolean',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(16,'site','require_email_verification','1','boolean',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(17,'content','max_upload_size','10','string',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(18,'content','posts_per_page','10','string',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(19,'content','enable_comments','1','boolean',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(20,'content','auto_approve_comments','0','boolean',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(21,'notifications','email_notifications','1','boolean',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(22,'notifications','sms_notifications','0','boolean',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(23,'notifications','desktop_notifications','1','boolean',NULL,0,NULL,'2025-12-28 20:30:59','2025-12-28 20:34:09'),(24,'general','business_number','140-82-03053','string','사업자등록번호',1,NULL,'2025-12-28 21:13:41','2025-12-28 21:13:41');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `tags`
--

LOCK TABLES `tags` WRITE;
/*!40000 ALTER TABLE `tags` DISABLE KEYS */;
INSERT INTO `tags` VALUES (1,'AI교육','ai-education','AI 교육 관련 콘텐츠',0,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(2,'독서교육','reading-education','독서 교육 프로그램',0,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(3,'인지발달','cognitive-development','인지 발달 관련',0,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(4,'워크샵','workshop','워크샵 및 행사',0,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(5,'세미나','seminar','세미나 및 강연',0,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(6,'공모전','contest','공모전 및 대회',0,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(7,'자격증','certification','자격증 프로그램',0,'2025-12-28 17:57:58','2025-12-28 17:57:58'),(8,'연구','research','연구 및 조사',0,'2025-12-28 17:57:58','2025-12-28 17:57:58');
/*!40000 ALTER TABLE `tags` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `trash`
--

LOCK TABLES `trash` WRITE;
/*!40000 ALTER TABLE `trash` DISABLE KEYS */;
/*!40000 ALTER TABLE `trash` ENABLE KEYS */;
UNLOCK TABLES;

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
-- Dumping data for table `user_roles`
--

LOCK TABLES `user_roles` WRITE;
/*!40000 ALTER TABLE `user_roles` DISABLE KEYS */;
INSERT INTO `user_roles` VALUES (1,1,1,NULL,NULL,'2025-12-28 07:51:15'),(3,2,6,NULL,NULL,'2025-12-28 17:57:58');
/*!40000 ALTER TABLE `user_roles` ENABLE KEYS */;
UNLOCK TABLES;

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

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin@krcc.kiam.kr','$2b$10$VOcU8kXDHV4b9NfvGUnPjO3fHFuNRSMciLgOeqfgHI0wIDMss86nC','시스템 관리자','02-1234-5678',1,NULL,'2025-12-28 07:51:15','2025-12-28 18:04:12',NULL,NULL,NULL),(2,'editor@krcc.kiam.kr','$2b$10$VOcU8kXDHV4b9NfvGUnPjO3fHFuNRSMciLgOeqfgHI0wIDMss86nC','콘텐츠 에디터','02-0000-0001',1,NULL,'2025-12-28 17:57:58','2025-12-28 17:57:58',NULL,NULL,NULL);
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-01-04 14:14:35
