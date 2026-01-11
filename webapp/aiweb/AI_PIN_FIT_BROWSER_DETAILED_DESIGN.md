# AI Pin & Fit 브라우저 상세 개발 설계서

## 📋 프로젝트 기본 정보

- **프로젝트명**: AI Pin & Fit 브라우저 비서
- **서버 경로**: `/var/www/webapp/aiweb`
- **데이터베이스명**: `aiwebdb`
- **도메인**: `aiweb.kiam.kr`
- **SSL 인증서**: `/var/www/kiam_ssl`
- **서버 스택**: Apache, PHP, MariaDB
- **테스트 API 키**: DeepSeek `sk-50bd9958ccc546b7a8307019c36a0524`
- **브라우저 엔진**: Chromium/Electron 기반

---

## 🎯 프로젝트 핵심 개념

### 1. FIT & PIN 매칭 엔진
- **FIT (적합성)**: 사용자의 관심사, 업무, 성향에 맞는 정보 필터링
- **PIN (정확성)**: 정확한 타이밍, 정확한 내용, 정확한 타겟 매칭
- **디지털 분신**: 사용자를 대신해 세상과 소통하는 AI 비서

### 2. 3계층 아키텍처

```
┌─────────────────────────────────┐
│  ① Pin & Fit 브라우저 (Client)  │ ← 사용자 PC 설치
│  - Chromium/Electron 기반       │
│  - 로컬 데이터 금고              │
│  - AI 비서 UI                    │
└────────────┬────────────────────┘
             │ API 요청
             ▼
┌─────────────────────────────────┐
│  ② OpenServer (kiam.kr)         │ ← 운영 관리 서버
│  - 유저/버전/통계 관리           │
│  - AI API Gateway               │
│  - 공식 홈페이지                 │
└────────────┬────────────────────┘
             │ 외부 API 호출
             ▼
┌─────────────────────────────────┐
│  ③ 외부 AI API                  │
│  - DeepSeek API (초기)          │
│  - Claude API                   │
│  - ChatGPT API                  │
└─────────────────────────────────┘
```

---

## 📁 프로젝트 구조 (10대 분야)

### 🏗️ 1. 브라우저 소프트웨어 개발 (Electron/Chromium)

#### 1-1. 기술 스택
```
Frontend:
- Electron.js (v28+)
- Chromium Engine
- React.js / Vue.js (UI 프레임워크)
- TypeScript
- TailwindCSS

Backend (Local):
- Node.js
- SQLite (로컬 데이터 금고)
- IndexedDB (브라우저 데이터)

Build:
- electron-builder (패키징)
- webpack / vite (번들링)
```

#### 1-2. 디렉토리 구조
```
/aiweb/browser/
├── /src/
│   ├── /main/                 # Electron 메인 프로세스
│   │   ├── index.ts          # 애플리케이션 엔트리
│   │   ├── browser.ts        # 브라우저 윈도우 관리
│   │   ├── ipc-handler.ts    # IPC 통신 핸들러
│   │   └── updater.ts        # 자동 업데이트
│   │
│   ├── /renderer/             # Electron 렌더러 프로세스
│   │   ├── /pages/
│   │   │   ├── dashboard.tsx # 대시보드 (시작 화면)
│   │   │   ├── browser.tsx   # 브라우저 뷰
│   │   │   ├── settings.tsx  # 설정
│   │   │   └── ai-chat.tsx   # AI 채팅 인터페이스
│   │   │
│   │   ├── /components/
│   │   │   ├── AddressBar.tsx      # 주소창
│   │   │   ├── TabBar.tsx          # 탭 바
│   │   │   ├── AIAssistant.tsx     # AI 비서 위젯
│   │   │   ├── Dashboard.tsx       # 대시보드
│   │   │   └── VoiceInput.tsx      # 음성 입력
│   │   │
│   │   └── /stores/
│   │       ├── userStore.ts        # 사용자 상태
│   │       ├── historyStore.ts     # 히스토리
│   │       └── aiStore.ts          # AI 상태
│   │
│   ├── /services/
│   │   ├── api-service.ts          # OpenServer API 통신
│   │   ├── ai-service.ts           # AI 요청 처리
│   │   ├── storage-service.ts      # 로컬 저장소
│   │   └── analytics-service.ts    # 분석 데이터 수집
│   │
│   └── /utils/
│       ├── crypto.ts               # 암호화
│       ├── logger.ts               # 로깅
│       └── constants.ts            # 상수
│
├── /resources/               # 리소스 파일
│   ├── icons/
│   └── locales/
│
├── /dist/                    # 빌드 결과물
├── package.json
├── electron-builder.yml
└── tsconfig.json
```

#### 1-3. 핵심 기능 구현 계획

##### A. 대시보드 시스템 (초기 화면)
```typescript
// dashboard.tsx
interface DashboardData {
  user: {
    name: string;
    avatar: string;
    level: string;
  };
  todayStats: {
    sitesVisited: number;
    timeSpent: number;
    aiInteractions: number;
  };
  fitMatches: {
    relevantContent: Array<Content>;
    suggestions: Array<Suggestion>;
  };
  pinMatches: {
    urgentItems: Array<Item>;
    accurateRecommendations: Array<Recommendation>;
  };
  recentProjects: Array<Project>;
  connections: Array<User>;
}
```

기능:
- 사용자 통계 시각화
- FIT 매칭 콘텐츠 표시
- PIN 매칭 제안 표시
- 최근 프로젝트/업무 묶음
- 지인 활동 통계

##### B. AI 비서 통합
```typescript
// ai-service.ts
class AIService {
  // OpenServer를 통한 AI 요청
  async sendPrompt(prompt: string, context: Context): Promise<AIResponse> {
    const apiUrl = 'https://aiweb.kiam.kr/api/ai/chat';
    const token = await this.getAuthToken();
    
    return fetch(apiUrl, {
      method: 'POST',
      headers: {
        'Authorization': `Bearer ${token}`,
        'Content-Type': 'application/json'
      },
      body: JSON.stringify({
        prompt,
        context: {
          userHistory: context.history,
          currentPage: context.url,
          userProfile: context.profile
        }
      })
    });
  }
  
  // 대화 기반 브라우징
  async processChatCommand(command: string): Promise<Action> {
    const response = await this.sendPrompt(command, this.getContext());
    return this.parseActionFromResponse(response);
  }
  
  // 음성 입력 처리
  async processVoiceInput(audioBlob: Blob): Promise<string> {
    // 음성을 텍스트로 변환 후 AI 처리
  }
}
```

기능:
- 모든 작업을 대화로 수행
- 음성 기반 브라우징
- 맥락 연속 명령
- 자동화 스크립트 생성

##### C. FIT & PIN 매칭 엔진 (클라이언트 측)
```typescript
// fit-pin-engine.ts
class FitPinEngine {
  // FIT 매칭: 사용자 관심사 기반 필터링
  async calculateFitScore(content: Content, userProfile: UserProfile): Promise<number> {
    const factors = {
      topicRelevance: this.checkTopicMatch(content, userProfile.interests),
      workContext: this.checkWorkRelevance(content, userProfile.currentWork),
      behaviorPattern: this.checkBehaviorMatch(content, userProfile.behaviorData),
      timeContext: this.checkTimeRelevance(content, userProfile.schedule)
    };
    
    return this.weightedAverage(factors);
  }
  
  // PIN 매칭: 정확한 타이밍과 타겟
  async calculatePinScore(content: Content, userState: UserState): Promise<number> {
    const factors = {
      timingAccuracy: this.checkTimingMatch(content, userState.currentActivity),
      targetPrecision: this.checkTargetMatch(content, userState.currentGoal),
      intentMatch: this.checkIntentMatch(content, userState.recentIntents),
      urgencyLevel: this.checkUrgency(content, userState.deadlines)
    };
    
    return this.weightedAverage(factors);
  }
  
  // 통합 매칭 점수
  async getFitPinScore(content: Content): Promise<FitPinScore> {
    const fitScore = await this.calculateFitScore(content, this.userProfile);
    const pinScore = await this.calculatePinScore(content, this.userState);
    
    return {
      fit: fitScore,
      pin: pinScore,
      combined: (fitScore * 0.5) + (pinScore * 0.5),
      shouldShow: fitScore > 0.7 && pinScore > 0.6
    };
  }
}
```

##### D. 로컬 데이터 금고
```typescript
// storage-service.ts
class SecureLocalStorage {
  private db: SQLite.Database;
  
  // 암호화된 로컬 저장소
  async saveSecure(key: string, data: any): Promise<void> {
    const encrypted = await this.encrypt(data);
    await this.db.run(
      'INSERT OR REPLACE INTO secure_storage (key, value) VALUES (?, ?)',
      [key, encrypted]
    );
  }
  
  // 서버로 보내는 데이터는 요약/벡터화
  async syncToServer(): Promise<void> {
    const localData = await this.getAllData();
    const summarized = await this.summarizeData(localData);
    const vectorized = await this.vectorizeData(summarized);
    
    // 원본 데이터는 서버로 보내지 않음
    await this.api.syncAnalytics(vectorized);
  }
}
```

##### E. 프로젝트 단위 관리
```typescript
// project-manager.ts
interface Project {
  id: string;
  name: string;
  tabs: Array<Tab>;
  notes: Array<Note>;
  aiContext: string;
  createdAt: Date;
  lastActive: Date;
}

class ProjectManager {
  // 탭을 프로젝트로 그룹화
  async createProject(name: string, tabs: Array<Tab>): Promise<Project> {
    const project = {
      id: generateId(),
      name,
      tabs,
      notes: [],
      aiContext: await this.generateProjectContext(tabs),
      createdAt: new Date(),
      lastActive: new Date()
    };
    
    await this.save(project);
    return project;
  }
  
  // 프로젝트 복원
  async restoreProject(projectId: string): Promise<void> {
    const project = await this.load(projectId);
    for (const tab of project.tabs) {
      await this.openTab(tab.url);
    }
    await this.loadAIContext(project.aiContext);
  }
}
```

---

### 🖥️ 2. OpenServer (운영 서버) 개발

#### 2-1. 기술 스택
```
Backend:
- PHP 8.1+ / Node.js (선택)
- Apache 2.4
- MariaDB 10.6+
- Redis (캐싱)

API:
- RESTful API
- JWT 인증
- Rate Limiting
```

#### 2-2. 디렉토리 구조
```
/var/www/webapp/aiweb/
├── /public/                   # 웹 루트
│   ├── index.php             # 홈페이지
│   ├── /assets/
│   │   ├── /css/
│   │   ├── /js/
│   │   └── /images/
│   └── /downloads/           # 브라우저 설치 파일
│       ├── PinFitBrowser_Windows_v1.0.0.exe
│       └── PinFitBrowser_Mac_v1.0.0.dmg
│
├── /api/                      # API 엔드포인트
│   ├── /auth/
│   │   ├── register.php      # 사용자 등록
│   │   ├── login.php         # 로그인
│   │   └── refresh.php       # 토큰 갱신
│   │
│   ├── /ai/
│   │   ├── chat.php          # AI 채팅 게이트웨이
│   │   ├── analyze.php       # 콘텐츠 분석
│   │   └── suggest.php       # 제안 생성
│   │
│   ├── /user/
│   │   ├── profile.php       # 프로필 관리
│   │   ├── settings.php      # 설정
│   │   └── stats.php         # 통계
│   │
│   ├── /browser/
│   │   ├── version.php       # 버전 정보
│   │   ├── update.php        # 업데이트 확인
│   │   └── config.php        # 설정 플래그
│   │
│   ├── /analytics/
│   │   ├── sync.php          # 데이터 동기화
│   │   └── report.php        # 통계 리포트
│   │
│   └── /matching/
│       ├── fit.php           # FIT 매칭
│       └── pin.php           # PIN 매칭
│
├── /includes/                 # 공통 PHP 파일
│   ├── config.php            # 설정
│   ├── db.php                # DB 연결
│   ├── auth.php              # 인증
│   └── ai-gateway.php        # AI API 게이트웨이
│
├── /classes/                  # OOP 클래스
│   ├── User.php
│   ├── AIGateway.php
│   ├── FitPinMatcher.php
│   └── Analytics.php
│
├── /sql/                      # DB 스키마
│   └── schema.sql
│
└── /docs/                     # 문서
    ├── api-reference.md
    └── user-guide.md
```

#### 2-3. 데이터베이스 스키마
```sql
-- /var/www/webapp/aiweb/sql/schema.sql

-- 사용자 테이블
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    uuid VARCHAR(36) UNIQUE NOT NULL,
    email VARCHAR(255) UNIQUE,
    username VARCHAR(100),
    password_hash VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP,
    status ENUM('active', 'inactive', 'banned') DEFAULT 'active',
    INDEX idx_uuid (uuid),
    INDEX idx_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 사용자 프로필
CREATE TABLE user_profiles (
    user_id INT PRIMARY KEY,
    interests TEXT,                    -- JSON: 관심사
    work_context TEXT,                 -- JSON: 업무 맥락
    behavior_data TEXT,                -- JSON: 행동 패턴
    fit_preferences TEXT,              -- JSON: FIT 선호도
    pin_preferences TEXT,              -- JSON: PIN 선호도
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 브라우저 버전 관리
CREATE TABLE browser_versions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    version VARCHAR(20) NOT NULL,
    platform ENUM('windows', 'mac', 'linux') NOT NULL,
    download_url VARCHAR(500) NOT NULL,
    release_notes TEXT,
    is_mandatory BOOLEAN DEFAULT FALSE,
    released_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_version_platform (version, platform)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 사용자 세션
CREATE TABLE user_sessions (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    token VARCHAR(500) NOT NULL,
    refresh_token VARCHAR(500),
    device_info TEXT,                  -- JSON: 디바이스 정보
    ip_address VARCHAR(45),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_token (token(100)),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 사용 통계 (요약 데이터만)
CREATE TABLE usage_statistics (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    date DATE NOT NULL,
    sites_visited INT DEFAULT 0,
    time_spent_minutes INT DEFAULT 0,
    ai_interactions INT DEFAULT 0,
    fit_matches_accepted INT DEFAULT 0,
    pin_matches_accepted INT DEFAULT 0,
    projects_created INT DEFAULT 0,
    automation_runs INT DEFAULT 0,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_user_date (user_id, date),
    INDEX idx_date (date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- FIT 매칭 로그
CREATE TABLE fit_matching_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    content_hash VARCHAR(64),          -- 콘텐츠 해시 (원본 아님)
    fit_score DECIMAL(3,2),
    factors TEXT,                      -- JSON: 매칭 요소
    shown BOOLEAN DEFAULT FALSE,
    accepted BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_created (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- PIN 매칭 로그
CREATE TABLE pin_matching_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    content_hash VARCHAR(64),
    pin_score DECIMAL(3,2),
    timing_accuracy DECIMAL(3,2),
    target_precision DECIMAL(3,2),
    shown BOOLEAN DEFAULT FALSE,
    accepted BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_created (user_id, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- AI API 사용 로그
CREATE TABLE ai_api_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    api_provider ENUM('deepseek', 'claude', 'chatgpt', 'custom') NOT NULL,
    request_type VARCHAR(50),
    tokens_used INT,
    response_time_ms INT,
    cost DECIMAL(10,6),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_created (user_id, created_at),
    INDEX idx_api_created (api_provider, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 기능 플래그 (A/B 테스트, 기능 ON/OFF)
CREATE TABLE feature_flags (
    id INT PRIMARY KEY AUTO_INCREMENT,
    flag_name VARCHAR(100) UNIQUE NOT NULL,
    description TEXT,
    is_enabled BOOLEAN DEFAULT FALSE,
    rollout_percentage INT DEFAULT 0,  -- 0-100
    target_users TEXT,                 -- JSON: 타겟 유저 조건
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_flag_name (flag_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 공지사항
CREATE TABLE announcements (
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(200) NOT NULL,
    content TEXT NOT NULL,
    type ENUM('info', 'warning', 'update', 'maintenance') DEFAULT 'info',
    target_version VARCHAR(20),        -- 특정 버전 대상
    is_active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP,
    INDEX idx_active_expires (is_active, expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

#### 2-4. 핵심 API 구현

##### A. AI Gateway (가장 중요)
```php
<?php
// /var/www/webapp/aiweb/includes/ai-gateway.php

class AIGateway {
    private $config;
    private $db;
    
    // AI API 설정
    private $providers = [
        'deepseek' => [
            'api_key' => 'sk-50bd9958ccc546b7a8307019c36a0524',
            'endpoint' => 'https://api.deepseek.com/v1/chat/completions',
            'model' => 'deepseek-chat'
        ],
        'claude' => [
            'api_key' => '',  // 추후 설정
            'endpoint' => 'https://api.anthropic.com/v1/messages',
            'model' => 'claude-3-5-sonnet-20241022'
        ],
        'chatgpt' => [
            'api_key' => '',  // 추후 설정
            'endpoint' => 'https://api.openai.com/v1/chat/completions',
            'model' => 'gpt-4'
        ]
    ];
    
    public function __construct($db, $config) {
        $this->db = $db;
        $this->config = $config;
    }
    
    /**
     * AI 요청 처리 (메인 메서드)
     */
    public function processRequest($userId, $prompt, $context = [], $provider = 'deepseek') {
        // 1. 사용자 검증
        if (!$this->validateUser($userId)) {
            throw new Exception('Invalid user');
        }
        
        // 2. Rate limiting 체크
        if (!$this->checkRateLimit($userId)) {
            throw new Exception('Rate limit exceeded');
        }
        
        // 3. 맥락 강화
        $enhancedPrompt = $this->enhancePromptWithContext($prompt, $context, $userId);
        
        // 4. AI API 호출
        $startTime = microtime(true);
        $response = $this->callAIProvider($provider, $enhancedPrompt);
        $responseTime = (microtime(true) - $startTime) * 1000;
        
        // 5. 사용 로그 기록
        $this->logAPIUsage($userId, $provider, $response['usage'], $responseTime);
        
        return $response;
    }
    
    /**
     * AI Provider 호출
     */
    private function callAIProvider($provider, $prompt) {
        $config = $this->providers[$provider];
        
        if ($provider === 'deepseek') {
            return $this->callDeepSeek($config, $prompt);
        } elseif ($provider === 'claude') {
            return $this->callClaude($config, $prompt);
        } elseif ($provider === 'chatgpt') {
            return $this->callChatGPT($config, $prompt);
        }
        
        throw new Exception('Unsupported AI provider');
    }
    
    /**
     * DeepSeek API 호출
     */
    private function callDeepSeek($config, $prompt) {
        $ch = curl_init($config['endpoint']);
        
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . $config['api_key']
            ],
            CURLOPT_POSTFIELDS => json_encode([
                'model' => $config['model'],
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => 'You are a helpful AI assistant integrated into the Pin & Fit browser. Help users browse, search, and manage information efficiently.'
                    ],
                    [
                        'role' => 'user',
                        'content' => $prompt
                    ]
                ],
                'temperature' => 0.7,
                'max_tokens' => 2000
            ])
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($httpCode !== 200) {
            throw new Exception('DeepSeek API error: ' . $response);
        }
        
        $data = json_decode($response, true);
        
        return [
            'content' => $data['choices'][0]['message']['content'],
            'usage' => $data['usage']['total_tokens'] ?? 0,
            'provider' => 'deepseek'
        ];
    }
    
    /**
     * 맥락 강화
     */
    private function enhancePromptWithContext($prompt, $context, $userId) {
        // 사용자 프로필 로드
        $profile = $this->getUserProfile($userId);
        
        $contextStr = "User Context:\n";
        
        if (!empty($profile['interests'])) {
            $contextStr .= "- Interests: " . implode(', ', json_decode($profile['interests'], true)) . "\n";
        }
        
        if (!empty($context['currentPage'])) {
            $contextStr .= "- Current Page: " . $context['currentPage'] . "\n";
        }
        
        if (!empty($context['recentHistory'])) {
            $contextStr .= "- Recent Activity: " . implode(', ', $context['recentHistory']) . "\n";
        }
        
        return $contextStr . "\nUser Request: " . $prompt;
    }
    
    /**
     * 사용 로그 기록
     */
    private function logAPIUsage($userId, $provider, $tokensUsed, $responseTime) {
        $cost = $this->calculateCost($provider, $tokensUsed);
        
        $stmt = $this->db->prepare("
            INSERT INTO ai_api_logs 
            (user_id, api_provider, request_type, tokens_used, response_time_ms, cost) 
            VALUES (?, ?, 'chat', ?, ?, ?)
        ");
        
        $stmt->execute([$userId, $provider, $tokensUsed, $responseTime, $cost]);
    }
    
    /**
     * Rate Limiting
     */
    private function checkRateLimit($userId) {
        // 1분당 10회 제한
        $stmt = $this->db->prepare("
            SELECT COUNT(*) as count 
            FROM ai_api_logs 
            WHERE user_id = ? 
            AND created_at > DATE_SUB(NOW(), INTERVAL 1 MINUTE)
        ");
        
        $stmt->execute([$userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result['count'] < 10;
    }
}
```

##### B. FIT & PIN 매칭 API
```php
<?php
// /var/www/webapp/aiweb/api/matching/fit.php

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../classes/FitPinMatcher.php';

header('Content-Type: application/json');

// 인증 확인
$auth = new Auth($db);
$userId = $auth->validateToken($_SERVER['HTTP_AUTHORIZATION'] ?? '');

if (!$userId) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// 요청 데이터
$data = json_decode(file_get_contents('php://input'), true);

$matcher = new FitPinMatcher($db);

// FIT 점수 계산
$fitScore = $matcher->calculateFitScore(
    $userId,
    $data['content'],
    $data['contentType'] ?? 'article'
);

// 로그 기록
$matcher->logFitMatch($userId, $data['contentHash'], $fitScore);

echo json_encode([
    'success' => true,
    'fitScore' => $fitScore,
    'shouldShow' => $fitScore > 0.7,
    'factors' => $fitScore['factors']
]);
```

```php
<?php
// /var/www/webapp/aiweb/classes/FitPinMatcher.php

class FitPinMatcher {
    private $db;
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * FIT 점수 계산
     */
    public function calculateFitScore($userId, $content, $contentType) {
        $profile = $this->getUserProfile($userId);
        $behaviorData = $this->getUserBehavior($userId);
        
        $factors = [
            'topicRelevance' => $this->checkTopicMatch($content, $profile['interests']),
            'workContext' => $this->checkWorkRelevance($content, $profile['work_context']),
            'behaviorPattern' => $this->checkBehaviorMatch($content, $behaviorData),
            'timeContext' => $this->checkTimeRelevance($content, $profile['schedule'])
        ];
        
        // 가중 평균
        $score = (
            $factors['topicRelevance'] * 0.4 +
            $factors['workContext'] * 0.3 +
            $factors['behaviorPattern'] * 0.2 +
            $factors['timeContext'] * 0.1
        );
        
        return [
            'score' => round($score, 2),
            'factors' => $factors
        ];
    }
    
    /**
     * PIN 점수 계산
     */
    public function calculatePinScore($userId, $content, $userState) {
        $factors = [
            'timingAccuracy' => $this->checkTimingMatch($content, $userState['currentActivity']),
            'targetPrecision' => $this->checkTargetMatch($content, $userState['currentGoal']),
            'intentMatch' => $this->checkIntentMatch($content, $userState['recentIntents']),
            'urgencyLevel' => $this->checkUrgency($content, $userState['deadlines'])
        ];
        
        $score = (
            $factors['timingAccuracy'] * 0.35 +
            $factors['targetPrecision'] * 0.35 +
            $factors['intentMatch'] * 0.2 +
            $factors['urgencyLevel'] * 0.1
        );
        
        return [
            'score' => round($score, 2),
            'factors' => $factors
        ];
    }
    
    /**
     * 토픽 매칭
     */
    private function checkTopicMatch($content, $interests) {
        $interests = json_decode($interests, true) ?? [];
        
        if (empty($interests)) {
            return 0.5; // 기본값
        }
        
        $contentTopics = $this->extractTopics($content);
        $matchCount = count(array_intersect($contentTopics, $interests));
        
        return min($matchCount / count($interests), 1.0);
    }
    
    /**
     * 토픽 추출 (간단한 키워드 매칭)
     */
    private function extractTopics($content) {
        // 실제로는 NLP나 AI를 사용해야 하지만, 초기에는 간단한 키워드 추출
        $text = strtolower($content['title'] . ' ' . $content['description']);
        
        // 일반적인 토픽 키워드
        $topicKeywords = [
            'technology', 'business', 'health', 'science', 'art', 'sports',
            'politics', 'finance', 'education', 'entertainment', 'travel',
            'programming', 'ai', 'machine learning', 'web development'
        ];
        
        $found = [];
        foreach ($topicKeywords as $keyword) {
            if (strpos($text, $keyword) !== false) {
                $found[] = $keyword;
            }
        }
        
        return $found;
    }
}
```

---

### 🌐 3. 공식 홈페이지 개발

#### 3-1. 페이지 구성
```
/var/www/webapp/aiweb/public/
├── index.php                 # 메인 홈페이지
├── features.php              # 60가지 기능 소개
├── philosophy.php            # 철학 & 개념
├── download.php              # 다운로드
├── guide.php                 # 사용 가이드
├── privacy.php               # 개인정보 처리방침
├── terms.php                 # 이용약관
└── contact.php               # 문의
```

#### 3-2. 홈페이지 메인 화면 구성
```html
<!-- /var/www/webapp/aiweb/public/index.php -->
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Pin & Fit 브라우저 - 나를 대신해 세상과 일하는 디지털 분신</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body>
    <!-- 히어로 섹션 -->
    <section class="hero">
        <div class="container">
            <h1>AI 브라우저 비서</h1>
            <p class="tagline">
                나를 대신해 세상과 일하고, 연결하고, 걸러주고, 정확히 전달하는 디지털 분신
            </p>
            
            <div class="fit-pin-concept">
                <div class="fit">
                    <h3>FIT (적합)</h3>
                    <p>당신에게 맞는 정보만</p>
                </div>
                <div class="plus">+</div>
                <div class="pin">
                    <h3>PIN (정확)</h3>
                    <p>정확한 타이밍에</p>
                </div>
            </div>
            
            <div class="cta-buttons">
                <a href="/download.php" class="btn-primary">무료 다운로드</a>
                <a href="/features.php" class="btn-secondary">60가지 기능 보기</a>
            </div>
        </div>
    </section>
    
    <!-- 핵심 특징 -->
    <section class="key-features">
        <div class="container">
            <h2>브라우저 역사에서 처음 나오는 개념</h2>
            
            <div class="features-grid">
                <div class="feature">
                    <h3>🎯 비서 브라우저</h3>
                    <p>브라우저 자체가 AI 비서 역할</p>
                </div>
                
                <div class="feature">
                    <h3>🔄 FIT & PIN 매칭</h3>
                    <p>적합(FIT) + 정확(PIN) 이중 매칭</p>
                </div>
                
                <div class="feature">
                    <h3>📊 대시보드 시스템</h3>
                    <p>모든 기록을 한눈에</p>
                </div>
                
                <div class="feature">
                    <h3>💬 대화 기반</h3>
                    <p>모든 행동이 대화로 가능</p>
                </div>
            </div>
        </div>
    </section>
    
    <!-- 60가지 기능 미리보기 -->
    <section class="features-preview">
        <div class="container">
            <h2>60가지 핵심 기능</h2>
            
            <div class="features-categories">
                <div class="category">
                    <h3>정체성 & 시스템</h3>
                    <ul>
                        <li>비서 브라우저</li>
                        <li>FIT & PIN 매칭 엔진</li>
                        <li>대시보드 지원 시스템</li>
                    </ul>
                </div>
                
                <div class="category">
                    <h3>업무 자동화</h3>
                    <ul>
                        <li>프로젝트 단위 관리</li>
                        <li>반복 업무 자동화</li>
                        <li>웹 자동 실행</li>
                    </ul>
                </div>
                
                <div class="category">
                    <h3>정보 & 소통</h3>
                    <ul>
                        <li>콘텐츠 정제</li>
                        <li>요약 & 재구성</li>
                        <li>AI 댓글/이메일 대행</li>
                    </ul>
                </div>
                
                <div class="category">
                    <h3>마케팅 & 매칭</h3>
                    <ul>
                        <li>개인 타이밍 예측</li>
                        <li>구매 여정 추적</li>
                        <li>역제안 기능</li>
                    </ul>
                </div>
            </div>
            
            <a href="/features.php" class="btn-link">전체 60가지 기능 보기 →</a>
        </div>
    </section>
    
    <!-- CTA -->
    <section class="cta">
        <div class="container">
            <h2>지금 바로 시작하세요</h2>
            <p>Pin & Fit 브라우저로 디지털 생활을 혁신하세요</p>
            <a href="/download.php" class="btn-primary large">무료 다운로드</a>
        </div>
    </section>
    
    <footer>
        <div class="container">
            <div class="footer-links">
                <a href="/guide.php">사용 가이드</a>
                <a href="/privacy.php">개인정보 처리방침</a>
                <a href="/terms.php">이용약관</a>
                <a href="/contact.php">문의</a>
            </div>
            <p>&copy; 2026 AI Pin & Fit Browser. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
```

---

### 🔐 4. 보안 & 인증 시스템

#### 4-1. JWT 인증
```php
<?php
// /var/www/webapp/aiweb/includes/auth.php

class Auth {
    private $db;
    private $secretKey = 'your-secret-key-change-in-production'; // 환경변수로 관리
    
    public function __construct($db) {
        $this->db = $db;
    }
    
    /**
     * 사용자 등록
     */
    public function register($email, $password, $username = null) {
        // 이메일 중복 체크
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            throw new Exception('Email already exists');
        }
        
        // UUID 생성
        $uuid = $this->generateUUID();
        
        // 비밀번호 해시
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        
        // 사용자 생성
        $stmt = $this->db->prepare("
            INSERT INTO users (uuid, email, username, password_hash) 
            VALUES (?, ?, ?, ?)
        ");
        
        $stmt->execute([$uuid, $email, $username, $passwordHash]);
        
        $userId = $this->db->lastInsertId();
        
        // 프로필 초기화
        $stmt = $this->db->prepare("
            INSERT INTO user_profiles (user_id, interests, work_context) 
            VALUES (?, '[]', '{}')
        ");
        $stmt->execute([$userId]);
        
        return $userId;
    }
    
    /**
     * 로그인
     */
    public function login($email, $password) {
        $stmt = $this->db->prepare("
            SELECT id, uuid, password_hash, status 
            FROM users 
            WHERE email = ?
        ");
        
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            throw new Exception('Invalid credentials');
        }
        
        if ($user['status'] !== 'active') {
            throw new Exception('Account is not active');
        }
        
        if (!password_verify($password, $user['password_hash'])) {
            throw new Exception('Invalid credentials');
        }
        
        // JWT 토큰 생성
        $token = $this->generateToken($user['id'], $user['uuid']);
        $refreshToken = $this->generateRefreshToken($user['id']);
        
        // 세션 저장
        $this->saveSession($user['id'], $token, $refreshToken);
        
        // 마지막 로그인 업데이트
        $stmt = $this->db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        return [
            'userId' => $user['id'],
            'uuid' => $user['uuid'],
            'token' => $token,
            'refreshToken' => $refreshToken
        ];
    }
    
    /**
     * JWT 토큰 생성
     */
    private function generateToken($userId, $uuid) {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $payload = json_encode([
            'userId' => $userId,
            'uuid' => $uuid,
            'iat' => time(),
            'exp' => time() + (60 * 60 * 24) // 24시간
        ]);
        
        $base64UrlHeader = $this->base64UrlEncode($header);
        $base64UrlPayload = $this->base64UrlEncode($payload);
        
        $signature = hash_hmac(
            'sha256',
            $base64UrlHeader . "." . $base64UrlPayload,
            $this->secretKey,
            true
        );
        
        $base64UrlSignature = $this->base64UrlEncode($signature);
        
        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }
    
    /**
     * 토큰 검증
     */
    public function validateToken($authHeader) {
        if (empty($authHeader)) {
            return false;
        }
        
        // Bearer 토큰 추출
        $token = str_replace('Bearer ', '', $authHeader);
        
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }
        
        [$header, $payload, $signature] = $parts;
        
        // 서명 검증
        $validSignature = hash_hmac(
            'sha256',
            $header . "." . $payload,
            $this->secretKey,
            true
        );
        
        $validSignatureEncoded = $this->base64UrlEncode($validSignature);
        
        if ($signature !== $validSignatureEncoded) {
            return false;
        }
        
        // 페이로드 디코드
        $payloadData = json_decode($this->base64UrlDecode($payload), true);
        
        // 만료 체크
        if ($payloadData['exp'] < time()) {
            return false;
        }
        
        return $payloadData['userId'];
    }
    
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    private function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }
    
    private function generateUUID() {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
}
```

---

### 📊 5. 분석 & 통계 시스템

#### 5-1. 사용 통계 수집
```typescript
// browser/src/services/analytics-service.ts

class AnalyticsService {
  private queue: AnalyticsEvent[] = [];
  private syncInterval = 5 * 60 * 1000; // 5분마다 동기화
  
  constructor() {
    this.startSync();
  }
  
  // 이벤트 기록
  trackEvent(event: AnalyticsEvent) {
    this.queue.push({
      ...event,
      timestamp: Date.now()
    });
    
    // 큐가 100개 이상이면 즉시 동기화
    if (this.queue.length >= 100) {
      this.sync();
    }
  }
  
  // 서버 동기화
  private async sync() {
    if (this.queue.length === 0) return;
    
    // 요약 데이터만 전송 (원본 데이터는 로컬에만 저장)
    const summarized = this.summarizeEvents(this.queue);
    
    try {
      await fetch('https://aiweb.kiam.kr/api/analytics/sync.php', {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${this.getToken()}`,
          'Content-Type': 'application/json'
        },
        body: JSON.stringify(summarized)
      });
      
      this.queue = [];
    } catch (error) {
      console.error('Analytics sync failed:', error);
    }
  }
  
  // 이벤트 요약
  private summarizeEvents(events: AnalyticsEvent[]) {
    const summary = {
      totalEvents: events.length,
      sitesVisited: new Set(events.filter(e => e.type === 'page_visit').map(e => e.url)).size,
      timeSpent: events.filter(e => e.type === 'time_spent').reduce((acc, e) => acc + e.duration, 0),
      aiInteractions: events.filter(e => e.type === 'ai_interaction').length,
      fitMatchesAccepted: events.filter(e => e.type === 'fit_match' && e.accepted).length,
      pinMatchesAccepted: events.filter(e => e.type === 'pin_match' && e.accepted).length,
      automationRuns: events.filter(e => e.type === 'automation_run').length
    };
    
    return summary;
  }
  
  private startSync() {
    setInterval(() => this.sync(), this.syncInterval);
  }
}
```

---

### 🚀 6. 브라우저 자동 업데이트 시스템

#### 6-1. 버전 체크
```typescript
// browser/src/main/updater.ts

import { autoUpdater } from 'electron-updater';
import { app } from 'electron';

class BrowserUpdater {
  private updateCheckInterval = 60 * 60 * 1000; // 1시간마다 체크
  
  constructor() {
    this.setupAutoUpdater();
    this.startUpdateCheck();
  }
  
  private setupAutoUpdater() {
    // OpenServer를 업데이트 서버로 설정
    autoUpdater.setFeedURL({
      provider: 'generic',
      url: 'https://aiweb.kiam.kr/api/browser/update'
    });
    
    autoUpdater.on('update-available', (info) => {
      console.log('Update available:', info);
      this.notifyUser('새 버전이 있습니다', info.version);
    });
    
    autoUpdater.on('update-downloaded', (info) => {
      console.log('Update downloaded:', info);
      this.promptInstall();
    });
  }
  
  async checkForUpdates() {
    try {
      const result = await autoUpdater.checkForUpdates();
      return result;
    } catch (error) {
      console.error('Update check failed:', error);
    }
  }
  
  private startUpdateCheck() {
    // 시작 시 즉시 체크
    this.checkForUpdates();
    
    // 주기적 체크
    setInterval(() => {
      this.checkForUpdates();
    }, this.updateCheckInterval);
  }
  
  private notifyUser(title: string, message: string) {
    // 사용자에게 알림 표시
    // (UI 구현 필요)
  }
  
  private promptInstall() {
    // 설치 확인 다이얼로그
    // autoUpdater.quitAndInstall();
  }
}
```

#### 6-2. 서버측 업데이트 API
```php
<?php
// /var/www/webapp/aiweb/api/browser/update.php

header('Content-Type: application/json');

// 클라이언트 정보
$currentVersion = $_GET['version'] ?? '1.0.0';
$platform = $_GET['platform'] ?? 'windows';

// 최신 버전 조회
$stmt = $db->prepare("
    SELECT version, download_url, release_notes, is_mandatory 
    FROM browser_versions 
    WHERE platform = ? 
    ORDER BY released_at DESC 
    LIMIT 1
");

$stmt->execute([$platform]);
$latest = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$latest) {
    http_response_code(404);
    echo json_encode(['error' => 'No version found']);
    exit;
}

// 버전 비교
$needsUpdate = version_compare($latest['version'], $currentVersion, '>');

if ($needsUpdate) {
    echo json_encode([
        'updateAvailable' => true,
        'version' => $latest['version'],
        'downloadUrl' => $latest['download_url'],
        'releaseNotes' => $latest['release_notes'],
        'mandatory' => (bool)$latest['is_mandatory']
    ]);
} else {
    echo json_encode([
        'updateAvailable' => false,
        'currentVersion' => $currentVersion
    ]);
}
```

---

### 🔧 7. 설정 & 환경변수

#### 7-1. 서버 설정 파일
```php
<?php
// /var/www/webapp/aiweb/includes/config.php

// 데이터베이스 설정
define('DB_HOST', 'localhost');
define('DB_NAME', 'aiwebdb');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// 도메인 설정
define('BASE_URL', 'https://aiweb.kiam.kr');
define('API_URL', BASE_URL . '/api');

// SSL 인증서
define('SSL_CERT_PATH', '/var/www/kiam_ssl');

// AI API 설정 (환경변수로 관리하는 것이 좋음)
define('DEEPSEEK_API_KEY', 'sk-50bd9958ccc546b7a8307019c36a0524');
define('CLAUDE_API_KEY', ''); // 추후 설정
define('CHATGPT_API_KEY', ''); // 추후 설정

// JWT 시크릿 키 (프로덕션에서는 환경변수 사용)
define('JWT_SECRET', 'change-this-in-production-to-secure-random-string');

// 기능 플래그
define('ENABLE_VOICE_INPUT', true);
define('ENABLE_AUTO_TRANSLATION', true);
define('ENABLE_ADVANCED_ANALYTICS', true);

// Rate Limiting
define('API_RATE_LIMIT_PER_MINUTE', 60);
define('AI_RATE_LIMIT_PER_MINUTE', 10);

// 로깅
define('LOG_LEVEL', 'info'); // debug, info, warning, error
define('LOG_PATH', '/var/log/aiweb');
```

---

### 🧪 8. 테스트 계획

#### 8-1. 브라우저 테스트
```javascript
// browser/tests/ai-service.test.ts

import { AIService } from '../src/services/ai-service';

describe('AIService', () => {
  let aiService: AIService;
  
  beforeEach(() => {
    aiService = new AIService();
  });
  
  test('should send prompt to OpenServer', async () => {
    const response = await aiService.sendPrompt('Hello, AI!', {
      url: 'https://example.com',
      history: []
    });
    
    expect(response).toHaveProperty('content');
    expect(response.content).toBeTruthy();
  });
  
  test('should process chat command', async () => {
    const action = await aiService.processChatCommand('검색해줘 TypeScript 튜토리얼');
    
    expect(action.type).toBe('search');
    expect(action.query).toContain('TypeScript');
  });
});
```

#### 8-2. API 테스트
```php
<?php
// /var/www/webapp/aiweb/tests/ApiTest.php

use PHPUnit\Framework\TestCase;

class ApiTest extends TestCase {
    private $baseUrl = 'https://aiweb.kiam.kr/api';
    private $token;
    
    public function testUserRegistration() {
        $response = $this->post('/auth/register.php', [
            'email' => 'test@example.com',
            'password' => 'Test1234!',
            'username' => 'testuser'
        ]);
        
        $this->assertEquals(200, $response['status']);
        $this->assertArrayHasKey('userId', $response['data']);
    }
    
    public function testAIChat() {
        $response = $this->post('/ai/chat.php', [
            'prompt' => 'Hello, AI assistant!',
            'context' => []
        ], $this->token);
        
        $this->assertEquals(200, $response['status']);
        $this->assertArrayHasKey('content', $response['data']);
    }
    
    public function testFitMatching() {
        $response = $this->post('/matching/fit.php', [
            'content' => [
                'title' => 'TypeScript Tutorial',
                'description' => 'Learn TypeScript basics'
            ],
            'contentType' => 'article',
            'contentHash' => md5('test-content')
        ], $this->token);
        
        $this->assertEquals(200, $response['status']);
        $this->assertArrayHasKey('fitScore', $response['data']);
    }
}
```

---

### 📱 9. 크로스 플랫폼 지원

#### 9-1. Windows
```json
// electron-builder.yml
{
  "win": {
    "target": ["nsis", "portable"],
    "icon": "resources/icons/win/icon.ico",
    "artifactName": "PinFitBrowser_Windows_${version}.${ext}"
  },
  "nsis": {
    "oneClick": false,
    "allowToChangeInstallationDirectory": true,
    "createDesktopShortcut": true,
    "createStartMenuShortcut": true
  }
}
```

#### 9-2. macOS
```json
{
  "mac": {
    "target": ["dmg", "zip"],
    "icon": "resources/icons/mac/icon.icns",
    "category": "public.app-category.productivity",
    "artifactName": "PinFitBrowser_Mac_${version}.${ext}"
  },
  "dmg": {
    "title": "Pin & Fit Browser",
    "icon": "resources/icons/mac/volume.icns"
  }
}
```

---

### 🎨 10. UI/UX 디자인 가이드

#### 10-1. 디자인 원칙
- **크롬과 100% 동일한 UX**: 사용자가 새로운 학습 없이 바로 사용 가능
- **대시보드 우선**: 시작 화면은 크롬의 빈 페이지가 아닌 대시보드
- **AI 비서 항상 접근 가능**: 우측 하단 고정 버튼 또는 단축키 (Ctrl+Shift+A)
- **음성 입력 강조**: 마이크 아이콘 항상 표시
- **FIT & PIN 시각화**: 콘텐츠마다 FIT/PIN 점수 배지 표시

#### 10-2. 색상 팔레트
```css
:root {
  /* 메인 컬러 */
  --primary-color: #4F46E5;      /* 인디고 */
  --secondary-color: #10B981;    /* 그린 */
  
  /* FIT & PIN 컬러 */
  --fit-color: #8B5CF6;          /* 퍼플 (FIT) */
  --pin-color: #F59E0B;          /* 앰버 (PIN) */
  
  /* 배경 */
  --bg-primary: #FFFFFF;
  --bg-secondary: #F9FAFB;
  --bg-dark: #1F2937;
  
  /* 텍스트 */
  --text-primary: #111827;
  --text-secondary: #6B7280;
  --text-light: #9CA3AF;
}
```

---

## 📅 개발 로드맵

### Phase 1: 기반 구축 (2주)
- [ ] 프로젝트 초기 설정
- [ ] 데이터베이스 스키마 생성
- [ ] OpenServer 기본 API 구축
- [ ] Electron 브라우저 뼈대 생성

### Phase 2: 핵심 기능 개발 (4주)
- [ ] AI Gateway 구현 (DeepSeek 연동)
- [ ] 대시보드 UI 개발
- [ ] AI 채팅 인터페이스
- [ ] FIT & PIN 매칭 엔진 (기본)
- [ ] 로컬 데이터 금고

### Phase 3: 고급 기능 (4주)
- [ ] 음성 입력
- [ ] 프로젝트 단위 관리
- [ ] 자동화 스크립트
- [ ] 콘텐츠 필터링
- [ ] 통계 & 분석

### Phase 4: 테스트 & 최적화 (2주)
- [ ] 단위 테스트
- [ ] 통합 테스트
- [ ] 성능 최적화
- [ ] 보안 검토

### Phase 5: 배포 준비 (1주)
- [ ] 설치 파일 빌드
- [ ] 공식 홈페이지 완성
- [ ] 문서 작성
- [ ] 베타 테스트

---

## 🚀 빠른 시작 가이드

### 1. 서버 설정
```bash
# aiweb 디렉토리로 이동
cd /var/www/webapp/aiweb

# 데이터베이스 생성
mysql -u root -p
CREATE DATABASE aiwebdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit

# 스키마 적용
mysql -u root -p aiwebdb < sql/schema.sql

# Apache 가상 호스트 설정
# (별도 설정 필요)
```

### 2. 브라우저 개발 환경 설정
```bash
# 브라우저 디렉토리 생성
mkdir -p browser
cd browser

# Node.js 프로젝트 초기화
npm init -y

# 필수 패키지 설치
npm install electron electron-builder
npm install react react-dom
npm install typescript @types/node @types/react
npm install -D webpack webpack-cli

# 개발 시작
npm run dev
```

### 3. 첫 빌드
```bash
# Windows용 빌드
npm run build:win

# Mac용 빌드
npm run build:mac

# 빌드 결과물을 서버에 업로드
cp dist/*.exe /var/www/webapp/aiweb/public/downloads/
```

---

## 📝 개발 시 주의사항

### 1. 보안
- **API Key 절대 노출 금지**: 브라우저 코드에 API 키 하드코딩 금지
- **반드시 OpenServer 경유**: AI API 직접 호출 금지
- **데이터 암호화**: 로컬 저장소 암호화 필수
- **JWT 토큰 관리**: 토큰 만료 처리 철저히

### 2. 성능
- **로컬 우선**: 가능한 한 로컬에서 처리
- **비동기 처리**: UI 블로킹 방지
- **캐싱 활용**: 반복 요청 최소화
- **레이트 리밋**: API 호출 제한 준수

### 3. 사용자 경험
- **크롬과 동일한 UX**: 사용자 혼란 최소화
- **빠른 응답**: 로딩 시간 최소화
- **명확한 피드백**: 모든 액션에 피드백 제공
- **오프라인 지원**: 인터넷 없어도 기본 기능 작동

### 4. 데이터 프라이버시
- **최소 수집**: 필요한 데이터만 수집
- **요약 전송**: 원본 데이터는 서버로 보내지 않음
- **동의 기반**: 모든 데이터 수집은 사용자 동의 필요
- **투명성**: 데이터 사용 내역 공개

---

## 🎯 60가지 기능 구현 체크리스트

### 정체성 & 시스템 (1-6)
- [ ] 1. 비서 브라우저
- [ ] 2. FIT & PIN 매칭 엔진
- [ ] 3. 대시보드 지원 시스템
- [ ] 4. 브라우저-챗봇 통합
- [ ] 5. 개인 행동 학습
- [ ] 6. 시간 절약 필터

### 업무 (7-9)
- [ ] 7. 프로젝트 단위 관리
- [ ] 8. 반복 업무 자동화
- [ ] 9. 웹 자동 실행

### 정보 & 소통 (10-14)
- [ ] 10. 콘텐츠 정제
- [ ] 11. 요약·재구성
- [ ] 12. AI 댓글/의견 대행
- [ ] 13. 이메일·DM 대행
- [ ] 14. 양방향 중개

### 마케팅 (15-18)
- [ ] 15. 광고 해석 AI
- [ ] 16. 사용자 FIT 매칭
- [ ] 17. 공급자 PIN 매칭
- [ ] 18. 성과 기반 과금

### 데이터 & 보안 (19-21, 49-52)
- [ ] 19. 데이터 주권
- [ ] 20. 데이터 보상
- [ ] 21. 개인 데이터 금고
- [ ] 49. 익명 집단 학습
- [ ] 50. 데이터 사용 로그
- [ ] 51. 피싱·사기 차단
- [ ] 52. 신원 보호 레이어

### 연결 & 매칭 (22-23)
- [ ] 22. 사람-사람 매칭
- [ ] 23. 수요-공급 연결

### UX & 확장 (24-26, 53-55)
- [ ] 24. 무설명 UX
- [ ] 25. 초경량 브라우저
- [ ] 26. OS·앱 연계
- [ ] 53. 플러그인 마켓
- [ ] 54. 기업용 비서 모드
- [ ] 55. 개인 브랜드 모드

### 신뢰 & 진화 (27-30)
- [ ] 27. 행동 기반 신뢰도
- [ ] 28. 스스로 진화
- [ ] 29. 스트레스 제거
- [ ] 30. 디지털 분신

### 고급 입력 & 판단 (31-37)
- [ ] 31. 음성 기반 브라우징
- [ ] 32. 맥락 연속 명령
- [ ] 33. 다중 의도 해석
- [ ] 34. 선택 보조 AI
- [ ] 35. 리스크 경고 시스템
- [ ] 36. 마감 예측 AI
- [ ] 37. 업무 우선순위 재정렬

### 기록 & 콘텐츠 (38-41)
- [ ] 38. 자동 회의 기록
- [ ] 39. 생각 캡처 기능
- [ ] 40. 개인화 뉴스 편집
- [ ] 41. 진위 판별 AI

### 소통 & 감정 (42-44, 58-60)
- [ ] 42. 감정 톤 조절
- [ ] 43. 갈등 완충 AI
- [ ] 44. 공개/비공개 판단
- [ ] 58. 번아웃 감지
- [ ] 59. 동기 회복 제안
- [ ] 60. "나 대신 판단" 모드

### 마케팅 고급 (45-48)
- [ ] 45. 개인 타이밍 예측
- [ ] 46. 구매 여정 추적
- [ ] 47. 역제안 기능
- [ ] 48. 개인 혜택 큐레이션

### 학습 (56-57)
- [ ] 56. 자기계발 분석
- [ ] 57. 목표 달성 추적

---

## 📞 개발 지원 & 문의

- **이메일**: dev@aiweb.kiam.kr
- **문서**: https://aiweb.kiam.kr/docs
- **GitHub**: (TBD)

---

## 📄 라이센스

이 프로젝트는 테스트 및 내부 사용 목적으로 개발되고 있습니다.
상용 배포 전에 라이센스 정책을 별도로 수립할 예정입니다.

---

**최종 업데이트**: 2026-01-11
**문서 버전**: 1.0.0
