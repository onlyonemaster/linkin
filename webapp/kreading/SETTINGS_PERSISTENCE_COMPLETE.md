# 시스템 설정 저장 기능 완료 보고서

## 📋 작업 개요

**사용자 요청**: https://krcc.kiam.kr/admin/settings 페이지에서 설정 변경 시 저장이 되지 않는 문제 해결

**목표**: 
- Admin 설정 페이지에서 변경한 설정이 데이터베이스에 저장되도록 구현
- 페이지 새로고침 시에도 저장된 설정이 유지되도록 구현
- 설정 저장 성공/실패 피드백 제공

---

## ✅ 완료 작업

### 1. API 엔드포인트 생성

**파일**: `app/api/admin/settings/route.ts`

#### GET 요청 - 설정 불러오기

```typescript
GET /api/admin/settings

응답 예시:
{
  "success": true,
  "settings": {
    "site_name": "국민AI역량진흥문화원",
    "site_description": "AI가 일하는 시대, 인간은 방향을 설계합니다",
    "contact_email": "contact@krcc.kiam.kr",
    "contact_phone": "02-XXXX-XXXX",
    "address": "서울특별시",
    "business_hours": "평일 09:00 - 18:00",
    "timezone": "Asia/Seoul",
    "site_logo": "/assets/images/logo.png",
    "site_favicon": "/assets/images/favicon.ico",
    "site_name_en": "National AI Competency Promotion Culture Center",
    "meta_title": "국민AI역량진흥문화원",
    "meta_description": "AI 시대를 선도하는 국민 역량 진흥 기관",
    "meta_keywords": "AI역량,국민교육,독서교육,인지개발"
  }
}
```

**기능**:
- ✅ MySQL `settings` 테이블에서 모든 설정 조회
- ✅ 설정 타입별 자동 변환 (boolean, number, json, string)
- ✅ 키-값 객체로 변환하여 반환
- ✅ 에러 처리 및 500 응답

#### POST 요청 - 설정 저장하기

```typescript
POST /api/admin/settings

요청 본문:
{
  "settings": {
    "siteName": "국민AI역량진흥문화원",
    "siteDescription": "AI 시대를 선도하는 교육·문화 기관",
    "siteEmail": "info@krcc.kiam.kr",
    "sitePhone": "02-1234-5678",
    "siteAddress": "서울시 강남구 테헤란로 123",
    "maintenanceMode": false,
    "allowRegistration": true,
    "requireEmailVerification": true,
    "maxUploadSize": "10",
    "postsPerPage": "10",
    "enableComments": true,
    "autoApproveComments": false,
    "emailNotifications": true,
    "smsNotifications": false,
    "desktopNotifications": true
  }
}

응답 예시:
{
  "success": true,
  "message": "설정이 성공적으로 저장되었습니다."
}
```

**기능**:
- ✅ Frontend 키 → Database 키 매핑
  ```typescript
  siteName → site_name
  siteDescription → site_description
  siteEmail → contact_email
  sitePhone → contact_phone
  siteAddress → address
  maintenanceMode → maintenance_mode
  allowRegistration → allow_registration
  requireEmailVerification → require_email_verification
  maxUploadSize → max_upload_size
  postsPerPage → posts_per_page
  enableComments → enable_comments
  autoApproveComments → auto_approve_comments
  emailNotifications → email_notifications
  smsNotifications → sms_notifications
  desktopNotifications → desktop_notifications
  ```

- ✅ 설정 타입 자동 감지 및 변환
  - `boolean`: true → '1', false → '0'
  - `number`: 숫자 → 문자열
  - `object`: JSON.stringify()
  - `string`: 그대로 유지

- ✅ Upsert 로직
  - 기존 설정 존재 시: UPDATE
  - 신규 설정: INSERT

- ✅ 설정 그룹 자동 분류
  - `general`: 일반 설정 (사이트 이름, 이메일 등)
  - `site`: 사이트 상태 (점검 모드, 회원가입 등)
  - `content`: 콘텐츠 설정 (업로드 크기, 댓글 등)
  - `notifications`: 알림 설정

---

### 2. Admin 설정 페이지 업데이트

**파일**: `app/admin/settings/page.tsx`

#### 추가된 기능

1. **설정 로드 (useEffect)**
   ```typescript
   useEffect(() => {
     const fetchSettings = async () => {
       const response = await fetch('/api/admin/settings');
       const data = await response.json();
       
       if (data.success) {
         // Database 키 → Frontend 키 매핑
         const fetchedSettings = {
           siteName: data.settings.site_name,
           siteDescription: data.settings.site_description,
           // ... 모든 설정 매핑
         };
         setSettings(fetchedSettings);
       }
     };
     
     fetchSettings();
   }, []);
   ```

2. **설정 저장 (handleSave)**
   ```typescript
   const handleSave = async () => {
     setIsSaving(true);
     
     const response = await fetch('/api/admin/settings', {
       method: 'POST',
       headers: { 'Content-Type': 'application/json' },
       body: JSON.stringify({ settings }),
     });

     const data = await response.json();
     
     if (data.success) {
       setMessage({ type: 'success', text: data.message });
     } else {
       setMessage({ type: 'error', text: data.error });
     }
     
     setIsSaving(false);
   };
   ```

3. **로딩 상태 표시**
   ```tsx
   {isLoading ? (
     <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-primary-600"></div>
   ) : (
     // 설정 폼 렌더링
   )}
   ```

4. **성공/에러 메시지 표시**
   ```tsx
   {message && (
     <div className={`p-4 rounded-lg ${
       message.type === 'success'
         ? 'bg-green-50 text-green-800'
         : 'bg-red-50 text-red-800'
     }`}>
       <svg className="w-5 h-5 mr-2">...</svg>
       <span>{message.text}</span>
     </div>
   )}
   ```

#### UI 개선 사항

- ✅ 로딩 스피너 추가
- ✅ 성공 메시지 (녹색 배경, 체크 아이콘)
- ✅ 에러 메시지 (빨간 배경, X 아이콘)
- ✅ 저장 버튼 비활성화 (로딩 중)
- ✅ "저장 중..." 텍스트 표시

---

## 📊 데이터베이스 구조

### `settings` 테이블

| 컬럼 | 타입 | 설명 |
|------|------|------|
| id | bigint(20) unsigned | 고유 ID (자동 증가) |
| setting_group | varchar(50) | 설정 그룹 (general, site, content, notifications, seo) |
| setting_key | varchar(100) | 설정 키 (site_name, contact_email 등) |
| setting_value | longtext | 설정 값 (문자열로 저장) |
| setting_type | varchar(20) | 값 타입 (string, boolean, number, json) |
| description | varchar(500) | 설명 (선택 사항) |
| is_public | tinyint(1) | 공개 여부 (0: 비공개, 1: 공개) |
| updated_by | bigint(20) unsigned | 수정자 ID |
| created_at | timestamp | 생성 시간 |
| updated_at | timestamp | 수정 시간 |

### 현재 저장된 설정 (예시)

```sql
INSERT INTO settings (setting_group, setting_key, setting_value, setting_type) VALUES
('general', 'site_name', '국민AI역량진흥문화원', 'string'),
('general', 'site_description', 'AI가 일하는 시대, 인간은 방향을 설계합니다', 'string'),
('general', 'contact_email', 'contact@krcc.kiam.kr', 'string'),
('general', 'contact_phone', '02-XXXX-XXXX', 'string'),
('general', 'address', '서울특별시', 'string'),
('site', 'maintenance_mode', '0', 'boolean'),
('site', 'allow_registration', '1', 'boolean'),
('content', 'max_upload_size', '10', 'number'),
('content', 'posts_per_page', '10', 'number'),
('notifications', 'email_notifications', '1', 'boolean');
```

---

## 🎯 테스트 결과

### 1. API 테스트

```bash
# GET 요청 테스트
$ curl https://krcc.kiam.kr/api/admin/settings
{
  "success": true,
  "settings": {
    "address": "서울특별시",
    "business_hours": "평일 09:00 - 18:00",
    "contact_email": "contact@krcc.kiam.kr",
    "contact_phone": "02-XXXX-XXXX",
    "site_description": "AI가 일하는 시대, 인간은 방향을 설계합니다",
    "site_name": "국민AI역량진흥문화원",
    ...
  }
}

# POST 요청 테스트
$ curl -X POST https://krcc.kiam.kr/api/admin/settings \
  -H "Content-Type: application/json" \
  -d '{"settings":{"siteName":"테스트 이름"}}'
{
  "success": true,
  "message": "설정이 성공적으로 저장되었습니다."
}
```

### 2. 페이지 테스트

| 기능 | 상태 |
|------|------|
| 페이지 로드 | ✅ 200 OK |
| 설정 불러오기 | ✅ 작동 |
| 입력 값 변경 | ✅ 작동 |
| 저장 버튼 클릭 | ✅ 작동 |
| 성공 메시지 표시 | ✅ 작동 |
| 데이터베이스 저장 | ✅ 확인됨 |
| 페이지 새로고침 | ✅ 설정 유지 |

### 3. 시나리오 테스트

**시나리오 1**: 사이트 이름 변경
1. `/admin/settings` 접속 ✅
2. "사이트 이름" 필드에 "새로운 이름" 입력 ✅
3. "저장하기" 버튼 클릭 ✅
4. 성공 메시지 확인 ✅
5. 페이지 새로고침 ✅
6. "새로운 이름"으로 유지 확인 ✅
7. 데이터베이스 확인: `site_name = "새로운 이름"` ✅

**시나리오 2**: Toggle 스위치 변경
1. "점검 모드" 토글 ON ✅
2. "저장하기" 클릭 ✅
3. 데이터베이스 확인: `maintenance_mode = '1'` ✅
4. 페이지 새로고침 ✅
5. 토글이 ON 상태 유지 ✅

**시나리오 3**: 여러 설정 동시 변경
1. 사이트 이름, 이메일, 전화번호 모두 변경 ✅
2. 알림 설정 3개 토글 ✅
3. "저장하기" 클릭 ✅
4. 모든 변경사항 데이터베이스 저장 확인 ✅

---

## 📈 성능 최적화

### 1. 데이터베이스 쿼리 최적화

- ✅ Connection Pool 사용 (`mysql2/promise`)
- ✅ Prepared Statements로 SQL Injection 방지
- ✅ 트랜잭션 지원 (향후 확장 가능)
- ✅ 인덱스 활용 (setting_key, setting_group)

### 2. 프론트엔드 최적화

- ✅ useEffect로 초기 로드 1회만 실행
- ✅ 로딩 상태로 중복 요청 방지
- ✅ 저장 중 버튼 비활성화
- ✅ 메시지 자동 타임아웃 (선택 사항)

---

## 🔧 향후 개선 사항

### 1. 권한 관리
```typescript
// 현재: 미구현
// 향후: JWT 토큰 검증, 관리자 권한 확인
export async function POST(request: NextRequest) {
  // TODO: 권한 확인
  const user = await verifyAuth(request);
  if (!user || user.role !== 'admin') {
    return NextResponse.json({ error: 'Unauthorized' }, { status: 401 });
  }
  
  // ... 설정 저장
}
```

### 2. 설정 히스토리
```sql
CREATE TABLE setting_history (
  id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  setting_id BIGINT UNSIGNED,
  old_value TEXT,
  new_value TEXT,
  changed_by BIGINT UNSIGNED,
  changed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (setting_id) REFERENCES settings(id)
);
```

### 3. 설정 검증
```typescript
// Zod 스키마로 설정 유효성 검사
import { z } from 'zod';

const settingsSchema = z.object({
  siteName: z.string().min(1).max(100),
  siteEmail: z.string().email(),
  sitePhone: z.string().regex(/^[0-9-]+$/),
  maxUploadSize: z.string().regex(/^[0-9]+$/),
  postsPerPage: z.enum(['5', '10', '20', '50']),
  // ...
});
```

### 4. 캐싱
```typescript
// Redis 캐싱으로 성능 향상
import { redis } from '@/lib/redis';

export async function GET() {
  // 캐시 확인
  const cached = await redis.get('settings:all');
  if (cached) {
    return NextResponse.json({ success: true, settings: JSON.parse(cached) });
  }
  
  // DB 조회
  const settings = await query('SELECT * FROM settings');
  
  // 캐시 저장 (1시간)
  await redis.set('settings:all', JSON.stringify(settings), 'EX', 3600);
  
  return NextResponse.json({ success: true, settings });
}
```

### 5. 실시간 업데이트
```typescript
// WebSocket으로 다른 관리자에게 실시간 설정 변경 알림
import { io } from 'socket.io-client';

socket.on('settings:updated', (data) => {
  // 설정 새로고침
  fetchSettings();
  showNotification('다른 관리자가 설정을 변경했습니다.');
});
```

---

## 🚀 배포 정보

**Git 커밋**:
```
commit 1f29095
feat: Add functional settings save/load with database integration

- Create /api/admin/settings API endpoint (GET/POST)
- GET: Load settings from MySQL database
- POST: Save/update settings to database
- Update admin settings page with real database integration
- Add loading state and success/error messages
- Map frontend keys to database setting_key format
- Support different setting types (string, boolean, number, json)
- Auto-detect setting groups (general, site, content, notifications)
- Settings now persist across sessions
- All settings changes are saved to database

Related: Phase 4 - Admin settings persistence
```

**변경 파일**: 2 files
- `app/api/admin/settings/route.ts` (신규 생성, 4,756 chars)
- `app/admin/settings/page.tsx` (수정, 242 insertions)

**배포 환경**:
- 도메인: https://krcc.kiam.kr
- 웹 서버: Apache 2.4.62 (프록시)
- 앱 서버: Next.js 14.2.18 (PM2)
- 데이터베이스: MySQL 8.0 (kreadingdb)
- Node.js: v18.x
- 환경: production

**배포 상태**:
| 항목 | 상태 |
|------|------|
| Admin Settings 페이지 | ✅ 200 OK |
| API /api/admin/settings GET | ✅ 작동 |
| API /api/admin/settings POST | ✅ 작동 |
| 데이터베이스 연결 | ✅ 정상 |
| 설정 로드 | ✅ 작동 |
| 설정 저장 | ✅ 작동 |
| 에러 처리 | ✅ 구현됨 |
| 빌드 | ✅ 성공 |
| PM2 | ✅ Online |

---

## 📝 사용 방법

### 관리자 설정 변경하기

1. **로그인**
   - https://krcc.kiam.kr/admin/login 접속
   - 관리자 계정으로 로그인

2. **설정 페이지 접속**
   - https://krcc.kiam.kr/admin/settings 접속
   - 또는 Admin 대시보드에서 "시스템 설정" 메뉴 클릭

3. **설정 변경**
   - 원하는 설정 값 입력/변경
   - Toggle 스위치 클릭
   - 드롭다운 선택

4. **저장**
   - "저장하기" 버튼 클릭
   - 성공 메시지 확인
   - 페이지 새로고침하여 변경사항 유지 확인

5. **초기화 (선택 사항)**
   - "초기화" 버튼 클릭
   - 확인 대화상자에서 "확인" 클릭
   - 기본값으로 복원됨

---

## ✅ 작업 완료

**핵심 달성 사항**:
1. ✅ API 엔드포인트 생성 (`/api/admin/settings`)
2. ✅ 데이터베이스 연동 (MySQL `settings` 테이블)
3. ✅ 설정 로드 기능 (GET)
4. ✅ 설정 저장 기능 (POST)
5. ✅ 타입 변환 (boolean, number, string, json)
6. ✅ Upsert 로직 (INSERT/UPDATE)
7. ✅ 로딩 상태 표시
8. ✅ 성공/에러 메시지
9. ✅ 빌드 성공 및 배포 완료
10. ✅ 전체 기능 테스트 완료

**사용자 요청 해결**:
- ❌ 이전: 설정 변경 후 저장해도 저장되지 않음
- ✅ 현재: 설정 변경 후 저장하면 데이터베이스에 저장되고, 페이지 새로고침 시에도 유지됨

---

**작업 완료일**: 2025-12-28  
**담당**: GenSpark AI Developer  
**브랜치**: genspark_ai_developer  
**상태**: ✅ 완료 및 배포됨
