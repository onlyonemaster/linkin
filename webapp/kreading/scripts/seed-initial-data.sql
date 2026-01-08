-- ============================================================
-- 국민AI역량진흥문화원 웹사이트
-- 초기 데이터 입력 스크립트
-- ============================================================

USE kreadingdb;

-- ============================================================
-- 1. 역할 (Roles) 초기 데이터
-- ============================================================

INSERT INTO `roles` (`name`, `display_name`, `description`, `level`) VALUES
('super_admin', '최고 관리자', '시스템 모든 권한', 10),
('admin', '관리자', '콘텐츠 및 사용자 관리', 7),
('editor', '에디터', '콘텐츠 작성 및 수정', 5),
('reviewer', '검토자', '콘텐츠 검토 및 승인', 3),
('viewer', '조회자', '읽기 전용', 1)
ON DUPLICATE KEY UPDATE `display_name` = VALUES(`display_name`);

-- ============================================================
-- 2. 관리자 사용자 (Users) 초기 데이터
-- ============================================================

-- 비밀번호: admin123 (bcrypt 해시)
INSERT INTO `users` (`email`, `password`, `name`, `phone`, `is_active`) VALUES
('admin@krcc.kiam.kr', '$2b$10$VOcU8kXDHV4b9NfvGUnPjO3fHFuNRSMciLgOeqfgHI0wIDMss86nC', '시스템 관리자', '02-0000-0000', 1),
('editor@krcc.kiam.kr', '$2b$10$VOcU8kXDHV4b9NfvGUnPjO3fHFuNRSMciLgOeqfgHI0wIDMss86nC', '콘텐츠 에디터', '02-0000-0001', 1)
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ============================================================
-- 3. 사용자-역할 연결 (User Roles)
-- ============================================================

INSERT INTO `user_roles` (`user_id`, `role_id`)
SELECT u.id, r.id 
FROM users u, roles r 
WHERE u.email = 'admin@krcc.kiam.kr' AND r.name = 'super_admin'
ON DUPLICATE KEY UPDATE `user_id` = VALUES(`user_id`);

INSERT INTO `user_roles` (`user_id`, `role_id`)
SELECT u.id, r.id 
FROM users u, roles r 
WHERE u.email = 'editor@krcc.kiam.kr' AND r.name = 'editor'
ON DUPLICATE KEY UPDATE `user_id` = VALUES(`user_id`);

-- ============================================================
-- 4. 시스템 설정 (Settings) 초기 데이터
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
('general', 'address', '서울특별시', 'string', '주소', 1),
('general', 'business_hours', '평일 09:00 - 18:00', 'string', '운영 시간', 1),
('general', 'timezone', 'Asia/Seoul', 'string', '시간대', 0)
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

-- SEO 설정
INSERT INTO `settings` (`setting_group`, `setting_key`, `setting_value`, `setting_type`, `description`, `is_public`) VALUES
('seo', 'meta_title', '국민AI역량진흥문화원', 'string', 'SEO 메타 제목', 1),
('seo', 'meta_description', 'AI 시대를 선도하는 국민 역량 진흥 기관', 'string', 'SEO 메타 설명', 1),
('seo', 'meta_keywords', 'AI역량,국민교육,독서교육,인지개발', 'string', 'SEO 키워드', 1)
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

-- ============================================================
-- 5. 카테고리 (Categories) 초기 데이터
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
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ============================================================
-- 6. 메뉴 (Menus) 초기 데이터
-- ============================================================

-- 헤더 메뉴
INSERT INTO `menus` (`parent_id`, `location`, `label`, `url`, `display_order`, `is_active`, `is_protected`, `protection_reason`) VALUES
(NULL, 'header', '기관 소개', '/about', 1, 1, 1, '법인 필수 메뉴'),
(NULL, 'header', '프로그램 안내', '/programs', 2, 1, 1, '법인 필수 메뉴'),
(NULL, 'header', '공지사항', '/notices', 3, 1, 0, NULL),
(NULL, 'header', '자료실', '/resources', 4, 1, 0, NULL),
(NULL, 'header', '문의하기', '/contact', 5, 1, 1, '법인 필수 메뉴')
ON DUPLICATE KEY UPDATE `label` = VALUES(`label`);

-- 푸터 메뉴
INSERT INTO `menus` (`parent_id`, `location`, `label`, `url`, `display_order`, `is_active`, `is_protected`, `protection_reason`) VALUES
(NULL, 'footer', '개인정보처리방침', '/privacy', 1, 1, 1, '법적 필수 메뉴'),
(NULL, 'footer', '이용약관', '/terms', 2, 1, 1, '법적 필수 메뉴'),
(NULL, 'footer', '사이트맵', '/sitemap', 3, 1, 0, NULL),
(NULL, 'footer', 'FAQ', '/faq', 4, 1, 0, NULL)
ON DUPLICATE KEY UPDATE `label` = VALUES(`label`);

-- ============================================================
-- 7. 태그 (Tags) 초기 데이터
-- ============================================================

INSERT INTO `tags` (`name`, `slug`, `description`) VALUES
('AI교육', 'ai-education', 'AI 교육 관련 콘텐츠'),
('독서교육', 'reading-education', '독서 교육 프로그램'),
('인지발달', 'cognitive-development', '인지 발달 관련'),
('워크샵', 'workshop', '워크샵 및 행사'),
('세미나', 'seminar', '세미나 및 강연'),
('공모전', 'contest', '공모전 및 대회'),
('자격증', 'certification', '자격증 프로그램'),
('연구', 'research', '연구 및 조사')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- ============================================================
-- 8. 콘텐츠 블록 (Content Blocks) 초기 데이터
-- ============================================================

-- 관리자 사용자 ID 가져오기
SET @admin_user_id = (SELECT id FROM users WHERE email = 'admin@krcc.kiam.kr' LIMIT 1);

INSERT INTO `content_blocks` (`block_type`, `block_key`, `title`, `content`, `order_index`, `is_reusable`, `is_active`, `created_by`) VALUES
('text', 'hero_title', '히어로 섹션 제목', '<h1>AI가 일하는 시대,<br>인간은 방향을 설계합니다</h1>', 1, 1, 1, @admin_user_id),
('text', 'hero_subtitle', '히어로 섹션 부제목', '<p>국민AI역량진흥문화원은 미래 사회를 준비하는 AI 역량 교육을 제공합니다</p>', 2, 1, 1, @admin_user_id),
('widget', 'statistics', '통계 위젯', '{"total_programs": 50, "total_students": 10000, "total_certificates": 5000, "satisfaction_rate": 98}', 3, 1, 1, @admin_user_id)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- ============================================================
-- 완료 메시지
-- ============================================================

SELECT '✅ 초기 데이터 입력 완료!' AS status;
SELECT 
    (SELECT COUNT(*) FROM roles) AS roles_count,
    (SELECT COUNT(*) FROM users) AS users_count,
    (SELECT COUNT(*) FROM settings) AS settings_count,
    (SELECT COUNT(*) FROM categories) AS categories_count,
    (SELECT COUNT(*) FROM menus) AS menus_count,
    (SELECT COUNT(*) FROM tags) AS tags_count,
    (SELECT COUNT(*) FROM content_blocks) AS content_blocks_count;
