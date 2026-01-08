<?php
/**
 * AI코딩 매칭세미나 데이터베이스 설정
 */

// 데이터베이스 연결 정보
define('DB_HOST', 'localhost');
define('DB_NAME', 'wp_aicodinglanding');
define('DB_USER', 'wp_user_landing');
define('DB_PASSWORD', 'WpPass2025!@#');
define('DB_CHARSET', 'utf8mb4');

// 관리자 비밀번호
define('ADMIN_PASSWORD', 'admin1234');

// 세미나 정보
define('SEMINAR_DATE', '2025년 1월 25일 (토) 14:00');
define('SEMINAR_LOCATION', '서울 강남구 (별도 안내)');
define('SEMINAR_MAX_SEATS', 50);

// 데이터베이스 연결 함수
function getDBConnection() {
    try {
        $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        return new PDO($dsn, DB_USER, DB_PASSWORD, $options);
    } catch (PDOException $e) {
        error_log("Database connection failed: " . $e->getMessage());
        return null;
    }
}

// 보안 헤더 설정 (Content-Type은 각 파일에서 설정)
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
?>
