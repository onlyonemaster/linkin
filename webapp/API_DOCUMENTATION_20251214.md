# 한국AI코딩허브협회 API 문서 📚

**작성일**: 2025-12-14  
**Base URL**: https://open.kiam.kr/api  
**Content-Type**: application/json

---

## 🔐 인증 API (Authentication)

### 1. 회원가입
```http
POST /api/auth/register.php
```

**Request Body:**
```json
{
  "name": "홍길동",
  "email": "hong@example.com",
  "password": "Password123!",
  "member_type": "individual",  // individual, company, education, team
  "phone": "010-1234-5678"      // optional
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Registration successful! Please check your email to verify your account.",
  "data": {
    "user_id": 1,
    "name": "홍길동",
    "email": "hong@example.com",
    "member_type": "individual",
    "verification_required": true,
    "verification_token": "abc123...",
    "verification_url": "https://open.kiam.kr/api/auth/verify-email.php?token=abc123..."
  }
}
```

---

### 2. 로그인
```http
POST /api/auth/login.php
```

**Request Body:**
```json
{
  "email": "hong@example.com",
  "password": "Password123!",
  "remember": true  // optional
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Login successful!",
  "data": {
    "user": {
      "id": 1,
      "name": "홍길동",
      "email": "hong@example.com",
      "member_type": "individual",
      "phone": "010-1234-5678",
      "status": "active",
      "email_verified_at": "2025-12-14 10:00:00",
      "created_at": "2025-12-14 09:00:00",
      "last_login_at": "2025-12-14 10:30:00"
    },
    "session_token": "xyz789...",
    "email_verified": true,
    "remember": true
  }
}
```

---

### 3. 로그아웃
```http
POST /api/auth/logout.php
```

**Response (200):**
```json
{
  "success": true,
  "message": "Logout successful!"
}
```

---

### 4. 이메일 인증
```http
GET /api/auth/verify-email.php?token=abc123...
```

**Response (200):**
```json
{
  "success": true,
  "message": "Email verified successfully! You can now login.",
  "data": {
    "user": {
      "id": 1,
      "name": "홍길동",
      "email": "hong@example.com"
    },
    "redirect_url": "https://open.kiam.kr/?page=login"
  }
}
```

---

## 📝 게시판 API (Boards)

### 1. 게시글 목록 조회
```http
GET /api/boards/index.php?page=1&limit=20&type=notice&search=keyword
```

**Query Parameters:**
- `page` (optional): 페이지 번호 (default: 1)
- `limit` (optional): 페이지당 항목 수 (default: 20, max: 100)
- `type` (optional): 게시판 유형 (notice, news, qna)
- `search` (optional): 검색 키워드
- `status` (optional): 상태 (default: active)

**Response (200):**
```json
{
  "success": true,
  "message": "Boards retrieved successfully",
  "data": {
    "boards": [
      {
        "id": 1,
        "title": "공지사항 제목",
        "content": "내용...",
        "board_type": "notice",
        "views": 123,
        "author_id": 1,
        "author_name": "홍길동",
        "created_at": "2025-12-14 10:00:00",
        "updated_at": "2025-12-14 10:00:00",
        "comment_count": 5
      }
    ],
    "pagination": {
      "current_page": 1,
      "per_page": 20,
      "total": 50,
      "total_pages": 3
    }
  }
}
```

---

### 2. 게시글 작성 (로그인 필요)
```http
POST /api/boards/index.php
```

**Request Body:**
```json
{
  "title": "새 게시글 제목",
  "content": "게시글 내용...",
  "board_type": "notice"  // notice, news, qna
}
```

**Response (201):**
```json
{
  "success": true,
  "message": "Board created successfully!",
  "data": {
    "board": {
      "id": 10,
      "title": "새 게시글 제목",
      "content": "게시글 내용...",
      "board_type": "notice",
      "views": 0,
      "author_id": 1,
      "author_name": "홍길동",
      "created_at": "2025-12-14 11:00:00"
    }
  }
}
```

---

### 3. 게시글 상세 조회
```http
GET /api/boards/detail.php?id=1
```

**Response (200):**
```json
{
  "success": true,
  "message": "Board retrieved successfully",
  "data": {
    "board": {
      "id": 1,
      "title": "게시글 제목",
      "content": "게시글 내용...",
      "board_type": "notice",
      "views": 124,
      "author_id": 1,
      "author_name": "홍길동",
      "author_email": "hong@example.com",
      "status": "active",
      "created_at": "2025-12-14 10:00:00",
      "updated_at": "2025-12-14 10:00:00"
    },
    "comments": [
      {
        "id": 1,
        "content": "댓글 내용",
        "author_id": 2,
        "author_name": "김철수",
        "created_at": "2025-12-14 10:30:00"
      }
    ]
  }
}
```

---

### 4. 게시글 수정 (로그인 필요, 작성자만)
```http
PUT /api/boards/detail.php?id=1
```

**Request Body:**
```json
{
  "title": "수정된 제목",
  "content": "수정된 내용..."
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Board updated successfully!",
  "data": {
    "board": { /* updated board data */ }
  }
}
```

---

### 5. 게시글 삭제 (로그인 필요, 작성자만)
```http
DELETE /api/boards/detail.php?id=1
```

**Response (200):**
```json
{
  "success": true,
  "message": "Board deleted successfully!"
}
```

---

## 👤 프로필 API (Profile)

### 1. 내 프로필 조회 (로그인 필요)
```http
GET /api/profile/index.php
```

**Response (200):**
```json
{
  "success": true,
  "message": "Profile retrieved successfully",
  "data": {
    "user": {
      "id": 1,
      "name": "홍길동",
      "email": "hong@example.com",
      "member_type": "individual",
      "phone": "010-1234-5678",
      "profile_image": "/uploads/avatar.jpg",
      "status": "active",
      "email_verified_at": "2025-12-14 10:00:00",
      "created_at": "2025-12-14 09:00:00",
      "last_login_at": "2025-12-14 10:30:00"
    },
    "profile": {
      "bio": "AI 개발자입니다.",
      "skills": ["Python", "JavaScript", "React"],
      "experience_years": 5,
      "github_url": "https://github.com/hong",
      "portfolio_url": "https://hong.dev",
      "hourly_rate": 50000
    },
    "stats": {
      "projects": {
        "total": 10,
        "completed": 8,
        "in_progress": 2
      },
      "boards": 5
    }
  }
}
```

---

### 2. 프로필 수정 (로그인 필요)
```http
PUT /api/profile/index.php
```

**Request Body:**
```json
{
  "name": "홍길동",
  "phone": "010-1234-5678",
  "profile": {
    "bio": "업데이트된 소개...",
    "skills": ["Python", "JavaScript", "React", "Node.js"],
    "experience_years": 6,
    "github_url": "https://github.com/hong",
    "portfolio_url": "https://hong.dev",
    "hourly_rate": 60000
  }
}
```

**Response (200):**
```json
{
  "success": true,
  "message": "Profile retrieved successfully",
  "data": { /* updated profile */ }
}
```

---

### 3. 프로필 이미지 업로드 (로그인 필요)
```http
POST /api/profile/avatar.php
Content-Type: multipart/form-data
```

**Form Data:**
- `avatar`: Image file (JPEG, PNG, GIF, WEBP, max 5MB)

**Response (200):**
```json
{
  "success": true,
  "message": "Avatar uploaded successfully!",
  "data": {
    "avatar_url": "/uploads/upload_123abc.jpg"
  }
}
```

---

## 🔒 보안 기능

### 1. Rate Limiting
- 회원가입: 5회 / 5분
- 로그인: 10회 / 5분
- 게시글 작성: 10회 / 1시간
- 프로필 수정: 20회 / 1시간
- 이미지 업로드: 10회 / 1시간

### 2. 인증 체크
- 로그인 필요 API는 세션 기반 인증 사용
- 세션 타임아웃: 2시간 (마지막 활동 기준)

### 3. 입력 검증
- 이메일 형식 검증
- 비밀번호 강도 검증 (8자 이상, 대소문자, 숫자 포함)
- SQL 인젝션 방지 (Prepared Statements)
- XSS 방지 (입력 sanitization)

---

## ❌ 에러 응답

### 400 Bad Request
```json
{
  "success": false,
  "message": "Validation failed",
  "errors": {
    "email": "email is required",
    "password": "password is required"
  }
}
```

### 401 Unauthorized
```json
{
  "success": false,
  "message": "Unauthorized. Please login first."
}
```

### 403 Forbidden
```json
{
  "success": false,
  "message": "You are not authorized to perform this action"
}
```

### 404 Not Found
```json
{
  "success": false,
  "message": "Resource not found"
}
```

### 429 Too Many Requests
```json
{
  "success": false,
  "message": "Too many requests. Please try again later."
}
```

### 500 Internal Server Error
```json
{
  "success": false,
  "message": "An error occurred. Please try again later."
}
```

---

## 🧪 테스트 방법

### cURL 예제

**1. 회원가입:**
```bash
curl -X POST https://open.kiam.kr/api/auth/register.php \
  -H "Content-Type: application/json" \
  -d '{
    "name": "홍길동",
    "email": "hong@example.com",
    "password": "Password123!",
    "member_type": "individual",
    "phone": "010-1234-5678"
  }'
```

**2. 로그인:**
```bash
curl -X POST https://open.kiam.kr/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{
    "email": "hong@example.com",
    "password": "Password123!"
  }'
```

**3. 게시글 목록:**
```bash
curl -X GET "https://open.kiam.kr/api/boards/index.php?page=1&limit=10"
```

---

## 📋 체크리스트

### 사용자 테스트
- [ ] 회원가입 테스트
- [ ] 로그인 테스트
- [ ] 게시글 조회 테스트
- [ ] 게시글 작성 테스트 (로그인 후)
- [ ] 프로필 조회 테스트 (로그인 후)

### 개발자 테스트
- [ ] API 엔드포인트 접근성 확인
- [ ] 에러 핸들링 확인
- [ ] Rate limiting 작동 확인
- [ ] 인증/권한 체크 확인

---

**문서 버전**: v1.0  
**마지막 업데이트**: 2025-12-14
