<?php
// 직접 .env 로드 테스트
$envFile = dirname(__DIR__) . '/.env';
$envExists = file_exists($envFile);

header('Content-Type: text/plain; charset=utf-8');

echo "=== DB 연결 디버깅 ===\n\n";
echo "1. .env 파일 확인\n";
echo "   경로: $envFile\n";
echo "   존재: " . ($envExists ? 'YES' : 'NO') . "\n\n";

if ($envExists) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    echo "2. .env 내용 (DB 관련)\n";
    foreach ($lines as $line) {
        if (strpos($line, 'DB_') === 0) {
            // 비밀번호는 마스킹
            if (strpos($line, 'DB_PASSWORD') === 0) {
                echo "   DB_PASSWORD=***\n";
            } else {
                echo "   $line\n";
            }
        }
    }
    echo "\n";
}

// Bootstrap 로드 후 확인
require_once dirname(__DIR__) . '/config/bootstrap.php';

echo "3. Bootstrap 로드 후 환경변수\n";
echo "   \$_ENV['DB_HOST'] = " . ($_ENV['DB_HOST'] ?? 'NOT SET') . "\n";
echo "   getenv('DB_HOST') = " . (getenv('DB_HOST') ?: 'NOT SET') . "\n";
echo "   \$_ENV['DB_DATABASE'] = " . ($_ENV['DB_DATABASE'] ?? 'NOT SET') . "\n";
echo "   \$_ENV['DB_USERNAME'] = " . ($_ENV['DB_USERNAME'] ?? 'NOT SET') . "\n";
echo "   \$_ENV['DB_PASSWORD'] = " . (isset($_ENV['DB_PASSWORD']) ? '***' : 'NOT SET') . "\n\n";

// Database 연결 시도
echo "4. Database 연결 시도\n";
try {
    require_once dirname(__DIR__) . '/app/Services/Core/Database.php';
    use App\Services\Core\Database;
    
    $db = new Database();
    echo "   ✅ Database 인스턴스 생성 성공\n";
    
    $result = $db->table('users')->select(['id', 'username'])->limit(1)->first();
    echo "   ✅ 쿼리 실행 성공\n";
    echo "   첫 사용자: " . json_encode($result, JSON_UNESCAPED_UNICODE) . "\n";
    
} catch (Exception $e) {
    echo "   ❌ 에러: " . $e->getMessage() . "\n";
    echo "   파일: " . $e->getFile() . ":" . $e->getLine() . "\n";
}
