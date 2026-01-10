#!/bin/bash
# 데이터베이스 무결성 확인 스크립트

echo "=========================================="
echo "데이터베이스 무결성 확인"
echo "=========================================="
echo ""

# users 테이블 레코드 수
echo "=== users 테이블 ==="
echo "SELECT COUNT(*) as total_users, 
       SUM(CASE WHEN status='active' THEN 1 ELSE 0 END) as active_users,
       SUM(CASE WHEN status='inactive' THEN 1 ELSE 0 END) as inactive_users,
       SUM(CASE WHEN status='suspended' THEN 1 ELSE 0 END) as suspended_users,
       SUM(CASE WHEN status='withdrawn' THEN 1 ELSE 0 END) as withdrawn_users
FROM users;" | mysql -u kaibiz -p'onlyOpen12db' kaibizdb -t 2>/dev/null
echo ""

# users_test 테이블
echo "=== users_test 테이블 ==="
echo "SELECT COUNT(*) as total_test_users FROM users_test;" | mysql -u kaibiz -p'onlyOpen12db' kaibizdb -t 2>/dev/null
echo ""

# policy_sources 테이블
echo "=== policy_sources 테이블 ==="
echo "SELECT COUNT(*) as total_sources,
       SUM(CASE WHEN is_active=1 THEN 1 ELSE 0 END) as active_sources,
       SUM(CASE WHEN is_active=0 THEN 1 ELSE 0 END) as inactive_sources
FROM policy_sources;" | mysql -u kaibiz -p'onlyOpen12db' kaibizdb -t 2>/dev/null
echo ""

# policy_raw_data 테이블
echo "=== policy_raw_data 테이블 ==="
echo "SELECT COUNT(*) as total_policies,
       SUM(CASE WHEN title!='' THEN 1 ELSE 0 END) as with_title,
       SUM(CASE WHEN title='' THEN 1 ELSE 0 END) as without_title
FROM policy_raw_data;" | mysql -u kaibiz -p'onlyOpen12db' kaibizdb -t 2>/dev/null
echo ""

# activity_logs 테이블
echo "=== activity_logs 테이블 (최근 10개) ==="
echo "SELECT DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') as time, 
       action, 
       description 
FROM activity_logs 
ORDER BY created_at DESC 
LIMIT 10;" | mysql -u kaibiz -p'onlyOpen12db' kaibizdb -t 2>/dev/null
echo ""

echo "=========================================="
echo "무결성 확인 완료"
echo "=========================================="
