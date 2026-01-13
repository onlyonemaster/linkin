#!/bin/bash
echo "=== 챗봇 중복 수정 롤백 ==="
BACKUP_DIR="/var/www/webapp/kaibiz_chatbot_fix_20260105_191616"

if [ ! -f "$BACKUP_DIR/main.php" ]; then
    echo "❌ 백업 파일 없음: $BACKUP_DIR/main.php"
    exit 1
fi

echo "백업 파일 복원 중..."
cp "$BACKUP_DIR/main.php" /var/www/webapp/kaibiz/app/Views/Layouts/main.php
cp "$BACKUP_DIR/ai-chatbot.php" /var/www/webapp/kaibiz/app/Views/components/ai-chatbot.php 2>/dev/null

echo "✅ 롤백 완료!"
echo ""
echo "테스트: curl -I https://kaiba.kiam.kr/"
curl -I https://kaiba.kiam.kr/ 2>&1 | head -1
