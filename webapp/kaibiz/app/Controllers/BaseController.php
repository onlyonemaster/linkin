<?php
namespace App\Controllers;

/**
 * K-AIBA Platform - Base Controller
 * 모든 컨트롤러의 부모 클래스
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-02
 * @version 2.0
 */
class BaseController {
    /**
     * 뷰 렌더링
     * 
     * @param string $view 뷰 파일명
     * @param array $data 뷰에 전달할 데이터
     * @param string $layout 레이아웃 (기본: main)
     */
    protected function view(string $view, array $data = [], string $layout = 'main'): void {
        // 데이터 추출
        extract($data);
        
        // 공통 데이터 (config() 대신 $_ENV 직접 사용하여 무한 루프 방지)
        $siteName = $_ENV['APP_NAME'] ?? 'K-AIBA Portal';
        $appUrl = $_ENV['APP_URL'] ?? '';
        $currentUser = $this->getCurrentUser();
        
        // 뷰 파일 경로
        $viewPath = APP_PATH . '/Views/Pages/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            // 무한 재귀 방지: 직접 404 출력
            http_response_code(404);
            die("<html><head><title>404 Not Found</title></head><body><h1>404 - View Not Found</h1><p>View file not found: {$view}</p></body></html>");
        }
        
        // 레이아웃 사용
        if ($layout) {
            $layoutPath = APP_PATH . '/Views/Layouts/' . $layout . '.php';
            
            if (!file_exists($layoutPath)) {
                // 무한 재귀 방지: 직접 에러 출력
                die("<html><head><title>Layout Error</title></head><body><h1>Layout Not Found</h1><p>Layout file not found: {$layout}</p></body></html>");
            }
            
            // 뷰 컨텐츠를 버퍼에 캡처
            ob_start();
            require $viewPath;
            $content = ob_get_clean();
            
            // 레이아웃에 컨텐츠 삽입
            require $layoutPath;
        } else {
            // 레이아웃 없이 뷰만 렌더링
            require $viewPath;
        }
    }
    
    /**
     * JSON 응답
     */
    protected function json(array $data, int $statusCode = 200): void {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        exit;
    }
    
    /**
     * 리다이렉트
     */
    protected function redirect(string $url, int $statusCode = 302): void {
        header("Location: {$url}", true, $statusCode);
        exit;
    }
    
    /**
     * 현재 로그인 사용자 정보
     */
    protected function getCurrentUser(): ?array {
        if (!isset($_SESSION['user_id'])) {
            return null;
        }
        
        $db = new \App\Services\Core\Database();
        return $db->table('users')->where('id', $_SESSION['user_id'])->first();
    }
    
    /**
     * 로그인 체크
     */
    protected function requireLogin(): void {
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/member/login?redirect=' . urlencode($_SERVER['REQUEST_URI']));
        }
    }
    
    /**
     * 관리자 권한 체크 (세션 타임아웃 포함)
     */
    protected function requireAdmin(): void {
        // 로그인 여부 먼저 확인
        if (!isset($_SESSION['user_id'])) {
            $this->redirect('/admin/login?redirect=' . urlencode($_SERVER['REQUEST_URI'] ?? '/admin'));
            exit;
        }
        
        // 세션 타임아웃 체크 (30분)
        if (isset($_SESSION['last_activity'])) {
            $timeout = 1800; // 30분 (초)
            if (time() - $_SESSION['last_activity'] > $timeout) {
                session_destroy();
                $this->redirect('/admin/login?timeout=1');
                exit;
            }
        }
        
        // 활동 시간 업데이트
        $_SESSION['last_activity'] = time();
        
        $user = $this->getCurrentUser();
        
        if (!$user || !in_array($user['role'], ['admin', 'super_admin'])) {
            $this->redirect('/admin/login?unauthorized=1');
            exit;
        }
    }
    
    /**
     * 특정 권한 확인
     * 
     * @param string $permission 권한 키 (예: 'policy_sources', 'members')
     * @return bool 권한 있으면 true
     */
    protected function hasPermission(string $permission): bool {
        $user = $this->getCurrentUser();
        
        if (!$user) {
            return false;
        }
        
        // 슈퍼 관리자는 모든 권한 보유
        if ($user['role'] === 'super_admin') {
            return true;
        }
        
        // admin_access 권한 체크 (관리자 페이지 기본 접근)
        if ($permission === 'admin_access') {
            return in_array($user['role'], ['admin', 'super_admin']);
        }
        
        // 일반 관리자는 permissions가 비어있으면 system_settings 제외한 모든 권한
        if ($user['role'] === 'admin' && empty($user['permissions'])) {
            return $permission !== 'system_settings';
        }
        
        // permissions JSON 파싱
        $permissions = json_decode($user['permissions'] ?? '{}', true);
        
        if (!is_array($permissions)) {
            return false;
        }
        
        // 개별 권한 확인
        return $permissions[$permission] ?? false;
    }
    
    /**
     * 권한 필요 (없으면 403)
     * 
     * @param string $permission 권한 키
     */
    protected function requirePermission(string $permission): void {
        if (!$this->hasPermission($permission)) {
            http_response_code(403);
            $this->view('errors/403', [
                'pageTitle' => '접근 거부',
                'message' => '이 기능에 접근할 권한이 없습니다',
                'permission' => $permission,
            ], 'main');
            exit;
        }
    }
    
    /**
     * 로그인 여부 확인
     */
    protected function isLoggedIn(): bool {
        return isset($_SESSION['user_id']);
    }
    
    /**
     * POST 데이터 가져오기
     */
    protected function input(string $key, $default = null) {
        // JSON 요청 처리
        if ($this->isJsonRequest()) {
            $jsonData = $this->getJsonData();
            return $jsonData[$key] ?? $default;
        }
        
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
    
    /**
     * JSON 요청인지 확인
     */
    protected function isJsonRequest(): bool {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        return strpos($contentType, 'application/json') !== false;
    }
    
    /**
     * JSON 데이터 가져오기
     */
    protected function getJsonData(): array {
        static $jsonData = null;
        
        if ($jsonData === null) {
            $rawInput = file_get_contents('php://input');
            $jsonData = json_decode($rawInput, true) ?? [];
        }
        
        return $jsonData;
    }
    
    /**
     * POST 데이터 전체 가져오기
     */
    protected function all(): array {
        if ($this->isJsonRequest()) {
            return $this->getJsonData();
        }
        return array_merge($_GET, $_POST);
    }
    
    /**
     * CSRF 토큰 생성
     */
    protected function generateCsrfToken(): string {
        if (!isset($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
    
    /**
     * CSRF 토큰 검증
     */
    protected function verifyCsrfToken(): bool {
        $token = $this->input('csrf_token') ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }
    
    /**
     * 유효성 검증
     */
    protected function validate(array $rules): array {
        $errors = [];
        
        foreach ($rules as $field => $rule) {
            $value = $this->input($field);
            $ruleList = explode('|', $rule);
            
            foreach ($ruleList as $r) {
                if ($r === 'required' && empty($value)) {
                    $errors[$field] = "{$field}은(는) 필수입니다.";
                    break;
                }
                
                if (str_starts_with($r, 'min:')) {
                    $min = (int)substr($r, 4);
                    if (strlen($value) < $min) {
                        $errors[$field] = "{$field}은(는) 최소 {$min}자 이상이어야 합니다.";
                        break;
                    }
                }
                
                if (str_starts_with($r, 'max:')) {
                    $max = (int)substr($r, 4);
                    if (strlen($value) > $max) {
                        $errors[$field] = "{$field}은(는) 최대 {$max}자 이하여야 합니다.";
                        break;
                    }
                }
                
                if ($r === 'email' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $errors[$field] = "올바른 이메일 형식이 아닙니다.";
                    break;
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * 404 에러
     */
    protected function error404(string $message = 'Page not found'): void {
        http_response_code(404);
        
        // 무한 재귀 방지: 에러 뷰 파일이 있는지 먼저 확인
        $errorViewPath = APP_PATH . '/Views/Pages/errors/404.php';
        
        if (file_exists($errorViewPath)) {
            extract(['message' => $message]);
            $content = null;
            require $errorViewPath;
        } else {
            // 에러 뷰 파일이 없으면 직접 HTML 출력
            echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>404 Not Found</title></head><body>";
            echo "<h1>404 - Not Found</h1><p>" . htmlspecialchars($message) . "</p>";
            echo "</body></html>";
        }
        
        exit;
    }
    
    /**
     * 403 에러
     */
    protected function error403(string $message = 'Access denied'): void {
        http_response_code(403);
        
        // 무한 재귀 방지: 에러 뷰 파일이 있는지 먼저 확인
        $errorViewPath = APP_PATH . '/Views/Pages/errors/403.php';
        
        if (file_exists($errorViewPath)) {
            extract(['message' => $message]);
            $content = null;
            require $errorViewPath;
        } else {
            // 에러 뷰 파일이 없으면 직접 HTML 출력
            echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>403 Forbidden</title></head><body>";
            echo "<h1>403 - Forbidden</h1><p>" . htmlspecialchars($message) . "</p>";
            echo "</body></html>";
        }
        
        exit;
    }
    
    /**
     * 500 에러
     */
    protected function error500(string $message = 'Internal server error'): void {
        http_response_code(500);
        
        // 무한 재귀 방지: 에러 뷰 파일이 있는지 먼저 확인
        $errorViewPath = APP_PATH . '/Views/Pages/errors/500.php';
        
        if (file_exists($errorViewPath)) {
            extract(['message' => $message]);
            $content = null;
            require $errorViewPath;
        } else {
            // 에러 뷰 파일이 없으면 직접 HTML 출력
            echo "<!DOCTYPE html><html><head><meta charset='UTF-8'><title>500 Internal Server Error</title></head><body>";
            echo "<h1>500 - Internal Server Error</h1><p>" . htmlspecialchars($message) . "</p>";
            echo "</body></html>";
        }
        
        exit;
    }
}
