-- ============================================
-- 고객지원 시스템 데이터베이스 스키마
-- ============================================
-- Author: 아리 (AI Developer)
-- Date: 2026-01-08
-- Version: 1.0
-- ============================================

-- ============================================
-- 1. 문의하기 (Contact/Inquiry)
-- ============================================

CREATE TABLE IF NOT EXISTS inquiries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NULL COMMENT '회원 ID (비회원 NULL 가능)',
    name VARCHAR(100) NOT NULL COMMENT '문의자 이름',
    email VARCHAR(255) NOT NULL COMMENT '이메일',
    phone VARCHAR(20) NULL COMMENT '연락처',
    category ENUM('일반문의', '서비스문의', '기술지원', '제휴문의', '기타') DEFAULT '일반문의' COMMENT '문의 유형',
    subject VARCHAR(200) NOT NULL COMMENT '제목',
    content TEXT NOT NULL COMMENT '문의 내용',
    attachments JSON NULL COMMENT '첨부파일 (파일명, URL 배열)',
    status ENUM('pending', 'processing', 'completed', 'closed') DEFAULT 'pending' COMMENT '처리 상태',
    priority ENUM('low', 'normal', 'high', 'urgent') DEFAULT 'normal' COMMENT '우선순위',
    admin_reply TEXT NULL COMMENT '관리자 답변',
    admin_id BIGINT UNSIGNED NULL COMMENT '답변 관리자 ID',
    replied_at DATETIME NULL COMMENT '답변 일시',
    ip_address VARCHAR(45) NULL COMMENT 'IP 주소',
    user_agent VARCHAR(255) NULL COMMENT 'User Agent',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '문의 일시',
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_category (category),
    INDEX idx_created (created_at),
    INDEX idx_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='문의하기';

-- ============================================
-- 2. FAQ (자주 묻는 질문)
-- ============================================

CREATE TABLE IF NOT EXISTS faqs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL COMMENT 'FAQ 카테고리',
    question VARCHAR(500) NOT NULL COMMENT '질문',
    answer TEXT NOT NULL COMMENT '답변',
    order_num INT DEFAULT 0 COMMENT '정렬 순서',
    view_count INT DEFAULT 0 COMMENT '조회수',
    is_published TINYINT(1) DEFAULT 1 COMMENT '공개 여부',
    tags JSON NULL COMMENT '태그 배열',
    created_by BIGINT UNSIGNED NULL COMMENT '작성자 ID',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_published (is_published),
    INDEX idx_order (order_num),
    FULLTEXT KEY ft_search (question, answer)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='FAQ';

-- ============================================
-- 3. 공지사항 (Notices)
-- ============================================

CREATE TABLE IF NOT EXISTS notices (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category ENUM('일반', '중요', '업데이트', '이벤트', '시스템') DEFAULT '일반' COMMENT '공지 유형',
    title VARCHAR(200) NOT NULL COMMENT '제목',
    content TEXT NOT NULL COMMENT '내용',
    summary VARCHAR(500) NULL COMMENT '요약',
    thumbnail VARCHAR(255) NULL COMMENT '썸네일 이미지',
    is_pinned TINYINT(1) DEFAULT 0 COMMENT '상단 고정',
    is_important TINYINT(1) DEFAULT 0 COMMENT '중요 공지',
    is_published TINYINT(1) DEFAULT 1 COMMENT '공개 여부',
    view_count INT DEFAULT 0 COMMENT '조회수',
    published_at DATETIME NULL COMMENT '게시 일시',
    expired_at DATETIME NULL COMMENT '만료 일시',
    tags JSON NULL COMMENT '태그 배열',
    author_id BIGINT UNSIGNED NULL COMMENT '작성자 ID',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_pinned (is_pinned),
    INDEX idx_published (is_published),
    INDEX idx_published_at (published_at),
    INDEX idx_view_count (view_count),
    FULLTEXT KEY ft_search (title, content)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='공지사항';

-- ============================================
-- 4. 채용 공고 (Jobs)
-- ============================================

CREATE TABLE IF NOT EXISTS jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL COMMENT '채용 제목',
    department VARCHAR(100) NOT NULL COMMENT '부서/팀',
    position VARCHAR(100) NOT NULL COMMENT '직급/직책',
    employment_type ENUM('정규직', '계약직', '인턴', '프리랜서', '파트타임') DEFAULT '정규직' COMMENT '고용 형태',
    location VARCHAR(200) NOT NULL COMMENT '근무 지역',
    experience VARCHAR(100) NULL COMMENT '경력 조건 (예: 신입, 3년 이상)',
    education VARCHAR(100) NULL COMMENT '학력 조건',
    salary_range VARCHAR(100) NULL COMMENT '급여 범위',
    description TEXT NOT NULL COMMENT '직무 설명',
    requirements TEXT NULL COMMENT '자격 요건',
    preferred_skills TEXT NULL COMMENT '우대 사항',
    benefits TEXT NULL COMMENT '복리후생',
    application_process TEXT NULL COMMENT '지원 절차',
    deadline DATE NULL COMMENT '지원 마감일',
    is_published TINYINT(1) DEFAULT 1 COMMENT '공개 여부',
    is_urgent TINYINT(1) DEFAULT 0 COMMENT '급구',
    view_count INT DEFAULT 0 COMMENT '조회수',
    application_count INT DEFAULT 0 COMMENT '지원자 수',
    tags JSON NULL COMMENT '태그 (예: Python, AI, 풀타임)',
    recruiter_id BIGINT UNSIGNED NULL COMMENT '담당자 ID',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_published (is_published),
    INDEX idx_deadline (deadline),
    INDEX idx_employment_type (employment_type),
    INDEX idx_view_count (view_count),
    FULLTEXT KEY ft_search (title, description, requirements)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='채용 공고';

-- ============================================
-- 5. 채용 지원 (Job Applications)
-- ============================================

CREATE TABLE IF NOT EXISTS job_applications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    job_id BIGINT UNSIGNED NOT NULL COMMENT '채용 공고 ID',
    user_id BIGINT UNSIGNED NULL COMMENT '회원 ID (비회원 NULL 가능)',
    name VARCHAR(100) NOT NULL COMMENT '지원자 이름',
    email VARCHAR(255) NOT NULL COMMENT '이메일',
    phone VARCHAR(20) NOT NULL COMMENT '연락처',
    birth_date DATE NULL COMMENT '생년월일',
    address TEXT NULL COMMENT '주소',
    resume_file VARCHAR(255) NULL COMMENT '이력서 파일',
    portfolio_url VARCHAR(255) NULL COMMENT '포트폴리오 URL',
    cover_letter TEXT NULL COMMENT '자기소개서',
    expected_salary VARCHAR(100) NULL COMMENT '희망 연봉',
    available_date DATE NULL COMMENT '입사 가능일',
    status ENUM('pending', 'reviewing', 'interview', 'accepted', 'rejected') DEFAULT 'pending' COMMENT '진행 상태',
    notes TEXT NULL COMMENT '관리자 메모',
    reviewed_by BIGINT UNSIGNED NULL COMMENT '검토자 ID',
    reviewed_at DATETIME NULL COMMENT '검토 일시',
    ip_address VARCHAR(45) NULL COMMENT 'IP 주소',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (job_id) REFERENCES jobs(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_job (job_id),
    INDEX idx_status (status),
    INDEX idx_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='채용 지원';

-- ============================================
-- 초기 데이터 삽입
-- ============================================

-- FAQ 카테고리별 샘플
INSERT INTO faqs (category, question, answer, sort_order, is_active) VALUES
('회원가입', '회원가입은 어떻게 하나요?', '상단의 "회원가입" 버튼을 클릭하시고, 필요한 정보를 입력하신 후 이메일 인증을 완료하시면 됩니다.', 1, 1),
('회원가입', '비밀번호를 잊어버렸어요.', '로그인 페이지의 "비밀번호 찾기"를 클릭하여 가입하신 이메일로 재설정 링크를 받으실 수 있습니다.', 2, 1),
('서비스이용', 'CEO 클럽은 무엇인가요?', 'CEO 클럽은 회원 CEO들을 위한 프리미엄 서비스로, AI 기반 비즈니스 인사이트와 네트워킹 기회를 제공합니다.', 1, 1),
('서비스이용', '정책사업 매칭은 어떻게 이용하나요?', '마이페이지에서 사업자 정보를 등록하시면, AI가 자동으로 적합한 정책사업을 추천해드립니다.', 2, 1),
('결제/환불', '결제 수단은 무엇이 있나요?', '신용카드, 계좌이체, 가상계좌를 지원합니다. 법인카드도 사용 가능합니다.', 1, 1),
('기술지원', '사이트가 느리거나 오류가 발생해요.', '브라우저 캐시를 삭제하시거나 다른 브라우저를 사용해보세요. 문제가 지속되면 고객센터로 문의해주세요.', 1, 1);

-- 공지사항 샘플
INSERT INTO notices (category, title, content, summary, is_pinned, is_important, is_published, published_at) VALUES
('중요', '한국AI비즈협회 플랫폼 정식 오픈!', 
'한국AI비즈협회 플랫폼이 정식으로 오픈되었습니다.\n\n주요 서비스:\n- AI 기반 정책사업 매칭\n- CEO 클럽 프리미엄 서비스\n- 비즈니스 프로젝트 매칭\n- AI vs CEO 경영대결\n\n많은 관심과 참여 부탁드립니다.',
'한국AI비즈협회 플랫폼 정식 오픈 - AI 기반 비즈니스 혁신 플랫폼',
1, 1, 1, NOW()),

('업데이트', 'AI vs CEO 경영대결 기능 출시',
'CEO 여러분들이 AI와 실제 경영 전략을 겨룰 수 있는 새로운 기능이 출시되었습니다.\n\n- 주차별 비즈니스 시나리오\n- 전략 제출 및 커뮤니티 투표\n- 레벨업 및 랭킹 시스템\n- XP, 다이아, 배지 보상\n\n지금 바로 참여해보세요!',
'AI vs CEO 경영대결 - 실전 비즈니스 시나리오로 전략을 겨루세요',
0, 1, 1, NOW()),

('이벤트', '신규 회원 가입 이벤트 (1월)',
'1월 한달간 신규 가입하시는 모든 분께 특별 혜택을 드립니다.\n\n- CEO 클럽 1개월 무료 체험\n- 500 다이아 지급\n- 정책사업 프리미엄 매칭 1회 무료',
'신규 회원 가입 이벤트 - CEO 클럽 무료 체험 + 500 다이아',
0, 0, 1, NOW());

-- 채용 공고 샘플
INSERT INTO jobs (title, department, position, employment_type, location, experience, education, 
                  salary_range, description, requirements, preferred_skills, benefits, 
                  application_process, deadline, is_published, tags) VALUES
('AI 개발자', 'AI 개발팀', '주임~대리급', '정규직', '서울 강남구', '경력 2년 이상', '대졸 이상',
'연봉 4,000만원 ~ 6,000만원',
'AI 기반 비즈니스 솔루션을 개발하는 개발자를 모집합니다.\n\n주요 업무:\n- AI 모델 개발 및 최적화\n- API 서버 개발\n- 데이터 파이프라인 구축',
'필수 요건:\n- Python, TensorFlow/PyTorch 활용 경험\n- REST API 개발 경험\n- Git/GitHub 사용 경험',
'우대 사항:\n- NLP, Computer Vision 프로젝트 경험\n- AWS/GCP 클라우드 경험\n- Docker, Kubernetes 경험',
'복리후생:\n- 4대보험\n- 연차 15일\n- 교육비 지원\n- 최신 개발 장비 지원\n- 유연근무제',
'지원 방법:\n1. 이력서 및 포트폴리오 제출\n2. 서류 전형\n3. 실무 면접\n4. 최종 합격',
DATE_ADD(NOW(), INTERVAL 30 DAY), 1, '["Python", "AI", "머신러닝", "풀타임"]'),

('프론트엔드 개발자', '개발팀', '주임~대리급', '정규직', '서울 강남구', '경력 1년 이상', '대졸 이상',
'연봉 3,500만원 ~ 5,500만원',
'사용자 경험을 최우선으로 하는 프론트엔드 개발자를 찾습니다.\n\n주요 업무:\n- 웹 애플리케이션 UI/UX 개발\n- 반응형 웹 구현\n- API 연동',
'필수 요건:\n- JavaScript, HTML5, CSS3 능숙\n- React 또는 Vue.js 경험\n- 반응형 웹 개발 경험',
'우대 사항:\n- TypeScript 경험\n- UI/UX 디자인 능력\n- 프론트엔드 최적화 경험',
'복리후생:\n- 4대보험\n- 연차 15일\n- 교육비 지원\n- 최신 개발 장비 지원',
'지원 방법:\n1. 이력서 및 포트폴리오 제출\n2. 서류 전형\n3. 실무 면접\n4. 최종 합격',
DATE_ADD(NOW(), INTERVAL 30 DAY), 1, '["React", "JavaScript", "프론트엔드", "풀타임"]');

-- ============================================
-- 뷰 생성
-- ============================================

-- 문의 통계 뷰
CREATE OR REPLACE VIEW view_inquiry_stats AS
SELECT 
    DATE(created_at) as date,
    COUNT(*) as total_inquiries,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_count,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_count,
    AVG(CASE 
        WHEN replied_at IS NOT NULL 
        THEN TIMESTAMPDIFF(HOUR, created_at, replied_at) 
    END) as avg_response_hours
FROM inquiries
GROUP BY DATE(created_at)
ORDER BY date DESC;

-- 인기 FAQ 뷰
CREATE OR REPLACE VIEW view_popular_faqs AS
SELECT 
    id,
    category,
    question,
    answer,
    view_count,
    created_at
FROM faqs
WHERE is_published = 1
ORDER BY view_count DESC
LIMIT 20;

-- 최신 공지사항 뷰
CREATE OR REPLACE VIEW view_recent_notices AS
SELECT 
    id,
    category,
    title,
    summary,
    is_pinned,
    is_important,
    view_count,
    published_at
FROM notices
WHERE is_published = 1
AND (expired_at IS NULL OR expired_at > NOW())
ORDER BY is_pinned DESC, published_at DESC;

-- 채용 통계 뷰
CREATE OR REPLACE VIEW view_job_stats AS
SELECT 
    j.id,
    j.title,
    j.department,
    j.view_count,
    j.application_count,
    COUNT(ja.id) as actual_applications,
    j.deadline,
    DATEDIFF(j.deadline, NOW()) as days_remaining
FROM jobs j
LEFT JOIN job_applications ja ON j.id = ja.job_id
WHERE j.is_published = 1
GROUP BY j.id
ORDER BY j.created_at DESC;

-- ============================================
-- 완료
-- ============================================
SELECT '✅ 고객지원 시스템 데이터베이스 마이그레이션 완료!' as message;
SELECT 'Tables: inquiries, faqs, notices, jobs, job_applications' as created_tables;
SELECT 'Views: inquiry_stats, popular_faqs, recent_notices, job_stats' as created_views;
