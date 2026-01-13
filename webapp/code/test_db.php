<?php
/**
 * Database Connection Test
 */

// Load environment variables
if (file_exists(__DIR__ . '/.env')) {
    $lines = file(__DIR__ . '/.env', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos(trim($line), '#') === 0) continue;
        list($key, $value) = explode('=', $line, 2);
        $_ENV[trim($key)] = trim($value);
    }
}

try {
    $dsn = sprintf(
        "mysql:host=%s;port=%s;dbname=%s;charset=%s",
        $_ENV['DB_HOST'],
        $_ENV['DB_PORT'],
        $_ENV['DB_DATABASE'],
        $_ENV['DB_CHARSET']
    );
    
    $pdo = new PDO($dsn, $_ENV['DB_USERNAME'], $_ENV['DB_PASSWORD'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    
    echo "✅ 데이터베이스 연결 성공!\n\n";
    
    // 테이블 확인
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "📊 테이블 목록 (" . count($tables) . "개):\n";
    foreach ($tables as $table) {
        echo "  - $table\n";
    }
    echo "\n";
    
    // 에이전트 확인
    $stmt = $pdo->query("SELECT agent_id, name, type, status FROM agents");
    $agents = $stmt->fetchAll();
    echo "🤖 AI 에이전트 (" . count($agents) . "개):\n";
    foreach ($agents as $agent) {
        echo "  - {$agent['name']} ({$agent['type']}) - {$agent['status']}\n";
    }
    echo "\n";
    
    // 시스템 설정 확인
    $stmt = $pdo->query("SELECT config_key, config_value FROM system_config");
    $configs = $stmt->fetchAll();
    echo "⚙️  시스템 설정 (" . count($configs) . "개):\n";
    foreach ($configs as $config) {
        echo "  - {$config['config_key']}: {$config['config_value']}\n";
    }
    
    echo "\n✅ 모든 테스트 통과!\n";
    
} catch (PDOException $e) {
    echo "❌ 데이터베이스 연결 실패: " . $e->getMessage() . "\n";
    exit(1);
}
