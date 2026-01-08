<?php
/**
 * 섹션별 저장 API
 * POST /api/save-section.php
 * 
 * 요청 데이터:
 * - page_key: 페이지 식별자
 * - section_key: 섹션 식별자
 * - content: 섹션 콘텐츠
 * - edited_by: 편집자 (선택사항)
 */

require_once __DIR__ . '/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendError('METHOD_NOT_ALLOWED', 'POST 요청만 허용됩니다', 405);
}

$input = json_decode(file_get_contents('php://input'), true);

if (!$input) {
    sendError('INVALID_JSON', 'JSON 형식의 요청 본문이 필요합니다', 400);
}

$pageKey = $input['page_key'] ?? null;
$sectionKey = $input['section_key'] ?? null;
$content = $input['content'] ?? null;
$editedBy = $input['edited_by'] ?? 'web-editor';

// 파라미터 검증
if (!$pageKey || !$sectionKey || $content === null) {
    sendError('VALIDATION_ERROR', '필수 파라미터가 누락되었습니다', 400, [
        ['field' => 'page_key', 'message' => 'page_key가 필요합니다'],
        ['field' => 'section_key', 'message' => 'section_key가 필요합니다'],
        ['field' => 'content', 'message' => 'content가 필요합니다']
    ]);
}

try {
    // 페이지 확인
    $stmt = $pdo->prepare('SELECT id FROM landing_pages WHERE page_key = ? LIMIT 1');
    $stmt->execute([$pageKey]);
    $page = $stmt->fetch();

    if (!$page) {
        sendError('NOT_FOUND', '해당 페이지를 찾을 수 없습니다', 404);
    }

    $pageId = $page['id'];

    // 섹션 확인 및 업데이트
    $stmt = $pdo->prepare(
        'SELECT id, content_data FROM landing_content
         WHERE page_id = ? AND section_key = ?
         LIMIT 1'
    );
    $stmt->execute([$pageId, $sectionKey]);
    $section = $stmt->fetch();

    if ($section) {
        // 기존 콘텐츠 저장
        $oldContent = $section['content_data'] ?? '';
        
        // 업데이트
        $contentJson = is_array($content) ? json_encode($content) : json_encode(['html' => $content]);
        
        $stmt = $pdo->prepare(
            'UPDATE landing_content
             SET content_data = ?, updated_at = NOW()
             WHERE id = ?'
        );
        $stmt->execute([$contentJson, $section['id']]);

        // 편집 이력 기록
        logEdit($pdo, $pageId, $sectionKey, 'update', 'content', $oldContent, $contentJson, $editedBy);

        sendResponse(true, 'UPDATE_SUCCESS', '섹션이 업데이트되었습니다', [
            'page_id' => $pageId,
            'section_key' => $sectionKey,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    } else {
        // 새로운 섹션 생성
        $sectionId = generateUUID();
        $contentJson = is_array($content) ? json_encode($content) : json_encode(['html' => $content]);
        
        $stmt = $pdo->prepare(
            'INSERT INTO landing_content (id, page_id, section_key, content_type, content_data, is_active, created_at, updated_at)
             VALUES (?, ?, ?, ?, ?, 1, NOW(), NOW())'
        );
        $stmt->execute([
            $sectionId,
            $pageId,
            $sectionKey,
            'text',
            $contentJson
        ]);

        logEdit($pdo, $pageId, $sectionKey, 'create', 'content', null, $contentJson, $editedBy);

        sendResponse(true, 'CREATE_SUCCESS', '새로운 섹션이 생성되었습니다', [
            'section_id' => $sectionId,
            'page_id' => $pageId,
            'section_key' => $sectionKey,
            'created_at' => date('Y-m-d H:i:s')
        ], 201);
    }
} catch (Exception $e) {
    error_log('save-section.php 오류: ' . $e->getMessage());
    sendError('SAVE_ERROR', '섹션 저장 중 오류가 발생했습니다', 500);
}
?>
