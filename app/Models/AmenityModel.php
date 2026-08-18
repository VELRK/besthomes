<?php

namespace App\Models;

use App\Libraries\ImageUploader;
use CodeIgniter\Model;

class AmenityModel extends Model
{
    protected $table            = 'amenities';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['title', 'image', 'size'];
    protected $useTimestamps    = true;
    protected $createdField     = 'created_at';
    protected $updatedField     = 'updated_at';

    public function toApi(array $row): array
    {
        return [
            'id'    => (string) $row['id'],
            'title' => $row['title'],
            'image' => ImageUploader::apiUrl($row['image'] ?? '', 'amenities'),
            'size'  => $row['size'],
        ];
    }

    public function fromApi(array $data): array
    {
        $map = [
            'title' => 'title',
            'image' => 'image',
            'size'  => 'size',
        ];
        $out = [];
        foreach ($map as $api => $db) {
            if (array_key_exists($api, $data)) {
                $out[$db] = $data[$api];
            }
        }
        if (isset($out['size']) && ! in_array($out['size'], ['small', 'large'], true)) {
            $out['size'] = 'small';
        }

        return $out;
    }
}
