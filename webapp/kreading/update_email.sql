-- Update contact email in database
UPDATE settings SET setting_value = '1pagebook@naver.com' WHERE setting_key = 'contact_email';

-- Verify the update
SELECT setting_key, setting_value FROM settings WHERE setting_key = 'contact_email';
