# 🔐 관리자 계정 정보

**업데이트 일시**: 2025-12-14 18:35 KST

---

## 👤 관리자 계정

| 항목 | 정보 |
|------|------|
| **이름** | 관리자 |
| **이메일** | admin@open.kiam.kr |
| **비밀번호** | admin1234 |
| **회원 ID** | 1 |
| **회원 유형** | individual (개인 개발자) |
| **전화번호** | 010-0000-0000 |
| **상태** | active |
| **가입일** | 2025-12-14 15:31 |

---

## ✅ 로그인 테스트 결과

```json
{
  "success": true,
  "message": "Login successful!",
  "data": {
    "user": {
      "member_id": 1,
      "name": "관리자",
      "email": "admin@open.kiam.kr",
      "member_type": "individual",
      "phone": "010-0000-0000",
      "status": "active"
    },
    "session_token": "58af8bd0bd1c787fb69117c5b624a53d97f073706ffabdc7d5eedff5955ee39d",
    "email_verified": true
  }
}
```

**✅ 로그인 테스트 성공!**

---

## 🌐 접속 방법

### 웹 브라우저
1. **로그인 페이지**: https://open.kiam.kr/?page=login
2. **이메일 입력**: `admin@open.kiam.kr`
3. **비밀번호 입력**: `admin1234`
4. **로그인 버튼 클릭**

### cURL (API 테스트)
```bash
curl -X POST https://open.kiam.kr/api/auth/login.php \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@open.kiam.kr",
    "password": "admin1234"
  }'
```

---

## 📋 전체 계정 목록

### 관리자 계정
| 이름 | 이메일 | 비밀번호 | 유형 |
|------|--------|----------|------|
| 관리자 | admin@open.kiam.kr | admin1234 | 개인 개발자 |

### 테스트 계정 (공통 비밀번호: Test1234!)

#### 개인 개발자
- developer1@test.com (김개발)
- developer2@test.com (이코딩)
- developer3@test.com (박프로)
- developer4@test.com (최풀스택)
- developer5@test.com (정백엔드)

#### 기업
- company1@test.com (테크혁신㈜)
- company2@test.com (AI솔루션즈)
- company3@test.com (스타트업코리아)
- company4@test.com (디지털플랫폼)
- company5@test.com (클라우드서비스)

#### 교육기관
- edu1@test.com (서울대학교)
- edu2@test.com (한국기술교육대학교)
- edu3@test.com (AI코딩아카데미)
- edu4@test.com (한국폴리텍대학)
- edu5@test.com (디지털교육원)

#### 팀
- team1@test.com (AI개발팀)
- team2@test.com (풀스택개발자팀)
- team3@test.com (스타트업팀A)
- team4@test.com (프로젝트팀B)
- team5@test.com (혁신개발팀)

---

## 🔒 보안 정보

- 비밀번호는 bcrypt로 암호화되어 저장됨
- 세션 토큰은 자동 생성됨
- 세션 유효 시간: 2시간
- 로그인 시도 제한: 10회/5분

---

## 📝 비밀번호 변경 이력

| 날짜 | 변경 내용 |
|------|----------|
| 2025-12-14 18:35 | admin1234로 비밀번호 설정 |

---

**보안 주의**: 이 문서는 민감한 정보를 포함하고 있습니다. 안전하게 보관하세요.
