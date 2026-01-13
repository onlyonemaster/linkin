<?php
/**
 * OnlyCode Router
 * 
 * HTTP 요청 라우팅 처리
 */

namespace OnlyCode\Core;

class Router
{
    private array $routes = [];
    
    /**
     * GET 라우트 등록
     */
    public function get(string $path, $handler): void
    {
        $this->addRoute('GET', $path, $handler);
    }
    
    /**
     * POST 라우트 등록
     */
    public function post(string $path, $handler): void
    {
        $this->addRoute('POST', $path, $handler);
    }
    
    /**
     * PUT 라우트 등록
     */
    public function put(string $path, $handler): void
    {
        $this->addRoute('PUT', $path, $handler);
    }
    
    /**
     * DELETE 라우트 등록
     */
    public function delete(string $path, $handler): void
    {
        $this->addRoute('DELETE', $path, $handler);
    }
    
    /**
     * 라우트 추가
     */
    private function addRoute(string $method, string $path, $handler): void
    {
        $this->routes[] = [
            'method' => $method,
            'path' => $path,
            'handler' => $handler,
            'pattern' => $this->convertToPattern($path),
        ];
    }
    
    /**
     * 경로를 정규식 패턴으로 변환
     */
    private function convertToPattern(string $path): string
    {
        $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $path);
        return '#^' . $pattern . '$#';
    }
    
    /**
     * 요청 디스패치
     */
    public function dispatch(): void
    {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }
            
            if (preg_match($route['pattern'], $uri, $matches)) {
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                $this->callHandler($route['handler'], $params);
                return;
            }
        }
        
        // 404 Not Found
        http_response_code(404);
        echo json_encode(['error' => 'Not Found']);
    }
    
    /**
     * 핸들러 호출
     */
    private function callHandler($handler, array $params): void
    {
        if (is_callable($handler)) {
            $result = call_user_func_array($handler, $params);
        } elseif (is_string($handler)) {
            [$class, $method] = explode('@', $handler);
            $controller = new $class();
            $result = call_user_func_array([$controller, $method], $params);
        } else {
            throw new \RuntimeException('Invalid handler');
        }
        
        if (is_array($result)) {
            header('Content-Type: application/json');
            echo json_encode($result);
        } else {
            echo $result;
        }
    }
}
