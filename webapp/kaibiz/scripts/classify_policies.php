<?php
/**
 * 정책사업 AI 분야 분류 배치 스크립트
 * 
 * @author 아리
 * @version 1.0
 * @date 2026-01-12
 */

// Bootstrap
require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\Core\Database;
use App\Services\PolicyCategoryClassifier;

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  정책사업 AI 분야 분류 시작\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$db = new Database();
$classifier = new PolicyCategoryClassifier();

// 분류되지 않은 정책 조회 (LEFT JOIN 사용)
$pdo = $db->getConnection();
$stmt = $pdo->query("
    SELECT p.id, p.title, p.content
    FROM policy_raw_data p
    LEFT JOIN policy_category_mappings m ON p.id = m.policy_id
    WHERE m.id IS NULL
    ORDER BY p.id
");

$policies = $stmt->fetchAll(PDO::FETCH_ASSOC);
$total = count($policies);

if ($total === 0) {
    echo "✅ 모든 정책이 이미 분류되어 있습니다.\n";
    exit(0);
}

echo "📊 총 {$total}개 정책 분류 대상\n\n";

$success = 0;
$failed = 0;
$useDeepSeek = 0;
$useKeyword = 0;

foreach ($policies as $index => $policy) {
    $num = $index + 1;
    echo "[{$num}/{$total}] ID {$policy['id']}: " . mb_substr($policy['title'], 0, 50) . "...\n";
    
    try {
        // AI 분류 실행
        $result = $classifier->classify($policy['title'], $policy['content'] ?? '');
        
        if (empty($result['categories'])) {
            echo "  ❌ 분류 실패 (분야 없음)\n";
            $failed++;
            continue;
        }
        
        // 분류 방법 카운트
        if ($result['method'] === 'deepseek') {
            $useDeepSeek++;
        } else {
            $useKeyword++;
        }
        
        // 매핑 저장
        foreach ($result['categories'] as $catIndex => $category) {
            $categoryId = $classifier->getCategoryId($category['name']);
            
            if (!$categoryId) {
                echo "  ⚠️  분야 '{$category['name']}' ID를 찾을 수 없습니다.\n";
                continue;
            }
            
            $isPrimary = ($catIndex === 0) ? 1 : 0; // 첫 번째 분야를 주요 분야로
            
            // 매핑 저장
            $insertStmt = $pdo->prepare("
                INSERT INTO policy_category_mappings 
                (policy_id, category_id, confidence, is_primary) 
                VALUES (?, ?, ?, ?)
            ");
            
            $insertStmt->execute([
                $policy['id'],
                $categoryId,
                $category['confidence'],
                $isPrimary
            ]);
            
            $confidencePercent = round($category['confidence'] * 100);
            $primaryMark = $isPrimary ? '⭐' : '  ';
            echo "  {$primaryMark} ✓ {$category['name']} ({$confidencePercent}%)\n";
        }
        
        $success++;
        
    } catch (\Exception $e) {
        echo "  ❌ 오류: " . $e->getMessage() . "\n";
        $failed++;
    }
    
    echo "\n";
    
    // API Rate Limit 방지 (DeepSeek 사용 시)
    if (isset($result['method']) && $result['method'] === 'deepseek') {
        usleep(500000); // 0.5초 대기
    }
}

echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  분류 완료\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";
echo "✅ 성공: {$success}개\n";
echo "❌ 실패: {$failed}개\n";
echo "🤖 DeepSeek 사용: {$useDeepSeek}개\n";
echo "🔤 키워드 사용: {$useKeyword}개\n";
echo "\n";

// 분야별 통계
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "  분야별 통계\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n\n";

$statsStmt = $pdo->query("
    SELECT 
        c.name,
        COUNT(*) as count,
        AVG(m.confidence) as avg_confidence
    FROM policy_category_mappings m
    INNER JOIN policy_categories c ON m.category_id = c.id
    GROUP BY c.id, c.name
    ORDER BY count DESC
");

$stats = $statsStmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($stats as $stat) {
    $avgConf = round($stat['avg_confidence'] * 100);
    echo "  {$stat['name']}: {$stat['count']}개 (평균 신뢰도 {$avgConf}%)\n";
}

echo "\n✅ 모든 작업 완료!\n";
