# Apache 및 SSL 인증서 독립 구조 가이드

**업데이트**: 2025-12-29  
**서버**: OpenServer (Apache 중심 관리)  
**정책**: Nginx 미사용, Apache 단독 운영

---

## 📋 **전체 도메인 및 SSL 인증서 구조**

### **1. 도메인별 독립 SSL 인증서**

| 도메인 | SSL 디렉토리 | fullchain.pem | privkey_nopass.pem | Apache Config |
|--------|-------------|---------------|-------------------|---------------|
| **aicod.kiam.kr** | `/var/www/kiam_ssl/aicod/` | ✅ 6.2KB | ✅ 1.7KB | `/etc/httpd/conf.d/aicod.kiam.kr.conf` |
| **airich.kr** | `/var/www/kiam_ssl/airich/` | ✅ 2.8KB | ✅ 227B | `/etc/httpd/conf.d/050-airich.kr.conf` |
| **cleanpad.kiam.kr** | `/var/www/kiam_ssl/cleanpad/` | ✅ 6.2KB | ✅ 1.7KB | `/etc/httpd/conf.d/020-cleanpad.kiam.kr.conf` |
| **krcc.kiam.kr** | `/var/www/kiam_ssl/krcc/` | ✅ 6.2KB | ✅ 1.7KB | `/etc/httpd/conf.d/000-krcc.kiam.kr.conf` |
| **mis.kiam.kr** | `/var/www/kiam_ssl/mis/` | ✅ 6.2KB | ✅ 1.7KB | `/etc/httpd/conf.d/000-mis.kiam.kr.conf` |
| **open.kiam.kr** | `/var/www/kiam_ssl/open/` | ✅ 6.2KB | ✅ 1.7KB | `/etc/httpd/conf.d/030-open.kiam.kr.conf` |
| **onlyreader.kiam.kr** | `/var/www/kiam_ssl/onlyreader/` | ✅ 6.2KB | ✅ 1.7KB | `/etc/httpd/conf.d/060-onlyreader.kiam.kr.conf` |
| **openwp.kiam.kr** | `/var/www/kiam_ssl/openwp/` | ✅ 6.2KB (Wildcard) | ✅ 1.7KB | `/etc/httpd/conf.d/010-openwp.kiam.kr.conf` |

---

## 🏗️ **SSL 인증서 디렉토리 구조**

```bash
/var/www/kiam_ssl/
├── aicod/
│   ├── fullchain.pem          # 전체 인증서 체인 (6.2KB)
│   └── privkey_nopass.pem     # 비밀번호 없는 개인키 (1.7KB)
├── airich/
│   ├── fullchain.pem          # 전체 인증서 체인 (2.8KB)
│   └── privkey_nopass.pem     # 비밀번호 없는 개인키 (227B)
├── cleanpad/
│   ├── fullchain.pem
│   └── privkey_nopass.pem
├── krcc/
│   ├── fullchain.pem
│   └── privkey_nopass.pem
├── mis/
│   ├── fullchain.pem
│   └── privkey_nopass.pem
├── open/
│   ├── fullchain.pem
│   └── privkey_nopass.pem
├── onlyreader/
│   ├── fullchain.pem
│   └── privkey_nopass.pem
└── openwp/
    ├── fullchain.pem
    └── privkey_nopass.pem
```

---

## 📝 **Apache VirtualHost 설정 예시**

### **cleanpad.kiam.kr 설정**

**파일 위치**: `/etc/httpd/conf.d/020-cleanpad.kiam.kr.conf`

```apache
# HTTP (Port 80) - HTTPS로 리다이렉트
<VirtualHost *:80>
    ServerName cleanpad.kiam.kr
    ServerAlias www.cleanpad.kiam.kr
    
    RewriteEngine On
    RewriteCond %{HTTPS} off
    RewriteRule ^(.*)$ https://%{HTTP_HOST}$1 [R=301,L]
    
    CustomLog /var/log/httpd/cleanpad.kiam.kr-access.log combined
    ErrorLog /var/log/httpd/cleanpad.kiam.kr-error.log
</VirtualHost>

# HTTPS (Port 443)
<VirtualHost *:443>
    ServerName cleanpad.kiam.kr
    ServerAlias www.cleanpad.kiam.kr
    
    DocumentRoot /var/www/html/padpad
    
    # SSL 설정
    SSLEngine on
    SSLCertificateFile /var/www/kiam_ssl/cleanpad/fullchain.pem
    SSLCertificateKeyFile /var/www/kiam_ssl/cleanpad/privkey_nopass.pem
    
    # 최신 TLS 프로토콜
    SSLProtocol all -SSLv3 -TLSv1 -TLSv1.1
    SSLCipherSuite HIGH:!aNULL:!MD5
    SSLHonorCipherOrder on
    
    # 보안 헤더
    Header always set Strict-Transport-Security "max-age=31536000; includeSubDomains"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-XSS-Protection "1; mode=block"
    
    <Directory /var/www/html/padpad>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
        DirectoryIndex index.html index.php
    </Directory>
    
    CustomLog /var/log/httpd/cleanpad.kiam.kr-ssl-access.log combined
    ErrorLog /var/log/httpd/cleanpad.kiam.kr-ssl-error.log
</VirtualHost>
```

---

## 🔒 **SSL 인증서 갱신 절차**

### **1. 와일드카드 인증서 (*.kiam.kr)**

**인증서 정보**:
- **발급자**: Sectigo Limited
- **CN**: *.kiam.kr
- **유효기간**: 2025-02-28 ~ 2026-03-07
- **위치**: `/var/www/kiam_ssl/fullchain.pem`, `/var/www/kiam_ssl/privkey_nopass.pem`

**적용 방법**:
```bash
# 와일드카드 인증서를 도메인별 디렉토리에 복사
sudo cp /var/www/kiam_ssl/fullchain.pem /var/www/kiam_ssl/{domain}/fullchain.pem
sudo cp /var/www/kiam_ssl/privkey_nopass.pem /var/www/kiam_ssl/{domain}/privkey_nopass.pem

# 권한 설정
sudo chmod 644 /var/www/kiam_ssl/{domain}/fullchain.pem
sudo chmod 600 /var/www/kiam_ssl/{domain}/privkey_nopass.pem
```

### **2. 개별 도메인 인증서 (Let's Encrypt 등)**

```bash
# 도메인별 디렉토리에 인증서 배치
sudo cp new_fullchain.pem /var/www/kiam_ssl/{domain}/fullchain.pem
sudo cp new_privkey.pem /var/www/kiam_ssl/{domain}/privkey_nopass.pem

# 권한 설정
sudo chmod 644 /var/www/kiam_ssl/{domain}/fullchain.pem
sudo chmod 600 /var/www/kiam_ssl/{domain}/privkey_nopass.pem
```

### **3. Apache 설정 테스트 및 재시작**

```bash
# 설정 테스트
sudo apachectl configtest

# Apache 재시작
sudo systemctl restart httpd

# 상태 확인
sudo systemctl status httpd
```

### **4. SSL 인증서 확인**

```bash
# 도메인별 인증서 확인
sudo openssl x509 -in /var/www/kiam_ssl/{domain}/fullchain.pem -noout -text

# 만료일 확인
sudo openssl x509 -in /var/www/kiam_ssl/{domain}/fullchain.pem -noout -dates
```

---

## 🧪 **테스트 및 검증**

### **1. HTTP → HTTPS 리다이렉트 테스트**

```bash
curl -I http://cleanpad.kiam.kr
# Expected: HTTP/1.1 301 Moved Permanently
#           Location: https://cleanpad.kiam.kr/
```

### **2. HTTPS 응답 테스트**

```bash
curl -I https://cleanpad.kiam.kr
# Expected: HTTP/1.1 200 OK
#           Server: Apache/2.4.62
```

### **3. SSL 인증서 검증**

```bash
openssl s_client -connect cleanpad.kiam.kr:443 -servername cleanpad.kiam.kr < /dev/null
```

### **4. 전체 리다이렉트 체인 확인**

```bash
curl -L -I https://cleanpad.kiam.kr
```

---

## 📊 **현재 상태 요약**

### **Apache 서비스**
```bash
● httpd.service - Active (running)
포트: 80 (HTTP), 443 (HTTPS), 8080 (내부)
```

### **도메인 현황**

| 도메인 | HTTP | HTTPS | DocumentRoot | 상태 |
|--------|------|-------|--------------|------|
| aicod.kiam.kr | →443 | ✅ 200 | `/var/www/webapp/homemaker` | 🟢 정상 |
| airich.kr | →443 | ✅ 302 → /survey | `/var/www/ai-survey-master/public` | 🟢 정상 (설문 사이트) |
| cleanpad.kiam.kr | →443 | ✅ 200 | `/var/www/html/padpad` | 🟢 정상 |
| krcc.kiam.kr | →443 | ✅ 200 | `/var/www/webapp/kreading/public` | 🟢 정상 |
| mis.kiam.kr | →443 | ✅ 200 | (확인 필요) | 🟢 정상 |
| open.kiam.kr | →443 | ✅ 200 | `/var/www/html/onlysun` | 🟢 정상 |
| onlyreader.kiam.kr | →443 | ✅ 200 | `/var/www/html/onlysun/webapp/onlyreader-v2/frontend/dist` | 🟢 정상 |
| openwp.kiam.kr | →443 | ✅ 200 | `/var/www/openwp_kiam` | 🟢 정상 (AI 교육 플랫폼) |

---

## 🔧 **문제 해결 가이드**

### **문제: 도메인이 krcc.kiam.kr로 리다이렉션되는 경우**

**영향 받은 도메인**:
- cleanpad.kiam.kr → krcc.kiam.kr (해결됨 ✅)
- onlyreader.kiam.kr → krcc.kiam.kr (해결됨 ✅)
- open.kiam.kr → krcc.kiam.kr (해결됨 ✅)
- airich.kr → 404 Not Found (해결됨 ✅ → 이제 설문 사이트로 리다이렉트)
- openwp.kiam.kr → HTTP Test Page (해결됨 ✅ → 이제 AI 교육 플랫폼 서비스 페이지 표시)

**원인 분석**:
- ❌ 서버 측 설정: 정상 (리다이렉션 없음)
- ⚠️ 브라우저 캐시: 이전 리다이렉션 기억
- ⚠️ DNS 캐시: 이전 DNS 설정 기억
- ⚠️ HSTS 정책: 브라우저의 보안 정책 캐시

**해결 방법**:

1. **브라우저 캐시 완전 삭제**
   ```
   Chrome: Ctrl+Shift+Delete → "모든 시간" 선택 → "캐시된 이미지 및 파일" 체크
   Firefox: Ctrl+Shift+Delete → "모든 것" 선택
   ```

2. **시크릿/프라이빗 모드 테스트**
   ```
   Chrome: Ctrl+Shift+N
   Firefox: Ctrl+Shift+P
   ```

3. **DNS 캐시 플러시**
   ```bash
   # Windows
   ipconfig /flushdns
   
   # Mac
   sudo dscacheutil -flushcache
   
   # Linux
   sudo systemd-resolve --flush-caches
   ```

4. **HSTS 삭제** (Chrome)
   ```
   chrome://net-internals/#hsts
   → "Delete domain security policies"
   → 도메인 입력: cleanpad.kiam.kr
   → "Delete" 클릭
   ```

---

## 📌 **유지보수 체크리스트**

### **매월 확인사항**
- [ ] SSL 인증서 만료일 확인 (각 도메인)
- [ ] Apache 로그 파일 크기 확인
- [ ] 디스크 사용량 확인

### **인증서 갱신 시**
- [ ] 새 인증서를 도메인별 디렉토리에 배치
- [ ] 파일 권한 확인 (fullchain.pem: 644, privkey_nopass.pem: 600)
- [ ] Apache 설정 테스트 (`apachectl configtest`)
- [ ] Apache 재시작 후 SSL 연결 테스트
- [ ] 각 도메인 HTTPS 접속 확인

### **새 도메인 추가 시**
1. SSL 인증서 디렉토리 생성: `/var/www/kiam_ssl/{domain}/`
2. 인증서 파일 배치: `fullchain.pem`, `privkey_nopass.pem`
3. Apache VirtualHost 설정: `/etc/httpd/conf.d/{domain}.conf`
4. 설정 테스트 및 Apache 재시작
5. DNS 설정 확인
6. HTTP/HTTPS 접속 테스트

---

## 🔗 **관련 문서**

- Apache 공식 문서: https://httpd.apache.org/docs/2.4/
- SSL/TLS Best Practices: https://wiki.mozilla.org/Security/Server_Side_TLS
- Let's Encrypt 문서: https://letsencrypt.org/docs/

---

**작성일**: 2025-12-29  
**작성자**: AI Assistant  
**최종 수정**: 2025-12-29
