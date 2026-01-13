import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/pages/[id] - 특정 페이지 조회
export async function GET(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;

    const pages = await query(
      `SELECT 
        p.*, 
        u.name as author_name
      FROM pages p
      LEFT JOIN users u ON p.author_id = u.id
      WHERE p.id = ?`,
      [id]
    ) as any[];

    if (pages.length === 0) {
      return NextResponse.json(
        { error: '페이지를 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    return NextResponse.json({
      success: true,
      data: pages[0],
    });
  } catch (error) {
    console.error('Get page error:', error);
    return NextResponse.json(
      { error: '페이지 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// PUT /api/admin/pages/[id] - 페이지 수정
export async function PUT(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;
    const body = await request.json();
    const {
      title,
      slug,
      content,
      status,
      meta_title,
      meta_description,
    } = body;

    // 페이지 존재 확인
    const existing = await query(
      'SELECT id FROM pages WHERE id = ?',
      [id]
    ) as any[];

    if (existing.length === 0) {
      return NextResponse.json(
        { error: '페이지를 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    // 슬러그 중복 확인 (자신 제외)
    if (slug) {
      const duplicateSlug = await query(
        'SELECT id FROM pages WHERE slug = ? AND id != ?',
        [slug, id]
      ) as any[];

      if (duplicateSlug.length > 0) {
        return NextResponse.json(
          { error: '이미 사용 중인 URL 슬러그입니다.' },
          { status: 400 }
        );
      }
    }

    // 업데이트할 필드 구성
    const updates: string[] = [];
    const values: any[] = [];

    if (title !== undefined) {
      updates.push('title = ?');
      values.push(title);
    }
    if (slug !== undefined) {
      updates.push('slug = ?');
      values.push(slug);
    }
    if (content !== undefined) {
      updates.push('content = ?');
      values.push(content);
    }
    if (status !== undefined) {
      updates.push('status = ?');
      values.push(status);
      
      // published 상태로 변경 시 published_at 설정
      if (status === 'published') {
        updates.push('published_at = NOW()');
      }
    }
    if (meta_title !== undefined) {
      updates.push('meta_title = ?');
      values.push(meta_title);
    }
    if (meta_description !== undefined) {
      updates.push('meta_description = ?');
      values.push(meta_description);
    }

    updates.push('updated_at = NOW()');
    values.push(id);

    // 페이지 업데이트
    await query(
      `UPDATE pages SET ${updates.join(', ')} WHERE id = ?`,
      values
    );

    // 업데이트된 페이지 조회
    const updatedPage = await query(
      `SELECT 
        p.*, 
        u.name as author_name
      FROM pages p
      LEFT JOIN users u ON p.author_id = u.id
      WHERE p.id = ?`,
      [id]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: updatedPage[0],
      message: '페이지가 수정되었습니다.',
    });
  } catch (error) {
    console.error('Update page error:', error);
    return NextResponse.json(
      { error: '페이지 수정 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// DELETE /api/admin/pages/[id] - 페이지 삭제
export async function DELETE(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;

    // 페이지 존재 확인
    const existing = await query(
      'SELECT id FROM pages WHERE id = ?',
      [id]
    ) as any[];

    if (existing.length === 0) {
      return NextResponse.json(
        { error: '페이지를 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    // 페이지 삭제 (소프트 삭제 권장, 여기서는 실제 삭제)
    await query('DELETE FROM pages WHERE id = ?', [id]);

    return NextResponse.json({
      success: true,
      message: '페이지가 삭제되었습니다.',
    });
  } catch (error) {
    console.error('Delete page error:', error);
    return NextResponse.json(
      { error: '페이지 삭제 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
