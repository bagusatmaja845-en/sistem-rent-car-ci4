<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return session()->get('role') === 'admin'
                ? redirect()->to('/admin/dashboard')
                : redirect()->to('/katalog');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $rules = [
            'username' => 'required',
            'password' => 'required',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        $user = $this->userModel->where('username', $username)->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('errors', ['Username atau password salah.']);
        }

        session()->set([
            'isLoggedIn'   => true,
            'id_user'      => $user['id_user'],
            'nama_lengkap' => $user['nama_lengkap'],
            'username'     => $user['username'],
            'role'         => $user['role'],
        ]);

        if ($user['role'] === 'admin') {
            return redirect()->to('/admin/dashboard')->with('success', 'Selamat datang, ' . $user['nama_lengkap'] . '.');
        }

        return redirect()->to('/katalog')->with('success', 'Login berhasil.');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/katalog');
        }

        return view('auth/register');
    }

    public function storeRegister()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => 'required|min_length[4]|max_length[50]|is_unique[users.username]',
            'no_hp'        => 'required|min_length[8]|max_length[20]',
            'password'     => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'username'     => trim((string) $this->request->getPost('username')),
            'no_hp'        => trim((string) $this->request->getPost('no_hp')),
            'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => 'pelanggan',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar.');
    }
}