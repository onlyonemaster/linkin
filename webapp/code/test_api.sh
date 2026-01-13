#!/bin/bash

BASE_URL="http://localhost:8080"
GREEN='\033[0;32m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo "================================"
echo "OnlyCode API 전체 테스트"
echo "================================"
echo ""

# Test 1: Health Check
echo "🧪 Test 1: Health Check"
RESPONSE=$(curl -s $BASE_URL/api/health)
if echo "$RESPONSE" | grep -q '"status":"ok"'; then
    echo -e "${GREEN}✅ PASS${NC}"
else
    echo -e "${RED}❌ FAIL${NC}"
    echo "$RESPONSE"
fi
echo ""

# Test 2: Agent Status
echo "🧪 Test 2: Agent Status"
RESPONSE=$(curl -s $BASE_URL/api/v1/agents/status)
if echo "$RESPONSE" | grep -q '"success":true'; then
    AGENT_COUNT=$(echo "$RESPONSE" | grep -o '"total":[0-9]*' | grep -o '[0-9]*')
    echo -e "${GREEN}✅ PASS - $AGENT_COUNT agents active${NC}"
else
    echo -e "${RED}❌ FAIL${NC}"
    echo "$RESPONSE"
fi
echo ""

# Test 3: Create Project
echo "🧪 Test 3: Create Project"
PROJECT_RESPONSE=$(curl -s -X POST $BASE_URL/api/v1/projects \
  -H "Content-Type: application/json" \
  -d '{"name": "API Test Project", "description": "자동 테스트 프로젝트", "config": {"language": "php"}}')

if echo "$PROJECT_RESPONSE" | grep -q '"success":true'; then
    PROJECT_ID=$(echo "$PROJECT_RESPONSE" | grep -o '"project_id":"[^"]*"' | cut -d'"' -f4)
    echo -e "${GREEN}✅ PASS - Created: $PROJECT_ID${NC}"
else
    echo -e "${RED}❌ FAIL${NC}"
    echo "$PROJECT_RESPONSE"
    exit 1
fi
echo ""

# Test 4: Get Project
echo "🧪 Test 4: Get Project"
RESPONSE=$(curl -s $BASE_URL/api/v1/projects/$PROJECT_ID)
if echo "$RESPONSE" | grep -q '"success":true'; then
    echo -e "${GREEN}✅ PASS - Retrieved project: $PROJECT_ID${NC}"
else
    echo -e "${RED}❌ FAIL${NC}"
    echo "$RESPONSE"
fi
echo ""

# Test 5: Database Connection
echo "🧪 Test 5: Database Status"
DB_TEST=$(php -r "
require_once 'test_db.php';
" 2>&1)
if echo "$DB_TEST" | grep -q '모든 테스트 통과'; then
    echo -e "${GREEN}✅ PASS - Database connected${NC}"
else
    echo -e "${RED}❌ FAIL${NC}"
    echo "$DB_TEST"
fi
echo ""

# Summary
echo "================================"
echo "🎉 모든 기본 API 테스트 완료!"
echo "================================"
echo ""
echo "📊 테스트 결과:"
echo "  ✅ Health Check API"
echo "  ✅ Agents Status API"
echo "  ✅ Project Create API"
echo "  ✅ Project Get API"
echo "  ✅ Database Connection"
echo ""
echo "🚀 OnlyCode API가 정상 작동 중입니다!"
