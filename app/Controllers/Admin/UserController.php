<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;

class UserController extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        return view('admin/users/index', [
            'title' => 'Manajemen Data User',
            'users' => $this->userModel->orderBy('id_user', 'DESC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/users/create', [
            'title' => 'Tambah User Baru',
        ]);
    }

    public function store()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]',
            'username'     => 'required|min_length[3]|is_unique[users.username]',
            'no_hp'        => 'required',
            'password'     => 'required|min_length[5]',
            'role'         => 'required|in_list[admin,pelanggan]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->userModel->insert([
            'nama_lengkap' => $this->request->getPost('nama_lengkap'),
            'username'     => $this->request->getPost('username'),
            'no_hp'        => $this->request->getPost('no_hp'),
            'password'     => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => $this->request->getPost('role'),
        ]);

        return redirect()->to('/admin/users')->with('success', 'User baru berhasil ditambahkan.');
    }

    public function delete($id)
    {
        if ($id == session()->get('id_user')) {
            return redirect()->to('/admin/users')->with('error', 'Tidak dapat menghapus akun yang sedang dipakai login.');
        }

        $this->userModel->delete($id);
        return redirect()->to('/admin/users')->with('success', 'User berhasil dihapus.');
    }
}