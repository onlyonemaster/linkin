<?php
// 간단한 SMS 테스트

$sendPhone = '01025282697';
$receivePhone = '01023565329';
$message = '[Web발신] 테스트 인증번호: 123456';

// 방법 1: 소켓 직접 연결 (포트 확인)
echo "=== 아이코드 SMS 테스트 ===\n\n";

$serverIp = '211.172.232.124';
$ports = [7295, 9201, 8080]; // 여러 포트 시도

foreach ($ports as $port) {
    echo "포트 {$port} 시도 중...\n";
    
    $socket = @socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
    if ($socket === false) {
        echo "  ❌ Socket 생성 실패\n";
        continue;
    }
    
    socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, array('sec' => 3, 'usec' => 0));
    socket_set_option($socket, SOL_SOCKET, SO_SNDTIMEO, array('sec' => 3, 'usec' => 0));
    
    $result = @socket_connect($socket, $serverIp, $port);
    if ($result === false) {
        $error = socket_strerror(socket_last_error($socket));
        echo "  ❌ 연결 실패: {$error}\n";
        socket_close($socket);
        continue;
    }
    
    echo "  ✅ 연결 성공!\n";
    
    $msg = $sendPhone . chr(11) . $receivePhone . chr(11) . $message;
    $sendResult = @socket_write($socket, $msg, strlen($msg));
    
    if ($sendResult) {
        echo "  ✅ 전송 성공: {$sendResult} bytes\n";
        
        $response = @socket_read($socket, 1024, PHP_NORMAL_READ);
        echo "  응답: " . var_export($response, true) . "\n";
    } else {
        echo "  ❌ 전송 실패\n";
    }
    
    socket_close($socket);
    echo "\n";
}

echo "\n완료!\n";
