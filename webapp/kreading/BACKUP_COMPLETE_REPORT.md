# 백업 완료 보고서

## 📅 백업 정보
- **백업 일시**: 2026-01-04 14:15 KST
- **백업 담당자**: GenSpark AI Developer
- **프로젝트**: 국민독서인지문화원 (kreading)
- **사이트**: https://krcc.kiam.kr

---

## ✅ 백업 완료 항목

### 1. GitHub 푸시 ✅
- **브랜치**: genspark_ai_developer
- **원격 저장소**: https://github.com/onlyonemain/openserver
- **상태**: Everything up-to-date
- **최신 커밋**: deef90a8

**푸시된 내용**:
- OAuth 소셜 로그인 구현 (Google, Kakao)
- 로그인 페이지 업데이트
- 위치 정보 업데이트 (주소, 연락처, 교통편)
- 브랜딩 업데이트 ((사) 접두사 추가)
- 상세 문서 (OAuth 설정 가이드, 등록 정보 등)

### 2. 데이터베이스 백업 ✅

#### 전체 백업 (스키마 + 데이터)
- **파일명**: `kreadingdb_backup_20260104_141435.sql`
- **위치**: `/var/www/webapp/kreading/backups/`
- **크기**: 71 KB
- **데이터베이스**: kreadingdb
- **테이블 수**: 전체 (users, settings, admin_users 등)
- **백업 내용**: 
  - 스키마 구조
  - 모든 데이터
  - OAuth 관련 컬럼 포함

#### 스키마 백업 (구조만)
- **파일명**: `kreadingdb_schema_20260104_141456.sql`
- **위치**: `/var/www/webapp/kreading/backups/`
- **크기**: 35 KB
- **백업 내용**: 
  - 테이블 구조
  - 인덱스
  - 제약조건
  - 트리거 및 프로시저

### 3. 소스 코드 백업 ✅
- **백업 폴더명**: `kreading_backup_20260104_141456`
- **위치**: `/var/www/webapp/kreading_backup_20260104_141456/`
- **크기**: 834 MB
- **백업 내용**:
  - 전체 소스 코드
  - node_modules 포함
  - .next 빌드 파일 포함
  - public 리소스 포함
  - 모든 설정 파일 포함

### 4. 환경 설정 파일 백업 ✅
- **백업 폴더명**: `config_backup_20260104_141517`
- **위치**: `/var/www/webapp/kreading/backups/config_backup_20260104_141517/`
- **백업된 파일**:
  - `.env.backup` - 환경 변수 (DB 설정, OAuth 키 등)
  - `package.json` - 패키지 의존성
  - `next.config.js` - Next.js 설정
  - `tsconfig.json` - TypeScript 설정

---

## 📊 백업 상세 정보

### 데이터베이스 정보
```
데이터베이스명: kreadingdb
호스트: localhost
포트: 3306
사용자: root
```

**주요 테이블**:
1. `users` - 사용자 정보 (OAuth 컬럼 포함)
   - id, email, password, name, phone
   - provider, provider_id, profile_image (OAuth)
   - is_active, last_login_at, created_at, updated_at

2. `admin_users` - 관리자 정보
   - id, email, password, name, role
   - is_active, last_login_at, created_at, updated_at

3. `settings` - 사이트 설정
   - id, setting_key, setting_value
   - created_at, updated_at

### 소스 코드 구조
```
kreading/
├── app/                      # Next.js App Router
│   ├── (routes)/            # 사용자 페이지
│   │   ├── auth/           # 인증 페이지 (로그인, 회원가입)
│   │   ├── about/          # 기관 소개, 오시는 길
│   │   ├── programs/       # 프로그램 안내
│   │   └── ...
│   ├── api/                # API 라우트
│   │   ├── auth/          # 인증 API (OAuth 포함)
│   │   ├── admin/         # 관리자 API
│   │   └── ...
│   ├── admin/             # 관리자 페이지
│   └── components/        # 재사용 컴포넌트
├── lib/                   # 라이브러리 및 유틸리티
│   ├── db.ts             # 데이터베이스 연결
│   ├── auth.ts           # JWT 인증
│   └── config/           # 설정 파일
├── public/               # 정적 파일
├── backups/              # 백업 파일 (새로 생성)
├── .env                  # 환경 변수
├── package.json          # 패키지 의존성
├── next.config.js        # Next.js 설정
└── tsconfig.json         # TypeScript 설정
```

### 환경 변수 (.env)
```bash
# 데이터베이스 설정
DB_HOST=localhost
DB_PORT=3306
DB_USER=root
DB_PASSWORD=onlyOpen12dbdb
DB_NAME=kreadingdb

# JWT 설정
JWT_SECRET=your-secret-key-change-this-in-production-krcc-kiam-kr-2024

# 사이트 정보
NEXT_PUBLIC_SITE_URL=https://krcc.kiam.kr
NEXT_PUBLIC_SITE_NAME=국민AI역량진흥문화원

# 서버 포트
PORT=3007

# 개발 환경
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

## 🔐 보안 사항

### 민감 정보 포함 파일
⚠️ 다음 파일들은 민감한 정보를 포함하고 있으므로 보안에 주의하세요:

1. **`.env.backup`** - 환경 변수
   - 데이터베이스 비밀번호
   - JWT 시크릿 키
   - OAuth 클라이언트 ID 및 Secret

2. **데이터베이스 백업 파일**
   - 사용자 정보 (이메일, 암호화된 비밀번호)
   - 관리자 정보
   - 사이트 설정

### 권장 사항
- ✅ 백업 파일은 안전한 장소에 보관
- ✅ 백업 폴더의 접근 권한 제한
- ✅ 정기적인 백업 수행 (최소 주 1회)
- ✅ 백업 파일 암호화 고려

---

## 📍 백업 파일 위치

### GitHub
- **저장소**: https://github.com/onlyonemain/openserver
- **브랜치**: genspark_ai_developer
- **Pull Request**: https://github.com/onlyonemain/openserver/pull/1

### 로컬 서버
1. **소스 코드 백업**:
   ```
   /var/www/webapp/kreading_backup_20260104_141456/
   ```

2. **데이터베이스 백업**:
   ```
   /var/www/webapp/kreading/backups/kreadingdb_backup_20260104_141435.sql
   /var/www/webapp/kreading/backups/kreadingdb_schema_20260104_141456.sql
   ```

3. **환경 설정 백업**:
   ```
   /var/www/webapp/kreading/backups/config_backup_20260104_141517/
   ```

---

## 🔄 복원 방법

### 1. 소스 코드 복원
```bash
# 백업 폴더에서 복원
cd /var/www/webapp
cp -r kreading_backup_20260104_141456 kreading_restored

# 또는 GitHub에서 클론
git clone https://github.com/onlyonemain/openserver.git
cd openserver
git checkout genspark_ai_developer
```

### 2. 데이터베이스 복원
```bash
# 전체 복원 (스키마 + 데이터)
mysql -u root -p'onlyOpen12dbdb' kreadingdb < backups/kreadingdb_backup_20260104_141435.sql

# 또는 스키마만 복원
mysql -u root -p'onlyOpen12dbdb' kreadingdb < backups/kreadingdb_schema_20260104_141456.sql
```

### 3. 환경 설정 복원
```bash
# .env 파일 복원
cd /var/www/webapp/kreading
cp backups/config_backup_20260104_141517/.env.backup .env
```

### 4. 의존성 설치 및 실행
```bash
cd /var/www/webapp/kreading
npm install
npm run build
pm2 restart kreading
```

---

## 📋 체크리스트

### 백업 완료 확인
- [x] GitHub에 최신 코드 푸시
- [x] 데이터베이스 전체 백업
- [x] 데이터베이스 스키마 백업
- [x] 소스 코드 백업 폴더 생성
- [x] 환경 설정 파일 백업
- [x] 백업 파일 위치 확인
- [x] 백업 파일 크기 확인
- [x] 백업 보고서 작성

### 복원 테스트 권장
- [ ] 백업 파일 압축 (tar.gz)
- [ ] 원격 저장소에 백업 파일 업로드
- [ ] 복원 절차 테스트
- [ ] 백업 자동화 스크립트 작성

---

## 📞 문의

- **웹사이트**: https://krcc.kiam.kr
- **이메일**: 1pagebook@naver.com
- **전화**: 031-764-1883

---

**작성일**: 2026-01-04 14:15 KST  
**작성자**: GenSpark AI Developer  
**버전**: 1.0.0
