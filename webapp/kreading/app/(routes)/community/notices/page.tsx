import { Metadata } from 'next';

export const metadata: Metadata = {
  title: '공지사항 - 국민독서인지문화원',
  description: '국민독서인지문화원의 최신 소식과 공지사항을 확인하세요.',
};

// 임시 데이터 (추후 DB 연동)
const notices = [
  {
    id: 1,
    title: '2025년 신규 프로그램 안내',
    content: '2025년 새롭게 시작하는 AI 교육 프로그램을 소개합니다. 많은 관심과 참여 부탁드립니다.',
    date: '2025-01-05',
    views: 128,
  },
  {
    id: 2,
    title: '독서토론 프로그램 참가자 모집',
    content: '2025년 상반기 독서토론 프로그램 참가자를 모집합니다. 관심 있으신 분들의 많은 신청 바랍니다.',
    date: '2025-01-03',
    views: 95,
  },
  {
    id: 3,
    title: '설 연휴 휴관 안내',
    content: '설 연휴 기간(1/28~2/2) 동안 휴관합니다. 이용에 참고 부탁드립니다.',
    date: '2025-01-02',
    views: 156,
  },
  {
    id: 4,
    title: '2024년 활동 보고서 발간',
    content: '2024년 한 해 동안의 활동 내용을 담은 보고서를 발간하였습니다.',
    date: '2024-12-30',
    views: 203,
  },
  {
    id: 5,
    title: '홈페이지 리뉴얼 안내',
    content: '더 나은 서비스 제공을 위해 홈페이지를 리뉴얼하였습니다.',
    date: '2024-12-28',
    views: 312,
  },
];

export default function NoticesPage() {
  return (
    <main>
      {/* Hero Section */}
      <section className="bg-white py-16 md:py-24 bg-gradient-to-r from-primary-600 to-primary-800 text-white">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl ">
          <div className="py-16 text-center">
            <h1 className="text-4xl md:text-5xl font-bold mb-4">공지사항</h1>
            <p className="text-xl text-primary-100 max-w-2xl mx-auto">
              국민독서인지문화원의 최신 소식과 공지사항
            </p>
          </div>
        </div>
      </section>

      {/* 공지사항 목록 */}
      <section className="bg-white py-16 md:py-24 ">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl ">
          <div className="max-w-4xl mx-auto">
            {/* 검색 */}
            <div className="mb-8">
              <div className="flex gap-2">
                <input
                  type="text"
                  placeholder="검색어를 입력하세요"
                  className="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-primary-500"
                />
                <button className="px-6 py-2 bg-primary-600 text-white rounded-lg hover:bg-primary-700 transition-colors">
                  검색
                </button>
              </div>
            </div>

            {/* 공지사항 리스트 */}
            <div className="space-y-4">
              {notices.map((notice) => (
                <div
                  key={notice.id}
                  className="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-lg transition-shadow cursor-pointer"
                >
                  <div className="flex items-start justify-between mb-2">
                    <h3 className="text-xl font-bold text-gray-900 flex-1">
                      {notice.title}
                    </h3>
                    <span className="text-sm text-gray-500 ml-4">
                      {notice.date}
                    </span>
                  </div>
                  <p className="text-gray-600 mb-3">{notice.content}</p>
                  <div className="flex items-center justify-between text-sm text-gray-500">
                    <span>조회수: {notice.views}</span>
                    <span className="text-primary-600 font-medium hover:underline">
                      자세히 보기 →
                    </span>
                  </div>
                </div>
              ))}
            </div>

            {/* 페이지네이션 */}
            <div className="mt-12 flex justify-center">
              <nav className="flex gap-2">
                <button className="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                  이전
                </button>
                <button className="px-4 py-2 bg-primary-600 text-white rounded-lg">
                  1
                </button>
                <button className="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                  2
                </button>
                <button className="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                  3
                </button>
                <button className="px-4 py-2 border border-gray-300 rounded-lg hover:bg-gray-50">
                  다음
                </button>
              </nav>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
