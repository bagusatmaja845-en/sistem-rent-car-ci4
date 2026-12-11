<?php
namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\BookingModel;

class BookingController extends BaseController
{
    public function index()
    {
        return view('admin/pemesanan/index', [
            'bookings' => (new BookingModel())->getAllWithDetails(),
        ]);
    }

    public function detail($id)
    {
        $booking = (new BookingModel())->getDetailWithUserAndCar((int) $id);
        $payment = db_connect()->table('payments')->where('id_booking', $id)->get()->getRowArray();

        return view('admin/pemesanan/detail', [
            'booking' => $booking,
            'payment' => $payment,
        ]);
    }

    public function complete($id)
    {
        (new BookingModel())->update($id, ['status' => 'selesai']);
        return redirect()->to('/admin/bookings')->with('success', 'Pesanan ditandai selesai.');
    }
}