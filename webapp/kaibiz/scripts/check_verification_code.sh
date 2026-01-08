#!/bin/bash
# 실시간 인증번호 확인 스크립트

read -p "휴대폰 번호 (예: 010-1234-5678): " PHONE

echo ""
echo "=== 최근 인증 내역 조회 중... ==="
echo ""

REQUEST_ID=$(mysql -h localhost -u kaibiz -p'onlyOpen12dbdb' kaibizdb -N -e "
SELECT request_id 
FROM phone_verifications 
WHERE phone = '${PHONE}' 
ORDER BY created_at DESC 
LIMIT 1;
" 2>/dev/null)

if [ -z "$REQUEST_ID" ]; then
    echo "❌ 해당 번호의 인증 요청 내역이 없습니다."
    exit 1
fi

echo "Request ID: $REQUEST_ID"
echo ""

REAL_CODE=$(mysql -h localhost -u mysms_auth -p'onlyOpen12dbdb' mysms_auth_dev -N -e "
SELECT verification_code 
FROM sms_logs 
WHERE request_id = '${REQUEST_ID}';
" 2>/dev/null)

if [ -z "$REAL_CODE" ]; then
    echo "❌ 인증번호를 찾을 수 없습니다."
    exit 1
fi

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo "  실제 인증번호: $REAL_CODE"
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━"
echo ""
echo "사용자에게 이 번호를 안내하세요!"
echo ""
