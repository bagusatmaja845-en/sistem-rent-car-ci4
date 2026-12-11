<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Halaman publik / katalog & autentikasi
$routes->get('/', 'Home::index');
$routes->get('katalog', 'Home::index'); // atau method katalog sesuai controller Home/Booking
$routes->get('login', 'Auth::login');
$routes->post('login', 'Auth::attemptLogin');
$routes->get('register', 'Auth::register');
$routes->post('register', 'Auth::store');
$routes->post('logout', 'Auth::logout');
$routes->get('logout', 'Auth::logout');

// Rute pelanggan (memerlukan login)
$routes->group('', ['filter' => 'auth'], static function ($routes) {
    $routes->get('pesan/(:num)', 'Booking::create/$1');
    $routes->post('pesan/store', 'Booking::store');
    $routes->get('riwayat', 'Booking::history');
    $routes->post('bayar/(:num)', 'Payment::upload/$1');
});

// Rute admin (memerlukan login & role admin)
$routes->group('admin', ['filter' => ['auth', 'role:admin']], static function ($routes) {
    $routes->get('dashboard', 'Admin\Dashboard::index');

    // Manajemen Mobil (Cars)
    $routes->get('cars', 'Admin\Car::index');
    $routes->get('cars/create', 'Admin\Car::create');
    $routes->post('cars/store', 'Admin\Car::store');
    $routes->get('cars/edit/(:num)', 'Admin\Car::edit/$1');
    $routes->post('cars/update/(:num)', 'Admin\Car::update/$1');
    $routes->post('cars/delete/(:num)', 'Admin\Car::delete/$1');

    // Manajemen Merek (Brands)
    $routes->get('brands', 'Admin\Brand::index');
    $routes->post('brands/store', 'Admin\Brand::store');
    $routes->post('brands/delete/(:num)', 'Admin\Brand::delete/$1');

    // Manajemen Pemesanan & Verifikasi Pembayaran
    $routes->get('bookings', 'Admin\Booking::index');
    $routes->get('bookings/detail/(:num)', 'Admin\Booking::detail/$1');
    $routes->post('bookings/complete/(:num)', 'Admin\Booking::complete/$1');
    $routes->post('payments/verify/(:num)', 'Admin\Payment::verify/$1');

    // Manajemen Users
    $routes->get('users', 'Admin\User::index');
    $routes->get('users/create', 'Admin\User::create');
    $routes->post('users/store', 'Admin\User::store');
    $routes->get('users/edit/(:num)', 'Admin\User::edit/$1');
    $routes->post('users/update/(:num)', 'Admin\User::update/$1');
    $routes->post('users/delete/(:num)', 'Admin\User::delete/$1');
});