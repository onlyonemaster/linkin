# 🌐 OnlyCode 사이트 접속 및 사용 가이드

## 📍 현재 상태 (2026-01-14)

### ⚠️ 중요 안내
**현재 OnlyCode는 백엔드 API만 완성되었고, 웹 UI(사용자 인터페이스)는 아직 개발되지 않았습니다.**

```
✅ 완성된 것:
- 데이터베이스 (codedb, 14개 테이블)
- RESTful API (5개 엔드포인트)
- AI 에이전트 시스템 (6개 에이전트)
- Protocol 0 구조
- Apache 서버 설정
- SSL 인증서

❌ 아직 없는 것:
- 웹 사용자 인터페이스 (로그인 페이지, 대시보드)
- 관리자 페이지
- 프로젝트 관리 화면
- 코드 생성 화면
```

---

## 🔌 현재 접속 방법 (API 테스트)

### 1. 서버 정보
```
도메인: onlycode.kiam.kr
서버 IP: (DNS 설정 필요)
프로토콜: HTTPS (SSL 적용)
포트: 
  - HTTP: 80
  - HTTPS: 443
```

### 2. 로컬 테스트 (서버에서 직접)
```bash
# Health Check
curl http://localhost/api/health

# 에이전트 상태 확인
curl http://localhost/api/v1/agents/status

# 프로젝트 생성 테스트
curl -X POST http://localhost/api/v1/projects \
  -H "Content-Type: application/json" \
  -d '{
    "name": "테스트 프로젝트",
    "description": "API 테스트용 프로젝트",
    "config": {"language": "php"}
  }'
```

### 3. 외부 접속 (DNS 설정 후)
```bash
# HTTPS로 접속
curl https://onlycode.kiam.kr/api/health

# 브라우저에서
https://onlycode.kiam.kr/api/health
https://onlycode.kiam.kr/api/v1/agents/status
```

---

## 👤 관리자 계정 정보

### ⚠️ 현재: 관리자 계정 미생성
아직 사용자 인증 시스템이 개발되지 않았습니다.

### 예정: 최초 관리자 계정 (Phase 1 개발 후)
```
이메일: admin@onlycode.kr
비밀번호: OnlyCode2026!@
권한: 전체 관리자 (Super Admin)
```

**보안 주의사항:**
- 최초 로그인 후 즉시 비밀번호 변경 필수
- 2단계 인증(2FA) 활성화 권장
- 비밀번호는 bcrypt로 암호화 저장

---

## 📖 사이트 기본 이용 방법 (UI 개발 후)

### Phase 1: 로그인 및 대시보드
```
1. https://onlycode.kiam.kr 접속
2. 관리자 계정으로 로그인
3. 대시보드에서 전체 현황 확인
   - AI 에이전트 상태
   - 활성 프로젝트 수
   - 최근 작업 이력
   - 시스템 리소스 현황
```

### Phase 2: 프로젝트 관리
```
1. 왼쪽 메뉴에서 '프로젝트' 선택
2. '새 프로젝트' 버튼 클릭
3. 프로젝트 정보 입력:
   - 프로젝트 이름
   - 설명
   - 언어 선택 (PHP, Python, JavaScript 등)
   - 프레임워크 선택
4. '생성' 버튼 클릭
```

### Phase 3: 코드 생성 요청
```
1. 프로젝트 선택
2. '코드 생성' 탭 클릭
3. 요청사항 입력:
   - 원하는 기능 설명
   - 기술 스택
   - 특별 요구사항
4. 'AI에게 요청' 버튼 클릭
5. 진행 상황 실시간 모니터링:
   - Orchestrator → Planner → Code Agent → Verifier
   - 각 단계별 진행률 표시
6. 완료 후 코드 확인 및 다운로드
```

### Phase 4: AI 협업 (Never Stuck)
```
문제 발생 시:
1. Code Agent가 3회 시도 후 실패
2. 자동으로 Generalist Agent (Claude)에게 협업 요청
3. 사용자에게 실시간 알림
4. 협업 과정 상세 로그 확인 가능
5. 문제 해결 후 자동으로 작업 재개
```

---

## 🗺️ 전체 개발 로드맵

### 📌 Phase 0: 기반 완성 ✅ (완료)
```
기간: Week 0 (2026-01-01 ~ 2026-01-14)
상태: 100% 완료

완성 항목:
✅ 설계 문서 18개 (200+ 페이지)
✅ 데이터베이스 스키마 (14개 테이블)
✅ RESTful API 프레임워크
✅ AI 에이전트 구조 (6개 에이전트)
✅ Protocol 0 기본 구현
✅ Apache + SSL 설정
✅ 테스트 및 검증

산출물:
- 설계 문서: doc/*.md
- 데이터베이스: codedb (MariaDB)
- API: src/API/*.php
- 에이전트: src/Agents/*.php
- 서버: Apache (onlycode.kiam.kr)
```

### 📌 Phase 1: 웹 UI 기초 🔄 (진행 예정)
```
기간: Week 1-2 (2026-01-15 ~ 2026-01-28)
우선순위: ⭐⭐⭐⭐⭐ (최우선)
예상 소요: 7-10일

개발 항목:
[ ] 1.1 로그인 시스템 (2일)
    - 관리자 로그인 페이지 UI
    - 세션 관리 (PHP Session)
    - 비밀번호 암호화 (bcrypt)
    - 로그아웃 기능

[ ] 1.2 관리자 대시보드 (3일)
    - 메인 대시보드 레이아웃
    - AI 에이전트 상태 카드
    - 프로젝트 통계 (차트)
    - 최근 작업 목록
    - 실시간 업데이트

[ ] 1.3 공통 레이아웃 (2일)
    - Header (로고, 메뉴, 사용자 정보)
    - Sidebar (내비게이션)
    - Footer
    - 반응형 디자인 (Bootstrap 5)

[ ] 1.4 프로젝트 관리 UI (3일)
    - 프로젝트 목록
    - 프로젝트 생성 폼
    - 프로젝트 상세 페이지
    - 검색 및 필터링

기술 스택:
- 프론트엔드: HTML5, CSS3, Bootstrap 5
- JavaScript: jQuery + Vanilla JS
- 차트: Chart.js
- 아이콘: Font Awesome
- 백엔드: PHP 8.0 (현재 API 활용)

의존성:
- Phase 0 완료 (✅)
- Apache 정상 작동 (✅)
- 데이터베이스 준비 (✅)

완료 기준:
✓ 브라우저에서 https://onlycode.kiam.kr 접속 가능
✓ 관리자 계정으로 로그인 성공
✓ 대시보드에서 에이전트 상태 확인 가능
✓ 프로젝트 생성/조회/수정/삭제 가능
```

### 📌 Phase 2: 코드 생성 UI 🔜 (대기)
```
기간: Week 3-4 (2026-01-29 ~ 2026-02-11)
우선순위: ⭐⭐⭐⭐
예상 소요: 7-10일

개발 항목:
[ ] 2.1 코드 생성 요청 폼 (2일)
    - 프로젝트 선택
    - 요구사항 입력 (Rich Text Editor)
    - 기술 스택 선택
    - 우선순위 설정

[ ] 2.2 진행 상황 모니터링 (3일)
    - 실시간 진행률 표시
    - Protocol 0 단계별 상태
    - 에이전트 활동 로그
    - WebSocket 연결

[ ] 2.3 결과 표시 및 다운로드 (2일)
    - 생성된 코드 Syntax Highlight
    - 파일별 탭 구조
    - 전체 다운로드 (ZIP)
    - 코드 복사 버튼

[ ] 2.4 에러 처리 및 재시도 (2일)
    - 에러 메시지 표시
    - 수동 재시도 버튼
    - AI 협업 요청 UI
    - 로그 상세 보기

의존성:
- Phase 1 완료 (로그인, 프로젝트 관리)
- WebSocket 서버 구축 필요

완료 기준:
✓ 코드 생성 요청 가능
✓ 진행 상황 실시간 확인 가능
✓ 생성된 코드 다운로드 가능
✓ 에러 발생 시 적절한 처리
```

### 📌 Phase 3: Protocol 0 완전 통합 🔜
```
기간: Week 5-6 (2026-02-12 ~ 2026-02-25)
우선순위: ⭐⭐⭐⭐
예상 소요: 10-14일

개발 항목:
[ ] 3.1 Orchestrator 실제 작동 (3일)
    - RECEIVE → UNDERSTAND → PLAN → EXECUTE
    - VERIFY → HANDOFF → MEMORIZE → REPORT
    - 각 단계 완전 구현
    - 데이터베이스 연동

[ ] 3.2 DeepSeek API 연동 (2일)
    - API 키 관리
    - 요청 큐 시스템
    - 응답 파싱 및 저장
    - 에러 핸들링

[ ] 3.3 에이전트 간 통신 (3일)
    - Planner → Code Agent 작업 전달
    - Code Agent → Verifier 검증 요청
    - Verifier → Orchestrator 피드백
    - 메시지 큐 (Redis 또는 DB)

[ ] 3.4 작업 큐 및 스케줄러 (2일)
    - 비동기 작업 처리
    - 우선순위 큐
    - 동시 작업 제한
    - 재시도 로직

[ ] 3.5 통합 테스트 (3일)
    - End-to-End 테스트
    - 부하 테스트
    - 에러 시나리오 테스트
    - 성능 최적화

의존성:
- Phase 2 완료 (코드 생성 UI)
- DeepSeek API 키 활성화 (✅)
- Redis 또는 Queue 시스템

완료 기준:
✓ 실제 코드 생성 가능
✓ AI 에이전트가 자동으로 작동
✓ 각 단계별 로그 기록
✓ 평균 응답 시간 < 30초
```

### 📌 Phase 4: 협업 시스템 (Never Stuck) 🔜
```
기간: Week 7-8 (2026-02-26 ~ 2026-03-11)
우선순위: ⭐⭐⭐
예상 소요: 10-14일

개발 항목:
[ ] 4.1 Generalist Agent (Claude) 연동 (3일)
    - Claude API 통합
    - 요청 포맷 변환
    - 응답 파싱
    - 비용 추적

[ ] 4.2 Handoff 프로토콜 (3일)
    - 실패 감지 로직
    - 협업 요청 생성
    - 컨텍스트 전달
    - 결과 통합

[ ] 4.3 자동 재시도 및 복구 (2일)
    - 최대 3회 재시도
    - exponential backoff
    - 다른 에이전트 시도
    - 최종 실패 처리

[ ] 4.4 협업 기록 및 학습 (2일)
    - 협업 이력 저장
    - 성공/실패 패턴 분석
    - 자동 학습
    - 대시보드 표시

의존성:
- Phase 3 완료 (Protocol 0)
- Claude API 키 (현재 없음 ❌)

완료 기준:
✓ Code Agent 실패 시 자동 협업
✓ Generalist Agent가 문제 해결
✓ 협업 과정 실시간 확인
✓ Never Stuck 달성!
```

### 📌 Phase 5: 메모리 시스템 🔜
```
기간: Week 9-10 (2026-03-12 ~ 2026-03-25)
우선순위: ⭐⭐⭐
예상 소요: 10-14일

개발 항목:
[ ] 5.1 3단계 메모리 구조 (3일)
    - Level 1: 인덱스 (DB - memories 테이블)
    - Level 2: 목차 (JSON - storage/memory/*/toc.json)
    - Level 3: 원문 (파일 - storage/memory/*/memories/*.json)

[ ] 5.2 과거 작업 저장 (2일)
    - 프로젝트별 기억 저장
    - 태그 및 메타데이터
    - 검색 인덱스 생성
    - 자동 정리 (90일 보관)

[ ] 5.3 패턴 인식 및 학습 (3일)
    - 유사 프로젝트 검색
    - 성공 패턴 추출
    - 실패 패턴 회피
    - 추천 시스템

[ ] 5.4 컨텍스트 활용 (2일)
    - 과거 기억 검색
    - 관련 컨텍스트 로드
    - DeepSeek 프롬프트에 포함
    - 성능 측정

의존성:
- Phase 3 완료 (Protocol 0)
- 충분한 작업 이력 필요

완료 기준:
✓ 모든 작업이 메모리에 저장
✓ 과거 작업 검색 가능
✓ 유사 프로젝트 추천
✓ AI가 점점 똑똑해짐
```

### 📌 Phase 6: 사용자 시스템 🔜
```
기간: Week 11-12 (2026-03-26 ~ 2026-04-08)
우선순위: ⭐⭐
예상 소요: 7-10일

개발 항목:
[ ] 6.1 회원 가입 및 로그인 (2일)
    - 사용자 등록 폼
    - 이메일 인증
    - 비밀번호 재설정
    - 소셜 로그인 (선택)

[ ] 6.2 권한 관리 (2일)
    - 역할 기반 접근 제어 (RBAC)
    - Admin / User / Guest
    - 프로젝트별 권한
    - API 접근 제한

[ ] 6.3 사용량 추적 (2일)
    - API 호출 횟수
    - AI 토큰 사용량
    - 프로젝트 수 제한
    - 일일/월간 통계

[ ] 6.4 API 키 관리 (1일)
    - 개인 API 키 발급
    - 키 생성/삭제/갱신
    - 키별 사용량 추적
    - 속도 제한

의존성:
- Phase 1 완료 (로그인 시스템 확장)

완료 기준:
✓ 다중 사용자 지원
✓ 사용자별 격리
✓ 사용량 제한 적용
✓ API 키 관리 가능
```

### 📌 Phase 7: 모니터링 및 분석 🔜
```
기간: Week 13-14 (2026-04-09 ~ 2026-04-22)
우선순위: ⭐⭐
예상 소요: 7-10일

개발 항목:
[ ] 7.1 실시간 모니터링 대시보드 (3일)
    - 시스템 리소스 (CPU, 메모리, 디스크)
    - API 응답 시간
    - 에이전트 활동
    - 에러율 추적

[ ] 7.2 로그 분석 시스템 (2일)
    - 중앙 집중식 로그
    - 로그 레벨 필터링
    - 검색 및 필터링
    - 알림 설정

[ ] 7.3 성능 최적화 (2일)
    - 쿼리 최적화
    - 캐싱 (Redis)
    - CDN 연동
    - 데이터베이스 인덱싱

의존성:
- 모든 Phase 완료

완료 기준:
✓ 실시간 모니터링 가능
✓ 로그 중앙 관리
✓ 성능 개선 확인
```

### 📌 Phase 8: Windows 배포 🔜
```
기간: Week 15-16 (2026-04-23 ~ 2026-05-06)
우선순위: ⭐
예상 소요: 10-14일

개발 항목:
[ ] 8.1 Inno Setup 스크립트 (3일)
    - 설치 마법사 UI
    - 컴포넌트 선택
    - 경로 설정
    - 제거 프로그램

[ ] 8.2 포터블 환경 패키징 (3일)
    - PHP 포터블 버전
    - MariaDB 임베디드
    - Apache 포터블
    - 모든 의존성 포함

[ ] 8.3 자동 설정 스크립트 (2일)
    - 데이터베이스 초기화
    - .env 파일 생성
    - 서비스 등록
    - 방화벽 규칙

[ ] 8.4 업데이트 시스템 (2일)
    - 버전 체크
    - 자동 다운로드
    - 백업 및 복원
    - 롤백 기능

의존성:
- 모든 Phase 완료 및 안정화
- Windows 테스트 환경

완료 기준:
✓ OnlyCode-Setup.exe 빌드
✓ 원클릭 설치 가능
✓ Windows 10/11 호환
✓ 자동 업데이트 작동
```

---

## 📊 전체 타임라인 시각화

```
Week 0   [████████████████████] Phase 0: 기반 완성 ✅
Week 1-2 [                    ] Phase 1: 웹 UI 기초 (진행 예정)
Week 3-4 [                    ] Phase 2: 코드 생성 UI
Week 5-6 [                    ] Phase 3: Protocol 0 통합
Week 7-8 [                    ] Phase 4: 협업 시스템
Week 9-10[                    ] Phase 5: 메모리 시스템
Week 11-12[                   ] Phase 6: 사용자 시스템
Week 13-14[                   ] Phase 7: 모니터링
Week 15-16[                   ] Phase 8: Windows 배포

총 예상 기간: 16주 (약 4개월)
```

---

## 🎯 마일스톤 (Milestones)

### 🏁 Milestone 1: MVP (Minimum Viable Product)
```
완료 시점: Week 4 (2026-02-11)
필요 Phase: Phase 1, 2

최소 기능:
✓ 웹 UI 접속 가능
✓ 관리자 로그인
✓ 프로젝트 생성
✓ 코드 생성 요청 (UI)
✓ 진행 상황 확인
✓ 결과 다운로드

목표: 데모 가능한 프로토타입
```

### 🏁 Milestone 2: Alpha Release
```
완료 시점: Week 8 (2026-03-11)
필요 Phase: Phase 1, 2, 3, 4

핵심 기능:
✓ 실제 AI 코드 생성
✓ Protocol 0 작동
✓ Never Stuck 구현
✓ DeepSeek + Claude 협업

목표: 내부 테스트 가능
```

### 🏁 Milestone 3: Beta Release
```
완료 시점: Week 12 (2026-04-08)
필요 Phase: Phase 1~6

완전 기능:
✓ 메모리 시스템
✓ 다중 사용자
✓ 사용량 추적
✓ API 키 관리

목표: 제한적 공개 베타
```

### 🏁 Milestone 4: Production Release
```
완료 시점: Week 16 (2026-05-06)
필요 Phase: Phase 1~8

최종 완성:
✓ 모니터링 시스템
✓ 성능 최적화
✓ Windows 설치 파일
✓ 완전한 문서

목표: 정식 출시
```

---

## 🔧 개발 환경 및 도구

### 필수 도구
```
IDE: VS Code, PHPStorm
버전 관리: Git
브라우저: Chrome (DevTools)
API 테스트: Postman, Thunder Client
데이터베이스: phpMyAdmin, MySQL Workbench
```

### 개발 서버
```
OS: Linux (CentOS/Ubuntu)
Web Server: Apache 2.4+
PHP: 8.0+
Database: MariaDB 10.6+
SSL: Let's Encrypt (현재 적용)
```

### 프론트엔드 빌드 (선택)
```
Node.js: 18+ (npm/yarn)
Bootstrap: 5.3
jQuery: 3.7
Chart.js: 4.0
Font Awesome: 6.0
```

---

## 📞 지원 및 문의

### 개발팀
```
프로젝트 관리: 조은
AI 개발: 아리 (AI Developer)
이메일: support@kiam.kr
```

### 문서 위치
```
프로젝트 루트: /var/www/webapp/code/
설계 문서: /var/www/webapp/code/doc/
현재 가이드: /var/www/webapp/code/SITE_ACCESS_GUIDE.md
개발 현황: /var/www/webapp/code/DEVELOPMENT_STATUS.md
배포 보고서: /var/www/webapp/code/DEPLOYMENT_REPORT.md
```

---

## 🎓 학습 자료

### 신규 개발자 온보딩
```
1. README.md 읽기 (전체 개요)
2. doc/00_전체개요.md (시스템 이해)
3. doc/13_기술스택_상세.md (기술 스택)
4. doc/12_개발_가이드.md (개발 방법)
5. DEVELOPMENT_STATUS.md (현재 상태)
```

### API 문서
```
Base URL: https://onlycode.kiam.kr/api/
인증: (Phase 6 개발 후 추가)
Postman Collection: 개발 예정
```

---

## ✅ 다음 단계 체크리스트

### 즉시 시작 가능 (이번 주)
```
[ ] Phase 1.1: 로그인 페이지 개발
[ ] Phase 1.2: 대시보드 메인 화면
[ ] Phase 1.3: 공통 레이아웃 (Header, Sidebar, Footer)
[ ] Phase 1.4: 프로젝트 관리 UI
[ ] 관리자 계정 데이터베이스 생성
[ ] DNS 설정 (onlycode.kiam.kr → 서버 IP)
```

### 준비 필요
```
[ ] Claude API 키 발급 (Phase 4용)
[ ] Redis 설치 (캐싱 및 큐)
[ ] WebSocket 서버 구축 (실시간 업데이트)
[ ] 외부 도메인 DNS 매핑
```

---

**생성 일시:** 2026-01-14  
**작성자:** 아리 (AI Developer)  
**버전:** 1.0

**최종 상태:**  
✅ 백엔드 API 완성  
❌ 프론트엔드 UI 개발 필요 (최우선)  
🚀 Phase 1 개발 시작 가능
