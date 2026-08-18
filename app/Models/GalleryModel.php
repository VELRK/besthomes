<?php

namespace App\Models;

use App\Libraries\ImageUploader;
use CodeIgniter\Model;

class GalleryModel extends Model
{
    protected $table            = 'gallery';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['title', 'image'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function toApi(array $row): array
    {
        return [
            'id'    => (string) $row['id'],
            'title' => $row['title'],
            'image' => ImageUploader::apiUrl($row['image'] ?? '', 'gallery'),
        ];
    }

    public function fromApi(array $data): array
    {
        $map = [
            'title' => 'title',
            'image' => 'image',
        ];
        $out = [];
        foreach ($map as $api => $db) {
            if (array_key_exists($api, $data)) {
                $out[$db] = $data[$api];
            }
        }

        return $out;
    }
}
