<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->insertBatch([
            [
                'nama_lengkap' => 'Admin Cakra Buana',
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT),
                'no_hp'        => '081234567890',
                'role'         => 'admin',
            ],
            [
                'nama_lengkap' => 'Siti Aminah',
                'username'     => 'siti',
                'password'     => password_hash('pelanggan123', PASSWORD_DEFAULT),
                'no_hp'        => '081298765432',
                'role'         => 'pelanggan',
            ],
        ]);

        $this->db->table('brands')->insertBatch([
            ['nama_merek' => 'Toyota'],
            ['nama_merek' => 'Daihatsu'],
            ['nama_merek' => 'Honda'],
            ['nama_merek' => 'Mitsubishi'],
        ]);

        $this->db->table('cars')->insertBatch([
            [
                'id_merek'   => 1,
                'plat_nomor' => 'B 1234 CBA',
                'nama_mobil' => 'Toyota Avanza 1.3 G',
                'jenis'      => 'MPV',
                'tahun'      => 2023,
                'transmisi'  => 'Manual',
                'kapasitas'  => 7,
                'harga_sewa' => 350000,
                'foto'       => 'default.jpg',
                'status'     => 'tersedia',
            ],
            [
                'id_merek'   => 2,
                'plat_nomor' => 'B 5678 CKB',
                'nama_mobil' => 'Daihatsu Xenia 1.3 X',
                'jenis'      => 'MPV',
                'tahun'      => 2022,
                'transmisi'  => 'Matic',
                'kapasitas'  => 7,
                'harga_sewa' => 330000,
                'foto'       => 'default.jpg',
                'status'     => 'tersedia',
            ],
            [
                'id_merek'   => 3,
                'plat_nomor' => 'B 9012 CBN',
                'nama_mobil' => 'Honda Brio Satya',
                'jenis'      => 'City Car',
                'tahun'      => 2023,
                'transmisi'  => 'Matic',
                'kapasitas'  => 5,
                'harga_sewa' => 300000,
                'foto'       => 'default.jpg',
                'status'     => 'tersedia',
            ],
        ]);
    }
}