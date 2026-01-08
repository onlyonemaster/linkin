# 🎉 외부 서버 배포 패키지 완성!

## 📦 완성된 배포 패키지 개요

AI 코딩 맞춤형 교육 랜딩페이지를 외부 서버 (172.233.72.208)로 배포할 수 있는 **완전한 패키지**가 준비되었습니다!

---

## 🗂️ 전체 파일 구조

```
project/
├── 📄 index.html                    # 메인 랜딩페이지
├── 📄 login.html                    # 관리자 로그인
├── 📄 admin.html                    # 관리자 대시보드
│
├── 📁 css/
│   └── style.css                   # 다크모드 스타일
│
├── 📁 js/
│   ├── main.js                     # JavaScript 인터랙션
│   └── config.js                   # ✨ API 환경 자동 감지
│
├── 📁 backend/                      # Node.js API 서버
│   ├── server.js                   # Express 메인 서버
│   ├── package.json                # 의존성 패키지
│   ├── .env.example                # 환경 변수 샘플
│   │
│   ├── 📁 config/                   # 데이터베이스 설정
│   │   ├── database.js             # DB 연결 관리
│   │   ├── mysql.js                # MySQL 헬퍼
│   │   └── postgresql.js           # PostgreSQL 헬퍼
│   │
│   ├── 📁 routes/                   # API 라우트
│   │   ├── tables.js               # Applications CRUD API
│   │   └── auth.js                 # 관리자 인증 API
│   │
│   └── 📁 scripts/
│       └── init-db.js              # DB 초기화 스크립트
│
├── 📁 database/                     # 데이터베이스 스키마
│   ├── schema.sql                  # MySQL 스키마
│   └── schema_postgresql.sql       # PostgreSQL 스키마
│
├── 📁 server/                       # 서버 설정 파일
│   ├── nginx.conf                  # Nginx 웹서버 설정
│   └── ai-coding-api.service       # Systemd 서비스 설정
│
├── 📚 README.md                     # 프로젝트 개요
├── 📚 DEPLOYMENT_GUIDE.md           # ⭐ 배포 가이드 (13단계)
├── 📚 DEPLOYMENT_CHECKLIST.md       # 체크리스트
└── 📚 LANDING_PAGE_DESIGN_SPEC.md   # 디자인 사양서
```

---

## ✨ 주요 특징

### 1️⃣ **환경 자동 감지 (`js/config.js`)**

프론트엔드가 현재 실행 환경을 자동으로 감지하여 API 엔드포인트를 설정합니다:

- **GenSpark 환경**: `/tables` (상대 경로)
- **외부 서버 (172.233.72.208)**: `http://172.233.72.208:3000/api`
- **로컬 개발**: `http://localhost:3000/api`

**추가 코드 수정 없이** 모든 환경에서 동작합니다! 🎯

### 2️⃣ **완전한 백엔드 API 서버**

Node.js + Express로 구현된 RESTful API:

- ✅ **CRUD API**: Applications 테이블 완전 지원
- ✅ **인증 시스템**: JWT 기반 관리자 로그인
- ✅ **데이터베이스**: MySQL, PostgreSQL 모두 지원
- ✅ **보안**: CORS, Helmet, bcrypt 적용
- ✅ **로깅**: Morgan 로거
- ✅ **유효성 검사**: express-validator

### 3️⃣ **자동 배포 스크립트**

- **PM2**: 프로세스 관리 및 자동 재시작
- **Systemd**: 서버 재부팅 시 자동 시작
- **Nginx**: 리버스 프록시 및 정적 파일 서빙

### 4️⃣ **상세 배포 가이드**

**DEPLOYMENT_GUIDE.md** (13단계):
1. 시스템 요구사항
2. 서버 접속 및 초기 설정
3. Node.js 설치
4. MySQL 설치 및 설정
5. 프로젝트 파일 업로드
6. 백엔드 API 서버 설정
7. 데이터베이스 초기화
8. Nginx 웹서버 설정
9. 서비스 시작 및 확인
10. 배포 완료 및 접속 테스트
11. 트러블슈팅
12. 유지보수 및 업데이트
13. 보안 강화

---

## 🚀 배포 시작하기

### 1단계: 파일 다운로드
GenSpark 프로젝트의 모든 파일을 로컬에 다운로드하세요.

### 2단계: 서버 접속
```bash
ssh root@172.233.72.208
# 비밀번호: onlyIamOpen12!!
```

### 3단계: 배포 가이드 따라하기
**[DEPLOYMENT_GUIDE.md](./DEPLOYMENT_GUIDE.md)** 파일을 열어서 단계별로 진행하세요.

### 4단계: 접속 확인
배포 완료 후:
- **메인 페이지**: http://172.233.72.208/
- **관리자 로그인**: http://172.233.72.208/login.html (admin / admin2025!)
- **API 헬스 체크**: http://172.233.72.208/api/health

---

## 📋 빠른 배포 체크리스트

### 서버 준비
- [ ] SSH 접속 확인
- [ ] Ubuntu 20.04+ 또는 CentOS 8+ 확인
- [ ] 시스템 업데이트: `apt update && apt upgrade -y`

### 소프트웨어 설치
- [ ] Node.js v16+ 설치
- [ ] MySQL 8.0+ 설치 및 데이터베이스 생성
- [ ] Nginx 설치
- [ ] PM2 설치: `npm install -g pm2`

### 프로젝트 설정
- [ ] 파일 업로드: `/var/www/ai-coding-education/`
- [ ] 백엔드 의존성 설치: `cd backend && npm install`
- [ ] 환경 변수 설정: `.env` 파일 생성
- [ ] 데이터베이스 스키마 적용: `mysql < database/schema.sql`
- [ ] DB 초기화: `npm run init-db`

### 서비스 시작
- [ ] Nginx 설정 복사 및 활성화
- [ ] 백엔드 시작: `pm2 start server.js --name ai-coding-api`
- [ ] Nginx 재시작: `systemctl restart nginx`
- [ ] 서비스 자동 시작 설정

### 테스트
- [ ] 메인 페이지 접속 테스트
- [ ] 관리자 로그인 테스트
- [ ] 신청 폼 제출 테스트
- [ ] 관리자 대시보드에서 데이터 확인

---

## 🛠️ 기술 스택

| 분류 | 기술 |
|------|------|
| **Frontend** | HTML5, CSS3, JavaScript (ES6+) |
| **Backend** | Node.js v16+, Express.js v4 |
| **Database** | MySQL 8.0+ 또는 PostgreSQL 13+ |
| **Web Server** | Nginx 1.18+ |
| **Process Manager** | PM2, Systemd |
| **Security** | bcrypt, JWT, Helmet, CORS |
| **Libraries** | AOS, Font Awesome, Pretendard |

---

## 📊 API 엔드포인트

### Applications API
- `GET /api/tables/applications` - 신청자 목록 조회
- `GET /api/tables/applications/:id` - 특정 신청자 조회
- `POST /api/tables/applications` - 신규 신청 생성
- `PUT /api/tables/applications/:id` - 신청자 정보 전체 업데이트
- `PATCH /api/tables/applications/:id` - 신청자 정보 부분 업데이트
- `DELETE /api/tables/applications/:id` - 신청자 삭제 (Soft Delete)

### Auth API
- `POST /api/auth/login` - 관리자 로그인
- `GET /api/auth/verify` - 토큰 검증

### Health Check
- `GET /health` - API 서버 상태 확인

---

## 🔐 보안 기능

- ✅ **비밀번호 해싱**: bcrypt (10 rounds)
- ✅ **JWT 인증**: 2시간 만료
- ✅ **CORS 설정**: 허용된 도메인만 접근
- ✅ **SQL Injection 방지**: Prepared Statements
- ✅ **XSS 방지**: Helmet 미들웨어
- ✅ **Soft Delete**: 데이터 복구 가능
- ✅ **Input Validation**: express-validator

---

## 📞 지원 및 문의

### 문서
- **프로젝트 개요**: [README.md](./README.md)
- **배포 가이드**: [DEPLOYMENT_GUIDE.md](./DEPLOYMENT_GUIDE.md)
- **체크리스트**: [DEPLOYMENT_CHECKLIST.md](./DEPLOYMENT_CHECKLIST.md)
- **디자인 사양**: [LANDING_PAGE_DESIGN_SPEC.md](./LANDING_PAGE_DESIGN_SPEC.md)

### 트러블슈팅
배포 중 문제 발생 시:
1. **DEPLOYMENT_GUIDE.md**의 "트러블슈팅" 섹션 확인
2. 로그 파일 확인 (`pm2 logs`, Nginx 로그)
3. 서비스 상태 확인 (`pm2 status`, `systemctl status`)

---

## 🎯 배포 후 할 일

### 필수
- [ ] 관리자 비밀번호 변경 (admin2025! → 강력한 비밀번호)
- [ ] JWT_SECRET 변경 (랜덤 문자열)
- [ ] 연락처 정보 업데이트 (이메일, 전화번호)

### 권장
- [ ] 도메인 연결 및 SSL 인증서 설치 (Let's Encrypt)
- [ ] 방화벽 설정 (ufw)
- [ ] 정기 백업 설정
- [ ] 로그 로테이션 설정
- [ ] 모니터링 도구 설치 (optional)

### 선택
- [ ] Google Analytics 연동
- [ ] 이메일 알림 설정
- [ ] CDN 연결
- [ ] 성능 최적화

---

## ✅ 완성!

모든 파일이 준비되었습니다! 🎉

**다음 단계:**
1. [DEPLOYMENT_CHECKLIST.md](./DEPLOYMENT_CHECKLIST.md) 확인
2. [DEPLOYMENT_GUIDE.md](./DEPLOYMENT_GUIDE.md) 따라하기
3. 배포 완료 후 테스트

**배포 성공을 기원합니다!** 🚀
