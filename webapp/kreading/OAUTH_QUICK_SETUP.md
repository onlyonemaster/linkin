# OAuth 소셜 로그인 빠른 설정 가이드

## 🎯 준비물

### 1. Google OAuth 준비물
- [ ] Google 계정
- [ ] 사이트 도메인: `https://krcc.kiam.kr`
- [ ] 이메일: `1pagebook@naver.com`
- [ ] 개인정보처리방침 URL: `https://krcc.kiam.kr/privacy`
- [ ] 서비스 약관 URL: `https://krcc.kiam.kr/terms`

### 2. Kakao OAuth 준비물
- [ ] Kakao 계정
- [ ] 사업자 정보: (사)국민독서인지문화원
- [ ] 사업자등록번호: 140-82-03053
- [ ] 사이트 도메인: `https://krcc.kiam.kr`
- [ ] 이메일: `1pagebook@naver.com`

---

## ⚡ 빠른 설정 (Google)

### 1단계: Google Cloud Console
1. https://console.cloud.google.com/ 접속
2. 프로젝트 생성 → **"국민독서인지문화원"**

### 2단계: OAuth 동의 화면
1. **APIs & Services** → **OAuth consent screen**
2. **External** 선택 → 다음
3. 입력:
   - 앱 이름: `국민독서인지문화원`
   - 이메일: `1pagebook@naver.com`
   - 홈페이지: `https://krcc.kiam.kr`
   - 개인정보처리방침: `https://krcc.kiam.kr/privacy`
   - 약관: `https://krcc.kiam.kr/terms`
   - 승인된 도메인: `krcc.kiam.kr`
4. **Scopes** → Add or Remove Scopes:
   - `email`
   - `profile`
   - `openid`
5. **Save and Continue**

### 3단계: 클라이언트 ID 생성
1. **Credentials** → **Create Credentials** → **OAuth client ID**
2. **Web application** 선택
3. 이름: `국민독서인지문화원 Web Client`
4. **Authorized redirect URIs**:
   ```
   https://krcc.kiam.kr/api/auth/callback/google
   ```
5. **CREATE** → **클라이언트 ID**와 **비밀번호** 복사

### 4단계: .env 파일 설정
```bash
GOOGLE_CLIENT_ID=여기에_클라이언트_ID_붙여넣기
GOOGLE_CLIENT_SECRET=여기에_클라이언트_SECRET_붙여넣기
GOOGLE_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/google
```

---

## ⚡ 빠른 설정 (Kakao)

### 1단계: Kakao Developers
1. https://developers.kakao.com/ 접속
2. 카카오 계정으로 로그인

### 2단계: 애플리케이션 추가
1. **내 애플리케이션** → **애플리케이션 추가하기**
2. 입력:
   - 앱 이름: `국민독서인지문화원`
   - 사업자명: `(사)국민독서인지문화원`
   - 카테고리: `교육`

### 3단계: 플랫폼 및 리디렉션 URI 설정
1. **앱 설정** → **플랫폼** → **Web 플랫폼 등록**
   - 사이트 도메인: `https://krcc.kiam.kr`
2. **제품 설정** → **카카오 로그인** → **활성화 ON**
3. **Redirect URI 등록**:
   ```
   https://krcc.kiam.kr/api/auth/callback/kakao
   ```

### 4단계: 동의항목 설정
1. **제품 설정** → **카카오 로그인** → **동의항목**
2. **필수 동의**로 설정:
   - 닉네임
   - 프로필 사진
3. (선택) **카카오계정(이메일)** → 검수 필요

### 5단계: 앱 키 복사
1. **앱 설정** → **앱 키**
2. **REST API 키** 복사

### 6단계: .env 파일 설정
```bash
KAKAO_CLIENT_ID=여기에_REST_API_키_붙여넣기
KAKAO_CLIENT_SECRET=
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

---

## 🚀 배포 및 테스트

### 1. 환경 변수 반영
```bash
cd /var/www/webapp/kreading
nano .env  # 위에서 복사한 값 붙여넣기
```

### 2. 애플리케이션 재시작
```bash
npm run build
pm2 restart kreading
```

### 3. 테스트
1. https://krcc.kiam.kr/auth/login 접속
2. **구글** 버튼 클릭 → 로그인 테스트
3. **카카오** 버튼 클릭 → 로그인 테스트

---

## 🔍 빠른 문제 해결

| 오류 | 해결 방법 |
|------|-----------|
| `redirect_uri_mismatch` | Redirect URI가 정확히 일치하는지 확인 |
| `invalid_client` | Client ID/Secret 재확인 |
| `unauthorized_client` | OAuth 동의 화면 설정 확인 |
| 이메일 수집 안됨 (Kakao) | 검수 신청 또는 임시 이메일 사용 |

---

## 📋 설정 완료 후

✅ **구글 로그인 작동**  
✅ **카카오 로그인 작동**  
✅ **데이터베이스에 사용자 자동 등록**  
✅ **JWT 토큰 발급 및 쿠키 저장**  
✅ **로그인 후 메인 페이지로 리디렉션**

---

**상세 가이드**: [OAUTH_SETUP_GUIDE.md](./OAUTH_SETUP_GUIDE.md) 참고

**작성일**: 2026-01-03  
**작성자**: GenSpark AI Developer
