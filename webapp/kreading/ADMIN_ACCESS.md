# 관리자 계정 정보

**프로젝트**: 국민AI역량진흥문화원 웹사이트 '아리'  
**작성일**: 2025-12-28  

---

## 🔐 관리자 계정

### 기본 관리자 (ID: 1)
- **이메일**: `admin@krcc.kiam.kr`
- **이름**: 시스템 관리자
- **역할**: super_admin (최고 관리자)
- **상태**: 활성 (is_active=1)
- **생성일**: 2025-12-28

### 비밀번호 정보
현재 비밀번호는 bcrypt로 암호화되어 있습니다 (해시 길이: 59자).

**비밀번호를 모르는 경우**, 다음 방법으로 재설정할 수 있습니다:

---

## 🔄 비밀번호 재설정 방법

### 방법 1: 애플리케이션을 통한 재설정 (권장)
Next.js 애플리케이션에서 bcrypt를 사용하여 재설정

```bash
cd /var/www/webapp/kreading

# 1. bcrypt 패키지 설치 (없는 경우)
npm install bcrypt

# 2. 비밀번호 해시 생성 스크립트 실행
node << 'SCRIPT'
const bcrypt = require('bcrypt');
const password = 'NewPassword2025!@#';
const hash = bcrypt.hashSync(password, 12);
console.log('새 비밀번호:', password);
console.log('해시:', hash);
console.log('\nMySQL 명령:');
console.log(`UPDATE users SET password = '${hash}' WHERE email = 'admin@krcc.kiam.kr';`);
SCRIPT
```

### 방법 2: MySQL 직접 업데이트
위 스크립트로 생성된 해시를 MySQL에 직접 입력

```bash
# MySQL 접속
mysql -uroot -ponlyOpen12dbdb kreadingdb

# 비밀번호 업데이트
UPDATE users SET password = '[생성된_해시]' WHERE email = 'admin@krcc.kiam.kr';
```

### 방법 3: 임시 테스트용 (개발 환경만)
개발/테스트 목적으로 간단한 비밀번호 설정

**⚠️ 주의**: 운영 환경에서는 절대 사용하지 마세요!

```bash
# bcrypt 해시 생성 (라운드 10)
# 비밀번호: admin123
# 해시: $2a$10$rQZ8qYZ5KYZ5KXYZ... (예시)

mysql -uroot -ponlyOpen12dbdb kreadingdb -e "
UPDATE users 
SET password = '\$2a\$10\$rQZ8qYZ5KYZ5KYZ5KYZ5KYZ5KYZ5KYZ5KYZ5KYZ5KYZ5KYZ5KYZ5K'
WHERE email = 'admin@krcc.kiam.kr';
"
```

---

## 🔑 권한 관리

### 역할 (Roles)

| 역할 | 이름 | 권한 |
|------|------|------|
| super_admin | 최고 관리자 | 모든 권한 (*) |
| admin | 관리자 | 콘텐츠, 사용자 관리 |
| editor | 에디터 | 콘텐츠 작성/수정 |
| reviewer | 검토자 | 콘텐츠 검토/승인 |
| viewer | 조회자 | 읽기 전용 |

### 사용자 역할 확인

```bash
# 사용자의 역할 확인
mysql -uroot -ponlyOpen12dbdb kreadingdb -e "
SELECT 
  u.id, u.email, u.name, r.name as role, r.display_name
FROM users u
JOIN user_roles ur ON u.id = ur.user_id
JOIN roles r ON ur.role_id = r.id
WHERE u.email = 'admin@krcc.kiam.kr';
"
```

---

## 📱 로그인 테스트

### 웹 인터페이스
1. **URL**: https://krcc.kiam.kr/admin/login
2. **이메일**: admin@krcc.kiam.kr
3. **비밀번호**: [설정한 비밀번호]

### API 테스트 (cURL)
```bash
curl -X POST https://krcc.kiam.kr/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@krcc.kiam.kr",
    "password": "your_password"
  }'
```

---

## 🛡️ 보안 권장사항

### 1. 강력한 비밀번호 사용
- 최소 12자 이상
- 대문자, 소문자, 숫자, 특수문자 포함
- 예: `Admin2025!@#SecurePass`

### 2. 정기적인 비밀번호 변경
- 3개월마다 비밀번호 변경
- 이전 비밀번호 재사용 금지

### 3. 2단계 인증 (향후 구현)
- Google Authenticator
- SMS 인증
- 이메일 인증

### 4. IP 화이트리스트 (선택)
- 특정 IP에서만 관리자 접근 허용
- Nginx/Apache 설정으로 구현

---

## 🔧 문제 해결

### 로그인 실패 시

#### 1. 비밀번호 오류
```bash
# 로그인 시도 로그 확인
mysql -uroot -ponlyOpen12dbdb kreadingdb -e "
SELECT * FROM audit_logs 
WHERE user_id = 1 AND action = 'login_failed'
ORDER BY created_at DESC LIMIT 5;
"
```

#### 2. 계정 비활성화
```bash
# 계정 활성화
mysql -uroot -ponlyOpen12dbdb kreadingdb -e "
UPDATE users SET is_active = 1 WHERE email = 'admin@krcc.kiam.kr';
"
```

#### 3. 세션 문제
```bash
# 애플리케이션 재시작
pm2 restart kreading
```

---

## 📞 지원

**문제 발생 시**:
1. 로그 확인: `pm2 logs kreading`
2. 데이터베이스 확인: 위 SQL 명령 사용
3. 애플리케이션 재시작: `pm2 restart kreading`

---

## ⚠️ 중요 알림

### 개발 환경
- 현재는 개발 환경으로, 간단한 비밀번호 사용 가능
- bcrypt 해시 사용 중 (안전)

### 운영 환경으로 전환 시
- [ ] 강력한 비밀번호로 변경
- [ ] 2단계 인증 활성화
- [ ] IP 화이트리스트 설정
- [ ] SSL 인증서 확인
- [ ] 정기 보안 점검

---

**작성일**: 2025-12-28  
**업데이트**: 2025-12-28  
**상태**: 개발 환경  
**다음**: 운영 환경 전환 시 보안 강화 필요
