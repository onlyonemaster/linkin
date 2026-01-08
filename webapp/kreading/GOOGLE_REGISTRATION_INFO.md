# 구글 로그인 등록 정보

## 📋 웹사이트 기본 정보

### 사이트 정보
- **웹사이트 URL**: https://krcc.kiam.kr
- **사이트 이름**: 국민독서인지문화원
- **정식 명칭**: (사)국민독서인지문화원

### 연락처 정보
- **사용자 지원 이메일**: 1pagebook@naver.com
- **개발자 연락처 이메일**: 1pagebook@naver.com
- **전화**: 031-764-1883
- **주소**: 서울특별시 송파구 양재대로 60길 13-17

### 사업자 정보
- **사업자 등록번호**: 140-82-03053
- **사업자명**: (사)국민독서인지문화원
- **사업자 유형**: 사단법인

---

## 🔧 Google Cloud Console 설정 정보

### 1. 프로젝트 정보

**프로젝트 이름**:
```
국민독서인지문화원
```

---

### 2. OAuth 동의 화면 정보

#### User Type
```
External (외부)
```

#### 앱 정보
**앱 이름**:
```
국민독서인지문화원
```

**사용자 지원 이메일**:
```
1pagebook@naver.com
```

**앱 로고** (선택사항):
- 120x120 픽셀 이상의 PNG/JPG 이미지

#### 앱 도메인
**애플리케이션 홈페이지**:
```
https://krcc.kiam.kr
```

**애플리케이션 개인정보처리방침**:
```
https://krcc.kiam.kr/privacy
```

**애플리케이션 서비스 약관**:
```
https://krcc.kiam.kr/terms
```

#### 승인된 도메인
```
krcc.kiam.kr
```

⚠️ **중요**: `https://` 없이 도메인만 입력하세요!

#### 개발자 연락처 정보
**이메일 주소**:
```
1pagebook@naver.com
```

---

### 3. 범위(Scopes) 설정

OAuth 동의 화면에서 다음 범위를 추가하세요:

1. **`.../auth/userinfo.email`**
   - 사용자의 기본 이메일 주소 확인

2. **`.../auth/userinfo.profile`**
   - 사용자의 개인정보 확인 (공개 프로필 정보 포함)

3. **`openid`**
   - OpenID Connect 프로토콜 사용

---

### 4. OAuth 클라이언트 ID 설정

#### 애플리케이션 유형
```
웹 애플리케이션
```

#### 이름
```
국민독서인지문화원 Web Client
```

#### 승인된 자바스크립트 원본 (Authorized JavaScript origins)
```
https://krcc.kiam.kr
```

⚠️ **참고**: 
- `https://` 포함
- 끝에 `/` 없음

#### 승인된 리디렉션 URI (Authorized redirect URIs)
```
https://krcc.kiam.kr/api/auth/callback/google
```

⚠️ **중요**: 
- 이 URI를 정확히 입력해야 합니다!
- `https://` 포함
- 끝에 `/` 없음

---

## 🚀 구글 등록 단계별 가이드

### STEP 1: Google Cloud Console 접속
1. https://console.cloud.google.com/ 접속
2. Google 계정으로 로그인

### STEP 2: 프로젝트 생성
1. 상단의 **프로젝트 선택** 드롭다운 클릭
2. **새 프로젝트** 클릭
3. **프로젝트 이름**: 국민독서인지문화원 입력
4. **만들기** 클릭

### STEP 3: OAuth 동의 화면 구성
1. 좌측 메뉴에서 **APIs & Services** > **OAuth consent screen** 클릭
2. **User Type**: **External** 선택
3. **만들기** 클릭

#### 3-1. 앱 정보 입력
다음 정보를 입력:
- **앱 이름**: 국민독서인지문화원
- **사용자 지원 이메일**: 1pagebook@naver.com
- **앱 로고**: (선택사항)

#### 3-2. 앱 도메인 입력
- **애플리케이션 홈페이지**: `https://krcc.kiam.kr`
- **애플리케이션 개인정보처리방침**: `https://krcc.kiam.kr/privacy`
- **애플리케이션 서비스 약관**: `https://krcc.kiam.kr/terms`

#### 3-3. 승인된 도메인 추가
- **승인된 도메인**: `krcc.kiam.kr` 입력 (https:// 없이)

#### 3-4. 개발자 연락처
- **이메일 주소**: 1pagebook@naver.com

**저장 후 계속** 클릭

#### 3-5. 범위(Scopes) 추가
1. **ADD OR REMOVE SCOPES** 클릭
2. 다음 항목 체크:
   - `.../auth/userinfo.email`
   - `.../auth/userinfo.profile`
   - `openid`
3. **UPDATE** 클릭
4. **저장 후 계속** 클릭

#### 3-6. 테스트 사용자 추가 (앱 출시 전)
1. **ADD USERS** 클릭
2. 테스트할 Google 계정 이메일 입력
3. **ADD** 클릭
4. **저장 후 계속** 클릭

#### 3-7. 요약 확인
- 정보 확인 후 **BACK TO DASHBOARD** 클릭

### STEP 4: OAuth 클라이언트 ID 생성
1. 좌측 메뉴에서 **APIs & Services** > **Credentials** 클릭
2. 상단의 **+ CREATE CREDENTIALS** 클릭
3. **OAuth client ID** 선택

#### 4-1. 클라이언트 ID 정보 입력
- **Application type**: **Web application** 선택
- **Name**: 국민독서인지문화원 Web Client

#### 4-2. 승인된 자바스크립트 원본
**Authorized JavaScript origins** 섹션에서:
1. **+ ADD URI** 클릭
2. `https://krcc.kiam.kr` 입력

#### 4-3. 승인된 리디렉션 URI
**Authorized redirect URIs** 섹션에서:
1. **+ ADD URI** 클릭
2. `https://krcc.kiam.kr/api/auth/callback/google` 입력

#### 4-4. 생성 완료
1. **CREATE** 클릭
2. 팝업에서 **Client ID**와 **Client Secret** 복사
   - Client ID 예시: `123456789-abcdefghijk.apps.googleusercontent.com`
   - Client Secret 예시: `GOCSPX-abc123def456ghi789`

⚠️ **중요**: 이 정보를 안전하게 보관하세요!

### STEP 5: 앱 출시 (선택사항)
테스트 사용자만 로그인 가능한 상태에서 모든 사용자에게 공개하려면:

1. **OAuth consent screen** 페이지로 이동
2. **PUBLISH APP** 클릭
3. 확인 후 **CONFIRM** 클릭

⚠️ **참고**: 
- 출시하지 않으면 최대 100명의 테스트 사용자만 로그인 가능
- 민감한 범위를 사용하는 경우 Google 검토 필요

---

## 🔑 서버 환경 변수 설정

Google Cloud Console에서 받은 정보를 서버의 `.env` 파일에 입력하세요:

```bash
# 구글 OAuth 설정
GOOGLE_CLIENT_ID=여기에_클라이언트_ID_붙여넣기
GOOGLE_CLIENT_SECRET=여기에_클라이언트_SECRET_붙여넣기
GOOGLE_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/google
```

### 설정 예시
```bash
# 예시 (실제 값으로 교체하세요)
GOOGLE_CLIENT_ID=123456789-abcdefghijk.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-abc123def456ghi789
GOOGLE_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/google
```

---

## ✅ 설정 완료 후

### 1. 서버에 환경 변수 적용
```bash
cd /var/www/webapp/kreading
nano .env  # 위의 GOOGLE_CLIENT_ID, GOOGLE_CLIENT_SECRET 입력
```

### 2. 애플리케이션 재시작
```bash
pm2 restart kreading
```

### 3. 테스트
1. https://krcc.kiam.kr/auth/login 접속
2. **구글** 버튼 클릭
3. Google 로그인 페이지로 이동하는지 확인
4. 계정 선택 및 권한 동의
5. 로그인 후 메인 페이지로 돌아오는지 확인

---

## 📸 스크린샷 참고 위치

Google Cloud Console의 각 화면을 캡처하시면 설정이 더 쉽습니다:

1. **OAuth consent screen**: 앱 정보 및 도메인 설정 확인
2. **Scopes**: 추가한 범위 확인
3. **Test users**: 테스트 사용자 목록 확인
4. **Credentials**: 클라이언트 ID와 Secret 확인

---

## 🆘 문제 해결

### "redirect_uri_mismatch" 오류
- **원인**: Redirect URI가 정확히 일치하지 않음
- **해결**: Credentials 페이지에서 다음을 확인:
  - `https://krcc.kiam.kr/api/auth/callback/google` (정확히 일치)
  - 끝에 `/` 없음
  - `https://` 포함

### "Error 400: invalid_client"
- **원인**: Client ID 또는 Client Secret이 잘못됨
- **해결**: 
  - Credentials 페이지에서 정보 재확인
  - `.env` 파일 업데이트 후 재시작

### "Error 403: access_denied"
- **원인**: 앱이 출시되지 않고 테스트 사용자가 아님
- **해결**:
  - OAuth consent screen에서 테스트 사용자 추가
  - 또는 앱 출시(PUBLISH APP)

### "unauthorized_client"
- **원인**: OAuth 동의 화면 설정이 완료되지 않음
- **해결**: OAuth consent screen 설정 완료 확인

---

## 📞 문의

- **웹사이트**: https://krcc.kiam.kr
- **이메일**: 1pagebook@naver.com
- **전화**: 031-764-1883

---

**작성일**: 2026-01-03 23:55 KST  
**작성자**: GenSpark AI Developer  
**버전**: 1.0.0
