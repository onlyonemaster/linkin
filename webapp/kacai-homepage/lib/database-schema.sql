-- 사용자 테이블
CREATE TABLE users (
    id BIGSERIAL PRIMARY KEY,
    email VARCHAR(255) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    last_login_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 역할 테이블
CREATE TABLE roles (
    id BIGSERIAL PRIMARY KEY,
    name VARCHAR(50) UNIQUE NOT NULL,
    display_name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- 사용자-역할 연결 테이블
CREATE TABLE user_roles (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT REFERENCES users(id) ON DELETE CASCADE,
    role_id BIGINT REFERENCES roles(id) ON DELETE CASCADE,
    granted_by BIGINT REFERENCES users(id),
    expires_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    UNIQUE(user_id, role_id)
);

-- 메뉴 테이블
CREATE TABLE menus (
    id BIGSERIAL PRIMARY KEY,
    parent_id BIGINT REFERENCES menus(id) ON DELETE CASCADE,
    location VARCHAR(20) NOT NULL, -- 'header', 'footer'
    label VARCHAR(100) NOT NULL,
    url VARCHAR(500),
    page_id BIGINT, -- pages 테이블 참조 (나중에 추가)
    display_order INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    is_protected BOOLEAN DEFAULT FALSE,
    protection_reason VARCHAR(255),
    protected_by BIGINT REFERENCES users(id),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 페이지 테이블
CREATE TABLE pages (
    id BIGSERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    content TEXT,
    meta_description TEXT,
    meta_keywords TEXT,
    status VARCHAR(20) DEFAULT 'draft', -- 'draft', 'review', 'published'
    is_published BOOLEAN DEFAULT FALSE,
    published_at TIMESTAMPTZ,
    created_by BIGINT REFERENCES users(id),
    updated_by BIGINT REFERENCES users(id),
    reviewed_by BIGINT REFERENCES users(id),
    review_status VARCHAR(20),
    review_comment TEXT,
    reviewed_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 배너 테이블
CREATE TABLE banners (
    id BIGSERIAL PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    image_url VARCHAR(500),
    link_url VARCHAR(500),
    description TEXT,
    display_order INT DEFAULT 0,
    display_start_at TIMESTAMPTZ,
    display_end_at TIMESTAMPTZ,
    is_active BOOLEAN DEFAULT TRUE,
    created_by BIGINT REFERENCES users(id),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 게시글 테이블 (공지사항, 뉴스 등)
CREATE TABLE posts (
    id BIGSERIAL PRIMARY KEY,
    category VARCHAR(50) NOT NULL, -- 'notice', 'news', 'event'
    title VARCHAR(255) NOT NULL,
    content TEXT,
    excerpt TEXT,
    thumbnail_url VARCHAR(500),
    view_count INT DEFAULT 0,
    is_pinned BOOLEAN DEFAULT FALSE,
    is_published BOOLEAN DEFAULT FALSE,
    published_at TIMESTAMPTZ,
    created_by BIGINT REFERENCES users(id),
    updated_by BIGINT REFERENCES users(id),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 미리보기 토큰 테이블
CREATE TABLE preview_tokens (
    id BIGSERIAL PRIMARY KEY,
    resource_type VARCHAR(20) NOT NULL, -- 'page', 'post', 'banner'
    resource_id BIGINT NOT NULL,
    token VARCHAR(64) UNIQUE NOT NULL,
    expires_at TIMESTAMPTZ NOT NULL,
    max_views INT,
    view_count INT DEFAULT 0,
    is_active BOOLEAN DEFAULT TRUE,
    is_revoked BOOLEAN DEFAULT FALSE,
    created_by BIGINT REFERENCES users(id),
    created_for VARCHAR(255),
    last_accessed_at TIMESTAMPTZ,
    last_accessed_ip VARCHAR(45),
    created_at TIMESTAMPTZ DEFAULT NOW(),
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 미리보기 접근 로그 테이블
CREATE TABLE preview_access_logs (
    id BIGSERIAL PRIMARY KEY,
    preview_token_id BIGINT REFERENCES preview_tokens(id) ON DELETE CASCADE,
    accessed_at TIMESTAMPTZ DEFAULT NOW(),
    ip_address VARCHAR(45),
    user_agent TEXT,
    access_granted BOOLEAN DEFAULT TRUE,
    deny_reason VARCHAR(255)
);

-- 알림 테이블
CREATE TABLE notifications (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT REFERENCES users(id) ON DELETE CASCADE,
    type VARCHAR(50) NOT NULL,
    title VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    related_type VARCHAR(100),
    related_id BIGINT,
    action_url VARCHAR(500),
    action_text VARCHAR(100),
    priority VARCHAR(20) DEFAULT 'medium', -- 'low', 'medium', 'high'
    read_at TIMESTAMPTZ,
    is_read BOOLEAN DEFAULT FALSE,
    email_sent BOOLEAN DEFAULT FALSE,
    email_sent_at TIMESTAMPTZ,
    created_at TIMESTAMPTZ DEFAULT NOW()
);

-- 알림 설정 테이블
CREATE TABLE notification_preferences (
    id BIGSERIAL PRIMARY KEY,
    user_id BIGINT REFERENCES users(id) ON DELETE CASCADE UNIQUE,
    notify_review_requested BOOLEAN DEFAULT TRUE,
    notify_expiring_soon BOOLEAN DEFAULT TRUE,
    notify_permission_expiring BOOLEAN DEFAULT TRUE,
    notify_resource_restored BOOLEAN DEFAULT FALSE,
    notify_resource_deleted BOOLEAN DEFAULT TRUE,
    email_review_requested BOOLEAN DEFAULT TRUE,
    email_expiring_soon BOOLEAN DEFAULT TRUE,
    email_permission_expiring BOOLEAN DEFAULT TRUE,
    email_resource_deleted BOOLEAN DEFAULT TRUE,
    enable_daily_digest BOOLEAN DEFAULT FALSE,
    daily_digest_time TIME DEFAULT '09:00:00',
    updated_at TIMESTAMPTZ DEFAULT NOW()
);

-- 휴지통 테이블
CREATE TABLE trash (
    id BIGSERIAL PRIMARY KEY,
    resource_type VARCHAR(50) NOT NULL,
    resource_id BIGINT NOT NULL,
    resource_data JSONB NOT NULL,
    deleted_by BIGINT REFERENCES users(id),
    deleted_reason TEXT,
    deleted_at TIMESTAMPTZ DEFAULT NOW(),
    will_delete_at TIMESTAMPTZ
);

-- 인덱스 생성
CREATE INDEX idx_users_email ON users(email);
CREATE INDEX idx_user_roles_user ON user_roles(user_id);
CREATE INDEX idx_menus_location ON menus(location, display_order);
CREATE INDEX idx_menus_protected ON menus(is_protected, is_active);
CREATE INDEX idx_pages_slug ON pages(slug);
CREATE INDEX idx_pages_status ON pages(status, is_published);
CREATE INDEX idx_posts_category ON posts(category, is_published);
CREATE INDEX idx_preview_tokens_token ON preview_tokens(token, is_active);
CREATE INDEX idx_notifications_user_read ON notifications(user_id, is_read, created_at);
CREATE INDEX idx_trash_type ON trash(resource_type, resource_id);

-- 기본 역할 데이터 삽입
INSERT INTO roles (name, display_name, description) VALUES
('super_admin', '최고관리자', '모든 권한을 가진 최고 관리자'),
('content_manager', '콘텐츠 관리자', '콘텐츠 승인 및 관리 권한'),
('temp_editor', '임시 편집자', '제한된 기간 동안 콘텐츠 편집 권한');

-- 필수 메뉴 데이터 삽입
INSERT INTO menus (location, label, url, is_protected, protection_reason, display_order) VALUES
('header', '법인 소개', '/about', TRUE, '법인 필수 정보 제공', 1),
('header', '공시/투명경영', '/disclosure', TRUE, '공익법인 법적 의무', 2),
('header', '후원하기', '/support', TRUE, '기부금 모집 필수', 3),
('footer', '개인정보처리방침', '/privacy', TRUE, '법적 의무 페이지', 1),
('footer', '이용약관', '/terms', TRUE, '법적 의무 페이지', 2);
