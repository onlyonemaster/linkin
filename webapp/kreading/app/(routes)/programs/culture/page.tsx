import { Metadata } from 'next';
import Link from 'next/link';

export const metadata: Metadata = {
  title: '문화 활동 - 국민독서인지문화원',
  description: '독서, 토론, 체험을 통한 다양한 문화 활동. 함께 성장하고 소통하는 문화 공동체를 만들어갑니다.',
};

export default function CulturePage() {
  const culturePrograms = [
    {
      icon: '📚',
      title: '독서 문화 프로그램',
      description: '책을 통한 지적 성장과 소통',
      color: 'from-blue-500 to-blue-600',
      activities: [
        {
          name: '독서 클럽',
          detail: '월 1회 모임, 다양한 장르의 책 함께 읽기',
          schedule: '매월 셋째 주 토요일 14:00',
        },
        {
          name: '저자 초청 강연',
          detail: '베스트셀러 작가와의 만남',
          schedule: '분기별 1회',
        },
        {
          name: '북 큐레이션',
          detail: '테마별 추천 도서 소개 및 전시',
          schedule: '상시 운영',
        },
      ],
    },
    {
      icon: '💬',
      title: '토론 및 세미나',
      description: '생각을 나누고 지식을 공유하는 시간',
      color: 'from-green-500 to-green-600',
      activities: [
        {
          name: 'AI 트렌드 토론회',
          detail: '최신 AI 기술 동향 토론',
          schedule: '매월 둘째 주 수요일 19:00',
        },
        {
          name: '인문학 세미나',
          detail: '철학, 역사, 문학 주제 토론',
          schedule: '매월 넷째 주 목요일 19:00',
        },
        {
          name: '청년 토크콘서트',
          detail: '청년 세대의 고민과 꿈 나누기',
          schedule: '격월 1회',
        },
      ],
    },
    {
      icon: '🎨',
      title: '문화 체험 활동',
      description: '오감으로 느끼는 다채로운 문화 경험',
      color: 'from-purple-500 to-purple-600',
      activities: [
        {
          name: '전시 관람',
          detail: '미술관, 박물관 단체 관람',
          schedule: '월 1회',
        },
        {
          name: '공연 관람',
          detail: '연극, 뮤지컬, 콘서트 관람',
          schedule: '월 1회',
        },
        {
          name: '문화 탐방',
          detail: '역사 유적지 및 문화 공간 방문',
          schedule: '분기별 1회',
        },
      ],
    },
    {
      icon: '🎬',
      title: '미디어 문화',
      description: '영상 콘텐츠를 통한 문화 향유',
      color: 'from-red-500 to-red-600',
      activities: [
        {
          name: '영화 상영회',
          detail: '명작 영화 감상 및 토론',
          schedule: '매월 첫째 주 금요일 19:00',
        },
        {
          name: '다큐멘터리 클럽',
          detail: '사회, 과학, 자연 다큐 시청',
          schedule: '매월 셋째 주 수요일 19:00',
        },
        {
          name: '미디어 리터러시',
          detail: '비판적 미디어 읽기 교육',
          schedule: '분기별 특강',
        },
      ],
    },
  ];

  const specialEvents = [
    {
      title: '봄 독서 축제',
      period: '4월',
      description: '봄을 맞이하는 대규모 독서 문화 행사',
      programs: ['북 페스티벌', '작가와의 만남', '독서 마라톤', '북 콘서트'],
    },
    {
      title: '여름 문화 캠프',
      period: '7~8월',
      description: '청소년을 위한 여름 문화 체험 캠프',
      programs: ['문화 탐방', '창작 활동', '팀 프로젝트', '발표회'],
    },
    {
      title: '가을 인문학 주간',
      period: '10월',
      description: '인문학적 사고를 키우는 집중 프로그램',
      programs: ['특별 강연', '토론회', '워크숍', '전시회'],
    },
    {
      title: '겨울 송년 문화제',
      period: '12월',
      description: '한 해를 마무리하는 송년 문화 행사',
      programs: ['공연', '전시', '시상식', '네트워킹'],
    },
  ];

  const benefits = [
    {
      icon: '🎁',
      title: '회원 혜택',
      items: ['무료 프로그램 참여', '도서 대여 서비스', '우선 예약', '할인 혜택'],
    },
    {
      icon: '🤝',
      title: '네트워킹',
      items: ['동호회 활동', '멘토링 프로그램', '커뮤니티 행사', '온라인 소통'],
    },
    {
      icon: '📖',
      title: '자료 제공',
      items: ['도서 추천', '학습 자료', '뉴스레터', '온라인 아카이브'],
    },
    {
      icon: '🏆',
      title: '활동 인증',
      items: ['활동 인증서', '우수 회원 시상', '봉사 시간 인정', '포트폴리오'],
    },
  ];

  return (
    <main>
      {/* Hero Section */}
      <section className="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-20">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-6">문화 활동</h1>
            <p className="text-xl text-purple-100 mb-8 max-w-3xl mx-auto">
              독서, 토론, 체험을 통해 함께 성장하고 소통하는 문화 공동체
              <br />
              다양한 문화 프로그램으로 삶의 질을 높이고 교양을 쌓아가세요
            </p>
            <div className="flex flex-wrap justify-center gap-4">
              <Link
                href="/participation"
                className="bg-white text-purple-600 px-8 py-3 rounded-lg font-semibold hover:bg-purple-50 transition-colors"
              >
                프로그램 신청
              </Link>
              <Link
                href="/community/events"
                className="bg-purple-700 text-white px-8 py-3 rounded-lg font-semibold hover:bg-purple-600 transition-colors border-2 border-white"
              >
                행사 일정 보기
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
              <div className="text-4xl font-bold text-purple-600 mb-2">1,200+</div>
              <div className="text-gray-600">회원</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-purple-600 mb-2">50+</div>
              <div className="text-gray-600">월간 프로그램</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-purple-600 mb-2">15</div>
              <div className="text-gray-600">동호회</div>
            </div>
            <div className="text-center">
              <div className="text-4xl font-bold text-purple-600 mb-2">98%</div>
              <div className="text-gray-600">만족도</div>
            </div>
          </div>
        </div>
      </section>

      {/* Main Programs */}
      <section className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">정기 문화 프로그램</h2>
            <p className="text-xl text-gray-600">매월 다양한 주제로 진행되는 문화 활동</p>
          </div>
          <div className="grid md:grid-cols-2 gap-8">
            {culturePrograms.map((program, index) => (
              <div key={index} className="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div className={`bg-gradient-to-r ${program.color} text-white p-6`}>
                  <div className="text-5xl mb-3">{program.icon}</div>
                  <h3 className="text-2xl font-bold mb-2">{program.title}</h3>
                  <p className="text-white/90">{program.description}</p>
                </div>
                <div className="p-6">
                  <div className="space-y-4">
                    {program.activities.map((activity, idx) => (
                      <div key={idx} className="border-l-4 border-gray-300 pl-4 hover:border-purple-500 transition-colors">
                        <h4 className="font-bold text-lg text-gray-900 mb-1">{activity.name}</h4>
                        <p className="text-gray-600 text-sm mb-1">{activity.detail}</p>
                        <div className="flex items-center text-sm text-gray-500">
                          <svg className="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                          </svg>
                          {activity.schedule}
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Special Events */}
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">특별 행사</h2>
            <p className="text-xl text-gray-600">계절별로 진행되는 대규모 문화 행사</p>
          </div>
          <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
            {specialEvents.map((event, index) => (
              <div key={index} className="bg-gradient-to-br from-gray-50 to-white p-6 rounded-xl border-2 border-gray-200 hover:border-purple-400 transition-all hover:shadow-lg">
                <div className="mb-4">
                  <div className="inline-block bg-purple-100 text-purple-700 px-3 py-1 rounded-full text-sm font-semibold mb-3">
                    {event.period}
                  </div>
                  <h3 className="text-xl font-bold mb-2 text-gray-900">{event.title}</h3>
                  <p className="text-gray-600 text-sm mb-4">{event.description}</p>
                </div>
                <div className="space-y-2">
                  {event.programs.map((program, idx) => (
                    <div key={idx} className="flex items-center text-sm text-gray-700">
                      <span className="w-1.5 h-1.5 bg-purple-500 rounded-full mr-2"></span>
                      {program}
                    </div>
                  ))}
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Benefits */}
      <section className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">회원 혜택</h2>
            <p className="text-xl text-gray-600">문화 회원에게 제공되는 다양한 혜택</p>
          </div>
          <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8">
            {benefits.map((benefit, index) => (
              <div key={index} className="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition-shadow">
                <div className="text-5xl mb-4 text-center">{benefit.icon}</div>
                <h3 className="text-xl font-bold mb-4 text-gray-900 text-center">{benefit.title}</h3>
                <ul className="space-y-2">
                  {benefit.items.map((item, idx) => (
                    <li key={idx} className="flex items-center text-gray-700">
                      <svg className="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fillRule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clipRule="evenodd" />
                      </svg>
                      {item}
                    </li>
                  ))}
                </ul>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Community Clubs */}
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">동호회 활동</h2>
            <p className="text-xl text-gray-600">같은 관심사를 가진 사람들과 함께하는 소모임</p>
          </div>
          <div className="grid md:grid-cols-3 lg:grid-cols-5 gap-6">
            {[
              { name: '문학 동호회', icon: '✍️', members: 45 },
              { name: '영화 동호회', icon: '🎬', members: 62 },
              { name: '음악 동호회', icon: '🎵', members: 38 },
              { name: '미술 동호회', icon: '🎨', members: 31 },
              { name: '사진 동호회', icon: '📷', members: 54 },
              { name: '독서 동호회', icon: '📚', members: 89 },
              { name: '역사 동호회', icon: '📜', members: 42 },
              { name: '철학 동호회', icon: '🤔', members: 27 },
              { name: '과학 동호회', icon: '🔬', members: 36 },
              { name: '여행 동호회', icon: '✈️', members: 71 },
            ].map((club, index) => (
              <div key={index} className="bg-gradient-to-br from-purple-50 to-pink-50 p-6 rounded-xl text-center hover:shadow-lg transition-shadow border border-purple-100">
                <div className="text-4xl mb-3">{club.icon}</div>
                <h3 className="font-bold text-gray-900 mb-2">{club.name}</h3>
                <div className="text-sm text-gray-600">{club.members}명 활동 중</div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* Testimonials */}
      <section className="bg-gray-50 py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-6xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl md:text-4xl font-bold mb-4">회원 후기</h2>
            <p className="text-xl text-gray-600">문화 프로그램 참여자들의 생생한 이야기</p>
          </div>
          <div className="grid md:grid-cols-3 gap-8">
            {[
              {
                name: '김수진',
                program: '독서 클럽',
                comment: '매달 새로운 책을 읽고 다양한 사람들과 생각을 나누면서 시야가 넓어졌어요. 강력 추천합니다!',
                rating: 5,
              },
              {
                name: '이민호',
                program: 'AI 트렌드 토론회',
                comment: '최신 AI 기술에 대해 전문가들과 토론하며 많이 배울 수 있었습니다. 실무에도 큰 도움이 되고 있어요.',
                rating: 5,
              },
              {
                name: '박지영',
                program: '문화 체험 활동',
                comment: '혼자서는 가기 어려웠던 전시와 공연을 함께 관람하며 문화 생활을 즐기게 되었습니다.',
                rating: 5,
              },
            ].map((testimonial, index) => (
              <div key={index} className="bg-white p-6 rounded-xl shadow-md">
                <div className="flex mb-3">
                  {[...Array(testimonial.rating)].map((_, i) => (
                    <svg key={i} className="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                      <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                    </svg>
                  ))}
                </div>
                <p className="text-gray-700 mb-4 leading-relaxed">&quot;{testimonial.comment}&quot;</p>
                <div className="border-t pt-4">
                  <div className="font-bold text-gray-900">{testimonial.name}</div>
                  <div className="text-sm text-gray-500">{testimonial.program}</div>
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* CTA */}
      <section className="bg-gradient-to-r from-purple-600 to-pink-600 text-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-4xl text-center">
          <h2 className="text-3xl md:text-4xl font-bold mb-4">함께 문화를 즐기세요</h2>
          <p className="text-xl text-purple-100 mb-8">
            다양한 문화 프로그램과 활동으로 풍요로운 삶을 만들어가세요
          </p>
          <div className="flex flex-wrap justify-center gap-4">
            <Link
              href="/participation"
              className="bg-white text-purple-600 px-8 py-4 rounded-lg font-semibold hover:bg-purple-50 transition-colors text-lg"
            >
              프로그램 신청하기
            </Link>
            <Link
              href="/community/events"
              className="bg-purple-700 text-white px-8 py-4 rounded-lg font-semibold hover:bg-purple-600 transition-colors border-2 border-white text-lg"
            >
              행사 일정 보기
            </Link>
          </div>
        </div>
      </section>
    </main>
  );
}
