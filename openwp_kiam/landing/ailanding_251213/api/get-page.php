<?php
/**
 * 페이지 조회 API
 * GET /api/get-page.php?page_key=ai_coding_landing_v5.6&include=content,history
 * 
 * 파라미터:
 * - page_key: 페이지 식별자 (필수)
 * - include: 포함할 정보 (content, history, sections) (선택사항)
 */

require_once __DIR__ . '/config.php';

// GET 요청 확인
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendError('METHOD_NOT_ALLOWED', 'GET 요청만 허용됩니다', 405);
}

// 파라미터 가져오기
$pageKey = $_GET['page_key'] ?? null;
$include = explode(',', $_GET['include'] ?? '');

if (!$pageKey) {
    sendError('VALIDATION_ERROR', 'page_key 파라미터가 필요합니다', 400);
}

try {
    // 페이지 정보 조회
    $stmt = $pdo->prepare(
        'SELECT id, page_key, page_title, page_html, version, is_published, created_at, updated_at, last_edited_by
         FROM landing_pages
         WHERE page_key = ?
         LIMIT 1'
    );
    $stmt->execute([$pageKey]);
    $page = $stmt->fetch();

    if (!$page) {
        sendError('NOT_FOUND', '해당 페이지를 찾을 수 없습니다', 404);
    }

    $response = [
        'id' => $page['id'],
        'page_key' => $page['page_key'],
        'page_title' => $page['page_title'],
        'page_html' => $page['page_html'],
        'version' => (int)$page['version'],
        'is_published' => (int)$page['is_published'],
        'created_at' => $page['created_at'],
        'updated_at' => $page['updated_at'],
        'last_edited_by' => $page['last_edited_by']
    ];

    // 추가 정보 포함
    if (in_array('sections', $include)) {
        $stmt = $pdo->prepare(
            'SELECT id, section_key, content_type, display_order, is_active
             FROM landing_content
             WHERE page_id = ?
             ORDER BY display_order'
        );
        $stmt->execute([$page['id']]);
        $response['sections'] = $stmt->fetchAll();
    }

    if (in_array('history', $include)) {
        $stmt = $pdo->prepare(
            'SELECT id, change_type, field_name, edited_by, edited_at
             FROM landing_edits
             WHERE page_id = ?
             ORDER BY edited_at DESC
             LIMIT 20'
        );
        $stmt->execute([$page['id']]);
        $response['history'] = $stmt->fetchAll();
    }

    if (in_array('images', $include)) {
        $stmt = $pdo->prepare(
            'SELECT id, filename, filepath, file_type, file_size, width, height, created_at
             FROM landing_files
             WHERE page_id = ?
             ORDER BY created_at DESC'
        );
        $stmt->execute([$page['id']]);
        $response['images'] = $stmt->fetchAll();
    }

    sendResponse(true, 'GET_SUCCESS', '페이지 조회 성공', $response);
} catch (Exception $e) {
    error_log('get-page.php 오류: ' . $e->getMessage());
    sendError('GET_ERROR', '페이지 조회 중 오류가 발생했습니다', 500);
}
?>
