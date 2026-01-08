-- 초기 데이터 삽입
USE kreadingdb;

-- ============================================
-- 1. 역할(Role) 데이터
-- ============================================

INSERT INTO roles (name, display_name, description, level) VALUES
('super_admin', '최고관리자', '모든 권한을 가진 최고 관리자', 100),
('content_manager', '콘텐츠 관리자', '콘텐츠 생성/수정/삭제 권한', 50),
('temp_editor', '임시 편집자', '제한된 편집 권한 (검토 필요)', 20),
('viewer', '열람자', '읽기 전용 권한', 10);

-- ============================================
-- 2. 기본 관리자 계정
-- 비밀번호: admin123! (실제 운영에서는 반드시 변경 필요)
-- ============================================

-- bcryptjs로 해시된 비밀번호: admin123!
-- 실제 비밀번호 해시는 애플리케이션에서 생성해야 합니다
INSERT INTO users (email, password, name, phone, is_active) VALUES
('admin@krcc.kiam.kr', '$2a$10$rQZ8qYZ5KYZ5KYZ5KYZ5Ke8qYZ5KYZ5KYZ5KYZ5KYZ5KYZ5KYZ5K', '시스템 관리자', '02-1234-5678', TRUE);

-- 관리자에게 최고관리자 역할 부여
INSERT INTO user_roles (user_id, role_id, granted_by) VALUES
(1, 1, NULL);

-- ============================================
-- 3. 보호된 필수 메뉴 (v2.1)
-- ============================================

-- 헤더 메뉴
INSERT INTO menus (location, label, url, display_order, is_active, is_protected, protection_reason) VALUES
('header', '법인 소개', '/about', 1, TRUE, TRUE, '법인 필수 정보 제공'),
('header', '사업 안내', '/business', 2, TRUE, FALSE, NULL),
('header', '공지사항', '/notice', 3, TRUE, FALSE, NULL),
('header', '공시/투명경영', '/disclosure', 4, TRUE, TRUE, '공익법인 법적 의무'),
('header', '후원하기', '/support', 5, TRUE, TRUE, '기부금 모집 필수');

-- 푸터 메뉴
INSERT INTO menus (location, label, url, display_order, is_active, is_protected, protection_reason) VALUES
('footer', '개인정보처리방침', '/privacy', 1, TRUE, TRUE, '법적 의무 페이지'),
('footer', '이용약관', '/terms', 2, TRUE, TRUE, '법적 의무 페이지'),
('footer', '이메일무단수집거부', '/email-policy', 3, TRUE, FALSE, NULL);

-- ============================================
-- 4. 샘플 페이지
-- ============================================

INSERT INTO pages (title, slug, content, status, is_published, published_at, created_by) VALUES
('법인 소개', 'about', 
'<h1>국민AI역량진흥문화원</h1>
<p>AI가 일하는 시대, 인간은 방향을 설계합니다.</p>
<h2>설립 목적</h2>
<p>단순한 기술 사용자를 넘어, AI를 통해 문제를 정의하고 새로운 가치를 창출하는 주체적인 인간 역량을 진흥합니다.</p>', 
'published', TRUE, NOW(), 1),

('공시/투명경영', 'disclosure',
'<h1>공시 정보</h1>
<p>사단법인 국민AI역량진흥문화원의 투명한 운영을 위한 공시 정보입니다.</p>
<h2>법인 정보</h2>
<ul>
<li>법인명: 사단법인 국민AI역량진흥문화원</li>
<li>이사장: 송조은</li>
<li>설립일: 2011년 9월 20일</li>
</ul>',
'published', TRUE, NOW(), 1),

('개인정보처리방침', 'privacy',
'<h1>개인정보처리방침</h1>
<p>국민AI역량진흥문화원은 개인정보 보호법에 따라 이용자의 개인정보 보호 및 권익을 보호하고 개인정보와 관련한 이용자의 고충을 원활하게 처리할 수 있도록 다음과 같은 처리방침을 두고 있습니다.</p>',
'published', TRUE, NOW(), 1);

-- ============================================
-- 5. 알림 기본 설정 (관리자)
-- ============================================

INSERT INTO notification_preferences (user_id) VALUES (1);

