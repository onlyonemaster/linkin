import { useState, useEffect } from 'react';
import { useNavigate } from 'react-router-dom';
import axios from 'axios';

function AdminDashboard() {
  const [stats, setStats] = useState(null);
  const [loading, setLoading] = useState(true);
  const navigate = useNavigate();

  useEffect(() => {
    fetchDashboard();
  }, []);

  const fetchDashboard = async () => {
    try {
      const token = localStorage.getItem('token');
      if (!token) {
        navigate('/login');
        return;
      }

      const response = await axios.get('/api/v1/admin/dashboard', {
        headers: { Authorization: `Bearer ${token}` }
      });
      setStats(response.data);
    } catch (error) {
      console.error('Dashboard error:', error);
      if (error.response?.status === 403) {
        alert('관리자 권한이 필요합니다.');
        navigate('/dashboard');
      }
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <div className="flex justify-center items-center min-h-screen">
        <div className="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600"></div>
      </div>
    );
  }

  return (
    <div className="max-w-7xl mx-auto px-4 py-8">
      <div className="mb-8">
        <h1 className="text-3xl font-bold text-gray-900">관리자 대시보드</h1>
        <p className="text-gray-600 mt-2">KeyMaster 시스템 전체 현황</p>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div className="bg-white rounded-lg shadow p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600">총 사용자</p>
              <p className="text-3xl font-bold text-gray-900">{stats?.total_users || 0}</p>
            </div>
          </div>
          <p className="text-sm text-green-600 mt-2">활성: {stats?.active_users || 0}명</p>
        </div>

        <div className="bg-white rounded-lg shadow p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600">총 매출</p>
              <p className="text-3xl font-bold text-gray-900">₩{(stats?.total_revenue || 0).toLocaleString()}</p>
            </div>
          </div>
          <p className="text-sm text-blue-600 mt-2">이번 달: ₩{(stats?.monthly_revenue || 0).toLocaleString()}</p>
        </div>

        <div className="bg-white rounded-lg shadow p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600">총 변환</p>
              <p className="text-3xl font-bold text-gray-900">{(stats?.total_converts || 0).toLocaleString()}</p>
            </div>
          </div>
          <p className="text-sm text-purple-600 mt-2">누적 변환 횟수</p>
        </div>

        <div className="bg-white rounded-lg shadow p-6">
          <div className="flex items-center justify-between">
            <div>
              <p className="text-sm text-gray-600">시스템 상태</p>
              <p className="text-2xl font-bold text-green-600">정상</p>
            </div>
          </div>
          <p className="text-sm text-gray-600 mt-2">API 응답 정상</p>
        </div>
      </div>

      <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
        <button
          onClick={() => navigate('/admin/users')}
          className="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow text-left"
        >
          <h3 className="text-lg font-semibold text-gray-900 mb-2">사용자 관리</h3>
          <p className="text-gray-600 text-sm">모든 사용자 조회 및 관리</p>
          <div className="mt-4 text-indigo-600 font-medium">바로가기 →</div>
        </button>

        <button
          onClick={() => navigate('/admin/payments')}
          className="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow text-left"
        >
          <h3 className="text-lg font-semibold text-gray-900 mb-2">결제 내역</h3>
          <p className="text-gray-600 text-sm">모든 결제 내역 조회</p>
          <div className="mt-4 text-indigo-600 font-medium">바로가기 →</div>
        </button>

        <button
          onClick={() => navigate('/dashboard')}
          className="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow text-left"
        >
          <h3 className="text-lg font-semibold text-gray-900 mb-2">일반 대시보드</h3>
          <p className="text-gray-600 text-sm">일반 사용자 모드로 전환</p>
          <div className="mt-4 text-indigo-600 font-medium">전환하기 →</div>
        </button>
      </div>
    </div>
  );
}

export default AdminDashboard;
