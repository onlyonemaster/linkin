<?php

namespace App\Services;

/**
 * 아이코드 SMS 발송 서비스
 * 기존 kiam.kr의 010-2528-2697 발신번호로 SMS 발송
 */
class IcodeSmsService {
    private $serverIp = '211.172.232.124';
    private $serverPort = 7295;
    private $sendPhone = '01025282697'; // 발신번호
    
    /**
     * SMS 발송
     * 
     * @param string $receivePhone 수신번호 (010-1234-5678)
     * @param string $message 메시지 내용
     * @return array ['success' => bool, 'message' => string]
     */
    public function sendSms($receivePhone, $message) {
        try {
            // 전화번호 형식 정리 (하이픈 제거)
            $receivePhone = str_replace('-', '', $receivePhone);
            $sendPhone = str_replace('-', '', $this->sendPhone);
            
            // 소켓 연결
            $socket = socket_create(AF_INET, SOCK_STREAM, SOL_TCP);
            if ($socket === false) {
                $error = socket_strerror(socket_last_error());
                throw new \Exception("Socket creation failed: {$error}");
            }
            
            socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, array('sec' => 10, 'usec' => 0));
            socket_set_option($socket, SOL_SOCKET, SO_SNDTIMEO, array('sec' => 10, 'usec' => 0));
            
            $result = socket_connect($socket, $this->serverIp, $this->serverPort);
            if ($result === false) {
                $error = socket_strerror(socket_last_error($socket));
                throw new \Exception("Socket connection failed to {$this->serverIp}:{$this->serverPort} - {$error}");
            }
            
            error_log("[IcodeSmsService] Socket connected to {$this->serverIp}:{$this->serverPort}");
            
            // SMS 데이터 구성
            $msg = $sendPhone . chr(11) . $receivePhone . chr(11) . $message;
            
            error_log("[IcodeSmsService] Sending message: from={$sendPhone}, to={$receivePhone}, length=" . strlen($msg));
            
            // 전송
            $sendResult = socket_write($socket, $msg, strlen($msg));
            if ($sendResult === false) {
                $error = socket_strerror(socket_last_error($socket));
                throw new \Exception("Socket write failed: {$error}");
            }
            
            error_log("[IcodeSmsService] Sent {$sendResult} bytes");
            
            // 응답 수신
            $response = socket_read($socket, 1024, PHP_NORMAL_READ);
            
            error_log("[IcodeSmsService] Response received: " . var_export($response, true));
            
            socket_close($socket);
            
            error_log("[IcodeSmsService] SMS sent: from={$this->sendPhone}, to={$receivePhone}, response={$response}");
            
            return [
                'success' => true,
                'message' => 'SMS 발송 완료',
                'response' => $response
            ];
            
        } catch (\Exception $e) {
            error_log("[IcodeSmsService] Error: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'SMS 발송 실패: ' . $e->getMessage()
            ];
        }
    }
}
