import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/analytics - 분석 데이터 조회
export async function GET(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url);
    const days = parseInt(searchParams.get('days') || '30');

    // 최근 N일간의 분석 데이터
    const analytics = await query(
      `SELECT 
        date, page_views, unique_visitors, bounce_rate, avg_session_duration
      FROM analytics
      WHERE date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)
      ORDER BY date DESC`,
      [days]
    );

    // 전체 통계
    const totalStats = await query(
      `SELECT 
        SUM(page_views) as total_page_views,
        SUM(unique_visitors) as total_visitors,
        AVG(bounce_rate) as avg_bounce_rate,
        AVG(avg_session_duration) as avg_duration
      FROM analytics
      WHERE date >= DATE_SUB(CURDATE(), INTERVAL ? DAY)`,
      [days]
    ) as any[];

    return NextResponse.json({
      success: true,
      data: {
        analytics,
        summary: totalStats[0],
      },
    });
  } catch (error) {
    console.error('Get analytics error:', error);
    return NextResponse.json(
      { error: '분석 데이터 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
