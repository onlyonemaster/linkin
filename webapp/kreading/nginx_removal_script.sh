#!/bin/bash

################################################################################
# Nginx 완전 제거 및 Apache 단독 운영 전환 스크립트
# 작성일: 2025-12-28
# 프로젝트: 국민AI역량진흥문화원 (krcc.kiam.kr)
################################################################################

set -e  # 에러 발생 시 중단

# 색상 정의
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# 로그 함수
log_info() {
    echo -e "${BLUE}[INFO]${NC} $1"
}

log_success() {
    echo -e "${GREEN}[✓]${NC} $1"
}

log_warning() {
    echo -e "${YELLOW}[⚠]${NC} $1"
}

log_error() {
    echo -e "${RED}[✗]${NC} $1"
}

# 타임스탬프
TIMESTAMP=$(date +%Y%m%d_%H%M%S)
BACKUP_DIR="/var/www/webapp/kreading/backups"

################################################################################
# Phase 0: 사전 준비
################################################################################

phase0_prepare() {
    log_info "=== Phase 0: 사전 준비 시작 ==="
    
    # 백업 디렉토리 생성
    mkdir -p "$BACKUP_DIR"
    log_success "백업 디렉토리 생성: $BACKUP_DIR"
    
    # Apache 설정 백업
    log_info "Apache 설정 백업 중..."
    tar -czf "$BACKUP_DIR/apache_conf_${TIMESTAMP}.tar.gz" /etc/httpd/conf.d/*.conf 2>/dev/null
    log_success "Apache 설정 백업 완료"
    
    # Nginx 설정 백업
    if [ -d "/etc/nginx" ]; then
        log_info "Nginx 설정 백업 중..."
        tar -czf "$BACKUP_DIR/nginx_conf_${TIMESTAMP}.tar.gz" /etc/nginx/ 2>/dev/null
        log_success "Nginx 설정 백업 완료"
    fi
    
    # SSL 인증서 백업
    log_info "SSL 인증서 백업 중..."
    tar -czf "$BACKUP_DIR/ssl_certs_${TIMESTAMP}.tar.gz" /var/www/kiam_ssl/ /etc/letsencrypt/ 2>/dev/null || true
    log_success "SSL 인증서 백업 완료"
    
    # 현재 상태 문서화
    log_info "현재 상태 문서화 중..."
    {
        echo "=== Service Status ==="
        systemctl status httpd nginx 2>&1 || true
        echo ""
        echo "=== PM2 Status ==="
        pm2 list 2>&1 || true
        echo ""
        echo "=== Port Status ==="
        netstat -tlnp 2>&1 || true
        echo ""
        echo "=== Apache Configuration ==="
        httpd -V 2>&1 || true
    } > "$BACKUP_DIR/system_status_${TIMESTAMP}.txt"
    log_success "시스템 상태 문서화 완료"
    
    log_success "=== Phase 0 완료 ===\n"
}

################################################################################
# Phase 1: Nginx 제거
################################################################################

phase1_remove_nginx() {
    log_info "=== Phase 1: Nginx 제거 시작 ==="
    
    # Nginx 중지
    log_info "Nginx 중지 중..."
    systemctl stop nginx 2>/dev/null || log_warning "Nginx가 이미 중지되어 있습니다"
    log_success "Nginx 중지 완료"
    
    # Nginx 자동 시작 비활성화
    log_info "Nginx 자동 시작 비활성화 중..."
    systemctl disable nginx 2>/dev/null || log_warning "Nginx가 이미 비활성화되어 있습니다"
    log_success "Nginx 자동 시작 비활성화 완료"
    
    # Nginx 설정 파일 이동
    log_info "Nginx 설정 파일 이동 중..."
    mkdir -p /var/backups/nginx_configs_${TIMESTAMP}
    
    if [ -d "/etc/nginx/sites-available" ]; then
        mv /etc/nginx/sites-available/* /var/backups/nginx_configs_${TIMESTAMP}/ 2>/dev/null || true
        log_success "sites-available 이동 완료"
    fi
    
    if [ -d "/etc/nginx/sites-enabled" ]; then
        rm -f /etc/nginx/sites-enabled/* 2>/dev/null || true
        log_success "sites-enabled 정리 완료"
    fi
    
    if [ -d "/etc/nginx/conf.d" ]; then
        mv /etc/nginx/conf.d/*.conf /var/backups/nginx_configs_${TIMESTAMP}/ 2>/dev/null || true
        log_success "conf.d 정리 완료"
    fi
    
    # Nginx 상태 확인
    log_info "Nginx 상태 확인..."
    if systemctl is-active --quiet nginx; then
        log_error "Nginx가 여전히 실행 중입니다!"
        exit 1
    else
        log_success "Nginx 완전 중지 확인"
    fi
    
    log_success "=== Phase 1 완료 ===\n"
}

################################################################################
# Phase 2: Apache 설정 최적화
################################################################################

phase2_optimize_apache() {
    log_info "=== Phase 2: Apache 설정 최적화 시작 ==="
    
    # 2.1 openwp.kiam.kr SSL 수정
    log_info "openwp.kiam.kr SSL 인증서 수정 중..."
    OPENWP_CONF="/etc/httpd/conf.d/010-openwp.kiam.kr.conf"
    
    if [ -f "$OPENWP_CONF" ]; then
        # 백업
        cp "$OPENWP_CONF" "${OPENWP_CONF}.pre_migration_${TIMESTAMP}"
        
        # SSL 인증서 경로 변경
        sed -i 's|SSLCertificateFile /var/www/kiam_ssl/openwp.crt|SSLCertificateFile /var/www/kiam_ssl/fullchain.pem|g' "$OPENWP_CONF"
        sed -i 's|SSLCertificateKeyFile /var/www/kiam_ssl/openwp.key|SSLCertificateKeyFile /var/www/kiam_ssl/privkey_nopass.pem|g' "$OPENWP_CONF"
        sed -i 's|^[[:space:]]*SSLCertificateChainFile|# SSLCertificateChainFile|g' "$OPENWP_CONF"
        
        log_success "openwp.kiam.kr SSL 설정 업데이트 완료"
    else
        log_warning "$OPENWP_CONF 파일을 찾을 수 없습니다"
    fi
    
    # 2.2 성능 튜닝 설정 추가
    log_info "Apache 성능 튜닝 설정 추가 중..."
    PERF_CONF="/etc/httpd/conf.d/zzz-performance.conf"
    
    cat > "$PERF_CONF" << 'EOF'
# Apache Performance Tuning
# Created by Migration Script

# KeepAlive 설정
KeepAlive On
MaxKeepAliveRequests 100
KeepAliveTimeout 5

# 프록시 타임아웃
ProxyTimeout 120

# 압축 활성화
<IfModule mod_deflate.c>
    AddOutputFilterByType DEFLATE text/html text/plain text/xml text/css text/javascript application/javascript application/json
    AddOutputFilterByType DEFLATE application/xml application/xhtml+xml application/rss+xml
    DeflateCompressionLevel 6
</IfModule>

# 브라우저 캐싱
<IfModule mod_expires.c>
    ExpiresActive On
    ExpiresByType image/jpg "access plus 1 year"
    ExpiresByType image/jpeg "access plus 1 year"
    ExpiresByType image/gif "access plus 1 year"
    ExpiresByType image/png "access plus 1 year"
    ExpiresByType image/webp "access plus 1 year"
    ExpiresByType image/svg+xml "access plus 1 year"
    ExpiresByType text/css "access plus 1 month"
    ExpiresByType application/javascript "access plus 1 month"
    ExpiresByType application/pdf "access plus 1 month"
    ExpiresByType text/html "access plus 0 seconds"
</IfModule>

# ETag 비활성화 (캐싱 효율 향상)
FileETag None

# 보안 헤더
<IfModule mod_headers.c>
    Header always set X-Content-Type-Options "nosniff"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-XSS-Protection "1; mode=block"
</IfModule>
EOF
    log_success "성능 튜닝 설정 추가 완료"
    
    # 2.3 Apache 설정 검증
    log_info "Apache 설정 검증 중..."
    if httpd -t 2>&1 | grep -q "Syntax OK"; then
        log_success "Apache 설정 문법 검증 성공"
    else
        log_error "Apache 설정에 오류가 있습니다!"
        httpd -t
        exit 1
    fi
    
    # 2.4 Apache 재시작 (Graceful)
    log_info "Apache 재시작 중 (Graceful Reload)..."
    systemctl reload httpd
    sleep 3
    
    if systemctl is-active --quiet httpd; then
        log_success "Apache 재시작 완료"
    else
        log_error "Apache 재시작 실패!"
        exit 1
    fi
    
    log_success "=== Phase 2 완료 ===\n"
}

################################################################################
# Phase 3: 테스트 및 검증
################################################################################

phase3_test() {
    log_info "=== Phase 3: 테스트 및 검증 시작 ==="
    
    # 3.1 Apache 상태 확인
    log_info "Apache 상태 확인..."
    if systemctl is-active --quiet httpd; then
        log_success "Apache 정상 작동 중"
    else
        log_error "Apache가 작동하지 않습니다!"
        exit 1
    fi
    
    # 3.2 포트 리스닝 확인
    log_info "포트 리스닝 확인..."
    if netstat -tlnp | grep -q ":80.*httpd"; then
        log_success "포트 80 리스닝 중 (httpd)"
    else
        log_warning "포트 80 리스닝 상태 확인 필요"
    fi
    
    if netstat -tlnp | grep -q ":443.*httpd"; then
        log_success "포트 443 리스닝 중 (httpd)"
    else
        log_warning "포트 443 리스닝 상태 확인 필요"
    fi
    
    # 3.3 모든 도메인 HTTPS 테스트
    log_info "도메인 HTTPS 테스트 중..."
    
    DOMAINS=(
        "krcc.kiam.kr"
        "mis.kiam.kr"
        "makeup.kiam.kr"
        "openwp.kiam.kr"
        "cleanpad.kiam.kr"
        "open.kiam.kr"
        "onlyreader.kiam.kr"
    )
    
    FAILED_DOMAINS=()
    
    for domain in "${DOMAINS[@]}"; do
        if curl -sI --max-time 5 "https://$domain" 2>&1 | grep -q "HTTP"; then
            log_success "✓ $domain"
        else
            log_error "✗ $domain - 접속 실패"
            FAILED_DOMAINS+=("$domain")
        fi
    done
    
    if [ ${#FAILED_DOMAINS[@]} -eq 0 ]; then
        log_success "모든 도메인 HTTPS 테스트 통과"
    else
        log_warning "일부 도메인 접속 실패: ${FAILED_DOMAINS[*]}"
    fi
    
    # 3.4 PM2 프로세스 확인
    log_info "PM2 프로세스 확인..."
    if pm2 list 2>/dev/null | grep -q "online"; then
        log_success "PM2 프로세스 정상 작동 중"
    else
        log_warning "PM2 프로세스 상태 확인 필요"
    fi
    
    log_success "=== Phase 3 완료 ===\n"
}

################################################################################
# Phase 4: 최종 정리
################################################################################

phase4_finalize() {
    log_info "=== Phase 4: 최종 정리 시작 ==="
    
    # 마이그레이션 리포트 생성
    REPORT_FILE="$BACKUP_DIR/migration_report_${TIMESTAMP}.txt"
    
    {
        echo "========================================="
        echo "Nginx 제거 마이그레이션 리포트"
        echo "========================================="
        echo "실행 시간: $(date)"
        echo "작업자: $(whoami)"
        echo ""
        echo "=== 백업 파일 ==="
        ls -lh "$BACKUP_DIR"
        echo ""
        echo "=== 서비스 상태 ==="
        systemctl status httpd --no-pager
        echo ""
        systemctl status nginx --no-pager 2>&1 || echo "Nginx: inactive"
        echo ""
        echo "=== PM2 프로세스 ==="
        pm2 list
        echo ""
        echo "=== 포트 상태 ==="
        netstat -tlnp | grep -E "httpd|node"
        echo ""
        echo "=== Apache 설정 ==="
        httpd -V
        echo ""
        echo "========================================="
        echo "마이그레이션 완료!"
        echo "========================================="
    } > "$REPORT_FILE"
    
    log_success "마이그레이션 리포트 생성: $REPORT_FILE"
    
    # 롤백 스크립트 생성
    ROLLBACK_SCRIPT="$BACKUP_DIR/rollback_${TIMESTAMP}.sh"
    
    cat > "$ROLLBACK_SCRIPT" << EOF
#!/bin/bash
# 롤백 스크립트 - Nginx 재활성화

echo "롤백 시작..."

# Nginx 재활성화
systemctl enable nginx
systemctl start nginx

# Apache 내부 포트로 변경 (필요시)
# sed -i 's/Listen 80/Listen 8080/g' /etc/httpd/conf/httpd.conf
# sed -i 's/Listen 443/Listen 8443/g' /etc/httpd/conf.d/ssl.conf
# systemctl reload httpd

echo "롤백 완료!"
echo "주의: Nginx 설정 복원이 필요합니다."
EOF
    
    chmod +x "$ROLLBACK_SCRIPT"
    log_success "롤백 스크립트 생성: $ROLLBACK_SCRIPT"
    
    log_success "=== Phase 4 완료 ===\n"
}

################################################################################
# 메인 실행
################################################################################

main() {
    echo ""
    log_info "========================================="
    log_info "Nginx 완전 제거 마이그레이션 스크립트"
    log_info "========================================="
    echo ""
    
    # Root 권한 확인
    if [ "$EUID" -ne 0 ]; then 
        log_error "이 스크립트는 root 권한으로 실행해야 합니다."
        exit 1
    fi
    
    # 사용자 확인
    log_warning "이 스크립트는 다음 작업을 수행합니다:"
    echo "  1. Nginx 중지 및 비활성화"
    echo "  2. Apache 설정 최적화"
    echo "  3. SSL 인증서 경로 업데이트"
    echo "  4. 성능 튜닝 설정 추가"
    echo ""
    read -p "계속하시겠습니까? (yes/no): " -r
    echo
    
    if [[ ! $REPLY =~ ^[Yy][Ee][Ss]$ ]]; then
        log_info "작업이 취소되었습니다."
        exit 0
    fi
    
    # 각 Phase 실행
    phase0_prepare
    phase1_remove_nginx
    phase2_optimize_apache
    phase3_test
    phase4_finalize
    
    echo ""
    log_success "========================================="
    log_success "마이그레이션 완료!"
    log_success "========================================="
    echo ""
    log_info "다음 단계:"
    echo "  1. 24시간 동안 로그 모니터링: tail -f /var/log/httpd/error_log"
    echo "  2. PM2 프로세스 확인: pm2 monit"
    echo "  3. SSL 인증서 만료일 확인: certbot certificates"
    echo "  4. 리포트 확인: cat $BACKUP_DIR/migration_report_${TIMESTAMP}.txt"
    echo ""
    log_info "롤백이 필요한 경우: bash $BACKUP_DIR/rollback_${TIMESTAMP}.sh"
    echo ""
}

# 스크립트 실행
main "$@"
