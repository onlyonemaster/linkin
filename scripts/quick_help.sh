#!/bin/bash
# Quick Access Helper Script
# 사용법: source /var/www/scripts/quick_help.sh

alias domain-check='/var/www/scripts/domain_health_check.sh'
alias domain-new='/var/www/scripts/pre_deploy_check.sh'
alias domain-docs='cat /var/www/docs/QUICK_SUMMARY.md | less'

cat << 'EOF'

🚀 도메인 관리 빠른 명령어
━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

📋 명령어 목록:

  domain-check          도메인 상태 전체 점검
  domain-new <domain> <path>   신규 도메인 추가 사전 점검
  domain-docs           상세 문서 보기

📚 상세 사용법:

  # 전체 도메인 상태 점검
  $ domain-check

  # 새 도메인 추가 전 점검
  $ domain-new newdomain.kiam.kr /var/www/webapp/newproject

  # 문서 보기
  $ domain-docs

🔧 수동 명령어:

  # Apache 설정 테스트
  $ httpd -t

  # Apache 재시작
  $ systemctl reload httpd

  # 특정 도메인 헤더 확인
  $ curl -I https://도메인.kiam.kr/

  # VirtualHost 목록 보기
  $ httpd -S | grep kiam.kr

━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━

💡 Tip: 이 스크립트를 ~/.bashrc에 추가하면 항상 사용 가능
   echo "source /var/www/scripts/quick_help.sh" >> ~/.bashrc

EOF
