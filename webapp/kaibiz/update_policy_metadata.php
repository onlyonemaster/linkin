#!/usr/bin/env php
<?php
/**
 * 정책사업 데이터 핵심 정보 추출 및 업데이트
 * 기존 수집된 HTML에서 핵심 정보를 추출하여 새 컬럼에 저장
 */

require_once __DIR__ . '/config/bootstrap.php';

use App\Services\Core\Database;

$db = new Database();

echo "=== 정책사업 데이터 핵심 정보 추출 ===\n\n";

// 고용노동부 데이터 조회
$policies = $db->table('policy_raw_data')
    ->where('source_id', 7)
    ->get();

echo "조회된 데이터: " . count($policies) . "개\n\n";

$updated = 0;

foreach ($policies as $policy) {
    echo "[{$policy['id']}] {$policy['title']}\n";
    
    $html = $policy['html'];
    $organization = '고용노동부';
    $startDate = null;
    $endDate = null;
    $targetAudience = null;
    $summary = null;
    $supportDetail = null;
    $applicationMethod = null;
    
    // 1. 담당부서 추출
    if (preg_match('/<dt[^>]*>담당부서<\/dt>\s*<dd[^>]*>(.*?)<\/dd>/is', $html, $match)) {
        $org = strip_tags($match[1]);
        $org = trim($org);
        if (!empty($org)) {
            $organization = '고용노동부 ' . $org;
        }
    }
    
    // 2. 날짜 추출 (시작일/종료일)
    if (preg_match('/<dt[^>]*>신청기간<\/dt>\s*<dd[^>]*>(.*?)<\/dd>/is', $html, $match)) {
        $dateText = strip_tags($match[1]);
        $dateText = trim($dateText);
        
        // 예: 2026-01-15 ~ 2026-02-28
        if (preg_match('/(\d{4}[-\.]\d{1,2}[-\.]\d{1,2})\s*~\s*(\d{4}[-\.]\d{1,2}[-\.]\d{1,2})/', $dateText, $dateMatch)) {
            $startDate = str_replace('.', '-', $dateMatch[1]);
            $endDate = str_replace('.', '-', $dateMatch[2]);
        }
    }
    
    // 3. 지원대상 추출
    if (preg_match('/<dt[^>]*>지원대상<\/dt>\s*<dd[^>]*>(.*?)<\/dd>/is', $html, $match)) {
        $targetAudience = strip_tags($match[1]);
        $targetAudience = preg_replace('/\s+/', ' ', $targetAudience);
        $targetAudience = trim($targetAudience);
    }
    
    // 4. 요약 생성 (본문 처음 200자)
    $contentText = strip_tags($html);
    $contentText = preg_replace('/\s+/', ' ', $contentText);
    $contentText = trim($contentText);
    
    // 제목, 담당부서 등 메타 정보 제거
    $contentText = str_replace($policy['title'], '', $contentText);
    $contentText = str_replace('고용노동부', '', $contentText);
    $contentText = preg_replace('/담당부서.*?조회수/s', '', $contentText);
    $contentText = trim($contentText);
    
    $summary = mb_substr($contentText, 0, 200);
    
    // 5. 지원내용 추출
    if (preg_match('/<dt[^>]*>지원내용<\/dt>\s*<dd[^>]*>(.*?)<\/dd>/is', $html, $match)) {
        $supportDetail = strip_tags($match[1]);
        $supportDetail = preg_replace('/\s+/', ' ', $supportDetail);
        $supportDetail = trim($supportDetail);
    }
    
    // 6. 신청방법 추출
    if (preg_match('/<dt[^>]*>신청방법<\/dt>\s*<dd[^>]*>(.*?)<\/dd>/is', $html, $match)) {
        $applicationMethod = strip_tags($match[1]);
        $applicationMethod = preg_replace('/\s+/', ' ', $applicationMethod);
        $applicationMethod = trim($applicationMethod);
    }
    
    // 업데이트
    try {
        $db->table('policy_raw_data')
            ->where('id', $policy['id'])
            ->update([
                'organization' => $organization,
                'start_date' => $startDate,
                'end_date' => $endDate,
                'target_audience' => $targetAudience,
                'summary' => $summary,
                'support_detail' => $supportDetail,
                'application_method' => $applicationMethod,
            ]);
        
        echo "  ✓ 업데이트 완료\n";
        echo "    담당: $organization\n";
        if ($startDate && $endDate) {
            echo "    기간: $startDate ~ $endDate\n";
        }
        if ($targetAudience) {
            echo "    대상: " . mb_substr($targetAudience, 0, 50) . "...\n";
        }
        echo "\n";
        
        $updated++;
        
    } catch (Exception $e) {
        echo "  ✗ 업데이트 실패: " . $e->getMessage() . "\n\n";
    }
}

echo "\n=== 처리 완료 ===\n";
echo "총 처리: " . count($policies) . "개\n";
echo "업데이트 성공: {$updated}개\n";
