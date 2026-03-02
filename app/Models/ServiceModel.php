<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table = 'services';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useTimestamps = true;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $allowedFields = [
        'name',
        'category',
        'description',
        'price',
        'is_active',
    ];

    protected $validationRules = [
        'name' => 'required|max_length[150]',
        'category' => 'required|max_length[100]',
        'price' => 'required|integer|greater_than_equal_to[0]',
        'is_active' => 'required|in_list[0,1]',
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Nama layanan wajib diisi.',
            'max_length' => 'Nama layanan maksimal 150 karakter.',
        ],
        'category' => [
            'required' => 'Kategori wajib diisi.',
            'max_length' => 'Kategori maksimal 100 karakter.',
        ],
        'price' => [
            'required' => 'Harga wajib diisi.',
            'integer' => 'Harga harus berupa angka.',
            'greater_than_equal_to' => 'Harga tidak boleh negatif.',
        ],
        'is_active' => [
            'required' => 'Status wajib diisi.',
            'in_list' => 'Status harus Aktif atau Tidak Aktif.',
        ],
    ];
}
