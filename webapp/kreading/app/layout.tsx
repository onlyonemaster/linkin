import type { Metadata } from 'next';
import './globals.css';
import { getSettingsFromDB } from './lib/config/site';

export async function generateMetadata(): Promise<Metadata> {
  const settings = await getSettingsFromDB();
  
  return {
    title: {
      default: settings.name,
      template: `%s | ${settings.name}`,
    },
    description: settings.description,
    keywords: ['AI교육', '독서문화', '인재개발', settings.name, 'KRCCI'],
    authors: [{ name: settings.name }],
    creator: settings.name,
    publisher: settings.name,
    openGraph: {
      type: 'website',
      locale: 'ko_KR',
      url: 'https://krcc.kiam.kr',
      title: settings.name,
      description: settings.description,
      siteName: settings.name,
    },
  };
}

export default function RootLayout({
  children,
}: {
  children: React.ReactNode;
}) {
  return (
    <html lang="ko" className="scroll-smooth">
      <body className="min-h-screen flex flex-col bg-white text-gray-900 antialiased">
        {children}
      </body>
    </html>
  );
}
