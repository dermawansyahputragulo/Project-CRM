<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Reset kata sandi - Warung Bakso Gangsar</title><link rel="stylesheet" href="<?= base_url('assets/css/crm-gangsar.css') ?>"></head>
<body class="auth-page"><main class="auth-card">
<a class="brand" href="<?= site_url('/') ?>"><span class="brand-mark">BG</span><span><strong>Warung Bakso Gangsar</strong><small>CRM Pelanggan &amp; Admin</small></span></a>
<?php if (session()->getFlashdata('gagal')): ?><div class="alert err" role="alert" style="margin-top:24px"><?php foreach ((array) session()->getFlashdata('gagal') as $error): ?><?= esc(is_array($error) ? implode(', ', $error) : $error) ?><br><?php endforeach; ?></div><?php endif; ?>
<?php if (session()->getFlashdata('success') || session()->getFlashdata('pesan')): ?><div class="alert ok" role="status" style="margin-top:24px"><?= esc(session()->getFlashdata('success') ?: session()->getFlashdata('pesan')) ?></div><?php endif; ?>

<h1>Reset kata sandi</h1><p class="muted">Buat kata sandi baru untuk akunmu.</p>
<?= form_open('/proses-reset-password') ?><?= csrf_field() ?>
<input type="hidden" name="token" value="<?= esc($token) ?>">
<label for="password">Kata sandi baru<input id="password" type="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" required></label>
<label for="konfirmasi_password">Konfirmasi kata sandi baru<input id="konfirmasi_password" type="password" name="konfirmasi_password" autocomplete="new-password" placeholder="Ulangi kata sandi baru" required></label>
<button class="btn" type="submit">Simpan Kata Sandi</button><?= form_close() ?>
<p class="auth-links"><a href="<?= site_url('login') ?>">Kembali ke halaman masuk</a></p>
</main>
<script src="<?= base_url('assets/vendor/gsap.min.js') ?>" defer></script>
<script src="<?= base_url('assets/vendor/ScrollTrigger.min.js') ?>" defer></script>
<script src="<?= base_url('assets/js/crm-ux.js') ?>" defer></script>
</body></html>
