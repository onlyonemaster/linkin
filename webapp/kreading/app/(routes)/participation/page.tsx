'use client';

import { Metadata } from 'next';
import { useState } from 'react';
import Link from 'next/link';

export default function ParticipationPage() {
  const [formData, setFormData] = useState({
    name: '',
    email: '',
    phone: '',
    program: '',
    message: '',
  });
  const [isSubmitting, setIsSubmitting] = useState(false);
  const [submitStatus, setSubmitStatus] = useState<{
    type: 'success' | 'error' | null;
    message: string;
  }>({ type: null, message: '' });

  const handleChange = (e: React.ChangeEvent<HTMLInputElement | HTMLTextAreaElement | HTMLSelectElement>) => {
    const { name, value } = e.target;
    setFormData(prev => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (e: React.FormEvent) => {
    e.preventDefault();
    setIsSubmitting(true);
    setSubmitStatus({ type: null, message: '' });

    try {
      const response = await fetch('/api/contact', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(formData),
      });

      const data = await response.json();

      if (response.ok) {
        setSubmitStatus({
          type: 'success',
          message: '문의가 성공적으로 접수되었습니다. 빠른 시일 내에 답변드리겠습니다.',
        });
        setFormData({
          name: '',
          email: '',
          phone: '',
          program: '',
          message: '',
        });
      } else {
        throw new Error(data.error || '문의 제출에 실패했습니다.');
      }
    } catch (error) {
      setSubmitStatus({
        type: 'error',
        message: error instanceof Error ? error.message : '문의 제출 중 오류가 발생했습니다.',
      });
    } finally {
      setIsSubmitting(false);
    }
  };

  return (
    <main>
      {/* Hero Section */}
      <section className="bg-white py-16 md:py-24 bg-gradient-to-r from-primary-600 to-primary-800 text-white">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl ">
          <div className="py-16 text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-4">참여하기</h1>
            <p className="text-xl text-primary-100 max-w-2xl mx-auto">
              다양한 프로그램에 참여하여 함께 성장하세요
            </p>
          </div>
        </div>
      </section>

      {/* 참여 방법 */}
      <section className="bg-white py-16 md:py-24 ">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl ">
          <div className="text-center mb-12">
            <h2 className="text-3xl font-bold mb-4">참여 방법</h2>
            <p className="text-xl text-gray-600">
              간단한 절차로 프로그램에 참여할 수 있습니다
            </p>
          </div>

          <div className="grid md:grid-cols-4 gap-8 max-w-6xl mx-auto">
            <div className="text-center">
              <div className="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span className="text-3xl">1️⃣</span>
              </div>
              <h3 className="text-xl font-bold mb-2">프로그램 선택</h3>
              <p className="text-gray-600">관심 있는 프로그램을 선택하세요</p>
            </div>

            <div className="text-center">
              <div className="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span className="text-3xl">2️⃣</span>
              </div>
              <h3 className="text-xl font-bold mb-2">신청서 작성</h3>
              <p className="text-gray-600">간단한 신청서를 작성해주세요</p>
            </div>

            <div className="text-center">
              <div className="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span className="text-3xl">3️⃣</span>
              </div>
              <h3 className="text-xl font-bold mb-2">확인 및 승인</h3>
              <p className="text-gray-600">신청 내용을 검토 후 승인합니다</p>
            </div>

            <div className="text-center">
              <div className="w-16 h-16 bg-primary-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <span className="text-3xl">4️⃣</span>
              </div>
              <h3 className="text-xl font-bold mb-2">프로그램 참여</h3>
              <p className="text-gray-600">프로그램에 참여하세요</p>
            </div>
          </div>
        </div>
      </section>

      {/* 신청 가능 프로그램 */}
      <section className="bg-white py-16 md:py-24 bg-gray-50">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl ">
          <h2 className="text-3xl font-bold text-center mb-12">신청 가능 프로그램</h2>

          <div className="grid md:grid-cols-3 gap-8">
            {/* AI 교육 프로그램 */}
            <div className="bg-white rounded-lg p-8 shadow-lg">
              <div className="text-5xl mb-4">💻</div>
              <h3 className="text-xl font-bold mb-2">AI 교육 프로그램</h3>
              <p className="text-gray-600 mb-4">
                실무 중심의 AI 교육으로 미래를 준비합니다
              </p>
              <ul className="text-sm text-gray-600 space-y-2 mb-6">
                <li>• 수강 기간: 3개월</li>
                <li>• 수강료: 무료</li>
                <li>• 모집 인원: 20명</li>
              </ul>
              <Link
                href="/programs/education"
                className="block w-full bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors text-center"
              >
                상세보기
              </Link>
            </div>

            {/* 독서 토론 프로그램 */}
            <div className="bg-white rounded-lg p-8 shadow-lg">
              <div className="text-5xl mb-4">📚</div>
              <h3 className="text-xl font-bold mb-2">독서 토론 프로그램</h3>
              <p className="text-gray-600 mb-4">
                책을 통한 성장과 소통의 기회를 제공합니다
              </p>
              <ul className="text-sm text-gray-600 space-y-2 mb-6">
                <li>• 활동 기간: 2개월</li>
                <li>• 참가비: 무료</li>
                <li>• 모집 인원: 15명</li>
              </ul>
              <Link
                href="/programs/culture"
                className="block w-full bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors text-center"
              >
                상세보기
              </Link>
            </div>

            {/* 문화 행사 */}
            <div className="bg-white rounded-lg p-8 shadow-lg">
              <div className="text-5xl mb-4">🎭</div>
              <h3 className="text-xl font-bold mb-2">문화 행사</h3>
              <p className="text-gray-600 mb-4">
                다채로운 문화 행사로 함께 즐기고 배웁니다
              </p>
              <ul className="text-sm text-gray-600 space-y-2 mb-6">
                <li>• 행사 일정: 월 1회</li>
                <li>• 참가비: 무료</li>
                <li>• 모집 인원: 30명</li>
              </ul>
              <Link
                href="/community/events"
                className="block w-full bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors text-center"
              >
                상세보기
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* 문의하기 폼 */}
      <section className="bg-white py-16 md:py-24 ">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl ">
          <div className="max-w-3xl mx-auto">
            <div className="text-center mb-12">
              <h2 className="text-3xl font-bold mb-4">문의하기</h2>
              <p className="text-gray-600">
                프로그램에 대해 궁금한 사항이 있으시면 언제든지 문의해주세요
              </p>
            </div>

            <div className="grid md:grid-cols-2 gap-8 mb-12">
              <div className="bg-gradient-to-br from-primary-50 to-primary-100 rounded-lg p-6">
                <div className="flex items-start mb-4">
                  <div className="flex-shrink-0">
                    <svg className="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                    </svg>
                  </div>
                  <div className="ml-4">
                    <h3 className="font-bold text-gray-900 mb-1">전화</h3>
                    <p className="text-gray-700">031-764-1883</p>
                  </div>
                </div>
              </div>

              <div className="bg-gradient-to-br from-primary-50 to-primary-100 rounded-lg p-6">
                <div className="flex items-start mb-4">
                  <div className="flex-shrink-0">
                    <svg className="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                  </div>
                  <div className="ml-4">
                    <h3 className="font-bold text-gray-900 mb-1">이메일</h3>
                    <p className="text-gray-700">1pagebook@naver.com</p>
                  </div>
                </div>
              </div>

              <div className="bg-gradient-to-br from-primary-50 to-primary-100 rounded-lg p-6">
                <div className="flex items-start mb-4">
                  <div className="flex-shrink-0">
                    <svg className="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                  </div>
                  <div className="ml-4">
                    <h3 className="font-bold text-gray-900 mb-1">운영 시간</h3>
                    <p className="text-gray-700">평일 09:00 - 18:00</p>
                  </div>
                </div>
              </div>

              <div className="bg-gradient-to-br from-primary-50 to-primary-100 rounded-lg p-6">
                <div className="flex items-start mb-4">
                  <div className="flex-shrink-0">
                    <svg className="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                  </div>
                  <div className="ml-4">
                    <h3 className="font-bold text-gray-900 mb-1">주소</h3>
                    <p className="text-gray-700 text-sm">서울시 송파구 양재대로 60길 3-17 태경빌딩</p>
                  </div>
                </div>
              </div>
            </div>

            {/* 문의 폼 */}
            <div className="bg-white rounded-lg border-2 border-gray-200 p-8 shadow-lg">
              <h3 className="text-xl font-bold mb-6 text-gray-900">온라인 문의하기</h3>
              
              <form onSubmit={handleSubmit} className="space-y-6">
                <div className="grid md:grid-cols-2 gap-6">
                  <div>
                    <label htmlFor="name" className="block text-sm font-medium text-gray-700 mb-2">
                      이름 <span className="text-red-500">*</span>
                    </label>
                    <input
                      type="text"
                      id="name"
                      name="name"
                      value={formData.name}
                      onChange={handleChange}
                      required
                      className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                      placeholder="홍길동"
                    />
                  </div>

                  <div>
                    <label htmlFor="email" className="block text-sm font-medium text-gray-700 mb-2">
                      이메일 <span className="text-red-500">*</span>
                    </label>
                    <input
                      type="email"
                      id="email"
                      name="email"
                      value={formData.email}
                      onChange={handleChange}
                      required
                      className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                      placeholder="example@email.com"
                    />
                  </div>
                </div>

                <div className="grid md:grid-cols-2 gap-6">
                  <div>
                    <label htmlFor="phone" className="block text-sm font-medium text-gray-700 mb-2">
                      연락처 <span className="text-red-500">*</span>
                    </label>
                    <input
                      type="tel"
                      id="phone"
                      name="phone"
                      value={formData.phone}
                      onChange={handleChange}
                      required
                      className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                      placeholder="010-1234-5678"
                    />
                  </div>

                  <div>
                    <label htmlFor="program" className="block text-sm font-medium text-gray-700 mb-2">
                      관심 프로그램 <span className="text-red-500">*</span>
                    </label>
                    <select
                      id="program"
                      name="program"
                      value={formData.program}
                      onChange={handleChange}
                      required
                      className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors"
                    >
                      <option value="">선택해주세요</option>
                      <option value="ai-education">AI 교육 프로그램</option>
                      <option value="reading">독서 토론 프로그램</option>
                      <option value="culture">문화 행사</option>
                      <option value="research">연구 활동</option>
                      <option value="other">기타</option>
                    </select>
                  </div>
                </div>

                <div>
                  <label htmlFor="message" className="block text-sm font-medium text-gray-700 mb-2">
                    문의 내용 <span className="text-red-500">*</span>
                  </label>
                  <textarea
                    id="message"
                    name="message"
                    value={formData.message}
                    onChange={handleChange}
                    required
                    rows={6}
                    className="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors resize-none"
                    placeholder="문의하실 내용을 자세히 적어주세요"
                  />
                </div>

                {submitStatus.type && (
                  <div
                    className={`p-4 rounded-lg ${
                      submitStatus.type === 'success'
                        ? 'bg-green-50 border border-green-200 text-green-800'
                        : 'bg-red-50 border border-red-200 text-red-800'
                    }`}
                  >
                    <div className="flex items-start">
                      {submitStatus.type === 'success' ? (
                        <svg className="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                          <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                        </svg>
                      ) : (
                        <svg className="w-5 h-5 mr-2 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                          <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clipRule="evenodd" />
                        </svg>
                      )}
                      <p>{submitStatus.message}</p>
                    </div>
                  </div>
                )}

                <button
                  type="submit"
                  disabled={isSubmitting}
                  className={`w-full py-4 rounded-lg font-semibold text-white transition-colors ${
                    isSubmitting
                      ? 'bg-gray-400 cursor-not-allowed'
                      : 'bg-primary-600 hover:bg-primary-700'
                  }`}
                >
                  {isSubmitting ? (
                    <span className="flex items-center justify-center">
                      <svg className="animate-spin -ml-1 mr-3 h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                        <circle className="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" strokeWidth="4"></circle>
                        <path className="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                      </svg>
                      제출 중...
                    </span>
                  ) : (
                    '문의하기'
                  )}
                </button>

                <p className="text-sm text-gray-500 text-center">
                  제출하신 문의사항은 영업일 기준 1~2일 내에 답변드립니다.
                </p>
              </form>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
