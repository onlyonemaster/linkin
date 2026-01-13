import Navbar from './Navbar'

function Layout({ children }) {
  return (
    <div className="min-h-screen bg-gray-50">
      <Navbar />
      <main className="flex-1">
        {children}
      </main>
      <footer className="bg-gray-800 text-white py-8 mt-auto">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
              <h3 className="text-lg font-bold mb-4">KeyMaster</h3>
              <p className="text-gray-400 text-sm">
                AI 기반 스마트 한영 변환 솔루션
              </p>
            </div>
            <div>
              <h3 className="text-lg font-bold mb-4">링크</h3>
              <ul className="space-y-2 text-sm text-gray-400">
                <li><a href="/" className="hover:text-white">홈</a></li>
                <li><a href="/pricing" className="hover:text-white">요금제</a></li>
                <li><a href="/dashboard" className="hover:text-white">대시보드</a></li>
              </ul>
            </div>
            <div>
              <h3 className="text-lg font-bold mb-4">고객 지원</h3>
              <p className="text-gray-400 text-sm">
                이메일: support@keyon.kiam.kr<br/>
                © 2025 KeyMaster. All rights reserved.
              </p>
            </div>
          </div>
        </div>
      </footer>
    </div>
  )
}

export default Layout