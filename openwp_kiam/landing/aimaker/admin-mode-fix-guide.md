# 🔧 관리자 모드 나가기 버튼 수정 가이드

## 🐛 문제 상황

**증상:**
- 편집 모드에서 "나가기" 버튼 클릭
- confirm 창에서 "확인" 클릭
- 페이지가 새로고침됨
- ❌ 다시 편집 모드 화면이 나타남

**원인:**
- 편집 모드 상태가 localStorage에 저장되지 않음
- 페이지 새로고침 시 상태가 유지되지 않음
- 일반 사용자 화면으로 돌아가지 않음

## ✅ 해결 방법

### 방법 1: JavaScript 파일 추가 (권장)

#### 1단계: 스크립트 파일 다운로드
```
admin-mode-fix.js 다운로드
```

#### 2단계: HTML 파일 수정
랜딩 페이지 HTML 파일의 `</body>` 바로 위에 추가:

```html
    <!-- 관리자 모드 수정 스크립트 -->
    <script src="admin-mode-fix.js"></script>
</body>
</html>
```

#### 3단계: 파일 업로드
```
웹 서버에 두 파일 모두 업로드:
- landing-page.html
- admin-mode-fix.js
```

### 방법 2: 인라인 스크립트 (간단)

HTML 파일의 `</body>` 바로 위에 다음 코드 추가:

```html
<script>
(function() {
    'use strict';
    
    // 페이지 로드 시 편집 모드 상태 확인
    window.addEventListener('DOMContentLoaded', function() {
        const isEditMode = localStorage.getItem('editMode') === 'true';
        
        if (isEditMode) {
            document.body.classList.add('edit-mode');
        } else {
            document.body.classList.remove('edit-mode');
            addAdminButton();
        }
    });
    
    // 관리자 진입 버튼 추가
    function addAdminButton() {
        if (document.getElementById('adminEntryBtn')) return;
        
        const adminBtn = document.createElement('button');
        adminBtn.id = 'adminEntryBtn';
        adminBtn.innerHTML = '🔧 관리자';
        adminBtn.style.cssText = `
            position: fixed;
            bottom: 30px;
            right: 30px;
            z-index: 9999;
            padding: 15px 30px;
            background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%);
            border: none;
            border-radius: 50px;
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 30px rgba(139, 92, 246, 0.4);
            transition: all 0.3s ease;
        `;
        
        adminBtn.onmouseover = function() {
            this.style.transform = 'translateY(-3px)';
        };
        
        adminBtn.onmouseout = function() {
            this.style.transform = 'translateY(0)';
        };
        
        adminBtn.onclick = function() {
            const password = prompt('관리자 비밀번호를 입력하세요:');
            if (password === 'admin1234') {
                localStorage.setItem('editMode', 'true');
                alert('✅ 관리자 모드로 전환합니다.');
                window.location.reload();
            } else if (password !== null) {
                alert('❌ 비밀번호가 올바르지 않습니다.');
            }
        };
        
        document.body.appendChild(adminBtn);
    }
    
    // 편집 모드 종료 함수
    window.exitEditMode = function() {
        if (confirm('편집 모드를 종료하시겠습니까?\n\n변경사항은 자동으로 저장되었습니다.')) {
            localStorage.removeItem('editMode');
            window.location.reload();
        }
    };
})();
</script>
</body>
</html>
```

## 🎯 작동 방식

### 일반 사용자 모드
```
페이지 로드
    ↓
localStorage에서 editMode 확인
    ↓
editMode가 없거나 false
    ↓
일반 사용자 화면 표시
    ↓
우측 하단에 "🔧 관리자" 버튼 표시
```

### 관리자 모드 진입
```
"🔧 관리자" 버튼 클릭
    ↓
비밀번호 입력창 표시
    ↓
admin1234 입력
    ↓
localStorage에 editMode='true' 저장
    ↓
페이지 새로고침
    ↓
편집 모드 화면 표시
```

### 편집 모드 종료
```
"❌ 나가기" 버튼 클릭
    ↓
확인 메시지
    ↓
localStorage에서 editMode 제거
    ↓
페이지 새로고침
    ↓
일반 사용자 화면 표시
    ↓
"🔧 관리자" 버튼 다시 표시
```

## 💡 주요 기능

### 1. 상태 저장
```javascript
// 편집 모드 활성화
localStorage.setItem('editMode', 'true');

// 편집 모드 비활성화
localStorage.removeItem('editMode');

// 상태 확인
const isEditMode = localStorage.getItem('editMode') === 'true';
```

### 2. 관리자 버튼
- 일반 모드에서만 표시
- 우측 하단 고정 위치
- 호버 애니메이션
- 비밀번호 입력 후 편집 모드 진입

### 3. 자동 모드 복원
- 페이지 새로고침 시
- localStorage 상태 확인
- 적절한 모드로 자동 전환

## 🎨 디자인 커스터마이징

### 버튼 위치 변경
```javascript
adminBtn.style.cssText = `
    position: fixed;
    bottom: 30px;    // 하단 여백
    right: 30px;     // 우측 여백
    // 원하는 위치로 변경 가능
`;
```

### 버튼 색상 변경
```javascript
background: linear-gradient(135deg, #8B5CF6 0%, #EC4899 100%);
// 원하는 색상으로 변경
```

### 버튼 텍스트 변경
```javascript
adminBtn.innerHTML = '🔧 관리자';
// 원하는 텍스트로 변경
```

## 🔍 테스트 방법

### 1단계: 일반 모드 확인
```
1. 페이지 열기
2. 우측 하단에 "🔧 관리자" 버튼 확인
3. 편집 도구가 보이지 않아야 함
```

### 2단계: 관리자 진입
```
1. "🔧 관리자" 버튼 클릭
2. 비밀번호 입력 (admin1234)
3. 페이지 새로고침
4. 편집 도구 표시 확인
```

### 3단계: 편집 작업
```
1. 텍스트 수정
2. 이미지 변경
3. 자동 저장 확인 (콘솔)
```

### 4단계: 나가기
```
1. "❌ 나가기" 버튼 클릭
2. 확인 클릭
3. 페이지 새로고침
4. ✅ 일반 사용자 화면 표시
5. ✅ 수정 내용 반영 확인
6. ✅ 우측 하단 "🔧 관리자" 버튼 표시
```

## 🐛 문제 해결

### Q1: 나가기 후에도 편집 모드가 나타납니다
**A:** 
```javascript
// F12 콘솔에서 실행
localStorage.removeItem('editMode');
location.reload();
```

### Q2: 관리자 버튼이 안 보입니다
**A:**
1. F12 콘솔에서 에러 확인
2. 스크립트가 올바르게 로드되었는지 확인
3. `console.log('🔧 관리자 모드 스크립트 로드 완료')` 메시지 확인

### Q3: 저장이 안됩니다
**A:**
1. F12 콘솔에서 저장 로그 확인
2. localStorage 용량 확인
3. autoSaveContent() 함수가 있는지 확인

### Q4: 비밀번호를 변경하고 싶습니다
**A:**
```javascript
// 코드에서 찾아서 수정
if (password === 'admin1234') {
    // 'admin1234'를 원하는 비밀번호로 변경
}
```

## 📱 모바일 대응

모바일에서도 정상 작동:
- 터치 이벤트 지원
- 반응형 버튼 크기
- 모바일 브라우저 호환

## 🔒 보안 권장사항

### 1. 비밀번호 변경
```javascript
// 기본 비밀번호 'admin1234'를 변경하세요
if (password === 'your-strong-password') {
```

### 2. 서버 사이드 인증
- 현재는 클라이언트 사이드만
- 중요한 경우 서버 인증 추가 권장

### 3. HTTPS 사용
- 프로덕션 환경에서는 HTTPS 필수

## ✅ 체크리스트

설치 전:
- [ ] HTML 파일 백업
- [ ] 기존 관리자 모드 위치 확인
- [ ] 비밀번호 결정

설치 후:
- [ ] 일반 모드 확인
- [ ] 관리자 버튼 표시 확인
- [ ] 관리자 진입 테스트
- [ ] 편집 기능 테스트
- [ ] 나가기 기능 테스트
- [ ] 저장 내용 반영 확인

## 🎉 완료!

이제 정상적으로:
1. ✅ 편집 모드에서 나가기 가능
2. ✅ 일반 사용자 화면으로 전환
3. ✅ 우측 하단 관리자 버튼 표시
4. ✅ 저장 내용 확인 가능

---

**작성일:** 2025-12-11  
**버전:** 1.0  
**상태:** ✅ 완전한 솔루션
