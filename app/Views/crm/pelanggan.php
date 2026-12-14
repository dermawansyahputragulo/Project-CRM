<?= $this->extend('crm/layout') ?><?= $this->section('content') ?>
<?php
$rp = static fn($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$tanggal = static fn($d) => $d ? date('d M Y', strtotime($d)) : '-';
$diskonHariIni = null;
foreach ($promos as $p) { if ($p['berlaku_mulai'] === $p['berlaku_sampai']) { $diskonHariIni = $p; break; } }
$namaMenu = $namaMenu ?? array_column($menus, 'nama', 'id');
$aktifVoucher = $user ? count(array_filter($vouchers, static fn($v) => $v['status'] === 'belum_dipakai')) : 0;
?>
<section class="home-top" id="beranda" aria-labelledby="beranda-title">
  <div class="home-welcome">
    <span class="eyebrow">CRM Pelanggan · Aek Kanopan</span>
    <h1 id="beranda-title"><?= $user ? 'Halo, ' . esc($user['nama']) : 'Warung Bakso Gangsar' ?></h1>
    <p><?= $user ? 'Cek diskon hari ini, menu, dan point kamu. Beli di warung, admin mencatat transaksi, point otomatis bertambah.' : 'Lihat menu, promo aktif, dan diskon hari ini. Masuk untuk melihat point dan voucher kamu.' ?></p>
    <div class="home-stats">
      <div><span>Saldo point</span><strong><?= $user ? number_format((int) $user['poin'], 0, ',', '.') : '—' ?></strong></div>
      <div><span>Voucher aktif</span><strong><?= $user ? $aktifVoucher : '—' ?></strong></div>
      <div><span>Promo aktif</span><strong><?= count($promos) ?></strong></div>
    </div>
    <div class="hero-actions"><a class="btn" href="#menu">Lihat Menu &amp; Promo</a><a class="btn soft" href="#point">Point &amp; Voucher</a></div>
  </div>
  <aside class="discount-panel" aria-label="Diskon hari ini">
    <small><?= $diskonHariIni ? 'Diskon hari ini' : 'Promo Warung' ?></small>
    <?php if ($diskonHariIni): ?>
      <div class="big"><?= $diskonHariIni['tipe'] === 'persen' ? esc($diskonHariIni['nilai']) . '%' : $rp($diskonHariIni['nilai']) ?></div>
      <p><strong><?= esc($diskonHariIni['nama']) ?></strong><?= !empty($diskonHariIni['menu_id']) ? ' untuk ' . esc($namaMenu[$diskonHariIni['menu_id']] ?? 'menu pilihan') : ' untuk semua menu' ?>. Berlaku <?= esc($tanggal($diskonHariIni['berlaku_sampai'])) ?>.</p>
    <?php else: ?>
      <div class="big">Promo</div><p>Belum ada diskon harian. Promo aktif akan tampil di bawah saat admin mengaktifkannya.</p>
    <?php endif; ?>
    <a class="discount-link" href="#menu">Lihat menu promo →</a>
  </aside>
</section>

<?php if ($promos): ?>
<section class="section" aria-labelledby="promo-title">
  <div class="section-head"><div><h2 id="promo-title">Promo aktif</h2><p>Potongan yang sedang berlaku di warung.</p></div></div>
  <div class="grid promo-grid" data-promo-grid>
  <?php foreach ($promos as $p): ?>
    <article class="card promo-card">
      <span class="badge"><?= $p['berlaku_mulai'] === $p['berlaku_sampai'] ? 'Diskon hari ini' : 'Promo aktif' ?></span>
      <h3><?= esc($p['nama']) ?></h3>
      <p class="price"><?= $p['tipe'] === 'persen' ? esc($p['nilai']) . '%' : $rp($p['nilai']) ?></p>
      <p class="muted"><?= !empty($p['menu_id']) ? 'Untuk ' . esc($namaMenu[$p['menu_id']] ?? 'menu pilihan') : 'Untuk semua menu' ?> · <?= esc($tanggal($p['berlaku_mulai'])) ?> s.d. <?= esc($tanggal($p['berlaku_sampai'])) ?><?= (int) $p['min_belanja'] > 0 ? ' · min. belanja ' . $rp($p['min_belanja']) : '' ?></p>
    </article>
  <?php endforeach; ?>
  </div>
</section>
<?php endif; ?>

<section class="section" id="menu" aria-labelledby="menu-title">
  <div class="section-head"><div><h2 id="menu-title">Menu &amp; harga</h2><p>Harga normal dan harga promo ditampilkan apa adanya.</p></div><span class="badge green"><?= count($menus) ?> menu tersedia</span></div>
  <form method="get" action="<?= site_url('pelanggan') ?>" class="card search-card" aria-label="Cari menu"><div class="form-grid">
    <label for="menu-q">Cari menu<input id="menu-q" type="search" name="q" value="<?= esc($q ?? '') ?>" placeholder="Nama atau deskripsi menu"></label>
    <label for="menu-kategori">Kategori<select id="menu-kategori" name="kategori"><option value="">Semua kategori</option>
    <?php foreach (($kategoriMenu ?? []) as $kat): ?><option value="<?= esc($kat) ?>" <?= ($kategoriTerpilih ?? '') === $kat ? 'selected' : '' ?>><?= esc($kat) ?></option><?php endforeach; ?></select></label>
  </div><div class="actions"><button class="btn" type="submit">Cari</button><?php if (!empty($q) || !empty($kategoriTerpilih)): ?><a class="btn soft" href="<?= site_url('pelanggan#menu') ?>">Reset</a><?php endif; ?></div></form>
  <?php if (!$menus): ?><div class="card empty">Tidak ada menu yang cocok dengan pencarian.</div><?php endif; ?>
  <div class="grid" data-menu-grid>
  <?php foreach ($menus as $m): $initial = strtoupper(substr(trim($m['nama']), 0, 1)); ?>
    <article class="card menu-card" data-kategori="<?= esc($m['kategori']) ?>">
      <div class="menu-visual" aria-hidden="true"><?= esc($initial) ?></div>
      <div><span class="badge"><?= esc($m['kategori']) ?></span><?php if (!empty($m['promo'])): ?> <span class="badge green"><?= esc($m['promo']['nama']) ?></span><?php endif; ?></div>
      <h3><?= esc($m['nama']) ?></h3>
      <p><?= esc($m['deskripsi'] ?: 'Menu Warung Bakso Gangsar.') ?></p>
      <div class="menu-foot">
        <?php if ($m['harga_promo'] < (int) $m['harga']): ?><div><span class="old"><?= $rp($m['harga']) ?></span><br><span class="price"><?= $rp($m['harga_promo']) ?></span></div><?php else: ?><span class="price"><?= $rp($m['harga']) ?></span><?php endif; ?>
        <span class="badge green">Tersedia</span>
      </div>
    </article>
  <?php endforeach; ?>
  </div>
</section>

<section class="section" id="point" aria-labelledby="point-title">
  <div class="section-head"><div><h2 id="point-title">Point &amp; voucher saya</h2><p>Saldo, syarat penukaran, masa berlaku, dan status voucher dalam satu halaman.</p></div></div>
  <?php if (!$user): ?>
    <div class="card"><h3>Masuk untuk melihat point</h3><p class="muted">Aturan saat ini: transaksi <?= $rp($aturan['rupiah_per_poin']) ?> = 1 point. Tukar <?= esc($aturan['poin_tukar']) ?> point menjadi voucher <?= $rp($aturan['nilai_voucher']) ?>.</p><a class="btn" href="<?= site_url('login') ?>">Masuk</a></div>
  <?php else: ?>
  <div class="loyalty-grid">
    <aside class="point-panel">
      <small>SALDO POINT</small>
      <div class="point-number"><?= number_format((int) $user['poin'], 0, ',', '.') ?> <span>point tersedia</span></div>
      <p><?= esc($aturan['poin_tukar']) ?> point = voucher <?= $rp($aturan['nilai_voucher']) ?><br>Transaksi <?= $rp($aturan['rupiah_per_poin']) ?> memperoleh 1 point.</p>
    </aside>
    <div class="card">
      <div class="voucher-top"><h3>Voucher saya</h3><span class="badge green"><?= $aktifVoucher ?> aktif</span></div>
      <?php if ($vouchers): ?><div data-voucher-list><?php foreach ($vouchers as $v): ?>
        <article class="voucher-card" data-status="<?= esc($v['status']) ?>">
          <div class="voucher-top"><span class="voucher-code"><?= esc($v['kode']) ?></span><span class="badge <?= $v['status'] === 'belum_dipakai' ? 'green' : 'gray' ?>"><?= esc(str_replace('_', ' ', $v['status'])) ?></span></div>
          <p class="muted">Potongan <?= $rp($v['nilai']) ?> · min. belanja <?= $rp($v['min_belanja']) ?> · berlaku s.d. <?= esc($tanggal($v['berlaku_sampai'])) ?></p>
        </article>
      <?php endforeach; ?></div><?php else: ?><p class="muted">Belum ada voucher. Tukar point untuk membuat voucher pertamamu.</p><?php endif; ?>
      <div class="actions">
        <form method="post" action="<?= site_url('pelanggan/tukar-poin') ?>"><?= csrf_field() ?><button class="btn" type="submit">Tukar <?= esc($aturan['poin_tukar']) ?> Point</button></form>
        <span class="small muted">Voucher baru berlaku <?= esc($aturan['masa_berlaku_hari']) ?> hari, min. belanja <?= $rp($aturan['min_belanja_voucher']) ?>.</span>
      </div>
    </div>
  </div>
  <?php endif; ?>
</section>

<div class="history-profile section">
  <section id="riwayat" aria-labelledby="riwayat-title">
    <div class="section-head"><div><h2 id="riwayat-title">Riwayat pembelian</h2><p>Transaksi yang dicatat admin di warung.</p></div></div>
    <?php if (!$user): ?><div class="card empty">Masuk untuk melihat riwayat pembelianmu.</div>
    <?php elseif (!$transaksi): ?><div class="card empty">Belum ada transaksi yang dicatat admin.</div>
    <?php else: ?><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Menu</th><th>Total</th><th>Diskon</th><th>Point</th></tr></thead><tbody>
      <?php foreach ($transaksi as $t): ?><tr>
        <td><strong><?= esc($tanggal($t['created_at'])) ?></strong><br><span class="small muted"><?= esc($t['kode']) ?></span></td>
        <td><?php foreach ($detail[$t['id']] ?? [] as $d): ?><?= esc($d['nama_menu']) ?> ×<?= esc($d['qty']) ?><br><?php endforeach; ?></td>
        <td><?= $rp($t['total_bayar']) ?><br><a href="<?= site_url('transaksi/' . $t['id'] . '/struk') ?>">Lihat struk</a></td><td><?= $rp((int) $t['diskon_promo'] + (int) $t['diskon_voucher']) ?></td><td><strong>+<?= esc($t['poin_didapat']) ?></strong></td>
      </tr><?php endforeach; ?>
    </tbody></table></div><?php endif; ?>
  </section>

  <section class="card" id="profil" aria-labelledby="profil-title">
    <h2 id="profil-title">Profil pelanggan</h2>
    <?php if (!$user): ?><p class="muted">Masuk untuk mengelola profil.</p><a class="btn" href="<?= site_url('login') ?>">Masuk</a>
    <?php else: ?>
    <form method="post" action="<?= site_url('pelanggan/profil') ?>"><?= csrf_field() ?>
      <label for="profil-nama">Nama<input id="profil-nama" name="nama" value="<?= esc($user['nama']) ?>" required autocomplete="name"></label>
      <label for="profil-hp">Nomor HP<input id="profil-hp" name="no_hp" value="<?= esc($user['no_hp'] ?? '') ?>" autocomplete="tel" placeholder="08xxxxxxxxxx"></label>
      <label for="profil-alamat">Alamat<textarea id="profil-alamat" name="alamat" autocomplete="street-address"><?= esc($user['alamat'] ?? '') ?></textarea></label>
      <button class="btn" type="submit">Simpan Profil</button>
    </form>
    <h3>Ganti kata sandi</h3>
    <form method="post" action="<?= site_url('pelanggan/ganti-password') ?>"><?= csrf_field() ?>
      <label for="password-lama">Kata sandi saat ini<input id="password-lama" type="password" name="password_lama" autocomplete="current-password" required></label>
      <label for="password-baru">Kata sandi baru<input id="password-baru" type="password" name="password_baru" autocomplete="new-password" placeholder="Minimal 8 karakter" required></label>
      <label for="konfirmasi-password">Konfirmasi kata sandi baru<input id="konfirmasi-password" type="password" name="konfirmasi_password" autocomplete="new-password" required></label>
      <button class="btn" type="submit">Ganti Kata Sandi</button>
    </form>
    <?php endif; ?>
  </section>
</div>
<section class="section" id="mutasi" aria-labelledby="mutasi-title">
  <div class="section-head"><div><h2 id="mutasi-title">Mutasi point saya</h2><p>Point masuk dan keluar beserta transaksi terkaitnya.</p></div></div>
  <?php if (!$user): ?><div class="card empty">Masuk untuk melihat mutasi pointmu.</div>
  <?php elseif (empty($mutasi)): ?><div class="card empty">Belum ada mutasi point.</div>
  <?php else: ?><div class="table-wrap"><table><thead><tr><th>Tanggal</th><th>Jenis</th><th>Point</th><th>Keterangan</th><th>Transaksi</th></tr></thead><tbody>
    <?php foreach ($mutasi as $r): ?><tr>
      <td><?= esc($tanggal($r['created_at'])) ?></td>
      <td><span class="badge <?= $r['tipe'] === 'redeem' ? 'gray' : 'green' ?>"><?= esc($r['tipe']) ?></span></td>
      <td><strong><?= $r['tipe'] === 'redeem' ? '-' : '+' ?><?= esc($r['jumlah_poin']) ?></strong></td>
      <td><?= esc($r['keterangan']) ?></td>
      <td><?= !empty($r['kode_transaksi']) ? esc($r['kode_transaksi']) : '-' ?></td>
    </tr><?php endforeach; ?>
  </tbody></table></div><?php endif; ?>
</section>

<section class="section" id="kritik" aria-labelledby="kritik-title">
  <div class="section-head"><div><h2 id="kritik-title">Kritik &amp; saran</h2><p>Sampaikan masukan untuk Warung Bakso Gangsar; admin akan menanggapinya di sini.</p></div></div>
  <?php if (!$user): ?><div class="card empty">Masuk untuk mengirim kritik &amp; saran.</div>
  <?php else: ?>
  <div class="card">
    <form method="post" action="<?= site_url('pelanggan/kritik-saran') ?>"><?= csrf_field() ?>
      <label for="kritik-subjek">Subjek<input id="kritik-subjek" name="subjek" maxlength="100" required placeholder="Mis. Rasa kuah, kebersihan, pelayanan"></label>
      <label for="kritik-pesan">Pesan<textarea id="kritik-pesan" name="pesan" maxlength="2000" required></textarea></label>
      <button class="btn" type="submit">Kirim Kritik &amp; Saran</button>
    </form>
  </div>
  <div class="kritik-list" data-kritik-list><?php foreach (($kritik ?? []) as $k): ?>
  <article class="card">
    <div class="voucher-top"><strong><?= esc($k['subjek']) ?></strong><span class="badge <?= $k['status'] === 'ditanggapi' ? 'green' : 'gray' ?>"><?= esc($k['status']) ?></span></div>
    <p><?= esc($k['pesan']) ?></p>
    <p class="small muted"><?= esc($tanggal($k['created_at'])) ?></p>
    <?php if (!empty($k['balasan_admin'])): ?><p><strong>Tanggapan admin:</strong> <?= esc($k['balasan_admin']) ?></p><?php endif; ?>
  </article>
  <?php endforeach; ?></div>
  <?php endif; ?>
</section>
<?= $this->endSection() ?>
