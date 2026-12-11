<?php

namespace App\Controllers;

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

    public function create($idMobil)
    {
        $car = $this->carModel->getCarDetail($idMobil);
        if (!$car) {
            return redirect()->to('/katalog')->with('error', 'Mobil tidak ditemukan.');
        }

        return view('pelanggan/form_pesan', [
            'title' => 'Form Pemesanan Sewa',
            'car'   => $car,
        ]);
    }

    public function store()
    {
        $idMobil      = $this->request->getPost('id_mobil');
        $tglMulai     = $this->request->getPost('tgl_mulai');
        $tglSelesai   = $this->request->getPost('tgl_selesai');
        $denganDriver = $this->request->getPost('dengan_driver') ? 1 : 0;
        $jenisJaminan = $this->request->getPost('jenis_jaminan');

        $car = $this->carModel->find($idMobil);
        if (!$car) {
            return redirect()->back()->with('error', 'Mobil tidak valid.');
        }

        $selisih  = (strtotime($tglSelesai) - strtotime($tglMulai)) / (60 * 60 * 24);
        $lamaSewa = max(1, (int) $selisih);

        $biayaDriverPerHari = $denganDriver ? 150000 : 0;
        $totalBiaya         = ($car['harga_sewa'] + $biayaDriverPerHari) * $lamaSewa;
        $kodeBooking        = 'CB-' . date('YmdHis') . rand(10, 99);

        $idBooking = $this->bookingModel->insert([
            'id_user'       => session()->get('id_user'),
            'id_mobil'      => $idMobil,
            'kode_booking'  => $kodeBooking,
            'tgl_mulai'     => $tglMulai,
            'tgl_selesai'   => $tglSelesai,
            'lama_sewa'     => $lamaSewa,
            'dengan_driver' => $denganDriver,
            'jenis_jaminan' => $jenisJaminan,
            'total_biaya'   => $totalBiaya,
            'status'        => 'belum_bayar',
        ]);

        return redirect()->to('/bayar/' . $idBooking)->with('success', 'Pemesanan berhasil dibuat. Silakan lanjutkan pembayaran.');
    }

    public function riwayat()
    {
        $idUser = session()->get('id_user');
        return view('pelanggan/riwayat', [
            'title'    => 'Riwayat Pemesanan Saya',
            'bookings' => $this->bookingModel->getBookingsWithDetails($idUser),
        ]);
    }
}