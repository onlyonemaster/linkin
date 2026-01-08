import { Metadata } from 'next';

export const metadata: Metadata = {
  title: '조직도 - 국민독서인지문화원',
  description: '국민독서인지문화원의 조직 구조',
};

export default function OrganizationPage() {
  return (
    <main>
      <section className="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl text-center">
          <h1 className="text-4xl md:text-5xl font-bold mb-4">조직도</h1>
          <p className="text-xl text-primary-100">문화원의 조직 구조</p>
        </div>
      </section>
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="max-w-4xl mx-auto">
            <div className="bg-white p-8 rounded-lg shadow-lg">
              <div className="text-center mb-8">
                <h3 className="text-2xl font-bold mb-2">원장</h3>
                <p className="text-gray-600">대표이사</p>
              </div>
              <div className="grid md:grid-cols-3 gap-6">
                <div className="text-center">
                  <div className="bg-primary-50 rounded-lg p-4 mb-2">
                    <h4 className="font-bold">교육사업부</h4>
                  </div>
                  <ul className="text-sm text-gray-600 space-y-1">
                    <li>프로그램 개발</li>
                    <li>교육 운영</li>
                    <li>강사 관리</li>
                  </ul>
                </div>
                <div className="text-center">
                  <div className="bg-primary-50 rounded-lg p-4 mb-2">
                    <h4 className="font-bold">연구개발부</h4>
                  </div>
                  <ul className="text-sm text-gray-600 space-y-1">
                    <li>콘텐츠 연구</li>
                    <li>교재 개발</li>
                    <li>품질 관리</li>
                  </ul>
                </div>
                <div className="text-center">
                  <div className="bg-primary-50 rounded-lg p-4 mb-2">
                    <h4 className="font-bold">운영지원부</h4>
                  </div>
                  <ul className="text-sm text-gray-600 space-y-1">
                    <li>행정 관리</li>
                    <li>재무 관리</li>
                    <li>홍보 마케팅</li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
