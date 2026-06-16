# API Reference

## Base URL

```
http://yourdomain.com
```

## Authentication

All authenticated endpoints require a valid session cookie. Login via `POST /login` first.

---

## Endpoints

### POST /login

Authenticate a user.

**Request:**
```http
POST /login
Content-Type: application/x-www-form-urlencoded

email=user@example.com&password=secret123&_csrf_token=TOKEN
```

**Response:** Redirect to `/dashboard` on success, `/login` on failure.

---

### POST /register

Create a new account.

**Request:**
```http
POST /register
Content-Type: application/x-www-form-urlencoded

username=johndoe&email=user@example.com&password=secret123&password_confirmation=secret123&_csrf_token=TOKEN
```

**Response:** Redirect to `/dashboard` on success.

---

### POST /logout

Destroy session and redirect to login.

---

### GET /dashboard

Dashboard page with stats and recent files. Requires auth.

---

### GET /files

List user files with optional search.

**Query Parameters:**
- `search` (string) - Filter by filename
- `page` (int) - Page number

---

### POST /upload

Upload files. Supports AJAX (returns JSON) and standard form submission.

**Request:**
```http
POST /upload
Content-Type: multipart/form-data
X-Requested-With: XMLHttpRequest

files[]=<file_data>&_csrf_token=TOKEN
```

**JSON Response (AJAX):**
```json
{
  "success": true,
  "uploaded": [
    {"id": 1, "name": "document.pdf", "size": 1048576}
  ],
  "errors": []
}
```

---

### GET /file/{id}/download

Download a file. Requires auth and file ownership.

---

### POST /file/{id}/delete

Soft delete a file and its shares.

---

### POST /file/{id}/share

Create a share link for a file.

**Request:**
```http
POST /file/1/share
Content-Type: application/x-www-form-urlencoded
X-Requested-With: XMLHttpRequest

share_password=optional&expiry_days=7&download_limit=10&_csrf_token=TOKEN
```

**JSON Response:**
```json
{
  "success": true,
  "url": "http://domain.com/s/a1b2c3d4...",
  "token": "a1b2c3d4..."
}
```

---

### GET /s/{token}

Download a shared file. If password protected, prompts for password.

**Query Parameters:**
- `password` (string) - Share password (alternative to form)

---

### GET /file/{id}/shares

List all share links for a file. Returns JSON.

**Response:**
```json
[
  {
    "id": 1,
    "url": "http://domain.com/s/token",
    "has_password": true,
    "expires_at": "2025-01-20 12:00:00",
    "download_limit": 10,
    "download_count": 3,
    "is_active": true
  }
]
```

---

### POST /settings/profile

Update username and email.

---

### POST /settings/password

Change password.

---

### POST /settings/theme

Update UI theme.

**Request:**
```http
POST /settings/theme
Content-Type: application/x-www-form-urlencoded
X-Requested-With: XMLHttpRequest

theme=dark&_csrf_token=TOKEN
```

---

## Error Handling

- `400` - Bad request / validation error
- `401` - Unauthorized (not logged in)
- `403` - Forbidden (CSRF mismatch or no access)
- `404` - Resource not found
- `429` - Rate limit exceeded
- `500` - Server error

## Rate Limits

| Action | Max Attempts | Window |
|--------|-------------|--------|
| Login | 5 | 15 min |
| Register | 3 | 1 hour |
| Upload | 20 | 1 hour |
