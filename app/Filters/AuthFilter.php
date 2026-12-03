<?php

namespace App\Filters;

use App\Models\ApiTokenModel;
use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        $authorization = $request->getHeaderLine('Authorization');

        if (! preg_match('/^Bearer\s+(\S+)$/i', $authorization, $matches)) {
            return service('response')
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Token autentikasi tidak ditemukan.'
                ])
                ->setStatusCode(401);
        }

        $tokenHash = hash('sha256', $matches[1]);

        $tokenModel = new ApiTokenModel();

        $token = $tokenModel
            ->where('token_hash', $tokenHash)
            ->where('revoked_at', null)
            ->where('expires_at >', date('Y-m-d H:i:s'))
            ->first();

        if (! $token) {
            return service('response')
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Token tidak valid atau sudah kedaluwarsa.'
                ])
                ->setStatusCode(401);
        }

        $userModel = new UserModel();

        $user = $userModel->find($token['user_id']);

        if (! $user || (int) $user['is_active'] !== 1) {
            return service('response')
                ->setJSON([
                    'status'  => 'error',
                    'message' => 'Akun tidak ditemukan atau dinonaktifkan.'
                ])
                ->setStatusCode(401);
        }

        // Menyimpan identitas pengguna untuk request ini
        $server = $request->getServer();

$server['TEMUKAMPUS_USER_ID'] = (int) $user['id'];

$request->setGlobal('server', $server);
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses tambahan
    }
}
