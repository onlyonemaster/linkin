# 📐 phone.kiam.kr 전면 개편 설계서

## 📋 문서 정보

- **작성자**: Ari (AI Developer)
- **작성일**: 2026-01-07
- **버전**: 2.0 - 전면 개편
- **목적**: FCM 토큰 기반 SMS 발송 플랫폼 구축
- **우선순위**: 🔴 최우선

---

## 🎯 1. 시스템 개요

### 1.1 현재 문제점

**phone.kiam.kr (MySMS Auth)**
- ✅ 회원가입: 구현됨
- ✅ API 키 발급: 구현됨
- ❌ 요금제 결제: 미구현
- ❌ 휴대폰 등록: 부분 구현 (FCM 토큰 없음)
- ❌ FCM 토큰 매핑: 전혀 없음
- ❌ 실제 SMS 발송: 불가능

**결과**: API 키를 발급해도 **문자 발송이 안 됨**

### 1.2 목표 시스템 구조

```
┌─────────────────────────────────────────────────────────────┐
│                  phone.kiam.kr 전체 아키텍처                   │
└─────────────────────────────────────────────────────────────┘

[ABC 사이트] (고객사)
    ↓ 1. 회원가입
    ↓ 2. 요금제 결제
    ↓ 3. 휴대폰 등록
    ↓ 4. API 키 발급
    ↓
[phone.kiam.kr API]
    ↓ API 키로 /send 호출
    ↓
[FCM 토큰 조회] ← kiam.kr DB (Gn_MMS_Number)
    ↓
[FCM 푸시 전송] → Google FCM Server
    ↓
[폰 앱 수신] (kiam.kr 앱)
    ↓
[SmsManager 발송]
    ↓
[통신사 네트워크]
    ↓
[수신자 휴대폰] ✅
```

---

## 🗄️ 2. 데이터베이스 설계

### 2.1 기존 테이블 구조

#### `mysms_auth_dev.users` (현재)
```sql
CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    name VARCHAR(100) NOT NULL,
    company VARCHAR(255),
    phone VARCHAR(20),
    status ENUM('active','suspended','deleted') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

#### `mysms_auth_dev.phone_numbers` (현재)
```sql
CREATE TABLE phone_numbers (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    phone VARCHAR(20) NOT NULL,
    alias VARCHAR(100),
    status ENUM('active','inactive','limit_reached') DEFAULT 'active',
    verified TINYINT(1) DEFAULT 0,
    verified_at TIMESTAMP,
    daily_limit INT DEFAULT 150,
    monthly_limit INT DEFAULT 2000,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

#### `mysms_auth_dev.api_keys` (현재)
```sql
CREATE TABLE api_keys (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    api_key VARCHAR(32) UNIQUE NOT NULL,
    api_secret VARCHAR(64) NOT NULL,
    name VARCHAR(100),
    domain VARCHAR(255),
    status ENUM('active','inactive','revoked') DEFAULT 'active',
    last_used_at TIMESTAMP,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);
```

### 2.2 신규/수정 테이블

#### ✨ `subscriptions` (요금제 구독)
```sql
CREATE TABLE subscriptions (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    plan_type ENUM('free', 'basic', 'professional', 'enterprise') NOT NULL,
    plan_name VARCHAR(100) NOT NULL,
    
    -- 요금제 한도
    max_phone_numbers INT NOT NULL DEFAULT 1,      -- 등록 가능 휴대폰 수
    daily_sms_limit INT NOT NULL DEFAULT 150,       -- 일일 SMS 한도
    monthly_sms_limit INT NOT NULL DEFAULT 2000,    -- 월간 SMS 한도
    
    -- 요금
    monthly_price DECIMAL(10,2) NOT NULL DEFAULT 0,
    
    -- 상태
    status ENUM('active', 'suspended', 'cancelled', 'expired') DEFAULT 'active',
    
    -- 기간
    start_date DATE NOT NULL,
    end_date DATE,
    next_billing_date DATE,
    
    -- 결제 정보
    payment_method ENUM('card', 'bank', 'virtual_account') DEFAULT 'card',
    pg_customer_id VARCHAR(100),                    -- PG사 고객 ID
    pg_subscription_id VARCHAR(100),                -- PG사 구독 ID
    
    -- 자동 갱신
    auto_renew TINYINT(1) DEFAULT 1,
    
    -- 사용량
    current_phone_count INT DEFAULT 0,
    current_month_sms_count INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX idx_user_status (user_id, status),
    INDEX idx_end_date (end_date)
);
```

#### ✨ `subscription_plans` (요금제 정의)
```sql
CREATE TABLE subscription_plans (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    plan_type ENUM('free', 'basic', 'professional', 'enterprise') UNIQUE NOT NULL,
    plan_name VARCHAR(100) NOT NULL,
    description TEXT,
    
    -- 한도
    max_phone_numbers INT NOT NULL,
    daily_sms_limit INT NOT NULL,
    monthly_sms_limit INT NOT NULL,
    
    -- 가격
    monthly_price DECIMAL(10,2) NOT NULL,
    annual_price DECIMAL(10,2),
    
    -- 특징
    features JSON,                                  -- ["기능1", "기능2", ...]
    
    -- 상태
    is_active TINYINT(1) DEFAULT 1,
    display_order INT DEFAULT 0,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 기본 요금제 데이터
INSERT INTO subscription_plans (plan_type, plan_name, max_phone_numbers, daily_sms_limit, monthly_sms_limit, monthly_price, features) VALUES
('free', '무료', 1, 10, 100, 0, '["1개 휴대폰 등록", "월 100건 제한", "기본 지원"]'),
('basic', '베이직', 3, 150, 2000, 29000, '["3개 휴대폰 등록", "월 2,000건", "이메일 지원"]'),
('professional', '프로페셔널', 10, 500, 10000, 99000, '["10개 휴대폰 등록", "월 10,000건", "우선 지원", "통계 제공"]'),
('enterprise', '엔터프라이즈', 99, 2000, 100000, 299000, '["무제한 휴대폰", "월 100,000건", "전담 지원", "커스텀 기능"]');
```

#### ✨ `payments` (결제 내역)
```sql
CREATE TABLE payments (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    subscription_id BIGINT,
    
    -- 결제 정보
    payment_type ENUM('subscription', 'recharge') NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    tax DECIMAL(10,2) DEFAULT 0,
    total_amount DECIMAL(10,2) NOT NULL,
    
    -- PG 정보
    pg_provider VARCHAR(50),                        -- 'iamport', 'inicis', etc.
    pg_transaction_id VARCHAR(100) UNIQUE,          -- PG사 거래 ID
    pg_receipt_url VARCHAR(500),                    -- 영수증 URL
    
    -- 결제 수단
    payment_method ENUM('card', 'bank', 'virtual_account', 'phone') NOT NULL,
    card_name VARCHAR(100),                         -- 카드사명
    card_number VARCHAR(20),                        -- 카드번호 (마스킹)
    
    -- 상태
    status ENUM('pending', 'completed', 'failed', 'cancelled', 'refunded') DEFAULT 'pending',
    
    -- 기간
    payment_date TIMESTAMP,
    cancelled_at TIMESTAMP,
    refunded_at TIMESTAMP,
    
    -- 메모
    memo TEXT,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (subscription_id) REFERENCES subscriptions(id),
    INDEX idx_user_date (user_id, payment_date),
    INDEX idx_pg_transaction (pg_transaction_id)
);
```

#### 🔧 `phone_numbers` 수정 (FCM 토큰 추가)
```sql
ALTER TABLE phone_numbers 
ADD COLUMN fcm_token VARCHAR(255) AFTER phone,
ADD COLUMN fcm_token_updated_at TIMESTAMP AFTER fcm_token,
ADD COLUMN kiam_member_id VARCHAR(20) AFTER fcm_token_updated_at,  -- kiam.kr 회원 ID
ADD COLUMN app_version VARCHAR(20),                                 -- 앱 버전
ADD COLUMN last_active_at TIMESTAMP,                                -- 마지막 활동 시간
ADD INDEX idx_fcm_token (fcm_token),
ADD INDEX idx_kiam_member (kiam_member_id);

-- 코멘트 추가
ALTER TABLE phone_numbers 
MODIFY fcm_token VARCHAR(255) COMMENT 'Google FCM 토큰 (kiam.kr 앱에서 가져옴)';
```

#### 🔧 `api_keys` 수정 (발신번호 매핑)
```sql
ALTER TABLE api_keys
ADD COLUMN default_sender_phone_id BIGINT AFTER domain,
ADD COLUMN webhook_url VARCHAR(500),                                -- 결과 콜백 URL
ADD COLUMN ip_whitelist TEXT,                                       -- IP 화이트리스트 (JSON)
ADD FOREIGN KEY (default_sender_phone_id) REFERENCES phone_numbers(id);

-- 코멘트
ALTER TABLE api_keys
MODIFY default_sender_phone_id BIGINT COMMENT '기본 발신번호 ID';
```

#### ✨ `sms_queue` (SMS 발송 큐)
```sql
CREATE TABLE sms_queue (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    request_id VARCHAR(32) UNIQUE NOT NULL,
    
    -- 사용자 정보
    user_id BIGINT NOT NULL,
    api_key_id BIGINT NOT NULL,
    phone_number_id BIGINT NOT NULL,                -- 발신번호 ID
    
    -- 메시지 정보
    recipient_phone VARCHAR(20) NOT NULL,
    message TEXT NOT NULL,
    
    -- FCM 정보
    fcm_token VARCHAR(255) NOT NULL,
    fcm_push_sent_at TIMESTAMP,
    
    -- kiam.kr 메시지 ID
    kiam_gn_mms_idx INT,                            -- Gn_MMS.idx
    
    -- 상태
    status ENUM('pending', 'fcm_sent', 'delivered', 'failed') DEFAULT 'pending',
    error_message TEXT,
    
    -- 시간
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    sent_at TIMESTAMP,
    delivered_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (api_key_id) REFERENCES api_keys(id),
    FOREIGN KEY (phone_number_id) REFERENCES phone_numbers(id),
    INDEX idx_status_created (status, created_at),
    INDEX idx_fcm_token (fcm_token)
);
```

---

## 🎨 3. UI/UX 설계

### 3.1 회원가입 후 플로우

```
┌─────────────────────────────────────────────────────────────┐
│                  사용자 여정 (User Journey)                    │
└─────────────────────────────────────────────────────────────┘

Step 1: 회원가입
    URL: /auth/register
    입력: 이메일, 비밀번호, 이름, 회사명, 연락처
    완료 후: Step 2로 자동 이동

Step 2: 요금제 선택 ⭐ (신규)
    URL: /subscription/plans
    화면:
        ┌─────────────────────────────────────────┐
        │   요금제 선택                              │
        ├─────────────────────────────────────────┤
        │                                          │
        │  [무료]    [베이직]  [프로페셔널] [엔터프라이즈] │
        │   0원      29,000원   99,000원   299,000원  │
        │  1개폰      3개폰      10개폰     무제한     │
        │ 월100건    월2,000건  월10,000건  월100,000건 │
        │                                          │
        │         [선택하기] 버튼                    │
        └─────────────────────────────────────────┘
    완료 후: Step 3 (결제) 또는 Step 4 (무료인 경우)

Step 3: 결제 ⭐ (신규)
    URL: /subscription/payment
    화면:
        ┌─────────────────────────────────────────┐
        │   결제                                    │
        ├─────────────────────────────────────────┤
        │  요금제: 베이직                           │
        │  금액: 29,000원                          │
        │  결제 수단:                               │
        │    ○ 신용카드                            │
        │    ○ 계좌이체                            │
        │    ○ 가상계좌                            │
        │                                          │
        │  자동 결제: [√] 매월 자동 갱신            │
        │                                          │
        │         [결제하기]                        │
        └─────────────────────────────────────────┘
    완료 후: Step 4

Step 4: 휴대폰 등록 ⭐ (FCM 토큰 매핑)
    URL: /admin/phone-numbers/register
    화면:
        ┌─────────────────────────────────────────┐
        │   휴대폰 등록 (1/3)                       │
        ├─────────────────────────────────────────┤
        │  발신번호로 사용할 휴대폰 번호:            │
        │  [010-5564-6400        ]                │
        │                                          │
        │  별칭: [보조폰                ]           │
        │                                          │
        │  ⚠️ 주의사항:                            │
        │  1. kiam.kr 앱이 설치되어 있어야 합니다   │
        │  2. 앱에 로그인되어 있어야 합니다         │
        │  3. SMS 발송 권한이 허용되어 있어야 합니다│
        │                                          │
        │         [등록하기]                        │
        └─────────────────────────────────────────┘
    
    처리 로직:
        1) phone 입력받기
        2) kiam.kr DB (Gn_MMS_Number) 조회
           SELECT mem_id, pkey, app_ver, act_time 
           FROM Gn_MMS_Number 
           WHERE sendnum = '01055646400'
        3) FCM 토큰(pkey) 가져오기
        4) phone_numbers 테이블에 저장
           - fcm_token: pkey
           - kiam_member_id: mem_id
           - app_version: app_ver
           - last_active_at: act_time
        5) 성공 메시지 표시
    
    완료 후: Step 5

Step 5: API 키 발급
    URL: /admin/api-keys/create
    화면:
        ┌─────────────────────────────────────────┐
        │   API 키 발급                             │
        ├─────────────────────────────────────────┤
        │  API 키 이름: [kaiba_api        ]       │
        │  사용 도메인: [kaiba.kiam.kr    ]       │
        │                                          │
        │  기본 발신번호:                           │
        │    ○ 010-5564-6400 (보조폰)             │
        │                                          │
        │  IP 화이트리스트 (선택):                  │
        │  [211.172.232.XXX           ]           │
        │                                          │
        │  콜백 URL (선택):                        │
        │  [https://kaiba.kiam.kr/sms/callback]   │
        │                                          │
        │         [발급하기]                        │
        └─────────────────────────────────────────┘
    
    완료 후: API 키 표시 및 테스트

Step 6: API 키 확인 및 테스트
    URL: /admin/api-keys
    화면:
        ┌─────────────────────────────────────────┐
        │   API 키 관리                             │
        ├─────────────────────────────────────────┤
        │  API 키: mysms_abc123xyz456              │
        │  API Secret: ************************    │
        │          [복사] [보기]                    │
        │                                          │
        │  기본 발신번호: 010-5564-6400            │
        │  상태: 활성화                             │
        │  마지막 사용: 2026-01-07 15:30           │
        │                                          │
        │  [테스트 발송] [수정] [삭제]              │
        └─────────────────────────────────────────┘

Step 7: 테스트 SMS 발송
    URL: /admin/api-keys/{id}/test
    화면:
        ┌─────────────────────────────────────────┐
        │   테스트 SMS 발송                         │
        ├─────────────────────────────────────────┤
        │  수신번호: [010-2356-5329        ]      │
        │  메시지:                                  │
        │  ┌─────────────────────────────────┐    │
        │  │ [Web발신] 테스트 메시지입니다.    │    │
        │  │                                  │    │
        │  └─────────────────────────────────┘    │
        │                                          │
        │         [발송하기]                        │
        │                                          │
        │  결과:                                    │
        │  ✅ 발송 성공!                            │
        │  request_id: req_abc123                  │
        └─────────────────────────────────────────┘
```

### 3.2 관리자 대시보드

```
┌─────────────────────────────────────────────────────────────┐
│                  대시보드 (Dashboard)                         │
└─────────────────────────────────────────────────────────────┘

URL: /admin/dashboard

레이아웃:
┌──────────────────────────────────────────────────┐
│  [Logo] phone.kiam.kr      [사용자명 ▼] [로그아웃] │
├──────────────────────────────────────────────────┤
│                                                  │
│  📊 이번 달 사용량                                 │
│  ┌────────────┬────────────┬────────────┐       │
│  │  발송 건수  │  발송 성공  │  발송 실패  │       │
│  │   1,234건  │   1,200건  │    34건    │       │
│  │  (월 2,000) │   (97.2%)  │   (2.8%)   │       │
│  └────────────┴────────────┴────────────┘       │
│                                                  │
│  📱 등록된 휴대폰 (1/3)                           │
│  ┌─────────────────────────────────────────┐    │
│  │ 010-5564-6400 (보조폰)            [활성] │    │
│  │ 오늘 15건 / 이번 달 124건                │    │
│  │ FCM 토큰: ✅ 연결됨                      │    │
│  │ 마지막 활동: 2026-01-07 15:30           │    │
│  │          [상세] [테스트] [삭제]          │    │
│  └─────────────────────────────────────────┘    │
│  [+ 휴대폰 추가]                                 │
│                                                  │
│  🔑 API 키 (1개)                                 │
│  ┌─────────────────────────────────────────┐    │
│  │ kaiba_api (mysms_abc123xyz456)   [활성] │    │
│  │ 도메인: kaiba.kiam.kr                   │    │
│  │ 마지막 사용: 10분 전                     │    │
│  │          [상세] [테스트] [비활성화]      │    │
│  └─────────────────────────────────────────┘    │
│  [+ API 키 추가]                                 │
│                                                  │
│  💳 요금제: 베이직 (월 29,000원)                 │
│  다음 결제일: 2026-02-07                         │
│  [요금제 변경] [결제 내역]                        │
│                                                  │
└──────────────────────────────────────────────────┘

왼쪽 메뉴:
  - 📊 대시보드
  - 📱 휴대폰 관리
  - 🔑 API 키 관리
  - 📨 발송 내역
  - 💳 요금제 / 결제
  - ⚙️ 설정
  - 📘 API 문서
```

---

## 🔌 4. API 설계

### 4.1 API 엔드포인트 전체 목록

#### 인증
```
POST   /api/v1/auth/register          # 회원가입
POST   /api/v1/auth/login             # 로그인
POST   /api/v1/auth/logout            # 로그아웃
POST   /api/v1/auth/refresh           # 토큰 갱신
```

#### 요금제
```
GET    /api/v1/plans                  # 요금제 목록
GET    /api/v1/plans/{id}             # 요금제 상세
POST   /api/v1/subscriptions          # 구독 생성
GET    /api/v1/subscriptions/current  # 현재 구독 조회
PUT    /api/v1/subscriptions/{id}     # 구독 수정
DELETE /api/v1/subscriptions/{id}     # 구독 취소
```

#### 결제
```
POST   /api/v1/payments/prepare       # 결제 준비
POST   /api/v1/payments/complete      # 결제 완료
POST   /api/v1/payments/cancel        # 결제 취소
GET    /api/v1/payments/history       # 결제 내역
POST   /api/v1/payments/webhook       # PG 웹훅
```

#### 휴대폰 관리
```
GET    /api/v1/phone-numbers          # 휴대폰 목록
POST   /api/v1/phone-numbers          # 휴대폰 등록 ⭐ (FCM 매핑)
GET    /api/v1/phone-numbers/{id}     # 휴대폰 상세
PUT    /api/v1/phone-numbers/{id}     # 휴대폰 수정
DELETE /api/v1/phone-numbers/{id}     # 휴대폰 삭제
POST   /api/v1/phone-numbers/{id}/test # 테스트 발송
POST   /api/v1/phone-numbers/sync-fcm  # FCM 토큰 재동기화 ⭐
```

#### API 키 관리
```
GET    /api/v1/api-keys                # API 키 목록
POST   /api/v1/api-keys                # API 키 생성
GET    /api/v1/api-keys/{id}           # API 키 상세
PUT    /api/v1/api-keys/{id}           # API 키 수정
DELETE /api/v1/api-keys/{id}           # API 키 삭제
POST   /api/v1/api-keys/{id}/regenerate # API 키 재생성
```

#### SMS 발송 (외부 API)
```
POST   /api/v1/send                    # SMS 발송 ⭐
POST   /api/v1/verify                  # 인증번호 확인
GET    /api/v1/status/{request_id}     # 발송 상태 조회
GET    /api/v1/logs                    # 발송 로그
```

### 4.2 핵심 API 상세 설계

#### 🌟 POST /api/v1/phone-numbers (휴대폰 등록 + FCM 토큰 매핑)

**Request:**
```json
{
  "phone": "010-5564-6400",
  "alias": "보조폰"
}
```

**처리 로직:**
```php
// 1. kiam.kr DB에서 FCM 토큰 조회
$kiamConn = new mysqli('localhost', 'user', 'pass', 'kiam');
$phone = str_replace('-', '', $phone); // 01055646400

$sql = "SELECT mem_id, pkey, app_ver, act_time 
        FROM Gn_MMS_Number 
        WHERE sendnum = ?";
$stmt = $kiamConn->prepare($sql);
$stmt->bind_param('s', $phone);
$stmt->execute();
$result = $stmt->get_result();
$kiamData = $result->fetch_assoc();

if (!$kiamData || empty($kiamData['pkey'])) {
    return [
        'success' => false,
        'error' => 'FCM_TOKEN_NOT_FOUND',
        'message' => '해당 휴대폰에 kiam.kr 앱이 설치되지 않았거나 로그인되지 않았습니다.'
    ];
}

// 2. phone_numbers 테이블에 저장
$phoneNumbersTable->insert([
    'user_id' => $userId,
    'phone' => $phone,
    'alias' => $alias,
    'fcm_token' => $kiamData['pkey'],
    'kiam_member_id' => $kiamData['mem_id'],
    'app_version' => $kiamData['app_ver'],
    'last_active_at' => $kiamData['act_time'],
    'fcm_token_updated_at' => date('Y-m-d H:i:s'),
    'verified' => 1,
    'status' => 'active'
]);

// 3. 구독 정보 업데이트
$subscription->increment('current_phone_count');
```

**Response:**
```json
{
  "success": true,
  "data": {
    "id": 123,
    "phone": "010-5564-6400",
    "alias": "보조폰",
    "fcm_token": "eXyZ1234...abc",
    "kiam_member_id": "member123",
    "app_version": "1.2.3",
    "last_active_at": "2026-01-07 15:30:00",
    "status": "active"
  }
}
```

**오류 응답:**
```json
{
  "success": false,
  "error": "FCM_TOKEN_NOT_FOUND",
  "message": "해당 휴대폰에 kiam.kr 앱이 설치되지 않았거나 로그인되지 않았습니다.",
  "details": {
    "phone": "010-5564-6400",
    "kiam_db_checked": true,
    "app_installed": false
  }
}
```

---

#### 🌟 POST /api/v1/send (SMS 발송)

**Request:**
```json
{
  "phone": "010-2356-5329",
  "message": "[Web발신] 인증번호는 123456입니다.",
  "sender_phone": "010-5564-6400"
}
```

**Headers:**
```
X-API-Key: mysms_abc123xyz456
X-API-Secret: secret123...
```

**처리 로직:**
```php
// 1. API 키 검증
$apiKey = ApiKey::where('api_key', $request->header('X-API-Key'))
                ->where('status', 'active')
                ->first();

if (!$apiKey) {
    return ['error' => 'INVALID_API_KEY'];
}

// 2. 발신번호 조회 (FCM 토큰 포함)
$senderPhone = $request->input('sender_phone') 
               ?: $apiKey->defaultSenderPhone->phone;

$phoneNumber = PhoneNumber::where('phone', $senderPhone)
                          ->where('user_id', $apiKey->user_id)
                          ->first();

if (!$phoneNumber || !$phoneNumber->fcm_token) {
    return ['error' => 'SENDER_NOT_FOUND'];
}

// 3. 한도 체크
if (!$this->checkLimits($apiKey->user_id, $phoneNumber->id)) {
    return ['error' => 'LIMIT_EXCEEDED'];
}

// 4. kiam.kr Gn_MMS 테이블에 메시지 저장
$kiamConn = new mysqli('localhost', 'user', 'pass', 'kiam');
$kiamSql = "INSERT INTO Gn_MMS (
    mem_id, send_num, recv_num, content, 
    reservation, result, reg_date
) VALUES (?, ?, ?, ?, '', 1, NOW())";
$stmt = $kiamConn->prepare($kiamSql);
$stmt->bind_param('sss', 
    $phoneNumber->kiam_member_id,
    $senderPhone,
    $request->input('phone'),
    $request->input('message')
);
$stmt->execute();
$kiamMmsIdx = $kiamConn->insert_id;

// 5. FCM 푸시 전송
$fcmResult = $this->sendFcmPush(
    $phoneNumber->fcm_token,
    [
        'type' => 'sms',
        'gn_mms_idx' => $kiamMmsIdx,
        'message' => $request->input('message'),
        'receiver' => $request->input('phone')
    ]
);

// 6. sms_queue에 저장
$requestId = uniqid('req_');
SmsQueue::create([
    'request_id' => $requestId,
    'user_id' => $apiKey->user_id,
    'api_key_id' => $apiKey->id,
    'phone_number_id' => $phoneNumber->id,
    'recipient_phone' => $request->input('phone'),
    'message' => $request->input('message'),
    'fcm_token' => $phoneNumber->fcm_token,
    'kiam_gn_mms_idx' => $kiamMmsIdx,
    'status' => $fcmResult ? 'fcm_sent' : 'failed',
    'fcm_push_sent_at' => $fcmResult ? now() : null
]);

// 7. sms_logs에도 저장 (기존 호환)
SmsLog::create([
    'request_id' => $requestId,
    'recipient_phone' => $request->input('phone'),
    'verification_code' => null,
    'sender_number' => $senderPhone,
    'status' => $fcmResult ? 'sent' : 'failed',
    'sent_at' => now()
]);

return [
    'success' => true,
    'request_id' => $requestId,
    'status' => 'sent',
    'message' => 'SMS 발송 요청이 완료되었습니다.'
];
```

**Response:**
```json
{
  "success": true,
  "request_id": "req_abc123xyz",
  "status": "sent",
  "message": "SMS 발송 요청이 완료되었습니다.",
  "expires_at": "2026-01-07T15:35:00Z",
  "usage": {
    "today": 15,
    "month": 124,
    "daily_limit": 150,
    "monthly_limit": 2000
  }
}
```

**FCM 푸시 페이로드:**
```json
{
  "to": "eXyZ1234...abc",
  "priority": "high",
  "data": {
    "type": "sms",
    "gn_mms_idx": "12345",
    "message": "[Web발신] 인증번호는 123456입니다.",
    "receiver": "010-2356-5329",
    "timestamp": "2026-01-07T15:30:00Z"
  }
}
```

---

## 🔧 5. 구현 단계

### Phase 1: DB 스키마 구축 (1일)
- [ ] subscription_plans 테이블 생성
- [ ] subscriptions 테이블 생성
- [ ] payments 테이블 생성
- [ ] phone_numbers 테이블 수정 (FCM 토큰)
- [ ] api_keys 테이블 수정
- [ ] sms_queue 테이블 생성
- [ ] 기본 요금제 데이터 입력

### Phase 2: 요금제 & 결제 시스템 (3일)
- [ ] 요금제 선택 UI
- [ ] 결제 PG 연동 (아임포트)
- [ ] 구독 생성 로직
- [ ] 자동 갱신 처리
- [ ] 결제 내역 조회

### Phase 3: FCM 토큰 매핑 (2일)
- [ ] kiam.kr DB 연결 설정
- [ ] Gn_MMS_Number 조회 로직
- [ ] 휴대폰 등록 시 FCM 토큰 가져오기
- [ ] phone_numbers 테이블 저장
- [ ] FCM 토큰 재동기화 기능

### Phase 4: SMS 발송 통합 (3일)
- [ ] /send API FCM 푸시 통합
- [ ] kiam.kr Gn_MMS 테이블 연동
- [ ] FCM 푸시 전송 로직
- [ ] sms_queue 저장
- [ ] 발송 결과 콜백 처리

### Phase 5: UI/UX 개선 (2일)
- [ ] 대시보드 구현
- [ ] 휴대폰 관리 화면
- [ ] API 키 관리 화면
- [ ] 발송 내역 화면
- [ ] 통계 차트

### Phase 6: 테스트 & 배포 (2일)
- [ ] 전체 플로우 테스트
- [ ] Kaiba 연동 테스트
- [ ] 부하 테스트
- [ ] 문서화
- [ ] 프로덕션 배포

**총 예상 기간: 13일 (약 2주)**

---

## 📊 6. 데이터 흐름도

```
[ABC 사이트] 회원가입 인증
    ↓
    POST /api/v1/send
    {
        phone: "010-2356-5329",
        message: "인증번호: 123456"
    }
    Headers: X-API-Key: mysms_abc123xyz456
    ↓
[phone.kiam.kr API]
    ↓ 1. API 키 검증
    ↓ 2. 발신번호 조회 (FCM 토큰 포함)
    ↓    phone_numbers 테이블
    ↓    - phone: 010-5564-6400
    ↓    - fcm_token: eXyZ1234...abc
    ↓
    ↓ 3. kiam.kr DB 저장
    ↓    INSERT INTO Gn_MMS
    ↓    → gn_mms_idx: 12345
    ↓
    ↓ 4. FCM 푸시 전송
    ↓    FCM Server (Google)
    ↓    payload: {
    ↓      type: 'sms',
    ↓      gn_mms_idx: 12345,
    ↓      message: '...',
    ↓      receiver: '010-2356-5329'
    ↓    }
    ↓
    ↓ 5. 로그 저장
    ↓    - sms_queue
    ↓    - sms_logs
    ↓    - Gn_MMS_PUSH
    ↓
[폰 앱] (010-5564-6400)
    ↓ FCM 푸시 수신
    ↓ 
    ↓ 1. gn_mms_idx로 서버에서 상세 조회
    ↓    GET kiam.kr/omm/get_message.php?idx=12345
    ↓
    ↓ 2. SmsManager.sendTextMessage()
    ↓    발신: 010-5564-6400
    ↓    수신: 010-2356-5329
    ↓    내용: "인증번호: 123456"
    ↓
    ↓ 3. 통신사 네트워크
    ↓
[수신자 휴대폰] (010-2356-5329)
    ✅ SMS 수신
    ↓
    ↓ 4. 결과 업데이트
    ↓    POST kiam.kr/omm/update_result.php
    ↓    {idx: 12345, result: 0}
    ↓
[kiam.kr DB]
    UPDATE Gn_MMS SET result=0, up_date=NOW()
    ↓
[phone.kiam.kr 콜백] (선택)
    POST abc_site.com/sms/callback
    {
        request_id: "req_abc123",
        status: "delivered",
        delivered_at: "2026-01-07T15:31:00Z"
    }
```

---

## 🔒 7. 보안 고려사항

### 7.1 API 키 보안
```php
// API 키 검증
- HTTPS 필수
- API Secret 함께 검증
- IP 화이트리스트 체크
- Rate Limiting (분당 100회)
```

### 7.2 FCM 토큰 보안
```php
// FCM 토큰 암호화 저장
$encryptedToken = openssl_encrypt(
    $fcmToken,
    'AES-256-CBC',
    env('FCM_ENCRYPTION_KEY'),
    0,
    $iv
);
```

### 7.3 kiam.kr DB 접근
```php
// 읽기 전용 계정 사용
$kiamConn = new mysqli(
    'localhost',
    'phone_readonly',  // 읽기 전용 사용자
    'secure_password',
    'kiam'
);

// Gn_MMS_Number만 접근
GRANT SELECT ON kiam.Gn_MMS_Number TO 'phone_readonly'@'localhost';
```

---

## 📝 8. API 문서 (Swagger)

```yaml
openapi: 3.0.0
info:
  title: phone.kiam.kr API
  version: 2.0.0
  description: FCM 기반 SMS 발송 플랫폼

paths:
  /api/v1/send:
    post:
      summary: SMS 발송
      security:
        - ApiKey: []
      requestBody:
        content:
          application/json:
            schema:
              type: object
              required:
                - phone
                - message
              properties:
                phone:
                  type: string
                  example: "010-2356-5329"
                message:
                  type: string
                  example: "[Web발신] 인증번호: 123456"
                sender_phone:
                  type: string
                  example: "010-5564-6400"
      responses:
        '200':
          description: 발송 성공
          content:
            application/json:
              schema:
                $ref: '#/components/schemas/SendResponse'

components:
  securitySchemes:
    ApiKey:
      type: apiKey
      in: header
      name: X-API-Key
  
  schemas:
    SendResponse:
      type: object
      properties:
        success:
          type: boolean
        request_id:
          type: string
        status:
          type: string
        message:
          type: string
```

---

## 🎯 9. 다음 단계

1. **설계서 리뷰**
   - [ ] 고객사 요구사항 확인
   - [ ] 기술팀 검토
   - [ ] 보안팀 검토

2. **개발 착수**
   - [ ] Phase 1 시작 (DB 스키마)
   - [ ] 개발 환경 구축
   - [ ] Git 브랜치 생성

3. **문서화**
   - [ ] API 문서 작성
   - [ ] 사용자 가이드 작성
   - [ ] 관리자 매뉴얼 작성

---

**작성자**: Ari (AI Developer)  
**작성일**: 2026-01-07  
**버전**: 2.0  
**상태**: 설계 완료 - 개발 대기
