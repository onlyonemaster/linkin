# 🎪 AI 코딩 페스티벌 랜딩페이지

AI 기업, 개발자, 교육생이 하나되는 매칭 플랫폼 페스티벌 랜딩페이지

## 🌐 라이브 URL

**https://openwp.kiam.kr/landing/AIfestival/**

---

## 📋 프로젝트 개요

이 프로젝트는 AI 코딩 페스티벌을 위한 현대적이고 화려한 랜딩페이지입니다.

### 타겟 그룹
- 🏢 기업체 (대표, 임원, 팀장)
- 💻 AI코더 (초급~전문가)
- ⚡ 슈퍼개발자 (시니어)
- 🎓 교육 수강생
- 🌟 AI 초보/일반인

---

## 🛠️ 기술 스택

- **Framework**: React 18.3.1
- **Build Tool**: Vite 7.2.7
- **Styling**: Tailwind CSS 3.4.17
- **Animations**: Tailwind CSS (커스텀 애니메이션)
- **Server**: Nginx
- **Protocol**: HTTPS

---

## 🚀 시작하기

### 개발 환경 실행

```bash
# 프로젝트 디렉토리로 이동
cd /var/www/openwp_kiam/landing/AIfestival

# 의존성 설치
npm install

# 개발 서버 실행
npm run dev
```

개발 서버가 실행되면 브라우저에서 `http://localhost:5173` 접속

### 프로덕션 빌드

```bash
# 빌드
npm run build

# 빌드 미리보기
npm run preview
```

---

## 📂 프로젝트 구조

```
AIfestival/
├── src/
│   ├── components/
│   │   ├── Hero.jsx              # 메인 히어로 섹션
│   │   ├── TargetSelector.jsx    # 타겟 그룹 선택 카드
│   │   └── RegistrationForm.jsx  # 참가 신청 폼
│   ├── App.jsx                    # 메인 앱
│   ├── index.css                  # Tailwind 설정
│   └── main.jsx                   # 진입점
├── dist/                          # 빌드 결과물
├── public/
├── index.html
├── package.json
├── vite.config.js
├── tailwind.config.js
├── postcss.config.js
├── README.md
└── DEPLOYMENT_COMPLETE.md
```

---

## 🎨 디자인 시스템

### 컬러 팔레트
```javascript
colors: {
  primary: '#6366f1',    // Indigo
  secondary: '#8b5cf6',  // Purple
  accent: '#ec4899',     // Pink
}
```

### 애니메이션
- `fade-in`: 페이드 인 효과
- `slide-up`: 슬라이드 업 효과
- `float`: 플로팅 효과

---

## 📱 주요 기능

### 1. 반응형 디자인
- 모바일, 태블릿, 데스크톱 완벽 지원
- Flexbox & CSS Grid 활용

### 2. 인터랙티브 UI
- 호버 효과
- 클릭 애니메이션
- 부드러운 스크롤

### 3. 폼 유효성 검사
- 필수 필드 검증
- 이메일 형식 검증
- 전화번호 형식 검증

---

## 🔧 개발 명령어

```bash
# 의존성 설치
npm install

# 개발 서버 실행
npm run dev

# 프로덕션 빌드
npm run build

# 빌드 결과 미리보기
npm run preview

# 린트 검사
npm run lint
```

---

## 📦 배포 프로세스

### 1. 빌드
```bash
npm run build
```

### 2. 빌드 결과 확인
```bash
ls -la dist/
```

### 3. Nginx 재시작 (수정 후)
```bash
sudo systemctl reload nginx
```

---

## 🔒 환경 변수

현재 환경 변수는 사용하지 않습니다. 향후 API 연동 시 `.env` 파일 필요:

```env
VITE_API_URL=https://api.example.com
VITE_ANALYTICS_ID=UA-XXXXXXXXX-X
```

---

## 📊 성능

### 빌드 결과
- HTML: 0.51 kB (gzip: 0.31 kB)
- CSS: 25.31 kB (gzip: 5.26 kB)
- JS: 212.83 kB (gzip: 66.33 kB)

### 최적화
- 코드 스플리팅
- CSS 최소화
- 이미지 최적화 준비
- 캐싱 (30일)

---

## 🐛 버그 리포트

버그를 발견하셨나요? 다음 정보를 포함해주세요:

1. 브라우저 및 버전
2. 재현 단계
3. 예상 결과 vs 실제 결과
4. 스크린샷 (가능하면)

---

## 📝 라이센스

Copyright © 2025 AI Coding Festival. All rights reserved.

---

## 👥 개발팀

- **기획**: 조은님
- **개발**: 아리 (AI Developer Assistant)
- **배포일**: 2025-12-14

---

## 🙏 감사의 말

이 프로젝트는 다음 기술들을 사용했습니다:
- React
- Vite
- Tailwind CSS
- Nginx

---

**Made with ❤️ by 아리 for 조은님**
