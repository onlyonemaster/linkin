# 🚀 회원가입 테스트 환경 빠른 시작 가이드

## ⚡ 한 줄로 시작하기

```bash
cd /var/www/webapp/kaibiz && bash scripts/setup-test-signup.sh
```

---

## 📋 전체 프로세스

### 1️⃣ 테스트 환경 자동 구축 (5분)

```bash
# 스크립트 실행
cd /var/www/webapp/kaibiz
bash scripts/setup-test-signup.sh
```

**생성되는 것들:**
- ✅ `app/Controllers/MemberControllerTest.php`
- ✅ `app/Services/PhoneVerificationServiceTest.php`
- ✅ `app/Views/Pages/Member/register_test.php`
- ✅ `public/test-signup.php`
- ✅ `users_test` 테이블
- ✅ `phone_verifications_test` 테이블

---

### 2️⃣ 휴대폰 인증 로직 활성화 (10분)

#### A. MemberControllerTest.php 수정

```bash
vi app/Controllers/MemberControllerTest.php
```

**수정할 부분:**
```php
// 1. 테이블명 변경 (line 110 근처)
protected $usersTable = 'users_test';
protected $phoneTable = 'phone_verifications_test';

// 2. 휴대폰 인증 체크 활성화 (line 96 근처)
// 주석 제거:
if (!$this->phoneService->isVerified($phone)) {
    $this->json(['success' => false, 'message' => '휴대폰 인증이 필요합니다'], 400);
}

// 3. 필수 검증 활성화 (line 82 근처)
'phone' => 'required',  // 주석 해제
```

#### B. register_test.php 수정

```bash
vi app/Views/Pages/Member/register_test.php
```

**수정할 부분:**
```html
<!-- 1. 휴대폰 입력 필드를 필수로 (line 37 근처) -->
<input type="tel" name="phone" id="phone" class="form-control" 
       placeholder="010-1234-5678" required>

<!-- 2. 인증번호 받기 버튼 추가 (line 39 다음에) -->
<button type="button" class="btn btn-primary" id="sendCodeBtn">
    <i class="bi bi-phone"></i> 인증번호 받기
</button>

<!-- 3. 인증번호 입력 영역 추가 -->
<div id="verificationCodeArea" style="display:none;" class="mt-2">
    <!-- 인증번호 입력 UI -->
</div>
```

```javascript
// 4. JavaScript 복원 (line 120 근처)
// 휴대폰 인증 기능 임시 비활성화 → 삭제
// 인증번호 발송/확인 로직 복원
```

---

### 3️⃣ 테스트 실행 (반복)

#### 브라우저 테스트
1. 접속: https://kaiba.kiam.kr/test-signup
2. 아이디 입력 → 중복확인 ✅
3. 휴대폰 번호 입력 → 인증번호 받기 ✅
4. 문자 수신 확인 📱
5. 인증번호 입력 → 인증 확인 ✅
6. 회원가입 완료 🎉

#### DB 확인
```bash
mysql -u root -p'onlyOpen12dbdb' kaibizdb << 'EOF'
-- 테스트 회원 확인
SELECT * FROM users_test ORDER BY created_at DESC LIMIT 5;

-- 인증 로그 확인
SELECT * FROM phone_verifications_test ORDER BY created_at DESC LIMIT 5;
EOF
```

#### 로그 확인
```bash
# PHP 에러 로그
tail -f /var/log/php-fpm/error.log

# Apache 에러 로그
tail -f /var/log/httpd/error_log
```

---

### 4️⃣ 운영 배포 (테스트 완료 후)

#### A. 백업 생성
```bash
cd /var/www/webapp/kaibiz

# 타임스탬프
TIMESTAMP=$(date +%Y%m%d_%H%M%S)

# 원본 백업
cp app/Controllers/MemberController.php \
   app/Controllers/MemberController.php.backup_$TIMESTAMP

cp app/Services/PhoneVerificationService.php \
   app/Services/PhoneVerificationService.php.backup_$TIMESTAMP

cp app/Views/Pages/Member/register.php \
   app/Views/Pages/Member/register.php.backup_$TIMESTAMP

echo "✅ 백업 완료: backup_$TIMESTAMP"
```

#### B. 테스트 코드 → 운영 코드

```bash
# 1. Controller 복사
cp app/Controllers/MemberControllerTest.php \
   app/Controllers/MemberController.php

# 클래스명 변경
sed -i 's/class MemberControllerTest/class MemberController/g' \
   app/Controllers/MemberController.php

# 테이블명 변경
sed -i "s/'users_test'/'users'/g" \
   app/Controllers/MemberController.php
sed -i "s/'phone_verifications_test'/'phone_verifications'/g" \
   app/Controllers/MemberController.php

# 2. Service 복사
cp app/Services/PhoneVerificationServiceTest.php \
   app/Services/PhoneVerificationService.php

sed -i 's/class PhoneVerificationServiceTest/class PhoneVerificationService/g' \
   app/Services/PhoneVerificationService.php

sed -i "s/'phone_verifications_test'/'phone_verifications'/g" \
   app/Services/PhoneVerificationService.php

# 3. View 복사
cp app/Views/Pages/Member/register_test.php \
   app/Views/Pages/Member/register.php

# API 엔드포인트 변경
sed -i "s|'/test-signup/|'/member/|g" \
   app/Views/Pages/Member/register.php

sed -i "s|'/test-signup'|'/member/register'|g" \
   app/Views/Pages/Member/register.php

# 테스트 배너 제거
sed -i '/<div class="alert alert-warning mt-3">/,/<\/div>/d' \
   app/Views/Pages/Member/register.php

echo "✅ 운영 파일 업데이트 완료"
```

#### C. Git 커밋 & 푸시
```bash
git add app/Controllers/MemberController.php \
        app/Services/PhoneVerificationService.php \
        app/Views/Pages/Member/register.php

git commit -m "feat: 휴대폰 인증 기능 활성화 (테스트 완료)

- MySMS API 연동 완료
- 실제 문자 발송/인증 검증 완료
- 테스트 환경에서 검증 후 배포

테스트 환경: /test-signup
운영 환경: /member/register

변경 사항:
- 휴대폰 인증 필수
- 인증번호 발송/확인 기능
- DB에 인증 완료 시간 저장"

git push origin genspark_ai_developer
```

#### D. 운영 확인
```bash
# 페이지 확인
curl -s https://kaiba.kiam.kr/member/register | grep "인증번호"

# 실제 회원가입 테스트 (브라우저)
# https://kaiba.kiam.kr/member/register
```

---

## 🔄 롤백 (문제 발생 시)

```bash
cd /var/www/webapp/kaibiz

# 최신 백업 찾기
LATEST_BACKUP=$(ls -t app/Controllers/MemberController.php.backup_* | head -1)

# 백업 복원
cp $LATEST_BACKUP app/Controllers/MemberController.php
# (Service, View도 동일하게)

# Git 복원
git checkout app/Controllers/MemberController.php \
             app/Services/PhoneVerificationService.php \
             app/Views/Pages/Member/register.php

git push origin genspark_ai_developer

echo "✅ 롤백 완료"
```

---

## 📊 체크리스트

### 테스트 환경 구축
- [ ] 스크립트 실행 완료
- [ ] 테스트 파일 생성 확인
- [ ] 테스트 테이블 생성 확인
- [ ] /test-signup 접속 가능

### 기능 개발
- [ ] 휴대폰 인증 로직 활성화
- [ ] API 엔드포인트 연결
- [ ] UI 복원 완료

### 테스트
- [ ] 인증번호 발송 성공
- [ ] 실제 문자 수신 확인
- [ ] 인증번호 확인 성공
- [ ] 회원가입 완료
- [ ] DB 저장 확인

### 운영 배포
- [ ] 원본 백업 완료
- [ ] 테스트 코드 → 운영 코드
- [ ] Git 커밋 & 푸시
- [ ] 운영 환경 확인
- [ ] 실제 회원가입 테스트

---

## 🆘 트러블슈팅

### Q1: 테스트 페이지가 안 열려요
```bash
# Apache 재시작
sudo systemctl restart httpd

# 권한 확인
ls -la public/test-signup.php
# -rw-r--r-- 이어야 함
```

### Q2: 인증번호가 안 와요
```bash
# MySMS API 로그 확인
tail -f /var/log/httpd/error_log | grep -i mysms

# DB 확인
mysql -u root -p'onlyOpen12dbdb' kaibizdb -e \
  "SELECT * FROM phone_verifications_test ORDER BY created_at DESC LIMIT 1;"
```

### Q3: DB 연결 오류
```bash
# MySQL 상태 확인
sudo systemctl status mariadb

# DB 비밀번호 확인
grep DB_PASSWORD /var/www/webapp/kaibiz/.env
```

---

## 📞 지원
- 작성자: 아리 (AI Developer)
- 작성일: 2026-01-06
- 문서: `docs/test-signup-architecture.md`

**빠른 시작: `bash scripts/setup-test-signup.sh`** 🚀
