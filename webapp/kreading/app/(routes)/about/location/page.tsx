import { Metadata } from 'next';

export const metadata: Metadata = {
  title: '오시는 길 - 국민독서인지문화원',
  description: '국민독서인지문화원 찾아오는 길',
};

export default function LocationPage() {
  return (
    <main>
      <section className="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl text-center">
          <h1 className="text-4xl md:text-5xl font-bold mb-4">오시는 길</h1>
          <p className="text-xl text-primary-100">문화원을 방문해주세요</p>
        </div>
      </section>
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="grid md:grid-cols-2 gap-8">
            <div className="bg-white p-8 rounded-lg shadow-lg">
              <h3 className="text-xl font-bold mb-4">주소 및 연락처</h3>
              <div className="space-y-3 text-gray-600">
                <div>
                  <strong className="text-gray-900">주소:</strong>
                  <p className="mt-1">서울특별시 송파구 양재대로 60길 13-17</p>
                </div>
                <div>
                  <strong className="text-gray-900">전화:</strong>
                  <p className="mt-1">031-764-1883</p>
                </div>
                <div>
                  <strong className="text-gray-900">이메일:</strong>
                  <p className="mt-1">1pagebook@naver.com</p>
                </div>
                <div>
                  <strong className="text-gray-900">운영시간:</strong>
                  <p className="mt-1">평일 09:00 - 18:00 (주말 및 공휴일 휴무)</p>
                </div>
              </div>
            </div>
            <div className="bg-white p-8 rounded-lg shadow-lg">
              <h3 className="text-xl font-bold mb-4">오시는 방법</h3>
              <div className="space-y-3 text-gray-600">
                <div>
                  <strong className="text-gray-900">지하철:</strong>
                  <p className="mt-1">8호선 가락시장역 3번 출구에서 도보 8분</p>
                  <p className="mt-1">3호선/8호선 가락시장역 또는 8호선 문정역 이용 가능</p>
                </div>
                <div>
                  <strong className="text-gray-900">버스:</strong>
                  <p className="mt-1">간선: 30, 340, 350, 360</p>
                  <p className="mt-1">지선: 3217, 3316, 3411, 3414, 3422</p>
                  <p className="mt-1 text-sm">※ 가락시장역 또는 문정동 정류장 하차</p>
                </div>
                <div>
                  <strong className="text-gray-900">주차:</strong>
                  <p className="mt-1">건물 인근 공영주차장 이용 가능</p>
                  <p className="mt-1 text-sm">※ 방문 전 전화 문의 권장</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
