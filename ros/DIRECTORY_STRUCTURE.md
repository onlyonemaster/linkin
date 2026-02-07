# ROS Directory Structure

## 📁 전체 구조

```
ros/
├── public/              # 웹 루트 (Apache DocumentRoot)
│   ├── index.php       # 프론트 컨트롤러
│   ├── .htaccess       # Apache 리라이트 규칙
│   └── assets/         # 정적 파일 (CSS, JS, images)
│
├── api/                # API 엔드포인트
│   ├── health.php      # 헬스 체크
│   ├── persons/        # 인물 관리 API
│   ├── interactions/   # 상호작용 API
│   └── trigger.php     # AI 트리거 API
│
├── config/             # 설정 파일
│   ├── database.php    # DB 연결 설정
│   ├── app.php         # 애플리케이션 설정
│   └── openai.php      # OpenAI API 설정
│
├── core/               # 핵심 비즈니스 로직
│   ├── Database.php    # DB 연결 클래스
│   ├── Router.php      # 라우팅 시스템
│   ├── Request.php     # HTTP 요청 처리
│   ├── Response.php    # HTTP 응답 처리
│   └── Model.php       # 베이스 모델 클래스
│
├── agents/             # AI 에이전트
│   ├── RecognitionAgent.php     # 인식 에이전트
│   ├── UnderstandingAgent.php   # 이해 에이전트
│   ├── DecisionAgent.php        # 결정 에이전트
│   ├── StrategyAgent.php        # 전략 에이전트
│   ├── GenerationAgent.php      # 생성 에이전트
│   ├── ExecutionAgent.php       # 실행 에이전트
│   └── LearningAgent.php        # 학습 에이전트
│
├── utils/              # 유틸리티 함수
│   ├── Validator.php   # 입력 검증
│   ├── Logger.php      # 로깅
│   └── Helper.php      # 헬퍼 함수
│
├── database/           # 데이터베이스 관련
│   ├── migrations/     # 스키마 마이그레이션
│   └── seeds/          # 샘플 데이터
│
├── docs/               # 설계 문서
│   ├── 01_종합설계도.md
│   ├── 02_시스템아키텍처.md
│   ├── 03_데이터베이스설계.md
│   ├── 04_AI에이전트설계.md
│   ├── 05_ROP프로세스.md
│   ├── 06_API설계.md
│   ├── 07_UI_UX설계.md
│   ├── 08_보안설계.md
│   ├── 09_배포인프라.md
│   ├── 10_개발로드맵.md
│   └── README.md
│
└── logs/               # 로그 파일
    ├── app.log         # 애플리케이션 로그
    ├── error.log       # 에러 로그
    └── api.log         # API 호출 로그
```

## 📂 디렉토리 설명

### `public/` - 웹 루트
- **목적**: 브라우저에서 직접 접근 가능한 파일
- **DocumentRoot**: Apache 가상호스트의 DocumentRoot
- **보안**: 이 디렉토리 외부 파일은 웹에서 직접 접근 불가

**주요 파일**:
- `index.php`: 모든 요청의 진입점 (프론트 컨트롤러 패턴)
- `.htaccess`: URL 리라이팅 규칙

### `api/` - API 엔드포인트
- **목적**: RESTful API 구현
- **네이밍**: 리소스 중심 (persons, interactions 등)
- **응답**: JSON 형식

**구조**:
```
api/
├── health.php          # GET /api/health - 시스템 상태
├── persons/
│   ├── list.php        # GET /api/persons - 인물 목록
│   ├── get.php         # GET /api/persons/{id} - 인물 상세
│   ├── create.php      # POST /api/persons - 인물 생성
│   └── update.php      # PUT /api/persons/{id} - 인물 수정
└── trigger.php         # POST /api/trigger - AI 트리거
```

### `config/` - 설정 파일
- **목적**: 환경별 설정 관리
- **보안**: 민감 정보 포함 (DB 비밀번호, API 키 등)
- **Git**: `.gitignore`에 추가 권장

**주요 파일**:
- `database.php`: MariaDB 연결 정보
- `app.php`: 애플리케이션 전역 설정
- `openai.php`: OpenAI API 키 및 설정

### `core/` - 핵심 시스템
- **목적**: 프레임워크 역할의 핵심 클래스
- **패턴**: MVC, Dependency Injection 등
- **재사용**: 모든 모듈에서 사용

**주요 클래스**:
- `Database.php`: PDO 기반 DB 연결 싱글톤
- `Router.php`: URL → 컨트롤러 매핑
- `Model.php`: 베이스 모델 (CRUD 기본 구현)

### `agents/` - AI 에이전트
- **목적**: ROS의 7개 AI 에이전트 구현
- **설계**: 각 에이전트는 독립적으로 작동
- **통신**: OpenAI GPT-4 API 사용

**7개 에이전트**:
1. `RecognitionAgent`: 상황 인식
2. `UnderstandingAgent`: 컨텍스트 이해
3. `DecisionAgent`: 행동 결정
4. `StrategyAgent`: 전략 수립
5. `GenerationAgent`: 메시지 생성
6. `ExecutionAgent`: 실행 관리
7. `LearningAgent`: 학습 및 피드백

### `utils/` - 유틸리티
- **목적**: 공통 함수 및 헬퍼
- **재사용**: 여러 모듈에서 사용

**주요 유틸**:
- `Validator.php`: 입력 검증 (이메일, 전화번호 등)
- `Logger.php`: 로깅 시스템
- `Helper.php`: 날짜 포맷, 문자열 처리 등

### `database/` - 데이터베이스
- **목적**: DB 스키마 및 데이터 관리
- **버전 관리**: Git으로 마이그레이션 추적

**구조**:
- `migrations/`: 스키마 변경 이력
- `seeds/`: 개발/테스트용 샘플 데이터

### `docs/` - 문서
- **목적**: 설계 문서 및 개발 가이드
- **유지보수**: 코드 변경 시 문서도 업데이트

### `logs/` - 로그
- **목적**: 애플리케이션 로그 저장
- **권한**: Apache 쓰기 권한 필요 (apache:apache)
- **로테이션**: 주기적 로그 정리 권장

---

## 🔐 보안 고려사항

### 웹 접근 제한
- **허용**: `public/` 디렉토리만
- **금지**: `config/`, `core/`, `agents/` 등은 웹에서 직접 접근 불가
- **방법**: Apache DocumentRoot를 `public/`로 설정

### 파일 권한
```bash
# 디렉토리: 755
chmod 755 ros/api ros/config ros/core ros/agents ros/utils

# PHP 파일: 644
find ros/ -name "*.php" -type f -exec chmod 644 {} \;

# 로그 디렉토리: 775 (Apache 쓰기 필요)
chmod 775 ros/logs
chown apache:apache ros/logs

# public 디렉토리: 755
chmod 755 ros/public
```

### Git 보안
```gitignore
# .gitignore에 추가
/ros/config/database.php
/ros/config/openai.php
/ros/logs/*.log
```

---

## 📦 개발 가이드

### 새 API 엔드포인트 추가
1. `/ros/api/` 하위에 파일 생성
2. `core/Router.php`에 라우트 등록
3. 테스트 및 문서화

### 새 AI 에이전트 추가
1. `/ros/agents/`에 클래스 생성
2. OpenAI API 통합
3. 프롬프트 엔지니어링

### 데이터베이스 변경
1. `/ros/database/migrations/`에 새 파일 생성
2. 마이그레이션 실행
3. Seed 데이터 업데이트 (필요시)

---

**생성일**: 2026-02-07  
**상태**: ✅ 완료
