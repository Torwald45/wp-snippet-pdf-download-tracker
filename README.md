# WP Snippet: PDF Download Tracker

Serves a PDF file at a custom URL slug and logs each download with IP address, user-agent, and referer. Supports Cloudflare IP detection, path traversal protection, and log injection prevention.

## Features

- Serve any PDF from Media Library under a clean, custom URL slug
- Log every download: date, IP, user-agent, referer
- Real visitor IP detection (Cloudflare, X-Forwarded-For, fallback)
- Path traversal protection (file must be within wp-content/)
- Log injection prevention (newlines and pipe characters stripped)
- Choose between inline view (opens in browser) or forced download
- No database queries, no additional plugins required

## Tested On

- WordPress 6.7.x
- Firefox 135
- Chrome 133

## Requirements

- WP 5.0 or higher
- PHP 7.4 or higher
- Log directory must exist and be writable by the web server

## Installation

### Step 1: Upload your PDF

1. Go to WP Admin > Media > Add New
2. Upload your PDF file
3. Note the file path (typically `wp-content/uploads/YEAR/MONTH/filename.pdf`)

### Step 2: Prepare the log directory

Make sure the log directory exists and is writable by the web server:
```
mkdir -p /var/www/logs
chown www-data:www-data /var/www/logs
```

You can use any path you prefer - just update `$log_path` in the configuration.

### Step 3: Add the snippet

#### Method 1: functions.php

1. Open your theme's functions.php file
2. Copy the entire content from pdf-download-tracker.php
3. Paste at the end of your functions.php
4. Save the file

#### Method 2: Code Snippets Plugin

1. Install and activate the Code Snippets plugin
2. Go to Snippets > Add New
3. Copy content from pdf-download-tracker.php WITHOUT the opening `<?php` tag
4. Paste into the Code field
5. Activate the snippet

### Step 4: Configure

Edit the CONFIGURATION section in the snippet:

| Variable | Description | Example |
|---|---|---|
| `$slug` | URL slug for the PDF (no slashes) | `'my-ebook'` |
| `$pdf_path` | Path to PDF relative to WP root | `'wp-content/uploads/2025/01/doc.pdf'` |
| `$log_path` | Full path to the log file | `'/var/www/logs/downloads.log'` |
| `$disposition` | `'inline'` (browser) or `'attachment'` (download) | `'inline'` |

Your PDF will be available at `yourdomain.com/my-ebook`.

## Log Format

Each download is logged as a pipe-separated line:
```
2025-01-15 14:30:22 | 203.0.113.42 | Mozilla/5.0 (Windows NT 10.0; Win64; x64)... | https://example.com/page
```

Fields: date/time | visitor IP | user-agent (max 512 chars) | referer (max 512 chars)

## Technical Details

### Hooks Used

- `template_redirect` (intercept request and serve PDF)

### Security

- Path traversal protection via `realpath()` check against `wp-content/`
- Log injection prevention (newlines and pipe characters stripped from user-agent and referer)
- IP validation via `FILTER_VALIDATE_IP`
- `X-Content-Type-Options: nosniff` header to prevent MIME sniffing
- `Cache-Control: no-store` to prevent caching of served files

### Cloudflare Compatibility

IP detection priority: `HTTP_CF_CONNECTING_IP` > `HTTP_X_FORWARDED_FOR` (first IP) > `REMOTE_ADDR`

## Changelog

See CHANGELOG.md for version history.

## License

GPL v2 or later

## Author

Torwald45 (https://github.com/Torwald45)
