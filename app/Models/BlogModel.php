<?php

namespace App\Models;

use App\Libraries\ImageUploader;
use CodeIgniter\Model;

class BlogModel extends Model
{
    use SeoFields;

    protected $table            = 'blogs';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'title', 'summary', 'category', 'date', 'author', 'read_time', 'image', 'content',
        'seo_title', 'seo_description', 'seo_keywords', 'seo_slug',
        'seo_canonical_url', 'seo_robots', 'seo_og_title', 'seo_og_description',
        'seo_og_image', 'seo_head_tags', 'seo_header_scripts', 'seo_footer_scripts',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function toApi(array $row): array
    {
        return [
            'id'        => (string) $row['id'],
            'title'     => $row['title'],
            'summary'   => $row['summary'],
            'category'  => $row['category'],
            'date'      => $row['date'],
            'author'    => $row['author'],
            'readTime'  => $row['read_time'],
            'image'     => ImageUploader::apiUrl($row['image'] ?? '', 'blogs'),
            'content'   => $row['content'],
            'seo'       => $this->seoToApi($row),
            'createdAt' => $row['created_at']
                ? date('Y-m-d\TH:i:s.000\Z', strtotime($row['created_at']))
                : null,
        ];
    }

    public function fromApi(array $data): array
    {
        $map = [
            'title'    => 'title',
            'summary'  => 'summary',
            'category' => 'category',
            'date'     => 'date',
            'author'   => 'author',
            'readTime' => 'read_time',
            'image'    => 'image',
            'content'  => 'content',
        ];
        $out = [];
        foreach ($map as $api => $db) {
            if (array_key_exists($api, $data)) {
                $out[$db] = $data[$api];
            }
        }

        return array_merge($out, $this->seoFromApi($data));
    }
}
