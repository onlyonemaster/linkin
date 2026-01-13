/**
 * 인증번호 확인 API
 * POST /api/auth/phone/verify-code
 * KIAM API 직접 연동 방식
 */

import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/lib/db';
import { verifySMS } from '@/lib/phone/kiam-api';

interface VerificationRecord {
  id: number;
  phone: string;
  verified: number;
  attempts: number;
  expires_at: Date;
  verified_at: Date | null;
}

export async function POST(request: NextRequest) {
  try {
    // 1. 요청 파라미터 파싱
    const { phone, code } = await request.json();
    
    if (!phone || !code) {
      return NextResponse.json({
        success: false,
        error: '전화번호와 인증번호를 입력해주세요.',
        code: 'MISSING_PARAMETERS'
      }, { status: 400 });
    }
    
    console.log(`[인증 확인] ${phone} - 인증번호 길이: ${code.length}`);
    
    // 2. 우리 DB에서 최신 인증 요청 조회 (상태 추적용)
    const verifications = await query<VerificationRecord>(
      `SELECT * FROM phone_verifications 
       WHERE phone = ? 
       ORDER BY created_at DESC 
       LIMIT 1`,
      [phone]
    );
    
    if (verifications.length === 0) {
      return NextResponse.json({
        success: false,
        error: '인증 요청 내역이 없습니다. 먼저 인증번호를 요청해주세요.',
        code: 'NO_VERIFICATION_FOUND'
      }, { status: 404 });
    }
    
    const verification = verifications[0];
    
    // 3. 만료 시간 확인
    const now = new Date();
    const expiresAt = new Date(verification.expires_at);
    
    if (now > expiresAt) {
      return NextResponse.json({
        success: false,
        error: '인증번호가 만료되었습니다. 다시 요청해주세요.',
        code: 'CODE_EXPIRED'
      }, { status: 400 });
    }
    
    // 4. 이미 인증 완료된 경우
    if (verification.verified === 1) {
      return NextResponse.json({
        success: true,
        message: '이미 인증이 완료되었습니다.',
        data: {
          phone: phone,
          verified: true,
          verifiedAt: verification.verified_at
        }
      });
    }
    
    // 5. 시도 횟수 확인 (최대 5회)
    if (verification.attempts >= 5) {
      return NextResponse.json({
        success: false,
        error: '인증 시도 횟수를 초과했습니다. 다시 발송해주세요.',
        code: 'TOO_MANY_ATTEMPTS'
      }, { status: 429 });
    }
    
    // 6. KIAM API로 인증번호 검증
    const isValid = await verifySMS(phone, code);
    
    // 시도 횟수 증가
    await query(
      `UPDATE phone_verifications 
       SET attempts = attempts + 1 
       WHERE id = ?`,
      [verification.id]
    );
    
    if (!isValid) {
      const remainingAttempts = 5 - (verification.attempts + 1);
      
      console.log(`[인증 실패] ${phone} - 남은 시도: ${remainingAttempts}회`);
      
      return NextResponse.json({
        success: false,
        error: '인증번호가 일치하지 않습니다.',
        code: 'INVALID_CODE',
        remainingAttempts: remainingAttempts
      }, { status: 400 });
    }
    
    // 7. 인증 완료 처리
    const verifiedAt = new Date();
    
    await query(
      `UPDATE phone_verifications 
       SET verified = 1, verified_at = ? 
       WHERE id = ?`,
      [verifiedAt, verification.id]
    );
    
    console.log(`[인증 완료] ${phone} - ID: ${verification.id}`);
    
    // 8. 성공 응답
    return NextResponse.json({
      success: true,
      message: '인증이 완료되었습니다.',
      data: {
        phone: phone,
        verified: true,
        verifiedAt: verifiedAt.toISOString()
      }
    });
    
  } catch (error) {
    console.error('[API] 인증번호 확인 오류:', error);
    
    return NextResponse.json({
      success: false,
      error: '인증 확인 중 오류가 발생했습니다.',
      code: 'INTERNAL_ERROR'
    }, { status: 500 });
  }
}
