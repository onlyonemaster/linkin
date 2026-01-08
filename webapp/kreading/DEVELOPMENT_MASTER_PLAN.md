# 국민AI역량진흥문화원 (KRCC) 개발 마스터 플랜

**프로젝트명**: 국민AI역량진흥문화원 (Korean Reading & AI Competency Culture Center)  
**도메인**: https://krcc.kiam.kr  
**개발 경로**: /var/www/webapp/kreading  
**데이터베이스**: kreadingdb (MariaDB)  
**기술 스택**: Next.js 14, TypeScript, Tailwind CSS, MySQL  
**관리자**: 조은님  

---

## 📋 목차

1. [현재 상태 점검](#1-현재-상태-점검)
2. [개발 우선순위 및 일정](#2-개발-우선순위-및-일정)
3. [Phase 1: 기본 구조 완성 (1-2주)](#phase-1-기본-구조-완성-1-2주)
4. [Phase 2: 핵심 기능 개발 (2-3주)](#phase-2-핵심-기능-개발-2-3주)
5. [Phase 3: 고급 기능 개발 (2-3주)](#phase-3-고급-기능-개발-2-3주)
6. [Phase 4: 콘텐츠 작성 및 테스트 (1-2주)](#phase-4-콘텐츠-작성-및-테스트-1-2주)
7. [Phase 5: 최종 배포 및 운영 (1주)](#phase-5-최종-배포-및-운영-1주)
8. [일일 작업 체크리스트](#일일-작업-체크리스트)
9. [오류 방지 가이드](#오류-방지-가이드)
10. [긴급 대응 매뉴얼](#긴급-대응-매뉴얼)

---

## 1. 현재 상태 점검

### ✅ 완료된 작업
- ✅ 개발 환경 구축 (Node.js, Next.js 14)
- ✅ 데이터베이스 생성 (kreadingdb)
- ✅ 테이블 스키마 설계 완료
- ✅ 초기 데이터 삽입 (관리자 계정, 역할, 보호 메뉴)
- ✅ Apache 단독 운영 전환 완료
- ✅ SSL 인증서 설정 (Wildcard *.kiam.kr)
- ✅ 도메인 연결 (https://krcc.kiam.kr)

### ⚠️ 현재 이슈
- ⚠️ Next.js 서버 "Internal Server Error" 발생
- ⚠️ 데이터베이스 연결 문제 가능성
- ⚠️ 환경 변수 설정 확인 필요

### 🎯 다음 우선순위
1. Next.js 에러 해결 (최우선)
2. 데이터베이스 연결 테스트
3. 기본 페이지 구조 완성
4. 관리자 인증 시스템 구현

---

## 2. 개발 우선순위 및 일정

### 📅 전체 일정 (총 7-11주)

| Phase | 기간 | 주요 작업 | 상태 |
|-------|------|-----------|------|
| **Phase 0** | 1일 | 환경 점검 및 에러 해결 | 🔄 진행 중 |
| **Phase 1** | 1-2주 | 기본 구조 완성 | ⏳ 대기 |
| **Phase 2** | 2-3주 | 핵심 기능 개발 | ⏳ 대기 |
| **Phase 3** | 2-3주 | 고급 기능 개발 | ⏳ 대기 |
| **Phase 4** | 1-2주 | 콘텐츠 및 테스트 | ⏳ 대기 |
| **Phase 5** | 1주 | 최종 배포 및 운영 | ⏳ 대기 |

---

## Phase 0: 환경 점검 및 에러 해결 (1일) 🔴

### 목표
- Next.js "Internal Server Error" 해결
- 데이터베이스 연결 검증
- 개발 환경 안정화

### 작업 목록

#### 0.1 Next.js 에러 진단
```bash
# 1. PM2 로그 확인
cd /var/www/webapp/kreading
pm2 logs kreading --lines 50

# 2. Next.js 직접 실행 (디버그 모드)
npm run dev

# 3. 데이터베이스 연결 테스트
node -e "
const mysql = require('mysql2/promise');
mysql.createConnection({
  host: 'localhost',
  user: 'root',
  password: 'onlyOpen12dbdb',
  database: 'kreadingdb'
}).then(() => console.log('✅ DB 연결 성공')).catch(e => console.log('❌ DB 연결 실패:', e.message));
"
```

#### 0.2 환경 변수 검증
```bash
# .env 파일 확인
cat /var/www/webapp/kreading/.env

# 필수 항목 체크:
# - DATABASE_URL
# - NEXTAUTH_URL
# - NEXTAUTH_SECRET
```

#### 0.3 의존성 패키지 확인
```bash
# package.json 확인
cat package.json

# 누락된 패키지 설치
npm install mysql2 next-auth bcryptjs
```

#### 0.4 간단한 테스트 페이지 생성
```typescript
// app/test/page.tsx
export default function TestPage() {
  return (
    <div>
      <h1>✅ Next.js 정상 작동</h1>
      <p>현재 시간: {new Date().toISOString()}</p>
    </div>
  );
}
```

### 성공 기준
- ✅ https://krcc.kiam.kr 접속 시 정상 페이지 표시
- ✅ https://krcc.kiam.kr/test 접속 가능
- ✅ PM2 로그에 에러 없음

### 예상 소요 시간: **4-8시간**

---

## Phase 1: 기본 구조 완성 (1-2주) 🟡

### 목표
- 홈페이지 레이아웃 완성
- 메뉴 구조 구현
- 기본 페이지 생성
- 관리자 로그인 시스템

### 📅 세부 일정

#### Week 1: 프론트엔드 기본 구조 (5일)

**Day 1-2: 레이아웃 및 네비게이션**
```typescript
// 작업 내용
- Header 컴포넌트 (로고, 메뉴, 로그인 버튼)
- Footer 컴포넌트 (저작권, 링크)
- Layout 컴포넌트 (공통 레이아웃)
- 반응형 디자인 (모바일/태블릿/데스크톱)

// 파일 생성
app/layout.tsx         - 루트 레이아웃
components/Header.tsx  - 헤더
components/Footer.tsx  - 푸터
components/Nav.tsx     - 네비게이션
```

**Day 3-4: 메뉴 시스템**
```typescript
// 작업 내용
- 데이터베이스에서 메뉴 가져오기
- 동적 메뉴 렌더링
- 메뉴 계층 구조 (부모-자식)
- 메뉴 활성화 상태

// 파일 생성
lib/menu.ts            - 메뉴 API
components/MenuItem.tsx - 메뉴 아이템
app/api/menu/route.ts  - 메뉴 API 엔드포인트
```

**Day 5: 기본 페이지**
```typescript
// 작업 내용
- 홈 페이지 (/)
- 소개 페이지 (/about)
- 연혁 페이지 (/history)
- 찾아오시는 길 (/contact)

// 파일 생성
app/page.tsx           - 홈
app/about/page.tsx     - 소개
app/history/page.tsx   - 연혁
app/contact/page.tsx   - 찾아오시는 길
```

#### Week 2: 인증 시스템 (5일)

**Day 1-2: NextAuth 설정**
```typescript
// 작업 내용
- NextAuth.js 설치 및 설정
- 데이터베이스 어댑터 연결
- 세션 관리
- 로그인 페이지

// 파일 생성
app/api/auth/[...nextauth]/route.ts - NextAuth 설정
lib/auth.ts                          - 인증 유틸리티
app/login/page.tsx                   - 로그인 페이지
```

**Day 3-4: 권한 관리**
```typescript
// 작업 내용
- 역할 기반 접근 제어 (RBAC)
- 관리자/편집자/뷰어 권한
- 페이지별 접근 권한 체크
- 미들웨어 설정

// 파일 생성
middleware.ts          - 미들웨어
lib/permissions.ts     - 권한 체크
components/Protected.tsx - 보호된 컴포넌트
```

**Day 5: 관리자 대시보드 메인**
```typescript
// 작업 내용
- 관리자 대시보드 레이아웃
- 사이드바 메뉴
- 통계 카드 (페이지 수, 배너 수 등)
- 최근 활동 로그

// 파일 생성
app/admin/layout.tsx   - 관리자 레이아웃
app/admin/page.tsx     - 대시보드
components/admin/Sidebar.tsx - 사이드바
components/admin/StatsCard.tsx - 통계 카드
```

### 체크리스트

#### Week 1
- [ ] Header 컴포넌트 완성
- [ ] Footer 컴포넌트 완성
- [ ] 반응형 레이아웃 테스트
- [ ] 메뉴 데이터베이스 연동
- [ ] 동적 메뉴 렌더링
- [ ] 홈/소개/연혁/찾아오시는 길 페이지

#### Week 2
- [ ] NextAuth 로그인 작동
- [ ] 세션 유지 확인
- [ ] 역할별 권한 체크
- [ ] 관리자 대시보드 접근
- [ ] 로그아웃 기능

### 성공 기준
- ✅ 모든 페이지 https://krcc.kiam.kr 에서 정상 표시
- ✅ 관리자 로그인 (admin@kreadingdb / admin123)
- ✅ 관리자 대시보드 접근 가능
- ✅ 반응형 디자인 작동

---

## Phase 2: 핵심 기능 개발 (2-3주) 🟢

### 목표
- 페이지 관리 시스템
- 배너 관리 시스템
- 파일 업로드 시스템
- WYSIWYG 에디터

### 📅 세부 일정

#### Week 1: 페이지 관리 (5일)

**Day 1-2: 페이지 목록 및 생성**
```typescript
// 작업 내용
- 페이지 목록 조회 (페이지네이션)
- 페이지 생성 폼
- 페이지 수정 폼
- 페이지 삭제 기능

// 파일 생성
app/admin/pages/page.tsx        - 페이지 목록
app/admin/pages/create/page.tsx - 페이지 생성
app/admin/pages/[id]/page.tsx   - 페이지 수정
app/api/pages/route.ts          - 페이지 API
components/admin/PageList.tsx   - 페이지 목록 컴포넌트
```

**Day 3-4: WYSIWYG 에디터**
```bash
# TinyMCE 또는 Quill 에디터 설치
npm install @tinymce/tinymce-react

# 또는
npm install react-quill
```

```typescript
// 작업 내용
- 에디터 컴포넌트 통합
- 이미지 업로드 지원
- HTML 편집 모드
- 미리보기 기능

// 파일 생성
components/Editor.tsx  - 에디터 컴포넌트
lib/upload.ts          - 파일 업로드 유틸리티
```

**Day 5: 페이지 미리보기**
```typescript
// 작업 내용
- 실시간 미리보기
- 공개/비공개 상태
- 발행 스케줄링
- SEO 메타 데이터

// 파일 생성
app/preview/[slug]/page.tsx - 미리보기
components/PagePreview.tsx  - 미리보기 컴포넌트
```

#### Week 2: 배너 관리 (5일)

**Day 1-2: 배너 CRUD**
```typescript
// 작업 내용
- 배너 목록 조회
- 배너 생성/수정/삭제
- 이미지 업로드
- 배너 순서 변경 (드래그 앤 드롭)

// 파일 생성
app/admin/banners/page.tsx      - 배너 목록
app/admin/banners/create/page.tsx - 배너 생성
app/api/banners/route.ts        - 배너 API
components/admin/BannerList.tsx - 배너 목록
```

**Day 3-4: 배너 노출 관리**
```typescript
// 작업 내용
- 노출 기간 설정
- 노출 위치 선택
- 배너 활성화/비활성화
- 클릭 통계

// 파일 생성
components/Banner.tsx          - 배너 컴포넌트
lib/banner.ts                  - 배너 로직
app/api/banners/stats/route.ts - 통계 API
```

**Day 5: 파일 관리**
```typescript
// 작업 내용
- 파일 업로드 API
- 이미지 최적화
- 파일 목록 관리
- 파일 삭제

// 파일 생성
app/api/upload/route.ts        - 업로드 API
lib/image.ts                   - 이미지 처리
app/admin/media/page.tsx       - 미디어 라이브러리
```

#### Week 3: 메뉴 관리 (5일)

**Day 1-3: 메뉴 관리 UI**
```typescript
// 작업 내용
- 메뉴 계층 구조 (트리)
- 드래그 앤 드롭 정렬
- 메뉴 생성/수정/삭제
- 고정 메뉴 보호

// 파일 생성
app/admin/menus/page.tsx       - 메뉴 관리
components/admin/MenuTree.tsx  - 메뉴 트리
app/api/menus/route.ts         - 메뉴 API
lib/menu-validator.ts          - 메뉴 검증
```

**Day 4-5: 메뉴 권한 및 테스트**
```typescript
// 작업 내용
- 메뉴별 접근 권한 설정
- 외부 링크 지원
- 메뉴 아이콘 설정
- 전체 통합 테스트

// 파일 생성
components/admin/MenuPermissions.tsx - 권한 설정
```

### 체크리스트

#### Week 1: 페이지 관리
- [ ] 페이지 목록 조회
- [ ] 페이지 생성/수정/삭제
- [ ] WYSIWYG 에디터 작동
- [ ] 이미지 업로드 기능
- [ ] 페이지 미리보기

#### Week 2: 배너 관리
- [ ] 배너 CRUD 완성
- [ ] 배너 이미지 업로드
- [ ] 배너 순서 변경
- [ ] 노출 기간 설정
- [ ] 파일 관리 시스템

#### Week 3: 메뉴 관리
- [ ] 메뉴 계층 구조
- [ ] 드래그 앤 드롭
- [ ] 고정 메뉴 보호
- [ ] 메뉴 권한 설정

### 성공 기준
- ✅ 관리자가 페이지를 생성하고 편집할 수 있음
- ✅ 배너를 업로드하고 순서를 변경할 수 있음
- ✅ 메뉴 구조를 자유롭게 변경할 수 있음
- ✅ 모든 기능이 에러 없이 작동

---

## Phase 3: 고급 기능 개발 (2-3주) 🔵

### 목표
- 임시 미리보기 URL 시스템
- 관리자 알림 시스템
- 검색 기능
- 사용자 관리

### 📅 세부 일정

#### Week 1: 임시 미리보기 시스템 (5일)

**Day 1-2: 미리보기 토큰 생성**
```typescript
// 작업 내용
- 24시간 유효 토큰 생성
- 토큰 기반 미리보기 URL
- 토큰 검증 미들웨어
- 접근 로그 기록

// 파일 생성
app/api/preview-tokens/route.ts   - 토큰 API
app/preview/[token]/page.tsx      - 미리보기 페이지
lib/preview-token.ts              - 토큰 유틸리티
middleware/preview-auth.ts        - 토큰 검증
```

**Day 3-4: 미리보기 관리**
```typescript
// 작업 내용
- 활성 토큰 목록
- 토큰 수동 만료
- 접근 기록 조회
- 토큰 공유 UI

// 파일 생성
app/admin/preview-tokens/page.tsx - 토큰 관리
components/admin/TokenList.tsx    - 토큰 목록
```

**Day 5: 테스트 및 최적화**
```bash
# 테스트 시나리오
1. 토큰 생성 → 미리보기 URL 복사
2. 24시간 후 만료 확인
3. 토큰 수동 만료
4. 접근 로그 확인
```

#### Week 2: 알림 시스템 (5일)

**Day 1-2: 알림 백엔드**
```typescript
// 작업 내용
- 6가지 알림 타입 구현
  1. 검토 요청 (review_request)
  2. 콘텐츠 승인 (content_approved)
  3. 콘텐츠 거부 (content_rejected)
  4. 페이지 만료 (page_expiring)
  5. 배너 만료 (banner_expiring)
  6. 시스템 알림 (system_alert)

// 파일 생성
app/api/notifications/route.ts    - 알림 API
lib/notification.ts                - 알림 생성
lib/notification-scheduler.ts     - 스케줄러
```

**Day 3-4: 알림 UI**
```typescript
// 작업 내용
- 알림 벨 아이콘 (헤더)
- 알림 드롭다운
- 알림 읽음 처리
- 알림 설정 페이지

// 파일 생성
components/NotificationBell.tsx   - 알림 벨
components/NotificationList.tsx   - 알림 목록
app/admin/settings/notifications/page.tsx - 설정
```

**Day 5: 이메일 알림 (선택)**
```bash
# Nodemailer 설치
npm install nodemailer

# SMTP 설정
SMTP_HOST=smtp.gmail.com
SMTP_PORT=587
SMTP_USER=your-email@gmail.com
SMTP_PASS=your-app-password
```

#### Week 3: 검색 및 사용자 관리 (5일)

**Day 1-2: 전체 검색**
```typescript
// 작업 내용
- 페이지 제목/내용 검색
- 검색 결과 페이지
- 검색어 하이라이팅
- 최근 검색어

// 파일 생성
app/search/page.tsx               - 검색 결과
app/api/search/route.ts           - 검색 API
components/SearchBar.tsx          - 검색 바
```

**Day 3-4: 사용자 관리**
```typescript
// 작업 내용
- 사용자 목록 (관리자만)
- 사용자 생성/수정/삭제
- 역할 변경
- 사용자 활성화/비활성화

// 파일 생성
app/admin/users/page.tsx          - 사용자 목록
app/admin/users/create/page.tsx   - 사용자 생성
app/api/users/route.ts            - 사용자 API
```

**Day 5: 통합 테스트**
```bash
# 전체 기능 테스트
1. 페이지 생성 → 미리보기 → 알림
2. 검색 기능 테스트
3. 사용자 권한 테스트
4. 배너 만료 알림 테스트
```

### 체크리스트

#### Week 1: 미리보기 시스템
- [ ] 토큰 생성 기능
- [ ] 24시간 자동 만료
- [ ] 미리보기 URL 접근
- [ ] 접근 로그 기록
- [ ] 토큰 수동 만료

#### Week 2: 알림 시스템
- [ ] 6가지 알림 타입 작동
- [ ] 알림 벨 표시
- [ ] 알림 읽음 처리
- [ ] 알림 설정 저장
- [ ] (선택) 이메일 알림

#### Week 3: 검색 및 사용자
- [ ] 전체 검색 기능
- [ ] 검색 결과 표시
- [ ] 사용자 CRUD
- [ ] 역할 변경 기능

### 성공 기준
- ✅ 미리보기 URL 생성 및 공유 가능
- ✅ 알림이 정상적으로 생성되고 표시됨
- ✅ 검색 기능이 정확하게 작동
- ✅ 관리자가 사용자를 관리할 수 있음

---

## Phase 4: 콘텐츠 작성 및 테스트 (1-2주) 📝

### 목표
- 실제 콘텐츠 작성
- 전체 시스템 테스트
- 성능 최적화
- 보안 점검

### 📅 세부 일정

#### Week 1: 콘텐츠 작성 (5일)

**Day 1: 협회 소개 콘텐츠**
```markdown
참고 자료:
- 150619_(사)국민독서인재개발(활동소개)v11.pptx
- 251226_(사)국서원소개서(실적2512)v11.pptx
- 251228_(사)국민독서인지문화원v11 1.pptx

작성 페이지:
1. 협회 소개
2. 인사말
3. 설립 목적
4. 조직도
```

**Day 2: 활동 소개 콘텐츠**
```markdown
작성 페이지:
1. AI 코딩 교육
2. 독서 문화 활동
3. 지역 협력 사업
4. 온라인 강좌
```

**Day 3: 실적 및 연혁**
```markdown
작성 페이지:
1. 연혁 (설립일부터 현재까지)
2. 주요 실적
3. 수상 내역
4. 협력 기관
```

**Day 4: 배너 및 이미지**
```bash
# 배너 제작
1. 메인 배너 (1920x600px)
2. 서브 배너 (1920x400px)
3. 썸네일 이미지

# 이미지 최적화
- WebP 포맷 변환
- 반응형 이미지 생성
```

**Day 5: 메뉴 구조 확정**
```
홈
├─ 협회 소개
│  ├─ 인사말
│  ├─ 설립 목적
│  ├─ 조직도
│  └─ 찾아오시는 길
├─ 활동 소개
│  ├─ AI 코딩 교육
│  ├─ 독서 문화 활동
│  ├─ 지역 협력 사업
│  └─ 온라인 강좌
├─ 실적/연혁
│  ├─ 연혁
│  ├─ 주요 실적
│  └─ 수상 내역
└─ 고객센터
   ├─ 공지사항
   └─ FAQ
```

#### Week 2: 테스트 및 최적화 (5일)

**Day 1: 기능 테스트**
```bash
# 체크리스트
□ 모든 페이지 로딩 정상
□ 관리자 로그인/로그아웃
□ 페이지 생성/수정/삭제
□ 배너 관리 기능
□ 메뉴 관리 기능
□ 미리보기 URL 생성
□ 알림 기능
□ 검색 기능
```

**Day 2: 반응형 테스트**
```bash
# 테스트 디바이스
- Desktop (1920x1080)
- Laptop (1366x768)
- Tablet (768x1024)
- Mobile (375x667)

# 브라우저
- Chrome
- Firefox
- Safari
- Edge
```

**Day 3: 성능 최적화**
```bash
# 성능 측정
npm run build
npm start

# Lighthouse 점수 목표
- Performance: 90+
- Accessibility: 90+
- Best Practices: 90+
- SEO: 90+

# 최적화 작업
□ 이미지 압축 (WebP)
□ 코드 스플리팅
□ 캐싱 설정
□ Gzip 압축
```

**Day 4: 보안 점검**
```bash
# 보안 체크리스트
□ SQL Injection 방어
□ XSS 방어
□ CSRF 토큰 적용
□ 파일 업로드 제한
□ API Rate Limiting
□ HTTPS 강제
□ 보안 헤더 설정
```

**Day 5: 버그 수정**
```bash
# 발견된 버그 목록 작성
# 우선순위별 수정
# 최종 검증
```

### 체크리스트

#### Week 1: 콘텐츠
- [ ] 협회 소개 페이지 완성
- [ ] 활동 소개 페이지 완성
- [ ] 실적/연혁 페이지 완성
- [ ] 배너 이미지 업로드
- [ ] 메뉴 구조 확정

#### Week 2: 테스트
- [ ] 기능 테스트 100% 통과
- [ ] 반응형 테스트 완료
- [ ] Lighthouse 점수 90+ 달성
- [ ] 보안 점검 완료
- [ ] 버그 수정 완료

### 성공 기준
- ✅ 모든 콘텐츠 페이지 완성
- ✅ 기능 테스트 100% 통과
- ✅ 성능 점수 90+ 달성
- ✅ 보안 취약점 0개

---

## Phase 5: 최종 배포 및 운영 (1주) 🚀

### 목표
- 프로덕션 배포
- 모니터링 설정
- 백업 시스템
- 운영 매뉴얼

### 📅 세부 일정

#### Day 1-2: 프로덕션 배포

**배포 전 체크리스트**
```bash
# 1. 환경 변수 확인
cat /var/www/webapp/kreading/.env.production

# 2. 프로덕션 빌드
cd /var/www/webapp/kreading
npm run build

# 3. PM2 설정
pm2 delete kreading
pm2 start npm --name "kreading" -- start
pm2 save

# 4. Apache 설정 확인
sudo httpd -t
sudo systemctl reload httpd

# 5. HTTPS 테스트
curl -I https://krcc.kiam.kr
```

**배포 절차**
1. ✅ 현재 상태 백업
2. ✅ 데이터베이스 백업
3. ✅ 프로덕션 빌드
4. ✅ PM2 재시작
5. ✅ Apache reload
6. ✅ 동작 확인

#### Day 3: 모니터링 설정

**PM2 모니터링**
```bash
# PM2 Plus 연동 (선택)
pm2 link [SECRET_KEY] [PUBLIC_KEY]

# 로그 설정
pm2 install pm2-logrotate
pm2 set pm2-logrotate:max_size 10M
pm2 set pm2-logrotate:retain 7
```

**Apache 로그 모니터링**
```bash
# 로그 로테이션 확인
cat /etc/logrotate.d/httpd

# 실시간 에러 로그
tail -f /var/log/httpd/error_log

# 접속 로그
tail -f /var/log/httpd/krcc.kiam.kr-access.log
```

**데이터베이스 모니터링**
```bash
# MySQL 슬로우 쿼리 로그
SHOW VARIABLES LIKE 'slow_query_log';
SET GLOBAL slow_query_log = 'ON';
SET GLOBAL long_query_time = 2;
```

#### Day 4: 백업 시스템

**자동 백업 스크립트**
```bash
#!/bin/bash
# /var/www/webapp/kreading/backup.sh

TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/www/webapp/kreading/backups"

# 1. 데이터베이스 백업
mysqldump -uroot -ponlyOpen12dbdb kreadingdb > "$BACKUP_DIR/db_$TIMESTAMP.sql"

# 2. 파일 백업
tar -czf "$BACKUP_DIR/files_$TIMESTAMP.tar.gz" /var/www/webapp/kreading/public/uploads

# 3. 7일 이상 오래된 백업 삭제
find "$BACKUP_DIR" -name "*.sql" -mtime +7 -delete
find "$BACKUP_DIR" -name "*.tar.gz" -mtime +7 -delete

echo "✅ 백업 완료: $TIMESTAMP"
```

**Cron 설정**
```bash
# 매일 새벽 3시 자동 백업
crontab -e

# 추가
0 3 * * * /var/www/webapp/kreading/backup.sh >> /var/log/kreading-backup.log 2>&1
```

#### Day 5: 운영 매뉴얼 작성

**관리자 매뉴얼**
```markdown
# 국민AI역량진흥문화원 운영 매뉴얼

## 1. 일일 점검 사항
- [ ] 사이트 접속 확인
- [ ] PM2 프로세스 상태
- [ ] 에러 로그 확인
- [ ] 디스크 용량 확인

## 2. 주간 점검 사항
- [ ] 백업 파일 확인
- [ ] 보안 업데이트 확인
- [ ] SSL 인증서 만료일
- [ ] 성능 모니터링

## 3. 월간 점검 사항
- [ ] 데이터베이스 최적화
- [ ] 미사용 파일 정리
- [ ] 로그 분석
- [ ] 보안 점검

## 4. 긴급 상황 대응
- [ ] 사이트 다운 시
- [ ] 데이터베이스 오류 시
- [ ] 보안 사고 시
```

### 체크리스트

- [ ] 프로덕션 배포 완료
- [ ] 모니터링 시스템 구축
- [ ] 자동 백업 설정
- [ ] 운영 매뉴얼 작성
- [ ] 관리자 교육 완료

### 성공 기준
- ✅ https://krcc.kiam.kr 안정적 운영
- ✅ 24시간 모니터링 작동
- ✅ 자동 백업 정상 작동
- ✅ 관리자가 운영 가능

---

## 일일 작업 체크리스트

### 작업 시작 전 (매일)
```bash
# 1. 서버 상태 확인
cd /var/www/webapp/kreading
./quick_check.sh

# 2. Git 상태 확인
git status
git pull origin main  # 최신 코드 받기

# 3. PM2 상태 확인
pm2 list

# 4. 데이터베이스 연결 확인
mysql -uroot -ponlyOpen12dbdb -e "SELECT COUNT(*) FROM kreadingdb.users;"

# 5. 로그 확인
tail -f /var/log/httpd/error_log | head -20
```

### 개발 중 (매 1-2시간)
```bash
# 1. 변경 사항 저장
git add .
git commit -m "작업 내용 설명"

# 2. 로컬 테스트
npm run dev  # 로컬에서 테스트

# 3. 빌드 테스트
npm run build

# 4. 에러 확인
npm run lint
```

### 작업 종료 전 (매일)
```bash
# 1. 최종 테스트
npm run build
npm start

# 2. Git 푸시
git push origin main

# 3. 백업
./backup.sh

# 4. 상태 리포트
echo "작업 완료: $(date)" >> /var/log/kreading-dev.log
```

---

## 오류 방지 가이드

### 🚫 절대 하지 말 것

1. **직접 프로덕션 DB 수정 금지**
   ```bash
   ❌ mysql -uroot -p kreadingdb  # 직접 수정 위험
   ✅ 관리자 페이지에서 수정
   ```

2. **npm install 무분별하게 하지 않기**
   ```bash
   ❌ npm install 패키지명  # 의존성 충돌 위험
   ✅ package.json 확인 후 설치
   ```

3. **PM2 무중단 재시작 사용**
   ```bash
   ❌ pm2 stop kreading  # 서비스 중단
   ✅ pm2 reload kreading  # 무중단 재시작
   ```

4. **Apache 설정 변경 후 즉시 reload 금지**
   ```bash
   ❌ vi /etc/httpd/conf.d/000-krcc.conf && systemctl reload httpd
   ✅ vi /etc/httpd/conf.d/000-krcc.conf && httpd -t && systemctl reload httpd
   ```

### ✅ 반드시 할 것

1. **변경 전 백업**
   ```bash
   # 파일 수정 전
   cp 파일명 파일명.backup
   
   # DB 변경 전
   mysqldump -uroot -ponlyOpen12dbdb kreadingdb > backup_$(date +%Y%m%d).sql
   ```

2. **테스트 후 배포**
   ```bash
   # 로컬 테스트
   npm run dev
   
   # 빌드 테스트
   npm run build
   
   # 프로덕션 배포
   pm2 reload kreading
   ```

3. **에러 로그 확인**
   ```bash
   # 작업 후 즉시 확인
   tail -f /var/log/httpd/error_log
   pm2 logs kreading --lines 50
   ```

4. **Git 커밋 메시지 명확하게**
   ```bash
   ✅ git commit -m "feat: 페이지 관리 CRUD 추가"
   ✅ git commit -m "fix: 로그인 세션 오류 수정"
   ❌ git commit -m "수정"
   ```

---

## 긴급 대응 매뉴얼

### 🔴 사이트가 안 열려요!

```bash
# 1단계: 서비스 상태 확인
systemctl status httpd
pm2 list

# 2단계: Apache 재시작
sudo systemctl restart httpd

# 3단계: PM2 재시작
pm2 restart kreading

# 4단계: 로그 확인
tail -f /var/log/httpd/error_log
pm2 logs kreading

# 5단계: 포트 확인
netstat -tlnp | grep -E ":80|:443|:3007"

# 6단계: 롤백
cd /var/www/webapp/kreading
git log --oneline -10
git reset --hard [이전_커밋_해시]
pm2 restart kreading
```

### 🟡 데이터베이스 오류

```bash
# 1단계: MySQL 상태 확인
sudo systemctl status mariadb

# 2단계: 연결 테스트
mysql -uroot -ponlyOpen12dbdb -e "SELECT 1;"

# 3단계: 백업에서 복구
cd /var/www/webapp/kreading/backups
mysql -uroot -ponlyOpen12dbdb kreadingdb < db_최신백업.sql

# 4단계: 테이블 복구
mysql -uroot -ponlyOpen12dbdb -e "REPAIR TABLE kreadingdb.pages;"
```

### 🟢 PM2 프로세스 죽음

```bash
# 1단계: 프로세스 확인
pm2 list

# 2단계: 로그 확인
pm2 logs kreading --err --lines 100

# 3단계: 재시작
pm2 delete kreading
cd /var/www/webapp/kreading
pm2 start npm --name "kreading" -- start
pm2 save

# 4단계: 자동 재시작 설정
pm2 startup
pm2 save
```

---

## 📞 연락처 및 리소스

### 개발 환경
- **서버 IP**: 172.233.72.208
- **도메인**: https://krcc.kiam.kr
- **개발 경로**: /var/www/webapp/kreading
- **데이터베이스**: kreadingdb
- **포트**: 3007 (Node.js), 80/443 (Apache)

### 참고 문서
- **설계 문서**: KRCCI_홈페이지_설계서_v2.1_CMS제거본.md
- **협회 소개**: 150619_(사)국민독서인재개발(활동소개)v11.pptx
- **실적 소개**: 251226_(사)국서원소개서(실적2512)v11.pptx
- **최신 소개**: 251228_(사)국민독서인지문화원v11 1.pptx

### 주요 명령어 빠른 참조
```bash
# 상태 확인
./quick_check.sh

# 개발 서버
npm run dev

# 프로덕션 빌드
npm run build && pm2 reload kreading

# 로그 확인
pm2 logs kreading
tail -f /var/log/httpd/error_log

# 백업
./backup.sh

# Apache 재시작
sudo httpd -t && sudo systemctl reload httpd
```

---

## 🎯 최종 목표 및 성공 지표

### 프로젝트 목표
1. ✅ 안정적인 홈페이지 운영
2. ✅ 관리자가 쉽게 콘텐츠 관리
3. ✅ 빠른 페이지 로딩 (2초 이내)
4. ✅ 모바일 친화적 디자인
5. ✅ 검색 엔진 최적화 (SEO)

### 성공 지표
- 페이지 로딩 속도: **2초 이내**
- Lighthouse 점수: **90점 이상**
- 가동률: **99.9% 이상**
- 보안 취약점: **0개**
- 관리자 만족도: **높음**

---

**작성일**: 2025-12-28  
**작성자**: 아리 (AI 코딩 어시스턴트)  
**버전**: v1.0  
**상태**: ✅ 준비 완료

**다음 단계**: Phase 0 (환경 점검 및 에러 해결) 시작! 🚀
