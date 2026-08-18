<?php

namespace App\Models;

use App\Libraries\ImageUploader;
use CodeIgniter\Model;

class ProjectModel extends Model
{
    use SeoFields;

    protected $table            = 'projects';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $allowedFields    = [
        'title', 'location', 'total_plots', 'property_type', 'available_size',
        'price', 'features', 'possession', 'configuration', 'description',
        'image', 'images', 'status', 'youtube_id', 'map_embed_url',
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
            'id'            => (string) $row['id'],
            'title'         => $row['title'],
            'location'      => $row['location'],
            'totalPlots'    => $row['total_plots'],
            'propertyType'  => $row['property_type'],
            'availableSize' => $row['available_size'],
            'price'         => $row['price'],
            'features'      => $this->decodeJson($row['features'] ?? '[]'),
            'possession'    => $row['possession'],
            'configuration' => $row['configuration'],
            'description'   => $row['description'],
            'image'         => ImageUploader::apiUrl($row['image'] ?? '', 'projects'),
            'images'        => array_map(
                static fn ($img) => ImageUploader::apiUrl((string) $img, 'projects'),
                $this->decodeJson($row['images'] ?? '[]')
            ),
            'status'        => $row['status'],
            'youtubeId'     => $row['youtube_id'],
            'mapEmbedUrl'   => $row['map_embed_url'],
            'seo'           => $this->seoToApi($row),
            'createdAt'     => $this->toIso($row['created_at'] ?? null),
        ];
    }

    public function fromApi(array $data): array
    {
        $map = [
            'title'         => 'title',
            'location'      => 'location',
            'totalPlots'    => 'total_plots',
            'propertyType'  => 'property_type',
            'availableSize' => 'available_size',
            'price'         => 'price',
            'possession'    => 'possession',
            'configuration' => 'configuration',
            'description'   => 'description',
            'image'         => 'image',
            'status'        => 'status',
            'youtubeId'     => 'youtube_id',
            'mapEmbedUrl'   => 'map_embed_url',
        ];

        $out = [];
        foreach ($map as $api => $db) {
            if (array_key_exists($api, $data)) {
                $out[$db] = $data[$api];
            }
        }
        if (array_key_exists('features', $data)) {
            $out['features'] = is_array($data['features'])
                ? json_encode(array_values($data['features']))
                : $data['features'];
        }
        if (array_key_exists('images', $data)) {
            $out['images'] = is_array($data['images'])
                ? json_encode(array_values($data['images']))
                : $data['images'];
        }

        return array_merge($out, $this->seoFromApi($data));
    }

    private function decodeJson($value): array
    {
        if (is_array($value)) {
            return $value;
        }
        if ($value === null || $value === '') {
            return [];
        }
        $decoded = json_decode($value, true);

        return is_array($decoded) ? $decoded : [];
    }

    private function toIso(?string $dt): ?string
    {
        if (! $dt) {
            return null;
        }

        return date('Y-m-d\TH:i:s.000\Z', strtotime($dt));
    }
}
