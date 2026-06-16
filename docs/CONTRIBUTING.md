# Contributing

Thank you for your interest in contributing to OpenFileVault!

## Getting Started

1. Fork the repository
2. Clone your fork
3. Create a feature branch
4. Make your changes
5. Test thoroughly
6. Submit a pull request

## Development Setup

```bash
# Clone
git clone https://github.com/yourusername/dropvault.git
cd dropvault

# Database
mysql -u root -p < database/schema.sql

# Config
cp config/config.php config/config.local.php
# Edit with your credentials

# Server
php -S localhost:8080 -t public/
```

## Code Standards

### PHP

- PHP 8.0+ features
- Strict types declaration
- PSR-12 coding style
- Type hints on all parameters and returns
- No short PHP tags (`<?`)

### Files

- One class per file
- Namespace matches directory structure
- No comments unless complex logic

### Templates

- Escape all output with `e()`
- Use semantic HTML
- Mobile-first CSS

### JavaScript

- Vanilla JS only (no frameworks)
- ES6+ features
- No jQuery

## Commit Messages

Use clear, descriptive messages:

```
Add file upload validation
Fix share link expiry check
Update dashboard stats query
```

## Pull Request Checklist

- [ ] Code follows project style
- [ ] No framework dependencies added
- [ ] CSRF protection maintained
- [ ] SQL uses prepared statements
- [ ] Output is properly escaped
- [ ] Mobile responsive
- [ ] Works on PHP 8.0+
- [ ] Tested on shared hosting

## Reporting Issues

Include:

- PHP version
- MySQL version
- Apache version
- Steps to reproduce
- Expected vs actual behavior
- Error messages (if any)

## Feature Requests

Open an issue with:

- Use case description
- Proposed solution
- Alternative solutions considered
- Implementation ideas (if any)

## License

By contributing, you agree that your contributions will be licensed under the MIT License.
