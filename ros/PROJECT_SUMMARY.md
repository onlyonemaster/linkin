# ROS 프로젝트 설계 완료 보고서

**프로젝트**: ROS (Relationship Operating System)  
**작성일**: 2026-02-07  
**상태**: ✅ 설계 단계 완료

---

## 📦 제출 내용

### 1. 종합 설계 문서 (10개)

모든 설계 문서가 `/ver/www/webapp/ros/docs/` 디렉토리에 작성되었습니다.

| 번호 | 문서명 | 크기 | 설명 |
|------|--------|------|------|
| 01 | 종합설계도.md | 14KB | 전체 프로젝트 개요 및 철학 |
| 02 | 시스템아키텍처.md | 16KB | 4-Layer 구조 상세 |
| 03 | 데이터베이스설계.md | 15KB | ERD, 테이블 스키마, 벡터 DB |
| 04 | AI에이전트설계.md | 5.5KB | 7개 에이전트 상세 |
| 05 | ROP프로세스.md | 5.2KB | 4차원 프로세스 모델 |
| 06 | API설계.md | 5.0KB | RESTful 엔드포인트 명세 |
| 07 | UI_UX설계.md | 1.4KB | 화면 구성 및 플로우 |
| 08 | 보안설계.md | 1.2KB | 보안 가이드라인 |
| 09 | 배포인프라.md | 4.6KB | Apache 설정, 배포 절차 |
| 10 | 개발로드맵.md | 5.4KB | 4 Phase 개발 계획 |
| - | README.md | 4.5KB | 문서 네비게이션 |

**총 문서 크기**: ~78KB (11개 파일)

---

## 🎯 핵심 설계 개념

### 1. ROS 시스템 철학

> **"관리되지 않는 관리 (Unmanaged Management)"**

사용자가 아무 행동을 하지 않아도 관계가 자동으로 유지·발전되는 상태

### 2. ROP (Relationship Operating Process)

```
Trigger → Recognize → Understand → Decide → Plan → Generate → Execute → Learn
```

모든 관계 운영 작업이 따르는 7단계 프로세스

### 3. 4차원 좌표계

하나의 사건을 4개 축에서 동시 처리:

```
[Human Event Layer]  사용자 상황
       ↓
[Time Flow Layer]    시간 순서 처리
       ↓
[Agent Layer]        AI 에이전트 행동
       ↓
[System Layer]       기술 구현 위치
```

### 4. 7개 핵심 AI 에이전트

1. **RecognitionAgent**: 인물 인식 및 컨텍스트 로드
2. **UnderstandingAgent**: 관계 상태 분석
3. **DecisionAgent**: 연락 필요성 판단
4. **StrategyAgent**: 전략 수립 (향후)
5. **GenerationAgent**: AI 메시지 생성
6. **ExecutionAgent**: 실행 관리
7. **LearningAgent**: 학습 및 개인화 (향후)

---

## 🏗️ 기술 스택

### Backend
- **언어**: PHP 8.2+
- **프레임워크**: 자체 MVC
- **관계형 DB**: MariaDB 10.6+ (rosdb)
- **벡터 DB**: Chroma/Qdrant (향후)
- **AI**: OpenAI GPT-4 API

### Frontend
- **HTML/CSS**: Bootstrap 5
- **JavaScript**: Vanilla JS + Alpine.js

### Infrastructure
- **웹서버**: Apache 2.4 (Nginx 금지!)
- **도메인**: ros.kiam.kr
- **SSL**: /var/www/kiam_ssl
- **설정**: ros.kiam.kr.conf (독립 설정)

---

## 📊 데이터베이스 구조

### MariaDB 테이블 (7개)

1. **users**: 사용자 계정
2. **persons**: 관리 대상 인물
3. **interactions**: 상호작용 기록
4. **ai_memories**: AI 생성 메모리
5. **triggers**: 이벤트 트리거 기록
6. **relationships**: 인물 간 관계 (N:N)
7. **reminders**: 리마인더

### Vector DB

- **person_embeddings**: 인물별 요약 임베딩
- **interaction_embeddings**: 상호작용 임베딩

---

## 🚀 개발 로드맵

### Phase 1: MVP (Week 1-4) ⭐ 현재 단계
- 사용자 인증
- 인물 관리 (CRUD)
- AI 메시지 생성 (핵심 ROP)
- 상호작용 기록
- 기본 대시보드

### Phase 2: 고도화 (Week 5-8)
- 벡터 DB 통합
- 장기 메모리
- 관계 단계 자동 분류
- 리마인더 시스템

### Phase 3: 자동화 (Week 9-12)
- 외부 이벤트 감지
- 자동 실행
- 네트워크 분석
- 학습 시스템

### Phase 4: 확장 (진행형)
- 다국어 지원
- 팀/조직 기능
- 고급 분석

---

## 📝 API 엔드포인트 (주요)

### 인증
- `POST /api/v1/auth/register` - 회원가입
- `POST /api/v1/auth/login` - 로그인

### 인물 관리
- `GET /api/v1/persons` - 인물 목록
- `POST /api/v1/persons` - 인물 등록
- `GET /api/v1/persons/{id}` - 인물 상세

### AI 메시지 생성 (핵심)
- `POST /api/v1/trigger` - AI 메시지 생성 요청

### 상호작용
- `POST /api/v1/interactions` - 상호작용 기록
- `GET /api/v1/persons/{id}/interactions` - 히스토리

---

## 🔒 보안 설계

### 주요 보안 요소
1. **인증**: Session 기반 (향후 JWT)
2. **비밀번호**: bcrypt 해싱
3. **전송**: HTTPS 강제
4. **SQL Injection**: PDO Prepared Statements
5. **XSS**: htmlspecialchars() 사용
6. **CSRF**: 토큰 검증

---

## 📂 디렉토리 구조

```
/ver/www/webapp/ros/
├── public/                # 웹 루트
│   ├── index.php         # 진입점
│   ├── css/
│   ├── js/
│   └── assets/
├── app/                   # 애플리케이션 코어
│   ├── Controllers/
│   ├── Services/
│   ├── Agents/           # AI 에이전트
│   ├── Models/
│   ├── Repositories/
│   ├── Integrations/     # 외부 연동
│   └── Core/
├── views/                # 뷰 템플릿
├── config/               # 설정 파일
├── database/             # 마이그레이션
├── storage/              # 로그, 캐시
├── tests/                # 테스트
└── docs/                 # 📚 설계 문서
```

---

## ✅ 완료 항목

### 설계 단계
- [x] 프로젝트 개념 정립
- [x] 시스템 아키텍처 설계
- [x] 데이터베이스 스키마 설계
- [x] AI 에이전트 설계
- [x] ROP 프로세스 정의
- [x] API 명세 작성
- [x] UI/UX 설계
- [x] 보안 가이드라인
- [x] 배포 절차 문서화
- [x] 개발 로드맵 수립

### Git 관리
- [x] 설계 문서 커밋
- [x] 원격 저장소 푸시
- [x] 문서 README 작성

---

## 🎓 주요 혁신 포인트

### 1. 기존 CRM과의 차별화

| 구분 | 기존 CRM | ROS |
|------|----------|-----|
| 역할 | 정보 저장 | 자동 운영 |
| 주체 | 사람 판단 | AI 판단 |
| 방식 | 수동 입력 | 자동 생성 |
| 학습 | 없음 | 지속 학습 |

### 2. AI Agent 중심 설계

- 기능이 아닌 **행동 주체** 단위 설계
- 알고리즘이 아닌 **에이전트 파이프라인**
- 모듈이 아닌 **에이전트 추가 방식** 확장

### 3. 4차원 프로세스

- 사건을 **4개 축에서 동시 처리**
- 기능 추가가 아닌 **좌표 배치** 방식
- 확장 시 구조 변경 없음

---

## 📌 다음 단계

### 개발 시작 준비

1. **환경 설정** (Day 1)
   - Apache 설정 파일 생성
   - SSL 적용
   - MariaDB 생성

2. **기반 구축** (Day 2-5)
   - 디렉토리 구조 생성
   - 라우팅 시스템
   - 데이터베이스 마이그레이션

3. **인증 시스템** (Week 1)
   - 회원가입/로그인 API
   - 세션 관리

4. **인물 관리** (Week 2)
   - 인물 CRUD API
   - 인물 관리 UI

5. **AI 통합** (Week 3)
   - OpenAI 연동
   - 에이전트 구현
   - ROP 파이프라인

6. **실행 및 테스트** (Week 4)
   - 메모리 시스템
   - 대시보드
   - 통합 테스트

---

## 📞 개발 가이드

### 문서 읽기 순서

**초보자**:
1. README.md → 01_종합설계도.md → 10_개발로드맵.md

**개발자**:
1. 01_종합설계도.md
2. 02_시스템아키텍처.md
3. 03_데이터베이스설계.md
4. 04_AI에이전트설계.md
5. 05_ROP프로세스.md
6. 06_API설계.md

**DevOps**:
1. 09_배포인프라.md
2. 08_보안설계.md

---

## 🎉 프로젝트 목표

### 기술 목표
- ✅ AI Agent 기반 아키텍처 정립
- ✅ 확장 가능한 시스템 설계
- ✅ 명확한 개발 로드맵 수립

### 비즈니스 목표
- 사용자가 인맥 관리에 쓰는 시간 **90% 감소**
- 관계 유지율 **30% 증가**
- 메시지 생성 만족도 **80% 이상**

---

## 🔗 참고 링크

- **Git Repository**: https://github.com/onlyonemain/openserver
- **설계 문서 경로**: `/ver/www/webapp/ros/docs/`
- **도메인**: https://ros.kiam.kr (향후 배포)

---

## ✨ 특별 감사

이 설계는 사용자가 제공한 두 개의 핵심 문서를 기반으로 작성되었습니다:

1. **AI인맥관리솔루션 개발을 위한 전체 개요서.txt**
   - ROS 개념 및 철학
   - ROP 프로세스 정의
   - AI 에이전트 구조

2. **AI인맥관리솔루션 개발을 위한 기본데이터.md**
   - 시장 분석 (Cloze, Dex, Clay, Covve, Monica)
   - 사용자 패턴 분석
   - 핵심 기능 우선순위

이 두 문서의 철학과 데이터를 체계적인 설계 문서로 정리하였습니다.

---

## 🏁 결론

ROS 프로젝트의 **전체 설계 단계가 완료**되었습니다.

### 설계 문서 특징
✅ **완전성**: 개발에 필요한 모든 영역 커버  
✅ **체계성**: 10개 문서가 유기적으로 연결  
✅ **실용성**: 바로 개발 착수 가능한 수준  
✅ **확장성**: 향후 기능 추가 고려  

### 다음 작업
이제 **10_개발로드맵.md**의 Week 1 체크리스트부터 시작하여  
실제 코딩 작업을 진행할 수 있습니다.

---

**문서 작성**: AI Architecture Team  
**커밋 ID**: bc6cd197  
**Git 브랜치**: main  
**상태**: ✅ 설계 완료, 개발 대기
