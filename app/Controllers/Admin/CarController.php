<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BrandModel;
use App\Models\CarModel;

class CarController extends BaseController
{
    protected $carModel;
    protected $brandModel;

    public function __construct()
    {
        $this->carModel   = new CarModel();
        $this->brandModel = new BrandModel();
    }

    public function index()
    {
        return view('admin/mobil/index', [
            'title' => 'Manajemen Data Mobil',
            'cars'  => $this->carModel->getCarsWithBrand(),
        ]);
    }

    public function create()
    {
        return view('admin/mobil/create', [
            'title'  => 'Tambah Data Mobil',
            'brands' => $this->brandModel->findAll(),
        ]);
    }

    public function store()
    {
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = null;

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/mobil', $namaFoto);
        }

        $this->carModel->insert([
            'id_merek'   => $this->request->getPost('id_merek'),
            'plat_nomor' => $this->request->getPost('plat_nomor'),
            'nama_mobil' => $this->request->getPost('nama_mobil'),
            'jenis'      => $this->request->getPost('jenis'),
            'tahun'      => $this->request->getPost('tahun'),
            'transmisi'  => $this->request->getPost('transmisi'),
            'kapasitas'  => $this->request->getPost('kapasitas'),
            'harga_sewa' => $this->request->getPost('harga_sewa'),
            'foto'       => $namaFoto,
            'status'     => $this->request->getPost('status') ?? 'tersedia',
        ]);

        return redirect()->to('/admin/mobil')->with('success', 'Data mobil berhasil ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin/mobil/edit', [
            'title'  => 'Edit Data Mobil',
            'car'    => $this->carModel->find($id),
            'brands' => $this->brandModel->findAll(),
        ]);
    }

    public function update($id)
    {
        $carLama  = $this->carModel->find($id);
        $fileFoto = $this->request->getFile('foto');
        $namaFoto = $carLama['foto'];

        if ($fileFoto && $fileFoto->isValid() && !$fileFoto->hasMoved()) {
            $namaFoto = $fileFoto->getRandomName();
            $fileFoto->move(FCPATH . 'uploads/mobil', $namaFoto);
            if (!empty($carLama['foto']) && file_exists(FCPATH . 'uploads/mobil/' . $carLama['foto'])) {
                unlink(FCPATH . 'uploads/mobil/' . $carLama['foto']);
            }
        }

        $this->carModel->update($id, [
            'id_merek'   => $this->request->getPost('id_merek'),
            'plat_nomor' => $this->request->getPost('plat_nomor'),
            'nama_mobil' => $this->request->getPost('nama_mobil'),
            'jenis'      => $this->request->getPost('jenis'),
            'tahun'      => $this->request->getPost('tahun'),
            'transmisi'  => $this->request->getPost('transmisi'),
            'kapasitas'  => $this->request->getPost('kapasitas'),
            'harga_sewa' => $this->request->getPost('harga_sewa'),
            'foto'       => $namaFoto,
            'status'     => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/mobil')->with('success', 'Data mobil berhasil diperbarui.');
    }

    public function delete($id)
    {
        $car = $this->carModel->find($id);
        if ($car && !empty($car['foto']) && file_exists(FCPATH . 'uploads/mobil/' . $car['foto'])) {
            unlink(FCPATH . 'uploads/mobil/' . $car['foto']);
        }
        $this->carModel->delete($id);

        return redirect()->to('/admin/mobil')->with('success', 'Data mobil berhasil dihapus.');
    }
}