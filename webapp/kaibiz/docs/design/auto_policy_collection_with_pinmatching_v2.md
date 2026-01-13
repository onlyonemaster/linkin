# 자동 정책사업 수집 및 AI 핀매칭 시스템 설계서 (v2.0)

**작성일**: 2026-01-03  
**작성자**: 아리 (AI Developer)  
**버전**: 2.0 (AI 핀매칭 기능 추가)  
**프로젝트**: K-AIBA 플랫폼 - 자동 수집 + 지능형 매칭 통합 시스템

---

## 📋 목차

1. [시스템 개요](#시스템-개요)
2. [AI 핀매칭 기능 상세](#ai-핀매칭-기능-상세)
3. [신청 유형 구분](#신청-유형-구분)
4. [데이터베이스 설계](#데이터베이스-설계)
5. [AI 매칭 알고리즘](#ai-매칭-알고리즘)
6. [SMS 알림 시스템](#sms-알림-시스템)
7. [관리자 페이지 설계](#관리자-페이지-설계)
8. [사용자 페이지 설계](#사용자-페이지-설계)
9. [유료 전환 전략](#유료-전환-전략)
10. [구현 로드맵](#구현-로드맵)

---

## 🎯 시스템 개요

### 비전
**"AI가 자동으로 정책을 수집하고, 기업에 맞춤형으로 매칭하여 알려주는 지능형 플랫폼"**

### 확장된 목표
1. ✅ **자동 수집**: AI가 매일 정책사업을 자동으로 수집
2. ✅ **지능형 분류**: AI가 정책을 분석하고 분류
3. ✅ **자동 정리**: 기간 경과 정책은 자동으로 아카이브
4. ✅ **스마트 매칭**: 기업 프로필과 정책을 AI가 자동 매칭
5. ✅ **실시간 알림**: 매칭된 정책을 SMS로 즉시 알림
6. ✅ **이중 신청**: 상담/컨설팅 + AI 핀매칭 서비스 제공

### 전체 워크플로우
```
┌─────────────────────────────────────────────────────────────────┐
│                      자동 정책사업 수집                           │
│                  (AI가 매일 크롤링 + 분석)                        │
└──────────────────────┬──────────────────────────────────────────┘
                       ↓
┌─────────────────────────────────────────────────────────────────┐
│                     정책 분류 및 게시                            │
│          (활성 정책 / 만료 정책 자동 분류)                       │
└──────────┬────────────────────────────┬─────────────────────────┘
           ↓                            ↓
    [활성 정책 목록]              [지난 정책 목록]
    - 신청 가능                   - 참고용
    - 필터/검색                   - 통계 분석
           ↓
┌─────────────────────────────────────────────────────────────────┐
│                     사용자 신청 (2가지)                          │
├─────────────────────────┬───────────────────────────────────────┤
│   1. 상담/컨설팅 신청    │        2. AI 핀매칭 신청             │
│   - 개별 정책 선택       │        - 회사 프로필 등록            │
│   - 신청서 작성          │        - 관심사 체크박스             │
│   - 관리자 상담          │        - 자동 매칭 시작              │
└─────────────────────────┴───────────────────────────────────────┘
                                      ↓
                         ┌────────────────────────┐
                         │   AI 자동 매칭 (매일)   │
                         │  - 정책 vs 회사 프로필  │
                         │  - 매칭도 점수 계산     │
                         │  - 높은 점수만 알림     │
                         └────────────────────────┘
                                      ↓
                         ┌────────────────────────┐
                         │   SMS 자동 발송        │
                         │  "OO님, 맞춤 정책 발견!" │
                         │  + 상세 링크 포함       │
                         └────────────────────────┘
```

---

## 🎯 AI 핀매칭 기능 상세

### 핀매칭이란?
**"Pin Matching"** = 기업을 정책사업에 **고정(Pin)** 하여, AI가 자동으로 맞는 정책을 찾아서 알려주는 서비스

### 핀매칭의 장점
```
기존 방식:
  ❌ 사용자가 직접 정책을 검색해야 함
  ❌ 새로운 정책을 놓칠 수 있음
  ❌ 매일 확인해야 하는 번거로움

AI 핀매칭:
  ✅ AI가 자동으로 맞는 정책을 찾음
  ✅ 새 정책이 나오면 즉시 알림
  ✅ SMS로 편리하게 받음
  ✅ 매칭도 점수로 정확성 보장
```

### 핀매칭 프로세스

#### 1단계: 회사 프로필 등록
```
사용자 입력 항목:
  - 기본 정보
    • 회사명
    • 사업자등록번호
    • 대표자명
    • 연락처 (SMS 수신)
    • 이메일
    
  - 회사 정보
    • 업종 (복수 선택 가능)
    • 기업 규모 (예비창업자/초기/중소/중견)
    • 설립일
    • 직원 수
    • 매출 규모
    
  - 관심 분야 (체크박스)
    ☐ R&D 지원
    ☐ 창업 지원
    ☐ 인력 양성
    ☐ 멘토링/컨설팅
    ☐ 글로벌 진출
    ☐ 시설/공간 지원
    ☐ 투자 유치
    ☐ 판로 개척
    
  - 기술 분야
    ☐ 인공지능/머신러닝
    ☐ 빅데이터
    ☐ 클라우드
    ☐ IoT
    ☐ 블록체인
    ☐ 로봇
    ☐ AR/VR
    
  - 예산 규모
    ☐ 1천만원 미만
    ☐ 1천만원~5천만원
    ☐ 5천만원~1억
    ☐ 1억~5억
    ☐ 5억 이상
    
  - 추가 정보
    • 회사 소개 (300자)
    • 주요 제품/서비스
    • 향후 계획
```

#### 2단계: AI 자동 매칭 (매일 실행)
```python
매칭 알고리즘:

1. 모든 활성 정책 조회
2. 각 핀매칭 신청자에 대해:
   for each 정책:
     매칭도 = AI_매칭_분석(정책, 회사프로필)
     
     if 매칭도 >= 80점:
       매칭 결과 저장
       SMS 발송 대기열 추가

3. SMS 일괄 발송

매칭도 계산:
  - 업종 일치: 30점
  - 관심 분야 일치: 30점
  - 기술 분야 일치: 20점
  - 예산 규모 적합: 10점
  - 기업 규모 적합: 10점
  ─────────────────
  총점: 100점
```

#### 3단계: SMS 알림 발송
```
SMS 메시지 형식:

[K-AIBA 맞춤 정책 알림]

🎯 OO 대표님께 딱 맞는 정책사업을 찾았습니다!

📋 사업명: AI 스타트업 육성 프로그램
🏢 기관: 중소벤처기업부
💰 지원: 최대 5천만원
📅 마감: 2026-02-28 (D-56)

✨ 매칭도: 95점
⭐ 추천 이유:
- 귀사의 AI 기술과 완벽히 일치
- 초기 스타트업 대상
- 예산 범위 적합

🔗 자세히 보기: https://kaibiz.kr/p/1234

* 무료 서비스 기간: ~2026-03-31
```

---

## 📊 신청 유형 구분

### 1. 상담/컨설팅 신청 (기존)
```yaml
특징:
  - 특정 정책에 대한 개별 신청
  - 관리자가 직접 상담 진행
  - 신청서 작성 필요
  - 즉시 신청 가능

프로세스:
  1. 정책 상세 페이지에서 [신청하기] 클릭
  2. 신청서 작성 (회사 정보, 사업 계획 등)
  3. 제출
  4. 관리자 검토
  5. 상담 일정 조율
  6. 상담 진행

관리:
  - 관리자 페이지 > 정책사업 신청 관리
  - 상태: 대기/검토중/승인/반려
  - 상담 노트 작성
```

### 2. AI 핀매칭 신청 (신규)
```yaml
특징:
  - 회사 프로필 기반 자동 매칭
  - AI가 매일 적합한 정책 탐색
  - SMS로 자동 알림
  - 구독 형태의 서비스

프로세스:
  1. [AI 핀매칭 신청하기] 클릭
  2. 회사 프로필 등록
  3. 관심사 선택 (체크박스)
  4. SMS 수신 동의
  5. 제출
  6. AI 자동 매칭 시작
  7. 매일 매칭 확인
  8. 적합한 정책 발견 시 SMS 발송

관리:
  - 관리자 페이지 > AI 핀매칭 관리
  - 상태: 활성/일시정지/만료
  - 매칭 이력 조회
  - SMS 발송 내역
```

### 비교표
| 구분 | 상담/컨설팅 | AI 핀매칭 |
|------|------------|-----------|
| **대상** | 특정 정책 | 모든 정책 |
| **방식** | 수동 신청 | 자동 매칭 |
| **처리** | 관리자 상담 | AI 자동 |
| **알림** | 이메일 | SMS |
| **주기** | 1회성 | 지속적 |
| **비용** | 무료 | 초기 무료 → 유료 |

---

## 💾 데이터베이스 설계 (확장)

### 새로 추가되는 테이블

#### 1. `pin_matching_subscriptions` (핀매칭 구독)
```sql
CREATE TABLE pin_matching_subscriptions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    
    -- 회사 기본 정보
    company_name VARCHAR(200) NOT NULL,
    business_number VARCHAR(20),
    ceo_name VARCHAR(100),
    phone VARCHAR(20) NOT NULL COMMENT 'SMS 수신 번호',
    email VARCHAR(200),
    
    -- 회사 상세 정보
    industry JSON COMMENT '업종 (복수)',
    company_size ENUM('pre_startup', 'startup', 'small', 'medium', 'large') NOT NULL,
    founded_date DATE,
    employee_count INT,
    revenue_range VARCHAR(50),
    
    -- 관심 분야 (체크박스)
    interest_categories JSON COMMENT '관심 카테고리',
    interest_tech_fields JSON COMMENT '기술 분야',
    interest_budget_range JSON COMMENT '예산 범위',
    
    -- 추가 정보
    company_description TEXT,
    main_products TEXT,
    future_plans TEXT,
    
    -- 구독 상태
    status ENUM('active', 'paused', 'expired', 'cancelled') DEFAULT 'active',
    subscription_type ENUM('free', 'basic', 'premium') DEFAULT 'free',
    subscription_start DATE,
    subscription_end DATE,
    
    -- SMS 설정
    sms_enabled BOOLEAN DEFAULT true,
    sms_count_today INT DEFAULT 0 COMMENT '오늘 발송한 SMS 수',
    sms_count_total INT DEFAULT 0 COMMENT '총 발송 SMS 수',
    last_sms_sent_at TIMESTAMP NULL,
    
    -- 매칭 설정
    min_matching_score INT DEFAULT 80 COMMENT '최소 매칭도 (80점 이상만 알림)',
    max_sms_per_day INT DEFAULT 3 COMMENT '일일 최대 SMS 발송 수',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_phone (phone),
    INDEX idx_subscription_type (subscription_type)
) COMMENT='AI 핀매칭 구독 정보';
```

#### 2. `pin_matching_results` (매칭 결과)
```sql
CREATE TABLE pin_matching_results (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subscription_id BIGINT UNSIGNED NOT NULL,
    policy_project_id BIGINT UNSIGNED NOT NULL,
    
    -- 매칭 점수
    matching_score INT NOT NULL COMMENT '매칭도 점수 (0-100)',
    score_breakdown JSON COMMENT '점수 상세 (업종:30, 관심사:30 등)',
    
    -- 매칭 근거
    matching_reasons JSON COMMENT '매칭 이유 목록',
    ai_analysis TEXT COMMENT 'AI 분석 내용',
    
    -- 알림 상태
    notification_sent BOOLEAN DEFAULT false,
    notification_sent_at TIMESTAMP NULL,
    notification_type ENUM('sms', 'email', 'both') DEFAULT 'sms',
    sms_message TEXT,
    
    -- 사용자 반응
    user_viewed BOOLEAN DEFAULT false,
    user_viewed_at TIMESTAMP NULL,
    user_interested BOOLEAN NULL COMMENT 'true=관심있음, false=관심없음',
    user_feedback TEXT,
    
    -- AI 모델 정보
    ai_model VARCHAR(100) DEFAULT 'deepseek-chat',
    ai_tokens_used INT,
    ai_cost DECIMAL(10, 6),
    
    matched_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (subscription_id) REFERENCES pin_matching_subscriptions(id) ON DELETE CASCADE,
    FOREIGN KEY (policy_project_id) REFERENCES policy_projects(id) ON DELETE CASCADE,
    UNIQUE KEY unique_match (subscription_id, policy_project_id),
    INDEX idx_matching_score (matching_score),
    INDEX idx_notification_sent (notification_sent),
    INDEX idx_matched_at (matched_at)
) COMMENT='AI 핀매칭 결과';
```

#### 3. `pin_matching_notifications` (알림 로그)
```sql
CREATE TABLE pin_matching_notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subscription_id BIGINT UNSIGNED NOT NULL,
    matching_result_id BIGINT UNSIGNED NOT NULL,
    
    -- 알림 정보
    notification_type ENUM('sms', 'email', 'push') NOT NULL,
    recipient VARCHAR(200) NOT NULL COMMENT '수신자 (전화번호 또는 이메일)',
    message TEXT NOT NULL,
    
    -- 발송 상태
    status ENUM('pending', 'sent', 'failed', 'cancelled') DEFAULT 'pending',
    sent_at TIMESTAMP NULL,
    failed_reason TEXT,
    retry_count INT DEFAULT 0,
    
    -- SMS 제공사 정보
    sms_provider VARCHAR(50) COMMENT 'SMS 제공사 (예: 알리고)',
    sms_message_id VARCHAR(200) COMMENT '제공사 메시지 ID',
    sms_cost DECIMAL(10, 4) COMMENT 'SMS 발송 비용',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (subscription_id) REFERENCES pin_matching_subscriptions(id) ON DELETE CASCADE,
    FOREIGN KEY (matching_result_id) REFERENCES pin_matching_results(id) ON DELETE CASCADE,
    INDEX idx_status (status),
    INDEX idx_sent_at (sent_at)
) COMMENT='핀매칭 알림 발송 로그';
```

#### 4. `pin_matching_jobs` (매칭 작업 로그)
```sql
CREATE TABLE pin_matching_jobs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    
    -- 작업 정보
    job_type ENUM('daily_matching', 'new_policy_check', 'manual_trigger') NOT NULL,
    started_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    completed_at TIMESTAMP NULL,
    status ENUM('running', 'completed', 'failed') DEFAULT 'running',
    
    -- 처리 통계
    total_subscriptions INT DEFAULT 0,
    total_policies_checked INT DEFAULT 0,
    total_matches_found INT DEFAULT 0,
    total_notifications_sent INT DEFAULT 0,
    
    -- 성능 지표
    execution_time_seconds INT,
    ai_calls_count INT DEFAULT 0,
    ai_total_cost DECIMAL(10, 4),
    
    error_message TEXT,
    
    INDEX idx_job_type (job_type),
    INDEX idx_started_at (started_at),
    INDEX idx_status (status)
) COMMENT='핀매칭 작업 실행 로그';
```

#### 5. `policy_projects` 테이블 확장
```sql
ALTER TABLE policy_projects ADD COLUMN (
    -- 정책 상태 확장
    is_active BOOLEAN DEFAULT true COMMENT '활성 여부',
    is_expired BOOLEAN DEFAULT false COMMENT '기간 만료 여부',
    expired_at TIMESTAMP NULL COMMENT '만료 일시',
    
    -- 핀매칭 통계
    pin_matching_count INT DEFAULT 0 COMMENT '매칭된 횟수',
    pin_notification_sent INT DEFAULT 0 COMMENT '알림 발송 횟수',
    
    INDEX idx_is_active (is_active),
    INDEX idx_is_expired (is_expired)
);
```

---

## 🤖 AI 매칭 알고리즘

### 매칭 프롬프트
```
당신은 정책사업과 기업을 매칭하는 전문 AI입니다.

입력:
1. 정책사업 정보:
{
  "title": "AI 스타트업 육성 프로그램",
  "organization": "중소벤처기업부",
  "category": ["R&D 지원", "창업 지원"],
  "target": ["초기 스타트업"],
  "budget": "최대 5천만원",
  "description": "...",
  "eligibility": "..."
}

2. 회사 프로필:
{
  "company_name": "○○테크",
  "company_size": "startup",
  "industry": ["인공지능", "빅데이터"],
  "interest_categories": ["R&D 지원", "투자 유치"],
  "interest_tech_fields": ["인공지능/머신러닝", "빅데이터"],
  "interest_budget_range": ["5천만원~1억"],
  "company_description": "..."
}

출력 (JSON):
{
  "is_match": true,
  "matching_score": 95,
  "score_breakdown": {
    "industry_match": 30,
    "category_match": 30,
    "tech_field_match": 20,
    "budget_match": 10,
    "company_size_match": 5
  },
  "matching_reasons": [
    "귀사의 AI 기술 분야와 정책 지원 분야가 완벽히 일치합니다",
    "초기 스타트업을 대상으로 하여 귀사 규모에 적합합니다",
    "예산 범위가 귀사가 원하는 수준입니다"
  ],
  "recommendation": "강력 추천",
  "why_good_match": "이 정책은 AI 스타트업을 위해 특별히 설계되었으며, R&D 지원과 함께 후속 투자 연계까지 제공합니다."
}
```

### 매칭 로직 (PHP)
```php
class PinMatchingService {
    
    /**
     * 매일 실행되는 자동 매칭
     */
    public function runDailyMatching() {
        // 1. 활성 구독 조회
        $subscriptions = $this->db->table('pin_matching_subscriptions')
            ->where('status', 'active')
            ->where('sms_enabled', true)
            ->get();
        
        // 2. 신규 정책 또는 업데이트된 정책 조회
        $policies = $this->db->table('policy_projects')
            ->where('is_active', true)
            ->where('is_expired', false)
            ->where('status', 'open')
            ->get();
        
        $matchingResults = [];
        
        // 3. 각 구독자에 대해 매칭 수행
        foreach ($subscriptions as $subscription) {
            // 오늘 이미 최대 SMS 발송했으면 스킵
            if ($subscription['sms_count_today'] >= $subscription['max_sms_per_day']) {
                continue;
            }
            
            foreach ($policies as $policy) {
                // 이미 매칭된 정책인지 확인
                $alreadyMatched = $this->db->table('pin_matching_results')
                    ->where('subscription_id', $subscription['id'])
                    ->where('policy_project_id', $policy['id'])
                    ->exists();
                
                if ($alreadyMatched) {
                    continue;
                }
                
                // AI 매칭 분석
                $matchResult = $this->analyzeMatch($subscription, $policy);
                
                // 최소 점수 이상이면 저장 및 알림
                if ($matchResult['matching_score'] >= $subscription['min_matching_score']) {
                    $this->saveMatchResult($subscription, $policy, $matchResult);
                    $this->sendNotification($subscription, $policy, $matchResult);
                }
            }
        }
    }
    
    /**
     * AI 매칭 분석
     */
    private function analyzeMatch($subscription, $policy) {
        $prompt = $this->buildMatchingPrompt($subscription, $policy);
        $result = $this->aiService->chat($prompt);
        return json_decode($result, true);
    }
}
```

---

## 📱 SMS 알림 시스템

### SMS 제공사 연동
```yaml
추천 서비스:
  1. 알리고 (https://smartsms.aligo.in)
     - 가격: 건당 15원~
     - 장점: 안정적, API 간단
     - 단점: 초기 선입금 필요
  
  2. 문자앤 (https://www.munjaand.com)
     - 가격: 건당 12원~
     - 장점: 저렴, 실시간 발송
  
  3. 네이버 SMS (https://sens.naver.com)
     - 가격: 건당 8원~
     - 장점: 네이버 인프라, 저렴
```

### SMS 발송 코드 (PHP)
```php
class SMSService {
    private $provider; // 알리고, 네이버 등
    
    public function sendPinMatchingNotification($subscription, $policy, $matchResult) {
        $phone = $subscription['phone'];
        $message = $this->buildSMSMessage($subscription, $policy, $matchResult);
        
        // SMS 발송
        $result = $this->provider->send($phone, $message);
        
        // 발송 로그 저장
        $this->db->table('pin_matching_notifications')->insert([
            'subscription_id' => $subscription['id'],
            'matching_result_id' => $matchResult['id'],
            'notification_type' => 'sms',
            'recipient' => $phone,
            'message' => $message,
            'status' => $result['success'] ? 'sent' : 'failed',
            'sent_at' => now(),
            'sms_provider' => $this->provider->getName(),
            'sms_message_id' => $result['message_id'] ?? null,
            'sms_cost' => $result['cost'] ?? 0,
        ]);
        
        // 구독자 SMS 카운트 증가
        $this->db->table('pin_matching_subscriptions')
            ->where('id', $subscription['id'])
            ->increment('sms_count_today')
            ->increment('sms_count_total')
            ->update(['last_sms_sent_at' => now()]);
        
        return $result;
    }
    
    private function buildSMSMessage($subscription, $policy, $matchResult) {
        $dday = $this->calculateDday($policy['deadline']);
        
        return sprintf(
            "[K-AIBA 맞춤 정책 알림]\n\n" .
            "🎯 %s님께 딱 맞는 정책을 찾았습니다!\n\n" .
            "📋 %s\n" .
            "🏢 %s\n" .
            "💰 %s\n" .
            "📅 마감: %s (%s)\n\n" .
            "✨ 매칭도: %d점\n" .
            "⭐ %s\n\n" .
            "🔗 https://kaibiz.kr/p/%d\n\n" .
            "* 무료 서비스 기간: ~2026-03-31",
            $subscription['ceo_name'],
            $policy['title'],
            $policy['organization'],
            $this->formatBudget($policy['budget']),
            date('Y-m-d', strtotime($policy['deadline'])),
            $dday,
            $matchResult['matching_score'],
            $matchResult['matching_reasons'][0],
            $policy['id']
        );
    }
}
```

---

## 👨‍💼 관리자 페이지 설계 (확장)

### 메뉴 구조 (확장)
```
관리자 대시보드
├── 정책사업 관리
│   ├── 📊 대시보드
│   ├── 🔍 정책 수집 관리
│   ├── 🤖 AI 분석 관리
│   ├── ✅ 정책 검토 및 승인
│   ├── 📝 정책 컨텐츠 관리
│   │   ├── 활성 정책 목록
│   │   ├── 만료 정책 목록 ⭐ (NEW)
│   │   └── 정책 수동 등록
│   └── 📈 통계 및 모니터링
│
├── 신청 관리 ⭐ (구분 강화)
│   ├── 상담/컨설팅 신청 관리
│   │   ├── 대기 중 (pending)
│   │   ├── 검토 중 (reviewing)
│   │   ├── 승인 (approved)
│   │   └── 반려 (rejected)
│   │
│   └── AI 핀매칭 신청 관리 ⭐ (NEW)
│       ├── 활성 구독 목록
│       ├── 구독 상세 조회
│       ├── 매칭 결과 조회
│       ├── SMS 발송 내역
│       └── 통계 및 분석
```

### 1. 만료 정책 관리 페이지
```html
┌─────────────────────────────────────────────┐
│ 만료 정책 목록 (243건)      [필터▼] [검색▼]  │
├─────────────────────────────────────────────┤
│                                             │
│ 🗓️ 2025년 12월 만료 (45건)                   │
│                                             │
│ □ AI 스타트업 육성 프로그램                    │
│   기관: 중소벤처기업부                         │
│   만료일: 2025-12-31                         │
│   신청: 127명 | 매칭: 89회                    │
│   [통계보기] [아카이브]                        │
│                                             │
│ ─────────────────────────────────────────  │
│                                             │
│ 🗓️ 2026년 1월 만료 (32건)                   │
│   ...                                       │
│                                             │
│ [자동 아카이브 설정]                          │
│ ☑ 마감 후 30일 경과 시 자동 아카이브           │
└─────────────────────────────────────────────┘
```

### 2. AI 핀매칭 관리 대시보드
```html
┌─────────────────────────────────────────────┐
│ AI 핀매칭 관리 대시보드                        │
├─────────────────────────────────────────────┤
│ 📊 전체 현황                                  │
│                                             │
│ ┌───────┐ ┌───────┐ ┌───────┐ ┌───────┐   │
│ │활성구독│ │오늘매칭│ │오늘SMS│ │이번달 │   │
│ │  128  │ │  47   │ │  35   │ │ 1,234 │   │
│ └───────┘ └───────┘ └───────┘ └───────┘   │
│                                             │
│ 📈 구독 추이 (최근 30일)                      │
│ [차트: 신규 구독 / 해지 / 전환(유료)]         │
│                                             │
│ 🎯 매칭 통계                                 │
│ - 평균 매칭도: 87.5점                        │
│ - SMS 발송률: 74.3%                         │
│ - 클릭률(CTR): 42.1%                        │
│                                             │
│ 💰 비용 분석                                 │
│ - AI 분석 비용: $12.34 (이번 달)             │
│ - SMS 발송 비용: ₩18,450 (이번 달)          │
│                                             │
│ [상세 통계 보기] [보고서 다운로드]             │
└─────────────────────────────────────────────┘
```

### 3. 핀매칭 구독 상세
```html
┌─────────────────────────────────────────────┐
│ 핀매칭 구독 상세 - ○○테크                     │
│ [활성화 ▼] [일시정지] [해지]                  │
├─────────────────────────────────────────────┤
│ 📋 회사 정보                                  │
│   회사명: ○○테크                              │
│   대표자: 김철수                              │
│   연락처: 010-1234-5678                      │
│   업종: 인공지능, 빅데이터                     │
│   규모: 초기 스타트업 (직원 5명)              │
│                                             │
│ 🎯 관심 분야                                 │
│   ✓ R&D 지원                                │
│   ✓ 창업 지원                                │
│   ✓ 투자 유치                                │
│                                             │
│ 💰 구독 정보                                 │
│   유형: 무료 (Free Trial)                    │
│   기간: 2026-01-01 ~ 2026-03-31             │
│   상태: ✅ 활성                              │
│                                             │
│ 📊 매칭 통계 (최근 30일)                     │
│   총 매칭: 18건                              │
│   평균 매칭도: 89점                          │
│   SMS 발송: 15건                            │
│   조회: 12건 (클릭률 80%)                    │
│                                             │
│ 📱 최근 매칭 내역                            │
│   2026-01-03 | AI 스타트업 육성 (95점)      │
│   2026-01-02 | 빅데이터 R&D 지원 (88점)     │
│   2026-01-01 | 초기창업 패키지 (92점)        │
│                                             │
│ [전체 매칭 내역 보기] [SMS 재발송]            │
└─────────────────────────────────────────────┘
```

---

## 👥 사용자 페이지 설계 (확장)

### 1. 정책사업 목록 페이지 (개선)
```html
┌─────────────────────────────────────────────┐
│ 정책사업 찾기                                 │
│                                             │
│ [🎯 AI 핀매칭 신청하기] ⭐ (NEW)             │
│ "맞춤 정책을 자동으로 SMS로 받아보세요!"       │
│                                             │
│ ┌─────────────────────────────────────┐   │
│ │ 탭: [활성 정책 (45)] [만료 정책 (243)] │   │
│ └─────────────────────────────────────┘   │
│                                             │
│ 🔍 검색 및 필터                              │
│   키워드: [____________] [검색]              │
│   카테고리: [R&D ▼] 대상: [전체 ▼]           │
│   마감일: [1개월 이내 ▼]                     │
│                                             │
│ 정렬: [마감임박순 ▼]                         │
│                                             │
│ ┌───────────────────────────────────────┐ │
│ │ 🔥 D-7  [R&D] [창업]                   │ │
│ │                                       │ │
│ │ AI 스타트업 육성 프로그램                │ │
│ │ 중소벤처기업부                          │ │
│ │                                       │ │
│ │ 💡 최대 5천만원 지원, 멘토링 포함        │ │
│ │                                       │ │
│ │ 📅 ~2026-01-10 | 👁 1,234 | 📝 45명   │ │
│ │                                       │ │
│ │ [상담신청] [핀매칭 등록] [상세보기]       │ │
│ └───────────────────────────────────────┘ │
└─────────────────────────────────────────────┘
```

### 2. AI 핀매칭 신청 페이지 (신규)
```html
┌─────────────────────────────────────────────┐
│ 🎯 AI 핀매칭 신청하기                         │
│ "맞춤 정책을 자동으로 찾아드립니다!"           │
├─────────────────────────────────────────────┤
│                                             │
│ 💡 AI 핀매칭이란?                            │
│   귀사의 프로필을 등록하면, AI가 매일         │
│   자동으로 맞는 정책을 찾아서 SMS로 알려줍니다 │
│                                             │
│ ✨ 장점:                                     │
│   ✓ 매일 자동으로 정책 확인                  │
│   ✓ 놓치는 기회 제로                         │
│   ✓ SMS로 편리하게 수신                      │
│   ✓ 매칭도 점수로 정확성 보장                │
│                                             │
│ 🎁 무료 체험: ~2026-03-31                    │
│                                             │
│ ─────────────────────────────────────────  │
│                                             │
│ 📝 회사 정보 입력                            │
│                                             │
│ * 회사명: [_____________________]            │
│                                             │
│ * 사업자번호: [___-__-_____] [인증]          │
│                                             │
│ * 대표자명: [__________]                     │
│                                             │
│ * 연락처 (SMS 수신): [010-____-____]         │
│   ☑ SMS 수신 동의 (필수)                     │
│                                             │
│   이메일: [___________@______]               │
│                                             │
│ * 업종 (복수 선택):                          │
│   ☐ 소프트웨어 개발                          │
│   ☐ 인공지능                                │
│   ☑ 빅데이터 분석                            │
│   ☐ IoT                                    │
│   ☐ 클라우드                                │
│   [+ 더보기]                                │
│                                             │
│ * 기업 규모:                                 │
│   ○ 예비창업자                              │
│   ● 초기 스타트업 (3년 이하)                 │
│   ○ 중소기업                                │
│   ○ 중견기업                                │
│                                             │
│ 직원 수: [___]명                             │
│                                             │
│ 설립일: [____-__-__]                        │
│                                             │
│ ─────────────────────────────────────────  │
│                                             │
│ 🎯 관심 분야 선택                            │
│                                             │
│ 지원 유형:                                   │
│   ☑ R&D 지원                                │
│   ☑ 창업 지원                                │
│   ☐ 인력 양성                                │
│   ☐ 멘토링/컨설팅                            │
│   ☑ 투자 유치                                │
│   ☐ 글로벌 진출                              │
│   ☐ 시설/공간 지원                           │
│   ☐ 판로 개척                                │
│                                             │
│ 기술 분야:                                   │
│   ☑ 인공지능/머신러닝                         │
│   ☑ 빅데이터                                 │
│   ☐ 클라우드                                 │
│   ☐ IoT                                     │
│   ☐ 블록체인                                 │
│   ☐ 로봇                                     │
│   ☐ AR/VR                                   │
│                                             │
│ 희망 예산 규모:                              │
│   ☐ 1천만원 미만                            │
│   ☑ 1천만원~5천만원                          │
│   ☑ 5천만원~1억                              │
│   ☐ 1억~5억                                 │
│   ☐ 5억 이상                                │
│                                             │
│ ─────────────────────────────────────────  │
│                                             │
│ 📄 추가 정보 (선택)                          │
│                                             │
│ 회사 소개 (300자):                           │
│ [________________________________          │
│  ________________________________          │
│  ________________________________]         │
│                                             │
│ 주요 제품/서비스:                            │
│ [________________________________]         │
│                                             │
│ 향후 계획:                                   │
│ [________________________________]         │
│                                             │
│ ─────────────────────────────────────────  │
│                                             │
│ ⚙️ 알림 설정                                 │
│                                             │
│ 최소 매칭도: [80점 ▼]                        │
│ (이 점수 이상만 알림 발송)                    │
│                                             │
│ 일일 최대 SMS: [3건 ▼]                       │
│                                             │
│ ─────────────────────────────────────────  │
│                                             │
│ ☑ 개인정보 수집 및 이용 동의 (필수)           │
│ ☑ 마케팅 정보 수신 동의 (선택)               │
│                                             │
│        [취소]  [🎯 AI 핀매칭 시작하기]       │
└─────────────────────────────────────────────┘
```

### 3. 내 핀매칭 현황 페이지 (신규)
```html
┌─────────────────────────────────────────────┐
│ 내 AI 핀매칭 현황                             │
│ [설정 수정] [일시정지] [해지]                  │
├─────────────────────────────────────────────┤
│ 📊 구독 정보                                  │
│   상태: ✅ 활성                              │
│   유형: 무료 체험                            │
│   기간: 2026-01-01 ~ 2026-03-31             │
│   남은 기간: 87일                            │
│                                             │
│ 📈 이번 달 통계                              │
│   매칭된 정책: 18건                          │
│   SMS 수신: 15건                            │
│   조회: 12건                                │
│   신청: 3건                                 │
│                                             │
│ ─────────────────────────────────────────  │
│                                             │
│ 📱 최근 매칭 정책                            │
│                                             │
│ [오늘]                                      │
│                                             │
│ ┌───────────────────────────────────────┐ │
│ │ ⭐ 95점  🔥 마감임박                    │ │
│ │                                       │ │
│ │ AI 스타트업 육성 프로그램                │ │
│ │ 중소벤처기업부 | ~2026-01-10           │ │
│ │                                       │ │
│ │ ✅ SMS 발송됨 (오늘 09:00)             │ │
│ │ 👁️ 조회함 (오늘 10:23)                 │ │
│ │                                       │ │
│ │ 💡 추천 이유:                          │ │
│ │ • AI 기술 분야 완벽 일치                │ │
│ │ • 초기 스타트업 대상                   │ │
│ │ • 예산 범위 적합                       │ │
│ │                                       │ │
│ │ [관심없음] [상세보기] [신청하기]         │ │
│ └───────────────────────────────────────┘ │
│                                             │
│ [어제]                                      │
│ ┌───────────────────────────────────────┐ │
│ │ ⭐ 88점                                │ │
│ │ 빅데이터 R&D 지원 사업                  │ │
│ │ [상세보기]                              │ │
│ └───────────────────────────────────────┘ │
│                                             │
│ [전체 매칭 내역 보기]                        │
└─────────────────────────────────────────────┘
```

---

## 💰 유료 전환 전략

### 요금제 설계
```yaml
무료 체험 (Free Trial):
  기간: ~2026-03-31 (3개월)
  기능:
    ✓ 기본 매칭
    ✓ 일 3건 SMS
    ✓ 매칭도 80점 이상
  제한:
    - 고급 매칭 없음
    - 우선 알림 없음

기본 (Basic):
  가격: 월 9,900원
  기능:
    ✓ 전체 매칭
    ✓ 일 5건 SMS
    ✓ 매칭도 70점 이상
    ✓ 이메일 알림
    ✓ 매칭 이력 보관

프리미엄 (Premium):
  가격: 월 29,900원
  기능:
    ✓ 고급 매칭 (AI 심화 분석)
    ✓ 무제한 SMS
    ✓ 매칭도 60점 이상
    ✓ 우선 알림 (신규 정책 즉시)
    ✓ 전담 상담사 지원
    ✓ 신청서 작성 지원
    ✓ 통계 리포트

기업 (Enterprise):
  가격: 협의
  기능:
    ✓ Premium 전체 기능
    ✓ 다중 사업부 관리
    ✓ 전담 매니저
    ✓ API 제공
    ✓ 커스텀 알림 규칙
```

### 전환 유도 전략
```
1단계: 무료 체험 (0~3개월)
  - 충분한 체험 기간 제공
  - 매칭의 정확성 경험
  - 실제 혜택 확인

2단계: 전환 유도 (만료 2주 전)
  - 이메일: "곧 무료 기간 종료"
  - SMS: "지금 가입하면 첫 달 50% 할인"
  - 대시보드 배너: 업그레이드 유도

3단계: 유료 전환 (3개월 후)
  - 결제 페이지로 자동 이동
  - 다양한 결제 수단 제공
  - 환불 정책 명시

4단계: 이탈 방지
  - 해지 시도 시: "1개월 무료 연장"
  - 만족도 조사 및 피드백
  - 개선 사항 반영
```

---

## 📅 구현 로드맵 (확장)

### Phase 1: 기반 구축 (1-2주)
- [x] 시스템 설계 문서 작성
- [ ] 데이터베이스 스키마 생성
  - [ ] 핀매칭 관련 테이블 추가
  - [ ] 정책 상태 관리 컬럼 추가
- [ ] 기본 서비스 구조 설계

### Phase 2: 수집 시스템 (2-3주)
- [ ] 크롤링 엔진 개발
- [ ] API 연동
- [ ] 중복 체크 로직
- [ ] 스케줄러 설정
- [ ] **만료 정책 자동 분류 기능**

### Phase 3: AI 분석 시스템 (2주)
- [ ] 관련성 판단 AI
- [ ] 정보 추출 AI
- [ ] 자동 분류 로직
- [ ] 요약 생성 기능
- [ ] **AI 매칭 알고리즘 개발**

### Phase 4: SMS 연동 (1주)
- [ ] SMS 제공사 선정
- [ ] API 연동
- [ ] 발송 로직 구현
- [ ] 발송 로그 관리
- [ ] 비용 추적

### Phase 5: 관리자 페이지 (2-3주)
- [ ] 수집 대시보드
- [ ] 검토 및 승인 페이지
- [ ] **만료 정책 관리**
- [ ] **핀매칭 구독 관리**
- [ ] **매칭 결과 조회**
- [ ] **SMS 발송 내역**

### Phase 6: 사용자 페이지 (2주)
- [ ] 고급 필터링
- [ ] 검색 기능 강화
- [ ] **활성/만료 정책 탭 분리**
- [ ] **핀매칭 신청 폼**
- [ ] **내 핀매칭 현황 페이지**

### Phase 7: 결제 시스템 (1-2주)
- [ ] PG사 연동
- [ ] 요금제 관리
- [ ] 구독 결제 처리
- [ ] 환불 처리

### Phase 8: 테스트 및 최적화 (1주)
- [ ] 통합 테스트
- [ ] 성능 최적화
- [ ] 문서화

**총 예상 기간**: 12-16주 (3-4개월)

---

## 💡 핵심 차별화 포인트

### 1. 자동화
```
기존: 사용자가 직접 검색 → 확인 → 신청
K-AIBA: AI가 자동 검색 → 매칭 → SMS 알림
```

### 2. 지능화
```
기존: 단순 키워드 검색
K-AIBA: AI 기반 정밀 매칭 (매칭도 점수)
```

### 3. 실시간성
```
기존: 주기적으로 확인 필요
K-AIBA: 신규 정책 발견 즉시 알림
```

### 4. 편의성
```
기존: 웹사이트 방문 필수
K-AIBA: SMS로 편리하게 수신
```

### 5. 이중 서비스
```
상담/컨설팅: 전문가 도움 필요 시
AI 핀매칭: 자동으로 계속 찾아줌
```

---

## 📊 예상 효과

### 정량적 효과
- ⏱️ 정책 탐색 시간: **95% 절감**
- 📈 정책 신청률: **300% 증가**
- 💰 SMS 전환율: **15% 이상**
- 🎯 매칭 정확도: **90% 이상**

### 정성적 효과
- 💎 **혁신적 서비스**: 국내 최초 AI 핀매칭
- 🚀 **차별화**: 타 협회와 완전히 다른 접근
- 😊 **회원 만족도**: 극대화
- 🏆 **경쟁력**: 압도적 우위

---

## 🎯 성공 지표 (KPI)

### 수집 시스템
- ✅ 일일 수집: **50건 이상**
- ✅ 수집 성공률: **95% 이상**
- ✅ 중복 방지율: **98% 이상**

### AI 매칭
- ✅ 매칭 정확도: **90% 이상**
- ✅ 평균 매칭도: **85점 이상**
- ✅ 일일 매칭: **평균 100건 이상**

### SMS 알림
- ✅ 발송 성공률: **99% 이상**
- ✅ SMS 클릭률: **40% 이상**
- ✅ 신청 전환율: **15% 이상**

### 유료 전환
- ✅ 무료→유료 전환율: **20% 이상**
- ✅ 월 구독 유지율: **80% 이상**
- ✅ 평균 구독 기간: **6개월 이상**

---

## 🏁 최종 요약

이 시스템은 **3가지 혁신**을 결합합니다:

1. **AI 자동 수집**: 관리자 수작업 제거
2. **AI 지능 매칭**: 기업별 맞춤 추천
3. **SMS 실시간 알림**: 즉각적인 정보 전달

### 핵심 메시지
**"당신이 찾지 않아도, AI가 찾아서 알려드립니다"**

### 비즈니스 모델
- **무료**: 시장 점유율 확보
- **유료**: 지속 가능한 수익 창출
- **프리미엄**: 고급 서비스 제공

이 시스템으로 K-AIBA는 **대한민국 최고의 AI 정책사업 플랫폼**이 됩니다! 🚀

---

**문서 버전**: v2.0 (AI 핀매칭 기능 추가)  
**작성 완료일**: 2026-01-03 19:00 KST  
**다음 단계**: Phase 1 - 데이터베이스 스키마 생성 시작
