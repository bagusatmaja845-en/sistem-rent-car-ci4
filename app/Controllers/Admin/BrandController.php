<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BrandModel;

class BrandController extends BaseController
{
    protected $brandModel;

    public function __construct()
    {
        $this->brandModel = new BrandModel();
    }

    public function index()
    {
        return view('admin/merek/index', [
            'title'  => 'Manajemen Merek Mobil',
            'brands' => $this->brandModel->findAll(),
        ]);
    }

    public function store()
    {
        $nama = $this->request->getPost('nama_merek');
        if (!empty($nama)) {
            $this->brandModel->insert(['nama_merek' => $nama]);
        }
        return redirect()->to('/admin/merek')->with('success', 'Merek berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $this->brandModel->delete($id);
        return redirect()->to('/admin/merek')->with('success', 'Merek berhasil dihapus.');
    }
}