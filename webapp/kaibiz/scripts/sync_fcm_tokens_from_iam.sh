#!/bin/bash
################################################################################
# 🚀 phone.kiam.kr FCM 토큰 자동 동기화 스크립트
################################################################################
# 
# 이 스크립트는 다음 작업을 자동으로 수행합니다:
# 1. IAM 서버 (222.239.248.226)에 SSH 접속
# 2. kiam DB에서 FCM 토큰 조회
# 3. phone.kiam.kr (mysms_auth_dev) DB에 자동 업데이트
# 4. 동기화 결과 로그 저장
#
# 사용법:
#   bash scripts/sync_fcm_tokens_from_iam.sh
#
################################################################################

set -e  # 오류 발생 시 즉시 중단

# 색상 정의
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# 설정
IAM_HOST="222.239.248.226"
IAM_PORT="10022"
IAM_USER="root"
IAM_PASS="onlykiam12#\$"

KIAM_DB="kiam"
KIAM_TABLE="Gn_MMS_Number"

PHONE_DB="mysms_auth_dev"
PHONE_DB_USER="mysms_auth"
PHONE_DB_PASS="onlyOpen12dbdb"
PHONE_DB_HOST="localhost"

LOG_FILE="/var/www//webapp/kaibiz/storage/logs/fcm_sync.log"
TEMP_JSON="/tmp/fcm_tokens_$(date +%Y%m%d_%H%M%S).json"

# 로그 함수
log() {
    echo -e "${GREEN}[$(date '+%Y-%m-%d %H:%M:%S')]${NC} $1" | tee -a "$LOG_FILE"
}

error() {
    echo -e "${RED}[$(date '+%Y-%m-%d %H:%M:%S')] ERROR:${NC} $1" | tee -a "$LOG_FILE"
}

warn() {
    echo -e "${YELLOW}[$(date '+%Y-%m-%d %H:%M:%S')] WARNING:${NC} $1" | tee -a "$LOG_FILE"
}

info() {
    echo -e "${BLUE}[$(date '+%Y-%m-%d %H:%M:%S')] INFO:${NC} $1" | tee -a "$LOG_FILE"
}

################################################################################
# Step 1: IAM 서버 접속 테스트
################################################################################

log "========================================="
log "  FCM 토큰 자동 동기화 시작"
log "========================================="

info "Step 1: IAM 서버 접속 테스트..."

if ! sshpass -p "$IAM_PASS" ssh -o StrictHostKeyChecking=no -o ConnectTimeout=10 -p "$IAM_PORT" "$IAM_USER@$IAM_HOST" "echo 'Connection OK'" &>/dev/null; then
    error "IAM 서버 접속 실패!"
    error "서버: $IAM_HOST:$IAM_PORT"
    exit 1
fi

log "✅ IAM 서버 접속 성공!"

################################################################################
# Step 2: FCM 토큰 데이터 조회
################################################################################

info "Step 2: FCM 토큰 데이터 조회 (IAM 서버)..."

# phone.kiam.kr에 등록된 전화번호 목록 가져오기
REGISTERED_PHONES=$(mysql -h "$PHONE_DB_HOST" -u "$PHONE_DB_USER" -p"$PHONE_DB_PASS" "$PHONE_DB" -N -e "
SELECT GROUP_CONCAT(CONCAT('\\\"', phone, '\\\"') SEPARATOR ',')
FROM phone_numbers
WHERE status = 'active'
" 2>/dev/null)

if [ -z "$REGISTERED_PHONES" ]; then
    warn "등록된 전화번호가 없습니다. 기본 번호로 조회합니다."
    REGISTERED_PHONES="'01055646400','01025282697','01067330456','01032304818','01067226400'"
else
    REGISTERED_PHONES="$REGISTERED_PHONES"
fi

info "조회 대상 전화번호: $REGISTERED_PHONES"

# IAM 서버에서 FCM 토큰 조회
FCM_DATA=$(sshpass -p "$IAM_PASS" ssh -o StrictHostKeyChecking=no -p "$IAM_PORT" "$IAM_USER@$IAM_HOST" "
mysql -u root -p'onlyKiamdb12!@' $KIAM_DB -N -e \"
SELECT 
  CONCAT(
    '{',
    '\\\\\\\"phone\\\\\\\":\\\\\\\"', sendnum, '\\\\\\\",',
    '\\\\\\\"mem_id\\\\\\\":\\\\\\\"', mem_id, '\\\\\\\",',
    '\\\\\\\"fcm_token\\\\\\\":\\\\\\\"', pkey, '\\\\\\\",',
    '\\\\\\\"app_ver\\\\\\\":\\\\\\\"', app_ver, '\\\\\\\",',
    '\\\\\\\"last_activity\\\\\\\":\\\\\\\"', act_time, '\\\\\\\"',
    '}'
  ) AS json_data
FROM $KIAM_TABLE 
WHERE sendnum IN ($REGISTERED_PHONES)
  AND pkey IS NOT NULL 
  AND pkey != ''
ORDER BY act_time DESC
\" 2>&1 | grep -v '^mysql:'" 2>&1)

if [ -z "$FCM_DATA" ]; then
    error "FCM 토큰 데이터를 찾을 수 없습니다!"
    exit 1
fi

# JSON 파일 저장
echo "$FCM_DATA" > "$TEMP_JSON"

# 데이터 개수 확인
TOKEN_COUNT=$(echo "$FCM_DATA" | grep -c "^{")
log "✅ FCM 토큰 $TOKEN_COUNT 개 조회 완료!"

################################################################################
# Step 3: phone.kiam.kr DB에 FCM 토큰 업데이트
################################################################################

info "Step 3: phone.kiam.kr DB 업데이트..."

UPDATED_COUNT=0
FAILED_COUNT=0

while IFS= read -r line; do
    if [[ "$line" == "{"* ]]; then
        # JSON 파싱 (jq가 없을 경우를 대비한 간단한 파싱)
        PHONE=$(echo "$line" | sed -n 's/.*"phone":"\([^"]*\)".*/\1/p')
        MEM_ID=$(echo "$line" | sed -n 's/.*"mem_id":"\([^"]*\)".*/\1/p')
        FCM_TOKEN=$(echo "$line" | sed -n 's/.*"fcm_token":"\([^"]*\)".*/\1/p')
        APP_VER=$(echo "$line" | sed -n 's/.*"app_ver":"\([^"]*\)".*/\1/p')
        LAST_ACTIVITY=$(echo "$line" | sed -n 's/.*"last_activity":"\([^"]*\)".*/\1/p')
        
        if [ -n "$PHONE" ] && [ -n "$FCM_TOKEN" ]; then
            info "업데이트 중: $PHONE ($MEM_ID)"
            
            # phone_numbers 테이블 업데이트
            RESULT=$(mysql -h "$PHONE_DB_HOST" -u "$PHONE_DB_USER" -p"$PHONE_DB_PASS" "$PHONE_DB" -N -e "
UPDATE phone_numbers 
SET 
    fcm_token = '$FCM_TOKEN',
    fcm_token_updated_at = NOW(),
    fcm_verified = 1,
    fcm_last_sync_at = NOW(),
    kiam_member_id = '$MEM_ID',
    kiam_app_version = '$APP_VER'
WHERE phone = '$PHONE';

SELECT ROW_COUNT();
" 2>&1)
            
            if echo "$RESULT" | grep -q "^[1-9]"; then
                log "  ✅ $PHONE 업데이트 성공 (FCM: ${FCM_TOKEN:0:30}...)"
                ((UPDATED_COUNT++))
                
                # fcm_sync_log에 로그 저장
                mysql -h "$PHONE_DB_HOST" -u "$PHONE_DB_USER" -p"$PHONE_DB_PASS" "$PHONE_DB" -e "
INSERT INTO fcm_sync_log (
    phone_number_id,
    phone,
    sync_type,
    kiam_member_id,
    fcm_token,
    app_version,
    last_activity,
    sync_status,
    created_at
) VALUES (
    (SELECT id FROM phone_numbers WHERE phone = '$PHONE' LIMIT 1),
    '$PHONE',
    'auto',
    '$MEM_ID',
    '$FCM_TOKEN',
    '$APP_VER',
    '$LAST_ACTIVITY',
    'success',
    NOW()
)" 2>&1 >/dev/null
            else
                warn "  ⚠️  $PHONE 업데이트 실패 (전화번호가 등록되지 않았을 수 있습니다)"
                ((FAILED_COUNT++))
            fi
        fi
    fi
done < "$TEMP_JSON"

################################################################################
# Step 4: 결과 요약
################################################################################

log "========================================="
log "  FCM 토큰 동기화 완료"
log "========================================="
log ""
log "📊 동기화 결과:"
log "  - 조회된 토큰 수: $TOKEN_COUNT 개"
log "  - 업데이트 성공: $UPDATED_COUNT 개"
log "  - 업데이트 실패: $FAILED_COUNT 개"
log ""
log "📁 로그 파일: $LOG_FILE"
log "📁 임시 JSON: $TEMP_JSON"
log ""

# 업데이트된 전화번호 목록 출력
info "업데이트된 전화번호 목록:"
mysql -h "$PHONE_DB_HOST" -u "$PHONE_DB_USER" -p"$PHONE_DB_PASS" "$PHONE_DB" -e "
SELECT 
    phone AS '전화번호',
    LEFT(fcm_token, 30) AS 'FCM토큰(앞30자)',
    fcm_verified AS 'FCM인증',
    kiam_member_id AS '회원ID',
    kiam_app_version AS '앱버전',
    fcm_last_sync_at AS '최종동기화'
FROM phone_numbers
WHERE fcm_token IS NOT NULL
ORDER BY fcm_last_sync_at DESC
LIMIT 10
" 2>&1 | grep -v "^mysql:"

log ""
log "🎉 모든 작업이 완료되었습니다!"

# 임시 파일 정리 (선택사항)
# rm -f "$TEMP_JSON"

exit 0
