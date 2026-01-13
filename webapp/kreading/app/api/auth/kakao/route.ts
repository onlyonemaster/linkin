import { NextRequest, NextResponse } from 'next/server';

/**
 * Kakao OAuth 인증 시작 엔드포인트
 * 사용자를 Kakao 로그인 페이지로 리다이렉트합니다.
 */
export async function GET(request: NextRequest) {
  try {
    const clientId = process.env.KAKAO_CLIENT_ID;
    const redirectUri = process.env.KAKAO_REDIRECT_URI;

    if (!clientId || !redirectUri) {
      return NextResponse.json(
        { error: 'Kakao OAuth가 설정되지 않았습니다.' },
        { status: 500 }
      );
    }

    // Kakao OAuth 인증 URL 생성
    const kakaoAuthUrl = new URL('https://kauth.kakao.com/oauth/authorize');
    kakaoAuthUrl.searchParams.set('client_id', clientId);
    kakaoAuthUrl.searchParams.set('redirect_uri', redirectUri);
    kakaoAuthUrl.searchParams.set('response_type', 'code');

    // Kakao 로그인 페이지로 리다이렉트
    return NextResponse.redirect(kakaoAuthUrl.toString());
  } catch (error) {
    console.error('Kakao OAuth initiation error:', error);
    return NextResponse.json(
      { error: 'Kakao 로그인을 시작하는 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
