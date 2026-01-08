<?php
/**
 * 페이지 전체 저장 API
 * POST /api/save-page.php
 * 
 * 요청 데이터:
 * - page_key: 페이지 식별자
 * - page_html: 완전한 HTML 콘텐츠
 * - edited_by: 편집자 정보 (선택사항)
 */

require_once __DIR__ . '/config.php';

// POST 요청 확인
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('METHOD_NOT_ALLOWED', 'POST 요청만 허용됩니다', 405);
}

// JSON 데이터 파싱
$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    sendError('INVALID_JSON', 'JSON 형식의 요청 본문이 필요합니다', 400);
}

// 필수 파라미터 검증
$pageKey = $input['page_key'] ?? null;
$pageHtml = $input['page_html'] ?? null;
$editedBy = $input['edited_by'] ?? 'web-editor';

if (!$pageKey || !$pageHtml) {
    sendError('VALIDATION_ERROR', '필수 파라미터가 누락되었습니다', 400, [
        ['field' => 'page_key', 'message' => 'page_key가 필요합니다'],
        ['field' => 'page_html', 'message' => 'page_html이 필요합니다']
    ]);
}

// HTML 유효성 검사 (기본 검증)
if (strlen($pageHtml) < 100) {
    sendError('VALIDATION_ERROR', 'HTML 콘텐츠가 너무 짧습니다', 400);
}

try {
    // 기존 페이지 확인
    $stmt = $pdo->prepare('SELECT id, version FROM landing_pages WHERE page_key = ? LIMIT 1');
    $stmt->execute([$pageKey]);
    $existing = $stmt->fetch();

    if ($existing) {
        // 업데이트
        $newVersion = $existing['version'] + 1;
        $checksum = md5($pageHtml);
        
        $stmt = $pdo->prepare(
            'UPDATE landing_pages
             SET page_html = ?, version = ?, updated_at = NOW(), last_edited_by = ?, editor_ip = ?, checksum = ?
             WHERE page_key = ?'
        );
        $stmt->execute([
            $pageHtml,
            $newVersion,
            $editedBy,
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            $checksum,
            $pageKey
        ]);

        // 편집 이력 기록
        logEdit($pdo, $existing['id'], null, 'update', 'page_html', null, 'page_html_updated', $editedBy);

        sendResponse(true, 'SAVE_SUCCESS', '페이지가 업데이트되었습니다', [
            'page_id' => $existing['id'],
            'version' => $newVersion,
            'updated_at' => date('Y-m-d H:i:s'),
            'checksum' => $checksum
        ]);
    } else {
        // 새로 생성
        $pageId = generateUUID();
        $checksum = md5($pageHtml);
        
        $stmt = $pdo->prepare(
            'INSERT INTO landing_pages (id, page_key, page_html, version, created_at, updated_at, last_edited_by, editor_ip, checksum)
             VALUES (?, ?, ?, 1, NOW(), NOW(), ?, ?, ?)'
        );
        $stmt->execute([
            $pageId,
            $pageKey,
            $pageHtml,
            $editedBy,
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1',
            $checksum
        ]);

        logEdit($pdo, $pageId, null, 'create', 'page_html', null, 'page_created', $editedBy);

        sendResponse(true, 'CREATE_SUCCESS', '새로운 페이지가 생성되었습니다', [
            'page_id' => $pageId,
            'page_key' => $pageKey,
            'version' => 1,
            'created_at' => date('Y-m-d H:i:s'),
            'checksum' => $checksum
        ], 201);
    }
} catch (Exception $e) {
    error_log('save-page.php 오류: ' . $e->getMessage());
    sendError('SAVE_ERROR', '페이지 저장 중 오류가 발생했습니다', 500);
}
?>
