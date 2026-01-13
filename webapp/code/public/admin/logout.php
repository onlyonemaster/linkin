<?php
/**
 * OnlyCode Logout
 * 세션 종료 및 로그아웃 처리
 */

session_start();

// 세션 데이터 삭제
if (isset($_SESSION['user_id'])) {
    require_once __DIR__ . '/../../src/Core/Application.php';
    
    try {
        $app = new \OnlyCode\Core\Application();
        $db = $app->getDatabase();
        
        // user_sessions 테이블에서 삭제
        $session_id = session_id();
        $stmt = $db->prepare("DELETE FROM user_sessions WHERE session_id = ?");
        $stmt->execute([$session_id]);
    } catch (Exception $e) {
        // 에러 무시 (로그아웃은 계속 진행)
    }
}

// 세션 파괴
session_unset();
session_destroy();

// 로그인 페이지로 리다이렉트
header('Location: login.php?logout=success');
exit;
