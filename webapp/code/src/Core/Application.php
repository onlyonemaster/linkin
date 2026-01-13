<?php
/**
 * OnlyCode Application Core
 * 
 * 전체 애플리케이션의 부트스트래핑 및 라이프사이클 관리
 */

namespace OnlyCode\Core;

use PDO;
use PDOException;

class Application
{
    private static ?Application $instance = null;
    private array $config = [];
    private ?PDO $db = null;
    private array $services = [];
    
    private function __construct()
    {
        $this->loadEnv();
        $this->loadConfig();
    }
    
    /**
     * 싱글톤 인스턴스 가져오기
     */
    public static function getInstance(): Application
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    /**
     * .env 파일 로드
     */
    private function loadEnv(): void
    {
        $envFile = dirname(__DIR__, 2) . '/.env';
        if (!file_exists($envFile)) {
            $envFile = dirname(__DIR__, 2) . '/.env.example';
        }
        
        if (file_exists($envFile)) {
            $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
            foreach ($lines as $line) {
                if (strpos(trim($line), '#') === 0) continue;
                
                list($key, $value) = explode('=', $line, 2);
                $key = trim($key);
                $value = trim($value);
                
                if (!array_key_exists($key, $_ENV)) {
                    $_ENV[$key] = $value;
                    putenv("$key=$value");
                }
            }
        }
    }
    
    /**
     * 설정 로드
     */
    private function loadConfig(): void
    {
        $this->config = [
            'app' => [
                'env' => $_ENV['APP_ENV'] ?? 'production',
                'debug' => filter_var($_ENV['APP_DEBUG'] ?? 'false', FILTER_VALIDATE_BOOLEAN),
                'url' => $_ENV['APP_URL'] ?? 'https://onlycode.kiam.kr',
            ],
            'database' => [
                'host' => $_ENV['DB_HOST'] ?? 'localhost',
                'port' => $_ENV['DB_PORT'] ?? '3306',
                'database' => $_ENV['DB_DATABASE'] ?? 'codedb',
                'username' => $_ENV['DB_USERNAME'] ?? 'onlycode_user',
                'password' => $_ENV['DB_PASSWORD'] ?? '',
                'charset' => $_ENV['DB_CHARSET'] ?? 'utf8mb4',
            ],
            'api' => [
                'deepseek_key' => $_ENV['DEEPSEEK_API_KEY'] ?? '',
                'pexels_key' => $_ENV['PEXELS_API_KEY'] ?? '',
                'claude_key' => $_ENV['CLAUDE_API_KEY'] ?? '',
            ],
            'storage' => [
                'logs' => $_ENV['STORAGE_LOGS'] ?? '/var/www/webapp/code/storage/logs',
                'cache' => $_ENV['STORAGE_CACHE'] ?? '/var/www/webapp/code/storage/cache',
                'memory' => $_ENV['STORAGE_MEMORY'] ?? '/var/www/webapp/code/storage/memory',
            ],
        ];
    }
    
    /**
     * 데이터베이스 연결 가져오기
     */
    public function getDb(): PDO
    {
        if ($this->db === null) {
            $config = $this->config['database'];
            $dsn = "mysql:host={$config['host']};port={$config['port']};dbname={$config['database']};charset={$config['charset']}";
            
            try {
                $this->db = new PDO($dsn, $config['username'], $config['password'], [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]);
            } catch (PDOException $e) {
                $this->handleError('Database connection failed: ' . $e->getMessage());
            }
        }
        
        return $this->db;
    }
    
    /**
     * 설정 가져오기
     */
    public function config(string $key, $default = null)
    {
        $keys = explode('.', $key);
        $value = $this->config;
        
        foreach ($keys as $k) {
            if (!isset($value[$k])) {
                return $default;
            }
            $value = $value[$k];
        }
        
        return $value;
    }
    
    /**
     * 서비스 등록
     */
    public function register(string $name, $service): void
    {
        $this->services[$name] = $service;
    }
    
    /**
     * 서비스 가져오기
     */
    public function get(string $name)
    {
        return $this->services[$name] ?? null;
    }
    
    /**
     * 에러 처리
     */
    private function handleError(string $message): void
    {
        if ($this->config('app.debug')) {
            throw new \RuntimeException($message);
        }
        
        error_log($message);
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
        exit;
    }
    
    /**
     * 애플리케이션 실행
     */
    public function run(): void
    {
        try {
            // 라우팅 처리
            $router = new Router();
            $this->register('router', $router);
            
            // 기본 라우트 등록
            $this->registerRoutes($router);
            
            // 요청 처리
            $router->dispatch();
            
        } catch (\Exception $e) {
            $this->handleError($e->getMessage());
        }
    }
    
    /**
     * 라우트 등록
     */
    private function registerRoutes(Router $router): void
    {
        // API 라우트
        $router->get('/api/health', function() {
            return ['status' => 'ok', 'timestamp' => time()];
        });
        
        $router->get('/api/v1/agents/status', 'OnlyCode\\API\\AgentController@status');
        $router->post('/api/v1/projects', 'OnlyCode\\API\\ProjectController@create');
        $router->get('/api/v1/projects/{id}', 'OnlyCode\\API\\ProjectController@show');
        $router->post('/api/v1/code/generate', 'OnlyCode\\API\\CodeController@generate');
    }
}
