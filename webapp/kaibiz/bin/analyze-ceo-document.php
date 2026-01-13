#!/usr/bin/env php
<?php
/**
 * CEO 문서 AI 분석 워커
 * 
 * 사용법: php analyze-ceo-document.php {document_id}
 * 
 * @author 아리 (AI Developer)
 * @date 2026-01-04
 * @version 1.0
 */

// 부트스트랩 로드
require_once __DIR__ . '/../config/bootstrap.php';

use App\Services\Core\Database;
use App\Services\AI\DeepSeekService;

// CLI 전용
if (php_sapi_name() !== 'cli') {
    die('This script can only be run from the command line.');
}

// Document ID 확인
$documentId = $argv[1] ?? null;

if (!$documentId) {
    die("Usage: php analyze-ceo-document.php {document_id}\n");
}

echo "🚀 CEO 문서 분석 시작: Document ID = $documentId\n";

try {
    $db = Database::getInstance()->getConnection();
    $deepseek = new DeepSeekService();
    
    // 문서 정보 조회
    $stmt = $db->prepare("SELECT * FROM ceo_documents WHERE id = ?");
    $stmt->execute([$documentId]);
    $document = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$document) {
        throw new Exception("Document not found: $documentId");
    }
    
    echo "📄 파일: {$document['file_name']}\n";
    echo "📁 경로: {$document['file_path']}\n";
    
    // 상태 업데이트: PROCESSING
    $updateStmt = $db->prepare("UPDATE ceo_documents SET analysis_status = 'PROCESSING' WHERE id = ?");
    $updateStmt->execute([$documentId]);
    
    $startTime = microtime(true);
    
    // Step 1: 텍스트 추출
    echo "\n🔍 Step 1: 텍스트 추출 중...\n";
    $extractedText = extractTextFromFile($document['file_path'], $document['mime_type']);
    
    if (empty($extractedText)) {
        throw new Exception("텍스트 추출 실패");
    }
    
    echo "✅ 추출된 텍스트 길이: " . strlen($extractedText) . " bytes\n";
    
    // Step 2: AI 분석
    echo "\n🤖 Step 2: AI 분석 중...\n";
    $analysisResult = analyzeBusinessDocumentWithAI($deepseek, $extractedText, $document['document_type']);
    
    if (!$analysisResult['success']) {
        throw new Exception("AI 분석 실패: " . $analysisResult['error']);
    }
    
    echo "✅ AI 분석 완료\n";
    echo "   - 신뢰도: {$analysisResult['confidence_score']}%\n";
    
    // Step 3: 결과 저장
    echo "\n💾 Step 3: 결과 저장 중...\n";
    $processingTime = round((microtime(true) - $startTime), 2);
    
    $updateStmt = $db->prepare("
        UPDATE ceo_documents 
        SET 
            analysis_status = 'COMPLETED',
            extracted_text = ?,
            ai_summary = ?,
            extracted_info = ?,
            confidence_score = ?,
            processing_time = ?,
            ai_model_version = ?,
            analyzed_at = NOW()
        WHERE id = ?
    ");
    
    $updateStmt->execute([
        $extractedText,
        $analysisResult['summary'],
        json_encode($analysisResult['extracted_info'], JSON_UNESCAPED_UNICODE),
        $analysisResult['confidence_score'],
        $processingTime,
        $analysisResult['model_version'],
        $documentId
    ]);
    
    echo "✅ 결과 저장 완료\n";
    echo "⏱️  처리 시간: {$processingTime}초\n";
    
    // Step 4: CEO 프로필 업데이트
    echo "\n👤 Step 4: CEO 프로필 업데이트 중...\n";
    updateCEOProfileFromDocument($db, $document['ceo_member_id'], $analysisResult['extracted_info']);
    echo "✅ 프로필 업데이트 완료\n";
    
    echo "\n🎉 모든 작업 완료!\n";
    
} catch (Exception $e) {
    // 실패 처리
    echo "\n❌ 오류 발생: " . $e->getMessage() . "\n";
    
    if (isset($db) && isset($documentId)) {
        $failStmt = $db->prepare("UPDATE ceo_documents SET analysis_status = 'FAILED' WHERE id = ?");
        $failStmt->execute([$documentId]);
    }
    
    exit(1);
}

// ============================================
// 헬퍼 함수
// ============================================

/**
 * 파일에서 텍스트 추출
 */
function extractTextFromFile($filePath, $mimeType)
{
    $fullPath = __DIR__ . '/../public' . $filePath;
    
    if (!file_exists($fullPath)) {
        throw new Exception("파일이 존재하지 않습니다: $fullPath");
    }
    
    switch ($mimeType) {
        case 'application/pdf':
            return extractTextFromPDF($fullPath);
        
        case 'application/vnd.openxmlformats-officedocument.wordprocessingml.document':
        case 'application/msword':
            return extractTextFromDOCX($fullPath);
        
        case 'application/vnd.ms-powerpoint':
        case 'application/vnd.openxmlformats-officedocument.presentationml.presentation':
            return extractTextFromPPTX($fullPath);
        
        case 'application/x-hwp':
        case 'application/haansofthwp':
            return extractTextFromHWP($fullPath);
        
        default:
            // 기본: 텍스트로 읽기 시도
            return file_get_contents($fullPath);
    }
}

/**
 * PDF 텍스트 추출
 */
function extractTextFromPDF($filePath)
{
    // pdftotext 사용 (Poppler utils)
    $command = "pdftotext " . escapeshellarg($filePath) . " -";
    $output = shell_exec($command);
    
    if ($output) {
        return $output;
    }
    
    // 실패 시 기본 방법
    return "PDF 텍스트 추출 실패 - OCR 필요";
}

/**
 * DOCX 텍스트 추출
 */
function extractTextFromDOCX($filePath)
{
    // docx2txt 사용 또는 ZIP 압축 해제
    $zip = new ZipArchive();
    
    if ($zip->open($filePath) === true) {
        $xml = $zip->getFromName('word/document.xml');
        $zip->close();
        
        if ($xml) {
            // XML 파싱하여 텍스트 추출
            $xml = preg_replace('/<[^>]+>/', ' ', $xml);
            $xml = html_entity_decode($xml, ENT_QUOTES, 'UTF-8');
            return trim($xml);
        }
    }
    
    return "DOCX 텍스트 추출 실패";
}

/**
 * PPTX 텍스트 추출
 */
function extractTextFromPPTX($filePath)
{
    $zip = new ZipArchive();
    $text = '';
    
    if ($zip->open($filePath) === true) {
        $slideCount = 0;
        
        // 슬라이드 파일 찾기
        for ($i = 1; $i <= 100; $i++) {
            $slideXml = $zip->getFromName("ppt/slides/slide{$i}.xml");
            if ($slideXml === false) break;
            
            $slideCount++;
            $slideText = preg_replace('/<[^>]+>/', ' ', $slideXml);
            $slideText = html_entity_decode($slideText, ENT_QUOTES, 'UTF-8');
            $text .= "\n\n--- Slide $i ---\n" . $slideText;
        }
        
        $zip->close();
    }
    
    return $text ?: "PPTX 텍스트 추출 실패";
}

/**
 * HWP 텍스트 추출
 */
function extractTextFromHWP($filePath)
{
    // HWP는 복잡한 포맷이므로 외부 도구 필요
    // hwp2txt 또는 libreoffice 사용
    $command = "libreoffice --headless --convert-to txt --outdir /tmp " . escapeshellarg($filePath) . " 2>&1";
    shell_exec($command);
    
    $txtFile = '/tmp/' . basename($filePath, '.hwp') . '.txt';
    if (file_exists($txtFile)) {
        $text = file_get_contents($txtFile);
        unlink($txtFile);
        return $text;
    }
    
    return "HWP 텍스트 추출 실패 - 한글 문서는 PDF로 변환 후 업로드 권장";
}

/**
 * AI로 비즈니스 문서 분석
 */
function analyzeBusinessDocumentWithAI($deepseek, $text, $documentType)
{
    // 텍스트가 너무 길면 요약
    if (strlen($text) > 10000) {
        $text = substr($text, 0, 10000) . "\n\n... (중략) ...";
    }
    
    // AI 프롬프트 구성
    $prompt = buildAnalysisPrompt($text, $documentType);
    
    try {
        // DeepSeek API 호출
        $response = $deepseek->chat([
            [
                'role' => 'system',
                'content' => 'You are an expert business analyst specializing in Korean government policy programs and corporate profiling. Always respond in valid JSON format.'
            ],
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ], [
            'temperature' => 0.3,
            'max_tokens' => 2000
        ]);
        
        if (!$response['success']) {
            throw new Exception($response['error']);
        }
        
        // JSON 파싱
        $content = $response['content'];
        
        // JSON 추출 (마크다운 코드 블록 제거)
        if (preg_match('/```json\s*(.*?)\s*```/s', $content, $matches)) {
            $jsonStr = $matches[1];
        } else {
            $jsonStr = $content;
        }
        
        $aiOutput = json_decode($jsonStr, true);
        
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new Exception("JSON 파싱 실패: " . json_last_error_msg());
        }
        
        return [
            'success' => true,
            'summary' => $aiOutput['summary'] ?? '요약 생성 실패',
            'extracted_info' => $aiOutput['extracted_info'] ?? [],
            'confidence_score' => $aiOutput['confidence_score'] ?? 50,
            'model_version' => 'deepseek-chat'
        ];
        
    } catch (Exception $e) {
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}

/**
 * AI 분석 프롬프트 생성
 */
function buildAnalysisPrompt($text, $documentType)
{
    $prompt = "다음은 CEO가 업로드한 비즈니스 문서입니다. 문서 유형: $documentType\n\n";
    $prompt .= "문서 내용:\n```\n$text\n```\n\n";
    $prompt .= "다음 정보를 JSON 형식으로 추출해주세요:\n\n";
    $prompt .= "```json\n{\n";
    $prompt .= "  \"summary\": \"문서 핵심 요약 (200자 이내)\",\n";
    $prompt .= "  \"confidence_score\": 85,\n";
    $prompt .= "  \"extracted_info\": {\n";
    $prompt .= "    \"company_name\": \"회사명\",\n";
    $prompt .= "    \"industry\": \"산업 분야 (IT/제조/바이오 등)\",\n";
    $prompt .= "    \"company_size\": \"STARTUP/SMALL/MEDIUM/LARGE\",\n";
    $prompt .= "    \"employee_count\": 50,\n";
    $prompt .= "    \"founded_year\": 2020,\n";
    $prompt .= "    \"revenue_range\": \"10억-50억\",\n";
    $prompt .= "    \"keywords\": [\"AI\", \"빅데이터\", \"클라우드\"],\n";
    $prompt .= "    \"interests\": [\"R&D 지원\", \"수출 지원\", \"인력 양성\"],\n";
    $prompt .= "    \"challenges\": [\"자금 조달\", \"우수 인력 확보\", \"해외 마케팅\"],\n";
    $prompt .= "    \"technologies\": [\"머신러닝\", \"자연어처리\"],\n";
    $prompt .= "    \"business_goals\": [\"해외 시장 진출\", \"Series A 투자 유치\"],\n";
    $prompt .= "    \"budget_range\": \"1억-5억\",\n";
    $prompt .= "    \"ai_readiness_level\": 65\n";
    $prompt .= "  }\n";
    $prompt .= "}\n```\n\n";
    $prompt .= "**주의사항:**\n";
    $prompt .= "- 정확하지 않은 정보는 null로 표시\n";
    $prompt .= "- 한국어 문서이므로 맥락을 정확히 파악\n";
    $prompt .= "- 정책사업 관련 키워드를 우선 추출\n";
    $prompt .= "- 반드시 유효한 JSON 형식으로만 응답\n";
    
    return $prompt;
}

/**
 * CEO 프로필 업데이트
 */
function updateCEOProfileFromDocument($db, $ceoMemberId, $extractedInfo)
{
    // 기존 CEO 프로필 조회
    $stmt = $db->prepare("SELECT * FROM ceo_club_members WHERE id = ?");
    $stmt->execute([$ceoMemberId]);
    $ceo = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$ceo) {
        throw new Exception("CEO 회원을 찾을 수 없습니다: $ceoMemberId");
    }
    
    // 정보 병합 (새 정보 우선, 없으면 기존 유지)
    $updateData = [
        'company_name' => $extractedInfo['company_name'] ?? $ceo['company_name'],
        'industry' => $extractedInfo['industry'] ?? $ceo['industry'],
        'company_size' => $extractedInfo['company_size'] ?? $ceo['company_size'],
        'employee_count' => $extractedInfo['employee_count'] ?? $ceo['employee_count'],
        'founded_year' => $extractedInfo['founded_year'] ?? $ceo['founded_year'],
        'revenue_range' => $extractedInfo['revenue_range'] ?? $ceo['revenue_range'],
        'ai_readiness_level' => $extractedInfo['ai_readiness_level'] ?? $ceo['ai_readiness_level']
    ];
    
    // 관심사/과제는 배열 병합
    $mainChallenges = array_unique(array_merge(
        json_decode($ceo['main_challenges'] ?? '[]', true),
        $extractedInfo['challenges'] ?? []
    ));
    
    $businessGoals = array_unique(array_merge(
        json_decode($ceo['business_goals'] ?? '[]', true),
        $extractedInfo['business_goals'] ?? []
    ));
    
    // 업데이트
    $updateStmt = $db->prepare("
        UPDATE ceo_club_members 
        SET 
            company_name = ?,
            industry = ?,
            company_size = ?,
            employee_count = ?,
            founded_year = ?,
            revenue_range = ?,
            ai_readiness_level = ?,
            main_challenges = ?,
            business_goals = ?,
            total_documents_uploaded = total_documents_uploaded + 1,
            last_document_analysis = NOW()
        WHERE id = ?
    ");
    
    $updateStmt->execute([
        $updateData['company_name'],
        $updateData['industry'],
        $updateData['company_size'],
        $updateData['employee_count'],
        $updateData['founded_year'],
        $updateData['revenue_range'],
        $updateData['ai_readiness_level'],
        json_encode($mainChallenges, JSON_UNESCAPED_UNICODE),
        json_encode($businessGoals, JSON_UNESCAPED_UNICODE),
        $ceoMemberId
    ]);
}
