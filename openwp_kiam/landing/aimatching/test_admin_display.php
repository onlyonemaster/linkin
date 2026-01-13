<?php
require_once 'config.php';
$pdo = getDBConnection();

$stats = [
    'page_views' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_page_views")->fetchColumn(),
    'page_views_today' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_page_views WHERE DATE(visited_at) = CURDATE()")->fetchColumn(),
    'unique_visitors' => $pdo->query("SELECT COUNT(DISTINCT ip_address) FROM wp_aimatching_page_views")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>테스트</title>
    <style>
        .stat-card { background: #fff; padding: 20px; margin: 10px; border-radius: 8px; display: inline-block; }
        .stat-label { color: #666; font-size: 14px; }
        .stat-value { font-size: 32px; font-weight: bold; }
    </style>
</head>
<body style="background: #f0f0f0; padding: 40px;">
    <h1>통계 카드 테스트</h1>
    
    <div class="stat-card">
        <div class="stat-label">👁️ 페이지 조회수</div>
        <div class="stat-value"><?php echo number_format($stats['page_views']); ?>회</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-label">👁️ 오늘 조회수</div>
        <div class="stat-value"><?php echo number_format($stats['page_views_today']); ?>회</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-label">👥 순 방문자</div>
        <div class="stat-value"><?php echo number_format($stats['unique_visitors']); ?>명</div>
    </div>
    
    <pre style="margin-top: 40px; background: #fff; padding: 20px;">
<?php print_r($stats); ?>
    </pre>
</body>
</html>
