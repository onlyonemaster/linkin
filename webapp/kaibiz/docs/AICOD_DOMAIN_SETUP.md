# aicod.kiam.kr 도메인 설정 완료

## 작업 정보
- **날짜**: 2026-01-05
- **작업자**: 아리 (AI 개발자)
- **작업 시간**: 약 10분

## 문제 상황

사용자가 https://aicod.kiam.kr/ 접속 시 kaiba.kiam.kr 사이트가 표시되는 문제 발생.

### 원인
- `aicod.kiam.kr`에 대한 Apache VirtualHost 설정이 없음
- 기본 서버(00-kaiba.kiam.kr.conf)로 자동 연결됨

## 해결 방법

### 1단계: aicod 프로젝트 위치 확인

```bash
# aicod 디렉토리 찾기
find /var/www -maxdepth 3 -type d -iname "*aicod*"

# 결과: /var/www/webapp/aicoding1223
```

### 2단계: 프로젝트 확인

```bash
ls -lh /var/www/webapp/aicoding1223/
# index.html 확인 - AI 코딩 맞춤형 교육 랜딩페이지
```

### 3단계: Apache VirtualHost 설정 생성

**파일**: `/etc/httpd/conf.d/010-aicod.kiam.kr.conf`

```apache
# HTTP (Port 80) - Redirect to HTTPS
<VirtualHost *:80>
    ServerName aicod.kiam.kr
    ServerAlias www.aicod.kiam.kr
    
    RewriteEngine On
    RewriteCond %{HTTPS} !=on
    RewriteRule ^/?(.*) https://%{SERVER_NAME}/$1 [R=301,L]
</VirtualHost>

# HTTPS (Port 443)
<VirtualHost *:443>
    ServerName aicod.kiam.kr
    ServerAlias www.aicod.kiam.kr
    
    DocumentRoot /var/www/webapp/aicoding1223
    
    <Directory /var/www/webapp/aicoding1223>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
        DirectoryIndex index.html index.htm
    </Directory>
    
    # 민감 파일 보호
    <FilesMatch "^\.">
        Require all denied
    </FilesMatch>
    
    <FilesMatch "\.(md|MD)$">
        Require all denied
    </FilesMatch>
    
    # SSL 인증서
    SSLEngine on
    SSLCertificateFile /var/www/kiam_ssl/fullchain_kiam.pem
    SSLCertificateKeyFile /var/www/kiam_ssl/privkey_nopass.pem
    
    SSLProtocol all -SSLv3 -TLSv1 -TLSv1.1
    SSLCipherSuite HIGH:!aNULL:!MD5
    SSLHonorCipherOrder on
    
    # 로그 파일
    ErrorLog /var/log/httpd/aicod_error.log
    CustomLog /var/log/httpd/aicod_access.log combined
</VirtualHost>
```

### 4단계: Apache 재시작

```bash
sudo apachectl configtest
sudo systemctl restart httpd
```

## 검증 결과

### 접속 테스트

```bash
# HTTP 상태 확인
curl -I https://aicod.kiam.kr/
# 결과: HTTP/1.1 200 OK ✅

# 페이지 타이틀 확인
curl -s https://aicod.kiam.kr/ | grep '<title>'
# 결과: <title>AI 코딩 맞춤형 교육 - 내 사업에 바로 쓰는 시스템 만들기</title> ✅
```

### VirtualHost 등록 확인

```bash
sudo httpd -S | grep aicod
# 결과:
# port 80 namevhost aicod.kiam.kr ✅
# port 443 namevhost aicod.kiam.kr ✅
```

## 최종 상태

| 항목 | 내용 |
|------|------|
| 도메인 | aicod.kiam.kr |
| 프로젝트명 | AI 코딩 맞춤형 교육 랜딩페이지 |
| DocumentRoot | /var/www/webapp/aicoding1223 |
| 메인 파일 | index.html |
| SSL | ✅ 적용 (fullchain_kiam.pem) |
| HTTP → HTTPS | ✅ 301 리다이렉트 |
| 상태 | ✅ 정상 작동 |

## 주요 기능

- ✅ 반응형 다크모드 디자인
- ✅ 10개 섹션 원페이지 레이아웃
- ✅ 신청 폼 모달
- ✅ 관리자 로그인 시스템 (admin.html)
- ✅ 관리자 대시보드 (login.html)
- ✅ 스크롤 애니메이션

## 접속 URL

- **메인 페이지**: https://aicod.kiam.kr/
- **관리자 로그인**: https://aicod.kiam.kr/login.html
- **관리자 대시보드**: https://aicod.kiam.kr/admin.html

## 로그 파일 위치

- **에러 로그**: /var/log/httpd/aicod_error.log
- **접속 로그**: /var/log/httpd/aicod_access.log

## 백업 정보

- 설정 파일: /etc/httpd/conf.d/010-aicod.kiam.kr.conf
- 프로젝트: /var/www/webapp/aicoding1223

---

**작업 완료**: 2026-01-05 18:50
**최종 결과**: ✅ aicod.kiam.kr 정상 작동
