# 🌐 서버 서비스 종합 분석 보고서
**생성일**: 2025-12-28  
**서버 IP**: 172.233.72.208  
**분석자**: 아리 (AI Assistant)

---

## 📊 1. 웹 서버 현황

### 1.1 실행 상태

| 웹 서버 | 상태 | 자동 시작 | 포트 |
|---------|------|-----------|------|
| **Apache (httpd)** | ✅ Running | ✅ Enabled | 80, 443, 8080, 8443 |
| **Nginx** | ⏹️ Stopped | ❌ Disabled | - |

**현재**: Apache 단독 운영 중

---

## 🌐 2. 도메인 및 서비스 목록

### 2.1 kiam.kr 서브도메인 (와일드카드 SSL)

| # | 도메인 | 경로 | 포트 | 백엔드 | SSL | 상태 |
|---|--------|------|------|--------|-----|------|
| 1 | **krcc.kiam.kr** | /var/www/webapp/kreading/public | 80,443 | - | fullchain.pem | ✅ **NEW** |
| 2 | mis.kiam.kr | /var/www/html/mis/public | 80,443 | PHP-FPM | fullchain.pem | ✅ Active |
| 3 | makeup.kiam.kr | /var/www/webapp/makeup/backend/public | 80,443 | Port 7000 | fullchain.pem | ✅ Active |
| 4 | openwp.kiam.kr | /var/www/openwp_kiam | 80,443 | Port 3100 | openwp.crt | ✅ Active |
| 5 | open.kiam.kr | /var/www/html/onlysun | 80,443 | Port 3001 | - | ✅ Active |
| 6 | onlyreader.kiam.kr | /var/www/html/onlysun/webapp/onlyreader-v2/frontend/dist | 80,443 | Port 4000 | - | ✅ Active |
| 7 | cleanpad.kiam.kr | /var/www/html/padpad | 80,443 | - | Let's Encrypt | ✅ Active |

### 2.2 독립 도메인 (별도 SSL)

| # | 도메인 | 경로 | 포트 | 백엔드 | SSL | 상태 |
|---|--------|------|------|--------|-----|------|
| 8 | airich.kr | /var/www/ai-survey-master/public | 80,443 | Port 8000 | Let's Encrypt | ✅ Active |
| 9 | aifeex-rich.kr | /var/www/html/ast | 80,443 | - | Let's Encrypt | ✅ Active |
| 10 | iamstore.kr | /var/www/html/livehot | 80,443 | Port 3000 | Let's Encrypt | ✅ Active |

---

## 🔐 3. SSL 인증서 상세

### 3.1 와일드카드 인증서 (*.kiam.kr)

| 파일 | 경로 | 인증 도메인 | 발급기관 | 만료일 | 사용처 |
|------|------|-------------|----------|--------|--------|
| fullchain.pem | /var/www/kiam_ssl/ | *.kiam.kr | Sectigo RSA | 2026-03-07 | krcc, mis, makeup |
| fullchain_kiam.pem | /var/www/kiam_ssl/ | *.kiam.kr | Sectigo RSA | 2026-03-07 | (백업) |
| privkey_nopass.pem | /var/www/kiam_ssl/ | - | - | - | 대부분 서비스 |
| privkey.pem | /var/www/kiam_ssl/ | - | - | - | krcc (새 설정) |

### 3.2 개별 도메인 인증서

| 도메인 | 인증서 위치 | 발급 | 갱신 방식 |
|--------|-------------|------|-----------|
| openwp.kiam.kr | /var/www/kiam_ssl/openwp.crt | Self-signed | 수동 |
| airich.kr | /etc/letsencrypt/live/airich.kr/ | Let's Encrypt | 자동 |
| aifeex-rich.kr | /etc/letsencrypt/live/aifeex-rich.kr/ | Let's Encrypt | 자동 |
| cleanpad.kiam.kr | /etc/letsencrypt/live/cleanpad.kiam.kr/ | Let's Encrypt | 자동 |
| iamstore.kr | /etc/letsencrypt/live/iamstore.kr/ | Let's Encrypt | 자동 |

---

## 🚀 4. Node.js 백엔드 서비스 (PM2)

| ID | 서비스명 | 경로 | 포트 | 연결 도메인 | 상태 | 재시작 횟수 |
|----|----------|------|------|-------------|------|-------------|
| 0 | calculator | /home/open/calculator | 3000 | iamstore.kr /api | ✅ Online | 0 |
| 1 | lifelog-api | /root/backend | 5000 | - | ✅ Online | 8 |
| 4 | onlyreader-api | /var/www/html/onlysun/webapp/onlyreader-v2/backend | 4000 | onlyreader.kiam.kr | ✅ Online | 21 |
| 5 | pink-calc-backend | - | - | open.kiam.kr /cal/api | ✅ Online | 6350 |
| 7 | aimatch-api | /var/www/openwp_kiam/landing/aimatch/backend | 3100 | openwp.kiam.kr | ✅ Online | 10 |
| 8 | homemaker-api | /var/www/webapp/homemaker/backend | 7000 | makeup.kiam.kr | ✅ Online | 8 |
| 12 | **kreading** | /var/www/webapp/kreading | **3007** | **krcc.kiam.kr** (예정) | ✅ Online | 0 |

---

## 🔌 5. 포트 사용 현황

| 포트 | 서비스 | 프로토콜 | 설명 |
|------|--------|----------|------|
| **80** | Apache | HTTP | 모든 HTTP 요청 (HTTPS로 리다이렉트) |
| **443** | Apache | HTTPS | 모든 HTTPS 요청 |
| **8080** | Apache | HTTP | 내부 (127.0.0.1) |
| **8443** | Apache | HTTPS | 내부 (127.0.0.1) |
| 3000 | Node.js | HTTP | calculator (iamstore.kr) |
| 3001 | Node.js | HTTP | pink-calc (open.kiam.kr /cal/api) |
| 3002 | Node.js | HTTP | 미확인 서비스 |
| 3007 | Node.js | HTTP | **kreading (krcc.kiam.kr)** |
| 3100 | Node.js | HTTP | aimatch-api (openwp.kiam.kr) |
| 4000 | Node.js | HTTP | onlyreader-api |
| 5000 | Node.js | HTTP | lifelog-api |
| 6000 | Node.js | HTTP | 미확인 서비스 |
| 7000 | Node.js | HTTP | homemaker-api (makeup.kiam.kr) |
| 8000 | Python | HTTP | aiplan (airich.kr /aiplan/api) |

---

## 📁 6. 프로젝트 경로 맵

### 6.1 주요 프로젝트

```
/var/www/
├── webapp/
│   ├── kreading/              ← 🆕 국민AI역량진흥문화원 (krcc.kiam.kr)
│   │   ├── public/            ← 현재 정적 HTML
│   │   ├── app/               ← Next.js 14 앱
│   │   └── database/          ← DB 스키마
│   ├── makeup/                ← makeup.kiam.kr
│   │   └── backend/
│   └── homemaker/             ← homemaker API
│       └── backend/
├── html/
│   ├── mis/public/            ← mis.kiam.kr (PHP)
│   ├── padpad/                ← cleanpad.kiam.kr
│   ├── onlysun/               ← open.kiam.kr
│   │   ├── webapp/
│   │   │   └── onlyreader-v2/ ← onlyreader.kiam.kr
│   │   └── cal/webapp/dist/   ← 계산기 (/cal)
│   ├── livehot/               ← iamstore.kr
│   └── ast/                   ← aifeex-rich.kr
├── openwp_kiam/               ← openwp.kiam.kr
│   └── landing/aimatch/
└── ai-survey-master/public/   ← airich.kr
```

---

## ⚙️ 7. 데이터베이스

| DB 이름 | 용도 | 상태 |
|---------|------|------|
| kreadingdb | 국민AI역량진흥문화원 | ✅ 신규 생성 |
| mis | MIS 시스템 | ✅ 활성 |
| (기타 DB 확인 필요) | - | - |

---

## 🔔 8. 주요 발견 사항

### ✅ 정상 작동 중
- Apache가 모든 도메인을 안정적으로 서비스
- PM2로 7개 Node.js 서비스 관리 중
- SSL 인증서 대부분 정상 (2026-03-07까지 유효)

### ⚠️ 주의 필요
1. **openwp.kiam.kr**: Self-signed 인증서 사용 (보안 경고 발생 가능)
2. **pink-calc-backend**: 재시작 6350회 - 안정성 문제 가능성
3. **onlyreader-api**: 재시작 21회 - 모니터링 필요
4. **kreading (krcc.kiam.kr)**: Next.js Internal Server Error - 수정 필요

### 🔴 긴급
- **와일드카드 SSL 인증서 만료**: 2026년 3월 7일 (약 2개월 남음)
- **갱신 계획 수립 필요**

---

## 📝 9. 권장 사항

### 우선순위 HIGH
1. ✅ **krcc.kiam.kr 활성화 완료**
2. 🔄 kreading Next.js 에러 수정
3. 📅 SSL 인증서 갱신 일정 수립
4. 🔐 openwp.kiam.kr 인증서를 Let's Encrypt로 교체

### 우선순위 MEDIUM
1. pink-calc-backend 안정성 점검
2. onlyreader-api 재시작 원인 분석
3. 미확인 Node.js 서비스 (포트 3002, 6000) 확인
4. 사용하지 않는 서비스 정리

### 우선순위 LOW
1. PM2 버전 업데이트 (6.0.5 → 6.0.14)
2. Apache 로그 정기 백업 설정
3. 모니터링 시스템 구축

---

## 📌 10. 빠른 참조

### 서비스 재시작 명령어
```bash
# Apache 재시작
systemctl restart httpd

# PM2 서비스 재시작
pm2 restart [ID or name]

# 모든 PM2 서비스 재시작
pm2 restart all
```

### 로그 확인
```bash
# Apache 로그
tail -f /var/log/httpd/[domain]-error.log

# PM2 로그
pm2 logs [name]

# 데이터베이스 로그
tail -f /var/log/mysql/error.log
```

---

## 🎯 현재 작업 중: krcc.kiam.kr

**상태**: ✅ 정적 페이지 배포 완료  
**URL**: https://krcc.kiam.kr  
**Next.js 배포**: 🔄 진행 중 (Internal Server Error 해결 필요)

---

**보고서 끝**  
작성: 아리 × 조은님  
2025-12-28 17:35 KST
