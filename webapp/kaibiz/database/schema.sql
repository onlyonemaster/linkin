-- =====================================================
-- K-AIBA Platform - Database Schema
-- 한국AI비즈협회 플랫폼 데이터베이스 스키마
-- 
-- @author 아리 (AI Developer)
-- @date 2026-01-02
-- @version 2.0
-- 
-- 📊 총 37개 테이블:
--    - 회원 관련: 3개
--    - 정책사업: 6개
--    - 비즈니스: 5개
--    - AI 기능: 6개
--    - 결제/정산: 3개
--    - 커뮤니티: 2개
--    - CEO 클럽: 1개
--    - 관리자: 3개
--    - 기타: 8개
-- =====================================================

-- 데이터베이스 생성
CREATE DATABASE IF NOT EXISTS kaibizdb DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE kaibizdb;

-- =====================================================
-- 1. 회원 관련 테이블 (3개)
-- =====================================================

-- 1.1 사용자 테이블 (통합)
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY COMMENT '사용자 ID',
    email VARCHAR(255) NOT NULL UNIQUE COMMENT '이메일 (로그인 ID)',
    password VARCHAR(255) NOT NULL COMMENT '비밀번호 해시',
    username VARCHAR(100) NOT NULL COMMENT '사용자명',
    phone VARCHAR(20) COMMENT '연락처',
    user_type ENUM('individual', 'company', 'institution', 'partner') NOT NULL DEFAULT 'individual' COMMENT '회원 유형',
    role ENUM('user', 'admin', 'super_admin') NOT NULL DEFAULT 'user' COMMENT '역할',
    permissions JSON COMMENT '권한 (JSON)',
    status ENUM('active', 'inactive', 'suspended', 'withdrawn') NOT NULL DEFAULT 'active' COMMENT '상태',
    email_verified_at TIMESTAMP NULL COMMENT '이메일 인증 시각',
    last_login_at TIMESTAMP NULL COMMENT '마지막 로그인',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '가입일',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정일',
    deleted_at TIMESTAMP NULL COMMENT '탈퇴일 (소프트 삭제)',
    
    INDEX idx_email (email),
    INDEX idx_user_type (user_type),
    INDEX idx_role (role),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB COMMENT='사용자 테이블 (통합)';

-- 1.2 사용자 프로필 테이블
CREATE TABLE user_profiles (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    profile_image VARCHAR(255) COMMENT '프로필 이미지 경로',
    bio TEXT COMMENT '자기소개',
    job_title VARCHAR(100) COMMENT '직함',
    department VARCHAR(100) COMMENT '부서',
    skills JSON COMMENT '기술 스택 (JSON)',
    experience_years INT COMMENT '경력 (년)',
    portfolio_url VARCHAR(255) COMMENT '포트폴리오 URL',
    github_url VARCHAR(255) COMMENT 'GitHub URL',
    linkedin_url VARCHAR(255) COMMENT 'LinkedIn URL',
    address VARCHAR(255) COMMENT '주소',
    address_detail VARCHAR(255) COMMENT '상세주소',
    zipcode VARCHAR(10) COMMENT '우편번호',
    marketing_agreed BOOLEAN DEFAULT FALSE COMMENT '마케팅 수신 동의',
    privacy_agreed BOOLEAN DEFAULT TRUE COMMENT '개인정보 처리 동의',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB COMMENT='사용자 프로필';

-- 1.3 기업 정보 테이블
CREATE TABLE user_companies (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    company_name VARCHAR(200) NOT NULL COMMENT '기업명',
    business_number VARCHAR(20) COMMENT '사업자등록번호',
    ceo_name VARCHAR(100) COMMENT '대표자명',
    company_type ENUM('corporation', 'personal', 'non_profit', 'government') COMMENT '기업 유형',
    industry VARCHAR(100) COMMENT '업종',
    employee_count ENUM('1-10', '11-50', '51-200', '201-500', '500+') COMMENT '직원 수',
    annual_revenue VARCHAR(50) COMMENT '연 매출',
    establishment_date DATE COMMENT '설립일',
    company_address VARCHAR(255) COMMENT '기업 주소',
    company_phone VARCHAR(20) COMMENT '대표 전화',
    company_website VARCHAR(255) COMMENT '회사 웹사이트',
    company_description TEXT COMMENT '기업 소개',
    logo_image VARCHAR(255) COMMENT '로고 이미지',
    certification JSON COMMENT '인증서/특허 (JSON)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_company_name (company_name)
) ENGINE=InnoDB COMMENT='기업 정보';

-- =====================================================
-- 2. 정책사업 관련 테이블 (6개)
-- =====================================================

-- 2.1 정책사업 프로젝트 테이블
CREATE TABLE policy_projects (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED COMMENT '카테고리 ID (1-50)',
    title VARCHAR(300) NOT NULL COMMENT '사업명',
    description TEXT COMMENT '사업 설명',
    objectives TEXT COMMENT '사업 목표',
    budget BIGINT UNSIGNED COMMENT '예산 (원)',
    start_date DATE COMMENT '시작일',
    end_date DATE COMMENT '종료일',
    application_start DATE COMMENT '접수 시작일',
    application_end DATE COMMENT '접수 마감일',
    status ENUM('draft', 'open', 'closed', 'in_progress', 'completed', 'cancelled') DEFAULT 'draft' COMMENT '상태',
    requirements TEXT COMMENT '지원 요건',
    documents_required JSON COMMENT '필요 서류 (JSON)',
    contact_person VARCHAR(100) COMMENT '담당자',
    contact_email VARCHAR(255) COMMENT '담당자 이메일',
    contact_phone VARCHAR(20) COMMENT '담당자 연락처',
    attachments JSON COMMENT '첨부파일 (JSON)',
    view_count INT DEFAULT 0 COMMENT '조회수',
    application_count INT DEFAULT 0 COMMENT '신청 건수',
    created_by BIGINT UNSIGNED COMMENT '작성자 ID',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_application_dates (application_start, application_end),
    FULLTEXT idx_fulltext (title, description)
) ENGINE=InnoDB COMMENT='정책사업 프로젝트';

-- 2.2 정책사업 신청 테이블
CREATE TABLE policy_applications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id BIGINT UNSIGNED NOT NULL COMMENT '프로젝트 ID',
    applicant_id BIGINT UNSIGNED NOT NULL COMMENT '신청자 ID',
    application_data JSON NOT NULL COMMENT '신청 데이터 (JSON)',
    documents JSON COMMENT '제출 서류 (JSON)',
    status ENUM('draft', 'submitted', 'under_review', 'approved', 'rejected', 'withdrawn') DEFAULT 'draft' COMMENT '상태',
    submitted_at TIMESTAMP NULL COMMENT '제출일시',
    reviewed_at TIMESTAMP NULL COMMENT '심사일시',
    reviewer_id BIGINT UNSIGNED COMMENT '심사자 ID',
    review_comment TEXT COMMENT '심사 의견',
    ai_summary TEXT COMMENT 'AI 요약',
    ai_score DECIMAL(5,2) COMMENT 'AI 평가 점수',
    ai_analysis JSON COMMENT 'AI 분석 결과 (JSON)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (project_id) REFERENCES policy_projects(id) ON DELETE CASCADE,
    FOREIGN KEY (applicant_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (reviewer_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_project (project_id),
    INDEX idx_applicant (applicant_id),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='정책사업 신청';

-- 2.3 심사위원 테이블
CREATE TABLE evaluators (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    name VARCHAR(100) NOT NULL COMMENT '성명',
    affiliation VARCHAR(200) COMMENT '소속',
    position VARCHAR(100) COMMENT '직위',
    specialty VARCHAR(200) COMMENT '전문분야',
    career_years INT COMMENT '경력 (년)',
    email VARCHAR(255) COMMENT '이메일',
    phone VARCHAR(20) COMMENT '연락처',
    status ENUM('active', 'inactive') DEFAULT 'active' COMMENT '상태',
    assigned_count INT DEFAULT 0 COMMENT '배정 건수',
    completed_count INT DEFAULT 0 COMMENT '완료 건수',
    average_rating DECIMAL(3,2) COMMENT '평균 평점',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='심사위원';

-- 2.4 평가 기준 템플릿 테이블
CREATE TABLE evaluation_criteria (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id BIGINT UNSIGNED COMMENT '프로젝트 ID (NULL이면 공통 기준)',
    criteria_name VARCHAR(200) NOT NULL COMMENT '기준명',
    description TEXT COMMENT '설명',
    weight DECIMAL(5,2) NOT NULL COMMENT '가중치 (%)',
    sub_criteria JSON COMMENT '세부 기준 (JSON)',
    status ENUM('active', 'inactive') DEFAULT 'active' COMMENT '상태',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (project_id) REFERENCES policy_projects(id) ON DELETE CASCADE,
    INDEX idx_project (project_id)
) ENGINE=InnoDB COMMENT='평가 기준 템플릿';

-- 2.5 프로젝트 심사 테이블
CREATE TABLE project_evaluations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    application_id BIGINT UNSIGNED NOT NULL COMMENT '신청 ID',
    evaluator_id BIGINT UNSIGNED NOT NULL COMMENT '심사위원 ID',
    criteria_id BIGINT UNSIGNED COMMENT '평가 기준 ID',
    score DECIMAL(5,2) NOT NULL COMMENT '점수',
    comment TEXT COMMENT '평가 의견',
    strengths TEXT COMMENT '강점',
    weaknesses TEXT COMMENT '약점',
    suggestions TEXT COMMENT '개선 제안',
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending' COMMENT '상태',
    started_at TIMESTAMP NULL COMMENT '시작일시',
    completed_at TIMESTAMP NULL COMMENT '완료일시',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (application_id) REFERENCES policy_applications(id) ON DELETE CASCADE,
    FOREIGN KEY (evaluator_id) REFERENCES evaluators(id) ON DELETE CASCADE,
    FOREIGN KEY (criteria_id) REFERENCES evaluation_criteria(id) ON DELETE SET NULL,
    INDEX idx_application (application_id),
    INDEX idx_evaluator (evaluator_id),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='프로젝트 심사';

-- 2.6 컨소시엄 테이블
CREATE TABLE consortiums (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    application_id BIGINT UNSIGNED NOT NULL COMMENT '신청 ID',
    lead_partner_id BIGINT UNSIGNED NOT NULL COMMENT '주관기관 ID',
    consortium_name VARCHAR(200) COMMENT '컨소시엄명',
    total_budget BIGINT UNSIGNED COMMENT '총 예산',
    description TEXT COMMENT '설명',
    objectives TEXT COMMENT '목표',
    agreement_document VARCHAR(255) COMMENT '협약서 파일',
    status ENUM('draft', 'active', 'completed', 'dissolved') DEFAULT 'draft' COMMENT '상태',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (application_id) REFERENCES policy_applications(id) ON DELETE CASCADE,
    FOREIGN KEY (lead_partner_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_application (application_id),
    INDEX idx_lead_partner (lead_partner_id)
) ENGINE=InnoDB COMMENT='컨소시엄';

-- 2.7 컨소시엄 참여기관 테이블
CREATE TABLE consortium_members (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    consortium_id BIGINT UNSIGNED NOT NULL COMMENT '컨소시엄 ID',
    partner_id BIGINT UNSIGNED NOT NULL COMMENT '참여기관 ID',
    role ENUM('lead', 'participant', 'subcontractor') NOT NULL COMMENT '역할',
    responsibilities TEXT COMMENT '역할/책임',
    budget_share BIGINT UNSIGNED COMMENT '배정 예산',
    budget_share_percent DECIMAL(5,2) COMMENT '예산 비율 (%)',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '참여일',
    status ENUM('active', 'withdrawn') DEFAULT 'active' COMMENT '상태',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (consortium_id) REFERENCES consortiums(id) ON DELETE CASCADE,
    FOREIGN KEY (partner_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_consortium (consortium_id),
    INDEX idx_partner (partner_id)
) ENGINE=InnoDB COMMENT='컨소시엄 참여기관';

-- =====================================================
-- 3. 비즈니스 프로젝트 관련 테이블 (5개)
-- =====================================================

-- 3.1 비즈니스 프로젝트 테이블
CREATE TABLE business_projects (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED COMMENT '카테고리 ID (1-50)',
    client_id BIGINT UNSIGNED NOT NULL COMMENT '클라이언트 ID',
    title VARCHAR(300) NOT NULL COMMENT '프로젝트명',
    description TEXT COMMENT '프로젝트 설명',
    requirements TEXT COMMENT '요구사항',
    tech_stack JSON COMMENT '기술 스택 (JSON)',
    budget_min BIGINT UNSIGNED COMMENT '최소 예산',
    budget_max BIGINT UNSIGNED COMMENT '최대 예산',
    start_date DATE COMMENT '시작 예정일',
    deadline DATE COMMENT '마감일',
    duration_months INT COMMENT '예상 기간 (월)',
    team_size INT COMMENT '필요 인원',
    work_type ENUM('remote', 'onsite', 'hybrid') COMMENT '근무 형태',
    status ENUM('draft', 'open', 'in_progress', 'completed', 'cancelled') DEFAULT 'draft' COMMENT '상태',
    priority ENUM('low', 'medium', 'high', 'urgent') DEFAULT 'medium' COMMENT '우선순위',
    attachments JSON COMMENT '첨부파일 (JSON)',
    view_count INT DEFAULT 0 COMMENT '조회수',
    proposal_count INT DEFAULT 0 COMMENT '제안 건수',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (client_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_client (client_id),
    INDEX idx_category (category_id),
    INDEX idx_status (status),
    INDEX idx_deadline (deadline),
    FULLTEXT idx_fulltext (title, description)
) ENGINE=InnoDB COMMENT='비즈니스 프로젝트';

-- 3.2 프로젝트 제안 테이블
CREATE TABLE match_proposals (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id BIGINT UNSIGNED NOT NULL COMMENT '프로젝트 ID',
    proposer_id BIGINT UNSIGNED NOT NULL COMMENT '제안자 ID',
    proposal_type ENUM('policy', 'business') NOT NULL COMMENT '제안 유형',
    message TEXT COMMENT '제안 메시지',
    proposed_budget BIGINT UNSIGNED COMMENT '제안 금액',
    proposed_duration INT COMMENT '제안 기간 (일)',
    portfolio_url VARCHAR(255) COMMENT '포트폴리오 URL',
    attachments JSON COMMENT '첨부파일 (JSON)',
    status ENUM('pending', 'accepted', 'rejected', 'withdrawn') DEFAULT 'pending' COMMENT '상태',
    ai_matching_score DECIMAL(5,2) COMMENT 'AI 매칭 점수',
    ai_analysis JSON COMMENT 'AI 분석 (JSON)',
    responded_at TIMESTAMP NULL COMMENT '응답일시',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (project_id) REFERENCES business_projects(id) ON DELETE CASCADE,
    FOREIGN KEY (proposer_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_project (project_id),
    INDEX idx_proposer (proposer_id),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='프로젝트 제안';

-- 3.3 성과 지표 테이블
CREATE TABLE performance_metrics (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id BIGINT UNSIGNED NOT NULL COMMENT '프로젝트 ID',
    project_type ENUM('policy', 'business') NOT NULL COMMENT '프로젝트 유형',
    metric_type VARCHAR(50) NOT NULL COMMENT '지표 유형',
    metric_name VARCHAR(200) NOT NULL COMMENT '지표명',
    target_value DECIMAL(15,2) COMMENT '목표값',
    actual_value DECIMAL(15,2) COMMENT '실제값',
    unit VARCHAR(50) COMMENT '단위',
    measurement_date DATE COMMENT '측정일',
    description TEXT COMMENT '설명',
    evidence_url VARCHAR(255) COMMENT '증빙 자료 URL',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_project (project_id, project_type),
    INDEX idx_metric_type (metric_type),
    INDEX idx_measurement_date (measurement_date)
) ENGINE=InnoDB COMMENT='성과 지표';

-- 3.4 성과 보고서 테이블
CREATE TABLE performance_reports (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id BIGINT UNSIGNED NOT NULL COMMENT '프로젝트 ID',
    project_type ENUM('policy', 'business') NOT NULL COMMENT '프로젝트 유형',
    report_type ENUM('interim', 'final', 'annual') NOT NULL COMMENT '보고서 유형',
    report_title VARCHAR(300) NOT NULL COMMENT '보고서 제목',
    report_period_start DATE COMMENT '보고 기간 시작',
    report_period_end DATE COMMENT '보고 기간 종료',
    summary TEXT COMMENT '요약',
    achievements TEXT COMMENT '주요 성과',
    challenges TEXT COMMENT '어려움',
    next_steps TEXT COMMENT '향후 계획',
    attachments JSON COMMENT '첨부파일 (JSON)',
    ai_generated BOOLEAN DEFAULT FALSE COMMENT 'AI 생성 여부',
    ai_summary TEXT COMMENT 'AI 요약',
    status ENUM('draft', 'submitted', 'approved') DEFAULT 'draft' COMMENT '상태',
    submitted_at TIMESTAMP NULL COMMENT '제출일시',
    approved_at TIMESTAMP NULL COMMENT '승인일시',
    approved_by BIGINT UNSIGNED COMMENT '승인자 ID',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_project (project_id, project_type),
    INDEX idx_report_type (report_type),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='성과 보고서';

-- 3.5 프로젝트 일정 테이블
CREATE TABLE project_schedules (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id BIGINT UNSIGNED NOT NULL COMMENT '프로젝트 ID',
    project_type ENUM('policy', 'business') NOT NULL COMMENT '프로젝트 유형',
    task_name VARCHAR(200) NOT NULL COMMENT '작업명',
    description TEXT COMMENT '설명',
    start_date DATE NOT NULL COMMENT '시작일',
    end_date DATE NOT NULL COMMENT '종료일',
    status ENUM('not_started', 'in_progress', 'completed', 'delayed', 'cancelled') DEFAULT 'not_started' COMMENT '상태',
    progress TINYINT UNSIGNED DEFAULT 0 COMMENT '진행률 (0-100)',
    assigned_to BIGINT UNSIGNED COMMENT '담당자 ID',
    dependencies JSON COMMENT '선행 작업 (JSON)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_project (project_id, project_type),
    INDEX idx_dates (start_date, end_date),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='프로젝트 일정';

-- =====================================================
-- 4. AI 기능 관련 테이블 (6개)
-- =====================================================

-- 4.1 AI 대화 테이블
CREATE TABLE ai_conversations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED COMMENT '사용자 ID (NULL이면 비회원)',
    session_id VARCHAR(100) NOT NULL COMMENT '세션 ID',
    ai_feature ENUM('chatbot', 'analysis', 'matching', 'copilot', 'other') NOT NULL COMMENT 'AI 기능',
    role ENUM('user', 'assistant', 'system') NOT NULL COMMENT '역할',
    message TEXT NOT NULL COMMENT '메시지 내용',
    context JSON COMMENT '컨텍스트 (JSON)',
    metadata JSON COMMENT '메타데이터 (JSON)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_session (session_id),
    INDEX idx_ai_feature (ai_feature),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB COMMENT='AI 대화 기록';

-- 4.2 AI 분석 결과 테이블
CREATE TABLE ai_analysis_results (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    analysis_type ENUM('application', 'project', 'profile', 'document', 'other') NOT NULL COMMENT '분석 유형',
    target_id BIGINT UNSIGNED NOT NULL COMMENT '대상 ID',
    target_type VARCHAR(50) NOT NULL COMMENT '대상 유형',
    model_used VARCHAR(100) COMMENT '사용 모델',
    prompt_template_id BIGINT UNSIGNED COMMENT '프롬프트 템플릿 ID',
    result_summary TEXT COMMENT '결과 요약',
    result_data JSON COMMENT '상세 결과 (JSON)',
    confidence_score DECIMAL(5,2) COMMENT '신뢰도 점수',
    processing_time_ms INT COMMENT '처리 시간 (ms)',
    tokens_used INT COMMENT '사용 토큰 수',
    cost_usd DECIMAL(10,6) COMMENT '비용 (USD)',
    created_by BIGINT UNSIGNED COMMENT '요청자 ID',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_target (target_id, target_type),
    INDEX idx_analysis_type (analysis_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB COMMENT='AI 분석 결과';

-- 4.3 AI 매칭 추천 테이블
CREATE TABLE ai_matching_recommendations (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    project_id BIGINT UNSIGNED NOT NULL COMMENT '프로젝트 ID',
    project_type ENUM('policy', 'business') NOT NULL COMMENT '프로젝트 유형',
    matching_score DECIMAL(5,2) NOT NULL COMMENT '매칭 점수',
    tech_match_score DECIMAL(5,2) COMMENT '기술 매칭 점수',
    experience_match_score DECIMAL(5,2) COMMENT '경험 매칭 점수',
    collaboration_score DECIMAL(5,2) COMMENT '협업 점수',
    reasoning TEXT COMMENT 'AI 추천 이유',
    strengths JSON COMMENT '강점 (JSON)',
    concerns JSON COMMENT '주의사항 (JSON)',
    recommended_role VARCHAR(100) COMMENT '추천 역할',
    status ENUM('pending', 'viewed', 'applied', 'dismissed') DEFAULT 'pending' COMMENT '상태',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_project (project_id, project_type),
    INDEX idx_matching_score (matching_score),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='AI 매칭 추천';

-- 4.4 AI 사용 로그 테이블
CREATE TABLE ai_usage_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED COMMENT '사용자 ID',
    ai_feature ENUM('chatbot', 'analysis', 'matching', 'copilot', 'report_generation', 'other') NOT NULL COMMENT 'AI 기능',
    model_used VARCHAR(100) NOT NULL COMMENT '사용 모델',
    prompt_text TEXT COMMENT '프롬프트',
    response_text TEXT COMMENT '응답',
    tokens_prompt INT COMMENT '프롬프트 토큰',
    tokens_completion INT COMMENT '완료 토큰',
    tokens_total INT COMMENT '총 토큰',
    cost_usd DECIMAL(10,6) COMMENT '비용 (USD)',
    processing_time_ms INT COMMENT '처리 시간 (ms)',
    status ENUM('success', 'error', 'timeout') NOT NULL COMMENT '상태',
    error_message TEXT COMMENT '오류 메시지',
    ip_address VARCHAR(45) COMMENT 'IP 주소',
    user_agent VARCHAR(255) COMMENT 'User Agent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_ai_feature (ai_feature),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB COMMENT='AI 사용 로그';

-- 4.5 AI 프롬프트 템플릿 테이블
CREATE TABLE ai_prompt_templates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(200) NOT NULL COMMENT '템플릿명',
    template_key VARCHAR(100) NOT NULL UNIQUE COMMENT '템플릿 키',
    category VARCHAR(100) COMMENT '카테고리',
    description TEXT COMMENT '설명',
    prompt_template TEXT NOT NULL COMMENT '프롬프트 템플릿',
    variables JSON COMMENT '변수 정의 (JSON)',
    model_recommended VARCHAR(100) COMMENT '권장 모델',
    temperature DECIMAL(3,2) COMMENT '온도',
    max_tokens INT COMMENT '최대 토큰',
    usage_count INT DEFAULT 0 COMMENT '사용 횟수',
    average_rating DECIMAL(3,2) COMMENT '평균 평점',
    status ENUM('active', 'inactive', 'deprecated') DEFAULT 'active' COMMENT '상태',
    version VARCHAR(20) DEFAULT '1.0' COMMENT '버전',
    created_by BIGINT UNSIGNED COMMENT '작성자 ID',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_template_key (template_key),
    INDEX idx_category (category),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='AI 프롬프트 템플릿';

-- 4.6 AI 비용 추적 테이블
CREATE TABLE ai_cost_tracking (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED COMMENT '사용자 ID (NULL이면 전체)',
    tracking_period DATE NOT NULL COMMENT '추적 기간 (일)',
    ai_feature ENUM('chatbot', 'analysis', 'matching', 'copilot', 'report_generation', 'other') COMMENT 'AI 기능',
    total_requests INT DEFAULT 0 COMMENT '총 요청 수',
    successful_requests INT DEFAULT 0 COMMENT '성공 요청 수',
    failed_requests INT DEFAULT 0 COMMENT '실패 요청 수',
    total_tokens INT DEFAULT 0 COMMENT '총 토큰 수',
    total_cost_usd DECIMAL(10,6) DEFAULT 0 COMMENT '총 비용 (USD)',
    average_response_time_ms INT COMMENT '평균 응답 시간 (ms)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_tracking_period (tracking_period),
    INDEX idx_ai_feature (ai_feature),
    UNIQUE KEY unique_tracking (user_id, tracking_period, ai_feature)
) ENGINE=InnoDB COMMENT='AI 비용 추적';

-- =====================================================
-- 5. 결제/정산 관련 테이블 (3개)
-- =====================================================

-- 5.1 결제 테이블
CREATE TABLE payments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    order_id VARCHAR(100) NOT NULL UNIQUE COMMENT '주문번호',
    payment_type ENUM('membership', 'project', 'service', 'other') NOT NULL COMMENT '결제 유형',
    related_id BIGINT UNSIGNED COMMENT '관련 ID',
    amount BIGINT UNSIGNED NOT NULL COMMENT '결제 금액',
    vat BIGINT UNSIGNED DEFAULT 0 COMMENT '부가세',
    total_amount BIGINT UNSIGNED NOT NULL COMMENT '총 금액',
    payment_method ENUM('card', 'bank_transfer', 'virtual_account', 'phone', 'other') NOT NULL COMMENT '결제 수단',
    pg_provider VARCHAR(50) COMMENT 'PG사',
    pg_tid VARCHAR(100) COMMENT 'PG 거래번호',
    card_name VARCHAR(50) COMMENT '카드사',
    card_number VARCHAR(20) COMMENT '카드번호 (마스킹)',
    status ENUM('pending', 'paid', 'failed', 'cancelled', 'refunded') DEFAULT 'pending' COMMENT '상태',
    paid_at TIMESTAMP NULL COMMENT '결제일시',
    cancelled_at TIMESTAMP NULL COMMENT '취소일시',
    refunded_at TIMESTAMP NULL COMMENT '환불일시',
    refund_reason TEXT COMMENT '환불 사유',
    receipt_url VARCHAR(255) COMMENT '영수증 URL',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_order_id (order_id),
    INDEX idx_status (status),
    INDEX idx_paid_at (paid_at)
) ENGINE=InnoDB COMMENT='결제';

-- 5.2 정산 테이블
CREATE TABLE settlements (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    settlement_period_start DATE NOT NULL COMMENT '정산 기간 시작',
    settlement_period_end DATE NOT NULL COMMENT '정산 기간 종료',
    total_revenue BIGINT UNSIGNED NOT NULL COMMENT '총 매출',
    platform_fee BIGINT UNSIGNED NOT NULL COMMENT '플랫폼 수수료',
    vat BIGINT UNSIGNED DEFAULT 0 COMMENT '부가세',
    settlement_amount BIGINT UNSIGNED NOT NULL COMMENT '정산 금액',
    transaction_count INT DEFAULT 0 COMMENT '거래 건수',
    bank_name VARCHAR(50) COMMENT '은행명',
    account_number VARCHAR(50) COMMENT '계좌번호',
    account_holder VARCHAR(100) COMMENT '예금주',
    status ENUM('pending', 'approved', 'transferred', 'failed') DEFAULT 'pending' COMMENT '상태',
    approved_at TIMESTAMP NULL COMMENT '승인일시',
    approved_by BIGINT UNSIGNED COMMENT '승인자 ID',
    transferred_at TIMESTAMP NULL COMMENT '송금일시',
    notes TEXT COMMENT '비고',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_period (settlement_period_start, settlement_period_end),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='정산';

-- 5.3 정산 상세 테이블
CREATE TABLE settlement_details (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    settlement_id BIGINT UNSIGNED NOT NULL COMMENT '정산 ID',
    payment_id BIGINT UNSIGNED NOT NULL COMMENT '결제 ID',
    amount BIGINT UNSIGNED NOT NULL COMMENT '금액',
    fee BIGINT UNSIGNED NOT NULL COMMENT '수수료',
    net_amount BIGINT UNSIGNED NOT NULL COMMENT '순액',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (settlement_id) REFERENCES settlements(id) ON DELETE CASCADE,
    FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE,
    INDEX idx_settlement (settlement_id),
    INDEX idx_payment (payment_id)
) ENGINE=InnoDB COMMENT='정산 상세';

-- =====================================================
-- 6. 커뮤니티 관련 테이블 (2개)
-- =====================================================

-- 6.1 게시글 테이블
CREATE TABLE posts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL COMMENT '카테고리',
    author_id BIGINT UNSIGNED NOT NULL COMMENT '작성자 ID',
    title VARCHAR(300) NOT NULL COMMENT '제목',
    content TEXT NOT NULL COMMENT '내용',
    attachments JSON COMMENT '첨부파일 (JSON)',
    is_notice BOOLEAN DEFAULT FALSE COMMENT '공지사항 여부',
    is_featured BOOLEAN DEFAULT FALSE COMMENT '추천글 여부',
    view_count INT DEFAULT 0 COMMENT '조회수',
    like_count INT DEFAULT 0 COMMENT '좋아요 수',
    comment_count INT DEFAULT 0 COMMENT '댓글 수',
    status ENUM('published', 'draft', 'hidden', 'deleted') DEFAULT 'published' COMMENT '상태',
    published_at TIMESTAMP NULL COMMENT '게시일시',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_category (category),
    INDEX idx_author (author_id),
    INDEX idx_status (status),
    INDEX idx_published_at (published_at),
    FULLTEXT idx_fulltext (title, content)
) ENGINE=InnoDB COMMENT='게시글';

-- 6.2 댓글 테이블
CREATE TABLE comments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    post_id BIGINT UNSIGNED NOT NULL COMMENT '게시글 ID',
    parent_id BIGINT UNSIGNED COMMENT '부모 댓글 ID',
    author_id BIGINT UNSIGNED NOT NULL COMMENT '작성자 ID',
    content TEXT NOT NULL COMMENT '내용',
    like_count INT DEFAULT 0 COMMENT '좋아요 수',
    status ENUM('published', 'hidden', 'deleted') DEFAULT 'published' COMMENT '상태',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_post (post_id),
    INDEX idx_parent (parent_id),
    INDEX idx_author (author_id)
) ENGINE=InnoDB COMMENT='댓글';

-- =====================================================
-- 7. CEO 클럽 관련 테이블 (1개)
-- =====================================================

-- 7.1 CEO 클럽 회원 테이블
CREATE TABLE ceo_club_members (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    membership_level ENUM('bronze', 'silver', 'gold', 'platinum') NOT NULL COMMENT '등급',
    joined_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '가입일',
    expired_at TIMESTAMP NULL COMMENT '만료일',
    status ENUM('active', 'expired', 'suspended') DEFAULT 'active' COMMENT '상태',
    benefits JSON COMMENT '혜택 (JSON)',
    events_attended INT DEFAULT 0 COMMENT '참석한 이벤트 수',
    networking_count INT DEFAULT 0 COMMENT '네트워킹 횟수',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_membership_level (membership_level),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='CEO 클럽 회원';

-- =====================================================
-- 8. 관리자 관련 테이블 (3개)
-- =====================================================

-- 8.1 활동 로그 테이블
CREATE TABLE activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED COMMENT '사용자 ID',
    action VARCHAR(100) NOT NULL COMMENT '액션',
    resource_type VARCHAR(50) COMMENT '리소스 유형',
    resource_id BIGINT UNSIGNED COMMENT '리소스 ID',
    description TEXT COMMENT '설명',
    changes JSON COMMENT '변경 내용 (JSON)',
    ip_address VARCHAR(45) COMMENT 'IP 주소',
    user_agent VARCHAR(255) COMMENT 'User Agent',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_action (action),
    INDEX idx_resource (resource_type, resource_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB COMMENT='활동 로그';

-- 8.2 시스템 설정 테이블
CREATE TABLE system_settings (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE COMMENT '설정 키',
    setting_value TEXT COMMENT '설정 값',
    setting_type ENUM('string', 'number', 'boolean', 'json') NOT NULL DEFAULT 'string' COMMENT '설정 유형',
    category VARCHAR(50) COMMENT '카테고리',
    description TEXT COMMENT '설명',
    is_public BOOLEAN DEFAULT FALSE COMMENT '공개 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_setting_key (setting_key),
    INDEX idx_category (category)
) ENGINE=InnoDB COMMENT='시스템 설정';

-- 8.3 알림 테이블
CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    notification_type VARCHAR(50) NOT NULL COMMENT '알림 유형',
    title VARCHAR(200) NOT NULL COMMENT '제목',
    message TEXT NOT NULL COMMENT '메시지',
    link VARCHAR(255) COMMENT '링크 URL',
    related_type VARCHAR(50) COMMENT '관련 유형',
    related_id BIGINT UNSIGNED COMMENT '관련 ID',
    is_read BOOLEAN DEFAULT FALSE COMMENT '읽음 여부',
    read_at TIMESTAMP NULL COMMENT '읽은 시각',
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium' COMMENT '우선순위',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user (user_id),
    INDEX idx_is_read (is_read),
    INDEX idx_notification_type (notification_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB COMMENT='알림';

-- =====================================================
-- 9. 기타 테이블 (8개)
-- =====================================================

-- 9.1 파일 관리 테이블
CREATE TABLE files (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    uploaded_by BIGINT UNSIGNED COMMENT '업로드자 ID',
    original_name VARCHAR(255) NOT NULL COMMENT '원본 파일명',
    stored_name VARCHAR(255) NOT NULL COMMENT '저장 파일명',
    file_path VARCHAR(500) NOT NULL COMMENT '파일 경로',
    file_size BIGINT UNSIGNED NOT NULL COMMENT '파일 크기 (bytes)',
    mime_type VARCHAR(100) COMMENT 'MIME 타입',
    extension VARCHAR(20) COMMENT '확장자',
    download_count INT DEFAULT 0 COMMENT '다운로드 횟수',
    is_public BOOLEAN DEFAULT FALSE COMMENT '공개 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_uploaded_by (uploaded_by),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB COMMENT='파일 관리';

-- 9.2 카테고리 테이블
CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    parent_id INT UNSIGNED COMMENT '부모 카테고리 ID',
    category_type ENUM('policy', 'business', 'community', 'resource') NOT NULL COMMENT '카테고리 유형',
    name VARCHAR(100) NOT NULL COMMENT '카테고리명',
    slug VARCHAR(100) NOT NULL COMMENT 'Slug',
    description TEXT COMMENT '설명',
    icon VARCHAR(100) COMMENT '아이콘',
    color VARCHAR(20) COMMENT '색상',
    sort_order INT DEFAULT 0 COMMENT '정렬 순서',
    is_active BOOLEAN DEFAULT TRUE COMMENT '활성화 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (parent_id) REFERENCES categories(id) ON DELETE CASCADE,
    INDEX idx_parent (parent_id),
    INDEX idx_category_type (category_type),
    INDEX idx_slug (slug)
) ENGINE=InnoDB COMMENT='카테고리';

-- 9.3 배너 테이블
CREATE TABLE banners (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL COMMENT '제목',
    description TEXT COMMENT '설명',
    image_url VARCHAR(255) NOT NULL COMMENT '이미지 URL',
    link_url VARCHAR(255) COMMENT '링크 URL',
    position VARCHAR(50) NOT NULL COMMENT '위치',
    sort_order INT DEFAULT 0 COMMENT '정렬 순서',
    start_date TIMESTAMP NULL COMMENT '시작일시',
    end_date TIMESTAMP NULL COMMENT '종료일시',
    click_count INT DEFAULT 0 COMMENT '클릭 수',
    is_active BOOLEAN DEFAULT TRUE COMMENT '활성화 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_position (position),
    INDEX idx_is_active (is_active),
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB COMMENT='배너';

-- 9.4 FAQ 테이블
CREATE TABLE faqs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category VARCHAR(50) NOT NULL COMMENT '카테고리',
    question VARCHAR(500) NOT NULL COMMENT '질문',
    answer TEXT NOT NULL COMMENT '답변',
    sort_order INT DEFAULT 0 COMMENT '정렬 순서',
    view_count INT DEFAULT 0 COMMENT '조회수',
    is_active BOOLEAN DEFAULT TRUE COMMENT '활성화 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_category (category),
    INDEX idx_is_active (is_active),
    FULLTEXT idx_fulltext (question, answer)
) ENGINE=InnoDB COMMENT='FAQ';

-- 9.5 문의 테이블
CREATE TABLE inquiries (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED COMMENT '사용자 ID',
    inquiry_type ENUM('general', 'technical', 'billing', 'partnership', 'other') NOT NULL COMMENT '문의 유형',
    name VARCHAR(100) NOT NULL COMMENT '이름',
    email VARCHAR(255) NOT NULL COMMENT '이메일',
    phone VARCHAR(20) COMMENT '연락처',
    subject VARCHAR(300) NOT NULL COMMENT '제목',
    message TEXT NOT NULL COMMENT '문의 내용',
    attachments JSON COMMENT '첨부파일 (JSON)',
    status ENUM('pending', 'in_progress', 'answered', 'closed') DEFAULT 'pending' COMMENT '상태',
    answer TEXT COMMENT '답변',
    answered_by BIGINT UNSIGNED COMMENT '답변자 ID',
    answered_at TIMESTAMP NULL COMMENT '답변일시',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (answered_by) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_inquiry_type (inquiry_type),
    INDEX idx_status (status)
) ENGINE=InnoDB COMMENT='문의';

-- 9.6 이벤트 테이블
CREATE TABLE events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(300) NOT NULL COMMENT '이벤트명',
    description TEXT COMMENT '설명',
    event_type ENUM('seminar', 'workshop', 'networking', 'webinar', 'other') NOT NULL COMMENT '이벤트 유형',
    start_datetime TIMESTAMP NOT NULL COMMENT '시작일시',
    end_datetime TIMESTAMP NOT NULL COMMENT '종료일시',
    location VARCHAR(255) COMMENT '장소',
    online_link VARCHAR(255) COMMENT '온라인 링크',
    max_participants INT COMMENT '최대 참가자 수',
    current_participants INT DEFAULT 0 COMMENT '현재 참가자 수',
    is_free BOOLEAN DEFAULT TRUE COMMENT '무료 여부',
    fee BIGINT UNSIGNED COMMENT '참가비',
    organizer VARCHAR(200) COMMENT '주최자',
    poster_image VARCHAR(255) COMMENT '포스터 이미지',
    status ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming' COMMENT '상태',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_event_type (event_type),
    INDEX idx_status (status),
    INDEX idx_start_datetime (start_datetime)
) ENGINE=InnoDB COMMENT='이벤트';

-- 9.7 이벤트 참가 테이블
CREATE TABLE event_participants (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    event_id BIGINT UNSIGNED NOT NULL COMMENT '이벤트 ID',
    user_id BIGINT UNSIGNED NOT NULL COMMENT '사용자 ID',
    registration_data JSON COMMENT '등록 데이터 (JSON)',
    payment_id BIGINT UNSIGNED COMMENT '결제 ID',
    status ENUM('registered', 'attended', 'cancelled', 'no_show') DEFAULT 'registered' COMMENT '상태',
    registered_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT '등록일시',
    attended_at TIMESTAMP NULL COMMENT '참석일시',
    
    FOREIGN KEY (event_id) REFERENCES events(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE SET NULL,
    INDEX idx_event (event_id),
    INDEX idx_user (user_id),
    INDEX idx_status (status),
    UNIQUE KEY unique_participant (event_id, user_id)
) ENGINE=InnoDB COMMENT='이벤트 참가';

-- 9.8 검색 로그 테이블
CREATE TABLE search_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED COMMENT '사용자 ID',
    search_query VARCHAR(500) NOT NULL COMMENT '검색어',
    search_type VARCHAR(50) COMMENT '검색 유형',
    result_count INT DEFAULT 0 COMMENT '결과 개수',
    filters JSON COMMENT '필터 (JSON)',
    ip_address VARCHAR(45) COMMENT 'IP 주소',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user (user_id),
    INDEX idx_search_query (search_query(255)),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB COMMENT='검색 로그';

-- =====================================================
-- 초기 데이터 삽입 (필요시)
-- =====================================================

-- 기본 관리자 계정 (비밀번호: admin123!)
INSERT INTO users (email, password, username, user_type, role, status, email_verified_at) VALUES
('admin@kaibiz.kiam.kr', '$2y$12$LQv3c1yycEn7YhJdLxVdCeZpj8lGlZwGfV8Ixg7s/lJFjJt3MPLXW', '시스템 관리자', 'individual', 'super_admin', 'active', NOW());

-- 기본 시스템 설정
INSERT INTO system_settings (setting_key, setting_value, setting_type, category, description) VALUES
('site_name', 'K-AIBA 한국AI비즈협회', 'string', 'general', '사이트명'),
('site_description', 'AI 기반 비즈니스 플랫폼', 'string', 'general', '사이트 설명'),
('admin_email', 'admin@kaibiz.kiam.kr', 'string', 'general', '관리자 이메일'),
('maintenance_mode', 'false', 'boolean', 'system', '점검 모드'),
('ai_enabled', 'true', 'boolean', 'ai', 'AI 기능 활성화');

-- =====================================================
-- 완료!
-- =====================================================
