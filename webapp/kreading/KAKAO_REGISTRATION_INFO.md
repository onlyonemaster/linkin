# 카카오 로그인 등록 정보

## 📋 웹사이트 기본 정보

### 사이트 정보
- **웹사이트 URL**: https://krcc.kiam.kr
- **사이트 이름**: 국민독서인지문화원
- **정식 명칭**: (사)국민독서인지문화원

### 연락처 정보
- **이메일**: 1pagebook@naver.com
- **전화**: 031-764-1883
- **주소**: 서울특별시 송파구 양재대로 60길 13-17

### 사업자 정보
- **사업자 등록번호**: 140-82-03053
- **사업자명**: (사)국민독서인지문화원
- **사업자 유형**: 사단법인

---

## 🔧 카카오 개발자 콘솔 설정 정보

### 1. 애플리케이션 기본 정보

**애플리케이션 이름**:
```
국민독서인지문화원
```

**사업자명**:
```
(사)국민독서인지문화원
```

**카테고리**:
```
교육
```

---

### 2. 플랫폼 설정

**플랫폼 유형**: Web

**사이트 도메인**:
```
https://krcc.kiam.kr
```

---

### 3. 카카오 로그인 설정

**카카오 로그인 활성화**: ON (설정)

**Redirect URI**:
```
https://krcc.kiam.kr/api/auth/callback/kakao
```

⚠️ **중요**: 이 Redirect URI를 정확히 입력해야 합니다!

---

### 4. 동의항목 설정

**필수 동의 항목**:
- ✅ 닉네임 (profile_nickname)
- ✅ 프로필 사진 (profile_image)

**선택 동의 항목** (검수 필요):
- ⏳ 카카오계정(이메일) - account_email
  - 이메일 수집을 원하시면 비즈니스 인증 및 검수 신청 필요
  - 검수 없이도 로그인은 가능하며, 임시 이메일이 자동 생성됩니다

---

### 5. 개인정보처리방침 및 약관

**개인정보처리방침 URL**:
```
https://krcc.kiam.kr/privacy
```

**서비스 이용약관 URL**:
```
https://krcc.kiam.kr/terms
```

---

## 🚀 카카오 등록 단계별 가이드

### STEP 1: Kakao Developers 접속
1. https://developers.kakao.com/ 접속
2. 카카오 계정으로 로그인

### STEP 2: 애플리케이션 추가
1. **내 애플리케이션** 클릭
2. **애플리케이션 추가하기** 클릭
3. 다음 정보 입력:
   - **앱 이름**: 국민독서인지문화원
   - **사업자명**: (사)국민독서인지문화원
   - **카테고리**: 교육
4. **저장** 클릭

### STEP 3: 플랫폼 설정
1. 생성된 앱 클릭
2. 좌측 메뉴 **앱 설정** > **플랫폼** 클릭
3. **Web 플랫폼 등록** 클릭
4. **사이트 도메인** 입력:
   ```
   https://krcc.kiam.kr
   ```
5. **저장** 클릭

### STEP 4: 카카오 로그인 활성화
1. 좌측 메뉴 **제품 설정** > **카카오 로그인** 클릭
2. **카카오 로그인 활성화** 스위치를 **ON**으로 변경
3. **Redirect URI** 섹션에서 **Redirect URI 등록** 클릭
4. 다음 URI 입력:
   ```
   https://krcc.kiam.kr/api/auth/callback/kakao
   ```
5. **저장** 클릭

### STEP 5: 동의항목 설정
1. **제품 설정** > **카카오 로그인** > **동의항목** 클릭
2. **닉네임** 항목:
   - 동의 단계: **필수 동의**로 설정
3. **프로필 사진** 항목:
   - 동의 단계: **필수 동의**로 설정
4. (선택) **카카오계정(이메일)** 항목:
   - 이메일 수집을 원하시면 동의 단계 설정 후 검수 신청
   - 지금 당장 필요 없으면 스킵 가능

### STEP 6: 앱 키 복사
1. 좌측 메뉴 **앱 설정** > **앱 키** 클릭
2. **REST API 키** 복사 (이 키가 필요합니다!)
   - 예시: `a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6`

### STEP 7: Client Secret 생성 (선택, 보안 강화)
1. **제품 설정** > **카카오 로그인** > **보안** 클릭
2. **Client Secret** 섹션에서 **코드 생성** 클릭
3. **활성화 상태**를 **사용함**으로 설정
4. 생성된 **Client Secret** 코드 복사

---

## 🔑 서버 환경 변수 설정

카카오 개발자 콘솔에서 받은 정보를 서버의 `.env` 파일에 입력하세요:

```bash
# 카카오 OAuth 설정
KAKAO_CLIENT_ID=여기에_REST_API_키_붙여넣기
KAKAO_CLIENT_SECRET=여기에_Client_Secret_붙여넣기_또는_비워두기
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

### 설정 예시
```bash
# 예시 (실제 값으로 교체하세요)
KAKAO_CLIENT_ID=a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5p6
KAKAO_CLIENT_SECRET=x9y8z7w6v5u4t3s2r1q0p9o8n7m6l5k4
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

⚠️ **참고**: Client Secret을 생성하지 않았다면 `KAKAO_CLIENT_SECRET`는 비워두셔도 됩니다.

---

## ✅ 설정 완료 후

### 1. 서버에 환경 변수 적용
```bash
cd /var/www/webapp/kreading
nano .env  # 위의 KAKAO_CLIENT_ID, KAKAO_CLIENT_SECRET 입력
```

### 2. 애플리케이션 재시작
```bash
pm2 restart kreading
```

### 3. 테스트
1. https://krcc.kiam.kr/auth/login 접속
2. **카카오** 버튼 클릭
3. 카카오 로그인 페이지로 이동하는지 확인
4. 로그인 후 메인 페이지로 돌아오는지 확인

---

## 📸 스크린샷 참고 위치

카카오 개발자 콘솔의 각 화면을 캡처하시면 설정이 더 쉽습니다:

1. **앱 키 페이지**: REST API 키 확인
2. **플랫폼 페이지**: 도메인 등록 확인
3. **카카오 로그인 페이지**: Redirect URI 등록 확인
4. **동의항목 페이지**: 필수 동의 설정 확인

---

## 🆘 문제 해결

### "redirect_uri_mismatch" 오류
- **원인**: Redirect URI가 정확히 일치하지 않음
- **해결**: 카카오 콘솔에서 정확히 입력했는지 확인
  - `https://krcc.kiam.kr/api/auth/callback/kakao` (끝에 / 없음)

### "invalid_client" 오류
- **원인**: REST API 키가 잘못됨
- **해결**: 앱 키 페이지에서 REST API 키 재확인 후 `.env` 파일 업데이트

### 이메일이 수집되지 않음
- **원인**: 이메일 동의항목 검수가 완료되지 않음
- **해결**: 
  - 검수 신청 후 승인 대기
  - 또는 임시 이메일 사용 (자동 생성: `kakao_{user_id}@krcc.kiam.kr`)

---

## 📞 문의

- **웹사이트**: https://krcc.kiam.kr
- **이메일**: 1pagebook@naver.com
- **전화**: 031-764-1883

---

**작성일**: 2026-01-03 23:55 KST  
**작성자**: GenSpark AI Developer  
**버전**: 1.0.0
