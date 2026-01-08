/** @type {import('next').NextConfig} */
const nextConfig = {
  images: {
    domains: ['localhost'],
    remotePatterns: [
      {
        protocol: 'https',
        hostname: '**.supabase.co',
      },
    ],
  },
  // 향후 환경 변수 추가
  env: {
    SITE_NAME: '국민AI역량진흥문화원',
    SITE_DESCRIPTION: 'AI가 일하는 시대, 인간은 방향을 설계합니다',
  },
}

module.exports = nextConfig
