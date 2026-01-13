# 데이터베이스 설계 문서

**프로젝트**: 국민AI역량진흥문화원 웹사이트 '아리'  
**데이터베이스**: kreadingdb  
**DBMS**: MariaDB 10.6.24  
**작성일**: 2025-12-28  
**작성자**: AI 개발 어시스턴트  

---

## 📋 목차

1. [개요](#개요)
2. [데이터베이스 구조](#데이터베이스-구조)
3. [테이블 상세 설계](#테이블-상세-설계)
4. [관계도 (Relationships)](#관계도)
5. [인덱스 전략](#인덱스-전략)
6. [보안 및 권한](#보안-및-권한)
7. [백업 전략](#백업-전략)

---

## 개요

### 데이터베이스 목적
- 국민AI역량진흥문화원 웹사이트의 모든 데이터 관리
- 사용자 인증 및 권한 관리
- 콘텐츠 관리 시스템 (CMS) 기능
- 알림 및 미리보기 시스템

### 주요 기능
1. **사용자 관리**: 회원 가입, 로그인, 권한 관리
2. **콘텐츠 관리**: 페이지, 게시글, 배너 관리
3. **메뉴 관리**: 계층형 메뉴 구조
4. **미리보기**: 임시 미리보기 URL 생성 및 관리
5. **알림**: 실시간 알림 및 이메일 알림
6. **감사 로그**: 모든 중요 작업 추적

---

## 데이터베이스 구조

### 전체 테이블 목록 (12개)

| 번호 | 테이블명 | 설명 | 주요 기능 |
|------|----------|------|-----------|
| 1 | **users** | 사용자 | 회원 정보 관리 |
| 2 | **roles** | 역할 | 역할 정의 (관리자, 에디터 등) |
| 3 | **user_roles** | 사용자-역할 | 사용자 역할 매핑 |
| 4 | **pages** | 페이지 | 웹사이트 페이지 관리 |
| 5 | **menus** | 메뉴 | 계층형 메뉴 구조 |
| 6 | **banners** | 배너 | 배너 이미지 관리 |
| 7 | **preview_tokens** | 미리보기 토큰 | 임시 미리보기 URL |
| 8 | **preview_access_logs** | 미리보기 로그 | 미리보기 접근 기록 |
| 9 | **notifications** | 알림 | 사용자 알림 |
| 10 | **notification_preferences** | 알림 설정 | 사용자별 알림 설정 |
| 11 | **audit_logs** | 감사 로그 | 시스템 작업 추적 |
| 12 | **trash** | 휴지통 | 삭제된 항목 임시 보관 |

---

## 테이블 상세 설계

### 1. users (사용자)

**목적**: 시스템 사용자 정보 관리

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 사용자 ID (PK) |
| email | varchar(255) | NO | - | 이메일 (유니크) |
| password | varchar(255) | NO | - | 암호화된 비밀번호 |
| name | varchar(100) | NO | - | 사용자 이름 |
| phone | varchar(20) | YES | NULL | 전화번호 |
| is_active | tinyint(1) | YES | 1 | 활성 상태 |
| last_login_at | timestamp | YES | NULL | 마지막 로그인 시간 |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 생성 시간 |
| updated_at | timestamp | NO | CURRENT_TIMESTAMP | 수정 시간 |

**인덱스**:
- PRIMARY KEY: `id`
- UNIQUE KEY: `email`
- INDEX: `is_active`

**관계**:
- `user_roles.user_id` → `users.id`
- `pages.created_by` → `users.id`
- `notifications.user_id` → `users.id`

---

### 2. roles (역할)

**목적**: 사용자 역할 정의

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 역할 ID (PK) |
| name | varchar(50) | NO | - | 역할 이름 (admin, editor, viewer) |
| display_name | varchar(100) | NO | - | 표시 이름 |
| description | text | YES | NULL | 역할 설명 |
| permissions | JSON | YES | NULL | 권한 목록 |
| is_active | tinyint(1) | YES | 1 | 활성 상태 |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 생성 시간 |
| updated_at | timestamp | NO | CURRENT_TIMESTAMP | 수정 시간 |

**기본 역할**:
- **super_admin**: 최고 관리자 (모든 권한)
- **admin**: 관리자 (콘텐츠 관리)
- **editor**: 에디터 (콘텐츠 작성/수정)
- **reviewer**: 검토자 (콘텐츠 검토)
- **viewer**: 조회자 (읽기 전용)

---

### 3. user_roles (사용자-역할 매핑)

**목적**: 사용자와 역할의 다대다 관계

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | ID (PK) |
| user_id | bigint(20) unsigned | NO | - | 사용자 ID (FK) |
| role_id | bigint(20) unsigned | NO | - | 역할 ID (FK) |
| granted_by | bigint(20) unsigned | YES | NULL | 부여한 사용자 ID |
| granted_at | timestamp | NO | CURRENT_TIMESTAMP | 부여 시간 |

**인덱스**:
- PRIMARY KEY: `id`
- UNIQUE KEY: `(user_id, role_id)`
- INDEX: `user_id`, `role_id`

---

### 4. pages (페이지)

**목적**: 웹사이트 페이지 콘텐츠 관리

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 페이지 ID (PK) |
| title | varchar(255) | NO | - | 페이지 제목 |
| slug | varchar(255) | NO | - | URL 슬러그 (유니크) |
| content | longtext | YES | NULL | 페이지 본문 (HTML) |
| meta_title | varchar(255) | YES | NULL | SEO 메타 제목 |
| meta_description | text | YES | NULL | SEO 메타 설명 |
| meta_keywords | varchar(500) | YES | NULL | SEO 키워드 |
| status | enum | YES | 'draft' | 상태 (draft, review, published) |
| is_published | tinyint(1) | YES | 0 | 발행 여부 |
| published_at | timestamp | YES | NULL | 발행 시간 |
| created_by | bigint(20) unsigned | NO | - | 작성자 ID (FK) |
| updated_by | bigint(20) unsigned | YES | NULL | 수정자 ID (FK) |
| reviewed_by | bigint(20) unsigned | YES | NULL | 검토자 ID (FK) |
| reviewed_at | timestamp | YES | NULL | 검토 시간 |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 생성 시간 |
| updated_at | timestamp | NO | CURRENT_TIMESTAMP | 수정 시간 |

**워크플로우**:
1. **draft** (초안): 작성 중
2. **review** (검토): 검토 대기
3. **published** (발행): 공개됨

---

### 5. menus (메뉴)

**목적**: 계층형 메뉴 구조 관리

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 메뉴 ID (PK) |
| parent_id | bigint(20) unsigned | YES | NULL | 부모 메뉴 ID (FK, 자기참조) |
| location | enum | NO | - | 위치 (header, footer) |
| label | varchar(100) | NO | - | 메뉴 라벨 |
| url | varchar(500) | NO | - | 메뉴 URL |
| target | varchar(20) | YES | '_self' | 링크 타겟 |
| display_order | int(11) | YES | 0 | 표시 순서 |
| is_active | tinyint(1) | YES | 1 | 활성 상태 |
| is_protected | tinyint(1) | YES | 0 | 보호 여부 (삭제 불가) |
| protection_reason | varchar(255) | YES | NULL | 보호 사유 |
| protected_by | bigint(20) unsigned | YES | NULL | 보호 설정자 ID |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 생성 시간 |
| updated_at | timestamp | NO | CURRENT_TIMESTAMP | 수정 시간 |

**특징**:
- **계층 구조**: `parent_id`로 무한 계층 지원
- **보호 메뉴**: `is_protected=1`인 메뉴는 삭제 불가

---

### 6. banners (배너)

**목적**: 배너 이미지 관리

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 배너 ID (PK) |
| title | varchar(255) | NO | - | 배너 제목 |
| image_url | varchar(500) | NO | - | 이미지 URL |
| link_url | varchar(500) | YES | NULL | 링크 URL |
| target | varchar(20) | YES | '_self' | 링크 타겟 |
| location | varchar(50) | YES | 'main' | 배너 위치 |
| display_order | int(11) | YES | 0 | 표시 순서 |
| start_date | date | YES | NULL | 시작일 |
| end_date | date | YES | NULL | 종료일 |
| is_active | tinyint(1) | YES | 1 | 활성 상태 |
| view_count | int(11) | YES | 0 | 조회수 |
| click_count | int(11) | YES | 0 | 클릭수 |
| created_by | bigint(20) unsigned | NO | - | 작성자 ID (FK) |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 생성 시간 |
| updated_at | timestamp | NO | CURRENT_TIMESTAMP | 수정 시간 |

---

### 7. preview_tokens (미리보기 토큰)

**목적**: 임시 미리보기 URL 생성 및 관리 (v2.1 신규 기능)

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 토큰 ID (PK) |
| resource_type | enum | NO | - | 리소스 타입 (page, post, banner) |
| resource_id | bigint(20) unsigned | NO | - | 리소스 ID |
| token | varchar(64) | NO | - | 토큰 (해시, 유니크) |
| expires_at | timestamp | NO | - | 만료 시간 (24시간) |
| max_views | int(11) | YES | NULL | 최대 조회수 |
| view_count | int(11) | YES | 0 | 현재 조회수 |
| is_active | tinyint(1) | YES | 1 | 활성 상태 |
| is_revoked | tinyint(1) | YES | 0 | 폐기 여부 |
| created_by | bigint(20) unsigned | NO | - | 생성자 ID (FK) |
| created_for | varchar(255) | YES | NULL | 대상자 (이메일/이름) |
| last_accessed_at | timestamp | YES | NULL | 마지막 접근 시간 |
| last_accessed_ip | varchar(45) | YES | NULL | 마지막 접근 IP |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 생성 시간 |
| updated_at | timestamp | NO | CURRENT_TIMESTAMP | 수정 시간 |

**특징**:
- **자동 만료**: 24시간 후 자동 만료
- **조회수 제한**: `max_views` 설정 가능
- **수동 폐기**: `is_revoked=1`로 즉시 폐기 가능

---

### 8. preview_access_logs (미리보기 접근 로그)

**목적**: 미리보기 URL 접근 기록 추적

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 로그 ID (PK) |
| preview_token_id | bigint(20) unsigned | NO | - | 토큰 ID (FK) |
| accessed_at | timestamp | NO | CURRENT_TIMESTAMP | 접근 시간 |
| ip_address | varchar(45) | YES | NULL | IP 주소 |
| user_agent | varchar(500) | YES | NULL | User Agent |
| access_granted | tinyint(1) | YES | 1 | 접근 허용 여부 |
| deny_reason | varchar(255) | YES | NULL | 거부 사유 |

**용도**:
- 보안 추적
- 접근 통계
- 문제 디버깅

---

### 9. notifications (알림)

**목적**: 사용자 알림 관리 (v2.1 신규 기능)

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 알림 ID (PK) |
| user_id | bigint(20) unsigned | NO | - | 사용자 ID (FK) |
| type | varchar(50) | NO | - | 알림 유형 |
| title | varchar(255) | NO | - | 알림 제목 |
| message | text | NO | - | 알림 메시지 |
| related_type | varchar(100) | YES | NULL | 관련 리소스 타입 |
| related_id | bigint(20) unsigned | YES | NULL | 관련 리소스 ID |
| action_url | varchar(500) | YES | NULL | 액션 URL |
| action_text | varchar(100) | YES | NULL | 액션 버튼 텍스트 |
| priority | enum | YES | 'medium' | 우선순위 (low, medium, high) |
| read_at | timestamp | YES | NULL | 읽은 시간 |
| is_read | tinyint(1) | YES | 0 | 읽음 여부 |
| email_sent | tinyint(1) | YES | 0 | 이메일 발송 여부 |
| email_sent_at | timestamp | YES | NULL | 이메일 발송 시간 |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 생성 시간 |

**알림 유형**:
- `page_created`: 페이지 생성됨
- `page_updated`: 페이지 수정됨
- `page_review_requested`: 검토 요청됨
- `page_reviewed`: 검토 완료됨
- `page_published`: 페이지 발행됨
- `preview_created`: 미리보기 생성됨

---

### 10. notification_preferences (알림 설정)

**목적**: 사용자별 알림 설정

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 설정 ID (PK) |
| user_id | bigint(20) unsigned | NO | - | 사용자 ID (FK) |
| notification_type | varchar(50) | NO | - | 알림 유형 |
| enabled | tinyint(1) | YES | 1 | 알림 활성화 |
| email_enabled | tinyint(1) | YES | 0 | 이메일 알림 활성화 |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 생성 시간 |
| updated_at | timestamp | NO | CURRENT_TIMESTAMP | 수정 시간 |

---

### 11. audit_logs (감사 로그)

**목적**: 시스템 작업 추적 및 보안 감사

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 로그 ID (PK) |
| user_id | bigint(20) unsigned | YES | NULL | 사용자 ID (FK) |
| action | varchar(100) | NO | - | 작업 (create, update, delete 등) |
| resource_type | varchar(100) | NO | - | 리소스 타입 |
| resource_id | bigint(20) unsigned | YES | NULL | 리소스 ID |
| description | text | YES | NULL | 설명 |
| ip_address | varchar(45) | YES | NULL | IP 주소 |
| user_agent | varchar(500) | YES | NULL | User Agent |
| old_data | JSON | YES | NULL | 변경 전 데이터 |
| new_data | JSON | YES | NULL | 변경 후 데이터 |
| created_at | timestamp | NO | CURRENT_TIMESTAMP | 생성 시간 |

**기록 대상**:
- 사용자 로그인/로그아웃
- 페이지/메뉴 생성/수정/삭제
- 권한 변경
- 설정 변경

---

### 12. trash (휴지통)

**목적**: 삭제된 항목 임시 보관 (복구 가능)

| 컬럼명 | 타입 | NULL | 기본값 | 설명 |
|--------|------|------|--------|------|
| id | bigint(20) unsigned | NO | AUTO_INCREMENT | 휴지통 ID (PK) |
| resource_type | varchar(100) | NO | - | 리소스 타입 |
| resource_id | bigint(20) unsigned | NO | - | 리소스 ID |
| resource_data | JSON | NO | - | 원본 데이터 (복구용) |
| deleted_by | bigint(20) unsigned | NO | - | 삭제자 ID (FK) |
| deleted_at | timestamp | NO | CURRENT_TIMESTAMP | 삭제 시간 |
| permanently_delete_at | timestamp | YES | NULL | 영구 삭제 예정일 (30일 후) |

**특징**:
- **복구 가능**: 30일 이내 복구 가능
- **자동 정리**: 30일 후 자동 영구 삭제

---

## 관계도 (Relationships)

### 주요 관계

```
users (1) ←→ (N) user_roles (N) ←→ (1) roles
  ↓
  └─→ pages.created_by
  └─→ pages.updated_by
  └─→ notifications.user_id
  └─→ preview_tokens.created_by

pages (1) ←→ (N) preview_tokens

menus (자기참조)
  parent_id → id (계층 구조)

preview_tokens (1) ←→ (N) preview_access_logs
```

### Foreign Key 제약

1. **user_roles**
   - `user_id` REFERENCES `users(id)` ON DELETE CASCADE
   - `role_id` REFERENCES `roles(id)` ON DELETE CASCADE

2. **pages**
   - `created_by` REFERENCES `users(id)` ON DELETE NO ACTION
   - `updated_by` REFERENCES `users(id)` ON DELETE SET NULL
   - `reviewed_by` REFERENCES `users(id)` ON DELETE SET NULL

3. **menus**
   - `parent_id` REFERENCES `menus(id)` ON DELETE CASCADE
   - `protected_by` REFERENCES `users(id)` ON DELETE SET NULL

4. **preview_tokens**
   - `created_by` REFERENCES `users(id)` ON DELETE NO ACTION

5. **preview_access_logs**
   - `preview_token_id` REFERENCES `preview_tokens(id)` ON DELETE CASCADE

6. **notifications**
   - `user_id` REFERENCES `users(id)` ON DELETE CASCADE

---

## 인덱스 전략

### 성능 최적화 인덱스

1. **users**
   - PRIMARY: `id`
   - UNIQUE: `email`
   - INDEX: `is_active`

2. **pages**
   - PRIMARY: `id`
   - UNIQUE: `slug`
   - INDEX: `status`, `created_by`, `is_published`

3. **menus**
   - PRIMARY: `id`
   - INDEX: `parent_id`, `location`, `is_protected`

4. **preview_tokens**
   - PRIMARY: `id`
   - UNIQUE: `token`
   - INDEX: `resource_type`, `resource_id`, `expires_at`, `created_by`

5. **notifications**
   - PRIMARY: `id`
   - INDEX: `user_id`, `type`, `is_read`

6. **audit_logs**
   - PRIMARY: `id`
   - INDEX: `user_id`, `resource_type`, `created_at`

---

## 보안 및 권한

### 데이터베이스 사용자

1. **app_user** (애플리케이션용)
   - 권한: SELECT, INSERT, UPDATE, DELETE
   - 대상: 모든 테이블

2. **readonly_user** (읽기 전용)
   - 권한: SELECT
   - 용도: 리포트, 분석

3. **backup_user** (백업용)
   - 권한: SELECT, LOCK TABLES
   - 용도: 백업 작업

### 보안 정책

1. **비밀번호**: bcrypt 해싱 (라운드 12)
2. **토큰**: SHA-256 해싱
3. **IP 추적**: 모든 중요 작업
4. **감사 로그**: 90일 보관

---

## 백업 전략

### 백업 계획

1. **전체 백업**: 매일 03:00 AM
2. **증분 백업**: 매 6시간
3. **보관 기간**: 30일

### 백업 명령

```bash
# 전체 백업
mysqldump -u backup_user -p kreadingdb > backup_$(date +%Y%m%d).sql

# 특정 테이블 백업
mysqldump -u backup_user -p kreadingdb users pages > backup_critical_$(date +%Y%m%d).sql

# 압축 백업
mysqldump -u backup_user -p kreadingdb | gzip > backup_$(date +%Y%m%d).sql.gz
```

---

## 추가 필요 테이블 (향후 고려)

### 1. content_blocks (콘텐츠 블록)
- 페이지 내 재사용 가능한 콘텐츠 블록
- 위젯, 섹션 등

### 2. images (이미지 관리)
- 업로드된 이미지 메타데이터
- 파일명, 크기, 타입, alt 텍스트 등

### 3. settings (시스템 설정)
- 사이트 전반 설정
- key-value 저장소

### 4. categories (카테고리)
- 페이지/게시글 분류
- 계층 구조 지원

### 5. tags (태그)
- 페이지/게시글 태깅
- 다대다 관계

---

## 데이터베이스 마이그레이션

### 마이그레이션 순서

1. ✅ 기존 테이블 확인 (12개)
2. ⏳ 추가 테이블 생성 (content_blocks, images, settings 등)
3. ⏳ 초기 데이터 입력 (roles, settings 등)
4. ⏳ 인덱스 최적화
5. ⏳ 외래키 제약 설정

---

## 참고 문서

- **설계서**: `docs/KACAI_홈페이지_설계서_v2.1_CMS제거본.md`
- **요구사항**: `docs/analysis/REQUIREMENTS.md`
- **스키마 SQL**: `database/schema.sql`
- **초기 데이터**: `database/seed_data.sql`

---

**작성일**: 2025-12-28  
**버전**: 1.0  
**상태**: 초안 완성  
**다음 단계**: schema.sql 작성
