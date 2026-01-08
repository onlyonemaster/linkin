import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET /api/admin/dashboard - 대시보드 통계 데이터 조회
export async function GET(request: NextRequest) {
  try {
    // 전체 페이지 수
    const pagesCount = await query('SELECT COUNT(*) as count FROM pages') as any[];
    
    // 공지사항 수
    const noticesCount = await query('SELECT COUNT(*) as count FROM notices') as any[];
    
    // 진행 중 행사 수 (종료일이 오늘 이후인 행사)
    const eventsCount = await query(
      'SELECT COUNT(*) as count FROM events WHERE end_date >= CURDATE()'
    ) as any[];
    
    // 총 회원 수
    const usersCount = await query('SELECT COUNT(*) as count FROM users') as any[];
    
    // 최근 활동 (audit_logs 테이블)
    const recentActivities = await query(
      `SELECT 
        al.id,
        al.action,
        al.resource_type as type,
        al.resource_id as entity_id,
        al.created_at,
        u.name as user_name
      FROM audit_logs al
      LEFT JOIN users u ON al.user_id = u.id
      ORDER BY al.created_at DESC
      LIMIT 10`
    ) as any[];

    // 방문자 통계 (임시 데이터 - 실제로는 analytics 테이블에서 가져와야 함)
    const visitorStats = {
      today: 0,
      week: 0,
      month: 0,
      total: 0,
    };

    return NextResponse.json({
      success: true,
      data: {
        stats: {
          pages: pagesCount[0].count,
          notices: noticesCount[0].count,
          events: eventsCount[0].count,
          users: usersCount[0].count,
        },
        recentActivities: recentActivities.map((activity: any) => ({
          id: activity.id,
          type: activity.type || 'page',
          action: activity.action,
          title: `${activity.type} #${activity.entity_id}`,
          user: activity.user_name || '시스템',
          timestamp: formatTimestamp(activity.created_at),
        })),
        visitorStats,
      },
    });
  } catch (error) {
    console.error('Dashboard data fetch error:', error);
    return NextResponse.json(
      { error: '대시보드 데이터 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// 타임스탬프 포맷팅 함수
function formatTimestamp(date: Date): string {
  const now = new Date();
  const diff = now.getTime() - new Date(date).getTime();
  const minutes = Math.floor(diff / 60000);
  const hours = Math.floor(diff / 3600000);
  const days = Math.floor(diff / 86400000);

  if (minutes < 1) return '방금 전';
  if (minutes < 60) return `${minutes}분 전`;
  if (hours < 24) return `${hours}시간 전`;
  if (days < 7) return `${days}일 전`;
  return new Date(date).toLocaleDateString('ko-KR');
}
