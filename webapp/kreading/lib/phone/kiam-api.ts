/**
 * KIAM API 클라이언트
 * KIAM.KR 휴대폰 인증 시스템 API 연동
 * 실제 엔드포인트: /ajax/check_sms.php (mode=send_sms)
 */

interface KiamApiConfig {
  baseUrl: string;
  timeout: number;
}

interface SendSMSParams {
  phone: string;
  message: string;
}

interface KiamSMSResponse {
  result: string;   // 'success' | 'fail'
  msg: string;      // 결과 메시지
}

export class KiamApiClient {
  private config: KiamApiConfig;
  
  constructor() {
    this.config = {
      baseUrl: process.env.KIAM_API_BASE_URL || 'https://kiam.kr',
      timeout: 10000  // 10초
    };
  }
  
  /**
   * KIAM API를 통해 SMS 발송
   * 실제 엔드포인트: /ajax/check_sms.php
   * @param params 발송 파라미터 (phone, message)
   * @returns 발송 성공 여부
   */
  async sendSMS(params: SendSMSParams): Promise<boolean> {
    try {
      // 전화번호에서 하이픈 제거
      const cleanPhone = params.phone.replace(/-/g, '');
      
      console.log('[KIAM API] Sending SMS via /ajax/check_sms.php:', {
        rphone: cleanPhone,
        message_length: params.message.length
      });
      
      const controller = new AbortController();
      const timeoutId = setTimeout(() => controller.abort(), this.config.timeout);
      
      // FormData 생성 (실제 API는 application/x-www-form-urlencoded 형식 사용)
      const formData = new URLSearchParams();
      formData.append('mode', 'send_sms');
      formData.append('rphone', cleanPhone);
      formData.append('smsType', 'S');  // S: SMS, L: LMS
      
      const response = await fetch(`${this.config.baseUrl}/ajax/check_sms.php`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData.toString(),
        signal: controller.signal
      });
      
      clearTimeout(timeoutId);
      
      if (!response.ok) {
        throw new Error(`KIAM API HTTP error: ${response.status} ${response.statusText}`);
      }
      
      // 응답은 JSON 형식
      const data: KiamSMSResponse = await response.json();
      
      console.log('[KIAM API] Response:', data);
      
      if (data.result === 'success') {
        console.log(`[KIAM API] SMS sent successfully to ${cleanPhone}: ${data.msg}`);
        return true;
      } else {
        throw new Error(data.msg || 'SMS 발송에 실패했습니다.');
      }
      
    } catch (error) {
      console.error('[KIAM API] SMS send failed:', error);
      
      if (error instanceof Error) {
        if (error.name === 'AbortError') {
          throw new Error('SMS 발송 시간이 초과되었습니다.');
        } else if (error.message.includes('fetch')) {
          throw new Error('SMS 발송 서버에 연결할 수 없습니다.');
        } else if (error.message.includes('1일 5번까지')) {
          // KIAM API가 반환하는 일일 제한 메시지
          throw error;
        }
      }
      
      throw new Error('SMS 발송에 실패했습니다. 잠시 후 다시 시도해주세요.');
    }
  }
  
  /**
   * KIAM API를 통해 인증번호 확인
   * 실제 엔드포인트: /ajax/check_sms.php (mode=check_sms)
   * @param phone 전화번호
   * @param code 인증번호
   * @returns 인증 성공 여부
   */
  async verifySMS(phone: string, code: string): Promise<boolean> {
    try {
      const cleanPhone = phone.replace(/-/g, '');
      
      console.log('[KIAM API] Verifying SMS code:', {
        rphone: cleanPhone,
        code_length: code.length
      });
      
      const controller = new AbortController();
      const timeoutId = setTimeout(() => controller.abort(), this.config.timeout);
      
      const formData = new URLSearchParams();
      formData.append('mode', 'check_sms');
      formData.append('rphone', cleanPhone);
      formData.append('rnum', code);
      
      const response = await fetch(`${this.config.baseUrl}/ajax/check_sms.php`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: formData.toString(),
        signal: controller.signal
      });
      
      clearTimeout(timeoutId);
      
      if (!response.ok) {
        throw new Error(`KIAM API HTTP error: ${response.status}`);
      }
      
      const data: KiamSMSResponse = await response.json();
      
      console.log('[KIAM API] Verification response:', data);
      
      return data.result === 'success';
      
    } catch (error) {
      console.error('[KIAM API] Verification failed:', error);
      return false;
    }
  }
  
  /**
   * API 연결 테스트
   * @returns 연결 성공 여부
   */
  async testConnection(): Promise<boolean> {
    try {
      const controller = new AbortController();
      const timeoutId = setTimeout(() => controller.abort(), 5000);
      
      const response = await fetch(`${this.config.baseUrl}`, {
        method: 'HEAD',
        signal: controller.signal
      });
      
      clearTimeout(timeoutId);
      return response.ok;
    } catch {
      return false;
    }
  }
}

// 싱글톤 인스턴스
let kiamApiInstance: KiamApiClient | null = null;

export function getKiamApiClient(): KiamApiClient {
  if (!kiamApiInstance) {
    kiamApiInstance = new KiamApiClient();
  }
  return kiamApiInstance;
}

// 간편한 사용을 위한 헬퍼 함수
export async function sendSMS(params: SendSMSParams): Promise<boolean> {
  const client = getKiamApiClient();
  return client.sendSMS(params);
}

// 인증번호 확인 헬퍼 함수
export async function verifySMS(phone: string, code: string): Promise<boolean> {
  const client = getKiamApiClient();
  return client.verifySMS(phone, code);
}

// API 연결 테스트
export async function testKiamConnection(): Promise<boolean> {
  const client = getKiamApiClient();
  return client.testConnection();
}
