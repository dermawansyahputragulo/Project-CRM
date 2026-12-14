# CodeIgniter 4 Application Starter

## What is CodeIgniter?

CodeIgniter is a PHP full-stack web framework that is light, fast, flexible and secure.
More information can be found at the [official site](https://codeigniter.com).

This repository holds a composer-installable app starter.
It has been built from the
[development repository](https://github.com/codeigniter4/CodeIgniter4).

More information about the plans for version 4 can be found in [CodeIgniter 4](https://forum.codeigniter.com/forumdisplay.php?fid=28) on the forums.

You can read the [user guide](https://codeigniter.com/user_guide/)
corresponding to the latest version of the framework.

## Installation & updates

`composer create-project codeigniter4/appstarter` then `composer update` whenever
there is a new release of the framework.

When updating, check the release notes to see if there are any changes you might need to apply
to your `app` folder. The affected files can be copied or merged from
`vendor/codeigniter4/framework/app`.

## Setup

Copy `env` to `.env` and tailor for your app, specifically the baseURL
and any database settings.

## Important Change with index.php

`index.php` is no longer in the root of the project! It has been moved inside the *public* folder,
for better security and separation of components.

This means that you should configure your web server to "point" to your project's *public* folder, and
not to the project root. A better practice would be to configure a virtual host to point there. A poor practice would be to point your web server to the project root and expect to enter *public/...*, as the rest of your logic and the
framework are exposed.

**Please** read the user guide for a better explanation of how CI4 works!

## Repository Management

We use GitHub issues, in our main repository, to track **BUGS** and to track approved **DEVELOPMENT** work packages.
We use our [forum](http://forum.codeigniter.com) to provide SUPPORT and to discuss
FEATURE REQUESTS.

This repository is a "distribution" one, built by our release preparation script.
Problems with it can be raised on our forum, or as issues in the main repository.

## Server Requirements

PHP version 8.2 or higher is required, with the following extensions installed:

- [intl](http://php.net/manual/en/intl.requirements.php)
- [mbstring](http://php.net/manual/en/mbstring.installation.php)

> [!WARNING]
> - The end of life date for PHP 7.4 was November 28, 2022.
> - The end of life date for PHP 8.0 was November 26, 2023.
> - The end of life date for PHP 8.1 was December 31, 2025.
> - If you are still using below PHP 8.2, you should upgrade immediately.
> - The end of life date for PHP 8.2 will be December 31, 2026.

Additionally, make sure that the following extensions are enabled in your PHP:

- json (enabled by default - don't turn it off)
- [mysqlnd](http://php.net/manual/en/mysqlnd.install.php) if you plan to use MySQL
- [libcurl](http://php.net/manual/en/curl.requirements.php) if you plan to use the HTTP\CURLRequest library

## CRM Warung Bakso Gangsar (Programming WBS 3)

Aplikasi ini dibangun dengan **CodeIgniter 4** dan PHP 8.2+ untuk proyek MPSI
CRM Warung Bakso Gangsar. Ruang lingkup mengikuti WBS/Jira:

- Pelanggan melihat menu dan harga, promo aktif, diskon hari ini, saldo point,
  voucher (syarat, masa berlaku, status), profil, dan riwayat pembelian.
- Admin mengelola menu/harga, promosi dan diskon harian, data pelanggan,
  aturan point/voucher, mencatat transaksi di warung, dan melihat laporan
  penjualan, pelanggan, point, serta penggunaan voucher.
- Aturan contoh awal: transaksi Rp10.000 memperoleh 1 point; 100 point ditukar
  menjadi voucher Rp10.000 (min. belanja Rp30.000, berlaku 30 hari).
- Keranjang, checkout pengiriman, COD/ongkir/transfer, tier member, dan ulasan
  produk dari template lama tidak diekspos sebagai alur utama.

Setup lokal contoh (SQLite):

```bash
composer install
cp env .env   # sesuaikan database.default.* ; jangan commit .env
php spark migrate
php spark db:seed UserSeeder
php spark db:seed WarungBaksoSeeder
php spark serve
```

Untuk MySQL/XAMPP, arahkan `database.default.*` pada `.env` ke database MySQL
lalu jalankan migration dan seeder yang sama.
