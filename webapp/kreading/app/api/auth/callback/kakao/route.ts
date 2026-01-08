import { NextRequest, NextResponse } from 'next/server';
import jwt from 'jsonwebtoken';
import { query } from '@/app/lib/db';

/**
 * Kakao OAuth 콜백 엔드포인트
 * Kakao에서 인증 후 리다이렉트되는 엔드포인트입니다.
 */
export async function GET(request: NextRequest) {
  try {
    const searchParams = request.nextUrl.searchParams;
    const code = searchParams.get('code');
    const error = searchParams.get('error');

    // 사용자가 인증을 거부한 경우
    if (error) {
      return NextResponse.redirect(
        new URL(`/auth/login?error=${encodeURIComponent('Kakao 로그인이 취소되었습니다.')}`, request.url)
      );
    }

    if (!code) {
      return NextResponse.redirect(
        new URL('/auth/login?error=' + encodeURIComponent('인증 코드가 없습니다.'), request.url)
      );
    }

    const clientId = process.env.KAKAO_CLIENT_ID;
    const clientSecret = process.env.KAKAO_CLIENT_SECRET;
    const redirectUri = process.env.KAKAO_REDIRECT_URI;

    if (!clientId || !redirectUri) {
      return NextResponse.redirect(
        new URL('/auth/login?error=' + encodeURIComponent('OAuth 설정이 올바르지 않습니다.'), request.url)
      );
    }

    // 1. 액세스 토큰 받기
    const tokenParams = new URLSearchParams({
      grant_type: 'authorization_code',
      client_id: clientId,
      redirect_uri: redirectUri,
      code: code,
    });

    // client_secret이 있으면 추가 (선택사항)
    if (clientSecret) {
      tokenParams.set('client_secret', clientSecret);
    }

    const tokenResponse = await fetch('https://kauth.kakao.com/oauth/token', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: tokenParams,
    });

    if (!tokenResponse.ok) {
      const errorData = await tokenResponse.json();
      console.error('Token exchange error:', errorData);
      return NextResponse.redirect(
        new URL('/auth/login?error=' + encodeURIComponent('토큰 교환에 실패했습니다.'), request.url)
      );
    }

    const tokenData = await tokenResponse.json();
    const accessToken = tokenData.access_token;

    // 2. 사용자 정보 가져오기
    const userInfoResponse = await fetch('https://kapi.kakao.com/v2/user/me', {
      headers: { 
        Authorization: `Bearer ${accessToken}`,
        'Content-Type': 'application/x-www-form-urlencoded;charset=utf-8',
      },
    });

    if (!userInfoResponse.ok) {
      return NextResponse.redirect(
        new URL('/auth/login?error=' + encodeURIComponent('사용자 정보를 가져오는데 실패했습니다.'), request.url)
      );
    }

    const kakaoUser = await userInfoResponse.json();
    const providerId = String(kakaoUser.id);
    const email = kakaoUser.kakao_account?.email || `kakao_${providerId}@krcc.kiam.kr`;
    const name = kakaoUser.kakao_account?.profile?.nickname || '카카오 사용자';
    const picture = kakaoUser.kakao_account?.profile?.profile_image_url || null;

    // 3. 데이터베이스에서 사용자 확인 또는 생성
    let user;

    // 먼저 Kakao provider_id로 사용자 찾기
    const existingUsers = await query(
      `SELECT * FROM users WHERE provider = 'kakao' AND provider_id = ? LIMIT 1`,
      [providerId]
    ) as any[];

    if (existingUsers.length > 0) {
      // 기존 사용자 업데이트 (프로필 이미지, 로그인 시간)
      user = existingUsers[0];
      await query(
        `UPDATE users SET profile_image = ?, last_login_at = NOW() WHERE id = ?`,
        [picture, user.id]
      );
    } else {
      // 이메일로 기존 사용자 확인 (이메일이 제공된 경우)
      if (kakaoUser.kakao_account?.email) {
        const usersByEmail = await query(
          `SELECT * FROM users WHERE email = ? LIMIT 1`,
          [email]
        ) as any[];

        if (usersByEmail.length > 0) {
          // 기존 이메일 계정에 Kakao 연동
          user = usersByEmail[0];
          await query(
            `UPDATE users SET provider = 'kakao', provider_id = ?, profile_image = ?, last_login_at = NOW() WHERE id = ?`,
            [providerId, picture, user.id]
          );
        } else {
          // 새 사용자 생성
          const result = await query(
            `INSERT INTO users (email, name, provider, provider_id, profile_image, password, is_active, created_at, updated_at, last_login_at) 
             VALUES (?, ?, 'kakao', ?, ?, '', 1, NOW(), NOW(), NOW())`,
            [email, name, providerId, picture]
          ) as any;

          user = {
            id: result.insertId,
            email,
            name,
            provider: 'kakao',
            provider_id: providerId,
            profile_image: picture,
            is_active: 1,
          };
        }
      } else {
        // 이메일이 없으면 새 사용자 생성
        const result = await query(
          `INSERT INTO users (email, name, provider, provider_id, profile_image, password, is_active, created_at, updated_at, last_login_at) 
           VALUES (?, ?, 'kakao', ?, ?, '', 1, NOW(), NOW(), NOW())`,
          [email, name, providerId, picture]
        ) as any;

        user = {
          id: result.insertId,
          email,
          name,
          provider: 'kakao',
          provider_id: providerId,
          profile_image: picture,
          is_active: 1,
        };
      }
    }

    // 4. JWT 토큰 생성
    const jwtToken = jwt.sign(
      { userId: user.id, email: user.email, role: 'user' },
      process.env.JWT_SECRET || 'your-secret-key-change-this-in-production-krcc-kiam-kr-2024',
      { expiresIn: '30d' }
    );

    // 5. 로그인 성공 - 메인 페이지로 리다이렉트
    const response = NextResponse.redirect(new URL('/', request.url));

    // 쿠키에 토큰 저장
    response.cookies.set('user_token', jwtToken, {
      httpOnly: true,
      secure: process.env.NODE_ENV === 'production',
      sameSite: 'lax',
      maxAge: 60 * 60 * 24 * 30, // 30일
      path: '/',
    });

    return response;
  } catch (error) {
    console.error('Kakao OAuth callback error:', error);
    return NextResponse.redirect(
      new URL('/auth/login?error=' + encodeURIComponent('로그인 처리 중 오류가 발생했습니다.'), request.url)
    );
  }
}
