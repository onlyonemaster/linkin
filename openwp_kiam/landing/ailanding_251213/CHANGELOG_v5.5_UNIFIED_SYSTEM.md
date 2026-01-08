# 📋 CHANGELOG - v5.5 통합 관리자 시스템

## 🎯 v5.5.1 - 유저 모드 새 창 열기 (2024-12-12)

### 🔄 변경사항

**유저 모드를 새 창으로 열도록 개선!**
- 편집 화면과 유저 화면을 완전히 분리
- 새 창에서 모든 편집 기능 완전히 제거
- 더 깔끔한 유저 경험 제공

---

## 🎯 v5.5 - 최종 통합 관리자 (2024-12-12)

### 🌟 주요 개선사항

**하나의 페이지로 모든 기능 통합!**
`landing_05_final_admin.html` 하나로 관리자 편집, 유저 미리보기, 신청자 관리, 외부 서버 연결까지 모든 기능 제공.

---

## 🆕 신규 기능

### 1. 👁️ 유저 모드 전환 (User Mode Preview) - v5.5.1 개선

**기능**: 관리자가 유저 화면을 새 창으로 미리볼 수 있음

**사용 방법**:
```
1. 관리자 편집 모드 진입 (비밀번호: admin1234)
2. 상단 툴바 "👁️ 유저화면 미리보기" 버튼 클릭
3. 새 창에서 유저 화면 열림
4. 모든 편집 기능이 완전히 제거됨
5. 신청하기 버튼만 표시됨
6. 테스트 후 창 닫기
```

**v5.5.1 개선 사항**:
- ✅ **새 창으로 열기**: `window.open()` 사용
- ✅ **완전한 분리**: 편집 화면과 유저 화면 독립적
- ✅ **모든 편집 기능 제거**: 툴바, 버튼, contenteditable 모두 제거
- ✅ **깔끔한 유저 경험**: 불필요한 UI 요소 없음
- ✅ **팝업 차단 감지**: 팝업이 차단되면 사용자에게 알림

**구현 사항**:
- ✅ `window.open()` 으로 새 창 생성
- ✅ 현재 HTML을 복사하여 새 창에 렌더링
- ✅ `body` 클래스를 `user-view-only`로 변경
- ✅ 모든 편집 관련 요소 CSS로 `display: none !important`
- ✅ `contenteditable` 속성 완전히 제거
- ✅ 신청하기 버튼만 활성화 및 펄스 애니메이션
- ✅ 자동저장 후 새 창 열기로 데이터 손실 방지

**CSS 변경**:
```css
body.user-mode [contenteditable="true"] {
    cursor: default;
    pointer-events: none;
}

body.user-mode .image-upload-overlay,
body.user-mode .section-controls,
body.user-mode .text-style-toolbar,
body.user-mode .floating-toolbar,
body.user-mode .add-section-container,
body.user-mode .section-divider,
body.user-mode .delete-image-btn {
    display: none !important;
}
```

---

### 2. 📝 신청하기 버튼 동적 전환

**기능**: 하단 우측 버튼이 모드에 따라 자동 전환

**동작**:
- **일반 모드**: 🔐 (관리자 로그인 버튼)
- **편집 모드**: 숨김 (CSS: `display: none`)
- **유저 모드**: 📝 신청하기 (펄스 애니메이션)

**구현 사항**:
- ✅ `#mainActionBtn` 하나로 통합 관리
- ✅ `handleMainAction()` 함수로 모드 감지 및 적절한 동작 실행
- ✅ `updateMainActionButton()` 함수로 버튼 텍스트/스타일 업데이트

**JavaScript 핵심 코드**:
```javascript
function handleMainAction() {
    if (document.body.classList.contains('user-mode')) {
        // 유저 모드: 신청하기
        openApplicationModal();
    } else {
        // 일반 모드: 관리자 로그인
        showAdminLogin();
    }
}

function updateMainActionButton() {
    const btn = document.getElementById('mainActionBtn');
    if (document.body.classList.contains('user-mode')) {
        btn.innerHTML = '📝 신청하기';
        btn.title = '무료 공개강좌 신청';
    } else {
        btn.innerHTML = '🔐';
        btn.title = '관리자 로그인';
    }
}
```

**CSS 애니메이션**:
```css
body.user-mode #mainActionBtn {
    display: flex !important;
    background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);
    animation: pulse-btn 2s ease-in-out infinite;
}

@keyframes pulse-btn {
    0%, 100% { transform: scale(1); box-shadow: 0 5px 20px rgba(236, 72, 153, 0.4); }
    50% { transform: scale(1.05); box-shadow: 0 8px 30px rgba(236, 72, 153, 0.6); }
}
```

---

### 3. 🔗 외부 서버 연결 설정

**기능**: 신청 데이터를 외부 서버로 자동 전송

**사용 방법**:
```
1. 관리자 툴바 "🔗 서버연결" 버튼 클릭
2. 서버 주소 입력 (예: https://your-api.com/submit)
3. "✅ 외부 서버 연결 활성화" 체크
4. "🧪 연결 테스트" 버튼으로 서버 응답 확인
5. "💾 저장" 버튼 클릭
```

**전송 데이터 형식**:
```json
{
  "name": "홍길동",
  "phone": "010-1234-5678",
  "email": "user@example.com",
  "participation_method": "현장참여",
  "region": "",
  "interest": "AI 활용 실습",
  "created_at": "2024-01-15T10:30:00.000Z",
  "status": "대기"
}
```

**구현 사항**:
- ✅ 서버 설정 모달 UI (`#serverModal`)
- ✅ localStorage에 설정 저장 (`externalServerSettings`)
- ✅ 신청 데이터 이중 저장:
  1. RESTful Table API (로컬 DB) - 항상 저장
  2. 외부 서버 - 설정 활성화 시에만 전송
- ✅ 연결 테스트 기능 (`testServerConnection()`)
- ✅ 실패 시 사용자에게 알리지 않고 로그만 기록 (UX 개선)

**JavaScript 핵심 함수**:
```javascript
async function sendToExternalServer(data) {
    try {
        const settings = getServerSettings();
        
        if (!settings.enabled || !settings.url) {
            console.log('ℹ️ 외부 서버 연결이 비활성화되어 있습니다.');
            return;
        }

        console.log('🔗 외부 서버로 데이터 전송 중...', settings.url);

        const response = await fetch(settings.url, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(data)
        });

        if (response.ok) {
            console.log('✅ 외부 서버로 데이터 전송 성공!');
        } else {
            console.warn(`⚠️ 외부 서버 응답 오류: ${response.status}`);
        }
    } catch (error) {
        console.error('❌ 외부 서버 전송 실패:', error.message);
    }
}
```

**저장 설정 구조**:
```javascript
{
    "url": "https://your-server.com/api",
    "enabled": true,
    "savedAt": "2024-12-12T15:30:00.000Z"
}
```

---

### 4. 🔄 완전 자동저장 (모든 편집 영역)

**이미 구현된 기능이지만 v5.5에서 재확인 및 최적화**

**자동저장 트리거**:
- ✅ 텍스트 입력 (`input` 이벤트) - 1초 후
- ✅ 붙여넣기 (`paste` 이벤트) - 100ms 후
- ✅ 특수 키 (Enter, Backspace, Delete) - 즉시
- ✅ 이미지 업로드 - 2초 후 (업로드 완료 대기)
- ✅ 이미지 삭제 - 0.5초 후

**저장 내용**:
- ✅ 모든 `contenteditable` 텍스트
- ✅ 모든 이미지 src/background
- ✅ 삭제된 이미지 컨테이너 ID 목록
- ✅ localStorage 용량 체크 및 경고

**Debounce 패턴 적용**:
```javascript
let autoSaveTimer = null;
const AUTO_SAVE_DELAY = 1000; // 1초

function triggerAutoSave() {
    clearTimeout(autoSaveTimer);
    autoSaveTimer = setTimeout(() => {
        autoSaveContent();
    }, AUTO_SAVE_DELAY);
}
```

---

## 🎨 UI/UX 개선

### 관리자 툴바 업그레이드

**v5.5 툴바 구성**:
```
🎯 관리자 편집 모드 v5.5

[👁️ 유저모드] [↩️ 되돌리기] [💾 최종저장] [📋 신청자 관리] 
[🔗 서버연결] [🔄 초기화] [❌ 나가기]
```

**버튼 색상 코드**:
- 👁️ 유저모드: 초록색 (`#3b82f6`)
- ↩️ 되돌리기: 주황색 (`#f59e0b`)
- 💾 최종저장: 초록색 (`#059669`)
- 📋 신청자 관리: 초록색 (`#059669`)
- 🔗 서버연결: 보라색 (`#8b5cf6`)
- 🔄 초기화: 빨간색 (`#DC2626`)
- ❌ 나가기: 검은색

### 서버 설정 모달 디자인

**특징**:
- ✅ 다크 테마 (배경: `rgba(0, 0, 0, 0.9)`)
- ✅ 그라데이션 버튼 (연결 테스트, 저장)
- ✅ 실시간 연결 상태 표시
- ✅ 전송 데이터 형식 미리보기 (JSON)
- ✅ 닫기 버튼 (×) 우측 상단

---

## 🐛 버그 수정

### 1. 이미지 박스 삭제 영구 저장 (v5.4.1 버그 수정 유지)

**문제**: 이미지 박스 삭제 후 새로고침 시 다시 나타남

**해결**:
- ✅ `deletedContainers` 배열에 삭제된 컨테이너 ID 저장
- ✅ `loadSavedContent()` 함수에서 삭제된 컨테이너 제거
- ✅ `undoLastSave()` 함수에서도 동일하게 처리

### 2. 유저 모드에서 편집 방지

**문제**: 유저 모드에서도 텍스트 클릭 시 커서 표시

**해결**:
- ✅ `pointer-events: none` 추가
- ✅ 모든 편집 UI 완전히 숨김

### 3. 메인 액션 버튼 클래스 통합

**문제**: `.admin-login-btn` 클래스명이 기능과 불일치

**해결**:
- ✅ `#mainActionBtn` ID로 관리
- ✅ 클래스 대신 ID 선택자로 스타일 적용
- ✅ 모드별로 동적 스타일 변경

---

## 📊 기술 스택

- **Frontend**: HTML5, CSS3, Vanilla JavaScript (ES6+)
- **Data Storage**:
  - RESTful Table API (내부 DB)
  - localStorage (백업 & 오프라인)
  - 외부 서버 (선택 사항)
- **Design**: 다크 테마, 그라데이션, 반응형 디자인
- **Animation**: CSS Keyframes (펄스, 페이드인)

---

## 🚀 사용 워크플로우

### 완전한 관리자 작업 흐름

```
1. 페이지 열기
   ↓
2. 🔐 관리자 로그인 (admin1234)
   ↓
3. 콘텐츠 편집 (자동저장 ✅)
   ↓
4. 👁️ 유저모드로 미리보기
   ↓
5. 📝 신청하기 버튼 동작 확인
   ↓
6. 🔗 외부 서버 연결 설정 (필요 시)
   ↓
7. 💾 최종저장 (HTML 다운로드)
   ↓
8. 📋 신청자 관리 (신청 데이터 확인)
   ↓
9. ❌ 나가기 (편집 모드 종료)
```

---

## 📁 파일 변경 사항

### 수정된 파일

1. **landing_05_final_admin.html** (4.06 MB)
   - 유저 모드 전환 기능 추가
   - 메인 액션 버튼 통합
   - 외부 서버 연결 모달 추가
   - CSS 스타일 개선

2. **README.md** (현재 파일)
   - v5.5 기능 설명 추가
   - 빠른 시작 가이드 업데이트

3. **CHANGELOG_v5.5_UNIFIED_SYSTEM.md** (신규 생성)
   - 변경 사항 상세 기록

### 새로 생성된 파일

- `CHANGELOG_v5.5_UNIFIED_SYSTEM.md`

---

## 🎯 다음 단계 (권장)

### 배포

1. **GitHub Pages**:
   ```bash
   git add .
   git commit -m "v5.5 - 통합 관리자 시스템"
   git push origin main
   ```

2. **Netlify / Vercel**:
   - HTML 파일 직접 업로드
   - 또는 Git 연동

3. **자체 서버**:
   - FTP/SFTP로 파일 업로드
   - 웹서버 설정 (Apache, Nginx)

### 외부 서버 설정

**요구사항**:
- ✅ CORS 허용 설정
- ✅ POST 요청 수신 가능
- ✅ JSON 파싱 지원

**Express.js 예시**:
```javascript
const express = require('express');
const cors = require('cors');
const app = express();

app.use(cors());
app.use(express.json());

app.post('/api/applicants', (req, res) => {
    console.log('신청 데이터:', req.body);
    // 데이터베이스 저장 로직
    res.status(200).json({ success: true });
});

app.listen(3000);
```

---

## 📞 문의 및 지원

프로젝트 관련 문의:
- **이메일**: onlyonemj18@naver.com
- **버전**: v5.5 (2024-12-12)
- **파일**: landing_05_final_admin.html

---

## 📜 버전 히스토리

- **v5.5** (2024-12-12): 유저 모드, 외부 서버 연결, 통합 관리자
- **v5.4.3** (2024-12-12): 최종저장 명칭 변경
- **v5.4.1** (2024-12-12): 이미지 박스 삭제 영구 저장
- **v5.4** (2024-12-12): 자동저장 & 되돌리기
- **v5.0** (2024-12-11): DB 동기화 시스템
- **v4.2** (2024-12-10): 신청자 관리 강화
- **v4.0** (2024-12-09): 관리자 툴바 추가
- **v3.0** (2024-12-08): 이미지 업로드 기능
- **v2.0** (2024-12-07): contenteditable 편집
- **v1.0** (2024-12-06): 초기 랜딩페이지

---

🎉 **v5.5 - 하나의 페이지로 모든 것을!**
