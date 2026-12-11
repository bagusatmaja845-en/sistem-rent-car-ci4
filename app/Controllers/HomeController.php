<?php
namespace App\Controllers;

use App\Models\CarModel;

class HomeController extends BaseController
{
    public function index()
    {
        $carModel   = new CarModel();
        $tglMulai   = $this->request->getGet('tgl_mulai');
        $tglSelesai = $this->request->getGet('tgl_selesai');
        $keyword    = $this->request->getGet('keyword');

        return view('pelanggan/katalog', [
            'cars'        => $carModel->getAvailableCars($tglMulai, $tglSelesai, $keyword),
            'tgl_mulai'   => $tglMulai,
            'tgl_selesai' => $tglSelesai,
            'keyword'     => $keyword,
        ]);
    }
}