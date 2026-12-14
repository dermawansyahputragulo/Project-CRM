<?php

use CodeIgniter\Router\RouteCollection;

/** @var RouteCollection $routes */
// Halaman Utama & Katalog Publik Pelanggan
$routes->get('/', 'StoreController::index');
$routes->get('produk-detail/(:num)', 'StoreController::detail/$1');

// Keranjang Belanja (Session + AJAX JSON)
$routes->get('keranjang/data', 'KeranjangController::data');
$routes->post('keranjang/tambah', 'KeranjangController::tambah');
$routes->post('keranjang/ubah', 'KeranjangController::ubah');
$routes->post('keranjang/hapus', 'KeranjangController::hapus');

// Checkout & Kupon
$routes->get('checkout', 'CheckoutController::index');
$routes->post('checkout/cek-kupon', 'CheckoutController::cekKupon');
$routes->post('proses-checkout', 'CheckoutController::proses');

// Halaman Member: Daftar Pesanan & CRM
$routes->get('pesanan', 'PesananController::index');
$routes->get('pesanan/(:num)', 'PesananController::detail/$1');
$routes->post('pesanan/upload-bukti/(:num)', 'PesananController::uploadBukti/$1');
$routes->post('pesanan/selesai/(:num)', 'PesananController::tandaiSelesai/$1');
$routes->post('pesanan/ulasan/(:num)', 'PesananController::kirimUlasan/$1');
$routes->get('member-profil', 'PesananController::profil');
$routes->post('member-profil/update', 'PesananController::updateProfil');

// Area Admin Panel (Spark Admin)
$routes->get('dashboard', 'Dashboard::index');
$routes->get('profile', 'Profile::index');
$routes->get('about', 'About::index');
$routes->get('contact', 'Contact::index');

$routes->get('produk', 'ProdukController::index');
$routes->get('tambah-produk', 'ProdukController::add');
$routes->post('proses-tambah-produk', 'ProdukController::prosesAdd');

$routes->get('ubah-produk/(:num)', 'ProdukController::update/$1');
$routes->post('proses-ubah-produk/(:num)', 'ProdukController::prosesUpdate/$1');

$routes->get('hapus-produk/(:num)', 'ProdukController::delete/$1');
$routes->get('upload-produk/(:num)', 'ProdukController::upload/$1');
$routes->post('proses-upload-produk/(:num)', 'ProdukController::prosesUploadProduk/$1');
$routes->post('produk/inline-update/(:num)', 'ProdukController::inlineUpdate/$1');
$routes->post('produk/bulk-action', 'ProdukController::bulkAction');

// Admin CRM Routes
$routes->group('admin', static function ($routes) {
    $routes->get('pesanan', 'AdminCrmController::pesanan');
    $routes->get('pesanan/(:num)', 'AdminCrmController::detailPesanan/$1');
    $routes->post('pesanan/status/(:num)', 'AdminCrmController::updateStatusPesanan/$1');
    $routes->post('pesanan/inline-update/(:num)', 'AdminCrmController::inlineUpdatePesanan/$1');
    $routes->post('pesanan/bulk-action', 'AdminCrmController::bulkPesanan');
    $routes->get('pelanggan', 'AdminCrmController::pelanggan');
    $routes->get('kupon', 'AdminCrmController::kupon');
    $routes->post('kupon/simpan', 'AdminCrmController::simpanKupon');
    $routes->get('kupon/hapus/(:num)', 'AdminCrmController::hapusKupon/$1');
    $routes->get('interaksi', 'AdminCrmController::interaksi');
    $routes->post('interaksi/balas/(:num)', 'AdminCrmController::balasInteraksi/$1');
});

// Auth Routes
$routes->get('login', 'Auth::login');
$routes->post('proses-login', 'Auth::prosesLogin');
$routes->get('logout', 'Auth::logout');

// Register Routes
$routes->get('register', 'Auth::register');
$routes->post('proses-register', 'Auth::prosesRegister');

// Forgot & Reset Password Routes
$routes->get('forgot-password', 'Auth::forgotPassword');
$routes->post('proses-forgot-password', 'Auth::prosesForgotPassword');
$routes->get('reset-password/(:hash)', 'Auth::resetPassword/$1');
$routes->post('proses-reset-password', 'Auth::prosesResetPassword');
