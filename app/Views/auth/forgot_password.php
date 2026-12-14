<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Lupa kata sandi - Warung Bakso Gangsar</title><link rel="stylesheet" href="<?= base_url('assets/css/crm-gangsar.css') ?>"></head>
<body class="auth-page"><main class="auth-card">
<a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">BG</span><span><strong>Warung Bakso Gangsar</strong><small>CRM Pelanggan &amp; Admin</small></span></a>
<?php if (session()->getFlashdata('gagal')): ?><div class="alert err" role="alert" style="margin-top:24px"><?php foreach ((array) session()->getFlashdata('gagal') as $error): ?><?= esc(is_array($error) ? implode(', ', $error) : $error) ?><br><?php endforeach; ?></div><?php endif; ?>
<?php if (session()->getFlashdata('success') || session()->getFlashdata('pesan')): ?><div class="alert ok" role="status" style="margin-top:24px"><?= esc(session()->getFlashdata('success') ?: session()->getFlashdata('pesan')) ?></div><?php endif; ?>

<h1>Lupa kata sandi</h1><p class="muted">Masukkan email terdaftar untuk mengatur ulang kata sandi.</p>
<?= form_open('/proses-forgot-password') ?><?= csrf_field() ?>
<label for="email">Email<input id="email" type="email" name="email" autocomplete="email" placeholder="Masukkan email terdaftar" value="<?= old('email') ?>" required></label>
<button class="btn" type="submit">Kirim Link Reset</button><?= form_close() ?>
<p class="auth-links">Sudah ingat kata sandi? <a href="<?= site_url('login') ?>">Kembali ke halaman masuk</a></p>
</main>
<script src="<?= base_url('assets/vendor/gsap.min.js') ?>" defer></script>
<script src="<?= base_url('assets/vendor/ScrollTrigger.min.js') ?>" defer></script>
<script src="<?= base_url('assets/js/crm-ux.js') ?>" defer></script>
</body></html>
