import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';
import bcrypt from 'bcryptjs';

// GET /api/admin/users - 사용자 목록 조회
export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url);
    const role = searchParams.get('role');
    const status = searchParams.get('status');
    const search = searchParams.get('search');

    let whereClause = 'WHERE 1=1';
    const params: any[] = [];

    if (role) {
      whereClause += ' AND u.role = ?';
      params.push(role);
    }

    if (status) {
      const isActive = status === 'active' ? 1 : 0;
      whereClause += ' AND u.is_active = ?';
      params.push(isActive);
    }

    if (search) {
      whereClause += ' AND (u.name LIKE ? OR u.email LIKE ?)';
      params.push(`%${search}%`, `%${search}%`);
    }

    // 사용자 목록 조회
    const users = await query(
      `SELECT 
        u.id, u.email, u.name, u.role, u.is_active,
        u.last_login, u.created_at
      FROM users u
      ${whereClause}
      ORDER BY u.created_at DESC`,
      params
    );

    // 역할별 통계
    const stats = await query(
      `SELECT 
        COUNT(*) as total,
        SUM(CASE WHEN role = 'super_admin' THEN 1 ELSE 0 END) as super_admin_count,
        SUM(CASE WHEN role = 'admin' THEN 1 ELSE 0 END) as admin_count,
        SUM(CASE WHEN role = 'editor' THEN 1 ELSE 0 END) as editor_count,
        SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count
      FROM users`
    ) as any[];

    return NextResponse.json({
      success: true,
      data: users,
      stats: stats[0],
    });
  } catch (error) {
    console.error('Get users error:', error);
    return NextResponse.json(
      { error: '사용자 목록 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// POST /api/admin/users - 새 사용자 생성
export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const { email, password, name, role = 'viewer' } = body;

    if (!email || !password || !name) {
      return NextResponse.json(
        { error: '이메일, 비밀번호, 이름은 필수입니다.' },
        { status: 400 }
      );
    }

    // 이메일 중복 확인
    const existing = await query(
      'SELECT id FROM users WHERE email = ?',
      [email]
    ) as any[];

    if (existing.length > 0) {
      return NextResponse.json(
        { error: '이미 사용 중인 이메일입니다.' },
        { status: 400 }
      );
    }

    // 비밀번호 해싱
    const hashedPassword = await bcrypt.hash(password, 10);

    // 사용자 생성
    const result = await query(
      `INSERT INTO users (email, password, name, role, is_active, created_at)
       VALUES (?, ?, ?, ?, 1, NOW())`,
      [email, hashedPassword, name, role]
    ) as any;

    return NextResponse.json({
      success: true,
      data: { id: result.insertId, email, name, role },
      message: '사용자가 생성되었습니다.',
    }, { status: 201 });
  } catch (error) {
    console.error('Create user error:', error);
    return NextResponse.json(
      { error: '사용자 생성 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
