'use client';

import React, { useState } from 'react';
import { useRouter } from 'next/navigation';

interface AdminUser {
  name: string;
  email: string;
  role: string;
  avatar?: string;
}

export default function AdminHeader() {
  const router = useRouter();
  const [showUserMenu, setShowUserMenu] = useState(false);
  
  // 임시 사용자 정보 (실제로는 세션/토큰에서 가져와야 함)
  const user: AdminUser = {
    name: '시스템 관리자',
    email: 'admin@krcc.kiam.kr',
    role: 'super_admin',
  };

  const handleLogout = async () => {
    try {
      // 로그아웃 API 호출
      const response = await fetch('/api/admin/auth/logout', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
      });

      if (response.ok) {
        // 로컬 스토리지 정리
        if (typeof window !== 'undefined') {
          localStorage.removeItem('admin_token');
          localStorage.removeItem('admin_user');
          sessionStorage.clear();
        }
        
        // 로그인 페이지로 이동
        router.push('/admin/auth/login');
        
        // 페이지 새로고침으로 완전히 초기화
        setTimeout(() => {
          window.location.href = '/admin/auth/login';
        }, 100);
      } else {
        console.error('로그아웃 실패');
        // 실패해도 로그인 페이지로 이동
        router.push('/admin/auth/login');
      }
    } catch (error) {
      console.error('Logout error:', error);
      // 에러 발생 시에도 로그인 페이지로 이동
      router.push('/admin/auth/login');
    }
  };

  return (
    <header className="bg-white border-b border-gray-200 sticky top-0 z-10">
      <div className="flex items-center justify-between px-6 py-4">
        {/* 왼쪽: 페이지 타이틀 */}
        <div>
          <h2 className="text-xl font-bold text-gray-900">관리자 대시보드</h2>
          <p className="text-sm text-gray-500">시스템 현황 및 관리</p>
        </div>

        {/* 오른쪽: 알림 + 사용자 메뉴 */}
        <div className="flex items-center gap-4">
          {/* 알림 버튼 */}
          <button className="relative p-2 text-gray-400 hover:text-gray-600 rounded-lg hover:bg-gray-100">
            <span className="text-xl">🔔</span>
            <span className="absolute top-1 right-1 w-2 h-2 bg-red-500 rounded-full"></span>
          </button>

          {/* 사용자 메뉴 */}
          <div className="relative">
            <button
              onClick={() => setShowUserMenu(!showUserMenu)}
              className="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-100 transition-colors"
            >
              <div className="w-10 h-10 bg-primary-600 rounded-full flex items-center justify-center text-white font-bold">
                {user.name.charAt(0)}
              </div>
              <div className="text-left">
                <p className="text-sm font-medium text-gray-900">{user.name}</p>
                <p className="text-xs text-gray-500">
                  {user.role === 'super_admin' ? '최고 관리자' : '관리자'}
                </p>
              </div>
              <span className="text-gray-400">▼</span>
            </button>

            {/* 드롭다운 메뉴 */}
            {showUserMenu && (
              <div className="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-2">
                <div className="px-4 py-3 border-b border-gray-100">
                  <p className="text-sm font-medium text-gray-900">{user.name}</p>
                  <p className="text-xs text-gray-500">{user.email}</p>
                </div>
                
                <a
                  href="https://krcc.kiam.kr/"
                  target="_blank"
                  rel="noopener noreferrer"
                  className="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2"
                >
                  <span>🏠</span>
                  <span>홈페이지 가기</span>
                  <span className="ml-auto text-xs text-gray-400">↗</span>
                </a>
                
                <button
                  onClick={() => router.push('/admin/profile')}
                  className="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2"
                >
                  <span>👤</span>
                  <span>내 프로필</span>
                </button>
                
                <button
                  onClick={() => router.push('/admin/settings')}
                  className="w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 flex items-center gap-2"
                >
                  <span>⚙️</span>
                  <span>설정</span>
                </button>
                
                <div className="border-t border-gray-100 mt-2 pt-2">
                  <button
                    onClick={handleLogout}
                    className="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50 flex items-center gap-2"
                  >
                    <span>🚪</span>
                    <span>로그아웃</span>
                  </button>
                </div>
              </div>
            )}
          </div>
        </div>
      </div>
    </header>
  );
}
