<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class Health extends ResourceController
{
    public function index()
    {
        return $this->respond([
            'status'  => 'success',
            'message' => 'REST API TemuKampus berhasil dijalankan!',
            'version' => '1.0.0'
        ]);
    }
}
?>