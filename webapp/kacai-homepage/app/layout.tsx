import type { Metadata } from "next";
import { Noto_Sans_KR } from "next/font/google";
import "./globals.css";

const notoSansKR = Noto_Sans_KR({
  subsets: ["latin"],
  weight: ["400", "500", "700"],
  variable: "--font-noto-sans",
});

export const metadata: Metadata = {
  title: "국민AI역량진흥문화원 | National AI Competency Promotion Culture Center",
  description: "AI가 일하는 시대, 인간은 방향을 설계합니다. 독서와 인지역량을 통한 AI 시대 인재 양성",
  keywords: "AI역량, 독서교육, 인지역량, 인재개발, 원페이지북, 3KEY",
};

export default function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode;
}>) {
  return (
    <html lang="ko">
      <body className={`${notoSansKR.variable} font-sans antialiased`}>
        {children}
      </body>
    </html>
  );
}
