# 권한 기반 접근 제어(RBAC) 시스템 설계

## 📋 개요
- **목적**: 특정 사용자(limwoongbin)에게 자동 수집 시스템 메뉴만 접근 가능하도록 부분 관리자 권한 부여
- **방식**: JSON 기반 세밀한 권한 제어 (permissions 필드 활용)

---

## 🎯 권한 구조 설계

### 권한 카테고리

```json
{
  "admin_access": true,           // 관리자 페이지 기본 접근
  "dashboard": false,             // 대시보드 (통계)
  "members": false,               // 회원 관리
  "policy_sources": true,         // 정책 소스 관리 ✅
  "policy_collection": true,      // 정책 수집 실행 ✅
  "activity_logs": false,         // 활동 로그
  "projects": false,              // 프로젝트 관리
  "ceo_club": false,              // CEO 클럽 관리
  "system_settings": false        // 시스템 설정
}
```

### 세부 권한 설명

| 권한 키 | 메뉴명 | 설명 | limwoongbin |
|---------|--------|------|-------------|
| `admin_access` | - | 관리자 페이지 기본 접근 | ✅ |
| `dashboard` | 대시보드 | 통계 및 요약 정보 | ❌ |
| `members` | 회원 관리 | 회원 목록/상세/수정 | ❌ |
| `policy_sources` | 정책 소스 관리 | 소스 목록/추가/수정/삭제 | ✅ |
| `policy_collection` | 정책 수집 실행 | 수동/자동 수집 실행 | ✅ |
| `activity_logs` | 활동 로그 | 시스템 활동 기록 조회 | ❌ |
| `projects` | 프로젝트 관리 | 정책/비즈니스 프로젝트 | ❌ |
| `ceo_club` | CEO 클럽 | CEO 클럽 신청/회원 관리 | ❌ |
| `system_settings` | 시스템 설정 | 전역 설정 관리 | ❌ |

---

## 🔐 권한 레벨

### 1. 슈퍼 관리자 (super_admin)
```json
{
  "admin_access": true,
  "dashboard": true,
  "members": true,
  "policy_sources": true,
  "policy_collection": true,
  "activity_logs": true,
  "projects": true,
  "ceo_club": true,
  "system_settings": true
}
```
→ 모든 권한 보유

### 2. 일반 관리자 (admin)
```json
{
  "admin_access": true,
  "dashboard": true,
  "members": true,
  "policy_sources": true,
  "policy_collection": true,
  "activity_logs": true,
  "projects": true,
  "ceo_club": true,
  "system_settings": false
}
```
→ 시스템 설정 제외한 모든 권한

### 3. 부분 관리자 (admin + 제한된 permissions)
**예: limwoongbin - 정책 수집 담당자**
```json
{
  "admin_access": true,
  "dashboard": false,
  "members": false,
  "policy_sources": true,
  "policy_collection": true,
  "activity_logs": false,
  "projects": false,
  "ceo_club": false,
  "system_settings": false
}
```
→ 정책 소스 관리 및 수집만 가능

---

## 📊 사이드바 메뉴 매핑

### 관리자 사이드바 구조
```
/admin (대시보드) → dashboard
  ├─ 회원 관리 → members
  ├─ 활동 로그 → activity_logs
  ├─ 프로젝트 통합 관리 → projects
  │   ├─ 정책사업 → projects
  │   └─ 비즈니스 → projects
  ├─ 자동 수집 시스템 → policy_sources, policy_collection ✅
  │   ├─ 정책 소스 관리 → policy_sources
  │   └─ 수집 실행 → policy_collection
  └─ CEO 클럽 관리 → ceo_club
      ├─ 신청 관리 → ceo_club
      ├─ 회원 관리 → ceo_club
      └─ 문서 관리 → ceo_club
```

### limwoongbin이 볼 수 있는 메뉴
```
/admin (리다이렉트 → /admin/policy-sources)
  └─ 자동 수집 시스템 ✅
      ├─ 정책 소스 관리 ✅
      └─ 수집 실행 ✅
```

---

## 💻 구현 방법

### 1. 권한 체크 헬퍼 메서드 (BaseController)

```php
/**
 * 특정 권한 체크
 */
protected function hasPermission(string $permission): bool {
    if (!$this->isLoggedIn()) {
        return false;
    }
    
    $user = $this->getCurrentUser();
    
    // 슈퍼 관리자는 모든 권한 보유
    if ($user['role'] === 'super_admin') {
        return true;
    }
    
    // admin_access 권한이 없으면 관리자 페이지 접근 불가
    if ($permission === 'admin_access') {
        return in_array($user['role'], ['admin', 'super_admin']);
    }
    
    // permissions JSON 파싱
    $permissions = json_decode($user['permissions'] ?? '{}', true);
    
    // 일반 관리자는 system_settings 제외한 모든 권한
    if ($user['role'] === 'admin' && empty($permissions)) {
        return $permission !== 'system_settings';
    }
    
    // 개별 권한 확인
    return $permissions[$permission] ?? false;
}

/**
 * 권한 필요 메서드 (없으면 403)
 */
protected function requirePermission(string $permission): void {
    if (!$this->hasPermission($permission)) {
        http_response_code(403);
        $this->view('errors/403', [
            'pageTitle' => '접근 거부',
            'message' => '이 기능에 접근할 권한이 없습니다',
        ]);
        exit;
    }
}
```

### 2. 관리자 컨트롤러 권한 체크

```php
// AdminController.php

public function members(): void {
    $this->requireAdmin();
    $this->requirePermission('members');  // 추가
    // ... 기존 코드
}

public function policySourceList(): void {
    $this->requireAdmin();
    $this->requirePermission('policy_sources');  // 추가
    // ... 기존 코드
}

public function dashboard(): void {
    $this->requireAdmin();
    
    // dashboard 권한이 없으면 권한 있는 첫 번째 페이지로 리다이렉트
    if (!$this->hasPermission('dashboard')) {
        if ($this->hasPermission('policy_sources')) {
            $this->redirect('/admin/policy-sources');
            return;
        }
        // 다른 권한 체크...
    }
    
    // ... 기존 코드
}
```

### 3. 사이드바 메뉴 필터링

```php
// app/Views/Layouts/admin.php

// 사이드바 메뉴 정의
$sidebarMenus = [
    [
        'title' => '대시보드',
        'icon' => 'speedometer2',
        'url' => '/admin',
        'permission' => 'dashboard',
    ],
    [
        'title' => '회원 관리',
        'icon' => 'people',
        'url' => '/admin/members',
        'permission' => 'members',
    ],
    [
        'title' => '활동 로그',
        'icon' => 'clock-history',
        'url' => '/admin/activity-logs',
        'permission' => 'activity_logs',
    ],
    [
        'title' => '프로젝트 통합 관리',
        'icon' => 'folder',
        'permission' => 'projects',
        'children' => [
            ['title' => '정책사업', 'url' => '/admin/policy-projects'],
            ['title' => '비즈니스', 'url' => '/admin/business-projects'],
        ],
    ],
    [
        'title' => '자동 수집 시스템',
        'icon' => 'download',
        'permission' => 'policy_sources',
        'children' => [
            ['title' => '정책 소스 관리', 'url' => '/admin/policy-sources'],
            ['title' => '수집 로그', 'url' => '/admin/collection-logs', 'permission' => 'policy_collection'],
        ],
    ],
    [
        'title' => 'CEO 클럽 관리',
        'icon' => 'star',
        'permission' => 'ceo_club',
        'children' => [
            ['title' => '신청 관리', 'url' => '/admin/ceo-club/applications'],
            ['title' => '회원 관리', 'url' => '/admin/ceo-club/members'],
            ['title' => '문서 관리', 'url' => '/admin/ceo-club/documents'],
        ],
    ],
];

// 권한 기반 필터링
$filteredMenus = array_filter($sidebarMenus, function($menu) {
    return $this->hasPermission($menu['permission'] ?? 'admin_access');
});
```

### 4. limwoongbin 권한 설정

```sql
UPDATE users 
SET 
    role = 'admin',
    permissions = '{
        "admin_access": true,
        "dashboard": false,
        "members": false,
        "policy_sources": true,
        "policy_collection": true,
        "activity_logs": false,
        "projects": false,
        "ceo_club": false,
        "system_settings": false
    }'
WHERE user_id = 'limwoongbin';
```

---

## 🎨 UI 개선

### 권한 관리 인터페이스 (회원 상세 페이지)

```html
<div class="card mt-4">
    <div class="card-header bg-primary text-white">
        <i class="bi bi-shield-check"></i> 관리자 권한 설정
    </div>
    <div class="card-body">
        <?php if ($user['role'] === 'admin' || $user['role'] === 'super_admin'): ?>
            <form id="permissionsForm">
                <div class="form-check mb-2">
                    <input type="checkbox" class="form-check-input" id="perm_dashboard" name="permissions[dashboard]" <?= $hasPermission('dashboard') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="perm_dashboard">
                        <i class="bi bi-speedometer2"></i> 대시보드
                    </label>
                </div>
                
                <div class="form-check mb-2">
                    <input type="checkbox" class="form-check-input" id="perm_members" name="permissions[members]" <?= $hasPermission('members') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="perm_members">
                        <i class="bi bi-people"></i> 회원 관리
                    </label>
                </div>
                
                <div class="form-check mb-2">
                    <input type="checkbox" class="form-check-input" id="perm_policy_sources" name="permissions[policy_sources]" <?= $hasPermission('policy_sources') ? 'checked' : '' ?>>
                    <label class="form-check-label" for="perm_policy_sources">
                        <i class="bi bi-download"></i> 정책 소스 관리
                    </label>
                </div>
                
                <!-- 더 많은 권한 체크박스... -->
                
                <button type="button" class="btn btn-primary mt-3" onclick="savePermissions()">
                    <i class="bi bi-check-lg"></i> 권한 저장
                </button>
            </form>
        <?php else: ?>
            <p class="text-muted">일반 회원은 관리자 권한이 없습니다.</p>
        <?php endif; ?>
    </div>
</div>
```

---

## 🧪 테스트 시나리오

### 1. limwoongbin 권한 설정 확인
```bash
# 데이터베이스 확인
mysql -u kaibiz -ponlyOpen12dbdb kaibizdb -e \
  "SELECT user_id, role, permissions FROM users WHERE user_id='limwoongbin';"
```

### 2. 로그인 및 메뉴 확인
1. limwoongbin으로 로그인
2. `/admin` 접속 → `/admin/policy-sources`로 자동 리다이렉트 확인
3. 사이드바에 "자동 수집 시스템"만 표시되는지 확인

### 3. 접근 권한 테스트
- ✅ `/admin/policy-sources` → 200 (접근 가능)
- ❌ `/admin/members` → 403 (접근 거부)
- ❌ `/admin/ceo-club` → 403 (접근 거부)

---

## 📝 권한 프리셋

### 정책 수집 담당자
```json
{
  "admin_access": true,
  "policy_sources": true,
  "policy_collection": true
}
```

### CEO 클럽 관리자
```json
{
  "admin_access": true,
  "ceo_club": true
}
```

### 회원 관리자
```json
{
  "admin_access": true,
  "members": true,
  "activity_logs": true
}
```

---

## 🚀 구현 순서

1. ✅ BaseController에 `hasPermission()`, `requirePermission()` 추가
2. ✅ AdminController 각 메서드에 권한 체크 추가
3. ✅ 사이드바 레이아웃 권한 기반 필터링
4. ✅ limwoongbin 사용자 권한 설정
5. ✅ 권한 관리 UI 추가 (회원 상세 페이지)
6. ✅ 테스트 및 검증

---

**작성자**: 아리 (AI Developer)  
**작성일**: 2026-01-11  
**버전**: 1.0
