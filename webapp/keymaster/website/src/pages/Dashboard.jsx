import { useState, useEffect } from 'react'
import { useNavigate, Link } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'
import api from '../lib/axios'

function Dashboard() {
  const navigate = useNavigate()
  const { user, isAuthenticated } = useAuth()
  const [downloadInfo, setDownloadInfo] = useState(null)
  const [subscription, setSubscription] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    if (!isAuthenticated) {
      navigate('/login')
    }
  }, [isAuthenticated, navigate])

  useEffect(() => {
    const fetchData = async () => {
      try {
        const [downloadRes, userRes, subscriptionRes] = await Promise.all([
          api.get('/downloads/latest'),
          api.get('/users/me'),
          api.get('/users/subscription')
        ])
        
        if (downloadRes.data.filename) {
          setDownloadInfo(downloadRes.data)
        }
        
        // 실제 구독 정보 설정
        setSubscription(subscriptionRes.data)
      } catch (err) {
        console.error('Failed to fetch data:', err)
      } finally {
        setLoading(false)
      }
    }
    if (isAuthenticated) {
      fetchData()
    }
  }, [isAuthenticated])

  if (loading) {
    return (
      <div className="flex items-center justify-center min-h-screen">
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto mb-4"></div>
          <p className="text-gray-600">로딩 중...</p>
        </div>
      </div>
    )
  }

  return (
    <div className="py-8">
      <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {/* 환영 메시지 */}
        <div className="mb-8">
          <h1 className="text-3xl font-bold text-gray-900 mb-2">
            환영합니다, {user?.username}님! 👋
          </h1>
          <p className="text-gray-600">
            KeyMaster 대시보드에서 모든 기능을 관리하세요.
          </p>
        </div>

        {/* 메인 카드 그리드 */}
        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
          {/* 구독 정보 카드 */}
          <div className="bg-white rounded-lg shadow-md p-6">
            <div className="flex items-center justify-between mb-4">
              <h2 className="text-lg font-semibold text-gray-900">현재 플랜</h2>
              <span className="text-2xl">💳</span>
            </div>
            <div className="mb-4">
              <p className="text-3xl font-bold text-indigo-600">
                {subscription?.plan || 'Free'}
              </p>
              <p className="text-sm text-gray-500 mt-1">
                무료 플랜 사용 중
              </p>
            </div>
            <Link
              to="/pricing"
              className="block w-full text-center px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition"
            >
              플랜 업그레이드
            </Link>
          </div>

          {/* 토큰 정보 카드 */}
          <div className="bg-white rounded-lg shadow-md p-6">
            <div className="flex items-center justify-between mb-4">
              <h2 className="text-lg font-semibold text-gray-900">사용 가능 토큰</h2>
              <span className="text-2xl">🎫</span>
            </div>
            <div className="mb-4">
              <p className="text-3xl font-bold text-green-600">
                {subscription?.tokens || 100}
              </p>
              <p className="text-sm text-gray-500 mt-1">
                AI 변환에 사용 가능
              </p>
            </div>
            <Link
              to="/stats"
              className="block w-full text-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition"
            >
              사용 통계 보기
            </Link>
          </div>

          {/* 음성 변환 시간 카드 */}
          <div className="bg-white rounded-lg shadow-md p-6">
            <div className="flex items-center justify-between mb-4">
              <h2 className="text-lg font-semibold text-gray-900">음성 변환</h2>
              <span className="text-2xl">🎤</span>
            </div>
            <div className="mb-4">
              <p className="text-3xl font-bold text-purple-600">
                {subscription?.voice_minutes || 0}분
              </p>
              <p className="text-sm text-gray-500 mt-1">
                남은 사용 시간
              </p>
            </div>
            <Link
              to="/pricing"
              className="block w-full text-center px-4 py-2 bg-gray-100 text-gray-700 rounded-md hover:bg-gray-200 transition"
            >
              시간 추가하기
            </Link>
          </div>
        </div>

        {/* 다운로드 섹션 */}
        <div className="bg-gradient-to-r from-indigo-500 to-purple-600 rounded-lg shadow-lg p-8 mb-8">
          <div className="flex items-center justify-between">
            <div className="text-white">
              <h2 className="text-2xl font-bold mb-2">
                ⬇️ KeyMaster 프로그램 다운로드
              </h2>
              <p className="text-indigo-100 mb-4">
                Windows용 실행 파일을 다운로드하여 설치하세요.
              </p>
              {downloadInfo ? (
                <div className="text-sm text-indigo-100 mb-4">
                  <p>파일: {downloadInfo.filename}</p>
                  <p>크기: {(downloadInfo.size / 1024 / 1024).toFixed(2)} MB</p>
                </div>
              ) : (
                <p className="text-sm text-indigo-100 mb-4">
                  Windows용 데스크톱 프로그램이 개발 중입니다.
                </p>
              )}
            </div>
            <div>
              {downloadInfo ? (
                <a
                  href={`https://keyon.kiam.kr${downloadInfo.download_url}`}
                  className="inline-block px-8 py-4 bg-white text-indigo-600 rounded-lg font-bold hover:bg-indigo-50 transition shadow-lg"
                  download
                >
                  다운로드 →
                </a>
              ) : (
                <button
                  disabled
                  className="inline-block px-8 py-4 bg-gray-300 text-gray-500 rounded-lg font-bold cursor-not-allowed"
                >
                  개발 중...
                </button>
              )}
            </div>
          </div>
        </div>

        {/* 빠른 링크 */}
        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          <Link
            to="/stats"
            className="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition"
          >
            <div className="flex items-center justify-between">
              <div>
                <h3 className="text-lg font-semibold text-gray-900 mb-1">
                  📊 사용 통계
                </h3>
                <p className="text-sm text-gray-600">
                  변환 횟수 및 사용 패턴 확인
                </p>
              </div>
              <span className="text-gray-400">→</span>
            </div>
          </Link>

          <Link
            to="/settings"
            className="bg-white rounded-lg shadow-md p-6 hover:shadow-lg transition"
          >
            <div className="flex items-center justify-between">
              <div>
                <h3 className="text-lg font-semibold text-gray-900 mb-1">
                  ⚙️ 설정
                </h3>
                <p className="text-sm text-gray-600">
                  API 키 관리 및 계정 설정
                </p>
              </div>
              <span className="text-gray-400">→</span>
            </div>
          </Link>
        </div>
      </div>
    </div>
  )
}

export default Dashboard