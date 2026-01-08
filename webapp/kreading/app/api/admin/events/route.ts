import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/events - 행사 목록 조회
export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url);
    const status = searchParams.get('status'); // upcoming, ongoing, ended
    const search = searchParams.get('search');
    const page = parseInt(searchParams.get('page') || '1');
    const limit = parseInt(searchParams.get('limit') || '10');
    const offset = (page - 1) * limit;

    let whereClause = 'WHERE 1=1';
    const params: any[] = [];

    if (status === 'upcoming') {
      whereClause += ' AND e.event_date > NOW()';
    } else if (status === 'ongoing') {
      whereClause += ' AND e.event_date <= NOW() AND e.end_date >= NOW()';
    } else if (status === 'ended') {
      whereClause += ' AND e.end_date < NOW()';
    }

    if (search) {
      whereClause += ' AND (e.title LIKE ? OR e.description LIKE ?)';
      params.push(`%${search}%`, `%${search}%`);
    }

    const countResult = await query(
      `SELECT COUNT(*) as total FROM events e ${whereClause}`,
      params
    ) as any[];
    const total = countResult[0].total;

    const events = await query(
      `SELECT 
        e.*,
        u.name as author_name,
        (SELECT COUNT(*) FROM event_registrations WHERE event_id = e.id) as registration_count
      FROM events e
      LEFT JOIN users u ON e.author_id = u.id
      ${whereClause}
      ORDER BY e.event_date DESC
      LIMIT ? OFFSET ?`,
      [...params, limit, offset]
    );

    return NextResponse.json({
      success: true,
      data: events,
      pagination: {
        page,
        limit,
        total,
        totalPages: Math.ceil(total / limit),
      },
    });
  } catch (error) {
    console.error('Get events error:', error);
    return NextResponse.json(
      { error: '행사 목록 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// POST /api/admin/events - 새 행사 생성
export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const {
      title,
      description,
      event_date,
      end_date,
      location,
      max_participants,
      registration_deadline,
      fee,
      author_id = 1,
    } = body;

    if (!title || !event_date) {
      return NextResponse.json(
        { error: '제목과 행사 일시는 필수입니다.' },
        { status: 400 }
      );
    }

    const result = await query(
      `INSERT INTO events 
       (title, description, event_date, end_date, location, max_participants, registration_deadline, fee, author_id, created_at, updated_at)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW(), NOW())`,
      [
        title,
        description || '',
        event_date,
        end_date || event_date,
        location || '',
        max_participants || 0,
        registration_deadline || event_date,
        fee || 0,
        author_id,
      ]
    ) as any;

    const newEvent = await query(
      `SELECT e.*, u.name as author_name
       FROM events e
       LEFT JOIN users u ON e.author_id = u.id
       WHERE e.id = ?`,
      [result.insertId]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: newEvent[0],
      message: '행사가 생성되었습니다.',
    }, { status: 201 });
  } catch (error) {
    console.error('Create event error:', error);
    return NextResponse.json(
      { error: '행사 생성 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
