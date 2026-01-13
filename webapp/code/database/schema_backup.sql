-- OnlyCode 데이터베이스 스키마
-- MariaDB / MySQL
-- Character Set: utf8mb4

-- 데이터베이스 생성 (필요시)
CREATE DATABASE IF NOT EXISTS codedb
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE codedb;

-- =====================================================
-- 1. 프로젝트 테이블
-- =====================================================
CREATE TABLE IF NOT EXISTS projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id VARCHAR(50) UNIQUE NOT NULL COMMENT '프로젝트 고유 ID',
    name VARCHAR(255) NOT NULL COMMENT '프로젝트명',
    description TEXT COMMENT '프로젝트 설명',
    status ENUM('active', 'paused', 'completed', 'archived') DEFAULT 'active' COMMENT '프로젝트 상태',
    settings JSON COMMENT '프로젝트 설정',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_project_id (project_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='프로젝트 정보';

-- =====================================================
-- 2. 작업 테이블
-- =====================================================
CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    task_id VARCHAR(50) UNIQUE NOT NULL COMMENT '작업 고유 ID',
    project_id VARCHAR(50) NOT NULL COMMENT '프로젝트 ID',
    parent_task_id VARCHAR(50) NULL COMMENT '부모 작업 ID',
    type VARCHAR(50) NOT NULL COMMENT '작업 타입 (plan, code, verify, etc.)',
    status ENUM('pending', 'in_progress', 'completed', 'failed', 'cancelled') DEFAULT 'pending' COMMENT '작업 상태',
    priority INT DEFAULT 0 COMMENT '우선순위 (높을수록 우선)',
    
    request TEXT COMMENT '사용자 요청',
    plan JSON COMMENT '실행 계획',
    result LONGTEXT COMMENT '실행 결과',
    error TEXT COMMENT '에러 메시지',
    
    retry_count INT DEFAULT 0 COMMENT '재시도 횟수',
    elapsed_time FLOAT DEFAULT 0 COMMENT '실행 시간 (초)',
    
    started_at TIMESTAMP NULL COMMENT '시작 시간',
    completed_at TIMESTAMP NULL COMMENT '완료 시간',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
    INDEX idx_task_id (task_id),
    INDEX idx_project_id (project_id),
    INDEX idx_parent_task_id (parent_task_id),
    INDEX idx_type (type),
    INDEX idx_status (status),
    INDEX idx_priority (priority)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='작업 정보';

-- =====================================================
-- 3. 기억 테이블 (장기 기억)
-- =====================================================
CREATE TABLE IF NOT EXISTS memories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    memory_id VARCHAR(50) UNIQUE NOT NULL COMMENT '기억 고유 ID',
    project_id VARCHAR(50) NOT NULL COMMENT '프로젝트 ID',
    
    summary TEXT COMMENT '요약 (포스트잇)',
    keywords TEXT COMMENT '키워드 (검색용)',
    content LONGTEXT COMMENT '원문 내용',
    metadata JSON COMMENT '메타데이터',
    
    memory_type ENUM('decision', 'pattern', 'lesson', 'failure', 'success') DEFAULT 'decision' COMMENT '기억 타입',
    importance INT DEFAULT 0 COMMENT '중요도 (0-100)',
    access_count INT DEFAULT 0 COMMENT '접근 횟수',
    last_accessed_at TIMESTAMP NULL COMMENT '마지막 접근 시간',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
    INDEX idx_memory_id (memory_id),
    INDEX idx_project_id (project_id),
    INDEX idx_memory_type (memory_type),
    INDEX idx_importance (importance),
    INDEX idx_access_count (access_count),
    FULLTEXT KEY ft_summary_keywords (summary, keywords)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='장기 기억';

-- =====================================================
-- 4. 에이전트 로그 테이블
-- =====================================================
CREATE TABLE IF NOT EXISTS agent_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    trace_id VARCHAR(50) NOT NULL COMMENT '추적 ID',
    task_id VARCHAR(50) NULL COMMENT '작업 ID',
    agent_type VARCHAR(50) NOT NULL COMMENT '에이전트 타입',
    action VARCHAR(100) NOT NULL COMMENT '수행 액션',
    
    input TEXT COMMENT '입력 데이터',
    output TEXT COMMENT '출력 데이터',
    status VARCHAR(20) COMMENT '상태',
    error TEXT COMMENT '에러',
    
    elapsed_time FLOAT DEFAULT 0 COMMENT '실행 시간 (초)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_trace_id (trace_id),
    INDEX idx_task_id (task_id),
    INDEX idx_agent_type (agent_type),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='에이전트 실행 로그';

-- =====================================================
-- 5. 협업 기록 테이블
-- =====================================================
CREATE TABLE IF NOT EXISTS collaborations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    handoff_id VARCHAR(50) UNIQUE NOT NULL COMMENT '협업 고유 ID',
    project_id VARCHAR(50) NOT NULL COMMENT '프로젝트 ID',
    task_id VARCHAR(50) NULL COMMENT '작업 ID',
    
    situation TEXT COMMENT '현재 상황',
    problem TEXT COMMENT '문제점',
    attempts JSON COMMENT '시도한 방법들',
    solution TEXT COMMENT '해결책',
    
    success BOOLEAN DEFAULT FALSE COMMENT '성공 여부',
    elapsed_time FLOAT DEFAULT 0 COMMENT '소요 시간 (초)',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
    INDEX idx_handoff_id (handoff_id),
    INDEX idx_project_id (project_id),
    INDEX idx_task_id (task_id),
    INDEX idx_success (success)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='AI 협업 기록';

-- =====================================================
-- 6. 패턴 학습 테이블
-- =====================================================
CREATE TABLE IF NOT EXISTS patterns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pattern_id VARCHAR(50) UNIQUE NOT NULL COMMENT '패턴 고유 ID',
    project_id VARCHAR(50) NULL COMMENT '프로젝트 ID (NULL이면 전역)',
    
    pattern_type ENUM('success', 'failure', 'optimization') NOT NULL COMMENT '패턴 타입',
    context JSON COMMENT '컨텍스트',
    approach JSON COMMENT '접근 방법',
    outcome JSON COMMENT '결과',
    
    confidence_score FLOAT DEFAULT 0 COMMENT '신뢰도 (0-1)',
    usage_count INT DEFAULT 0 COMMENT '사용 횟수',
    success_rate FLOAT DEFAULT 0 COMMENT '성공률 (0-1)',
    
    last_used_at TIMESTAMP NULL COMMENT '마지막 사용 시간',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE SET NULL,
    INDEX idx_pattern_id (pattern_id),
    INDEX idx_project_id (project_id),
    INDEX idx_pattern_type (pattern_type),
    INDEX idx_confidence_score (confidence_score)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='학습된 패턴';

-- =====================================================
-- 7. 파일 변경 이력 테이블
-- =====================================================
CREATE TABLE IF NOT EXISTS file_changes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id VARCHAR(50) NOT NULL COMMENT '프로젝트 ID',
    task_id VARCHAR(50) NULL COMMENT '작업 ID',
    
    file_path VARCHAR(500) NOT NULL COMMENT '파일 경로',
    change_type ENUM('create', 'update', 'delete', 'rename') NOT NULL COMMENT '변경 타입',
    
    old_content LONGTEXT COMMENT '이전 내용',
    new_content LONGTEXT COMMENT '새로운 내용',
    diff TEXT COMMENT '변경 차이',
    
    agent_type VARCHAR(50) COMMENT '변경한 에이전트',
    reason TEXT COMMENT '변경 사유',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (project_id) REFERENCES projects(project_id) ON DELETE CASCADE,
    INDEX idx_project_id (project_id),
    INDEX idx_task_id (task_id),
    INDEX idx_file_path (file_path(255)),
    INDEX idx_change_type (change_type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='파일 변경 이력';

-- =====================================================
-- 8. API 사용 로그 테이블
-- =====================================================
CREATE TABLE IF NOT EXISTS api_usage_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    api_name VARCHAR(50) NOT NULL COMMENT 'API 이름 (deepseek, claude, etc.)',
    endpoint VARCHAR(255) COMMENT 'API 엔드포인트',
    
    request_data TEXT COMMENT '요청 데이터',
    response_data TEXT COMMENT '응답 데이터',
    status_code INT COMMENT 'HTTP 상태 코드',
    error TEXT COMMENT '에러',
    
    tokens_used INT DEFAULT 0 COMMENT '사용된 토큰 수',
    cost DECIMAL(10, 6) DEFAULT 0 COMMENT '비용',
    
    elapsed_time FLOAT DEFAULT 0 COMMENT '소요 시간 (초)',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_api_name (api_name),
    INDEX idx_status_code (status_code),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='API 사용 로그';

-- =====================================================
-- 9. 시스템 설정 테이블
-- =====================================================
CREATE TABLE IF NOT EXISTS system_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) UNIQUE NOT NULL COMMENT '설정 키',
    setting_value TEXT COMMENT '설정 값',
    description TEXT COMMENT '설명',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_setting_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='시스템 설정';

-- =====================================================
-- 초기 데이터 삽입
-- =====================================================

-- 시스템 설정 초기값
INSERT INTO system_settings (setting_key, setting_value, description) VALUES
('system.version', '1.0.0', 'OnlyCode 버전'),
('system.initialized', '1', '초기화 완료 여부'),
('ai.max_retry', '3', 'AI 작업 최대 재시도 횟수'),
('ai.timeout', '300', 'AI 작업 타임아웃 (초)'),
('memory.max_access_count', '100', '기억 최대 접근 횟수'),
('collaboration.enabled', '1', 'AI 협업 활성화 여부')
ON DUPLICATE KEY UPDATE updated_at = CURRENT_TIMESTAMP;

-- =====================================================
-- 뷰 (View) 생성
-- =====================================================

-- 프로젝트 통계 뷰
CREATE OR REPLACE VIEW v_project_stats AS
SELECT 
    p.project_id,
    p.name,
    p.status,
    COUNT(DISTINCT t.task_id) AS total_tasks,
    SUM(CASE WHEN t.status = 'completed' THEN 1 ELSE 0 END) AS completed_tasks,
    SUM(CASE WHEN t.status = 'failed' THEN 1 ELSE 0 END) AS failed_tasks,
    COUNT(DISTINCT m.memory_id) AS total_memories,
    COUNT(DISTINCT c.handoff_id) AS total_collaborations,
    p.created_at,
    p.updated_at
FROM projects p
LEFT JOIN tasks t ON p.project_id = t.project_id
LEFT JOIN memories m ON p.project_id = m.project_id
LEFT JOIN collaborations c ON p.project_id = c.project_id
GROUP BY p.project_id, p.name, p.status, p.created_at, p.updated_at;

-- 에이전트 성능 통계 뷰
CREATE OR REPLACE VIEW v_agent_performance AS
SELECT 
    agent_type,
    COUNT(*) AS total_executions,
    SUM(CASE WHEN status = 'success' THEN 1 ELSE 0 END) AS successful_executions,
    AVG(elapsed_time) AS avg_elapsed_time,
    MAX(elapsed_time) AS max_elapsed_time,
    MIN(elapsed_time) AS min_elapsed_time
FROM agent_logs
GROUP BY agent_type;

-- =====================================================
-- 프로시저 (Procedure) 생성
-- =====================================================

-- 프로젝트 정리 프로시저 (오래된 데이터 삭제)
DELIMITER //
CREATE PROCEDURE IF NOT EXISTS sp_cleanup_old_projects(IN days_old INT)
BEGIN
    -- 오래된 프로젝트 archived 상태로 변경
    UPDATE projects 
    SET status = 'archived' 
    WHERE status = 'completed' 
    AND updated_at < DATE_SUB(NOW(), INTERVAL days_old DAY);
    
    -- 오래된 로그 삭제
    DELETE FROM agent_logs 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL days_old DAY);
    
    -- 오래된 API 로그 삭제
    DELETE FROM api_usage_logs 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL days_old DAY);
END //
DELIMITER ;

-- =====================================================
-- 완료
-- =====================================================
-- 스키마 생성 완료
SELECT 'OnlyCode 데이터베이스 스키마 생성 완료!' AS message;
