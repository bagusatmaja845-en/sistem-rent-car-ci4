<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAllTables extends Migration
{
    public function up()
    {
        $attributes = ['ENGINE' => 'InnoDB'];

        // 1. Tabel users
        $this->forge->addField([
            'id_user'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_lengkap' => ['type' => 'VARCHAR', 'constraint' => 100],
            'username'     => ['type' => 'VARCHAR', 'constraint' => 50, 'unique' => true],
            'password'     => ['type' => 'VARCHAR', 'constraint' => 255],
            'no_hp'        => ['type' => 'VARCHAR', 'constraint' => 20],
            'role'         => ['type' => 'ENUM', 'constraint' => ['admin', 'pelanggan'], 'default' => 'pelanggan'],
        ]);
        $this->forge->addKey('id_user', true);
        $this->forge->createTable('users', true, $attributes);

        // 2. Tabel brands
        $this->forge->addField([
            'id_merek'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'nama_merek' => ['type' => 'VARCHAR', 'constraint' => 50],
        ]);
        $this->forge->addKey('id_merek', true);
        $this->forge->createTable('brands', true, $attributes);

        // 3. Tabel cars
        $this->forge->addField([
            'id_mobil'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_merek'   => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'plat_nomor' => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'nama_mobil' => ['type' => 'VARCHAR', 'constraint' => 100],
            'jenis'      => ['type' => 'VARCHAR', 'constraint' => 50],
            'tahun'      => ['type' => 'YEAR'],
            'transmisi'  => ['type' => 'ENUM', 'constraint' => ['Manual', 'Matic']],
            'kapasitas'  => ['type' => 'INT', 'constraint' => 2],
            'harga_sewa' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'foto'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'status'     => ['type' => 'ENUM', 'constraint' => ['tersedia', 'disewa', 'perawatan'], 'default' => 'tersedia'],
        ]);
        $this->forge->addKey('id_mobil', true);
        $this->forge->addForeignKey('id_merek', 'brands', 'id_merek', 'CASCADE', 'CASCADE');
        $this->forge->createTable('cars', true, $attributes);

        // 4. Tabel bookings
        $this->forge->addField([
            'id_booking'    => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_user'       => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'id_mobil'      => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'kode_booking'  => ['type' => 'VARCHAR', 'constraint' => 20, 'unique' => true],
            'tgl_mulai'     => ['type' => 'DATE'],
            'tgl_selesai'   => ['type' => 'DATE'],
            'lama_sewa'     => ['type' => 'INT', 'constraint' => 5],
            'dengan_driver' => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'jenis_jaminan' => ['type' => 'VARCHAR', 'constraint' => 100],
            'total_biaya'   => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'status'        => ['type' => 'ENUM', 'constraint' => ['belum_bayar', 'menunggu_verifikasi', 'dikonfirmasi', 'selesai', 'dibatalkan'], 'default' => 'belum_bayar'],
        ]);
        $this->forge->addKey('id_booking', true);
        $this->forge->addForeignKey('id_user', 'users', 'id_user', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('id_mobil', 'cars', 'id_mobil', 'CASCADE', 'CASCADE');
        $this->forge->createTable('bookings', true, $attributes);

        // 5. Tabel payments
        $this->forge->addField([
            'id_pembayaran'     => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true, 'auto_increment' => true],
            'id_booking'        => ['type' => 'INT', 'constraint' => 11, 'unsigned' => true],
            'metode'            => ['type' => 'VARCHAR', 'constraint' => 50],
            'jumlah'            => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'bukti_transfer'    => ['type' => 'VARCHAR', 'constraint' => 255],
            'status_verifikasi' => ['type' => 'ENUM', 'constraint' => ['menunggu', 'terverifikasi', 'ditolak'], 'default' => 'menunggu'],
            'tgl_bayar'         => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id_pembayaran', true);
        $this->forge->addForeignKey('id_booking', 'bookings', 'id_booking', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments', true, $attributes);
    }

    public function down()
    {
        $this->forge->dropTable('payments', true);
        $this->forge->dropTable('bookings', true);
        $this->forge->dropTable('cars', true);
        $this->forge->dropTable('brands', true);
        $this->forge->dropTable('users', true);
    }
}