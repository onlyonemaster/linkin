<?php
require_once 'config.php';

$pdo = getDBConnection();
if (!$pdo) {
    die('데이터베이스 연결 실패');
}

// 통계 정보
$stats = [
    'total' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants")->fetchColumn(),
    'page_views' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_page_views")->fetchColumn(),
    'page_views_today' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_page_views WHERE DATE(visited_at) = CURDATE()")->fetchColumn(),
    'unique_visitors' => $pdo->query("SELECT COUNT(DISTINCT ip_address) FROM wp_aimatching_page_views")->fetchColumn(),
];

header('Content-Type: application/json');
echo json_encode($stats, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
