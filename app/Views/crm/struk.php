<?php $rp = static fn($n) => 'Rp' . number_format((int) $n, 0, ',', '.'); ?>
<!doctype html>
<html lang="id">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= esc($title) ?> — Warung Bakso Gangsar</title>
<style>
body{font-family:system-ui,sans-serif;margin:24px;color:#111}
.struk{max-width:420px;margin:0 auto}
table{width:100%;border-collapse:collapse}
td,th{padding:6px 0;text-align:left;vertical-align:top}
.num{text-align:right;white-space:nowrap}
.total{font-weight:700;border-top:1px solid #111}
@media print{.no-print{display:none}body{margin:0}}
</style>
</head>
<body>
<main class="struk">
  <h1>Warung Bakso Gangsar</h1>
  <p>Aek Kanopan<br>
  Kode transaksi: <strong><?= esc($trx['kode']) ?></strong><br>
  Tanggal: <?= esc(date('d M Y H:i', strtotime($trx['created_at']))) ?><br>
  Pelanggan: <?= esc($pelanggan['nama'] ?? '-') ?></p>
  <table>
    <thead><tr><th>Menu</th><th class="num">Qty</th><th class="num">Harga</th><th class="num">Subtotal</th></tr></thead>
    <tbody>
    <?php foreach ($detail as $d): ?>
      <tr>
        <td><?= esc($d['nama_menu']) ?><?php if ((int) $d['harga_promo_satuan'] < (int) $d['harga_satuan']): ?><br><small><s><?= $rp($d['harga_satuan']) ?></s> promo</small><?php endif; ?></td>
        <td class="num"><?= esc($d['qty']) ?></td>
        <td class="num"><?= $rp($d['harga_promo_satuan']) ?></td>
        <td class="num"><?= $rp($d['subtotal']) ?></td>
      </tr>
    <?php endforeach; ?>
      <tr><td colspan="3">Subtotal</td><td class="num"><?= $rp($trx['subtotal']) ?></td></tr>
      <?php if ((int) $trx['diskon_promo'] > 0): ?><tr><td colspan="3">Diskon promo</td><td class="num">-<?= $rp($trx['diskon_promo']) ?></td></tr><?php endif; ?>
      <?php if ((int) $trx['diskon_voucher'] > 0): ?><tr><td colspan="3">Voucher<?= $voucher ? ' ' . esc($voucher['kode']) : '' ?></td><td class="num">-<?= $rp($trx['diskon_voucher']) ?></td></tr><?php endif; ?>
      <tr class="total"><td colspan="3">Total bayar</td><td class="num"><?= $rp($trx['total_bayar']) ?></td></tr>
      <tr><td colspan="3">Point diperoleh</td><td class="num">+<?= esc($trx['poin_didapat']) ?></td></tr>
    </tbody>
  </table>
  <p>Terima kasih sudah makan di Warung Bakso Gangsar.</p>
  <p class="no-print"><button type="button" onclick="window.print()">Cetak Struk</button>
  <a href="<?= site_url(session()->get('role') === 'admin' ? 'admin#transaksi' : 'pelanggan#riwayat') ?>">Kembali</a></p>
</main>
</body>
</html>
