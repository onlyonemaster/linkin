# SSL 인증서 및 도메인 매핑 정보

## 📁 인증서 파일 위치
**경로**: `/var/www/kiam_ssl/`

---

## 📊 인증서 파일 목록 및 정보

| 파일명 | 크기 | 인증 도메인 | 발급기관 | 유효기간 | 용도 |
|--------|------|-------------|----------|----------|------|
| **fullchain.pem** | 6.2K | *.kiam.kr (와일드카드) | Sectigo RSA | 2025-02-28 ~ 2026-03-07 | 🟢 **메인 인증서** |
| **fullchain_kiam.pem** | 6.2K | *.kiam.kr (와일드카드) | Sectigo RSA | 2025-02-28 ~ 2026-03-07 | 🟢 백업 인증서 |
| **ssl.crt** | 2.2K | *.kiam.kr (와일드카드) | Sectigo RSA | 2025-02-28 ~ 2026-03-07 | 🟢 인증서만 |
| **openwp.crt** | 2.0K | openwp.kiam.kr | Self-signed | 2025-12-12 ~ 2026-12-12 | ⚠️ 자체 서명 |
| **privkey.pem** | 1.8K | - | - | - | 🔑 개인키 (암호 있음) |
| **privkey_nopass.pem** | 1.7K | - | - | - | 🔑 개인키 (암호 없음) |
| chain_ssl.crt | 2.2K | (중간 인증서) | Sectigo | - | 체인 인증서 |
| chain_all_ssl.crt | 4.1K | (중간 인증서) | Sectigo | - | 전체 체인 |

---

## 🌐 도메인별 사용 인증서 매핑

### kiam.kr 서브도메인 (와일드카드 인증서 사용)

| 도메인 | 인증서 파일 | 개인키 파일 | Nginx 설정 파일 | 상태 |
|--------|-------------|-------------|----------------|------|
| **krcc.kiam.kr** | fullchain.pem | privkey.pem | /etc/nginx/sites-available/00-krcc | ✅ 활성 |
| open.kiam.kr | fullchain.pem | privkey_nopass.pem | conf.d/00-open.kiam.kr.conf | ⏸️ 비활성 |
| aicod.kiam.kr | fullchain_kiam.pem | privkey_nopass.pem | conf.d/aicod.kiam.kr.ssl.conf | ⏸️ 비활성 |
| aimatch.kiam.kr | fullchain.pem | privkey_nopass.pem | conf.d/aimatch.conf | ⏸️ 비활성 |
| mis.kiam.kr | fullchain.pem | privkey_nopass.pem | conf.d/mis.kiam.kr.conf | ⏸️ 비활성 |
| movie.kiam.kr | fullchain_kiam.pem | privkey_nopass.pem | conf.d/movie.kiam.kr.conf | ⏸️ 비활성 |
| onlyreader.kiam.kr | fullchain_kiam.pem | privkey_nopass.pem | conf.d/onlyreader.kiam.kr.conf | ⏸️ 비활성 |
| openwp.kiam.kr | ssl.crt | privkey_nopass.pem | conf.d/openwp.kiam.kr.conf | ⏸️ 비활성 |
| makeup.kiam.kr | fullchain.pem | privkey_nopass.pem | conf.d/makeup-backend.conf | ⏸️ 비활성 |
| cleanpad.kiam.kr | Let's Encrypt | Let's Encrypt | conf.d/cleanpad.kiam.kr.conf | ⏸️ 비활성 |

### 독립 도메인 (별도 Let's Encrypt 인증서)

| 도메인 | 인증서 위치 | Nginx 설정 파일 | 상태 |
|--------|-------------|----------------|------|
| airich.kr | /etc/letsencrypt/live/airich.kr/ | conf.d/airich.kr.conf | ⏸️ 비활성 |
| aifeex-rich.kr | /etc/letsencrypt/live/aifeex-rich.kr/ | conf.d/aifeex-rich.kr.conf | ⏸️ 비활성 |
| iamstore.kr | /etc/letsencrypt/live/iamstore.kr/ | conf.d/iamstore.kr.conf | ⏸️ 비활성 |

---

## 🔑 개인키 파일 설명

| 파일명 | 설명 | 권한 | 사용처 |
|--------|------|------|--------|
| **privkey.pem** | 암호로 보호된 개인키 | -rw-r--r-- | krcc.kiam.kr (새 설정) |
| **privkey_nopass.pem** | 암호 없는 개인키 (자동 시작용) | -rw------- | 대부분의 kiam.kr 서브도메인 |
| **openwp.key** | openwp 전용 개인키 | -rw------- | openwp.kiam.kr |

---

## ⚠️ 중요 참고사항

### 1. 와일드카드 인증서
- `*.kiam.kr` 와일드카드 인증서는 모든 kiam.kr 서브도메인에 사용 가능
- 파일: `fullchain.pem`, `fullchain_kiam.pem`, `ssl.crt` (내용 동일)
- 발급: Sectigo RSA
- 만료일: **2026년 3월 7일** ⏰

### 2. 현재 활성 도메인
- **krcc.kiam.kr** ✅ - 국민AI역량진흥문화원 (새로 설정)

### 3. 인증서 갱신 필요
- 와일드카드 인증서 갱신 필요 시점: 2026년 2월 경
- Let's Encrypt 인증서: 자동 갱신 설정 확인 필요

### 4. 보안 권고사항
- `privkey_nopass.pem`의 권한을 600으로 변경 권장 (현재 644)
- `openwp.key`는 이미 600으로 적절하게 설정됨

---

## 📌 현재 krcc.kiam.kr 설정

```nginx
# /etc/nginx/sites-available/00-krcc
ssl_certificate /var/www/kiam_ssl/fullchain.pem;
ssl_certificate_key /var/www/kiam_ssl/privkey.pem;
```

**사용 인증서**: *.kiam.kr 와일드카드 인증서 ✅  
**만료일**: 2026년 3월 7일까지 유효 ✅  
**HTTPS 상태**: 설정 완료 ✅

---

생성일: 2025-12-28  
작성자: 아리 (AI Assistant)
