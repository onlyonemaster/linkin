import { queryOne } from '@/lib/db';

// Cache for settings to avoid multiple DB queries
let settingsCache: Record<string, any> | null = null;
let cacheTimestamp: number = 0;
const CACHE_TTL = 60000; // 1 minute cache

// Server-side function to get settings from database
export async function getSettingsFromDB() {
  const now = Date.now();
  
  // Return cached settings if still valid
  if (settingsCache && (now - cacheTimestamp) < CACHE_TTL) {
    return settingsCache;
  }

  try {
    // Fetch site name from database
    const siteName = await queryOne<{ setting_value: string }>(
      'SELECT setting_value FROM settings WHERE setting_key = ?',
      ['site_name']
    );

    const siteDescription = await queryOne<{ setting_value: string }>(
      'SELECT setting_value FROM settings WHERE setting_key = ?',
      ['site_description']
    );

    const contactEmail = await queryOne<{ setting_value: string }>(
      'SELECT setting_value FROM settings WHERE setting_key = ?',
      ['contact_email']
    );

    const contactPhone = await queryOne<{ setting_value: string }>(
      'SELECT setting_value FROM settings WHERE setting_key = ?',
      ['contact_phone']
    );

    const address = await queryOne<{ setting_value: string }>(
      'SELECT setting_value FROM settings WHERE setting_key = ?',
      ['address']
    );

    const siteNameEn = await queryOne<{ setting_value: string }>(
      'SELECT setting_value FROM settings WHERE setting_key = ?',
      ['site_name_en']
    );

    const businessNumber = await queryOne<{ setting_value: string }>(
      'SELECT setting_value FROM settings WHERE setting_key = ?',
      ['business_number']
    );

    settingsCache = {
      name: siteName?.setting_value || '국민독서인지문화원',
      nameEn: siteNameEn?.setting_value || '문화체육관광부 산하법인',
      description: siteDescription?.setting_value || 'AI 시대를 선도하는 교육·문화 기관',
      businessNumber: businessNumber?.setting_value || '140-82-03053',
      contact: {
        email: contactEmail?.setting_value || '1pagebook@naver.com',
        phone: contactPhone?.setting_value || '031-764-1883',
        address: address?.setting_value || '서울시 송파구 양재대로 60길 3-17',
      },
    };

    cacheTimestamp = now;
    return settingsCache;
  } catch (error) {
    console.error('Failed to load settings from database:', error);
    // Return default values on error
    return {
      name: '국민독서인지문화원',
      nameEn: '문화체육관광부 산하법인',
      description: 'AI 시대를 선도하는 교육·문화 기관',
      businessNumber: '140-82-03053',
      contact: {
        email: '1pagebook@naver.com',
        phone: '031-764-1883',
        address: '서울시 송파구 양재대로 60길 3-17',
      },
    };
  }
}

// Static configuration (fallback)
export const siteConfig = {
  name: '국민독서인지문화원',
  description: 'AI 시대를 선도하는 교육·문화 기관',
  url: 'https://krcc.kiam.kr',
  
  // Contact information
  contact: {
    email: '1pagebook@naver.com',
    phone: '031-764-1883',
    address: '서울시 송파구 양재대로 60길 3-17',
  },
  
  // SEO
  keywords: ['AI교육', '독서문화', '인재개발', '국민독서인지문화원', 'KRCCI'],
  
  // Social
  social: {
    facebook: '',
    twitter: '',
    instagram: '',
    youtube: '',
  },
  
  // Admin
  admin: {
    loginPath: '/admin/auth/login',
    dashboardPath: '/admin',
  },
};

// Helper function to get site name
export const getSiteName = () => siteConfig.name;

// Helper function to get site description
export const getSiteDescription = () => siteConfig.description;

// Helper function to get page title
export const getPageTitle = (pageTitle?: string) => {
  if (!pageTitle) return siteConfig.name;
  return `${pageTitle} - ${siteConfig.name}`;
};

// Helper function to get full page title with template
export const getPageTitleTemplate = () => `%s | ${siteConfig.name}`;
