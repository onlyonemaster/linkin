<?php
header('Content-Type: text/plain');
echo "Step 1: Check __DIR__\n";
echo "__DIR__ = " . __DIR__ . "\n";
echo "dirname(__DIR__) = " . dirname(__DIR__) . "\n\n";

echo "Step 2: Check .env file\n";
$envPath = dirname(__DIR__) . '/.env';
echo ".env path = $envPath\n";
echo ".env exists = " . (file_exists($envPath) ? 'YES' : 'NO') . "\n\n";

if (file_exists($envPath)) {
    $content = file_get_contents($envPath);
    $lines = explode("\n", $content);
    echo "Step 3: .env content (DB lines)\n";
    foreach ($lines as $line) {
        if (strpos($line, 'DB_') === 0) {
            if (strpos($line, 'DB_PASSWORD') === 0) {
                echo "DB_PASSWORD=***\n";
            } else {
                echo "$line\n";
            }
        }
    }
}

echo "\nStep 4: Try MySQL connection directly\n";
try {
    $pdo = new PDO('mysql:host=localhost;dbname=kaibizdb', 'root', 'onlyOpen12dbdb');
    echo "✅ Direct PDO connection SUCCESS\n";
} catch (Exception $e) {
    echo "❌ Direct PDO connection FAILED: " . $e->getMessage() . "\n";
}
