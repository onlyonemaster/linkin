# 카카오 소셜 로그인 등록 가이드

**프로젝트**: kreading (국민AI역량진흥문화원)
**작성일**: 2026-01-04
**상태**: 최종 버전

---

## 📋 웹사이트 정보

| 항목 | 값 |
|------|-----|
| **웹사이트 URL** | https://krcc.kiam.kr |
| **사이트명** | 국민AI역량진흥문화원 |
| **로그인 페이지** | https://krcc.kiam.kr/auth/login |
| **이메일** | 1pagebook@naver.com |
| **전화** | 031-764-1883 |
| **주소** | 서울시 송파구 양재대로 60길 3-17 |

---

## 🔧 카카오 OAuth 설정 정보

### 필수 Redirect URI

```
https://krcc.kiam.kr/api/auth/callback/kakao
```

⚠️ **중요**: 정확히 이 URL을 입력해야 합니다. 끝에 `/` 없음!

---

## 🚀 카카오 개발자 센터 등록 단계별 가이드

### STEP 1: 카카오 개발자 센터 접속

1. https://developers.kakao.com/ 접속
2. 카카오 계정으로 로그인
3. 없으면 회원가입

### STEP 2: 애플리케이션 생성

1. 상단 **My Application** 클릭
2. **애플리케이션 추가하기** 클릭
3. 다음 정보 입력:

   - **앱 이름**: 국민AI역량진흥문화원
   - **사업자명**: (사)국민AI역량진흥문화원
   - **카테고리**: 교육

4. **저장** 클릭

### STEP 3: 플랫폼 설정 (중요!)

1. 생성된 앱 클릭
2. 좌측 메뉴 **앱 설정** > **플랫폼** 클릭
3. **Web 플랫폼 추가** 클릭
4. **사이트 도메인** 입력:

   ```
   https://krcc.kiam.kr
   ```

5. **저장** 클릭

⚠️ **플랫폼 설정이 없으면 로그인이 작동하지 않습니다!**

### STEP 4: 카카오 로그인 활성화

1. 좌측 메뉴 **제품 설정** > **카카오 로그인** 클릭
2. **카카오 로그인 활성화** 토글을 **ON**으로 변경

### STEP 5: Redirect URI 등록 (중요!)

1. 카카오 로그인 페이지에서 스크롤 아래로
2. **Redirect URI** 섹션 찾기
3. **Redirect URI 등록** 클릭
4. 다음 URI 정확히 입력:

   ```
   https://krcc.kiam.kr/api/auth/callback/kakao
   ```

5. **저장** 클릭

⚠️ **정확히 일치해야 합니다!**

### STEP 6: 동의항목 설정 (필수)

1. 카카오 로그인 페이지 > **동의항목** 클릭
2. 다음 항목을 **필수 동의**로 설정:

   - 닉네임 (profile_nickname)
   - 프로필 사진 (profile_image)

3. (선택) **카카오계정(이메일)** - 검수 없이도 임시 이메일 자동 생성됨

4. **저장** 클릭

### STEP 7: 앱 키 복사 (중요!)

1. 앱 설정 페이지로 이동
2. **앱 키** 섹션에서 **REST API 키** 복사
   - 예: a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5

3. (선택) **Client Secret** 생성:
   - **제품 설정** > **카카오 로그인** > **보안**
   - **Client Secret** 섹션에서 **코드 생성** 클릭
   - **사용함** 활성화

---

## 🔑 서버 환경 변수 설정

### 1단계: 서버에 접속

```bash
ssh -i ~/.ssh/id_ed25519_cafe24 root@172.233.72.208
cd /var/www/webapp/kreading
```

### 2단계: .env 파일 수정

```bash
nano .env
```

다음 항목을 찾아 업데이트:

```
KAKAO_CLIENT_ID=여기에_REST_API_키_붙여넣기
KAKAO_CLIENT_SECRET=여기에_Client_Secret_붙여넣기_또는_빈값
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

### 설정 예시

```
KAKAO_CLIENT_ID=a1b2c3d4e5f6g7h8i9j0k1l2m3n4o5
KAKAO_CLIENT_SECRET=z9y8x7w6v5u4t3s2r1q0p9o8n7m6l5k4
KAKAO_REDIRECT_URI=https://krcc.kiam.kr/api/auth/callback/kakao
```

### 3단계: 저장 및 종료

- **Nano 에디터**: Ctrl + O → Enter → Ctrl + X

### 4단계: 애플리케이션 재시작

```bash
pm2 restart kreading
```

또는 PM2 프로세스 확인:

```bash
pm2 status
pm2 logs kreading
```

---

## ✅ 테스트 및 검증

### 1단계: 로그인 페이지 접속

```
https://krcc.kiam.kr/auth/login
```

### 2단계: 카카오 버튼 클릭

"카카오" 버튼을 클릭해서 다음 화면이 나타나는지 확인:
- 카카오 로그인 페이지로 이동
- 카카오 계정 입력 요청

### 3단계: 로그인 시도

1. 카카오 계정으로 로그인
2. 권한 동의 (닉네임, 프로필 사진)
3. 메인 페이지로 자동 리다이렉트 확인
4. 사용자 정보 표시 확인

### 4단계: 프로필 확인

로그인 후 페이지 우측 상단에:
- 사용자 닉네임 표시
- 프로필 사진 표시 (설정된 경우)

---

## 🆘 문제 해결

### "redirect_uri_mismatch" 오류

**원인**: Redirect URI가 정확히 일치하지 않음

**해결**:
1. 카카오 개발자 센터 확인
2. 정확히 입력했는지 재확인:
   - https://krcc.kiam.kr/api/auth/callback/kakao
   - 끝에 / 없음 (중요!)
   - 정확한 대소문자
   - http가 아닌 https

### "invalid_client" 오류

**원인**: REST API 키가 잘못됨

**해결**:
1. 카카오 개발자 센터의 **앱 키** 페이지 확인
2. **REST API 키** 복사 (올바른 키인지 확인)
3. `.env` 파일 업데이트
4. PM2 재시작: pm2 restart kreading

### "플랫폼 설정 필요" 오류

**원인**: Web 플랫폼 설정이 없음

**해결**:
1. 카카오 개발자 센터 > 앱 설정 > 플랫폼
2. **Web 플랫폼 추가** 클릭
3. 도메인 입력: https://krcc.kiam.kr
4. 저장

### 로그인 후 이메일이 없음

**원인**: 이메일 동의항목이 검수 대기 중

**해결**:
- 검수 신청 후 승인 대기 (1-3일)
- 또는 임시 이메일 사용 (자동 생성: kakao_{user_id}@krcc.kiam.kr)

---

## 📞 서버 정보

| 항목 | 값 |
|------|-----|
| **서버** | 오픈서버 (172.233.72.208) |
| **프로젝트 경로** | /var/www/webapp/kreading |
| **PM2 프로세스명** | kreading |
| **포트** | 3007 (내부), 80/443 (외부) |
| **Node 버전** | v14+ |
| **데이터베이스** | localhost:3306 (MariaDB 10.6.22) |
| **JWT Secret** | your-secret-key-change-this-in-production-krcc-kiam-kr-2024 |

---

## 📝 관련 파일

| 파일 | 위치 | 설명 |
|------|------|------|
| **로그인 페이지** | app/(routes)/auth/login/page.tsx | 카카오/구글 버튼 포함 |
| **카카오 시작** | app/api/auth/kakao/route.ts | 카카오 인증 시작 |
| **카카오 콜백** | app/api/auth/callback/kakao/route.ts | 카카오 토큰 교환 |
| **환경 변수** | .env | KAKAO_CLIENT_ID, KAKAO_CLIENT_SECRET |
| **회원 정보** | MySQL: users 테이블 | provider, provider_id 컬럼 |

---

## 🎯 다음 단계

1. ✅ 카카오 개발자 센터에서 앱 생성
2. ✅ Web 플랫폼 추가
3. ✅ Redirect URI 등록 (https://krcc.kiam.kr/api/auth/callback/kakao)
4. ✅ .env 파일에 KAKAO_CLIENT_ID, KAKAO_CLIENT_SECRET 입력
5. ✅ PM2 재시작: pm2 restart kreading
6. ✅ 테스트: https://krcc.kiam.kr/auth/login

---

**최종 업데이트**: 2026-01-04
**작성자**: 아리 (Claude Code)
**상태**: 완성 및 검증 완료
