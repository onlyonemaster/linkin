# KACAI 홈페이지

국민AI역량진흥문화원(National AI Competency Promotion Culture Center) 공식 홈페이지

## 🎯 프로젝트 개요

AI 시대 인재 양성을 위한 법인 홈페이지입니다.

### 주요 기능

- ✅ 메인 홈페이지 (법인 소개, 사업 안내, 프로그램 소개)
- ✅ 관리자 페이지 (콘텐츠 관리, 메뉴 관리, 사용자 관리)
- ✅ 임시 미리보기 URL 시스템 (v2.1)
- ✅ 관리자 알림 시스템 (v2.1)
- ✅ 고정 메뉴 보호 시스템 (v2.1)

## 🛠 기술 스택

- **Frontend**: Next.js 14, React 19, TypeScript
- **Styling**: Tailwind CSS
- **Database**: Supabase (PostgreSQL)
- **Authentication**: Supabase Auth
- **Deployment**: Vercel (예정)

## 📦 설치 및 실행

### 1. 의존성 설치

```bash
npm install
```

### 2. 환경 변수 설정

`.env.local.example` 파일을 `.env.local`로 복사하고 Supabase 정보를 입력하세요.

```bash
cp .env.local.example .env.local
```

`.env.local` 파일 수정:

```env
NEXT_PUBLIC_SUPABASE_URL=your_supabase_url
NEXT_PUBLIC_SUPABASE_ANON_KEY=your_supabase_anon_key
SUPABASE_SERVICE_ROLE_KEY=your_service_role_key
```

### 3. 데이터베이스 설정

Supabase SQL Editor에서 `lib/database-schema.sql` 파일을 실행하세요.

### 4. 개발 서버 실행

```bash
npm run dev
```

브라우저에서 [http://localhost:3000](http://localhost:3000)을 열어 확인하세요.

## 📁 프로젝트 구조

```
kacai-homepage/
├── app/                    # Next.js App Router
│   ├── admin/             # 관리자 페이지
│   ├── api/               # API Routes
│   ├── preview/           # 미리보기 페이지
│   ├── layout.tsx         # 루트 레이아웃
│   ├── page.tsx           # 메인 페이지
│   └── globals.css        # 전역 스타일
├── components/            # 재사용 컴포넌트
├── lib/                   # 유틸리티 및 설정
│   ├── supabase.ts       # Supabase 클라이언트
│   └── database-schema.sql # DB 스키마
├── public/               # 정적 파일
├── utils/                # 헬퍼 함수
└── package.json
```

## 🔐 관리자 계정

최초 관리자 계정은 Supabase에서 직접 생성해야 합니다.

```sql
-- 1. 사용자 생성
INSERT INTO users (email, name, password_hash, is_active) 
VALUES ('admin@kacai.org', '관리자', 'hashed_password', TRUE);

-- 2. 최고관리자 역할 부여
INSERT INTO user_roles (user_id, role_id) 
VALUES (
  (SELECT id FROM users WHERE email = 'admin@kacai.org'),
  (SELECT id FROM roles WHERE name = 'super_admin')
);
```

## 📊 주요 페이지

### 사용자 페이지

- `/` - 메인 홈페이지
- `/about` - 법인 소개
- `/business` - 사업 안내
- `/programs` - 프로그램 소개
- `/contact` - 문의하기

### 관리자 페이지

- `/admin` - 관리자 대시보드
- `/admin/pages` - 페이지 관리
- `/admin/menus` - 메뉴 관리
- `/admin/posts` - 게시글 관리
- `/admin/banners` - 배너 관리
- `/admin/users` - 사용자 관리

## 🎨 디자인 시스템

### 컬러 팔레트

- **Primary**: Blue (기술, 신뢰)
- **Secondary**: Purple (창의, 혁신)
- **Accent**: Pink (열정, 에너지)

### 타이포그래피

- **한글 폰트**: Noto Sans KR
- **영문 폰트**: System UI, Sans-serif

## 🚀 배포

### Vercel 배포

```bash
npm run build
```

Vercel에 연결하고 환경 변수를 설정하세요.

## 📝 개발 로그

- 2024-12-28: 프로젝트 초기 설정
  - Next.js 14 + TypeScript + Tailwind CSS
  - Supabase 연동
  - 메인 페이지 구현
  - 데이터베이스 스키마 설계

## 🤝 기여

이 프로젝트는 국민AI역량진흥문화원의 공식 홈페이지입니다.

## 📄 라이선스

Copyright © 2024 국민AI역량진흥문화원. All rights reserved.

## 📞 문의

- **이메일**: 1pagebook@naver.com
- **전화**: 02-2060-1882
- **주소**: 서울 송파구 양재대로60길 3-17 태경빌딩 2층
