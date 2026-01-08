import { ReactNode } from 'react';
import Container from './Container';

interface SectionProps {
  children: ReactNode;
  title?: string;
  subtitle?: string;
  background?: 'white' | 'gray' | 'primary';
  padding?: 'sm' | 'md' | 'lg' | 'none';
  containerWidth?: 'sm' | 'md' | 'lg' | 'xl' | '2xl' | 'full';
  className?: string;
}

const backgroundClasses = {
  white: 'bg-white',
  gray: 'bg-gray-50',
  primary: 'bg-primary-600',
};

const paddingClasses = {
  none: '',
  sm: 'py-6',
  md: 'py-8 md:py-12',
  lg: 'py-12 md:py-16',
};

export default function Section({
  children,
  title,
  subtitle,
  background = 'white',
  padding = 'md',
  containerWidth = 'xl',
  className = '',
}: SectionProps) {
  const textColorClass = background === 'primary' ? 'text-white' : 'text-gray-900';
  const subtitleColorClass = background === 'primary' ? 'text-primary-100' : 'text-gray-600';

  return (
    <section className={`${backgroundClasses[background]} ${paddingClasses[padding]} ${className}`}>
      <Container maxWidth={containerWidth}>
        {(title || subtitle) && (
          <div className="text-center mb-6 md:mb-8">
            {title && (
              <h2 className={`text-3xl md:text-4xl font-bold ${textColorClass} mb-4`}>
                {title}
              </h2>
            )}
            {subtitle && (
              <p className={`text-lg ${subtitleColorClass} max-w-2xl mx-auto`}>
                {subtitle}
              </p>
            )}
          </div>
        )}
        {children}
      </Container>
    </section>
  );
}
