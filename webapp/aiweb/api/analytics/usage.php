<?php
/**
 * 사용량 통계 API
 * GET: 사용 통계 조회
 * POST: 사용 통계 기록
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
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
    
    // GET: 통계 조회
    if ($method === 'GET') {
        $period = $_GET['period'] ?? 'week'; // day, week, month, year, all
        $startDate = $_GET['start_date'] ?? null;
        $endDate = $_GET['end_date'] ?? null;
        
        // 기간 설정
        if ($startDate && $endDate) {
            // 사용자 지정 기간
            $dateCondition = "date BETWEEN ? AND ?";
            $dateParams = [$startDate, $endDate];
        } else {
            // 프리셋 기간
            switch ($period) {
                case 'day':
                    $dateCondition = "date = CURDATE()";
                    $dateParams = [];
                    break;
                case 'week':
                    $dateCondition = "date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
                    $dateParams = [];
                    break;
                case 'month':
                    $dateCondition = "date >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
                    $dateParams = [];
                    break;
                case 'year':
                    $dateCondition = "date >= DATE_SUB(CURDATE(), INTERVAL 365 DAY)";
                    $dateParams = [];
                    break;
                default: // all
                    $dateCondition = "1=1";
                    $dateParams = [];
            }
        }
        
        // 전체 통계 조회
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
                AVG(sites_visited) as avg_sites_per_day,
                AVG(time_spent_minutes) as avg_time_per_day,
                AVG(ai_interactions) as avg_ai_per_day,
                MAX(date) as last_active_date,
                MIN(date) as first_active_date
            FROM usage_statistics
            WHERE user_id = ? AND $dateCondition
        ");
        
        $params = array_merge([$userId], $dateParams);
        $stmt->execute($params);
        $summary = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // 일별 통계 조회 (최근 30일)
        $stmt = $db->prepare("
            SELECT 
                date,
                sites_visited,
                time_spent_minutes,
                ai_interactions,
                fit_matches_accepted,
                pin_matches_accepted,
                projects_created,
                automation_runs
            FROM usage_statistics
            WHERE user_id = ? AND $dateCondition
            ORDER BY date DESC
            LIMIT 30
        ");
        
        $stmt->execute($params);
        $daily = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // AI 사용 통계
        $stmt = $db->prepare("
            SELECT 
                COUNT(*) as total_requests,
                SUM(tokens_used) as total_tokens,
                AVG(tokens_used) as avg_tokens_per_request,
                api_provider as provider
            FROM ai_api_logs
            WHERE user_id = ?
            GROUP BY api_provider
        ");
        $stmt->execute([$userId]);
        $aiStats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // FIT 매칭 통계
        $stmt = $db->prepare("
            SELECT 
                COUNT(*) as total_matches,
                COUNT(CASE WHEN accepted = 1 THEN 1 END) as accepted_matches,
                AVG(fit_score) as avg_score,
                content_type
            FROM fit_matching_logs
            WHERE user_id = ?
            GROUP BY content_type
        ");
        $stmt->execute([$userId]);
        $fitStats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // PIN 매칭 통계
        $stmt = $db->prepare("
            SELECT 
                COUNT(*) as total_matches,
                COUNT(CASE WHEN accepted = 1 THEN 1 END) as accepted_matches,
                AVG(pin_score) as avg_score,
                AVG(timing_accuracy) as avg_timing,
                AVG(target_precision) as avg_precision,
                content_type
            FROM pin_matching_logs
            WHERE user_id = ?
            GROUP BY content_type
        ");
        $stmt->execute([$userId]);
        $pinStats = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // 데이터 변환
        foreach ($fitStats as &$stat) {
            $stat['avg_score'] = (float)$stat['avg_score'];
        }
        foreach ($pinStats as &$stat) {
            $stat['avg_score'] = (float)$stat['avg_score'];
            $stat['avg_timing'] = (float)$stat['avg_timing'];
            $stat['avg_precision'] = (float)$stat['avg_precision'];
        }
        
        successResponse([
            'period' => $period,
            'summary' => $summary,
            'daily_stats' => $daily,
            'ai_usage' => $aiStats,
            'fit_matching' => $fitStats,
            'pin_matching' => $pinStats
        ], '사용 통계 조회 성공');
    }
    
    // POST: 통계 기록
    elseif ($method === 'POST') {
        $data = json_decode(file_get_contents('php://input'), true);
        
        if (empty($data['date'])) {
            $data['date'] = date('Y-m-d');
        }
        
        // 해당 날짜의 통계가 있는지 확인
        $stmt = $db->prepare("
            SELECT id FROM usage_statistics
            WHERE user_id = ? AND date = ?
        ");
        $stmt->execute([$userId, $data['date']]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // 업데이트
            $updateFields = [];
            $updateValues = [];
            
            $allowedFields = [
                'sites_visited', 'time_spent_minutes', 'ai_interactions',
                'fit_matches_accepted', 'pin_matches_accepted',
                'projects_created', 'automation_runs'
            ];
            
            foreach ($allowedFields as $field) {
                if (isset($data[$field])) {
                    $updateFields[] = "$field = $field + ?";
                    $updateValues[] = (int)$data[$field];
                }
            }
            
            if (!empty($updateFields)) {
                $updateValues[] = $userId;
                $updateValues[] = $data['date'];
                
                $stmt = $db->prepare("
                    UPDATE usage_statistics
                    SET " . implode(', ', $updateFields) . "
                    WHERE user_id = ? AND date = ?
                ");
                $stmt->execute($updateValues);
            }
            
            successResponse(['updated' => true, 'date' => $data['date']], '사용 통계가 업데이트되었습니다');
        } else {
            // 생성
            $fields = ['user_id', 'date'];
            $values = [$userId, $data['date']];
            $placeholders = ['?', '?'];
            
            $allowedFields = [
                'sites_visited' => 0,
                'time_spent_minutes' => 0,
                'ai_interactions' => 0,
                'fit_matches_accepted' => 0,
                'pin_matches_accepted' => 0,
                'projects_created' => 0,
                'automation_runs' => 0
            ];
            
            foreach ($allowedFields as $field => $default) {
                $fields[] = $field;
                $values[] = isset($data[$field]) ? (int)$data[$field] : $default;
                $placeholders[] = '?';
            }
            
            $stmt = $db->prepare("
                INSERT INTO usage_statistics (" . implode(', ', $fields) . ")
                VALUES (" . implode(', ', $placeholders) . ")
            ");
            $stmt->execute($values);
            
            $statId = $db->lastInsertId();
            
            successResponse([
                'created' => true,
                'stat_id' => $statId,
                'date' => $data['date']
            ], '사용 통계가 기록되었습니다');
        }
    }
    
    else {
        errorResponse('지원하지 않는 메서드입니다', 405);
    }
    
} catch (Exception $e) {
    writeLog('Usage analytics API error: ' . $e->getMessage(), 'error');
    errorResponse('사용 통계 처리 중 오류가 발생했습니다: ' . $e->getMessage(), 500);
}
