<?php

namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id_booking';
    protected $allowedFields = [
        'id_user', 'id_mobil', 'kode_booking', 'tgl_mulai',
        'tgl_selesai', 'lama_sewa', 'dengan_driver',
        'jenis_jaminan', 'total_biaya', 'status'
    ];

    public function getBookingsWithDetails(?int $idUser = null)
    {
        $builder = $this->select('bookings.*, users.nama_lengkap, users.no_hp, cars.nama_mobil, cars.plat_nomor, brands.nama_merek, payments.metode, payments.bukti_transfer, payments.status_verifikasi, payments.tgl_bayar')
                        ->join('users', 'users.id_user = bookings.id_user')
                        ->join('cars', 'cars.id_mobil = bookings.id_mobil')
                        ->join('brands', 'brands.id_merek = cars.id_merek')
                        ->join('payments', 'payments.id_booking = bookings.id_booking', 'left');

        if ($idUser !== null) {
            $builder->where('bookings.id_user', $idUser);
        }

        return $builder->orderBy('bookings.id_booking', 'DESC')->findAll();
    }

    public function getBookingDetail($idBooking)
    {
        return $this->select('bookings.*, users.nama_lengkap, users.no_hp, cars.nama_mobil, cars.plat_nomor, cars.harga_sewa, brands.nama_merek, payments.id_pembayaran, payments.metode, payments.jumlah, payments.bukti_transfer, payments.status_verifikasi, payments.tgl_bayar')
                    ->join('users', 'users.id_user = bookings.id_user')
                    ->join('cars', 'cars.id_mobil = bookings.id_mobil')
                    ->join('brands', 'brands.id_merek = cars.id_merek')
                    ->join('payments', 'payments.id_booking = bookings.id_booking', 'left')
                    ->where('bookings.id_booking', $idBooking)
                    ->first();
    }
}