<?= $this->extend('crm/layout') ?><?= $this->section('content') ?>
<?php $rp=static fn($n)=>'Rp'.number_format((int)$n,0,',','.'); ?>
<section class="hero"><span class="badge">CRM Pelanggan · Aek Kanopan</span><h1>Bakso hangat, harga bersahabat.</h1>
<p>Lihat menu, promo aktif, dan diskon hari ini. Beli langsung di warung, admin mencatat transaksi, point masuk ke akunmu lalu bisa ditukar voucher.</p>
<?php if($user): ?><p><strong><?= esc($user['nama']) ?></strong> · Saldo <strong><?= number_format((int)$user['poin'],0,',','.') ?> point</strong></p><?php endif; ?></section>

<?php if($promos): ?><h2>Promo aktif &amp; diskon hari ini</h2><div class="grid">
<?php foreach($promos as $p): ?><article class="card"><span class="badge"><?= $p['berlaku_mulai']===$p['berlaku_sampai']?'Diskon hari ini':'Promo aktif' ?></span>
<h3><?= esc($p['nama']) ?></h3><p class="price"><?= $p['tipe']==='persen'?esc($p['nilai']).'%':$rp($p['nilai']) ?></p>
<p class="muted">Berlaku <?= esc($p['berlaku_mulai']) ?> s.d. <?= esc($p['berlaku_sampai']) ?><?= (int)$p['min_belanja']>0?' · min. belanja '.$rp($p['min_belanja']):'' ?></p></article><?php endforeach; ?></div><?php endif; ?>

<h2 id="menu">Menu &amp; harga</h2><div class="grid">
<?php foreach($menus as $m): ?><article class="card"><span class="badge"><?= esc($m['kategori']) ?></span><h3><?= esc($m['nama']) ?></h3>
<p class="muted"><?= esc($m['deskripsi']) ?></p>
<?php if($m['harga_promo'] < (int)$m['harga']): ?><span class="old"><?= $rp($m['harga']) ?></span> <span class="price"><?= $rp($m['harga_promo']) ?></span>
<p><span class="badge green"><?= esc($m['promo']['nama']) ?></span></p><?php else: ?><span class="price"><?= $rp($m['harga']) ?></span><?php endif; ?>
</article><?php endforeach; ?></div>

<section class="card" id="point"><h2>Point &amp; voucher saya</h2>
<p>Aturan: transaksi <?= $rp($aturan['rupiah_per_poin']) ?> = 1 point. Tukar <?= esc($aturan['poin_tukar']) ?> point menjadi voucher <?= $rp($aturan['nilai_voucher']) ?>, min. belanja <?= $rp($aturan['min_belanja_voucher']) ?>, berlaku <?= esc($aturan['masa_berlaku_hari']) ?> hari.</p>
<?php if(!$user): ?><p><a class="btn" href="<?= site_url('login') ?>">Masuk untuk melihat point</a></p>
<?php else: ?><p class="stat"><?= number_format((int)$user['poin'],0,',','.') ?> point</p>
<form method="post" action="<?= site_url('pelanggan/tukar-poin') ?>"><?= csrf_field() ?><button class="btn">Tukar <?= esc($aturan['poin_tukar']) ?> Point</button></form>
<?php if($vouchers): ?><table><tr><th>Kode</th><th>Nilai</th><th>Syarat</th><th>Berlaku sampai</th><th>Status</th></tr>
<?php foreach($vouchers as $v): ?><tr><td><strong><?= esc($v['kode']) ?></strong></td><td><?= $rp($v['nilai']) ?></td><td>Min. <?= $rp($v['min_belanja']) ?></td><td><?= esc($v['berlaku_sampai']) ?></td><td><span class="badge <?= $v['status']==='belum_dipakai'?'green':'' ?>"><?= esc(str_replace('_',' ',$v['status'])) ?></span></td></tr><?php endforeach; ?></table>
<?php else: ?><p class="muted">Belum ada voucher.</p><?php endif; ?><?php endif; ?></section>

<section class="card" id="riwayat"><h2>Riwayat pembelian</h2>
<?php if(!$user): ?><p class="muted">Masuk untuk melihat riwayat pembelianmu.</p>
<?php elseif(!$transaksi): ?><p class="muted">Belum ada transaksi yang dicatat admin.</p>
<?php else: ?><table><tr><th>Tanggal</th><th>Kode</th><th>Menu</th><th>Diskon</th><th>Total</th><th>Point</th></tr>
<?php foreach($transaksi as $t): ?><tr><td><?= esc($t['created_at']) ?></td><td><?= esc($t['kode']) ?></td>
<td><?php foreach($detail[$t['id']] ?? [] as $d): ?><?= esc($d['nama_menu']) ?> ×<?= esc($d['qty']) ?><br><?php endforeach; ?></td>
<td><?= $rp((int)$t['diskon_promo']+(int)$t['diskon_voucher']) ?></td><td><?= $rp($t['total_bayar']) ?></td><td>+<?= esc($t['poin_didapat']) ?></td></tr><?php endforeach; ?></table><?php endif; ?></section>

<?php if($user): ?><section class="card" id="profil"><h2>Profil pelanggan</h2>
<form method="post" action="<?= site_url('pelanggan/profil') ?>"><?= csrf_field() ?>
<label>Nama</label><input name="nama" value="<?= esc($user['nama']) ?>" required>
<label>Nomor HP</label><input name="no_hp" value="<?= esc($user['no_hp'] ?? '') ?>">
<label>Alamat</label><textarea name="alamat"><?= esc($user['alamat'] ?? '') ?></textarea>
<button class="btn">Simpan Profil</button></form></section><?php endif; ?>
<?= $this->endSection() ?>
