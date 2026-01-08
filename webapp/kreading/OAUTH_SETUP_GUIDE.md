# OAuth 소셜 로그인 설정 가이드

## 📋 개요

국민독서인지문화원 웹사이트에 구글(Google) 및 카카오(Kakao) 소셜 로그인 기능이 구현되었습니다.  
이 문서는 OAuth 인증을 활성화하기 위해 필요한 설정 절차를 안내합니다.

---

## 🔧 구현된 기능

### ✅ 완료된 작업
1. **데이터베이스 스키마 업데이트**
   - `users` 테이블에 OAuth 지원 컬럼 추가:
     - `provider` (VARCHAR 50): OAuth 제공자 (google, kakao, local)
     - `provider_id` (VARCHAR 255): OAuth 제공자 사용자 ID
     - `profile_image` (VARCHAR 500): 사용자 프로필 이미지 URL

2. **API 엔드포인트 구현**
   - `/api/auth/google` - Google OAuth 인증 시작
   - `/api/auth/callback/google` - Google OAuth 콜백
   - `/api/auth/kakao` - Kakao OAuth 인증 시작
   - `/api/auth/callback/kakao` - Kakao OAuth 콜백

3. **로그인 페이지 UI 업데이트**
   - 구글 및 카카오 로그인 버튼 활성화
   - OAuth 에러 메시지 표시 기능 추가

---

## 🚀 설정 절차

### 1. Google OAuth 설정

#### 1.1 Google Cloud Console 접속
1. [Google Cloud Console](https://console.cloud.google.com/) 접속
2. 프로젝트 생성 또는 기존 프로젝트 선택

#### 1.2 OAuth 동의 화면 구성
1. **좌측 메뉴**: APIs & Services > OAuth consent screen
2. **User Type 선택**: External (외부) 선택
3. **앱 정보 입력**:
   - **앱 이름**: 국민독서인지문화원
   - **사용자 지원 이메일**: 1pagebook@naver.com
   - **앱 도메인**:
     - 홈페이지: `https://krcc.kiam.kr`
     - 개인정보처리방침: `https://krcc.kiam.kr/privacy`
     - 서비스 약관: `https://krcc.kiam.kr/terms`
   - **승인된 도메인**: `krcc.kiam.kr` 추가
   - **개발자 연락처 이메일**: 1pagebook@naver.com

4. **범위(Scopes) 설정**:
   - `.../auth/userinfo.email` 추가
   - `.../auth/userinfo.profile` 추가
   - `openid` 추가

5. **테스트 사용자 추가** (출시 전):
   - 테스트할 Google 계정 이메일 추가

#### 1.3 OAuth 클라이언트 ID 생성
1. **좌측 메뉴**: APIs & Services > Credentials
2. **Create Credentials** > OAuth client ID
3. **애플리케이션 유형**: 웹 애플리케이션
4. **이름**: 국민독서인지문화원 Web Client
5. **승인된 자바스크립트 원본**:
   ```
   https://krcc.kiam.kr
   ```
6. **승인된 리디렉션 URI**:
   ```
   https://krcc.kiam.kr/api/auth/callback/google
   ```
7. **생성** 클릭
8. **클라이언트 ID**와 **클라이언트 보안 비밀** 복사

#### 1.4 환경 변수 설정
`.env` 파일에 아래 값을 입력:
```bash
GOOGLE_CLIENT_ID=생성된_클라이언트_ID
GOOGLE_CLIENT_SECRET=생성된_클라이언트_보안_비밀
GOOGLE_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/google
```

#### 1.5 앱 출시 (선택사항)
- **OAuth consent screen** > **Publishing status** > **Publish App**
- 출시하지 않으면 테스트 사용자만 로그인 가능 (최대 100명)

---

### 2. Kakao OAuth 설정

#### 2.1 Kakao Developers 접속
1. [Kakao Developers](https://developers.kakao.com/) 접속
2. 카카오 계정으로 로그인

#### 2.2 애플리케이션 추가
1. **내 애플리케이션** > **애플리케이션 추가하기**
2. **앱 정보 입력**:
   - **앱 이름**: 국민독서인지문화원
   - **사업자명**: (사)국민독서인지문화원
   - **카테고리**: 교육

#### 2.3 플랫폼 설정
1. **앱 설정** > **플랫폼**
2. **Web 플랫폼 등록**:
   - **사이트 도메인**: `https://krcc.kiam.kr`

#### 2.4 Redirect URI 등록
1. **제품 설정** > **카카오 로그인**
2. **카카오 로그인 활성화**: ON
3. **Redirect URI 등록**:
   ```
   https://krcc.kiam.kr/api/auth/callback/kakao
   ```

#### 2.5 동의항목 설정
1. **제품 설정** > **카카오 로그인** > **동의항목**
2. **필수 동의**:
   - 닉네임 (profile_nickname)
   - 프로필 사진 (profile_image)
3. **선택 동의** (이메일 수집 시):
   - 카카오계정(이메일) (account_email)
   
   ⚠️ **참고**: 이메일 수집은 Kakao 검수가 필요합니다. 검수 없이는 이메일을 받을 수 없습니다.

#### 2.6 앱 키 확인
1. **앱 설정** > **앱 키**
2. **REST API 키** 복사

#### 2.7 Client Secret 생성 (선택사항, 보안 강화)
1. **제품 설정** > **카카오 로그인** > **보안**
2. **Client Secret 코드 생성**: 활성화
3. **생성** 클릭 후 코드 복사

#### 2.8 환경 변수 설정
`.env` 파일에 아래 값을 입력:
```bash
KAKAO_CLIENT_ID=REST_API_키
KAKAO_CLIENT_SECRET=생성된_Client_Secret_코드_또는_빈값
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

⚠️ **참고**: Client Secret을 생성하지 않은 경우, `KAKAO_CLIENT_SECRET`는 비워둬도 됩니다.

#### 2.9 비즈니스 인증 (선택사항)
- 이메일 수집, 프로필 이미지 등 추가 정보를 수집하려면 비즈니스 인증 필요
- **앱 설정** > **비즈니스** > **인증 신청**

---

## 🔐 환경 변수 최종 확인

`.env` 파일에 아래 모든 값이 설정되어 있는지 확인:

```bash
# 기존 설정
DB_HOST=localhost
DB_PORT=3306
DB_USER=root
DB_PASSWORD=onlyOpen12dbdb
DB_NAME=kreadingdb
JWT_SECRET=your-secret-key-change-this-in-production-krcc-kiam-kr-2024
NEXT_PUBLIC_SITE_URL=https://krcc.kiam.kr
NEXT_PUBLIC_SITE_NAME=국민AI역량진흥문화원
PORT=3007
NODE_ENV=production

# OAuth 설정 (구글)
GOOGLE_CLIENT_ID=your-google-client-id-here
GOOGLE_CLIENT_SECRET=your-google-client-secret-here
GOOGLE_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/google

# OAuth 설정 (카카오)
KAKAO_CLIENT_ID=your-kakao-rest-api-key-here
KAKAO_CLIENT_SECRET=your-kakao-client-secret-here
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

---

## 📝 체크리스트

### Google OAuth 설정
- [ ] Google Cloud Console 프로젝트 생성
- [ ] OAuth 동의 화면 구성 완료
- [ ] OAuth 클라이언트 ID 생성
- [ ] 리디렉션 URI 등록: `https://krcc.kiam.kr/api/auth/callback/google`
- [ ] `.env` 파일에 `GOOGLE_CLIENT_ID` 설정
- [ ] `.env` 파일에 `GOOGLE_CLIENT_SECRET` 설정
- [ ] 테스트 사용자 추가 (출시 전)
- [ ] 앱 출시 (선택사항)

### Kakao OAuth 설정
- [ ] Kakao Developers 애플리케이션 생성
- [ ] 플랫폼 Web 등록: `https://krcc.kiam.kr`
- [ ] 카카오 로그인 활성화
- [ ] 리디렉션 URI 등록: `https://krcc.kiam.kr/api/auth/callback/kakao`
- [ ] 동의항목 설정 (닉네임, 프로필 사진 필수)
- [ ] `.env` 파일에 `KAKAO_CLIENT_ID` 설정
- [ ] `.env` 파일에 `KAKAO_CLIENT_SECRET` 설정 (선택)
- [ ] 이메일 수집 검수 신청 (선택사항)

### 배포
- [ ] 환경 변수 서버에 반영
- [ ] 애플리케이션 빌드 및 재시작
- [ ] 로그인 페이지에서 구글/카카오 버튼 동작 확인

---

## 🧪 테스트 방법

### 1. 로컬 테스트 (개발 환경)
로컬 환경에서 테스트하려면 리디렉션 URI를 `http://localhost:3007/api/auth/callback/google` 및 `http://localhost:3007/api/auth/callback/kakao`로 추가 등록 필요.

### 2. 프로덕션 테스트
1. https://krcc.kiam.kr/auth/login 접속
2. **구글** 또는 **카카오** 버튼 클릭
3. OAuth 제공자의 로그인 페이지에서 인증
4. 로그인 성공 후 메인 페이지로 리디렉션 확인

---

## ⚠️ 주의사항

### Google OAuth
1. **도메인 소유 확인**: Google Search Console에서 도메인 소유권 확인 필요
2. **앱 검토**: 민감한 범위(Scopes)를 사용하려면 Google 검토 필요
3. **할당량**: 무료 사용자는 일일 10,000 요청 제한

### Kakao OAuth
1. **이메일 수집**: 비즈니스 인증 및 검수 필요
2. **사업자 정보**: 법인 사업자 정보 필요 (사업자등록번호: 140-82-03053)
3. **개인정보처리방침**: 사이트에 개인정보처리방침 필수

---

## 🆘 문제 해결

### "redirect_uri_mismatch" 오류
- **원인**: 등록된 Redirect URI와 요청 URI가 일치하지 않음
- **해결**: OAuth 콘솔에서 정확한 URI 등록 확인
  - Google: `https://krcc.kiam.kr/api/auth/callback/google`
  - Kakao: `https://krcc.kiam.kr/api/auth/callback/kakao`

### "invalid_client" 오류
- **원인**: Client ID 또는 Client Secret이 잘못됨
- **해결**: `.env` 파일의 클라이언트 정보 재확인

### 이메일이 수집되지 않음 (Kakao)
- **원인**: 이메일 동의항목 검수가 완료되지 않음
- **해결**: 
  1. Kakao Developers에서 이메일 수집 검수 신청
  2. 검수 완료 전까지는 `kakao_{provider_id}@krcc.kiam.kr` 형식의 이메일 사용

### 로그인 후 토큰이 저장되지 않음
- **원인**: 쿠키 설정 문제 (HTTPS, SameSite)
- **해결**: 
  - 프로덕션 환경에서는 HTTPS 사용 필수
  - `.env`에서 `NODE_ENV=production` 확인

---

## 📞 지원 및 문의

- **웹사이트**: https://krcc.kiam.kr
- **이메일**: 1pagebook@naver.com
- **전화**: 031-764-1883

---

## 📚 참고 자료

- [Google OAuth 2.0 가이드](https://developers.google.com/identity/protocols/oauth2)
- [Kakao 로그인 가이드](https://developers.kakao.com/docs/latest/ko/kakaologin/common)
- [Next.js API Routes](https://nextjs.org/docs/api-routes/introduction)

---

**작성일**: 2026-01-03  
**작성자**: GenSpark AI Developer  
**버전**: 1.0.0
