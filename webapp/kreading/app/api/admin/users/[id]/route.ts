import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';
import bcrypt from 'bcryptjs';

// PUT /api/admin/users/[id] - 사용자 수정
export async function PUT(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;
    const body = await request.json();
    const { email, name, role, is_active, password } = body;

    // 사용자 존재 확인
    const existing = await query(
      'SELECT id FROM users WHERE id = ?',
      [id]
    ) as any[];

    if (existing.length === 0) {
      return NextResponse.json(
        { error: '사용자를 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    // 업데이트 쿼리 구성
    const updates: string[] = [];
    const values: any[] = [];

    if (email) {
      updates.push('email = ?');
      values.push(email);
    }
    if (name) {
      updates.push('name = ?');
      values.push(name);
    }
    if (role) {
      updates.push('role = ?');
      values.push(role);
    }
    if (is_active !== undefined) {
      updates.push('is_active = ?');
      values.push(is_active ? 1 : 0);
    }
    if (password) {
      const hashedPassword = await bcrypt.hash(password, 10);
      updates.push('password = ?');
      values.push(hashedPassword);
    }

    if (updates.length === 0) {
      return NextResponse.json(
        { error: '업데이트할 내용이 없습니다.' },
        { status: 400 }
      );
    }

    values.push(id);

    await query(
      `UPDATE users SET ${updates.join(', ')} WHERE id = ?`,
      values
    );

    // 수정된 사용자 정보 조회
    const updatedUser = await query(
      'SELECT id, email, name, role, is_active, last_login, created_at FROM users WHERE id = ?',
      [id]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: updatedUser[0],
      message: '사용자 정보가 수정되었습니다.',
    });
  } catch (error) {
    console.error('Update user error:', error);
    return NextResponse.json(
      { error: '사용자 수정 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// DELETE /api/admin/users/[id] - 사용자 삭제
export async function DELETE(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;

    // super_admin 삭제 방지
    const user = await query(
      'SELECT role FROM users WHERE id = ?',
      [id]
    ) as any[];

    if (user.length === 0) {
      return NextResponse.json(
        { error: '사용자를 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    if (user[0].role === 'super_admin') {
      return NextResponse.json(
        { error: '최고 관리자는 삭제할 수 없습니다.' },
        { status: 403 }
      );
    }

    await query('DELETE FROM users WHERE id = ?', [id]);

    return NextResponse.json({
      success: true,
      message: '사용자가 삭제되었습니다.',
    });
  } catch (error) {
    console.error('Delete user error:', error);
    return NextResponse.json(
      { error: '사용자 삭제 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
