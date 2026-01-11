-- Add role column to users table
ALTER TABLE users 
ADD COLUMN role ENUM('super_admin', 'admin', 'user') NOT NULL DEFAULT 'user' 
AFTER status;

-- Add index for role
ALTER TABLE users ADD INDEX idx_role (role);

-- Create super admin account
UPDATE users SET role = 'super_admin' WHERE email = 'verified@example.com';

-- Create admin test account if not exists
INSERT INTO users (uuid, email, username, password_hash, email_verified, status, role)
VALUES (
    UUID(),
    'admin@aiweb.kiam.kr',
    'Admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password123
    1,
    'active',
    'admin'
) ON DUPLICATE KEY UPDATE role = 'admin';

-- Create super admin account if not exists
INSERT INTO users (uuid, email, username, password_hash, email_verified, status, role)
VALUES (
    UUID(),
    'superadmin@aiweb.kiam.kr',
    'Super Admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', -- password: password123
    1,
    'active',
    'super_admin'
) ON DUPLICATE KEY UPDATE role = 'super_admin';

-- Show all users with roles
SELECT id, email, username, role, email_verified, status FROM users ORDER BY 
    CASE role 
        WHEN 'super_admin' THEN 1 
        WHEN 'admin' THEN 2 
        WHEN 'user' THEN 3 
    END, id;
