import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/files - 파일 목록 조회
export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url);
    const search = searchParams.get('search');
    const page = parseInt(searchParams.get('page') || '1');
    const limit = parseInt(searchParams.get('limit') || '20');
    const offset = (page - 1) * limit;

    let whereClause = 'WHERE 1=1';
    const params: any[] = [];

    if (search) {
      whereClause += ' AND (f.filename LIKE ? OR f.original_filename LIKE ?)';
      params.push(`%${search}%`, `%${search}%`);
    }

    const countResult = await query(
      `SELECT COUNT(*) as total FROM files f ${whereClause}`,
      params
    ) as any[];

    const files = await query(
      `SELECT 
        f.*,
        u.name as uploader_name
      FROM files f
      LEFT JOIN users u ON f.uploader_id = u.id
      ${whereClause}
      ORDER BY f.uploaded_at DESC
      LIMIT ? OFFSET ?`,
      [...params, limit, offset]
    );

    return NextResponse.json({
      success: true,
      data: files,
      pagination: {
        page,
        limit,
        total: countResult[0].total,
        totalPages: Math.ceil(countResult[0].total / limit),
      },
    });
  } catch (error) {
    console.error('Get files error:', error);
    return NextResponse.json(
      { error: '파일 목록 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// POST /api/admin/files - 파일 업로드 (메타데이터만 저장)
export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const { 
      filename, 
      original_filename, 
      file_path, 
      file_size, 
      mime_type, 
      uploader_id = 1 
    } = body;

    if (!filename || !file_path) {
      return NextResponse.json(
        { error: '파일명과 경로는 필수입니다.' },
        { status: 400 }
      );
    }

    const result = await query(
      `INSERT INTO files (filename, original_filename, file_path, file_size, mime_type, uploader_id, uploaded_at)
       VALUES (?, ?, ?, ?, ?, ?, NOW())`,
      [filename, original_filename || filename, file_path, file_size || 0, mime_type || 'application/octet-stream', uploader_id]
    ) as any;

    const newFile = await query(
      `SELECT f.*, u.name as uploader_name
       FROM files f
       LEFT JOIN users u ON f.uploader_id = u.id
       WHERE f.id = ?`,
      [result.insertId]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: newFile[0],
      message: '파일이 업로드되었습니다.',
    }, { status: 201 });
  } catch (error) {
    console.error('Upload file error:', error);
    return NextResponse.json(
      { error: '파일 업로드 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
