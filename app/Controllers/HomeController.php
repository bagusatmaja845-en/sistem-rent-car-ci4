<?php

namespace App\Controllers;

use App\Models\CarModel;

class HomeController extends BaseController
{
    protected $carModel;

    public function __construct()
    {
        $this->carModel = new CarModel();
    }

    public function index()
    {
        return $this->katalog();
    }

    public function katalog()
    {
        $keyword    = $this->request->getGet('keyword');
        $tglMulai   = $this->request->getGet('tgl_mulai');
        $tglSelesai = $this->request->getGet('tgl_selesai');

        $data = [
            'title'       => 'Katalog Mobil - Cakra Buana Rental',
            'cars'        => $this->carModel->getCarsWithBrand($keyword, $tglMulai, $tglSelesai),
            'keyword'     => $keyword,
            'tgl_mulai'   => $tglMulai,
            'tgl_selesai' => $tglSelesai,
        ];

        return view('pelanggan/katalog', $data);
    }

    public function detail($id)
    {
        $car = $this->carModel->getCarDetail($id);
        if (!$car) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Mobil tidak ditemukan');
        }

        return view('pelanggan/detail_mobil', [
            'title' => $car['nama_mobil'] . ' - Cakra Buana Rental',
            'car'   => $car,
        ]);
    }

    public function syarat()
    {
        return view('pelanggan/syarat', [
            'title' => 'Syarat & Ketentuan Sewa - Cakra Buana Rental',
        ]);
    }
}