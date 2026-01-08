#!/usr/bin/env php
<?php

/**
 * K-AIBA 전체 소스 수집 스크립트 (v2 - DeepSeek 하이브리드)
 * 
 * MasterCollector를 사용하여 전체 정책사업 수집을 실행합니다.
 * 
 * 새로운 워크플로우:
 * 1. policy_list_url에서 리스트 페이지 크롤링
 * 2. DeepSeekLinkExtractor로 상세 페이지 링크 추출
 * 3. 각 링크 크롤링 + AI 분석 + 자동 승인/거절
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-06
 * @version 2.0
 */

// 환경 설정
define('BASE_PATH', dirname(__DIR__));
require_once BASE_PATH . '/config/bootstrap.php';

// 타임존 설정
date_default_timezone_set('Asia/Seoul');

// 시작 배너
echo "\n";
echo "========================================\n";
echo "🚀 K-AIBA 정책사업 수집 시작 (v2)\n";
echo "========================================\n";
echo "시작 시간: " . date('Y-m-d H:i:s') . "\n";
echo "워크플로우: DeepSeek AI 하이브리드\n";
echo "========================================\n\n";

use App\Services\MasterCollector;

try {
    // MasterCollector 실행
    $collector = new MasterCollector();
    $results = $collector->run();
    
    // 결과 출력
    echo "\n";
    echo "========================================\n";
    echo "📊 수집 결과 요약\n";
    echo "========================================\n";
    echo "소스 총 개수: {$results['sources_total']}\n";
    echo "처리 완료: {$results['sources_processed']}\n";
    echo "처리 실패: {$results['sources_failed']}\n";
    echo "검색된 항목: {$results['items_searched']}\n";
    echo "수집된 항목: {$results['items_fetched']}\n";
    echo "분석된 항목: {$results['items_analyzed']}\n";
    echo "✅ 승인: {$results['items_approved']}\n";
    echo "❌ 거절: {$results['items_rejected']}\n";
    echo "⏳ 보류: {$results['items_pending']}\n";
    echo "🔄 중복: {$results['items_duplicate']}\n";
    
    if ($results['items_analyzed'] > 0) {
        $approvalRate = round(($results['items_approved'] / $results['items_analyzed']) * 100, 1);
        echo "승인율: {$approvalRate}%\n";
    }
    
    echo "========================================\n\n";
    
    // 소스별 상세 결과
    if (!empty($results['details'])) {
        echo "📋 소스별 상세 결과:\n\n";
        foreach ($results['details'] as $detail) {
            if ($detail['searched'] > 0 || !empty($detail['errors'])) {
                echo "  [{$detail['source_name']}]\n";
                echo "    검색: {$detail['searched']}, ";
                echo "수집: {$detail['fetched']}, ";
                echo "분석: {$detail['analyzed']}\n";
                echo "    ✅ 승인: {$detail['approved']}, ";
                echo "❌ 거절: {$detail['rejected']}, ";
                echo "⏳ 보류: {$detail['pending']}, ";
                echo "🔄 중복: {$detail['duplicate']}\n";
                
                if (!empty($detail['errors'])) {
                    echo "    ⚠️  에러: " . count($detail['errors']) . "건\n";
                }
                echo "\n";
            }
        }
    }
    
    // 에러 요약
    if (!empty($results['errors'])) {
        echo "\n⚠️  에러 발생 ({$results['errors']}건)\n";
        echo "로그 파일을 확인하세요: storage/logs/\n";
    }
    
    echo "\n완료 시간: " . date('Y-m-d H:i:s') . "\n";
    echo "========================================\n";
    
    exit(0);
    
} catch (\Exception $e) {
    echo "\n❌ 치명적 오류:\n";
    echo $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
    exit(1);
}
