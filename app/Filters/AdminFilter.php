<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AdminFilter implements FilterInterface
{
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        // Mengambil ID pengguna dari AuthFilter
        $userId = $request->getServer('TEMUKAMPUS_USER_ID');

        if (! $userId) {
            return service('response')
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Autentikasi diperlukan.'
                ])
                ->setStatusCode(401);
        }

        $userModel = new UserModel();
        $user = $userModel->find($userId);

        if (! $user || $user['role'] !== 'admin') {
            return service('response')
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Akses ditolak. Khusus admin.'
                ])
                ->setStatusCode(403);
        }
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses tambahan
    }
}
