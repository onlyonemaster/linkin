'use client';

import { usePathname } from 'next/navigation';
import dynamic from 'next/dynamic';
import Footer from './Footer';

// Header는 서버 컴포넌트이므로 동적으로 import할 수 없습니다.
// 대신 HeaderClient만 사용
import HeaderClient from './HeaderClient';
import { useState, useEffect } from 'react';

export default function ConditionalLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  const pathname = usePathname();
  const [siteName, setSiteName] = useState('국민독서인지문화원');
  
  useEffect(() => {
    // 클라이언트에서 사이트 이름 가져오기
    fetch('/api/settings')
      .then(res => res.json())
      .then(data => {
        if (data.name) {
          setSiteName(data.name);
        }
      })
      .catch(() => {
        // 기본값 사용
      });
  }, []);
  
  // 관리자 페이지인지 확인
  const isAdminPage = pathname.startsWith('/admin');
  
  if (isAdminPage) {
    // 관리자 페이지는 자체 레이아웃을 사용
    return <>{children}</>;
  }
  
  // 일반 페이지는 Header와 Footer 포함
  return (
    <>
      <HeaderClient siteName={siteName} />
      <main className="flex-grow">{children}</main>
      <Footer />
    </>
  );
}

