<?php

namespace App\Controllers\Api;

use App\Models\ClaimModel;
use App\Models\ReportModel;
use App\Models\UserModel;
use CodeIgniter\RESTful\ResourceController;

class Claims extends ResourceController
{
    protected $format = 'json';

    // Mahasiswa mengajukan klaim barang
    public function create()
    {
        $data = $this->request->getJSON(true);

        $rules = [
            'report_id'   => 'required|integer',
            'alasan_klaim' => 'required|min_length[5]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $userId = (int) $this->request->getServer('TEMUKAMPUS_USER_ID');

        $reportModel = new ReportModel();
        $claimModel  = new ClaimModel();

        $report = $reportModel->find($data['report_id']);

        if (! $report) {
            return $this->failNotFound('Laporan tidak ditemukan.');
        }

        if (
            $report['jenis_laporan'] !== 'ditemukan' ||
            $report['status_verifikasi'] !== 'disetujui' ||
            $report['status_barang'] !== 'tersedia'
        ) {
            return $this->fail('Barang tidak dapat diklaim.', 400);
        }

        if ((int) $report['user_id'] === $userId) {
            return $this->fail('Anda tidak dapat mengklaim laporan milik sendiri.', 403);
        }

        $existingClaim = $claimModel
            ->where('report_id', $report['id'])
            ->where('user_id', $userId)
            ->first();

        if ($existingClaim) {
            return $this->fail('Anda sudah pernah mengajukan klaim untuk barang ini.', 400);
        }

        $approvedClaim = $claimModel
            ->where('report_id', $report['id'])
            ->whereIn('status_klaim', ['disetujui', 'selesai'])
            ->first();

        if ($approvedClaim) {
            return $this->fail('Barang sudah memiliki klaim yang disetujui.', 400);
        }

        $claimId = $claimModel->insert([
            'report_id'    => $report['id'],
            'user_id'      => $userId,
            'alasan_klaim' => trim($data['alasan_klaim']),
            'status_klaim' => 'menunggu',
        ]);

        if (! $claimId) {
            return $this->failServerError('Gagal menyimpan pengajuan klaim.');
        }

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Pengajuan klaim berhasil dikirim.',
            'data'    => [
                'id'           => $claimId,
                'report_id'    => $report['id'],
                'status_klaim' => 'menunggu',
            ],
        ]);
    }

    // Mahasiswa melihat klaim miliknya
    public function index()
    {
        $userId = (int) $this->request->getServer('TEMUKAMPUS_USER_ID');

        $claims = db_connect()->table('claims')
            ->select('claims.*, reports.nama_barang, reports.jenis_laporan, reports.lokasi')
            ->join('reports', 'reports.id = claims.report_id')
            ->where('claims.user_id', $userId)
            ->orderBy('claims.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => 'success',
            'data'   => $claims,
        ]);
    }

    // Admin melihat seluruh pengajuan klaim
    public function adminIndex()
    {
        $claims = db_connect()->table('claims')
            ->select('claims.*, reports.nama_barang, reports.lokasi, users.nama AS nama_pengklaim')
            ->join('reports', 'reports.id = claims.report_id')
            ->join('users', 'users.id = claims.user_id')
            ->orderBy('claims.created_at', 'DESC')
            ->get()
            ->getResultArray();

        return $this->respond([
            'status' => 'success',
            'data'   => $claims,
        ]);
    }

    // Admin menyetujui atau menolak klaim
    public function review($id)
    {
        $data = $this->request->getJSON(true);

        $rules = [
            'status_klaim' => 'required|in_list[disetujui,ditolak,selesai]',
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }

        $claimModel  = new ClaimModel();
        $reportModel = new ReportModel();

        $claim = $claimModel->find($id);

        if (! $claim) {
            return $this->failNotFound('Pengajuan klaim tidak ditemukan.');
        }

        $report = $reportModel->find($claim['report_id']);

        if (! $report) {
            return $this->failNotFound('Laporan barang tidak ditemukan.');
        }

        $newStatus = $data['status_klaim'];
        $userId    = (int) $this->request->getServer('TEMUKAMPUS_USER_ID');

        if ($claim['status_klaim'] !== 'menunggu' && ! (
            $claim['status_klaim'] === 'disetujui' && $newStatus === 'selesai'
        )) {
            return $this->fail('Status klaim tidak dapat diubah lagi.', 400);
        }

        if ($newStatus === 'disetujui') {
            if ($report['status_barang'] !== 'tersedia') {
                return $this->fail('Barang sudah tidak tersedia untuk diklaim.', 400);
            }

            $otherApproved = $claimModel
                ->where('report_id', $report['id'])
                ->whereIn('status_klaim', ['disetujui', 'selesai'])
                ->first();

            if ($otherApproved) {
                return $this->fail('Sudah ada klaim lain yang disetujui.', 400);
            }
        }

        if ($newStatus === 'selesai' && $report['status_barang'] !== 'dalam_klaim') {
            return $this->fail('Barang belum berada dalam proses klaim.', 400);
        }

        $db = db_connect();
        $db->transBegin();

        $updateData = [
            'status_klaim' => $newStatus,
            'reviewed_by'  => $userId,
            'reviewed_at'  => date('Y-m-d H:i:s'),
            'catatan_admin' => $data['catatan_admin'] ?? null,
        ];

        $claimModel->update($id, $updateData);

        if ($newStatus === 'disetujui') {
            $reportModel->update($report['id'], [
                'status_barang' => 'dalam_klaim',
            ]);

            // Tolak otomatis klaim lain yang masih menunggu
            $claimModel
                ->where('report_id', $report['id'])
                ->where('id !=', $id)
                ->where('status_klaim', 'menunggu')
                ->set([
                    'status_klaim' => 'ditolak',
                    'reviewed_by'  => $userId,
                    'reviewed_at'  => date('Y-m-d H:i:s'),
                    'catatan_admin' => 'Klaim lain untuk barang ini telah disetujui.',
                ])
                ->update();
        }

        if ($newStatus === 'selesai') {
            $reportModel->update($report['id'], [
                'status_barang' => 'dikembalikan',
            ]);
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return $this->failServerError('Gagal memproses pengajuan klaim.');
        }

        $db->transCommit();

        return $this->respond([
            'status'  => 'success',
            'message' => 'Pengajuan klaim berhasil diperbarui.',
            'data'    => [
                'id'           => (int) $id,
                'status_klaim' => $newStatus,
            ],
        ]);
    }
}
