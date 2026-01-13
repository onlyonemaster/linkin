-- AI코딩 매칭세미나 신청자 테이블
-- 데이터베이스: wp_aicodinglanding

CREATE TABLE IF NOT EXISTS `wp_aimatching_applicants` (
  `id` bigint(20) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT '신청자 이름',
  `company` varchar(200) NOT NULL COMMENT '회사명',
  `position` varchar(50) NOT NULL COMMENT '직책',
  `phone` varchar(20) NOT NULL COMMENT '연락처',
  `email` varchar(100) NOT NULL COMMENT '이메일',
  `participation_method` varchar(20) DEFAULT '현장참여' COMMENT '참여방법: 현장참여/화상참여/영상링크받기',
  `interests` text COMMENT '관심 분야 (JSON)',
  `expectations` text COMMENT '기대사항',
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP COMMENT '신청일시',
  `status` varchar(20) DEFAULT 'pending' COMMENT '상태: pending/confirmed/attended/cancelled',
  `ip_address` varchar(45) COMMENT 'IP 주소',
  `user_agent` text COMMENT 'User Agent',
  PRIMARY KEY (`id`),
  KEY `email` (`email`),
  KEY `created_at` (`created_at`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='AI코딩 매칭세미나 신청자';

-- 샘플 데이터 (개발용)
INSERT INTO `wp_aimatching_applicants` 
  (`name`, `company`, `position`, `phone`, `email`, `interests`, `expectations`, `status`) 
VALUES
  ('김대표', '(주)스타트업코리아', '대표이사', '010-1234-5678', 'ceo@startup.kr', 
   '["홈페이지/쇼핑몰", "CRM/관리솔루션"]', 
   'AI코딩으로 자사 관리 시스템을 구축하고 싶습니다.', 
   'confirmed'),
  ('이사장', '테크벤처스', '이사', '010-2345-6789', 'director@techventures.kr',
   '["예약시스템", "업무자동화"]',
   '예약 시스템 개발 외주를 맡길 AI코더를 찾고 있습니다.',
   'pending'),
  ('박팀장', 'IT솔루션즈', '개발팀장', '010-3456-7890', 'manager@itsolutions.kr',
   '["업무자동화", "CRM/관리솔루션"]',
   '내부 업무 자동화 도구 개발에 AI코딩을 활용하고 싶습니다.',
   'pending');
