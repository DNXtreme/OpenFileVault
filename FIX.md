# FIX.md — OpenFileVault Bug Fix Guide

> Generated from full codebase audit. Every file, every bug, every fix.
> Paste this into Claude Code and tell it: "Fix all issues in FIX.md"

---

## CRITICAL — Fix These First

### 1. `config/config.php` — Hardcoded fallback app key
```
Line 8: 'app_key' => getenv('OV_APP_KEY') ?: 'a9f8e7d6c5b4a3f2e1d0c9b8a7f6e5d4c3b2a1f0e9d8c7b6a5f4e3d2c1b0a9f8'
```
**Bug:** If `OV_APP_KEY` env var is not set, a publicly-visible hardcoded key is used. This key is in the source code on GitHub.
**Fix:** Throw an exception if `OV_APP_KEY` is not set. Never use a fallback key.
```php
$appKey = getenv('OV_APP_KEY');
if (empty($appKey) || $appKey === 'a9f8e7d6c5b4a3f2e1d0c9b8a7f6e5d4c3b2a1f0e9d8c7b6a5f4e3d2c1b0a9f8') {
    throw new \RuntimeException('Set the OV_APP_KEY environment variable. Run: openssl rand -hex 32');
}
```

### 2. `config/config.php` — Session secure flag is false
```
Line 43: 'secure' => false,
```
**Bug:** Session cookies are sent over HTTP. Session hijacking via network sniffing is trivial.
**Fix:** Set `'secure' => true` for production. Add a check:
```php
'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
```

### 3. `app/Helpers/Security.php` — IP spoofing bypasses rate limiting
```
Lines 50-69: getIp() method trusts HTTP_CF_CONNECTING_IP, HTTP_X_FORWARDED_FOR, HTTP_X_REAL_IP
```
**Bug:** An attacker can spoof their IP via these headers to bypass rate limiting entirely. Only `REMOTE_ADDR` is trustworthy unless behind a known reverse proxy.
**Fix:** Only use `$_SERVER['REMOTE_ADDR']`. Remove header-based IP detection.
```php
public static function getIp(): string
{
    return $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
}
```

### 4. `app/Helpers/Security.php` — filter_var returns false, breaks PHP 8 type declarations
```
Line 79: return filter_var(trim($email), FILTER_SANITIZE_EMAIL);  // Can return false
Line 84: return (int) filter_var($value, FILTER_SANITIZE_NUMBER_INT);  // Can return false
```
**Bug:** `filter_var` can return `false`. Method declares `string`/`int` return type. PHP 8 throws TypeError.
**Fix:**
```php
public static function sanitizeEmail(string $email): string
{
    $sanitized = filter_var(trim($email), FILTER_SANITIZE_EMAIL);
    return $sanitized !== false ? $sanitized : '';
}

public static function sanitizeInt(mixed $value): int
{
    $sanitized = filter_var($value, FILTER_SANITIZE_NUMBER_INT);
    return $sanitized !== false ? (int) $sanitized : 0;
}
```

### 5. `app/Helpers/Router.php` — Middleware never enforced (dead code)
```
Lines 25-33: group() stores middleware but call() never uses it
```
**Bug:** `$this->groupMiddleware` is populated but `call()` at line 67 never reads it. All route middleware is silently ignored.
**Fix:** In `call()`, check and apply group middleware before calling the controller. Or if middleware is not needed, remove the dead code to avoid confusion.

---

## HIGH — Important Fixes

### 6. `app/Helpers/Database.php` — User #1 always forced to admin on every request
```
Line 167: UPDATE users SET role = 'admin' WHERE id = 1
```
**Bug:** This runs inside `migrate_v2()` which executes on EVERY request. If an admin demotes user #1, it gets re-promoted on the next request.
**Fix:** Remove this line. Admin promotion should only happen during registration (which it already does in AuthController).

### 7. `app/Helpers/Auth.php` — Loose comparison in user cache
```
Line 82: if ($cached !== null && $cached['id'] == Session::get('user_id'))
```
**Bug:** Uses `==` instead of `===`. If `Session::get('user_id')` returns null, `null == null` is true, returning stale cached data.
**Fix:** Change to `===`:
```php
if ($cached !== null && $cached['id'] === Session::get('user_id'))
```

### 8. `config/config.php` — CSRF token name mismatch potential
```
Line 67: 'csrf_token_name' => '_csrf',
```
**Note:** The config defines `csrf_token_name` but `CSRF::verify()` hardcodes `$_POST['_csrf']`. If someone changes the config, CSRF breaks. Either use the config value or remove it.

### 9. `app/Helpers/View.php` — Open redirect vulnerability
```
Line 67: header('Location: ' . $url, true, $statusCode);
```
**Bug:** No validation that `$url` is a relative path. If caller passes `https://evil.com`, it's an open redirect.
**Fix:** Add validation in `View::redirect()`:
```php
public static function redirect(string $url, int $statusCode = 302): void
{
    $parsed = parse_url($url);
    if (isset($parsed['host']) || isset($parsed['scheme'])) {
        $url = '/';
    }
    header('Location: ' . $url, true, $statusCode);
    exit;
}
```

### 10. `app/Helpers/Security.php` — sanitizeFilename allows problematic names
```
Lines 88-93: sanitizeFilename allows dots, doesn't strip trailing dots
```
**Bug:** A filename of `..` results in empty string. `foo.` passes through. Multiple consecutive dots pass through.
**Fix:** Add more aggressive cleaning:
```php
public static function sanitizeFilename(string $filename): string
{
    $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $filename);
    $filename = ltrim($filename, '.');
    $filename = rtrim($filename, '.');
    return $filename !== '' ? $filename : 'unnamed';
}
```

---

## MEDIUM — Should Fix

### 11. `templates/files/dashboard.php` and `templates/files/index.php` — XSS in onclick
```
Line 82 (dashboard): onclick="openShareModal(<?= (int) $file['id'] ?>, '<?= e($file['original_name']) ?>')"
Line 33 (index): onclick="openShareModal(<?= (int) $file['id'] ?>, '<?= e($file['original_name']) ?>')"
```
**Bug:** `e()` converts `'` to `&#039;` which breaks the JavaScript string literal. A filename with a single quote breaks the onclick handler.
**Fix:** Use `addslashes()` or `json_encode()` for the JS string:
```php
onclick="openShareModal(<?= (int) $file['id'] ?>, <?= json_encode($file['original_name']) ?>)"
```

### 12. `app/Helpers/Upload.php` — XSS in error message + typo
```
Line 46: self::$errors[] = 'File type "' . $mimeType . '" is not allowed.';
Line 53: self::$errors[] = 'File extension "."' . $extension . '" is not allowed.';
```
**Bug:** Line 46: `$mimeType` could contain special chars. Line 53: quote placement is wrong — output is `File extension "."jpg"`.
**Fix:**
```php
// Line 46:
self::$errors[] = 'File type "' . Security::sanitize($mimeType) . '" is not allowed.';
// Line 53:
self::$errors[] = 'File extension "' . Security::sanitize($extension) . '" is not allowed.';
```

### 13. `app/Helpers/functions.php` — SVG icon XSS
```
Lines 89-98: icon() reads SVG files with file_get_contents() and outputs raw
```
**Bug:** If an SVG file contains `<script>` tags, this is XSS.
**Fix:** Strip script tags from SVG output:
```php
$svg = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $svg);
```

### 14. `app/Helpers/Database.php` — SQL injection in PRAGMA
```
Line 172: "PRAGMA table_info($table)"
```
**Bug:** `$table` is interpolated directly into SQL. While only called with `'users'` internally, this is a dangerous pattern.
**Fix:** Validate `$table` is a simple identifier:
```php
if (!preg_match('/^[a-zA-Z_][a-zA-Z0-9_]*$/', $table)) {
    throw new \InvalidArgumentException('Invalid table name');
}
```

### 15. `app/Controllers/ShareController.php` — No validation on download_limit/expiry
```
Lines 44-46: $_POST values passed directly without bounds checking
```
**Bug:** `download_limit=0`, `download_limit=-1`, or `download_limit=999999999` are all accepted.
**Fix:** Add validation:
```php
$downloadLimit = !empty($_POST['download_limit']) ? max(1, (int) $_POST['download_limit']) : null;
$expiryDays = !empty($_POST['expiry_days']) ? min(max(1, (int) $_POST['expiry_days']), 30) : null;
```

### 16. `app/Controllers/AdminController.php` — Dead/wasted query
```
Line 216: $file = $db->prepare(...)->execute(...)
```
**Bug:** The result of `execute()` (a PDOStatement) is assigned to `$file` but never used. The actual data query is re-executed on lines 217-219.
**Fix:** Remove line 216 or combine the queries.

### 17. `assets/css/landing.css` — External Google Fonts violates CSP
```
Line 1: @import url('https://fonts.googleapis.com/css2?family=Space+Mono...')
```
**Bug:** Loads external resource from Google. Violates the app's own CSP (`default-src 'self'`), sends user IPs to Google, contradicts the privacy policy claim of "No user data is sent to Google."
**Fix:** Either self-host the fonts or remove the external import. Download the font files and serve them locally.

### 18. `templates/layouts/home.php` — Missing CSRF meta tag
```
No <?= csrf_meta() ?> in the <head>
```
**Bug:** Unlike `app.php` and `admin.php`, the home layout has no CSRF meta tag. If any JS on the page needs a CSRF token, it won't find it.
**Fix:** Add `<?= csrf_meta() ?>` in the `<head>` section.

---

## LOW — Nice to Have

### 19. `app/Helpers/Session.php` — Missing SameSite in destroy() setcookie
```
Lines 70-78: setcookie() doesn't include samesite attribute
```
**Fix:** Add SameSite parameter:
```php
setcookie(session_name(), '', time() - 42000, $params['path'], '', $params['secure'], $params['httponly']);
```

### 20. `app/Helpers/Middleware.php` — Config re-loaded every throttle call
```
Line 61: $config = require CONFIG_PATH . '/config.php';
```
**Fix:** Cache the config in a static variable:
```php
static $config = null;
if ($config === null) {
    $config = require CONFIG_PATH . '/config.php';
}
```

### 21. `app/Helpers/functions.php` — old() can receive array from POST
```
Line 60: return $value !== null ? (string) $value : '';
```
**Bug:** If `$_POST[$key]` is an array (multi-select), `(string)` cast fails in PHP 8.
**Fix:**
```php
$value = \App\Helpers\Session::get('_old_' . $key, $_POST[$key] ?? $default);
return is_string($value) ? $value : ($value !== null ? (string) $value : '');
```

### 22. `app/Helpers/Auth.php` — Timing-attack mitigation is ineffective
```
Line 15: password_verify($password, '$2y$12$invalidhash');
```
**Note:** This is called when user is not found, to prevent timing attacks. But `password_verify` with a known hash still leaks timing. The correct approach is `hash_equals()` which is already used for CSRF. This is fine for now since bcrypt cost 12 is already slow enough.

### 23. `app/Controllers/FileController.php` — Header injection risk
```
Line 186: $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['original_name']);
Line 193: header('Content-Disposition: attachment; filename="' . $safeName . '"');
```
**Bug:** If `$safeName` somehow contains `\r\n`, it could inject HTTP headers.
**Fix:** Also strip CR/LF:
```php
$safeName = str_replace(["\r", "\n"], '_', $safeName);
```

### 24. `app/Helpers/Database.php` — Full migration runs every request
```
Lines 50-158: All CREATE TABLE IF NOT EXISTS and CREATE INDEX execute every request
```
**Fix:** Add a version check — only run migrations if the database version is behind.

### 25. `assets/css/app.css` — Hardcoded alert border colors
```
Lines 112-113: border colors don't adapt to dark mode
```
**Fix:** Use CSS variables:
```css
.alert-success { border: 1px solid var(--success-border, #bbf7d0); }
.alert-error { border: 1px solid var(--error-border, #fecaca); }
```

---

## How to Use This File

Tell Claude Code:
```
Read FIX.md and fix every issue listed. Start with CRITICAL, then HIGH, then MEDIUM, then LOW.
Test each fix by running: php -l <file> to check syntax.
After all fixes, run a full test:
  php -S 0.0.0.0:8080 -t public/
Then test: register, login, upload, share, admin panel.
```
