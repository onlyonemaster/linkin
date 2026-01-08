import { Metadata } from 'next';

export const metadata: Metadata = {
  title: '행사 - 국민독서인지문화원',
  description: '국민독서인지문화원의 다양한 행사 및 이벤트 정보를 확인하세요.',
};

// 임시 데이터 (추후 DB 연동)
const events = [
  {
    id: 1,
    title: 'AI 교육 워크샵',
    description: 'AI 시대를 대비한 실무 중심 워크샵입니다. 기초부터 실전까지 체계적으로 학습합니다.',
    date: '2025-02-01',
    location: '본원 대강당',
    capacity: 50,
    registered: 32,
    status: '모집중',
    image: '💻',
  },
  {
    id: 2,
    title: '독서 토론회',
    description: '이달의 추천 도서를 함께 읽고 토론하는 시간입니다.',
    date: '2025-02-05',
    location: '본원 세미나실',
    capacity: 20,
    registered: 18,
    status: '모집중',
    image: '📚',
  },
  {
    id: 3,
    title: '문화 체험 프로그램',
    description: '다양한 문화 활동을 통해 소통하고 배우는 프로그램입니다.',
    date: '2025-02-10',
    location: '외부 장소',
    capacity: 30,
    registered: 30,
    status: '마감',
    image: '🎭',
  },
  {
    id: 4,
    title: '신년 특강',
    description: 'AI 시대의 변화와 미래를 주제로 한 특별 강연입니다.',
    date: '2025-01-20',
    location: '본원 대강당',
    capacity: 100,
    registered: 100,
    status: '종료',
    image: '🎤',
  },
];

export default function EventsPage() {
  return (
    <main>
      {/* Hero Section */}
      <section className="bg-white py-16 md:py-24 bg-gradient-to-r from-primary-600 to-primary-800 text-white">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl ">
          <div className="py-16 text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-4">행사</h1>
            <p className="text-xl text-primary-100 max-w-2xl mx-auto">
              다양한 행사와 이벤트에 참여하세요
            </p>
          </div>
        </div>
      </section>

      {/* 행사 목록 */}
      <section className="bg-white py-16 md:py-24 ">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl ">
          {/* 필터 */}
          <div className="mb-8 flex gap-4 justify-center">
            <button className="px-6 py-2 bg-primary-600 text-white rounded-lg">
              전체
            </button>
            <button className="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
              모집중
            </button>
            <button className="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
              마감
            </button>
            <button className="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
              종료
            </button>
          </div>

          {/* 행사 카드 그리드 */}
          <div className="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
            {events.map((event) => (
              <div
                key={event.id}
                className="bg-white rounded-lg overflow-hidden shadow-lg hover:shadow-xl transition-shadow"
              >
                {/* 이미지 영역 */}
                <div className="aspect-[4/3] bg-gradient-to-br from-primary-500 to-secondary-500 flex items-center justify-center">
                  <span className="text-8xl">{event.image}</span>
                </div>

                {/* 내용 */}
                <div className="p-6">
                  {/* 상태 배지 */}
                  <div className="mb-3">
                    <span
                      className={`inline-block px-3 py-1 rounded-full text-sm font-medium ${
                        event.status === '모집중'
                          ? 'bg-green-100 text-green-800'
                          : event.status === '마감'
                          ? 'bg-red-100 text-red-800'
                          : 'bg-gray-100 text-gray-800'
                      }`}
                    >
                      {event.status}
                    </span>
                  </div>

                  <h3 className="text-xl font-bold mb-2">{event.title}</h3>
                  <p className="text-gray-600 mb-4 line-clamp-2">
                    {event.description}
                  </p>

                  {/* 세부 정보 */}
                  <div className="space-y-2 text-sm text-gray-600 mb-4">
                    <div className="flex items-center gap-2">
                      <span>📅</span>
                      <span>{event.date}</span>
                    </div>
                    <div className="flex items-center gap-2">
                      <span>📍</span>
                      <span>{event.location}</span>
                    </div>
                    <div className="flex items-center gap-2">
                      <span>👥</span>
                      <span>
                        {event.registered} / {event.capacity}명
                      </span>
                    </div>
                  </div>

                  {/* 진행률 바 */}
                  <div className="mb-4">
                    <div className="w-full bg-gray-200 rounded-full h-2">
                      <div
                        className="bg-primary-600 h-2 rounded-full"
                        style={{
                          width: `${(event.registered / event.capacity) * 100}%`,
                        }}
                      />
                    </div>
                  </div>

                  {/* 버튼 */}
                  {event.status === '모집중' ? (
                    <button className="w-full bg-primary-600 text-white px-6 py-3 rounded-lg hover:bg-primary-700 transition-colors">
                      신청하기
                    </button>
                  ) : event.status === '마감' ? (
                    <button
                      className="w-full bg-gray-300 text-gray-600 px-6 py-3 rounded-lg cursor-not-allowed"
                      disabled
                    >
                      마감되었습니다
                    </button>
                  ) : (
                    <button className="w-full border border-gray-300 text-gray-700 px-6 py-3 rounded-lg hover:bg-gray-50">
                      자세히 보기
                    </button>
                  )}
                </div>
              </div>
            ))}
          </div>
        </div>
      </section>

      {/* CTA Section */}
      <section className="bg-white py-16 md:py-24 bg-gray-50">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl ">
          <div className="text-center">
            <h2 className="text-3xl font-bold mb-4">
              다양한 행사에 참여하세요
            </h2>
            <p className="text-xl text-gray-600 mb-8">
              새로운 사람들과 만나고 함께 성장하는 기회를 놓치지 마세요
            </p>
            <button className="bg-primary-600 text-white px-8 py-4 rounded-lg text-lg font-medium hover:bg-primary-700 transition-colors">
              행사 알림 신청하기
            </button>
          </div>
        </div>
      </section>
    </main>
  );
}
