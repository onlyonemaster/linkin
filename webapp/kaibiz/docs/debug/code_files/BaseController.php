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
        
        // 공통 데이터
        $siteName = config('app.name', 'K-AIBA Portal');
        $appUrl = config('app.url', '');
        $currentUser = $this->getCurrentUser();
        
        // 뷰 파일 경로
        $viewPath = APP_PATH . '/Views/Pages/' . str_replace('.', '/', $view) . '.php';
        
        if (!file_exists($viewPath)) {
            $this->error404("View not found: {$view}");
            return;
        }
        
        // 레이아웃 사용
        if ($layout) {
            $layoutPath = APP_PATH . '/Views/Layouts/' . $layout . '.php';
            
            if (!file_exists($layoutPath)) {
                die("Layout not found: {$layout}");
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
     * 관리자 권한 체크
     */
    protected function requireAdmin(): void {
        $user = $this->getCurrentUser();
        
        if (!$user || !in_array($user['role'], ['admin', 'super_admin'])) {
            $this->error403();
        }
    }
    
    /**
     * POST 데이터 가져오기
     */
    protected function input(string $key, $default = null) {
        return $_POST[$key] ?? $_GET[$key] ?? $default;
    }
    
    /**
     * POST 데이터 전체 가져오기
     */
    protected function all(): array {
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
        $this->view('errors.404', ['message' => $message], 'error');
        exit;
    }
    
    /**
     * 403 에러
     */
    protected function error403(string $message = 'Access denied'): void {
        http_response_code(403);
        $this->view('errors.403', ['message' => $message], 'error');
        exit;
    }
    
    /**
     * 500 에러
     */
    protected function error500(string $message = 'Internal server error'): void {
        http_response_code(500);
        $this->view('errors.500', ['message' => $message], 'error');
        exit;
    }
}
