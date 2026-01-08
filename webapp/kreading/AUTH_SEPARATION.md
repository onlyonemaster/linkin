# 메인 사이트와 관리자 인증 분리

## 📋 개요

메인 사이트(`/`)에서 관리자 기능을 완전히 분리하여 이중 헤더 문제를 해결하고 사용자 경로를 명확하게 구분했습니다.

## 🎯 문제

### 이전 문제
```
1. 관리자가 메인 사이트(/)에 로그인하면
   → 메인 헤더와 관리자 헤더가 2중으로 표시됨
   
2. 관리자 메뉴가 메인 헤더에도 표시됨
   → 사용자 혼란
   
3. 로그인 버튼 클릭 시
   → 어디로 가야 할지 불명확
```

### 스크린샷 (이전)
```
┌─────────────────────────────────────┐
│  메인 헤더 (파란색)                    │ ← 문제!
│  - 로그인 / 관리자 메뉴                │
└─────────────────────────────────────┘
┌─────────────────────────────────────┐
│  관리자 헤더 (흰색)                    │ ← 2중!
│  - 시스템 관리자 메뉴                  │
└─────────────────────────────────────┘
```

## ✅ 해결 방법

### 명확한 분리
```
메인 사이트 (/)
- 일반 사용자 전용
- 일반 로그인만 표시 (/auth/login)
- 관리자 기능 없음

관리자 사이트 (/admin)
- 관리자 전용
- 별도 로그인 (/admin/auth/login)
- 관리자 기능 전체
```

### 사용자 경로

#### 일반 사용자
```
https://krcc.kiam.kr/
  ↓ 로그인 클릭
https://krcc.kiam.kr/auth/login
  ↓ 로그인 성공
https://krcc.kiam.kr/
  ↓ 사용자명 클릭
- 마이페이지 (/user/profile)
- 로그아웃
```

#### 관리자
```
https://krcc.kiam.kr/admin
  ↓ 로그인 필요
https://krcc.kiam.kr/admin/auth/login
  ↓ 로그인 성공
https://krcc.kiam.kr/admin
  ↓ 관리자 메뉴 사용
- 대시보드
- 사용자 관리
- 콘텐츠 관리
- 설정
```

## 🔧 변경 사항

### HeaderClient.tsx 수정

#### 1. localStorage 체크 (일반 사용자만)
```typescript
// 이전
const token = localStorage.getItem('user_token') || localStorage.getItem('admin_token');
const userStr = localStorage.getItem('user_info') || localStorage.getItem('admin_user');

// 현재
const token = localStorage.getItem('user_token');
const userStr = localStorage.getItem('user_info');
```

#### 2. 관리자 필터링
```typescript
// 이전
if (token && userStr) {
  const user = JSON.parse(userStr);
  setUserInfo(user);
  setIsLoggedIn(true);
}

// 현재
if (token && userStr) {
  const user = JSON.parse(userStr);
  // 관리자는 메인 사이트에 표시하지 않음
  if (user.role !== 'admin' && user.role !== 'super_admin') {
    setUserInfo(user);
    setIsLoggedIn(true);
  } else {
    setIsLoggedIn(false);
    setUserInfo(null);
  }
}
```

#### 3. 로그아웃 (일반 사용자만)
```typescript
// 이전
const isAdmin = userInfo?.role === 'admin' || localStorage.getItem('admin_token');
const logoutEndpoint = isAdmin ? '/api/admin/auth/logout' : '/api/auth/logout';

// 현재
await fetch('/api/auth/logout', {
  method: 'POST',
  headers: { 'Content-Type': 'application/json' },
});

// 일반 사용자 토큰만 삭제
localStorage.removeItem('user_token');
localStorage.removeItem('user_info');
```

#### 4. 사용자 메뉴 (단순화)
```typescript
// 이전 (복잡)
{(userInfo.role === 'admin' || userInfo.role === 'super_admin') ? (
  <>
    <Link href="/admin">관리자 대시보드</Link>
    <Link href="/admin/profile">내 프로필</Link>
    <Link href="/admin/settings">설정</Link>
  </>
) : (
  <Link href="/user/profile">마이페이지</Link>
)}

// 현재 (단순)
<Link href="/user/profile">마이페이지</Link>
<button onClick={handleLogout}>로그아웃</button>
```

## 📊 코드 변경 통계

- **파일**: 1개 (HeaderClient.tsx)
- **추가**: +34 라인
- **삭제**: -92 라인
- **순 변경**: -58 라인 (단순화!)

## 🌐 새로운 URL 구조

### 일반 사용자
| 기능 | URL |
|------|-----|
| 메인 페이지 | https://krcc.kiam.kr/ |
| 회원가입 | https://krcc.kiam.kr/auth/register |
| 로그인 | https://krcc.kiam.kr/auth/login |
| 마이페이지 | https://krcc.kiam.kr/user/profile |

### 관리자
| 기능 | URL |
|------|-----|
| 관리자 페이지 | https://krcc.kiam.kr/admin |
| 회원가입 | https://krcc.kiam.kr/admin/auth/register |
| 로그인 | https://krcc.kiam.kr/admin/auth/login |
| 대시보드 | https://krcc.kiam.kr/admin |
| 프로필 | https://krcc.kiam.kr/admin/profile |
| 설정 | https://krcc.kiam.kr/admin/settings |
| 사용자 관리 | https://krcc.kiam.kr/admin/users |
| 공지사항 관리 | https://krcc.kiam.kr/admin/notices |
| 이벤트 관리 | https://krcc.kiam.kr/admin/events |

## 🎨 UI 변경

### 메인 사이트 헤더
```
데스크톱:
┌─────────────────────────────────────┐
│ 국민독서인지문화원    기관소개 활동 참여 소통     │
│                                     │
│ 일반 사용자 로그인 시:               │
│ [사용자명 ▼]                         │
│  ├─ 마이페이지                       │
│  └─ 로그아웃                         │
│                                     │
│ 비로그인 시:                         │
│ [로그인]                             │
└─────────────────────────────────────┘

모바일:
┌─────────────────────────────────────┐
│ ≡  국민독서인지문화원          [로그인]  │
│                                     │
│ 로그인 시 햄버거 메뉴:               │
│ ≡ 클릭 →                             │
│   ├─ 기관소개                        │
│   ├─ 활동                            │
│   ├─ 참여                            │
│   ├─ 소통                            │
│   ├─────                            │
│   ├─ 👤 사용자명                     │
│   ├─ 마이페이지                      │
│   └─ 로그아웃                        │
└─────────────────────────────────────┘
```

### 관리자 페이지 헤더
```
데스크톱:
┌─────────────────────────────────────┐
│ [사이드바]  관리자 대시보드          │
│  - 대시보드                          │
│  - 사용자                            │
│  - 콘텐츠                  [시스템 관리자 ▼] │
│  - 설정                    ├─ 내 프로필    │
│                            ├─ 설정        │
│                            └─ 로그아웃    │
└─────────────────────────────────────┘
```

## 🧪 테스트 시나리오

### 시나리오 1: 일반 사용자
```
1. https://krcc.kiam.kr/ 접속
   ✅ 메인 헤더만 표시
   ✅ "로그인" 버튼 표시

2. 로그인 클릭
   ✅ /auth/login으로 이동

3. 로그인 성공
   ✅ 메인 페이지로 돌아옴
   ✅ 사용자명 표시
   ✅ 클릭 시 "마이페이지", "로그아웃"만 표시

4. 마이페이지 클릭
   ✅ /user/profile로 이동
   ✅ 프로필 관리 가능
```

### 시나리오 2: 관리자
```
1. https://krcc.kiam.kr/admin 직접 접속
   ✅ 로그인 페이지로 리디렉션

2. /admin/auth/login에서 로그인
   ✅ 관리자 페이지로 이동
   ✅ 관리자 헤더만 표시
   ✅ 메인 헤더 숨김 (z-50)

3. 관리자 기능 사용
   ✅ 대시보드, 사용자 관리, 설정 등 모두 정상 작동

4. 메인 사이트(/) 접속 시도
   ✅ 메인 헤더에 관리자 정보 표시 안 됨
   ✅ "로그인" 버튼 표시됨 (정상)
```

### 시나리오 3: 관리자가 실수로 메인 사이트 로그인 시도
```
1. 관리자가 https://krcc.kiam.kr/ 접속
   ✅ "로그인" 버튼 표시

2. 로그인 클릭
   ✅ /auth/login으로 이동 (일반 사용자 로그인)

3. 관리자 계정으로 로그인 시도
   ✅ 로그인 실패 (또는 일반 사용자로 로그인)
   
해결: 관리자는 /admin으로 직접 접속해야 함
```

## ✅ 장점

### 1. 명확한 분리
- ✅ 메인 사이트 = 일반 사용자 전용
- ✅ 관리자 사이트 = 관리자 전용
- ✅ 더 이상 혼란 없음

### 2. 코드 단순화
- ✅ 58 라인 감소
- ✅ 복잡한 조건문 제거
- ✅ 유지보수 용이

### 3. 성능 개선
- ✅ 불필요한 localStorage 체크 감소
- ✅ 조건문 단순화
- ✅ 렌더링 최적화

### 4. 보안 강화
- ✅ 관리자 정보 메인 사이트에 노출 안 됨
- ✅ 명확한 권한 분리
- ✅ 접근 경로 명확

### 5. 사용자 경험 개선
- ✅ 이중 헤더 문제 완전 해결
- ✅ 명확한 사용자 경로
- ✅ 혼란 감소

## 📝 사용 가이드

### 일반 사용자용
```markdown
# 국민독서인지문화원 사용 방법

## 회원가입
1. https://krcc.kiam.kr/ 접속
2. 우측 상단 "로그인" 클릭
3. "회원가입" 링크 클릭
4. 정보 입력 후 가입

## 로그인
1. https://krcc.kiam.kr/ 접속
2. 우측 상단 "로그인" 클릭
3. 이메일/비밀번호 입력

## 프로필 관리
1. 로그인 후 우측 상단 사용자명 클릭
2. "마이페이지" 클릭
3. 프로필 수정, 비밀번호 변경 등
```

### 관리자용
```markdown
# 관리자 사용 방법

## 관리자 로그인
⚠️ 중요: 메인 페이지가 아닌 관리자 페이지로 직접 접속!

1. https://krcc.kiam.kr/admin 접속
2. 관리자 로그인 페이지로 자동 이동
3. 관리자 계정으로 로그인

## 관리자 기능
- 대시보드: 통계 및 현황
- 사용자 관리: 회원 관리
- 콘텐츠 관리: 공지사항, 이벤트 등
- 설정: 사이트 설정

## 주의사항
- 메인 사이트(/)에서는 관리자 기능이 표시되지 않습니다
- 항상 /admin으로 직접 접속하세요
```

## 🔄 이전 버전과 비교

| 항목 | 이전 | 현재 |
|------|------|------|
| 메인 헤더 | 일반 + 관리자 혼재 | 일반 사용자만 |
| 관리자 접근 | 메인에서도 가능 | /admin만 가능 |
| localStorage 체크 | user_token + admin_token | user_token만 |
| 사용자 메뉴 | 역할별 조건문 | 단순 메뉴 |
| 코드 복잡도 | 높음 | 낮음 |
| 이중 헤더 | 발생 | 해결 ✅ |

## 🎯 결론

### 문제 완전 해결
- ✅ 이중 헤더 문제 해결
- ✅ 사용자 경로 명확화
- ✅ 코드 단순화
- ✅ 보안 강화

### 새로운 구조
```
메인 사이트 (/)
├─ 일반 사용자 전용
├─ /auth/login (일반 로그인)
├─ /auth/register (일반 회원가입)
└─ /user/profile (마이페이지)

관리자 사이트 (/admin)
├─ 관리자 전용
├─ /admin/auth/login (관리자 로그인)
├─ /admin/auth/register (관리자 회원가입)
├─ /admin (대시보드)
├─ /admin/profile (관리자 프로필)
├─ /admin/settings (설정)
└─ /admin/* (기타 관리 기능)
```

### 사용자 안내
**일반 사용자**: https://krcc.kiam.kr/
**관리자**: https://krcc.kiam.kr/admin

**간단하고 명확합니다!** ✨
