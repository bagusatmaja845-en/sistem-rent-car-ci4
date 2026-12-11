<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\CarModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $carModel     = new CarModel();
        $bookingModel = new BookingModel();

        $totalPendapatan = $bookingModel->selectSum('total_biaya')
            ->whereIn('status', ['dikonfirmasi', 'selesai'])
            ->first()['total_biaya'] ?? 0;

        $data = [
            'title'               => 'Dashboard Admin - Cakra Buana Rental',
            'total_mobil'         => $carModel->countAllResults(),
            'mobil_tersedia'      => $carModel->where('status', 'tersedia')->countAllResults(),
            'total_pesanan'       => $bookingModel->countAllResults(),
            'menunggu_verifikasi' => $bookingModel->where('status', 'menunggu_verifikasi')->countAllResults(),
            'total_pendapatan'    => $totalPendapatan,
            'pesanan_terbaru'     => array_slice($bookingModel->getBookingsWithDetails(), 0, 5),
        ];

        return view('admin/dashboard', $data);
    }
}