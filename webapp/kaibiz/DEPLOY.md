# Deployment Instructions

## To Deploy the Policy Source Edit Fix

The edit functionality has been implemented in the sandbox but needs to be deployed to the production server at https://kaiba.kiam.kr

### Steps to Deploy:

1. **SSH into the production server** where https://kaiba.kiam.kr is hosted

2. **Navigate to the kaibiz directory**:
   ```bash
   cd /path/to/kaibiz
   ```

3. **Pull the latest changes**:
   ```bash
   git fetch origin
   git pull origin genspark_ai_developer
   ```

4. **Verify the changes**:
   ```bash
   # Check if the route exists
   grep "policy-sources/{id}/edit" public/index.php
   
   # Check if the controller method exists
   grep "policySourceEditForm" app/Controllers/AdminController.php
   
   # Check if the view exists
   ls -la app/Views/Pages/Admin/policy_source_edit.php
   ```

5. **Clear any cache** (if applicable):
   ```bash
   # Clear OPcache if enabled
   # This might require restarting Apache or PHP-FPM
   ```

6. **Restart web server** (if needed):
   ```bash
   sudo systemctl restart httpd
   # or
   sudo systemctl restart apache2
   # or
   sudo systemctl restart php-fpm
   ```

7. **Test the edit functionality**:
   - Visit: https://kaiba.kiam.kr/admin/policy-sources/32
   - Click the "수정" button
   - Should now load the edit form instead of 404

### What Was Changed:

**Commit**: be8a10cf - fix(admin): 정책 소스 수정 기능 추가

**Files Modified**:
- `public/index.php` - Added GET route for `/admin/policy-sources/{id}/edit`
- `app/Controllers/AdminController.php` - Added `policySourceEditForm()` and `policySourceUpdate()` methods
- `app/Views/Pages/Admin/policy_source_edit.php` - New view file for the edit form

**Branch**: genspark_ai_developer

### Troubleshooting:

If the edit page still shows 404 after deployment:

1. **Check Apache/Nginx rewrite rules**:
   - Ensure mod_rewrite is enabled
   - Verify .htaccess is being read

2. **Check file permissions**:
   ```bash
   chmod 644 app/Views/Pages/Admin/policy_source_edit.php
   ```

3. **Check PHP errors**:
   ```bash
   tail -f /var/log/httpd/error_log
   # or
   tail -f /var/log/apache2/error.log
   ```

4. **Test routing directly**:
   ```bash
   curl -v https://kaiba.kiam.kr/admin/policy-sources/32/edit
   ```
