<?php
/**
 * ROS - Relationship Operating System
 * Test Page
 */
?>
<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ROS - Relationship Operating System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
        }
        .container {
            text-align: center;
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
            border: 1px solid rgba(255, 255, 255, 0.18);
            max-width: 600px;
        }
        h1 {
            font-size: 3em;
            margin-bottom: 20px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        .subtitle {
            font-size: 1.2em;
            margin-bottom: 30px;
            opacity: 0.9;
        }
        .status {
            background: rgba(255, 255, 255, 0.2);
            padding: 20px;
            border-radius: 10px;
            margin: 20px 0;
        }
        .status-item {
            display: flex;
            justify-content: space-between;
            padding: 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .status-item:last-child {
            border-bottom: none;
        }
        .badge {
            background: #4CAF50;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9em;
        }
        .version {
            margin-top: 20px;
            font-size: 0.9em;
            opacity: 0.7;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🚀 ROS</h1>
        <div class="subtitle">Relationship Operating System</div>
        
        <div class="status">
            <div class="status-item">
                <span>서버 상태</span>
                <span class="badge">✓ 정상</span>
            </div>
            <div class="status-item">
                <span>PHP 버전</span>
                <span><?php echo PHP_VERSION; ?></span>
            </div>
            <div class="status-item">
                <span>SSL 연결</span>
                <span class="badge">✓ 보안</span>
            </div>
            <div class="status-item">
                <span>도메인</span>
                <span><?php echo $_SERVER['HTTP_HOST'] ?? 'ros.kiam.kr'; ?></span>
            </div>
        </div>
        
        <p style="margin-top: 30px; opacity: 0.8;">
            AI 기반 인맥 자동 운영 시스템<br>
            관리되지 않는 관리 (Unmanaged Management)
        </p>
        
        <div class="version">
            Version 1.0.0 | 2026-02-07
        </div>
    </div>
</body>
</html>
