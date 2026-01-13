-- ============================================
-- OnlyCode Database Seeds
-- 초기 데이터 삽입
-- ============================================

USE codedb;

-- 1. 기본 AI 에이전트 등록
INSERT INTO agents (agent_id, name, type, description, capabilities, status, config) VALUES
('agent_orchestrator', 'Orchestrator', 'orchestrator', 'OnlyCode AI CEO - 전체 프로세스 조율', '["task_coordination", "agent_management", "decision_making"]', 'active', '{"protocol": "Protocol 0", "version": "1.0"}'),
('agent_planner', 'Planner', 'planner', '작업 계획 및 분석 담당', '["task_analysis", "planning", "decomposition"]', 'active', '{"model": "deepseek", "temperature": 0.7}'),
('agent_code', 'Code Agent', 'code', 'OpenCode 기반 코드 생성', '["code_generation", "debugging", "refactoring"]', 'active', '{"base": "opencode", "sandbox": "docker"}'),
('agent_verifier', 'Verifier', 'verifier', '코드 검증 및 테스트', '["testing", "validation", "quality_check"]', 'active', '{"test_framework": "phpunit"}'),
('agent_memory', 'Memory', 'memory', '장기 기억 관리', '["storage", "retrieval", "indexing"]', 'active', '{"storage_type": "hybrid", "index": "chromadb"}'),
('agent_generalist', 'Generalist', 'generalist', 'Claude 기반 협업 에이전트', '["problem_solving", "collaboration", "assistance"]', 'active', '{"provider": "claude", "model": "claude-3-sonnet"}');

-- 2. API 엔드포인트 등록
INSERT INTO api_endpoints (endpoint, method, description, rate_limit, is_public) VALUES
('/api/v1/projects', 'POST', '새 프로젝트 생성', 100, 1),
('/api/v1/projects/{id}', 'GET', '프로젝트 조회', 1000, 1),
('/api/v1/projects/{id}/tasks', 'POST', '작업 생성', 200, 0),
('/api/v1/tasks/{id}', 'GET', '작업 상태 조회', 500, 1),
('/api/v1/code/generate', 'POST', '코드 생성 요청', 50, 0),
('/api/v1/memory/search', 'POST', '기억 검색', 300, 0),
('/api/v1/agents/status', 'GET', '에이전트 상태 조회', 100, 1);

-- 3. 샘플 프로젝트 (테스트용)
INSERT INTO projects (project_id, name, description, status, config) VALUES
('proj_sample_001', 'Sample Todo App', '간단한 Todo 애플리케이션 샘플 프로젝트', 'completed', '{"language": "php", "framework": "none", "database": "mysql"}');

-- 4. 샘플 작업
INSERT INTO tasks (task_id, project_id, type, title, description, status, assigned_agent, priority) VALUES
('task_sample_001', 'proj_sample_001', 'code_generation', 'Todo CRUD API 생성', 'Todo 항목의 CRUD API 엔드포인트 구현', 'completed', 'agent_code', 'high');

-- 5. 메모리 인덱스 샘플
INSERT INTO memory_index (project_id, memory_type, key_text, tags, metadata) VALUES
('proj_sample_001', 'pattern', 'REST API CRUD 패턴', '["api", "crud", "rest"]', '{"language": "php", "pattern_type": "api_design"}'),
('proj_sample_001', 'solution', 'MySQL 연결 풀 최적화', '["database", "performance", "mysql"]', '{"impact": "high", "reusability": "high"}');

-- 6. 기본 설정
INSERT INTO system_config (config_key, config_value, description) VALUES
('max_concurrent_tasks', '5', '동시 실행 가능한 최대 작업 수'),
('default_ai_model', 'deepseek', '기본 AI 모델'),
('memory_retention_days', '90', '기억 보존 기간 (일)'),
('max_handoff_attempts', '3', '최대 협업 시도 횟수'),
('sandbox_timeout', '300', '샌드박스 실행 타임아웃 (초)'),
('enable_auto_learning', 'true', '자동 학습 활성화 여부'),
('log_level', 'info', '로그 레벨');

-- 완료 메시지
SELECT '✅ Seeds 데이터 삽입 완료!' as status;
SELECT COUNT(*) as agent_count FROM agents;
SELECT COUNT(*) as endpoint_count FROM api_endpoints;
SELECT COUNT(*) as config_count FROM system_config;
