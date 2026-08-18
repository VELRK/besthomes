<?php

/**
 * Serve an uploaded image by hashed filename from any uploads subfolder.
 * Used when the browser requests /29a5e328....png instead of /uploads/blogs/...
 */
$name = basename($_GET['f'] ?? '');
if (! preg_match('/^[a-f0-9]{16}_\d+\.(png|jpe?g|gif|webp)$/i', $name)) {
    http_response_code(404);
    exit('Not found');
}

$folders = ['blogs', 'projects', 'gallery', 'amenities', 'videos', 'testimonials'];
$bases   = [
    __DIR__ . DIRECTORY_SEPARATOR . 'uploads',
    dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads',
    dirname(__DIR__) . DIRECTORY_SEPARATOR . 'public' . DIRECTORY_SEPARATOR . 'uploads',
];

foreach ($bases as $base) {
    foreach ($folders as $folder) {
        $path = $base . DIRECTORY_SEPARATOR . $folder . DIRECTORY_SEPARATOR . $name;
        if (is_file($path)) {
            $ext  = strtolower(pathinfo($path, PATHINFO_EXTENSION));
            $mime = [
                'png'  => 'image/png',
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'gif'  => 'image/gif',
                'webp' => 'image/webp',
            ][$ext] ?? 'application/octet-stream';

            header('Content-Type: ' . $mime);
            header('Content-Length: ' . filesize($path));
            header('Cache-Control: public, max-age=31536000');
            readfile($path);
            exit;
        }
    }
}

http_response_code(404);
exit('Not found');
