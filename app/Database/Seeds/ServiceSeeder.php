<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Pembuatan Website Company Profile',
                'category' => 'Web Dev',
                'description' => 'Jasa pembuatan website company profile profesional dengan desain modern dan responsif.',
                'price' => 3500000,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Pembuatan Website E-Commerce',
                'category' => 'Web Dev',
                'description' => 'Jasa pembuatan toko online lengkap dengan sistem pembayaran dan manajemen produk.',
                'price' => 8000000,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Aplikasi Mobile Android',
                'category' => 'Mobile App',
                'description' => 'Pengembangan aplikasi mobile Android native menggunakan Kotlin.',
                'price' => 12000000,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Aplikasi Mobile iOS',
                'category' => 'Mobile App',
                'description' => 'Pengembangan aplikasi mobile iOS native menggunakan Swift.',
                'price' => 15000000,
                'is_active' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Desain UI/UX Website',
                'category' => 'UI/UX',
                'description' => 'Jasa desain antarmuka dan pengalaman pengguna untuk website menggunakan Figma.',
                'price' => 2500000,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Desain UI/UX Mobile App',
                'category' => 'UI/UX',
                'description' => 'Jasa desain antarmuka dan pengalaman pengguna untuk aplikasi mobile.',
                'price' => 3000000,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Template Website Portfolio',
                'category' => 'Template',
                'description' => 'Template website portfolio siap pakai dengan desain minimalis.',
                'price' => 500000,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Template Dashboard Admin',
                'category' => 'Template',
                'description' => 'Template dashboard admin panel dengan berbagai komponen UI.',
                'price' => 750000,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Aplikasi Cross-Platform',
                'category' => 'Mobile App',
                'description' => 'Pengembangan aplikasi mobile cross-platform menggunakan Flutter.',
                'price' => 10000000,
                'is_active' => 1,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Landing Page',
                'category' => 'Web Dev',
                'description' => 'Jasa pembuatan landing page untuk promosi produk atau layanan.',
                'price' => 1500000,
                'is_active' => 0,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        $this->db->table('services')->insertBatch($data);
    }
}
