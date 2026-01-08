import { getSettingsFromDB } from '@/app/lib/config/site';
import FooterClient from './FooterClient';

export default async function Footer() {
  const settings = await getSettingsFromDB();
  
  return (
    <FooterClient 
      siteName={settings.name} 
      siteNameEn={settings.nameEn}
      businessNumber={settings.businessNumber}
      contactInfo={settings.contact} 
    />
  );
}
