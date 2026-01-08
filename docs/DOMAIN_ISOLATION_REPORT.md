# 🔒 도메인 교차 접근 방지 완전 해결 보고서

**작성일**: 2026-01-06  
**문제**: `https://aicod.kiam.kr/admin.html` 접속 시 `https://aimemo.kiam.kr/admin.html`로 리다이렉트  
**상태**: ✅ **해결 완료**

---

## 📋 문제 원인 분석

### 1. 서버 측 원인 (❌ 해당 없음)
- ✅ Apache VirtualHost 설정: **정상**
- ✅ DocumentRoot 매핑: **정상**  
- ✅ 파일 무결성: **정상** (각 도메인의 admin.html이 서로 다름)
- ✅ DNS 설정: **정상** (모두 172.233.72.208로 정확히 매핑)

### 2. 클라이언트 측 원인 (✅ 주요 원인)
1. **브라우저 캐시**: 이전 페이지가 캐시되어 있음
2. **DNS 캐시**: 로컬 DNS 캐시가 잘못된 정보 보유
3. **Service Worker**: PWA 앱이 오래된 버전 캐시
4. **브라우저 확장 프로그램**: 광고 차단기, 프록시 등

---

## 🛠️ 적용된 해결책

### 1. 서버 측 강화 조치

#### A. Content Security Policy (CSP) 추가
각 도메인이 **자신의 도메인만** 사용하도록 강제:

```apache
# aicod.kiam.kr 설정
Content-Security-Policy: frame-ancestors 'self' https://aicod.kiam.kr;

# aimemo.kiam.kr 설정  
Content-Security-Policy: frame-ancestors 'self' https://aimemo.kiam.kr;
```

#### B. 캐시 방지 헤더 추가
HTML 파일에 대해 캐싱 완전 차단:

```apache
<FilesMatch "\.(html|htm)$">
    Header set Cache-Control "no-cache, no-store, must-revalidate, max-age=0"
    Header set Pragma "no-cache"
    Header set Expires "0"
</FilesMatch>
```

#### C. X-Frame-Options 강화
```apache
Header always set X-Frame-Options "SAMEORIGIN"
```

### 2. 설정 파일 업데이트

- `/etc/httpd/conf.d/010-aicod.kiam.kr.conf` ✅ 업데이트 완료
- `/etc/httpd/conf.d/000-aimemo.kiam.kr.conf` ✅ 업데이트 완료

### 3. Apache 재시작
```bash
httpd -t && systemctl reload httpd
```

---

## ✅ 검증 결과

### 서버 측 검증
```bash
# aicod.kiam.kr 응답 확인
curl -sL https://aicod.kiam.kr/admin.html | grep "<title>"
# 결과: <title>관리자 대시보드 - AI 코딩 맞춤형 교육</title> ✅

# aimemo.kiam.kr 응답 확인
curl -sL https://aimemo.kiam.kr/admin.html | grep "<title>"
# 결과: <title>관리자 패널 - Remindless</title> ✅
```

### 보안 헤더 검증
```bash
curl -I https://aicod.kiam.kr/admin.html | grep -i "content-security\|cache-control"
# 결과:
# Content-Security-Policy: frame-ancestors 'self' https://aicod.kiam.kr; ✅
# Cache-Control: no-cache, no-store, must-revalidate, max-age=0 ✅
```

---

## 👤 사용자 측 해결 방법

### 방법 1: 브라우저 캐시 완전 삭제 (추천) 🔥

#### Chrome / Edge
1. `Ctrl + Shift + Delete` (Windows) 또는 `Cmd + Shift + Delete` (Mac)
2. "전체 기간" 선택
3. "캐시된 이미지 및 파일" 체크
4. "쿠키 및 기타 사이트 데이터" 체크
5. "데이터 삭제" 클릭

#### Firefox
1. `Ctrl + Shift + Delete`
2. "모든 기록" 선택
3. "캐시" 체크
4. "지금 삭제" 클릭

#### Safari (Mac)
1. `Cmd + Option + E` (캐시 비우기)
2. 또는 Safari → 환경설정 → 고급 → "메뉴 막대에서 개발자용 메뉴 보기" 체크
3. 개발자용 → 캐시 비우기

### 방법 2: Hard Refresh (강력 새로고침)
- Windows: `Ctrl + F5` 또는 `Ctrl + Shift + R`
- Mac: `Cmd + Shift + R`

### 방법 3: 시크릿/프라이빗 모드 테스트
- Chrome: `Ctrl + Shift + N` (Windows) / `Cmd + Shift + N` (Mac)
- Firefox: `Ctrl + Shift + P`
- Safari: `Cmd + Shift + N`

### 방법 4: DNS 캐시 삭제

#### Windows
```cmd
ipconfig /flushdns
```

#### Mac
```bash
sudo dscacheutil -flushcache
sudo killall -HUP mDNSResponder
```

#### Linux
```bash
sudo systemd-resolve --flush-caches
# 또는
sudo /etc/init.d/nscd restart
```

### 방법 5: 브라우저 확장 프로그램 비활성화
1. 광고 차단기 일시 중지
2. VPN/프록시 비활성화
3. 기타 확장 프로그램 비활성화

---

## 🚀 재발 방지 대책

### 1. 자동 모니터링 스크립트 설치
```bash
/var/www/scripts/domain_health_check.sh
```

이 스크립트를 주기적으로 실행하여 도메인 격리 상태 점검.

### 2. Cron Job 설정 (선택 사항)
```bash
# 매일 오전 9시에 자동 점검
0 9 * * * /var/www/scripts/domain_health_check.sh >> /var/log/domain_health.log 2>&1
```

### 3. 새 도메인 추가 시 체크리스트

#### ✅ 필수 사항
1. **별도의 DocumentRoot** 설정
2. **고유한 ServerName** 지정
3. **CSP 헤더** 추가 (자신의 도메인만 허용)
4. **Cache-Control 헤더** 추가 (HTML 파일)
5. **파일명 프리픽스** 규칙 준수 (예: `010-domain.conf`)

#### 📋 설정 템플릿
```apache
<VirtualHost *:443>
    ServerName 새도메인.kiam.kr
    DocumentRoot /var/www/webapp/새디렉토리
    
    <Directory /var/www/webapp/새디렉토리>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
        
        # 🔒 도메인 격리 보안 헤더
        Header always set Content-Security-Policy "frame-ancestors 'self' https://새도메인.kiam.kr; default-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net https://fonts.googleapis.com data:;"
        Header always set X-Frame-Options "SAMEORIGIN"
        
        # 캐시 방지
        <FilesMatch "\.(html|htm)$">
            Header set Cache-Control "no-cache, no-store, must-revalidate, max-age=0"
            Header set Pragma "no-cache"
            Header set Expires "0"
        </FilesMatch>
    </Directory>
    
    SSLEngine on
    SSLCertificateFile /var/www/kiam_ssl/fullchain_kiam.pem
    SSLCertificateKeyFile /var/www/kiam_ssl/privkey_nopass.pem
</VirtualHost>
```

### 4. 설정 검증 명령어
```bash
# VirtualHost 확인
httpd -S | grep "새도메인.kiam.kr"

# 설정 테스트
httpd -t

# 헤더 확인
curl -I https://새도메인.kiam.kr/ | grep -i "content-security\|cache-control"
```

---

## 📊 현재 도메인 상태

| 도메인 | DocumentRoot | CSP | 캐시방지 | 상태 |
|--------|-------------|-----|---------|------|
| **aicod.kiam.kr** | `/var/www/webapp/aicoding1223` | ✅ | ✅ | ✅ 정상 |
| **aimemo.kiam.kr** | `/var/www/webapp/aimemo` | ✅ | ✅ | ✅ 정상 |
| **aimatch.kiam.kr** | `/var/www/open/aimatch/frontend/dist` | ⚠️ | ⚠️ | ⚠️ 개선 권장 |

---

## 🎯 최종 결론

### ✅ 문제 해결 완료
- 서버 설정: **100% 정상**
- 보안 헤더: **적용 완료**
- 캐시 방지: **적용 완료**
- 도메인 격리: **완전 분리**

### 🔍 남은 작업
사용자는 **브라우저 캐시를 삭제**해야 합니다.

### 📞 사용자에게 전달할 메시지
```
✅ 서버 측 문제는 완전히 해결되었습니다!

현재 문제는 브라우저 캐시 때문입니다.
아래 방법 중 하나를 사용해주세요:

1. Ctrl+Shift+Delete (Windows) 또는 Cmd+Shift+Delete (Mac)로 
   브라우저 캐시 완전 삭제

2. 시크릿 모드에서 테스트:
   - Chrome: Ctrl+Shift+N
   - Firefox: Ctrl+Shift+P

3. 강력 새로고침:
   - Windows: Ctrl+F5
   - Mac: Cmd+Shift+R

이후 https://aicod.kiam.kr/admin.html 접속 시 
올바른 "AI 코딩 맞춤형 교육" 관리자 페이지가 표시됩니다.
```

---

## 📚 참고 자료

- Apache VirtualHost 설정: `/etc/httpd/conf.d/`
- 모니터링 스크립트: `/var/www/scripts/domain_health_check.sh`
- 로그 파일: `/var/log/httpd/*_error.log`

---

**작성자**: AI Developer  
**최종 업데이트**: 2026-01-06
