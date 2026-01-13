import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/pages - 페이지 목록 조회
export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url);
    const status = searchParams.get('status');
    const search = searchParams.get('search');
    const page = parseInt(searchParams.get('page') || '1');
    const limit = parseInt(searchParams.get('limit') || '10');
    const offset = (page - 1) * limit;

    // WHERE 조건 구성
    let whereClause = 'WHERE 1=1';
    const params: any[] = [];

    if (status) {
      whereClause += ' AND status = ?';
      params.push(status);
    }

    if (search) {
      whereClause += ' AND (title LIKE ? OR slug LIKE ?)';
      params.push(`%${search}%`, `%${search}%`);
    }

    // 전체 개수 조회
    const countResult = await query(
      `SELECT COUNT(*) as total FROM pages ${whereClause}`,
      params
    ) as any[];
    const total = countResult[0].total;

    // 페이지 목록 조회
    const pages = await query(
      `SELECT 
        p.id, p.title, p.slug, p.status, p.content, p.meta_title, p.meta_description,
        p.created_at, p.updated_at, p.published_at,
        u.name as author_name
      FROM pages p
      LEFT JOIN users u ON p.author_id = u.id
      ${whereClause}
      ORDER BY p.updated_at DESC
      LIMIT ? OFFSET ?`,
      [...params, limit, offset]
    );

    return NextResponse.json({
      success: true,
      data: pages,
      pagination: {
        page,
        limit,
        total,
        totalPages: Math.ceil(total / limit),
      },
    });
  } catch (error) {
    console.error('Get pages error:', error);
    return NextResponse.json(
      { error: '페이지 목록 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// POST /api/admin/pages - 새 페이지 생성
export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const {
      title,
      slug,
      content,
      status = 'draft',
      meta_title,
      meta_description,
      author_id = 1, // TODO: 실제 로그인 사용자 ID 사용
    } = body;

    // 필수 필드 검증
    if (!title || !slug) {
      return NextResponse.json(
        { error: '제목과 URL 슬러그는 필수입니다.' },
        { status: 400 }
      );
    }

    // 중복 슬러그 확인
    const existing = await query(
      'SELECT id FROM pages WHERE slug = ?',
      [slug]
    ) as any[];

    if (existing.length > 0) {
      return NextResponse.json(
        { error: '이미 사용 중인 URL 슬러그입니다.' },
        { status: 400 }
      );
    }

    // 페이지 생성
    const result = await query(
      `INSERT INTO pages (title, slug, content, status, meta_title, meta_description, author_id, created_at, updated_at)
       VALUES (?, ?, ?, ?, ?, ?, ?, NOW(), NOW())`,
      [title, slug, content || '', status, meta_title || title, meta_description || '', author_id]
    ) as any;

    // 생성된 페이지 조회
    const newPage = await query(
      `SELECT 
        p.*, 
        u.name as author_name
      FROM pages p
      LEFT JOIN users u ON p.author_id = u.id
      WHERE p.id = ?`,
      [result.insertId]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: newPage[0],
      message: '페이지가 생성되었습니다.',
    }, { status: 201 });
  } catch (error) {
    console.error('Create page error:', error);
    return NextResponse.json(
      { error: '페이지 생성 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
