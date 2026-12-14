<?= $this->extend('crm/layout') ?><?= $this->section('content') ?>
<?php $rp=static fn($n)=>'Rp'.number_format((int)$n,0,',','.'); ?>
<h1>Laporan CRM</h1>
<form method="get" class="card no-print"><div class="grid">
<label>Dari<input type="date" name="dari" value="<?= esc($dari) ?>"></label>
<label>Sampai<input type="date" name="sampai" value="<?= esc($sampai) ?>"></label></div>
<button class="btn">Tampilkan</button>
<a class="btn alt" href="<?= site_url('admin/laporan?dari='.$dari.'&sampai='.$sampai.'&format=csv') ?>">Unduh CSV Penjualan</a>
<button class="btn alt" type="button" onclick="window.print()">Cetak</button></form>
<div class="grid"><div class="card"><span class="muted">Penjualan periode</span><div class="stat"><?= $rp(array_sum(array_column($penjualan,'total_bayar'))) ?></div></div>
<div class="card"><span class="muted">Transaksi</span><div class="stat"><?= count($penjualan) ?></div></div>
<div class="card"><span class="muted">Point diterbitkan</span><div class="stat"><?= array_sum(array_column($penjualan,'poin_didapat')) ?></div></div>
<div class="card"><span class="muted">Voucher dipakai</span><div class="stat"><?= count(array_filter($voucher,static fn($v)=>$v['status']==='sudah_dipakai')) ?></div></div></div>

<section class="card"><h2>Laporan penjualan</h2><table><tr><th>Tanggal</th><th>Kode</th><th>Pelanggan</th><th>Subtotal</th><th>Diskon promo</th><th>Voucher</th><th>Total</th><th>Point</th></tr>
<?php foreach($penjualan as $r): ?><tr><td><?= esc($r['created_at']) ?></td><td><?= esc($r['kode']) ?></td><td><?= esc($r['nama_pelanggan']) ?></td><td><?= $rp($r['subtotal']) ?></td><td><?= $rp($r['diskon_promo']) ?></td><td><?= $rp($r['diskon_voucher']) ?></td><td><?= $rp($r['total_bayar']) ?></td><td><?= esc($r['poin_didapat']) ?></td></tr><?php endforeach; ?></table></section>
<section class="card"><h2>Laporan pelanggan</h2><table><tr><th>Nama</th><th>No. HP</th><th>Transaksi</th><th>Total pembelian</th><th>Saldo point</th><th>Terakhir</th></tr>
<?php foreach($pelanggan as $r): ?><tr><td><?= esc($r['nama']) ?></td><td><?= esc($r['no_hp'] ?? '-') ?></td><td><?= esc($r['jumlah_transaksi']) ?></td><td><?= $rp($r['total_pembelian']) ?></td><td><?= esc($r['poin']) ?></td><td><?= esc($r['transaksi_terakhir'] ?? '-') ?></td></tr><?php endforeach; ?></table></section>
<section class="card"><h2>Laporan point pelanggan</h2><table><tr><th>Tanggal</th><th>Pelanggan</th><th>Jenis</th><th>Point</th><th>Keterangan</th></tr>
<?php foreach($poin as $r): ?><tr><td><?= esc($r['created_at']) ?></td><td><?= esc($r['nama_pelanggan']) ?></td><td><?= esc($r['tipe']) ?></td><td><?= esc($r['jumlah_poin']) ?></td><td><?= esc($r['keterangan']) ?></td></tr><?php endforeach; ?></table></section>
<section class="card"><h2>Laporan penggunaan voucher</h2><table><tr><th>Kode</th><th>Pelanggan</th><th>Nilai</th><th>Berlaku sampai</th><th>Status</th><th>Transaksi</th></tr>
<?php foreach($voucher as $r): ?><tr><td><?= esc($r['kode']) ?></td><td><?= esc($r['nama_pelanggan']) ?></td><td><?= $rp($r['nilai']) ?></td><td><?= esc($r['berlaku_sampai']) ?></td><td><?= esc(str_replace('_',' ',$r['status'])) ?></td><td><?= esc($r['transaksi_id'] ?? '-') ?></td></tr><?php endforeach; ?></table></section>
<?= $this->endSection() ?>
