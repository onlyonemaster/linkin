<?php
/**
 * 사용자 프로필 관리 API
 * GET: 프로필 조회
 * PUT: 프로필 수정
 * DELETE: 계정 삭제
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once __DIR__ . '/../../includes/config.php';
require_once __DIR__ . '/../../includes/db.php';
require_once __DIR__ . '/../../includes/auth.php';

try {
    // 인증 확인
    $auth = new Auth();
    $authHeader = Auth::getAuthorizationHeader();
    
    if (!$authHeader) {
        errorResponse('인증 헤더가 필요합니다', 401);
    }
    
    $userId = $auth->validateToken($authHeader);
    
    if (!$userId) {
        errorResponse('인증이 필요합니다', 401);
    }
    
    $db = getDB();
    $method = $_SERVER['REQUEST_METHOD'];
    
    // GET: 프로필 조회
    if ($method === 'GET') {
        // 기본 사용자 정보
        $stmt = $db->prepare("
            SELECT 
                u.id, u.uuid, u.email, u.username, 
                u.email_verified, u.status, u.created_at,
                up.interests, up.work_context, up.behavior_data,
                up.fit_preferences, up.pin_preferences, up.updated_at as profile_updated_at
            FROM users u
            LEFT JOIN user_profiles up ON u.id = up.user_id
            WHERE u.id = ?
        ");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user) {
            errorResponse('사용자를 찾을 수 없습니다', 404);
        }
        
        // JSON 필드 파싱
        if ($user['interests']) {
            $user['interests'] = json_decode($user['interests'], true);
        }
        if ($user['work_context']) {
            $user['work_context'] = json_decode($user['work_context'], true);
        }
        if ($user['behavior_data']) {
            $user['behavior_data'] = json_decode($user['behavior_data'], true);
        }
        if ($user['fit_preferences']) {
            $user['fit_preferences'] = json_decode($user['fit_preferences'], true);
        }
        if ($user['pin_preferences']) {
            $user['pin_preferences'] = json_decode($user['pin_preferences'], true);
        }
        
        // 사용 통계 추가 (최근 30일)
        $stmt = $db->prepare("
            SELECT 
                COUNT(*) as total_days,
                SUM(sites_visited) as total_sites_visited,
                SUM(time_spent_minutes) as total_time_spent_minutes,
                SUM(ai_interactions) as total_ai_interactions,
                SUM(fit_matches_accepted) as total_fit_matches,
                SUM(pin_matches_accepted) as total_pin_matches,
                SUM(projects_created) as total_projects,
                SUM(automation_runs) as total_automations,
                MAX(date) as last_active_date
            FROM usage_statistics
            WHERE user_id = ?
                AND date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)
        ");
        $stmt->execute([$userId]);
        $stats = $stmt->fetch(PDO::FETCH_ASSOC);
        
        $user['usage_statistics'] = $stats ?: [
            'total_days' => 0,
            'total_sites_visited' => 0,
            'total_time_spent_minutes' => 0,
            'total_ai_interactions' => 0,
            'total_fit_matches' => 0,
            'total_pin_matches' => 0,
            'total_projects' => 0,
            'total_automations' => 0,
            'last_active_date' => null
        ];
        
        successResponse($user, '프로필 조회 성공');
    }
    
    // PUT: 프로필 수정
    elseif ($method === 'PUT') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data)) {
            errorResponse('수정할 데이터가 필요합니다', 400);
        }
        
        $db->beginTransaction();
        
        try {
            // 사용자 기본 정보 수정 (username)
            if (isset($data['username'])) {
                $stmt = $db->prepare("UPDATE users SET username = ? WHERE id = ?");
                $stmt->execute([$data['username'], $userId]);
            }
            
            // 프로필 정보 확인 및 생성
            $stmt = $db->prepare("SELECT user_id FROM user_profiles WHERE user_id = ?");
            $stmt->execute([$userId]);
            $profileExists = $stmt->fetch();
            
            $profileFields = ['interests', 'work_context', 'behavior_data', 'fit_preferences', 'pin_preferences'];
            $updateData = [];
            
            foreach ($profileFields as $field) {
                if (isset($data[$field])) {
                    $updateData[$field] = is_array($data[$field]) ? 
                        json_encode($data[$field], JSON_UNESCAPED_UNICODE) : 
                        $data[$field];
                }
            }
            
            if (!empty($updateData)) {
                if (!$profileExists) {
                    // 프로필 생성
                    $fields = array_keys($updateData);
                    $fields[] = 'user_id';
                    $values = array_values($updateData);
                    $values[] = $userId;
                    
                    $placeholders = str_repeat('?,', count($fields) - 1) . '?';
                    $fieldsList = implode(',', $fields);
                    
                    $stmt = $db->prepare("INSERT INTO user_profiles ($fieldsList) VALUES ($placeholders)");
                    $stmt->execute($values);
                } else {
                    // 프로필 수정
                    $setClauses = [];
                    $values = [];
                    
                    foreach ($updateData as $field => $value) {
                        $setClauses[] = "$field = ?";
                        $values[] = $value;
                    }
                    
                    $values[] = $userId;
                    $setClause = implode(', ', $setClauses);
                    
                    $stmt = $db->prepare("UPDATE user_profiles SET $setClause WHERE user_id = ?");
                    $stmt->execute($values);
                }
            }
            
            $db->commit();
            
            // 수정된 프로필 조회
            $stmt = $db->prepare("
                SELECT 
                    u.id, u.uuid, u.email, u.username, 
                    u.email_verified, u.status, u.created_at,
                    up.interests, up.work_context, up.behavior_data,
                    up.fit_preferences, up.pin_preferences, up.updated_at as profile_updated_at
                FROM users u
                LEFT JOIN user_profiles up ON u.id = up.user_id
                WHERE u.id = ?
            ");
            $stmt->execute([$userId]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            
            // JSON 필드 파싱
            if ($user['interests']) {
                $user['interests'] = json_decode($user['interests'], true);
            }
            if ($user['work_context']) {
                $user['work_context'] = json_decode($user['work_context'], true);
            }
            if ($user['behavior_data']) {
                $user['behavior_data'] = json_decode($user['behavior_data'], true);
            }
            if ($user['fit_preferences']) {
                $user['fit_preferences'] = json_decode($user['fit_preferences'], true);
            }
            if ($user['pin_preferences']) {
                $user['pin_preferences'] = json_decode($user['pin_preferences'], true);
            }
            
            successResponse($user, '프로필이 수정되었습니다');
            
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }
    
    // DELETE: 계정 삭제
    elseif ($method === 'DELETE') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        // 비밀번호 확인 필요
        if (empty($data['password'])) {
            errorResponse('비밀번호 확인이 필요합니다', 400);
        }
        
        // 사용자 정보 조회
        $stmt = $db->prepare("SELECT password_hash FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$user || !password_verify($data['password'], $user['password_hash'])) {
            errorResponse('비밀번호가 일치하지 않습니다', 401);
        }
        
        $db->beginTransaction();
        
        try {
            // 사용자 상태를 'deleted'로 변경 (실제 삭제하지 않고 비활성화)
            $stmt = $db->prepare("UPDATE users SET status = 'deleted' WHERE id = ?");
            $stmt->execute([$userId]);
            
            // 세션 모두 삭제
            $stmt = $db->prepare("DELETE FROM user_sessions WHERE user_id = ?");
            $stmt->execute([$userId]);
            
            $db->commit();
            
            successResponse(['userId' => $userId], '계정이 삭제되었습니다');
            
        } catch (Exception $e) {
            $db->rollBack();
            throw $e;
        }
    }
    
    else {
        errorResponse('지원하지 않는 메서드입니다', 405);
    }
    
} catch (Exception $e) {
    writeLog('Profile API error: ' . $e->getMessage(), 'error');
    errorResponse('프로필 처리 중 오류가 발생했습니다: ' . $e->getMessage(), 500);
}
