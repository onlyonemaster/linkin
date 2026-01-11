<?php
// DB 연결 테스트
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "PHP 버전: " . phpversion() . "\n";
echo "PDO MySQL 확장: " . (extension_loaded('pdo_mysql') ? '설치됨' : '없음') . "\n\n";

try {
    $dsn = "mysql:host=localhost;dbname=aiwebdb;charset=utf8mb4";
    $pdo = new PDO($dsn, 'aiwebuser', 'AiWeb2026!');
    echo "✓ DB 연결 성공!\n";
    
    $stmt = $pdo->query("SELECT COUNT(*) as cnt FROM users");
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    echo "✓ 사용자 수: " . $result['cnt'] . "\n";
    
} catch (Exception $e) {
    echo "✗ DB 연결 실패: " . $e->getMessage() . "\n";
}
