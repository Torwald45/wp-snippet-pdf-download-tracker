<?php
/**
 * PDF Download Tracker with IP Logging
 * 
 * Serves a PDF file at a custom URL slug and logs each download.
 * Supports Cloudflare IP detection, path traversal protection,
 * and log injection prevention.
 * 
 * Upload your PDF to WordPress Media Library first,
 * then set $pdf_path to match the file location in wp-content/uploads/.
 * 
 * Tested on WordPress 6.7.x, Firefox 135, Chrome 133.
 * 
 * @author      Torwald45
 * @link        https://github.com/Torwald45/wp-snippet-pdf-download-tracker
 * @license     GPL-2.0-or-later
 * @version     1.0.0
 */

/**
 * Serve PDF file and log the download
 *
 * @return void
 */
function torwald45_pdfdl_serve_file() {

    // --- CONFIGURATION ---

    // URL slug where the PDF will be available (without leading/trailing slashes)
    // Example: 'my-ebook' will serve the PDF at yourdomain.com/my-ebook
    $slug = 'my-ebook';

    // Path to the PDF file relative to WP root (ABSPATH)
    // Upload the file via WP Media Library first, then set the path here
    // Typically: wp-content/uploads/YEAR/MONTH/filename.pdf
    $pdf_path = 'wp-content/uploads/2025/01/example-document.pdf';

    // Path to the log file (directory must exist and be writable by web server)
    // Example: /var/www/logs/downloads.log
    $log_path = '/var/www/logs/downloads.log';

    // 'inline' = opens in browser, 'attachment' = forces download dialog
    $disposition = 'inline';

    // --- END CONFIGURATION ---

    $uri = trim(strtok($_SERVER['REQUEST_URI'], '?'), '/');

    if ($uri !== $slug) {
        return;
    }

    $pdf = realpath(ABSPATH . $pdf_path);

    // Verify the file exists and is within wp-content (prevent path traversal)
    if (!$pdf || strpos($pdf, realpath(ABSPATH . 'wp-content/')) !== 0) {
        status_header(404);
        exit('File not found.');
    }

    // Get real visitor IP (Cloudflare -> forwarded -> fallback)
    $ip = $_SERVER['HTTP_CF_CONNECTING_IP']
        ?? $_SERVER['HTTP_X_FORWARDED_FOR']
        ?? $_SERVER['REMOTE_ADDR']
        ?? '-';

    // X-Forwarded-For can contain multiple IPs, take the first one
    $ip = explode(',', $ip)[0];
    $ip = filter_var(trim($ip), FILTER_VALIDATE_IP) ? trim($ip) : '-';

    // Sanitize log fields (prevent log injection via newlines/pipes)
    $ua = str_replace(['|', "\n", "\r"], '', $_SERVER['HTTP_USER_AGENT'] ?? '-');
    $ref = str_replace(['|', "\n", "\r"], '', $_SERVER['HTTP_REFERER'] ?? '-');

    $log = sprintf(
        "%s | %s | %s | %s\n",
        date('Y-m-d H:i:s'),
        $ip,
        mb_substr($ua, 0, 512),
        mb_substr($ref, 0, 512)
    );
    @file_put_contents($log_path, $log, FILE_APPEND | LOCK_EX);

    status_header(200);

    // Serve the PDF
    $filename = basename($pdf);
    $filesize = filesize($pdf);

    header('Content-Type: application/pdf');
    header("Content-Disposition: {$disposition}; filename=\"{$filename}\"");
    header("Content-Length: {$filesize}");
    header('X-Content-Type-Options: nosniff');
    header('Cache-Control: no-store');

    readfile($pdf);
    exit;
}
add_action('template_redirect', 'torwald45_pdfdl_serve_file');
