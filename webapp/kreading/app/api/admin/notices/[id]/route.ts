import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/notices/[id]
export async function GET(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;

    const notices = await query(
      `SELECT n.*, u.name as author_name
       FROM notices n
       LEFT JOIN users u ON n.author_id = u.id
       WHERE n.id = ?`,
      [id]
    ) as any[];

    if (notices.length === 0) {
      return NextResponse.json(
        { error: '공지사항을 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    // 첨부파일 조회
    const attachments = await query(
      'SELECT * FROM notice_attachments WHERE notice_id = ?',
      [id]
    );

    return NextResponse.json({
      success: true,
      data: {
        ...notices[0],
        attachments,
      },
    });
  } catch (error) {
    console.error('Get notice error:', error);
    return NextResponse.json(
      { error: '공지사항 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// PUT /api/admin/notices/[id]
export async function PUT(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;
    const body = await request.json();
    const { title, content, is_pinned, allow_comments } = body;

    const existing = await query(
      'SELECT id FROM notices WHERE id = ?',
      [id]
    ) as any[];

    if (existing.length === 0) {
      return NextResponse.json(
        { error: '공지사항을 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    const updates: string[] = [];
    const values: any[] = [];

    if (title !== undefined) {
      updates.push('title = ?');
      values.push(title);
    }
    if (content !== undefined) {
      updates.push('content = ?');
      values.push(content);
    }
    if (is_pinned !== undefined) {
      updates.push('is_pinned = ?');
      values.push(is_pinned ? 1 : 0);
    }
    if (allow_comments !== undefined) {
      updates.push('allow_comments = ?');
      values.push(allow_comments ? 1 : 0);
    }

    updates.push('updated_at = NOW()');
    values.push(id);

    await query(
      `UPDATE notices SET ${updates.join(', ')} WHERE id = ?`,
      values
    );

    const updatedNotice = await query(
      `SELECT n.*, u.name as author_name
       FROM notices n
       LEFT JOIN users u ON n.author_id = u.id
       WHERE n.id = ?`,
      [id]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: updatedNotice[0],
      message: '공지사항이 수정되었습니다.',
    });
  } catch (error) {
    console.error('Update notice error:', error);
    return NextResponse.json(
      { error: '공지사항 수정 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// DELETE /api/admin/notices/[id]
export async function DELETE(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;

    const existing = await query(
      'SELECT id FROM notices WHERE id = ?',
      [id]
    ) as any[];

    if (existing.length === 0) {
      return NextResponse.json(
        { error: '공지사항을 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    // 첨부파일도 함께 삭제
    await query('DELETE FROM notice_attachments WHERE notice_id = ?', [id]);
    await query('DELETE FROM notices WHERE id = ?', [id]);

    return NextResponse.json({
      success: true,
      message: '공지사항이 삭제되었습니다.',
    });
  } catch (error) {
    console.error('Delete notice error:', error);
    return NextResponse.json(
      { error: '공지사항 삭제 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
