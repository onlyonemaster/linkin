# PHP View Rendering Infinite Loop Issue

## Problem Summary
We are experiencing a **fatal memory exhaustion error** during the view rendering process in our PHP MVC framework. The error occurs when calling `BaseController::view()` method.

## Error Details
```
Fatal error: Allowed memory size of 134217728 bytes exhausted 
(tried to allocate 262144 bytes) 
in /var/www/webapp/kaibiz/config/bootstrap.php on line 85
```

## Environment
- **PHP Version**: 8.0.30
- **Server**: Apache/2.4.62 with PHP-FPM
- **Framework**: Custom MVC (similar to Laravel structure)
- **Memory Limit**: 128MB

## Current Situation

### ✅ Working Components
1. Apache virtual host configuration
2. PHP-FPM processing
3. .htaccess URL rewriting
4. Router dispatching
5. Controller instantiation
6. Simple direct echo output works fine

### ❌ Failing Component
- **BaseController::view()** method causes infinite loop/memory exhaustion

## Test Results

### Working Test
```php
public function index(): void {
    echo "<!DOCTYPE html><html>...";
    exit;
}
```
✅ **Result**: Page displays successfully at https://kaibiz.kiam.kr

### Failing Test
```php
public function index(): void {
    $this->view('home.index', ['pageTitle' => 'Test']);
}
```
❌ **Result**: Memory exhausted at bootstrap.php line 85

## Suspected Root Cause

The issue appears to be a **circular dependency** or **infinite recursion** in the config loading process:

1. `HomeController::index()` calls `$this->view()`
2. `BaseController::view()` might call `config()` function
3. `config()` loads configuration files
4. Configuration files might trigger class autoloading
5. Autoloaded classes might call `config()` again → **Infinite loop**

## Code Files Involved

### 1. BaseController.php
- Location: `/var/www/webapp/kaibiz/app/Controllers/BaseController.php`
- Method: `view($view, $data = [], $layout = 'main')`

### 2. bootstrap.php
- Location: `/var/www/webapp/kaibiz/config/bootstrap.php`
- Function: `config($key, $default)` (line 64-96)
- Line 85 is inside config file loading logic

### 3. Database.php
- Location: `/var/www/webapp/kaibiz/app/Services/Core/Database.php`
- Previously caused similar issue (now fixed by using `$_ENV` directly)

## Previous Fix Applied

We already fixed a similar issue in `Database::getConnection()`:

**Before** (caused infinite loop):
```php
$host = config('database.connections.mysql.host', 'localhost');
```

**After** (fixed):
```php
$host = $_ENV['DB_HOST'] ?? 'localhost';
```

## Question for AI Collaboration

**How can we prevent infinite recursion in the view rendering process while maintaining clean MVC architecture?**

Possible approaches:
1. Avoid calling `config()` during view rendering
2. Implement lazy loading for configuration
3. Use static configuration caching
4. Refactor view rendering to eliminate circular dependencies

## Additional Context

- The router successfully matches routes and calls controller methods
- Direct HTML output works perfectly
- Only view rendering through BaseController causes the issue
- The error specifically occurs at bootstrap.php line 85 during config file loading

## Files to Review

Please analyze these files:
1. `/var/www/webapp/kaibiz/app/Controllers/BaseController.php`
2. `/var/www/webapp/kaibiz/config/bootstrap.php`
3. `/var/www/webapp/kaibiz/app/Views/Layouts/main.php`
4. `/var/www/webapp/kaibiz/config/app.php`

---

**Expected Outcome**: A solution that allows view rendering without causing memory exhaustion or infinite loops.
