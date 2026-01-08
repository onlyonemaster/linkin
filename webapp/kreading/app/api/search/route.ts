import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

export async function GET(request: NextRequest) {
  try {
    const searchParams = request.nextUrl.searchParams;
    const q = searchParams.get('q');
    const type = searchParams.get('type'); // 'all', 'pages', 'notices', 'events'
    const limit = parseInt(searchParams.get('limit') || '20');

    if (!q || q.length < 2) {
      return NextResponse.json(
        { error: '검색어는 최소 2자 이상이어야 합니다.' },
        { status: 400 }
      );
    }

    const searchTerm = `%${q}%`;
    const results: any = {
      pages: [],
      notices: [],
      events: [],
      total: 0,
    };

    // 페이지 검색
    if (!type || type === 'all' || type === 'pages') {
      const pages = await query(
        `SELECT id, title, slug, LEFT(content, 200) as excerpt, created_at
         FROM pages
         WHERE (title LIKE ? OR content LIKE ?) AND is_published = 1
         ORDER BY created_at DESC
         LIMIT ?`,
        [searchTerm, searchTerm, limit]
      ) as any[];

      results.pages = pages.map(page => ({
        ...page,
        type: 'page',
        url: `/${page.slug}`,
      }));
    }

    // 공지사항 검색
    if (!type || type === 'all' || type === 'notices') {
      const notices = await query(
        `SELECT id, title, LEFT(content, 200) as excerpt, published_at as created_at
         FROM notices
         WHERE (title LIKE ? OR content LIKE ?) AND status = 'published'
         ORDER BY published_at DESC
         LIMIT ?`,
        [searchTerm, searchTerm, limit]
      ) as any[];

      results.notices = notices.map(notice => ({
        ...notice,
        type: 'notice',
        url: `/community/notices/${notice.id}`,
      }));
    }

    // 행사 검색
    if (!type || type === 'all' || type === 'events') {
      const events = await query(
        `SELECT id, title, description as excerpt, start_date as created_at
         FROM events
         WHERE (title LIKE ? OR description LIKE ? OR content LIKE ?)
         ORDER BY start_date DESC
         LIMIT ?`,
        [searchTerm, searchTerm, searchTerm, limit]
      ) as any[];

      results.events = events.map(event => ({
        ...event,
        type: 'event',
        url: `/community/events/${event.id}`,
      }));
    }

    // 전체 결과 개수
    results.total = results.pages.length + results.notices.length + results.events.length;

    // 통합 결과 (최신순 정렬)
    if (type === 'all') {
      results.all = [
        ...results.pages,
        ...results.notices,
        ...results.events,
      ].sort((a, b) => 
        new Date(b.created_at).getTime() - new Date(a.created_at).getTime()
      ).slice(0, limit);
    }

    return NextResponse.json({
      success: true,
      query: q,
      results,
    });
  } catch (error) {
    console.error('Search error:', error);
    return NextResponse.json(
      { error: '검색 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
