import { useEffect, useState } from 'react'
import { useNavigate, useSearchParams } from 'react-router-dom'
import api from '../lib/axios'

function PaymentSuccess() {
  const navigate = useNavigate()
  const [searchParams] = useSearchParams()
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')

  useEffect(() => {
    const confirmPayment = async () => {
      const paymentKey = searchParams.get('paymentKey')
      const orderId = searchParams.get('orderId')
      const amount = searchParams.get('amount')

      if (!paymentKey || !orderId || !amount) {
        setError('잘못된 결제 정보입니다.')
        setLoading(false)
        return
      }

      try {
        await api.post('/payments/confirm', {
          payment_key: paymentKey,
          order_id: orderId,
          amount: parseInt(amount),
        })
        setLoading(false)
      } catch (err) {
        setError(err.response?.data?.detail || '결제 승인에 실패했습니다.')
        setLoading(false)
      }
    }

    confirmPayment()
  }, [searchParams])

  if (loading) {
    return (
      <div className="min-h-screen bg-gray-50 flex items-center justify-center">
        <div className="text-center">
          <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto mb-4"></div>
          <p className="text-gray-600">결제를 확인하고 있습니다...</p>
        </div>
      </div>
    )
  }

  if (error) {
    return (
      <div className="min-h-screen bg-gray-50 flex items-center justify-center">
        <div className="max-w-md w-full bg-white shadow rounded-lg p-8 text-center">
          <div className="text-5xl mb-4">❌</div>
          <h2 className="text-2xl font-bold text-gray-900 mb-4">결제 실패</h2>
          <p className="text-gray-600 mb-6">{error}</p>
          <button onClick={() => navigate('/pricing')} className="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            요금제 페이지로 돌아가기
          </button>
        </div>
      </div>
    )
  }

  return (
    <div className="min-h-screen bg-gray-50 flex items-center justify-center">
      <div className="max-w-md w-full bg-white shadow rounded-lg p-8 text-center">
        <div className="text-5xl mb-4">✅</div>
        <h2 className="text-2xl font-bold text-gray-900 mb-4">결제 완료!</h2>
        <p className="text-gray-600 mb-6">구독이 정상적으로 처리되었습니다.</p>
        <div className="space-y-3">
          <button onClick={() => navigate('/dashboard')} className="w-full px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700">
            대시보드로 이동
          </button>
          <button onClick={() => navigate('/')} className="w-full px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
            홈으로 이동
          </button>
        </div>
      </div>
    </div>
  )
}

export default PaymentSuccess
