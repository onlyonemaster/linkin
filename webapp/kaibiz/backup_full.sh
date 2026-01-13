#!/bin/bash
set -e

TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_DIR="backup/before_selenium_${TIMESTAMP}"
SOURCE_DIR="/var/www/webapp/kaibiz"

echo "======================================"
echo "  K-AIBA 전체 백업 스크립트"
echo "======================================"
echo "시작 시간: $(date)"
echo "백업 경로: ${BACKUP_DIR}"
echo ""

# 1. 백업 디렉토리 생성
mkdir -p "${BACKUP_DIR}"/{source,database,config,logs}

# 2. 소스 코드 백업
echo "📁 [1/4] 소스 코드 백업 중..."
rsync -a \
  --exclude='backup' \
  --exclude='vendor' \
  --exclude='node_modules' \
  --exclude='.git' \
  --exclude='storage/logs/*.log' \
  --exclude='storage/cache/*' \
  "${SOURCE_DIR}/" "${BACKUP_DIR}/source/" \
  && echo "   ✅ 소스 코드 백업 완료" \
  || echo "   ❌ 소스 코드 백업 실패"

# 3. 데이터베이스 백업
echo "🗄️  [2/4] 데이터베이스 백업 중..."
mysqldump -h localhost -u root kaibizdb \
  --single-transaction \
  --routines \
  --triggers \
  --events \
  > "${BACKUP_DIR}/database/kaibizdb_${TIMESTAMP}.sql" 2>&1 \
  && echo "   ✅ 데이터베이스 백업 완료 ($(du -h ${BACKUP_DIR}/database/kaibizdb_${TIMESTAMP}.sql | cut -f1))" \
  || echo "   ❌ 데이터베이스 백업 실패"

# 4. 설정 파일 백업
echo "⚙️  [3/4] 설정 파일 백업 중..."
cp -r "${SOURCE_DIR}/config" "${BACKUP_DIR}/config/" 2>/dev/null || true
cp "${SOURCE_DIR}/.env" "${BACKUP_DIR}/config/.env" 2>/dev/null || true
cp "${SOURCE_DIR}/.env.example" "${BACKUP_DIR}/config/.env.example" 2>/dev/null || true
echo "   ✅ 설정 파일 백업 완료"

# 5. 로그 파일 백업 (최근 30일)
echo "📝 [4/4] 로그 파일 백업 중..."
find "${SOURCE_DIR}/storage/logs" -name "*.log" -mtime -30 -exec cp {} "${BACKUP_DIR}/logs/" \; 2>/dev/null || true
LOG_COUNT=$(ls -1 "${BACKUP_DIR}/logs/" 2>/dev/null | wc -l)
echo "   ✅ 로그 파일 백업 완료 (${LOG_COUNT}개)"

# 6. 백업 메타데이터 생성
cat > "${BACKUP_DIR}/BACKUP_INFO.txt" << INFO_EOF
====================================
K-AIBA 전체 백업 정보
====================================

백업 일시: $(date)
백업 사유: Selenium/Playwright 통합 작업 전
백업 경로: ${BACKUP_DIR}

[백업 내역]
1. 소스 코드: ${BACKUP_DIR}/source/
   - 전체 소스 (vendor, node_modules 제외)
   
2. 데이터베이스: ${BACKUP_DIR}/database/
   - kaibizdb_${TIMESTAMP}.sql
   
3. 설정 파일: ${BACKUP_DIR}/config/
   - config/
   - .env
   
4. 로그 파일: ${BACKUP_DIR}/logs/
   - 최근 30일 로그 (${LOG_COUNT}개)

[디렉토리 크기]
소스 코드: $(du -sh ${BACKUP_DIR}/source 2>/dev/null | cut -f1)
데이터베이스: $(du -sh ${BACKUP_DIR}/database 2>/dev/null | cut -f1)
설정 파일: $(du -sh ${BACKUP_DIR}/config 2>/dev/null | cut -f1)
로그 파일: $(du -sh ${BACKUP_DIR}/logs 2>/dev/null | cut -f1)
총 크기: $(du -sh ${BACKUP_DIR} 2>/dev/null | cut -f1)

[복구 방법]
1. 소스 복구:
   rsync -a ${BACKUP_DIR}/source/ /var/www/webapp/kaibiz/

2. DB 복구:
   mysql -h localhost -u root kaibizdb < ${BACKUP_DIR}/database/kaibizdb_${TIMESTAMP}.sql

3. 설정 복구:
   cp -r ${BACKUP_DIR}/config/* /var/www/webapp/kaibiz/config/
   cp ${BACKUP_DIR}/config/.env /var/www/webapp/kaibiz/.env

작업자: 아리 (AI Developer)
====================================
INFO_EOF

echo ""
echo "======================================"
echo "✅ 백업 완료!"
echo "======================================"
echo "백업 경로: ${BACKUP_DIR}"
echo "총 크기: $(du -sh ${BACKUP_DIR} 2>/dev/null | cut -f1)"
echo "완료 시간: $(date)"
echo ""
echo "복구 명령어:"
echo "  소스: rsync -a ${BACKUP_DIR}/source/ /var/www/webapp/kaibiz/"
echo "  DB: mysql -h localhost -u root kaibizdb < ${BACKUP_DIR}/database/kaibizdb_${TIMESTAMP}.sql"
echo ""
