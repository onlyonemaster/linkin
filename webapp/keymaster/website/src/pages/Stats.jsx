import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'
import api from '../lib/axios'

function Stats() {
  const navigate = useNavigate()
  const { isAuthenticated } = useAuth()
  const [stats, setStats] = useState(null)
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    if (!isAuthenticated) {
      navigate('/login')
      return
    }
    const fetchStats = async () => {
      try {
        const response = await api.get('/users/stats')
        setStats(response.data)
      } catch (err) {
        console.error('Failed to fetch stats:', err)
      } finally {
        setLoading(false)
      }
    }
    fetchStats()
  }, [isAuthenticated, navigate])

  if (loading) {
    return (
      <div className="min-h-screen bg-gray-50 flex items-center justify-center">
        <p className="text-gray-600">통계를 불러오는 중...</p>
      </div>
    )
  }

  return (
    <div className="min-h-screen bg-gray-50">
      <nav className="bg-white shadow-sm">
        <div className="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
          <button onClick={() => navigate('/')} className="text-xl font-bold text-indigo-600">KeyMaster</button>
          <div className="space-x-4">
            <button onClick={() => navigate('/dashboard')} className="text-sm text-gray-700">대시보드</button>
            <button className="text-sm font-medium text-indigo-600">통계</button>
            <button onClick={() => navigate('/settings')} className="text-sm text-gray-700">설정</button>
          </div>
        </div>
      </nav>
      <main className="max-w-7xl mx-auto py-6 px-4">
        <h1 className="text-3xl font-bold text-gray-900 mb-8">사용 통계</h1>
        {stats && (
          <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div className="bg-white rounded-lg shadow p-6">
              <h3 className="text-sm font-medium text-gray-500 mb-2">이번 달 한영 변환</h3>
              <p className="text-3xl font-bold text-blue-600">{stats.monthly.converts}</p>
              <p className="text-xs text-gray-500 mt-2">전체: {stats.total.converts}회</p>
            </div>
            <div className="bg-white rounded-lg shadow p-6">
              <h3 className="text-sm font-medium text-gray-500 mb-2">이번 달 AI 감지</h3>
              <p className="text-3xl font-bold text-purple-600">{stats.monthly.ai_detects}</p>
              <p className="text-xs text-gray-500 mt-2">전체: {stats.total.ai_detects}회</p>
            </div>
            <div className="bg-white rounded-lg shadow p-6">
              <h3 className="text-sm font-medium text-gray-500 mb-2">이번 달 음성 입력</h3>
              <p className="text-3xl font-bold text-green-600">{stats.monthly.voice_transcriptions}</p>
              <p className="text-xs text-gray-500 mt-2">전체: {stats.total.voice_transcriptions}회</p>
            </div>
          </div>
        )}
      </main>
    </div>
  )
}

export default Stats
