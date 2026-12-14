<?= $this->extend('crm/layout') ?><?= $this->section('content') ?>
<?php $rp=static fn($n)=>'Rp'.number_format((int)$n,0,',','.'); ?>
<h1>Panel Admin CRM</h1><p class="muted">Kelola menu, promosi/diskon harian, pelanggan, transaksi warung, aturan point, dan voucher.</p>
<div class="grid">
<div class="card"><span class="muted">Total penjualan</span><div class="stat"><?= $rp($ringkasan['penjualan']) ?></div></div>
<div class="card"><span class="muted">Transaksi</span><div class="stat"><?= esc($ringkasan['transaksi']) ?></div></div>
<div class="card"><span class="muted">Pelanggan</span><div class="stat"><?= esc($ringkasan['pelanggan']) ?></div></div>
<div class="card"><span class="muted">Voucher aktif</span><div class="stat"><?= esc($ringkasan['voucher_aktif']) ?></div></div></div>
<p><a class="btn alt" href="<?= site_url('admin/laporan') ?>">Buka Laporan</a></p>

<section class="card" id="transaksi"><h2>Catat transaksi di warung</h2>
<form method="post" action="<?= site_url('admin/transaksi') ?>"><?= csrf_field() ?>
<label>Pelanggan</label><select name="user_id" required><option value="">— pilih pelanggan —</option>
<?php foreach($pelanggan as $p): ?><option value="<?= esc($p['id']) ?>"><?= esc($p['nama']) ?> (<?= esc($p['no_hp'] ?? '-') ?> · <?= esc($p['poin']) ?> point)</option><?php endforeach; ?></select>
<div class="grid"><?php foreach($menus as $m): if($m['aktif']!=='Y') continue; ?>
<label><?= esc($m['nama']) ?> — <?= $rp($m['harga']) ?><input type="number" min="0" value="0" name="qty[<?= esc($m['id']) ?>]"></label><?php endforeach; ?></div>
<label>Voucher pelanggan (opsional)</label><select name="voucher_id"><option value="">— tanpa voucher —</option>
<?php foreach($pelanggan as $p): foreach($vouchers[$p['id']] ?? [] as $v): if($v['status']!=='belum_dipakai') continue; ?>
<option value="<?= esc($v['id']) ?>"><?= esc($p['nama']) ?> · <?= esc($v['kode']) ?> · <?= $rp($v['nilai']) ?> · min. <?= $rp($v['min_belanja']) ?> · s.d. <?= esc($v['berlaku_sampai']) ?></option>
<?php endforeach; endforeach; ?></select>
<button class="btn">Simpan Transaksi</button></form>
<h3>Transaksi terakhir</h3><table><tr><th>Kode</th><th>Pelanggan</th><th>Subtotal</th><th>Diskon promo</th><th>Voucher</th><th>Total</th><th>Point</th></tr>
<?php foreach($transaksi as $t): ?><tr><td><?= esc($t['kode']) ?></td><td><?= esc($t['nama_pelanggan']) ?></td><td><?= $rp($t['subtotal']) ?></td><td><?= $rp($t['diskon_promo']) ?></td><td><?= $rp($t['diskon_voucher']) ?></td><td><?= $rp($t['total_bayar']) ?></td><td>+<?= esc($t['poin_didapat']) ?></td></tr><?php endforeach; ?></table></section>

<section class="card" id="menu"><h2>Menu &amp; harga</h2>
<form method="post" action="<?= site_url('admin/menu') ?>"><?= csrf_field() ?><div class="grid">
<label>Kode<input name="kode" required placeholder="BG-001"></label><label>Nama menu<input name="nama" required></label>
<label>Kategori<input name="kategori" required placeholder="Bakso"></label><label>Harga<input type="number" min="0" name="harga" required></label>
<label>Status<select name="aktif"><option value="Y">Aktif</option><option value="N">Tidak aktif</option></select></label>
<label>Deskripsi<input name="deskripsi"></label></div><button class="btn">Tambah Menu</button></form>
<table><tr><th>Kode</th><th>Menu</th><th>Kategori</th><th>Harga</th><th>Status</th><th>Ubah harga/status</th></tr>
<?php foreach($menus as $m): ?><tr><td><?= esc($m['kode']) ?></td><td><?= esc($m['nama']) ?></td><td><?= esc($m['kategori']) ?></td><td><?= $rp($m['harga']) ?></td><td><?= $m['aktif']==='Y'?'Aktif':'Tidak aktif' ?></td>
<td><form method="post" action="<?= site_url('admin/menu') ?>" style="display:flex;gap:6px"><?= csrf_field() ?>
<input type="hidden" name="id" value="<?= esc($m['id']) ?>"><input type="hidden" name="kode" value="<?= esc($m['kode']) ?>">
<input type="hidden" name="nama" value="<?= esc($m['nama']) ?>"><input type="hidden" name="kategori" value="<?= esc($m['kategori']) ?>">
<input type="hidden" name="deskripsi" value="<?= esc($m['deskripsi'] ?? '') ?>">
<input type="number" min="0" name="harga" value="<?= esc($m['harga']) ?>" style="width:120px">
<select name="aktif" style="width:130px"><option value="Y" <?= $m['aktif']==='Y'?'selected':'' ?>>Aktif</option><option value="N" <?= $m['aktif']==='N'?'selected':'' ?>>Tidak aktif</option></select>
<button class="btn">Simpan</button></form></td></tr><?php endforeach; ?></table></section>

<section class="card" id="promo"><h2>Promosi &amp; diskon harian</h2>
<p class="muted">Untuk diskon harian, isi tanggal mulai dan selesai pada hari yang sama.</p>
<form method="post" action="<?= site_url('admin/promo') ?>"><?= csrf_field() ?><div class="grid">
<label>Nama promo<input name="nama" required placeholder="Diskon Hari Ini"></label>
<label>Menu sasaran<select name="menu_id"><option value="">Semua menu</option><?php foreach($menus as $m): ?><option value="<?= esc($m['id']) ?>"><?= esc($m['nama']) ?></option><?php endforeach; ?></select></label>
<label>Tipe<select name="tipe"><option value="persen">Persen</option><option value="nominal">Nominal</option></select></label>
<label>Nilai<input type="number" min="1" name="nilai" required></label>
<label>Min. belanja<input type="number" min="0" name="min_belanja" value="0"></label>
<label>Mulai<input type="date" name="berlaku_mulai" value="<?= date('Y-m-d') ?>" required></label>
<label>Selesai<input type="date" name="berlaku_sampai" value="<?= date('Y-m-d') ?>" required></label>
<label>Status<select name="aktif"><option value="Y">Aktif</option><option value="N">Tidak aktif</option></select></label></div>
<button class="btn">Simpan Promosi</button></form>
<table><tr><th>Nama</th><th>Menu</th><th>Potongan</th><th>Periode</th><th>Status</th></tr>
<?php $namaMenu=array_column($menus,'nama','id'); foreach($promos as $p): ?><tr><td><?= esc($p['nama']) ?></td><td><?= esc($p['menu_id']?($namaMenu[$p['menu_id']]??'-'):'Semua menu') ?></td>
<td><?= $p['tipe']==='persen'?esc($p['nilai']).'%':$rp($p['nilai']) ?></td><td><?= esc($p['berlaku_mulai']) ?> s.d. <?= esc($p['berlaku_sampai']) ?></td><td><?= $p['aktif']==='Y'?'Aktif':'Tidak aktif' ?></td></tr><?php endforeach; ?></table></section>

<section class="card" id="aturan"><h2>Aturan point &amp; voucher</h2>
<form method="post" action="<?= site_url('admin/aturan') ?>"><?= csrf_field() ?><div class="grid">
<label>Rupiah per 1 point<input type="number" name="rupiah_per_poin" value="<?= esc($aturan['rupiah_per_poin']) ?>"></label>
<label>Point untuk tukar<input type="number" name="poin_tukar" value="<?= esc($aturan['poin_tukar']) ?>"></label>
<label>Nilai voucher<input type="number" name="nilai_voucher" value="<?= esc($aturan['nilai_voucher']) ?>"></label>
<label>Min. belanja voucher<input type="number" name="min_belanja_voucher" value="<?= esc($aturan['min_belanja_voucher']) ?>"></label>
<label>Masa berlaku (hari)<input type="number" name="masa_berlaku_hari" value="<?= esc($aturan['masa_berlaku_hari']) ?>"></label></div>
<button class="btn">Simpan Aturan</button></form></section>

<section class="card"><h2>Data pelanggan</h2><table><tr><th>Nama</th><th>No. HP</th><th>Alamat</th><th>Point</th><th>Total belanja</th><th>Voucher aktif</th></tr>
<?php foreach($pelanggan as $p): $aktif=array_filter($vouchers[$p['id']]??[],static fn($v)=>$v['status']==='belum_dipakai'); ?>
<tr><td><?= esc($p['nama']) ?></td><td><?= esc($p['no_hp'] ?? '-') ?></td><td><?= esc($p['alamat'] ?? '-') ?></td><td><?= esc($p['poin']) ?></td><td><?= $rp($p['total_belanja'] ?? 0) ?></td><td><?= count($aktif) ?></td></tr><?php endforeach; ?></table></section>
<?= $this->endSection() ?>
