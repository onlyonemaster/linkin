# 🗺️ OnlyCode 전체 개발 로드맵

## 📍 프로젝트 개요

**OnlyCode**: AI가 AI를 조직하여 코드를 만드는 혁신적인 플랫폼

- **도메인**: https://onlycode.kiam.kr
- **프로젝트 위치**: /var/www/webapp/code
- **시작일**: 2026-01-01
- **현재 상태**: Phase 0 완료 (백엔드 API 완성)

---

## 🎯 핵심 목표

1. **Never Stuck**: AI가 막히면 다른 AI에게 도움 요청
2. **영구 기억**: 모든 작업을 기억하고 학습
3. **자동 협업**: Orchestrator가 5개 전문 AI 조직
4. **Windows 올인원**: 단일 설치 파일로 쉬운 배포

---

## 📊 현재 상태 (2026-01-14)

### ✅ 완료된 것
```
백엔드:
✅ 설계 문서 18개 (200+ 페이지)
✅ 데이터베이스 codedb (14개 테이블, 20+ 레코드)
✅ RESTful API (5개 엔드포인트 작동)
✅ AI 에이전트 6개 등록 (Orchestrator + 5 전문)
✅ Protocol 0 구조 (8단계 워크플로우)
✅ 메모리 시스템 3단계 구조
✅ Apache + SSL 설정 (onlycode.kiam.kr)

서버:
✅ PHP 8.0
✅ MariaDB 10.6
✅ Apache 2.4 (포트 80, 443)
✅ SSL 인증서 (/var/www/kiam_ssl)

테스트:
✅ API 테스트 100% 통과
✅ 데이터베이스 연결 성공
✅ 에이전트 상태 확인 가능
```

### ❌ 아직 없는 것
```
프론트엔드:
❌ 웹 UI (로그인, 대시보드)
❌ 관리자 페이지
❌ 프로젝트 관리 화면
❌ 코드 생성 인터페이스

기능:
❌ 실제 코드 생성 (DeepSeek API 연동)
❌ AI 협업 시스템 (Claude 연동)
❌ 메모리 시스템 활성화
❌ 사용자 인증 시스템

배포:
❌ DNS 매핑 (외부 접속 불가)
❌ Windows 설치 파일
```

---

## 📅 전체 개발 일정

### Phase 0: 기반 구축 ✅ (완료)
```
기간: 2026-01-01 ~ 2026-01-14 (2주)
상태: 100% 완료
담당: 아리 (AI Developer)

완료 항목:
✅ 프로젝트 초기화 및 구조 설계
✅ 설계 문서 18개 작성
✅ 데이터베이스 스키마 설계 및 구축
✅ API 프레임워크 개발
✅ AI 에이전트 구조 구현
✅ Apache VirtualHost 설정
✅ SSL 인증서 적용
✅ 전체 테스트 및 검증

산출물:
- 설계 문서: doc/*.md
- 데이터베이스: codedb (14 테이블)
- API: src/API/*.php (3개 컨트롤러)
- 에이전트: src/Agents/*.php (5개)
- 설정: .env, composer.json, Apache conf

성과:
- 200+ 페이지 설계 문서
- 3,000+ 라인 코드
- 100% 테스트 통과
```

---

### Phase 1: 웹 UI 기초 🔄 (다음 단계)
```
기간: 2026-01-15 ~ 2026-01-28 (2주)
우선순위: ⭐⭐⭐⭐⭐ (최우선)
예상 소요: 7-10일
담당: 조은 + 아리

목표: 브라우저로 접속 가능한 관리자 페이지

개발 항목:
[ ] 1.1 로그인 시스템 (2일)
    - 로그인 페이지 UI (HTML/CSS/Bootstrap)
    - PHP 세션 관리
    - 비밀번호 암호화 (bcrypt)
    - 로그아웃 및 세션 만료

[ ] 1.2 관리자 대시보드 (3일)
    - 대시보드 메인 화면
    - AI 에이전트 상태 카드 (6개)
    - 프로젝트 통계 차트 (Chart.js)
    - 최근 작업 타임라인
    - 실시간 데이터 업데이트 (AJAX)

[ ] 1.3 공통 레이아웃 (2일)
    - Header (로고, 메뉴, 사용자 정보)
    - Sidebar (내비게이션 메뉴)
    - Footer (저작권, 버전 정보)
    - 반응형 디자인 (모바일 지원)
    - 다크 모드 (선택)

[ ] 1.4 프로젝트 관리 UI (3일)
    - 프로젝트 목록 테이블
    - 프로젝트 생성 모달
    - 프로젝트 상세 페이지
    - 검색 및 필터링
    - 페이지네이션

기술 스택:
- 프론트엔드: HTML5, CSS3, Bootstrap 5.3
- JavaScript: jQuery 3.7 + Vanilla JS
- 차트: Chart.js 4.0
- 아이콘: Font Awesome 6.0
- 백엔드: PHP 8.0 (기존 API 활용)

의존성:
- ✅ Phase 0 완료
- ✅ Apache 실행 중
- ✅ 데이터베이스 준비 완료

완료 기준:
✓ https://onlycode.kiam.kr 브라우저 접속 가능
✓ 관리자 계정으로 로그인 성공
✓ 대시보드에서 에이전트 상태 표시
✓ 프로젝트 CRUD 작동
✓ 반응형 디자인 작동

예상 문제:
- DNS 설정 필요 (외부 접속)
- CORS 이슈 (API 호출)
- 세션 타임아웃 설정

데이터베이스 추가:
- users 테이블 생성 필요
- user_sessions 테이블 필요

파일 구조:
/var/www/webapp/code/public/
├── admin/
│   ├── login.php
│   ├── dashboard.php
│   ├── projects.php
│   └── logout.php
├── assets/
│   ├── css/
│   │   ├── bootstrap.min.css
│   │   ├── style.css
│   │   └── dashboard.css
│   ├── js/
│   │   ├── jquery.min.js
│   │   ├── bootstrap.bundle.min.js
│   │   ├── chart.min.js
│   │   └── dashboard.js
│   └── img/
│       └── logo.png
└── index.php (기존 API 라우터)
```

---

### Phase 2: 코드 생성 UI 🔜
```
기간: 2026-01-29 ~ 2026-02-11 (2주)
우선순위: ⭐⭐⭐⭐
예상 소요: 7-10일

목표: 코드 생성 요청 및 결과 확인 가능

개발 항목:
[ ] 2.1 코드 생성 요청 폼 (2일)
    - 프로젝트 선택 드롭다운
    - 요구사항 입력 (Rich Text Editor - TinyMCE)
    - 기술 스택 체크박스 (PHP, Python, JS 등)
    - 우선순위 선택 (High, Normal, Low)
    - 파일 첨부 (참고 자료)

[ ] 2.2 진행 상황 모니터링 (3일)
    - 실시간 진행률 Progress Bar
    - Protocol 0 단계별 상태 표시
      (RECEIVE → UNDERSTAND → PLAN → EXECUTE → VERIFY → HANDOFF → MEMORIZE → REPORT)
    - 에이전트 활동 로그 (실시간 업데이트)
    - WebSocket 연결 (socket.io 또는 PHP Ratchet)
    - 취소 버튼

[ ] 2.3 결과 표시 및 다운로드 (2일)
    - 생성된 코드 Syntax Highlight (Prism.js)
    - 파일별 탭 구조
    - 전체 다운로드 (ZIP 파일)
    - 파일별 다운로드
    - 코드 복사 버튼
    - 코드 미리보기

[ ] 2.4 에러 처리 및 재시도 (2일)
    - 에러 메시지 모달
    - 수동 재시도 버튼
    - AI 협업 요청 UI
    - 상세 로그 보기 (접기/펼치기)
    - 문제 리포트 전송

기술 스택:
- Rich Text: TinyMCE 6
- Syntax Highlight: Prism.js
- WebSocket: PHP Ratchet 또는 socket.io
- ZIP 생성: PHP ZipArchive

의존성:
- ✅ Phase 1 완료 (로그인, 프로젝트 관리)
- 🔲 WebSocket 서버 구축 필요
- 🔲 /api/v1/code/generate API 완성 필요

완료 기준:
✓ 코드 생성 요청 UI 작동
✓ 진행 상황 실시간 표시
✓ 생성된 코드 표시 및 다운로드
✓ 에러 처리 정상 작동

예상 문제:
- WebSocket 서버 구축 (별도 프로세스)
- 긴 작업 시간 (30초 이상)
- 브라우저 새로고침 시 진행 상황 유지
```

---

### Phase 3: Protocol 0 완전 통합 🔜
```
기간: 2026-02-12 ~ 2026-02-25 (2주)
우선순위: ⭐⭐⭐⭐
예상 소요: 10-14일

목표: 실제로 AI가 코드를 생성

개발 항목:
[ ] 3.1 Orchestrator 실제 작동 (3일)
    - RECEIVE: 요청 받기 및 파싱
    - UNDERSTAND: 요구사항 분석
    - PLAN: Planner Agent에게 작업 분해 요청
    - EXECUTE: Code Agent에게 코드 생성 요청
    - VERIFY: Verifier Agent로 검증
    - HANDOFF: 실패 시 Generalist에게 협업 요청
    - MEMORIZE: Memory에 저장
    - REPORT: 결과 리포트 생성

[ ] 3.2 DeepSeek API 연동 (2일)
    - API 키 관리 (.env에서 로드)
    - POST 요청 구성 (모델: deepseek-chat)
    - 프롬프트 엔지니어링
    - 응답 파싱 (JSON 또는 텍스트)
    - 토큰 사용량 추적
    - 에러 핸들링 (Rate Limit, Timeout)
    - 재시도 로직 (exponential backoff)

[ ] 3.3 에이전트 간 통신 (3일)
    - 작업 큐 시스템 (tasks 테이블 활용)
    - Planner → Code Agent 작업 전달
    - Code Agent → Verifier 검증 요청
    - Verifier → Orchestrator 피드백
    - 메시지 형식 표준화 (JSON)
    - 상태 업데이트 (pending → running → completed)

[ ] 3.4 작업 큐 및 스케줄러 (2일)
    - 비동기 작업 처리 (PHP exec 백그라운드)
    - 우선순위 큐 (priority 컬럼 활용)
    - 동시 작업 제한 (max_concurrent_tasks 설정)
    - 작업 타임아웃 (sandbox_timeout 300초)
    - 실패 시 재시도 (max_handoff_attempts 3회)

[ ] 3.5 통합 테스트 (3일)
    - End-to-End 테스트 (요청 → 결과)
    - 단순 작업 테스트 ("Hello World")
    - 중간 작업 테스트 ("To-Do App")
    - 복잡 작업 테스트 ("REST API")
    - 실패 시나리오 테스트
    - 성능 측정 (평균 응답 시간)
    - 부하 테스트 (동시 요청 10개)

기술 스택:
- AI API: DeepSeek API (api.deepseek.com)
- 작업 큐: PHP + MariaDB (tasks 테이블)
- 비동기: PHP exec 백그라운드 또는 Supervisor

의존성:
- ✅ Phase 2 완료 (코드 생성 UI)
- ✅ DeepSeek API 키 (sk-50bd9958ccc546b7a8307019c36a0524)
- 🔲 작업 스케줄러 구축

완료 기준:
✓ 실제 코드 생성 성공
✓ Protocol 0 전체 단계 작동
✓ 각 단계 로그 기록
✓ 평균 응답 시간 < 30초
✓ 에러율 < 5%

예상 문제:
- DeepSeek API Rate Limit
- 긴 응답 시간 (20-30초)
- 비동기 작업 관리
- 코드 파싱 오류
```

---

### Phase 4: 협업 시스템 (Never Stuck) 🔜
```
기간: 2026-02-26 ~ 2026-03-11 (2주)
우선순위: ⭐⭐⭐
예상 소요: 10-14일

목표: AI가 막히면 다른 AI에게 도움 요청

개발 항목:
[ ] 4.1 Generalist Agent (Claude) 연동 (3일)
    - Claude API 통합 (api.anthropic.com)
    - API 키 관리 (.env)
    - 요청 포맷 변환 (DeepSeek → Claude)
    - 응답 파싱 및 통합
    - 토큰 사용량 추적
    - 비용 관리 (Claude는 유료)

[ ] 4.2 Handoff 프로토콜 (3일)
    - 실패 감지 로직 (3회 재시도 후 실패)
    - 협업 요청 생성 (collaborations 테이블)
    - 컨텍스트 전달 (이전 시도 내역)
    - Claude에게 도움 요청
    - 결과 통합 및 재시도
    - 협업 성공/실패 기록

[ ] 4.3 자동 재시도 및 복구 (2일)
    - 최대 3회 재시도 (max_handoff_attempts)
    - exponential backoff (1초, 2초, 4초)
    - 다른 에이전트 시도 (Code Agent → Generalist)
    - 최종 실패 시 사용자 알림
    - 수동 개입 옵션

[ ] 4.4 협업 기록 및 학습 (2일)
    - 협업 이력 저장 (collaborations 테이블)
    - 성공/실패 패턴 분석
    - 유사 문제 검색 (memories 테이블)
    - 자동 학습 (patterns 테이블)
    - 대시보드에 협업 통계 표시

기술 스택:
- AI API: Claude API (Anthropic)
- 협업 로직: PHP + DeepSeek + Claude
- 패턴 분석: SQL 쿼리

의존성:
- ✅ Phase 3 완료 (Protocol 0)
- ❌ Claude API 키 (현재 없음)
- 🔲 collaborations 테이블 활용

완료 기준:
✓ Code Agent 실패 시 자동 협업
✓ Generalist Agent가 문제 해결
✓ 협업 과정 실시간 확인
✓ Never Stuck 달성!
✓ 협업 성공률 > 80%

예상 문제:
- Claude API 키 필요 (유료)
- Claude 비용 관리
- 협업 시간 증가 (30초 → 60초)
- 컨텍스트 전달 복잡도
```

---

### Phase 5: 메모리 시스템 🔜
```
기간: 2026-03-12 ~ 2026-03-25 (2주)
우선순위: ⭐⭐⭐
예상 소요: 10-14일

목표: AI가 과거를 기억하고 학습

개발 항목:
[ ] 5.1 3단계 메모리 구조 활성화 (3일)
    - Level 1: 인덱스 (DB - memories 테이블)
      - memory_id, project_id, agent_id
      - title, tags, importance (0-100)
      - created_at, accessed_at
    - Level 2: 목차 (JSON - storage/memory/{project_id}/toc.json)
      - 메모리 목록 및 요약
      - 빠른 검색용 인덱스
    - Level 3: 원문 (파일 - storage/memory/{project_id}/memories/{memory_id}.json)
      - 전체 컨텍스트 및 코드
      - 상세 로그 및 메타데이터

[ ] 5.2 과거 작업 저장 (2일)
    - 프로젝트 완료 시 자동 저장
    - 작업 내용, 코드, 결과 저장
    - 태그 자동 생성 (AI로 태그 추출)
    - 중요도 점수 계산 (성공률, 재사용 횟수)
    - 90일 후 자동 정리 (memory_retention_days)

[ ] 5.3 패턴 인식 및 학습 (3일)
    - 유사 프로젝트 검색 (벡터 유사도 또는 태그 매칭)
    - 성공 패턴 추출 (patterns 테이블)
    - 실패 패턴 회피 (에러 로그 분석)
    - 자동 개선 제안 (enable_auto_learning)
    - 대시보드에 학습 현황 표시

[ ] 5.4 컨텍스트 활용 (2일)
    - 코드 생성 시 과거 기억 검색
    - 관련 컨텍스트 로드 (최대 3개)
    - DeepSeek 프롬프트에 컨텍스트 포함
    - 성능 측정 (컨텍스트 유무 비교)
    - 캐싱 (자주 사용하는 메모리)

기술 스택:
- 저장소: MariaDB + JSON 파일
- 검색: SQL LIKE + 태그 매칭
- 태그 추출: DeepSeek API (프롬프트)

의존성:
- ✅ Phase 3 완료 (Protocol 0)
- 🔲 충분한 작업 이력 (최소 10개 프로젝트)

완료 기준:
✓ 모든 작업 자동 저장
✓ 과거 작업 검색 가능
✓ 유사 프로젝트 추천
✓ AI 성능 향상 확인 (10% 이상)

예상 문제:
- 메모리 용량 증가 (GB 단위)
- 검색 속도 (인덱싱 필요)
- 태그 추출 정확도
```

---

### Phase 6: 사용자 시스템 🔜
```
기간: 2026-03-26 ~ 2026-04-08 (2주)
우선순위: ⭐⭐
예상 소요: 7-10일

목표: 다중 사용자 지원

개발 항목:
[ ] 6.1 회원 가입 및 로그인 (2일)
    - users 테이블 확장
      - user_id, email, password_hash
      - role (admin, user, guest)
      - created_at, last_login_at
    - 회원가입 폼 (이메일 인증)
    - 이메일 인증 (PHPMailer)
    - 비밀번호 재설정 (토큰 방식)
    - 소셜 로그인 (선택) (Google, GitHub)

[ ] 6.2 권한 관리 (RBAC) (2일)
    - 역할 기반 접근 제어
      - Admin: 모든 권한
      - User: 자신의 프로젝트만
      - Guest: 읽기 전용
    - 프로젝트별 권한 (projects 테이블에 user_id 추가)
    - API 접근 제한 (미들웨어)
    - 페이지 접근 제한 (세션 체크)

[ ] 6.3 사용량 추적 (2일)
    - api_usage_logs 테이블 활용
      - user_id, endpoint, tokens_used
      - response_time, status
    - API 호출 횟수 제한 (100회/일)
    - AI 토큰 사용량 제한 (10,000 토큰/일)
    - 프로젝트 수 제한 (Free: 3개, Pro: 무제한)
    - 일일/월간 통계 대시보드

[ ] 6.4 API 키 관리 (1일)
    - user_api_keys 테이블 생성
      - api_key, user_id, name
      - permissions (JSON)
      - last_used_at, expires_at
    - API 키 생성 UI
    - 키별 사용량 추적
    - 속도 제한 (rate limiting)

기술 스택:
- 인증: PHP Session + bcrypt
- 이메일: PHPMailer
- 소셜 로그인: OAuth 2.0 (선택)

의존성:
- ✅ Phase 1 완료 (로그인 확장)
- 🔲 이메일 서버 설정 (SMTP)

완료 기준:
✓ 회원가입 및 로그인 작동
✓ 사용자별 프로젝트 격리
✓ 사용량 제한 적용
✓ API 키 발급 가능

예상 문제:
- 이메일 발송 (SMTP 설정)
- 사용량 제한 우회 가능성
- 소셜 로그인 복잡도
```

---

### Phase 7: 모니터링 및 분석 🔜
```
기간: 2026-04-09 ~ 2026-04-22 (2주)
우선순위: ⭐⭐
예상 소요: 7-10일

목표: 시스템 상태 실시간 모니터링

개발 항목:
[ ] 7.1 실시간 모니터링 대시보드 (3일)
    - 시스템 리소스 (CPU, 메모리, 디스크)
    - API 응답 시간 (평균, 최대, 최소)
    - 에이전트 활동 (작업 수, 성공률)
    - 에러율 추적 (5분 단위)
    - 실시간 차트 (Chart.js + AJAX)

[ ] 7.2 로그 분석 시스템 (2일)
    - 중앙 집중식 로그 (storage/logs/)
    - 로그 레벨 필터링 (DEBUG, INFO, WARNING, ERROR)
    - 로그 검색 (날짜, 키워드, 레벨)
    - 에러 알림 (이메일, 슬랙)
    - 로그 로테이션 (일별 파일)

[ ] 7.3 성능 최적화 (2일)
    - 쿼리 최적화 (EXPLAIN 분석)
    - 인덱싱 (자주 쿼리되는 컬럼)
    - 캐싱 (Redis 또는 Memcached)
    - API 응답 압축 (gzip)
    - 정적 파일 CDN (선택)

의존성:
- ✅ 모든 Phase 완료
- 🔲 Redis 설치 (캐싱)

완료 기준:
✓ 실시간 모니터링 대시보드 작동
✓ 로그 중앙 관리
✓ 평균 응답 시간 < 20초
✓ 에러율 < 3%

예상 문제:
- Redis 설치 및 설정
- 로그 파일 크기 증가
- 실시간 업데이트 부하
```

---

### Phase 8: Windows 배포 🔜
```
기간: 2026-04-23 ~ 2026-05-06 (2주)
우선순위: ⭐
예상 소요: 10-14일

목표: Windows 단일 설치 파일

개발 항목:
[ ] 8.1 Inno Setup 스크립트 (3일)
    - setup.iss 파일 작성
    - 설치 마법사 UI
    - 컴포넌트 선택 (Full, Minimal)
    - 설치 경로 선택 (기본: C:\OnlyCode)
    - 제거 프로그램 등록

[ ] 8.2 포터블 환경 패키징 (3일)
    - PHP 8.0 포터블 버전
    - MariaDB 10.6 임베디드
    - Apache 2.4 포터블
    - 모든 의존성 포함 (composer 패키지)
    - 전체 크기: 약 150-200MB

[ ] 8.3 자동 설정 스크립트 (2일)
    - install.bat 스크립트
    - 데이터베이스 초기화 (schema.sql, seeds.sql)
    - .env 파일 생성 (사용자 입력)
    - 서비스 등록 (sc create)
    - 방화벽 규칙 추가
    - 바로가기 생성 (바탕화면, 시작 메뉴)

[ ] 8.4 업데이트 시스템 (2일)
    - 버전 체크 (version.json)
    - 자동 다운로드 (GitHub Releases)
    - 백업 및 복원 (데이터베이스, 설정)
    - 롤백 기능 (이전 버전 복구)
    - 업데이트 알림 (대시보드)

기술 스택:
- 설치: Inno Setup 6
- 포터블: XAMPP Portable 참고
- 스크립트: Batch 파일

의존성:
- ✅ 모든 Phase 완료
- 🔲 Windows 테스트 환경

완료 기준:
✓ OnlyCode-Setup.exe 빌드
✓ 원클릭 설치 가능
✓ Windows 10/11 호환
✓ 자동 업데이트 작동

예상 문제:
- Windows 방화벽 규칙
- 서비스 등록 권한
- 포트 충돌 (80, 443)
- MariaDB 임베디드 설정
```

---

## 🎯 마일스톤 (Milestones)

### 🏁 M1: MVP (Minimum Viable Product)
```
완료 시점: 2026-02-11 (Week 4)
필요 Phase: Phase 1, 2

최소 기능:
✓ 웹 UI 접속 (로그인, 대시보드)
✓ 프로젝트 생성
✓ 코드 생성 요청 (UI)
✓ 진행 상황 확인
✓ 결과 다운로드

목표: 데모 가능한 프로토타입
데모 대상: 내부 팀, 조은님
```

### 🏁 M2: Alpha Release
```
완료 시점: 2026-03-11 (Week 8)
필요 Phase: Phase 1, 2, 3, 4

핵심 기능:
✓ 실제 AI 코드 생성 (DeepSeek)
✓ Protocol 0 작동
✓ Never Stuck 구현 (Claude 협업)
✓ 메모리 시스템 활성화

목표: 내부 테스트 가능
테스트 대상: 개발팀, 베타 테스터 10명
```

### 🏁 M3: Beta Release
```
완료 시점: 2026-04-08 (Week 12)
필요 Phase: Phase 1~6

완전 기능:
✓ 메모리 시스템 (학습)
✓ 다중 사용자
✓ 사용량 추적
✓ API 키 관리

목표: 제한적 공개 베타
베타 사용자: 50명
```

### 🏁 M4: Production Release (v1.0)
```
완료 시점: 2026-05-06 (Week 16)
필요 Phase: Phase 1~8

최종 완성:
✓ 모니터링 시스템
✓ 성능 최적화
✓ Windows 설치 파일
✓ 완전한 문서

목표: 정식 출시
출시 채널: 공식 웹사이트, GitHub, 홍보
```

---

## 📊 우선순위 및 의존성

### 우선순위 레벨
```
⭐⭐⭐⭐⭐ P1: 최우선 (Phase 1)
⭐⭐⭐⭐   P2: 높음 (Phase 2, 3)
⭐⭐⭐     P3: 중간 (Phase 4, 5)
⭐⭐       P4: 낮음 (Phase 6, 7)
⭐         P5: 선택 (Phase 8)
```

### 의존성 다이어그램
```
Phase 0 (기반) ✅
    ↓
Phase 1 (웹 UI) ← DNS 설정 필요
    ↓
Phase 2 (코드 생성 UI) ← WebSocket 필요
    ↓
Phase 3 (Protocol 0) ← 작업 큐 필요
    ↓
Phase 4 (협업) ← Claude API 키 필요
    ↓
Phase 5 (메모리) ← 충분한 데이터 필요
    ↓
Phase 6 (사용자) ← SMTP 설정 필요
    ↓
Phase 7 (모니터링) ← Redis 설치 필요
    ↓
Phase 8 (Windows) ← Windows 테스트 환경 필요
```

---

## 📈 예상 리소스

### 개발 인력
```
- 프로젝트 관리: 조은 (1명)
- AI 개발: 아리 (AI Developer)
- 프론트엔드: 추가 인력 필요 (선택)
- 백엔드: 아리가 담당
- 테스트: 베타 테스터 10-50명
```

### 외부 서비스
```
- DeepSeek API: $0.14 / 1M input tokens
  예상 비용: 월 $50-100 (개발 단계)
- Claude API: $3.00 / 1M input tokens (선택)
  예상 비용: 월 $100-200 (Phase 4 이후)
- 도메인: onlycode.kiam.kr (이미 보유)
- SSL: Let's Encrypt (무료)
- 이메일: SMTP 서버 (기존 사용)
```

### 인프라
```
- 서버: 현재 서버 (충분)
- 데이터베이스: MariaDB (현재 사용)
- 스토리지: 약 10GB (메모리 시스템)
- 백업: 일일 백업 필요
```

---

## 🔧 개발 환경

### 필수 도구
```
- IDE: VS Code / PHPStorm
- Git: 버전 관리
- Postman: API 테스트
- Chrome DevTools: 프론트엔드 디버깅
- phpMyAdmin: 데이터베이스 관리
```

### 서버 환경
```
- OS: Linux (CentOS/Ubuntu)
- Web: Apache 2.4+
- PHP: 8.0+
- DB: MariaDB 10.6+
- SSL: Let's Encrypt
```

### 추가 설치 필요 (선택)
```
- Redis: 캐싱 (Phase 7)
- Supervisor: 프로세스 관리 (Phase 3)
- Node.js: WebSocket 서버 (Phase 2)
```

---

## 📞 연락처 및 지원

### 개발팀
```
프로젝트 관리: 조은
AI 개발: 아리 (AI Developer)
이메일: support@kiam.kr
GitHub: (리포지토리 URL)
```

### 문서 위치
```
프로젝트: /var/www/webapp/code/
설계 문서: /var/www/webapp/code/doc/
현재 로드맵: /var/www/webapp/code/COMPLETE_ROADMAP.md
접속 가이드: /var/www/webapp/code/SITE_ACCESS_GUIDE.md
```

---

## ✅ 즉시 시작 가능한 작업

### 이번 주 (2026-01-15 ~ 2026-01-21)
```
[ ] Phase 1.1: 로그인 페이지 개발
    - HTML/CSS/Bootstrap UI
    - PHP 세션 처리
    - 관리자 계정 생성 (DB)

[ ] Phase 1.2: 대시보드 메인 화면
    - 레이아웃 구조
    - 에이전트 상태 카드
    - API 연동 (AJAX)

[ ] DNS 설정
    - onlycode.kiam.kr → 서버 IP
    - 외부 접속 테스트

[ ] Apache 안정화
    - systemd 타임아웃 해결
    - 자동 시작 설정
```

---

**작성일**: 2026-01-14  
**작성자**: 아리 (AI Developer)  
**버전**: 1.0  
**상태**: Phase 0 완료, Phase 1 시작 준비  

**다음 단계**: Phase 1 시작! 🚀
