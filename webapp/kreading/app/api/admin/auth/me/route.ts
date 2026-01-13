import { NextResponse } from 'next/server';

export async function GET() {
  try {
    // TODO: 현재 사용자 정보 조회 (JWT에서)
    
    // 임시 응답
    return NextResponse.json({
      success: true,
      user: {
        id: 1,
        email: 'admin@krcc.kiam.kr',
        name: '시스템 관리자',
        role: 'super_admin',
      },
    });
  } catch (error) {
    console.error('Get user error:', error);
    return NextResponse.json(
      { error: '사용자 정보 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
