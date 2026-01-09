# 긴급 수정: 정책 리스트 URL 필드 누락 문제 해결

## 🐛 문제

사용자가 https://kaiba.kiam.kr/admin/policy-sources/32/edit 에서 수정 후 저장 시 다음 오류 발생:

```json
{
    "success": false,
    "message": "이름과 정책 리스트 URL은 필수입니다"
}
```

## 🔍 원인

수정 폼 뷰 파일 (`policy_source_edit.php`)에 `policy_list_url` 필드가 누락됨.

컨트롤러(`AdminController::policySourceUpdate`)는 이 필드를 필수로 요구하지만, 
뷰 파일에는 해당 입력 필드가 없어서 폼 제출 시 값이 전송되지 않음.

## ✅ 해결

`app/Views/Pages/Admin/policy_source_edit.php` 파일에 정책 리스트 URL 필드 추가:

```html
<!-- 정책 리스트 URL -->
<div class="col-12">
    <label class="form-label text-white">정책 리스트 URL <span class="text-danger">*</span></label>
    <input type="url" name="policy_list_url" class="form-control bg-dark text-white border-secondary" 
           value="<?= htmlspecialchars($source['policy_list_url'] ?? '') ?>" 
           placeholder="https://example.com/policies/list" required>
    <small class="text-muted">정책 목록을 수집할 실제 페이지 URL (필수)</small>
</div>
```

## 📦 Git 정보

**커밋**: `4d73fa74`
**메시지**: `fix(admin): Add missing policy_list_url field to edit form`
**브랜치**: `genspark_ai_developer`
**푸시 완료**: ✅

## 🚀 긴급 배포 방법

프로덕션 서버에서:

```bash
# 1. 프로젝트 디렉토리로 이동
cd /path/to/kaibiz

# 2. 최신 변경사항 가져오기
git pull origin genspark_ai_developer

# 3. 변경사항 확인
git log -1 --oneline

# 4. 캐시 클리어 (필요 시)
# PHP OPcache가 활성화되어 있으면 웹 서버 재시작 필요
sudo systemctl restart httpd
# 또는
sudo systemctl restart php-fpm
```

## ✅ 배포 후 즉시 테스트

1. https://kaiba.kiam.kr/admin/policy-sources/32/edit 접속
2. 폼에 **"정책 리스트 URL"** 필드가 표시되는지 확인
3. 기존 값이 자동으로 로드되는지 확인
4. URL 수정 후 저장
5. 성공 메시지 확인: `{"success": true, "message": "정책 소스가 수정되었습니다"}`

## 📋 변경 전/후 비교

### 변경 전 (문제 상황)
```
- 이름 (name) ✅
- 타입 (type) ✅
- URL (url) ✅
- 키워드 ✅
- 정책 리스트 URL ❌ (누락!)
```

### 변경 후 (수정 완료)
```
- 이름 (name) ✅
- 타입 (type) ✅
- URL (url) ✅
- 정책 리스트 URL (policy_list_url) ✅ (추가됨!)
- 키워드 ✅
```

## 🎯 영향도

- **영향 범위**: 정책 소스 수정 폼만 영향
- **우선순위**: 🔴 High (사용자가 즉시 필요한 기능)
- **테스트 필요**: 수정 폼 저장 기능
- **롤백 가능성**: Low (단순 필드 추가)

## 📝 참고

이 필드는 사용자가 실제로 수정하려고 했던 핵심 필드입니다.
정책 소스의 URL을 업데이트하여 올바른 정책 목록을 수집할 수 있도록 하는 것이 이 수정의 목적이었습니다.

---

**작성일**: 2026-01-09
**작성자**: AI Assistant (Genspark)
**긴급도**: 🔴 High
**배포 우선순위**: Immediate
