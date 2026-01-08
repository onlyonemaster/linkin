<?php
namespace App\Services\Core;

/**
 * K-AIBA Platform - Router
 * 간단하고 강력한 라우터
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */
class Router {
    /**
     * 등록된 라우트
     */
    private array $routes = [];
    
    /**
     * 현재 요청 메서드
     */
    private string $method;
    
    /**
     * 현재 요청 URI
     */
    private string $uri;
    
    /**
     * 생성자
     */
    public function __construct() {
        $this->method = $_SERVER['REQUEST_METHOD'];
        $this->uri = $this->parseUri();
        
        // 디버그 로그
        error_log("Router initialized: METHOD={$this->method}, URI={$this->uri}, REQUEST_URI={$_SERVER['REQUEST_URI']}");
    }
    
    /**
     * URI 파싱
     */
    private function parseUri(): string {
        $uri = $_SERVER['REQUEST_URI'] ?? '/';
        
        // 쿼리 스트링 제거
        if (false !== $pos = strpos($uri, '?')) {
            $uri = substr($uri, 0, $pos);
        }
        
        // 슬래시 정규화
        $uri = '/' . trim($uri, '/');
        
        return $uri;
    }
    
    /**
     * GET 라우트 등록
     */
    public function get(string $path, $handler): void {
        $this->addRoute('GET', $path, $handler);
    }
    
    /**
     * POST 라우트 등록
     */
    public function post(string $path, $handler): void {
        $this->addRoute('POST', $path, $handler);
    }
    
    /**
     * PUT 라우트 등록
     */
    public function put(string $path, $handler): void {
        $this->addRoute('PUT', $path, $handler);
    }
    
    /**
     * DELETE 라우트 등록
     */
    public function delete(string $path, $handler): void {
        $this->addRoute('DELETE', $path, $handler);
    }
    
    /**
     * 라우트 추가
     */
    private function addRoute(string $method, string $path, $handler): void {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'pattern' => $this->convertToPattern($path),
        ];
    }
    
    /**
     * 경로를 정규식 패턴으로 변환
     * /policy/{id} => /^\/policy\/([^\/]+)$/
     */
    private function convertToPattern(string $path): string {
        // {id}, {slug} 등을 정규식으로 변환
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '([^\/]+)', $path);
        
        // 정확한 매칭을 위해 앵커 추가
        return '#^' . $pattern . '$#';
    }
    
    /**
     * 라우팅 실행
     */
    public function dispatch(): void {
        error_log("Router dispatch: method={$this->method}, uri={$this->uri}, total_routes=" . count($this->routes));
        
        foreach ($this->routes as $route) {
            // HTTP 메서드 확인
            if ($route['method'] !== $this->method) {
                continue;
            }
            
            // 경로 매칭
            if (preg_match($route['pattern'], $this->uri, $matches)) {
                // 첫 번째는 전체 매칭이므로 제거
                array_shift($matches);
                
                error_log("Router matched: path={$route['path']}, pattern={$route['pattern']}");
                
                // 핸들러 실행
                $this->callHandler($route['handler'], $matches);
                return;
            }
        }
        
        error_log("Router: No match found for URI={$this->uri}");
        
        // 404 Not Found
        $this->notFound();
    }
    
    /**
     * 핸들러 호출
     */
    private function callHandler($handler, array $params = []): void {
        // 클로저인 경우
        if ($handler instanceof \Closure) {
            call_user_func_array($handler, $params);
            return;
        }
        
        // 문자열인 경우: 'ControllerName@method'
        if (is_string($handler)) {
            [$controller, $method] = explode('@', $handler);
            
            // 컨트롤러 클래스명 생성
            $controllerClass = "App\\Controllers\\{$controller}";
            
            // 컨트롤러 파일 확인
            $controllerFile = APP_PATH . '/Controllers/' . $controller . '.php';
            
            if (!file_exists($controllerFile)) {
                $this->error500("Controller file not found: {$controllerFile}");
                return;
            }
            
            // 컨트롤러 로드
            require_once $controllerFile;
            
            // 컨트롤러 클래스 확인
            if (!class_exists($controllerClass)) {
                $this->error500("Controller class not found: {$controllerClass}");
                return;
            }
            
            // 컨트롤러 인스턴스 생성
            $controllerInstance = new $controllerClass();
            
            // 메서드 확인
            if (!method_exists($controllerInstance, $method)) {
                $this->error500("Method not found: {$controllerClass}::{$method}");
                return;
            }
            
            // 메서드 호출
            call_user_func_array([$controllerInstance, $method], $params);
            return;
        }
        
        $this->error500('Invalid handler type');
    }
    
    /**
     * 404 Not Found
     */
    private function notFound(): void {
        http_response_code(404);
        
        $errorView = APP_PATH . '/views/errors/404.php';
        
        if (file_exists($errorView)) {
            require $errorView;
        } else {
            echo '<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Not Found</title>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .container {
            text-align: center;
        }
        h1 { 
            font-size: 120px; 
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        p { 
            font-size: 24px;
            margin: 20px 0;
        }
        a {
            color: white;
            text-decoration: none;
            border: 2px solid white;
            padding: 10px 30px;
            border-radius: 25px;
            display: inline-block;
            margin-top: 20px;
            transition: all 0.3s;
        }
        a:hover {
            background: white;
            color: #667eea;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>404</h1>
        <p>페이지를 찾을 수 없습니다</p>
        <p style="font-size: 16px; opacity: 0.8;">요청하신 페이지가 존재하지 않습니다.</p>
        <a href="/">홈으로 돌아가기</a>
    </div>
</body>
</html>';
        }
    }
    
    /**
     * 500 Internal Server Error
     */
    private function error500(string $message): void {
        http_response_code(500);
        
        $errorView = APP_PATH . '/views/errors/500.php';
        
        if (file_exists($errorView)) {
            require $errorView;
        } else {
            if (config('app.debug', false)) {
                echo '<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Internal Server Error</title>
    <style>
        body { 
            font-family: monospace;
            padding: 40px;
            background: #1a1a1a;
            color: #fff;
        }
        h1 { 
            color: #ff6b6b;
            border-bottom: 2px solid #ff6b6b;
            padding-bottom: 10px;
        }
        .error { 
            background: #2a2a2a;
            padding: 20px;
            border-left: 4px solid #ff6b6b;
            margin: 20px 0;
        }
    </style>
</head>
<body>
    <h1>500 Internal Server Error</h1>
    <div class="error">
        <strong>Error:</strong> ' . htmlspecialchars($message) . '
    </div>
    <p><strong>URI:</strong> ' . htmlspecialchars($this->uri) . '</p>
    <p><strong>Method:</strong> ' . htmlspecialchars($this->method) . '</p>
</body>
</html>';
            } else {
                echo '<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>500 Error</title>
    <style>
        body { 
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            display: flex; 
            align-items: center; 
            justify-content: center; 
            height: 100vh; 
            margin: 0;
            background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            color: white;
        }
        .container {
            text-align: center;
        }
        h1 { 
            font-size: 120px; 
            margin: 0;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        p { 
            font-size: 24px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>500</h1>
        <p>서버 오류가 발생했습니다</p>
        <p style="font-size: 16px; opacity: 0.8;">잠시 후 다시 시도해주세요.</p>
    </div>
</body>
</html>';
            }
        }
    }
}
