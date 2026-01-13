# 사용자 회원가입 및 프로필 기능 구현

## 📋 개요

일반 사용자를 위한 회원가입 페이지(`/auth/register`)와 프로필 관리 페이지(`/user/profile`)를 구현했습니다.

## 🔧 구현 내용

### 1. 회원가입 페이지 (`/auth/register`)

#### 기능
- ✅ 이메일/비밀번호 기반 회원가입
- ✅ 이름, 전화번호 입력
- ✅ 비밀번호 확인 검증
- ✅ 이용약관 및 개인정보 처리방침 동의
- ✅ 마케팅 정보 수신 동의 (선택)

#### 유효성 검사
```typescript
// 필수 항목 확인
- 이메일 (필수)
- 이름 (필수)
- 비밀번호 (필수, 8자 이상)
- 비밀번호 확인 (필수, 일치 확인)
- 이용약관 동의 (필수)
- 개인정보 처리방침 동의 (필수)

// 선택 항목
- 전화번호
- 마케팅 정보 수신 동의
```

#### UI/UX
- 깔끔한 폼 디자인
- 실시간 유효성 검사
- 명확한 에러 메시지
- 약관 링크 제공
- 로그인 페이지로 이동 링크

### 2. 회원가입 API (`/api/auth/register`)

#### 엔드포인트
```
POST /api/auth/register
Content-Type: application/json

Request Body:
{
  "email": "user@example.com",
  "password": "password123",
  "name": "홍길동",
  "phone": "010-1234-5678",  // 선택
  "agreeMarketing": false     // 선택
}

Response (성공):
{
  "success": true,
  "user": {
    "id": 123,
    "email": "user@example.com",
    "name": "홍길동"
  }
}

Response (실패):
{
  "error": "이미 등록된 이메일입니다."
}
```

#### 처리 과정
1. 입력 데이터 유효성 검사
2. 이메일 중복 확인
3. 비밀번호 해시화 (bcrypt)
4. 사용자 생성
5. 일반 사용자 역할 부여 (role: 'user')
6. 응답 반환

#### 보안
- 비밀번호 bcrypt 해시화 (salt rounds: 10)
- SQL Injection 방지 (Prepared Statements)
- 민감정보 제외한 응답

### 3. 프로필 관리 페이지 (`/user/profile`)

#### 기능
- ✅ 프로필 정보 보기
- ✅ 프로필 정보 수정 (이름, 전화번호)
- ✅ 비밀번호 변경
- ✅ 회원 탈퇴

#### 프로필 정보 섹션
```typescript
// 표시 정보
- 이메일 (수정 불가)
- 이름 (수정 가능)
- 전화번호 (수정 가능)
- 가입일 (자동)
```

#### 비밀번호 변경
```typescript
// 필수 항목
- 현재 비밀번호
- 새 비밀번호 (8자 이상)
- 새 비밀번호 확인

// 유효성 검사
- 현재 비밀번호 확인
- 새 비밀번호 일치 확인
- 비밀번호 강도 확인
```

#### 회원 탈퇴
- 확인 대화상자
- 안전한 계정 삭제 프로세스
- 자동 로그아웃 및 리디렉션

### 4. 프로필 API (`/api/user/profile`)

#### 엔드포인트

**프로필 조회**
```
GET /api/user/profile
Authorization: Bearer {token}

Response:
{
  "success": true,
  "user": {
    "id": 123,
    "email": "user@example.com",
    "name": "홍길동",
    "phone": "010-1234-5678",
    "created_at": "2024-01-01T00:00:00Z"
  }
}
```

**프로필 수정**
```
PUT /api/user/profile
Authorization: Bearer {token}
Content-Type: application/json

Request Body:
{
  "name": "홍길동",
  "phone": "010-1234-5678"
}

Response:
{
  "success": true,
  "message": "프로필이 업데이트되었습니다."
}
```

### 5. 비밀번호 변경 API (`/api/user/change-password`)

#### 엔드포인트
```
POST /api/user/change-password
Authorization: Bearer {token}
Content-Type: application/json

Request Body:
{
  "currentPassword": "oldpassword",
  "newPassword": "newpassword123"
}

Response (성공):
{
  "success": true,
  "message": "비밀번호가 변경되었습니다."
}

Response (실패):
{
  "error": "현재 비밀번호가 일치하지 않습니다."
}
```

## 📁 파일 구조

```
app/
├── (routes)/                    # 메인 사이트 라우트 그룹
│   ├── layout.tsx              # (routes) 레이아웃 (Header/Footer 포함)
│   ├── auth/
│   │   ├── layout.tsx          # 인증 페이지 레이아웃
│   │   ├── login/
│   │   │   └── page.tsx        # 로그인 페이지
│   │   └── register/
│   │       └── page.tsx        # 회원가입 페이지 ✨ NEW
│   └── user/
│       ├── layout.tsx          # 사용자 페이지 레이아웃
│       └── profile/
│           └── page.tsx        # 프로필 페이지 ✨ NEW
├── api/
│   ├── auth/
│   │   ├── login/
│   │   │   └── route.ts        # 로그인 API
│   │   └── register/
│   │       └── route.ts        # 회원가입 API ✨ NEW
│   └── user/
│       ├── profile/
│       │   └── route.ts        # 프로필 조회/수정 API ✨ NEW
│       └── change-password/
│           └── route.ts        # 비밀번호 변경 API ✨ NEW
└── admin/
    ├── layout.tsx              # 관리자 레이아웃 (fixed z-50)
    └── ...
```

## 🎨 디자인 시스템

### 회원가입 페이지
- 그라데이션 배경 (blue-50 → white → purple-50)
- 카드형 폼 디자인
- 반응형 레이아웃
- 명확한 필수/선택 표시
- 약관 링크 제공

### 프로필 페이지
- 탭 기반 UI (프로필 정보 / 비밀번호 변경 / 회원 탈퇴)
- 섹션별 카드 레이아웃
- 읽기 전용 필드 (이메일)
- 수정 가능 필드 (이름, 전화번호)
- 안전한 비밀번호 변경 프로세스
- 위험 작업 확인 (회원 탈퇴)

## 🔒 보안 고려사항

### 1. 비밀번호 보안
- bcrypt 해시화 (salt rounds: 10)
- 최소 8자 이상 요구
- 평문 저장 금지

### 2. 인증
- JWT 토큰 기반 인증
- HttpOnly 쿠키 사용
- 7일 만료 기간

### 3. 입력 검증
- 클라이언트 측 유효성 검사
- 서버 측 추가 검증
- SQL Injection 방지

### 4. 개인정보 보호
- 민감정보 로그 제외
- HTTPS 사용 권장
- 약관 동의 필수

## 📊 데이터베이스 스키마

### users 테이블
```sql
CREATE TABLE users (
  id INT PRIMARY KEY AUTO_INCREMENT,
  email VARCHAR(255) UNIQUE NOT NULL,
  password VARCHAR(255) NOT NULL,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  is_active BOOLEAN DEFAULT TRUE,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

### user_roles 테이블
```sql
CREATE TABLE user_roles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  user_id INT NOT NULL,
  role_id INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (role_id) REFERENCES roles(id),
  UNIQUE KEY (user_id, role_id)
);
```

### roles 테이블
```sql
CREATE TABLE roles (
  id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(50) UNIQUE NOT NULL,
  display_name VARCHAR(100),
  description TEXT
);

-- 기본 역할
INSERT INTO roles (name, display_name) VALUES
('super_admin', '최고 관리자'),
('admin', '관리자'),
('user', '일반 사용자');
```

## 🧪 테스트 시나리오

### 회원가입 테스트
1. **성공 케이스**
   - 모든 필수 항목 입력
   - 이용약관 동의
   - 새로운 이메일 사용
   - ✅ 예상 결과: 가입 성공, 로그인 페이지로 이동

2. **실패 케이스**
   - 필수 항목 누락 → "필수 항목을 모두 입력해주세요"
   - 비밀번호 불일치 → "비밀번호가 일치하지 않습니다"
   - 짧은 비밀번호 → "비밀번호는 8자 이상이어야 합니다"
   - 약관 미동의 → "필수 약관에 동의해주세요"
   - 이메일 중복 → "이미 등록된 이메일입니다"

### 프로필 관리 테스트
1. **프로필 조회**
   - 로그인 후 /user/profile 접속
   - ✅ 예상 결과: 사용자 정보 표시

2. **프로필 수정**
   - 이름 변경
   - 전화번호 변경
   - ✅ 예상 결과: "프로필이 업데이트되었습니다"

3. **비밀번호 변경**
   - 현재 비밀번호 입력
   - 새 비밀번호 입력 및 확인
   - ✅ 예상 결과: "비밀번호가 변경되었습니다"

4. **회원 탈퇴**
   - 탈퇴 버튼 클릭
   - 확인 대화상자 확인
   - ✅ 예상 결과: 계정 삭제, 로그아웃, 메인 페이지 이동

## 🌐 URL 구조

### 일반 사용자
- 회원가입: `https://krcc.kiam.kr/auth/register`
- 로그인: `https://krcc.kiam.kr/auth/login`
- 프로필: `https://krcc.kiam.kr/user/profile`

### 관리자
- 회원가입: `https://krcc.kiam.kr/admin/auth/register`
- 로그인: `https://krcc.kiam.kr/admin/auth/login`
- 대시보드: `https://krcc.kiam.kr/admin`
- 프로필: `https://krcc.kiam.kr/admin/profile`
- 설정: `https://krcc.kiam.kr/admin/settings`

## 🔄 사용자 플로우

### 신규 사용자 가입
```
1. 메인 페이지 접속
   ↓
2. 우측 상단 "로그인" 클릭
   ↓
3. "회원가입" 링크 클릭
   ↓
4. 회원가입 폼 작성
   ↓
5. "회원가입" 버튼 클릭
   ↓
6. 가입 완료 알림
   ↓
7. 로그인 페이지로 이동
   ↓
8. 로그인
```

### 프로필 관리
```
1. 로그인 상태에서 메인 페이지
   ↓
2. 우측 상단 사용자명 클릭
   ↓
3. "마이페이지" 클릭
   ↓
4. 프로필 페이지 (/user/profile)
   ↓
5. 탭 선택:
   - 프로필 정보: 이름, 전화번호 수정
   - 비밀번호 변경: 비밀번호 변경
   - 회원 탈퇴: 계정 삭제
```

## 🐛 문제 해결

### 404 오류 해결
**이전 문제:**
- `/auth/register` → 404
- `/user/profile` → 404 (마이페이지 클릭 시)

**해결 방법:**
1. `(routes)` 라우트 그룹 생성
2. 회원가입 페이지 구현
3. 프로필 페이지 구현
4. HeaderClient에서 역할별 경로 분기:
   - 관리자 → `/admin/profile`
   - 일반 사용자 → `/user/profile`

### 관리자 페이지 헤더 중복 해결
**문제:**
- `/admin` 페이지에 메인 헤더와 관리자 헤더가 모두 표시됨

**해결 방법:**
```tsx
// app/admin/layout.tsx
<div className="fixed inset-0 z-50 flex min-h-screen bg-gray-50">
  {/* fixed와 z-50으로 메인 헤더를 완전히 덮음 */}
  <AdminSidebar />
  <div className="flex-1 flex flex-col">
    <AdminHeader />
    <main className="flex-1 p-6">{children}</main>
  </div>
</div>
```

## ✅ 완료 체크리스트

- [x] 회원가입 페이지 구현
- [x] 회원가입 API 구현
- [x] 프로필 페이지 구현
- [x] 프로필 조회/수정 API 구현
- [x] 비밀번호 변경 API 구현
- [x] 회원 탈퇴 기능 구현
- [x] 유효성 검사 구현
- [x] 에러 처리 구현
- [x] 보안 구현 (bcrypt, JWT)
- [x] 반응형 디자인
- [x] 404 오류 해결
- [x] 관리자 페이지 헤더 중복 해결
- [x] 빌드 및 배포
- [x] 커밋 완료

## 📈 다음 단계

### 1. 이메일 인증
- 회원가입 시 이메일 인증 추가
- 인증 코드 발송 및 확인

### 2. 비밀번호 찾기
- 이메일로 비밀번호 재설정 링크 발송
- 안전한 비밀번호 재설정 프로세스

### 3. 소셜 로그인
- 구글 로그인
- 카카오 로그인
- 네이버 로그인

### 4. 2단계 인증 (2FA)
- OTP 기반 2단계 인증
- SMS 인증

### 5. 프로필 확장
- 프로필 사진 업로드
- 추가 정보 입력 (생년월일, 주소 등)
- 관심사 설정

### 6. 활동 로그
- 로그인 기록
- 활동 내역
- 보안 설정

## 🎉 결론

이제 일반 사용자를 위한 완전한 회원가입 및 프로필 관리 시스템이 구축되었습니다!

### 주요 기능
✅ 회원가입 (이메일/비밀번호)
✅ 프로필 관리 (정보 수정)
✅ 비밀번호 변경
✅ 회원 탈퇴
✅ 보안 (bcrypt, JWT)
✅ 반응형 디자인
✅ 404 오류 해결

### 테스트 방법
1. https://krcc.kiam.kr/auth/register 접속
2. 회원가입 진행
3. 로그인 후 우측 상단 사용자명 클릭
4. "마이페이지" 클릭하여 프로필 관리

**모든 404 오류가 해결되었습니다!** 🚀
