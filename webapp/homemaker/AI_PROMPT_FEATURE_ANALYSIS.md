# 🤖 AI 프롬프트 랜딩페이지 생성 기능 분석

## 📋 요구사항

### 사용자 시나리오
```
1. 관리자 페이지 접속 (https://aicod.kiam.kr/admin.html)
2. 왼쪽에 'AI프롬프트' 메뉴 클릭
3. 랜딩페이지 생성 기획서 입력
4. '생성 요청' 버튼 클릭
5. GenSpark AI가 랜딩페이지 생성
6. 생성된 페이지를 index001.html로 저장
7. 미리보기 및 적용
```

---

## ✅ 기술적 가능성

### 1. 프론트엔드 (완전 가능 ✅)
```
✅ 새 메뉴 추가 (AI프롬프트)
✅ 텍스트 입력 폼
✅ 생성 요청 버튼
✅ 로딩 상태 표시
✅ 생성된 HTML 미리보기
✅ 파일 저장 요청
```

### 2. 백엔드 (완전 가능 ✅)
```
✅ API 엔드포인트 생성
✅ 프롬프트 수신
✅ GenSpark AI API 호출 (Claude Code API)
✅ 생성된 HTML 수신
✅ 파일 시스템에 저장 (index001.html)
✅ 응답 반환 (미리보기 URL)
```

### 3. GenSpark AI 연동 (가능 ✅)
```
✅ 현재 Claude Code AI 사용 중
✅ 프롬프트로 HTML 생성 가능
✅ 완전한 랜딩페이지 코드 생성 가능
```

---

## 🏗️ 구현 방안

### 방안 1: 직접 AI API 연동 (권장 ⭐)
```javascript
// 백엔드에서 AI API 호출
POST /api/ai/generate-landing
{
  "prompt": "사용자가 입력한 기획서",
  "outputFile": "index001.html"
}

// AI가 HTML 생성
// → 파일 시스템에 저장
// → URL 반환
```

**장점:**
- 완전 자동화
- 실시간 생성
- 즉시 미리보기 가능

**단점:**
- AI API 키 필요
- API 비용 발생 가능
- 생성 품질 검증 필요

---

### 방안 2: 템플릿 기반 생성 (대안)
```javascript
// 사전 정의된 템플릿 사용
// 프롬프트 파싱 → 템플릿 선택 → 내용 교체
```

**장점:**
- 비용 없음
- 빠른 생성
- 품질 보장

**단점:**
- 제한적인 디자인
- AI의 창의성 없음

---

## 🔧 구현 세부 사항

### 1. UI 구조
```
관리자 페이지
├─ 📊 홈페이지 (기존)
├─ 🤖 AI프롬프트 (신규) ⭐
│   ├─ 기획서 입력 영역
│   ├─ 생성 옵션
│   ├─ 생성 요청 버튼
│   └─ 미리보기 영역
├─ 👤 신청자 목록
└─ 🚪 로그아웃
```

### 2. 프롬프트 입력 폼
```html
<textarea id="landingPrompt" rows="15">
예시:
- 제품명: AI 코딩 교육
- 타겟: 초보 개발자
- 주요 색상: 오렌지 (#FF6B35)
- 섹션: 히어로, 특징, 가격, CTA
- 스타일: 모던, 미니멀
</textarea>
```

### 3. 백엔드 API
```javascript
// routes/ai.js
router.post('/generate-landing', authenticateToken, async (req, res) => {
  const { prompt, outputFile } = req.body;
  
  try {
    // 1. AI API 호출 (Claude, GPT 등)
    const aiResponse = await callAI(prompt);
    
    // 2. HTML 추출
    const htmlContent = extractHTML(aiResponse);
    
    // 3. 파일 저장
    const filePath = `/var/www/webapp/aicoding1223/${outputFile}`;
    fs.writeFileSync(filePath, htmlContent);
    
    // 4. 응답
    res.json({
      success: true,
      url: `https://aicod.kiam.kr/${outputFile}`,
      preview: htmlContent
    });
  } catch (error) {
    res.status(500).json({ error: error.message });
  }
});
```

### 4. AI 프롬프트 템플릿
```javascript
const systemPrompt = `
당신은 전문 웹 디자이너입니다.
사용자의 기획서를 바탕으로 완전한 HTML 랜딩페이지를 생성하세요.

요구사항:
1. 단일 HTML 파일 (CSS, JS 포함)
2. 반응형 디자인 (모바일 대응)
3. 모던한 디자인
4. 한국어 지원
5. 섹션: 히어로, 특징, 가격, CTA, 푸터

사용자 기획서:
${userPrompt}

완전한 HTML 코드만 출력하세요. 설명은 불필요합니다.
`;
```

---

## 📊 예상 작업 흐름

### Step 1: UI 추가 (30분)
```
- admin.html에 새 메뉴 추가
- AI 프롬프트 페이지 생성
- 입력 폼 디자인
```

### Step 2: 백엔드 API (1시간)
```
- routes/ai.js 생성
- AI API 연동 함수
- 파일 저장 로직
- 에러 처리
```

### Step 3: AI 연동 (30분)
```
- AI API 키 설정
- 프롬프트 템플릿 작성
- HTML 추출 로직
```

### Step 4: 테스트 (30분)
```
- 다양한 프롬프트 테스트
- 생성 품질 확인
- 에러 케이스 처리
```

**총 예상 시간: 2.5시간**

---

## ⚠️ 주의사항 및 제약

### 1. AI API 키 필요
```
❗ GenSpark/Claude API 키가 필요합니다
❗ 또는 OpenAI API 키

해결 방법:
- 기존 GenSpark 계정 사용
- 새 API 키 발급
- 또는 로컬 AI 모델 사용
```

### 2. 파일 권한
```
❗ /var/www/webapp/aicoding1223/ 디렉토리 쓰기 권한 필요

확인:
ls -la /var/www/webapp/aicoding1223/
chmod 755 /var/www/webapp/aicoding1223/
```

### 3. 생성 시간
```
❗ AI 생성에 10-30초 소요 가능

해결:
- 로딩 인디케이터 표시
- 비동기 처리
- 타임아웃 설정 (60초)
```

### 4. 생성 품질
```
❗ AI가 항상 완벽한 코드를 생성하지 않을 수 있음

해결:
- 생성 후 미리보기 필수
- 수동 수정 기능 제공
- 템플릿 백업 유지
```

### 5. 파일 덮어쓰기
```
❗ index001.html이 이미 존재할 경우

해결:
- 덮어쓰기 전 확인 대화상자
- 백업 생성 (index001.html.bak)
- 버전 관리 (index001_v1.html, index001_v2.html)
```

---

## 🎯 구현 우선순위

### Phase 1: 기본 기능 (필수)
```
1. UI 메뉴 추가 ✅
2. 프롬프트 입력 폼 ✅
3. 백엔드 API 엔드포인트 ✅
4. 파일 저장 기능 ✅
5. 미리보기 링크 ✅
```

### Phase 2: AI 연동 (중요)
```
1. AI API 키 설정 ⚠️
2. 프롬프트 템플릿 ✅
3. HTML 생성 요청 ⚠️
4. 응답 파싱 ✅
```

### Phase 3: 개선 (선택)
```
1. 다양한 템플릿 선택
2. 생성 이력 관리
3. 버전 관리
4. 에디터 통합 (코드 수정)
```

---

## 💡 대안 제안

### 대안 1: 간단한 템플릿 시스템
```
프롬프트 없이 기존 템플릿 복사 → 내용 수정
- 빠름
- 비용 없음
- 안정적
```

### 대안 2: 외부 빌더 연동
```
Webflow, Wix API 연동
- 전문적인 디자인
- 드래그 앤 드롭
- 유료 서비스
```

### 대안 3: 수동 업로드
```
외부에서 생성 → 파일 업로드 → index001.html 저장
- 간단함
- AI 생성을 외부에서 수행
- 관리 용이
```

---

## 🚀 즉시 구현 가능 여부

### ✅ 가능한 부분
1. **UI 메뉴 추가** - 즉시 가능
2. **프롬프트 입력 폼** - 즉시 가능
3. **백엔드 API** - 즉시 가능
4. **파일 저장** - 즉시 가능
5. **미리보기** - 즉시 가능

### ⚠️ 추가 작업 필요
1. **AI API 연동**
   - API 키 필요
   - 사용 방법: 
     ```
     Option A: get_external_api_docs("openai") 사용
     Option B: GenSpark 내장 AI 사용 (현재 실행 중)
     Option C: 로컬 AI 모델
     ```

2. **AI API 호출 구현**
   - HTTP 요청 코드 작성
   - 프롬프트 최적화
   - 응답 파싱

---

## 📝 최종 답변

### ✅ 가능합니다!

**구현 가능한 기능:**
1. ✅ 'AI프롬프트' 메뉴 추가
2. ✅ 기획서 입력 폼
3. ✅ 생성 요청 버튼
4. ⚠️ AI로 HTML 생성 (API 키 필요)
5. ✅ index001.html로 저장
6. ✅ 미리보기 제공

**필요한 것:**
- AI API 키 (OpenAI, Claude, 또는 GenSpark)
- 또는 로컬 AI 모델 설정

**권장 방법:**
현재 GenSpark AI (Claude Code)를 이미 사용 중이므로,
같은 AI를 활용하여 랜딩페이지를 생성할 수 있습니다.

---

## 🎯 다음 단계

원하시면 즉시 구현을 시작할 수 있습니다:

1. **Option A: 전체 구현**
   - AI API 연동 포함
   - 완전 자동화

2. **Option B: 단계적 구현**
   - 먼저 UI와 기본 구조
   - AI 연동은 나중에

3. **Option C: 간소화 버전**
   - 템플릿 기반
   - AI 없이 빠른 생성

어떤 방식으로 진행하시겠습니까?
