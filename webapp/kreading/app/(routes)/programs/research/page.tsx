import { Metadata } from 'next';
import Link from 'next/link';

export const metadata: Metadata = {
  title: '연구 활동 - 국민독서인지문화원',
  description: 'AI 시대의 미래를 연구하고 개발합니다. 학술 연구, 정책 개발, 기술 혁신을 선도하는 연구 기관.',
};

export default function ResearchPage() {
  const researchAreas = [
    {
      icon: '🤖',
      title: 'AI 기술 연구',
      description: '최신 AI 기술 동향 분석 및 실용화 연구',
      color: 'from-blue-500 to-blue-600',
      topics: [
        '생성형 AI (Generative AI)',
        '자연어 처리 (NLP)',
        '컴퓨터 비전 (Computer Vision)',
        'AI 윤리 및 책임성',
        '엣지 AI 및 경량화',
      ],
    },
    {
      icon: '📊',
      title: '정책 연구',
      description: 'AI 관련 정책 및 제도 개선 방안 연구',
      color: 'from-green-500 to-green-600',
      topics: [
        'AI 교육 정책',
        '데이터 거버넌스',
        'AI 산업 육성 방안',
        '디지털 격차 해소',
        '국가 AI 전략',
      ],
    },
    {
      icon: '🎓',
      title: '교육 연구',
      description: 'AI 시대 교육 방법론 및 커리큘럼 연구',
      color: 'from-purple-500 to-purple-600',
      topics: [
        '맞춤형 학습 모델',
        'AI 문해력 교육',
        '온라인 교육 플랫폼',
        '교수법 혁신',
        '평가 체계 개발',
      ],
    },
    {
      icon: '💡',
      title: '산업 연구',
      description: 'AI 산업 응용 및 비즈니스 모델 연구',
      color: 'from-orange-500 to-orange-600',
      topics: [
        'AI 스타트업 생태계',
        '산업별 AI 적용 사례',
        'AI 인력 양성',
        '기술 사업화',
        'AI 시장 분석',
      ],
    },
  ];

  const ongoingProjects = [
    {
      title: 'AI 리터러시 교육 모델 개발',
      period: '2024.01 ~ 2024.12',
      budget: '2억원',
      leader: '김철수 박사',
      status: '진행 중',
      progress: 65,
      description: '전 국민 대상 AI 문해력 향상을 위한 표준 교육 모델 개발',
      achievements: [
        '기초/중급/심화 커리큘럼 설계 완료',
        '교육 콘텐츠 70% 개발',
        '시범 교육 3회 실시 (참여자 150명)',
      ],
    },
    {
      title: '중소기업 AI 도입 가이드라인',
      period: '2024.03 ~ 2024.11',
      budget: '1.5억원',
      leader: '이영희 박사',
      status: '진행 중',
      progress: 80,
      description: '중소기업의 AI 기술 도입을 위한 실무 가이드 및 지원 체계 구축',
      achievements: [
        '100개 기업 현황 조사 완료',
        '업종별 AI 도입 로드맵 수립',
        '가이드북 초안 작성 완료',
      ],
    },
    {
      title: '생성형 AI 윤리 프레임워크',
      period: '2024.06 ~ 2025.05',
      budget: '1.8억원',
      leader: '박민준 박사',
      status: '진행 중',
      progress: 40,
      description: 'ChatGPT 등 생성형 AI의 윤리적 사용 기준 및 가이드라인 개발',
      achievements: [
        '국내외 사례 분석 완료',
        '전문가 자문단 구성 (15명)',
        '1차 프레임워크 초안 작성',
      ],
    },
  ];

  const completedProjects = [
    {
      title: 'AI 인재 양성 교육과정 표준화 연구',
      year: '2023',
      result: '국가 표준 교육과정 제안',
    },
    {
      title: '지역별 AI 교육 격차 해소 방안',
      year: '2023',
      result: '정책 보고서 발간 및 정부 제출',
    },
    {
      title: 'AI 시대 독서 문화 활성화 연구',
      year: '2022',
      result: '문화 프로그램 10종 개발',
    },
    {
      title: 'AI 윤리 교육 콘텐츠 개발',
      year: '2022',
      result: '교육 자료 20종 개발 및 배포',
    },
  ];

  const publications = [
    {
      type: '학술 논문',
      title: 'AI 리터러시 교육이 디지털 격차 해소에 미치는 영향',
      authors: '김철수, 이영희',
      journal: '한국AI교육학회지',
      year: '2024',
      status: '게재',
    },
    {
      type: '연구 보고서',
      title: '2024 국내 AI 산업 현황 및 전망',
      authors: '박민준 외 5명',
      publisher: '국민독서인지문화원',
      year: '2024',
      status: '발간',
    },
    {
      type: '정책 제안서',
      title: 'AI 시대 평생교육 체계 구축 방안',
      authors: '이영희, 최지우',
      recipient: '교육부',
      year: '2024',
      status: '제출',
    },
    {
      type: '백서',
      title: 'AI 윤리 가이드라인 2024',
      authors: '연구팀 전체',
      publisher: '국민독서인지문화원',
      year: '2024',
      status: '발간',
    },
  ];

  const researchers = [
    {
      name: '김철수',
      title: '수석 연구위원',
      expertise: 'AI 교육, 머신러닝',
      education: '서울대 컴퓨터공학 박사',
    },
    {
      name: '이영희',
      title: '선임 연구위원',
      expertise: '정책 연구, 산업 분석',
      education: 'KAIST 경영공학 박사',
    },
    {
      name: '박민준',
      title: '선임 연구위원',
      expertise: 'AI 윤리, 법·제도',
      education: '연세대 법학 박사',
    },
    {
      name: '최지우',
      title: '연구위원',
      expertise: '교육 심리, 평가',
      education: '고려대 교육학 박사',
    },
    {
      name: '정수아',
      title: '연구위원',
      expertise: '데이터 과학, 통계',
      education: '포항공대 수학 박사',
    },
    {
      name: '강태민',
      title: '연구위원',
      expertise: '자연어 처리, 딥러닝',
      education: 'MIT 컴퓨터과학 박사',
    },
  ];

  const partners = [
    { name: '서울대학교', type: '학술 협력' },
    { name: 'KAIST', type: '학술 협력' },
    { name: '한국전자통신연구원', type: '기술 협력' },
    { name: '과학기술정보통신부', type: '정책 협력' },
    { name: '한국AI협회', type: '산업 협력' },
    { name: '네이버', type: '산업 협력' },
    { name: '삼성전자', type: '산업 협력' },
    { name: 'LG AI연구원', type: '기술 협력' },
  ];

  return (
    <main>
      {/* Hero Section */}
      <section className="bg-gradient-to-r from-indigo-600 to-blue-600 text-white py-20">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-6">연구 활동</h1>
            <p className="text-xl text-indigo-100 mb-8 max-w-3xl mx-auto">
              AI 시대의 미래를 연구하고 개발하는 싱크탱크
              <br />
              학술 연구, 정책 개발, 기술 혁신을 선도합니다
            </p>
            <div className="flex flex-wrap justify-center gap-4">
              <Link
                href="#projects"
                className="bg-white text-indigo-600 px-8 py-3 rounded-lg font-semibold hover:bg-indigo-50 transition-colors"
              >
                연구 프로젝트
              </Link>
              <Link
                href="#publications"
                className="bg-indigo-700 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-600 transition-colors border-2 border-white"
              >
                연구 성과
              </Link>
            </div>
          </div>
        </div>
      </section>

      {/* Stats */}
      <section className="bg-white py-12 border-b">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="grid grid-cols-2 md:grid-cols-4 gap-8">
            <div className="text-center">
              <div className="text-4xl font-bold text-indigo-600 mb-2">15+</div>
              <div className="text-gray-600">진행 중 프로젝트</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-indigo-600 mb-2">50+</div>
              <div className="text-gray-600">완료 프로젝트</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-indigo-600 mb-2">30+</div>
              <div className="text-gray-600">연구 논문</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-indigo-600 mb-2">20+</div>
              <div className="text-gray-600">협력 기관</div>
            </div>
          </div>
        </div>
      </section>

      {/* Research Areas */}
      <section className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">연구 분야</h2>
            <p className="text-xl text-gray-600">AI 시대를 선도하는 4대 핵심 연구 영역</p>
          </div>
          <div className="grid md:grid-cols-2 gap-8">
            {researchAreas.map((area, index) => (
              <div key={index} className="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div className={`bg-gradient-to-r ${area.color} text-white p-6`}>
                  <div className="text-5xl mb-3">{area.icon}</div>
                  <h3 className="text-2xl font-bold mb-2">{area.title}</h3>
                  <p className="text-white/90">{area.description}</p>
                </div>
                <div className="p-6">
                  <h4 className="font-semibold text-gray-900 mb-3">주요 연구 주제</h4>
                  <ul className="space-y-2">
                    {area.topics.map((topic, idx) => (
                      <li key={idx} className="flex items-center text-gray-700">
                        <svg className="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                          <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                        </svg>
                        {topic}
                      </li>
                    ))}
                  </ul>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Ongoing Projects */}
      <section id="projects" className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">진행 중인 프로젝트</h2>
            <p className="text-xl text-gray-600">현재 수행 중인 주요 연구 과제</p>
          </div>
          <div className="space-y-6">
            {ongoingProjects.map((project, index) => (
              <div key={index} className="bg-gradient-to-br from-gray-50 to-white p-8 rounded-xl border-2 border-gray-200 hover:border-indigo-400 transition-all hover:shadow-lg">
                <div className="flex flex-wrap justify-between items-start mb-4">
                  <div className="flex-1 min-w-0 mb-4 md:mb-0">
                    <h3 className="text-2xl font-bold text-gray-900 mb-2">{project.title}</h3>
                    <p className="text-gray-600 mb-3">{project.description}</p>
                    <div className="flex flex-wrap gap-4 text-sm">
                      <div className="flex items-center text-gray-700">
                        <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {project.period}
                      </div>
                      <div className="flex items-center text-gray-700">
                        <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {project.budget}
                      </div>
                      <div className="flex items-center text-gray-700">
                        <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                          <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        {project.leader}
                      </div>
                    </div>
                  </div>
                  <div className="flex-shrink-0">
                    <div className="inline-block bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                      {project.status}
                    </div>
                  </div>
                </div>
                <div className="mb-4">
                  <div className="flex justify-between items-center mb-2">
                    <span className="text-sm font-medium text-gray-700">진행률</span>
                    <span className="text-sm font-bold text-indigo-600">{project.progress}%</span>
                  </div>
                  <div className="w-full bg-gray-200 rounded-full h-2.5">
                    <div className="bg-indigo-600 h-2.5 rounded-full transition-all" style={{ width: `${project.progress}%` }}></div>
                  </div>
                </div>
                <div>
                  <h4 className="font-semibold text-gray-900 mb-2">주요 성과</h4>
                  <ul className="space-y-1">
                    {project.achievements.map((achievement, idx) => (
                      <li key={idx} className="text-sm text-gray-700 flex items-start">
                        <span className="text-indigo-600 mr-2">•</span>
                        {achievement}
                      </li>
                    ))}
                  </ul>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Completed Projects */}
      <section className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">완료 프로젝트</h2>
            <p className="text-xl text-gray-600">최근 완료된 주요 연구 성과</p>
          </div>
          <div className="grid md:grid-cols-2 gap-6">
            {completedProjects.map((project, index) => (
              <div key={index} className="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                <div className="flex justify-between items-start mb-3">
                  <h3 className="text-lg font-bold text-gray-900 flex-1">{project.title}</h3>
                  <span className="text-sm font-semibold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full ml-2">
                    {project.year}
                  </span>
                </div>
                <p className="text-gray-600 text-sm">{project.result}</p>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Publications */}
      <section id="publications" className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">연구 성과</h2>
            <p className="text-xl text-gray-600">최근 발표된 논문 및 보고서</p>
          </div>
          <div className="space-y-4">
            {publications.map((pub, index) => (
              <div key={index} className="bg-gradient-to-r from-gray-50 to-white p-6 rounded-xl border border-gray-200 hover:border-indigo-300 transition-colors">
                <div className="flex flex-wrap justify-between items-start">
                  <div className="flex-1 min-w-0 mb-2 md:mb-0">
                    <div className="flex items-center mb-2">
                      <span className="inline-block bg-indigo-100 text-indigo-700 px-3 py-1 rounded-full text-xs font-semibold mr-3">
                        {pub.type}
                      </span>
                      <span className="text-sm text-gray-500">{pub.year}</span>
                    </div>
                    <h3 className="text-lg font-bold text-gray-900 mb-2">{pub.title}</h3>
                    <p className="text-sm text-gray-600">저자: {pub.authors}</p>
                    <p className="text-sm text-gray-600">
                      {pub.journal && `학술지: ${pub.journal}`}
                      {pub.publisher && `발행: ${pub.publisher}`}
                      {pub.recipient && `제출처: ${pub.recipient}`}
                    </p>
                  </div>
                  <div className="flex-shrink-0">
                    <span className="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-semibold">
                      {pub.status}
                    </span>
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Research Team */}
      <section className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">연구진</h2>
            <p className="text-xl text-gray-600">각 분야 전문가로 구성된 연구팀</p>
          </div>
          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
            {researchers.map((researcher, index) => (
              <div key={index} className="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow text-center">
                <div className="w-20 h-20 bg-gradient-to-br from-indigo-400 to-blue-500 rounded-full mx-auto mb-4 flex items-center justify-center text-white text-2xl font-bold">
                  {researcher.name.charAt(0)}
                </div>
                <h3 className="text-xl font-bold text-gray-900 mb-1">{researcher.name}</h3>
                <div className="text-sm text-indigo-600 font-semibold mb-3">{researcher.title}</div>
                <div className="text-sm text-gray-600 mb-2">{researcher.expertise}</div>
                <div className="text-xs text-gray-500">{researcher.education}</div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Partners */}
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">협력 기관</h2>
            <p className="text-xl text-gray-600">산·학·연·관 협력 네트워크</p>
          </div>
          <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
            {partners.map((partner, index) => (
              <div key={index} className="bg-gradient-to-br from-gray-50 to-white p-6 rounded-xl border border-gray-200 hover:border-indigo-300 transition-colors text-center">
                <h3 className="font-bold text-gray-900 mb-2">{partner.name}</h3>
                <span className="text-xs text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                  {partner.type}
                </span>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* CTA */}
      <section className="bg-gradient-to-r from-indigo-600 to-blue-600 text-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl text-center">
          <h2 className="text-3xl md:text-4xl font-bold mb-4">함께 연구하세요</h2>
          <p className="text-xl text-indigo-100 mb-8">
            AI 시대의 미래를 함께 만들어갈 연구자를 찾습니다
          </p>
          <div className="flex flex-wrap justify-center gap-4">
            <Link
              href="/participation"
              className="bg-white text-indigo-600 px-8 py-4 rounded-lg font-semibold hover:bg-indigo-50 transition-colors text-lg"
            >
              연구 참여 문의
            </Link>
            <Link
              href="/community/notices"
              className="bg-indigo-700 text-white px-8 py-4 rounded-lg font-semibold hover:bg-indigo-600 transition-colors border-2 border-white text-lg"
            >
              채용 공고 보기
            </Link>
          </div>
        </div>
      </section>
    </main>
  );
}
