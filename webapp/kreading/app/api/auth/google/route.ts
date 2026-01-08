import { NextRequest, NextResponse } from 'next/server';

/**
 * Google OAuth 인증 시작 엔드포인트
 * 사용자를 Google 로그인 페이지로 리다이렉트합니다.
 */
export async function GET(request: NextRequest) {
  try {
    const clientId = process.env.GOOGLE_CLIENT_ID;
    const redirectUri = process.env.GOOGLE_REDIRECT_URI;

    if (!clientId || !redirectUri) {
      return NextResponse.json(
        { error: 'Google OAuth가 설정되지 않았습니다.' },
        { status: 500 }
      );
    }

    // Google OAuth 인증 URL 생성
    const googleAuthUrl = new URL('https://accounts.google.com/o/oauth2/v2/auth');
    googleAuthUrl.searchParams.set('client_id', clientId);
    googleAuthUrl.searchParams.set('redirect_uri', redirectUri);
    googleAuthUrl.searchParams.set('response_type', 'code');
    googleAuthUrl.searchParams.set('scope', 'openid email profile');
    googleAuthUrl.searchParams.set('access_type', 'offline');
    googleAuthUrl.searchParams.set('prompt', 'consent');

    // Google 로그인 페이지로 리다이렉트
    return NextResponse.redirect(googleAuthUrl.toString());
  } catch (error) {
    console.error('Google OAuth initiation error:', error);
    return NextResponse.json(
      { error: 'Google 로그인을 시작하는 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
