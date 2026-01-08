import { useNavigate, useSearchParams } from 'react-router-dom'

function PaymentFail() {
  const navigate = useNavigate()
  const [searchParams] = useSearchParams()
  const errorMessage = searchParams.get('message') || '결제에 실패했습니다.'
  const errorCode = searchParams.get('code')

  return (
    <div className="min-h-screen bg-gray-50 flex items-center justify-center">
      <div className="max-w-md w-full bg-white shadow rounded-lg p-8 text-center">
        <div className="text-5xl mb-4">❌</div>
        <h2 className="text-2xl font-bold text-gray-900 mb-4">결제 실패</h2>
        <p className="text-gray-600 mb-2">{errorMessage}</p>
        {errorCode && (
          <p className="text-sm text-gray-500 mb-6">오류 코드: {errorCode}</p>
        )}
        <div className="space-y-3">
          <button
            onClick={() => navigate('/pricing')}
            className="w-full px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"
          >
            다시 시도하기
          </button>
          <button
            onClick={() => navigate('/')}
            className="w-full px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50"
          >
            홈으로 이동
          </button>
        </div>
      </div>
    </div>
  )
}

export default PaymentFail
