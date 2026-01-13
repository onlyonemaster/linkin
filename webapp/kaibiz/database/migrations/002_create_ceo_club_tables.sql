-- =====================================================
-- CEO 클럽 테이블 생성 마이그레이션
-- Migration: 002_create_ceo_club_tables
-- 
-- @author 아리 (AI Developer)
-- @date 2026-01-04
-- @version 1.0
-- 
-- 📊 CEO 클럽 관련 11개 테이블:
--    1. ceo_club_members (CEO 회원 정보)
--    2. ceo_documents (업로드 문서 관리)
--    3. ceo_interests_tracking (관심사 동적 트래킹)
--    4. ceo_matching_history (AI 매칭 이력)
--    5. ceo_ai_briefings (AI 브리핑)
--    6. ceo_projects (협업 프로젝트)
--    7. ceo_project_participants (프로젝트 참여자)
--    8. ceo_meetings (모임/행사)
--    9. ceo_meeting_attendees (모임 참석자)
--    10. ceo_content (큐레이션 콘텐츠)
--    11. ceo_ai_assistant_logs (AI 비서 대화 로그)
-- =====================================================

USE kaibizdb;

-- =====================================================
-- 1. CEO 클럽 회원 정보
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_club_members (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT 'CEO 회원 ID',
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID (users 테이블 FK)',
    
    -- 기본 정보
    status ENUM('PENDING', 'ACTIVE', 'INACTIVE', 'REJECTED') DEFAULT 'PENDING' COMMENT '회원 상태',
    member_type ENUM('REGULAR', 'VIP', 'PREMIUM') DEFAULT 'REGULAR' COMMENT '회원 등급',
    join_date DATETIME COMMENT '가입 승인일',
    
    -- 기업 정보 (AI 추출)
    company_name VARCHAR(200) COMMENT '회사명',
    company_size ENUM('STARTUP', 'SMALL', 'MEDIUM', 'LARGE') COMMENT '기업 규모',
    industry VARCHAR(100) COMMENT '산업 분야',
    revenue_range VARCHAR(50) COMMENT '매출 규모',
    employee_count INT COMMENT '직원 수',
    founded_year YEAR COMMENT '설립년도',
    
    -- AI 분석 정보
    ai_profile_summary TEXT COMMENT 'AI가 생성한 CEO 프로필 요약',
    ai_readiness_level INT DEFAULT 0 COMMENT 'AI 준비도 (0-100)',
    business_maturity ENUM('SEED', 'EARLY', 'GROWTH', 'MATURE') COMMENT '사업 성숙도',
    
    -- 정책 관심도
    policy_interest_level INT DEFAULT 0 COMMENT '정책 관심도 (0-100)',
    preferred_policy_types JSON COMMENT '선호 정책 유형 (JSON Array)',
    
    -- 주요 경영 과제 (AI 분석)
    main_challenges JSON COMMENT '경영 과제 리스트 (JSON Array)',
    business_goals JSON COMMENT '사업 목표 (JSON Array)',
    
    -- 문서 분석 메타데이터
    total_documents_uploaded INT DEFAULT 0 COMMENT '업로드한 문서 총 개수',
    last_document_analysis DATETIME COMMENT '마지막 문서 분석 일시',
    document_insights JSON COMMENT '문서별 인사이트 (JSON Object)',
    
    -- 활동 통계
    login_count INT DEFAULT 0 COMMENT '로그인 횟수',
    last_interest_update DATETIME COMMENT '마지막 관심사 업데이트',
    matching_score_avg DECIMAL(5,2) COMMENT '평균 매칭 스코어',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_user_id (user_id),
    INDEX idx_industry (industry),
    INDEX idx_ai_level (ai_readiness_level),
    INDEX idx_member_type (member_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO 클럽 회원 정보';

-- =====================================================
-- 2. CEO 업로드 문서 관리
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_documents (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '문서 ID',
    ceo_member_id BIGINT UNSIGNED NOT NULL COMMENT 'CEO 회원 ID',
    
    -- 문서 정보
    document_type ENUM('COMPANY_INTRO', 'BUSINESS_PLAN', 'POLICY_PROPOSAL', 'RESUME', 'PITCH_DECK', 'OTHER') COMMENT '문서 유형',
    file_name VARCHAR(255) COMMENT '원본 파일명',
    file_path VARCHAR(500) COMMENT '파일 저장 경로',
    file_size INT COMMENT '파일 크기 (bytes)',
    mime_type VARCHAR(100) COMMENT 'MIME 타입',
    
    -- AI 분석 결과
    analysis_status ENUM('PENDING', 'PROCESSING', 'COMPLETED', 'FAILED') DEFAULT 'PENDING' COMMENT '분석 상태',
    extracted_text LONGTEXT COMMENT 'OCR/파싱 결과 텍스트',
    ai_summary TEXT COMMENT 'AI 생성 요약',
    
    -- 추출된 핵심 정보
    extracted_info JSON COMMENT '추출된 정보 (JSON Object)',
    
    -- 분석 메타데이터
    confidence_score DECIMAL(5,2) COMMENT 'AI 분석 신뢰도 (0-100)',
    processing_time INT COMMENT '처리 시간 (초)',
    ai_model_version VARCHAR(50) COMMENT '사용된 AI 모델 버전',
    
    uploaded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '업로드 일시',
    analyzed_at DATETIME COMMENT '분석 완료 일시',
    
    FOREIGN KEY (ceo_member_id) REFERENCES ceo_club_members(id) ON DELETE CASCADE,
    INDEX idx_ceo_member (ceo_member_id),
    INDEX idx_status (analysis_status),
    INDEX idx_type (document_type),
    INDEX idx_uploaded_at (uploaded_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO 업로드 문서 관리';

-- =====================================================
-- 3. CEO 관심사 동적 트래킹
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_interests_tracking (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '트래킹 ID',
    ceo_member_id BIGINT UNSIGNED NOT NULL COMMENT 'CEO 회원 ID',
    
    -- 관심사 업데이트 유형
    update_type ENUM('LOGIN_SURVEY', 'DOCUMENT_ANALYSIS', 'ACTIVITY_BASED', 'MANUAL') DEFAULT 'LOGIN_SURVEY' COMMENT '업데이트 방식',
    
    -- 관심 분야 (다중 선택)
    interests JSON COMMENT '관심사 데이터 (JSON Object)',
    
    -- 우선순위 (AI 자동 계산)
    priority_scores JSON COMMENT '각 관심사의 가중치 (JSON Object)',
    
    -- 설문 응답 (로그인 시)
    survey_responses JSON COMMENT '체크박스 응답 원본 (JSON Array)',
    
    -- 유효성
    is_active BOOLEAN DEFAULT TRUE COMMENT '활성 여부',
    expires_at DATETIME COMMENT '만료 일시 (30일 후)',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    
    FOREIGN KEY (ceo_member_id) REFERENCES ceo_club_members(id) ON DELETE CASCADE,
    INDEX idx_ceo_member (ceo_member_id),
    INDEX idx_active (is_active, expires_at),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO 관심사 동적 트래킹';

-- =====================================================
-- 4. CEO 정책 매칭 이력
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_matching_history (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '매칭 이력 ID',
    ceo_member_id BIGINT UNSIGNED NOT NULL COMMENT 'CEO 회원 ID',
    policy_id BIGINT UNSIGNED NOT NULL COMMENT '정책사업 ID',
    
    -- 매칭 정보
    matching_type ENUM('AUTO', 'AI_RECOMMEND', 'MANUAL', 'CEO_SEARCH') COMMENT '매칭 유형',
    matching_score DECIMAL(5,2) COMMENT '매칭 스코어 (0-100)',
    
    -- 매칭 근거
    match_reasons JSON COMMENT '매칭 근거 상세 (JSON Array)',
    
    -- CEO 반응
    ceo_action ENUM('VIEWED', 'SAVED', 'APPLIED', 'IGNORED', 'REJECTED') COMMENT 'CEO 액션',
    action_date DATETIME COMMENT '액션 일시',
    feedback_rating INT COMMENT '피드백 평점 (1-5)',
    feedback_text TEXT COMMENT '피드백 텍스트',
    
    -- 결과 추적
    application_status ENUM('NOT_APPLIED', 'APPLIED', 'IN_PROGRESS', 'ACCEPTED', 'REJECTED') COMMENT '신청 상태',
    final_result VARCHAR(200) COMMENT '최종 결과',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    
    FOREIGN KEY (ceo_member_id) REFERENCES ceo_club_members(id) ON DELETE CASCADE,
    FOREIGN KEY (policy_id) REFERENCES policy_projects(id) ON DELETE CASCADE,
    INDEX idx_ceo_member (ceo_member_id),
    INDEX idx_policy (policy_id),
    INDEX idx_score (matching_score),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO 정책 매칭 이력';

-- =====================================================
-- 5. CEO AI 브리핑
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_ai_briefings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '브리핑 ID',
    ceo_member_id BIGINT UNSIGNED COMMENT 'CEO 회원 ID (NULL이면 전체 브리핑)',
    
    -- 브리핑 정보
    briefing_type ENUM('DAILY', 'WEEKLY', 'MONTHLY', 'EVENT', 'CUSTOM') COMMENT '브리핑 유형',
    title VARCHAR(300) COMMENT '제목',
    content LONGTEXT COMMENT '본문',
    summary TEXT COMMENT '요약',
    
    -- AI 생성 정보
    ai_generated BOOLEAN DEFAULT TRUE COMMENT 'AI 생성 여부',
    generation_prompt TEXT COMMENT 'AI 프롬프트',
    included_topics JSON COMMENT '포함된 주제들 (JSON Array)',
    
    -- 개인화
    personalized BOOLEAN DEFAULT FALSE COMMENT '개인화 여부',
    target_interests JSON COMMENT '타겟 관심사 (JSON Array)',
    
    -- 통계
    view_count INT DEFAULT 0 COMMENT '조회 수',
    read_time_avg INT COMMENT '평균 읽기 시간 (초)',
    
    published_at DATETIME COMMENT '발행 일시',
    expires_at DATETIME COMMENT '만료 일시',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    
    FOREIGN KEY (ceo_member_id) REFERENCES ceo_club_members(id) ON DELETE CASCADE,
    INDEX idx_ceo_member (ceo_member_id),
    INDEX idx_type_date (briefing_type, published_at),
    INDEX idx_published_at (published_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO AI 브리핑';

-- =====================================================
-- 6. CEO 협업 프로젝트
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_projects (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '프로젝트 ID',
    
    -- 프로젝트 정보
    title VARCHAR(300) COMMENT '프로젝트명',
    description TEXT COMMENT '설명',
    project_type ENUM('COLLABORATION', 'CONSORTIUM', 'STUDY', 'NETWORKING', 'POLICY_APPLY') COMMENT '프로젝트 유형',
    
    -- 주관
    owner_ceo_id BIGINT UNSIGNED NOT NULL COMMENT '주관 CEO ID',
    max_participants INT DEFAULT 10 COMMENT '최대 참여자 수',
    current_participants INT DEFAULT 1 COMMENT '현재 참여자 수',
    
    -- 상태
    status ENUM('RECRUITING', 'IN_PROGRESS', 'COMPLETED', 'CANCELLED') COMMENT '프로젝트 상태',
    
    -- 관심사/태그
    tags JSON COMMENT '태그 (JSON Array)',
    required_industries JSON COMMENT '필요 산업군 (JSON Array)',
    
    -- 일정
    start_date DATE COMMENT '시작일',
    end_date DATE COMMENT '종료일',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
    
    FOREIGN KEY (owner_ceo_id) REFERENCES ceo_club_members(id) ON DELETE CASCADE,
    INDEX idx_owner (owner_ceo_id),
    INDEX idx_status (status),
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO 협업 프로젝트';

-- =====================================================
-- 7. CEO 프로젝트 참여자
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_project_participants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '참여 ID',
    project_id BIGINT UNSIGNED NOT NULL COMMENT '프로젝트 ID',
    ceo_member_id BIGINT UNSIGNED NOT NULL COMMENT 'CEO 회원 ID',
    
    role ENUM('OWNER', 'CO_LEADER', 'MEMBER') COMMENT '역할',
    join_date DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '참여일',
    status ENUM('ACTIVE', 'LEFT', 'REMOVED') COMMENT '참여 상태',
    
    FOREIGN KEY (project_id) REFERENCES ceo_projects(id) ON DELETE CASCADE,
    FOREIGN KEY (ceo_member_id) REFERENCES ceo_club_members(id) ON DELETE CASCADE,
    UNIQUE KEY uk_project_ceo (project_id, ceo_member_id),
    INDEX idx_project (project_id),
    INDEX idx_ceo (ceo_member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO 프로젝트 참여자';

-- =====================================================
-- 8. CEO 모임/행사
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_meetings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '모임 ID',
    
    -- 모임 정보
    meeting_type ENUM('REGULAR', 'SPECIAL', 'WORKSHOP', 'SEMINAR', 'NETWORKING') COMMENT '모임 유형',
    title VARCHAR(300) COMMENT '모임명',
    description TEXT COMMENT '설명',
    
    -- 일정
    meeting_date DATETIME COMMENT '모임 일시',
    duration_minutes INT COMMENT '소요 시간 (분)',
    location VARCHAR(300) COMMENT '장소',
    is_online BOOLEAN DEFAULT FALSE COMMENT '온라인 여부',
    online_link VARCHAR(500) COMMENT '온라인 링크',
    
    -- 참여
    max_attendees INT COMMENT '최대 참석자 수',
    current_attendees INT DEFAULT 0 COMMENT '현재 참석자 수',
    registration_deadline DATETIME COMMENT '신청 마감일',
    
    -- 상태
    status ENUM('SCHEDULED', 'OPEN', 'CLOSED', 'CANCELLED', 'COMPLETED') COMMENT '모임 상태',
    
    -- 주제/태그
    topics JSON COMMENT '주제 (JSON Array)',
    target_audience JSON COMMENT '대상 그룹 (JSON Array)',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    
    INDEX idx_meeting_date (meeting_date),
    INDEX idx_status (status),
    INDEX idx_type (meeting_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO 모임/행사';

-- =====================================================
-- 9. CEO 모임 참석자
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_meeting_attendees (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '참석 ID',
    meeting_id BIGINT UNSIGNED NOT NULL COMMENT '모임 ID',
    ceo_member_id BIGINT UNSIGNED NOT NULL COMMENT 'CEO 회원 ID',
    
    registration_date DATETIME DEFAULT CURRENT_TIMESTAMP COMMENT '신청일',
    attendance_status ENUM('REGISTERED', 'ATTENDED', 'NO_SHOW', 'CANCELLED') COMMENT '참석 상태',
    check_in_time DATETIME COMMENT '체크인 시간',
    
    -- 피드백
    feedback_rating INT COMMENT '만족도 평점 (1-5)',
    feedback_text TEXT COMMENT '피드백 텍스트',
    
    FOREIGN KEY (meeting_id) REFERENCES ceo_meetings(id) ON DELETE CASCADE,
    FOREIGN KEY (ceo_member_id) REFERENCES ceo_club_members(id) ON DELETE CASCADE,
    UNIQUE KEY uk_meeting_ceo (meeting_id, ceo_member_id),
    INDEX idx_meeting (meeting_id),
    INDEX idx_ceo (ceo_member_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO 모임 참석자';

-- =====================================================
-- 10. CEO 큐레이션 콘텐츠
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_content (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '콘텐츠 ID',
    
    -- 콘텐츠 정보
    content_type ENUM('ARTICLE', 'VIDEO', 'PODCAST', 'CASE_STUDY', 'REPORT', 'NEWS') COMMENT '콘텐츠 유형',
    title VARCHAR(300) COMMENT '제목',
    summary TEXT COMMENT '요약',
    content LONGTEXT COMMENT '본문',
    external_url VARCHAR(500) COMMENT '외부 링크',
    thumbnail_url VARCHAR(500) COMMENT '썸네일 이미지 URL',
    
    -- 분류
    category VARCHAR(100) COMMENT '카테고리',
    tags JSON COMMENT '태그 (JSON Array)',
    target_interests JSON COMMENT 'AI 추천용 타겟 관심사 (JSON Array)',
    
    -- AI 생성 여부
    ai_generated BOOLEAN DEFAULT FALSE COMMENT 'AI 생성 여부',
    ai_curated BOOLEAN DEFAULT TRUE COMMENT 'AI 큐레이션 여부',
    
    -- 통계
    view_count INT DEFAULT 0 COMMENT '조회 수',
    like_count INT DEFAULT 0 COMMENT '좋아요 수',
    share_count INT DEFAULT 0 COMMENT '공유 수',
    avg_reading_time INT COMMENT '평균 읽기 시간 (초)',
    
    -- 상태
    status ENUM('DRAFT', 'PUBLISHED', 'ARCHIVED') COMMENT '상태',
    published_at DATETIME COMMENT '발행 일시',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    
    INDEX idx_type (content_type),
    INDEX idx_status_date (status, published_at),
    INDEX idx_category (category)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO 큐레이션 콘텐츠';

-- =====================================================
-- 11. CEO AI 비서 대화 로그
-- =====================================================
CREATE TABLE IF NOT EXISTS ceo_ai_assistant_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '로그 ID',
    ceo_member_id BIGINT UNSIGNED NOT NULL COMMENT 'CEO 회원 ID',
    
    -- 대화 정보
    session_id VARCHAR(100) COMMENT '세션 ID',
    user_message TEXT COMMENT '사용자 메시지',
    ai_response TEXT COMMENT 'AI 응답',
    
    -- 컨텍스트
    context_type ENUM('POLICY_SEARCH', 'BUSINESS_ADVICE', 'MATCHING', 'GENERAL') COMMENT '대화 유형',
    referenced_data JSON COMMENT '참조한 데이터 (정책ID 등) (JSON Array)',
    
    -- 메타데이터
    response_time_ms INT COMMENT '응답 시간 (밀리초)',
    ai_model VARCHAR(50) COMMENT '사용된 AI 모델',
    confidence_score DECIMAL(5,2) COMMENT '신뢰도 (0-100)',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '생성일',
    
    FOREIGN KEY (ceo_member_id) REFERENCES ceo_club_members(id) ON DELETE CASCADE,
    INDEX idx_ceo_member (ceo_member_id),
    INDEX idx_session (session_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='CEO AI 비서 대화 로그';

-- =====================================================
-- 완료 메시지
-- =====================================================
SELECT 'CEO 클럽 테이블 생성 완료! 총 11개 테이블이 생성되었습니다.' AS message;
