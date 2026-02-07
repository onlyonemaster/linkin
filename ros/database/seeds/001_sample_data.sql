-- ROS Sample Data Seed
-- Version: 1.0.0
-- Date: 2026-02-07
-- Description: Insert sample test data for development

USE rosdb;

-- ============================================
-- 1. 테스트 사용자 생성
-- ============================================
-- 비밀번호: "password123" (bcrypt hashed)
INSERT INTO users (email, password_hash, name, phone, timezone, language, settings) VALUES
('test@ros.kiam.kr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 
 '테스트 사용자', '010-1234-5678', 'Asia/Seoul', 'ko',
 '{"notification_enabled": true, "ai_tone": "formal", "reminder_frequency": "weekly"}'),

('demo@ros.kiam.kr', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
 '데모 사용자', '010-9876-5432', 'Asia/Seoul', 'ko',
 '{"notification_enabled": true, "ai_tone": "friendly", "reminder_frequency": "daily"}');

-- ============================================
-- 2. 샘플 인물 데이터
-- ============================================
INSERT INTO persons (user_id, name, phone, email, company, position, 
                     relationship_stage, importance_level, first_met_date, 
                     first_met_place, tags, notes) VALUES
-- 테스트 사용자의 인물들
(1, '김철수', '010-1111-2222', 'chulsoo@example.com', 'ABC 스타트업', 'CEO',
 'friend', 5, '2025-10-15', '강남 카페', 
 '["CEO", "스타트업", "친구"]', '매우 활발하고 긍정적인 성격. AI에 관심이 많음.'),

(1, '이영희', '010-3333-4444', 'younghee@example.com', 'XYZ 컨설팅', '대표',
 'collaboration', 4, '2025-11-01', '서울 코엑스',
 '["컨설턴트", "비즈니스", "협업파트너"]', '전략 컨설팅 전문가. 매우 프로페셔널함.'),

(1, '박지민', '010-5555-6666', 'jimin@example.com', '테크코리아', 'CTO',
 'acquaintance', 3, '2025-12-10', '판교 테크밸리',
 '["개발자", "CTO", "기술"]', '기술적인 대화를 선호함. 블록체인에 관심 많음.'),

-- 데모 사용자의 인물들
(2, '최민수', '010-7777-8888', 'minsu@example.com', '글로벌 상사', '부장',
 'first_contact', 2, '2026-01-05', '서울역',
 '["무역", "해외영업"]', '최근 만남. 더 알아가는 중.'),

(2, '정수진', '010-9999-0000', 'soojin@example.com', '디자인 스튜디오', '실장',
 'collaboration', 4, '2025-09-20', '홍대 스튜디오',
 '["디자이너", "크리에이티브", "협업"]', 'UI/UX 디자인 전문가. 센스가 뛰어남.');

-- ============================================
-- 3. 샘플 상호작용 데이터
-- ============================================
INSERT INTO interactions (user_id, person_id, type, direction, subject, content,
                          sentiment, interaction_at, ai_summary, keywords) VALUES
-- 김철수와의 상호작용
(1, 1, 'meeting', 'outbound', '프로젝트 협업 논의',
 '새로운 AI 프로젝트 협업 가능성에 대해 논의했습니다. 김철수 대표님이 매우 긍정적으로 검토하고 있으며, 다음 주에 재논의하기로 했습니다.',
 'positive', '2026-01-20 14:30:00',
 'AI 프로젝트 협업 논의, 긍정적 반응, 다음 주 재논의 예정',
 '["AI프로젝트", "협업", "긍정적"]'),

(1, 1, 'message', 'inbound', '안부 인사',
 '오랜만에 연락드립니다. 잘 지내시죠? 저번에 논의했던 프로젝트 건으로 다시 한번 미팅하면 좋겠습니다.',
 'positive', '2026-02-01 10:15:00',
 '안부 인사와 프로젝트 재논의 요청',
 '["안부", "미팅요청", "프로젝트"]'),

-- 이영희와의 상호작용
(1, 2, 'email', 'outbound', '컨설팅 견적 문의',
 '안녕하세요. 저희 회사의 디지털 전환 프로젝트 관련하여 컨설팅 견적을 요청드립니다.',
 'neutral', '2026-01-15 09:00:00',
 '컨설팅 견적 문의 이메일 발송',
 '["컨설팅", "견적문의", "디지털전환"]'),

(1, 2, 'call', 'inbound', '견적 답변',
 '견적 관련하여 상세히 설명해주셨습니다. 매우 합리적인 가격으로 제안해주셨고, 다음 단계로 진행하기로 했습니다.',
 'positive', '2026-01-18 15:30:00',
 '견적 설명 및 긍정적 진행 결정',
 '["견적", "긍정적", "진행"]');

-- ============================================
-- 4. 샘플 AI 메모리
-- ============================================
INSERT INTO ai_memories (user_id, person_id, memory_type, content, confidence_score,
                         source_interaction_ids) VALUES
(1, 1, 'relationship_summary',
 '김철수는 ABC 스타트업의 CEO로, AI 기술에 매우 관심이 많은 인물입니다. 2025년 10월부터 알게 되었으며, 현재까지 2번의 주요 접촉이 있었습니다. 협업에 대해 매우 긍정적이며, 빠른 의사결정을 하는 스타일입니다.',
 0.85, '[1, 2]'),

(1, 2, 'personality_analysis',
 '이영희 대표는 매우 프로페셔널하고 체계적인 접근을 선호하는 인물입니다. 비즈니스 커뮤니케이션에서 명확하고 간결한 표현을 중요시하며, 데이터 기반 의사결정을 합니다.',
 0.78, '[3, 4]');

-- ============================================
-- 5. 샘플 리마인더
-- ============================================
INSERT INTO reminders (user_id, person_id, reminder_type, frequency, title, description,
                       next_reminder_at, is_active) VALUES
(1, 1, 'one_time', NULL, '김철수 대표 프로젝트 재논의',
 '지난 미팅에서 논의했던 AI 프로젝트 협업 건에 대해 다시 논의하기',
 '2026-02-07 14:00:00', TRUE),

(1, 2, 'recurring', 'monthly', '이영희 대표 정기 안부',
 '협업 파트너로서 정기적인 관계 유지를 위한 안부 인사',
 '2026-02-15 10:00:00', TRUE);

-- ============================================
-- 6. 관계 네트워크 (김철수와 이영희가 서로 아는 사이)
-- ============================================
INSERT INTO relationships (user_id, person_a_id, person_b_id, relationship_type, 
                           description, strength) VALUES
(1, 1, 2, 'business_partner', '김철수 대표가 이영희 대표를 소개해줌', 4);

-- Seed complete
SELECT 'ROS Sample Data Seed Completed' AS status;
SELECT '✅ Users inserted' AS step, COUNT(*) as count FROM users;
SELECT '✅ Persons inserted' AS step, COUNT(*) as count FROM persons;
SELECT '✅ Interactions inserted' AS step, COUNT(*) as count FROM interactions;
SELECT '✅ AI Memories inserted' AS step, COUNT(*) as count FROM ai_memories;
SELECT '✅ Reminders inserted' AS step, COUNT(*) as count FROM reminders;
SELECT '✅ Relationships inserted' AS step, COUNT(*) as count FROM relationships;
