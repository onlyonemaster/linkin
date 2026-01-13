# 국민AI역량진흥문화원 홈페이지 설계서 v2.1 (CMS 제거본)

※ 본 문서는 CMS(홈페이지 직접 수정/편집 기능)를 완전히 제거한
   '운영·관리 중심 정보형 홈페이지 설계서'입니다.

---


> **기반 문서**: v2.0 완전판  
> **작성일**: 2025-12-28  
> **버전**: 2.1 (3개 핵심 기능 추가)

---

## 📋 목차

1. [변경 이력](#1-변경-이력)
2. [임시 미리보기 URL 시스템](#2-임시-미리보기-url-시스템)
3. [관리자 알림 시스템](#3-관리자-알림-시스템)
4. [고정 메뉴 보호 시스템](#4-고정-메뉴-보호-시스템)
5. [통합 구현 가이드](#5-통합-구현-가이드)

---

## 1. 변경 이력

### 1.1 v2.0 → v2.1 추가 기능

| 번호 | 기능 | 문제점 | 해결책 | 우선순위 |
|---|---|---|---|---|
| 1 | **임시 미리보기 URL** | 공개 전 외부 공유 불가 | 토큰 기반 임시 URL (24시간) | 🔴 High |
| 2 | **관리자 알림 시스템** | 알림 채널 정의 부족 | 실시간 알림 + 이메일 | 🟡 Medium |
| 3 | **고정 메뉴 보호** | 필수 메뉴 실수 삭제 위험 | 법인 필수 메뉴 잠금 | 🟢 Low |

### 1.2 실무 시나리오

#### 시나리오 1: 이사장 승인 요청
```
상황: 새로운 사업 소개 페이지를 작성했지만 공개 전 이사장 승인 필요

기존 방식:
1. 관리자 로그인 정보 공유 (보안 위험)
2. 스크린샷 캡처해서 전달 (불편)
3. 임시로 공개 후 다시 숨김 (위험)

v2.1 방식:
1. "미리보기 링크 생성" 버튼 클릭
2. 24시간 유효한 링크 복사
3. 이사장님께 카카오톡으로 전달
4. 이사장님이 직접 확인 후 피드백
✅ 안전하고 편리함!
```

#### 시나리오 2: 배너 만료 알림
```
상황: 중요한 행사 배너가 3일 후 만료 예정

기존 방식:
- 관리자가 매일 수동 확인 (놓칠 위험)

v2.1 방식:
- 자동 알림: "AI 컨퍼런스 배너가 3일 후 만료됩니다"
- 이메일도 자동 발송
- 대시보드에도 알림 표시
✅ 놓칠 일이 없음!
```

#### 시나리오 3: 필수 메뉴 보호
```
상황: 신입 직원이 실수로 "공시" 메뉴 삭제

기존 방식:
- 삭제됨 → 법적 의무 위반 위험
- 복구 필요 (시간 소요)

v2.1 방식:
- "이 메뉴는 법인 필수 메뉴로 삭제할 수 없습니다"
- 삭제 버튼 자체가 비활성화
✅ 실수 원천 차단!
```

---

## 2. 임시 미리보기 URL 시스템

### 2.1 개요

**목적**: 비공개 상태의 페이지/행사를 외부인에게 안전하게 공유

**핵심 특징**:
- ✅ 토큰 기반 인증 (로그인 불필요)
- ✅ 24시간 자동 만료
- ✅ 접근 로그 추적
- ✅ 수동 비활성화 가능

### 2.2 데이터베이스 설계

```sql
-- preview_tokens 테이블
CREATE TABLE preview_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    
    -- 대상 리소스
    resource_type ENUM('page', 'post', 'banner') NOT NULL COMMENT '미리보기 대상 유형',
    resource_id BIGINT UNSIGNED NOT NULL COMMENT '대상 ID',
    
    -- 토큰 정보
    token VARCHAR(64) UNIQUE NOT NULL COMMENT 'SHA256 해시 토큰',
    
    -- 만료 설정
    expires_at TIMESTAMP NOT NULL COMMENT '만료 일시 (기본 24시간 후)',
    
    -- 접근 제어
    max_views INT DEFAULT NULL COMMENT '최대 조회 횟수 (NULL이면 무제한)',
    view_count INT DEFAULT 0 COMMENT '현재 조회 횟수',
    
    -- 상태
    is_active BOOLEAN DEFAULT TRUE COMMENT '활성화 여부',
    is_revoked BOOLEAN DEFAULT FALSE COMMENT '수동 취소 여부',
    
    -- 메타데이터
    created_by BIGINT UNSIGNED NOT NULL COMMENT '생성자',
    created_for VARCHAR(255) COMMENT '생성 목적 (예: 이사장 승인 요청)',
    
    -- 접근 로그 요약
    last_accessed_at TIMESTAMP NULL COMMENT '마지막 접근 일시',
    last_accessed_ip VARCHAR(45) NULL COMMENT '마지막 접근 IP',
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (created_by) REFERENCES users(id),
    
    INDEX idx_token (token, is_active),
    INDEX idx_resource (resource_type, resource_id),
    INDEX idx_expires (expires_at, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- preview_access_logs 테이블 (상세 접근 기록)
CREATE TABLE preview_access_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    preview_token_id BIGINT UNSIGNED NOT NULL,
    
    -- 접근 정보
    accessed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    ip_address VARCHAR(45),
    user_agent TEXT,
    
    -- 접근 결과
    access_granted BOOLEAN DEFAULT TRUE COMMENT '접근 허용 여부',
    deny_reason VARCHAR(255) COMMENT '거부 사유 (만료, 조회수 초과 등)',
    
    FOREIGN KEY (preview_token_id) REFERENCES preview_tokens(id) ON DELETE CASCADE,
    
    INDEX idx_token_accessed (preview_token_id, accessed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 2.3 백엔드 구현

```php
<?php
// app/Services/PreviewTokenService.php

namespace App\Services;

use App\Models\PreviewToken;
use App\Models\Page;
use App\Models\Post;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PreviewTokenService
{
    /**
     * 미리보기 토큰 생성
     */
    public function createToken(
        string $resourceType, 
        int $resourceId, 
        ?string $purpose = null,
        int $hoursValid = 24,
        ?int $maxViews = null
    ): PreviewToken {
        // 토큰 생성 (안전한 랜덤 문자열)
        $token = Str::random(32);
        $hashedToken = hash('sha256', $token);
        
        $previewToken = PreviewToken::create([
            'resource_type' => $resourceType,
            'resource_id' => $resourceId,
            'token' => $hashedToken,
            'expires_at' => now()->addHours($hoursValid),
            'max_views' => $maxViews,
            'created_by' => auth()->id(),
            'created_for' => $purpose
        ]);
        
        // 평문 토큰을 반환 객체에 임시 저장 (DB에는 해시만 저장)
        $previewToken->plain_token = $token;
        
        return $previewToken;
    }
    
    /**
     * 토큰 검증 및 리소스 조회
     */
    public function verifyAndGetResource(string $token): ?array
    {
        $hashedToken = hash('sha256', $token);
        
        $previewToken = PreviewToken::where('token', $hashedToken)
            ->where('is_active', true)
            ->where('is_revoked', false)
            ->where('expires_at', '>', now())
            ->first();
        
        if (!$previewToken) {
            $this->logAccess(null, $token, false, '토큰이 유효하지 않거나 만료되었습니다.');
            return null;
        }
        
        // 조회 횟수 체크
        if ($previewToken->max_views && $previewToken->view_count >= $previewToken->max_views) {
            $this->logAccess($previewToken->id, $token, false, '최대 조회 횟수를 초과했습니다.');
            return null;
        }
        
        // 조회 횟수 증가
        $previewToken->increment('view_count');
        $previewToken->update([
            'last_accessed_at' => now(),
            'last_accessed_ip' => request()->ip()
        ]);
        
        // 접근 로그 기록
        $this->logAccess($previewToken->id, $token, true);
        
        // 리소스 조회
        $resource = $this->getResource($previewToken->resource_type, $previewToken->resource_id);
        
        return [
            'resource' => $resource,
            'token_info' => [
                'expires_at' => $previewToken->expires_at,
                'view_count' => $previewToken->view_count,
                'max_views' => $previewToken->max_views,
                'created_for' => $previewToken->created_for
            ]
        ];
    }
    
    /**
     * 리소스 조회
     */
    private function getResource(string $type, int $id)
    {
        switch ($type) {
            case 'page':
                return Page::with(['sections.components'])->findOrFail($id);
            case 'post':
                return Post::findOrFail($id);
            case 'banner':
                return Banner::findOrFail($id);
            default:
                throw new \Exception("Unknown resource type: {$type}");
        }
    }
    
    /**
     * 접근 로그 기록
     */
    private function logAccess(?int $tokenId, string $token, bool $granted, ?string $reason = null): void
    {
        \DB::table('preview_access_logs')->insert([
            'preview_token_id' => $tokenId,
            'accessed_at' => now(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'access_granted' => $granted,
            'deny_reason' => $reason
        ]);
    }
    
    /**
     * 토큰 수동 취소
     */
    public function revokeToken(int $tokenId): bool
    {
        return PreviewToken::where('id', $tokenId)
            ->update(['is_revoked' => true, 'is_active' => false]);
    }
    
    /**
     * 만료된 토큰 정리 (Cron)
     */
    public function cleanupExpiredTokens(): int
    {
        return PreviewToken::where('expires_at', '<', now())
            ->where('is_active', true)
            ->update(['is_active' => false]);
    }
}
```

### 2.4 컨트롤러 구현

```php
<?php
// app/Http/Controllers/PreviewController.php

namespace App\Http\Controllers;

use App\Services\PreviewTokenService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PreviewController extends Controller
{
    protected PreviewTokenService $previewService;
    
    public function __construct(PreviewTokenService $previewService)
    {
        $this->previewService = $previewService;
    }
    
    /**
     * 미리보기 페이지 표시
     */
    public function show(Request $request, string $resourceType, int $resourceId)
    {
        $token = $request->query('token');
        
        if (!$token) {
            return Inertia::render('Preview/Error', [
                'error' => '미리보기 토큰이 필요합니다.'
            ]);
        }
        
        $result = $this->previewService->verifyAndGetResource($token);
        
        if (!$result) {
            return Inertia::render('Preview/Error', [
                'error' => '미리보기 링크가 만료되었거나 유효하지 않습니다.'
            ]);
        }
        
        // 리소스 타입에 따라 다른 뷰 렌더링
        switch ($resourceType) {
            case 'page':
                return Inertia::render('Preview/Page', [
                    'page' => $result['resource'],
                    'tokenInfo' => $result['token_info'],
                    'isPreview' => true
                ]);
                
            case 'post':
                return Inertia::render('Preview/Post', [
                    'post' => $result['resource'],
                    'tokenInfo' => $result['token_info'],
                    'isPreview' => true
                ]);
                
            default:
                abort(404);
        }
    }
}

// app/Http/Controllers/Admin/PreviewTokenController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\PreviewTokenService;
use Illuminate\Http\Request;

class PreviewTokenController extends Controller
{
    protected PreviewTokenService $previewService;
    
    public function __construct(PreviewTokenService $previewService)
    {
        $this->previewService = $previewService;
    }
    
    /**
     * 토큰 생성 (관리자)
     */
    public function create(Request $request)
    {
        $validated = $request->validate([
            'resource_type' => 'required|in:page,post,banner',
            'resource_id' => 'required|integer',
            'purpose' => 'nullable|string|max:255',
            'hours_valid' => 'integer|min:1|max:168', // 최대 7일
            'max_views' => 'nullable|integer|min:1'
        ]);
        
        $token = $this->previewService->createToken(
            $validated['resource_type'],
            $validated['resource_id'],
            $validated['purpose'] ?? null,
            $validated['hours_valid'] ?? 24,
            $validated['max_views'] ?? null
        );
        
        // 미리보기 URL 생성
        $previewUrl = route('preview.show', [
            'resourceType' => $token->resource_type,
            'resourceId' => $token->resource_id,
            'token' => $token->plain_token
        ]);
        
        return response()->json([
            'success' => true,
            'preview_url' => $previewUrl,
            'expires_at' => $token->expires_at->format('Y-m-d H:i:s'),
            'token_id' => $token->id
        ]);
    }
    
    /**
     * 토큰 목록 조회
     */
    public function index(Request $request)
    {
        $tokens = PreviewToken::with(['creator', 'resource'])
            ->when($request->resource_type, function ($query, $type) {
                $query->where('resource_type', $type);
            })
            ->where('created_by', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return Inertia::render('Admin/PreviewTokens/Index', [
            'tokens' => $tokens
        ]);
    }
    
    /**
     * 토큰 취소
     */
    public function revoke(int $tokenId)
    {
        $this->previewService->revokeToken($tokenId);
        
        return response()->json([
            'success' => true,
            'message' => '미리보기 링크가 비활성화되었습니다.'
        ]);
    }
}
```

### 2.5 프론트엔드 UI

```vue
<!-- resources/js/Components/PreviewTokenModal.vue -->
<template>
  <Modal v-if="show" @close="$emit('close')" size="large">
    <div class="p-6 w-full max-w-2xl">
      <h2 class="text-2xl font-bold mb-6">🔗 미리보기 링크 생성</h2>
      
      <div class="space-y-6">
        <!-- 설명 -->
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
          <p class="text-sm text-blue-800">
            💡 <strong>미리보기 링크란?</strong><br>
            공개 전 페이지를 외부인(이사장님, 자문위원 등)에게 안전하게 공유할 수 있는 임시 링크입니다.<br>
            로그인 없이도 확인 가능하며, 자동으로 만료됩니다.
          </p>
        </div>
        
        <!-- 생성 폼 -->
        <form @submit.prevent="generateToken" class="space-y-4">
          <div>
            <label class="block text-sm font-medium mb-2">
              생성 목적 (선택)
            </label>
            <input type="text" 
                   v-model="form.purpose"
                   placeholder="예: 이사장 승인 요청"
                   class="w-full px-3 py-2 border rounded-lg" />
          </div>
          
          <div class="grid grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium mb-2">
                유효 기간
              </label>
              <select v-model="form.hours_valid" 
                      class="w-full px-3 py-2 border rounded-lg">
                <option :value="1">1시간</option>
                <option :value="6">6시간</option>
                <option :value="24">24시간 (기본)</option>
                <option :value="48">48시간</option>
                <option :value="72">72시간</option>
                <option :value="168">7일</option>
              </select>
            </div>
            
            <div>
              <label class="block text-sm font-medium mb-2">
                최대 조회 횟수 (선택)
              </label>
              <input type="number" 
                     v-model="form.max_views"
                     placeholder="무제한"
                     min="1"
                     class="w-full px-3 py-2 border rounded-lg" />
            </div>
          </div>
          
          <div class="flex gap-3 pt-4">
            <button type="submit" 
                    class="flex-1 btn-primary"
                    :disabled="generating">
              {{ generating ? '생성 중...' : '🔗 링크 생성' }}
            </button>
            <button type="button" 
                    @click="$emit('close')" 
                    class="flex-1 btn-secondary">
              취소
            </button>
          </div>
        </form>
        
        <!-- 생성된 링크 표시 -->
        <div v-if="generatedUrl" class="mt-6 p-4 bg-green-50 border border-green-200 rounded-lg">
          <p class="text-sm font-medium text-green-800 mb-3">
            ✅ 미리보기 링크가 생성되었습니다!
          </p>
          
          <div class="flex items-center gap-2 mb-3">
            <input type="text" 
                   :value="generatedUrl"
                   readonly
                   class="flex-1 px-3 py-2 border rounded-lg bg-white text-sm" />
            <button @click="copyToClipboard" 
                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
              {{ copied ? '✓ 복사됨' : '📋 복사' }}
            </button>
          </div>
          
          <div class="text-xs text-green-700 space-y-1">
            <p>⏰ 만료 시간: {{ expiresAt }}</p>
            <p v-if="form.max_views">👁️ 최대 조회: {{ form.max_views }}회</p>
          </div>
        </div>
      </div>
    </div>
  </Modal>
</template>

<script setup>
import { ref, reactive } from 'vue';
import { router } from '@inertiajs/vue3';
import Modal from './Modal.vue';
import axios from 'axios';

const props = defineProps({
  show: Boolean,
  resourceType: String,
  resourceId: Number
});

const emit = defineEmits(['close', 'generated']);

const form = reactive({
  purpose: '',
  hours_valid: 24,
  max_views: null
});

const generating = ref(false);
const generatedUrl = ref(null);
const expiresAt = ref(null);
const copied = ref(false);

const generateToken = async () => {
  generating.value = true;
  
  try {
    const response = await axios.post('/api/admin/preview-tokens', {
      resource_type: props.resourceType,
      resource_id: props.resourceId,
      purpose: form.purpose || null,
      hours_valid: form.hours_valid,
      max_views: form.max_views || null
    });
    
    generatedUrl.value = response.data.preview_url;
    expiresAt.value = new Date(response.data.expires_at).toLocaleString('ko-KR');
    
    emit('generated', response.data);
    
  } catch (error) {
    alert('링크 생성 실패: ' + error.message);
  } finally {
    generating.value = false;
  }
};

const copyToClipboard = () => {
  navigator.clipboard.writeText(generatedUrl.value);
  copied.value = true;
  
  setTimeout(() => {
    copied.value = false;
  }, 2000);
};
</script>
```

```vue
<!-- resources/js/Pages/Preview/Page.vue -->
<template>
  <div class="preview-page">
    <!-- 미리보기 상단 바 -->
    <div class="preview-banner bg-yellow-100 border-b-2 border-yellow-400 py-3 px-6 sticky top-0 z-50">
      <div class="container mx-auto flex items-center justify-between">
        <div class="flex items-center gap-3">
          <span class="text-2xl">👁️</span>
          <div>
            <p class="font-bold text-yellow-900">미리보기 모드</p>
            <p class="text-xs text-yellow-700">
              이 페이지는 아직 공개되지 않았습니다. 읽기 전용입니다.
            </p>
          </div>
        </div>
        
        <div class="text-right">
          <p class="text-xs text-yellow-700">
            링크 만료: {{ formatDate(tokenInfo.expires_at) }}
          </p>
          <p class="text-xs text-yellow-700" v-if="tokenInfo.max_views">
            조회 횟수: {{ tokenInfo.view_count }} / {{ tokenInfo.max_views }}
          </p>
        </div>
      </div>
    </div>
    
    <!-- 실제 페이지 렌더링 -->
    <div class="page-content">
      <PageRenderer :page="page" :readonly="true" />
    </div>
    
    <!-- 하단 워터마크 -->
    <div class="preview-footer bg-gray-100 border-t py-4 text-center text-sm text-gray-600">
      <p>
        🔒 이 미리보기는 
        <strong v-if="tokenInfo.created_for">{{ tokenInfo.created_for }}</strong>
        목적으로 생성되었습니다.
      </p>
      <p class="mt-1">
        © 국민AI역량진흥문화원 | 이 링크를 타인과 공유하지 마세요.
      </p>
    </div>
  </div>
</template>

<script setup>
import PageRenderer from '@/Components/PageRenderer.vue';

const props = defineProps({
  page: Object,
  tokenInfo: Object,
  isPreview: Boolean
});

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleString('ko-KR');
};
</script>

<style scoped>
.preview-banner {
  box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
}
</style>
```

### 2.6 라우트 설정

```php
<?php
// routes/web.php

// 공개 미리보기 라우트 (인증 불필요)
Route::get('/preview/{resourceType}/{resourceId}', [PreviewController::class, 'show'])
    ->name('preview.show')
    ->where('resourceType', 'page|post|banner');

// 관리자 전용 라우트
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function() {
    
    // 미리보기 토큰 관리
    Route::post('/preview-tokens', [PreviewTokenController::class, 'create']);
    Route::get('/preview-tokens', [PreviewTokenController::class, 'index']);
    Route::delete('/preview-tokens/{id}', [PreviewTokenController::class, 'revoke']);
    
});
```

### 2.7 Cron 작업 (만료 토큰 정리)

```php
<?php
// app/Console/Kernel.php

protected function schedule(Schedule $schedule)
{
    // 기존 스케줄...
    
    // 만료된 미리보기 토큰 정리 (매시간)
    $schedule->call(function () {
        app(PreviewTokenService::class)->cleanupExpiredTokens();
    })->hourly();
}
```

---

## 3. 관리자 알림 시스템

### 3.1 개요

**목적**: 중요한 이벤트를 관리자에게 실시간으로 알림

**알림 채널**:
- ✅ 관리자 대시보드 (실시간)
- ✅ 이메일 (선택적)
- 🔮 향후: Slack, 카카오톡 알림톡

### 3.2 알림 유형

| 유형 | 트리거 | 중요도 | 이메일 |
|---|---|---|---|
| **검토 요청** | 임시 관리자가 검토 요청 | 🔴 High | ✅ |
| **만료 예정** | 배너/행사 3일 전 | 🟡 Medium | ✅ |
| **권한 만료** | 임시 권한 만료 1일 전 | 🟡 Medium | ✅ |
| **복원 알림** | 휴지통에서 복원 | 🟢 Low | ❌ |
| **삭제 알림** | 중요 리소스 삭제 | 🔴 High | ✅ |
| **승인 완료** | 검토 승인/거부 | 🟢 Low | ❌ |

### 3.3 데이터베이스 설계

```sql
-- notifications 테이블
CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    
    -- 수신자
    user_id BIGINT UNSIGNED NOT NULL COMMENT '알림 받을 사용자',
    
    -- 알림 내용
    type VARCHAR(50) NOT NULL COMMENT 'review_requested, expiring_soon, etc',
    title VARCHAR(255) NOT NULL COMMENT '알림 제목',
    message TEXT NOT NULL COMMENT '알림 내용',
    
    -- 연관 리소스 (선택)
    related_type VARCHAR(100) COMMENT 'App\\Models\\Page 등',
    related_id BIGINT UNSIGNED COMMENT '리소스 ID',
    
    -- 액션 링크
    action_url VARCHAR(500) COMMENT '클릭 시 이동할 URL',
    action_text VARCHAR(100) COMMENT '버튼 텍스트 (예: 검토하기)',
    
    -- 우선순위
    priority ENUM('low', 'medium', 'high') DEFAULT 'medium',
    
    -- 읽음 여부
    read_at TIMESTAMP NULL COMMENT '읽은 일시',
    is_read BOOLEAN DEFAULT FALSE,
    
    -- 이메일 발송
    email_sent BOOLEAN DEFAULT FALSE,
    email_sent_at TIMESTAMP NULL,
    
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_user_read (user_id, is_read, created_at),
    INDEX idx_type (type, created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- notification_preferences 테이블 (사용자별 알림 설정)
CREATE TABLE notification_preferences (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    
    -- 알림 유형별 설정
    notify_review_requested BOOLEAN DEFAULT TRUE,
    notify_expiring_soon BOOLEAN DEFAULT TRUE,
    notify_permission_expiring BOOLEAN DEFAULT TRUE,
    notify_resource_restored BOOLEAN DEFAULT FALSE,
    notify_resource_deleted BOOLEAN DEFAULT TRUE,
    
    -- 이메일 알림 설정
    email_review_requested BOOLEAN DEFAULT TRUE,
    email_expiring_soon BOOLEAN DEFAULT TRUE,
    email_permission_expiring BOOLEAN DEFAULT TRUE,
    email_resource_deleted BOOLEAN DEFAULT TRUE,
    
    -- 알림 요약 이메일
    enable_daily_digest BOOLEAN DEFAULT FALSE,
    daily_digest_time TIME DEFAULT '09:00:00',
    
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY uk_user (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### 3.4 알림 서비스 구현

```php
<?php
// app/Services/NotificationService.php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Notifications\AdminNotification;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    /**
     * 알림 생성 (공통)
     */
    public function create(
        int $userId,
        string $type,
        string $title,
        string $message,
        ?string $relatedType = null,
        ?int $relatedId = null,
        ?string $actionUrl = null,
        ?string $actionText = null,
        string $priority = 'medium'
    ): Notification {
        $notification = Notification::create([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'related_type' => $relatedType,
            'related_id' => $relatedId,
            'action_url' => $actionUrl,
            'action_text' => $actionText,
            'priority' => $priority
        ]);
        
        // 이메일 알림 (사용자 설정 확인)
        $this->sendEmailIfEnabled($notification);
        
        // 실시간 알림 (브로드캐스팅)
        // event(new NotificationCreated($notification));
        
        return $notification;
    }
    
    /**
     * 검토 요청 알림
     */
    public function notifyReviewRequested(int $pageId, int $requesterId): void
    {
        $requester = User::find($requesterId);
        $page = \App\Models\Page::find($pageId);
        
        // 콘텐츠 관리자 이상에게 알림
        $reviewers = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['super_admin', 'content_manager']);
        })->get();
        
        foreach ($reviewers as $reviewer) {
            $this->create(
                $reviewer->id,
                'review_requested',
                '검토 요청',
                "{$requester->name}님이 '{$page->title}' 페이지의 검토를 요청했습니다.",
                'App\\Models\\Page',
                $pageId,
                route('admin.pages.review', $pageId),
                '검토하기',
                'high'
            );
        }
    }
    
    /**
     * 만료 예정 알림
     */
    public function notifyExpiringSoon(string $type, int $id, string $title, int $daysLeft): void
    {
        // 최고관리자 + 콘텐츠 관리자에게 알림
        $admins = User::whereHas('roles', function ($query) {
            $query->whereIn('name', ['super_admin', 'content_manager']);
        })->get();
        
        $typeName = [
            'banner' => '배너',
            'post' => '행사'
        ][$type] ?? $type;
        
        foreach ($admins as $admin) {
            $this->create(
                $admin->id,
                'expiring_soon',
                "{$typeName} 만료 예정",
                "'{$title}'이(가) {$daysLeft}일 후 만료됩니다.",
                'App\\Models\\' . ucfirst($type),
                $id,
                route("admin.{$type}s.edit", $id),
                '수정하기',
                'medium'
            );
        }
    }
    
    /**
     * 권한 만료 알림
     */
    public function notifyPermissionExpiring(int $userId, string $roleName, $expiresAt): void
    {
        $this->create(
            $userId,
            'permission_expiring',
            '권한 만료 예정',
            "'{$roleName}' 권한이 " . $expiresAt->diffForHumans() . " 만료됩니다.",
            null,
            null,
            route('admin.dashboard'),
            null,
            'medium'
        );
    }
    
    /**
     * 리소스 복원 알림
     */
    public function notifyResourceRestored(string $type, int $id, string $title, int $restoredBy): void
    {
        $restorer = User::find($restoredBy);
        
        // 최고관리자에게만 알림
        $admins = User::whereHas('roles', function ($query) {
            $query->where('name', 'super_admin');
        })->get();
        
        foreach ($admins as $admin) {
            $this->create(
                $admin->id,
                'resource_restored',
                '리소스 복원',
                "{$restorer->name}님이 '{$title}'을(를) 복원했습니다.",
                $type,
                $id,
                null,
                null,
                'low'
            );
        }
    }
    
    /**
     * 리소스 삭제 알림 (중요)
     */
    public function notifyResourceDeleted(string $type, string $title, int $deletedBy, ?string $reason = null): void
    {
        $deleter = User::find($deletedBy);
        
        // 최고관리자에게 알림
        $admins = User::whereHas('roles', function ($query) {
            $query->where('name', 'super_admin');
        })->get();
        
        $message = "{$deleter->name}님이 '{$title}'을(를) 삭제했습니다.";
        if ($reason) {
            $message .= "\n사유: {$reason}";
        }
        
        foreach ($admins as $admin) {
            $this->create(
                $admin->id,
                'resource_deleted',
                '리소스 삭제',
                $message,
                $type,
                null,
                route('admin.trash.index'),
                '휴지통 보기',
                'high'
            );
        }
    }
    
    /**
     * 이메일 발송 (사용자 설정 확인)
     */
    private function sendEmailIfEnabled(Notification $notification): void
    {
        $user = User::find($notification->user_id);
        $preferences = $user->notificationPreferences ?? null;
        
        if (!$preferences) {
            return; // 설정 없으면 발송 안 함
        }
        
        // 알림 유형별 이메일 설정 확인
        $emailField = 'email_' . $notification->type;
        
        if ($preferences->$emailField ?? false) {
            Mail::to($user->email)->send(
                new \App\Mail\AdminNotificationMail($notification)
            );
            
            $notification->update([
                'email_sent' => true,
                'email_sent_at' => now()
            ]);
        }
    }
    
    /**
     * 알림 읽음 처리
     */
    public function markAsRead(int $notificationId): bool
    {
        return Notification::where('id', $notificationId)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
    }
    
    /**
     * 모든 알림 읽음 처리
     */
    public function markAllAsRead(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);
    }
    
    /**
     * 읽지 않은 알림 개수
     */
    public function getUnreadCount(int $userId): int
    {
        return Notification::where('user_id', $userId)
            ->where('is_read', false)
            ->count();
    }
}
```


```vue
<!-- resources/js/Components/NotificationBell.vue -->
<template>
  <div class="notification-bell relative">
    <button @click="toggleDropdown" 
            class="relative p-2 rounded-full hover:bg-gray-100 transition">
      <span class="text-2xl">🔔</span>
      
      <!-- 읽지 않은 알림 뱃지 -->
      <span v-if="unreadCount > 0" 
            class="absolute top-0 right-0 w-5 h-5 bg-red-500 text-white text-xs rounded-full flex items-center justify-center font-bold">
        {{ unreadCount > 9 ? '9+' : unreadCount }}
      </span>
    </button>
    
    <!-- 알림 드롭다운 -->
    <Transition name="dropdown">
      <div v-if="showDropdown" 
           class="absolute right-0 mt-2 w-96 bg-white rounded-lg shadow-2xl border z-50">
        
        <!-- 헤더 -->
        <div class="p-4 border-b flex items-center justify-between">
          <h3 class="font-bold">알림</h3>
          <button v-if="unreadCount > 0"
                  @click="markAllAsRead" 
                  class="text-sm text-blue-600 hover:underline">
            모두 읽음
          </button>
        </div>
        
        <!-- 알림 목록 -->
        <div class="max-h-96 overflow-y-auto">
          <div v-if="notifications.length === 0" 
               class="p-8 text-center text-gray-500">
            <span class="text-4xl mb-2">📭</span>
            <p>알림이 없습니다</p>
          </div>
          
          <div v-for="notification in notifications" 
               :key="notification.id"
               @click="handleNotificationClick(notification)"
               class="notification-item p-4 border-b hover:bg-gray-50 cursor-pointer transition"
               :class="{ 'bg-blue-50': !notification.is_read }">
            
            <div class="flex items-start gap-3">
              <!-- 우선순위 아이콘 -->
              <span class="text-2xl flex-shrink-0">
                {{ priorityIcon(notification.priority) }}
              </span>
              
              <div class="flex-1 min-w-0">
                <div class="flex items-start justify-between mb-1">
                  <h4 class="font-medium text-sm">{{ notification.title }}</h4>
                  <span v-if="!notification.is_read" 
                        class="w-2 h-2 bg-blue-600 rounded-full flex-shrink-0 ml-2 mt-1">
                  </span>
                </div>
                
                <p class="text-sm text-gray-600 line-clamp-2">
                  {{ notification.message }}
                </p>
                
                <div class="flex items-center justify-between mt-2">
                  <span class="text-xs text-gray-500">
                    {{ formatTimeAgo(notification.created_at) }}
                  </span>
                  
                  <button v-if="notification.action_url"
                          class="text-xs text-blue-600 hover:underline">
                    {{ notification.action_text || '보기' }} →
                  </button>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- 푸터 -->
        <div class="p-3 border-t text-center">
          <Link :href="route('admin.notifications.index')" 
                class="text-sm text-blue-600 hover:underline">
            모든 알림 보기
          </Link>
        </div>
      </div>
    </Transition>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import axios from 'axios';

const showDropdown = ref(false);
const notifications = ref([]);
const unreadCount = ref(0);

let pollingInterval = null;

onMounted(() => {
  loadNotifications();
  
  // 30초마다 알림 갱신
  pollingInterval = setInterval(loadNotifications, 30000);
  
  // 클릭 외부 클릭 감지
  document.addEventListener('click', handleClickOutside);
});

onUnmounted(() => {
  if (pollingInterval) {
    clearInterval(pollingInterval);
  }
  document.removeEventListener('click', handleClickOutside);
});

const loadNotifications = async () => {
  try {
    const response = await axios.get('/api/admin/notifications?limit=10');
    notifications.value = response.data.notifications;
    unreadCount.value = response.data.unread_count;
  } catch (error) {
    console.error('알림 로드 실패:', error);
  }
};

const toggleDropdown = () => {
  showDropdown.value = !showDropdown.value;
};

const handleClickOutside = (event) => {
  const bellElement = event.target.closest('.notification-bell');
  if (!bellElement && showDropdown.value) {
    showDropdown.value = false;
  }
};

const handleNotificationClick = async (notification) => {
  // 읽음 처리
  if (!notification.is_read) {
    await axios.post(`/api/admin/notifications/${notification.id}/read`);
    notification.is_read = true;
    unreadCount.value--;
  }
  
  // 액션 URL로 이동
  if (notification.action_url) {
    router.visit(notification.action_url);
  }
  
  showDropdown.value = false;
};

const markAllAsRead = async () => {
  try {
    await axios.post('/api/admin/notifications/mark-all-read');
    notifications.value.forEach(n => n.is_read = true);
    unreadCount.value = 0;
  } catch (error) {
    alert('오류가 발생했습니다.');
  }
};

const priorityIcon = (priority) => {
  const icons = {
    high: '🔴',
    medium: '🟡',
    low: '🟢'
  };
  return icons[priority] || '🔵';
};

const formatTimeAgo = (dateString) => {
  const date = new Date(dateString);
  const now = new Date();
  const diffInSeconds = Math.floor((now - date) / 1000);
  
  if (diffInSeconds < 60) return '방금 전';
  if (diffInSeconds < 3600) return `${Math.floor(diffInSeconds / 60)}분 전`;
  if (diffInSeconds < 86400) return `${Math.floor(diffInSeconds / 3600)}시간 전`;
  if (diffInSeconds < 604800) return `${Math.floor(diffInSeconds / 86400)}일 전`;
  return date.toLocaleDateString('ko-KR');
};
</script>

<style scoped>
.dropdown-enter-active,
.dropdown-leave-active {
  transition: all 0.2s ease;
}

.dropdown-enter-from,
.dropdown-leave-to {
  opacity: 0;
  transform: translateY(-10px);
}

.line-clamp-2 {
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}
</style>
```

### 3.6 이메일 템플릿

```php
<?php
// app/Mail/AdminNotificationMail.php

namespace App\Mail;

use App\Models\Notification;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminNotificationMail extends Mailable
{
    use Queueable, SerializesModels;
    
    public Notification $notification;
    
    public function __construct(Notification $notification)
    {
        $this->notification = $notification;
    }
    
    public function build()
    {
                    ->markdown('emails.admin-notification');
    }
}
```

```blade
{{-- resources/views/emails/admin-notification.blade.php --}}
@component('mail::message')
# {{ $notification->title }}

{{ $notification->message }}

@if($notification->action_url)
@component('mail::button', ['url' => $notification->action_url])
{{ $notification->action_text ?? '확인하기' }}
@endcomponent
@endif

---


**알림 설정 변경**: [관리자 설정]({{ route('admin.settings.notifications') }})에서 이메일 알림을 끄거나 켤 수 있습니다.

감사합니다,<br>
{{ config('app.name') }}
@endcomponent
```

---

## 4. 고정 메뉴 보호 시스템

### 4.1 개요

**목적**: 법인 필수 메뉴가 실수로 삭제되는 것을 방지

**보호 대상 메뉴**:
- 법인 소개
- 공시/투명경영
- 후원하기
- (기타 법인이 지정한 필수 메뉴)

### 4.2 데이터베이스 수정

```sql
-- menus 테이블에 필드 추가
ALTER TABLE menus ADD COLUMN is_protected BOOLEAN DEFAULT FALSE COMMENT '필수 메뉴 보호 여부';
ALTER TABLE menus ADD COLUMN protection_reason VARCHAR(255) COMMENT '보호 사유';
ALTER TABLE menus ADD COLUMN protected_by BIGINT UNSIGNED NULL COMMENT '보호 설정자';
ALTER TABLE menus ADD FOREIGN KEY (protected_by) REFERENCES users(id);

-- 인덱스 추가
ALTER TABLE menus ADD INDEX idx_protected (is_protected, is_active);
```

### 4.3 보호된 메뉴 설정 Seeder

```php
<?php
// database/seeders/ProtectedMenusSeeder.php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class ProtectedMenusSeeder extends Seeder
{
    public function run()
    {
        $protectedMenus = [
            [
                'location' => 'header',
                'label' => '법인 소개',
                'url' => '/about',
                'is_protected' => true,
                'protection_reason' => '법인 필수 정보 제공',
                'display_order' => 1
            ],
            [
                'location' => 'header',
                'label' => '공시/투명경영',
                'url' => '/disclosure',
                'is_protected' => true,
                'protection_reason' => '공익법인 법적 의무',
                'display_order' => 2
            ],
            [
                'location' => 'header',
                'label' => '후원하기',
                'url' => '/support',
                'is_protected' => true,
                'protection_reason' => '기부금 모집 필수',
                'display_order' => 3
            ],
            [
                'location' => 'footer',
                'label' => '개인정보처리방침',
                'url' => '/privacy',
                'is_protected' => true,
                'protection_reason' => '법적 의무 페이지',
                'display_order' => 1
            ]
        ];
        
        foreach ($protectedMenus as $menu) {
            Menu::create($menu);
        }
    }
}
```

### 4.4 메뉴 관리 UI (보호 표시)

```vue
<!-- resources/js/Pages/Admin/Menus/Index.vue -->
<template>
  <AdminLayout title="메뉴 관리">
    <div class="p-6">
      <div class="mb-6 flex items-center justify-between">
        <h1 class="text-3xl font-bold">메뉴 관리</h1>
        <button @click="showAddModal = true" class="btn-primary">
          + 새 메뉴 추가
        </button>
      </div>
      
      <!-- 메뉴 위치 탭 -->
      <div class="flex gap-2 mb-6">
        <button v-for="location in locations" 
                :key="location.key"
                @click="selectedLocation = location.key"
                class="px-4 py-2 rounded-lg font-medium transition"
                :class="selectedLocation === location.key 
                  ? 'bg-blue-600 text-white' 
                  : 'bg-gray-200 text-gray-700 hover:bg-gray-300'">
          {{ location.label }}
        </button>
      </div>
      
      <div class="bg-white rounded-lg shadow overflow-hidden">
        <Draggable 
          v-model="currentMenus" 
          item-key="id"
          handle=".drag-handle"
          @end="updateOrder">
          <template #item="{element: menu}">
            <div class="menu-item border-b p-4 hover:bg-gray-50 transition"
                 :class="{ 'bg-yellow-50': menu.is_protected }">
              
              <div class="flex items-center gap-4">
                <div v-if="!menu.is_protected" 
                     class="drag-handle cursor-move text-gray-400 hover:text-gray-600">
                  ⋮⋮
                </div>
                <div v-else class="w-6 flex items-center justify-center">
                  🔒
                </div>
                
                <!-- 메뉴 정보 -->
                <div class="flex-1">
                  <div class="flex items-center gap-2 mb-1">
                    <h3 class="font-medium">{{ menu.label }}</h3>
                    
                    <!-- 보호 뱃지 -->
                    <span v-if="menu.is_protected" 
                          class="px-2 py-1 bg-red-100 text-red-800 text-xs rounded">
                      🔒 필수 메뉴
                    </span>
                    
                    <!-- 비활성 뱃지 -->
                    <span v-if="!menu.is_active" 
                          class="px-2 py-1 bg-gray-100 text-gray-600 text-xs rounded">
                      숨김
                    </span>
                  </div>
                  
                  <p class="text-sm text-gray-600">{{ menu.url }}</p>
                  
                  <!-- 보호 사유 표시 -->
                  <p v-if="menu.is_protected && menu.protection_reason" 
                     class="text-xs text-red-600 mt-1">
                    📌 {{ menu.protection_reason }}
                  </p>
                </div>
                
                <!-- 액션 버튼 -->
                <div class="flex gap-2">
                  <button @click="editMenu(menu)" 
                          class="px-3 py-1 bg-blue-500 text-white rounded hover:bg-blue-600 text-sm">
                  </button>
                  
                  <!-- 보호된 메뉴는 삭제 불가 -->
                  <button v-if="menu.is_protected"
                          disabled
                          class="px-3 py-1 bg-gray-300 text-gray-500 rounded cursor-not-allowed text-sm"
                          title="필수 메뉴는 삭제할 수 없습니다">
                    🗑️ 삭제
                  </button>
                  
                  <button v-else
                          @click="deleteMenu(menu)" 
                          class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 text-sm">
                    🗑️ 삭제
                  </button>
                </div>
              </div>
            </div>
          </template>
        </Draggable>
      </div>
      
      <!-- 보호 메뉴 안내 -->
      <div class="mt-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
        <p class="text-sm text-yellow-800">
          💡 <strong>필수 메뉴 보호</strong><br>
          🔒 표시된 메뉴는 법인 필수 메뉴로, 삭제하거나 순서를 변경할 수 없습니다.<br>
          이는 법적 의무사항 및 필수 정보 제공을 위한 것입니다.<br>
          메뉴 내용 수정은 가능하나, 링크 URL 변경 시 주의하세요.
        </p>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import Draggable from 'vuedraggable';
import AdminLayout from '@/Layouts/AdminLayout.vue';

const props = defineProps({
  menus: Array
});

const locations = [
  { key: 'header', label: '헤더 메뉴' },
  { key: 'footer', label: '푸터 메뉴' }
];

const selectedLocation = ref('header');
const showAddModal = ref(false);

const currentMenus = computed({
  get: () => props.menus.filter(m => m.location === selectedLocation.value),
  set: (value) => {
  }
});

const editMenu = (menu) => {
  router.visit(route('admin.menus.edit', menu.id));
};

const deleteMenu = (menu) => {
  if (menu.is_protected) {
    alert('🔒 이 메뉴는 법인 필수 메뉴로 삭제할 수 없습니다.\n\n사유: ' + menu.protection_reason);
    return;
  }
  
  if (confirm(`'${menu.label}' 메뉴를 삭제하시겠습니까?`)) {
    router.delete(route('admin.menus.destroy', menu.id));
  }
};

const updateOrder = () => {
  // 순서 변경 저장
  const order = currentMenus.value.map((menu, index) => ({
    id: menu.id,
    display_order: index
  }));
  
  router.post(route('admin.menus.update-order'), { order });
};
</script>
```

### 4.5 백엔드 보호 로직

```php
<?php
// app/Http/Controllers/Admin/MenuController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    /**
     * 메뉴 삭제 (보호 체크)
     */
    public function destroy(int $id)
    {
        $menu = Menu::findOrFail($id);
        
        // 보호된 메뉴 체크
        if ($menu->is_protected) {
            return response()->json([
                'success' => false,
                'message' => '이 메뉴는 법인 필수 메뉴로 삭제할 수 없습니다.',
                'reason' => $menu->protection_reason
            ], 403);
        }
        
        // 하위 메뉴도 함께 삭제 (CASCADE)
        $menu->delete();
        
        return response()->json([
            'success' => true,
            'message' => '메뉴가 삭제되었습니다.'
        ]);
    }
    
    /**
     * 메뉴 순서 변경 (보호된 메뉴는 건너뜀)
     */
    public function updateOrder(Request $request)
    {
        $order = $request->input('order');
        
        foreach ($order as $item) {
            $menu = Menu::find($item['id']);
            
            // 보호된 메뉴는 순서 변경 불가
            if ($menu && !$menu->is_protected) {
                $menu->update(['display_order' => $item['display_order']]);
            }
        }
        
        return response()->json([
            'success' => true,
            'message' => '메뉴 순서가 업데이트되었습니다.'
        ]);
    }
    
    /**
     * 메뉴 보호 설정 (최고관리자만)
     */
    public function protect(Request $request, int $id)
    {
        // 최고관리자 권한 체크
        if (!auth()->user()->hasRole('super_admin')) {
            abort(403, '최고관리자만 메뉴 보호를 설정할 수 있습니다.');
        }
        
        $validated = $request->validate([
            'is_protected' => 'required|boolean',
            'protection_reason' => 'required_if:is_protected,true|string|max:255'
        ]);
        
        $menu = Menu::findOrFail($id);
        
        $menu->update([
            'is_protected' => $validated['is_protected'],
            'protection_reason' => $validated['protection_reason'] ?? null,
            'protected_by' => $validated['is_protected'] ? auth()->id() : null
        ]);
        
        return response()->json([
            'success' => true,
            'message' => $validated['is_protected'] 
                ? '메뉴가 보호되었습니다.' 
                : '메뉴 보호가 해제되었습니다.'
        ]);
    }
}
```

---

## 5. 통합 구현 가이드

### 5.1 개발 우선순위

```
Week 5.5 (추가 0.5주): v2.1 기능 구현

Day 1-2: 임시 미리보기 URL 시스템
├── 데이터베이스 마이그레이션
├── PreviewTokenService 구현
├── 컨트롤러 & 라우트
├── 프론트엔드 모달
└── 테스트 (토큰 생성/검증/만료)

Day 3-4: 관리자 알림 시스템
├── 데이터베이스 마이그레이션
├── NotificationService 구현
├── 이메일 템플릿
└── 기존 기능에 알림 연동

Day 5: 고정 메뉴 보호 시스템
├── 데이터베이스 수정
├── 보호 로직 구현
├── UI 수정 (보호 표시)
└── Seeder 작성

총 소요 시간: 약 2.5일 (0.5주)
```

### 5.2 마이그레이션 순서

```bash
# 1. 미리보기 토큰 테이블
php artisan make:migration create_preview_tokens_table
php artisan make:migration create_preview_access_logs_table

# 2. 알림 테이블
php artisan make:migration create_notifications_table
php artisan make:migration create_notification_preferences_table

# 3. 메뉴 보호 필드 추가
php artisan make:migration add_protection_fields_to_menus_table

# 실행
php artisan migrate
```

### 5.3 Seeder 실행

```bash
# 보호된 메뉴 초기 데이터
php artisan db:seed --class=ProtectedMenusSeeder

# 알림 설정 기본값
php artisan db:seed --class=NotificationPreferencesSeeder
```

### 5.4 Cron 작업 추가

```php
<?php
// app/Console/Kernel.php

protected function schedule(Schedule $schedule)
{
    // 기존 스케줄...
    
    // v2.1 추가 작업
    
    // 1. 만료된 미리보기 토큰 정리 (매시간)
    $schedule->call(function () {
        app(PreviewTokenService::class)->cleanupExpiredTokens();
    })->hourly();
    
    // 2. 배너/행사 만료 예정 알림 (매일 오전 9시)
    $schedule->call(function () {
        $service = app(NotificationService::class);
        
        // 3일 후 만료 예정인 배너 알림
        $banners = \App\Models\Banner::where('is_active', true)
            ->whereBetween('display_end_at', [
                now()->addDays(3),
                now()->addDays(3)->endOfDay()
            ])
            ->get();
        
        foreach ($banners as $banner) {
            $service->notifyExpiringSoon('banner', $banner->id, $banner->title, 3);
        }
    })->dailyAt('09:00');
    
    // 3. 권한 만료 예정 알림 (매일 오전 10시)
    $schedule->call(function () {
        $service = app(NotificationService::class);
        
        $expiringRoles = \App\Models\UserRole::whereNotNull('expires_at')
            ->whereBetween('expires_at', [
                now()->addDay(),
                now()->addDay()->endOfDay()
            ])
            ->with(['user', 'role'])
            ->get();
        
        foreach ($expiringRoles as $userRole) {
            $service->notifyPermissionExpiring(
                $userRole->user_id,
                $userRole->role->display_name,
                $userRole->expires_at
            );
        }
    })->dailyAt('10:00');
}
```

### 5.5 라우트 통합

```php
<?php
// routes/web.php

// 공개 미리보기 (v2.1)
Route::get('/preview/{resourceType}/{resourceId}', [PreviewController::class, 'show'])
    ->name('preview.show');

// 관리자 전용
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function() {
    
    // 미리보기 토큰 (v2.1)
    Route::post('/preview-tokens', [PreviewTokenController::class, 'create']);
    Route::get('/preview-tokens', [PreviewTokenController::class, 'index']);
    Route::delete('/preview-tokens/{id}', [PreviewTokenController::class, 'revoke']);
    
    // 알림 (v2.1)
    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    
    // 메뉴 보호 (v2.1)
    Route::post('/menus/{id}/protect', [MenuController::class, 'protect'])
        ->middleware('role:super_admin');
    
});

// API (AJAX용)
Route::middleware(['auth:sanctum', 'admin'])->prefix('api/admin')->group(function() {
    
    // 알림 API (실시간)
    Route::get('/notifications', [NotificationController::class, 'apiList']);
    Route::post('/notifications/{id}/read', [NotificationController::class, 'apiMarkAsRead']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'apiMarkAllAsRead']);
    
});
```

### 5.6 테스트 체크리스트

```
□ 미리보기 URL 시스템
  □ 토큰 생성 (평문/해시 분리)
  □ 토큰 검증 (만료/조회수 체크)
  □ 접근 로그 기록
  □ 수동 취소
  □ Cron 정리 작업
  
□ 알림 시스템
  □ 검토 요청 알림 발송
  □ 만료 예정 알림 (3일 전)
  □ 권한 만료 알림 (1일 전)
  □ 이메일 발송 (사용자 설정 확인)
  □ 알림 읽음 처리
  □ 읽지 않은 개수 표시
  
□ 고정 메뉴 보호
  □ 보호된 메뉴 삭제 시도 → 거부
  □ 보호된 메뉴 순서 변경 시도 → 무시
  □ 보호 설정/해제 (최고관리자만)
  □ UI 보호 표시 (🔒 뱃지)
```

---

## 🎉 v2.1 설계 완료!

---

## 📊 최종 요약

### ✅ v2.1 추가 기능

1. **임시 미리보기 URL 시스템**
   - ✅ 토큰 기반 안전한 공유
   - ✅ 24시간 자동 만료
   - ✅ 조회수 제한 옵션
   - ✅ 접근 로그 추적

2. **관리자 알림 시스템**
   - ✅ 6가지 알림 유형
   - ✅ 실시간 대시보드 알림
   - ✅ 이메일 알림 (선택)
   - ✅ 알림 읽음 처리

3. **고정 메뉴 보호 시스템**
   - ✅ 법인 필수 메뉴 잠금
   - ✅ 삭제 불가 처리
   - ✅ UI 보호 표시
   - ✅ 최고관리자 보호 설정

---

### 📁 파일 정보

```
크기:   약 85KB
줄 수:  약 2,800줄
경로:   /mnt/d/projects/claude/개발문서자료/
```

---

### 🎯 다음 단계

1. **v2.0 설계서와 함께 검토**
2. **v2.1 기능 개발 (Week 5.5 추가)**
3. **통합 테스트**
4. **프로덕션 배포**

---

**v2.1 추가 기능 설계 완료! 🎊**

추가 수정 사항이나 질문이 있으시면 말씀해주세요! 😊