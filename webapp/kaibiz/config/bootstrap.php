<?php
/**
 * K-AIBA Platform - Bootstrap
 * 애플리케이션 부트스트랩
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */

// 에러 리포팅 설정
error_reporting(E_ALL);
ini_set('display_errors', 1);

// 타임존 설정
date_default_timezone_set('Asia/Seoul');

// 상수 정의
define('DS', DIRECTORY_SEPARATOR);
define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . DS . 'app');
define('PUBLIC_PATH', ROOT_PATH . DS . 'public');
define('CONFIG_PATH', ROOT_PATH . DS . 'config');
define('STORAGE_PATH', ROOT_PATH . DS . 'storage');

// .env 파일 로드 함수
function loadEnv($path = null) {
    $path = $path ?? ROOT_PATH . DS . '.env';
    
    if (!file_exists($path)) {
        die('.env file not found at: ' . $path);
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        // 주석 제거
        if (strpos(trim($line), '#') === 0) {
            continue;
        }

        // key=value 파싱
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);

            // 따옴표 제거
            $value = trim($value, '"\'');

            // 환경변수 설정
            if (!array_key_exists($key, $_ENV)) {
                $_ENV[$key] = $value;
                putenv("$key=$value");
            }
        }
    }
}

// .env 로드
loadEnv();

// 설정 파일 로드 함수
function config($key = null, $default = null) {
    static $config = [];
    static $loading = []; // 재귀 방지

    if ($key === null) {
        return $config;
    }
    
    // 타입 체크: 문자열이 아니면 기본값 반환
    if (!is_string($key)) {
        error_log("Config key must be string, " . gettype($key) . " given");
        return $default;
    }
    
    // 재귀 방지 체크
    if (isset($loading[$key])) {
        error_log("Config recursion detected for key: $key");
        return $default;
    }

    // 점(.) 표기법 지원: 'app.name' => config/app.php의 ['name']
    $parts = explode('.', $key);
    $file = array_shift($parts);

    // 설정 파일 캐싱
    if (!isset($config[$file])) {
        $configFile = CONFIG_PATH . DS . $file . '.php';
        
        if (!file_exists($configFile)) {
            return $default;
        }

        // 로딩 중 표시 (재귀 방지)
        $loading[$key] = true;
        
        // 디버깅용 로그
        error_log("Loading config file: $file");
        
        $config[$file] = require $configFile;
        unset($loading[$key]);
    }

    // 중첩된 배열 접근
    $value = $config[$file];
    foreach ($parts as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }

    return $value;
}

// 환경변수 헬퍼 함수
function env($key, $default = null) {
    $value = $_ENV[$key] ?? getenv($key);
    
    if ($value === false) {
        return $default;
    }

    // boolean 변환
    switch (strtolower($value)) {
        case 'true':
        case '(true)':
            return true;
        case 'false':
        case '(false)':
            return false;
        case 'null':
        case '(null)':
            return null;
    }

    return $value;
}

// Autoloader 등록
spl_autoload_register(function ($class) {
    // 네임스페이스를 디렉토리 경로로 변환
    // App\Controllers\HomeController => app/Controllers/HomeController.php
    
    $prefix = 'App\\';
    $base_dir = APP_PATH . DS;

    // 클래스가 네임스페이스 프리픽스를 사용하는지 확인
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    // 상대 클래스 이름 얻기
    $relative_class = substr($class, $len);

    // 네임스페이스 구분자를 디렉토리 구분자로 변경
    $file = $base_dir . str_replace('\\', DS, $relative_class) . '.php';

    // 파일이 존재하면 로드
    if (file_exists($file)) {
        require $file;
    }
});

// 세션 시작
if (session_status() === PHP_SESSION_NONE) {
    session_start([
        'cookie_lifetime' => 7200, // 2 hours
        'cookie_path' => '/',
        'cookie_domain' => '.kiam.kr', // KIAM 도메인 전체에서 사용
        'cookie_secure' => true,
        'cookie_httponly' => true,
        'cookie_samesite' => 'None', // 크로스 도메인을 위해 None으로 변경
    ]);
}

// 보안 헤더 설정
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');

if (config('app.env') === 'production') {
    header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
}

// 에러 핸들링 (production 환경)
if (config('app.env') === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
    
    set_exception_handler(function ($exception) {
        error_log($exception->getMessage());
        http_response_code(500);
        require APP_PATH . DS . 'views' . DS . 'errors' . DS . '500.php';
    });
}
