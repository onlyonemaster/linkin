import { NextRequest, NextResponse } from 'next/server';
import { query } from '@/app/lib/db';

// GET - Fetch all settings
export async function GET(request: NextRequest) {
  try {
    const settings = await query(
      `SELECT setting_group, setting_key, setting_value, setting_type 
       FROM settings 
       ORDER BY setting_group, setting_key`
    ) as any[];

    // Convert to key-value object
    const settingsObject: Record<string, any> = {};
    
    settings.forEach(setting => {
      const key = setting.setting_key;
      let value: any = setting.setting_value;
      
      // Parse based on type
      if (setting.setting_type === 'boolean') {
        value = value === 'true' || value === '1';
      } else if (setting.setting_type === 'number') {
        value = parseFloat(value);
      } else if (setting.setting_type === 'json') {
        try {
          value = JSON.parse(value);
        } catch (e) {
          // Keep as string if JSON parsing fails
        }
      }
      
      settingsObject[key] = value;
    });

    return NextResponse.json({ success: true, settings: settingsObject });
  } catch (error) {
    console.error('Error fetching settings:', error);
    return NextResponse.json(
      { success: false, error: 'Failed to fetch settings' },
      { status: 500 }
    );
  }
}

// POST - Update settings
export async function POST(request: NextRequest) {
  try {
    const body = await request.json();
    const { settings } = body;

    if (!settings || typeof settings !== 'object') {
      return NextResponse.json(
        { success: false, error: 'Invalid settings data' },
        { status: 400 }
      );
    }

    // Mapping of frontend keys to database keys
    const keyMapping: Record<string, string> = {
      siteName: 'site_name',
      siteDescription: 'site_description',
      siteEmail: 'contact_email',
      sitePhone: 'contact_phone',
      siteAddress: 'address',
      maintenanceMode: 'maintenance_mode',
      allowRegistration: 'allow_registration',
      requireEmailVerification: 'require_email_verification',
      maxUploadSize: 'max_upload_size',
      postsPerPage: 'posts_per_page',
      enableComments: 'enable_comments',
      autoApproveComments: 'auto_approve_comments',
      emailNotifications: 'email_notifications',
      smsNotifications: 'sms_notifications',
      desktopNotifications: 'desktop_notifications',
    };

    // Update each setting
    for (const [frontendKey, value] of Object.entries(settings)) {
      const dbKey = keyMapping[frontendKey];
      if (!dbKey) continue;

      // Determine setting type
      let settingType = 'string';
      let settingValue = String(value);
      
      if (typeof value === 'boolean') {
        settingType = 'boolean';
        settingValue = value ? '1' : '0';
      } else if (typeof value === 'number') {
        settingType = 'number';
        settingValue = String(value);
      } else if (typeof value === 'object') {
        settingType = 'json';
        settingValue = JSON.stringify(value);
      }

      // Check if setting exists
      const existing = await query(
        'SELECT id FROM settings WHERE setting_key = ?',
        [dbKey]
      ) as any[];

      if (existing.length > 0) {
        // Update existing setting
        await query(
          `UPDATE settings 
           SET setting_value = ?, setting_type = ?, updated_at = NOW()
           WHERE setting_key = ?`,
          [settingValue, settingType, dbKey]
        );
      } else {
        // Insert new setting
        // Determine setting group based on key
        let settingGroup = 'general';
        if (['maintenance_mode', 'allow_registration', 'require_email_verification'].includes(dbKey)) {
          settingGroup = 'site';
        } else if (['max_upload_size', 'posts_per_page', 'enable_comments', 'auto_approve_comments'].includes(dbKey)) {
          settingGroup = 'content';
        } else if (['email_notifications', 'sms_notifications', 'desktop_notifications'].includes(dbKey)) {
          settingGroup = 'notifications';
        }

        await query(
          `INSERT INTO settings (setting_group, setting_key, setting_value, setting_type, created_at, updated_at)
           VALUES (?, ?, ?, ?, NOW(), NOW())`,
          [settingGroup, dbKey, settingValue, settingType]
        );
      }
    }

    return NextResponse.json({ 
      success: true, 
      message: '설정이 성공적으로 저장되었습니다.' 
    });
  } catch (error) {
    console.error('Error saving settings:', error);
    return NextResponse.json(
      { success: false, error: 'Failed to save settings' },
      { status: 500 }
    );
  }
}
