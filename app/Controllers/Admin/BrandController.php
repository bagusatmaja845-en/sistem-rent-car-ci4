<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BrandModel;

class BrandController extends BaseController
{
    public function index()
    {
        return view('admin/merek/index', ['brands' => (new BrandModel())->findAll()]);
    }

    public function store()
    {
        if (!$this->validate(['nama_merek' => 'required|min_length[2]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        (new BrandModel())->insert(['nama_merek' => $this->request->getPost('nama_merek')]);
        return redirect()->to('/admin/brands')->with('success', 'Merek berhasil ditambahkan.');
    }

    public function update($id)
    {
        (new BrandModel())->update($id, ['nama_merek' => $this->request->getPost('nama_merek')]);
        return redirect()->to('/admin/brands')->with('success', 'Merek berhasil diperbarui.');
    }

    public function delete($id)
    {
        (new BrandModel())->delete($id);
        return redirect()->to('/admin/brands')->with('success', 'Merek berhasil dihapus.');
    }
}
