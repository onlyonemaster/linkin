# 국민AI역량진흥문화원 디자인 가이드

**프로젝트**: 국민AI역량진흥문화원 웹사이트 '아리'  
**도메인**: https://krcc.kiam.kr  
**작성일**: 2025-12-28  
**버전**: 1.0

---

## 📋 목차

1. [디자인 철학](#1-디자인-철학)
2. [컬러 시스템](#2-컬러-시스템)
3. [타이포그래피](#3-타이포그래피)
4. [레이아웃 시스템](#4-레이아웃-시스템)
5. [컴포넌트 라이브러리](#5-컴포넌트-라이브러리)
6. [반응형 디자인](#6-반응형-디자인)
7. [접근성](#7-접근성)
8. [애니메이션](#8-애니메이션)

---

## 1. 디자인 철학

### 1.1 핵심 가치
- **전문성**: 공신력 있는 기관 이미지
- **혁신성**: AI 시대를 선도하는 미래지향적 디자인
- **접근성**: 모든 사용자가 쉽게 이용할 수 있는 UI/UX
- **신뢰성**: 안정적이고 일관된 사용자 경험

### 1.2 디자인 원칙
1. **명확성**: 정보 전달이 명확해야 함
2. **일관성**: 모든 페이지에서 동일한 패턴 유지
3. **단순성**: 불필요한 요소 제거
4. **반응성**: 모든 디바이스에서 최적화된 경험

---

## 2. 컬러 시스템

### 2.1 주요 색상 (Primary Colors)

#### 브랜드 컬러
```css
/* Primary Blue - 신뢰, 전문성 */
--primary-500: #2563EB;     /* 메인 */
--primary-600: #1D4ED8;     /* Hover */
--primary-700: #1E40AF;     /* Active */
--primary-400: #3B82F6;     /* Light */
--primary-300: #60A5FA;     /* Lighter */

/* Secondary Purple - 혁신, AI */
--secondary-500: #7C3AED;   /* 메인 */
--secondary-600: #6D28D9;   /* Hover */
--secondary-700: #5B21B6;   /* Active */
```

### 2.2 기능 색상 (Functional Colors)

```css
/* Success - 성공, 긍정 */
--success-500: #10B981;
--success-600: #059669;

/* Warning - 경고, 주의 */
--warning-500: #F59E0B;
--warning-600: #D97706;

/* Error - 오류, 위험 */
--error-500: #EF4444;
--error-600: #DC2626;

/* Info - 정보 */
--info-500: #3B82F6;
--info-600: #2563EB;
```

### 2.3 중립 색상 (Neutral Colors)

```css
/* Gray Scale */
--gray-50: #F9FAFB;
--gray-100: #F3F4F6;
--gray-200: #E5E7EB;
--gray-300: #D1D5DB;
--gray-400: #9CA3AF;
--gray-500: #6B7280;
--gray-600: #4B5563;
--gray-700: #374151;
--gray-800: #1F2937;
--gray-900: #111827;

/* Text Colors */
--text-primary: #111827;     /* 본문 */
--text-secondary: #6B7280;   /* 부가 정보 */
--text-tertiary: #9CA3AF;    /* 비활성 */

/* Background Colors */
--bg-primary: #FFFFFF;       /* 배경 */
--bg-secondary: #F9FAFB;     /* 섹션 배경 */
--bg-tertiary: #F3F4F6;      /* 카드 배경 */
```

### 2.4 색상 사용 가이드

| 용도 | 색상 | 설명 |
|------|------|------|
| 주요 버튼 | Primary 500 | CTA, 중요 액션 |
| 링크 | Primary 600 | 텍스트 링크 |
| 헤더/푸터 | Primary 700 | 네비게이션 배경 |
| 강조 요소 | Secondary 500 | AI 관련 콘텐츠 |
| 성공 메시지 | Success 500 | 완료, 승인 |
| 오류 메시지 | Error 500 | 실패, 오류 |

---

## 3. 타이포그래피

### 3.1 폰트 패밀리

```css
/* 한글 + 영문 */
--font-primary: 'Pretendard', -apple-system, BlinkMacSystemFont, system-ui, 
                Roboto, 'Helvetica Neue', 'Segoe UI', 'Apple SD Gothic Neo', 
                'Noto Sans KR', 'Malgun Gothic', sans-serif;

/* 영문 전용 */
--font-english: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;

/* 코드/숫자 */
--font-mono: 'JetBrains Mono', 'Fira Code', Consolas, Monaco, monospace;
```

### 3.2 폰트 크기 (Font Scale)

```css
/* Display - 큰 제목 */
--text-display-2xl: 4.5rem;   /* 72px - 히어로 */
--text-display-xl: 3.75rem;   /* 60px - 페이지 제목 */
--text-display-lg: 3rem;      /* 48px - 섹션 타이틀 */

/* Heading - 제목 */
--text-h1: 2.25rem;           /* 36px - h1 */
--text-h2: 1.875rem;          /* 30px - h2 */
--text-h3: 1.5rem;            /* 24px - h3 */
--text-h4: 1.25rem;           /* 20px - h4 */
--text-h5: 1.125rem;          /* 18px - h5 */
--text-h6: 1rem;              /* 16px - h6 */

/* Body - 본문 */
--text-lg: 1.125rem;          /* 18px - 큰 본문 */
--text-base: 1rem;            /* 16px - 일반 본문 */
--text-sm: 0.875rem;          /* 14px - 작은 텍스트 */
--text-xs: 0.75rem;           /* 12px - 캡션 */
```

### 3.3 폰트 굵기 (Font Weight)

```css
--font-thin: 100;
--font-light: 300;
--font-regular: 400;          /* 본문 기본 */
--font-medium: 500;           /* 강조 텍스트 */
--font-semibold: 600;         /* 소제목 */
--font-bold: 700;             /* 제목 */
--font-extrabold: 800;        /* 큰 제목 */
```

### 3.4 줄 높이 (Line Height)

```css
--leading-none: 1;
--leading-tight: 1.25;        /* 제목용 */
--leading-snug: 1.375;
--leading-normal: 1.5;        /* 본문용 */
--leading-relaxed: 1.625;
--leading-loose: 2;           /* 긴 본문용 */
```

### 3.5 타이포그래피 사용 예시

#### 페이지 제목
```css
.page-title {
  font-size: var(--text-display-xl);    /* 60px */
  font-weight: var(--font-bold);        /* 700 */
  line-height: var(--leading-tight);    /* 1.25 */
  color: var(--text-primary);
}
```

#### 섹션 제목
```css
.section-title {
  font-size: var(--text-h2);            /* 30px */
  font-weight: var(--font-semibold);    /* 600 */
  line-height: var(--leading-snug);     /* 1.375 */
  color: var(--text-primary);
}
```

#### 본문
```css
.body-text {
  font-size: var(--text-base);          /* 16px */
  font-weight: var(--font-regular);     /* 400 */
  line-height: var(--leading-relaxed);  /* 1.625 */
  color: var(--text-secondary);
}
```

---

## 4. 레이아웃 시스템

### 4.1 그리드 시스템

```css
/* Container 최대 너비 */
--container-sm: 640px;      /* 모바일 */
--container-md: 768px;      /* 태블릿 */
--container-lg: 1024px;     /* 노트북 */
--container-xl: 1280px;     /* 데스크톱 */
--container-2xl: 1536px;    /* 대형 화면 */

/* 기본 Container */
.container {
  max-width: var(--container-xl);
  margin-left: auto;
  margin-right: auto;
  padding-left: 1rem;
  padding-right: 1rem;
}
```

### 4.2 간격 시스템 (Spacing)

```css
/* Spacing Scale (4px 기준) */
--space-0: 0;
--space-1: 0.25rem;    /* 4px */
--space-2: 0.5rem;     /* 8px */
--space-3: 0.75rem;    /* 12px */
--space-4: 1rem;       /* 16px */
--space-5: 1.25rem;    /* 20px */
--space-6: 1.5rem;     /* 24px */
--space-8: 2rem;       /* 32px */
--space-10: 2.5rem;    /* 40px */
--space-12: 3rem;      /* 48px */
--space-16: 4rem;      /* 64px */
--space-20: 5rem;      /* 80px */
--space-24: 6rem;      /* 96px */
--space-32: 8rem;      /* 128px */
```

### 4.3 섹션 간격

```css
/* 섹션 상하 패딩 */
--section-padding-sm: var(--space-12);   /* 48px - 모바일 */
--section-padding-md: var(--space-16);   /* 64px - 태블릿 */
--section-padding-lg: var(--space-24);   /* 96px - 데스크톱 */

/* 요소 간 간격 */
--gap-xs: var(--space-2);    /* 8px */
--gap-sm: var(--space-4);    /* 16px */
--gap-md: var(--space-6);    /* 24px */
--gap-lg: var(--space-8);    /* 32px */
--gap-xl: var(--space-12);   /* 48px */
```

### 4.4 레이아웃 패턴

#### 헤더
- 높이: 80px (Desktop), 64px (Mobile)
- 배경: Primary 700
- 로고: 왼쪽 정렬
- 네비게이션: 오른쪽 정렬

#### 히어로 섹션
- 최소 높이: 600px (Desktop), 400px (Mobile)
- 배경: Gradient (Primary → Secondary)
- 텍스트: 중앙 정렬
- CTA 버튼: 하단 중앙

#### 콘텐츠 섹션
- 패딩: 96px (상하) / 24px (좌우)
- 최대 너비: 1280px
- 배경: 교차 (White / Gray-50)

#### 푸터
- 배경: Gray 900
- 패딩: 64px (상하) / 24px (좌우)
- 텍스트 색상: Gray 400

---

## 5. 컴포넌트 라이브러리

### 5.1 버튼 (Button)

#### Primary Button
```css
.btn-primary {
  background: var(--primary-500);
  color: white;
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: var(--font-medium);
  transition: all 0.2s;
}

.btn-primary:hover {
  background: var(--primary-600);
  transform: translateY(-2px);
  box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
}
```

#### Secondary Button
```css
.btn-secondary {
  background: white;
  color: var(--primary-500);
  border: 2px solid var(--primary-500);
  padding: 12px 24px;
  border-radius: 8px;
  font-weight: var(--font-medium);
}
```

#### 버튼 크기
- **Large**: 56px height (16px 24px padding)
- **Medium**: 48px height (12px 24px padding)
- **Small**: 40px height (8px 16px padding)
- **XSmall**: 32px height (6px 12px padding)

### 5.2 카드 (Card)

```css
.card {
  background: white;
  border-radius: 12px;
  padding: 24px;
  box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
  transition: all 0.3s;
}

.card:hover {
  box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
  transform: translateY(-4px);
}
```

### 5.3 입력 필드 (Input)

```css
.input {
  width: 100%;
  padding: 12px 16px;
  border: 1px solid var(--gray-300);
  border-radius: 8px;
  font-size: var(--text-base);
  transition: all 0.2s;
}

.input:focus {
  outline: none;
  border-color: var(--primary-500);
  box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}
```

### 5.4 배지 (Badge)

```css
.badge {
  display: inline-flex;
  padding: 4px 12px;
  border-radius: 12px;
  font-size: var(--text-xs);
  font-weight: var(--font-medium);
}

.badge-primary {
  background: var(--primary-100);
  color: var(--primary-700);
}
```

### 5.5 알림 (Alert)

```css
.alert {
  padding: 16px 20px;
  border-radius: 8px;
  border-left: 4px solid;
}

.alert-success {
  background: #ECFDF5;
  border-color: var(--success-500);
  color: #065F46;
}
```

---

## 6. 반응형 디자인

### 6.1 브레이크포인트

```css
/* Mobile First 접근 */
--breakpoint-sm: 640px;     /* 작은 모바일 */
--breakpoint-md: 768px;     /* 태블릿 */
--breakpoint-lg: 1024px;    /* 노트북 */
--breakpoint-xl: 1280px;    /* 데스크톱 */
--breakpoint-2xl: 1536px;   /* 대형 화면 */
```

### 6.2 반응형 패턴

#### 모바일 (< 768px)
- 1단 레이아웃
- 햄버거 메뉴
- 카드 세로 정렬
- 폰트 크기 80%

#### 태블릿 (768px ~ 1024px)
- 2단 레이아웃
- 축소된 네비게이션
- 카드 2열
- 폰트 크기 90%

#### 데스크톱 (> 1024px)
- 3~4단 레이아웃
- 전체 네비게이션
- 카드 3~4열
- 폰트 크기 100%

---

## 7. 접근성

### 7.1 색상 대비

- **최소 대비율**: 4.5:1 (일반 텍스트)
- **큰 텍스트**: 3:1 (18px+ 또는 14px+ bold)
- **WCAG AA 준수**: 필수

### 7.2 키보드 접근성

```css
/* 포커스 스타일 */
:focus-visible {
  outline: 2px solid var(--primary-500);
  outline-offset: 2px;
}

/* Skip to content */
.skip-to-content {
  position: absolute;
  top: -100px;
  left: 0;
  z-index: 100;
}

.skip-to-content:focus {
  top: 0;
}
```

### 7.3 시맨틱 HTML

- `<header>`, `<nav>`, `<main>`, `<footer>` 사용
- `<article>`, `<section>` 구조화
- `<h1>` ~ `<h6>` 계층 구조
- `alt` 텍스트 필수

---

## 8. 애니메이션

### 8.1 트랜지션 타이밍

```css
--transition-fast: 150ms;
--transition-base: 200ms;
--transition-slow: 300ms;
--transition-slower: 500ms;
```

### 8.2 Easing 함수

```css
--ease-in: cubic-bezier(0.4, 0, 1, 1);
--ease-out: cubic-bezier(0, 0, 0.2, 1);
--ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
```

### 8.3 애니메이션 가이드라인

- **마이크로 인터랙션**: 150-200ms
- **페이지 전환**: 300-500ms
- **로딩 애니메이션**: 반복 (1-2초)
- **스크롤 애니메이션**: Fade-in, Slide-up

---

## 📝 사용 예시

### 페이지 레이아웃 구조
```html
<div class="page">
  <header class="header">
    <div class="container">
      <!-- 로고 + 네비게이션 -->
    </div>
  </header>
  
  <main class="main">
    <section class="hero">
      <!-- 히어로 섹션 -->
    </section>
    
    <section class="content-section">
      <div class="container">
        <!-- 콘텐츠 -->
      </div>
    </section>
  </main>
  
  <footer class="footer">
    <div class="container">
      <!-- 푸터 정보 -->
    </div>
  </footer>
</div>
```

---

## 🔗 관련 문서

- [와이어프레임](./wireframes/) - 페이지별 와이어프레임
- [컴포넌트 명세](./components/) - 재사용 컴포넌트
- [스타일 가이드](./style-guide/) - 상세 스타일 가이드

---

**작성일**: 2025-12-28  
**버전**: 1.0  
**다음 업데이트**: Phase 2 시작 시 (2026-01-06)
