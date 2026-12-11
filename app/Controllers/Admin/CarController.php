<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BrandModel;
use App\Models\CarModel;

class CarController extends BaseController
{
    public function index()
    {
        $keyword = $this->request->getGet('keyword');
        return view('admin/mobil/index', [
            'cars'    => (new CarModel())->getCarsWithBrand($keyword),
            'keyword' => $keyword,
        ]);
    }

    public function create()
    {
        return view('admin/mobil/create', ['brands' => (new BrandModel())->findAll()]);
    }

    public function store()
    {
        $rules = [
            'id_merek'   => 'required|integer',
            'plat_nomor' => 'required|is_unique[cars.plat_nomor]',
            'nama_mobil' => 'required',
            'harga_sewa' => 'required|numeric',
            'foto'       => 'uploaded[foto]|max_size[foto,2048]|is_image[foto]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $file     = $this->request->getFile('foto');
        $namaFoto = $file->getRandomName();
        $file->move('uploads/mobil', $namaFoto);

        (new CarModel())->insert([
            'id_merek'   => $this->request->getPost('id_merek'),
            'plat_nomor' => $this->request->getPost('plat_nomor'),
            'nama_mobil' => $this->request->getPost('nama_mobil'),
            'jenis'      => $this->request->getPost('jenis'),
            'tahun'      => $this->request->getPost('tahun'),
            'transmisi'  => $this->request->getPost('transmisi'),
            'kapasitas'  => $this->request->getPost('kapasitas'),
            'harga_sewa' => $this->request->getPost('harga_sewa'),
            'status'     => $this->request->getPost('status'),
            'foto'       => $namaFoto,
        ]);

        return redirect()->to('/admin/cars')->with('success', 'Data mobil berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin/mobil/edit', [
            'car'    => (new CarModel())->find($id),
            'brands' => (new BrandModel())->findAll(),
        ]);
    }

    public function update($id)
    {
        $carModel = new CarModel();
        $car      = $carModel->find($id);
        $namaFoto = $car['foto'];

        $file = $this->request->getFile('foto');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $namaFoto = $file->getRandomName();
            $file->move('uploads/mobil', $namaFoto);
        }

        $carModel->update($id, [
            'id_merek'   => $this->request->getPost('id_merek'),
            'plat_nomor' => $this->request->getPost('plat_nomor'),
            'nama_mobil' => $this->request->getPost('nama_mobil'),
            'jenis'      => $this->request->getPost('jenis'),
            'tahun'      => $this->request->getPost('tahun'),
            'transmisi'  => $this->request->getPost('transmisi'),
            'kapasitas'  => $this->request->getPost('kapasitas'),
            'harga_sewa' => $this->request->getPost('harga_sewa'),
            'status'     => $this->request->getPost('status'),
            'foto'       => $namaFoto,
        ]);

        return redirect()->to('/admin/cars')->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function delete($id)
    {
        (new CarModel())->delete($id);
        return redirect()->to('/admin/cars')->with('success', 'Data mobil berhasil dihapus.');
    }
}