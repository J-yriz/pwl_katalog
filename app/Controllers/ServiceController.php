<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use CodeIgniter\HTTP\ResponseInterface;

class ServiceController extends BaseController
{
    protected ServiceModel $serviceModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
    }

    public function index(): ResponseInterface
    {
        $search = $this->request->getGet('search');
        $sort = $this->request->getGet('sort') ?? 'id';
        $order = $this->request->getGet('order') ?? 'DESC';

        $allowedSort = ['id', 'name', 'category', 'price', 'is_active', 'created_at'];
        $allowedOrder = ['ASC', 'DESC'];

        if (!in_array($sort, $allowedSort)) {
            $sort = 'id';
        }
        if (!in_array(strtoupper($order), $allowedOrder)) {
            $order = 'DESC';
        }

        $builder = $this->serviceModel;

        if ($search) {
            $builder = $builder->groupStart()
                ->like('name', $search)
                ->orLike('category', $search)
                ->orLike('description', $search)
                ->groupEnd();
        }

        $services = $builder->orderBy($sort, $order)->findAll();

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $services,
        ]);
    }

    public function create(): ResponseInterface
    {
        $data = $this->request->getJSON(true);

        if (!$this->serviceModel->validate($data)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $this->serviceModel->errors(),
            ]);
        }

        $this->serviceModel->insert($data);

        $newService = $this->serviceModel->find($this->serviceModel->getInsertID());

        return $this->response->setStatusCode(201)->setJSON([
            'status' => 'success',
            'message' => 'Layanan berhasil ditambahkan.',
            'data' => $newService,
        ]);
    }

    public function update($id = null): ResponseInterface
    {
        $service = $this->serviceModel->find($id);

        if (!$service) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan.',
            ]);
        }

        $data = $this->request->getJSON(true);

        if (!$this->serviceModel->validate($data)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status' => 'error',
                'message' => 'Validasi gagal.',
                'errors' => $this->serviceModel->errors(),
            ]);
        }

        $this->serviceModel->update($id, $data);

        $updatedService = $this->serviceModel->find($id);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Layanan berhasil diperbarui.',
            'data' => $updatedService,
        ]);
    }

    public function delete($id = null): ResponseInterface
    {
        $service = $this->serviceModel->find($id);

        if (!$service) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan.',
            ]);
        }

        $this->serviceModel->delete($id);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Layanan berhasil dihapus.',
        ]);
    }

    public function toggleStatus($id = null): ResponseInterface
    {
        $service = $this->serviceModel->find($id);

        if (!$service) {
            return $this->response->setStatusCode(404)->setJSON([
                'status' => 'error',
                'message' => 'Layanan tidak ditemukan.',
            ]);
        }

        $newStatus = $service['is_active'] ? 0 : 1;
        $this->serviceModel->update($id, ['is_active' => $newStatus]);

        $updatedService = $this->serviceModel->find($id);

        return $this->response->setJSON([
            'status' => 'success',
            'message' => 'Status layanan berhasil diubah.',
            'data' => $updatedService,
        ]);
    }
}
