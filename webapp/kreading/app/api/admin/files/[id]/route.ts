import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// DELETE /api/admin/files/[id] - 파일 삭제
export async function DELETE(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;
    await query('DELETE FROM files WHERE id = ?', [id]);

    return NextResponse.json({
      success: true,
      message: '파일이 삭제되었습니다.',
    });
  } catch (error) {
    console.error('Delete file error:', error);
    return NextResponse.json(
      { error: '파일 삭제 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
