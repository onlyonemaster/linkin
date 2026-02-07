<?php
// ROS 독립 테스트 파일
header('Content-Type: text/html; charset=UTF-8');
http_response_code(200);
?>
<!DOCTYPE html>
<html>
<head>
    <title>ROS Test - DIRECT</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 50px; background: #1a1a2e; color: #eee; }
        .box { background: #16213e; padding: 30px; border-radius: 10px; max-width: 600px; margin: auto; }
        h1 { color: #0f3460; }
        .status { color: #00ff00; font-weight: bold; }
        .info { margin: 10px 0; padding: 10px; background: #0f3460; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="box">
        <h1>✅ ROS - Relationship Operating System</h1>
        <div class="info"><strong>상태:</strong> <span class="status">시스템 정상 작동</span></div>
        <div class="info"><strong>Document Root:</strong> <?php echo $_SERVER['DOCUMENT_ROOT'] ?? 'Unknown'; ?></div>
        <div class="info"><strong>Script Filename:</strong> <?php echo $_SERVER['SCRIPT_FILENAME'] ?? 'Unknown'; ?></div>
        <div class="info"><strong>Server Name:</strong> <?php echo $_SERVER['SERVER_NAME'] ?? 'Unknown'; ?></div>
        <div class="info"><strong>Request URI:</strong> <?php echo $_SERVER['REQUEST_URI'] ?? 'Unknown'; ?></div>
        <div class="info"><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></div>
        <div class="info"><strong>Timestamp:</strong> <?php echo date('Y-m-d H:i:s'); ?></div>
    </div>
</body>
</html>
