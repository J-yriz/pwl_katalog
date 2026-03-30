<?php

namespace App\Controllers;

use CodeIgniter\HTTP\ResponseInterface;

class ServiceController extends BaseController
{
    // Data seed awal - dimuat saat session pertama kali dibuat
    private array $seedData = [
        [
            'id' => 1,
            'name' => 'Pembuatan Website Company Profile',
            'category' => 'Web Dev',
            'description' => 'Jasa pembuatan website company profile profesional dengan desain modern dan responsif.',
            'price' => 3500000,
            'is_active' => 1,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
        [
            'id' => 2,
            'name' => 'Pembuatan Website E-Commerce',
            'category' => 'Web Dev',
            'description' => 'Jasa pembuatan toko online lengkap dengan sistem pembayaran dan manajemen produk.',
            'price' => 8000000,
            'is_active' => 1,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
        [
            'id' => 3,
            'name' => 'Aplikasi Mobile Android',
            'category' => 'Mobile App',
            'description' => 'Pengembangan aplikasi mobile Android native menggunakan Kotlin.',
            'price' => 12000000,
            'is_active' => 1,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
        [
            'id' => 4,
            'name' => 'Aplikasi Mobile iOS',
            'category' => 'Mobile App',
            'description' => 'Pengembangan aplikasi mobile iOS native menggunakan Swift.',
            'price' => 15000000,
            'is_active' => 0,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
        [
            'id' => 5,
            'name' => 'Desain UI/UX Website',
            'category' => 'UI/UX',
            'description' => 'Jasa desain antarmuka dan pengalaman pengguna untuk website menggunakan Figma.',
            'price' => 2500000,
            'is_active' => 1,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
        [
            'id' => 6,
            'name' => 'Desain UI/UX Mobile App',
            'category' => 'UI/UX',
            'description' => 'Jasa desain antarmuka dan pengalaman pengguna untuk aplikasi mobile.',
            'price' => 3000000,
            'is_active' => 1,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
        [
            'id' => 7,
            'name' => 'Template Website Portfolio',
            'category' => 'Template',
            'description' => 'Template website portfolio siap pakai dengan desain minimalis.',
            'price' => 500000,
            'is_active' => 1,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
        [
            'id' => 8,
            'name' => 'Template Dashboard Admin',
            'category' => 'Template',
            'description' => 'Template dashboard admin panel dengan berbagai komponen UI.',
            'price' => 750000,
            'is_active' => 1,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
        [
            'id' => 9,
            'name' => 'Aplikasi Cross-Platform',
            'category' => 'Mobile App',
            'description' => 'Pengembangan aplikasi mobile cross-platform menggunakan Flutter.',
            'price' => 10000000,
            'is_active' => 1,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
        [
            'id' => 10,
            'name' => 'Landing Page',
            'category' => 'Web Dev',
            'description' => 'Jasa pembuatan landing page untuk promosi produk atau layanan.',
            'price' => 1500000,
            'is_active' => 0,
            'created_at' => '2026-03-30 00:00:00',
            'updated_at' => '2026-03-30 00:00:00',
        ],
    ];

    // ---------------------------------------------------------------
    // Helpers: baca/tulis data dari session
    // ---------------------------------------------------------------

    private function getServices(): array
    {
        $session = session();

        if (!$session->has('services')) {
            $session->set('services', $this->seedData);
            $session->set('next_id', 11);
        }

        return $session->get('services');
    }

    private function saveServices(array $services): void
    {
        session()->set('services', array_values($services));
    }

    private function findById(array $services, int $id): array|null
    {
        foreach ($services as $service) {
            if ((int) $service['id'] === $id) {
                return $service;
            }
        }
        return null;
    }

    private function validateService(array $data): array
    {
        $errors = [];

        if (empty($data['name'])) {
            $errors['name'] = 'Nama layanan wajib diisi.';
        } elseif (mb_strlen($data['name']) > 150) {
            $errors['name'] = 'Nama layanan maksimal 150 karakter.';
        }

        if (empty($data['category'])) {
            $errors['category'] = 'Kategori wajib diisi.';
        } elseif (mb_strlen($data['category']) > 100) {
            $errors['category'] = 'Kategori maksimal 100 karakter.';
        }

        if (!isset($data['price'])) {
            $errors['price'] = 'Harga wajib diisi.';
        } elseif (!is_numeric($data['price']) || (int) $data['price'] != $data['price']) {
            $errors['price'] = 'Harga harus berupa angka.';
        } elseif ((int) $data['price'] < 0) {
            $errors['price'] = 'Harga tidak boleh negatif.';
        }

        if (!isset($data['is_active'])) {
            $errors['is_active'] = 'Status wajib diisi.';
        } elseif (!in_array((string) $data['is_active'], ['0', '1'], true)) {
            $errors['is_active'] = 'Status harus Aktif atau Tidak Aktif.';
        }

        return $errors;
    }

    // ---------------------------------------------------------------
    // Endpoints
    // ---------------------------------------------------------------

    public function index(): ResponseInterface
    {
        $search = $this->request->getGet('search');
        $sort = $this->request->getGet('sort') ?? 'id';
        $order = strtoupper($this->request->getGet('order') ?? 'DESC');

        $allowedSort = ['id', 'name', 'category', 'price', 'is_active', 'created_at'];
        $allowedOrder = ['ASC', 'DESC'];

        if (!in_array($sort, $allowedSort)) {
            $sort = 'id';
        }
        if (!in_array($order, $allowedOrder)) {
            $order = 'DESC';
        }

        $services = $this->getServices();

        // Filter pencarian
        if ($search) {
            $search = strtolower($search);
            $services = array_filter($services, function ($s) use ($search) {
                return str_contains(strtolower($s['name']), $search)
                    || str_contains(strtolower($s['category']), $search)
                    || str_contains(strtolower($s['description'] ?? ''), $search);
            });
            $services = array_values($services);
        }

        // Sorting
        usort($services, function ($a, $b) use ($sort, $order) {
            $valA = $a[$sort] ?? '';
            $valB = $b[$sort] ?? '';
            $cmp = is_numeric($valA) ? ($valA <=> $valB) : strcmp($valA, $valB);
            return $order === 'DESC' ? -$cmp : $cmp;
        });

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $services,
        ]);
    }

    public function create(): ResponseInterface
    {
        $data = $this->request->getJSON(true);

        $errors = $this->validateService($data);
        if (!empty($errors)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $errors,
            ]);
        }

        $session = session();
        $services = $this->getServices();
        $nextId = (int) $session->get('next_id');

        $newService = [
            'id' => $nextId,
            'name' => $data['name'],
            'category' => $data['category'],
            'description' => $data['description'] ?? null,
            'price' => (int) $data['price'],
            'is_active' => (int) $data['is_active'],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];

        $services[] = $newService;
        $this->saveServices($services);
        $session->set('next_id', $nextId + 1);

        return $this->response->setStatusCode(201)->setJSON([
            'status' => 'success',
            'message' => 'Layanan berhasil ditambahkan.',
            'data' => $newService,
        ]);
    }

    public function update($id = null): ResponseInterface
    {
        $services = $this->getServices();
        $service = $this->findById($services, (int) $id);

        if (!$service) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan.',
            ]);
        }

        $data = $this->request->getJSON(true);
        $errors = $this->validateService($data);

        if (!empty($errors)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $errors,
            ]);
        }

        $updated = [];
        foreach ($services as $s) {
            if ((int) $s['id'] === (int) $id) {
                $s['name'] = $data['name'];
                $s['category'] = $data['category'];
                $s['description'] = $data['description'] ?? $s['description'];
                $s['price'] = (int) $data['price'];
                $s['is_active'] = (int) $data['is_active'];
                $s['updated_at'] = date('Y-m-d H:i:s');
                $service = $s;
            }
            $updated[] = $s;
        }

        $this->saveServices($updated);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Layanan berhasil diperbarui.',
            'data' => $service,
        ]);
    }

    public function delete($id = null): ResponseInterface
    {
        $services = $this->getServices();
        $service = $this->findById($services, (int) $id);

        if (!$service) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan.',
            ]);
        }

        $filtered = array_filter($services, fn($s) => (int) $s['id'] !== (int) $id);
        $this->saveServices($filtered);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Layanan berhasil dihapus.',
        ]);
    }

    public function toggleStatus($id = null): ResponseInterface
    {
        $services = $this->getServices();
        $service = $this->findById($services, (int) $id);

        if (!$service) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan.',
            ]);
        }

        $updated = [];
        foreach ($services as $s) {
            if ((int) $s['id'] === (int) $id) {
                $s['is_active'] = $s['is_active'] ? 0 : 1;
                $s['updated_at'] = date('Y-m-d H:i:s');
                $service = $s;
            }
            $updated[] = $s;
        }

        $this->saveServices($updated);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Status layanan berhasil diubah.',
            'data' => $service,
        ]);
    }
}
