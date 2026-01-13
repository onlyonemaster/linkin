import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/lib/db';
import { verifyToken } from '@/lib/auth';
import bcrypt from 'bcryptjs';

// GET: 프로필 조회
export async function GET(request: NextRequest) {
  try {
    // 토큰 검증
    const token = request.cookies.get('user_token')?.value || request.cookies.get('admin_token')?.value;
    if (!token) {
      return NextResponse.json(
        { error: '인증이 필요합니다.' },
        { status: 401 }
      );
    }

    const decoded = verifyToken(token);
    if (!decoded) {
      return NextResponse.json(
        { error: '유효하지 않은 토큰입니다.' },
        { status: 401 }
      );
    }

    // 사용자 정보 조회
    const users = await query(
      `SELECT id, email, name, phone, created_at 
       FROM users 
       WHERE id = ? AND is_active = TRUE`,
      [decoded.userId]
    );

    if (!users || users.length === 0) {
      return NextResponse.json(
        { error: '사용자를 찾을 수 없습니다.' },
        { status: 404 }
      );
    }

    return NextResponse.json({
      success: true,
      user: users[0],
    });
  } catch (error) {
    console.error('Profile fetch error:', error);
    return NextResponse.json(
      { error: '프로필 조회 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// PUT: 프로필 수정
export async function PUT(request: NextRequest) {
  try {
    // 토큰 검증
    const token = request.cookies.get('user_token')?.value || request.cookies.get('admin_token')?.value;
    if (!token) {
      return NextResponse.json(
        { error: '인증이 필요합니다.' },
        { status: 401 }
      );
    }

    const decoded = verifyToken(token);
    if (!decoded) {
      return NextResponse.json(
        { error: '유효하지 않은 토큰입니다.' },
        { status: 401 }
      );
    }

    const { name, phone } = await request.json();

    // 유효성 검사
    if (!name || name.trim() === '') {
      return NextResponse.json(
        { error: '이름을 입력해주세요.' },
        { status: 400 }
      );
    }

    // 프로필 업데이트
    await query(
      'UPDATE users SET name = ?, phone = ? WHERE id = ?',
      [name.trim(), phone || null, decoded.userId]
    );

    return NextResponse.json({
      success: true,
      message: '프로필이 업데이트되었습니다.',
    });
  } catch (error) {
    console.error('Profile update error:', error);
    return NextResponse.json(
      { error: '프로필 업데이트 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}

// DELETE: 회원 탈퇴
export async function DELETE(request: NextRequest) {
  try {
    // 토큰 검증
    const token = request.cookies.get('user_token')?.value || request.cookies.get('admin_token')?.value;
    if (!token) {
      return NextResponse.json(
        { error: '인증이 필요합니다.' },
        { status: 401 }
      );
    }

    const decoded = verifyToken(token);
    if (!decoded) {
      return NextResponse.json(
        { error: '유효하지 않은 토큰입니다.' },
        { status: 401 }
      );
    }

    // 관리자는 탈퇴 불가
    if (decoded.role === 'admin' || decoded.role === 'super_admin') {
      return NextResponse.json(
        { error: '관리자 계정은 탈퇴할 수 없습니다.' },
        { status: 403 }
      );
    }

    // 계정 비활성화 (실제로 삭제하지 않고 is_active를 FALSE로)
    await query(
      'UPDATE users SET is_active = FALSE WHERE id = ?',
      [decoded.userId]
    );

    // 쿠키 삭제
    const response = NextResponse.json({
      success: true,
      message: '회원 탈퇴가 완료되었습니다.',
    });

    response.cookies.delete('user_token');
    response.cookies.delete('admin_token');

    return response;
  } catch (error) {
    console.error('Account deletion error:', error);
    return NextResponse.json(
      { error: '회원 탈퇴 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
