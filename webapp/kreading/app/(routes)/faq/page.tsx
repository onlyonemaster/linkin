'use client';

import { useState } from 'react';

interface FAQItem {
  id: number;
  category: string;
  question: string;
  answer: string;
}

const faqData: FAQItem[] = [
  // 일반 문의
  {
    id: 1,
    category: '일반',
    question: '국민독서인지문화원은 어떤 기관인가요?',
    answer: '국민독서인지문화원은 문화체육관광부 산하법인으로, AI 시대를 선도하는 교육·문화 기관입니다. AI 교육, 독서 문화, 연구 활동을 통한 역량 강화를 목표로 하고 있습니다.',
  },
  {
    id: 2,
    category: '일반',
    question: '어떤 프로그램을 운영하나요?',
    answer: 'AI 교육 프로그램, 독서 토론 프로그램, 문화 행사, 연구 활동 등 다양한 프로그램을 운영하고 있습니다. 각 프로그램은 무료로 제공되며, 정기적으로 모집합니다.',
  },
  {
    id: 3,
    category: '일반',
    question: '운영 시간은 어떻게 되나요?',
    answer: '평일 09:00 - 18:00에 운영합니다. 주말 및 공휴일은 휴무입니다.',
  },
  {
    id: 4,
    category: '일반',
    question: '찾아오시는 길은 어디인가요?',
    answer: '서울시 송파구 양재대로 60길 3-17 태경빌딩에 위치해 있습니다. 자세한 위치는 "기관소개 > 오시는 길" 페이지를 참고해주세요.',
  },
  
  // 프로그램 신청
  {
    id: 5,
    category: '프로그램 신청',
    question: 'AI 교육 프로그램은 어떻게 신청하나요?',
    answer: '홈페이지 "참여하기" 페이지에서 온라인으로 신청하실 수 있습니다. 신청서를 작성하시면 담당자가 검토 후 개별 연락드립니다.',
  },
  {
    id: 6,
    category: '프로그램 신청',
    question: '프로그램 참가비가 있나요?',
    answer: '모든 프로그램은 무료로 제공됩니다. 다만, 일부 특별 프로그램의 경우 재료비나 교재비가 발생할 수 있으며, 이는 사전에 공지됩니다.',
  },
  {
    id: 7,
    category: '프로그램 신청',
    question: '프로그램 신청 후 취소할 수 있나요?',
    answer: '네, 프로그램 시작 3일 전까지 취소 가능합니다. 취소를 원하시면 전화(031-764-1883) 또는 이메일(1pagebook@naver.com)로 연락주시기 바랍니다.',
  },
  {
    id: 8,
    category: '프로그램 신청',
    question: '프로그램 모집 인원은 어떻게 되나요?',
    answer: 'AI 교육 프로그램은 20명, 독서 토론 프로그램은 15명, 문화 행사는 30명을 모집합니다. 선착순 마감되므로 서둘러 신청해주세요.',
  },
  
  // AI 교육
  {
    id: 9,
    category: 'AI 교육',
    question: 'AI 교육 프로그램 수강 기간은 얼마나 되나요?',
    answer: 'AI 교육 프로그램은 3개월 과정입니다. 주 2회, 회당 2시간씩 진행됩니다.',
  },
  {
    id: 10,
    category: 'AI 교육',
    question: 'AI 교육을 받기 위한 사전 지식이 필요한가요?',
    answer: '기초 과정은 사전 지식이 없어도 수강 가능합니다. 중급, 고급 과정은 기초 과정 이수 또는 관련 경험이 있으신 분을 대상으로 합니다.',
  },
  {
    id: 11,
    category: 'AI 교육',
    question: 'AI 교육 수료증이 발급되나요?',
    answer: '네, 전체 과정의 80% 이상 출석하신 분께 수료증을 발급해드립니다.',
  },
  
  // 독서 프로그램
  {
    id: 12,
    category: '독서 프로그램',
    question: '독서 토론 프로그램은 어떻게 진행되나요?',
    answer: '매달 선정된 도서를 읽고 함께 토론하는 형식으로 진행됩니다. 활동 기간은 2개월이며, 주 1회 모임을 갖습니다.',
  },
  {
    id: 13,
    category: '독서 프로그램',
    question: '도서는 직접 구매해야 하나요?',
    answer: '기관에서 도서를 대여해드립니다. 단, 분실 시 변상해야 하므로 주의해주세요.',
  },
  
  // 문화 행사
  {
    id: 14,
    category: '문화 행사',
    question: '문화 행사는 어떤 것들이 있나요?',
    answer: '월 1회 다양한 문화 행사를 진행합니다. 강연, 공연 관람, 전시회 방문, 체험 활동 등이 있으며, 매달 홈페이지 "소통 > 행사" 페이지에서 안내합니다.',
  },
  {
    id: 15,
    category: '문화 행사',
    question: '가족과 함께 참여할 수 있나요?',
    answer: '일부 행사는 가족 동반이 가능합니다. 행사별로 참가 조건이 다르므로, 상세 공지를 확인해주세요.',
  },
  
  // 회원 가입
  {
    id: 16,
    category: '회원 가입',
    question: '회원 가입은 어떻게 하나요?',
    answer: '홈페이지 우측 상단의 "로그인" 버튼을 클릭한 후, "회원가입" 링크를 통해 가입하실 수 있습니다.',
  },
  {
    id: 17,
    category: '회원 가입',
    question: '회원 가입 시 비용이 드나요?',
    answer: '회원 가입은 무료입니다. 누구나 무료로 가입하여 다양한 프로그램에 참여하실 수 있습니다.',
  },
  
  // 기타
  {
    id: 18,
    category: '기타',
    question: '주차장이 있나요?',
    answer: '건물 내 주차장을 이용하실 수 있습니다. 다만, 주차 공간이 제한적이므로 가급적 대중교통을 이용해주시기 바랍니다.',
  },
  {
    id: 19,
    category: '기타',
    question: '문의는 어떻게 하나요?',
    answer: '전화(031-764-1883), 이메일(1pagebook@naver.com), 또는 홈페이지 "참여하기" 페이지의 온라인 문의 폼을 이용하실 수 있습니다.',
  },
  {
    id: 20,
    category: '기타',
    question: '자원봉사나 강사 지원은 어떻게 하나요?',
    answer: '이메일(1pagebook@naver.com)로 이력서와 함께 지원 분야를 보내주시면 검토 후 연락드립니다.',
  },
];

const categories = ['전체', '일반', '프로그램 신청', 'AI 교육', '독서 프로그램', '문화 행사', '회원 가입', '기타'];

export default function FAQPage() {
  const [activeCategory, setActiveCategory] = useState('전체');
  const [openItems, setOpenItems] = useState<number[]>([]);
  const [searchQuery, setSearchQuery] = useState('');

  const filteredFAQs = faqData.filter((faq) => {
    const matchesCategory = activeCategory === '전체' || faq.category === activeCategory;
    const matchesSearch = 
      faq.question.toLowerCase().includes(searchQuery.toLowerCase()) ||
      faq.answer.toLowerCase().includes(searchQuery.toLowerCase());
    return matchesCategory && matchesSearch;
  });

  const toggleItem = (id: number) => {
    setOpenItems((prev) =>
      prev.includes(id) ? prev.filter((item) => item !== id) : [...prev, id]
    );
  };

  return (
    <main>
      {/* Hero Section */}
      <section className="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-16 md:py-24">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-4">자주 묻는 질문</h1>
            <p className="text-xl text-primary-100 max-w-2xl mx-auto">
              궁금하신 사항을 빠르게 찾아보세요
            </p>
          </div>
        </div>
      </section>

      {/* Search Bar */}
      <section className="bg-white py-8 border-b border-gray-200">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
          <div className="relative">
            <input
              type="text"
              placeholder="질문을 검색하세요..."
              value={searchQuery}
              onChange={(e) => setSearchQuery(e.target.value)}
              className="w-full px-6 py-4 pl-12 border-2 border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 transition-colors text-lg"
            />
            <svg
              className="absolute left-4 top-1/2 transform -translate-y-1/2 w-6 h-6 text-gray-400"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth={2}
                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"
              />
            </svg>
          </div>
        </div>
      </section>

      {/* Category Tabs */}
      <section className="bg-gray-50 py-6">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="flex flex-wrap gap-3 justify-center">
            {categories.map((category) => (
              <button
                key={category}
                onClick={() => setActiveCategory(category)}
                className={`px-6 py-2.5 rounded-full font-medium transition-all ${
                  activeCategory === category
                    ? 'bg-primary-600 text-white shadow-lg'
                    : 'bg-white text-gray-700 hover:bg-gray-100'
                }`}
              >
                {category}
              </button>
            ))}
          </div>
        </div>
      </section>

      {/* FAQ List */}
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
          {filteredFAQs.length === 0 ? (
            <div className="text-center py-12">
              <p className="text-gray-500 text-lg">검색 결과가 없습니다.</p>
            </div>
          ) : (
            <div className="space-y-4">
              {filteredFAQs.map((faq) => (
                <div
                  key={faq.id}
                  className="bg-white border-2 border-gray-200 rounded-xl overflow-hidden hover:border-primary-500 transition-colors"
                >
                  <button
                    onClick={() => toggleItem(faq.id)}
                    className="w-full px-6 py-5 text-left flex items-center justify-between hover:bg-gray-50 transition-colors"
                  >
                    <div className="flex items-start gap-4 flex-1">
                      <span className="flex-shrink-0 w-8 h-8 bg-primary-100 text-primary-600 rounded-full flex items-center justify-center font-bold">
                        Q
                      </span>
                      <div>
                        <span className="inline-block px-3 py-1 bg-primary-100 text-primary-700 text-xs font-medium rounded-full mb-2">
                          {faq.category}
                        </span>
                        <p className="text-lg font-semibold text-gray-900">
                          {faq.question}
                        </p>
                      </div>
                    </div>
                    <svg
                      className={`w-6 h-6 text-gray-400 transition-transform flex-shrink-0 ml-4 ${
                        openItems.includes(faq.id) ? 'rotate-180' : ''
                      }`}
                      fill="none"
                      stroke="currentColor"
                      viewBox="0 0 24 24"
                    >
                      <path
                        strokeLinecap="round"
                        strokeLinejoin="round"
                        strokeWidth={2}
                        d="M19 9l-7 7-7-7"
                      />
                    </svg>
                  </button>
                  {openItems.includes(faq.id) && (
                    <div className="px-6 pb-5 pl-18">
                      <div className="flex items-start gap-4">
                        <span className="flex-shrink-0 w-8 h-8 bg-green-100 text-green-600 rounded-full flex items-center justify-center font-bold">
                          A
                        </span>
                        <p className="text-gray-700 leading-relaxed pt-1">
                          {faq.answer}
                        </p>
                      </div>
                    </div>
                  )}
                </div>
              ))}
            </div>
          )}
        </div>
      </section>

      {/* Contact Section */}
      <section className="bg-gradient-to-br from-primary-50 to-primary-100 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
          <div className="text-center">
            <h2 className="text-3xl font-bold text-gray-900 mb-4">
              찾으시는 답변이 없으신가요?
            </h2>
            <p className="text-gray-700 mb-8">
              언제든지 문의해주세요. 빠른 시일 내에 답변드리겠습니다.
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center">
              <a
                href="tel:031-764-1883"
                className="inline-flex items-center justify-center px-8 py-4 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors font-medium"
              >
                <svg
                  className="w-5 h-5 mr-2"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    strokeWidth={2}
                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                  />
                </svg>
                전화 문의
              </a>
              <a
                href="mailto:1pagebook@naver.com"
                className="inline-flex items-center justify-center px-8 py-4 bg-white text-primary-600 border-2 border-primary-600 rounded-lg hover:bg-primary-50 transition-colors font-medium"
              >
                <svg
                  className="w-5 h-5 mr-2"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    strokeWidth={2}
                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                  />
                </svg>
                이메일 문의
              </a>
              <a
                href="/participation"
                className="inline-flex items-center justify-center px-8 py-4 bg-white text-primary-600 border-2 border-primary-600 rounded-lg hover:bg-primary-50 transition-colors font-medium"
              >
                <svg
                  className="w-5 h-5 mr-2"
                  fill="none"
                  stroke="currentColor"
                  viewBox="0 0 24 24"
                >
                  <path
                    strokeLinecap="round"
                    strokeLinejoin="round"
                    strokeWidth={2}
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                  />
                </svg>
                온라인 문의
              </a>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
