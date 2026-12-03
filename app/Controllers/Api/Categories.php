<?php

namespace App\Controllers\Api;

use App\Models\CategoryModel;
use CodeIgniter\RESTful\ResourceController;

class Categories extends ResourceController
{
    protected $format = 'json';

    // Menampilkan seluruh kategori
    public function index()
    {
        $model = new CategoryModel();

        $categories = $model
            ->orderBy('nama_kategori', 'ASC')
            ->findAll();

        return $this->respond([
            'status'  => 'success',
            'message' => 'Data kategori berhasil diambil.',
            'data'    => $categories
        ]);
    }

    // Menambahkan kategori baru
    public function create()
    {
        $data = $this->request->getJSON(true);

        if (! is_array($data)) {
            return $this->failValidationErrors([
                'request' => 'Data harus dikirim dalam format JSON.'
            ]);
        }

        $rules = [
            'nama_kategori' => 'required|min_length[3]|max_length[100]|is_unique[categories.nama_kategori]'
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidationErrors(
                $this->validator->getErrors()
            );
        }

        $model = new CategoryModel();

        $id = $model->insert([
            'nama_kategori' => trim($data['nama_kategori'])
        ], true);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Kategori berhasil ditambahkan.',
            'data'    => [
                'id'            => $id,
                'nama_kategori' => trim($data['nama_kategori'])
            ]
        ]);
    }


    // Mengubah kategori berdasarkan ID
    public function update($id = null)
    {
        $model = new CategoryModel();

        $category = $model->find($id);

        if (! $category) {
            return $this->failNotFound('Kategori tidak ditemukan.');
        }

        $data = $this->request->getJSON(true);

        if (! is_array($data)) {
            return $this->failValidationErrors([
                'request' => 'Data harus dikirim dalam format JSON.'
            ]);
        }

        $rules = [
            'nama_kategori' => 'required|min_length[3]|max_length[100]|is_unique[categories.nama_kategori,id,' . $id . ']'
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidationErrors(
                $this->validator->getErrors()
            );
        }

        $model->update($id, [
            'nama_kategori' => trim($data['nama_kategori'])
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Kategori berhasil diperbarui.',
            'data'    => [
                'id'            => (int) $id,
                'nama_kategori' => trim($data['nama_kategori'])
            ]
        ]);
    }

    // Menghapus kategori berdasarkan ID
    public function delete($id = null)
    {
        $model = new CategoryModel();

        $category = $model->find($id);

        if (! $category) {
            return $this->failNotFound('Kategori tidak ditemukan.');
        }

        if (! $model->delete($id)) {
            return $this->fail('Kategori gagal dihapus.');
        }

        return $this->respondDeleted([
            'status'  => 'success',
            'message' => 'Kategori berhasil dihapus.',
            'data'    => [
                'id'            => (int) $id,
                'nama_kategori' => $category['nama_kategori']
            ]
        ]);
    }
}

