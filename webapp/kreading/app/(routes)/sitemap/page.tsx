import Link from 'next/link';

interface SitemapSection {
  title: string;
  links: {
    name: string;
    href: string;
    description?: string;
  }[];
}

const sitemapData: SitemapSection[] = [
  {
    title: '기관소개',
    links: [
      { name: '기관 소개', href: '/about', description: '국민독서인지문화원 소개' },
      { name: '비전/미션', href: '/about/vision', description: '우리의 비전과 미션' },
      { name: '조직도', href: '/about/organization', description: '조직 구조 안내' },
      { name: '오시는 길', href: '/about/location', description: '위치 및 교통편 안내' },
    ],
  },
  {
    title: '활동',
    links: [
      { name: '프로그램 안내', href: '/programs', description: '전체 프로그램 소개' },
      { name: 'AI 교육 프로그램', href: '/programs/education', description: '실무 중심의 AI 교육' },
      { name: '문화 활동', href: '/programs/culture', description: '독서 토론 및 문화 행사' },
      { name: '연구 활동', href: '/programs/research', description: '학술 연구 및 자료 개발' },
    ],
  },
  {
    title: '참여',
    links: [
      { name: '참여하기', href: '/participation', description: '프로그램 신청 및 문의' },
    ],
  },
  {
    title: '소통',
    links: [
      { name: '공지사항', href: '/community/notices', description: '주요 소식 및 공지' },
      { name: '행사', href: '/community/events', description: '진행 중인 행사 안내' },
      { name: '자료실', href: '/community/resources', description: '교육 자료 및 문서' },
    ],
  },
  {
    title: '회원',
    links: [
      { name: '로그인', href: '/auth/login', description: '회원 로그인' },
      { name: '회원가입', href: '/auth/register', description: '신규 회원 가입' },
      { name: '마이페이지', href: '/user/profile', description: '회원 정보 관리' },
    ],
  },
  {
    title: '고객지원',
    links: [
      { name: 'FAQ', href: '/faq', description: '자주 묻는 질문' },
      { name: '문의하기', href: '/contact', description: '온라인 문의' },
      { name: '사이트맵', href: '/sitemap', description: '전체 페이지 목록' },
    ],
  },
  {
    title: '정책',
    links: [
      { name: '개인정보처리방침', href: '/privacy', description: '개인정보 보호 정책' },
      { name: '이용약관', href: '/terms', description: '서비스 이용 약관' },
    ],
  },
];

export default function SitemapPage() {
  return (
    <main>
      {/* Hero Section */}
      <section className="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-16 md:py-24">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-4">사이트맵</h1>
            <p className="text-xl text-primary-100 max-w-2xl mx-auto">
              국민독서인지문화원의 모든 페이지를 한눈에 확인하세요
            </p>
          </div>
        </div>
      </section>

      {/* Sitemap Content */}
      <section className="bg-white py-16 md:py-24">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            {sitemapData.map((section, index) => (
              <div
                key={index}
                className="bg-white border-2 border-gray-200 rounded-xl p-6 hover:border-primary-500 hover:shadow-lg transition-all"
              >
                <h2 className="text-2xl font-bold text-gray-900 mb-4 flex items-center">
                  <span className="w-8 h-8 bg-primary-600 text-white rounded-lg flex items-center justify-center mr-3 text-sm">
                    {index + 1}
                  </span>
                  {section.title}
                </h2>
                <ul className="space-y-3">
                  {section.links.map((link, linkIndex) => (
                    <li key={linkIndex}>
                      <Link
                        href={link.href}
                        className="group block p-3 rounded-lg hover:bg-primary-50 transition-colors"
                      >
                        <div className="flex items-start">
                          <svg
                            className="w-5 h-5 text-primary-600 mt-0.5 mr-2 flex-shrink-0"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                          >
                            <path
                              strokeLinecap="round"
                              strokeLinejoin="round"
                              strokeWidth={2}
                              d="M9 5l7 7-7 7"
                            />
                          </svg>
                          <div className="flex-1">
                            <div className="font-medium text-gray-900 group-hover:text-primary-600 transition-colors">
                              {link.name}
                            </div>
                            {link.description && (
                              <div className="text-sm text-gray-500 mt-1">
                                {link.description}
                              </div>
                            )}
                          </div>
                        </div>
                      </Link>
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Quick Links Section */}
      <section className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl font-bold text-gray-900 mb-4">빠른 바로가기</h2>
            <p className="text-gray-600">자주 찾는 페이지로 바로 이동하세요</p>
          </div>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-4">
            <Link
              href="/"
              className="bg-white p-6 rounded-xl text-center hover:bg-primary-50 hover:shadow-lg transition-all border-2 border-transparent hover:border-primary-500"
            >
              <div className="text-4xl mb-3">🏠</div>
              <div className="font-medium text-gray-900">홈</div>
            </Link>
            <Link
              href="/programs"
              className="bg-white p-6 rounded-xl text-center hover:bg-primary-50 hover:shadow-lg transition-all border-2 border-transparent hover:border-primary-500"
            >
              <div className="text-4xl mb-3">📚</div>
              <div className="font-medium text-gray-900">프로그램</div>
            </Link>
            <Link
              href="/participation"
              className="bg-white p-6 rounded-xl text-center hover:bg-primary-50 hover:shadow-lg transition-all border-2 border-transparent hover:border-primary-500"
            >
              <div className="text-4xl mb-3">✍️</div>
              <div className="font-medium text-gray-900">참여하기</div>
            </Link>
            <Link
              href="/community/notices"
              className="bg-white p-6 rounded-xl text-center hover:bg-primary-50 hover:shadow-lg transition-all border-2 border-transparent hover:border-primary-500"
            >
              <div className="text-4xl mb-3">📢</div>
              <div className="font-medium text-gray-900">공지사항</div>
            </Link>
          </div>
        </div>
      </section>

      {/* Contact Section */}
      <section className="bg-primary-600 text-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl text-center">
          <h2 className="text-3xl font-bold mb-4">문의하기</h2>
          <p className="text-primary-100 mb-8">
            찾으시는 페이지가 없거나 궁금한 사항이 있으신가요?
          </p>
          <div className="flex flex-col sm:flex-row gap-4 justify-center">
            <a
              href="tel:031-764-1883"
              className="inline-flex items-center justify-center px-8 py-4 bg-white text-primary-600 rounded-lg hover:bg-primary-50 transition-colors font-medium"
            >
              <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth={2}
                  d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"
                />
              </svg>
              031-764-1883
            </a>
            <a
              href="mailto:1pagebook@naver.com"
              className="inline-flex items-center justify-center px-8 py-4 bg-white text-primary-600 rounded-lg hover:bg-primary-50 transition-colors font-medium"
            >
              <svg className="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path
                  strokeLinecap="round"
                  strokeLinejoin="round"
                  strokeWidth={2}
                  d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                />
              </svg>
              1pagebook@naver.com
            </a>
          </div>
        </div>
      </section>
    </main>
  );
}
