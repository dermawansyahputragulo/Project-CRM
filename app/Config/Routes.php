<?php
use CodeIgniter\Router\RouteCollection;
/** @var RouteCollection $routes */

// CRM Warung Bakso Gangsar — ruang lingkup WBS/Jira.
// Fitur template e-commerce (keranjang, checkout pengiriman, COD/transfer,
// tier, ulasan) sengaja tidak diekspos sebagai route utama.
$routes->get('/', 'PelangganCrmController::index');
$routes->get('pelanggan', 'PelangganCrmController::index');
$routes->post('pelanggan/tukar-poin', 'PelangganCrmController::tukarPoin');
$routes->post('pelanggan/profil', 'PelangganCrmController::updateProfil');
$routes->post('pelanggan/ganti-password', 'PelangganCrmController::gantiPassword');
$routes->post('pelanggan/kritik-saran', 'PelangganCrmController::kirimKritik');
$routes->get('transaksi/(:num)/struk', 'PelangganCrmController::struk/$1');

$routes->get('dashboard', 'AdminWarungController::index');
$routes->group('admin', static function ($routes) {
    $routes->get('/', 'AdminWarungController::index');
    $routes->post('menu', 'AdminWarungController::simpanMenu');
    $routes->post('promo', 'AdminWarungController::simpanPromo');
    $routes->post('aturan', 'AdminWarungController::simpanAturan');
    $routes->post('transaksi', 'AdminWarungController::catatTransaksi');
    $routes->post('pelanggan/(:num)', 'AdminWarungController::simpanPelanggan/$1');
    $routes->post('pelanggan/(:num)/poin', 'AdminWarungController::sesuaikanPoin/$1');
    $routes->post('kritik-saran/(:num)', 'AdminWarungController::tanggapiKritik/$1');
    $routes->get('laporan', 'AdminWarungController::laporan');
});

// Auth: halaman pelanggan dan admin terpisah berdasarkan role.
$routes->get('login', 'Auth::login');
$routes->post('proses-login', 'Auth::prosesLogin');
$routes->get('logout', 'Auth::logout');
$routes->get('register', 'Auth::register');
$routes->post('proses-register', 'Auth::prosesRegister');
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('proses-forgot-password', 'Auth::prosesForgotPassword');
$routes->get('reset-password/(:hash)', 'Auth::resetPassword/$1');
$routes->post('proses-reset-password', 'Auth::prosesResetPassword');
