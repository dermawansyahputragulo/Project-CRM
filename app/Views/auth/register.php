<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Daftar pelanggan - Warung Bakso Gangsar</title><link rel="stylesheet" href="<?= base_url('assets/css/crm-gangsar.css') ?>"></head>
<body class="auth-page"><main class="auth-card">
<a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">BG</span><span><strong>Warung Bakso Gangsar</strong><small>CRM Pelanggan &amp; Admin</small></span></a>
<?php if (session()->getFlashdata('gagal')): ?><div class="alert err" role="alert" style="margin-top:24px"><?php foreach ((array) session()->getFlashdata('gagal') as $error): ?><?= esc(is_array($error) ? implode(', ', $error) : $error) ?><br><?php endforeach; ?></div><?php endif; ?>
<?php if (session()->getFlashdata('success') || session()->getFlashdata('pesan')): ?><div class="alert ok" role="status" style="margin-top:24px"><?= esc(session()->getFlashdata('success') ?: session()->getFlashdata('pesan')) ?></div><?php endif; ?>

<h1>Daftar pelanggan</h1><p class="muted">Buat akun untuk melihat point, voucher, dan riwayat pembelianmu.</p>
<?= form_open('/proses-register') ?><?= csrf_field() ?>
<label for="nama">Nama lengkap<input id="nama" name="nama" autocomplete="name" placeholder="Masukkan nama lengkap" value="<?= old('nama') ?>" required></label>
<label for="username">Username<input id="username" name="username" autocomplete="username" placeholder="Pilih username" value="<?= old('username') ?>" required></label>
<label for="email">Email<input id="email" type="email" name="email" autocomplete="email" placeholder="contoh@email.com" value="<?= old('email') ?>" required></label>
<label for="no_hp">No. HP / WhatsApp (opsional)<input id="no_hp" type="tel" name="no_hp" autocomplete="tel" placeholder="08xxxxxxxxxx" value="<?= old('no_hp') ?>"></label>
<label for="password">Kata sandi<input id="password" type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required></label>
<label for="konfirmasi_password">Konfirmasi kata sandi<input id="konfirmasi_password" type="password" name="konfirmasi_password" autocomplete="new-password" placeholder="Ulangi kata sandi" required></label>
<button class="btn" type="submit">Daftar</button><?= form_close() ?>
<p class="auth-links">Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk di sini</a><br><a href="<?= site_url('/') ?>">← Kembali ke beranda</a></p>
</main>
<script src="<?= base_url('assets/vendor/gsap.min.js') ?>" defer></script>
<script src="<?= base_url('assets/vendor/ScrollTrigger.min.js') ?>" defer></script>
<script src="<?= base_url('assets/js/crm-ux.js') ?>" defer></script>
</body></html>
