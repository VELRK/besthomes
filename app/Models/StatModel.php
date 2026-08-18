<?php

namespace App\Models;

use CodeIgniter\Model;

class StatModel extends Model
{
    protected $table            = 'stats';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'years_experience', 'happy_families', 'completed_projects',
        'ongoing_projects', 'land_delivered',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function toApi(array $row): array
    {
        return [
            'id'                => (string) $row['id'],
            'yearsExperience'   => $row['years_experience'],
            'happyFamilies'     => $row['happy_families'],
            'completedProjects' => $row['completed_projects'],
            'ongoingProjects'   => $row['ongoing_projects'],
            'landDelivered'     => $row['land_delivered'],
        ];
    }

    public function fromApi(array $data): array
    {
        $map = [
            'yearsExperience'   => 'years_experience',
            'happyFamilies'     => 'happy_families',
            'completedProjects' => 'completed_projects',
            'ongoingProjects'   => 'ongoing_projects',
            'landDelivered'     => 'land_delivered',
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
