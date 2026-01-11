# AI Pin & Fit 브라우저 - 사용자 계정 목록

## 🔐 계정 역할 및 권한

AI Pin & Fit 브라우저는 3단계 역할 기반 접근 제어(RBAC) 시스템을 사용합니다:

### 역할 구조
```
👑 슈퍼관리자 (super_admin)
   └── 전체 시스템 관리 권한
   └── 모든 사용자 관리
   └── 시스템 설정 변경
   
🔑 관리자 (admin)
   └── 사용자 관리 (제한적)
   └── 콘텐츠 관리
   └── 통계 조회
   
👤 일반 사용자 (user)
   └── 브라우저 사용
   └── 개인 프로필 관리
   └── AI 채팅 및 매칭 기능
```

---

## 📋 현재 등록된 계정

### 👑 슈퍼관리자 (2명)

#### 1. 메인 슈퍼관리자
- **이메일**: `verified@example.com`
- **비밀번호**: `Test1234!`
- **사용자명**: 업데이트된사용자
- **인증 상태**: ✅ 인증 완료
- **계정 상태**: 활성
- **ID**: 3
- **가입일**: 2026-01-12 00:21:26
- **특징**: 최초 테스트 계정, 모든 기능 테스트 완료

#### 2. 시스템 슈퍼관리자
- **이메일**: `superadmin@aiweb.kiam.kr`
- **비밀번호**: `password123` ✅ **업데이트 완료**
- **사용자명**: Super Admin
- **인증 상태**: ✅ 인증 완료
- **계정 상태**: 활성
- **ID**: 6
- **가입일**: 2026-01-12 02:48:04
- **특징**: 공식 슈퍼관리자 계정
- **테스트 완료**: 2026-01-12 03:00:14

---

### 🔑 관리자 (1명)

#### 1. 시스템 관리자
- **이메일**: `admin@aiweb.kiam.kr`
- **비밀번호**: `password123` ✅ **업데이트 완료**
- **사용자명**: Admin
- **인증 상태**: ✅ 인증 완료
- **계정 상태**: 활성
- **ID**: 5
- **가입일**: 2026-01-12 02:48:04
- **특징**: 공식 관리자 계정
- **테스트 완료**: 2026-01-12 03:00:14

---

### 👤 일반 사용자 (3명)

#### 1. 테스트 사용자 1
- **이메일**: `test@example.com`
- **비밀번호**: `Test1234!`
- **사용자명**: testuser
- **인증 상태**: ❌ 미인증
- **계정 상태**: 활성
- **ID**: 1
- **가입일**: 2026-01-11 23:58:09

#### 2. 테스트 사용자 2
- **이메일**: `newuser@example.com`
- **비밀번호**: `NewPass123!`
- **사용자명**: newuser
- **인증 상태**: ❌ 미인증
- **계정 상태**: 활성
- **ID**: 2
- **가입일**: 2026-01-11 23:58:16

#### 3. 테스트 사용자 3
- **이메일**: `resend@example.com`
- **비밀번호**: `ResendPass123!`
- **사용자명**: resenduser
- **인증 상태**: ❌ 미인증
- **계정 상태**: 활성
- **ID**: 4
- **가입일**: 2026-01-12 00:22:10

---

## 📊 통계 요약

| 역할 | 계정 수 | 인증 완료 | 미인증 |
|------|---------|----------|--------|
| 👑 슈퍼관리자 | 2 | 2 | 0 |
| 🔑 관리자 | 1 | 1 | 0 |
| 👤 일반 사용자 | 3 | 0 | 3 |
| **합계** | **6** | **3** | **3** |

---

## 🔑 빠른 로그인 정보

### 프로덕션 환경 권장 계정

```bash
# 슈퍼관리자
Email:    superadmin@aiweb.kiam.kr
Password: password123

# 관리자
Email:    admin@aiweb.kiam.kr
Password: password123
```

### 개발/테스트 계정

```bash
# 인증 완료된 사용자 (모든 기능 사용 가능)
Email:    verified@example.com
Password: Test1234!

# 미인증 사용자 (테스트용)
Email:    test@example.com
Password: Test1234!
```

---

## 🛡️ 보안 권장사항

### ⚠️ 중요: 프로덕션 배포 전 필수 작업

1. **모든 테스트 계정 비밀번호 변경**
   ```sql
   UPDATE users SET password_hash = ? WHERE email LIKE '%example.com';
   ```

2. **강력한 비밀번호 정책 적용**
   - 최소 12자 이상
   - 대문자, 소문자, 숫자, 특수문자 포함
   - 사전 단어 불허

3. **테스트 계정 삭제 또는 비활성화**
   ```sql
   UPDATE users SET status = 'inactive' WHERE email LIKE '%@example.com';
   ```

4. **2단계 인증(2FA) 활성화 고려**

5. **API 키 및 토큰 보안 강화**

---

## 📝 계정 관리 SQL 명령어

### 새 관리자 계정 생성
```sql
INSERT INTO users (uuid, email, username, password_hash, email_verified, status, role)
VALUES (
    UUID(),
    'newadmin@example.com',
    'New Admin',
    -- Use PHP: password_hash('your_password', PASSWORD_BCRYPT)
    '$2y$10$...',
    1,
    'active',
    'admin'
);
```

### 사용자 역할 변경
```sql
-- 일반 사용자를 관리자로 승격
UPDATE users SET role = 'admin' WHERE email = 'user@example.com';

-- 관리자를 슈퍼관리자로 승격
UPDATE users SET role = 'super_admin' WHERE email = 'admin@example.com';

-- 관리자를 일반 사용자로 강등
UPDATE users SET role = 'user' WHERE email = 'admin@example.com';
```

### 계정 상태 변경
```sql
-- 계정 비활성화
UPDATE users SET status = 'inactive' WHERE email = 'user@example.com';

-- 계정 차단
UPDATE users SET status = 'banned' WHERE email = 'user@example.com';

-- 계정 활성화
UPDATE users SET status = 'active' WHERE email = 'user@example.com';
```

### 이메일 인증 강제 승인
```sql
UPDATE users 
SET email_verified = 1, 
    email_verified_at = NOW(),
    email_verification_token = NULL,
    email_verification_token_expires = NULL
WHERE email = 'user@example.com';
```

---

## 🔗 관련 문서

- [API 문서](https://aiweb.kiam.kr/docs/)
- [사용자 가이드](https://aiweb.kiam.kr/docs/)
- [개발자 문서](/docs/GETTING_STARTED.md)
- [보안 정책](/docs/SECURITY.md)

---

## 📞 지원

문제가 발생하거나 도움이 필요한 경우:

- **이메일**: support@aiweb.kiam.kr
- **웹사이트**: https://aiweb.kiam.kr
- **API Base**: https://aiweb.kiam.kr/api

---

**마지막 업데이트**: 2026-01-12  
**문서 버전**: 1.0.0
