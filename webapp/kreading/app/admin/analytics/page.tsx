'use client';

import { useState, useEffect } from 'react';
import { Line, Bar, Doughnut } from 'react-chartjs-2';
import {
  Chart as ChartJS,
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  ArcElement,
  Title,
  Tooltip,
  Legend,
} from 'chart.js';

ChartJS.register(
  CategoryScale,
  LinearScale,
  PointElement,
  LineElement,
  BarElement,
  ArcElement,
  Title,
  Tooltip,
  Legend
);

export default function AnalyticsPage() {
  const [period, setPeriod] = useState<'week' | 'month' | 'year'>('week');
  const [stats, setStats] = useState({
    totalVisits: 12543,
    uniqueVisitors: 8234,
    pageViews: 45678,
    avgDuration: '3:45',
    bounceRate: '42.3%',
  });

  // 방문자 추이 데이터
  const visitorsData = {
    labels: ['월', '화', '수', '목', '금', '토', '일'],
    datasets: [
      {
        label: '방문자 수',
        data: [1200, 1900, 1500, 2100, 1800, 2400, 2200],
        borderColor: 'rgb(59, 130, 246)',
        backgroundColor: 'rgba(59, 130, 246, 0.1)',
        tension: 0.4,
      },
    ],
  };

  // 페이지뷰 데이터
  const pageViewsData = {
    labels: ['홈', '프로그램', '참여하기', '소통', '기관소개'],
    datasets: [
      {
        label: '페이지뷰',
        data: [8500, 6200, 4100, 5300, 3400],
        backgroundColor: [
          'rgba(59, 130, 246, 0.8)',
          'rgba(16, 185, 129, 0.8)',
          'rgba(251, 146, 60, 0.8)',
          'rgba(139, 92, 246, 0.8)',
          'rgba(236, 72, 153, 0.8)',
        ],
      },
    ],
  };

  // 트래픽 소스 데이터
  const trafficSourceData = {
    labels: ['직접 방문', '검색 엔진', '소셜 미디어', '참조 사이트', '기타'],
    datasets: [
      {
        data: [35, 28, 18, 12, 7],
        backgroundColor: [
          'rgba(59, 130, 246, 0.8)',
          'rgba(16, 185, 129, 0.8)',
          'rgba(251, 146, 60, 0.8)',
          'rgba(139, 92, 246, 0.8)',
          'rgba(156, 163, 175, 0.8)',
        ],
      },
    ],
  };

  const chartOptions = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: {
        position: 'top' as const,
      },
    },
  };

  return (
    <div className="space-y-6">
      <div className="flex justify-between items-center">
        <div>
          <h1 className="text-2xl font-bold text-gray-900">통계 분석</h1>
          <p className="mt-1 text-sm text-gray-500">
            사이트 방문 및 사용자 행동 통계
          </p>
        </div>
        <div className="flex gap-2">
          <button
            onClick={() => setPeriod('week')}
            className={`px-4 py-2 rounded-lg transition-colors ${
              period === 'week'
                ? 'bg-primary-600 text-white'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            }`}
          >
            최근 1주
          </button>
          <button
            onClick={() => setPeriod('month')}
            className={`px-4 py-2 rounded-lg transition-colors ${
              period === 'month'
                ? 'bg-primary-600 text-white'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            }`}
          >
            최근 1개월
          </button>
          <button
            onClick={() => setPeriod('year')}
            className={`px-4 py-2 rounded-lg transition-colors ${
              period === 'year'
                ? 'bg-primary-600 text-white'
                : 'bg-gray-100 text-gray-700 hover:bg-gray-200'
            }`}
          >
            최근 1년
          </button>
        </div>
      </div>

      {/* 주요 지표 카드 */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6">
        <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
          <p className="text-sm text-gray-500 mb-1">총 방문 수</p>
          <p className="text-2xl font-bold text-gray-900">{stats.totalVisits.toLocaleString()}</p>
          <p className="text-sm text-green-600 mt-2">↑ 12.5%</p>
        </div>
        <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
          <p className="text-sm text-gray-500 mb-1">순 방문자 수</p>
          <p className="text-2xl font-bold text-gray-900">{stats.uniqueVisitors.toLocaleString()}</p>
          <p className="text-sm text-green-600 mt-2">↑ 8.3%</p>
        </div>
        <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
          <p className="text-sm text-gray-500 mb-1">페이지뷰</p>
          <p className="text-2xl font-bold text-gray-900">{stats.pageViews.toLocaleString()}</p>
          <p className="text-sm text-green-600 mt-2">↑ 15.2%</p>
        </div>
        <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
          <p className="text-sm text-gray-500 mb-1">평균 체류시간</p>
          <p className="text-2xl font-bold text-gray-900">{stats.avgDuration}</p>
          <p className="text-sm text-green-600 mt-2">↑ 5.7%</p>
        </div>
        <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
          <p className="text-sm text-gray-500 mb-1">이탈률</p>
          <p className="text-2xl font-bold text-gray-900">{stats.bounceRate}</p>
          <p className="text-sm text-red-600 mt-2">↓ 3.1%</p>
        </div>
      </div>

      {/* 차트 영역 */}
      <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {/* 방문자 추이 */}
        <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">방문자 추이</h3>
          <div className="h-64">
            <Line data={visitorsData} options={chartOptions} />
          </div>
        </div>

        {/* 페이지별 조회수 */}
        <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">페이지별 조회수</h3>
          <div className="h-64">
            <Bar data={pageViewsData} options={chartOptions} />
          </div>
        </div>

        {/* 트래픽 소스 */}
        <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">트래픽 소스</h3>
          <div className="h-64 flex justify-center">
            <Doughnut data={trafficSourceData} options={chartOptions} />
          </div>
        </div>

        {/* 인기 콘텐츠 */}
        <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
          <h3 className="text-lg font-semibold text-gray-900 mb-4">인기 콘텐츠</h3>
          <div className="space-y-3">
            {[
              { title: 'AI 교육 프로그램 안내', views: 3245, change: 12 },
              { title: '2024 독서 문화 행사', views: 2834, change: 8 },
              { title: '기관 소개', views: 2156, change: -3 },
              { title: '교육 신청 안내', views: 1923, change: 15 },
              { title: '연구 활동 소개', views: 1567, change: 5 },
            ].map((item, index) => (
              <div key={index} className="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                <div>
                  <p className="text-sm font-medium text-gray-900">{item.title}</p>
                  <p className="text-xs text-gray-500">{item.views.toLocaleString()} 조회</p>
                </div>
                <span className={`text-xs font-medium ${item.change >= 0 ? 'text-green-600' : 'text-red-600'}`}>
                  {item.change >= 0 ? '↑' : '↓'} {Math.abs(item.change)}%
                </span>
              </div>
            ))}
          </div>
        </div>
      </div>

      {/* 실시간 통계 */}
      <div className="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
        <h3 className="text-lg font-semibold text-gray-900 mb-4">실시간 통계</h3>
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <p className="text-sm text-gray-500 mb-2">현재 접속자</p>
            <p className="text-3xl font-bold text-primary-600">127명</p>
          </div>
          <div>
            <p className="text-sm text-gray-500 mb-2">오늘 신규 방문자</p>
            <p className="text-3xl font-bold text-green-600">1,234명</p>
          </div>
          <div>
            <p className="text-sm text-gray-500 mb-2">오늘 총 페이지뷰</p>
            <p className="text-3xl font-bold text-purple-600">5,678회</p>
          </div>
        </div>
      </div>
    </div>
  );
}
