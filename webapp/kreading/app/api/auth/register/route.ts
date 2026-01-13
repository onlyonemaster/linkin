import { NextRequest, NextResponse } from 'next/server';
import bcrypt from 'bcryptjs';
import { query } from '@/app/lib/db';

interface VerificationRecord {
  id: number;
  verified: number;
  verified_at: Date;
}

export async function POST(request: NextRequest) {
  try {
    const { name, email, password, phone } = await request.json();

    // 입력 검증
    if (!name || !email || !password) {
      return NextResponse.json(
        { error: '필수 항목을 모두 입력해주세요.' },
        { status: 400 }
      );
    }

    // 휴대폰 번호 필수 확인 (추가)
    if (!phone) {
      return NextResponse.json(
        { error: '휴대폰 번호를 입력해주세요.' },
        { status: 400 }
      );
    }

    if (password.length < 8) {
      return NextResponse.json(
        { error: '비밀번호는 최소 8자 이상이어야 합니다.' },
        { status: 400 }
      );
    }

    // 휴대폰 인증 여부 확인 (추가)
    const verifications = await query(
      `SELECT id, verified, verified_at 
       FROM phone_verifications 
       WHERE phone = ? AND verified = 1 
       ORDER BY verified_at DESC 
       LIMIT 1`,
      [phone]
    ) as VerificationRecord[];

    if (verifications.length === 0) {
      return NextResponse.json(
        { error: '휴대폰 인증을 완료해주세요.' },
        { status: 400 }
      );
    }

    // 인증 유효 시간 확인 (10분) (추가)
    const verification = verifications[0];
    const verifiedAt = new Date(verification.verified_at);
    const now = new Date();
    const diffMinutes = (now.getTime() - verifiedAt.getTime()) / 1000 / 60;

    if (diffMinutes > 10) {
      return NextResponse.json(
        { error: '인증이 만료되었습니다. 다시 인증해주세요.' },
        { status: 400 }
      );
    }

    // 이메일 중복 확인
    const existingUsers = await query(
      'SELECT id FROM users WHERE email = ?',
      [email]
    ) as any[];

    if (existingUsers.length > 0) {
      return NextResponse.json(
        { error: '이미 사용 중인 이메일입니다.' },
        { status: 409 }
      );
    }

    // 비밀번호 해시화
    const hashedPassword = await bcrypt.hash(password, 10);

    // 사용자 생성 (phone_verified 추가)
    const result = await query(
      `INSERT INTO users (email, password, name, phone, phone_verified, phone_verified_at, is_active) 
       VALUES (?, ?, ?, ?, ?, ?, ?)`,
      [email, hashedPassword, name, phone, 1, verification.verified_at, true]
    ) as any;

    return NextResponse.json({
      success: true,
      message: '회원가입이 완료되었습니다.',
      userId: result.insertId,
    }, { status: 201 });

  } catch (error) {
    console.error('Register error:', error);
    return NextResponse.json(
      { error: '회원가입 처리 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
