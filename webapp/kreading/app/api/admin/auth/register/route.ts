import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';
import bcrypt from 'bcryptjs';

export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const { name, email, password, phone, organization } = body;

    // 필수 필드 검증
    if (!name || !email || !password) {
      return NextResponse.json(
        { success: false, message: '필수 항목을 모두 입력해주세요.' },
        { status: 400 }
      );
    }

    // 이메일 중복 확인
    const existingUser = await query(
      'SELECT id FROM users WHERE email = ?',
      [email]
    ) as any[];

    if (existingUser && existingUser.length > 0) {
      return NextResponse.json(
        { success: false, message: '이미 등록된 이메일입니다.' },
        { status: 400 }
      );
    }

    // 비밀번호 해시화
    const hashedPassword = await bcrypt.hash(password, 10);

    // 사용자 등록 (status: pending - 승인 대기)
    const result = await query(
      `INSERT INTO users (name, email, password, phone, organization, role, status, created_at) 
       VALUES (?, ?, ?, ?, ?, 'admin', 'pending', NOW())`,
      [name, email, hashedPassword, phone || null, organization || null]
    ) as any;

    return NextResponse.json(
      { 
        success: true, 
        message: '회원가입이 완료되었습니다. 관리자 승인 후 이용하실 수 있습니다.',
        userId: result.insertId 
      },
      { status: 201 }
    );
  } catch (error) {
    console.error('Register error:', error);
    return NextResponse.json(
      { success: false, message: '회원가입 중 오류가 발생했습니다.' },
      { status: 500 }
    );
  }
}
