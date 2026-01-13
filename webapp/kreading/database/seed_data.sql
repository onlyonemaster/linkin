-- ============================================================
-- 국민AI역량진흥문화원 웹사이트 '아리'
-- 초기 데이터 (Seed Data)
-- ============================================================
-- 작성일: 2025-12-28
-- 데이터베이스: kreadingdb
-- ============================================================

USE kreadingdb;

-- ============================================================
-- 1. 역할 (Roles) 초기 데이터
-- ============================================================

INSERT INTO `roles` (`name`, `display_name`, `description`, `permissions`, `is_active`) VALUES
('super_admin', '최고 관리자', '시스템 모든 권한', JSON_ARRAY('*'), 1),
('admin', '관리자', '콘텐츠 및 사용자 관리', JSON_ARRAY('pages.*', 'menus.*', 'banners.*', 'users.read', 'users.update'), 1),
('editor', '에디터', '콘텐츠 작성 및 수정', JSON_ARRAY('pages.create', 'pages.update', 'pages.read'), 1),
('reviewer', '검토자', '콘텐츠 검토 및 승인', JSON_ARRAY('pages.read', 'pages.review', 'pages.approve'), 1),
('viewer', '조회자', '읽기 전용', JSON_ARRAY('pages.read'), 1)
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- ============================================================
-- 2. 시스템 설정 (Settings) 초기 데이터
-- ============================================================

-- 일반 설정
INSERT INTO `settings` (`setting_group`, `setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('general', 'site_name', '국민AI역량진흥문화원', 'string', '사이트 이름', 1),
('general', 'site_name_en', 'National AI Competency Promotion Culture Center', 'string', '사이트 영문 이름', 1),
('general', 'site_description', 'AI가 일하는 시대, 인간은 방향을 설계합니다', 'string', '사이트 설명', 1),
('general', 'site_logo', '/assets/images/logo.png', 'string', '사이트 로고', 1),
('general', 'site_favicon', '/assets/images/favicon.ico', 'string', '파비콘', 1),
('general', 'contact_email', 'contact@krcc.kiam.kr', 'string', '연락처 이메일', 1),
('general', 'contact_phone', '02-XXXX-XXXX', 'string', '연락처 전화번호', 1),
('general', 'address', '서울특별시 강남구 ...', 'string', '주소', 1),
('general', 'business_hours', '평일 09:00 - 18:00', 'string', '운영 시간', 1),
('general', 'timezone', 'Asia/Seoul', 'string', '시간대', 0)
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- SEO 설정
INSERT INTO `settings` (`setting_group`, `setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('seo', 'meta_title', '국민AI역량진흥문화원', 'string', 'SEO 메타 제목', 1),
('seo', 'meta_description', 'AI 시대를 선도하는 국민 역량 진흥 기관', 'string', 'SEO 메타 설명', 1),
('seo', 'meta_keywords', 'AI역량,국민교육,독서교육,인지개발', 'string', 'SEO 키워드', 1),
('seo', 'google_analytics_id', '', 'string', 'Google Analytics ID', 0),
('seo', 'google_search_console', '', 'string', 'Google Search Console 인증 코드', 0),
('seo', 'robots_txt_content', 'User-agent: *\nAllow: /', 'string', 'robots.txt 내용', 0)
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- 이메일 설정
INSERT INTO `settings` (`setting_group`, `setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('email', 'smtp_host', 'smtp.gmail.com', 'string', 'SMTP 호스트', 0),
('email', 'smtp_port', '587', 'number', 'SMTP 포트', 0),
('email', 'smtp_user', '', 'string', 'SMTP 사용자', 0),
('email', 'smtp_password', '', 'string', 'SMTP 비밀번호 (암호화)', 0),
('email', 'from_email', 'noreply@krcc.kiam.kr', 'string', '발신 이메일', 0),
('email', 'from_name', '국민AI역량진흥문화원', 'string', '발신자 이름', 0),
('email', 'notification_enabled', 'true', 'boolean', '이메일 알림 활성화', 0)
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- 알림 설정
INSERT INTO `settings` (`setting_group`, `setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('notification', 'enabled', 'true', 'boolean', '알림 기능 활성화', 0),
('notification', 'realtime_enabled', 'true', 'boolean', '실시간 알림 활성화', 0),
('notification', 'email_enabled', 'false', 'boolean', '이메일 알림 활성화', 0),
('notification', 'retention_days', '90', 'number', '알림 보관 기간 (일)', 0)
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- 미리보기 설정
INSERT INTO `settings` (`setting_group`, `setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('preview', 'enabled', 'true', 'boolean', '미리보기 기능 활성화', 0),
('preview', 'default_expires_hours', '24', 'number', '기본 만료 시간 (시간)', 0),
('preview', 'max_views', '100', 'number', '최대 조회수', 0),
('preview', 'cleanup_enabled', 'true', 'boolean', '자동 정리 활성화', 0),
('preview', 'cleanup_days', '7', 'number', '만료 토큰 정리 기간 (일)', 0)
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- ============================================================
-- 3. 카테고리 (Categories) 초기 데이터
-- ============================================================

INSERT INTO `categories` (`name`, `slug`, `description`, `icon`, `color`, `order_index`) VALUES
('기관 소개', 'intro', '기관 소개 페이지', 'fa-building', '#3B82F6', 1),
('비전 및 미션', 'vision', '비전 및 미션', 'fa-lightbulb', '#10B981', 2),
('조직도', 'organization', '조직 구조', 'fa-sitemap', '#6366F1', 3),
('주요 활동', 'activities', '프로그램 및 활동', 'fa-hands-helping', '#F59E0B', 4),
('실적 및 성과', 'achievements', '사업 실적', 'fa-trophy', '#EF4444', 5),
('공지사항', 'notices', '공지사항', 'fa-bullhorn', '#8B5CF6', 6),
('자료실', 'resources', '자료 다운로드', 'fa-folder-open', '#06B6D4', 7),
('문의하기', 'contact', '문의 및 연락처', 'fa-envelope', '#EC4899', 8)
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- ============================================================
-- 4. 보호 메뉴 (Protected Menus) 초기 데이터
-- ============================================================

-- 헤더 메뉴 (법인 필수 메뉴)
INSERT INTO `menus` (`parent_id`, `location`, `label`, `url`, `display_order`, `is_active`, `is_protected`, `protection_reason`) VALUES
(NULL, 'header', '기관 소개', '/intro', 1, 1, 1, '법인 필수 메뉴'),
(NULL, 'header', '주요 활동', '/activities', 2, 1, 1, '법인 필수 메뉴'),
(NULL, 'header', '참여하기', '/participate', 3, 1, 1, '법인 필수 메뉴'),
(NULL, 'header', '알림마당', '/notices', 4, 1, 1, '법인 필수 메뉴'),
(NULL, 'header', '자료실', '/resources', 5, 1, 1, '법인 필수 메뉴')
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- 푸터 메뉴
INSERT INTO `menus` (`parent_id`, `location`, `label`, `url`, `display_order`, `is_active`, `is_protected`, `protection_reason`) VALUES
(NULL, 'footer', '개인정보처리방침', '/privacy', 1, 1, 1, '법적 필수 메뉴'),
(NULL, 'footer', '이용약관', '/terms', 2, 1, 1, '법적 필수 메뉴'),
(NULL, 'footer', '사이트맵', '/sitemap', 3, 1, 0, NULL),
(NULL, 'footer', '오시는 길', '/directions', 4, 1, 0, NULL)
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- ============================================================
-- 5. 기본 태그 (Tags) 초기 데이터
-- ============================================================

INSERT INTO `tags` (`name`, `slug`, `description`) VALUES
('AI역량', 'ai-competency', 'AI 역량 관련'),
('독서교육', 'reading-education', '독서 교육 관련'),
('인지개발', 'cognitive-development', '인지 개발 관련'),
('프로그램', 'program', '교육 프로그램'),
('실적', 'achievement', '사업 실적'),
('공지', 'notice', '공지사항'),
('이벤트', 'event', '이벤트'),
('뉴스', 'news', '뉴스 및 소식')
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- ============================================================
-- 6. 콘텐츠 블록 (Content Blocks) 초기 데이터
-- ============================================================

-- 재사용 가능한 공통 블록 (임시 - 실제 사용자 ID 필요)
-- 주의: created_by 값은 실제 관리자 사용자 ID로 변경 필요

INSERT INTO `content_blocks` (`block_type`, `block_key`, `title`, `content`, `is_reusable`, `created_by`) VALUES
('html', 'footer_copyright', '저작권 정보', '<p>Copyright © 2026 국민AI역량진흥문화원. All rights reserved.</p>', 1, 1),
('html', 'footer_address', '주소 정보', '<p>서울특별시 강남구 ...<br>Tel: 02-XXXX-XXXX | Email: contact@krcc.kiam.kr</p>', 1, 1),
('text', 'vision_statement', '비전 선언문', 'AI가 일하는 시대, 인간은 방향을 설계합니다', 1, 1)
ON DUPLICATE KEY UPDATE `updated_at` = CURRENT_TIMESTAMP;

-- ============================================================
-- 완료 메시지
-- ============================================================

SELECT '✅ 초기 데이터 입력 완료!' AS status,
       CONCAT(
         '역할: 5개, ',
         '설정: 25개, ',
         '카테고리: 8개, ',
         '메뉴: 9개, ',
         '태그: 8개, ',
         '콘텐츠 블록: 3개'
       ) AS summary;
