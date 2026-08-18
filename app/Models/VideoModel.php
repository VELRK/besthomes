<?php

namespace App\Models;

use App\Libraries\ImageUploader;
use CodeIgniter\Model;

class VideoModel extends Model
{
    protected $table            = 'videos';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'title', 'youtube_id', 'thumbnail', 'project_name', 'category',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function toApi(array $row): array
    {
        return [
            'id'          => (string) $row['id'],
            'title'       => $row['title'],
            'youtubeId'   => $row['youtube_id'],
            'thumbnail'   => ImageUploader::apiUrl($row['thumbnail'] ?? '', 'videos'),
            'projectName' => $row['project_name'],
            'category'    => $row['category'],
        ];
    }

    public function fromApi(array $data): array
    {
        $map = [
            'title'       => 'title',
            'youtubeId'   => 'youtube_id',
            'thumbnail'   => 'thumbnail',
            'projectName' => 'project_name',
            'category'    => 'category',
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
