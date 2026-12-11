<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class User extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $data = [
            'users' => $this->userModel->orderBy('id_user', 'DESC')->findAll(),
        ];

        return view('admin/users/index', $data);
    }

    public function store()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => 'required|min_length[4]|max_length[50]|is_unique[users.username]',
            'no_hp'        => 'required|min_length[8]|max_length[20]',
            'password'     => 'required|min_length[6]',
            'role'         => 'required|in_list[admin,pelanggan]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->userModel->insert([
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'username'     => trim((string) $this->request->getPost('username')),
            'no_hp'        => trim((string) $this->request->getPost('no_hp')),
            'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => (string) $this->request->getPost('role'),
        ]);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function update($id)
    {
        $user = $this->userModel->find($id);
        if (! $user) {
            return redirect()->to('/admin/users')->with('errors', ['Pengguna tidak ditemukan.']);
        }

        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => "required|min_length[4]|max_length[50]|is_unique[users.username,id_user,{$id}]",
            'no_hp'        => 'required|min_length[8]|max_length[20]',
            'role'         => 'required|in_list[admin,pelanggan]',
        ];

        $password = (string) $this->request->getPost('password');
        if ($password !== '') {
            $rules['password'] = 'min_length[6]';
        }

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $payload = [
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'username'     => trim((string) $this->request->getPost('username')),
            'no_hp'        => trim((string) $this->request->getPost('no_hp')),
            'role'         => (string) $this->request->getPost('role'),
        ];

        if ($password !== '') {
            $payload['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->userModel->update($id, $payload);

        return redirect()->to('/admin/users')->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function delete($id)
    {
        if ((int) session()->get('id_user') === (int) $id) {
            return redirect()->to('/admin/users')->with('errors', ['Tidak dapat menghapus akun yang sedang digunakan.']);
        }

        $this->userModel->delete($id);

        return redirect()->to('/admin/users')->with('success', 'Pengguna berhasil dihapus.');
    }
}