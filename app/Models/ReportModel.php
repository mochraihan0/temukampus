<?php

namespace App\Models;

use CodeIgniter\Model;

class ReportModel extends Model
{
    protected $table = 'reports';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'user_id',
        'category_id',
        'verified_by',
        'jenis_laporan',
        'nama_barang',
        'deskripsi',
        'lokasi',
        'tanggal_kejadian',
        'foto',
        'status_verifikasi',
        'status_barang',
        'catatan_admin',
        'verified_at'
    ];

    protected $useTimestamps = false;
}
