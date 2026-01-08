'use client';

import Link from 'next/link';
import { useState, useEffect } from 'react';
import { useRouter } from 'next/navigation';

interface HeaderClientProps {
  siteName: string;
}

interface UserInfo {
  name: string;
  email: string;
  role?: string;
}

export default function HeaderClient({ siteName }: HeaderClientProps) {
  const router = useRouter();
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false);
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [userInfo, setUserInfo] = useState<UserInfo | null>(null);
  const [showUserMenu, setShowUserMenu] = useState(false);
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    // 로그인 상태 확인 (일반 사용자만)
    const checkLoginStatus = () => {
      // 메인 사이트에서는 일반 사용자 토큰만 확인
      const token = localStorage.getItem('user_token');
      const userStr = localStorage.getItem('user_info');
      
      if (token && userStr) {
        try {
          const user = JSON.parse(userStr);
          // 일반 사용자만 표시 (관리자는 /admin으로 이동)
          if (user.role !== 'admin' && user.role !== 'super_admin') {
            setUserInfo(user);
            setIsLoggedIn(true);
          } else {
            // 관리자는 메인 사이트에 표시하지 않음
            setIsLoggedIn(false);
            setUserInfo(null);
          }
        } catch (error) {
          console.error('Failed to parse user info:', error);
          setIsLoggedIn(false);
        }
      } else {
        setIsLoggedIn(false);
        setUserInfo(null);
      }
      setIsLoading(false);
    };

    checkLoginStatus();

    // 로그인 상태 변경 감지 (storage 이벤트와 focus 이벤트)
    window.addEventListener('storage', checkLoginStatus);
    window.addEventListener('focus', checkLoginStatus);
    
    return () => {
      window.removeEventListener('storage', checkLoginStatus);
      window.removeEventListener('focus', checkLoginStatus);
    };
  }, []);

  const handleLogout = async () => {
    try {
      // 일반 사용자 로그아웃
      await fetch('/api/auth/logout', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
      });

      // 일반 사용자 로컬 스토리지만 정리
      localStorage.removeItem('user_token');
      localStorage.removeItem('user_info');
      sessionStorage.clear();
      
      setIsLoggedIn(false);
      setUserInfo(null);
      
      // 메인 페이지로 이동
      window.location.href = '/';
    } catch (error) {
      console.error('Logout error:', error);
      window.location.href = '/';
    }
  };

  const navigation = [
    {
      name: '기관소개',
      href: '/about',
      dropdown: [
        { name: '기관 소개', href: '/about' },
        { name: '비전/미션', href: '/about/vision' },
        { name: '조직도', href: '/about/organization' },
        { name: '오시는 길', href: '/about/location' },
      ],
    },
    {
      name: '활동',
      href: '/programs',
      dropdown: [
        { name: '교육 프로그램', href: '/programs/education' },
        { name: '문화 활동', href: '/programs/culture' },
        { name: '연구 활동', href: '/programs/research' },
      ],
    },
    {
      name: '참여',
      href: '/participation',
    },
    {
      name: '소통',
      href: '/community',
      dropdown: [
        { name: '공지사항', href: '/community/notices' },
        { name: '행사', href: '/community/events' },
        { name: '자료실', href: '/community/resources' },
      ],
    },
  ];

  return (
    <header className="sticky top-0 z-50 bg-primary-700 shadow-lg">
      <nav className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="flex h-20 items-center justify-between">
          {/* Logo */}
          <div className="flex items-center">
            <Link href="/" className="flex items-center space-x-3">
              <div className="h-10 w-10 rounded-lg bg-white flex items-center justify-center">
                <span className="text-2xl font-bold text-primary-600">(사)</span>
              </div>
              <div className="hidden sm:block">
                <div className="text-lg font-bold text-white">{siteName}</div>
                <div className="text-xs text-primary-100">문화체육관광부 산하법인</div>
              </div>
            </Link>
          </div>

          {/* Desktop Navigation */}
          <div className="hidden lg:flex lg:items-center lg:space-x-8">
            {navigation.map((item) => (
              <div key={item.name} className="relative group">
                <Link
                  href={item.href}
                  className="inline-flex items-center px-3 py-2 text-sm font-medium text-white hover:text-primary-100 transition-colors"
                >
                  {item.name}
                  {item.dropdown && (
                    <svg
                      className="ml-1 h-4 w-4 transition-transform group-hover:rotate-180"
                      fill="none"
                      viewBox="0 0 24 24"
                      stroke="currentColor"
                    >
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                    </svg>
                  )}
                </Link>

                {/* Dropdown Menu */}
                {item.dropdown && (
                  <div className="absolute left-0 mt-2 w-48 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200">
                    <div className="rounded-lg bg-white shadow-lg ring-1 ring-black ring-opacity-5 py-2">
                      {item.dropdown.map((subItem) => (
                        <Link
                          key={subItem.name}
                          href={subItem.href}
                          className="block px-4 py-2 text-sm text-gray-700 hover:bg-primary-50 hover:text-primary-600 transition-colors"
                        >
                          {subItem.name}
                        </Link>
                      ))}
                    </div>
                  </div>
                )}
              </div>
            ))}
          </div>

          {/* Right side buttons */}
          <div className="hidden lg:flex lg:items-center lg:space-x-4">
            <button
              type="button"
              className="rounded-lg p-2 text-white hover:bg-primary-600 transition-colors"
              aria-label="검색"
            >
              <svg className="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
              </svg>
            </button>
            
            {isLoading ? (
              <div className="rounded-lg bg-white/20 px-4 py-2 h-10 w-20 animate-pulse"></div>
            ) : isLoggedIn && userInfo ? (
              <div className="relative">
                <button
                  onClick={() => setShowUserMenu(!showUserMenu)}
                  className="flex items-center gap-2 rounded-lg bg-white px-4 py-2 text-sm font-medium text-primary-700 hover:bg-primary-50 transition-colors"
                >
                  <div className="w-6 h-6 bg-primary-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                    {userInfo.name?.charAt(0) || '사'}
                  </div>
                  <span>{userInfo.name || '사용자'}</span>
                  <svg className="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                  </svg>
                </button>

                {showUserMenu && (
                  <div className="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg border border-gray-200 py-2 z-50">
                    <div className="px-4 py-3 border-b border-gray-100">
                      <p className="text-sm font-medium text-gray-900">{userInfo.name}</p>
                      <p className="text-xs text-gray-500">{userInfo.email}</p>
                    </div>
                    
                    <Link
                      href="/user/profile"
                      className="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50"
                      onClick={() => setShowUserMenu(false)}
                    >
                      <span className="flex items-center gap-2">
                        <span>👤</span>
                        <span>마이페이지</span>
                      </span>
                    </Link>
                    
                    <div className="border-t border-gray-100 mt-2 pt-2">
                      <button
                        onClick={handleLogout}
                        className="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50"
                      >
                        <span className="flex items-center gap-2">
                          <span>🚪</span>
                          <span>로그아웃</span>
                        </span>
                      </button>
                    </div>
                  </div>
                )}
              </div>
            ) : (
              <div className="flex items-center gap-2">
                <Link
                  href="/auth/login"
                  className="rounded-lg bg-white px-4 py-2 text-sm font-medium text-primary-700 hover:bg-primary-50 transition-colors"
                >
                  로그인
                </Link>
                <Link
                  href="/admin/auth/login"
                  className="rounded-lg bg-white p-2 text-primary-700 hover:bg-primary-50 transition-colors"
                  title="관리자 로그인"
                >
                  <svg className="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                    <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                </Link>
              </div>
            )}
          </div>

          {/* Mobile menu button */}
          <div className="flex lg:hidden">
            <button
              type="button"
              className="inline-flex items-center justify-center rounded-md p-2 text-white hover:bg-primary-600 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white"
              onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
              aria-label="메뉴"
            >
              <svg className="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                {mobileMenuOpen ? (
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M6 18L18 6M6 6l12 12" />
                ) : (
                  <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M4 6h16M4 12h16M4 18h16" />
                )}
              </svg>
            </button>
          </div>
        </div>

        {/* Mobile menu */}
        {mobileMenuOpen && (
          <div className="lg:hidden">
            <div className="space-y-1 pb-3 pt-2">
              {navigation.map((item) => (
                <div key={item.name}>
                  <Link
                    href={item.href}
                    className="block px-3 py-2 text-base font-medium text-white hover:bg-primary-600 transition-colors"
                  >
                    {item.name}
                  </Link>
                  {item.dropdown && (
                    <div className="pl-4">
                      {item.dropdown.map((subItem) => (
                        <Link
                          key={subItem.name}
                          href={subItem.href}
                          className="block px-3 py-2 text-sm text-primary-100 hover:bg-primary-600 transition-colors"
                        >
                          {subItem.name}
                        </Link>
                      ))}
                    </div>
                  )}
                </div>
              ))}
              
              {!isLoading && (
                <>
                  {isLoggedIn && userInfo ? (
                    <div className="border-t border-primary-600 mt-3 pt-3">
                      <div className="px-3 py-2">
                        <p className="text-sm font-medium text-white">{userInfo.name}</p>
                        <p className="text-xs text-primary-100">{userInfo.email}</p>
                      </div>
                      <Link
                        href="/user/profile"
                        className="block px-3 py-2 text-base font-medium text-white hover:bg-primary-600 transition-colors"
                        onClick={() => setMobileMenuOpen(false)}
                      >
                        👤 마이페이지
                      </Link>
                      <button
                        onClick={() => {
                          handleLogout();
                          setMobileMenuOpen(false);
                        }}
                        className="w-full text-left block px-3 py-2 text-base font-medium text-white hover:bg-red-600 transition-colors"
                      >
                        🚪 로그아웃
                      </button>
                    </div>
                  ) : (
                    <div className="border-t border-primary-600 mt-3 pt-3">
                      <Link
                        href="/auth/login"
                        className="block px-3 py-2 text-base font-medium text-white hover:bg-primary-600 transition-colors"
                      >
                        로그인
                      </Link>
                      <Link
                        href="/admin/auth/login"
                        className="block px-3 py-2 text-base font-medium text-primary-100 hover:bg-primary-600 transition-colors"
                      >
                        ⚙️ 관리자 로그인
                      </Link>
                    </div>
                  )}
                </>
              )}
            </div>
          </div>
        )}
      </nav>
    </header>
  );
}
