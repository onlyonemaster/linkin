import Link from 'next/link';
import Section from '../components/layout/Section';
import Container from '../components/layout/Container';

export default function Home() {
  return (
    <>
      {/* Hero Section */}
      <section className="relative bg-gradient-to-br from-primary-600 to-secondary-600 text-white">
        <div className="absolute inset-0 bg-black opacity-10"></div>
        <Container maxWidth="xl">
          <div className="relative py-24 md:py-32 text-center">
            <h1 className="text-4xl md:text-5xl lg:text-6xl font-bold mb-6 animate-fade-in">
              국민독서인지문화원
            </h1>
            <p className="text-xl md:text-2xl text-primary-100 mb-8 max-w-3xl mx-auto">
              AI 시대, 함께 성장하는 우리의 미래
            </p>
            <div className="flex flex-col sm:flex-row gap-4 justify-center">
              <Link
                href="/about"
                className="inline-flex items-center justify-center px-8 py-4 text-lg font-medium rounded-lg bg-white text-primary-700 hover:bg-primary-50 transition-all duration-200 shadow-lg hover:shadow-xl hover:-translate-y-0.5"
              >
                자세히 보기
                <svg className="ml-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                </svg>
              </Link>
              <Link
                href="/participation"
                className="inline-flex items-center justify-center px-8 py-4 text-lg font-medium rounded-lg bg-primary-700 text-white hover:bg-primary-800 transition-all duration-200 border-2 border-white"
              >
                참여하기
              </Link>
            </div>
          </div>
        </Container>
      </section>

      {/* About Section */}
      <Section
        background="white"
        padding="lg"
      >
        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
          {[
            {
              icon: '🎯',
              title: '비전과 미션',
              description: 'AI 시대를 선도하는 인재 양성과 문화 확산',
              href: '/about/vision',
            },
            {
              icon: '📚',
              title: '주요 활동',
              description: 'AI 교육, 독서 문화, 연구 활동을 통한 역량 강화',
              href: '/programs',
            },
            {
              icon: '🤝',
              title: '참여하기',
              description: '다양한 프로그램에 참여하여 함께 성장하세요',
              href: '/participation',
            },
          ].map((item, index) => (
            <Link
              key={index}
              href={item.href}
              className="group p-8 rounded-2xl bg-white border-2 border-gray-100 hover:border-primary-500 hover:shadow-soft-lg transition-all duration-300"
            >
              <div className="text-5xl mb-4">{item.icon}</div>
              <h3 className="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-600 transition-colors">
                {item.title}
              </h3>
              <p className="text-gray-600 mb-4">{item.description}</p>
              <span className="inline-flex items-center text-primary-600 font-medium group-hover:translate-x-1 transition-transform">
                자세히 보기
                <svg className="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                </svg>
              </span>
            </Link>
          ))}
        </div>
      </Section>

      {/* Programs Section */}
      <Section
        title="주요 프로그램"
        subtitle="AI 교육부터 문화 활동까지, 다양한 프로그램을 만나보세요"
        background="gray"
        padding="lg"
      >
        <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
          {[
            {
              title: 'AI 교육 프로그램',
              description: '실무 중심의 AI 교육으로 미래를 준비합니다',
              image: '/images/program-ai.jpg',
              href: '/programs/education',
            },
            {
              title: '독서 활동 프로그램',
              description: '책을 통한 성장과 소통의 기회를 제공합니다',
              image: '/images/program-reading.jpg',
              href: '/programs/reading',
            },
            {
              title: '문화 행사 프로그램',
              description: '다채로운 문화 행사로 함께 즐기고 배웁니다',
              image: '/images/program-culture.jpg',
              href: '/programs/culture',
            },
          ].map((program, index) => (
            <div
              key={index}
              className="group bg-white rounded-2xl overflow-hidden shadow-soft hover:shadow-soft-lg transition-all duration-300"
            >
              <div className="aspect-[4/3] bg-gradient-to-br from-primary-500 to-secondary-500 relative overflow-hidden">
                <div className="absolute inset-0 bg-black opacity-20 group-hover:opacity-10 transition-opacity"></div>
                <div className="absolute inset-0 flex items-center justify-center">
                  <span className="text-6xl">{['💻', '📖', '🎭'][index]}</span>
                </div>
              </div>
              <div className="p-6">
                <h3 className="text-xl font-bold text-gray-900 mb-3 group-hover:text-primary-600 transition-colors">
                  {program.title}
                </h3>
                <p className="text-gray-600 mb-4">{program.description}</p>
                <Link
                  href={program.href}
                  className="inline-flex items-center text-primary-600 font-medium hover:translate-x-1 transition-transform"
                >
                  더보기
                  <svg className="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M9 5l7 7-7 7" />
                  </svg>
                </Link>
              </div>
            </div>
          ))}
        </div>
      </Section>

      {/* News Section */}
      <Section
        title="소식"
        background="white"
        padding="lg"
      >
        <div className="grid grid-cols-1 lg:grid-cols-2 gap-8">
          {/* 공지사항 */}
          <div className="bg-white rounded-2xl border-2 border-gray-100 p-8">
            <div className="flex items-center justify-between mb-6">
              <h3 className="text-2xl font-bold text-gray-900">공지사항</h3>
              <Link
                href="/community/notices"
                className="text-sm text-primary-600 hover:text-primary-700 font-medium"
              >
                더보기 →
              </Link>
            </div>
            <div className="space-y-4">
              {[1, 2, 3, 4, 5].map((i) => (
                <Link
                  key={i}
                  href={`/community/notices/${i}`}
                  className="block p-4 rounded-lg hover:bg-gray-50 transition-colors group"
                >
                  <div className="flex items-start justify-between">
                    <h4 className="text-base font-medium text-gray-900 group-hover:text-primary-600 transition-colors flex-1">
                      2025년 신규 프로그램 안내
                    </h4>
                    <span className="text-xs text-gray-500 ml-4 whitespace-nowrap">01.05</span>
                  </div>
                </Link>
              ))}
            </div>
          </div>

          {/* 최근 행사 */}
          <div className="bg-white rounded-2xl border-2 border-gray-100 p-8">
            <div className="flex items-center justify-between mb-6">
              <h3 className="text-2xl font-bold text-gray-900">최근 행사</h3>
              <Link
                href="/community/events"
                className="text-sm text-primary-600 hover:text-primary-700 font-medium"
              >
                더보기 →
              </Link>
            </div>
            <div className="space-y-4">
              {[1, 2, 3].map((i) => (
                <Link
                  key={i}
                  href={`/community/events/${i}`}
                  className="block p-4 rounded-lg hover:bg-gray-50 transition-colors group"
                >
                  <div className="flex gap-4">
                    <div className="w-20 h-20 rounded-lg bg-gradient-to-br from-primary-500 to-secondary-500 flex-shrink-0"></div>
                    <div className="flex-1 min-w-0">
                      <h4 className="text-base font-medium text-gray-900 group-hover:text-primary-600 transition-colors mb-1 truncate">
                        AI 교육 워크샵
                      </h4>
                      <p className="text-sm text-gray-500">2025.02.01</p>
                    </div>
                  </div>
                </Link>
              ))}
            </div>
          </div>
        </div>
      </Section>

      {/* Stats Section */}
      <Section
        background="primary"
        padding="lg"
      >
        <div className="grid grid-cols-2 lg:grid-cols-4 gap-8">
          {[
            { number: '1,234', label: '교육 프로그램' },
            { number: '567', label: '행사 진행' },
            { number: '890', label: '참여자' },
            { number: '345', label: '자료' },
          ].map((stat, index) => (
            <div key={index} className="text-center">
              <div className="text-4xl md:text-5xl font-bold text-white mb-2">
                {stat.number}
              </div>
              <div className="text-primary-100 text-lg">{stat.label}</div>
            </div>
          ))}
        </div>
      </Section>
    </>
  );
}
