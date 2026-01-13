'use client';

import React from 'react';
import Link from 'next/link';
import { usePathname } from 'next/navigation';

interface MenuItem {
  name: string;
  href: string;
  icon: string;
  badge?: number;
}

const menuItems: MenuItem[] = [
  { name: '대시보드', href: '/admin', icon: '📊' },
  { name: '페이지 관리', href: '/admin/pages', icon: '📄', badge: 3 },
  { name: '게시판 관리', href: '/admin/boards', icon: '📝' },
  { name: '공지사항', href: '/admin/notices', icon: '📢' },
  { name: '행사 관리', href: '/admin/events', icon: '🎉' },
  { name: '사용자 관리', href: '/admin/users', icon: '👥' },
  { name: '파일 관리', href: '/admin/files', icon: '📁' },
  { name: '통계 분석', href: '/admin/analytics', icon: '📈' },
  { name: '설정', href: '/admin/settings', icon: '⚙️' },
];

export default function AdminSidebar() {
  const pathname = usePathname();

  return (
    <aside className="w-64 bg-white border-r border-gray-200 min-h-screen">
      {/* 로고 영역 */}
      <div className="p-6 border-b border-gray-200">
        <Link href="/admin" className="flex items-center gap-2">
          <div className="w-10 h-10 bg-primary-600 rounded-lg flex items-center justify-center text-white font-bold text-xl">
            (사)
          </div>
          <div>
            <h1 className="font-bold text-lg">통합관리자</h1>
            <p className="text-xs text-gray-500">Admin Panel</p>
          </div>
        </Link>
      </div>

      {/* 네비게이션 메뉴 */}
      <nav className="p-4">
        <ul className="space-y-1">
          {menuItems.map((item) => {
            const isActive = pathname === item.href || 
                           (item.href !== '/admin' && pathname?.startsWith(item.href));
            
            return (
              <li key={item.href}>
                <Link
                  href={item.href}
                  className={`
                    flex items-center justify-between px-4 py-3 rounded-lg transition-all
                    ${isActive 
                      ? 'bg-primary-50 text-primary-700 font-medium' 
                      : 'text-gray-700 hover:bg-gray-50'
                    }
                  `}
                >
                  <div className="flex items-center gap-3">
                    <span className="text-xl">{item.icon}</span>
                    <span>{item.name}</span>
                  </div>
                  {item.badge && (
                    <span className="bg-primary-600 text-white text-xs px-2 py-1 rounded-full">
                      {item.badge}
                    </span>
                  )}
                </Link>
              </li>
            );
          })}
        </ul>
      </nav>

      {/* 하단 정보 */}
      <div className="absolute bottom-0 left-0 right-0 w-64 p-4 border-t border-gray-200 bg-gray-50">
        <div className="text-xs text-gray-500 text-center">
          <p>Version 1.0.0</p>
          <p className="mt-1">© 2025 국민독서인지문화원</p>
        </div>
      </div>
    </aside>
  );
}
