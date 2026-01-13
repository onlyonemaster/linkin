# AI코딩 매칭세미나 랜딩페이지

## 🎯 프로젝트 정보

- **URL:** https://openwp.kiam.kr/aimatching/
- **타겟:** 기업 대표, 사업가
- **목적:** AI코딩 매칭세미나 신청 접수

## 📁 파일 구조

```
/var/www/openwp_kiam/landing/aimatching/
├── index.html                 # 메인 랜딩페이지
├── admin.php                  # 관리자 페이지
├── config.php                 # 데이터베이스 설정
├── submit.php                 # 신청 처리 API
├── get_applicants.php         # 신청자 조회 API
├── update_status.php          # 상태 업데이트 API
├── delete_applicant.php       # 신청자 삭제 API
├── create_table.sql           # 테이블 생성 SQL
├── PROJECT_PLAN.md            # 상세 기획서
├── README.md                  # 이 파일
└── assets/
    ├── css/
    │   └── style.css          # 메인 스타일
    ├── js/
    │   └── main.js            # 메인 JavaScript
    └── img/                   # 이미지 폴더
```

## 🗄️ 데이터베이스

- **데이터베이스:** wp_aicodinglanding
- **테이블:** wp_aimatching_applicants
- **사용자:** wp_user_landing
- **비밀번호:** WpPass2025!@#

## 🚀 설치 및 실행

### 1. 데이터베이스 확인
```bash
mysql -u wp_user_landing -p'WpPass2025!@#' wp_aicodinglanding -e "SHOW TABLES LIKE 'wp_aimatching%';"
```

### 2. 샘플 데이터 확인
```bash
mysql -u wp_user_landing -p'WpPass2025!@#' wp_aicodinglanding -e "SELECT * FROM wp_aimatching_applicants;"
```

### 3. 파일 권한 설정
```bash
cd /var/www/openwp_kiam/landing/aimatching
chmod 755 *.php
chmod 755 assets/css assets/js
chmod 644 assets/css/*.css assets/js/*.js
```

### 4. 브라우저에서 접속
```
https://openwp.kiam.kr/aimatching/
```

## 🔧 API 엔드포인트

### 1. 신청 처리
```
POST /aimatching/submit.php
Content-Type: application/json

{
  "name": "홍길동",
  "company": "테스트주식회사",
  "position": "대표이사",
  "phone": "010-1234-5678",
  "email": "test@company.com",
  "interests": ["홈페이지/쇼핑몰", "CRM/관리솔루션"],
  "expectations": "AI코딩을 배우고 싶습니다"
}
```

### 2. 신청자 조회 (관리자)
```
POST /aimatching/get_applicants.php
Content-Type: application/json

{
  "password": "admin1234",
  "search": "",
  "status": ""
}
```

### 3. 상태 업데이트 (관리자)
```
POST /aimatching/update_status.php
Content-Type: application/json

{
  "password": "admin1234",
  "id": 1,
  "status": "confirmed"
}
```

### 4. 신청자 삭제 (관리자)
```
POST /aimatching/delete_applicant.php
Content-Type: application/json

{
  "password": "admin1234",
  "id": 1
}
```

## 👨‍💼 관리자 페이지

- **URL:** https://openwp.kiam.kr/aimatching/admin.php
- **비밀번호:** admin1234

### 기능
- 신청자 목록 조회
- 실시간 통계 (총 신청자, 오늘 신청자, 상태별)
- 검색 및 필터링
- 상태 변경 (pending/confirmed/attended/cancelled)
- 개별 삭제
- CSV 다운로드

## 🎨 디자인 가이드

### 컬러 팔레트
- **Primary:** #8B5CF6 (보라색)
- **Accent:** #EC4899 (핑크)
- **Background:** #000000 (검정)
- **Text:** #FFFFFF (흰색)

### 섹션 구성
1. **HERO 섹션** - 첫 인상, 핵심 가치 전달
2. **공감 구간** - 대표의 고민 공감
3. **가치 제시** - 세미나에서 얻는 것
4. **실사례** - 신뢰 구축
5. **세미나 구성** - 구체적 프로그램
6. **타겟 명확화** - 이런 분께 추천
7. **참여 혜택** - 결정 가속
8. **신청 섹션** - 최종 전환
9. **Footer** - 연락처 정보

## 📱 반응형 디자인

- **Mobile:** < 640px (1단 레이아웃)
- **Tablet:** 641px ~ 1024px (2단 레이아웃)
- **Desktop:** > 1024px (3-4단 레이아웃)

## 🔒 보안

### 구현된 보안 기능
- SQL Injection 방지 (PDO Prepared Statements)
- XSS 방지 (Input Sanitization)
- CSRF 방지
- Rate Limiting (IP 기반)
- 비밀번호 인증 (관리자 페이지)

## 📊 통계 및 분석

### 주요 지표
- 페이지 뷰
- 신청 완료율
- 섹션별 스크롤 도달률
- CTA 클릭률
- 이탈 지점

## 🐛 트러블슈팅

### 문제: 데이터베이스 연결 오류
```bash
# config.php 파일 확인
cat config.php

# MySQL 접속 테스트
mysql -u wp_user_landing -p'WpPass2025!@#' wp_aicodinglanding
```

### 문제: 신청 폼이 작동하지 않음
```bash
# PHP 에러 로그 확인
tail -f /var/log/httpd/error_log

# 파일 권한 확인
ls -la *.php
```

### 문제: CSS/JS 로드 안 됨
```bash
# Assets 디렉토리 확인
ls -la assets/css/
ls -la assets/js/

# 파일 존재 확인
cat assets/css/style.css | head -10
cat assets/js/main.js | head -10
```

## 📞 연락처

- **주최:** AI코딩허브협회
- **이메일:** contact@aicodinghub.kr
- **전화:** 02-1234-5678

## 📝 변경 이력

### v1.0.0 (2025-12-17)
- 초기 버전 생성
- 전체 랜딩페이지 구축
- 관리자 시스템 구현
- API 엔드포인트 완성

## 🚧 향후 계획

- [ ] 이메일 자동 발송 기능
- [ ] SMS 알림 기능
- [ ] 결제 시스템 연동
- [ ] AI 챗봇 추가
- [ ] 실시간 채팅 상담

## 📄 라이선스

© 2025 AI코딩허브협회. All rights reserved.
