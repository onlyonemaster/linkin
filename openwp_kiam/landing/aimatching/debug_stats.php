<?php
/**
 * 통계 디버그 페이지
 */
require_once 'config.php';

$pdo = getDBConnection();
if (!$pdo) {
    die('데이터베이스 연결 실패');
}

// 통계 정보
$stats = [
    'total' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants")->fetchColumn(),
    'today' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE DATE(created_at) = CURDATE()")->fetchColumn(),
    'pending' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status = 'pending'")->fetchColumn(),
    'confirmed' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status = 'confirmed'")->fetchColumn(),
    'attended' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE status = 'attended'")->fetchColumn(),
    'onsite' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE participation_method = '현장참여'")->fetchColumn(),
    'online' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE participation_method = '화상참여'")->fetchColumn(),
    'video' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_applicants WHERE participation_method = '영상링크받기'")->fetchColumn(),
    'page_views' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_page_views")->fetchColumn(),
    'page_views_today' => $pdo->query("SELECT COUNT(*) FROM wp_aimatching_page_views WHERE DATE(visited_at) = CURDATE()")->fetchColumn(),
    'unique_visitors' => $pdo->query("SELECT COUNT(DISTINCT ip_address) FROM wp_aimatching_page_views")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>통계 디버그</title>
    <style>
        body {
            font-family: 'Noto Sans KR', sans-serif;
            background: #1a1a1a;
            color: #fff;
            padding: 40px;
        }
        .stat-box {
            background: #2a2a2a;
            padding: 20px;
            margin: 10px 0;
            border-radius: 8px;
            border-left: 4px solid #667eea;
        }
        .stat-label {
            font-size: 14px;
            color: #aaa;
            margin-bottom: 5px;
        }
        .stat-value {
            font-size: 32px;
            font-weight: bold;
            color: #fff;
        }
        h1 {
            color: #667eea;
        }
        .highlight {
            background: #48bb78;
            border-left: 4px solid #38a169;
        }
    </style>
</head>
<body>
    <h1>📊 통계 디버그 페이지</h1>
    
    <div class="stat-box">
        <div class="stat-label">📊 전체 신청자</div>
        <div class="stat-value"><?php echo number_format($stats['total']); ?>명</div>
    </div>
    
    <div class="stat-box">
        <div class="stat-label">✅ 확정</div>
        <div class="stat-value"><?php echo number_format($stats['confirmed']); ?>명</div>
    </div>
    
    <div class="stat-box">
        <div class="stat-label">⏳ 대기중</div>
        <div class="stat-value"><?php echo number_format($stats['pending']); ?>명</div>
    </div>
    
    <div class="stat-box">
        <div class="stat-label">🎓 참석완료</div>
        <div class="stat-value"><?php echo number_format($stats['attended']); ?>명</div>
    </div>
    
    <div class="stat-box highlight">
        <div class="stat-label">👁️ 페이지 조회수 (전체)</div>
        <div class="stat-value"><?php echo number_format($stats['page_views']); ?>회</div>
    </div>
    
    <div class="stat-box highlight">
        <div class="stat-label">👁️ 오늘 조회수</div>
        <div class="stat-value"><?php echo number_format($stats['page_views_today']); ?>회</div>
    </div>
    
    <div class="stat-box highlight">
        <div class="stat-label">👥 순 방문자 (고유 IP)</div>
        <div class="stat-value"><?php echo number_format($stats['unique_visitors']); ?>명</div>
    </div>
    
    <hr style="margin: 40px 0; border-color: #444;">
    
    <h2>🔍 쿼리 상세 정보</h2>
    <pre style="background: #000; padding: 20px; border-radius: 8px; overflow: auto;">
<?php
echo "총 신청자: " . $stats['total'] . "명\n";
echo "페이지 조회수: " . $stats['page_views'] . "회\n";
echo "오늘 조회수: " . $stats['page_views_today'] . "회\n";
echo "순 방문자: " . $stats['unique_visitors'] . "명\n";

// 최근 조회 기록
echo "\n\n=== 최근 조회 기록 (5개) ===\n";
$recent_views = $pdo->query("SELECT * FROM wp_aimatching_page_views ORDER BY visited_at DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
foreach ($recent_views as $view) {
    echo sprintf("ID: %d | IP: %s | 시간: %s\n", 
        $view['id'], 
        $view['ip_address'], 
        $view['visited_at']
    );
}
?>
    </pre>
    
    <p style="margin-top: 30px;">
        <a href="admin_login.php" style="color: #667eea;">← 관리자 페이지로 돌아가기</a>
    </p>
</body>
</html>
