# K-AIBA 결제관리 및 정산관리 기획서

## 📅 작성일
- 2026-01-04

---

## 📋 목차

1. [개요](#개요)
2. [시스템 구조](#시스템-구조)
3. [결제 관리](#결제-관리)
4. [정산 관리](#정산-관리)
5. [데이터베이스 설계](#데이터베이스-설계)
6. [API 명세](#api-명세)
7. [UI/UX 설계](#uiux-설계)
8. [보안 및 준수사항](#보안-및-준수사항)
9. [구현 로드맵](#구현-로드맵)

---

## 개요

### 목적
K-AIBA 플랫폼의 핀매칭 서비스에 대한 결제 및 정산 시스템 구축

### 주요 기능
- **결제 관리**: 사용자 결제 처리, 내역 조회, 환불 관리
- **정산 관리**: 매출 집계, 정산 처리, 수수료 계산, 세금 관리

### 대상 사용자
- **기업 회원**: 핀매칭 서비스 이용 (월 구독 또는 건당 결제)
- **관리자**: 결제 및 정산 모니터링, 승인/거부, 정산 처리

---

## 시스템 구조

### 전체 플로우

```
[기업 회원]
    ↓ 핀매칭 신청
[핀매칭 서비스]
    ↓ 결제 요청
[결제 게이트웨이]
    ├─ 토스페이먼츠 (추천)
    ├─ 나이스페이
    └─ KG이니시스
    ↓ 결제 완료
[결제 내역 저장]
    ↓
[서비스 활성화]
    ↓ 매칭 진행
[매칭 완료]
    ↓
[정산 대기]
    ↓ 관리자 승인
[정산 완료]
```

---

## 결제 관리

### 1. 결제 방식

#### A. 월 구독 (Subscription)
- **가격**: 월 99,000원 (VAT 별도)
- **혜택**: 
  - 무제한 정책 매칭
  - 우선 알림
  - 전담 컨설턴트 배정
- **결제 주기**: 매월 자동 결제
- **해지**: 언제든지 가능 (익월부터 적용)

#### B. 건당 결제 (Pay-as-you-go)
- **가격**: 건당 9,900원 (VAT 별도)
- **혜택**: 
  - 1회 정책 매칭
  - 매칭 결과 리포트
- **유효기간**: 결제 후 90일

#### C. 크레딧 충전 (Prepaid)
- **10건 패키지**: 89,000원 (10% 할인)
- **30건 패키지**: 237,000원 (20% 할인)
- **50건 패키지**: 349,000원 (30% 할인)
- **유효기간**: 충전 후 1년

### 2. 결제 수단

#### 지원 결제 수단
```
✅ 신용카드 (국내/해외)
✅ 체크카드
✅ 계좌이체
✅ 가상계좌
✅ 간편결제 (카카오페이, 네이버페이, 토스)
✅ 법인카드
❌ 휴대폰 결제 (정책상 제외)
```

### 3. 결제 프로세스

#### Step 1: 결제 요청
```
[사용자] → [서비스 선택] → [결제 정보 입력] → [결제 요청]
```

**필수 정보**:
- 결제 금액
- 결제 수단
- 구매자 정보 (이름, 이메일, 전화번호)
- 사업자 정보 (사업자번호, 상호명)

#### Step 2: 결제 처리
```php
// 토스페이먼츠 예시
POST https://api.tosspayments.com/v1/payments
{
    "amount": 108900,  // VAT 포함
    "orderId": "ORDER-2026010400001",
    "orderName": "핀매칭 월 구독",
    "customerName": "홍길동",
    "customerEmail": "hong@example.com"
}
```

#### Step 3: 결제 승인
```
[결제 게이트웨이] → [승인 결과] → [DB 저장] → [서비스 활성화]
```

#### Step 4: 결제 완료
```
[영수증 발행] → [이메일 발송] → [마이페이지 업데이트]
```

### 4. 환불 정책

#### 전액 환불
- **조건**: 서비스 미사용 시 (7일 이내)
- **처리 기간**: 신청 후 3-5 영업일
- **방법**: 원결제 수단으로 환불

#### 부분 환불
- **조건**: 월 구독 중도 해지 (일할 계산)
- **계산식**: `환불액 = 결제액 × (남은 일수 / 전체 일수)`
- **처리 기간**: 신청 후 3-5 영업일

#### 환불 불가
- **조건**: 
  - 서비스 이용 완료 (매칭 결과 확인 후)
  - 유효기간 만료 후
  - 환불 신청 기한(7일) 초과

### 5. 관리자 기능

#### A. 결제 내역 조회
- **URL**: `/admin/payments`
- **기능**:
  - 전체 결제 내역 목록
  - 필터링 (날짜, 상태, 결제 수단, 사용자)
  - 검색 (주문번호, 사용자명, 이메일)
  - 엑셀 다운로드

#### B. 결제 상세
- **URL**: `/admin/payments/{id}`
- **표시 정보**:
  - 주문 정보 (주문번호, 일시, 금액)
  - 구매자 정보 (이름, 이메일, 전화번호)
  - 결제 정보 (결제 수단, 카드사, 승인번호)
  - 서비스 정보 (상품명, 수량, 기간)
  - 상태 (대기, 완료, 취소, 환불)

#### C. 환불 처리
- **URL**: `/admin/payments/{id}/refund`
- **기능**:
  - 환불 사유 입력
  - 환불 금액 계산 (전액/부분)
  - 환불 승인/거부
  - 환불 내역 저장

---

## 정산 관리

### 1. 정산 주기

#### 월간 정산
- **마감일**: 매월 말일
- **정산일**: 익월 10일
- **지급일**: 익월 15일

#### 정산 대상 기간
```
예: 2026년 1월 1일 ~ 1월 31일 결제 건
→ 2월 10일 정산 완료
→ 2월 15일 지급 (사업자의 경우)
```

### 2. 정산 구조

#### A. 매출 구성
```
총 결제액 (Gross Revenue)
├─ 순 매출 (Net Revenue)
│   └─ 총 결제액 - VAT - 수수료
├─ VAT (부가가치세) 10%
└─ 플랫폼 수수료 (Platform Fee)
    ├─ 월 구독: 20%
    ├─ 건당 결제: 30%
    └─ 크레딧 충전: 15%
```

#### B. 정산 예시

##### 월 구독 (99,000원)
```
총 결제액:    108,900원 (VAT 포함)
VAT:           9,900원 (10%)
순 매출:      99,000원
플랫폼 수수료: 19,800원 (20%)
정산액:       79,200원
```

##### 건당 결제 (9,900원)
```
총 결제액:    10,890원 (VAT 포함)
VAT:            990원 (10%)
순 매출:       9,900원
플랫폼 수수료:  2,970원 (30%)
정산액:        6,930원
```

### 3. 정산 프로세스

#### Step 1: 정산 대상 집계
```sql
-- 월간 결제 건 집계
SELECT 
    DATE_FORMAT(payment_date, '%Y-%m') as month,
    COUNT(*) as payment_count,
    SUM(amount) as total_amount,
    SUM(vat) as total_vat,
    SUM(fee) as total_fee,
    SUM(settlement_amount) as total_settlement
FROM payments
WHERE status = 'completed'
  AND payment_date >= '2026-01-01'
  AND payment_date < '2026-02-01'
GROUP BY month;
```

#### Step 2: 정산서 생성
```
[정산 데이터] → [정산서 생성] → [PDF 출력] → [이메일 발송]
```

**정산서 포함 내역**:
- 정산 기간
- 총 결제 건수
- 총 결제액
- VAT 합계
- 수수료 합계
- 정산 금액
- 거래 상세 내역

#### Step 3: 정산 승인
```
[관리자 검토] → [승인/거부] → [승인 시 지급 처리]
```

#### Step 4: 지급 처리
```
[지급 정보 확인] → [은행 송금] → [지급 완료] → [영수증 발행]
```

### 4. 관리자 기능

#### A. 정산 대시보드
- **URL**: `/admin/settlements/dashboard`
- **표시 정보**:
  - 이번 달 매출
  - 지난 달 매출
  - 증감률 (%)
  - 정산 대기 건수
  - 정산 완료 건수
  - 평균 정산 금액

#### B. 정산 내역
- **URL**: `/admin/settlements`
- **기능**:
  - 월별 정산 내역
  - 필터링 (연도, 월, 상태)
  - 정산서 다운로드 (PDF, Excel)
  - 상세 거래 내역

#### C. 정산 상세
- **URL**: `/admin/settlements/{id}`
- **표시 정보**:
  - 정산 기간
  - 총 결제 건수
  - 총 결제액
  - VAT 합계
  - 수수료 합계
  - 정산 금액
  - 거래 내역 (페이지네이션)
  - 승인 상태

#### D. 정산 승인/거부
- **URL**: `/admin/settlements/{id}/approve`
- **기능**:
  - 정산 내역 검토
  - 승인 사유 입력
  - 승인/거부 처리
  - 이메일 알림

---

## 데이터베이스 설계

### 1. payments (결제 테이블)

```sql
CREATE TABLE payments (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    
    -- 주문 정보
    order_id VARCHAR(50) UNIQUE NOT NULL COMMENT '주문번호',
    order_name VARCHAR(200) NOT NULL COMMENT '주문명',
    
    -- 결제 정보
    payment_key VARCHAR(200) UNIQUE COMMENT '결제 고유키 (PG사)',
    payment_method ENUM('card', 'transfer', 'virtual_account', 'easy_pay') NOT NULL,
    payment_provider VARCHAR(50) COMMENT 'PG사 (tosspayments, nicepay, etc)',
    
    -- 금액 정보
    amount INT UNSIGNED NOT NULL COMMENT '총 결제액 (VAT 포함)',
    vat INT UNSIGNED NOT NULL COMMENT 'VAT',
    net_amount INT UNSIGNED NOT NULL COMMENT '순 매출 (VAT 제외)',
    fee INT UNSIGNED NOT NULL COMMENT '플랫폼 수수료',
    settlement_amount INT UNSIGNED NOT NULL COMMENT '정산 금액',
    
    -- 구매자 정보
    user_id BIGINT UNSIGNED NOT NULL,
    customer_name VARCHAR(100) NOT NULL,
    customer_email VARCHAR(255) NOT NULL,
    customer_phone VARCHAR(20),
    
    -- 사업자 정보 (법인의 경우)
    business_number VARCHAR(20) COMMENT '사업자번호',
    business_name VARCHAR(200) COMMENT '상호명',
    
    -- 상태 관리
    status ENUM('pending', 'completed', 'failed', 'cancelled', 'refunded') DEFAULT 'pending',
    
    -- 결제 상세
    card_company VARCHAR(50) COMMENT '카드사',
    card_number VARCHAR(20) COMMENT '카드번호 (마스킹)',
    approval_number VARCHAR(50) COMMENT '승인번호',
    
    -- 환불 정보
    refund_status ENUM('none', 'partial', 'full') DEFAULT 'none',
    refund_amount INT UNSIGNED DEFAULT 0,
    refund_reason TEXT,
    refunded_at DATETIME,
    
    -- 정산 정보
    settlement_id BIGINT UNSIGNED COMMENT '정산 ID',
    settlement_status ENUM('waiting', 'completed') DEFAULT 'waiting',
    settled_at DATETIME,
    
    -- 타임스탬프
    payment_date DATETIME NOT NULL COMMENT '결제 일시',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_payment_date (payment_date),
    INDEX idx_settlement_status (settlement_status),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='결제 내역';
```

### 2. subscriptions (구독 테이블)

```sql
CREATE TABLE subscriptions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    
    -- 구독자 정보
    user_id BIGINT UNSIGNED NOT NULL,
    
    -- 구독 정보
    plan_type ENUM('monthly', 'yearly') NOT NULL,
    plan_name VARCHAR(100) NOT NULL,
    plan_price INT UNSIGNED NOT NULL,
    
    -- 결제 정보
    payment_method ENUM('card', 'transfer') NOT NULL,
    billing_key VARCHAR(200) COMMENT '자동결제 키',
    next_payment_date DATE,
    
    -- 상태
    status ENUM('active', 'paused', 'cancelled', 'expired') DEFAULT 'active',
    
    -- 기간
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    
    -- 취소 정보
    cancelled_at DATETIME,
    cancel_reason TEXT,
    
    -- 타임스탬프
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_next_payment_date (next_payment_date),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='구독 정보';
```

### 3. credits (크레딧 테이블)

```sql
CREATE TABLE credits (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    
    -- 사용자 정보
    user_id BIGINT UNSIGNED NOT NULL,
    
    -- 크레딧 정보
    total_credits INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '총 크레딧',
    used_credits INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '사용한 크레딧',
    remaining_credits INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '잔여 크레딧',
    
    -- 타임스탬프
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY uk_user_id (user_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='크레딧 정보';
```

### 4. credit_transactions (크레딧 거래 내역)

```sql
CREATE TABLE credit_transactions (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    
    -- 사용자 정보
    user_id BIGINT UNSIGNED NOT NULL,
    
    -- 거래 정보
    type ENUM('charge', 'use', 'refund', 'expire') NOT NULL,
    amount INT NOT NULL COMMENT '변동 크레딧 (+ 충전, - 사용)',
    balance INT UNSIGNED NOT NULL COMMENT '거래 후 잔액',
    
    -- 관련 정보
    payment_id BIGINT UNSIGNED COMMENT '결제 ID',
    pinmatching_id BIGINT UNSIGNED COMMENT '핀매칭 ID',
    
    -- 설명
    description TEXT,
    
    -- 유효기간
    expires_at DATE COMMENT '만료일',
    
    -- 타임스탬프
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_type (type),
    INDEX idx_created_at (created_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='크레딧 거래 내역';
```

### 5. settlements (정산 테이블)

```sql
CREATE TABLE settlements (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    
    -- 정산 기간
    settlement_year INT NOT NULL,
    settlement_month INT NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NOT NULL,
    
    -- 집계 정보
    payment_count INT UNSIGNED NOT NULL DEFAULT 0 COMMENT '결제 건수',
    total_amount BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '총 결제액',
    total_vat BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'VAT 합계',
    total_fee BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '수수료 합계',
    total_settlement BIGINT UNSIGNED NOT NULL DEFAULT 0 COMMENT '정산 금액',
    
    -- 상태
    status ENUM('pending', 'approved', 'rejected', 'paid') DEFAULT 'pending',
    
    -- 승인 정보
    approved_by BIGINT UNSIGNED COMMENT '승인자',
    approved_at DATETIME,
    approval_note TEXT,
    
    -- 지급 정보
    paid_at DATETIME,
    payment_method VARCHAR(50),
    transaction_id VARCHAR(100) COMMENT '거래 ID',
    
    -- 문서
    document_url VARCHAR(500) COMMENT '정산서 URL',
    
    -- 타임스탬프
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    UNIQUE KEY uk_year_month (settlement_year, settlement_month),
    INDEX idx_status (status),
    INDEX idx_approved_at (approved_at),
    FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='정산 내역';
```

### 6. invoices (영수증/세금계산서)

```sql
CREATE TABLE invoices (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    
    -- 결제 정보
    payment_id BIGINT UNSIGNED NOT NULL,
    
    -- 영수증 정보
    invoice_type ENUM('receipt', 'tax_invoice') NOT NULL,
    invoice_number VARCHAR(50) UNIQUE NOT NULL,
    
    -- 발행 정보
    issued_at DATETIME NOT NULL,
    issued_by BIGINT UNSIGNED,
    
    -- 사업자 정보 (세금계산서)
    supplier_business_number VARCHAR(20) COMMENT '공급자 사업자번호',
    supplier_business_name VARCHAR(200) COMMENT '공급자 상호',
    buyer_business_number VARCHAR(20) COMMENT '구매자 사업자번호',
    buyer_business_name VARCHAR(200) COMMENT '구매자 상호',
    
    -- 금액 정보
    supply_amount INT UNSIGNED NOT NULL COMMENT '공급가액',
    vat_amount INT UNSIGNED NOT NULL COMMENT 'VAT',
    total_amount INT UNSIGNED NOT NULL COMMENT '합계액',
    
    -- 문서
    document_url VARCHAR(500),
    
    -- 상태
    status ENUM('issued', 'cancelled') DEFAULT 'issued',
    cancelled_at DATETIME,
    cancel_reason TEXT,
    
    -- 타임스탬프
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_payment_id (payment_id),
    INDEX idx_invoice_number (invoice_number),
    FOREIGN KEY (payment_id) REFERENCES payments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COMMENT='영수증/세금계산서';
```

---

## API 명세

### 1. 결제 API

#### A. 결제 요청
```http
POST /api/payments
Content-Type: application/json
Authorization: Bearer {token}

{
    "product_type": "subscription",  // subscription, single, credits
    "plan": "monthly",                // monthly, yearly (구독의 경우)
    "quantity": 1,                    // 건수 (크레딧의 경우)
    "payment_method": "card",         // card, transfer, virtual_account
    "customer": {
        "name": "홍길동",
        "email": "hong@example.com",
        "phone": "010-1234-5678"
    },
    "business": {                     // 법인의 경우
        "number": "123-45-67890",
        "name": "(주)테스트"
    }
}
```

**응답**:
```json
{
    "success": true,
    "data": {
        "payment_id": 12345,
        "order_id": "ORDER-2026010400001",
        "amount": 108900,
        "checkout_url": "https://payment.tosspayments.com/..."
    }
}
```

#### B. 결제 승인
```http
POST /api/payments/{payment_id}/confirm
Content-Type: application/json

{
    "payment_key": "tviva20240104xxxxxxxx",
    "order_id": "ORDER-2026010400001",
    "amount": 108900
}
```

#### C. 결제 취소/환불
```http
POST /api/payments/{payment_id}/refund
Content-Type: application/json
Authorization: Bearer {token}

{
    "refund_type": "full",           // full, partial
    "refund_amount": 108900,          // 부분 환불 시 금액
    "reason": "단순 변심"
}
```

#### D. 결제 내역 조회
```http
GET /api/payments?page=1&limit=20&status=completed&start_date=2026-01-01&end_date=2026-01-31
Authorization: Bearer {token}
```

### 2. 구독 API

#### A. 구독 시작
```http
POST /api/subscriptions
Content-Type: application/json
Authorization: Bearer {token}

{
    "plan_type": "monthly",
    "payment_method": "card",
    "billing_key": "tviva20240104xxxxxxxx"
}
```

#### B. 구독 해지
```http
POST /api/subscriptions/{subscription_id}/cancel
Content-Type: application/json
Authorization: Bearer {token}

{
    "reason": "서비스 불만족",
    "immediate": false              // true: 즉시 해지, false: 기간 만료 시
}
```

### 3. 크레딧 API

#### A. 크레딧 충전
```http
POST /api/credits/charge
Content-Type: application/json
Authorization: Bearer {token}

{
    "package": "10",                 // 10, 30, 50
    "payment_method": "card"
}
```

#### B. 크레딧 사용
```http
POST /api/credits/use
Content-Type: application/json
Authorization: Bearer {token}

{
    "amount": 1,
    "pinmatching_id": 12345,
    "description": "정책 매칭 1건"
}
```

#### C. 크레딧 잔액 조회
```http
GET /api/credits/balance
Authorization: Bearer {token}
```

### 4. 정산 API (관리자)

#### A. 정산 목록
```http
GET /admin/api/settlements?year=2026&month=1&status=pending
Authorization: Bearer {admin_token}
```

#### B. 정산 생성
```http
POST /admin/api/settlements
Content-Type: application/json
Authorization: Bearer {admin_token}

{
    "year": 2026,
    "month": 1
}
```

#### C. 정산 승인
```http
POST /admin/api/settlements/{settlement_id}/approve
Content-Type: application/json
Authorization: Bearer {admin_token}

{
    "approval_note": "정산 승인 완료"
}
```

#### D. 정산 지급
```http
POST /admin/api/settlements/{settlement_id}/pay
Content-Type: application/json
Authorization: Bearer {admin_token}

{
    "payment_method": "bank_transfer",
    "transaction_id": "TXN-2026021500001"
}
```

---

## UI/UX 설계

### 1. 관리자 - 결제 관리

#### A. 결제 목록 페이지
**URL**: `/admin/payments`

**레이아웃**:
```
┌─────────────────────────────────────────────────────────┐
│ 💳 결제 관리                                              │
├─────────────────────────────────────────────────────────┤
│ [필터] 기간: [2026-01] 상태: [전체▼] 결제수단: [전체▼]   │
│ [검색] 주문번호/이름/이메일 [검색]                        │
│                                          [엑셀 다운로드]  │
├─────────────────────────────────────────────────────────┤
│ 📊 통계                                                   │
│ ┌─────────┬─────────┬─────────┬─────────┐              │
│ │ 총 결제 │ 완료    │ 환불    │ 취소    │              │
│ │ 1,234건 │ 1,100건 │ 34건    │ 100건   │              │
│ │₩ 123.4M │₩ 110.0M │₩ 3.4M  │₩ 10.0M │              │
│ └─────────┴─────────┴─────────┴─────────┘              │
├─────────────────────────────────────────────────────────┤
│ 📋 결제 내역                                              │
│ ┌───┬────────┬────────┬────────┬───────┬──────┬──────┐ │
│ │No │ 일시    │ 주문번호│ 구매자  │ 금액   │ 상태  │ 관리 │ │
│ ├───┼────────┼────────┼────────┼───────┼──────┼──────┤ │
│ │ 1 │01-04   │ORDER-01│ 홍길동  │₩99,000│ 완료  │ 상세 │ │
│ │   │10:23   │        │        │       │       │ 환불 │ │
│ ├───┼────────┼────────┼────────┼───────┼──────┼──────┤ │
│ │ 2 │01-04   │ORDER-02│ 김철수  │₩9,900 │ 완료  │ 상세 │ │
│ │   │09:15   │        │        │       │       │      │ │
│ └───┴────────┴────────┴────────┴───────┴──────┴──────┘ │
│                                      [◀] 1 2 3 ... [▶]  │
└─────────────────────────────────────────────────────────┘
```

#### B. 결제 상세 페이지
**URL**: `/admin/payments/{id}`

**레이아웃**:
```
┌─────────────────────────────────────────────────────────┐
│ 💳 결제 상세                               [◀ 목록으로]   │
├─────────────────────────────────────────────────────────┤
│ 📋 주문 정보                                              │
│ 주문번호: ORDER-2026010400001                            │
│ 주문일시: 2026-01-04 10:23:45                            │
│ 주문상태: 완료 ✅                                          │
├─────────────────────────────────────────────────────────┤
│ 👤 구매자 정보                                            │
│ 이름: 홍길동                                              │
│ 이메일: hong@example.com                                 │
│ 전화: 010-1234-5678                                       │
│ 사업자번호: 123-45-67890                                  │
│ 상호명: (주)테스트                                         │
├─────────────────────────────────────────────────────────┤
│ 💰 결제 정보                                              │
│ 결제수단: 신용카드 (토스페이먼츠)                          │
│ 카드사: 신한카드                                           │
│ 카드번호: 1234-56**-****-7890                            │
│ 승인번호: 12345678                                        │
│                                                          │
│ 총 결제액: ₩108,900                                       │
│ - 공급가액: ₩99,000                                       │
│ - VAT: ₩9,900                                            │
│ - 수수료: ₩19,800                                         │
│ 정산금액: ₩79,200                                         │
├─────────────────────────────────────────────────────────┤
│ 📦 상품 정보                                              │
│ 상품명: 핀매칭 월 구독                                     │
│ 수량: 1                                                   │
│ 기간: 2026-01-04 ~ 2026-02-03                            │
├─────────────────────────────────────────────────────────┤
│ [환불 처리]                                               │
└─────────────────────────────────────────────────────────┘
```

### 2. 관리자 - 정산 관리

#### A. 정산 대시보드
**URL**: `/admin/settlements/dashboard`

**레이아웃**:
```
┌─────────────────────────────────────────────────────────┐
│ 📊 정산 대시보드                                          │
├─────────────────────────────────────────────────────────┤
│ 📈 이번 달 실적 (2026년 1월)                              │
│ ┌──────────────┬──────────────┬──────────────┐         │
│ │ 총 매출      │ 정산 예정액  │ 수수료       │         │
│ │ ₩123,400,000 │ ₩98,720,000  │ ₩24,680,000  │         │
│ │ ▲ 12.5%      │ ▲ 11.2%      │ ▲ 15.3%      │         │
│ └──────────────┴──────────────┴──────────────┘         │
├─────────────────────────────────────────────────────────┤
│ 📊 월별 매출 추이                                         │
│ ┌───────────────────────────────────────────────┐       │
│ │  120M ┤                                    ●  │       │
│ │  100M ┤                          ●    ●      │       │
│ │   80M ┤                ●    ●               │       │
│ │   60M ┤          ●                          │       │
│ │   40M ┤    ●                                │       │
│ │       └────┬────┬────┬────┬────┬────┬───   │       │
│ │           Sep  Oct  Nov  Dec  Jan  Feb      │       │
│ └───────────────────────────────────────────────┘       │
├─────────────────────────────────────────────────────────┤
│ 🔔 정산 알림                                              │
│ • 2026년 1월 정산 대기 중 (마감: 2026-02-10)              │
│ • 정산 승인 대기: 1건                                     │
│ • 지급 예정: 2026-02-15                                   │
└─────────────────────────────────────────────────────────┘
```

#### B. 정산 목록 페이지
**URL**: `/admin/settlements`

**레이아웃**:
```
┌─────────────────────────────────────────────────────────┐
│ 💰 정산 관리                                              │
├─────────────────────────────────────────────────────────┤
│ [필터] 연도: [2026▼] 월: [전체▼] 상태: [전체▼]           │
│                                      [정산서 생성]        │
├─────────────────────────────────────────────────────────┤
│ 📋 정산 내역                                              │
│ ┌────┬────────┬──────┬──────┬──────┬────────┬──────┐  │
│ │No  │ 기간    │ 건수  │ 매출  │ 정산액│ 상태    │ 관리 │  │
│ ├────┼────────┼──────┼──────┼──────┼────────┼──────┤  │
│ │ 1  │2026-01 │1,234 │₩123M │₩98M  │ 승인완료│ 상세 │  │
│ │    │        │      │      │      │         │ 지급 │  │
│ ├────┼────────┼──────┼──────┼──────┼────────┼──────┤  │
│ │ 2  │2025-12 │1,100 │₩110M │₩88M  │ 지급완료│ 상세 │  │
│ │    │        │      │      │      │         │ 영수증│  │
│ └────┴────────┴──────┴──────┴──────┴────────┴──────┘  │
│                                      [◀] 1 2 3 ... [▶]  │
└─────────────────────────────────────────────────────────┘
```

#### C. 정산 상세 페이지
**URL**: `/admin/settlements/{id}`

**레이아웃**:
```
┌─────────────────────────────────────────────────────────┐
│ 💰 정산 상세 - 2026년 1월                   [◀ 목록으로] │
├─────────────────────────────────────────────────────────┤
│ 📋 정산 정보                                              │
│ 정산 기간: 2026-01-01 ~ 2026-01-31                       │
│ 정산 상태: 승인 대기 ⏳                                    │
│ 생성일시: 2026-02-01 00:05:23                            │
├─────────────────────────────────────────────────────────┤
│ 💰 정산 금액                                              │
│ ┌────────────────┬────────────────┐                     │
│ │ 총 결제액      │ ₩123,400,000   │                     │
│ │ - VAT         │ ₩ 11,218,182   │                     │
│ │ - 수수료       │ ₩ 24,680,000   │                     │
│ │ 정산 금액      │ ₩ 98,720,000   │                     │
│ └────────────────┴────────────────┘                     │
├─────────────────────────────────────────────────────────┤
│ 📊 결제 건수 (1,234건)                                    │
│ • 월 구독: 800건 (₩79,200,000)                           │
│ • 건당 결제: 350건 (₩34,650,000)                         │
│ • 크레딧 충전: 84건 (₩9,550,000)                         │
├─────────────────────────────────────────────────────────┤
│ 📄 정산서                                                 │
│ [정산서 다운로드 (PDF)] [거래 내역 (Excel)]               │
├─────────────────────────────────────────────────────────┤
│ 📋 거래 상세 내역                                         │
│ ┌───┬─────────┬────────┬───────┬──────┬────────┐       │
│ │No │ 일시     │ 주문번호│ 금액   │ 수수료│ 정산액 │       │
│ ├───┼─────────┼────────┼───────┼──────┼────────┤       │
│ │ 1 │01-04    │ORDER-01│₩99,000│₩19,800│₩79,200│       │
│ │ 2 │01-04    │ORDER-02│₩9,900 │₩2,970 │₩6,930 │       │
│ └───┴─────────┴────────┴───────┴──────┴────────┘       │
│                                      [◀] 1 2 3 ... [▶]  │
├─────────────────────────────────────────────────────────┤
│ [승인] [거부]                                             │
└─────────────────────────────────────────────────────────┘
```

### 3. 사용자 - 결제/구독 페이지

#### A. 요금제 선택
**URL**: `/pricing`

**레이아웃**:
```
┌─────────────────────────────────────────────────────────┐
│ 💳 핀매칭 서비스 요금제                                    │
├─────────────────────────────────────────────────────────┤
│ ┌──────────┬──────────┬──────────┬──────────┐         │
│ │  무료     │  건당     │  월구독   │  크레딧  │         │
│ │  Free    │  Basic   │  Pro     │  Prepaid │         │
│ ├──────────┼──────────┼──────────┼──────────┤         │
│ │ ₩0       │ ₩9,900   │ ₩99,000  │ 할인가격  │         │
│ │          │ /건      │ /월      │          │         │
│ ├──────────┼──────────┼──────────┼──────────┤         │
│ │✓ 월 1회  │✓ 제한없음│✓ 무제한   │✓ 대량구매 │         │
│ │✓ 기본매칭│✓ 상세리포트│✓ 우선알림│✓ 유효기간1년│       │
│ │          │          │✓ 컨설턴트 │✓ 10~30%할인│        │
│ ├──────────┼──────────┼──────────┼──────────┤         │
│ │[무료시작]│[구매하기]│[시작하기]│[충전하기]│         │
│ └──────────┴──────────┴──────────┴──────────┘         │
└─────────────────────────────────────────────────────────┘
```

#### B. 결제 페이지
**URL**: `/payment/checkout`

**레이아웃**:
```
┌─────────────────────────────────────────────────────────┐
│ 💳 결제하기                                               │
├─────────────────────────────────────────────────────────┤
│ 📦 주문 정보                                              │
│ 상품: 핀매칭 월 구독                                      │
│ 금액: ₩99,000                                            │
│ VAT: ₩9,900                                              │
│ 합계: ₩108,900                                           │
├─────────────────────────────────────────────────────────┤
│ 💳 결제 수단                                              │
│ ○ 신용/체크카드                                           │
│ ○ 계좌이체                                                │
│ ○ 가상계좌                                                │
│ ○ 간편결제 (카카오페이/네이버페이/토스)                    │
├─────────────────────────────────────────────────────────┤
│ 👤 구매자 정보                                            │
│ 이름: [홍길동]                                            │
│ 이메일: [hong@example.com]                               │
│ 전화: [010-1234-5678]                                     │
│                                                          │
│ □ 사업자 결제 (세금계산서 발행)                            │
│   사업자번호: [___-__-_____]                             │
│   상호명: [________________]                             │
├─────────────────────────────────────────────────────────┤
│ □ 개인정보 수집 및 이용 동의 (필수)                        │
│ □ 결제대행 서비스 이용약관 동의 (필수)                     │
├─────────────────────────────────────────────────────────┤
│                     [₩108,900 결제하기]                  │
└─────────────────────────────────────────────────────────┘
```

---

## 보안 및 준수사항

### 1. PCI-DSS 준수
```
✅ 카드 정보 비저장 (토큰화)
✅ SSL/TLS 암호화 통신
✅ 접근 제어 및 로깅
✅ 정기 보안 점검
```

### 2. 개인정보보호법
```
✅ 최소 정보 수집
✅ 암호화 저장
✅ 파기 정책 (5년 후 자동 삭제)
✅ 동의 획득
```

### 3. 전자금융거래법
```
✅ 거래 내역 보관 (5년)
✅ 영수증 발행
✅ 환불 정책 명시
✅ 분쟁 해결 절차
```

---

## 구현 로드맵

### Phase 1: 기본 결제 (1-2주)
- [ ] 데이터베이스 테이블 생성
- [ ] 토스페이먼츠 연동
- [ ] 결제 요청/승인 API
- [ ] 결제 내역 저장
- [ ] 관리자 결제 목록/상세 페이지

### Phase 2: 구독 관리 (1주)
- [ ] 구독 테이블 및 로직
- [ ] 자동 결제 (billing key)
- [ ] 구독 해지/갱신
- [ ] 사용자 구독 페이지

### Phase 3: 환불 관리 (1주)
- [ ] 환불 API
- [ ] 환불 정책 로직 (전액/부분)
- [ ] 관리자 환불 승인 페이지
- [ ] 환불 내역 조회

### Phase 4: 정산 관리 (1-2주)
- [ ] 정산 테이블 및 집계 로직
- [ ] 정산서 생성 (PDF)
- [ ] 정산 승인/지급 프로세스
- [ ] 관리자 정산 대시보드

### Phase 5: 크레딧 시스템 (1주)
- [ ] 크레딧 테이블
- [ ] 충전/사용/환불 로직
- [ ] 만료 처리 (크론)
- [ ] 사용자 크레딧 페이지

### Phase 6: 영수증/세금계산서 (1주)
- [ ] 영수증 발행
- [ ] 세금계산서 발행
- [ ] PDF 생성
- [ ] 이메일 발송

### Phase 7: 통계 및 리포트 (1주)
- [ ] 매출 통계
- [ ] 정산 리포트
- [ ] 대시보드 차트
- [ ] 엑셀 내보내기

### Phase 8: 테스트 및 배포 (1주)
- [ ] 단위 테스트
- [ ] 통합 테스트
- [ ] 부하 테스트
- [ ] 프로덕션 배포

---

## 예상 일정

| Phase | 기간 | 시작일 | 종료일 |
|-------|------|--------|--------|
| Phase 1 | 2주 | 2026-01-06 | 2026-01-19 |
| Phase 2 | 1주 | 2026-01-20 | 2026-01-26 |
| Phase 3 | 1주 | 2026-01-27 | 2026-02-02 |
| Phase 4 | 2주 | 2026-02-03 | 2026-02-16 |
| Phase 5 | 1주 | 2026-02-17 | 2026-02-23 |
| Phase 6 | 1주 | 2026-02-24 | 2026-03-02 |
| Phase 7 | 1주 | 2026-03-03 | 2026-03-09 |
| Phase 8 | 1주 | 2026-03-10 | 2026-03-16 |
| **총계** | **10주** | - | **2026-03-16** |

---

## 비용 예상

### 초기 구축 비용
- 개발 인력: 2명 × 10주 = 20 Man-week
- PG사 가입비: ₩300,000 (일회성)
- 보안 인증: ₩1,000,000 (연간)

### 운영 비용
- PG 수수료: 3.3% ~ 3.5%
- 서버 비용: ₩100,000/월
- 유지보수: ₩500,000/월

---

## 참고 자료

### PG사 문서
- [토스페이먼츠 API](https://docs.tosspayments.com/)
- [나이스페이 API](https://developers.nicepay.co.kr/)
- [KG이니시스 API](https://manual.inicis.com/)

### 법규
- [전자금융거래법](https://www.law.go.kr/)
- [개인정보보호법](https://www.privacy.go.kr/)
- [PCI-DSS](https://www.pcisecuritystandards.org/)

---

**작성일**: 2026-01-04  
**작성자**: AI Assistant  
**버전**: 1.0
