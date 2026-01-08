# 📋 회원가입 테스트 환경 설계서

## 🎯 목적
운영 중인 회원가입 시스템에 영향 없이, 휴대폰 인증 기능을 안전하게 개발 및 테스트

---

## 📂 파일 구조

### 1. 원본 파일 (운영 중 - 수정 금지 ⛔)
```
app/
├── Controllers/
│   └── MemberController.php          # 회원가입 로직
├── Services/
│   └── PhoneVerificationService.php  # 휴대폰 인증 서비스
└── Views/Pages/Member/
    └── register.php                   # 회원가입 폼
```

### 2. 테스트 파일 (개발 환경 - 자유롭게 수정 ✅)
```
app/
├── Controllers/
│   └── MemberControllerTest.php      # 테스트 컨트롤러
├── Services/
│   └── PhoneVerificationServiceTest.php  # 테스트 서비스
└── Views/Pages/Member/
    └── register_test.php              # 테스트 회원가입 폼

public/
└── test-signup.php                    # 테스트 전용 진입점
```

---

## 🔧 구현 계획

### Phase 1: 테스트 환경 구축 (30분)

#### 1-1. 원본 파일 복사
```bash
# Controller 복사
cp app/Controllers/MemberController.php \
   app/Controllers/MemberControllerTest.php

# Service 복사
cp app/Services/PhoneVerificationService.php \
   app/Services/PhoneVerificationServiceTest.php

# View 복사
cp app/Views/Pages/Member/register.php \
   app/Views/Pages/Member/register_test.php
```

#### 1-2. 테스트 진입점 생성
```php
// public/test-signup.php
<?php
require_once __DIR__ . '/../config/bootstrap.php';

// 테스트 컨트롤러만 사용
$controller = new App\Controllers\MemberControllerTest($db);

// 라우팅
$uri = $_SERVER['REQUEST_URI'];
$method = $_SERVER['REQUEST_METHOD'];

if ($uri === '/test-signup' || $uri === '/test-signup/') {
    if ($method === 'GET') {
        // 테스트 회원가입 폼 표시
        $controller->showRegisterTestForm();
    } else if ($method === 'POST') {
        // 테스트 회원가입 처리
        $controller->registerTest();
    }
}
// ... API 엔드포인트 추가
?>
```

#### 1-3. 테스트 전용 테이블 생성 (선택)
```sql
-- 테스트용 임시 테이블 (운영 DB에 영향 없음)
CREATE TABLE IF NOT EXISTS users_test LIKE users;
CREATE TABLE IF NOT EXISTS phone_verifications_test LIKE phone_verifications;
```

---

### Phase 2: 테스트 파일 수정 (1-2시간)

#### 2-1. MemberControllerTest.php 수정
```php
<?php
namespace App\Controllers;

class MemberControllerTest extends MemberController {
    
    // 테스트용 테이블 사용
    protected $usersTable = 'users_test';
    protected $phoneVerificationsTable = 'phone_verifications_test';
    
    // 테스트 회원가입 폼 표시
    public function showRegisterTestForm() {
        $this->render('Member/register_test', [
            'pageTitle' => '회원가입 테스트'
        ]);
    }
    
    // 테스트 회원가입 처리
    public function registerTest() {
        // 원본과 동일하지만 테스트 테이블 사용
        // 휴대폰 인증 로직 활성화
        // ...
    }
    
    // 테스트 인증번호 발송
    public function sendVerificationCodeTest() {
        // MySMS API 호출
        // phone_verifications_test 테이블에 저장
        // ...
    }
    
    // 테스트 인증번호 확인
    public function verifyPhoneTest() {
        // 인증 확인 로직
        // ...
    }
}
?>
```

#### 2-2. PhoneVerificationServiceTest.php 수정
```php
<?php
namespace App\Services;

class PhoneVerificationServiceTest extends PhoneVerificationService {
    
    // 테스트용 테이블명
    protected $tableName = 'phone_verifications_test';
    
    // 디버그 모드 활성화
    protected $debugMode = true;
    
    // 로그 기록
    protected function log($message) {
        error_log("[PhoneTest] " . $message);
    }
    
    // 원본 메서드 오버라이드하여 테스트
    // ...
}
?>
```

#### 2-3. register_test.php 수정
```html
<section class="py-5 bg-light min-vh-100">
    <div class="container">
        <!-- 테스트 환경 배너 -->
        <div class="alert alert-warning text-center">
            <i class="bi bi-exclamation-triangle"></i>
            <strong>테스트 환경</strong> - 이 페이지는 개발/테스트 전용입니다
        </div>
        
        <div class="card">
            <div class="card-body">
                <h2>회원가입 테스트</h2>
                
                <!-- 휴대폰 인증 UI 포함 -->
                <form id="registerTestForm">
                    <!-- ... -->
                </form>
            </div>
        </div>
    </div>
</section>

<script>
// API 엔드포인트를 테스트 버전으로 변경
const API_BASE = '/test-signup';

// 인증번호 발송
fetch(`${API_BASE}/send-verification-code`, { ... });

// 인증번호 확인
fetch(`${API_BASE}/verify-phone`, { ... });
</script>
```

---

### Phase 3: 테스트 및 디버깅 (반복)

#### 3-1. 테스트 체크리스트
- [ ] 테스트 페이지 접속: `https://kaiba.kiam.kr/test-signup`
- [ ] 아이디 중복 확인 작동
- [ ] 휴대폰 인증번호 발송 (실제 문자 수신)
- [ ] 인증번호 입력 및 확인
- [ ] 회원가입 완료
- [ ] users_test 테이블에 데이터 저장 확인

#### 3-2. 디버깅 포인트
```php
// 각 단계마다 로그 기록
error_log("Step 1: 폼 제출");
error_log("Step 2: 인증번호 발송 - Phone: $phone");
error_log("Step 3: MySMS API 응답: " . json_encode($response));
error_log("Step 4: DB 저장 완료 - ID: $id");
```

---

### Phase 4: 운영 배포 (완성 후)

#### 4-1. 테스트 완료 확인
- ✅ 모든 기능 정상 작동
- ✅ MySMS API 연동 완료
- ✅ 에러 없음
- ✅ 실제 문자 발송/인증 성공

#### 4-2. 원본 파일 백업
```bash
# 현재 운영 중인 파일 백업
cp app/Controllers/MemberController.php \
   app/Controllers/MemberController.php.backup_$(date +%Y%m%d_%H%M%S)

cp app/Services/PhoneVerificationService.php \
   app/Services/PhoneVerificationService.php.backup_$(date +%Y%m%d_%H%M%S)

cp app/Views/Pages/Member/register.php \
   app/Views/Pages/Member/register.php.backup_$(date +%Y%m%d_%H%M%S)
```

#### 4-3. 테스트 코드 → 운영 코드 이전
```bash
# 1. 테스트 코드를 원본으로 복사 (주의!)
cp app/Controllers/MemberControllerTest.php \
   app/Controllers/MemberController.php

# 2. 클래스명 수정
sed -i 's/class MemberControllerTest/class MemberController/g' \
   app/Controllers/MemberController.php

# 3. 테이블명 원본으로 변경
sed -i "s/'users_test'/'users'/g" \
   app/Controllers/MemberController.php
sed -i "s/'phone_verifications_test'/'phone_verifications'/g" \
   app/Controllers/MemberController.php

# 4. 동일하게 Service, View 파일 처리
# ...
```

#### 4-4. 운영 배포 및 검증
```bash
# Git 커밋
git add app/Controllers/MemberController.php \
        app/Services/PhoneVerificationService.php \
        app/Views/Pages/Member/register.php

git commit -m "feat: 휴대폰 인증 기능 활성화 (테스트 완료)"

# 푸시
git push origin genspark_ai_developer

# 운영 확인
curl https://kaiba.kiam.kr/member/register | grep "휴대폰"
```

---

## 🗂️ 디렉토리 구조 (최종)

```
kaibiz/
├── app/
│   ├── Controllers/
│   │   ├── MemberController.php              # ✅ 운영 (휴대폰 인증 활성화)
│   │   ├── MemberController.php.backup_*     # 💾 백업
│   │   └── MemberControllerTest.php          # 🧪 테스트 (보관)
│   │
│   ├── Services/
│   │   ├── PhoneVerificationService.php      # ✅ 운영
│   │   ├── PhoneVerificationService.php.backup_*
│   │   └── PhoneVerificationServiceTest.php  # 🧪 테스트
│   │
│   └── Views/Pages/Member/
│       ├── register.php                       # ✅ 운영
│       ├── register.php.backup_*
│       └── register_test.php                  # 🧪 테스트
│
├── public/
│   ├── index.php                              # ✅ 운영
│   └── test-signup.php                        # 🧪 테스트 진입점
│
└── docs/
    ├── test-signup-architecture.md            # 📖 이 문서
    └── test-signup-log.md                     # 📝 테스트 로그
```

---

## 🔐 접근 제어

### 테스트 환경 보호
```php
// public/test-signup.php 상단에 추가
<?php
// 개발 환경에서만 접근 허용
if ($_ENV['APP_ENV'] !== 'development') {
    // 또는 IP 화이트리스트
    $allowedIPs = ['127.0.0.1', '::1', '특정IP'];
    if (!in_array($_SERVER['REMOTE_ADDR'], $allowedIPs)) {
        http_response_code(403);
        die('Access Denied');
    }
}
?>
```

---

## 📊 테스트 vs 운영 비교

| 항목 | 운영 (현재) | 테스트 (개발) |
|------|-------------|---------------|
| **URL** | `/member/register` | `/test-signup` |
| **Controller** | `MemberController` | `MemberControllerTest` |
| **Service** | `PhoneVerificationService` | `PhoneVerificationServiceTest` |
| **View** | `register.php` | `register_test.php` |
| **DB 테이블** | `users`, `phone_verifications` | `users_test`, `phone_verifications_test` |
| **휴대폰 인증** | ❌ 비활성화 | ✅ 활성화 (테스트 중) |
| **MySMS API** | ⚠️ 사용 안 함 | ✅ 사용 |
| **영향 범위** | 실제 사용자 | 개발자만 |

---

## ⚡ 장점

### 1. **안전성** 🛡️
- 운영 중인 회원가입에 영향 없음
- 테스트 실패해도 사용자에게 영향 없음

### 2. **독립성** 🎯
- 테스트 환경이 완전히 분리됨
- 언제든지 테스트 가능

### 3. **추적성** 📝
- 테스트 로그 별도 관리
- 문제 발생 시 빠른 롤백

### 4. **재사용성** ♻️
- 테스트 파일을 계속 유지
- 향후 다른 기능 테스트에도 활용

---

## 🚀 다음 단계

1. ✅ 이 설계서 검토
2. ⏳ 테스트 환경 구축 (파일 복사)
3. ⏳ 테스트 진입점 생성
4. ⏳ 휴대폰 인증 로직 구현
5. ⏳ 테스트 및 디버깅
6. ⏳ 운영 배포

---

## 📞 문의
- 작성자: 아리 (AI Developer)
- 작성일: 2026-01-06
- 버전: 1.0

**이 설계서대로 진행하면 안전하게 휴대폰 인증 기능을 완성할 수 있습니다!** 🎉
