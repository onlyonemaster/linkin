# 📝 신청 폼 사용 가이드

## 🎯 개요

독립적으로 사용 가능한 AI코딩 공개강좌 신청 폼입니다.

**파일 정보:**
- 파일명: `application-form.html`
- 크기: 12 KB (11,969 bytes)
- 상태: 즉시 사용 가능 ✅

## ✨ 주요 특징

### 1. 완전히 독립적
- ✅ 랜딩 페이지 없이 단독 사용 가능
- ✅ 외부 라이브러리 의존성 없음
- ✅ 하나의 HTML 파일로 완결

### 2. 모바일 최적화
- ✅ 반응형 디자인
- ✅ 모든 화면 크기 지원
- ✅ 터치 친화적 UI

### 3. 아름다운 디자인
- ✅ 그라디언트 배경
- ✅ 애니메이션 효과
- ✅ 현대적인 UI/UX

### 4. 기능 완비
- ✅ 유효성 검증
- ✅ 성공 메시지 표시
- ✅ 서버 연동 코드 포함 (주석)
- ✅ 콘솔 로그 출력

## 📋 포함된 필드

### 필수 입력 항목 (*)
1. **이름**
   - 유형: 텍스트
   - 예시: 홍길동

2. **연락처**
   - 유형: 전화번호
   - 예시: 010-1234-5678

3. **이메일**
   - 유형: 이메일
   - 예시: example@email.com

4. **참여 방법**
   - 유형: 선택
   - 옵션:
     - 현장 참석 (서울)
     - 화상 줌 (지방)

5. **지역** (화상 줌 선택 시만 필수)
   - 유형: 텍스트
   - 예시: 부산, 대구, 광주 등

### 선택 입력 항목
6. **관심 분야**
   - 유형: 텍스트 영역
   - 궁금한 점이나 만들고 싶은 서비스 작성

## 🚀 사용 방법

### 방법 1: 단독 페이지로 사용

#### 1단계: 파일 다운로드
```
다운로드 페이지에서:
"📝 신청 폼만 다운로드" 버튼 클릭
→ application-form.html 저장
```

#### 2단계: 웹 호스팅에 업로드
```
FTP 또는 호스팅 패널에서:
application-form.html 업로드
→ https://yourdomain.com/application-form.html
```

#### 3단계: 링크 공유
```
카카오톡, 이메일, SNS 등으로:
신청 폼 URL 공유
```

### 방법 2: 랜딩 페이지에 통합

#### 버튼 추가 (랜딩 페이지 HTML에)
```html
<a href="application-form.html" target="_blank" class="cta-button">
    지금 바로 신청하기 →
</a>
```

#### 또는 팝업으로 열기
```html
<a href="application-form.html" onclick="window.open(this.href, 'popup', 'width=700,height=800'); return false;" class="cta-button">
    신청하기 (팝업)
</a>
```

### 방법 3: iframe으로 임베드

```html
<iframe 
    src="application-form.html" 
    width="100%" 
    height="800" 
    frameborder="0"
    style="border-radius: 20px;">
</iframe>
```

## 🔧 서버 연동 설정

### 현재 상태
- 신청 데이터가 **콘솔에만 출력**됨
- 실제 서버 전송은 **주석 처리**됨

### 서버 연동 활성화

파일을 열고 `handleFormSubmit` 함수에서 주석 해제:

```javascript
// 현재 (콘솔만)
console.log('📝 신청 정보:', data);

// 활성화할 코드 (주석 제거)
fetch('/api/apply', {
    method: 'POST',
    headers: {
        'Content-Type': 'application/json',
    },
    body: JSON.stringify(data)
})
.then(response => response.json())
.then(result => {
    console.log('Success:', result);
    // 성공 메시지 표시
    document.getElementById('successMessage').classList.add('show');
    document.getElementById('applicationForm').style.display = 'none';
})
.catch(error => {
    console.error('Error:', error);
    alert('신청 중 오류가 발생했습니다. 다시 시도해주세요.');
});
```

### API 엔드포인트 변경

`/api/apply`를 실제 서버 URL로 변경:

```javascript
// 예시
fetch('https://your-server.com/api/applications', {
    // ...
})
```

## 📊 수신되는 데이터 형식

```json
{
    "name": "홍길동",
    "phone": "010-1234-5678",
    "email": "example@email.com",
    "participation_method": "화상(줌)",
    "region": "부산",
    "interest": "AI로 쇼핑몰 만들고 싶습니다",
    "timestamp": "2025. 12. 11. 오후 3:30:25"
}
```

## 🎨 커스터마이징

### 색상 변경

CSS `:root` 변수 수정:

```css
:root {
    --primary: #8B5CF6;      /* 보라색 */
    --accent: #EC4899;        /* 핑크색 */
    /* 다른 색상으로 변경 가능 */
}
```

### 제목 변경

HTML에서 직접 수정:

```html
<h1>🎓 AI코딩 공개강좌 신청</h1>
<!-- 원하는 제목으로 변경 -->
```

### 날짜/장소 변경

info-box 부분 수정:

```html
<div class="info-box">
    <h3>📅 강의 일정</h3>
    <ul>
        <li>2025년 12월 15일(월) 저녁 7시 (30명)</li>
        <!-- 날짜 수정 -->
    </ul>
</div>
```

### 필드 추가

새로운 입력 필드 추가:

```html
<div class="form-group">
    <label>회사명 (선택)</label>
    <input type="text" name="company" placeholder="회사명을 입력하세요">
</div>
```

## 🌐 호환성

### 브라우저 지원
- ✅ Chrome (최신)
- ✅ Firefox (최신)
- ✅ Safari (최신)
- ✅ Edge (최신)
- ✅ 모바일 브라우저

### 화면 크기
- ✅ 데스크톱 (1920px+)
- ✅ 노트북 (1366px)
- ✅ 태블릿 (768px)
- ✅ 모바일 (375px+)

## 📱 모바일 최적화

### 자동 조정 항목
- 폰트 크기
- 패딩/마진
- 버튼 크기
- 입력 필드 크기

### 터치 최적화
- 충분한 터치 영역
- 스크롤 최적화
- 키보드 표시 대응

## 🔍 테스트 방법

### 1단계: 로컬 테스트
```
1. application-form.html 더블클릭
2. 브라우저에서 열림
3. 폼 작성 및 제출 테스트
4. F12 콘솔에서 데이터 확인
```

### 2단계: 모바일 테스트
```
1. 브라우저 개발자 도구 (F12)
2. 모바일 기기 에뮬레이션
3. 다양한 화면 크기 테스트
4. 터치 인터랙션 확인
```

### 3단계: 실제 기기 테스트
```
1. 파일을 웹 서버에 업로드
2. 모바일 기기로 접속
3. 실제 사용 환경 테스트
```

## ⚠️ 주의사항

### 데이터 보안
- 현재는 클라이언트 사이드만 존재
- 서버 연동 시 HTTPS 사용 권장
- 민감한 정보 암호화 권장

### 스팸 방지
- reCAPTCHA 추가 권장
- Rate limiting 구현 권장
- 서버 사이드 유효성 검증 필수

### 개인정보 처리
- 개인정보 처리방침 링크 추가 권장
- 수집 동의 체크박스 추가 권장
- GDPR 준수 (해외 사용자 대상 시)

## 💡 활용 팁

### 1. Google Forms 대체
- 브랜딩 유지
- 자유로운 디자인
- 데이터 직접 관리

### 2. 이벤트 신청
- 세미나, 워크샵 신청
- 무료 강좌 신청
- 체험 신청

### 3. 상담 예약
- 일정 선택 추가
- 시간대 선택 추가

### 4. 사전 등록
- 출시 알림 신청
- 베타 테스터 모집

## 🚀 배포 예시

### Netlify
```bash
1. netlify.com 접속
2. Drag & Drop으로 파일 업로드
3. 자동으로 URL 생성
4. 커스텀 도메인 연결 (선택)
```

### GitHub Pages
```bash
1. GitHub 저장소 생성
2. application-form.html 업로드
3. Settings → Pages → Enable
4. URL: username.github.io/repo-name/application-form.html
```

### 일반 웹 호스팅
```bash
1. FTP/SFTP로 접속
2. public_html 폴더에 업로드
3. https://yourdomain.com/application-form.html
```

## 📊 분석 추가

### Google Analytics

```html
<!-- </head> 바로 위에 추가 -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_MEASUREMENT_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_MEASUREMENT_ID');
</script>
```

## ✨ 추가 기능 아이디어

- [ ] 다단계 폼 (Step by Step)
- [ ] 파일 업로드 (이력서 등)
- [ ] 달력 날짜 선택
- [ ] 시간대 선택
- [ ] 자동 응답 이메일
- [ ] SMS 알림 연동
- [ ] 카카오톡 알림톡 연동
- [ ] 결제 연동

---

**파일명:** application-form.html  
**크기:** 12 KB  
**작성일:** 2025-12-11  
**상태:** ✅ 즉시 사용 가능
