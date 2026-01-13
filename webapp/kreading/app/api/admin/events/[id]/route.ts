import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/events/[id]
export async function GET(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;

    const events = await query(
      `SELECT e.*, u.name as author_name
       FROM events e
       LEFT JOIN users u ON e.author_id = u.id
       WHERE e.id = ?`,
      [id]
    ) as any[];

    if (events.length === 0) {
      return NextResponse.json(
        { error: '행사를 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    // 등록자 목록 조회
    const registrations = await query(
      `SELECT er.*, u.name, u.email
       FROM event_registrations er
       LEFT JOIN users u ON er.user_id = u.id
       WHERE er.event_id = ?
       ORDER BY er.created_at DESC`,
      [id]
    );

    return NextResponse.json({
      success: true,
      data: {
        ...events[0],
        registrations,
      },
    });
  } catch (error) {
    console.error('Get event error:', error);
    return NextResponse.json(
      { error: '행사 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// PUT /api/admin/events/[id]
export async function PUT(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;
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
    } = body;

    const existing = await query(
      'SELECT id FROM events WHERE id = ?',
      [id]
    ) as any[];

    if (existing.length === 0) {
      return NextResponse.json(
        { error: '행사를 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    const updates: string[] = [];
    const values: any[] = [];

    if (title !== undefined) {
      updates.push('title = ?');
      values.push(title);
    }
    if (description !== undefined) {
      updates.push('description = ?');
      values.push(description);
    }
    if (event_date !== undefined) {
      updates.push('event_date = ?');
      values.push(event_date);
    }
    if (end_date !== undefined) {
      updates.push('end_date = ?');
      values.push(end_date);
    }
    if (location !== undefined) {
      updates.push('location = ?');
      values.push(location);
    }
    if (max_participants !== undefined) {
      updates.push('max_participants = ?');
      values.push(max_participants);
    }
    if (registration_deadline !== undefined) {
      updates.push('registration_deadline = ?');
      values.push(registration_deadline);
    }
    if (fee !== undefined) {
      updates.push('fee = ?');
      values.push(fee);
    }

    updates.push('updated_at = NOW()');
    values.push(id);

    await query(
      `UPDATE events SET ${updates.join(', ')} WHERE id = ?`,
      values
    );

    const updatedEvent = await query(
      `SELECT e.*, u.name as author_name
       FROM events e
       LEFT JOIN users u ON e.author_id = u.id
       WHERE e.id = ?`,
      [id]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: updatedEvent[0],
      message: '행사가 수정되었습니다.',
    });
  } catch (error) {
    console.error('Update event error:', error);
    return NextResponse.json(
      { error: '행사 수정 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// DELETE /api/admin/events/[id]
export async function DELETE(
  request: NextRequest,
  { params }: { params: { id: string } }
) {
  try {
    const id = params.id;

    const existing = await query(
      'SELECT id FROM events WHERE id = ?',
      [id]
    ) as any[];

    if (existing.length === 0) {
      return NextResponse.json(
        { error: '행사를 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    // 등록 정보도 함께 삭제
    await query('DELETE FROM event_registrations WHERE event_id = ?', [id]);
    await query('DELETE FROM events WHERE id = ?', [id]);

    return NextResponse.json({
      success: true,
      message: '행사가 삭제되었습니다.',
    });
  } catch (error) {
    console.error('Delete event error:', error);
    return NextResponse.json(
      { error: '행사 삭제 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
