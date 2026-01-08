<?php
/**
 * K-AIBA Platform - Application Configuration
 * 애플리케이션 핵심 설정
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */

return [
    /*
    |--------------------------------------------------------------------------
    | Application Name
    |--------------------------------------------------------------------------
    */
    'name' => $_ENV['APP_NAME'] ?? 'K-AIBA Portal',

    /*
    |--------------------------------------------------------------------------
    | Application Environment
    |--------------------------------------------------------------------------
    | development, staging, production
    */
    'env' => $_ENV['APP_ENV'] ?? 'development',

    /*
    |--------------------------------------------------------------------------
    | Debug Mode
    |--------------------------------------------------------------------------
    */
    'debug' => filter_var($_ENV['APP_DEBUG'] ?? true, FILTER_VALIDATE_BOOLEAN),

    /*
    |--------------------------------------------------------------------------
    | Application URL
    |--------------------------------------------------------------------------
    */
    'url' => $_ENV['APP_URL'] ?? 'https://kaibiz.kiam.kr',

    /*
    |--------------------------------------------------------------------------
    | Timezone
    |--------------------------------------------------------------------------
    */
    'timezone' => $_ENV['APP_TIMEZONE'] ?? 'Asia/Seoul',

    /*
    |--------------------------------------------------------------------------
    | Locale
    |--------------------------------------------------------------------------
    */
    'locale' => 'ko',
    'fallback_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Encryption Key
    |--------------------------------------------------------------------------
    */
    'key' => $_ENV['APP_KEY'] ?? 'base64:your-32-character-secret-key-here',
    'cipher' => 'AES-256-CBC',

    /*
    |--------------------------------------------------------------------------
    | Paths
    |--------------------------------------------------------------------------
    */
    'paths' => [
        'root' => dirname(__DIR__),
        'app' => dirname(__DIR__) . '/app',
        'public' => dirname(__DIR__) . '/public',
        'storage' => dirname(__DIR__) . '/storage',
        'config' => dirname(__DIR__) . '/config',
        'views' => dirname(__DIR__) . '/app/Views',
        'uploads' => dirname(__DIR__) . '/public/uploads',
        'logs' => dirname(__DIR__) . '/storage/logs',
        'cache' => dirname(__DIR__) . '/storage/cache',
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Settings
    |--------------------------------------------------------------------------
    */
    'upload' => [
        'max_size' => (int)($_ENV['UPLOAD_MAX_SIZE'] ?? 10485760), // 10MB
        'allowed_extensions' => explode(',', $_ENV['UPLOAD_ALLOWED_EXTENSIONS'] ?? 'jpg,jpeg,png,gif,pdf,doc,docx,xls,xlsx,zip'),
        'path' => $_ENV['UPLOAD_PATH'] ?? dirname(__DIR__) . '/public/uploads',
        'url' => '/uploads',
    ],

    /*
    |--------------------------------------------------------------------------
    | Session Settings
    |--------------------------------------------------------------------------
    */
    'session' => [
        'driver' => $_ENV['SESSION_DRIVER'] ?? 'file',
        'lifetime' => (int)($_ENV['SESSION_LIFETIME'] ?? 120), // minutes
        'path' => '/',
        'domain' => parse_url($_ENV['APP_URL'] ?? '', PHP_URL_HOST),
        'secure' => filter_var($_ENV['SESSION_SECURE'] ?? true, FILTER_VALIDATE_BOOLEAN),
        'http_only' => filter_var($_ENV['SESSION_HTTP_ONLY'] ?? true, FILTER_VALIDATE_BOOLEAN),
        'same_site' => $_ENV['SESSION_SAME_SITE'] ?? 'strict',
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    */
    'security' => [
        'csrf' => [
            'token_name' => $_ENV['CSRF_TOKEN_NAME'] ?? 'csrf_token',
            'header_name' => $_ENV['CSRF_HEADER_NAME'] ?? 'X-CSRF-TOKEN',
        ],
        'password' => [
            'hash_algo' => $_ENV['PASSWORD_HASH_ALGO'] ?? 'bcrypt',
            'bcrypt_cost' => (int)($_ENV['PASSWORD_BCRYPT_COST'] ?? 12),
            'min_length' => 8,
            'require_uppercase' => true,
            'require_lowercase' => true,
            'require_numbers' => true,
            'require_special' => true,
        ],
        'ssl' => [
            'cert_path' => $_ENV['SSL_CERT_PATH'] ?? '/var/www/kiam_ssl/cert.pem',
            'key_path' => $_ENV['SSL_KEY_PATH'] ?? '/var/www/kiam_ssl/privkey.pem',
            'chain_path' => $_ENV['SSL_CHAIN_PATH'] ?? '/var/www/kiam_ssl/chain.pem',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Settings
    |--------------------------------------------------------------------------
    */
    'logging' => [
        'channel' => $_ENV['LOG_CHANNEL'] ?? 'daily',
        'level' => $_ENV['LOG_LEVEL'] ?? 'debug',
        'max_files' => (int)($_ENV['LOG_MAX_FILES'] ?? 14),
        'path' => dirname(__DIR__) . '/storage/logs',
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Settings
    |--------------------------------------------------------------------------
    */
    'cache' => [
        'driver' => $_ENV['CACHE_DRIVER'] ?? 'file',
        'prefix' => $_ENV['CACHE_PREFIX'] ?? 'kaibiz_',
        'path' => dirname(__DIR__) . '/storage/cache',
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Settings
    |--------------------------------------------------------------------------
    */
    'admin' => [
        'email' => $_ENV['ADMIN_EMAIL'] ?? 'admin@kaibiz.kiam.kr',
        'alert_email' => $_ENV['ADMIN_ALERT_EMAIL'] ?? 'alert@kaibiz.kiam.kr',
    ],
];
