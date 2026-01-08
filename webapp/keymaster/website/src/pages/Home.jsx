import { Link } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'

function Home() {
  const { isAuthenticated } = useAuth()

  return (
    <div className="bg-gradient-to-br from-blue-50 to-indigo-100">
      {/* Hero 섹션 */}
      <section className="py-20">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h1 className="text-5xl font-extrabold text-gray-900 mb-6">
            AI 기반 스마트 한영 변환
          </h1>
          <p className="text-xl text-gray-600 mb-4">
            단축키 하나로 한영 입력 실수를 즉시 변환하세요.
          </p>
          <p className="text-lg text-gray-500 mb-8">
            Windows 프로그램으로 모든 애플리케이션에서 사용 가능
          </p>
          <div className="flex justify-center space-x-4">
            {isAuthenticated ? (
              <Link
                to="/dashboard"
                className="px-8 py-3 text-lg font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 shadow-lg transition"
              >
                대시보드로 이동
              </Link>
            ) : (
              <>
                <Link
                  to="/register"
                  className="px-8 py-3 text-lg font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 shadow-lg transition"
                >
                  무료로 시작하기
                </Link>
                <a
                  href="#features"
                  className="px-8 py-3 text-lg font-medium text-indigo-600 bg-white rounded-lg hover:bg-gray-50 border-2 border-indigo-600 shadow-lg transition"
                >
                  기능 살펴보기
                </a>
              </>
            )}
          </div>
        </div>
      </section>

      {/* 기능 섹션 */}
      <section id="features" className="py-16 bg-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 className="text-3xl font-bold text-center text-gray-900 mb-12">
            주요 기능
          </h2>
          <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            <div className="text-center p-6 bg-blue-50 rounded-xl hover:shadow-lg transition">
              <div className="text-4xl mb-4">⚡</div>
              <h3 className="text-xl font-bold text-gray-900 mb-2">즉시 변환</h3>
              <p className="text-gray-600">
                Ctrl+Space로 한영 입력 실수를 즉시 변환
              </p>
            </div>
            <div className="text-center p-6 bg-purple-50 rounded-xl hover:shadow-lg transition">
              <div className="text-4xl mb-4">🤖</div>
              <h3 className="text-xl font-bold text-gray-900 mb-2">AI 스마트 감지</h3>
              <p className="text-gray-600">
                AI가 자동으로 한영 오타를 감지하고 알림
              </p>
            </div>
            <div className="text-center p-6 bg-green-50 rounded-xl hover:shadow-lg transition">
              <div className="text-4xl mb-4">🎤</div>
              <h3 className="text-xl font-bold text-gray-900 mb-2">음성 입력</h3>
              <p className="text-gray-600">
                마이크로 말하면 자동으로 텍스트로 변환
              </p>
            </div>
            <div className="text-center p-6 bg-orange-50 rounded-xl hover:shadow-lg transition">
              <div className="text-4xl mb-4">📊</div>
              <h3 className="text-xl font-bold text-gray-900 mb-2">학습 기능</h3>
              <p className="text-gray-600">
                사용 패턴을 학습해 점점 더 똑똑하게
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* 사용 방법 */}
      <section className="py-16 bg-gray-50">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 className="text-3xl font-bold text-center text-gray-900 mb-12">
            간단한 3단계
          </h2>
          <div className="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div className="text-center">
              <div className="bg-indigo-600 text-white rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                1
              </div>
              <h3 className="text-xl font-bold text-gray-900 mb-2">다운로드</h3>
              <p className="text-gray-600">
                Windows 프로그램을 다운로드하고 설치
              </p>
            </div>
            <div className="text-center">
              <div className="bg-indigo-600 text-white rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                2
              </div>
              <h3 className="text-xl font-bold text-gray-900 mb-2">로그인</h3>
              <p className="text-gray-600">
                계정으로 로그인하고 플랜 선택
              </p>
            </div>
            <div className="text-center">
              <div className="bg-indigo-600 text-white rounded-full w-16 h-16 flex items-center justify-center text-2xl font-bold mx-auto mb-4">
                3
              </div>
              <h3 className="text-xl font-bold text-gray-900 mb-2">사용 시작</h3>
              <p className="text-gray-600">
                단축키를 눌러 바로 변환 시작
              </p>
            </div>
          </div>
        </div>
      </section>

      {/* CTA 섹션 */}
      <section className="py-16 bg-indigo-600 text-white">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
          <h2 className="text-3xl font-bold mb-4">
            지금 바로 시작하세요
          </h2>
          <p className="text-xl mb-8 text-indigo-100">
            무료 플랜으로 먼저 체험해보세요
          </p>
          <Link
            to="/register"
            className="inline-block px-8 py-3 text-lg font-medium bg-white text-indigo-600 rounded-lg hover:bg-indigo-50 shadow-lg transition"
          >
            무료로 시작하기 →
          </Link>
        </div>
      </section>
    </div>
  )
}

export default Home