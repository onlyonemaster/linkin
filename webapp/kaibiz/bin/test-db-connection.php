#!/usr/bin/env php
<?php
echo "=== 데이터베이스 연결 테스트 ===\n\n";

// 1. bootstrap 로드 전 환경변수 확인
echo "1. bootstrap 로드 전:\n";
echo "   \$_ENV['DB_HOST'] = " . ($_ENV['DB_HOST'] ?? 'NOT SET') . "\n";
echo "   getenv('DB_HOST') = " . (getenv('DB_HOST') ?: 'NOT SET') . "\n\n";

// 2. bootstrap 로드
require_once __DIR__ . '/../config/bootstrap.php';

echo "2. bootstrap 로드 후:\n";
echo "   \$_ENV['DB_HOST'] = " . ($_ENV['DB_HOST'] ?? 'NOT SET') . "\n";
echo "   getenv('DB_HOST') = " . (getenv('DB_HOST') ?: 'NOT SET') . "\n";
echo "   \$_ENV['DB_DATABASE'] = " . ($_ENV['DB_DATABASE'] ?? 'NOT SET') . "\n";
echo "   \$_ENV['DB_USERNAME'] = " . ($_ENV['DB_USERNAME'] ?? 'NOT SET') . "\n";
echo "   \$_ENV['DB_PASSWORD'] = " . (isset($_ENV['DB_PASSWORD']) ? '***' : 'NOT SET') . "\n\n";

// 3. Database 클래스 사용
echo "3. Database 클래스 로드:\n";
require_once __DIR__ . '/../app/Services/Core/Database.php';

use App\Services\Core\Database;

try {
    $db = new Database();
    echo "   ✅ Database 인스턴스 생성 성공\n";
    
    $result = $db->table('users')->select(['id', 'user_id', 'username'])->limit(1)->first();
    echo "   ✅ 쿼리 실행 성공\n";
    echo "   첫 번째 사용자: " . json_encode($result, JSON_UNESCAPED_UNICODE) . "\n";
    
} catch (Exception $e) {
    echo "   ❌ 에러 발생: " . $e->getMessage() . "\n";
    echo "   스택 트레이스:\n";
    echo $e->getTraceAsString() . "\n";
}

echo "\n=== 테스트 완료 ===\n";
