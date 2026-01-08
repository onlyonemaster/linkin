import React from 'react';
import AdminSidebar from './components/layout/AdminSidebar';
import AdminHeader from './components/layout/AdminHeader';

export const metadata = {
  title: '관리자 - 국민독서인지문화원',
  description: '국민독서인지문화원 관리자 페이지',
};

export default function AdminLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <div className="fixed inset-0 flex min-h-screen bg-gray-50 z-50">
      {/* 사이드바 */}
      <AdminSidebar />
      
      {/* 메인 컨텐츠 영역 */}
      <div className="flex-1 flex flex-col overflow-auto">
        {/* 헤더 */}
        <AdminHeader />
        
        {/* 컨텐츠 */}
        <main className="flex-1 p-6">
          {children}
        </main>
      </div>
    </div>
  );
}
