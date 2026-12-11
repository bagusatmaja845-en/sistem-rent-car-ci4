<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;
use App\Models\CarModel;

class BookingController extends BaseController
{
    protected $bookingModel;
    protected $carModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->carModel     = new CarModel();
    }

    public function index()
    {
        return view('admin/pemesanan/index', [
            'title'    => 'Manajemen Pemesanan & Verifikasi',
            'bookings' => $this->bookingModel->getBookingsWithDetails(),
        ]);
    }

    public function detail($id)
    {
        return view('admin/pemesanan/detail', [
            'title'   => 'Detail Pemesanan',
            'booking' => $this->bookingModel->getBookingDetail($id),
        ]);
    }

    public function verifikasi($id)
    {
        $aksi    = $this->request->getPost('aksi'); // 'terima' atau 'tolak'
        $booking = $this->bookingModel->find($id);
        $db      = \Config\Database::connect();

        if ($aksi === 'terima') {
            $this->bookingModel->update($id, ['status' => 'dikonfirmasi']);
            $db->table('payments')->where('id_booking', $id)->update(['status_verifikasi' => 'terverifikasi']);
            $this->carModel->update($booking['id_mobil'], ['status' => 'disewa']);
        } else {
            $this->bookingModel->update($id, ['status' => 'dibatalkan']);
            $db->table('payments')->where('id_booking', $id)->update(['status_verifikasi' => 'ditolak']);
        }

        return redirect()->to('/admin/pemesanan')->with('success', 'Status pemesanan berhasil diperbarui.');
    }

    public function selesai($id)
    {
        $booking = $this->bookingModel->find($id);
        $this->bookingModel->update($id, ['status' => 'selesai']);
        $this->carModel->update($booking['id_mobil'], ['status' => 'tersedia']);

        return redirect()->to('/admin/pemesanan')->with('success', 'Penyewaan ditandai selesai dan mobil kembali tersedia.');
    }
}