<?php

namespace App\Controllers\Api;

use App\Models\UserModel;
use App\Models\ApiTokenModel;
use CodeIgniter\RESTful\ResourceController;

class Auth extends ResourceController
{
    protected $format = 'json';

    // Registrasi mahasiswa
    public function register()
    {
        $data = $this->request->getJSON(true);

        if (! is_array($data)) {
            return $this->failValidationErrors([
                'request' => 'Data harus dikirim dalam format JSON.'
            ]);
        }

        $rules = [
            'nama' => 'required|min_length[3]|max_length[100]',
            'email' => 'required|valid_email|max_length[150]|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[72]'
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidationErrors(
                $this->validator->getErrors()
            );
        }

        $userModel = new UserModel();

        $userModel->insert([
            'nama'      => trim($data['nama']),
            'email'     => strtolower(trim($data['email'])),
            'password'  => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'      => 'mahasiswa',
            'is_active' => 1
        ]);

        return $this->respondCreated([
            'status'  => 'success',
            'message' => 'Registrasi berhasil. Silakan login.'
        ]);
    }

    // Login pengguna
    public function login()
    {
        $data = $this->request->getJSON(true);

        if (! is_array($data)) {
            return $this->failValidationErrors([
                'request' => 'Data harus dikirim dalam format JSON.'
            ]);
        }

        $rules = [
            'email' => 'required|valid_email|max_length[150]',
            'password' => 'required'
        ];

        if (! $this->validateData($data, $rules)) {
            return $this->failValidationErrors(
                $this->validator->getErrors()
            );
        }

        $userModel = new UserModel();

        $email = strtolower(trim($data['email']));

        $user = $userModel
            ->where('email', $email)
            ->first();

        if (! $user || ! password_verify($data['password'], $user['password'])) {
            return $this->failUnauthorized(
                'Email atau password salah.'
            );
        }

        if ((int) $user['is_active'] !== 1) {
            return $this->failForbidden(
                'Akun Anda sedang dinonaktifkan.'
            );
        }

        // Membuat token acak
        $token = bin2hex(random_bytes(32));

        // Menyimpan hash token, bukan token aslinya
        $tokenHash = hash('sha256', $token);

        // Masa berlaku token: 24 jam
        $expiresAt = date(
            'Y-m-d H:i:s',
            time() + (24 * 60 * 60)
        );

        $tokenModel = new ApiTokenModel();

        $tokenModel->insert([
            'user_id'    => $user['id'],
            'token_hash' => $tokenHash,
            'expires_at' => $expiresAt
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Login berhasil.',
            'data'    => [
                'user' => [
                    'id'    => $user['id'],
                    'nama'  => $user['nama'],
                    'email' => $user['email'],
                    'role'  => $user['role']
                ],
                'token'      => $token,
                'token_type' => 'Bearer',
                'expires_at' => $expiresAt
            ]
        ]);
    }


    // Menampilkan profil pengguna yang sedang login
    public function me()
    {
        $userId = $this->request->getServer('TEMUKAMPUS_USER_ID');

        $userModel = new UserModel();

        $user = $userModel->find($userId);

        if (! $user) {
            return $this->failNotFound('Pengguna tidak ditemukan.');
        }

        return $this->respond([
            'status'  => 'success',
            'message' => 'Profil pengguna berhasil diambil.',
            'data'    => [
                'id'    => $user['id'],
                'nama'  => $user['nama'],
                'email' => $user['email'],
                'role'  => $user['role']
            ]
        ]);
    }


    // Logout pengguna
    public function logout()
    {
        $authorization = $this->request->getHeaderLine('Authorization');

        if (! preg_match('/^Bearer\s+(\S+)$/i', $authorization, $matches)) {
            return $this->failUnauthorized(
                'Token autentikasi tidak ditemukan.'
            );
        }

        $tokenHash = hash('sha256', $matches[1]);

        $tokenModel = new ApiTokenModel();

        $token = $tokenModel
            ->where('token_hash', $tokenHash)
            ->where('revoked_at', null)
            ->first();

        if (! $token) {
            return $this->failUnauthorized(
                'Token tidak valid atau sudah dicabut.'
            );
        }

        $tokenModel->update($token['id'], [
            'revoked_at' => date('Y-m-d H:i:s')
        ]);

        return $this->respond([
            'status'  => 'success',
            'message' => 'Logout berhasil.'
        ]);
    }


}
