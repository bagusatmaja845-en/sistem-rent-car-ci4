<?php

namespace App\Models;

use CodeIgniter\Model;

class PaymentModel extends Model
{
    protected $table         = 'payments';
    protected $primaryKey    = 'id_pembayaran';
    protected $allowedFields = [
        'id_booking', 'metode', 'jumlah',
        'bukti_transfer', 'status_verifikasi', 'tgl_bayar'
    ];
}