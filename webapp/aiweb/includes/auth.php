<?php
/**
 * 인증 클래스
 * JWT 기반 인증 처리
 */

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/db.php';

class Auth {
    private $db;
    
    public function __construct() {
        $this->db = getDB();
    }
    
    /**
     * Authorization 헤더 가져오기 (CGI/FastCGI 호환)
     */
    public static function getAuthorizationHeader() {
        // Apache + mod_rewrite
        if (isset($_SERVER['HTTP_AUTHORIZATION'])) {
            return $_SERVER['HTTP_AUTHORIZATION'];
        }
        
        // CGI/FastCGI에서 리다이렉트된 경우
        if (isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            return $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        }
        
        // getallheaders() 함수 사용 (Apache 환경)
        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            if (isset($headers['Authorization'])) {
                return $headers['Authorization'];
            }
            if (isset($headers['authorization'])) {
                return $headers['authorization'];
            }
        }
        
        return null;
    }
    
    /**
     * 사용자 등록
     */
    public function register($email, $password, $username = null) {
        // 이메일 중복 체크
        $stmt = $this->db->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        
        if ($stmt->fetch()) {
            throw new Exception('이미 존재하는 이메일입니다');
        }
        
        // UUID 생성
        $uuid = $this->generateUUID();
        
        // 비밀번호 해시
        $passwordHash = password_hash($password, PASSWORD_BCRYPT);
        
        // 이메일 인증 토큰 생성
        $verificationToken = $this->generateEmailVerificationToken();
        $tokenExpires = date('Y-m-d H:i:s', time() + (24 * 60 * 60)); // 24시간
        
        // 사용자 생성
        $stmt = $this->db->prepare("
            INSERT INTO users (
                uuid, email, username, password_hash, 
                email_verified, email_verification_token, email_verification_token_expires
            ) 
            VALUES (?, ?, ?, ?, FALSE, ?, ?)
        ");
        
        $stmt->execute([$uuid, $email, $username, $passwordHash, $verificationToken, $tokenExpires]);
        
        $userId = $this->db->lastInsertId();
        
        // 프로필 초기화
        $stmt = $this->db->prepare("
            INSERT INTO user_profiles (user_id, interests, work_context, behavior_data) 
            VALUES (?, '[]', '{}', '{}')
        ");
        $stmt->execute([$userId]);
        
        writeLog("New user registered: $email (ID: $userId)", 'info');
        
        return [
            'userId' => $userId,
            'verificationToken' => $verificationToken
        ];
    }
    
    /**
     * 이메일 인증 토큰 생성
     */
    private function generateEmailVerificationToken() {
        return bin2hex(random_bytes(32)); // 64자 토큰
    }
    
    /**
     * 이메일 인증 처리
     */
    public function verifyEmail($token) {
        $stmt = $this->db->prepare("
            SELECT id, email, username, email_verification_token_expires 
            FROM users 
            WHERE email_verification_token = ? 
            AND email_verified = FALSE
        ");
        
        $stmt->execute([$token]);
        $user = $stmt->fetch();
        
        if (!$user) {
            throw new Exception('유효하지 않은 인증 토큰입니다');
        }
        
        // 토큰 만료 확인
        if (strtotime($user['email_verification_token_expires']) < time()) {
            throw new Exception('인증 토큰이 만료되었습니다. 재발송을 요청하세요');
        }
        
        // 이메일 인증 완료
        $stmt = $this->db->prepare("
            UPDATE users 
            SET email_verified = TRUE,
                email_verified_at = NOW(),
                email_verification_token = NULL,
                email_verification_token_expires = NULL
            WHERE id = ?
        ");
        
        $stmt->execute([$user['id']]);
        
        writeLog("Email verified for user ID: {$user['id']}", 'info');
        
        return [
            'userId' => $user['id'],
            'email' => $user['email'],
            'username' => $user['username']
        ];
    }
    
    /**
     * 이메일 인증 재발송
     */
    public function resendVerificationEmail($email) {
        $stmt = $this->db->prepare("
            SELECT id, username, email_verified 
            FROM users 
            WHERE email = ?
        ");
        
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            throw new Exception('존재하지 않는 이메일입니다');
        }
        
        if ($user['email_verified']) {
            throw new Exception('이미 인증된 이메일입니다');
        }
        
        // 새 인증 토큰 생성
        $verificationToken = $this->generateEmailVerificationToken();
        $tokenExpires = date('Y-m-d H:i:s', time() + (24 * 60 * 60));
        
        $stmt = $this->db->prepare("
            UPDATE users 
            SET email_verification_token = ?,
                email_verification_token_expires = ?
            WHERE id = ?
        ");
        
        $stmt->execute([$verificationToken, $tokenExpires, $user['id']]);
        
        writeLog("Verification email resent for user ID: {$user['id']}", 'info');
        
        return [
            'userId' => $user['id'],
            'username' => $user['username'],
            'verificationToken' => $verificationToken
        ];
    }
    
    /**
     * 로그인
     */
    public function login($email, $password) {
        $stmt = $this->db->prepare("
            SELECT id, uuid, password_hash, status, email_verified 
            FROM users 
            WHERE email = ?
        ");
        
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            throw new Exception('이메일 또는 비밀번호가 올바르지 않습니다');
        }
        
        if ($user['status'] !== 'active') {
            throw new Exception('비활성화된 계정입니다');
        }
        
        if (!password_verify($password, $user['password_hash'])) {
            throw new Exception('이메일 또는 비밀번호가 올바르지 않습니다');
        }
        
        // 이메일 인증 확인
        if (!$user['email_verified']) {
            throw new Exception('이메일 인증이 필요합니다. 이메일을 확인해주세요');
        }
        
        // JWT 토큰 생성
        $token = $this->generateToken($user['id'], $user['uuid']);
        $refreshToken = $this->generateRefreshToken($user['id']);
        
        // 세션 저장
        $this->saveSession($user['id'], $token, $refreshToken);
        
        // 마지막 로그인 업데이트
        $stmt = $this->db->prepare("UPDATE users SET last_login = NOW() WHERE id = ?");
        $stmt->execute([$user['id']]);
        
        writeLog("User logged in: $email (ID: {$user['id']})", 'info');
        
        return [
            'userId' => $user['id'],
            'uuid' => $user['uuid'],
            'token' => $token,
            'refreshToken' => $refreshToken
        ];
    }
    
    /**
     * JWT 토큰 생성
     */
    private function generateToken($userId, $uuid) {
        $header = json_encode(['typ' => 'JWT', 'alg' => JWT_ALGORITHM]);
        $payload = json_encode([
            'userId' => $userId,
            'uuid' => $uuid,
            'iat' => time(),
            'exp' => time() + JWT_EXPIRY
        ]);
        
        $base64UrlHeader = $this->base64UrlEncode($header);
        $base64UrlPayload = $this->base64UrlEncode($payload);
        
        $signature = hash_hmac(
            'sha256',
            $base64UrlHeader . "." . $base64UrlPayload,
            JWT_SECRET,
            true
        );
        
        $base64UrlSignature = $this->base64UrlEncode($signature);
        
        return $base64UrlHeader . "." . $base64UrlPayload . "." . $base64UrlSignature;
    }
    
    /**
     * 리프레시 토큰 생성
     */
    private function generateRefreshToken($userId) {
        $payload = json_encode([
            'userId' => $userId,
            'type' => 'refresh',
            'iat' => time(),
            'exp' => time() + JWT_REFRESH_EXPIRY
        ]);
        
        return $this->base64UrlEncode($payload) . '.' . $this->base64UrlEncode(
            hash_hmac('sha256', $payload, JWT_SECRET, true)
        );
    }
    
    /**
     * 토큰 검증
     */
    public function validateToken($authHeader) {
        if (empty($authHeader)) {
            return false;
        }
        
        // Bearer 토큰 추출
        $token = str_replace('Bearer ', '', $authHeader);
        
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            return false;
        }
        
        [$header, $payload, $signature] = $parts;
        
        // 서명 검증
        $validSignature = hash_hmac(
            'sha256',
            $header . "." . $payload,
            JWT_SECRET,
            true
        );
        
        $validSignatureEncoded = $this->base64UrlEncode($validSignature);
        
        if ($signature !== $validSignatureEncoded) {
            writeLog('Invalid token signature', 'warning');
            return false;
        }
        
        // 페이로드 디코드
        $payloadData = json_decode($this->base64UrlDecode($payload), true);
        
        // 만료 체크
        if ($payloadData['exp'] < time()) {
            writeLog('Token expired', 'warning');
            return false;
        }
        
        return $payloadData['userId'];
    }
    
    /**
     * 세션 저장
     */
    private function saveSession($userId, $token, $refreshToken) {
        $stmt = $this->db->prepare("
            INSERT INTO user_sessions 
            (user_id, token, refresh_token, device_info, ip_address, expires_at) 
            VALUES (?, ?, ?, ?, ?, FROM_UNIXTIME(?))
        ");
        
        $deviceInfo = json_encode([
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'platform' => $_SERVER['HTTP_SEC_CH_UA_PLATFORM'] ?? 'unknown'
        ]);
        
        $ipAddress = $_SERVER['REMOTE_ADDR'] ?? '';
        $expiresAt = time() + JWT_EXPIRY;
        
        $stmt->execute([
            $userId,
            $token,
            $refreshToken,
            $deviceInfo,
            $ipAddress,
            $expiresAt
        ]);
    }
    
    /**
     * UUID 생성
     */
    private function generateUUID() {
        return sprintf(
            '%04x%04x-%04x-%04x-%04x-%04x%04x%04x',
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0x0fff) | 0x4000,
            mt_rand(0, 0x3fff) | 0x8000,
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff),
            mt_rand(0, 0xffff)
        );
    }
    
    /**
     * Base64 URL 인코딩
     */
    private function base64UrlEncode($data) {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }
    
    /**
     * Base64 URL 디코딩
     */
    private function base64UrlDecode($data) {
        return base64_decode(strtr($data, '-_', '+/'));
    }
    
    /**
     * Rate Limiting 체크
     */
    public function checkRateLimit($userId, $limitType = 'api') {
        $limits = [
            'api' => ['count' => API_RATE_LIMIT_PER_MINUTE, 'period' => 60],
            'ai' => ['count' => AI_RATE_LIMIT_PER_MINUTE, 'period' => 60],
            'auth' => ['count' => AUTH_RATE_LIMIT_PER_HOUR, 'period' => 3600]
        ];
        
        $limit = $limits[$limitType] ?? $limits['api'];
        
        // 간단한 Rate Limiting (실제로는 Redis 사용 권장)
        $cacheKey = "rate_limit_{$limitType}_{$userId}";
        $cacheFile = sys_get_temp_dir() . "/$cacheKey.cache";
        
        if (file_exists($cacheFile)) {
            $data = json_decode(file_get_contents($cacheFile), true);
            
            if ($data['expires'] > time()) {
                if ($data['count'] >= $limit['count']) {
                    return false;
                }
                $data['count']++;
            } else {
                $data = ['count' => 1, 'expires' => time() + $limit['period']];
            }
        } else {
            $data = ['count' => 1, 'expires' => time() + $limit['period']];
        }
        
        file_put_contents($cacheFile, json_encode($data));
        
        return true;
    }
}
