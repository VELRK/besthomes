<?php

/**
 * Redirect document root requests into the public folder.
 */
$query = isset($_SERVER['QUERY_STRING']) && $_SERVER['QUERY_STRING'] !== ''
    ? '?' . $_SERVER['QUERY_STRING']
    : '';

$path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$path = rtrim($path, '/') . '/';

if (preg_match('#^(.*)/public/?$#', $path)) {
    header('Location: ' . $path . $query, true, 302);
    exit;
}

if (preg_match('#^(.*)/public/(.+)$#', $path, $m)) {
    header('Location: ' . $m[1] . '/public/' . $m[2] . $query, true, 302);
    exit;
}

if (preg_match('#^(.+)/$#', $path, $m)) {
    header('Location: ' . $m[1] . '/public/' . $query, true, 302);
    exit;
}

header('Location: ./public/' . $query, true, 302);
exit;
