<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\CarModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $bookingModel = new BookingModel();
        $db           = db_connect();

        $pendapatanBulanIni = $db->table('bookings')
            ->selectSum('total_biaya')
            ->whereIn('status', ['dikonfirmasi', 'selesai'])
            ->where("DATE_FORMAT(tgl_mulai, '%Y-%m')", date('Y-m'))
            ->get()->getRow()->total_biaya ?? 0;

        return view('admin/dashboard', [
            'pendapatan_bulan_ini' => $pendapatanBulanIni,
            'total_pemesanan'      => $bookingModel->countAllResults(),
            'mobil_tersedia'       => (new CarModel())->where('status', 'tersedia')->countAllResults(),
            'menunggu_verifikasi'  => $db->table('payments')->where('status_verifikasi', 'menunggu')->countAllResults(),
            'grafik_pendapatan'    => $bookingModel->getMonthlyRevenue(),
            'mobil_terlaris'       => $bookingModel->getTopCars(5),
        ]);
    }
}