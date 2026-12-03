<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class Admin extends ResourceController
{
    public function test()
    {
        return $this->respond([
            'status'  => 'success',
            'message' => 'Akses admin berhasil diverifikasi.'
        ]);
    }
}