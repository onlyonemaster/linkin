#!/usr/bin/env php
<?php
/**
 * CEO 클럽 AI 브리핑 생성 스크립트
 * 
 * 사용법:
 * php bin/generate-ceo-briefings.php [type]
 * 
 * [type]: daily (기본값) 또는 weekly
 * 
 * Cron 설정:
 * # 매일 아침 7시에 일일 브리핑 생성
 * 0 7 * * * cd /var/www/webapp/kaibiz && php bin/generate-ceo-briefings.php daily
 * 
 * # 매주 월요일 아침 8시에 주간 브리핑 생성
 * 0 8 * * 1 cd /var/www/webapp/kaibiz && php bin/generate-ceo-briefings.php weekly
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 1.0
 */

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../app/Services/AI/DeepSeekService.php';
require_once __DIR__ . '/../app/Services/AI/BriefingGenerator.php';

// 브리핑 타입 (daily 또는 weekly)
$briefingType = $argv[1] ?? 'daily';

if (!in_array($briefingType, ['daily', 'weekly'])) {
    echo "❌ 오류: 브리핑 타입은 'daily' 또는 'weekly'여야 합니다.\n";
    exit(1);
}

echo "🚀 CEO 클럽 {$briefingType} 브리핑 생성 시작...\n\n";

try {
    // 데이터베이스 연결
    $db = new PDO(
        "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
        DB_USER,
        DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
    
    // DeepSeek 서비스 초기화
    $deepseekService = new DeepSeekService();
    
    // 브리핑 생성기 초기화
    $generator = new \App\Services\AI\BriefingGenerator($db, $deepseekService);
    
    // 활성 CEO 회원 목록 조회
    $stmt = $db->prepare("
        SELECT id, user_id, company_name
        FROM ceo_club_members
        WHERE status = 'APPROVED'
        ORDER BY id ASC
    ");
    $stmt->execute();
    $ceoMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($ceoMembers)) {
        echo "ℹ️  승인된 CEO 회원이 없습니다.\n";
        exit(0);
    }
    
    echo "✅ {$briefingType} 브리핑 대상: " . count($ceoMembers) . "명\n\n";
    
    $successCount = 0;
    $failCount = 0;
    
    foreach ($ceoMembers as $ceoMember) {
        $ceoId = $ceoMember['id'];
        $companyName = $ceoMember['company_name'];
        
        echo "📄 [{$ceoId}] {$companyName} 브리핑 생성 중...\n";
        
        try {
            // 브리핑 생성
            $briefing = $generator->generateBriefing($ceoId, $briefingType);
            
            echo "   ✅ 브리핑 생성 완료 (ID: {$briefing['id']})\n";
            echo "      - 뉴스: {$briefing['metadata']['news_count']}개\n";
            echo "      - 정책: {$briefing['metadata']['policy_count']}개\n";
            echo "      - 트렌드: {$briefing['metadata']['trend_count']}개\n";
            echo "      - 예상 읽기 시간: {$briefing['metadata']['reading_time_minutes']}분\n";
            
            $successCount++;
            
            // API 레이트 리밋 방지 (1초 대기)
            sleep(1);
            
        } catch (Exception $e) {
            echo "   ❌ 오류: " . $e->getMessage() . "\n";
            $failCount++;
            continue;
        }
        
        echo "\n";
    }
    
    // 결과 요약
    echo str_repeat("=", 60) . "\n";
    echo "🎉 브리핑 생성 완료!\n\n";
    echo "   📊 통계:\n";
    echo "   - 성공: {$successCount}개\n";
    echo "   - 실패: {$failCount}개\n";
    echo "   - 전체: " . count($ceoMembers) . "개\n";
    echo str_repeat("=", 60) . "\n";
    
    // 실패가 있으면 종료 코드 1 반환
    exit($failCount > 0 ? 1 : 0);
    
} catch (Exception $e) {
    echo "❌ 치명적 오류: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
    exit(1);
}
