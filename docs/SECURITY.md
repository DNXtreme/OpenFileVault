# Security

## Threat Model

OpenFileVault is designed for single-user or small-team deployment on shared hosting. The primary threats are:

- Unauthorized file access
- Cross-site scripting (XSS)
- Cross-site request forgery (CSRF)
- SQL injection
- Brute force attacks
- File upload exploits

## Protections

### Authentication

- **Password hashing:** Bcrypt with cost factor 12
- **Session regeneration:** ID regenerated on login to prevent session fixation
- **Secure cookies:** HttpOnly, SameSite=Lax, configurable Secure flag

### CSRF Protection

- Unique token per session, embedded in every form
- Verified on all POST requests via `CSRF::verify()`
- Token compared with `hash_equals()` to prevent timing attacks

### XSS Prevention

- All user output escaped with `htmlspecialchars()` via `e()` helper
- Content-Type headers set for JSON responses
- No `innerHTML` usage with user data in JavaScript

### SQL Injection

- All queries use PDO prepared statements
- No string concatenation in SQL
- Emulated prepares disabled (`ATTR_EMULATE_PREPARES => false`)

### Upload Security

1. **MIME validation:** `finfo_file()` checks actual file content, not user-provided type
2. **Extension whitelist:** Only explicitly allowed extensions
3. **File size limit:** Configurable, default 100MB
4. **Random storage names:** `bin2hex(random_bytes(16))` prevents path traversal
5. **No execution:** Upload directory has no PHP execution (Apache config)

### Rate Limiting

| Action | Limit | Window |
|--------|-------|--------|
| Login | 5 attempts | 15 minutes |
| Register | 3 attempts | 1 hour |
| Upload | 20 files | 1 hour |

Implemented via `rate_limits` database table with automatic cleanup.

### Access Control

- File operations require authenticated session
- File queries include `user_id` check (owner-only)
- Share links use cryptographically random tokens (32 bytes)
- `.htaccess` blocks direct access to sensitive directories

### Directory Protection

```apache
# uploads/ - No direct file access
<Files "*">
    Order allow,deny
    Deny from all
</Files>

# storage/ - No access
Order allow,deny
Deny from all

# config/ - No access
Order allow,deny
Deny from all
```

## Security Checklist

- [x] Passwords hashed with bcrypt
- [x] CSRF tokens on all forms
- [x] Prepared statements for all queries
- [x] Output escaping (XSS prevention)
- [x] Upload MIME validation
- [x] Rate limiting on sensitive endpoints
- [x] Session regeneration on login
- [x] Secure cookie settings
- [x] Directory listing disabled
- [x] Sensitive files blocked by .htaccess

## Recommendations for Production

1. Set `APP_DEBUG=false`
2. Enable HTTPS and set `session.secure=true`
3. Use strong `APP_KEY` (64 random hex characters)
4. Set up regular database backups
5. Monitor `storage/logs/error.log`
6. Keep PHP updated to latest stable version
7. Consider fail2ban for brute force protection
