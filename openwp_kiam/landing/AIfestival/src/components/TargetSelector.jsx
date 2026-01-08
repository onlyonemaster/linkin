import { useState } from 'react';

const TargetSelector = ({ onTargetSelect }) => {
  const [hoveredCard, setHoveredCard] = useState(null);

  const targets = [
    {
      id: 'enterprise',
      icon: '🏢',
      title: '기업체',
      subtitle: '대표 · 임원 · 팀장',
      color: 'from-blue-500 to-cyan-500',
      description: 'AI 기술자 매칭 & 업무 자동화 솔루션',
      benefits: ['AI 개발자 매칭', '업무 자동화 컨설팅', '무료 데모 체험']
    },
    {
      id: 'coder',
      icon: '💻',
      title: 'AI코더',
      subtitle: '초급 ~ 전문가',
      color: 'from-purple-500 to-pink-500',
      description: '포트폴리오 전시 & 프로젝트 매칭',
      benefits: ['실적물 쇼케이스', '기업 매칭', '수익화 전략']
    },
    {
      id: 'superdev',
      icon: '⚡',
      title: '슈퍼개발자',
      subtitle: '시니어 엔지니어',
      color: 'from-yellow-500 to-orange-500',
      description: '기술 세션 & 고급 프로젝트 매칭',
      benefits: ['발표 무대', '멘토링 기회', '고급 프로젝트']
    },
    {
      id: 'student',
      icon: '🎓',
      title: '교육 수강생',
      subtitle: '비전공자 포함',
      color: 'from-green-500 to-emerald-500',
      description: 'AI 코딩 학습 & 커리어 전환',
      benefits: ['적성 테스트', '실습 체험', '성공 사례']
    },
    {
      id: 'general',
      icon: '🌟',
      title: 'AI 초보/일반인',
      subtitle: '누구나 환영',
      color: 'from-red-500 to-pink-500',
      description: 'AI 트렌드 & 도구 체험',
      benefits: ['기조 강연', 'AI 도구 체험', '생존 전략']
    },
  ];

  return (
    <section id="target-selector" className="py-20 bg-gradient-to-b from-gray-50 to-white">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* Section Header */}
        <div className="text-center mb-16">
          <h2 className="text-4xl sm:text-5xl font-bold text-gray-900 mb-4">
            당신은 어떤 <span className="gradient-text">참가자</span>인가요?
          </h2>
          <p className="text-xl text-gray-600 max-w-2xl mx-auto">
            카드를 클릭하여 맞춤형 혜택을 확인하세요
          </p>
        </div>

        {/* Cards Grid */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
          {targets.map((target, index) => (
            <div
              key={target.id}
              onMouseEnter={() => setHoveredCard(target.id)}
              onMouseLeave={() => setHoveredCard(null)}
              onClick={() => onTargetSelect(target.id)}
              className={`
                relative group cursor-pointer rounded-2xl overflow-hidden
                transform transition-all duration-500 hover:scale-105
                ${hoveredCard === target.id ? 'z-10 shadow-2xl' : 'shadow-lg'}
              `}
              style={{ animationDelay: `${index * 0.1}s` }}
            >
              {/* Gradient Background */}
              <div className={`absolute inset-0 bg-gradient-to-br ${target.color} opacity-90 group-hover:opacity-100 transition-opacity`}></div>

              {/* Pattern Overlay */}
              <div className="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PGRlZnM+PHBhdHRlcm4gaWQ9ImdyaWQyIiB3aWR0aD0iNDAiIGhlaWdodD0iNDAiIHBhdHRlcm5Vbml0cz0idXNlclNwYWNlT25Vc2UiPjxwYXRoIGQ9Ik0gNDAgMCBMIDAgMCAwIDQwIiBmaWxsPSJub25lIiBzdHJva2U9IndoaXRlIiBzdHJva2Utb3BhY2l0eT0iMC4xIiBzdHJva2Utd2lkdGg9IjEiLz48L3BhdHRlcm4+PC9kZWZzPjxyZWN0IHdpZHRoPSIxMDAlIiBoZWlnaHQ9IjEwMCUiIGZpbGw9InVybCgjZ3JpZDIpIi8+PC9zdmc+')] opacity-20"></div>

              {/* Content */}
              <div className="relative p-8 h-full flex flex-col">
                {/* Icon */}
                <div className="text-6xl mb-4 transform group-hover:scale-110 transition-transform duration-300">
                  {target.icon}
                </div>

                {/* Title */}
                <h3 className="text-2xl font-bold text-white mb-2">
                  {target.title}
                </h3>
                <p className="text-white/90 text-sm mb-4">
                  {target.subtitle}
                </p>

                {/* Description */}
                <p className="text-white/80 text-base mb-6 flex-grow">
                  {target.description}
                </p>

                {/* Benefits */}
                <div className="space-y-2">
                  {target.benefits.map((benefit, idx) => (
                    <div key={idx} className="flex items-center text-white/90 text-sm">
                      <svg className="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                      </svg>
                      {benefit}
                    </div>
                  ))}
                </div>

                {/* Hover Arrow */}
                <div className={`
                  mt-6 flex items-center text-white font-semibold
                  transform transition-all duration-300
                  ${hoveredCard === target.id ? 'translate-x-2' : 'translate-x-0'}
                `}>
                  자세히 보기
                  <svg className="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                  </svg>
                </div>

                {/* Shine Effect */}
                <div className={`
                  absolute inset-0 bg-gradient-to-r from-transparent via-white to-transparent opacity-0
                  group-hover:opacity-20 transition-opacity duration-500
                  transform -skew-x-12 ${hoveredCard === target.id ? 'translate-x-full' : '-translate-x-full'}
                `} style={{ transition: 'transform 0.8s' }}></div>
              </div>
            </div>
          ))}
        </div>

        {/* Bottom CTA */}
        <div className="mt-16 text-center">
          <p className="text-gray-600 mb-4">아직 고민 중이신가요?</p>
          <button
            onClick={() => onTargetSelect('all')}
            className="px-8 py-3 bg-gray-900 text-white font-semibold rounded-full hover:bg-gray-800 transform hover:scale-105 transition-all duration-300"
          >
            모든 혜택 한눈에 보기
          </button>
        </div>
      </div>
    </section>
  );
};

export default TargetSelector;
