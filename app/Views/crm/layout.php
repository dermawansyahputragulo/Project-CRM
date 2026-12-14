<?php
$uri = trim(service('uri')->getPath(), '/');
$isAdmin = $uri === 'admin' || str_starts_with($uri, 'admin/') || $uri === 'dashboard';
$isReport = str_contains($uri, 'laporan');
$role = session()->get('role');
$logged = (bool) session()->get('logged_in');
$point = isset($user['poin']) ? (int) $user['poin'] : null;
?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="description" content="CRM Warung Bakso Gangsar: menu, promo, diskon harian, point, voucher, transaksi, dan laporan.">
<title><?= esc($title ?? 'Warung Bakso Gangsar') ?></title>
<link rel="stylesheet" href="<?= base_url('assets/css/crm-gangsar.css') ?>">
</head>
<body>
<a class="skip-link" href="#konten">Lewati ke konten</a>
<?php if ($isAdmin): ?>
<div class="admin-shell">
  <aside class="admin-sidebar" id="adminSidebar" aria-label="Navigasi admin">
    <a class="brand" href="<?= site_url('admin') ?>"><span class="brand-mark" aria-hidden="true">BG</span><span><strong>Bakso Gangsar</strong><small>Panel Admin CRM</small></span></a>
    <nav class="admin-nav">
      <h2>UTAMA</h2>
      <a href="<?= site_url('admin#dashboard') ?>" data-nav="dashboard">Dashboard</a>
      <h2>KELOLA</h2>
      <a href="<?= site_url('admin#menu') ?>" data-nav="menu">Menu &amp; Harga</a>
      <a href="<?= site_url('admin#promo') ?>" data-nav="promo">Promosi &amp; Diskon</a>
      <a href="<?= site_url('admin#pelanggan') ?>" data-nav="pelanggan">Data Pelanggan</a>
      <a href="<?= site_url('admin#transaksi') ?>" data-nav="transaksi">Transaksi</a>
      <h2>LOYALITAS</h2>
      <a href="<?= site_url('admin#aturan') ?>" data-nav="aturan">Aturan Point</a>
      <a href="<?= site_url('admin#voucher') ?>" data-nav="voucher">Voucher</a>
      <a href="<?= site_url('admin#kritik') ?>" data-nav="kritik">Kritik &amp; Saran</a>
      <h2>LAPORAN</h2>
      <a href="<?= site_url('admin/laporan#penjualan') ?>" data-nav="penjualan" class="<?= $isReport ? 'active' : '' ?>">Laporan Penjualan</a>
      <a href="<?= site_url('admin/laporan#pelanggan') ?>" data-nav="laporan-pelanggan">Laporan Pelanggan</a>
      <a href="<?= site_url('admin/laporan#point-voucher') ?>" data-nav="point-voucher">Point &amp; Voucher</a>
    </nav>
    <div class="admin-user"><strong><?= esc(session()->get('nama') ?: 'Admin Warung') ?></strong><span>Hak akses admin</span><a href="<?= site_url('logout') ?>">Keluar</a></div>
  </aside>
  <main class="admin-main" id="konten">
    <div class="admin-topbar"><a class="brand" href="<?= site_url('admin') ?>"><span class="brand-mark">BG</span><span><strong>Bakso Gangsar</strong><small>Panel Admin CRM</small></span></a><button class="nav-toggle" type="button" aria-controls="adminSidebar" aria-expanded="false" data-sidebar-toggle>Menu</button></div>
<?php else: ?>
<header class="customer-header">
  <div class="customer-header-inner">
    <a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark" aria-hidden="true">BG</span><span><strong>Warung Bakso Gangsar</strong><small>CRM Pelanggan</small></span></a>
    <button class="nav-toggle" type="button" aria-controls="customerNav" aria-expanded="false" data-nav-toggle>Menu</button>
    <nav class="customer-nav" id="customerNav" aria-label="Navigasi pelanggan">
      <a href="<?= site_url('/#beranda') ?>" data-nav="beranda">Beranda</a>
      <a href="<?= site_url('pelanggan#menu') ?>" data-nav="menu">Menu &amp; Promo</a>
      <a href="<?= site_url('pelanggan#point') ?>" data-nav="point">Point &amp; Voucher</a>
      <a href="<?= site_url('pelanggan#riwayat') ?>" data-nav="riwayat">Riwayat</a>
      <a href="<?= site_url('pelanggan#profil') ?>" data-nav="profil">Profil</a>
      <a href="<?= site_url('pelanggan#kritik') ?>" data-nav="kritik">Kritik &amp; Saran</a>
      <?php if ($role === 'admin'): ?><a href="<?= site_url('admin') ?>">Admin</a><?php endif; ?>
      <?php if ($logged): ?><a href="<?= site_url('logout') ?>">Keluar</a><?php else: ?><a href="<?= site_url('login') ?>">Masuk</a><a href="<?= site_url('register') ?>">Daftar</a><?php endif; ?>
    </nav>
    <?php if ($point !== null): ?><span class="point-pill"><?= number_format($point, 0, ',', '.') ?> point</span><?php endif; ?>
  </div>
</header>
<main class="customer-main" id="konten">
<?php endif; ?>
<?php if (session()->getFlashdata('pesan')): ?><div class="alert ok" role="status"><?= esc(session()->getFlashdata('pesan')) ?></div><?php endif; ?>
<?php foreach ((array) (session()->getFlashdata('gagal') ?? []) as $e): ?><div class="alert err" role="alert"><?= esc(is_array($e) ? implode(', ', $e) : $e) ?></div><?php endforeach; ?>
<?= $this->renderSection('content') ?>
</main>
<?php if (!$isAdmin): ?><footer class="footer"><span>Warung Bakso Gangsar · Aek Kanopan</span><span>Menu, promo, point, dan voucher dalam satu CRM.</span></footer><?php endif; ?>
<?php if ($isAdmin): ?></div><?php endif; ?>
<script>
(function(){
  var navToggle=document.querySelector('[data-nav-toggle]'),nav=document.getElementById('customerNav');
  if(navToggle&&nav){navToggle.addEventListener('click',function(){var open=nav.classList.toggle('open');navToggle.setAttribute('aria-expanded',open?'true':'false');});}
  var sideToggle=document.querySelector('[data-sidebar-toggle]'),sidebar=document.getElementById('adminSidebar');
  if(sideToggle&&sidebar){sideToggle.addEventListener('click',function(){var open=sidebar.classList.toggle('open');sideToggle.setAttribute('aria-expanded',open?'true':'false');});}
  function activate(){
    var hash=(location.hash||'').replace('#','');
    document.querySelectorAll('[data-nav]').forEach(function(a){a.classList.toggle('active',a.getAttribute('data-nav')===hash||(!hash&&a.getAttribute('data-nav')==='beranda'));});
    if(sidebar)sidebar.classList.remove('open'); if(nav)nav.classList.remove('open');
  }
  window.addEventListener('hashchange',activate);activate();
})();
</script>
</body>
</html>
