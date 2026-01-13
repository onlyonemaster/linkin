#!/usr/bin/env php
<?php
/**
 * CEO 관심사 만료 처리 워커
 * 
 * 30일이 지난 관심사를 자동으로 만료 처리합니다.
 * 
 * Cron 설정:
 * 0 0 * * * cd /var/www/webapp/kaibiz && php bin/expire-old-interests.php
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 1.0
 */

// 부트스트랩 로드
require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\Core\Database;

// CLI 전용
if (php_sapi_name() !== 'cli') {
    die('This script can only be run from the command line.');
}

echo "🕐 CEO 관심사 만료 처리 시작: " . date('Y-m-d H:i:s') . "\n\n";

try {
    $db = Database::getInstance()->getConnection();
    
    // Step 1: 만료된 관심사 조회
    echo "📋 Step 1: 만료된 관심사 조회 중...\n";
    
    $stmt = $db->query("
        SELECT 
            cit.*,
            ccm.company_name,
            u.username
        FROM ceo_interests_tracking cit
        JOIN ceo_club_members ccm ON cit.ceo_member_id = ccm.id
        JOIN users u ON ccm.user_id = u.id
        WHERE cit.is_active = 1
        AND cit.expires_at < NOW()
    ");
    
    $expiredInterests = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $count = count($expiredInterests);
    
    echo "✅ 만료된 관심사: {$count}건\n\n";
    
    if ($count === 0) {
        echo "✨ 만료 처리할 관심사가 없습니다.\n";
        exit(0);
    }
    
    // Step 2: 만료 처리
    echo "🔄 Step 2: 만료 처리 중...\n";
    
    $updateStmt = $db->prepare("
        UPDATE ceo_interests_tracking 
        SET is_active = 0 
        WHERE id = ?
    ");
    
    $processed = 0;
    foreach ($expiredInterests as $interest) {
        $updateStmt->execute([$interest['id']]);
        $processed++;
        
        echo "  ✓ ID {$interest['id']}: {$interest['company_name']} ({$interest['username']}) - ";
        echo "생성일: {$interest['created_at']}, 만료일: {$interest['expires_at']}\n";
    }
    
    echo "\n✅ 총 {$processed}건 처리 완료\n";
    
    // Step 3: CEO별 활성 관심사 통계
    echo "\n📊 Step 3: 관심사 통계\n";
    
    $statsStmt = $db->query("
        SELECT 
            ccm.company_name,
            COUNT(CASE WHEN cit.is_active = 1 THEN 1 END) as active_count,
            COUNT(CASE WHEN cit.is_active = 0 THEN 1 END) as expired_count,
            MAX(cit.created_at) as last_update
        FROM ceo_club_members ccm
        LEFT JOIN ceo_interests_tracking cit ON ccm.id = cit.ceo_member_id
        WHERE ccm.status = 'ACTIVE'
        GROUP BY ccm.id, ccm.company_name
        HAVING active_count = 0
        LIMIT 10
    ");
    
    $needsUpdate = $statsStmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (!empty($needsUpdate)) {
        echo "\n⚠️  관심사 업데이트가 필요한 CEO:\n";
        foreach ($needsUpdate as $ceo) {
            echo "  - {$ceo['company_name']}: ";
            echo "활성: {$ceo['active_count']}건, ";
            echo "만료: {$ceo['expired_count']}건, ";
            echo "마지막 업데이트: " . ($ceo['last_update'] ?? '없음') . "\n";
        }
        
        echo "\n💡 이들 CEO에게 관심사 업데이트 알림을 발송하는 것을 권장합니다.\n";
    } else {
        echo "\n✅ 모든 활성 CEO가 유효한 관심사를 가지고 있습니다.\n";
    }
    
    // Step 4: 전체 통계
    echo "\n📈 Step 4: 전체 통계\n";
    
    $totalStatsStmt = $db->query("
        SELECT 
            COUNT(DISTINCT ceo_member_id) as total_ceos,
            COUNT(*) as total_interests,
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_interests,
            SUM(CASE WHEN is_active = 0 THEN 1 ELSE 0 END) as expired_interests,
            AVG(DATEDIFF(NOW(), created_at)) as avg_age_days
        FROM ceo_interests_tracking
    ");
    
    $totalStats = $totalStatsStmt->fetch(PDO::FETCH_ASSOC);
    
    echo "  총 CEO: {$totalStats['total_ceos']}명\n";
    echo "  총 관심사 이력: {$totalStats['total_interests']}건\n";
    echo "  활성 관심사: {$totalStats['active_interests']}건\n";
    echo "  만료 관심사: {$totalStats['expired_interests']}건\n";
    echo "  평균 관심사 연령: " . round($totalStats['avg_age_days'], 1) . "일\n";
    
    echo "\n🎉 모든 작업 완료: " . date('Y-m-d H:i:s') . "\n";
    
} catch (Exception $e) {
    echo "\n❌ 오류 발생: " . $e->getMessage() . "\n";
    exit(1);
}
