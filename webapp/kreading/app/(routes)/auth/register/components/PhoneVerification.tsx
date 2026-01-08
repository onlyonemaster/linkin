'use client';

import { useState } from 'react';
import VerificationTimer from './VerificationTimer';
import { autoFormatPhone, isValidPhoneFormat } from '@/lib/phone/validator';

interface PhoneVerificationProps {
  onVerified: (phone: string) => void;
  disabled?: boolean;
}

export default function PhoneVerification({ onVerified, disabled }: PhoneVerificationProps) {
  const [phone, setPhone] = useState('');
  const [code, setCode] = useState('');
  const [codeSent, setCodeSent] = useState(false);
  const [verified, setVerified] = useState(false);
  const [isLoading, setIsLoading] = useState(false);
  const [error, setError] = useState('');
  const [expiresAt, setExpiresAt] = useState<Date | null>(null);
  const [remainingAttempts, setRemainingAttempts] = useState(5);

  // 전화번호 입력 핸들러
  const handlePhoneChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const formatted = autoFormatPhone(e.target.value);
    setPhone(formatted);
    setError('');
  };

  // 인증번호 발송
  const handleSendCode = async () => {
    setError('');
    
    if (!isValidPhoneFormat(phone)) {
      setError('올바른 휴대폰 번호를 입력해주세요. (예: 010-1234-5678)');
      return;
    }

    setIsLoading(true);

    try {
      const response = await fetch('/api/auth/phone/send-code', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ phone }),
      });

      const data = await response.json();

      if (response.ok && data.success) {
        setCodeSent(true);
        setExpiresAt(new Date(data.data.expiresAt));
        alert('인증번호가 발송되었습니다.');
      } else {
        setError(data.error || '인증번호 발송에 실패했습니다.');
      }
    } catch (error) {
      console.error('Send code error:', error);
      setError('인증번호 발송 중 오류가 발생했습니다.');
    } finally {
      setIsLoading(false);
    }
  };

  // 인증번호 확인
  const handleVerifyCode = async () => {
    setError('');
    
    if (code.length !== 6) {
      setError('인증번호 6자리를 입력해주세요.');
      return;
    }

    setIsLoading(true);

    try {
      const response = await fetch('/api/auth/phone/verify-code', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify({ phone, code }),
      });

      const data = await response.json();

      if (response.ok && data.success) {
        setVerified(true);
        setCodeSent(false);
        onVerified(phone);
        alert('휴대폰 인증이 완료되었습니다.');
      } else {
        setError(data.error || '인증번호가 일치하지 않습니다.');
        if (data.remainingAttempts !== undefined) {
          setRemainingAttempts(data.remainingAttempts);
        }
      }
    } catch (error) {
      console.error('Verify code error:', error);
      setError('인증 확인 중 오류가 발생했습니다.');
    } finally {
      setIsLoading(false);
    }
  };

  // 재발송
  const handleResend = () => {
    setCodeSent(false);
    setCode('');
    setError('');
    setExpiresAt(null);
    setRemainingAttempts(5);
  };

  // 타이머 만료 핸들러
  const handleExpired = () => {
    setError('인증번호가 만료되었습니다. 다시 발송해주세요.');
    setCodeSent(false);
    setCode('');
  };

  return (
    <div className="space-y-3">
      <label className="block text-sm font-medium text-gray-700">
        휴대폰번호 <span className="text-red-500">*</span>
      </label>

      {/* 휴대폰 번호 입력 */}
      <div className="flex gap-2">
        <input
          type="tel"
          value={phone}
          onChange={handlePhoneChange}
          maxLength={13}
          disabled={verified || codeSent || disabled}
          className="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent disabled:bg-gray-100"
          placeholder="010-1234-5678"
        />
        
        {!verified && !codeSent && (
          <button
            type="button"
            onClick={handleSendCode}
            disabled={isLoading || !phone || disabled}
            className="px-4 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 disabled:bg-gray-400 disabled:cursor-not-allowed whitespace-nowrap"
          >
            {isLoading ? '발송 중...' : '인증번호 받기'}
          </button>
        )}
        
        {verified && (
          <div className="px-4 py-3 bg-green-100 text-green-700 font-medium rounded-lg whitespace-nowrap flex items-center">
            ✓ 인증 완료
          </div>
        )}
      </div>

      {/* 인증번호 입력 */}
      {codeSent && !verified && (
        <div className="space-y-2 pl-4 border-l-4 border-blue-500">
          <div className="flex items-center gap-2 text-sm text-gray-600">
            <span>인증번호를 입력해주세요</span>
            {expiresAt && (
              <VerificationTimer 
                expiresAt={expiresAt} 
                onExpired={handleExpired}
              />
            )}
          </div>
          
          <div className="flex gap-2">
            <input
              type="text"
              value={code}
              onChange={(e) => {
                const value = e.target.value.replace(/[^\d]/g, '').slice(0, 6);
                setCode(value);
                setError('');
              }}
              maxLength={6}
              disabled={isLoading || disabled}
              className="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
              placeholder="인증번호 6자리"
            />
            
            <button
              type="button"
              onClick={handleVerifyCode}
              disabled={isLoading || code.length !== 6 || disabled}
              className="px-4 py-3 bg-green-600 text-white font-medium rounded-lg hover:bg-green-700 disabled:bg-gray-400 disabled:cursor-not-allowed whitespace-nowrap"
            >
              {isLoading ? '확인 중...' : '확인'}
            </button>
            
            <button
              type="button"
              onClick={handleResend}
              disabled={isLoading || disabled}
              className="px-4 py-3 bg-gray-500 text-white font-medium rounded-lg hover:bg-gray-600 disabled:bg-gray-400 disabled:cursor-not-allowed whitespace-nowrap"
            >
              재발송
            </button>
          </div>
          
          {remainingAttempts < 5 && (
            <p className="text-sm text-yellow-600">
              남은 시도 횟수: {remainingAttempts}회
            </p>
          )}
        </div>
      )}

      {/* 오류 메시지 */}
      {error && (
        <div className="text-sm text-red-600 bg-red-50 border border-red-200 px-3 py-2 rounded">
          {error}
        </div>
      )}

      {/* 안내 문구 */}
      {!verified && !codeSent && (
        <p className="text-xs text-gray-500">
          본인 확인을 위해 휴대폰 인증이 필요합니다.
        </p>
      )}
    </div>
  );
}
