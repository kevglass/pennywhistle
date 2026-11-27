<?php
// Serves the HTML pages (see .htaccess). The host sends .html through a handler that drops the
// Cache-Control set in .htaccess, so browsers could keep old pages after a deploy; headers set
// from PHP always get through.
$path = (string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$page = str_ends_with($path, '/') ? 'index.html' : basename($path);
$file = __DIR__ . '/' . $page;
if (!preg_match('/^[a-z0-9-]+\.html$/', $page) || !is_file($file)) {
    http_response_code(404);
    exit;
}

// Browsers must check with the server every time; an unchanged page is a cheap 304.
$etag = sprintf('"%x-%x"', filemtime($file), filesize($file));
header('Cache-Control: no-cache, must-revalidate');
header('ETag: ' . $etag);
// (Apache's gzip adds -gzip to the ETag it sends, so the browser sends that back.)
if (str_replace('-gzip', '', trim((string) ($_SERVER['HTTP_IF_NONE_MATCH'] ?? ''))) === $etag) {
    http_response_code(304);
    exit;
}
header('Content-Type: text/html; charset=utf-8');
readfile($file);
