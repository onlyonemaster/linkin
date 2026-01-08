#!/bin/bash

# 관리자 설정 동적 통합 테스트 스크립트

echo "======================================"
echo "Admin Settings Dynamic Integration Test"
echo "======================================"
echo ""

# Test 1: Check if settings API is accessible
echo "Test 1: GET /api/admin/settings"
echo "--------------------------------------"
RESPONSE=$(curl -s https://krcc.kiam.kr/api/admin/settings)
echo "$RESPONSE" | python3 -c "import sys, json; data=json.load(sys.stdin); print('✅ API accessible') if data.get('success') else print('❌ API error')"
echo ""

# Test 2: Check site name in database
echo "Test 2: Database Settings"
echo "--------------------------------------"
SITE_NAME=$(echo "$RESPONSE" | python3 -c "import sys, json; data=json.load(sys.stdin); print(data['settings']['site_name'])")
echo "Site Name: $SITE_NAME"
CONTACT_EMAIL=$(echo "$RESPONSE" | python3 -c "import sys, json; data=json.load(sys.stdin); print(data['settings']['contact_email'])")
echo "Contact Email: $CONTACT_EMAIL"
CONTACT_PHONE=$(echo "$RESPONSE" | python3 -c "import sys, json; data=json.load(sys.stdin); print(data['settings']['contact_phone'])")
echo "Contact Phone: $CONTACT_PHONE"
ADDRESS=$(echo "$RESPONSE" | python3 -c "import sys, json; data=json.load(sys.stdin); print(data['settings']['address'])")
echo "Address: $ADDRESS"
echo ""

# Test 3: Check if settings are reflected on homepage
echo "Test 3: Homepage Footer Content"
echo "--------------------------------------"
HOMEPAGE=$(curl -s https://krcc.kiam.kr/)
if echo "$HOMEPAGE" | grep -q "$SITE_NAME"; then
    echo "✅ Site name found in homepage"
else
    echo "❌ Site name NOT found in homepage"
fi

if echo "$HOMEPAGE" | grep -q "$CONTACT_EMAIL"; then
    echo "✅ Contact email found in homepage"
else
    echo "❌ Contact email NOT found in homepage"
fi

if echo "$HOMEPAGE" | grep -q "$CONTACT_PHONE"; then
    echo "✅ Contact phone found in homepage"
else
    echo "❌ Contact phone NOT found in homepage"
fi
echo ""

# Test 4: Check admin settings page accessibility
echo "Test 4: Admin Settings Page"
echo "--------------------------------------"
STATUS=$(curl -s -o /dev/null -w "%{http_code}" https://krcc.kiam.kr/admin/settings)
if [ "$STATUS" = "200" ]; then
    echo "✅ Admin settings page accessible (HTTP $STATUS)"
else
    echo "❌ Admin settings page error (HTTP $STATUS)"
fi
echo ""

# Test 5: Check database connection
echo "Test 5: Database Direct Query"
echo "--------------------------------------"
DB_SITE_NAME=$(mysql -uroot -ponlyOpen12dbdb kreadingdb -s -N -e "SELECT setting_value FROM settings WHERE setting_key='site_name' AND setting_group='general'")
echo "DB Site Name: $DB_SITE_NAME"
if [ "$DB_SITE_NAME" = "$SITE_NAME" ]; then
    echo "✅ API and DB values match"
else
    echo "❌ API and DB values DO NOT match"
fi
echo ""

echo "======================================"
echo "Test Complete!"
echo "======================================"
