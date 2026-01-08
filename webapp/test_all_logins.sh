#!/bin/bash

echo "=========================================="
echo "전체 회원 유형 로그인 테스트"
echo "=========================================="
echo ""
echo "테스트 시작: $(date '+%Y-%m-%d %H:%M:%S')"
echo ""

# Test accounts
declare -a types=("개인 개발자" "기업" "교육기관" "팀")
declare -a emails=(
    "developer1@test.com"
    "company1@test.com"
    "edu1@test.com"
    "team1@test.com"
)

success_count=0
fail_count=0

for i in "${!emails[@]}"; do
    type="${types[$i]}"
    email="${emails[$i]}"
    
    echo "[$((i+1))/4] $type 로그인 테스트"
    echo "  이메일: $email"
    echo "  비밀번호: Test1234!"
    echo "  ------------------"
    
    response=$(curl -s -X POST https://open.kiam.kr/api/auth/login.php \
        -H "Content-Type: application/json" \
        -d "{\"email\":\"$email\",\"password\":\"Test1234!\"}" 2>&1)
    
    # Check if login was successful
    if echo "$response" | grep -q '"success": true'; then
        echo "  ✅ 로그인 성공!"
        
        # Extract user info
        name=$(echo "$response" | grep -o '"name": "[^"]*"' | cut -d'"' -f4)
        member_type=$(echo "$response" | grep -o '"member_type": "[^"]*"' | cut -d'"' -f4)
        member_id=$(echo "$response" | grep -o '"member_id": [0-9]*' | grep -o '[0-9]*')
        
        echo "  이름: $name"
        echo "  회원 ID: $member_id"
        echo "  회원 유형: $member_type"
        
        ((success_count++))
    else
        echo "  ❌ 로그인 실패"
        echo "  오류: $response"
        ((fail_count++))
    fi
    
    echo ""
done

echo "=========================================="
echo "테스트 결과 요약"
echo "=========================================="
echo "성공: $success_count / 4"
echo "실패: $fail_count / 4"
echo "성공률: $((success_count * 100 / 4))%"
echo ""

if [ $success_count -eq 4 ]; then
    echo "🎉 모든 회원 유형 로그인 테스트 통과!"
else
    echo "⚠️  일부 테스트 실패"
fi

echo ""
echo "테스트 종료: $(date '+%Y-%m-%d %H:%M:%S')"
echo "=========================================="
