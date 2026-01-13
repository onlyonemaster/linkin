import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// PUT /api/admin/boards/[id] - 게시글 수정
export async function PUT(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;
    const body = await request.json();
    const { title, content, category, status } = body;

    const updates: string[] = [];
    const values: any[] = [];

    if (title) {
      updates.push('title = ?');
      values.push(title);
    }
    if (content !== undefined) {
      updates.push('content = ?');
      values.push(content);
    }
    if (category) {
      updates.push('category = ?');
      values.push(category);
    }
    if (status) {
      updates.push('status = ?');
      values.push(status);
    }

    updates.push('updated_at = NOW()');
    values.push(id);

    await query(
      `UPDATE boards SET ${updates.join(', ')} WHERE id = ?`,
      values
    );

    const updatedBoard = await query(
      `SELECT b.*, u.name as author_name
       FROM boards b
       LEFT JOIN users u ON b.author_id = u.id
       WHERE b.id = ?`,
      [id]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: updatedBoard[0],
      message: '게시글이 수정되었습니다.',
    });
  } catch (error) {
    console.error('Update board error:', error);
    return NextResponse.json(
      { error: '게시글 수정 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// DELETE /api/admin/boards/[id] - 게시글 삭제
export async function DELETE(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;
    await query('DELETE FROM boards WHERE id = ?', [id]);

    return NextResponse.json({
      success: true,
      message: '게시글이 삭제되었습니다.',
    });
  } catch (error) {
    console.error('Delete board error:', error);
    return NextResponse.json(
      { error: '게시글 삭제 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
