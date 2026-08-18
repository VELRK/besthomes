<?php

namespace App\Models;

use CodeIgniter\Model;

class EnquiryModel extends Model
{
    protected $table            = 'enquiries';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name', 'email', 'phone', 'purpose', 'project_name', 'message', 'status',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function toApi(array $row): array
    {
        return [
            'id'          => (string) $row['id'],
            'name'        => $row['name'],
            'email'       => $row['email'],
            'phone'       => $row['phone'],
            'purpose'     => $row['purpose'],
            'projectName' => $row['project_name'],
            'message'     => $row['message'],
            'status'      => $row['status'],
            'createdAt'   => $row['created_at']
                ? date('Y-m-d\TH:i:s.000\Z', strtotime($row['created_at']))
                : null,
        ];
    }

    public function fromApi(array $data): array
    {
        $out = [];
        $map = [
            'name'        => 'name',
            'email'       => 'email',
            'phone'       => 'phone',
            'purpose'     => 'purpose',
            'projectName' => 'project_name',
            'message'     => 'message',
            'status'      => 'status',
        ];
        foreach ($map as $api => $db) {
            if (array_key_exists($api, $data)) {
                $out[$db] = $data[$api];
            }
        }

        return $out;
    }
}
