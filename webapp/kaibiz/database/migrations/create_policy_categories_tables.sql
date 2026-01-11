-- 정책 분야 마스터 테이블
CREATE TABLE IF NOT EXISTS policy_categories (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL UNIQUE COMMENT '분야명',
    description TEXT COMMENT '분야 설명',
    icon VARCHAR(50) DEFAULT NULL COMMENT '아이콘 클래스',
    color VARCHAR(20) DEFAULT NULL COMMENT '대표 색상',
    sort_order INT DEFAULT 0 COMMENT '정렬 순서',
    is_active TINYINT(1) DEFAULT 1 COMMENT '활성화 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_sort_order (sort_order),
    INDEX idx_is_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='정책 분야 마스터 테이블';

-- 정책-분야 매핑 테이블 (다중 분야 지원)
CREATE TABLE IF NOT EXISTS policy_category_mappings (
    id INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    policy_id INT UNSIGNED NOT NULL COMMENT '정책 ID',
    category_id INT UNSIGNED NOT NULL COMMENT '분야 ID',
    confidence DECIMAL(3,2) DEFAULT NULL COMMENT 'AI 분류 신뢰도 (0.00-1.00)',
    is_primary TINYINT(1) DEFAULT 0 COMMENT '주요 분야 여부',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (policy_id) REFERENCES policy_raw_data(id) ON DELETE CASCADE,
    FOREIGN KEY (category_id) REFERENCES policy_categories(id) ON DELETE CASCADE,
    UNIQUE KEY unique_mapping (policy_id, category_id),
    INDEX idx_policy_id (policy_id),
    INDEX idx_category_id (category_id),
    INDEX idx_is_primary (is_primary)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='정책-분야 매핑 테이블';

-- 기본 분야 데이터 삽입
INSERT INTO policy_categories (name, description, icon, color, sort_order) VALUES
('창업지원', '창업, 스타트업, 신규사업 지원', 'bi-rocket-takeoff', '#FF6B6B', 1),
('자금지원', '융자, 대출, 투자, 보조금 지원', 'bi-cash-stack', '#4ECDC4', 2),
('R&D/기술개발', '연구개발, 기술혁신 지원', 'bi-lightbulb', '#45B7D1', 3),
('인력양성/교육', '인력개발, 교육훈련 지원', 'bi-person-workspace', '#95E1D3', 4),
('판로지원/마케팅', '판로개척, 마케팅 지원', 'bi-megaphone', '#F38181', 5),
('시설/공간', '사무공간, 인프라 지원', 'bi-building', '#AA96DA', 6),
('컨설팅/멘토링', '경영컨설팅, 멘토링 지원', 'bi-chat-dots', '#FCBAD3', 7),
('세제혜택', '세금감면, 세제지원', 'bi-percent', '#A8D8EA', 8),
('글로벌진출', '수출, 해외진출 지원', 'bi-globe', '#FED766', 9),
('기타', '기타 정책사업', 'bi-three-dots', '#9E9E9E', 99);
