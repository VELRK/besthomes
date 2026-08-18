<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

class ImageUploader
{
    public const MAX_BYTES = 2097152; // 2 MB
    public const ALLOWED_MIME = ['image/jpeg', 'image/png', 'image/webp', 'image/jpg'];
    public const ALLOWED_EXT  = ['jpg', 'jpeg', 'png', 'webp'];

    /**
     * Upload a single image into public/uploads/{folder}/
     * Returns public path like /uploads/projects/abc.jpg or null.
     */
    public function upload(?UploadedFile $file, string $folder): ?string
    {
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $this->assertValid($file);

        $dir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . $folder;
        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        $ext  = strtolower($file->getClientExtension() ?: 'jpg');
        $name = bin2hex(random_bytes(8)) . '_' . time() . '.' . $ext;
        $file->move($dir, $name);

        return '/uploads/' . trim($folder, '/') . '/' . $name;
    }

    /**
     * @return list<string>
     */
    public function uploadMany($files, string $folder): array
    {
        $paths = [];
        if (! is_array($files)) {
            return $paths;
        }

        foreach ($files as $file) {
            if ($file instanceof UploadedFile) {
                $path = $this->upload($file, $folder);
                if ($path) {
                    $paths[] = $path;
                }
            }
        }

        return $paths;
    }

    public function assertValid(UploadedFile $file): void
    {
        $ext  = strtolower($file->getClientExtension() ?: '');
        $mime = strtolower((string) $file->getMimeType());
        $size = $file->getSize();

        if (! in_array($ext, self::ALLOWED_EXT, true)) {
            throw new \RuntimeException('Invalid image format. Allowed: JPG, PNG, WEBP.');
        }
        if (! in_array($mime, self::ALLOWED_MIME, true) && ! str_starts_with($mime, 'image/')) {
            throw new \RuntimeException('Invalid image MIME type. Allowed: JPG, PNG, WEBP.');
        }
        if ($size > self::MAX_BYTES) {
            throw new \RuntimeException('Image too large. Maximum size is 2 MB.');
        }
    }

    public static function publicUrl(?string $path): string
    {
        if (! $path) {
            return '';
        }
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        return base_url(ltrim($path, '/'));
    }

    /**
     * Convert a stored path or filename into a public uploads URL.
     */
    public static function apiUrl(?string $path, string $folder = ''): string
    {
        if (! $path) {
            return '';
        }
        if (preg_match('#^https?://#i', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }
        if (preg_match('#^/?assets/#', $path)) {
            return self::publicUrl($path);
        }

        $path = str_replace('\\', '/', $path);
        if (! str_starts_with($path, '/uploads') && ! str_starts_with($path, 'uploads/')) {
            if ($folder !== '' && preg_match('/\.(png|jpe?g|webp|gif)$/i', $path)) {
                $path = '/uploads/' . trim($folder, '/') . '/' . ltrim($path, '/');
            }
        }

        if (str_starts_with($path, 'uploads/')) {
            $path = '/' . $path;
        }

        return self::publicUrl($path);
    }

    public static function hint(string $recommended = '1200×800 px'): string
    {
        return 'Formats: JPG, PNG, WEBP · Max size: 2 MB · Recommended: ' . $recommended;
    }
}
