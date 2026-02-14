# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

## [1.0.0] - 2026-02-14

### Added
- Serve PDF from Media Library under a custom URL slug
- Download logging with date, IP, user-agent, and referer
- Cloudflare IP detection (HTTP_CF_CONNECTING_IP, X-Forwarded-For, fallback)
- Path traversal protection (realpath check within wp-content/)
- Log injection prevention (newline and pipe character sanitization)
- Inline or attachment Content-Disposition option
- Security headers (X-Content-Type-Options, Cache-Control)
- Unique prefixes (torwald45_pdfdl_) for all function names to prevent conflicts
