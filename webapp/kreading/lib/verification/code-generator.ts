/**
 * 인증번호 생성 유틸리티
 */

/**
 * 6자리 랜덤 인증번호 생성
 */
export function generateVerificationCode(): string {
  // 100000 ~ 999999 범위의 랜덤 숫자
  const code = Math.floor(100000 + Math.random() * 900000);
  return code.toString();
}

/**
 * 더 안전한 인증번호 생성 (crypto 사용)
 */
export function generateSecureVerificationCode(): string {
  if (typeof window !== 'undefined') {
    // 브라우저 환경
    const array = new Uint32Array(1);
    crypto.getRandomValues(array);
    const num = (array[0] % 900000) + 100000;
    return num.toString();
  } else {
    // Node.js 환경
    const crypto = require('crypto');
    const bytes = crypto.randomBytes(3);
    const num = (parseInt(bytes.toString('hex'), 16) % 900000) + 100000;
    return num.toString();
  }
}
