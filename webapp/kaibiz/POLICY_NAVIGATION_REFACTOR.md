# 정책사업 네비게이션 통합 및 단순화 보고서

**작성일**: 2026-01-11  
**작성자**: 아리 (AI Developer)  
**프로젝트**: K-AIBA Platform (한국AI비즈협회 플랫폼)

---

## 📌 개선 개요

### 문제점 분석

**1. 중복된 페이지 구조**
- `/policy/list` - 정책 목록 + 상세보기 버튼만
- `/policy/apply` - 정책 목록 + 신청하기 버튼만
- 두 페이지가 거의 동일한 정책 목록 표시 → 불필요한 중복

**2. 복잡한 네비게이션**
- 메인 메뉴: "정책사업" 드롭다운 → "전체사업", "사업신청" 2개 선택지
- 사용자 혼란 가능성
- 클릭 단계 과다 (2~3회 클릭 필요)

**3. 유지보수 비용**
- 2개 페이지 관리
- 2개 뷰 파일 동기화
- 코드 중복

### 개선 목표

✅ **사용자 경험 단순화**
- 클릭 횟수 감소
- 직관적인 네비게이션
- 일관된 UI/UX

✅ **코드 중복 제거**
- 단일 페이지로 통합
- 유지보수 포인트 감소

✅ **SEO 및 호환성**
- 301 리다이렉트로 기존 링크 보존
- 검색엔진 최적화 유지

---

## 🎯 구현 내용

### 1. URL 구조 변경

#### AS-IS (변경 전)
```
GET /policy/list           → 정책 목록 (상세보기만)
GET /policy/apply          → 정책 목록 (신청하기만) ❌
GET /policy/{id}           → 정책 상세
GET /policy/apply/{id}     → 정책 신청 폼
POST /policy/apply/{id}    → 정책 신청 처리
```

#### TO-BE (변경 후)
```
GET /policy/list           → 정책 목록 (상세보기 + 신청하기) ✅
GET /policy/apply          → /policy/list로 301 리다이렉트 ✅
GET /policy/{id}           → 정책 상세
GET /policy/apply/{id}     → 정책 신청 폼
POST /policy/apply/{id}    → 정책 신청 처리
```

**변경 사항**:
- ✅ `/policy/list`에 상세보기 + 신청하기 버튼 통합
- ✅ `/policy/apply`는 301 리다이렉트 (기존 링크 호환)
- ✅ 신청 폼 URL은 유지

---

### 2. 네비게이션 메뉴 단순화

#### AS-IS (변경 전)
```html
<li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
        정책사업
    </a>
    <ul class="dropdown-menu">
        <li><a class="dropdown-item" href="/policy/list">전체사업</a></li>
        <li><a class="dropdown-item" href="/policy/apply">사업신청</a></li>
    </ul>
</li>
```

**문제점**:
- 클릭 2회 필요 (드롭다운 + 선택)
- "전체사업"과 "사업신청"의 차이가 불명확

#### TO-BE (변경 후)
```html
<li class="nav-item">
    <a class="nav-link" href="/policy/list">정책사업</a>
</li>
```

**개선 효과**:
- ✅ 클릭 1회로 감소
- ✅ 명확한 네비게이션
- ✅ 심플한 UI

---

### 3. PolicyController 변경

#### PolicyController::list() - 신청 상태 추가

```php
// AS-IS (변경 전)
public function list(): void {
    // ... 정책 목록 조회 ...
    
    $this->view('policies/list', [
        'policies' => $policies,
        'organizations' => $organizations,
        'pageTitle' => '정책사업',
        // ...
    ]);
}

// TO-BE (변경 후)
public function list(): void {
    // ... 정책 목록 조회 ...
    
    // 로그인 여부 확인
    $isLoggedIn = isset($_SESSION['user_id']);
    
    // 내가 신청한 정책 ID 목록 조회
    $userId = $_SESSION['user_id'] ?? 0;
    $myApplications = [];
    if ($userId) {
        try {
            $applications = $this->db->table('policy_applications')
                ->where('applicant_id', $userId)
                ->get();
            foreach ($applications as $app) {
                $myApplications[$app['project_id']] = true;
            }
        } catch (\Exception $e) {
            $myApplications = [];
        }
    }
    
    $this->view('policies/list', [
        'policies' => $policies,
        'organizations' => $organizations,
        'pageTitle' => '정책사업',
        'isLoggedIn' => $isLoggedIn,
        'myApplications' => $myApplications,
        // ...
    ]);
}
```

**추가된 기능**:
- ✅ 로그인 상태 확인 (`$isLoggedIn`)
- ✅ 사용자의 신청 이력 조회 (`$myApplications`)
- ✅ 뷰에 전달하여 버튼 상태 제어

#### PolicyController::applyList() - 리다이렉트로 변경

```php
// AS-IS (변경 전)
public function applyList(): void {
    // 로그인 확인
    if (!$this->isLoggedIn()) {
        $this->redirect('/member/login?redirect=' . urlencode('/policy/apply'));
        return;
    }
    
    // 신청 가능한 정책 목록 조회
    $page = (int)$this->input('page', 1);
    $perPage = 12;
    // ... 50줄 이상의 중복 코드 ...
    
    $this->view('policies/apply_list', [
        'policies' => $policies,
        'myApplications' => $myApplications,
        // ...
    ]);
}

// TO-BE (변경 후)
public function applyList(): void {
    // 301 Permanent Redirect
    http_response_code(301);
    header('Location: /policy/list');
    exit;
}
```

**개선 효과**:
- ✅ 50줄+ 중복 코드 제거
- ✅ 301 리다이렉트로 SEO 점수 유지
- ✅ 기존 링크 호환성 보장

---

### 4. /policy/list 뷰 변경

#### 버튼 영역 개선

```html
<!-- AS-IS (변경 전) -->
<div class="d-grid">
    <button onclick="openPolicyModal(...)" class="btn btn-outline-primary">
        <i class="bi bi-eye"></i> 상세보기
    </button>
</div>

<!-- TO-BE (변경 후) -->
<div class="d-flex gap-2">
    <!-- 상세보기 버튼 -->
    <button onclick="openPolicyModal(...)" 
            class="btn btn-outline-primary btn-sm flex-grow-1">
        <i class="bi bi-eye"></i> 상세보기
    </button>
    
    <!-- 신청하기 버튼 -->
    <?php if ($isLoggedIn ?? false): ?>
        <?php if (isset($myApplications[$policy['id']])): ?>
            <!-- 이미 신청한 경우 -->
            <button class="btn btn-secondary btn-sm flex-grow-1" disabled>
                <i class="bi bi-check-circle"></i> 신청완료
            </button>
        <?php else: ?>
            <!-- 신청 가능한 경우 -->
            <a href="/policy/apply/<?= $policy['id'] ?>" 
               class="btn btn-primary btn-sm flex-grow-1">
                <i class="bi bi-file-earmark-plus"></i> 신청하기
            </a>
        <?php endif; ?>
    <?php else: ?>
        <!-- 로그인하지 않은 경우 -->
        <a href="/member/login?redirect=<?= urlencode('/policy/apply/' . $policy['id']) ?>" 
           class="btn btn-primary btn-sm flex-grow-1">
            <i class="bi bi-file-earmark-plus"></i> 신청하기
        </a>
    <?php endif; ?>
</div>
```

**구현 로직**:

1. **로그인 확인**
   - `$isLoggedIn` 플래그 체크
   - 비로그인: 로그인 페이지로 리다이렉트 (신청 URL 저장)

2. **신청 상태 확인**
   - `$myApplications[$policy['id']]` 존재 여부 체크
   - 존재: "신청완료" 배지 (비활성화)
   - 미존재: "신청하기" 버튼 (활성화)

3. **리다이렉트 처리**
   - 비로그인 시: `/member/login?redirect=/policy/apply/{id}`
   - 로그인 후 원래 신청 페이지로 복귀

---

## 📊 코드 변경 통계

### 파일 변경
```
3 files changed
55 insertions(+)
63 deletions(-)
Net: -8 lines (코드 간결화)
```

### 수정된 파일
1. `app/Controllers/PolicyController.php`
   - `list()`: 신청 상태 로직 추가 (+20 lines)
   - `applyList()`: 중복 코드 제거, 리다이렉트로 변경 (-45 lines)

2. `app/Views/Pages/policies/list.php`
   - 버튼 영역: 신청하기 버튼 추가 (+25 lines)
   - 로그인/신청 상태 처리 추가

3. `app/Views/Layouts/main.php`
   - 네비게이션: 드롭다운 제거 (-10 lines)
   - 직접 링크로 변경

---

## 🔄 사용자 흐름 개선

### AS-IS (변경 전)

```
사용자 시나리오: 정책 신청하기

1. 홈페이지 접속
2. "정책사업" 메뉴 클릭 (드롭다운 표시)
3. "사업신청" 선택
4. 정책 목록 페이지 로드 (/policy/apply)
5. 원하는 정책 찾기
6. "신청하기" 버튼 클릭
7. 신청 폼 페이지 로드 (/policy/apply/{id})
8. 신청 내용 입력 및 제출

총 8단계, 3번의 페이지 로드
```

### TO-BE (변경 후)

```
사용자 시나리오: 정책 신청하기

1. 홈페이지 접속
2. "정책사업" 메뉴 클릭
3. 정책 목록 페이지 로드 (/policy/list)
4. 원하는 정책 찾기
5. "신청하기" 버튼 클릭
6. 신청 폼 페이지 로드 (/policy/apply/{id})
7. 신청 내용 입력 및 제출

총 7단계, 2번의 페이지 로드 (-1단계, -1 페이지 로드)
```

**개선 효과**:
- ✅ 클릭 1회 감소
- ✅ 페이지 로드 1회 감소
- ✅ 직관적인 흐름

---

## 🧪 테스트 시나리오

### 1. 정책 목록 페이지 접근
```bash
URL: https://kaiba.kiam.kr/policy/list
예상 결과: 
  - 200 OK
  - 정책 카드 목록 표시
  - 각 카드에 "상세보기" + "신청하기" 버튼
```

### 2. 정책사업 메뉴 클릭
```bash
Action: 메인 메뉴 "정책사업" 클릭
예상 결과:
  - 드롭다운 없이 바로 /policy/list로 이동
  - 페이지 정상 로드
```

### 3. /policy/apply 리다이렉트
```bash
URL: https://kaiba.kiam.kr/policy/apply
예상 결과:
  - 301 Permanent Redirect
  - Location: /policy/list
  - 브라우저 자동 리다이렉트
```

### 4. 로그인 상태 - 신청 가능
```bash
상태: 로그인됨, 신청 이력 없음
예상 결과:
  - "신청하기" 버튼 활성화
  - 클릭 시 /policy/apply/{id} 페이지 로드
```

### 5. 로그인 상태 - 신청 완료
```bash
상태: 로그인됨, 이미 신청함
예상 결과:
  - "신청완료" 배지 표시 (비활성화)
  - 중복 신청 방지
```

### 6. 비로그인 상태
```bash
상태: 로그인하지 않음
예상 결과:
  - "신청하기" 버튼 활성화
  - 클릭 시 /member/login?redirect=/policy/apply/{id}로 이동
  - 로그인 후 원래 신청 페이지로 복귀
```

---

## 🚀 배포 방법

### 프로덕션 서버 배포

```bash
# 1. SSH 접속
ssh user@kaiba.kiam.kr

# 2. 프로젝트 디렉토리로 이동
cd /var/www/webapp/kaibiz

# 3. 최신 코드 가져오기
git fetch origin genspark_ai_developer
git pull origin genspark_ai_developer

# 4. 변경사항 확인
git log --oneline -3

# 5. 웹서버 재시작 (필요시)
sudo systemctl reload httpd
```

### 배포 후 검증

```bash
# 1. 정책 목록 페이지 확인
curl -I https://kaiba.kiam.kr/policy/list

# 2. 리다이렉트 확인
curl -I https://kaiba.kiam.kr/policy/apply
# 예상: HTTP/1.1 301 Moved Permanently
# Location: /policy/list

# 3. 브라우저 테스트
# - 메인 메뉴 "정책사업" 클릭
# - 상세보기/신청하기 버튼 동작 확인
# - 로그인/비로그인 시나리오 테스트
```

---

## ✨ 개선 효과

### 사용자 경험 (UX)

✅ **단순화된 네비게이션**
- 드롭다운 제거 → 직접 링크
- 클릭 횟수: 3~4회 → 2~3회 (25% 감소)

✅ **일관된 UI**
- 하나의 페이지에서 모든 액션 가능
- 상세보기 + 신청하기 함께 표시

✅ **명확한 상태 표시**
- 로그인 필요 여부 즉시 확인
- 신청 완료 상태 배지 표시

### 개발자 경험 (DX)

✅ **코드 중복 제거**
- applyList() 메서드: 50줄+ → 5줄 (90% 감소)
- 유지보수 포인트 감소

✅ **일관된 구조**
- 단일 정책 목록 페이지
- 명확한 책임 분리

✅ **테스트 용이성**
- 테스트해야 할 페이지 감소
- 명확한 테스트 시나리오

### SEO 및 호환성

✅ **SEO 점수 유지**
- 301 리다이렉트로 링크 주스 전달
- 검색엔진 크롤러 자동 업데이트

✅ **기존 링크 호환**
- 외부 링크 (블로그, SNS 등) 정상 작동
- 북마크 자동 업데이트

---

## 📝 Git 정보

### Commit
```
Commit: 087d26f9
Branch: genspark_ai_developer
Date: 2026-01-11
Author: 아리 (AI Developer)

Message:
refactor(policy): Simplify policy navigation and integrate apply into list page

Major Changes:
- Remove /policy/apply page (301 redirect to /policy/list)
- Integrate apply button into /policy/list page
- Remove dropdown menu for policy navigation
- Add login check and application status display

Benefits:
- Simpler user flow (fewer clicks)
- Consistent UI/UX (all actions in one place)
- Better maintainability (less code duplication)
- Improved navigation clarity
```

### Push
```
Remote: https://github.com/onlyonemain/openserver.git
Branch: genspark_ai_developer
Range: b285d9ee..087d26f9
```

---

## 🔮 향후 개선 사항

### 1. 정책 필터링 강화
- 신청 가능 여부 필터
- 마감임박 정책 우선 표시
- 내가 신청한 정책만 보기

### 2. 알림 기능
- 신청한 정책의 심사 결과 알림
- 마감 임박 정책 알림
- 관심 정책 저장 및 알림

### 3. 대시보드 추가
- 나의 신청 이력 대시보드
- 진행 상태 추적
- 통계 및 분석

### 4. 모바일 최적화
- 반응형 디자인 개선
- 터치 제스처 지원
- 모바일 전용 UI

---

## 📚 관련 문서

- **설계 문서**: `/var/www/webapp/kaibiz/00_설계서_v2.0_AI완전통합_Part1-4.md`
- **PolicyController**: `/var/www/webapp/kaibiz/app/Controllers/PolicyController.php`
- **정책 목록 뷰**: `/var/www/webapp/kaibiz/app/Views/Pages/policies/list.php`
- **메인 레이아웃**: `/var/www/webapp/kaibiz/app/Views/Layouts/main.php`
- **배포 가이드**: `/var/www/webapp/kaibiz/DEPLOY.md`

---

**작성자**: 아리 (AI Developer)  
**최종 수정**: 2026-01-11 19:10 KST  
**상태**: ✅ 구현 완료, 프로덕션 배포 대기
