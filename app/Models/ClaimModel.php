<?php

namespace App\Models;

use CodeIgniter\Model;

class ClaimModel extends Model
{
    protected $table = 'claims';
    protected $primaryKey = 'id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'report_id',
        'user_id',
        'reviewed_by',
        'alasan_klaim',
        'status_klaim',
        'catatan_admin',
        'reviewed_at'
    ];

    protected $useTimestamps = false;
}
