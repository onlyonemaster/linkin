import { useState, useEffect } from 'react'
import { useNavigate } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'
import api from '../lib/axios'

function Settings() {
  const navigate = useNavigate()
  const { isAuthenticated } = useAuth()
  const [apiKeys, setApiKeys] = useState({ deepseek_api_key: '', openai_api_key: '', google_api_key: '' })
  const [loading, setLoading] = useState(false)
  const [message, setMessage] = useState({ type: '', text: '' })

  useEffect(() => {
    if (!isAuthenticated) navigate('/login')
  }, [isAuthenticated, navigate])

  const handleSave = async () => {
    setLoading(true)
    try {
      await api.put('/users/settings/api-keys', apiKeys)
      setMessage({ type: 'success', text: 'API 키가 저장되었습니다.' })
    } catch (err) {
      setMessage({ type: 'error', text: '저장에 실패했습니다.' })
    } finally {
      setLoading(false)
    }
  }

  return (
    <div className="min-h-screen bg-gray-50">
      <nav className="bg-white shadow-sm">
        <div className="max-w-7xl mx-auto px-4 h-16 flex justify-between items-center">
          <button onClick={() => navigate('/')} className="text-xl font-bold text-indigo-600">KeyMaster</button>
          <div className="space-x-4">
            <button onClick={() => navigate('/dashboard')} className="text-sm text-gray-700">대시보드</button>
            <button onClick={() => navigate('/stats')} className="text-sm text-gray-700">통계</button>
            <button className="text-sm font-medium text-indigo-600">설정</button>
          </div>
        </div>
      </nav>
      <main className="max-w-4xl mx-auto py-6 px-4">
        <h1 className="text-3xl font-bold text-gray-900 mb-8">설정</h1>
        {message.text && (
          <div className={message.type === 'success' ? 'bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded mb-6' : 'bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6'}>{message.text}</div>
        )}
        <div className="bg-white shadow rounded-lg p-6">
          <h2 className="text-xl font-bold text-gray-900 mb-4">API 키 관리</h2>
          <div className="space-y-4">
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">DeepSeek API 키</label>
              <input type="password" value={apiKeys.deepseek_api_key} onChange={(e) => setApiKeys({...apiKeys, deepseek_api_key: e.target.value})} placeholder="sk-..." className="w-full px-3 py-2 border border-gray-300 rounded-md" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">OpenAI API 키</label>
              <input type="password" value={apiKeys.openai_api_key} onChange={(e) => setApiKeys({...apiKeys, openai_api_key: e.target.value})} placeholder="sk-..." className="w-full px-3 py-2 border border-gray-300 rounded-md" />
            </div>
            <div>
              <label className="block text-sm font-medium text-gray-700 mb-2">Google API 키</label>
              <input type="password" value={apiKeys.google_api_key} onChange={(e) => setApiKeys({...apiKeys, google_api_key: e.target.value})} placeholder="AIza..." className="w-full px-3 py-2 border border-gray-300 rounded-md" />
            </div>
            <button onClick={handleSave} disabled={loading} className="w-full px-6 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50">{loading ? '저장 중...' : '저장'}</button>
          </div>
        </div>
      </main>
    </div>
  )
}

export default Settings
