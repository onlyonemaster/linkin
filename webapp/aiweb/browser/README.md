# AI Pin & Fit Browser

나를 대신해 세상과 일하는 디지털 분신 브라우저

## 개요

AI Pin & Fit Browser는 Electron 기반의 Chromium 브라우저로, AI 기능과 FIT/PIN 매칭 엔진이 통합된 차세대 웹 브라우저입니다.

## 주요 기능

### 🎯 FIT (적합성) 매칭
- 사용자의 관심사와 업무 컨텍스트 기반 추천
- 개인화된 콘텐츠, 도구, 솔루션 제안
- 신뢰도 점수를 통한 정확한 매칭

### 📍 PIN (정확성) 매칭
- 정확한 키워드 및 의미론적 검색
- 타이밍 정확도와 타겟 정밀도 제공
- 기술 문서 및 구체적인 정보 탐색

### 💬 AI 채팅
- DeepSeek AI 연동
- 현재 페이지 컨텍스트 인식
- 실시간 대화형 어시스턴트

### 🌐 Chromium 브라우저 엔진
- 빠르고 안정적인 웹 브라우징
- 최신 웹 표준 지원
- Chrome과 100% 호환

## 시스템 요구사항

- **운영체제**: Windows 10/11, macOS 10.13+, Linux (Ubuntu 18.04+)
- **메모리**: 4GB RAM 이상 권장
- **디스크**: 500MB 이상 여유 공간
- **네트워크**: 인터넷 연결 필수

## 설치 방법

### 개발 모드 실행

```bash
# 의존성 설치
npm install

# 개발 모드 실행
npm run dev
```

### 프로덕션 빌드

```bash
# Windows용 빌드
npm run build:win

# macOS용 빌드
npm run build:mac

# Linux용 빌드
npm run build:linux
```

빌드된 설치 파일은 `dist/` 디렉토리에 생성됩니다.

## 사용 방법

### 1. 로그인

우측 상단의 프로필 버튼을 클릭하여 로그인합니다.

```
이메일: your-email@example.com
비밀번호: your-password
```

### 2. 웹 브라우징

- 주소창에 URL 입력 또는 검색어 입력
- 뒤로/앞으로/새로고침 버튼 사용
- 홈 버튼으로 홈페이지 이동

### 3. AI 채팅 사용

1. 우측 사이드바의 "AI 채팅" 탭 선택
2. 메시지 입력 후 전송
3. AI의 응답 확인

### 4. FIT 매칭

1. 사이드바의 "FIT" 탭 선택
2. 찾고자 하는 내용 입력
3. 매칭 타입 선택 (콘텐츠/도구/솔루션/일반)
4. "매칭 시작" 버튼 클릭

### 5. PIN 매칭

1. 사이드바의 "PIN" 탭 선택
2. 정확한 검색어 입력
3. 매칭 타입 (정확한 매칭/키워드/의미론적) 선택
4. 타겟 타입 (일반/구체적/기술적) 선택
5. "매칭 시작" 버튼 클릭

## 프로젝트 구조

```
browser/
├── main.js                 # Electron 메인 프로세스
├── preload.js              # Preload 스크립트
├── package.json            # 패키지 정보 및 빌드 설정
├── renderer/               # 렌더러 프로세스
│   ├── index.html         # 메인 UI
│   ├── sidebar.html       # 사이드바 UI
│   ├── css/
│   │   ├── main.css      # 메인 스타일
│   │   └── sidebar.css   # 사이드바 스타일
│   └── js/
│       ├── main.js       # 메인 로직
│       ├── sidebar.js    # 사이드바 로직
│       └── api-client.js # API 클라이언트
└── assets/                # 리소스 (아이콘 등)
```

## API 서버 연동

브라우저는 다음 API 서버와 통신합니다:

- **서버 URL**: `https://aiweb.kiam.kr`
- **인증**: JWT 토큰 기반
- **API 엔드포인트**:
  - `/api/auth/login.php` - 로그인
  - `/api/user/profile.php` - 프로필 관리
  - `/api/ai/chat.php` - AI 채팅
  - `/api/matching/fit.php` - FIT 매칭
  - `/api/matching/pin.php` - PIN 매칭
  - `/api/analytics/usage.php` - 사용량 통계

## 설정

설정은 `electron-store`를 통해 자동으로 저장됩니다:

- 로그인 토큰
- 사용자 정보
- 홈페이지 URL
- 기타 사용자 설정

## 개발 가이드

### 메인 프로세스 (main.js)

- Electron 앱 생명주기 관리
- BrowserWindow 및 BrowserView 생성
- IPC 통신 핸들러

### 렌더러 프로세스 (renderer/)

- UI 렌더링
- 사용자 인터렉션 처리
- API 클라이언트 통신

### Preload 스크립트 (preload.js)

- 안전한 API 노출
- Context Bridge를 통한 메인-렌더러 통신

## 보안

- **Context Isolation**: 활성화
- **Node Integration**: 비활성화
- **Web Security**: 활성화
- **Sandbox**: 활성화 (브라우저 뷰 제외)

## 문제 해결

### 브라우저가 시작되지 않는 경우

```bash
# 캐시 삭제
rm -rf node_modules
npm install
```

### API 연결 오류

1. 서버 URL이 올바른지 확인: `https://aiweb.kiam.kr`
2. 네트워크 연결 확인
3. 로그인 토큰이 유효한지 확인

### 로그 확인

개발 모드에서 실행 시 콘솔에서 로그 확인:

```bash
npm run dev
```

## 라이선스

MIT License

## 지원

문제가 발생하면 다음으로 연락하세요:

- **이메일**: support@aiweb.kiam.kr
- **웹사이트**: https://aiweb.kiam.kr

## 업데이트

최신 버전은 공식 웹사이트에서 다운로드할 수 있습니다.

---

© 2026 AI Pin & Fit Team. All rights reserved.
