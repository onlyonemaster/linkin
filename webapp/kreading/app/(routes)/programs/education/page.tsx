import { Metadata } from 'next';
import Link from 'next/link';

export const metadata: Metadata = {
  title: 'AI 교육 프로그램 - 국민독서인지문화원',
  description: 'AI 시대를 대비한 실무 중심 교육 프로그램. 기초부터 심화까지 체계적인 AI 교육을 제공합니다.',
};

export default function EducationPage() {
  const programs = [
    {
      level: '기초 과정',
      title: 'AI 입문 과정',
      duration: '4주 (주 2회, 총 16시간)',
      target: 'AI에 관심 있는 일반인, 초보자',
      features: [
        'AI의 기본 개념과 역사',
        '머신러닝과 딥러닝 이해',
        'ChatGPT 등 AI 도구 활용법',
        '일상생활 속 AI 활용 사례',
      ],
      price: '무료',
      color: 'from-blue-500 to-blue-600',
    },
    {
      level: '중급 과정',
      title: 'AI 실무 활용 과정',
      duration: '8주 (주 2회, 총 32시간)',
      target: '기초 과정 수료자, AI 실무 활용 희망자',
      features: [
        '업무 자동화를 위한 AI 도구',
        '데이터 분석 및 시각화',
        'AI 프롬프트 엔지니어링',
        '실전 프로젝트 수행',
      ],
      price: '200,000원',
      color: 'from-green-500 to-green-600',
    },
    {
      level: '심화 과정',
      title: 'AI 전문가 양성 과정',
      duration: '12주 (주 3회, 총 48시간)',
      target: '중급 과정 수료자, AI 전문가 희망자',
      features: [
        '파이썬 프로그래밍 실습',
        '머신러닝 모델 구축',
        '딥러닝 프레임워크 활용',
        '포트폴리오 프로젝트',
      ],
      price: '500,000원',
      color: 'from-purple-500 to-purple-600',
    },
  ];

  const specialPrograms = [
    {
      icon: '🏢',
      title: '기업 맞춤형 교육',
      description: '기업의 니즈에 맞춘 AI 역량 강화 프로그램',
      features: ['맞춤형 커리큘럼', '현장 실습', '사후 관리'],
    },
    {
      icon: '👨‍🏫',
      title: '강사 양성 과정',
      description: 'AI 교육 전문 강사를 양성하는 프로그램',
      features: ['강의 스킬', '교안 작성', '실전 강의'],
    },
    {
      icon: '🎓',
      title: '청소년 AI 캠프',
      description: '미래 세대를 위한 AI 체험 교육',
      features: ['방학 집중', '프로젝트 중심', '진로 탐색'],
    },
    {
      icon: '👵',
      title: '시니어 AI 교실',
      description: '중장년층을 위한 쉬운 AI 교육',
      features: ['기초부터', '천천히', '1:1 지도'],
    },
  ];

  const benefits = [
    {
      icon: '📜',
      title: '수료증 발급',
      description: '각 과정 수료 시 공식 수료증을 발급해드립니다.',
    },
    {
      icon: '💼',
      title: '취업 지원',
      description: '수료생 대상 취업 컨설팅 및 채용 정보를 제공합니다.',
    },
    {
      icon: '👥',
      title: '네트워킹',
      description: '동문 네트워크를 통한 지속적인 교류 기회를 제공합니다.',
    },
    {
      icon: '📚',
      title: '평생 교육',
      description: '수료 후에도 온라인 자료와 세미나에 참여 가능합니다.',
    },
  ];

  return (
    <main>
      {/* Hero Section */}
      <section className="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-20">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-6">AI 교육 프로그램</h1>
            <p className="text-xl text-primary-100 mb-8 max-w-3xl mx-auto">
              기초부터 전문가까지, 체계적인 AI 교육으로 미래를 준비하세요.
              <br />
              이론과 실습을 병행한 실무 중심 커리큘럼을 제공합니다.
            </p>
            <div className="flex flex-wrap justify-center gap-4">
              <Link
                href="/participation"
                className="bg-white text-primary-600 px-8 py-3 rounded-lg font-semibold hover:bg-primary-50 transition-colors"
              >
                수강 신청하기
              </Link>
              <Link
                href="#curriculum"
                className="bg-primary-700 text-white px-8 py-3 rounded-lg font-semibold hover:bg-primary-600 transition-colors border-2 border-white"
              >
                커리큘럼 보기
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* Stats Section */}
      <section className="bg-white py-12 border-b">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div className="text-center">
              <div className="text-4xl font-bold text-primary-600 mb-2">2,500+</div>
              <div className="text-gray-600">수료생</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-primary-600 mb-2">95%</div>
              <div className="text-gray-600">만족도</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-primary-600 mb-2">50+</div>
              <div className="text-gray-600">협력 기업</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-primary-600 mb-2">15+</div>
              <div className="text-gray-600">전문 강사</div>
            </div>
          </div>
        </div>
      </section>

      {/* Main Programs Section */}
      <section id="curriculum" className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">정규 교육 과정</h2>
            <p className="text-xl text-gray-600">단계별 체계적인 AI 교육 프로그램</p>
          </div>
          <div className="grid md:grid-cols-3 gap-8">
            {programs.map((program, index) => (
              <div key={index} className="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div className={`bg-gradient-to-r ${program.color} text-white p-6`}>
                  <div className="text-sm font-semibold mb-2 opacity-90">{program.level}</div>
                  <h3 className="text-2xl font-bold mb-2">{program.title}</h3>
                  <div className="text-sm opacity-90">{program.duration}</div>
                </div>
                <div className="p-6">
                  <div className="mb-4">
                    <div className="text-sm text-gray-500 mb-1">교육 대상</div>
                    <div className="text-gray-900 font-medium">{program.target}</div>
                  </div>
                  <div className="mb-6">
                    <div className="text-sm text-gray-500 mb-3">주요 내용</div>
                    <ul className="space-y-2">
                      {program.features.map((feature, idx) => (
                        <li key={idx} className="flex items-start">
                          <svg className="w-5 h-5 text-green-500 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                          </svg>
                          <span className="text-gray-700">{feature}</span>
                        </li>
                      ))}
                    </ul>
                  </div>
                  <div className="border-t pt-4">
                    <div className="flex justify-between items-center mb-4">
                      <span className="text-gray-500">수강료</span>
                      <span className="text-2xl font-bold text-primary-600">{program.price}</span>
                    </div>
                    <Link
                      href="/participation"
                      className="block w-full text-center bg-primary-600 text-white py-3 rounded-lg font-semibold hover:bg-primary-700 transition-colors"
                    >
                      신청하기
                    </Link>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Special Programs */}
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">특별 프로그램</h2>
            <p className="text-xl text-gray-600">다양한 대상과 목적에 맞춘 맞춤형 교육</p>
          </div>
          <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            {specialPrograms.map((program, index) => (
              <div key={index} className="bg-gradient-to-br from-gray-50 to-white p-6 rounded-xl border-2 border-gray-200 hover:border-primary-400 transition-colors">
                <div className="text-5xl mb-4">{program.icon}</div>
                <h3 className="text-xl font-bold mb-2 text-gray-900">{program.title}</h3>
                <p className="text-gray-600 mb-4 text-sm">{program.description}</p>
                <ul className="space-y-1">
                  {program.features.map((feature, idx) => (
                    <li key={idx} className="text-sm text-gray-700 flex items-center">
                      <span className="w-1.5 h-1.5 bg-primary-500 rounded-full mr-2"></span>
                      {feature}
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Benefits Section */}
      <section className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">교육 혜택</h2>
            <p className="text-xl text-gray-600">수강생에게 제공되는 다양한 혜택</p>
          </div>
          <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            {benefits.map((benefit, index) => (
              <div key={index} className="bg-white p-6 rounded-xl shadow-md text-center hover:shadow-lg transition-shadow">
                <div className="text-4xl mb-4">{benefit.icon}</div>
                <h3 className="text-xl font-bold mb-2 text-gray-900">{benefit.title}</h3>
                <p className="text-gray-600">{benefit.description}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Application Process */}
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">수강 신청 절차</h2>
            <p className="text-xl text-gray-600">간편한 온라인 신청으로 시작하세요</p>
          </div>
          <div className="grid md:grid-cols-4 gap-8">
            {[
              { step: '1', title: '온라인 신청', desc: '홈페이지에서 신청서 작성' },
              { step: '2', title: '서류 검토', desc: '신청 내용 확인 및 심사' },
              { step: '3', title: '수강료 납부', desc: '안내 메일에 따라 납부' },
              { step: '4', title: '교육 시작', desc: '오리엔테이션 및 학습 시작' },
            ].map((item, index) => (
              <div key={index} className="text-center relative">
                <div className="w-16 h-16 bg-primary-600 text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                  {item.step}
                </div>
                <h3 className="text-xl font-bold mb-2">{item.title}</h3>
                <p className="text-gray-600">{item.desc}</p>
                {index < 3 && (
                  <div className="hidden md:block absolute top-8 left-1/2 w-full h-0.5 bg-gray-300" style={{ transform: 'translateX(50%)' }}></div>
                )}
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* FAQ Section */}
      <section className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">자주 묻는 질문</h2>
          </div>
          <div className="space-y-4">
            {[
              {
                q: '프로그래밍 경험이 없어도 수강 가능한가요?',
                a: '네, 기초 과정은 프로그래밍 경험이 전혀 없어도 수강 가능합니다. 기초부터 차근차근 배우실 수 있습니다.',
              },
              {
                q: '수강료 환불이 가능한가요?',
                a: '교육 시작 전: 100% 환불, 교육 진행 1/3 이전: 2/3 환불, 교육 진행 1/2 이전: 1/2 환불이 가능합니다.',
              },
              {
                q: '수료 후 취업 지원이 제공되나요?',
                a: '수료생 대상 이력서 첨삭, 모의 면접, 채용 정보 제공 등 다양한 취업 지원 서비스를 제공합니다.',
              },
              {
                q: '온라인 강의도 제공되나요?',
                a: '현재는 오프라인 교육 위주로 진행되며, 일부 과정은 온라인 병행 수업을 제공합니다.',
              },
            ].map((faq, index) => (
              <details key={index} className="bg-white p-6 rounded-lg shadow-md">
                <summary className="font-semibold text-lg cursor-pointer text-gray-900 hover:text-primary-600">
                  {faq.q}
                </summary>
                <p className="mt-4 text-gray-600 leading-relaxed">{faq.a}</p>
              </details>
            ))}
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl text-center">
          <h2 className="text-3xl md:text-4xl font-bold mb-4">지금 바로 시작하세요</h2>
          <p className="text-xl text-primary-100 mb-8">
            AI 시대를 선도할 역량을 키우는 첫 걸음을 함께하세요
          </p>
          <div className="flex flex-wrap justify-center gap-4">
            <Link
              href="/participation"
              className="bg-white text-primary-600 px-8 py-4 rounded-lg font-semibold hover:bg-primary-50 transition-colors text-lg"
            >
              수강 신청하기
            </Link>
            <Link
              href="/community/notices"
              className="bg-primary-700 text-white px-8 py-4 rounded-lg font-semibold hover:bg-primary-600 transition-colors border-2 border-white text-lg"
            >
              교육 일정 보기
            </Link>
          </div>
        </div>
      </section>
    </main>
  );
}
