<?php

namespace App\Models;

use CodeIgniter\Model;

class CarModel extends Model
{
    protected $table         = 'cars';
    protected $primaryKey    = 'id_mobil';
    protected $allowedFields = [
        'id_merek', 'plat_nomor', 'nama_mobil', 'jenis',
        'tahun', 'transmisi', 'kapasitas', 'harga_sewa', 'foto', 'status'
    ];

    public function getCarsWithBrand(?string $keyword = null, ?string $tglMulai = null, ?string $tglSelesai = null)
    {
        $builder = $this->select('cars.*, brands.nama_merek')
                        ->join('brands', 'brands.id_merek = cars.id_merek');

        if (!empty($keyword)) {
            $builder->groupStart()
                    ->like('cars.nama_mobil', $keyword)
                    ->orLike('brands.nama_merek', $keyword)
                    ->orLike('cars.jenis', $keyword)
                    ->groupEnd();
        }

        if (!empty($tglMulai) && !empty($tglSelesai)) {
            $subQuery = $this->db->table('bookings')
                ->select('id_mobil')
                ->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'dikonfirmasi'])
                ->where('tgl_mulai <=', $tglSelesai)
                ->where('tgl_selesai >=', $tglMulai)
                ->getCompiledSelect();

            $builder->where("cars.id_mobil NOT IN ($subQuery)", null, false);
        }

        return $builder->orderBy('cars.id_mobil', 'DESC')->findAll();
    }

    public function getCarDetail($id)
    {
        return $this->select('cars.*, brands.nama_merek')
                    ->join('brands', 'brands.id_merek = cars.id_merek')
                    ->where('cars.id_mobil', $id)
                    ->first();
    }
}