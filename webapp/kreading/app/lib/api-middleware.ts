import { NextRequest, NextResponse } from 'next/server';
import jwt from 'jsonwebtoken';
import { hasPermission } from './permissions';

// 인증 체크 (JWT 토큰 검증)
async function checkAuth(request: NextRequest): Promise<{ isAuthenticated: boolean; user?: any }> {
  try {
    const authHeader = request.headers.get('Authorization');
    if (!authHeader) {
      return { isAuthenticated: false };
    }

    const token = authHeader.replace('Bearer ', '');
    const decoded = jwt.verify(
      token,
      process.env.JWT_SECRET || 'your-secret-key-change-this-in-production-krcc-kiam-kr-2024'
    ) as any;

    return {
      isAuthenticated: true,
      user: decoded,
    };
  } catch (error) {
    return { isAuthenticated: false };
  }
}

export async function withAuth(
  request: NextRequest,
  handler: (user: any) => Promise<NextResponse>
): Promise<NextResponse> {
  const { isAuthenticated, user } = await checkAuth(request);
  
  if (!isAuthenticated) {
    return NextResponse.json(
      { error: '인증이 필요합니다.' },
      { status: 401 }
    );
  }
  
  return handler(user);
}

// 권한 체크 미들웨어
export async function withPermission(
  request: NextRequest,
  requiredPermission: string,
  handler: (user: any) => Promise<NextResponse>
): Promise<NextResponse> {
  const { isAuthenticated, user } = await checkAuth(request);
  
  if (!isAuthenticated) {
    return NextResponse.json(
      { error: '인증이 필요합니다.' },
      { status: 401 }
    );
  }
  
  if (!hasPermission(user.role, requiredPermission)) {
    return NextResponse.json(
      { error: '권한이 없습니다.' },
      { status: 403 }
    );
  }
  
  return handler(user);
}

// 에러 핸들러
export function withErrorHandler(
  handler: (request: NextRequest, context?: any) => Promise<NextResponse>
) {
  return async (request: NextRequest, context?: any) => {
    try {
      return await handler(request, context);
    } catch (error: any) {
      console.error('API Error:', error);
      
      // 데이터베이스 에러
      if (error.code === 'ER_DUP_ENTRY') {
        return NextResponse.json(
          { error: '중복된 데이터입니다.' },
          { status: 400 }
        );
      }
      
      if (error.code === 'ER_NO_REFERENCED_ROW') {
        return NextResponse.json(
          { error: '참조하는 데이터가 존재하지 않습니다.' },
          { status: 400 }
        );
      }
      
      // 일반 에러
      return NextResponse.json(
        { error: '서버 오류가 발생했습니다.' },
        { status: 500 }
      );
    }
  };
}

// 요청 검증
export function validateRequest(schema: any) {
  return (handler: (request: NextRequest, context?: any) => Promise<NextResponse>) => {
    return async (request: NextRequest, context?: any) => {
      try {
        const body = await request.json();
        
        // 간단한 검증 (실제로는 Zod나 Yup 사용 권장)
        for (const [key, rules] of Object.entries(schema)) {
          const value = body[key];
          const validation = rules as any;
          
          if (validation.required && !value) {
            return NextResponse.json(
              { error: `${key}은(는) 필수 항목입니다.` },
              { status: 400 }
            );
          }
          
          if (validation.type && typeof value !== validation.type) {
            return NextResponse.json(
              { error: `${key}의 타입이 올바르지 않습니다.` },
              { status: 400 }
            );
          }
          
          if (validation.minLength && value.length < validation.minLength) {
            return NextResponse.json(
              { error: `${key}은(는) 최소 ${validation.minLength}자 이상이어야 합니다.` },
              { status: 400 }
            );
          }
          
          if (validation.maxLength && value.length > validation.maxLength) {
            return NextResponse.json(
              { error: `${key}은(는) 최대 ${validation.maxLength}자 이하여야 합니다.` },
              { status: 400 }
            );
          }
        }
        
        return handler(request, context);
      } catch (error) {
        return NextResponse.json(
          { error: '요청 데이터가 올바르지 않습니다.' },
          { status: 400 }
        );
      }
    };
  };
}

// 페이지네이션 헬퍼
export function getPaginationParams(request: NextRequest) {
  const { searchParams } = new URL(request.url);
  const page = parseInt(searchParams.get('page') || '1');
  const limit = parseInt(searchParams.get('limit') || '10');
  const offset = (page - 1) * limit;
  
  return { page, limit, offset };
}

// 응답 헬퍼
export function successResponse(data: any, message?: string, status: number = 200) {
  return NextResponse.json({
    success: true,
    data,
    message,
  }, { status });
}

export function errorResponse(error: string, status: number = 400) {
  return NextResponse.json({
    success: false,
    error,
  }, { status });
}
