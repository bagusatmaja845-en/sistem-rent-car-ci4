<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InitialSeeder extends Seeder
{
    public function run()
    {
        // 1. Akun Admin & Pelanggan
        $this->db->table('users')->insertBatch([
            [
                'nama_lengkap' => 'Admin Cakra Buana',
                'username'     => 'admin',
                'password'     => password_hash('admin123', PASSWORD_DEFAULT),
                'no_hp'        => '081234567890',
                'role'         => 'admin',
            ],
            [
                'nama_lengkap' => 'Budi Santoso',
                'username'     => 'budi',
                'password'     => password_hash('budi123', PASSWORD_DEFAULT),
                'no_hp'        => '085611223344',
                'role'         => 'pelanggan',
            ],
        ]);

        // 2. Merek Mobil
        $this->db->table('brands')->insertBatch([
            ['nama_merek' => 'Toyota'],
            ['nama_merek' => 'Daihatsu'],
            ['nama_merek' => 'Honda'],
            ['nama_merek' => 'Mitsubishi'],
        ]);

        // 3. Data Mobil Awal
        $this->db->table('cars')->insertBatch([
            [
                'id_merek'   => 1,
                'plat_nomor' => 'G 1234 AB',
                'nama_mobil' => 'Toyota Avanza 1.3 G',
                'jenis'      => 'MPV',
                'tahun'      => '2022',
                'transmisi'  => 'Manual',
                'kapasitas'  => 7,
                'harga_sewa' => 350000,
                'foto'       => 'avanza.jpg',
                'status'     => 'tersedia',
            ],
            [
                'id_merek'   => 2,
                'plat_nomor' => 'G 5678 CD',
                'nama_mobil' => 'Daihatsu Xenia 1.3 X',
                'jenis'      => 'MPV',
                'tahun'      => '2021',
                'transmisi'  => 'Matic',
                'kapasitas'  => 7,
                'harga_sewa' => 330000,
                'foto'       => 'xenia.jpg',
                'status'     => 'tersedia',
            ],
            [
                'id_merek'   => 3,
                'plat_nomor' => 'G 9012 EF',
                'nama_mobil' => 'Honda Brio Satya',
                'jenis'      => 'City Car',
                'tahun'      => '2023',
                'transmisi'  => 'Matic',
                'kapasitas'  => 5,
                'harga_sewa' => 300000,
                'foto'       => 'brio.jpg',
                'status'     => 'tersedia',
            ],
        ]);
    }
}