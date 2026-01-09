# 정책 소스 수정 폼 AJAX 처리 수정

## 🐛 문제

https://kaiba.kiam.kr/admin/policy-sources/32/edit 에서 수정 버튼 클릭 시:

**증상**:
- 사용자 친화적인 메시지 없이 화면에 JSON이 그대로 표시됨
- 페이지가 JSON 응답 페이지로 이동됨

**표시되는 내용**:
```json
{
    "success": true,
    "message": "정책 소스가 수정되었습니다"
}
```

## 🔍 원인

수정 폼이 **일반 HTML 폼 제출** 방식을 사용하여:
1. 폼이 POST로 제출됨
2. 컨트롤러가 JSON 응답을 반환
3. 브라우저가 JSON을 새 페이지로 표시
4. 사용자가 원시 JSON 데이터를 보게 됨

## ✅ 해결

폼 제출을 **AJAX 방식**으로 변경:

### 변경 사항

#### Before (일반 폼 제출):
```javascript
document.getElementById('sourceForm').addEventListener('submit', function(e) {
    // 키워드 처리만 하고 폼을 그대로 제출
    const keywordsArray = ...;
    const keywordsInput = document.createElement('input');
    keywordsInput.type = 'hidden';
    keywordsInput.name = 'keywords';
    keywordsInput.value = JSON.stringify(keywordsArray);
    this.appendChild(keywordsInput);
    // 폼이 기본 방식으로 제출됨 → JSON 페이지로 이동
});
```

#### After (AJAX 제출):
```javascript
document.getElementById('sourceForm').addEventListener('submit', function(e) {
    e.preventDefault(); // 기본 폼 제출 막기
    
    // FormData 수집
    const formData = new FormData(this);
    formData.set('keywords', JSON.stringify(keywordsArray));
    
    // 제출 버튼 비활성화 및 로딩 표시
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> 처리중...';
    
    // AJAX로 제출
    fetch(this.action, {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            alert(data.message); // 사용자 친화적인 알림
            window.location.href = '/admin/policy-sources'; // 목록으로 이동
        } else {
            alert('오류: ' + data.message);
        }
    })
    .catch(err => {
        alert('오류가 발생했습니다.');
    });
});
```

## 🎨 사용자 경험 개선

### 1. 로딩 상태 표시
- 제출 버튼 비활성화
- 버튼 텍스트: "수정" → "⏳ 처리중..."
- 중복 제출 방지

### 2. 성공 처리
```
✅ Alert: "정책 소스가 수정되었습니다"
→ 자동으로 목록 페이지로 이동
```

### 3. 에러 처리
```
❌ Alert: "오류: [에러 메시지]"
→ 폼에 머물러서 재시도 가능
```

## 📦 Git 정보

**커밋**: `bdc60765`

**커밋 메시지**:
```
fix(admin): Change policy source edit form submission to AJAX

- Prevent default form submission to avoid raw JSON display
- Show user-friendly alert message on success
- Redirect to policy sources list page after successful update
- Disable submit button during processing with loading indicator
- Handle errors gracefully with alert messages
```

**브랜치**: `genspark_ai_developer`

**푸시 완료**: ✅

**저장소**: https://github.com/onlyonemain/openserver

## 🚀 배포 방법

프로덕션 서버에서:

```bash
cd /path/to/kaibiz
git pull origin genspark_ai_developer
sudo systemctl restart httpd
```

## ✅ 배포 후 테스트

### 시나리오 1: 정상 수정
1. https://kaiba.kiam.kr/admin/policy-sources/32/edit 접속
2. 정책 리스트 URL 수정
3. "수정" 버튼 클릭
4. ✅ 버튼이 "⏳ 처리중..."으로 변경됨
5. ✅ Alert 팝업: "정책 소스가 수정되었습니다"
6. ✅ 확인 클릭 시 `/admin/policy-sources` 목록으로 자동 이동
7. ✅ 수정된 내용이 목록에 반영됨

### 시나리오 2: 필수 필드 누락 (검증 실패)
1. 이름 또는 정책 리스트 URL을 비움
2. "수정" 버튼 클릭
3. ✅ Alert: "오류: 이름과 정책 리스트 URL은 필수입니다"
4. ✅ 폼에 머물러서 수정 가능

### 시나리오 3: JSON 형식 오류
1. "기타 설정 (JSON)" 필드에 잘못된 JSON 입력
2. "수정" 버튼 클릭
3. ✅ Alert: "기타 설정의 JSON 형식이 올바르지 않습니다."
4. ✅ 폼 제출이 중단됨

## 📊 변경 전/후 비교

| 항목 | 변경 전 | 변경 후 |
|------|---------|---------|
| 폼 제출 방식 | ❌ 일반 HTML 제출 | ✅ AJAX 제출 |
| 성공 시 표시 | ❌ 원시 JSON | ✅ Alert 메시지 |
| 페이지 이동 | ❌ JSON 페이지로 | ✅ 목록으로 자동 이동 |
| 로딩 상태 | ❌ 없음 | ✅ "처리중..." 표시 |
| 버튼 중복 클릭 | ❌ 가능 | ✅ 방지됨 |
| 에러 표시 | ❌ JSON 표시 | ✅ Alert 메시지 |

## 🎯 개선된 점

### 사용자 경험 (UX)
- ✅ 직관적인 피드백
- ✅ 로딩 상태 명확
- ✅ 자동 페이지 이동
- ✅ 에러 메시지 이해하기 쉬움

### 기술적 개선
- ✅ AJAX로 비동기 처리
- ✅ FormData API 활용
- ✅ Promise 기반 에러 핸들링
- ✅ 중복 제출 방지

### 안정성
- ✅ JSON 검증
- ✅ 에러 상황 대응
- ✅ 네트워크 오류 처리

## 📝 관련 파일

**수정된 파일**:
- `app/Views/Pages/Admin/policy_source_edit.php` - AJAX 폼 제출 로직 추가

**관련 파일** (변경 없음):
- `app/Controllers/AdminController.php` - `policySourceUpdate()` 메서드
- `public/index.php` - 라우트 정의

## 🔗 관련 문서

- `UPDATE_SUMMARY.md` - 전체 수정사항 요약
- `HOTFIX_POLICY_LIST_URL.md` - policy_list_url 필드 추가
- `DEPLOY.md` - 배포 가이드

---

**작성일**: 2026-01-09  
**작성자**: AI Assistant (Genspark)  
**커밋**: bdc60765  
**상태**: ✅ 완료 및 푸시됨  
**우선순위**: 🔴 High (UX 개선)
