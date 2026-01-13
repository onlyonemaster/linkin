#!/bin/bash

# 백업 시작 시간
START_TIME=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="backup/backup_${START_TIME}"

echo "=================================="
echo "K-AIBA 시스템 백업 시작"
echo "백업 시간: $(date '+%Y-%m-%d %H:%M:%S')"
echo "=================================="
echo ""

# 1. 백업 디렉토리 생성
mkdir -p ${BACKUP_DIR}/{source,database,config}
echo "✅ 백업 디렉토리 생성 완료: ${BACKUP_DIR}"
echo ""

# 2. 소스 코드 백업
echo "📦 소스 코드 백업 중..."
rsync -av --exclude='backup' \
          --exclude='node_modules' \
          --exclude='.git' \
          --exclude='vendor' \
          --exclude='*.log' \
          ./ ${BACKUP_DIR}/source/ > ${BACKUP_DIR}/source_backup.log 2>&1

if [ $? -eq 0 ]; then
    echo "✅ 소스 코드 백업 완료"
    SOURCE_SIZE=$(du -sh ${BACKUP_DIR}/source | cut -f1)
    echo "   크기: ${SOURCE_SIZE}"
    SOURCE_FILE_COUNT=$(find ${BACKUP_DIR}/source -type f | wc -l)
    echo "   파일 수: ${SOURCE_FILE_COUNT}"
else
    echo "❌ 소스 코드 백업 실패"
    exit 1
fi
echo ""

# 3. 데이터베이스 백업
echo "🗄️  데이터베이스 백업 중..."
DB_NAME="kaibizdb"
DB_USER="kaibiz"
DB_PASSWORD="onlyOpen12dbdb"
DB_FILE="${BACKUP_DIR}/database/kaibizdb_${START_TIME}.sql"

mysqldump -u ${DB_USER} -p${DB_PASSWORD} ${DB_NAME} > ${DB_FILE} 2>&1

if [ $? -eq 0 ]; then
    echo "✅ 데이터베이스 백업 완료"
    DB_SIZE=$(du -sh ${DB_FILE} | cut -f1)
    echo "   파일: kaibizdb_${START_TIME}.sql"
    echo "   크기: ${DB_SIZE}"
    
    # 테이블 목록 저장
    mysql -u ${DB_USER} -p${DB_PASSWORD} ${DB_NAME} -e "SHOW TABLES;" > ${BACKUP_DIR}/database/tables_list.txt 2>&1
    TABLE_COUNT=$(mysql -u ${DB_USER} -p${DB_PASSWORD} ${DB_NAME} -e "SHOW TABLES;" 2>/dev/null | wc -l)
    echo "   테이블 수: $((TABLE_COUNT - 1))"
    
    # 데이터베이스 크기 확인
    DB_TOTAL_SIZE=$(mysql -u ${DB_USER} -p${DB_PASSWORD} ${DB_NAME} -e "SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'Size (MB)' FROM information_schema.TABLES WHERE table_schema = '${DB_NAME}';" 2>/dev/null | tail -1)
    echo "   DB 전체 크기: ${DB_TOTAL_SIZE} MB"
else
    echo "❌ 데이터베이스 백업 실패"
    exit 1
fi
echo ""

# 4. 설정 파일 특별 백업
echo "⚙️  설정 파일 백업 중..."
cp -r config/* ${BACKUP_DIR}/config/ 2>/dev/null
if [ -f .env ]; then
    cp .env ${BACKUP_DIR}/config/.env
    echo "   .env 파일 백업 완료"
fi
if [ -f public/.htaccess ]; then
    cp public/.htaccess ${BACKUP_DIR}/config/htaccess_backup
    echo "   .htaccess 파일 백업 완료"
fi
echo "✅ 설정 파일 백업 완료"
echo ""

# 5. 백업 정보 파일 생성
echo "📝 백업 정보 파일 생성 중..."
cat > ${BACKUP_DIR}/BACKUP_INFO.txt << INFO_EOF
================================
K-AIBA 시스템 백업 정보
================================

백업 일시: $(date '+%Y-%m-%d %H:%M:%S')
백업 경로: /var/www/webapp/kaibiz/${BACKUP_DIR}

[백업 내용]
1. 소스 코드: ${BACKUP_DIR}/source/
   - 전체 파일 수: ${SOURCE_FILE_COUNT}
   - 전체 크기: ${SOURCE_SIZE}
   
2. 데이터베이스: ${BACKUP_DIR}/database/kaibizdb_${START_TIME}.sql
   - DB 이름: ${DB_NAME}
   - 테이블 수: $((TABLE_COUNT - 1))
   - DB 크기: ${DB_TOTAL_SIZE} MB
   - 백업 파일 크기: ${DB_SIZE}
   
3. 설정 파일: ${BACKUP_DIR}/config/
   - .env (환경 변수)
   - database.php (DB 설정)
   - .htaccess (웹서버 설정)

[시스템 정보]
- PHP 버전: $(php -v | head -n 1)
- MySQL 버전: $(mysql --version)
- 현재 브랜치: $(git branch --show-current 2>/dev/null || echo "N/A")
- 최근 커밋: $(git log -1 --oneline 2>/dev/null || echo "N/A")

[백업 사유]
AI 카페 시스템 개발 전 안전 백업
- 새로운 cafe.kiam.kr 서브도메인 구축 예정
- 회원 연동 작업 수행 예정
- 완전 독립 모듈로 개발
- 기존 시스템에 영향 최소화

[복구 방법]
소스 복구:
  cd /var/www/webapp/kaibiz
  rsync -av ${BACKUP_DIR}/source/ ./

데이터베이스 복구:
  mysql -u ${DB_USER} -p${DB_PASSWORD} ${DB_NAME} < ${BACKUP_DIR}/database/kaibizdb_${START_TIME}.sql

설정 파일 복구:
  cp ${BACKUP_DIR}/config/.env ./
  cp ${BACKUP_DIR}/config/htaccess_backup public/.htaccess

================================
백업 완료 시각: $(date '+%Y-%m-%d %H:%M:%S')
================================
INFO_EOF

echo "✅ 백업 정보 파일 생성 완료"
echo ""

# 6. 최신 백업 심볼릭 링크 업데이트
cd backup
rm -f latest
ln -s backup_${START_TIME} latest
cd ..
echo "✅ 최신 백업 링크 업데이트 완료 (backup/latest)"
echo ""

# 7. 백업 완료 보고
echo "=================================="
echo "✅ 전체 백업 완료!"
echo "=================================="
echo ""
echo "📁 백업 위치:"
echo "   /var/www/webapp/kaibiz/${BACKUP_DIR}"
echo ""
echo "📊 백업 요약:"
TOTAL_SIZE=$(du -sh ${BACKUP_DIR} | cut -f1)
echo "   전체 백업 크기: ${TOTAL_SIZE}"
echo "   소스 파일 수: ${SOURCE_FILE_COUNT}"
echo "   DB 테이블 수: $((TABLE_COUNT - 1))"
echo ""
echo "🔗 최신 백업 링크:"
echo "   /var/www/webapp/kaibiz/backup/latest"
echo ""
echo "📖 상세 정보:"
echo "   cat ${BACKUP_DIR}/BACKUP_INFO.txt"
echo ""
echo "=================================="
