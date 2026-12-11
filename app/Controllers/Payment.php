<?php

namespace App\Controllers;

use App\Models\PaymentModel;
use CodeIgniter\Database\BaseConnection;

class Payment extends BaseController
{
    protected PaymentModel $paymentModel;
    protected BaseConnection $db;

    public function __construct()
    {
        $this->paymentModel = new PaymentModel();
        $this->db           = \Config\Database::connect();
    }

    /**
     * Pelanggan mengunggah bukti transfer untuk booking tertentu.
     */
    public function upload($idBooking)
    {
        $rules = [
            'metode'         => 'required|max_length[50]',
            'jumlah'         => 'required|numeric|greater_than[0]',
            'bukti_transfer' => [
                'rules'  => 'uploaded[bukti_transfer]|max_size[bukti_transfer,2048]|ext_in[bukti_transfer,jpg,jpeg,png,pdf]|mime_in[bukti_transfer,image/jpg,image/jpeg,image/png,application/pdf]',
                'errors' => [
                    'uploaded' => 'File bukti transfer wajib diunggah.',
                    'max_size' => 'Ukuran file bukti transfer maksimal 2MB.',
                    'ext_in'   => 'Format file harus JPG, JPEG, PNG, atau PDF.',
                    'mime_in'  => 'Tipe file bukti transfer tidak valid.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $idUser  = session()->get('id_user');
        $booking = $this->db->table('bookings')
            ->where('id_booking', $idBooking)
            ->where('id_user', $idUser)
            ->get()
            ->getRowArray();

        if (! $booking) {
            return redirect()->back()->with('errors', ['Data pemesanan tidak ditemukan.']);
        }

        $file = $this->request->getFile('bukti_transfer');
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return redirect()->back()->with('errors', ['Gagal memproses file bukti transfer.']);
        }

        $uploadPath = FCPATH . 'uploads/bukti_transfer';
        if (! is_dir($uploadPath)) {
            mkdir($uploadPath, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($uploadPath, $newName);

        $this->db->transStart();

        $this->paymentModel->insert([
            'id_booking'        => $idBooking,
            'metode'            => (string) $this->request->getPost('metode'),
            'jumlah'            => (int) $this->request->getPost('jumlah'),
            'bukti_transfer'    => $newName,
            'status_verifikasi' => 'menunggu',
            'tgl_bayar'         => date('Y-m-d H:i:s'),
        ]);

        $this->db->table('bookings')
            ->where('id_booking', $idBooking)
            ->update(['status' => 'menunggu_verifikasi']);

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('errors', ['Terjadi kesalahan saat menyimpan pembayaran.']);
        }

        return redirect()->back()->with('success', 'Bukti transfer berhasil dikirim dan menunggu verifikasi admin.');
    }

    /**
     * Admin memverifikasi pembayaran: aksi 'verify' (Lunas) atau 'reject' (Tolak).
     */
    public function verify($idPayment)
    {
        $aksi = (string) $this->request->getPost('aksi'); // 'verify' atau 'reject'

        $payment = $this->paymentModel->find($idPayment);
        if (! $payment) {
            return redirect()->back()->with('errors', ['Data pembayaran tidak ditemukan.']);
        }

        $this->db->transStart();

        if ($aksi === 'reject') {
            $this->paymentModel->update($idPayment, [
                'status_verifikasi' => 'ditolak',
            ]);

            $this->db->table('bookings')
                ->where('id_booking', $payment['id_booking'])
                ->update(['status' => 'belum_bayar']);

            $message = 'Pembayaran ditolak. Status pesanan dikembalikan ke belum bayar.';
        } else {
            $this->paymentModel->update($idPayment, [
                'status_verifikasi' => 'terverifikasi',
            ]);

            $this->db->table('bookings')
                ->where('id_booking', $payment['id_booking'])
                ->update(['status' => 'dikonfirmasi']);

            $message = 'Pembayaran berhasil diverifikasi (Lunas) dan pesanan dikonfirmasi.';
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            return redirect()->back()->with('errors', ['Gagal memperbarui status pembayaran.']);
        }

        return redirect()->back()->with('success', $message);
    }
}