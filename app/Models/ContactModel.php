<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table            = 'contacts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name', 'email', 'phone', 'subject', 'message', 'status',
    ];
    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    public function toApi(array $row): array
    {
        return [
            'id'        => (string) $row['id'],
            'name'      => $row['name'],
            'email'     => $row['email'],
            'phone'     => $row['phone'],
            'subject'   => $row['subject'],
            'message'   => $row['message'],
            'status'    => $row['status'],
            'createdAt' => $row['created_at']
                ? date('Y-m-d\TH:i:s.000\Z', strtotime($row['created_at']))
                : null,
        ];
    }

    public function fromApi(array $data): array
    {
        $out = [];
        foreach (['name', 'email', 'phone', 'subject', 'message', 'status'] as $field) {
            if (array_key_exists($field, $data)) {
                $out[$field] = $data[$field];
            }
        }

        return $out;
    }
}
