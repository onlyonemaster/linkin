#!/usr/bin/env php
<?php
/**
 * K-AIBA Platform - 정책 수집 파이프라인 정밀 분석
 * 문제점 파악 및 개선방안 제시
 */

require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\Core\Database;

$db = new Database();

echo "===================================================================\n";
echo "정책 수집 파이프라인 정밀 분석\n";
echo "===================================================================\n\n";

// 1. 전체 수집 현황
$stats = $db->execute("
    SELECT 
        COUNT(*) as total,
        COUNT(DISTINCT source_id) as sources,
        SUM(CASE WHEN status = 'approved' THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN status = 'rejected' THEN 1 ELSE 0 END) as rejected,
        SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
        SUM(CASE WHEN status = 'analyzed' THEN 1 ELSE 0 END) as analyzed,
        SUM(CASE WHEN status = 'duplicate' THEN 1 ELSE 0 END) as duplicate
    FROM policy_raw_data
")[0];

echo "1. 전체 수집 현황\n";
echo "   총 수집: {$stats['total']}개\n";
echo "   활성 소스: {$stats['sources']}개\n";
$approveRate = $stats['total'] > 0 ? round($stats['approved']/$stats['total']*100, 1) : 0;
$rejectRate = $stats['total'] > 0 ? round($stats['rejected']/$stats['total']*100, 1) : 0;
$pendingRate = $stats['total'] > 0 ? round($stats['pending']/$stats['total']*100, 1) : 0;
$analyzedRate = $stats['total'] > 0 ? round($stats['analyzed']/$stats['total']*100, 1) : 0;
$duplicateRate = $stats['total'] > 0 ? round($stats['duplicate']/$stats['total']*100, 1) : 0;

echo "   승인: {$stats['approved']}개 ({$approveRate}%)\n";
echo "   거절: {$stats['rejected']}개 ({$rejectRate}%)\n";
echo "   대기: {$stats['pending']}개 ({$pendingRate}%)\n";
echo "   분석됨: {$stats['analyzed']}개 ({$analyzedRate}%)\n";
echo "   중복: {$stats['duplicate']}개 ({$duplicateRate}%)\n\n";

// 2. 제목 현황 분석
$titleStats = $db->execute("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN title IS NOT NULL AND title != '' THEN 1 ELSE 0 END) as has_title,
        SUM(CASE WHEN title IS NULL OR title = '' THEN 1 ELSE 0 END) as no_title,
        AVG(CASE WHEN title IS NOT NULL AND title != '' THEN LENGTH(title) ELSE NULL END) as avg_title_length
    FROM policy_raw_data
")[0];

echo "2. 제목 수집 현황 ❌ 심각한 문제\n";
$hasTitleRate = $titleStats['total'] > 0 ? round($titleStats['has_title']/$titleStats['total']*100, 1) : 0;
$noTitleRate = $titleStats['total'] > 0 ? round($titleStats['no_title']/$titleStats['total']*100, 1) : 0;
echo "   제목 있음: {$titleStats['has_title']}개 ({$hasTitleRate}%)\n";
echo "   제목 없음: {$titleStats['no_title']}개 ({$noTitleRate}%) ⚠️ 큰 문제!\n";
echo "   평균 제목 길이: " . round($titleStats['avg_title_length'] ?? 0, 1) . "자\n\n";

// 3. HTML 크기 분석
$htmlStats = $db->execute("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN html IS NOT NULL AND html != '' THEN 1 ELSE 0 END) as has_html,
        AVG(CASE WHEN html IS NOT NULL THEN LENGTH(html) ELSE NULL END) as avg_html_size,
        MIN(CASE WHEN html IS NOT NULL THEN LENGTH(html) ELSE NULL END) as min_html_size,
        MAX(CASE WHEN html IS NOT NULL THEN LENGTH(html) ELSE NULL END) as max_html_size
    FROM policy_raw_data
")[0];

echo "3. HTML 수집 현황\n";
$hasHtmlRate = $htmlStats['total'] > 0 ? round($htmlStats['has_html']/$htmlStats['total']*100, 1) : 0;
echo "   HTML 있음: {$htmlStats['has_html']}개 ({$hasHtmlRate}%)\n";
echo "   평균 크기: " . round(($htmlStats['avg_html_size'] ?? 0)/1024, 1) . "KB\n";
echo "   최소: " . round(($htmlStats['min_html_size'] ?? 0)/1024, 1) . "KB\n";
echo "   최대: " . round(($htmlStats['max_html_size'] ?? 0)/1024, 1) . "KB\n\n";

// 4. Content 크기 분석
$contentStats = $db->execute("
    SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN content IS NOT NULL AND content != '' THEN 1 ELSE 0 END) as has_content,
        AVG(CASE WHEN content IS NOT NULL THEN LENGTH(content) ELSE NULL END) as avg_content_size,
        MIN(CASE WHEN content IS NOT NULL THEN LENGTH(content) ELSE NULL END) as min_content_size,
        MAX(CASE WHEN content IS NOT NULL THEN LENGTH(content) ELSE NULL END) as max_content_size
    FROM policy_raw_data
")[0];

echo "4. Content 수집 현황\n";
$hasContentRate = $contentStats['total'] > 0 ? round($contentStats['has_content']/$contentStats['total']*100, 1) : 0;
echo "   Content 있음: {$contentStats['has_content']}개 ({$hasContentRate}%)\n";
echo "   평균 크기: " . round($contentStats['avg_content_size'] ?? 0, 0) . "자\n";
echo "   최소: " . ($contentStats['min_content_size'] ?? 0) . "자\n";
echo "   최대: " . ($contentStats['max_content_size'] ?? 0) . "자\n\n";

// 5. 소스별 수집 현황
echo "5. 소스별 수집 현황 (Top 15)\n";
echo str_repeat("-", 100) . "\n";
$sourceStats = $db->execute("
    SELECT 
        ps.id,
        ps.name,
        LEFT(ps.url, 50) as url_short,
        COUNT(prd.id) as total,
        SUM(CASE WHEN prd.title IS NOT NULL AND prd.title != '' THEN 1 ELSE 0 END) as with_title,
        SUM(CASE WHEN prd.status = 'approved' THEN 1 ELSE 0 END) as approved,
        SUM(CASE WHEN prd.status = 'rejected' THEN 1 ELSE 0 END) as rejected,
        SUM(CASE WHEN prd.status = 'pending' THEN 1 ELSE 0 END) as pending
    FROM policy_sources ps
    LEFT JOIN policy_raw_data prd ON ps.id = prd.source_id
    WHERE ps.is_active = 1
    GROUP BY ps.id
    ORDER BY total DESC
    LIMIT 15
");

foreach ($sourceStats as $i => $source) {
    $titleRate = $source['total'] > 0 ? round($source['with_title']/$source['total']*100, 1) : 0;
    $approveRate = $source['total'] > 0 ? round($source['approved']/$source['total']*100, 1) : 0;
    
    echo sprintf("%2d. %-30s\n", ($i+1), $source['name']);
    echo sprintf("    수집: %3d개 | 제목: %3d개 (%5.1f%%) | 승인: %3d개 (%5.1f%%) | 거절: %3d개\n",
        $source['total'],
        $source['with_title'],
        $titleRate,
        $source['approved'],
        $approveRate,
        $source['rejected']
    );
    
    if ($titleRate < 10) {
        echo "    ⚠️ 제목 추출률 극히 낮음!\n";
    }
    echo "\n";
}

// 6. 샘플 데이터 분석 (제목 없는 정책)
echo "\n6. 제목 없는 정책 샘플 분석\n";
echo str_repeat("-", 100) . "\n";
$samples = $db->execute("
    SELECT 
        prd.id,
        ps.name as source_name,
        prd.original_url,
        LENGTH(prd.html) as html_size,
        LENGTH(prd.content) as content_size,
        LEFT(prd.content, 100) as content_preview
    FROM policy_raw_data prd
    JOIN policy_sources ps ON prd.source_id = ps.id
    WHERE (prd.title IS NULL OR prd.title = '')
    AND prd.html IS NOT NULL
    ORDER BY prd.collected_at DESC
    LIMIT 5
");

foreach ($samples as $i => $sample) {
    echo ($i+1) . ". ID: {$sample['id']} - {$sample['source_name']}\n";
    echo "   URL: {$sample['original_url']}\n";
    echo "   HTML 크기: " . round($sample['html_size']/1024, 1) . "KB\n";
    echo "   Content 크기: {$sample['content_size']}자\n";
    echo "   Content 미리보기: " . trim($sample['content_preview']) . "...\n\n";
}

// 7. 거절 사유 분석
echo "\n7. AI 분석 결과 (거절 사유)\n";
echo str_repeat("-", 100) . "\n";
$rejectReasons = $db->execute("
    SELECT 
        par.is_genuine,
        par.relevance_score,
        COUNT(*) as count,
        GROUP_CONCAT(DISTINCT prd.id ORDER BY prd.id DESC LIMIT 3) as sample_ids
    FROM policy_raw_data prd
    LEFT JOIN policy_analysis_results par ON prd.id = par.policy_id
    WHERE prd.status = 'rejected'
    GROUP BY par.is_genuine, par.relevance_score
    ORDER BY count DESC
    LIMIT 10
");

foreach ($rejectReasons as $i => $reason) {
    $genuine = $reason['is_genuine'] === null ? 'NULL' : ($reason['is_genuine'] ? 'Yes' : 'No');
    $score = $reason['relevance_score'] ?? 'NULL';
    echo ($i+1) . ". 진위: {$genuine} | 관련성: {$score} | 개수: {$reason['count']}개\n";
    echo "   샘플 IDs: {$reason['sample_ids']}\n\n";
}

echo "\n===================================================================\n";
echo "분석 완료\n";
echo "===================================================================\n";
