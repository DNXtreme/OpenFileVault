# Product Requirements Document

## Overview

OpenFileVault is a lightweight self-hosted file sharing platform. Users can upload files and generate secure shareable links with optional password protection, expiry dates, and download limits.

## Target Users

- Students sharing project files
- Freelancers delivering work to clients
- Small teams collaborating on documents
- Developers sharing code snippets and binaries

## Core Features

### Authentication

- User registration with email and password
- Login with email/password
- Session management with regeneration
- Logout

### File Upload

- Drag and drop file upload
- Progress bar for uploads
- Multiple file uploads simultaneously
- File type validation (MIME + extension)
- File size limits (configurable)

### File Management

- File listing with search
- File deletion (soft delete)
- Storage usage tracking
- File type icons

### Sharing

- Public shareable links (token-based)
- Password protected links
- Expiring links (1-30 days)
- Download limits per link
- Download count tracking

### Dashboard

- Storage usage overview
- Recent files
- Total downloads count
- Quick upload zone

### User Settings

- Profile update (username, email)
- Password change
- Theme toggle (light/dark)

## Non-Functional Requirements

- Mobile responsive design
- Fast page loads (no framework overhead)
- Shared hosting compatible (Apache + PHP + MySQL)
- Secure by default (CSRF, XSS, SQL injection protection)
- No JavaScript framework required (vanilla JS)
- No Node.js dependency

## Success Metrics

- Page load time < 500ms
- File upload time < 5s for 10MB file
- Works on shared hosting (cPanel, Plesk)
- Zero security vulnerabilities in basic audit
