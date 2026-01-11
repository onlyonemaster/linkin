# AI Pin & Fit 브라우저 프로젝트

## 🎯 프로젝트 개요

**AI Pin & Fit 브라우저**는 사용자를 대신해 세상과 일하고, 연결하고, 걸러주고, 정확히 전달하는 **디지털 분신** 브라우저입니다.

### 핵심 개념
- **FIT (적합성)**: 사용자에게 맞는 정보만 선별
- **PIN (정확성)**: 정확한 타이밍에 정확한 내용 전달
- **브라우저 = AI 비서**: 브라우저 자체가 AI 비서 역할 수행

## 📁 프로젝트 구조

```
/var/www/webapp/aiweb/
├── browser/              # Electron 브라우저 소프트웨어
├── public/               # 웹 서버 공개 디렉토리 (홈페이지)
├── api/                  # RESTful API 엔드포인트
├── includes/             # 공통 PHP 파일
├── classes/              # PHP 클래스
├── sql/                  # 데이터베이스 스키마
├── docs/                 # 문서
└── tests/                # 테스트 코드
```

## 🔧 기술 스택

### 브라우저 (클라이언트)
- **엔진**: Electron.js + Chromium
- **프레임워크**: React.js / TypeScript
- **스타일**: TailwindCSS
- **로컬 DB**: SQLite, IndexedDB

### 서버 (OpenServer)
- **웹 서버**: Apache 2.4
- **백엔드**: PHP 8.1+
- **데이터베이스**: MariaDB 10.6+
- **캐싱**: Redis
- **인증**: JWT

### AI 연동
- **초기 API**: DeepSeek (테스트용)
- **추가 API**: Claude, ChatGPT
- **향후 계획**: 자체 LML API

## 🚀 빠른 시작

### 1. 데이터베이스 설정

```bash
# MySQL 접속
mysql -u root -p

# 데이터베이스 생성
CREATE DATABASE aiwebdb CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
exit;

# 스키마 적용
mysql -u root -p aiwebdb < sql/schema.sql
```

### 2. 서버 설정

```bash
# config.php 설정 확인
vi includes/config.php

# Apache 가상 호스트 설정 (필요시)
# SSL 인증서: /var/www/kiam_ssl
```

### 3. 브라우저 개발 환경

```bash
# 브라우저 디렉토리 이동
cd browser/

# 의존성 설치
npm install

# 개발 서버 실행
npm run dev

# 빌드
npm run build:win  # Windows용
npm run build:mac  # Mac용
```

## 📋 개발 로드맵

- [x] 프로젝트 초기 설계
- [ ] 데이터베이스 스키마 생성
- [ ] API 기본 구조 구축
- [ ] Electron 브라우저 기본 틀 생성
- [ ] AI Gateway 구현
- [ ] 대시보드 UI 개발
- [ ] FIT & PIN 매칭 엔진 개발
- [ ] 60가지 핵심 기능 순차 구현

## 📖 문서

- [상세 개발 설계서](./AI_PIN_FIT_BROWSER_DETAILED_DESIGN.md) - 전체 아키텍처 및 구현 계획
- [API 문서](./docs/api-reference.md) - API 엔드포인트 레퍼런스
- [사용자 가이드](./docs/user-guide.md) - 사용자 매뉴얼

## 🔐 보안 정책

- **API Key 보호**: 브라우저는 절대 API 키를 직접 관리하지 않음
- **OpenServer 경유**: 모든 AI 요청은 OpenServer를 통해서만 처리
- **데이터 암호화**: 로컬 데이터 금고는 암호화됨
- **최소 수집 원칙**: 필요한 데이터만 요약하여 서버 전송

## 🎯 60가지 핵심 기능

이 브라우저는 다음 10개 분야에서 60가지 핵심 기능을 제공합니다:

1. **정체성 & 시스템** (1-6)
2. **업무 자동화** (7-9)
3. **정보 & 소통** (10-14)
4. **마케팅 & 매칭** (15-18, 45-48)
5. **데이터 & 보안** (19-21, 49-52)
6. **연결** (22-23)
7. **UX & 확장** (24-26, 53-55)
8. **신뢰 & 진화** (27-30)
9. **입력 & 판단** (31-37)
10. **감정 & 학습** (56-60)

전체 목록은 [상세 설계서](./AI_PIN_FIT_BROWSER_DETAILED_DESIGN.md)를 참조하세요.

## 🌐 접속 정보

- **도메인**: https://aiweb.kiam.kr
- **데이터베이스**: aiwebdb
- **SSL 인증서**: /var/www/kiam_ssl

## 📝 개발 규칙

### Git 커밋 메시지
```
feat: 새 기능 추가
fix: 버그 수정
docs: 문서 수정
style: 코드 포맷팅
refactor: 리팩토링
test: 테스트 추가
chore: 기타 작업
```

### 브랜치 전략
- `main`: 프로덕션
- `develop`: 개발 메인 브랜치
- `feature/*`: 기능 개발
- `fix/*`: 버그 수정

## 📞 문의

- **개발 문의**: dev@aiweb.kiam.kr
- **버그 리포트**: bugs@aiweb.kiam.kr

## 📄 라이센스

이 프로젝트는 내부 테스트 및 개발 목적으로 진행되고 있습니다.

---

**최종 업데이트**: 2026-01-11
**버전**: 1.0.0-alpha
