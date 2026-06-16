# OpenFileVault

A self-hosted, secure, lightweight file sharing platform built with PHP and SQLite. No frameworks. No Node.js. No dependencies. Just PHP.

---

## DISCLAIMER - READ BEFORE USE

THIS IS A RAW, FULLY VIBE-CODED OPEN SOURCE PROJECT. IT IS NOT A PROPERLY AUDITED OR PROFESSIONALLY SECURED APPLICATION.

DO NOT USE THIS PROJECT FOR PRIVATE, CONFIDENTIAL, OR SENSITIVE DATA. IF YOU CHOOSE TO USE IT, YOU DO SO ENTIRELY AT YOUR OWN RISK.

WE ARE NOT RESPONSIBLE FOR ANY DATA LOSS, SECURITY BREACHES, MISUSE, OR ANY OTHER DAMAGE ARISING FROM THE USE OF THIS SOFTWARE. THIS PROJECT IS PROVIDED AS-IS WITH NO GUARANTEES WHATSOEVER.

THIS PROJECT WILL NOT RECEIVE ANY FURTHER UPDATES OR MAINTENANCE FROM THE ORIGINAL DEVELOPERS. IT IS NOW COMPLETELY YOURS. YOU ARE FREE TO MODIFY, IMPROVE, OR USE IT AS YOU SEE FIT, BUT ALL RESPONSIBILITY LIES WITH YOU.

IF YOU DEPLOY THIS APPLICATION, YOU ARE SOLELY RESPONSIBLE FOR:
- SECURING YOUR SERVER AND INFRASTRUCTURE
- PROTECTING USER DATA
- COMPLYING WITH ALL APPLICABLE LAWS AND REGULATIONS
- ANY CONSEQUENCES THAT MAY ARISE FROM ITS USE

BY USING OR DEPLOYING THIS SOFTWARE, YOU ACKNOWLEDGE THAT YOU HAVE READ THIS DISCLAIMER AND ACCEPT ALL RISKS INVOLVED.

---

## What Is This

OpenFileVault is a file sharing platform that lets you upload, manage, and share files through a web interface. It is designed to be self-hosted on your own server, giving you full control over your data.

## Features

- File upload with MIME validation and extension whitelisting
- Share links with password protection, expiry dates, and download limits
- Admin panel for user and file management
- Audit logging for all actions
- CSRF protection on all forms
- SQL injection prevention via prepared statements
- XSS filtering on all output
- Rate limiting on login, registration, upload, and share creation
- Security headers (CSP, X-Frame-Options, X-Content-Type-Options, etc.)
- Dark mode support
- Mobile responsive design
- SQLite database (zero configuration)
- No external dependencies

## Requirements

- PHP 8.0 or higher
- SQLite3 extension enabled
- Apache or Nginx (or PHP built-in server for development)

## Installation

### Local Development

```bash
git clone https://github.com/yourusername/openfilevault.git
cd openfilevault
chmod +x setup.sh
./setup.sh
php -S 0.0.0.0:8080 -t public/
```

Open http://localhost:8080 in your browser. The first user to register becomes the admin.

### Quick Setup Script

The `setup.sh` script automates the setup process:

- Checks PHP version and required extensions
- Creates required directories (storage, uploads)
- Sets proper file permissions
- Generates a random app key
- Creates the .env configuration file

Run it with:

```bash
chmod +x setup.sh
./setup.sh
```

### Shared Hosting (Apache)

1. Upload all files to your hosting account
2. Make sure the `storage/` and `uploads/` directories are writable
3. Access the site through your domain
4. Register your admin account

### Docker

```bash
docker build -t openfilevault .
docker run -p 8080:8080 -e OV_APP_KEY=$(openssl rand -hex 32) openfilevault
```

### Render

1. Push to GitHub
2. Create a new Web Service on Render
3. Select your repository
4. Render will auto-detect the `render.yaml` configuration
5. Set the `OV_APP_KEY` environment variable
6. Deploy

### Vercel

1. Push to GitHub
2. Import the project in Vercel
3. Vercel will use the `vercel.json` configuration
4. Deploy

### Railway

1. Push to GitHub
2. Create a new project on Railway
3. Connect your GitHub repository
4. Railway will detect the Dockerfile
5. Set environment variables and deploy

## Environment Variables

| Variable | Required | Description |
|----------|----------|-------------|
| OV_APP_KEY | Yes | Application key for encryption. Generate with `openssl rand -hex 32` |

## Project Structure

```
openfilevault/
  app/
    bootstrap.php          - Application initialization
    Controllers/           - Request handlers
    Helpers/               - Utility classes (Auth, Router, CSRF, etc.)
    Models/                - Database models
  assets/
    css/                   - Stylesheets
    images/                - SVG icons
    js/                    - JavaScript files
  config/
    config.php             - Application configuration
  public/
    index.php              - Front controller
    .htaccess              - Apache URL rewriting
  storage/
    database.sqlite        - SQLite database (auto-created)
    logs/                  - Application logs
  templates/
    layouts/               - Page layouts
    admin/                 - Admin panel templates
    auth/                  - Login/register templates
    files/                 - Dashboard and file templates
    pages/                 - Legal page templates
  uploads/                 - Uploaded files (outside public root)
  Dockerfile               - Docker configuration
  render.yaml              - Render deployment config
  vercel.json              - Vercel deployment config
  setup.sh                 - Setup script for local development
```

## Default Admin

The first user to register automatically becomes the administrator. There is no default username or password. You must register through the web interface.

## Security Notes

This project includes basic security measures:

- Password hashing with bcrypt
- CSRF token protection
- SQL injection prevention
- XSS filtering
- Rate limiting
- Security headers
- Audit logging

However, this is a raw, vibe-coded project. It has NOT been professionally audited. There may be vulnerabilities that have not been identified. DO NOT treat this as a production-grade secure application.

## License

MIT License. See the LICENSE file for details.

## Contributing

Contributions are welcome. Open a pull request on GitHub.

## Support

This project is no longer actively maintained. For issues, open a GitHub issue or start a discussion. There is no guarantee of response.

---

## Final Disclaimer

THIS PROJECT IS A VIBE-CODED, RAW OPEN SOURCE APPLICATION. IT IS NOT INTENDED FOR PRODUCTION USE WITH SENSITIVE OR CONFIDENTIAL DATA. THE DEVELOPERS ASSUME NO LIABILITY FOR ANY DAMAGE, DATA LOSS, OR SECURITY ISSUES THAT MAY OCCUR FROM USING THIS SOFTWARE. USE AT YOUR OWN RISK. ALL RESPONSIBILITY LIES WITH THE USER AND DEPLOYER.
