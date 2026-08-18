<?php

namespace App\Models;

use App\Libraries\ImageUploader;
use CodeIgniter\Model;

class TestimonialModel extends Model
{
    protected $table            = 'testimonials';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name', 'role', 'location', 'rating', 'comment', 'avatar', 'video_url',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function toApi(array $row): array
    {
        return [
            'id'        => (string) $row['id'],
            'name'      => $row['name'],
            'role'      => $row['role'],
            'location'  => $row['location'],
            'rating'    => (int) $row['rating'],
            'comment'   => $row['comment'],
            'avatar'    => ImageUploader::apiUrl($row['avatar'] ?? '', 'testimonials'),
            'videoUrl'  => $row['video_url'],
            'createdAt' => $row['created_at']
                ? date('Y-m-d\TH:i:s.000\Z', strtotime($row['created_at']))
                : null,
        ];
    }

    public function fromApi(array $data): array
    {
        $map = [
            'name'     => 'name',
            'role'     => 'role',
            'location' => 'location',
            'rating'   => 'rating',
            'comment'  => 'comment',
            'avatar'   => 'avatar',
            'videoUrl' => 'video_url',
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
