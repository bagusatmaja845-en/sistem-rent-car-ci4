<?php

namespace App\Controllers;

use App\Models\BookingModel;
use App\Models\PaymentModel;

class PaymentController extends BaseController
{
    protected $bookingModel;
    protected $paymentModel;

    public function __construct()
    {
        $this->bookingModel = new BookingModel();
        $this->paymentModel = new PaymentModel();
    }

    public function create($idBooking)
    {
        $booking = $this->bookingModel->getBookingDetail($idBooking);

        if (!$booking || $booking['id_user'] != session()->get('id_user')) {
            return redirect()->to('/riwayat')->with('error', 'Data pemesanan tidak ditemukan.');
        }

        return view('pelanggan/form_bayar', [
            'title'   => 'Konfirmasi Pembayaran',
            'booking' => $booking,
        ]);
    }

    public function store()
    {
        $idBooking = $this->request->getPost('id_booking');
        $booking   = $this->bookingModel->find($idBooking);

        if (!$booking || $booking['id_user'] != session()->get('id_user')) {
            return redirect()->to('/riwayat')->with('error', 'Pemesanan tidak valid.');
        }

        $fileBukti = $this->request->getFile('bukti_transfer');
        if (!$fileBukti || !$fileBukti->isValid() || $fileBukti->hasMoved()) {
            return redirect()->back()->with('error', 'File bukti transfer wajib diunggah.');
        }

        $namaBukti = $fileBukti->getRandomName();
        $fileBukti->move(FCPATH . 'uploads/bukti_transfer', $namaBukti);

        $this->paymentModel->insert([
            'id_booking'        => $idBooking,
            'metode'            => $this->request->getPost('metode'),
            'jumlah'            => $booking['total_biaya'],
            'bukti_transfer'    => $namaBukti,
            'status_verifikasi' => 'menunggu',
            'tgl_bayar'         => date('Y-m-d H:i:s'),
        ]);

        $this->bookingModel->update($idBooking, [
            'status' => 'menunggu_verifikasi',
        ]);

        return redirect()->to('/riwayat')->with('success', 'Bukti pembayaran berhasil dikirim dan menunggu verifikasi admin.');
    }
}