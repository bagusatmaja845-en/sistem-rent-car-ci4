<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --------------------------------------------------------------------
// 1. RUTE PUBLIK (Bisa diakses tanpa login)
// --------------------------------------------------------------------
$routes->get('/', 'HomeController::index');
$routes->get('/katalog', 'HomeController::katalog');
$routes->get('/mobil/(:num)', 'HomeController::detail/$1');
$routes->get('/syarat', 'HomeController::syarat');

// --------------------------------------------------------------------
// 2. RUTE AUTENTIKASI (Dikerjakan Zaki - feat/auth-payment)
// --------------------------------------------------------------------
$routes->get('/login', 'AuthController::login');
$routes->post('/login', 'AuthController::attemptLogin');
$routes->get('/register', 'AuthController::register');
$routes->post('/register', 'AuthController::attemptRegister');
$routes->get('/logout', 'AuthController::logout');

// --------------------------------------------------------------------
// 3. RUTE PELANGGAN (Wajib Login & Role Pelanggan)
// --------------------------------------------------------------------
$routes->group('', ['filter' => ['auth', 'role:pelanggan']], static function ($routes) {
    // Pemesanan (Dikerjakan Arja)
    $routes->get('pesan/(:num)', 'BookingController::create/$1');
    $routes->post('pesan/simpan', 'BookingController::store');
    $routes->get('riwayat', 'BookingController::riwayat');

    // Pembayaran (Dikerjakan Zaki)
    $routes->get('bayar/(:num)', 'PaymentController::create/$1');
    $routes->post('bayar/simpan', 'PaymentController::store');
});

// --------------------------------------------------------------------
// 4. RUTE ADMIN (Wajib Login & Role Admin)
// --------------------------------------------------------------------
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    // Dashboard (Dikerjakan Arja)
    $routes->get('dashboard', 'Admin\DashboardController::index');

    // Manajemen Merek (Dikerjakan Arja)
    $routes->get('merek', 'Admin\BrandController::index');
    $routes->post('merek/simpan', 'Admin\BrandController::store');
    $routes->post('merek/hapus/(:num)', 'Admin\BrandController::delete/$1');

    // Manajemen Mobil (Dikerjakan Arja)
    $routes->get('mobil', 'Admin\CarController::index');
    $routes->get('mobil/tambah', 'Admin\CarController::create');
    $routes->post('mobil/simpan', 'Admin\CarController::store');
    $routes->get('mobil/edit/(:num)', 'Admin\CarController::edit/$1');
    $routes->post('mobil/update/(:num)', 'Admin\CarController::update/$1');
    $routes->post('mobil/hapus/(:num)', 'Admin\CarController::delete/$1');

    // Manajemen Pemesanan & Verifikasi (Dikerjakan Arja)
    $routes->get('pemesanan', 'Admin\BookingController::index');
    $routes->get('pemesanan/detail/(:num)', 'Admin\BookingController::detail/$1');
    $routes->post('pemesanan/verifikasi/(:num)', 'Admin\BookingController::verifikasi/$1');
    $routes->post('pemesanan/selesai/(:num)', 'Admin\BookingController::selesai/$1');

    // Manajemen User (Dikerjakan Zaki)
    $routes->get('users', 'Admin\UserController::index');
    $routes->get('users/tambah', 'Admin\UserController::create');
    $routes->post('users/simpan', 'Admin\UserController::store');
    $routes->post('users/hapus/(:num)', 'Admin\UserController::delete/$1');
});