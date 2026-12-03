<?php

namespace App\Controllers\Api;

use App\Models\ReportModel;
use CodeIgniter\RESTful\ResourceController;

class Reports extends ResourceController
{
    protected $format = 'json';

    public function index()
    {
        $reportModel = new ReportModel();

        $reports = $reportModel
            ->select('
                reports.id,
                reports.jenis_laporan,
                reports.nama_barang,
                reports.deskripsi,
                reports.lokasi,
                reports.tanggal_kejadian,
                reports.foto,
                reports.status_verifikasi,
                reports.status_barang,
                reports.created_at,
                users.nama AS nama_pelapor,
                categories.nama_kategori
            ')
            ->join('users', 'users.id = reports.user_id')
            ->join('categories', 'categories.id = reports.category_id')
            ->where('reports.status_verifikasi', 'disetujui')
            ->orderBy('reports.created_at', 'DESC')
            ->findAll();

        return $this->respond([
            'status'  => 'success',
            'message' => 'Daftar laporan berhasil diambil.',
            'data'    => $reports
        ]);
    }


public function adminIndex()
{
    $reports = db_connect()->table('reports')
        ->select('
            reports.id,
            reports.jenis_laporan,
            reports.nama_barang,
            reports.deskripsi,
            reports.lokasi,
            reports.tanggal_kejadian,
            reports.status_verifikasi,
            reports.status_barang,
            reports.catatan_admin,
            reports.created_at,
            users.nama AS nama_pelapor,
            categories.nama_kategori
        ')
        ->join('users', 'users.id = reports.user_id')
        ->join('categories', 'categories.id = reports.category_id')
        ->orderBy('reports.created_at', 'DESC')
        ->get()
        ->getResultArray();

    return $this->respond([
        'status'  => 'success',
        'message' => 'Seluruh laporan berhasil diambil.',
        'data'    => $reports
    ]);
}

public function myReports()
{
    $userId = $this->request->getServer('TEMUKAMPUS_USER_ID');

    $reportModel = new ReportModel();

    $reports = $reportModel
        ->select('
            reports.id,
            reports.jenis_laporan,
            reports.nama_barang,
            reports.deskripsi,
            reports.lokasi,
            reports.tanggal_kejadian,
            reports.foto,
            reports.status_verifikasi,
            reports.status_barang,
            reports.catatan_admin,
            reports.created_at,
            categories.nama_kategori
        ')
        ->join('categories', 'categories.id = reports.category_id')
        ->where('reports.user_id', $userId)
        ->orderBy('reports.created_at', 'DESC')
        ->findAll();

    return $this->respond([
        'status'  => 'success',
        'message' => 'Laporan saya berhasil diambil.',
        'data'    => $reports
    ]);
}

public function create()
{
    $data = $this->request->getJSON(true);

    if (! is_array($data)) {
        return $this->failValidationErrors('Format JSON tidak valid.');
    }

    $rules = [
        'category_id'      => 'required|integer',
        'jenis_laporan'    => 'required|in_list[hilang,ditemukan]',
        'nama_barang'      => 'required|min_length[3]|max_length[150]',
        'deskripsi'        => 'required|min_length[5]',
        'lokasi'           => 'required|max_length[150]',
        'tanggal_kejadian' => 'required|valid_date[Y-m-d]',
    ];

    if (! $this->validateData($data, $rules)) {
        return $this->failValidationErrors(
            $this->validator->getErrors()
        );
    }

    $categoryModel = new \App\Models\CategoryModel();

    if (! $categoryModel->find($data['category_id'])) {
        return $this->failNotFound('Kategori barang tidak ditemukan.');
    }

    $userId = $this->request->getServer('TEMUKAMPUS_USER_ID');

    if (! $userId) {
        return $this->failUnauthorized('Autentikasi diperlukan.');
    }

    $reportModel = new \App\Models\ReportModel();

    $reportId = $reportModel->insert([
        'user_id'          => $userId,
        'category_id'      => $data['category_id'],
        'jenis_laporan'    => $data['jenis_laporan'],
        'nama_barang'      => trim($data['nama_barang']),
        'deskripsi'        => trim($data['deskripsi']),
        'lokasi'           => trim($data['lokasi']),
        'tanggal_kejadian' => $data['tanggal_kejadian'],
        'status_verifikasi'=> 'menunggu',
        'status_barang'    => 'tersedia',
    ]);

    if (! $reportId) {
        return $this->failServerError('Laporan gagal disimpan.');
    }

    return $this->respondCreated([
        'status'  => 'success',
        'message' => 'Laporan berhasil dibuat dan menunggu verifikasi admin.',
        'data'    => [
            'id'                => $reportId,
            'status_verifikasi' => 'menunggu'
        ]
    ]);
}


public function show($id = null)
{
    $reportModel = new \App\Models\ReportModel();

    $report = $reportModel
        ->select('
            reports.*,
            users.nama AS nama_pelapor,
            categories.nama_kategori
        ')
        ->join('users', 'users.id = reports.user_id')
        ->join('categories', 'categories.id = reports.category_id')
        ->where('reports.status_verifikasi', 'disetujui')
        ->find($id);

    if (! $report) {
        return $this->failNotFound('Laporan tidak ditemukan.');
    }

    return $this->respond([
        'status'  => 'success',
        'message' => 'Detail laporan berhasil diambil.',
        'data'    => $report
    ]);
}


public function update($id = null)
{
    $userId = $this->request->getServer('TEMUKAMPUS_USER_ID');

    $reportModel = new \App\Models\ReportModel();

    $report = $reportModel->find($id);

    if (! $report) {
        return $this->failNotFound('Laporan tidak ditemukan.');
    }

    if ((int) $report['user_id'] !== (int) $userId) {
        return $this->failForbidden('Anda tidak berhak mengubah laporan ini.');
    }

    if ($report['status_verifikasi'] !== 'menunggu') {
        return $this->failForbidden('Hanya laporan yang menunggu verifikasi yang dapat diubah.');
    }

    $data = $this->request->getJSON(true);

    if (! is_array($data)) {
        return $this->failValidationErrors('Format JSON tidak valid.');
    }

    $rules = [
        'category_id'      => 'required|integer',
        'jenis_laporan'    => 'required|in_list[hilang,ditemukan]',
        'nama_barang'      => 'required|min_length[3]|max_length[150]',
        'deskripsi'        => 'required|min_length[5]',
        'lokasi'           => 'required|max_length[150]',
        'tanggal_kejadian' => 'required|valid_date[Y-m-d]',
    ];

    if (! $this->validateData($data, $rules)) {
        return $this->failValidationErrors(
            $this->validator->getErrors()
        );
    }

    $categoryModel = new \App\Models\CategoryModel();

    if (! $categoryModel->find($data['category_id'])) {
        return $this->failNotFound('Kategori barang tidak ditemukan.');
    }

    $reportModel->update($id, [
        'category_id'      => $data['category_id'],
        'jenis_laporan'    => $data['jenis_laporan'],
        'nama_barang'      => trim($data['nama_barang']),
        'deskripsi'        => trim($data['deskripsi']),
        'lokasi'           => trim($data['lokasi']),
        'tanggal_kejadian' => $data['tanggal_kejadian'],
    ]);

    return $this->respond([
        'status'  => 'success',
        'message' => 'Laporan berhasil diperbarui.'
    ]);
}


public function delete($id = null)
{
    $userId = $this->request->getServer('TEMUKAMPUS_USER_ID');

    $reportModel = new \App\Models\ReportModel();

    $report = $reportModel->find($id);

    if (! $report) {
        return $this->failNotFound('Laporan tidak ditemukan.');
    }

    if ((int) $report['user_id'] !== (int) $userId) {
        return $this->failForbidden('Anda tidak berhak menghapus laporan ini.');
    }

    if ($report['status_verifikasi'] !== 'menunggu') {
        return $this->failForbidden('Hanya laporan yang menunggu verifikasi yang dapat dihapus.');
    }

    if (! $reportModel->delete($id)) {
        return $this->failServerError('Laporan gagal dihapus.');
    }

    return $this->respond([
        'status'  => 'success',
        'message' => 'Laporan berhasil dihapus.'
    ]);
}


public function verify($id = null)
{
    $userId = $this->request->getServer('TEMUKAMPUS_USER_ID');

    $reportModel = new \App\Models\ReportModel();

    $report = $reportModel->find($id);

    if (! $report) {
        return $this->failNotFound('Laporan tidak ditemukan.');
    }

    if ($report['status_verifikasi'] !== 'menunggu') {
        return $this->failForbidden('Laporan sudah diverifikasi sebelumnya.');
    }

    $data = $this->request->getJSON(true);

    if (! is_array($data)) {
        return $this->failValidationErrors('Format JSON tidak valid.');
    }

    $rules = [
        'status_verifikasi' => 'required|in_list[disetujui,ditolak]',
        'catatan_admin'     => 'permit_empty|string',
    ];

    if (! $this->validateData($data, $rules)) {
        return $this->failValidationErrors(
            $this->validator->getErrors()
        );
    }

    $updated = $reportModel->update($id, [
        'status_verifikasi' => $data['status_verifikasi'],
        'catatan_admin'     => $data['catatan_admin'] ?? null,
        'verified_by'       => $userId,
        'verified_at'       => date('Y-m-d H:i:s'),
    ]);

    if (! $updated) {
        return $this->failServerError('Verifikasi laporan gagal.');
    }

    return $this->respond([
        'status'  => 'success',
        'message' => 'Laporan berhasil diverifikasi.',
        'data'    => [
            'id'                => $id,
            'status_verifikasi' => $data['status_verifikasi'],
        ]
    ]);
}


}
