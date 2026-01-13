import { useState } from 'react'
import { useNavigate } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'

function Pricing() {
  const navigate = useNavigate()
  const { isAuthenticated, user } = useAuth()

  const plans = [
    {
      id: 'free',
      name: 'Free',
      price: 0,
      period: '',
      features: ['기본 한영 변환', '음성 입력 50회/월', 'AI 스마트 감지 미포함'],
      buttonText: '현재 플랜',
      buttonDisabled: true,
    },
    {
      id: 'starter',
      name: 'Starter',
      price: 5900,
      period: '/ 월',
      features: ['기본 한영 변환', '음성 입력 무제한', 'AI 감지 1,000회/월'],
      buttonText: '구독하기',
      buttonDisabled: false,
      popular: true,
    },
    {
      id: 'pro',
      name: 'Pro',
      price: 12900,
      period: '/ 월',
      features: ['모든 Starter 기능', 'AI 감지 5,000회/월', '우선 지원'],
      buttonText: '구독하기',
      buttonDisabled: false,
    },
    {
      id: 'business',
      name: 'Business',
      price: 29900,
      period: '/ 월',
      features: ['모든 Pro 기능', 'AI 감지 무제한', '팀 라이선스 (최대 10명)'],
      buttonText: '구독하기',
      buttonDisabled: false,
    },
  ]

  const handleSubscribe = (plan) => {
    if (!isAuthenticated) {
      navigate('/login')
      return
    }
    navigate('/checkout', { state: { plan } })
  }

  return (
    <div className="min-h-screen bg-gradient-to-br from-blue-50 to-indigo-100">
      <nav className="bg-white shadow-sm">
        <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <div className="flex justify-between h-16">
            <div className="flex items-center">
              <button onClick={() => navigate('/')} className="text-xl font-bold text-indigo-600">
                KeyMaster
              </button>
            </div>
            <div className="flex items-center space-x-4">
              {isAuthenticated ? (
                <>
                  <span className="text-sm text-gray-700">{user?.name}님</span>
                  <button onClick={() => navigate('/dashboard')} className="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                    대시보드
                  </button>
                </>
              ) : (
                <>
                  <button onClick={() => navigate('/login')} className="px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900">
                    로그인
                  </button>
                  <button onClick={() => navigate('/register')} className="px-4 py-2 text-sm font-medium text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                    무료 시작하기
                  </button>
                </>
              )}
            </div>
          </div>
        </div>
      </nav>

      <main className="max-w-7xl mx-auto py-16 px-4 sm:px-6 lg:px-8">
        <div className="text-center mb-12">
          <h1 className="text-4xl font-extrabold text-gray-900 mb-4">요금제 선택</h1>
          <p className="text-xl text-gray-600">필요에 맞는 플랜을 선택하세요</p>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
          {plans.map((plan) => (
            <div key={plan.id} className={plan.popular ? 'bg-white rounded-lg shadow-lg p-8 relative ring-2 ring-indigo-500' : 'bg-white rounded-lg shadow-lg p-8 relative'}>
              {plan.popular && (
                <div className="absolute top-0 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                  <span className="bg-indigo-500 text-white px-3 py-1 rounded-full text-xs font-semibold">인기</span>
                </div>
              )}
              <h3 className="text-2xl font-bold text-indigo-600 mb-4">{plan.name}</h3>
              <div className="mb-6">
                <span className="text-4xl font-bold text-gray-900">₩{plan.price.toLocaleString()}</span>
                <span className="text-gray-600 ml-2">{plan.period}</span>
              </div>
              <ul className="space-y-3 mb-8">
                {plan.features.map((feature, index) => (
                  <li key={index} className="flex items-start text-gray-600">
                    <span className="text-green-500 mr-2">✓</span>
                    {feature}
                  </li>
                ))}
              </ul>
              <button onClick={() => handleSubscribe(plan)} disabled={plan.buttonDisabled} className={plan.buttonDisabled ? 'w-full py-3 px-4 rounded-lg font-medium bg-gray-300 text-gray-500 cursor-not-allowed' : 'w-full py-3 px-4 rounded-lg font-medium bg-indigo-600 text-white hover:bg-indigo-700'}>
                {plan.buttonText}
              </button>
            </div>
          ))}
        </div>
      </main>
    </div>
  )
}

export default Pricing
