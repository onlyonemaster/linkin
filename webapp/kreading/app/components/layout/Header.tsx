import { getSettingsFromDB } from '@/app/lib/config/site';
import HeaderClient from './HeaderClient';

export default async function Header() {
  const settings = await getSettingsFromDB();
  
  return <HeaderClient siteName={settings.name} />;
}
