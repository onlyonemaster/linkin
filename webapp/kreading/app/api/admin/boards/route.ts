import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/boards - 게시글 목록 조회
export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url);
    const category = searchParams.get('category');
    const status = searchParams.get('status');
    const search = searchParams.get('search');
    const page = parseInt(searchParams.get('page') || '1');
    const limit = parseInt(searchParams.get('limit') || '20');
    const offset = (page - 1) * limit;

    let whereClause = 'WHERE 1=1';
    const params: any[] = [];

    if (category) {
      whereClause += ' AND b.category = ?';
      params.push(category);
    }

    if (status) {
      whereClause += ' AND b.status = ?';
      params.push(status);
    }

    if (search) {
      whereClause += ' AND (b.title LIKE ? OR b.content LIKE ?)';
      params.push(`%${search}%`, `%${search}%`);
    }

    const countResult = await query(
      `SELECT COUNT(*) as total FROM boards b ${whereClause}`,
      params
    ) as any[];

    const boards = await query(
      `SELECT 
        b.id, b.title, b.category, b.status, b.views, b.created_at, b.updated_at,
        u.name as author_name
      FROM boards b
      LEFT JOIN users u ON b.author_id = u.id
      ${whereClause}
      ORDER BY b.created_at DESC
      LIMIT ? OFFSET ?`,
      [...params, limit, offset]
    );

    return NextResponse.json({
      success: true,
      data: boards,
      pagination: {
        page,
        limit,
        total: countResult[0].total,
        totalPages: Math.ceil(countResult[0].total / limit),
      },
    });
  } catch (error) {
    console.error('Get boards error:', error);
    return NextResponse.json(
      { error: '게시글 목록 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// POST /api/admin/boards - 새 게시글 생성
export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const { title, content, category, status = 'draft', author_id = 1 } = body;

    if (!title) {
      return NextResponse.json(
        { error: '제목은 필수입니다.' },
        { status: 400 }
      );
    }

    const result = await query(
      `INSERT INTO boards (title, content, category, status, author_id, created_at, updated_at)
       VALUES (?, ?, ?, ?, ?, NOW(), NOW())`,
      [title, content || '', category || 'general', status, author_id]
    ) as any;

    const newBoard = await query(
      `SELECT b.*, u.name as author_name
       FROM boards b
       LEFT JOIN users u ON b.author_id = u.id
       WHERE b.id = ?`,
      [result.insertId]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: newBoard[0],
      message: '게시글이 생성되었습니다.',
    }, { status: 201 });
  } catch (error) {
    console.error('Create board error:', error);
    return NextResponse.json(
      { error: '게시글 생성 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
