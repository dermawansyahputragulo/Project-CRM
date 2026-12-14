<?php $rp=static fn($n)=>'Rp'.number_format((int)$n,0,',','.'); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($title ?? 'Warung Bakso Gangsar') ?></title>
<style>
*{box-sizing:border-box}body{margin:0;font-family:Inter,system-ui,Arial,sans-serif;background:#fff8ee;color:#241611}
a{color:#9a1b12}header{position:sticky;top:0;background:#2a1b16;color:#fff8ee;padding:14px 5vw;display:flex;gap:22px;align-items:center;flex-wrap:wrap;z-index:5}
header .brand{font-weight:900;font-size:20px;color:#fff;text-decoration:none}header nav{display:flex;gap:16px;flex-wrap:wrap}header nav a{color:#f3dfc2;text-decoration:none;font-weight:650}
main{max-width:1240px;margin:auto;padding:30px 5vw 70px}.hero{background:linear-gradient(120deg,#7a1d12,#b42318 55%,#d97706);color:white;border-radius:28px;padding:42px;margin-bottom:26px}
.hero h1{font-size:clamp(32px,5vw,54px);margin:0 0 10px}.grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:18px}
.card{background:#fffdf8;border:1px solid #eadbc8;border-radius:22px;padding:22px;box-shadow:0 12px 30px rgba(42,27,22,.07);margin-bottom:20px}
.price{font-size:24px;font-weight:900}.old{text-decoration:line-through;color:#8a7460}.badge{display:inline-block;background:#ffedd5;color:#7a1d12;border-radius:999px;padding:5px 11px;font-weight:800;font-size:13px}
.green{background:#dcfce7;color:#166534}.btn{display:inline-block;border:0;background:#b42318;color:#fff;padding:11px 18px;border-radius:999px;font-weight:800;cursor:pointer;text-decoration:none}
.btn.alt{background:#2a1b16}input,select,textarea{width:100%;padding:10px 12px;border:1px solid #d8c3aa;border-radius:12px;margin:5px 0 13px;background:white}
label{font-weight:700;font-size:14px}table{width:100%;border-collapse:collapse;overflow-x:auto;display:block}th,td{text-align:left;padding:10px;border-bottom:1px solid #eadbc8;white-space:nowrap}
.alert{padding:14px 18px;border-radius:14px;margin-bottom:18px}.ok{background:#dcfce7}.err{background:#fee2e2}.muted{color:#776557}.stat{font-size:34px;font-weight:900}
@media print{header,.no-print{display:none}main{padding:0}}
</style></head><body>
<header><a class="brand" href="<?= site_url('/') ?>">🍜 Warung Bakso Gangsar</a>
<nav><a href="<?= site_url('/') ?>">Beranda</a><a href="<?= site_url('pelanggan#menu') ?>">Menu &amp; Promo</a>
<a href="<?= site_url('pelanggan#point') ?>">Point &amp; Voucher</a><a href="<?= site_url('pelanggan#riwayat') ?>">Riwayat</a>
<?php if(session()->get('role')==='admin'): ?><a href="<?= site_url('admin') ?>">Admin</a><a href="<?= site_url('admin/laporan') ?>">Laporan</a><?php endif; ?>
<?php if(session()->get('logged_in')): ?><a href="<?= site_url('pelanggan#profil') ?>"><?= esc(session()->get('nama')) ?></a><a href="<?= site_url('logout') ?>">Keluar</a>
<?php else: ?><a href="<?= site_url('login') ?>">Masuk</a><a href="<?= site_url('register') ?>">Daftar</a><?php endif; ?></nav></header>
<main>
<?php if(session()->getFlashdata('pesan')): ?><div class="alert ok"><?= esc(session()->getFlashdata('pesan')) ?></div><?php endif; ?>
<?php foreach((array)(session()->getFlashdata('gagal') ?? []) as $e): ?><div class="alert err"><?= esc(is_array($e)?implode(', ',$e):$e) ?></div><?php endforeach; ?>
<?= $this->renderSection('content') ?>
</main></body></html>
