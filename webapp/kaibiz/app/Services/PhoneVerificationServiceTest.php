<?php

namespace App\Services;

use App\Services\Core\Database;
use App\Services\IcodeSmsServiceV2;

/**
 * K-AIBA 휴대폰 인증 서비스
 * IcodeSmsServiceV2 직접 발송 (우리가 생성한 인증번호 사용)
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 */
class PhoneVerificationServiceTest {
    private Database $db;
    private IcodeSmsServiceV2 $smsService;
    
    public function __construct() {
        $this->db = new Database();
        
        // 아이코드 SMS 서비스 V2 초기화 (직접 발송)
        $this->smsService = new IcodeSmsServiceV2();
        
        error_log('[PhoneVerificationServiceTest] Initialized with IcodeSmsServiceV2 (Direct)');
    }
    
    /**
     * 인증번호 발송
     * 
     * @param string $phone 휴대폰 번호 (010-1234-5678)
     * @param string $purpose 용도 (register, find_id, reset_password)
     * @return array ['success' => bool, 'message' => string, 'request_id' => string, 'expires_at' => timestamp]
     */
    public function sendVerificationCode(string $phone, string $purpose = 'register'): array {
        try {
            // 휴대폰 번호 형식 검증
            if (!$this->validatePhoneFormat($phone)) {
                return [
                    'success' => false,
                    'message' => '올바른 휴대폰 번호 형식이 아닙니다 (예: 010-1234-5678)'
                ];
            }
            
            // 발송 제한 확인 (동일 번호로 1분 내 재발송 방지)
            $recentRequest = $this->db->table('phone_verifications_test')
                ->where('phone', $phone)
                ->where('created_at', '>=', date('Y-m-d H:i:s', strtotime('-1 minute')))
                ->orderBy('created_at', 'DESC')
                ->first();
            
            if ($recentRequest) {
                return [
                    'success' => false,
                    'message' => '인증번호는 1분에 한 번만 요청할 수 있습니다'
                ];
            }
            
            // ⭐ 아이코드 SMS 직접 발송 (우리가 생성한 인증번호 사용)
            // 인증번호 생성 (6자리)
            $verificationCode = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $requestId = uniqid('sms_', true);
            
            // 메시지 생성 (우리가 생성한 인증번호 포함)
            $message = "[Kaiba 회원가입] 인증번호는 [{$verificationCode}]입니다. (3분간 유효)";
            
            // 아이코드 SMS 직접 발송
            $smsResult = $this->smsService->sendSms($phone, $message);
            
            error_log("[PhoneVerificationServiceTest] IcodeSMS Direct result: " . json_encode($smsResult));
            error_log("[PhoneVerificationServiceTest] Verification code saved to DB: " . $verificationCode);
            
            // SMS 발송 실패 시
            if (!$smsResult['success']) {
                return [
                    'success' => false,
                    'message' => 'SMS 발송 실패: ' . $smsResult['message']
                ];
            }
            
            // 만료 시간 설정 (3분)
            $expiresIn = 180;
            $expiresAt = date('Y-m-d H:i:s', time() + $expiresIn);
            
            $this->db->table('phone_verifications_test')->insert([
                'phone' => $phone,
                'request_id' => $requestId,
                'verification_code' => $verificationCode, // ⭐ 실제 인증번호 저장
                'purpose' => $purpose,
                'expires_at' => $expiresAt,
                'ip_address' => $_SERVER['REMOTE_ADDR'] ?? null,
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            return [
                'success' => true,
                'message' => '인증번호가 발송되었습니다',
                'request_id' => $requestId,
                'expires_at' => $expiresAt,
                'expires_in' => $expiresIn
            ];
            
        } catch (\Exception $e) {
            error_log('[PhoneVerificationService] sendVerificationCode error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => '인증번호 발송 중 오류가 발생했습니다'
            ];
        }
    }
    
    /**
     * 인증번호 확인
     * 
     * @param string $phone 휴대폰 번호
     * @param string $code 인증번호 (6자리)
     * @return array ['success' => bool, 'message' => string, 'verified' => bool]
     */
    public function verifyCode(string $phone, string $code): array {
        try {
            // 입력 검증
            if (empty($phone) || empty($code)) {
                return [
                    'success' => false,
                    'message' => '휴대폰 번호와 인증번호를 입력하세요'
                ];
            }
            
            if (strlen($code) !== 6 || !ctype_digit($code)) {
                return [
                    'success' => false,
                    'message' => '인증번호는 6자리 숫자입니다'
                ];
            }
            
            // DB에서 최근 인증 요청 조회 (request_id 확인용)
            $verification = $this->db->table('phone_verifications_test')
                ->where('phone', $phone)
                ->orderBy('created_at', 'DESC')
                ->first();
            
            if (!$verification) {
                return [
                    'success' => false,
                    'message' => '인증 요청 내역이 없습니다. 먼저 인증번호를 요청해주세요'
                ];
            }
            
            // 이미 인증 완료된 경우
            if (!empty($verification['verified_at'])) {
                return [
                    'success' => false,
                    'message' => '이미 인증이 완료되었습니다'
                ];
            }
            
            // 만료 시간 확인
            if (strtotime($verification['expires_at']) < time()) {
                return [
                    'success' => false,
                    'message' => '인증 시간이 만료되었습니다. 다시 요청해주세요'
                ];
            }
            
            // MySMS API로 인증 확인 (실제 코드는 MySMS 서버에서만 검증)
            // 단, verification_code가 DB에 있으면 로컬 검증 (테스트용)
            if (!empty($verification['verification_code'])) {
                // 로컬 검증 모드 (테스트용)
                $verified = ($verification['verification_code'] === $code);
                
                if (!$verified) {
                    return [
                        'success' => false,
                        'message' => '인증번호가 일치하지 않습니다'
                    ];
                }
            } else {
                // MySMS API 검증 (운영 모드)
                $response = $this->callMySMSApi('/verify', [
                    'request_id' => $verification['request_id'],
                    'phone' => $phone,
                    'code' => $code
                ]);
                
                if (!$response['success']) {
                    return $response;
                }
                
                $verified = $response['data']['verified'] ?? false;
                
                if (!$verified) {
                    return [
                        'success' => false,
                        'message' => '인증에 실패했습니다'
                    ];
                }
            }
            
            // 인증 완료 시각 업데이트
            $this->db->table('phone_verifications_test')
                ->where('id', $verification['id'])
                ->update([
                    'verified_at' => date('Y-m-d H:i:s')
                ]);
            
            return [
                'success' => true,
                'message' => '휴대폰 인증이 완료되었습니다',
                'verified' => true
            ];
            
        } catch (\Exception $e) {
            error_log('[PhoneVerificationService] verifyCode error: ' . $e->getMessage());
            return [
                'success' => false,
                'message' => '인증 확인 중 오류가 발생했습니다'
            ];
        }
    }
    
    /**
     * 인증 상태 확인
     * 
     * @param string $phone 휴대폰 번호
     * @param int $withinMinutes 최근 N분 이내 (기본 10분)
     * @return bool 인증 완료 여부
     */
    public function isVerified(string $phone, int $withinMinutes = 10): bool {
        $verification = $this->db->table('phone_verifications_test')
            ->where('phone', $phone)
            ->where('verified_at', '!=', null)
            ->where('verified_at', '>=', date('Y-m-d H:i:s', strtotime("-{$withinMinutes} minutes")))
            ->orderBy('verified_at', 'DESC')
            ->first();
        
        return !empty($verification);
    }
    
    /**
     * MySMS API 호출
     * 
     * @param string $endpoint API 엔드포인트 (예: /send, /verify)
     * @param array $data 요청 데이터
     * @return array ['success' => bool, 'message' => string, 'data' => array]
     */
    private function callMySMSApi(string $endpoint, array $data): array {
        $url = $this->apiUrl . $endpoint;
        
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => json_encode($data),
            CURLOPT_HTTPHEADER => [
                'Content-Type: application/json',
                'X-API-Key: ' . $this->apiKey
            ],
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_SSL_VERIFYHOST => 2
        ]);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);
        
        if ($error) {
            error_log("[PhoneVerificationService] cURL error: {$error}");
            return [
                'success' => false,
                'message' => 'API 연결 오류가 발생했습니다'
            ];
        }
        
        if ($httpCode !== 200) {
            error_log("[PhoneVerificationService] HTTP {$httpCode}: {$response}");
            return [
                'success' => false,
                'message' => "API 오류 (HTTP {$httpCode})"
            ];
        }
        
        $result = json_decode($response, true);
        
        if (!$result) {
            error_log("[PhoneVerificationService] JSON decode error");
            return [
                'success' => false,
                'message' => 'API 응답 파싱 오류'
            ];
        }
        
        return $result;
    }
    
    /**
     * 휴대폰 번호 형식 검증
     * 
     * @param string $phone 휴대폰 번호
     * @return bool 유효 여부
     */
    private function validatePhoneFormat(string $phone): bool {
        // 형식: 010-1234-5678 또는 01012345678
        return preg_match('/^01[0-9]-?\d{3,4}-?\d{4}$/', $phone) === 1;
    }
    
    /**
     * 휴대폰 번호 정규화 (하이픈 추가)
     * 
     * @param string $phone 휴대폰 번호
     * @return string 정규화된 번호 (010-1234-5678)
     */
    public function normalizePhone(string $phone): string {
        // 하이픈 제거
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // 010-1234-5678 형식으로 변환
        if (strlen($phone) === 11) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 4) . '-' . substr($phone, 7);
        } elseif (strlen($phone) === 10) {
            return substr($phone, 0, 3) . '-' . substr($phone, 3, 3) . '-' . substr($phone, 6);
        }
        
        return $phone;
    }
    
    /**
     * 통계 정보 조회
     * 
     * @return array 통계 데이터
     */
    public function getStats(): array {
        return [
            'api_url' => $this->apiUrl,
            'api_key_set' => !empty($this->apiKey),
            'timeout' => $this->timeout
        ];
    }
}
