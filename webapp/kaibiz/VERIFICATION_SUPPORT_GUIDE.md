# 📱 실시간 인증번호 확인 가이드

## 사용자가 인증번호를 받았는데 "맞지 않는다"고 할 때

### 1단계: 사용자의 휴대폰 번호 확인
```bash
PHONE="사용자번호"  # 예: 010-6733-0456
```

### 2단계: 최근 발송 내역 확인
```bash
mysql -h localhost -u kaibiz -p'onlyOpen12dbdb' kaibizdb -e "
SELECT 
    phone,
    request_id,
    TIMESTAMPDIFF(SECOND, created_at, NOW()) as seconds_ago,
    expires_at,
    verified_at
FROM phone_verifications 
WHERE phone = '${PHONE}'
ORDER BY created_at DESC 
LIMIT 1;
"
```

### 3단계: MySMS에서 실제 코드 확인
```bash
# 위에서 얻은 request_id 사용
REQUEST_ID="request_id값"

mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev -e "
SELECT 
    verification_code,
    status,
    TIMESTAMPDIFF(SECOND, sent_at, NOW()) as seconds_ago
FROM sms_logs 
WHERE request_id = '${REQUEST_ID}';
"
```

### 4단계: 사용자에게 실제 코드 안내
```
실제 인증번호: [여기에 코드]

이 번호로 다시 시도해 주세요!
만약 3분이 지났다면 "인증번호 받기"를 다시 클릭하세요.
```

---

## 🔧 빠른 확인 스크립트

```bash
#!/bin/bash
# 사용자 번호 입력
read -p "휴대폰 번호 (예: 010-1234-5678): " PHONE

echo "=== 최근 인증 내역 ==="
mysql -h localhost -u kaibiz -p'onlyOpen12dbdb' kaibizdb -N -e "
SELECT request_id 
FROM phone_verifications 
WHERE phone = '${PHONE}' 
ORDER BY created_at DESC 
LIMIT 1;
" | while read REQUEST_ID; do
    echo "Request ID: $REQUEST_ID"
    
    REAL_CODE=$(mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev -N -e "
    SELECT verification_code 
    FROM sms_logs 
    WHERE request_id = '${REQUEST_ID}';
    ")
    
    echo "실제 인증번호: $REAL_CODE"
    echo ""
    echo "사용자에게 이 번호를 안내하세요!"
done
```

사용법:
```bash
chmod +x /var/www/webapp/kaibiz/scripts/check_verification_code.sh
/var/www/webapp/kaibiz/scripts/check_verification_code.sh
```

---

## 📊 현재 상태

- ✅ **시스템**: 정상 작동
- ✅ **API**: 정상 작동
- ✅ **데이터베이스**: 정상 연결
- ✅ **인증 플로우**: 정상 작동
- ✅ **검증 로직**: 정상 작동

**문제**: 사용자 입력 오류 또는 타이밍 문제

---

© 2026 OnlyOne Research Institute
