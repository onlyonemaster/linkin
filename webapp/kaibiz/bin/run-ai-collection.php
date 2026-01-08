#!/usr/bin/env php
<?php
/**
 * K-AIBA AI 기반 정책사업 수집 스크립트
 * 
 * MasterCollector를 사용하여 완전한 AI 기반 정책사업 수집을 실행합니다.
 * 
 * 워크플로우:
 * 1. 설정 및 소스 로드 (ConfigLoader)
 * 2. AI 검색 (AISearchEngine + WebSearch)
 * 3. 전체 내용 크롤링 (ContentCrawler + Crawler API)
 * 4. AI 분석 (PolicyAnalyzer + DeepSeek API)
 * 5. 자동 승인/거절 (AutoApprovalEngine)
 * 
 * 사용법:
 *   php bin/run-ai-collection.php
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 * @version 1.0
 */

define('BASE_PATH', dirname(__DIR__));

// 부트스트랩 로드
require_once BASE_PATH . '/config/bootstrap.php';

// 필수 클래스 로드
require_once BASE_PATH . '/app/Services/Core/Database.php';
require_once BASE_PATH . '/app/Services/ConfigLoader.php';
require_once BASE_PATH . '/app/Services/AISearchEngine.php';
require_once BASE_PATH . '/app/Services/ContentCrawler.php';
require_once BASE_PATH . '/app/Services/PolicyAnalyzer.php';
require_once BASE_PATH . '/app/Services/AutoApprovalEngine.php';
require_once BASE_PATH . '/app/Services/MasterCollector.php';

use App\Services\MasterCollector;

// 로그 파일 설정
$logFile = BASE_PATH . '/storage/logs/ai-collection.log';
$logDir = dirname($logFile);

if (!is_dir($logDir)) {
    mkdir($logDir, 0755, true);
}

// 로그 함수
function writeLog(string $message): void {
    global $logFile;
    $timestamp = date('Y-m-d H:i:s');
    file_put_contents($logFile, "[{$timestamp}] {$message}\n", FILE_APPEND);
}

// 시작
writeLog("========================================");
writeLog("🚀 K-AIBA AI 정책사업 수집 시작");
writeLog("시작 시간: " . date('Y-m-d H:i:s'));
writeLog("========================================");

try {
    // MasterCollector 실행
    $collector = new MasterCollector();
    $results = $collector->run();
    
    // 결과 로그
    writeLog("\n========================================");
    writeLog("✅ 수집 완료!");
    writeLog("========================================");
    writeLog("처리 소스: {$results['sources_processed']}/{$results['sources_total']}개");
    writeLog("검색 결과: {$results['items_searched']}개");
    writeLog("크롤링 완료: {$results['items_fetched']}개");
    writeLog("AI 분석: {$results['items_analyzed']}개");
    writeLog("자동 승인: {$results['items_approved']}개 ✅");
    writeLog("자동 거절: {$results['items_rejected']}개 ❌");
    writeLog("수동 검토: {$results['items_pending']}개 ⏳");
    writeLog("중복 제외: {$results['items_duplicate']}개");
    
    if (!empty($results['errors'])) {
        writeLog("\n⚠️  오류: " . count($results['errors']) . "개");
        foreach (array_slice($results['errors'], 0, 10) as $error) {
            writeLog("  - {$error}");
        }
    }
    
    writeLog("\n실행 시간: {$results['execution_time']}초");
    writeLog("종료 시간: {$results['finished_at']}");
    writeLog("========================================\n");
    
    exit(0);
    
} catch (Exception $e) {
    writeLog("❌ 치명적 오류: " . $e->getMessage());
    writeLog("스택 트레이스:\n" . $e->getTraceAsString());
    exit(1);
}
