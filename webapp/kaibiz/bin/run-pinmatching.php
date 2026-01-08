#!/usr/bin/env php
<?php
/**
 * 핀매칭 실행 스크립트
 * 활성 핀매칭 신청에 대해 정책사업과 매칭을 수행합니다.
 */

require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\Core\Database;

$db = new Database();

echo "====================================\n";
echo "핀매칭 실행\n";
echo "====================================\n\n";

// 명령행 옵션 파싱
$options = getopt('', ['id:', 'limit:']);
$specificId = $options['id'] ?? null;
$limit = $options['limit'] ?? 50;

if ($specificId) {
    echo "특정 신청 매칭 (ID: {$specificId})\n\n";
    
    $applications = $db->table('pinmatching_applications')
        ->where('id', $specificId)
        ->get();
} else {
    echo "활성 신청 매칭 (최대 {$limit}건)\n\n";
    
    $applications = $db->table('pinmatching_applications')
        ->where('status', 'active')
        ->orderBy('created_at', 'ASC')
        ->limit($limit)
        ->get();
}

if (empty($applications)) {
    echo "❌ 매칭할 신청이 없습니다.\n";
    exit(0);
}

echo "📊 매칭 대상: " . count($applications) . "건\n\n";

// 승인된 정책사업 가져오기
$policyProjects = $db->table('policy_projects')
    ->where('status', 'open')
    ->get();

if (empty($policyProjects)) {
    echo "❌ 매칭 가능한 정책사업이 없습니다.\n";
    exit(0);
}

echo "📝 매칭 대상 정책사업: " . count($policyProjects) . "건\n\n";

$totalMatches = 0;

foreach ($applications as $index => $application) {
    $num = $index + 1;
    $total = count($applications);
    
    echo "[{$num}/{$total}] 신청: {$application['company_name']}\n";
    
    $matchCount = 0;
    
    foreach ($policyProjects as $project) {
        // 매칭 점수 계산
        $matchScore = calculateMatchScore($application, $project);
        
        if ($matchScore >= 60) {
            // 기존 매칭 결과 확인
            $existing = $db->table('pinmatching_results')
                ->where('application_id', $application['id'])
                ->where('policy_project_id', $project['id'])
                ->first();
            
            if (!$existing) {
                // 새 매칭 결과 저장
                $db->table('pinmatching_results')->insert([
                    'application_id' => $application['id'],
                    'policy_project_id' => $project['id'],
                    'match_score' => $matchScore,
                    'match_reason' => generateMatchReason($application, $project, $matchScore),
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ]);
                
                $matchCount++;
                $totalMatches++;
            }
        }
    }
    
    // 마지막 매칭 시간 업데이트
    $matchedCount = $db->table('pinmatching_results')
        ->where('application_id', $application['id'])
        ->count();
    
    $db->table('pinmatching_applications')
        ->where('id', $application['id'])
        ->update([
            'last_matched_at' => date('Y-m-d H:i:s'),
            'match_count' => $matchedCount
        ]);
    
    echo "  ✅ 매칭 완료 - {$matchCount}건의 새 매칭\n\n";
}

echo "====================================\n";
echo "매칭 완료\n";
echo "====================================\n";
echo "✅ 총 매칭: {$totalMatches}건\n";

/**
 * 매칭 점수 계산 (더미 구현)
 */
function calculateMatchScore(array $application, array $project): float {
    $score = 0;
    
    // 회사 정보와 정책 제목/내용의 키워드 매칭
    $keywords = extractKeywords($application['company_info'] ?? '');
    $projectText = $project['title'] . ' ' . ($project['description'] ?? '');
    
    foreach ($keywords as $keyword) {
        if (stripos($projectText, $keyword) !== false) {
            $score += 10;
        }
    }
    
    // 랜덤 요소 추가 (실제로는 AI 분석 결과 사용)
    $score += rand(30, 70);
    
    return min(100, $score);
}

/**
 * 키워드 추출
 */
function extractKeywords(string $text): array {
    $commonKeywords = ['AI', '인공지능', '스타트업', '기술', '혁신', '개발', '서비스'];
    $found = [];
    
    foreach ($commonKeywords as $keyword) {
        if (stripos($text, $keyword) !== false) {
            $found[] = $keyword;
        }
    }
    
    return $found;
}

/**
 * 매칭 이유 생성
 */
function generateMatchReason(array $application, array $project, float $score): string {
    return sprintf(
        "%s 기업의 사업 분야가 '%s' 정책과 %d%% 일치합니다.",
        $application['company_name'],
        mb_substr($project['title'], 0, 30),
        (int)$score
    );
}

echo "\n완료 시간: " . date('Y-m-d H:i:s') . "\n";
