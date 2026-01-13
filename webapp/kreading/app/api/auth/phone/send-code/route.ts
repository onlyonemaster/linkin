/**
 * 인증번호 발송 API
 * POST /api/auth/phone/send-code
 */

import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/lib/db';
import { isValidPhoneFormat } from '@/lib/phone/validator';
import { generateVerificationCode } from '@/lib/verification/code-generator';
import { sendSMS } from '@/lib/phone/kiam-api';

export async function POST(request: NextRequest) {
  try {
    // 1. 요청 파라미터 파싱
    const { phone } = await request.json();
    
    if (!phone) {
      return NextResponse.json({
        success: false,
        error: '휴대폰 번호를 입력해주세요.',
        code: 'MISSING_PHONE'
      }, { status: 400 });
    }
    
    // 2. 전화번호 유효성 검증
    if (!isValidPhoneFormat(phone)) {
      return NextResponse.json({
        success: false,
        error: '올바른 휴대폰 번호 형식이 아닙니다. (예: 010-1234-5678)',
        code: 'INVALID_PHONE_FORMAT'
      }, { status: 400 });
    }
    
    // 3. 중복 가입 확인
    const existingUser = await query(
      'SELECT id FROM users WHERE phone = ? LIMIT 1',
      [phone]
    );
    
    if (existingUser.length > 0) {
      return NextResponse.json({
        success: false,
        error: '이미 가입된 전화번호입니다.',
        code: 'PHONE_ALREADY_REGISTERED'
      }, { status: 409 });
    }
    
    // 4. 발송 제한 확인 (1분에 1회)
    const recentAttempts = await query<{ count: number }>(
      `SELECT COUNT(*) as count 
       FROM phone_verifications 
       WHERE phone = ? 
       AND created_at > DATE_SUB(NOW(), INTERVAL 1 MINUTE)`,
      [phone]
    );
    
    if (recentAttempts[0]?.count > 0) {
      return NextResponse.json({
        success: false,
        error: '1분에 한 번만 요청할 수 있습니다.',
        code: 'TOO_MANY_REQUESTS',
        retryAfter: 60
      }, { status: 429 });
    }
    
    // 5. 일일 발송 제한 확인 (하루 5회)
    const dailyAttempts = await query<{ count: number }>(
      `SELECT COUNT(*) as count 
       FROM phone_verifications 
       WHERE phone = ? 
       AND created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)`,
      [phone]
    );
    
    if (dailyAttempts[0]?.count >= 5) {
      return NextResponse.json({
        success: false,
        error: '일일 발송 제한(5회)을 초과했습니다. 내일 다시 시도해주세요.',
        code: 'DAILY_LIMIT_EXCEEDED'
      }, { status: 429 });
    }
    
    // 6. 인증번호는 KIAM API가 생성하므로 더미 값 저장 (추적용)
    const code = '000000'; // KIAM API가 자체 생성
    
    // 7. 만료 시간 설정 (3분)
    const expiresAt = new Date(Date.now() + 3 * 60 * 1000);
    
    // 8. 클라이언트 정보 추출
    const clientIP = request.headers.get('x-forwarded-for') || 
                     request.headers.get('x-real-ip') || 
                     'unknown';
    const userAgent = request.headers.get('user-agent') || 'unknown';
    
    // 9. DB 저장 (상태 추적용)
    await query(
      `INSERT INTO phone_verifications 
       (phone, code, expires_at, ip_address, user_agent) 
       VALUES (?, ?, ?, ?, ?)`,
      [phone, code, expiresAt, clientIP, userAgent]
    );
    
    // 10. KIAM API 호출 (SMS 발송 - KIAM이 인증번호 생성 및 발송)
    console.log(`[SMS] KIAM API 호출: ${phone}`);
    
    try {
      await sendSMS({
        phone: phone,
        message: '' // KIAM API가 자체 메시지 생성
      });
      
      console.log(`[SMS] 발송 성공: ${phone} (KIAM 자체 인증번호)`);
    } catch (smsError) {
      console.error('[SMS] 발송 실패:', smsError);
      
      // SMS 발송 실패 시 DB 기록 삭제
      await query(
        'DELETE FROM phone_verifications WHERE phone = ? AND code = ?',
        [phone, code]
      );
      
      return NextResponse.json({
        success: false,
        error: 'SMS 발송에 실패했습니다. 잠시 후 다시 시도해주세요.',
        code: 'SMS_SEND_FAILED'
      }, { status: 500 });
    }
    
    // 11. 성공 응답
    return NextResponse.json({
      success: true,
      message: '인증번호가 발송되었습니다.',
      data: {
        phone: phone,
        expiresIn: 180, // 초
        expiresAt: expiresAt.toISOString()
      }
    });
    
  } catch (error) {
    console.error('[API] 인증번호 발송 오류:', error);
    
    return NextResponse.json({
      success: false,
      error: '인증번호 발송 중 오류가 발생했습니다.',
      code: 'INTERNAL_ERROR'
    }, { status: 500 });
  }
}
