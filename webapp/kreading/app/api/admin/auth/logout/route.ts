import { NextResponse } from 'next/server';
import { cookies } from 'next/headers';

export async function POST() {
  try {
    // 쿠키 삭제
    const cookieStore = cookies();
    
    // 인증 관련 쿠키 모두 삭제
    cookieStore.delete('admin_token');
    cookieStore.delete('admin_session');
    cookieStore.delete('auth_token');
    cookieStore.delete('session');
    
    // 응답 생성
    const response = NextResponse.json({
      success: true,
      message: '로그아웃되었습니다.',
    });
    
    // 응답 헤더에도 쿠키 삭제 설정
    response.cookies.set('admin_token', '', { 
      maxAge: 0,
      path: '/',
      httpOnly: true,
    });
    
    response.cookies.set('admin_session', '', { 
      maxAge: 0,
      path: '/',
      httpOnly: true,
    });
    
    return response;
  } catch (error) {
    console.error('Logout error:', error);
    return NextResponse.json(
      { error: '로그아웃 처리 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
