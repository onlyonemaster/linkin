import React from 'react';
import Card from '@/app/components/ui/Card';
import Badge from '@/app/components/ui/Badge';

// 통계 카드 컴포넌트
interface StatCardProps {
  title: string;
  value: string | number;
  icon: string;
  trend?: {
    value: number;
    isPositive: boolean;
  };
  color?: 'primary' | 'success' | 'warning' | 'danger';
}

function StatCard({ title, value, icon, trend, color = 'primary' }: StatCardProps) {
  const colorClasses = {
    primary: 'bg-primary-50 text-primary-600',
    success: 'bg-green-50 text-green-600',
    warning: 'bg-yellow-50 text-yellow-600',
    danger: 'bg-red-50 text-red-600',
  };

  return (
    <Card padding="lg" shadow="md" hover>
      <div className="flex items-start justify-between">
        <div>
          <p className="text-sm text-gray-600 mb-1">{title}</p>
          <h3 className="text-3xl font-bold text-gray-900 mb-2">{value}</h3>
          {trend && (
            <div className="flex items-center gap-1 text-sm">
              <span className={trend.isPositive ? 'text-green-600' : 'text-red-600'}>
                {trend.isPositive ? '↑' : '↓'} {Math.abs(trend.value)}%
              </span>
              <span className="text-gray-500">지난 달 대비</span>
            </div>
          )}
        </div>
        <div className={`w-12 h-12 rounded-lg ${colorClasses[color]} flex items-center justify-center text-2xl`}>
          {icon}
        </div>
      </div>
    </Card>
  );
}

// 최근 활동 아이템
interface Activity {
  id: number;
  type: 'page' | 'notice' | 'event' | 'user';
  action: string;
  title: string;
  user: string;
  timestamp: string;
}

function ActivityItem({ activity }: { activity: Activity }) {
  const typeIcons = {
    page: '📄',
    notice: '📢',
    event: '🎉',
    user: '👤',
  };

  const typeColors: Record<Activity['type'], any> = {
    page: 'primary',
    notice: 'info',
    event: 'warning',
    user: 'success',
  };

  return (
    <div className="flex items-start gap-3 p-3 hover:bg-gray-50 rounded-lg transition-colors">
      <div className="text-2xl">{typeIcons[activity.type]}</div>
      <div className="flex-1 min-w-0">
        <div className="flex items-center gap-2 mb-1">
          <Badge variant={typeColors[activity.type]} size="sm">
            {activity.action}
          </Badge>
          <span className="text-sm text-gray-900 font-medium truncate">
            {activity.title}
          </span>
        </div>
        <div className="flex items-center gap-2 text-xs text-gray-500">
          <span>{activity.user}</span>
          <span>•</span>
          <span>{activity.timestamp}</span>
        </div>
      </div>
    </div>
  );
}

export default function AdminDashboardPage() {
  // 임시 데이터
  const stats = [
    {
      title: '전체 페이지',
      value: '42',
      icon: '📄',
      trend: { value: 12, isPositive: true },
      color: 'primary' as const,
    },
    {
      title: '공지사항',
      value: '18',
      icon: '📢',
      trend: { value: 5, isPositive: true },
      color: 'success' as const,
    },
    {
      title: '진행 중 행사',
      value: '6',
      icon: '🎉',
      color: 'warning' as const,
    },
    {
      title: '총 회원',
      value: '1,234',
      icon: '👥',
      trend: { value: 23, isPositive: true },
      color: 'primary' as const,
    },
  ];

  const recentActivities: Activity[] = [
    {
      id: 1,
      type: 'page',
      action: '생성',
      title: '프로그램 소개 페이지',
      user: '김관리',
      timestamp: '5분 전',
    },
    {
      id: 2,
      type: 'notice',
      action: '수정',
      title: '2025년 신년 인사',
      user: '이관리',
      timestamp: '1시간 전',
    },
    {
      id: 3,
      type: 'event',
      action: '등록',
      title: '독서토론 프로그램 설명회',
      user: '박관리',
      timestamp: '2시간 전',
    },
    {
      id: 4,
      type: 'user',
      action: '가입',
      title: '새 회원 (홍길동)',
      user: '시스템',
      timestamp: '3시간 전',
    },
    {
      id: 5,
      type: 'page',
      action: '삭제',
      title: '임시 페이지',
      user: '최관리',
      timestamp: '5시간 전',
    },
  ];

  const quickStats = [
    { label: '오늘 방문자', value: '1,234' },
    { label: '이번 주', value: '8,456' },
    { label: '이번 달', value: '34,567' },
    { label: '전체', value: '123,456' },
  ];

  return (
    <div className="space-y-6">
      {/* 페이지 헤더 */}
      <div>
        <h1 className="text-2xl font-bold text-gray-900 mb-2">대시보드</h1>
        <p className="text-gray-600">시스템 현황을 한눈에 확인하세요</p>
      </div>

      {/* 통계 카드 그리드 */}
      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        {stats.map((stat, index) => (
          <StatCard key={index} {...stat} />
        ))}
      </div>

      {/* 메인 컨텐츠 그리드 */}
      <div className="grid lg:grid-cols-3 gap-6">
        {/* 최근 활동 */}
        <div className="lg:col-span-2">
          <Card padding="none" shadow="md">
            <div className="p-6 border-b border-gray-200">
              <h2 className="text-lg font-bold text-gray-900">최근 활동</h2>
              <p className="text-sm text-gray-600 mt-1">최근 시스템 활동 내역</p>
            </div>
            <div className="p-3">
              {recentActivities.map((activity) => (
                <ActivityItem key={activity.id} activity={activity} />
              ))}
            </div>
            <div className="p-4 border-t border-gray-200 text-center">
              <button className="text-sm text-primary-600 hover:text-primary-700 font-medium">
                모든 활동 보기 →
              </button>
            </div>
          </Card>
        </div>

        {/* 우측 사이드 */}
        <div className="space-y-6">
          {/* 빠른 통계 */}
          <Card padding="lg" shadow="md">
            <h3 className="text-lg font-bold text-gray-900 mb-4">방문자 통계</h3>
            <div className="space-y-3">
              {quickStats.map((stat, index) => (
                <div key={index} className="flex items-center justify-between py-2 border-b border-gray-100 last:border-0">
                  <span className="text-sm text-gray-600">{stat.label}</span>
                  <span className="text-lg font-bold text-gray-900">{stat.value}</span>
                </div>
              ))}
            </div>
          </Card>

          {/* 빠른 작업 */}
          <Card padding="lg" shadow="md">
            <h3 className="text-lg font-bold text-gray-900 mb-4">빠른 작업</h3>
            <div className="space-y-2">
              <button className="w-full px-4 py-3 bg-primary-50 hover:bg-primary-100 text-primary-700 rounded-lg text-sm font-medium transition-colors text-left flex items-center gap-2">
                <span>➕</span>
                <span>새 페이지 만들기</span>
              </button>
              <button className="w-full px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-lg text-sm font-medium transition-colors text-left flex items-center gap-2">
                <span>📢</span>
                <span>공지사항 작성</span>
              </button>
              <button className="w-full px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-lg text-sm font-medium transition-colors text-left flex items-center gap-2">
                <span>🎉</span>
                <span>행사 등록</span>
              </button>
              <button className="w-full px-4 py-3 bg-gray-50 hover:bg-gray-100 text-gray-700 rounded-lg text-sm font-medium transition-colors text-left flex items-center gap-2">
                <span>👥</span>
                <span>회원 관리</span>
              </button>
            </div>
          </Card>

          {/* 시스템 상태 */}
          <Card padding="lg" shadow="md">
            <h3 className="text-lg font-bold text-gray-900 mb-4">시스템 상태</h3>
            <div className="space-y-3">
              <div className="flex items-center justify-between">
                <span className="text-sm text-gray-600">서버 상태</span>
                <Badge variant="success" size="sm">정상</Badge>
              </div>
              <div className="flex items-center justify-between">
                <span className="text-sm text-gray-600">데이터베이스</span>
                <Badge variant="success" size="sm">정상</Badge>
              </div>
              <div className="flex items-center justify-between">
                <span className="text-sm text-gray-600">디스크 사용량</span>
                <span className="text-sm font-medium text-gray-900">45%</span>
              </div>
              <div className="flex items-center justify-between">
                <span className="text-sm text-gray-600">메모리 사용량</span>
                <span className="text-sm font-medium text-gray-900">62%</span>
              </div>
            </div>
          </Card>
        </div>
      </div>
    </div>
  );
}
