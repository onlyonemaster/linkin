-- 사용자 데이터 추가 (비밀번호: admin123 해시)
INSERT INTO users (email, password, name, role, is_active, created_at, updated_at) VALUES
('admin@krcc.kiam.kr', '$2a$10$YourBcryptHashHere', '시스템 관리자', 'super_admin', 1, NOW(), NOW()),
('kim@krcc.kiam.kr', '$2a$10$YourBcryptHashHere', '김관리', 'admin', 1, NOW(), NOW()),
('lee@krcc.kiam.kr', '$2a$10$YourBcryptHashHere', '이에디터', 'editor', 1, NOW(), NOW()),
('park@krcc.kiam.kr', '$2a$10$YourBcryptHashHere', '박검토', 'reviewer', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE updated_at = NOW();

-- 기본 페이지 생성
INSERT INTO pages (title, slug, content, status, meta_title, meta_description, author_id, created_at, updated_at, published_at) VALUES
('홈', 'home', '<h1>국민AI역량진흥문화원에 오신 것을 환영합니다</h1><p>AI시대 인간 핵심역량개발의 선도기관</p>', 'published', '국민AI역량진흥문화원', 'AI시대 인간 핵심역량개발을 선도하는 국민AI역량진흥문화원입니다.', 1, NOW(), NOW(), NOW()),
('기관 소개', 'about', '<h1>기관 소개</h1><p>국민AI역량진흥문화원은...</p>', 'published', '기관 소개 - 국민AI역량진흥문화원', 'AI시대 인간 핵심역량개발을 선도하는 국민AI역량진흥문화원을 소개합니다.', 1, NOW(), NOW(), NOW()),
('프로그램 안내', 'programs', '<h1>프로그램 안내</h1><p>다양한 교육 프로그램을 제공합니다.</p>', 'published', '프로그램 안내 - 국민AI역량진흥문화원', 'AI시대 핵심역량을 개발하는 다양한 교육 프로그램을 소개합니다.', 1, NOW(), NOW(), NOW())
ON DUPLICATE KEY UPDATE updated_at = NOW();

-- 공지사항 추가
INSERT INTO notices (title, content, is_pinned, allow_comments, author_id, views, created_at, updated_at) VALUES
('2025년 신년 인사', '<p>새해 복 많이 받으세요!</p><p>2025년 국민AI역량진흥문화원은 더욱 발전된 프로그램으로 여러분을 찾아뵙겠습니다.</p>', 1, 1, 1, 0, '2025-01-01 09:00:00', NOW()),
('독서토론 프로그램 참가자 모집', '<p>2025년 상반기 독서토론 프로그램 참가자를 모집합니다.</p><h3>모집 대상</h3><ul><li>초등 4학년 ~ 중학생</li></ul><h3>모집 기간</h3><p>2025년 1월 10일 ~ 1월 31일</p>', 1, 1, 1, 0, '2025-01-05 10:00:00', NOW()),
('12월 정기 휴무 안내', '<p>12월 25일(수) ~ 12월 27일(금)은 정기 휴무입니다.</p>', 0, 1, 1, 0, '2025-12-20 14:00:00', NOW())
ON DUPLICATE KEY UPDATE updated_at = NOW();

-- 행사 추가
INSERT INTO events (title, description, event_date, end_date, location, max_participants, registration_deadline, fee, author_id, created_at, updated_at) VALUES
('독서토론 프로그램 설명회', '<p>2025년 독서토론 프로그램에 대한 자세한 설명회를 개최합니다.</p><h3>프로그램 내용</h3><ul><li>독서토론의 중요성</li><li>프로그램 소개</li><li>참가 방법</li><li>Q&A</li></ul>', '2025-01-15 14:00:00', '2025-01-15 16:00:00', '본관 3층 세미나실', 50, '2025-01-14 23:59:59', 0, 1, NOW(), NOW()),
('AI시대 핵심역량 워크숍', '<p>AI와 함께 살아가는 시대, 필요한 핵심역량을 함께 개발하는 워크숍입니다.</p>', '2025-01-20 10:00:00', '2025-01-20 18:00:00', '온라인 (Zoom)', 100, '2025-01-19 23:59:59', 50000, 1, NOW(), NOW()),
('청소년 리더십 캠프', '<p>미래 리더로 성장하는 청소년 리더십 집중 캠프입니다.</p><h3>일정</h3><ul><li>1일차: 리더십 이론</li><li>2일차: 팀 빌딩</li><li>3일차: 프로젝트 발표</li></ul>', '2025-02-10 09:00:00', '2025-02-12 18:00:00', '강원도 평창 연수원', 30, '2025-02-05 23:59:59', 150000, 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE updated_at = NOW();

-- 파일 샘플 (실제 파일 업로드 후 추가)
-- INSERT INTO files (filename, original_name, file_path, file_size, mime_type, uploaded_by, created_at) VALUES
-- ('sample.jpg', '샘플이미지.jpg', '/uploads/2025/12/sample.jpg', 1234567, 'image/jpeg', 1, NOW());
