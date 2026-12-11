<?php
namespace App\Models;

use CodeIgniter\Model;

class BookingModel extends Model
{
    protected $table         = 'bookings';
    protected $primaryKey    = 'id_booking';
    protected $allowedFields = [
        'id_user', 'id_mobil', 'kode_booking', 'tgl_mulai', 'tgl_selesai',
        'lama_sewa', 'dengan_driver', 'jenis_jaminan', 'total_biaya', 'status'
    ];

    public function isScheduleConflict(int $idMobil, string $tglMulai, string $tglSelesai): bool
    {
        return $this->where('id_mobil', $idMobil)
                    ->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'dikonfirmasi'])
                    ->where('tgl_mulai <=', $tglSelesai)
                    ->where('tgl_selesai >=', $tglMulai)
                    ->countAllResults() > 0;
    }

    public function getByUser(int $idUser): array
    {
        return $this->select('bookings.*, cars.nama_mobil, cars.plat_nomor')
                    ->join('cars', 'cars.id_mobil = bookings.id_mobil')
                    ->where('bookings.id_user', $idUser)
                    ->orderBy('bookings.id_booking', 'DESC')
                    ->findAll();
    }

    public function getAllWithDetails(): array
    {
        return $this->select('bookings.*, users.nama_lengkap, cars.nama_mobil, payments.status_verifikasi')
                    ->join('users', 'users.id_user = bookings.id_user')
                    ->join('cars', 'cars.id_mobil = bookings.id_mobil')
                    ->join('payments', 'payments.id_booking = bookings.id_booking', 'left')
                    ->orderBy('bookings.id_booking', 'DESC')
                    ->findAll();
    }

    public function getDetailWithUserAndCar(int $idBooking): ?array
    {
        return $this->select('bookings.*, users.nama_lengkap, users.no_hp, cars.nama_mobil, cars.plat_nomor')
                    ->join('users', 'users.id_user = bookings.id_user')
                    ->join('cars', 'cars.id_mobil = bookings.id_mobil')
                    ->where('bookings.id_booking', $idBooking)
                    ->first();
    }

    public function getMonthlyRevenue(): array
    {
        return $this->db->table('bookings')
            ->select("DATE_FORMAT(tgl_mulai, '%Y-%m') AS bulan, SUM(total_biaya) AS pendapatan")
            ->whereIn('status', ['dikonfirmasi', 'selesai'])
            ->groupBy("DATE_FORMAT(tgl_mulai, '%Y-%m')")
            ->orderBy('bulan', 'ASC')
            ->get()->getResultArray();
    }

    public function getTopCars(int $limit = 5): array
    {
        return $this->db->table('bookings')
            ->select('cars.nama_mobil, COUNT(bookings.id_booking) AS total_sewa')
            ->join('cars', 'cars.id_mobil = bookings.id_mobil')
            ->whereIn('bookings.status', ['dikonfirmasi', 'selesai'])
            ->groupBy('bookings.id_mobil')
            ->orderBy('total_sewa', 'DESC')
            ->limit($limit)
            ->get()->getResultArray();
    }
}