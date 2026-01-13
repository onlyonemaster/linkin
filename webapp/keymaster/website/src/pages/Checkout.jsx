import { useState, useEffect } from 'react'
import { useLocation, useNavigate } from 'react-router-dom'
import { useAuth } from '../contexts/AuthContext'
import api from '../lib/axios'

function Checkout() {
  const location = useLocation()
  const navigate = useNavigate()
  const { user, isAuthenticated } = useAuth()
  const [paymentWidget, setPaymentWidget] = useState(null)
  const [loading, setLoading] = useState(true)
  const [error, setError] = useState('')
  const plan = location.state?.plan

  useEffect(() => {
    if (!isAuthenticated) {
      navigate('/login')
      return
    }
    if (!plan) {
      navigate('/pricing')
      return
    }

    // Toss Payments SDK 로드
    const loadPaymentModule = async () => {
      try {
        // @tosspayments/payment-sdk 동적 import
        const { loadTossPayments } = await import('@tosspayments/payment-sdk')
        const CLIENT_KEY = import.meta.env.VITE_TOSS_CLIENT_KEY || 'test_ck_D5GePWvyJnrK0W0k6q8gLzN97Eoq'
        
        const tossPayments = await loadTossPayments(CLIENT_KEY)
        const widget = tossPayments.widgets({ customerKey: String(user.id) })
        setPaymentWidget(widget)
        setLoading(false)
      } catch (err) {
        console.error('Payment SDK load error:', err)
        setError('결제 모듈 로드에 실패했습니다. 페이지를 새로고침 해주세요.')
        setLoading(false)
      }
    }

    loadPaymentModule()
  }, [isAuthenticated, plan, navigate, user])

  useEffect(() => {
    if (paymentWidget && plan) {
      try {
        paymentWidget.renderPaymentMethods('#payment-widget', plan.price)
      } catch (err) {
        console.error('Widget render error:', err)
        setError('결제 위젯 렌더링에 실패했습니다.')
      }
    }
  }, [paymentWidget, plan])

  const handlePayment = async () => {
    if (!paymentWidget) {
      setError('결제 위젯이 준비되지 않았습니다.')
      return
    }
    
    try {
      setLoading(true)
      const prepareResponse = await api.post('/payments/prepare', {
        plan: plan.id,
        amount: plan.price,
        order_name: 'KeyMaster ' + plan.name + ' 구독'
      })
      
      const { order_id, amount, order_name } = prepareResponse.data
      const origin = window.location.origin
      
      await paymentWidget.requestPayment({
        orderId: order_id,
        orderName: order_name,
        successUrl: origin + '/payment/success',
        failUrl: origin + '/payment/fail',
        customerName: user.username || user.email,
        customerEmail: user.email,
      })
    } catch (err) {
      console.error('Payment request error:', err)
      setError(err.response?.data?.detail || '결제 요청에 실패했습니다.')
    } finally {
      setLoading(false)
    }
  }

  if (!plan) {
    return null
  }

  return (
    <div className="min-h-screen bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
      <div className="max-w-3xl mx-auto">
        <div className="bg-white shadow rounded-lg p-8">
          <h2 className="text-2xl font-bold text-gray-900 mb-6">결제하기</h2>
          
          {error && (
            <div className="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded mb-6">
              {error}
            </div>
          )}
          
          <div className="mb-8 p-6 bg-gray-50 rounded-lg">
            <h3 className="text-lg font-semibold text-gray-900 mb-4">주문 정보</h3>
            <div className="space-y-2">
              <div className="flex justify-between">
                <span className="text-gray-600">상품명</span>
                <span className="font-medium">KeyMaster {plan.name} 구독</span>
              </div>
              <div className="flex justify-between">
                <span className="text-gray-600">기간</span>
                <span className="font-medium">1개월</span>
              </div>
              <div className="flex justify-between pt-4 border-t">
                <span className="text-lg font-semibold text-gray-900">총 결제금액</span>
                <span className="text-2xl font-bold text-indigo-600">₩{plan.price.toLocaleString()}</span>
              </div>
            </div>
          </div>
          
          {loading && !error ? (
            <div className="text-center py-8">
              <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto mb-4"></div>
              <p className="text-gray-600">결제 모듈을 불러오는 중...</p>
            </div>
          ) : (
            <>
              <div id="payment-widget" className="mb-6"></div>
              <div className="flex space-x-4">
                <button 
                  onClick={() => navigate('/pricing')} 
                  className="flex-1 py-3 px-4 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50"
                >
                  취소
                </button>
                <button 
                  onClick={handlePayment} 
                  disabled={loading || !paymentWidget || !!error} 
                  className="flex-1 py-3 px-4 bg-indigo-600 text-white rounded-lg font-medium hover:bg-indigo-700 disabled:opacity-50 disabled:cursor-not-allowed"
                >
                  {loading ? '처리 중...' : '결제하기'}
                </button>
              </div>
            </>
          )}
        </div>
      </div>
    </div>
  )
}

export default Checkout
