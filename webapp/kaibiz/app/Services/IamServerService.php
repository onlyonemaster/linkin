<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Log;

/**
 * IAM 서버 (kiam.kr) 연동 서비스
 * 
 * IAM 서버에서 FCM 토큰을 조회하여 phone.kiam.kr DB에 동기화
 */
class IamServerService
{
    private $host;
    private $port;
    private $user;
    private $password;
    private $db;
    private $table;
    private $timeout;
    
    public function __construct()
    {
        $this->host = env('IAM_HOST', '222.239.248.226');
        $this->port = env('IAM_PORT', 10022);
        $this->user = env('IAM_USER', 'root');
        $this->password = env('IAM_PASSWORD', 'onlykiam12#$');
        $this->db = env('IAM_DB', 'kiam');
        $this->table = env('IAM_TABLE', 'Gn_MMS_Number');
        $this->timeout = env('IAM_SSH_TIMEOUT', 10);
    }
    
    /**
     * IAM 서버에서 단일 전화번호의 FCM 토큰 조회
     * 
     * @param string $phone 전화번호 (예: 010-5564-6400 또는 01055646400)
     * @return array|null ['mem_id', 'fcm_token', 'app_ver', 'last_activity']
     */
    public function getFcmToken(string $phone): ?array
    {
        // 하이픈 제거
        $phone = str_replace('-', '', $phone);
        
        Log::info("IAM 서버에서 FCM 토큰 조회 시작", ['phone' => $phone]);
        
        try {
            // SSH 명령어 구성
            $ssh_command = sprintf(
                "sshpass -p %s ssh -o StrictHostKeyChecking=no -o ConnectTimeout=%d -p %d %s@%s \"mysql -u root -p'onlyKiamdb12!@' %s -N -e \\\"SELECT mem_id, pkey, app_ver, act_time FROM %s WHERE sendnum = '%s' ORDER BY act_time DESC LIMIT 1\\\" 2>&1 | grep -v '^mysql:'\" 2>&1",
                escapeshellarg($this->password),
                $this->timeout,
                $this->port,
                $this->user,
                $this->host,
                $this->db,
                $this->table,
                $phone
            );
            
            // 실행
            exec($ssh_command, $output, $return_code);
            
            if ($return_code !== 0) {
                Log::warning("FCM 토큰 조회 실패 (SSH 오류)", [
                    'phone' => $phone,
                    'return_code' => $return_code,
                    'output' => implode("\n", $output)
                ]);
                return null;
            }
            
            if (empty($output)) {
                Log::warning("FCM 토큰 조회 결과 없음", ['phone' => $phone]);
                return null;
            }
            
            // TSV 파싱
            $line = trim($output[0]);
            $parts = explode("\t", $line);
            
            if (count($parts) < 4) {
                Log::warning("FCM 토큰 파싱 실패", [
                    'phone' => $phone,
                    'line' => $line,
                    'parts_count' => count($parts)
                ]);
                return null;
            }
            
            $result = [
                'mem_id' => trim($parts[0]),
                'fcm_token' => trim($parts[1]),
                'app_ver' => trim($parts[2]),
                'last_activity' => trim($parts[3])
            ];
            
            // FCM 토큰이 비어있는지 확인
            if (empty($result['fcm_token'])) {
                Log::warning("FCM 토큰이 비어있음", ['phone' => $phone]);
                return null;
            }
            
            Log::info("FCM 토큰 조회 성공", [
                'phone' => $phone,
                'mem_id' => $result['mem_id'],
                'fcm_token_preview' => substr($result['fcm_token'], 0, 30) . '...'
            ]);
            
            return $result;
            
        } catch (Exception $e) {
            Log::error("FCM 토큰 조회 중 예외 발생", [
                'phone' => $phone,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }
    
    /**
     * IAM 서버에서 여러 전화번호의 FCM 토큰 일괄 조회
     * 
     * @param array $phones 전화번호 배열
     * @return array 전화번호 => FCM 데이터 매핑
     */
    public function getFcmTokensBulk(array $phones): array
    {
        if (empty($phones)) {
            return [];
        }
        
        // 하이픈 제거
        $phones = array_map(function($phone) {
            return str_replace('-', '', $phone);
        }, $phones);
        
        Log::info("IAM 서버에서 FCM 토큰 일괄 조회 시작", [
            'count' => count($phones),
            'phones' => $phones
        ]);
        
        try {
            $phone_list = "'" . implode("','", $phones) . "'";
            
            // SSH 명령어
            $ssh_command = sprintf(
                "sshpass -p %s ssh -o StrictHostKeyChecking=no -o ConnectTimeout=%d -p %d %s@%s \"mysql -u root -p'onlyKiamdb12!@' %s -N -e \\\"SELECT sendnum, mem_id, pkey, app_ver, act_time FROM %s WHERE sendnum IN (%s) AND pkey IS NOT NULL AND pkey != '' ORDER BY act_time DESC\\\" 2>&1 | grep -v '^mysql:'\" 2>&1",
                escapeshellarg($this->password),
                $this->timeout,
                $this->port,
                $this->user,
                $this->host,
                $this->db,
                $this->table,
                $phone_list
            );
            
            exec($ssh_command, $output, $return_code);
            
            if ($return_code !== 0 || empty($output)) {
                Log::warning("FCM 토큰 일괄 조회 실패", [
                    'return_code' => $return_code,
                    'phones' => $phones
                ]);
                return [];
            }
            
            // 파싱
            $result = [];
            $phone_groups = [];
            
            foreach ($output as $line) {
                $line = trim($line);
                if (empty($line)) continue;
                
                $parts = explode("\t", $line);
                if (count($parts) < 5) continue;
                
                $phone = trim($parts[0]);
                
                // 전화번호당 최신 토큰만 사용
                if (isset($phone_groups[$phone])) {
                    continue;
                }
                $phone_groups[$phone] = true;
                
                $result[$phone] = [
                    'mem_id' => trim($parts[1]),
                    'fcm_token' => trim($parts[2]),
                    'app_ver' => trim($parts[3]),
                    'last_activity' => trim($parts[4])
                ];
            }
            
            Log::info("FCM 토큰 일괄 조회 성공", [
                'requested' => count($phones),
                'found' => count($result)
            ]);
            
            return $result;
            
        } catch (Exception $e) {
            Log::error("FCM 토큰 일괄 조회 중 예외 발생", [
                'phones' => $phones,
                'error' => $e->getMessage()
            ]);
            return [];
        }
    }
    
    /**
     * SSH 연결 테스트
     * 
     * @return bool
     */
    public function testConnection(): bool
    {
        try {
            $ssh_command = sprintf(
                "sshpass -p %s ssh -o StrictHostKeyChecking=no -o ConnectTimeout=%d -p %d %s@%s \"echo 'Connection OK'\" 2>&1",
                escapeshellarg($this->password),
                $this->timeout,
                $this->port,
                $this->user,
                $this->host
            );
            
            exec($ssh_command, $output, $return_code);
            
            $success = $return_code === 0 && !empty($output) && strpos(implode('', $output), 'Connection OK') !== false;
            
            Log::info("IAM 서버 연결 테스트", [
                'success' => $success,
                'return_code' => $return_code,
                'output' => implode("\n", $output)
            ]);
            
            return $success;
            
        } catch (Exception $e) {
            Log::error("IAM 서버 연결 테스트 실패", [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
