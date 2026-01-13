-- ============================================================
-- 공지사항 및 행사 초기 데이터
-- ============================================================

USE kreadingdb;

-- 관리자 사용자 ID
SET @admin_id = (SELECT id FROM users WHERE email = 'admin@krcc.kiam.kr' LIMIT 1);

-- ============================================================
-- 공지사항 테이블이 없는 경우 생성
-- ============================================================

CREATE TABLE IF NOT EXISTS `notices` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL COMMENT '제목',
  `content` LONGTEXT NULL COMMENT '내용',
  `author` VARCHAR(100) NULL COMMENT '작성자',
  `is_pinned` TINYINT(1) DEFAULT 0 COMMENT '상단 고정 여부',
  `view_count` INT(11) DEFAULT 0 COMMENT '조회수',
  `status` ENUM('draft', 'published', 'archived') DEFAULT 'published' COMMENT '상태',
  `published_at` TIMESTAMP NULL COMMENT '게시일',
  `created_by` BIGINT(20) UNSIGNED NOT NULL COMMENT '생성자 ID',
  `updated_by` BIGINT(20) UNSIGNED NULL COMMENT '수정자 ID',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  KEY `idx_is_pinned` (`is_pinned`),
  KEY `idx_status` (`status`),
  KEY `idx_published_at` (`published_at`),
  KEY `idx_created_by` (`created_by`),
  CONSTRAINT `fk_notices_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `fk_notices_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='공지사항';

-- ============================================================
-- 행사 테이블이 없는 경우 생성
-- ============================================================

CREATE TABLE IF NOT EXISTS `events` (
  `id` BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(255) NOT NULL COMMENT '행사명',
  `description` TEXT NULL COMMENT '행사 설명',
  `content` LONGTEXT NULL COMMENT '상세 내용',
  `event_type` VARCHAR(50) DEFAULT 'seminar' COMMENT '행사 유형 (seminar, workshop, contest, etc)',
  `location` VARCHAR(255) NULL COMMENT '장소',
  `start_date` DATETIME NULL COMMENT '시작 일시',
  `end_date` DATETIME NULL COMMENT '종료 일시',
  `registration_start` DATETIME NULL COMMENT '신청 시작일',
  `registration_end` DATETIME NULL COMMENT '신청 마감일',
  `max_participants` INT(11) DEFAULT 0 COMMENT '최대 참가자 수',
  `current_participants` INT(11) DEFAULT 0 COMMENT '현재 참가자 수',
  `status` ENUM('upcoming', 'ongoing', 'completed', 'cancelled') DEFAULT 'upcoming' COMMENT '상태',
  `is_featured` TINYINT(1) DEFAULT 0 COMMENT '주요 행사 여부',
  `created_by` BIGINT(20) UNSIGNED NOT NULL COMMENT '생성자 ID',
  `updated_by` BIGINT(20) UNSIGNED NULL COMMENT '수정자 ID',
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP COMMENT '생성 시간',
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP COMMENT '수정 시간',
  PRIMARY KEY (`id`),
  KEY `idx_event_type` (`event_type`),
  KEY `idx_status` (`status`),
  KEY `idx_start_date` (`start_date`),
  KEY `idx_is_featured` (`is_featured`),
  KEY `idx_created_by` (`created_by`),
  CONSTRAINT `fk_events_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE NO ACTION,
  CONSTRAINT `fk_events_updated_by` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='행사 정보';

-- ============================================================
-- 공지사항 데이터
-- ============================================================

INSERT INTO `notices` (`title`, `content`, `author`, `is_pinned`, `status`, `published_at`, `created_by`, `updated_by`)
VALUES
(
    '국민AI역량진흥문화원 웹사이트 오픈 안내',
    '<p>안녕하세요. 국민AI역량진흥문화원입니다.</p>
    <p>우리 문화원의 공식 웹사이트가 새롭게 오픈하였습니다.</p>
    
    <h3>주요 기능</h3>
    <ul>
        <li>프로그램 안내 및 신청</li>
        <li>교육 자료 다운로드</li>
        <li>온라인 학습 지원</li>
        <li>문의 및 상담</li>
    </ul>
    
    <p>많은 관심과 이용 부탁드립니다.</p>
    <p>감사합니다.</p>',
    '관리자',
    1,
    'published',
    NOW(),
    @admin_id,
    @admin_id
),
(
    '2025년 제1기 AI 리터러시 교육 수강생 모집',
    '<p>2025년 제1기 AI 리터러시 교육 과정 수강생을 모집합니다.</p>
    
    <h3>교육 개요</h3>
    <ul>
        <li><strong>교육 기간:</strong> 2025년 1월 15일 ~ 2월 12일 (4주, 총 16시간)</li>
        <li><strong>교육 일정:</strong> 매주 화요일, 목요일 19:00~21:00</li>
        <li><strong>교육 장소:</strong> 국민AI역량진흥문화원 강의실</li>
        <li><strong>모집 인원:</strong> 30명</li>
        <li><strong>수강료:</strong> 무료</li>
    </ul>
    
    <h3>신청 방법</h3>
    <p>홈페이지 문의하기 또는 전화 신청</p>
    <p><strong>신청 기간:</strong> 2024년 12월 28일 ~ 2025년 1월 10일</p>
    
    <h3>문의</h3>
    <p>전화: 02-XXXX-XXXX</p>
    <p>이메일: contact@krcc.kiam.kr</p>',
    '교육팀',
    1,
    'published',
    NOW(),
    @admin_id,
    @admin_id
),
(
    '독서교육 프로그램 안내',
    '<p>독서 능력 향상과 비판적 사고력 개발을 위한 독서교육 프로그램을 운영합니다.</p>
    
    <h3>프로그램 특징</h3>
    <ul>
        <li>수준별 맞춤 교육</li>
        <li>다양한 장르 도서 활용</li>
        <li>토론 및 발표 중심</li>
        <li>독서 습관 형성 지원</li>
    </ul>
    
    <h3>과정 안내</h3>
    <ul>
        <li><strong>입문 과정:</strong> 기초 읽기 능력 향상 (4주)</li>
        <li><strong>중급 과정:</strong> 비판적 읽기와 분석 (6주)</li>
        <li><strong>고급 과정:</strong> 심화 독서와 논술 (8주)</li>
    </ul>
    
    <p>자세한 사항은 프로그램 안내 페이지를 참고하시거나 문의해 주시기 바랍니다.</p>',
    '교육팀',
    0,
    'published',
    DATE_SUB(NOW(), INTERVAL 3 DAY),
    @admin_id,
    @admin_id
),
(
    '설 연휴 휴무 안내',
    '<p>설 명절 연휴 기간 동안 문화원 운영이 다음과 같이 변경됩니다.</p>
    
    <h3>휴무 기간</h3>
    <p>2025년 1월 28일(화) ~ 1월 30일(목)</p>
    
    <h3>정상 운영</h3>
    <p>2025년 1월 31일(금)부터 정상 운영</p>
    
    <p>휴무 기간 중 긴급 문의사항은 이메일로 보내주시기 바랍니다.</p>
    <p>이메일: contact@krcc.kiam.kr</p>
    
    <p>행복한 명절 보내시기 바랍니다.</p>',
    '관리자',
    0,
    'published',
    DATE_SUB(NOW(), INTERVAL 7 DAY),
    @admin_id,
    @admin_id
),
(
    '개인정보처리방침 개정 안내',
    '<p>개인정보 보호를 위한 개인정보처리방침이 다음과 같이 개정되었습니다.</p>
    
    <h3>주요 개정 내용</h3>
    <ul>
        <li>개인정보 수집 항목 명확화</li>
        <li>보유 및 이용 기간 구체화</li>
        <li>개인정보 파기 절차 상세화</li>
    </ul>
    
    <h3>시행일</h3>
    <p>2025년 1월 1일부터 시행</p>
    
    <p>개정된 개인정보처리방침 전문은 하단 링크에서 확인하실 수 있습니다.</p>
    <p><a href="/privacy">개인정보처리방침 보기</a></p>',
    '관리자',
    0,
    'published',
    DATE_SUB(NOW(), INTERVAL 14 DAY),
    @admin_id,
    @admin_id
);

-- ============================================================
-- 행사 데이터
-- ============================================================

INSERT INTO `events` (`title`, `description`, `content`, `event_type`, `location`, `start_date`, `end_date`, `registration_start`, `registration_end`, `max_participants`, `current_participants`, `status`, `is_featured`, `created_by`, `updated_by`)
VALUES
(
    'AI 시대의 교육 혁신 세미나',
    'AI 기술이 교육 현장에 미치는 영향과 미래 교육 방향을 논의하는 세미나',
    '<h2>행사 개요</h2>
    <p>AI 시대의 교육 혁신을 주제로 전문가들과 함께 미래 교육의 방향을 모색하는 세미나입니다.</p>
    
    <h3>프로그램</h3>
    <ul>
        <li><strong>14:00~14:30</strong> 등록 및 개회</li>
        <li><strong>14:30~15:30</strong> 기조 강연: AI와 교육의 미래</li>
        <li><strong>15:30~16:00</strong> 휴식</li>
        <li><strong>16:00~17:00</strong> 패널 토론: AI 시대 교육 현장의 변화</li>
        <li><strong>17:00~17:30</strong> 질의응답 및 폐회</li>
    </ul>
    
    <h3>연사</h3>
    <ul>
        <li>김AI 교수 (서울대학교 AI 연구소)</li>
        <li>이교육 박사 (한국교육개발원)</li>
        <li>박미래 센터장 (미래교육연구센터)</li>
    </ul>
    
    <h3>참가 혜택</h3>
    <ul>
        <li>세미나 자료집 제공</li>
        <li>참가 인증서 발급</li>
        <li>네트워킹 기회</li>
    </ul>',
    'seminar',
    '국민AI역량진흥문화원 대강당',
    DATE_ADD(NOW(), INTERVAL 20 DAY),
    DATE_ADD(NOW(), INTERVAL 20 DAY),
    NOW(),
    DATE_ADD(NOW(), INTERVAL 15 DAY),
    100,
    45,
    'upcoming',
    1,
    @admin_id,
    @admin_id
),
(
    'AI 활용 실습 워크샵',
    '실제 AI 도구를 활용한 실습 중심의 워크샵',
    '<h2>워크샵 개요</h2>
    <p>다양한 AI 도구를 직접 사용해보고 실무에 적용하는 방법을 배우는 실습 중심 워크샵입니다.</p>
    
    <h3>워크샵 내용</h3>
    <ul>
        <li>ChatGPT 활용 실습</li>
        <li>AI 이미지 생성 도구 활용</li>
        <li>AI 기반 데이터 분석</li>
        <li>업무 자동화 실습</li>
    </ul>
    
    <h3>준비물</h3>
    <ul>
        <li>노트북 (필수)</li>
        <li>필기도구</li>
    </ul>
    
    <h3>대상</h3>
    <p>AI 도구 활용에 관심 있는 누구나</p>
    
    <h3>참가비</h3>
    <p>50,000원 (교재비 포함)</p>',
    'workshop',
    '국민AI역량진흥문화원 실습실',
    DATE_ADD(NOW(), INTERVAL 30 DAY),
    DATE_ADD(NOW(), INTERVAL 30 DAY),
    NOW(),
    DATE_ADD(NOW(), INTERVAL 25 DAY),
    30,
    12,
    'upcoming',
    1,
    @admin_id,
    @admin_id
),
(
    '제1회 AI 활용 아이디어 공모전',
    'AI를 활용한 창의적인 아이디어를 발굴하는 공모전',
    '<h2>공모 개요</h2>
    <p>AI 기술을 활용하여 사회 문제를 해결하거나 일상을 개선할 수 있는 창의적인 아이디어를 모집합니다.</p>
    
    <h3>공모 분야</h3>
    <ul>
        <li>교육 분야 AI 활용</li>
        <li>생활 편의 AI 서비스</li>
        <li>사회 문제 해결</li>
        <li>비즈니스 혁신</li>
    </ul>
    
    <h3>참가 자격</h3>
    <p>개인 또는 팀 (팀당 최대 5인)</p>
    
    <h3>시상 내역</h3>
    <ul>
        <li><strong>대상 (1팀):</strong> 상금 300만원 + 상장</li>
        <li><strong>최우수상 (2팀):</strong> 상금 150만원 + 상장</li>
        <li><strong>우수상 (3팀):</strong> 상금 50만원 + 상장</li>
        <li><strong>장려상 (10팀):</strong> 상품권 10만원 + 상장</li>
    </ul>
    
    <h3>일정</h3>
    <ul>
        <li><strong>접수 기간:</strong> 2025년 1월 1일 ~ 2월 28일</li>
        <li><strong>1차 심사:</strong> 2025년 3월 1일 ~ 3월 15일</li>
        <li><strong>2차 발표:</strong> 2025년 3월 25일</li>
        <li><strong>시상식:</strong> 2025년 4월 5일</li>
    </ul>
    
    <h3>제출 방법</h3>
    <p>이메일: contest@krcc.kiam.kr</p>
    <p>제출 서류: 아이디어 기획서 (PDF 형식, 10페이지 이내)</p>',
    'contest',
    '온라인 + 오프라인',
    '2025-04-05 14:00:00',
    '2025-04-05 17:00:00',
    NOW(),
    '2025-02-28 23:59:59',
    0,
    78,
    'upcoming',
    1,
    @admin_id,
    @admin_id
),
(
    '독서 지도사 자격증 과정',
    '전문 독서 지도사 양성을 위한 자격증 과정',
    '<h2>과정 소개</h2>
    <p>체계적인 이론 교육과 실습을 통해 전문 독서 지도사를 양성하는 자격증 과정입니다.</p>
    
    <h3>교육 내용</h3>
    <ul>
        <li>독서 교육의 이해</li>
        <li>발달 단계별 독서 지도</li>
        <li>독서 치료의 이론과 실제</li>
        <li>독서 토론 진행법</li>
        <li>독서 프로그램 기획 및 운영</li>
    </ul>
    
    <h3>교육 기간</h3>
    <p>8주 과정 (매주 토요일 10:00~17:00, 총 48시간)</p>
    
    <h3>자격 요건</h3>
    <ul>
        <li>4년제 대학 졸업 이상 또는 동등 학력</li>
        <li>교육 관련 경력 우대</li>
    </ul>
    
    <h3>수료 요건</h3>
    <ul>
        <li>출석률 80% 이상</li>
        <li>최종 시험 합격 (70점 이상)</li>
        <li>실습 과제 제출</li>
    </ul>
    
    <h3>자격증 발급</h3>
    <p>과정 수료 시 독서 지도사 2급 자격증 발급</p>',
    'certification',
    '국민AI역량진흥문화원',
    DATE_ADD(NOW(), INTERVAL 45 DAY),
    DATE_ADD(NOW(), INTERVAL 101 DAY),
    NOW(),
    DATE_ADD(NOW(), INTERVAL 40 DAY),
    25,
    8,
    'upcoming',
    0,
    @admin_id,
    @admin_id
);

-- ============================================================
-- 완료 메시지
-- ============================================================

SELECT '✅ 공지사항 및 행사 데이터 입력 완료!' AS status;
SELECT 
    (SELECT COUNT(*) FROM notices) AS notices_count,
    (SELECT COUNT(*) FROM events) AS events_count;
