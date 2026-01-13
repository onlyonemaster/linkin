import { NextRequest, NextResponse } from 'next/server';
import { z } from 'zod';

const contactSchema = z.object({
  name: z.string().min(1, '이름을 입력해주세요'),
  email: z.string().email('올바른 이메일 주소를 입력해주세요'),
  phone: z.string().min(1, '연락처를 입력해주세요'),
  program: z.string().min(1, '프로그램을 선택해주세요'),
  message: z.string().min(10, '문의 내용은 최소 10자 이상 입력해주세요'),
});

export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    
    // Validate input
    const validatedData = contactSchema.parse(body);
    
    // TODO: Here you would typically:
    // 1. Save to database
    // 2. Send email notification
    // 3. Add to CRM system
    
    // For now, we'll just log it and return success
    console.log('Contact form submission:', validatedData);
    
    // Simulate database save
    // In production, you would insert into MySQL:
    // await db.query('INSERT INTO contacts (name, email, phone, program, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())', 
    //   [validatedData.name, validatedData.email, validatedData.phone, validatedData.program, validatedData.message]);
    
    return NextResponse.json(
      {
        success: true,
        message: '문의가 성공적으로 접수되었습니다.',
        data: validatedData,
      },
      { status: 200 }
    );
  } catch (error) {
    console.error('Contact form error:', error);
    
    if (error instanceof z.ZodError) {
      return NextResponse.json(
        {
          success: false,
          error: error.issues[0].message,
        },
        { status: 400 }
      );
    }
    
    return NextResponse.json(
      {
        success: false,
        error: '문의 제출 중 오류가 발생했습니다.',
      },
      { status: 500 }
    );
  }
}
