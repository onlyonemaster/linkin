import { useState } from 'react';

const RegistrationForm = () => {
  const [formData, setFormData] = useState({
    // 기본 정보
    name: '',
    email: '',
    phone: '',
    // 상세 정보
    company: '',
    position: '',
    participantType: '',
    purpose: '',
    message: '',
  });

  const [isSubmitted, setIsSubmitted] = useState(false);

  const participantTypes = [
    { value: 'enterprise', label: '🏢 기업체 (대표/임원/팀장)' },
    { value: 'coder', label: '💻 AI코더 (초급~전문가)' },
    { value: 'superdev', label: '⚡ 슈퍼개발자 (시니어)' },
    { value: 'student', label: '🎓 교육 수강생' },
    { value: 'general', label: '🌟 AI 초보/일반인' },
  ];

  const handleChange = (e) => {
    const { name, value } = e.target;
    setFormData(prev => ({
      ...prev,
      [name]: value
    }));
  };

  const handleSubmit = (e) => {
    e.preventDefault();
    
    // 여기에 실제 폼 제출 로직 추가 (API 호출 등)
    console.log('Form submitted:', formData);
    
    // 성공 메시지 표시
    setIsSubmitted(true);
    
    // 3초 후 폼 초기화
    setTimeout(() => {
      setIsSubmitted(false);
      setFormData({
        name: '',
        email: '',
        phone: '',
        company: '',
        position: '',
        participantType: '',
        purpose: '',
        message: '',
      });
    }, 3000);
  };

  if (isSubmitted) {
    return (
      <section id="registration" className="py-20 bg-gradient-to-br from-green-50 to-emerald-50">
        <div className="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="bg-white rounded-3xl shadow-2xl p-12 text-center">
            <div className="text-6xl mb-6 animate-bounce">🎉</div>
            <h3 className="text-3xl font-bold text-gray-900 mb-4">
              신청이 완료되었습니다!
            </h3>
            <p className="text-xl text-gray-600 mb-6">
              등록하신 이메일로 확인 메일을 발송했습니다.
            </p>
            <div className="flex items-center justify-center gap-2 text-green-600">
              <svg className="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
              </svg>
              <span className="font-semibold">신청 완료</span>
            </div>
          </div>
        </div>
      </section>
    );
  }

  return (
    <section id="registration" className="py-20 bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50">
      <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="text-center mb-12">
          <h2 className="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">
            <span className="gradient-text">무료 참가신청</span>
          </h2>
          <p className="text-xl text-gray-600">
            지금 신청하고 AI 코딩 페스티벌의 주인공이 되세요!
          </p>
        </div>

        {/* Form */}
        <form onSubmit={handleSubmit} className="bg-white rounded-3xl shadow-2xl p-8 sm:p-12">
          {/* 기본 정보 섹션 */}
          <div className="mb-10">
            <h3 className="text-2xl font-bold text-gray-900 mb-6 flex items-center">
              <span className="w-8 h-8 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-full flex items-center justify-center text-white text-sm mr-3">1</span>
              기본 정보
            </h3>
            
            <div className="space-y-6">
              {/* 이름 */}
              <div>
                <label htmlFor="name" className="block text-sm font-semibold text-gray-700 mb-2">
                  이름 <span className="text-red-500">*</span>
                </label>
                <input
                  type="text"
                  id="name"
                  name="name"
                  required
                  value={formData.name}
                  onChange={handleChange}
                  className="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all"
                  placeholder="홍길동"
                />
              </div>

              {/* 이메일 */}
              <div>
                <label htmlFor="email" className="block text-sm font-semibold text-gray-700 mb-2">
                  이메일 <span className="text-red-500">*</span>
                </label>
                <input
                  type="email"
                  id="email"
                  name="email"
                  required
                  value={formData.email}
                  onChange={handleChange}
                  className="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all"
                  placeholder="example@email.com"
                />
              </div>

              {/* 연락처 */}
              <div>
                <label htmlFor="phone" className="block text-sm font-semibold text-gray-700 mb-2">
                  연락처 <span className="text-red-500">*</span>
                </label>
                <input
                  type="tel"
                  id="phone"
                  name="phone"
                  required
                  value={formData.phone}
                  onChange={handleChange}
                  className="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all"
                  placeholder="010-1234-5678"
                />
              </div>
            </div>
          </div>

          {/* 상세 정보 섹션 */}
          <div className="mb-10 pt-10 border-t-2 border-gray-100">
            <h3 className="text-2xl font-bold text-gray-900 mb-6 flex items-center">
              <span className="w-8 h-8 bg-gradient-to-r from-purple-500 to-pink-500 rounded-full flex items-center justify-center text-white text-sm mr-3">2</span>
              상세 정보
            </h3>
            
            <div className="space-y-6">
              {/* 회사/소속 */}
              <div>
                <label htmlFor="company" className="block text-sm font-semibold text-gray-700 mb-2">
                  회사/소속 (선택)
                </label>
                <input
                  type="text"
                  id="company"
                  name="company"
                  value={formData.company}
                  onChange={handleChange}
                  className="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all"
                  placeholder="회사명 또는 학교명"
                />
              </div>

              {/* 직급/직책 */}
              <div>
                <label htmlFor="position" className="block text-sm font-semibold text-gray-700 mb-2">
                  직급/직책 (선택)
                </label>
                <input
                  type="text"
                  id="position"
                  name="position"
                  value={formData.position}
                  onChange={handleChange}
                  className="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all"
                  placeholder="예: 대표, 개발자, 학생 등"
                />
              </div>

              {/* 참가자 유형 */}
              <div>
                <label htmlFor="participantType" className="block text-sm font-semibold text-gray-700 mb-2">
                  참가자 유형 <span className="text-red-500">*</span>
                </label>
                <select
                  id="participantType"
                  name="participantType"
                  required
                  value={formData.participantType}
                  onChange={handleChange}
                  className="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all bg-white"
                >
                  <option value="">선택해주세요</option>
                  {participantTypes.map(type => (
                    <option key={type.value} value={type.value}>
                      {type.label}
                    </option>
                  ))}
                </select>
              </div>

              {/* 참가 목적 */}
              <div>
                <label htmlFor="purpose" className="block text-sm font-semibold text-gray-700 mb-2">
                  참가 목적 <span className="text-red-500">*</span>
                </label>
                <textarea
                  id="purpose"
                  name="purpose"
                  required
                  rows="4"
                  value={formData.purpose}
                  onChange={handleChange}
                  className="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all resize-none"
                  placeholder="이 세미나에 참가하려는 목적이나 기대하는 점을 간단히 적어주세요."
                />
              </div>

              {/* 기타 문의사항 */}
              <div>
                <label htmlFor="message" className="block text-sm font-semibold text-gray-700 mb-2">
                  기타 문의사항 (선택)
                </label>
                <textarea
                  id="message"
                  name="message"
                  rows="3"
                  value={formData.message}
                  onChange={handleChange}
                  className="w-full px-4 py-3 border-2 border-gray-300 rounded-lg focus:border-purple-500 focus:ring-2 focus:ring-purple-200 outline-none transition-all resize-none"
                  placeholder="궁금하신 점이나 요청사항을 자유롭게 적어주세요."
                />
              </div>
            </div>
          </div>

          {/* 제출 버튼 */}
          <div className="text-center pt-6">
            <button
              type="submit"
              className="w-full sm:w-auto px-12 py-4 bg-gradient-to-r from-indigo-600 via-purple-600 to-pink-600 text-white font-bold text-lg rounded-full shadow-xl hover:shadow-2xl transform hover:scale-105 transition-all duration-300"
            >
              신청 완료하기 🚀
            </button>
            <p className="mt-4 text-sm text-gray-500">
              * 표시는 필수 입력 항목입니다
            </p>
          </div>
        </form>

        {/* Additional Info */}
        <div className="mt-8 text-center">
          <p className="text-gray-600">
            📧 문의사항이 있으신가요? <a href="mailto:contact@example.com" className="text-purple-600 hover:text-purple-700 font-semibold">contact@example.com</a>
          </p>
        </div>
      </div>
    </section>
  );
};

export default RegistrationForm;
