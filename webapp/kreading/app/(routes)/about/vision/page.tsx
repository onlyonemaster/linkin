import { Metadata } from 'next';

export const metadata: Metadata = {
  title: '비전/미션 - 국민독서인지문화원',
  description: 'AI 시대 인간 핵심역량개발의 선도기관',
};

export default function VisionPage() {
  return (
    <main>
      <section className="bg-gradient-to-r from-primary-600 to-primary-800 text-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl text-center">
          <h1 className="text-4xl md:text-5xl font-bold mb-4">비전 / 미션</h1>
          <p className="text-xl text-primary-100">AI시대 인간 핵심역량개발의 선도기관</p>
        </div>
      </section>
      <section className="bg-white py-16">
        <div className="mx-auto px-4 sm:px-6 lg:px-8 max-w-7xl">
          <div className="text-center mb-12">
            <h2 className="text-3xl font-bold mb-4">비전</h2>
            <p className="text-xl text-gray-600">AI시대 인간 핵심역량개발의 선도기관</p>
          </div>
          <div className="grid md:grid-cols-3 gap-8">
            <div className="bg-white p-8 rounded-lg shadow-lg">
              <div className="text-5xl mb-4">🎯</div>
              <h3 className="text-xl font-bold mb-2">미션</h3>
              <p className="text-gray-600">AI시대를 살아가는 데 필요한 인간 핵심역량을 개발하고 보급</p>
            </div>
            <div className="bg-white p-8 rounded-lg shadow-lg">
              <div className="text-5xl mb-4">💡</div>
              <h3 className="text-xl font-bold mb-2">핵심가치</h3>
              <p className="text-gray-600">창의성, 비판적 사고, 협업, 소통 능력 개발</p>
            </div>
            <div className="bg-white p-8 rounded-lg shadow-lg">
              <div className="text-5xl mb-4">🚀</div>
              <h3 className="text-xl font-bold mb-2">목표</h3>
              <p className="text-gray-600">전국 단위 역량개발 네트워크 구축 및 확산</p>
            </div>
          </div>
        </div>
      </section>
    </main>
  );
}
