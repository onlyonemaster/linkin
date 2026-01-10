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
else
    echo "❌ 소스 코드 백업 실패"
    exit 1
fi
echo ""

# 3. 데이터베이스 백업
echo "🗄️  데이터베이스 백업 중..."
DB_NAME="kaibizdb"
DB_USER="kaibiz_user"
DB_PASSWORD=""
DB_FILE="${BACKUP_DIR}/database/kaibizdb_${START_TIME}.sql"

mysqldump -u ${DB_USER} ${DB_NAME} > ${DB_FILE} 2>&1

if [ $? -eq 0 ]; then
    echo "✅ 데이터베이스 백업 완료"
    DB_SIZE=$(du -sh ${DB_FILE} | cut -f1)
    echo "   파일: kaibizdb_${START_TIME}.sql"
    echo "   크기: ${DB_SIZE}"
    
    # 테이블 목록 저장
    mysql -u ${DB_USER} ${DB_NAME} -e "SHOW TABLES;" > ${BACKUP_DIR}/database/tables_list.txt 2>&1
    TABLE_COUNT=$(wc -l < ${BACKUP_DIR}/database/tables_list.txt)
    echo "   테이블 수: $((TABLE_COUNT - 1))"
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
fi
if [ -f public/.htaccess ]; then
    cp public/.htaccess ${BACKUP_DIR}/config/htaccess_backup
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
2. 데이터베이스: ${BACKUP_DIR}/database/kaibizdb_${START_TIME}.sql
3. 설정 파일: ${BACKUP_DIR}/config/

[시스템 정보]
- PHP 버전: $(php -v | head -n 1)
- 현재 브랜치: $(git branch --show-current 2>/dev/null || echo "N/A")
- 최근 커밋: $(git log -1 --oneline 2>/dev/null || echo "N/A")

[백업 사유]
AI 카페 시스템 개발 전 안전 백업
- 새로운 cafe.kiam.kr 서브도메인 구축 예정
- 회원 연동 작업 수행 예정
- 완전 독립 모듈로 개발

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
echo "✅ 최신 백업 링크 업데이트 완료"
echo ""

# 7. 백업 완료 보고
echo "=================================="
echo "✅ 백업 완료!"
echo "=================================="
echo ""
echo "📁 백업 위치: /var/www/webapp/kaibiz/${BACKUP_DIR}"
echo "📊 전체 백업 크기: $(du -sh ${BACKUP_DIR} | cut -f1)"
echo ""
echo "복구 방법:"
echo "  소스 복구: rsync -av ${BACKUP_DIR}/source/ ./"
echo "  DB 복구: mysql -u kaibiz_user kaibizdb < ${BACKUP_DIR}/database/kaibizdb_${START_TIME}.sql"
echo ""
