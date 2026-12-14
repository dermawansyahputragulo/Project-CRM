<?= $this->extend('crm/layout') ?><?= $this->section('content') ?>
<?php
$rp = static fn($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$tanggal = static fn($d) => $d ? date('d M Y', strtotime($d)) : '-';
?>
<div class="page-title"><div><h1>Laporan CRM</h1><p>Penjualan, pelanggan, point, dan penggunaan voucher berdasarkan periode.</p></div><span class="scrum-pill">SCRUM-22/44</span></div>
<form method="get" class="card no-print" aria-label="Filter laporan"><div class="form-grid">
  <label for="laporan-dari">Dari<input id="laporan-dari" type="date" name="dari" value="<?= esc($dari) ?>"></label>
  <label for="laporan-sampai">Sampai<input id="laporan-sampai" type="date" name="sampai" value="<?= esc($sampai) ?>"></label>
</div><div class="actions">
  <button class="btn" type="submit">Tampilkan</button>
  <?php foreach (['penjualan' => 'Penjualan', 'pelanggan' => 'Pelanggan', 'point' => 'Point', 'voucher' => 'Voucher'] as $tipeCsv => $labelCsv): ?>
  <a class="btn alt" href="<?= site_url('admin/laporan?dari=' . $dari . '&sampai=' . $sampai . '&format=csv&type=' . $tipeCsv) ?>">CSV <?= $labelCsv ?></a>
  <?php endforeach; ?>
  <button class="btn ghost" type="button" onclick="window.print()">Cetak</button>
</div></form>

<div class="grid-4 admin-section">
  <div class="stat-card"><span>Penjualan periode</span><div class="stat"><?= $rp($ringkasan['total_penjualan']) ?></div></div>
  <div class="stat-card"><span>Transaksi</span><div class="stat"><?= esc($ringkasan['jumlah_transaksi']) ?></div></div>
  <div class="stat-card"><span>Rata-rata per transaksi</span><div class="stat"><?= $rp($ringkasan['rata_rata_transaksi']) ?></div></div>
  <div class="stat-card"><span>Point diterbitkan</span><div class="stat"><?= esc($ringkasan['poin_diterbitkan']) ?></div></div>
  <div class="stat-card"><span>Total point beredar</span><div class="stat"><?= esc($ringkasan['poin_beredar']) ?></div></div>
  <div class="stat-card"><span>Point masuk / keluar periode</span><div class="stat"><?= esc($ringkasan['poin_masuk']) ?> / <?= esc($ringkasan['poin_keluar']) ?></div></div>
  <div class="stat-card"><span>Voucher periode (belum/sudah/kedaluwarsa)</span><div class="stat"><?= esc($ringkasan['voucher_per_status']['belum_dipakai']) ?> / <?= esc($ringkasan['voucher_per_status']['sudah_dipakai']) ?> / <?= esc($ringkasan['voucher_per_status']['kedaluwarsa']) ?></div></div>
</div>

<section class="admin-section" id="per-menu"><div class="section-head"><div><h2>Penjualan per menu</h2><p>Porsi dan nominal per menu pada periode terpilih.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Menu</th><th>Porsi</th><th>Transaksi</th><th>Nominal</th></tr></thead><tbody>
<?php foreach (($perMenu ?? []) as $r): ?><tr><td><strong><?= esc($r['nama_menu']) ?></strong></td><td><?= esc($r['porsi']) ?></td><td><?= esc($r['jumlah_transaksi']) ?></td><td><?= $rp($r['nominal']) ?></td></tr><?php endforeach; ?>
<?php if (empty($perMenu)): ?><tr><td colspan="4" class="empty">Belum ada penjualan menu pada periode ini.</td></tr><?php endif; ?>
</tbody></table></div></section>

<div class="grid-2 admin-section">
<section><div class="section-head"><div><h2>Rekap harian</h2></div></div>
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Transaksi</th><th>Penjualan</th><th>Point</th></tr></thead><tbody>
<?php foreach (($rekapHarian ?? []) as $r): ?><tr><td><?= esc($tanggal($r['tanggal'])) ?></td><td><?= esc($r['jumlah_transaksi']) ?></td><td><?= $rp($r['total_penjualan']) ?></td><td><?= esc($r['poin']) ?></td></tr><?php endforeach; ?>
<?php if (empty($rekapHarian)): ?><tr><td colspan="4" class="empty">Belum ada data harian.</td></tr><?php endif; ?>
</tbody></table></div></section>
<section><div class="section-head"><div><h2>Rekap bulanan</h2></div></div>
<div class="table-wrap"><table><thead><tr><th>Bulan</th><th>Transaksi</th><th>Penjualan</th><th>Point</th></tr></thead><tbody>
<?php foreach (($rekapBulanan ?? []) as $r): ?><tr><td><?= esc($r['bulan']) ?></td><td><?= esc($r['jumlah_transaksi']) ?></td><td><?= $rp($r['total_penjualan']) ?></td><td><?= esc($r['poin']) ?></td></tr><?php endforeach; ?>
<?php if (empty($rekapBulanan)): ?><tr><td colspan="4" class="empty">Belum ada data bulanan.</td></tr><?php endif; ?>
</tbody></table></div></section>
</div>

<section class="admin-section" id="penjualan"><div class="section-head"><div><h2>Laporan penjualan</h2><p>Periode <?= esc($tanggal($dari)) ?> s.d. <?= esc($tanggal($sampai)) ?>.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Kode</th><th>Pelanggan</th><th>Subtotal</th><th>Diskon promo</th><th>Voucher</th><th>Total</th><th>Point</th></tr></thead><tbody>
<?php foreach ($penjualan as $r): ?><tr><td><?= esc($tanggal($r['created_at'])) ?></td><td><strong><?= esc($r['kode']) ?></strong><br><a href="<?= site_url('transaksi/' . $r['id'] . '/struk') ?>">Struk</a></td><td><?= esc($r['nama_pelanggan']) ?></td><td><?= $rp($r['subtotal']) ?></td><td><?= $rp($r['diskon_promo']) ?></td><td><?= $rp($r['diskon_voucher']) ?></td><td><strong><?= $rp($r['total_bayar']) ?></strong></td><td><?= esc($r['poin_didapat']) ?></td></tr><?php endforeach; ?>
<?php if (!$penjualan): ?><tr><td colspan="8" class="empty">Belum ada penjualan pada periode ini.</td></tr><?php endif; ?>
</tbody></table></div></section>

<section class="admin-section" id="pelanggan"><div class="section-head"><div><h2>Laporan pelanggan</h2><p>Jumlah transaksi dan total pembelian pada periode terpilih; saldo point saat ini.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Nama</th><th>No. HP</th><th>Transaksi periode</th><th>Total pembelian periode</th><th>Saldo point</th><th>Terakhir pada periode</th></tr></thead><tbody>
<?php foreach ($pelanggan as $r): ?><tr><td><strong><?= esc($r['nama']) ?></strong></td><td><?= esc($r['no_hp'] ?? '-') ?></td><td><?= esc($r['jumlah_transaksi']) ?></td><td><?= $rp($r['total_pembelian']) ?></td><td><?= esc($r['poin']) ?></td><td><?= esc($tanggal($r['transaksi_terakhir'] ?? null)) ?></td></tr><?php endforeach; ?>
</tbody></table></div></section>

<div id="point-voucher">
<section class="admin-section"><div class="section-head"><div><h2>Laporan point pelanggan</h2><p>Mutasi point masuk dan keluar pada periode terpilih.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Jenis</th><th>Point</th><th>Keterangan</th><th>Transaksi</th></tr></thead><tbody>
<?php foreach ($poin as $r): ?><tr><td><?= esc($tanggal($r['created_at'])) ?></td><td><?= esc($r['nama_pelanggan']) ?></td><td><span class="badge <?= $r['tipe'] === 'redeem' ? 'gray' : 'green' ?>"><?= esc($r['tipe']) ?></span></td><td><?= $r['tipe'] === 'redeem' ? '-' : '+' ?><?= esc($r['jumlah_poin']) ?></td><td><?= esc($r['keterangan']) ?></td><td><?= esc($r['kode_transaksi'] ?? '-') ?></td></tr><?php endforeach; ?>
<?php if (!$poin): ?><tr><td colspan="6" class="empty">Belum ada mutasi point pada periode ini.</td></tr><?php endif; ?>
</tbody></table></div></section>

<section class="admin-section"><div class="section-head"><div><h2>Laporan penggunaan voucher</h2><p>Voucher yang terbit atau dipakai pada periode terpilih, beserta transaksi terkait.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Nilai</th><th>Berlaku sampai</th><th>Status</th><th>Transaksi</th></tr></thead><tbody>
<?php foreach ($voucher as $r): ?><tr><td><strong><?= esc($r['kode']) ?></strong><br><a href="<?= site_url('transaksi/' . $r['id'] . '/struk') ?>">Struk</a></td><td><?= esc($r['nama_pelanggan']) ?></td><td><?= $rp($r['nilai']) ?></td><td><?= esc($tanggal($r['berlaku_sampai'])) ?></td>
<td><span class="badge <?= $r['status'] === 'belum_dipakai' ? 'green' : 'gray' ?>"><?= esc(str_replace('_', ' ', $r['status'])) ?></span></td><td><?= esc($r['kode_transaksi'] ?? '-') ?></td></tr><?php endforeach; ?>
<?php if (!$voucher): ?><tr><td colspan="6" class="empty">Belum ada voucher.</td></tr><?php endif; ?>
</tbody></table></div></section>
</div>
<?= $this->endSection() ?>
