// lib/security.ts - 보안 관련 유틸리티 및 미들웨어

import { NextRequest, NextResponse } from 'next/server';
import { rateLimit } from './rate-limit';

/**
 * CORS 설정
 */
export function getCorsHeaders(origin?: string | null) {
  const allowedOrigins = (process.env.ALLOWED_ORIGINS || '').split(',').filter(Boolean);
  
  // 개발 환경에서는 모든 origin 허용
  if (process.env.NODE_ENV === 'development') {
    return {
      'Access-Control-Allow-Origin': origin || '*',
      'Access-Control-Allow-Methods': 'GET, POST, PUT, DELETE, OPTIONS',
      'Access-Control-Allow-Headers': 'Content-Type, Authorization',
      'Access-Control-Allow-Credentials': 'true',
    };
  }

  // 프로덕션 환경에서는 허용된 origin만
  const isAllowed = origin && allowedOrigins.includes(origin);
  
  return {
    'Access-Control-Allow-Origin': isAllowed ? origin : allowedOrigins[0] || '',
    'Access-Control-Allow-Methods': 'GET, POST, PUT, DELETE, OPTIONS',
    'Access-Control-Allow-Headers': 'Content-Type, Authorization',
    'Access-Control-Allow-Credentials': 'true',
  };
}

/**
 * 보안 헤더 설정
 */
export function getSecurityHeaders() {
  return {
    // XSS 방지
    'X-XSS-Protection': '1; mode=block',
    // 클릭재킹 방지
    'X-Frame-Options': 'SAMEORIGIN',
    // MIME 타입 스니핑 방지
    'X-Content-Type-Options': 'nosniff',
    // Referrer 정책
    'Referrer-Policy': 'strict-origin-when-cross-origin',
    // Content Security Policy
    'Content-Security-Policy': [
      "default-src 'self'",
      "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdn.jsdelivr.net",
      "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net",
      "font-src 'self' https://fonts.gstatic.com",
      "img-src 'self' data: https: blob:",
      "connect-src 'self' https://krcc.kiam.kr",
      "frame-ancestors 'self'",
    ].join('; '),
    // HTTPS 강제 (프로덕션만)
    ...(process.env.NODE_ENV === 'production' && {
      'Strict-Transport-Security': 'max-age=31536000; includeSubDomains',
    }),
  };
}

/**
 * API 요청 검증
 */
export function validateApiRequest(request: NextRequest) {
  const contentType = request.headers.get('content-type');
  const method = request.method;

  // POST, PUT 요청에는 Content-Type이 필요
  if (['POST', 'PUT'].includes(method) && !contentType?.includes('application/json')) {
    return {
      valid: false,
      error: 'Content-Type must be application/json',
    };
  }

  return { valid: true };
}

/**
 * SQL Injection 방지 - 입력 값 검증
 */
export function sanitizeInput(input: string): string {
  if (!input) return input;
  
  // 기본적인 SQL Injection 패턴 제거
  const sqlPattern = /(\b(SELECT|INSERT|UPDATE|DELETE|DROP|CREATE|ALTER|EXEC|EXECUTE|UNION|DECLARE)\b)|(\-\-)|(\;)|(\*)/gi;
  
  return input.replace(sqlPattern, '');
}

/**
 * XSS 방지 - HTML 태그 이스케이프
 */
export function escapeHtml(text: string): string {
  if (!text) return text;
  
  const map: { [key: string]: string } = {
    '&': '&amp;',
    '<': '&lt;',
    '>': '&gt;',
    '"': '&quot;',
    "'": '&#039;',
  };
  
  return text.replace(/[&<>"']/g, (m) => map[m]);
}

/**
 * 파일 업로드 검증
 */
export function validateFileUpload(file: File) {
  const maxSize = parseInt(process.env.MAX_FILE_SIZE || '10485760'); // 10MB
  const allowedTypes = (process.env.ALLOWED_FILE_TYPES || '').split(',');

  if (file.size > maxSize) {
    return {
      valid: false,
      error: `파일 크기는 ${maxSize / 1024 / 1024}MB를 초과할 수 없습니다.`,
    };
  }

  if (allowedTypes.length > 0 && !allowedTypes.includes(file.type)) {
    return {
      valid: false,
      error: '지원하지 않는 파일 형식입니다.',
    };
  }

  // 파일명 검증 (위험한 확장자 차단)
  const dangerousExtensions = ['.exe', '.bat', '.cmd', '.sh', '.php', '.asp', '.aspx', '.jsp'];
  const fileName = file.name.toLowerCase();
  
  if (dangerousExtensions.some(ext => fileName.endsWith(ext))) {
    return {
      valid: false,
      error: '보안상 허용되지 않는 파일 형식입니다.',
    };
  }

  return { valid: true };
}

/**
 * Rate Limiting 미들웨어
 */
export async function withRateLimit(
  request: NextRequest,
  handler: () => Promise<NextResponse>
) {
  const limiter = rateLimit({
    interval: parseInt(process.env.RATE_LIMIT_WINDOW_MS || '900000'), // 15분
    uniqueTokenPerInterval: 500,
  });

  try {
    await limiter.check(
      parseInt(process.env.RATE_LIMIT_MAX_REQUESTS || '100'),
      'CACHE_TOKEN'
    );
    
    return await handler();
  } catch {
    return NextResponse.json(
      { error: '너무 많은 요청이 발생했습니다. 잠시 후 다시 시도해주세요.' },
      { status: 429 }
    );
  }
}

/**
 * 비밀번호 강도 검증
 */
export function validatePasswordStrength(password: string) {
  const minLength = 8;
  const hasUpperCase = /[A-Z]/.test(password);
  const hasLowerCase = /[a-z]/.test(password);
  const hasNumbers = /\d/.test(password);
  const hasSpecialChar = /[!@#$%^&*(),.?":{}|<>]/.test(password);

  const errors: string[] = [];

  if (password.length < minLength) {
    errors.push(`비밀번호는 최소 ${minLength}자 이상이어야 합니다.`);
  }

  if (!hasUpperCase) {
    errors.push('대문자를 포함해야 합니다.');
  }

  if (!hasLowerCase) {
    errors.push('소문자를 포함해야 합니다.');
  }

  if (!hasNumbers) {
    errors.push('숫자를 포함해야 합니다.');
  }

  if (!hasSpecialChar) {
    errors.push('특수문자를 포함해야 합니다.');
  }

  return {
    valid: errors.length === 0,
    errors,
    strength: [hasUpperCase, hasLowerCase, hasNumbers, hasSpecialChar].filter(Boolean).length,
  };
}

/**
 * 이메일 형식 검증
 */
export function validateEmail(email: string) {
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
  return emailRegex.test(email);
}

/**
 * 전화번호 형식 검증
 */
export function validatePhone(phone: string) {
  const phoneRegex = /^01[0-9]-?[0-9]{3,4}-?[0-9]{4}$/;
  return phoneRegex.test(phone.replace(/\s/g, ''));
}
