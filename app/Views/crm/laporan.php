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
  <a class="btn alt" href="<?= site_url('admin/laporan?dari=' . $dari . '&sampai=' . $sampai . '&format=csv') ?>">Unduh CSV Penjualan</a>
  <button class="btn ghost" type="button" onclick="window.print()">Cetak</button>
</div></form>

<div class="grid-4 admin-section">
  <div class="stat-card"><span>Penjualan periode</span><div class="stat"><?= $rp(array_sum(array_column($penjualan, 'total_bayar'))) ?></div></div>
  <div class="stat-card"><span>Transaksi</span><div class="stat"><?= count($penjualan) ?></div></div>
  <div class="stat-card"><span>Point diterbitkan</span><div class="stat"><?= array_sum(array_column($penjualan, 'poin_didapat')) ?></div></div>
  <div class="stat-card"><span>Voucher dipakai</span><div class="stat"><?= count(array_filter($voucher, static fn($v) => $v['status'] === 'sudah_dipakai')) ?></div></div>
</div>

<section class="admin-section" id="penjualan"><div class="section-head"><div><h2>Laporan penjualan</h2><p>Periode <?= esc($tanggal($dari)) ?> s.d. <?= esc($tanggal($sampai)) ?>.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Kode</th><th>Pelanggan</th><th>Subtotal</th><th>Diskon promo</th><th>Voucher</th><th>Total</th><th>Point</th></tr></thead><tbody>
<?php foreach ($penjualan as $r): ?><tr><td><?= esc($tanggal($r['created_at'])) ?></td><td><strong><?= esc($r['kode']) ?></strong></td><td><?= esc($r['nama_pelanggan']) ?></td><td><?= $rp($r['subtotal']) ?></td><td><?= $rp($r['diskon_promo']) ?></td><td><?= $rp($r['diskon_voucher']) ?></td><td><strong><?= $rp($r['total_bayar']) ?></strong></td><td><?= esc($r['poin_didapat']) ?></td></tr><?php endforeach; ?>
<?php if (!$penjualan): ?><tr><td colspan="8" class="empty">Belum ada penjualan pada periode ini.</td></tr><?php endif; ?>
</tbody></table></div></section>

<section class="admin-section" id="pelanggan"><div class="section-head"><div><h2>Laporan pelanggan</h2><p>Jumlah transaksi, total pembelian, dan saldo point.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Nama</th><th>No. HP</th><th>Transaksi</th><th>Total pembelian</th><th>Saldo point</th><th>Terakhir</th></tr></thead><tbody>
<?php foreach ($pelanggan as $r): ?><tr><td><strong><?= esc($r['nama']) ?></strong></td><td><?= esc($r['no_hp'] ?? '-') ?></td><td><?= esc($r['jumlah_transaksi']) ?></td><td><?= $rp($r['total_pembelian']) ?></td><td><?= esc($r['poin']) ?></td><td><?= esc($tanggal($r['transaksi_terakhir'] ?? null)) ?></td></tr><?php endforeach; ?>
</tbody></table></div></section>

<div id="point-voucher">
<section class="admin-section"><div class="section-head"><div><h2>Laporan point pelanggan</h2><p>Mutasi point masuk dan keluar pada periode terpilih.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Jenis</th><th>Point</th><th>Keterangan</th></tr></thead><tbody>
<?php foreach ($poin as $r): ?><tr><td><?= esc($tanggal($r['created_at'])) ?></td><td><?= esc($r['nama_pelanggan']) ?></td><td><span class="badge <?= (int) $r['jumlah_poin'] >= 0 ? 'green' : '' ?>"><?= esc($r['tipe']) ?></span></td><td><?= esc($r['jumlah_poin']) ?></td><td><?= esc($r['keterangan']) ?></td></tr><?php endforeach; ?>
<?php if (!$poin): ?><tr><td colspan="5" class="empty">Belum ada mutasi point pada periode ini.</td></tr><?php endif; ?>
</tbody></table></div></section>

<section class="admin-section"><div class="section-head"><div><h2>Laporan penggunaan voucher</h2><p>Status voucher dan transaksi terkait.</p></div></div>
<div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Nilai</th><th>Berlaku sampai</th><th>Status</th><th>Transaksi</th></tr></thead><tbody>
<?php foreach ($voucher as $r): ?><tr><td><strong><?= esc($r['kode']) ?></strong></td><td><?= esc($r['nama_pelanggan']) ?></td><td><?= $rp($r['nilai']) ?></td><td><?= esc($tanggal($r['berlaku_sampai'])) ?></td>
<td><span class="badge <?= $r['status'] === 'belum_dipakai' ? 'green' : 'gray' ?>"><?= esc(str_replace('_', ' ', $r['status'])) ?></span></td><td><?= esc($r['transaksi_id'] ?? '-') ?></td></tr><?php endforeach; ?>
<?php if (!$voucher): ?><tr><td colspan="6" class="empty">Belum ada voucher.</td></tr><?php endif; ?>
</tbody></table></div></section>
</div>
<?= $this->endSection() ?>
