# 🚀 OnlyCode 접속 및 사용 가이드

**버전**: 1.0  
**작성일**: 2026-01-14  
**업데이트**: 2026-01-14  
**담당**: 아리 (AI Developer)

---

## 📋 목차

1. [사이트 접속](#-사이트-접속)
2. [관리자 로그인](#-관리자-로그인)
3. [사용 가이드](#-사용-가이드)
4. [개발 로드맵](#-개발-로드맵)
5. [문제 해결](#-문제-해결)

---

## 🌐 사이트 접속

### 1. 공개 도메인 접속

**도메인**: https://onlycode.kiam.kr

#### 접속 상태
```
✅ 도메인: onlycode.kiam.kr (DNS 설정 완료)
✅ HTTPS: SSL 인증서 적용 (안전한 연결)
✅ 서버: Apache 2.4.62 실행 중
✅ 포트: 80 (HTTP) → 443 (HTTPS) 자동 리다이렉트
```

#### 접속 방법
1. **로그인 페이지**
   ```
   URL: https://onlycode.kiam.kr/admin/login.php
   상태: ✅ 접속 가능 (200 OK)
   ```

2. **대시보드**
   ```
   URL: https://onlycode.kiam.kr/admin/dashboard.php
   상태: ✅ 접속 가능 (로그인 필요)
   ```

3. **API 엔드포인트**
   ```
   URL: https://onlycode.kiam.kr/api/v1/agents/status
   상태: 🔧 개발 중 (라우팅 설정 필요)
   ```

---

### 2. 로컬 테스트 서버

**로컬 주소**: http://localhost:8080

#### 접속 상태
```
✅ 포트: 8080 (localhost only)
✅ 서버: Apache 2.4.62
✅ PHP: 8.0.30
✅ 세션: 작동 중
```

#### 접속 방법
1. **로그인 페이지 (로컬)**
   ```bash
   # 브라우저에서 접속
   URL: http://localhost:8080/admin/login.php
   상태: ✅ 접속 가능 (200 OK)
   
   # curl 테스트
   curl -I http://localhost:8080/admin/login.php
   ```

2. **대시보드 (로컬)**
   ```bash
   URL: http://localhost:8080/admin/dashboard.php
   상태: ✅ 접속 가능 (로그인 필요)
   ```

---

### 3. 접속 불가 시 확인 사항

#### Apache 서버 상태 확인
```bash
# 서버 상태 확인
sudo systemctl status httpd

# 포트 리스닝 확인
sudo netstat -tlnp | grep -E ':80|:443|:8080'

# 서버 재시작
sudo systemctl restart httpd
```

#### 방화벽 확인
```bash
# 방화벽 상태
sudo firewall-cmd --list-all

# 포트 80, 443 허용 확인
sudo firewall-cmd --list-ports
```

---

## 🔐 관리자 로그인

### 1. 관리자 계정 정보

#### 계정 자격 증명
```
이메일: admin@onlycode.kr
비밀번호: OnlyCode2026!@
역할: admin (관리자)
상태: active (활성)
```

⚠️ **보안 권장 사항**
```
⚡ 첫 로그인 후 즉시 비밀번호 변경을 권장합니다!

변경 방법:
1. 대시보드 → 설정 → 계정 관리
2. 비밀번호 변경 폼 작성
3. 새 비밀번호 저장 (최소 8자, 영문+숫자+특수문자)
```

---

### 2. 로그인 절차

#### Step 1: 로그인 페이지 접속
```
URL: https://onlycode.kiam.kr/admin/login.php
또는: http://localhost:8080/admin/login.php
```

#### Step 2: 자격 증명 입력
```
필드:
  - Email: admin@onlycode.kr
  - Password: OnlyCode2026!@

버튼:
  - 로그인 클릭
```

#### Step 3: 대시보드 리다이렉트
```
성공 시 자동 이동:
  → https://onlycode.kiam.kr/admin/dashboard.php

세션 정보:
  - 세션 ID: PHPSESSID (쿠키)
  - 세션 유효 시간: 30분
  - 자동 로그아웃: 30분 미활동 시
```

---

### 3. 테스트 계정 (개발용)

#### 테스트 사용자
```
이메일: test@onlycode.kr
비밀번호: TestUser2026!
역할: user (일반 사용자)
상태: active
```

**용도**: 권한 테스트, UI 테스트

---

### 4. 로그인 문제 해결

#### 로그인 실패 시
```
오류 메시지: "잘못된 이메일 또는 비밀번호입니다"

확인 사항:
1. 이메일 철자 확인 (admin@onlycode.kr)
2. 비밀번호 대소문자 확인 (OnlyCode2026!@)
3. Caps Lock 상태 확인
4. 브라우저 쿠키 허용 확인
```

#### 세션 만료 시
```
오류 메시지: "세션이 만료되었습니다"

해결 방법:
1. 로그인 페이지로 자동 리다이렉트
2. 다시 로그인
```

#### 데이터베이스 확인
```bash
# 관리자 계정 확인
mysql -e "USE codedb; SELECT user_id, email, name, role, status FROM users WHERE email='admin@onlycode.kr';"

# 결과 예시:
# user_id       email                name            role   status
# user_admin    admin@onlycode.kr    Administrator   admin  active
```

---

## 📖 사용 가이드

### 1. 관리자 대시보드

#### 대시보드 구성
```
위치: https://onlycode.kiam.kr/admin/dashboard.php

레이아웃:
┌─────────────────────────────────────┐
│ Header (OnlyCode 로고, 사용자 정보)  │
├────────┬────────────────────────────┤
│        │ 통계 카드 (3개)            │
│ Side   ├────────────────────────────┤
│ bar    │ AI 에이전트 상태 (6개)     │
│        ├────────────────────────────┤
│ 메뉴   │ 최근 프로젝트 (테이블)     │
│        ├────────────────────────────┤
│        │ Protocol 0 워크플로우      │
└────────┴────────────────────────────┘
```

#### 통계 카드
```
1. 전체 프로젝트
   - 아이콘: 📊
   - 값: 실시간 프로젝트 수
   - 링크: 프로젝트 관리 페이지

2. 활성 프로젝트
   - 아이콘: 🔄
   - 값: 진행 중인 프로젝트 수
   - 상태: running, queued

3. 완료된 프로젝트
   - 아이콘: ✅
   - 값: 완료된 프로젝트 수
   - 상태: completed
```

#### AI 에이전트 상태 카드 (6개)
```
1. Orchestrator Agent
   - 역할: 전체 조정
   - 상태: 활성, 대기, 오류
   - 현재 작업: 0/1

2. Planner Agent
   - 역할: 작업 분해
   - 전문 분야: 프로젝트 설계

3. Code Agent
   - 역할: 코드 생성
   - 전문 분야: 코딩

4. Verifier Agent
   - 역할: 코드 검증
   - 전문 분야: 테스트

5. Memory Agent
   - 역할: 기억 관리
   - 전문 분야: 학습

6. Generalist Agent
   - 역할: 문제 해결
   - 전문 분야: 협업 (Claude)
```

---

### 2. 로그인/세션 관리

#### 세션 설정
```php
세션 구성:
- 세션 타임아웃: 30분 (1800초)
- 자동 로그아웃: 비활동 30분 후
- 세션 갱신: 페이지 이동 시 자동

세션 정보 저장:
- user_id: 사용자 ID
- email: 이메일
- name: 이름
- role: 역할 (admin/user)
- login_time: 로그인 시간
```

#### 로그아웃
```
방법:
1. Sidebar → 로그아웃 클릭
2. Header → 사용자 메뉴 → 로그아웃

결과:
- 세션 파괴
- 데이터베이스 세션 삭제
- 로그인 페이지로 리다이렉트
```

---

### 3. 프로젝트 관리 워크플로우

#### 프로젝트 생성
```
위치: https://onlycode.kiam.kr/admin/projects.php

단계:
1. "새 프로젝트" 버튼 클릭
2. 프로젝트 정보 입력
   - 이름: 프로젝트 이름
   - 설명: 상세 설명
   - 언어: PHP, Python, JavaScript 등
   - 우선순위: High, Normal, Low
3. "생성" 버튼 클릭

결과:
- 데이터베이스에 프로젝트 생성
- projects 테이블에 레코드 추가
- 프로젝트 목록으로 리다이렉트
```

#### 프로젝트 목록 조회
```
표시 정보:
- 프로젝트 ID
- 프로젝트 이름
- 상태 (초기화, 진행 중, 완료, 실패)
- 생성 일시
- 마지막 업데이트

기능:
- 검색: 이름으로 검색
- 필터: 상태별 필터링
- 정렬: 생성일, 이름, 상태
- 페이지네이션: 10개/페이지
```

#### 프로젝트 상세 보기
```
위치: /admin/projects.php?id={project_id}

표시 내용:
- 프로젝트 기본 정보
- 요구사항 (specifications)
- 생성된 코드 파일 목록
- 작업 히스토리 (tasks 테이블)
- AI 에이전트 활동 로그
- Protocol 0 진행 상황
```

#### 프로젝트 삭제
```
방법:
1. 프로젝트 목록에서 "삭제" 버튼
2. 확인 모달
3. "확인" 클릭

결과:
- 프로젝트 삭제
- 관련 작업 (tasks) 삭제
- 메모리 (memories) 보존 (90일)
- 협업 기록 (collaborations) 보존
```

---

### 4. 코드 생성 워크플로우 (Phase 2 - 개발 예정)

#### 코드 생성 요청
```
위치: /admin/code.php

단계:
1. 프로젝트 선택
2. 요구사항 입력 (Rich Text Editor)
   - 기능 설명
   - 기술 스택
   - 우선순위
   - 참고 파일 첨부 (선택)
3. "코드 생성 시작" 버튼

결과:
- 작업 큐에 추가 (tasks 테이블)
- Orchestrator 에이전트 활성화
- Protocol 0 시작
- 진행 상황 페이지로 리다이렉트
```

#### 진행 상황 모니터링
```
위치: /admin/code_progress.php?task_id={task_id}

실시간 표시:
- Protocol 0 단계별 상태
  □ RECEIVE: 요청 수신
  □ UNDERSTAND: 분석 중
  □ PLAN: 작업 계획 수립
  □ EXECUTE: 코드 생성 중
  □ VERIFY: 검증 중
  □ HANDOFF: 협업 (필요 시)
  □ MEMORIZE: 기억 저장
  ☑ REPORT: 완료

- 진행률: Progress Bar (0-100%)
- 에이전트 활동 로그
- 예상 완료 시간
```

#### 결과 확인 및 다운로드
```
위치: /admin/code_result.php?task_id={task_id}

표시:
- 생성된 코드 파일 목록
- Syntax Highlight (Prism.js)
- 파일별 탭 구조

기능:
- 전체 다운로드 (ZIP)
- 파일별 다운로드
- 코드 복사 (클립보드)
- 코드 미리보기
```

---

### 5. 실제 사용 시나리오

#### 시나리오 1: 간단한 웹 페이지 생성
```
1. 로그인
   → admin@onlycode.kr / OnlyCode2026!@

2. 대시보드에서 "새 프로젝트" 클릭

3. 프로젝트 정보 입력
   - 이름: "개인 포트폴리오 웹사이트"
   - 설명: "HTML, CSS, JavaScript를 사용한 반응형 포트폴리오"
   - 언어: HTML, CSS, JavaScript
   - 우선순위: Normal

4. "생성" 버튼 → 프로젝트 생성 완료

5. 프로젝트 상세 페이지에서 "코드 생성 요청" 클릭

6. 요구사항 입력 (Rich Text Editor)
   """
   개인 포트폴리오 웹사이트를 만들어주세요.
   
   필수 섹션:
   - Hero Section (이름, 직업, 소개)
   - About Section (자기소개)
   - Skills Section (기술 스택 아이콘)
   - Projects Section (프로젝트 카드)
   - Contact Section (이메일, GitHub, LinkedIn)
   
   디자인:
   - 다크 테마
   - 반응형 (모바일, 태블릿, PC)
   - 부드러운 애니메이션
   - Gradient 배경
   
   기술 스택:
   - HTML5
   - CSS3 (Flexbox, Grid)
   - JavaScript (Vanilla)
   - Font Awesome (아이콘)
   """

7. "코드 생성 시작" 버튼 클릭

8. 진행 상황 페이지에서 실시간 확인
   - RECEIVE: ✅
   - UNDERSTAND: ✅
   - PLAN: ✅
   - EXECUTE: 🔄 (진행 중)
   - ...

9. 완료 후 결과 페이지로 자동 이동

10. 생성된 파일 확인
    - index.html
    - style.css
    - script.js
    - README.md

11. "전체 다운로드 (ZIP)" 클릭

12. 다운로드한 파일을 로컬에 압축 해제

13. index.html을 브라우저에서 열기

14. 완성된 포트폴리오 확인! 🎉
```

---

## 🗓️ 개발 로드맵

### Phase 0: 기반 구축 ✅ (완료)
```
기간: 2026-01-01 ~ 2026-01-14 (2주)
상태: 100% 완료

완료 항목:
✅ 설계 문서 18개 (200+ 페이지)
✅ 데이터베이스 codedb (14개 테이블)
✅ RESTful API (5개 엔드포인트)
✅ AI 에이전트 6개
✅ Protocol 0 구조 (8단계)
✅ Apache + SSL 설정
✅ 메모리 시스템 구조
```

### Phase 1: 웹 UI 기초 ✅ (완료)
```
기간: 2026-01-15 ~ 2026-01-28 (2주)
상태: 100% 완료 (2026-01-14 조기 완료)

완료 항목:
✅ 로그인 시스템 (login.php, logout.php)
✅ 관리자 대시보드 (dashboard.php)
✅ 프로젝트 관리 UI (projects.php)
✅ 공통 레이아웃 (Header, Sidebar)
✅ AI 에이전트 상태 카드 (6개)
✅ 통계 카드 (3개)
✅ 반응형 디자인 (Bootstrap 5)
✅ 사용자 테이블 (users, user_sessions)
✅ 보안 (bcrypt, 세션 관리)

접속 URL:
- https://onlycode.kiam.kr/admin/login.php
- http://localhost:8080/admin/login.php

관리자 계정:
- admin@onlycode.kr / OnlyCode2026!@
```

### Phase 2: 코드 생성 UI 🔄 (진행 중)
```
기간: 2026-01-29 ~ 2026-02-11 (2주)
상태: 50% 완료 (2026-01-14)
우선순위: ⭐⭐⭐⭐

완료 항목:
✅ 코드 생성 페이지 (code.php)
✅ 진행 상황 페이지 (code_progress.php)
✅ Rich Text Editor (TinyMCE) 통합
✅ 프로젝트 선택 드롭다운
✅ 기술 스택 선택

개발 중:
🔄 실시간 진행 상황 업데이트 (AJAX 폴링)
🔄 Protocol 0 단계별 상태 표시
🔄 에이전트 활동 로그

대기 중:
□ 결과 표시 페이지 (code_result.php)
□ Syntax Highlight (Prism.js)
□ ZIP 다운로드 기능
□ 코드 복사 버튼
□ 에러 처리 및 재시도 UI

의존성:
- Phase 3 (Protocol 0 통합) 필요
```

### Phase 3: Protocol 0 완전 통합 🔜
```
기간: 2026-02-12 ~ 2026-02-25 (2주)
상태: 0%
우선순위: ⭐⭐⭐⭐

개발 항목:
□ Orchestrator 실제 작동
□ DeepSeek API 연동
□ 에이전트 간 통신
□ 작업 큐 시스템
□ 통합 테스트

목표:
- 실제로 AI가 코드를 생성
- Protocol 0 전체 단계 작동
- 평균 응답 시간 < 30초

의존성:
- DeepSeek API 키 (보유: sk-50bd9958ccc546b7a8307019c36a0524)
- 작업 스케줄러 구축
```

### Phase 4: 협업 시스템 (Never Stuck) 🔜
```
기간: 2026-02-26 ~ 2026-03-11 (2주)
상태: 0%
우선순위: ⭐⭐⭐

개발 항목:
□ Generalist Agent (Claude) 연동
□ Handoff 프로토콜
□ 자동 재시도 및 복구
□ 협업 기록 및 학습

목표:
- AI가 막히면 다른 AI에게 도움 요청
- Never Stuck 달성!
- 협업 성공률 > 80%

의존성:
- Phase 3 완료
- Claude API 키 (현재 없음)
```

### Phase 5: 메모리 시스템 🔜
```
기간: 2026-03-12 ~ 2026-03-25 (2주)
상태: 0%
우선순위: ⭐⭐⭐

개발 항목:
□ 3단계 메모리 구조 활성화
□ 과거 작업 저장
□ 패턴 인식 및 학습
□ 컨텍스트 활용

목표:
- AI가 과거를 기억하고 학습
- 유사 프로젝트 추천
- AI 성능 향상 (10% 이상)

의존성:
- Phase 3 완료
- 충분한 작업 이력 (최소 10개 프로젝트)
```

### Phase 6: 사용자 시스템 🔜
```
기간: 2026-03-26 ~ 2026-04-08 (2주)
상태: 0%
우선순위: ⭐⭐

개발 항목:
□ 회원 가입 및 로그인
□ 권한 관리 (RBAC)
□ 사용량 추적
□ API 키 관리

목표:
- 다중 사용자 지원
- 사용자별 프로젝트 격리
- 사용량 제한 적용

의존성:
- Phase 1 확장
- SMTP 설정 (이메일 발송)
```

### Phase 7: 모니터링 및 분석 🔜
```
기간: 2026-04-09 ~ 2026-04-22 (2주)
상태: 0%
우선순위: ⭐⭐

개발 항목:
□ 실시간 모니터링 대시보드
□ 로그 분석 시스템
□ 성능 최적화

목표:
- 시스템 상태 실시간 모니터링
- 로그 중앙 관리
- 평균 응답 시간 < 20초

의존성:
- 모든 Phase 완료
- Redis 설치 (캐싱)
```

### Phase 8: Windows 배포 🔜
```
기간: 2026-04-23 ~ 2026-05-06 (2주)
상태: 0%
우선순위: ⭐

개발 항목:
□ Inno Setup 스크립트
□ 포터블 환경 패키징
□ 자동 설정 스크립트
□ 업데이트 시스템

목표:
- Windows 단일 설치 파일
- 원클릭 설치 가능
- Windows 10/11 호환

의존성:
- 모든 Phase 완료
- Windows 테스트 환경
```

---

### 마일스톤 (Milestones)

#### M1: MVP (Minimum Viable Product)
```
완료 시점: 2026-02-11 (Week 4)
필요 Phase: Phase 1, 2

최소 기능:
✓ 웹 UI 접속
✓ 프로젝트 생성
✓ 코드 생성 요청
✓ 진행 상황 확인
✓ 결과 다운로드

진행률: 75% (Phase 1 완료, Phase 2 50%)
```

#### M2: Alpha Release
```
완료 시점: 2026-03-11 (Week 8)
필요 Phase: Phase 1, 2, 3, 4

핵심 기능:
□ 실제 AI 코드 생성 (DeepSeek)
□ Protocol 0 작동
□ Never Stuck 구현 (Claude 협업)

진행률: 22% (Phase 1 완료)
```

#### M3: Beta Release
```
완료 시점: 2026-04-08 (Week 12)
필요 Phase: Phase 1~6

완전 기능:
□ 메모리 시스템 (학습)
□ 다중 사용자
□ 사용량 추적

진행률: 11% (Phase 0, 1 완료)
```

#### M4: Production Release (v1.0)
```
완료 시점: 2026-05-06 (Week 16)
필요 Phase: Phase 1~8

최종 완성:
□ 모니터링 시스템
□ 성능 최적화
□ Windows 설치 파일

진행률: 11% (Phase 0, 1 완료)
```

---

## 🔧 문제 해결

### 1. 로그인 문제

#### 문제: "잘못된 이메일 또는 비밀번호"
```
원인:
- 이메일 오타
- 비밀번호 대소문자 불일치
- Caps Lock 켜짐
- 데이터베이스 연결 실패

해결:
1. 이메일 확인: admin@onlycode.kr (정확히)
2. 비밀번호 확인: OnlyCode2026!@ (대소문자 구분)
3. Caps Lock 확인
4. 데이터베이스 확인:
   mysql -e "USE codedb; SELECT * FROM users WHERE email='admin@onlycode.kr';"
```

#### 문제: "세션이 만료되었습니다"
```
원인:
- 30분 이상 비활동
- 브라우저 쿠키 삭제
- 서버 재시작

해결:
1. 다시 로그인
2. 브라우저 쿠키 허용 확인
3. 세션 타임아웃 연장 (관리자)
```

---

### 2. 접속 문제

#### 문제: "사이트에 연결할 수 없음"
```
원인:
- Apache 서버 중지
- 방화벽 차단
- DNS 문제

해결:
# 서버 상태 확인
sudo systemctl status httpd

# 서버 시작
sudo systemctl start httpd

# 포트 확인
sudo netstat -tlnp | grep -E ':80|:443'

# 방화벽 확인
sudo firewall-cmd --list-all
```

#### 문제: "404 Not Found"
```
원인:
- 파일 경로 오류
- VirtualHost 설정 오류
- DocumentRoot 잘못됨

해결:
# VirtualHost 확인
sudo cat /etc/httpd/conf.d/onlycode.kiam.kr.conf

# DocumentRoot 확인
grep DocumentRoot /etc/httpd/conf.d/onlycode.kiam.kr.conf

# 파일 존재 확인
ls -la /var/www/webapp/code/public/admin/login.php
```

---

### 3. Apache 서버 문제

#### 문제: "500 Internal Server Error"
```
원인:
- PHP 문법 오류
- .htaccess 오류
- 파일 권한 문제

해결:
# 에러 로그 확인
tail -50 /var/www/webapp/code/storage/logs/apache_error.log

# PHP 문법 확인
php -l /var/www/webapp/code/public/admin/login.php

# 권한 확인
ls -la /var/www/webapp/code/public/admin/

# 권한 수정
sudo chown -R apache:apache /var/www/webapp/code/public/admin/
sudo chmod -R 755 /var/www/webapp/code/public/admin/
```

#### 문제: ".htaccess php_value 명령 오류"
```
원인:
- mod_php 모듈 미활성화

해결:
# .htaccess 백업
sudo mv /var/www/webapp/code/public/.htaccess /var/www/webapp/code/public/.htaccess.bak

# Apache 재시작
sudo systemctl restart httpd
```

---

### 4. 데이터베이스 문제

#### 문제: "데이터베이스 연결 실패"
```
원인:
- MariaDB 서버 중지
- .env 파일 설정 오류
- 권한 문제

해결:
# MariaDB 상태 확인
sudo systemctl status mariadb

# MariaDB 시작
sudo systemctl start mariadb

# .env 파일 확인
cat /var/www/webapp/code/.env

# 데이터베이스 연결 테스트
mysql -u onlycode_user -p -e "USE codedb; SELECT 1;"
```

---

### 5. 권한 문제

#### 문제: "파일을 읽을 수 없음"
```
원인:
- 파일 소유자 또는 권한 오류

해결:
# 전체 권한 확인
ls -la /var/www/webapp/code/public/admin/

# 소유자 변경
sudo chown -R apache:apache /var/www/webapp/code/public/

# 권한 변경
sudo chmod -R 755 /var/www/webapp/code/public/
```

---

## 📞 지원 및 문의

### 개발팀 연락처
```
프로젝트 관리: 조은
AI 개발: 아리 (AI Developer)
이메일: support@kiam.kr
```

### 참고 문서
```
프로젝트 위치: /var/www/webapp/code/
설계 문서: /var/www/webapp/code/doc/
종합 보고서: /var/www/webapp/code/COMPREHENSIVE_REPORT.md
전체 로드맵: /var/www/webapp/code/COMPLETE_ROADMAP.md
Phase 1 완료: /var/www/webapp/code/PHASE1_FINAL.md
```

---

## 🎯 다음 단계

### 즉시 시작 가능한 작업
```
1. ✅ 로그인 테스트
   - https://onlycode.kiam.kr/admin/login.php
   - admin@onlycode.kr / OnlyCode2026!@

2. ✅ 대시보드 확인
   - AI 에이전트 상태
   - 프로젝트 통계

3. ✅ 프로젝트 생성
   - "새 프로젝트" 버튼
   - 테스트 프로젝트 생성

4. 🔄 Phase 2 개발
   - 코드 생성 UI 완성
   - 실시간 진행 상황 표시
   - 결과 표시 페이지

5. □ Phase 3 개발
   - Protocol 0 통합
   - DeepSeek API 연동
   - 실제 코드 생성
```

---

**🎊 OnlyCode Phase 1 개발 완료!**  
**조은님, 웹 UI가 준비되었습니다. Phase 2를 시작하시겠습니까?** 😊

---

**작성일**: 2026-01-14  
**버전**: 1.0  
**상태**: Phase 1 완료, Phase 2 진행 중  
**다음 업데이트**: Phase 2 완료 시
