<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Masuk - Warung Bakso Gangsar</title><link rel="stylesheet" href="<?= base_url('assets/css/crm-gangsar.css') ?>"></head>
<body class="auth-page"><main class="auth-card">
<a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">BG</span><span><strong>Warung Bakso Gangsar</strong><small>CRM Pelanggan &amp; Admin</small></span></a>
<?php if (session()->getFlashdata('gagal')): ?><div class="alert err" role="alert" style="margin-top:24px"><?php foreach ((array) session()->getFlashdata('gagal') as $error): ?><?= esc(is_array($error) ? implode(', ', $error) : $error) ?><br><?php endforeach; ?></div><?php endif; ?>
<?php if (session()->getFlashdata('success') || session()->getFlashdata('pesan')): ?><div class="alert ok" role="status" style="margin-top:24px"><?= esc(session()->getFlashdata('success') ?: session()->getFlashdata('pesan')) ?></div><?php endif; ?>

<h1>Masuk</h1><p class="muted">Masuk ke akun pelanggan atau admin Warung Bakso Gangsar.</p>
<?= form_open('/proses-login') ?><?= csrf_field() ?>
<label for="username">Username<input id="username" name="username" autocomplete="username" placeholder="Masukkan username" value="<?= old('username') ?>" required></label>
<label for="password">Kata sandi<input id="password" type="password" name="password" autocomplete="current-password" placeholder="••••••••" required></label>
<div class="actions" style="justify-content:space-between;margin-bottom:18px"><label class="check"><input type="checkbox" name="remember_me" value="1"> Ingat saya</label><a href="<?= site_url('forgot-password') ?>">Lupa kata sandi?</a></div>
<button class="btn" type="submit">Masuk</button><?= form_close() ?>
<p class="auth-links">Belum punya akun pelanggan? <a href="<?= site_url('register') ?>">Daftar pelanggan</a><br><a href="<?= site_url('/') ?>">← Kembali ke beranda</a></p>
</main>
<script src="<?= base_url('assets/vendor/gsap.min.js') ?>" defer></script>
<script src="<?= base_url('assets/vendor/ScrollTrigger.min.js') ?>" defer></script>
<script src="<?= base_url('assets/js/crm-ux.js') ?>" defer></script>
</body></html>
