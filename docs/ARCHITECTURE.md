# Architecture

## System Overview

OpenFileVault follows a simple MVC (Model-View-Controller) architecture designed for shared hosting environments.

```
┌─────────────────────────────────────────┐
│              Web Browser                │
│         (HTML / CSS / JS)               │
└──────────────────┬──────────────────────┘
                   │ HTTP
┌──────────────────▼──────────────────────┐
│            Apache / mod_rewrite         │
│            (public/.htaccess)           │
└──────────────────┬──────────────────────┘
                   │
┌──────────────────▼──────────────────────┐
│         public/index.php                │
│         (Front Controller)              │
└──────────────────┬──────────────────────┘
                   │
┌──────────────────▼──────────────────────┐
│             Router                      │
│     (app/Helpers/Router.php)            │
└──────────────────┬──────────────────────┘
                   │
        ┌──────────┴──────────┐
        │                     │
┌───────▼───────┐    ┌────────▼───────┐
│  Controllers  │    │    Helpers     │
│  (app/        │    │  (Auth, CSRF,  │
│   Controllers)│    │   Session, etc)│
└───────┬───────┘    └────────────────┘
        │
┌───────▼───────┐
│    Models     │
│  (app/Models) │
└───────┬───────┘
        │
┌───────▼───────┐
│     MySQL     │
│   Database    │
└───────────────┘
```

## Components

### Router

URL routing with support for:
- Static routes: `/login`, `/dashboard`
- Dynamic routes: `/file/{id}/download`, `/s/{token}`
- HTTP method matching (GET, POST)

### Controllers

Handle HTTP requests and delegate to models:

| Controller | Responsibility |
|-----------|----------------|
| `HomeController` | Landing page |
| `AuthController` | Login, register, logout |
| `DashboardController` | Dashboard with stats |
| `FileController` | Upload, list, download, delete |
| `ShareController` | Create/manage share links |
| `SettingsController` | User profile and preferences |

### Models

Direct database access (no ORM):

| Model | Tables |
|-------|--------|
| `User` | `users` |
| `File` | `files` |
| `Share` | `shares`, `download_log` |

### Helpers (Services)

| Helper | Purpose |
|--------|---------|
| `Auth` | Authentication logic |
| `CSRF` | Token generation and verification |
| `Session` | Session and flash messages |
| `Database` | PDO singleton |
| `RateLimiter` | Request throttling |
| `Upload` | File validation and storage |
| `Sanitize` | Input sanitization |
| `View` | Template rendering |

## Data Flow

### File Upload

```
User → Drop Zone → AJAX POST /upload
  → CSRF verification
  → Rate limit check
  → MIME + extension validation
  → File size check
  → move_uploaded_file() → /uploads/
  → INSERT into files table
  → UPDATE users.storage_used
  → JSON response
```

### Share Link Download

```
Visitor → GET /s/{token}
  → Lookup share + file by token
  → Check expiry, download limit, active status
  → If password required → show form
  → verify password
  → Increment download_count
  → Log download (IP, user agent)
  → readfile() → stream to browser
```

## Storage

- **Files:** Stored in `/uploads/` with random names (hex2bin)
- **Metadata:** MySQL `files` table
- **Shares:** MySQL `shares` table with tokens
- **Logs:** MySQL `download_log` table

## Security Boundaries

- All file access goes through controllers (no direct URL)
- `.htaccess` blocks access to `/uploads/`, `/storage/`, `/config/`
- CSRF tokens on every form
- Sessions regenerated on auth state change
