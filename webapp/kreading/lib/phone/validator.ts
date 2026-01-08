/**
 * 전화번호 유효성 검증 및 포맷팅 유틸리티
 */

/**
 * 전화번호 형식 검증 (010-XXXX-XXXX)
 */
export function isValidPhoneFormat(phone: string): boolean {
  const regex = /^010-\d{4}-\d{4}$/;
  return regex.test(phone);
}

/**
 * 전화번호에서 숫자만 추출
 */
export function sanitizePhone(phone: string): string {
  return phone.replace(/[^\d]/g, '');
}

/**
 * 전화번호 포맷팅 (010-XXXX-XXXX)
 */
export function formatPhone(phone: string): string {
  const sanitized = sanitizePhone(phone);
  
  if (sanitized.length !== 11) {
    throw new Error('전화번호는 11자리여야 합니다.');
  }
  
  if (!sanitized.startsWith('010')) {
    throw new Error('010으로 시작하는 번호만 가능합니다.');
  }
  
  return `${sanitized.slice(0, 3)}-${sanitized.slice(3, 7)}-${sanitized.slice(7)}`;
}

/**
 * 전화번호 자동 포맷팅 (입력 중)
 */
export function autoFormatPhone(value: string): string {
  const numbers = value.replace(/[^\d]/g, '');
  
  if (numbers.length <= 3) {
    return numbers;
  } else if (numbers.length <= 7) {
    return `${numbers.slice(0, 3)}-${numbers.slice(3)}`;
  } else {
    return `${numbers.slice(0, 3)}-${numbers.slice(3, 7)}-${numbers.slice(7, 11)}`;
  }
}
