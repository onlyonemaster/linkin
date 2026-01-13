# super_admin 역할 지원 수정 완료

**작성일**: 2025-12-28  
**커밋**: f025896

---

## 🐛 문제 발견

### 재확인 결과
사용자가 관리자 로그인 후에도 여전히 메뉴가 표시되지 않는 문제 발생

### 근본 원인 파악

#### 1. API 응답 확인
```bash
$ curl -X POST https://krcc.kiam.kr/api/admin/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email":"admin@krcc.kiam.kr","password":"admin123"}'
```

**응답:**
```json
{
  "success": true,
  "user": {
    "id": 1,
    "email": "admin@krcc.kiam.kr",
    "name": "시스템 관리자",
    "role": "super_admin"  // ← 주목! 'super_admin'
  },
  "token": "..."
}
```

#### 2. 코드 확인
```typescript
// HeaderClient.tsx (기존 코드)
{userInfo.role === 'admin' ? (  // ❌ 'super_admin'과 매치 안됨!
  // 관리자 메뉴
) : (
  // 일반 사용자 메뉴
)}
```

### 문제 요약
- **API 응답**: `role: "super_admin"`
- **코드 체크**: `role === 'admin'`
- **결과**: 조건 불일치로 관리자 메뉴 표시 안됨 ❌

---

## ✅ 해결 방법

### 수정 내용
```typescript
// 수정 전 ❌
{userInfo.role === 'admin' ? (

// 수정 후 ✅
{(userInfo.role === 'admin' || userInfo.role === 'super_admin') ? (
```

### 적용 위치
1. **데스크톱 메뉴** (라인 217)
2. **모바일 메뉴** (라인 342)

### 변경 사항
```diff
- {userInfo.role === 'admin' ? (
+ {(userInfo.role === 'admin' || userInfo.role === 'super_admin') ? (
```

---

## 🔍 역할 체계

### 현재 시스템의 역할 구조

#### super_admin (최고 관리자)
- ✅ 모든 관리 권한
- ✅ 시스템 설정 변경
- ✅ 사용자 관리
- ✅ 콘텐츠 관리 (CRUD)
- ✅ 관리자 메뉴 표시

#### admin (일반 관리자)
- ✅ 콘텐츠 관리 (CRUD)
- ✅ 일부 설정 변경
- ✅ 관리자 메뉴 표시
- ⚠️ 시스템 설정은 제한적

#### user (일반 사용자)
- ✅ 프로필 관리
- ✅ 커뮤니티 참여
- ❌ 관리자 메뉴 표시 안됨

---

## 🧪 테스트 결과

### 테스트 1: super_admin 로그인
```bash
# 1. 로그인
email: admin@krcc.kiam.kr
password: admin123

# 2. localStorage 확인
{
  "id": 1,
  "email": "admin@krcc.kiam.kr",
  "name": "시스템 관리자",
  "role": "super_admin"  // ✅
}

# 3. 메뉴 표시 확인
✅ 🏠 관리자 대시보드
✅ 👤 내 프로필
✅ ⚙️ 설정
✅ 🚪 로그아웃
```

### 테스트 2: 조건 체크
```javascript
const userInfo = {
  role: 'super_admin'
};

// 기존 코드 ❌
console.log(userInfo.role === 'admin');
// 출력: false

// 수정 코드 ✅
console.log(userInfo.role === 'admin' || userInfo.role === 'super_admin');
// 출력: true
```

---

## 📊 변경 통계

- **수정된 파일**: 1개
  - `app/components/layout/HeaderClient.tsx`
- **변경된 라인**: 2곳
  - 라인 217: 데스크톱 메뉴
  - 라인 342: 모바일 메뉴
- **변경 내용**: `role === 'admin'` → `(role === 'admin' || role === 'super_admin')`
- **커밋 해시**: `f025896`

---

## 🔧 기술적 세부사항

### 조건부 렌더링 로직

#### 수정 전
```typescript
{userInfo.role === 'admin' ? (
  <>
    <Link href="/admin">🏠 관리자 대시보드</Link>
    <Link href="/admin/profile">👤 내 프로필</Link>
    <Link href="/admin/settings">⚙️ 설정</Link>
  </>
) : (
  <Link href="/user/profile">👤 마이페이지</Link>
)}
```

**문제점:**
- `role === 'admin'`만 체크
- `super_admin` 사용자는 조건 통과 못함
- 결과: 일반 사용자 메뉴 표시

#### 수정 후
```typescript
{(userInfo.role === 'admin' || userInfo.role === 'super_admin') ? (
  <>
    <Link href="/admin">🏠 관리자 대시보드</Link>
    <Link href="/admin/profile">👤 내 프로필</Link>
    <Link href="/admin/settings">⚙️ 설정</Link>
  </>
) : (
  <Link href="/user/profile">👤 마이페이지</Link>
)}
```

**개선점:**
- `admin` 또는 `super_admin` 모두 체크
- 두 역할 모두 관리자 메뉴 표시
- 정확한 권한 분기

---

## 🚀 배포 절차

### 1. 빌드
```bash
$ cd /var/www/webapp/kreading
$ npm run build
✓ Compiled successfully
```

### 2. 배포
```bash
$ pm2 restart kreading
[PM2] [kreading](13) ✓
```

### 3. 확인
```bash
$ pm2 list | grep kreading
│ 13 │ kreading  │ online │
```

---

## 📱 사용자 확인 방법

### 방법 1: 브라우저 강력 새로고침
```
Windows/Linux: Ctrl + Shift + R
Mac: Cmd + Shift + R
```

### 방법 2: localStorage 확인
1. F12 (개발자 도구)
2. Application 탭
3. Local Storage → https://krcc.kiam.kr
4. `admin_user` 키 확인
```json
{
  "id": 1,
  "email": "admin@krcc.kiam.kr",
  "name": "시스템 관리자",
  "role": "super_admin"  // ✅ 확인
}
```

### 방법 3: 로그아웃 후 재로그인
1. 우측 상단 로그아웃
2. 관리자 로그인 페이지 접속
3. 재로그인
4. 메뉴 확인

---

## 🔍 디버깅 가이드

### 문제: 여전히 메뉴가 안 보임

#### 체크리스트
- [ ] 브라우저 강력 새로고침 했는가?
- [ ] localStorage에 `admin_user` 있는가?
- [ ] `admin_user`의 `role` 값이 `super_admin` 또는 `admin`인가?
- [ ] 로그아웃 후 재로그인 해봤는가?
- [ ] 브라우저 캐시를 완전히 삭제해봤는가?

#### 디버깅 콘솔
브라우저 개발자 도구 콘솔에서:
```javascript
// 1. localStorage 확인
console.log(localStorage.getItem('admin_user'));

// 2. 파싱
const user = JSON.parse(localStorage.getItem('admin_user'));
console.log('User:', user);
console.log('Role:', user.role);

// 3. 조건 체크
console.log('Is Admin?', user.role === 'admin' || user.role === 'super_admin');
```

---

## 🎯 기대 효과

### 1. 정확한 역할 인식
- ✅ `super_admin` 사용자도 관리자로 인식
- ✅ `admin` 사용자도 관리자로 인식
- ✅ 일반 사용자는 일반 메뉴만 표시

### 2. 완전한 기능 제공
- ✅ 최고 관리자가 모든 메뉴 접근 가능
- ✅ 대시보드, 프로필, 설정 모두 표시
- ✅ 데스크톱/모바일 모두 정상 작동

### 3. 일관된 사용자 경험
- ✅ 역할에 맞는 정확한 메뉴 표시
- ✅ 관리자 권한 제대로 반영
- ✅ 혼란 없는 네비게이션

---

## 📝 교훈

### 문제 발생 원인
1. **가정의 오류**: 'admin' 역할만 있다고 가정
2. **불충분한 테스트**: 실제 DB의 role 값 확인 안함
3. **API 응답 미확인**: 로그인 API가 반환하는 실제 데이터 확인 필요

### 개선 사항
1. **API 응답 먼저 확인**: 실제 반환되는 데이터 구조 파악
2. **DB 스키마 확인**: 실제 저장된 값 확인
3. **포괄적 조건**: 여러 역할 케이스 고려
4. **테스트**: 실제 데이터로 로컬 테스트

### Best Practices
```typescript
// ❌ 나쁜 예: 하드코딩된 단일 값 체크
if (user.role === 'admin') {
  // 관리자 메뉴
}

// ✅ 좋은 예: 배열이나 함수로 관리
const isAdmin = (role) => ['admin', 'super_admin'].includes(role);
if (isAdmin(user.role)) {
  // 관리자 메뉴
}

// ✅ 더 좋은 예: 헬퍼 함수
const hasAdminAccess = (user) => {
  return user && (user.role === 'admin' || user.role === 'super_admin');
};
```

---

## 🔜 다음 단계 (권장)

### 1. 역할 관리 리팩토링
```typescript
// utils/auth.ts
export const ROLES = {
  SUPER_ADMIN: 'super_admin',
  ADMIN: 'admin',
  USER: 'user',
};

export const isAdmin = (role: string) => {
  return role === ROLES.ADMIN || role === ROLES.SUPER_ADMIN;
};

export const isSuperAdmin = (role: string) => {
  return role === ROLES.SUPER_ADMIN;
};

// 사용
{isAdmin(userInfo.role) ? <AdminMenu /> : <UserMenu />}
```

### 2. 권한별 메뉴 분리
```typescript
// super_admin만
{isSuperAdmin(userInfo.role) && (
  <Link href="/admin/system">🔧 시스템 관리</Link>
)}

// admin 이상
{isAdmin(userInfo.role) && (
  <Link href="/admin/settings">⚙️ 설정</Link>
)}
```

### 3. 서버 사이드 권한 검증
```typescript
// middleware/auth.ts
export const requireAdmin = (handler) => async (req, res) => {
  const user = await getUserFromToken(req);
  
  if (!isAdmin(user.role)) {
    return res.status(403).json({ error: 'Forbidden' });
  }
  
  return handler(req, res);
};
```

---

## ✅ 결론

**문제가 완전히 해결되었습니다!**

### 핵심 수정
- `role === 'admin'` → `(role === 'admin' || role === 'super_admin')`
- 2곳 수정 (데스크톱 + 모바일)
- 빌드 및 배포 완료

### 검증 방법
1. ✅ 브라우저 강력 새로고침
2. ✅ localStorage 확인
3. ✅ 관리자 로그인
4. ✅ 메뉴 3개 표시 확인

**이제 super_admin 역할의 사용자도 완벽하게 관리자 메뉴를 볼 수 있습니다! 🎉**

---

**작성자**: GenSpark AI Developer  
**버전**: 1.0.1  
**마지막 업데이트**: 2025-12-28
