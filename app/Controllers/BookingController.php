<?php
namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\CarModel;
use DateTime;

class BookingController extends BaseController
{
    public function create($idMobil)
    {
        $car = (new CarModel())->find($idMobil);
        if (!$car) {
            return redirect()->to('/')->with('errors', ['Mobil tidak ditemukan.']);
        }
        return view('pelanggan/form_pesan', ['car' => $car]);
    }

    public function store()
    {
        $rules = [
            'id_mobil'      => 'required|integer',
            'tgl_mulai'     => 'required|valid_date',
            'tgl_selesai'   => 'required|valid_date',
            'jenis_jaminan' => 'required|min_length[2]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $idMobil    = (int) $this->request->getPost('id_mobil');
        $tglMulai   = $this->request->getPost('tgl_mulai');
        $tglSelesai = $this->request->getPost('tgl_selesai');

        if ($tglSelesai < $tglMulai) {
            return redirect()->back()->withInput()->with('errors', ['Tanggal kembali tidak boleh lebih awal dari tanggal ambil.']);
        }

        $bookingModel = new BookingModel();
        if ($bookingModel->isScheduleConflict($idMobil, $tglMulai, $tglSelesai)) {
            return redirect()->back()->withInput()->with('errors', ['Jadwal bentrok! Unit sudah dipesan pada tanggal tersebut.']);
        }

        $car        = (new CarModel())->find($idMobil);
        $lamaSewa   = max(1, (int) (new DateTime($tglMulai))->diff(new DateTime($tglSelesai))->days + 1);
        $totalBiaya = $lamaSewa * (float) $car['harga_sewa'];

        $bookingModel->insert([
            'id_user'       => session()->get('id_user'),
            'id_mobil'      => $idMobil,
            'kode_booking'  => 'CKB-' . date('md') . '-' . rand(10, 99),
            'tgl_mulai'     => $tglMulai,
            'tgl_selesai'   => $tglSelesai,
            'lama_sewa'     => $lamaSewa,
            'dengan_driver' => $this->request->getPost('dengan_driver') ? 1 : 0,
            'jenis_jaminan' => $this->request->getPost('jenis_jaminan'),
            'total_biaya'   => $totalBiaya,
            'status'        => 'belum_bayar',
        ]);

        return redirect()->to('/riwayat')->with('success', 'Pemesanan berhasil dibuat. Silakan unggah bukti transfer.');
    }

    public function riwayat()
    {
        return view('pelanggan/riwayat', [
            'bookings' => (new BookingModel())->getByUser((int) session()->get('id_user')),
        ]);
    }
}