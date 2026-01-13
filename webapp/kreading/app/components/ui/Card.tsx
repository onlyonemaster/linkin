import React from 'react';
import Link from 'next/link';

interface CardProps {
  children: React.ReactNode;
  href?: string;
  className?: string;
  padding?: 'none' | 'sm' | 'md' | 'lg';
  shadow?: 'none' | 'sm' | 'md' | 'lg';
  hover?: boolean;
  onClick?: () => void;
}

export default function Card({
  children,
  href,
  className = '',
  padding = 'md',
  shadow = 'md',
  hover = false,
  onClick,
}: CardProps) {
  // 기본 스타일
  const baseStyles = 'bg-white rounded-lg transition-all duration-200';
  
  // Padding 스타일
  const paddingStyles = {
    none: '',
    sm: 'p-4',
    md: 'p-6',
    lg: 'p-8',
  };
  
  // Shadow 스타일
  const shadowStyles = {
    none: '',
    sm: 'shadow-sm',
    md: 'shadow-md',
    lg: 'shadow-lg',
  };
  
  // Hover 스타일
  const hoverStyles = hover ? 'hover:shadow-xl hover:-translate-y-1 cursor-pointer' : '';
  
  // 모든 스타일 조합
  const combinedStyles = `${baseStyles} ${paddingStyles[padding]} ${shadowStyles[shadow]} ${hoverStyles} ${className}`;
  
  // href가 있으면 Link로 감싸기
  if (href) {
    return (
      <Link href={href} className={combinedStyles}>
        {children}
      </Link>
    );
  }
  
  // onClick이 있으면 div with onClick
  if (onClick) {
    return (
      <div onClick={onClick} className={combinedStyles}>
        {children}
      </div>
    );
  }
  
  // 일반 div로 렌더링
  return (
    <div className={combinedStyles}>
      {children}
    </div>
  );
}
