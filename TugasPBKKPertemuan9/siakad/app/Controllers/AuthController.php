<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function loginForm(): string
    {
        return view('auth/login', ['title' => 'Masuk — SIAKAD']);
    }

    public function login()
    {
        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $userModel = new UserModel();
        $user      = $userModel->where('username', $username)->first();

        if (! $user || ! password_verify($password, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username/NRP atau password salah.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => (int) $user['id'],
            'username'   => $user['username'],
            'role'       => $user['role'],
        ]);

        return match ($user['role']) {
            'admin'     => redirect()->to('/admin/dashboard'),
            'dosen'     => redirect()->to('/dosen/dashboard'),
            'mahasiswa' => redirect()->to('/mahasiswa/dashboard'),
            default     => redirect()->to('/login'),
        };
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Anda telah keluar dari SIAKAD.');
    }
}
