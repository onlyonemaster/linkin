# 🔥 AI 코딩 맞춤형 교육 랜딩페이지

## 프로젝트 개요

**개발자 없이 대표가 직접 만든** 랜딩페이지 + 수강 신청 + 관리자 시스템을 소개하는 다크모드 랜딩페이지입니다.

### 주요 기능
- ✅ 반응형 다크모드 디자인
- ✅ 10개 섹션으로 구성된 원페이지 레이아웃
- ✅ 스크롤 애니메이션 (AOS)
- ✅ 신청 폼 모달
- ✅ 모바일 Sticky CTA
- ✅ 스크롤 진행 표시기
- ✅ 부드러운 스크롤 네비게이션

## 파일 구조

```
project/
├── index.html              # 메인 랜딩페이지
├── login.html              # 관리자 로그인 페이지
├── admin.html              # 관리자 대시보드
├── css/
│   └── style.css          # 다크모드 스타일
├── js/
│   ├── main.js            # JavaScript 인터랙션
│   └── config.js          # API 환경 설정
├── backend/               # 백엔드 API 서버 (외부 서버용)
│   ├── server.js          # Express 서버
│   ├── package.json       # 의존성 패키지
│   ├── .env.example       # 환경 변수 샘플
│   ├── config/            # 데이터베이스 설정
│   │   ├── database.js
│   │   ├── mysql.js
│   │   └── postgresql.js
│   ├── routes/            # API 라우트
│   │   ├── tables.js      # Applications CRUD API
│   │   └── auth.js        # 인증 API
│   └── scripts/
│       └── init-db.js     # DB 초기화 스크립트
├── database/              # 데이터베이스 스키마
│   ├── schema.sql         # MySQL 스키마
│   └── schema_postgresql.sql  # PostgreSQL 스키마
├── server/                # 서버 설정 파일
│   ├── nginx.conf         # Nginx 설정
│   └── ai-coding-api.service  # Systemd 서비스
├── DEPLOYMENT_GUIDE.md    # 외부 서버 배포 가이드
└── README.md              # 프로젝트 문서
```

## 섹션 구성

1. **히어로 섹션** - 강력한 첫인상과 메인 메시지
2. **결과 미리보기** - 만들 수 있는 것들 소개
3. **감정 질문 유도** - 고객의 고민 공감
4. **핵심 전환** - AI 활용의 차별성
5. **교육 방식** - 실시간/맞춤형 교육 소개
6. **4단계 진행 구조** - 명확한 프로세스
7. **대상별 적용 예시** - 타겟별 사용 사례
8. **ROI 직관화** - 외주 vs 직접 제작 비교
9. **참여 방식 선택** - 1:1 / 소그룹 옵션
10. **최종 신청** - 강력한 CTA

## 기술 스택

### Frontend
- **HTML5** - 시맨틱 마크업
- **CSS3** - CSS Variables, Flexbox, Grid
- **JavaScript (ES6+)** - Vanilla JS

### Backend (외부 서버용)
- **Node.js** (v16+) - 서버 런타임
- **Express.js** (v4) - RESTful API 프레임워크
- **MySQL** (v8) 또는 **PostgreSQL** (v13+) - 데이터베이스
- **bcrypt** - 비밀번호 해싱
- **jsonwebtoken** - JWT 인증
- **PM2** - 프로세스 관리

### Infrastructure
- **Nginx** - 웹서버 및 리버스 프록시
- **Systemd** - 서비스 관리

### 라이브러리
- **AOS** - 스크롤 애니메이션
- **Font Awesome** - 아이콘
- **Pretendard** - 한글 웹폰트

## 디자인 시스템

### 컬러 팔레트 (다크모드)
- **Primary**: #FF6B35 (주황)
- **배경**: #0F0F0F ~ #2A2A2A (그라데이션)
- **텍스트**: #FFFFFF (주), #B0B0B0 (보조)
- **Success**: #66BB6A
- **Warning**: #FFC107
- **Danger**: #FF6B6B

### 타이포그래피
- **폰트**: Pretendard
- **크기**: 12px ~ 56px (반응형)
- **웨이트**: 400 (Regular) ~ 700 (Bold)

## 반응형 브레이크포인트

- **Mobile**: < 768px
- **Tablet**: 768px ~ 1023px
- **Desktop**: 1024px+

## 현재 완성 상태

### ✅ 완료된 기능
- [x] HTML 구조 완성 (10개 섹션)
- [x] CSS 다크모드 스타일 완성
- [x] JavaScript 인터랙션 구현
- [x] 반응형 디자인
- [x] 신청 폼 모달
- [x] 네비게이션 & 메뉴
- [x] 스크롤 애니메이션
- [x] 데이터 테이블 설정 (applications)
- [x] API 연동
- [x] 관리자 로그인 시스템
- [x] 관리자 대시보드 페이지
- [x] 세션 기반 인증

### 🎯 추천 다음 단계
- [ ] 실제 이미지 추가 (스크린샷, 로고)
- [ ] 연락처 정보 업데이트
- [ ] SEO 최적화
- [ ] Google Analytics 연동
- [ ] 이메일 알림 설정
- [ ] 외부 서버 배포 ([배포 가이드](./DEPLOYMENT_GUIDE.md) 참조)

## 데이터 구조 (예정)

### applications 테이블
```javascript
{
  id: "UUID",
  name: "string",
  email: "string",
  phone: "string",
  occupation: "string",
  participation_type: "string",  // "1:1 맞춤 코칭" | "소그룹 화상 워크숍"
  goals: "text",
  status: "string",  // "pending" | "contacted" | "completed"
  created_at: "datetime",
  updated_at: "datetime"
}
```

## 사용 방법

### 랜딩페이지 (index.html)
메인 랜딩페이지로, 방문자들이 교육 내용을 확인하고 신청할 수 있습니다.

**주요 기능**:
- 10개 섹션으로 구성된 원페이지
- 신청 폼 모달
- 스크롤 애니메이션
- 모바일 Sticky CTA
- 관리자 로그인 링크 (로고 클릭)

**접근**: `index.html` 또는 `/`

### 관리자 로그인 (login.html)
관리자 인증을 위한 로그인 페이지입니다.

**데모 계정**:
- 아이디: `admin`
- 비밀번호: `admin2025!`

**보안 기능**:
- 세션 기반 인증
- 2시간 자동 로그아웃
- 비인증 접근 차단

**접근**: `login.html` 또는 메인 페이지 로고 클릭

### 관리자 대시보드 (admin.html)
신청자 목록을 확인하고 관리할 수 있는 대시보드입니다.

**주요 기능**:
- 신청 통계 (총 신청, 미처리, 연락완료, 처리완료)
- 신청자 목록 테이블
- 상태 필터링
- 실시간 상태 변경
- 홈페이지 이동 버튼 (우측 상단)
- 로그아웃 버튼 (우측 상단)

**접근**: `admin.html` (로그인 후 자동 이동)

**⚠️ 주의**: 로그인 없이 직접 접근 시 자동으로 로그인 페이지로 리다이렉트됩니다.


## 배포

### 🌐 GenSpark 배포 (권장)
Publish 탭에서 원클릭 배포 가능

- 메인 페이지: `https://mjpyhydg.gensparkspace.com/`
- 관리자 로그인: `https://mjpyhydg.gensparkspace.com/login.html`
- 관리자 대시보드: `https://mjpyhydg.gensparkspace.com/admin.html`

### 🖥️ 외부 서버 배포 (고급)

외부 서버 (Node.js + MySQL + Nginx)로 배포하려면 **[배포 가이드](./DEPLOYMENT_GUIDE.md)**를 참조하세요.

**필요한 파일:**
- 프론트엔드: `index.html`, `login.html`, `admin.html`, `css/`, `js/`
- 백엔드: `backend/` (Node.js + Express API 서버)
- 데이터베이스: `database/schema.sql` (MySQL) 또는 `database/schema_postgresql.sql` (PostgreSQL)
- 서버 설정: `server/nginx.conf`, `server/ai-coding-api.service`

**배포 단계 요약:**
1. Node.js + MySQL/PostgreSQL 설치
2. 백엔드 API 서버 설정 및 실행
3. 데이터베이스 스키마 적용
4. Nginx 웹서버 설정
5. 서비스 시작 및 확인

**상세 가이드**: [DEPLOYMENT_GUIDE.md](./DEPLOYMENT_GUIDE.md)

## 성능 최적화

- ✅ CSS Variables 사용
- ✅ 최소한의 JavaScript
- ✅ CDN 활용 (폰트, 라이브러리)
- ✅ 이미지 지연 로딩 준비
- ✅ 부드러운 애니메이션

## 브라우저 지원

- Chrome (최신)
- Firefox (최신)
- Safari (최신)
- Edge (최신)
- 모바일 브라우저

## 라이선스

© 2025 All rights reserved

## 문의

- Email: contact@example.com
- Phone: 010-XXXX-XXXX

---

**개발 시작일**: 2025-01-23  
**개발 완료일**: 2025-01-23  
**버전**: 1.0.0  
**상태**: ✅ 개발 완료

## 🎉 완성된 기능 요약

### 메인 랜딩페이지 (index.html)
✅ 다크모드 디자인  
✅ 10개 섹션 완성  
✅ 반응형 레이아웃  
✅ 스크롤 애니메이션  
✅ 신청 폼 모달  
✅ API 연동  
✅ 관리자 로그인 링크 (로고 클릭)  

### 관리자 로그인 (login.html)
✅ 세련된 로그인 UI  
✅ 세션 기반 인증  
✅ 2시간 자동 로그아웃  
✅ 데모 계정 정보 표시  
✅ 에러 메시지 처리  

### 관리자 대시보드 (admin.html)
✅ 실시간 통계  
✅ 신청자 목록 테이블  
✅ 상태 필터링  
✅ 상태 변경 기능  
✅ API 연동  
✅ 인증 체크 & 로그아웃  

### 데이터베이스
✅ applications 테이블 생성  
✅ 8개 필드 설정  
✅ RESTful API 연동  

## 🚀 배포 방법

### GenSpark 배포 (권장)

**Publish 탭**에서 원클릭 배포하면 바로 사용 가능합니다!

1. Publish 탭 클릭
2. Deploy 버튼 클릭
3. URL 확인 및 공유

### 접속 URL (GenSpark)
- 메인 페이지: `https://mjpyhydg.gensparkspace.com/`
- 관리자 로그인: `https://mjpyhydg.gensparkspace.com/login.html`
- 관리자 대시보드: `https://mjpyhydg.gensparkspace.com/admin.html`

### 외부 서버 배포

외부 Linux 서버에 배포하려면 **[배포 가이드](./DEPLOYMENT_GUIDE.md)**를 참조하세요.

**배포 대상 예시:**
- AWS EC2, Google Cloud, Azure VM
- Digital Ocean Droplets
- 자체 호스팅 서버 (Ubuntu, CentOS)

**준비물:**
- Node.js v16+
- MySQL 8.0+ 또는 PostgreSQL 13+
- Nginx
- 서버 접속 권한
