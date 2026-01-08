import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/notices - 공지사항 목록 조회
export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url);
    const search = searchParams.get('search');
    const is_pinned = searchParams.get('is_pinned');
    const page = parseInt(searchParams.get('page') || '1');
    const limit = parseInt(searchParams.get('limit') || '10');
    const offset = (page - 1) * limit;

    let whereClause = 'WHERE 1=1';
    const params: any[] = [];

    if (is_pinned) {
      whereClause += ' AND n.is_pinned = ?';
      params.push(is_pinned === 'true' ? 1 : 0);
    }

    if (search) {
      whereClause += ' AND (n.title LIKE ? OR n.content LIKE ?)';
      params.push(`%${search}%`, `%${search}%`);
    }

    // 전체 개수 조회
    const countResult = await query(
      `SELECT COUNT(*) as total FROM notices n ${whereClause}`,
      params
    ) as any[];
    const total = countResult[0].total;

    // 공지사항 목록 조회
    const notices = await query(
      `SELECT 
        n.*,
        u.name as author_name,
        (SELECT COUNT(*) FROM notice_attachments WHERE notice_id = n.id) as attachment_count
      FROM notices n
      LEFT JOIN users u ON n.author_id = u.id
      ${whereClause}
      ORDER BY n.is_pinned DESC, n.created_at DESC
      LIMIT ? OFFSET ?`,
      [...params, limit, offset]
    );

    return NextResponse.json({
      success: true,
      data: notices,
      pagination: {
        page,
        limit,
        total,
        totalPages: Math.ceil(total / limit),
      },
    });
  } catch (error) {
    console.error('Get notices error:', error);
    return NextResponse.json(
      { error: '공지사항 목록 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// POST /api/admin/notices - 새 공지사항 생성
export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const {
      title,
      content,
      is_pinned = false,
      allow_comments = true,
      author_id = 1, // TODO: 실제 로그인 사용자 ID
    } = body;

    if (!title || !content) {
      return NextResponse.json(
        { error: '제목과 내용은 필수입니다.' },
        { status: 400 }
      );
    }

    const result = await query(
      `INSERT INTO notices (title, content, is_pinned, allow_comments, author_id, views, created_at, updated_at)
       VALUES (?, ?, ?, ?, ?, 0, NOW(), NOW())`,
      [title, content, is_pinned ? 1 : 0, allow_comments ? 1 : 0, author_id]
    ) as any;

    const newNotice = await query(
      `SELECT n.*, u.name as author_name
       FROM notices n
       LEFT JOIN users u ON n.author_id = u.id
       WHERE n.id = ?`,
      [result.insertId]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: newNotice[0],
      message: '공지사항이 생성되었습니다.',
    }, { status: 201 });
  } catch (error) {
    console.error('Create notice error:', error);
    return NextResponse.json(
      { error: '공지사항 생성 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
