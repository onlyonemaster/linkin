# OnlyCode - AI가 AI를 조직해 코드를 개발하는 플랫폼

## 🚀 개요

OnlyCode는 AI가 AI를 조직화하여 자율적으로 코드를 개발하는 혁신적인 플랫폼입니다.

### 핵심 특징
- **AI 조직 구조**: Orchestrator(AI CEO)가 Planner, Code, Verifier, Memory, Generalist 에이전트를 조율
- **Protocol 0**: 8단계 자동화 작업 흐름 (RECEIVE → UNDERSTAND → PLAN → EXECUTE → VERIFY → HANDOFF → MEMORIZE → REPORT)
- **장기 기억 시스템**: 3단계 기억 구조 (인덱스 → 목차 → 원문)
- **Never Stuck**: 실패 시 자동 협업을 통해 문제 해결
- **자기 개선**: 시간이 갈수록 학습하고 똑똑해짐

## 📋 시스템 요구사항

### Linux 환경 (프로덕션)
- Apache 2.4+
- PHP 8.0+
- MariaDB 10.5+
- Composer
- SSL 인증서 (/var/www/kiam_ssl)

### Windows 환경 (개발/배포)
- XAMPP 또는 Laragon
- PHP 8.0+
- MySQL/MariaDB
- Composer

## 🛠️ 설치 방법

### Linux 설치

```bash
# 1. 저장소 클론
cd /var/www/webapp/code

# 2. 의존성 설치
composer install

# 3. 환경 설정
cp .env.example .env
nano .env  # 데이터베이스 및 API 키 설정

# 4. 데이터베이스 설정
mysql -u root -p < database/schema.sql
mysql -u root -p < database/seeds.sql

# 5. 권한 설정
chmod -R 775 storage
chown -R www-data:www-data storage

# 6. Apache 설정
# doc/PROJECT_SETUP.md 참고하여 VirtualHost 설정

# 7. 서비스 시작
systemctl restart apache2
```

### Windows 설치 (단일 설치 파일)

1. `OnlyCode-Setup.exe` 다운로드
2. 설치 프로그램 실행
3. 설치 경로 선택 (기본: C:\OnlyCode)
4. 자동으로 다음 항목 설치:
   - PHP 8.0
   - MariaDB
   - Apache
   - 필요한 모든 의존성
5. 설치 완료 후 자동으로 웹 브라우저에서 `http://localhost:8080` 열림

## ⚙️ 환경 설정 (.env)

```env
# 데이터베이스
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=codedb
DB_USERNAME=onlycode_user
DB_PASSWORD=your_password

# AI API 키
DEEPSEEK_API_KEY=sk-50bd9958ccc546b7a8307019c36a0524
PEXELS_API_KEY=xbPJrrW1QIRS34CUdMpYDHNLMCrkj3lin1veCs8iQwOsFVCk49USG0C5
CLAUDE_API_KEY=your_claude_api_key

# SSL 인증서 경로
SSL_CERT_PATH=/var/www/kiam_ssl/cert.pem
SSL_KEY_PATH=/var/www/kiam_ssl/key.pem
SSL_CHAIN_PATH=/var/www/kiam_ssl/chain.pem
```

## 📡 API 사용법

### 1. 에이전트 상태 확인

```bash
curl https://onlycode.kiam.kr/api/v1/agents/status
```

응답:
```json
{
  "success": true,
  "data": {
    "agents": [
      {"agent_id": "agent_orchestrator", "name": "Orchestrator", "type": "orchestrator", "status": "active"},
      {"agent_id": "agent_planner", "name": "Planner", "type": "planner", "status": "active"},
      ...
    ],
    "total": 6
  }
}
```

### 2. 프로젝트 생성

```bash
curl -X POST https://onlycode.kiam.kr/api/v1/projects \
  -H "Content-Type: application/json" \
  -d '{
    "name": "My Todo App",
    "description": "간단한 할일 관리 앱",
    "config": {
      "language": "php",
      "framework": "none"
    }
  }'
```

### 3. 코드 생성 요청

```bash
curl -X POST https://onlycode.kiam.kr/api/v1/code/generate \
  -H "Content-Type: application/json" \
  -d '{
    "project_id": "proj_12345",
    "description": "사용자 인증 API 생성",
    "requirements": [
      "JWT 기반 인증",
      "회원가입/로그인 기능",
      "비밀번호 암호화"
    ]
  }'
```

## 🏗️ 아키텍처

```
┌─────────────────────────────────────────────────────────────┐
│                    OnlyCode Platform                         │
├─────────────────────────────────────────────────────────────┤
│  Layer 1: API Gateway                                        │
│  ├─ REST API Endpoints                                       │
│  └─ Authentication & Rate Limiting                           │
├─────────────────────────────────────────────────────────────┤
│  Layer 2: Orchestrator Core (AI CEO)                        │
│  ├─ Protocol 0 Implementation                                │
│  ├─ Agent Coordination                                       │
│  └─ Task Management                                          │
├─────────────────────────────────────────────────────────────┤
│  Layer 3: AI Agents                                          │
│  ├─ Planner Agent  (작업 계획)                              │
│  ├─ Code Agent     (코드 생성)                              │
│  ├─ Verifier Agent (검증)                                    │
│  ├─ Memory Agent   (기억 관리)                              │
│  └─ Generalist     (협업)                                    │
├─────────────────────────────────────────────────────────────┤
│  Layer 4: AI Services                                        │
│  ├─ DeepSeek API (주 AI 모델)                               │
│  ├─ Claude API   (협업 AI)                                  │
│  └─ Pexels API   (이미지)                                    │
├─────────────────────────────────────────────────────────────┤
│  Layer 5: Memory System                                      │
│  ├─ Level 1: Index (MariaDB)                                │
│  ├─ Level 2: TOC (JSON)                                      │
│  └─ Level 3: Content (Files)                                │
├─────────────────────────────────────────────────────────────┤
│  Layer 6: Storage & Database                                 │
│  ├─ MariaDB (관계형 데이터)                                 │
│  ├─ File Storage (기억, 로그, 캐시)                        │
│  └─ Session Management                                       │
└─────────────────────────────────────────────────────────────┘
```

## 📚 문서

- [전체 개요](doc/00_전체개요.md)
- [시스템 아키텍처](doc/01_시스템_아키텍처.md)
- [AI 에이전트 조직](doc/02_AI_에이전트_조직.md)
- [Orchestrator Core](doc/03_Orchestrator_Core.md)
- [장기 기억 시스템](doc/04_장기기억_시스템.md)
- [협업 시스템](doc/05_협업_시스템.md)
- [개발 가이드](doc/12_개발_가이드.md)
- [Windows 배포](doc/14_윈도우_배포_시스템.md)

## 🔒 보안

- API 키는 `.env` 파일에 저장 (chmod 600)
- `.htaccess`로 민감한 파일 접근 차단
- DocumentRoot는 `public/` 디렉토리로 제한
- SSL/TLS 필수 (프로덕션)
- SQL Injection 방지 (PDO Prepared Statements)

## 🧪 테스트

```bash
# 단위 테스트
composer test

# API 테스트
bash tests/api_test.sh
```

## 📊 모니터링

- 로그 위치: `/var/www/webapp/code/storage/logs/`
- 주요 로그 파일:
  - `orchestrator.log` - Orchestrator 작업 로그
  - `agents.log` - 에이전트 작업 로그
  - `api.log` - API 요청/응답 로그
  - `error.log` - 에러 로그

## 🤝 기여

OnlyCode는 AI가 AI를 위해 개발하는 플랫폼이지만, 인간 개발자의 기여도 환영합니다!

1. Fork the repository
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📄 라이선스

MIT License - 자유롭게 사용, 수정, 배포 가능

## 👨‍💻 개발자

- **조은** - OnlyCode Creator
- **아리** - AI 설계 및 개발 지원

## 🔗 링크

- 웹사이트: https://onlycode.kiam.kr
- 문서: https://onlycode.kiam.kr/docs
- 이슈 트래커: https://github.com/onlycode/issues
- 이메일: support@kiam.kr

## 🎯 로드맵

### Phase 1: 기반 구축 (✅ 완료)
- 핵심 아키텍처 설계
- 데이터베이스 스키마
- API 프레임워크
- 기본 에이전트 시스템

### Phase 2: AI 통합 (🔄 진행 중)
- DeepSeek API 통합
- Claude API 협업 시스템
- 메모리 시스템 고도화
- Protocol 0 최적화

### Phase 3: 플랫폼화 (📋 예정)
- 웹 UI 개발
- 사용자 인증 시스템
- 프로젝트 관리 대시보드
- 실시간 모니터링

### Phase 4: 자기 개선 (📋 예정)
- 학습 알고리즘
- 패턴 인식
- 자동 최적화
- 성능 개선

### Phase 5: Windows 배포 (📋 예정)
- Inno Setup 통합
- 올인원 설치 파일
- 자동 업데이트
- 설치 마법사

---

**OnlyCode** - *AI가 AI를 조직해서 코드를 만드는 새로운 시대*
