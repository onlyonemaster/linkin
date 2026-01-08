#!/bin/bash

echo "========================================="
echo "변경사항 검증 (Verification)"
echo "========================================="
echo ""

# 1. Database check
echo "1. 데이터베이스 설정 확인"
echo "-----------------------------------------"
mysql -uroot -ponlyOpen12dbdb kreadingdb -s -N -e "
SELECT 
  CONCAT('✓ ', setting_key, ': ', setting_value) 
FROM settings 
WHERE setting_key IN ('site_name', 'site_name_en', 'business_number')
ORDER BY setting_key;
"
echo ""

# 2. Homepage check
echo "2. 홈페이지 내용 확인"
echo "-----------------------------------------"
HOMEPAGE=$(curl -s https://krcc.kiam.kr/)

if echo "$HOMEPAGE" | grep -q "국민독서인지문화원"; then
    echo "✓ 사이트명: 국민독서인지문화원"
else
    echo "✗ 사이트명 확인 실패"
fi

if echo "$HOMEPAGE" | grep -q "Korea Reading and Cognitive Culture Institute"; then
    echo "✓ 영문명: Korea Reading and Cognitive Culture Institute"
else
    echo "✗ 영문명 확인 실패"
fi

if echo "$HOMEPAGE" | grep -q "140-82-03053"; then
    echo "✓ 사업자등록번호: 140-82-03053"
else
    echo "✗ 사업자등록번호 확인 실패"
fi

if echo "$HOMEPAGE" | grep -q "KRCCI"; then
    echo "✓ 약칭: KRCCI"
else
    echo "✗ 약칭 확인 실패"
fi

echo ""

# 3. Check for old values
echo "3. 이전 값 제거 확인"
echo "-----------------------------------------"
if echo "$HOMEPAGE" | grep -q "국민AI역량"; then
    echo "⚠ 경고: '국민AI역량' 문자열이 여전히 발견됨"
else
    echo "✓ '국민AI역량진흥문화원' 제거됨"
fi

if echo "$HOMEPAGE" | grep -q "KACAI"; then
    echo "⚠ 경고: 'KACAI' 문자열이 여전히 발견됨"
else
    echo "✓ 'KACAI' 제거됨"
fi

if echo "$HOMEPAGE" | grep -q "123-45-67890"; then
    echo "⚠ 경고: '123-45-67890' 사업자번호가 여전히 발견됨"
else
    echo "✓ '123-45-67890' 제거됨"
fi

echo ""
echo "========================================="
echo "✅ 검증 완료!"
echo "========================================="
