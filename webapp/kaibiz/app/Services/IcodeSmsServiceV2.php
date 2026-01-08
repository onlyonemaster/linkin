<?php

namespace App\Services;

/**
 * 아이코드 SMS 발송 서비스 V2
 * 기존 kiam.kr의 실제 작동하는 아이코드 라이브러리 기반
 * 토큰 키 방식으로 실제 SMS 발송
 */
class IcodeSmsServiceV2 {
    private $tokenKey;
    private $senderPhone;
    private $socketHost = '211.172.232.124';
    private $socketPort = 9201; // 토큰 기반 JSON API 포트
    
    public function __construct() {
        // 환경변수에서 토큰 키 로드
        $this->tokenKey = getenv('ICODE_TOKEN_KEY') ?: '';
        $this->senderPhone = getenv('ICODE_SENDER_PHONE') ?: '01025282697';
        
        if (empty($this->tokenKey)) {
            error_log("[IcodeSmsServiceV2] Warning: ICODE_TOKEN_KEY not set in .env");
        } else {
            error_log("[IcodeSmsServiceV2] Initialized with token key and sender: {$this->senderPhone}");
        }
    }
    
    /**
     * SMS 발송 (토큰 기반 JSON API)
     * 
     * @param string $receivePhone 수신번호 (010-1234-5678)
     * @param string $message 메시지 내용
     * @return array ['success' => bool, 'message' => string, 'result' => string]
     */
    public function sendSms($receivePhone, $message) {
        try {
            if (empty($this->tokenKey)) {
                throw new \Exception("ICODE_TOKEN_KEY not configured. Please set it in .env file.");
            }
            
            // 전화번호 형식 정리 (하이픈 제거)
            $receivePhone = str_replace('-', '', $receivePhone);
            $senderPhone = str_replace('-', '', $this->senderPhone);
            
            // 전화번호 검증
            if (strlen($receivePhone) < 10 || strlen($receivePhone) > 11) {
                throw new \Exception("Invalid phone number: {$receivePhone}");
            }
            
            // 전화번호 패딩 (11자리)
            $dest = str_pad($receivePhone, 11, ' ', STR_PAD_RIGHT);
            $callBack = str_pad($senderPhone, 11, ' ', STR_PAD_RIGHT);
            
            // 메시지 처리 (90byte 제한)
            $msg = mb_substr($message, 0, 90);
            $msg = str_pad($msg, 90, ' ', STR_PAD_RIGHT);
            
            // JSON 패킷 생성
            $packet = json_encode([
                "key" => $this->tokenKey,
                "tel" => $dest,
                "cb" => $callBack,
                "msg" => $msg,
                "title" => "",
                "date" => ""
            ], JSON_UNESCAPED_UNICODE);
            
            if (!$packet) {
                throw new \Exception("json_encode failed");
            }
            
            // 프로토콜: '06' + 4자리 길이 + JSON 패킷
            $packetLength = str_pad(strlen($packet), 4, "0", STR_PAD_LEFT);
            $data = '06' . $packetLength . $packet;
            
            error_log("[IcodeSmsServiceV2] Packet prepared: length=" . strlen($data) . ", json=" . $packet);
            
            // 소켓 연결 및 전송
            $fsocket = @fsockopen($this->socketHost, $this->socketPort, $errno, $errstr, 5);
            
            if (!$fsocket) {
                throw new \Exception("Socket connection failed to {$this->socketHost}:{$this->socketPort} - {$errstr} ({$errno})");
            }
            
            error_log("[IcodeSmsServiceV2] Socket connected to {$this->socketHost}:{$this->socketPort}");
            
            // 타임아웃 설정
            stream_set_timeout($fsocket, 10);
            
            // 데이터 전송
            $writeResult = fwrite($fsocket, $data);
            if ($writeResult === false) {
                throw new \Exception("Socket write failed");
            }
            
            error_log("[IcodeSmsServiceV2] Sent {$writeResult} bytes");
            
            // 응답 수신
            $response = '';
            $attempts = 0;
            while (!$response && $attempts < 10) {
                $response = fgets($fsocket, 32);
                $attempts++;
                if (!$response) {
                    usleep(100000); // 0.1초 대기
                }
            }
            
            fclose($fsocket);
            
            if (!$response) {
                throw new \Exception("No response from SMS server after {$attempts} attempts");
            }
            
            error_log("[IcodeSmsServiceV2] Response received: " . bin2hex($response));
            
            // 응답 검증: '0225  00' + 수신번호(12자리)로 시작하면 성공
            $expectedPrefix = "0225  00" . str_pad($receivePhone, 12, ' ', STR_PAD_RIGHT);
            if (substr($response, 0, 20) == $expectedPrefix) {
                $resultCode = substr($response, 20, 11);
                
                error_log("[IcodeSmsServiceV2] SMS sent successfully: from={$this->senderPhone}, to={$receivePhone}, result={$resultCode}");
                
                return [
                    'success' => true,
                    'message' => 'SMS 발송 완료',
                    'result' => trim($resultCode),
                    'response' => $response
                ];
            } else {
                $errorCode = substr($response, 6, 2);
                throw new \Exception("SMS send failed: Error(" . $errorCode . ")");
            }
            
        } catch (\Exception $e) {
            error_log("[IcodeSmsServiceV2] Error: " . $e->getMessage());
            
            return [
                'success' => false,
                'message' => 'SMS 발송 실패: ' . $e->getMessage()
            ];
        }
    }
}
