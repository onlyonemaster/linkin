# 컴포넌트 라이브러리 명세

**프로젝트**: 국민AI역량진흥문화원 웹사이트 '아리'  
**작성일**: 2025-12-28  
**버전**: 1.0

---

## 📋 목차

1. [레이아웃 컴포넌트](#1-레이아웃-컴포넌트)
2. [네비게이션 컴포넌트](#2-네비게이션-컴포넌트)
3. [콘텐츠 컴포넌트](#3-콘텐츠-컴포넌트)
4. [폼 컴포넌트](#4-폼-컴포넌트)
5. [UI 컴포넌트](#5-ui-컴포넌트)

---

## 1. 레이아웃 컴포넌트

### 1.1 Header
**경로**: `components/layout/Header.tsx`

```typescript
interface HeaderProps {
  transparent?: boolean;
  fixed?: boolean;
}
```

**기능**:
- 로고
- 메인 네비게이션
- 검색 버튼
- 로그인/로그아웃

**상태**:
- 스크롤 시 배경 변경
- 모바일 메뉴 토글

---

### 1.2 Footer
**경로**: `components/layout/Footer.tsx`

```typescript
interface FooterProps {
  showSitemap?: boolean;
}
```

**기능**:
- 기관 정보
- 바로가기 링크
- SNS 아이콘
- Copyright

---

### 1.3 Container
**경로**: `components/layout/Container.tsx`

```typescript
interface ContainerProps {
  maxWidth?: 'sm' | 'md' | 'lg' | 'xl' | '2xl';
  padding?: boolean;
  children: React.ReactNode;
}
```

---

### 1.4 Section
**경로**: `components/layout/Section.tsx`

```typescript
interface SectionProps {
  title?: string;
  subtitle?: string;
  background?: 'white' | 'gray' | 'primary';
  padding?: 'sm' | 'md' | 'lg';
  children: React.ReactNode;
}
```

---

## 2. 네비게이션 컴포넌트

### 2.1 Breadcrumb
**경로**: `components/navigation/Breadcrumb.tsx`

```typescript
interface BreadcrumbItem {
  label: string;
  href: string;
}

interface BreadcrumbProps {
  items: BreadcrumbItem[];
}
```

**예시**:
```tsx
<Breadcrumb items={[
  { label: '홈', href: '/' },
  { label: '기관소개', href: '/about' },
  { label: '비전/미션', href: '/about/vision' }
]} />
```

---

### 2.2 Pagination
**경로**: `components/navigation/Pagination.tsx`

```typescript
interface PaginationProps {
  currentPage: number;
  totalPages: number;
  onPageChange: (page: number) => void;
  showFirstLast?: boolean;
}
```

---

### 2.3 Tab
**경로**: `components/navigation/Tab.tsx`

```typescript
interface TabItem {
  id: string;
  label: string;
  content: React.ReactNode;
}

interface TabProps {
  items: TabItem[];
  defaultTab?: string;
}
```

---

## 3. 콘텐츠 컴포넌트

### 3.1 Card
**경로**: `components/content/Card.tsx`

```typescript
interface CardProps {
  title: string;
  description?: string;
  image?: string;
  href?: string;
  badge?: string;
  footer?: React.ReactNode;
  onClick?: () => void;
}
```

**변형**:
- `CardHorizontal`: 가로 레이아웃
- `CardSimple`: 이미지 없음
- `CardIcon`: 아이콘 포함

---

### 3.2 Hero
**경로**: `components/content/Hero.tsx`

```typescript
interface HeroProps {
  title: string;
  subtitle?: string;
  backgroundImage?: string;
  backgroundVideo?: string;
  primaryCTA?: {
    label: string;
    href: string;
  };
  secondaryCTA?: {
    label: string;
    href: string;
  };
  height?: 'sm' | 'md' | 'lg' | 'full';
}
```

---

### 3.3 PostList
**경로**: `components/content/PostList.tsx`

```typescript
interface Post {
  id: string;
  title: string;
  excerpt?: string;
  author?: string;
  date: string;
  views?: number;
  isPinned?: boolean;
  hasAttachment?: boolean;
}

interface PostListProps {
  posts: Post[];
  variant?: 'list' | 'grid';
  showExcerpt?: boolean;
}
```

---

### 3.4 ImageGallery
**경로**: `components/content/ImageGallery.tsx`

```typescript
interface ImageGalleryProps {
  images: string[];
  columns?: 2 | 3 | 4;
  gap?: number;
  lightbox?: boolean;
}
```

---

## 4. 폼 컴포넌트

### 4.1 Input
**경로**: `components/form/Input.tsx`

```typescript
interface InputProps {
  type?: 'text' | 'email' | 'password' | 'tel' | 'url';
  label?: string;
  placeholder?: string;
  error?: string;
  required?: boolean;
  disabled?: boolean;
  value?: string;
  onChange?: (value: string) => void;
}
```

---

### 4.2 Textarea
**경로**: `components/form/Textarea.tsx`

```typescript
interface TextareaProps {
  label?: string;
  placeholder?: string;
  rows?: number;
  maxLength?: number;
  error?: string;
  required?: boolean;
  value?: string;
  onChange?: (value: string) => void;
}
```

---

### 4.3 Select
**경로**: `components/form/Select.tsx`

```typescript
interface SelectOption {
  value: string;
  label: string;
}

interface SelectProps {
  options: SelectOption[];
  label?: string;
  placeholder?: string;
  error?: string;
  required?: boolean;
  value?: string;
  onChange?: (value: string) => void;
}
```

---

### 4.4 SearchBox
**경로**: `components/form/SearchBox.tsx`

```typescript
interface SearchBoxProps {
  placeholder?: string;
  onSearch: (query: string) => void;
  variant?: 'default' | 'large';
}
```

---

## 5. UI 컴포넌트

### 5.1 Button
**경로**: `components/ui/Button.tsx`

```typescript
interface ButtonProps {
  variant?: 'primary' | 'secondary' | 'outline' | 'ghost';
  size?: 'xs' | 'sm' | 'md' | 'lg';
  disabled?: boolean;
  loading?: boolean;
  icon?: React.ReactNode;
  children: React.ReactNode;
  onClick?: () => void;
}
```

---

### 5.2 Badge
**경로**: `components/ui/Badge.tsx`

```typescript
interface BadgeProps {
  children: React.ReactNode;
  variant?: 'default' | 'primary' | 'success' | 'warning' | 'error';
  size?: 'sm' | 'md';
}
```

---

### 5.3 Alert
**경로**: `components/ui/Alert.tsx`

```typescript
interface AlertProps {
  type: 'success' | 'warning' | 'error' | 'info';
  title?: string;
  message: string;
  dismissible?: boolean;
  onDismiss?: () => void;
}
```

---

### 5.4 Modal
**경로**: `components/ui/Modal.tsx`

```typescript
interface ModalProps {
  isOpen: boolean;
  onClose: () => void;
  title?: string;
  children: React.ReactNode;
  footer?: React.ReactNode;
  size?: 'sm' | 'md' | 'lg' | 'xl';
}
```

---

### 5.5 Toast
**경로**: `components/ui/Toast.tsx`

```typescript
interface ToastProps {
  type: 'success' | 'warning' | 'error' | 'info';
  message: string;
  duration?: number;
  position?: 'top-right' | 'top-center' | 'bottom-right' | 'bottom-center';
}
```

---

### 5.6 Spinner
**경로**: `components/ui/Spinner.tsx`

```typescript
interface SpinnerProps {
  size?: 'sm' | 'md' | 'lg';
  color?: string;
}
```

---

### 5.7 Skeleton
**경로**: `components/ui/Skeleton.tsx`

```typescript
interface SkeletonProps {
  width?: string | number;
  height?: string | number;
  variant?: 'text' | 'circular' | 'rectangular';
}
```

---

## 📊 컴포넌트 우선순위

### Phase 2 (필수)
- [x] Header
- [x] Footer
- [x] Container
- [x] Section
- [x] Button
- [x] Card
- [x] PostList
- [x] Breadcrumb
- [x] Pagination

### Phase 3 (중요)
- [ ] Hero
- [ ] Tab
- [ ] SearchBox
- [ ] Input
- [ ] Textarea
- [ ] Select
- [ ] Alert
- [ ] Modal

### Phase 4 (선택)
- [ ] ImageGallery
- [ ] Toast
- [ ] Spinner
- [ ] Skeleton
- [ ] Badge

---

## 🎨 사용 예시

### 페이지 레이아웃
```tsx
<div>
  <Header />
  
  <main>
    <Breadcrumb items={breadcrumbItems} />
    
    <Section title="공지사항" padding="lg">
      <Container maxWidth="xl">
        <PostList posts={notices} variant="list" />
        <Pagination 
          currentPage={1} 
          totalPages={10} 
          onPageChange={handlePageChange} 
        />
      </Container>
    </Section>
  </main>
  
  <Footer />
</div>
```

### 카드 그리드
```tsx
<Section background="gray">
  <Container>
    <div className="grid grid-cols-3 gap-6">
      {programs.map(program => (
        <Card
          key={program.id}
          title={program.title}
          description={program.description}
          image={program.image}
          href={`/programs/${program.id}`}
        />
      ))}
    </div>
  </Container>
</Section>
```

---

## 🔗 관련 문서

- [디자인 가이드](../DESIGN_GUIDE.md)
- [와이어프레임](../wireframes/)
- [Storybook]() - Phase 2에서 구축 예정

---

**작성일**: 2025-12-28  
**버전**: 1.0  
**다음 업데이트**: Phase 2 시작 시 (2026-01-06)
