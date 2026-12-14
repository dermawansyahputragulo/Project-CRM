<?= $this->extend('crm/layout') ?><?= $this->section('content') ?>
<?php
$rp = static fn($n) => 'Rp' . number_format((int) $n, 0, ',', '.');
$tanggal = static fn($d) => $d ? date('d M Y', strtotime($d)) : '-';
$namaMenu = array_column($menus, 'nama', 'id');
$hargaPromo = [];
foreach ($menus as $m) {
    $best = (int) $m['harga'];
    foreach ($promos as $p) {
        if ($p['aktif'] !== 'Y' || $p['berlaku_mulai'] > date('Y-m-d') || $p['berlaku_sampai'] < date('Y-m-d')) continue;
        if (!empty($p['menu_id']) && (int) $p['menu_id'] !== (int) $m['id']) continue;
        $potong = $p['tipe'] === 'persen' ? (int) round($m['harga'] * $p['nilai'] / 100) : (int) $p['nilai'];
        $best = min($best, max(0, (int) $m['harga'] - $potong));
    }
    $hargaPromo[$m['id']] = $best;
}
$diskonHariIni = null;
foreach ($promos as $p) { if ($p['aktif'] === 'Y' && $p['berlaku_mulai'] === date('Y-m-d') && $p['berlaku_sampai'] === date('Y-m-d')) { $diskonHariIni = $p; break; } }
$semuaVoucher = [];
foreach ($pelanggan as $p) foreach ($vouchers[$p['id']] ?? [] as $v) $semuaVoucher[] = $v + ['nama_pelanggan' => $p['nama']];
?>
<section id="dashboard">
  <div class="page-title"><div><h1>Dashboard Admin</h1><p>Kelola menu, promosi, pelanggan, transaksi warung, point, dan voucher.</p></div><span class="scrum-pill">SCRUM-43</span></div>
  <div class="grid-4">
    <div class="stat-card"><span>Total penjualan</span><div class="stat"><?= $rp($ringkasan['penjualan']) ?></div></div>
    <div class="stat-card"><span>Transaksi</span><div class="stat"><?= esc($ringkasan['transaksi']) ?></div></div>
    <div class="stat-card"><span>Pelanggan</span><div class="stat"><?= esc($ringkasan['pelanggan']) ?></div></div>
    <div class="stat-card"><span>Voucher aktif</span><div class="stat"><?= esc($ringkasan['voucher_aktif']) ?></div></div>
  </div>
</section>

<section class="admin-section" id="menu" aria-labelledby="menu-title">
  <div class="page-title"><div><h1 id="menu-title">Menu &amp; harga</h1><p>Kelola daftar menu, harga normal, ketersediaan, dan menu yang sedang didiskon.</p></div><a class="btn" href="#tambah-menu">+ Tambah Menu</a></div>
  <div class="table-wrap"><table><thead><tr><th>Menu</th><th>Kategori</th><th>Harga</th><th>Harga Promo</th><th>Status</th><th>Ubah harga/status</th></tr></thead><tbody>
  <?php foreach ($menus as $m): ?><tr>
    <td><strong><?= esc($m['nama']) ?></strong><br><span class="small muted"><?= esc($m['kode']) ?></span></td>
    <td><?= esc($m['kategori']) ?></td><td><?= $rp($m['harga']) ?></td>
    <td><?= $hargaPromo[$m['id']] < (int) $m['harga'] ? '<strong>' . $rp($hargaPromo[$m['id']]) . '</strong>' : '—' ?></td>
    <td><span class="badge <?= $m['aktif'] === 'Y' ? 'green' : 'gray' ?>"><?= $m['aktif'] === 'Y' ? 'Aktif' : 'Tidak aktif' ?></span></td>
    <td><form class="inline-form" method="post" action="<?= site_url('admin/menu') ?>"><?= csrf_field() ?>
      <input type="hidden" name="id" value="<?= esc($m['id']) ?>"><input type="hidden" name="kode" value="<?= esc($m['kode']) ?>">
      <input type="hidden" name="nama" value="<?= esc($m['nama']) ?>"><input type="hidden" name="kategori" value="<?= esc($m['kategori']) ?>">
      <input type="hidden" name="deskripsi" value="<?= esc($m['deskripsi'] ?? '') ?>">
      <label>Harga <?= esc($m['nama']) ?><input type="number" min="0" name="harga" value="<?= esc($m['harga']) ?>"></label>
      <label>Status<select name="aktif"><option value="Y" <?= $m['aktif'] === 'Y' ? 'selected' : '' ?>>Aktif</option><option value="N" <?= $m['aktif'] === 'N' ? 'selected' : '' ?>>Tidak aktif</option></select></label>
      <button class="btn small-btn" type="submit">Simpan</button></form></td>
  </tr><?php endforeach; ?>
  </tbody></table></div>

  <div class="card admin-section" id="tambah-menu">
    <h2>Tambah menu</h2>
    <form method="post" action="<?= site_url('admin/menu') ?>"><?= csrf_field() ?><div class="form-grid">
      <label for="menu-kode">Kode<input id="menu-kode" name="kode" required placeholder="BG-001"></label>
      <label for="menu-nama">Nama menu<input id="menu-nama" name="nama" required></label>
      <label for="menu-kategori">Kategori<input id="menu-kategori" name="kategori" required placeholder="Bakso"></label>
      <label for="menu-harga">Harga<input id="menu-harga" type="number" min="0" name="harga" required></label>
      <label for="menu-status">Status<select id="menu-status" name="aktif"><option value="Y">Aktif</option><option value="N">Tidak aktif</option></select></label>
      <label for="menu-deskripsi">Deskripsi<input id="menu-deskripsi" name="deskripsi"></label>
    </div><button class="btn" type="submit">Tambah Menu</button></form>
  </div>
</section>

<section class="admin-section" id="promo" aria-labelledby="promo-title">
  <div class="promo-layout">
    <div class="card">
      <h2 id="promo-title">Promosi aktif</h2>
      <p class="muted">Untuk diskon harian, isi tanggal mulai dan selesai pada hari yang sama.</p>
      <form method="post" action="<?= site_url('admin/promo') ?>"><?= csrf_field() ?><div class="form-grid">
        <label class="wide" for="promo-nama">Nama promo<input id="promo-nama" name="nama" required placeholder="Diskon Hari Ini"></label>
        <label class="wide" for="promo-menu">Menu sasaran<select id="promo-menu" name="menu_id"><option value="">Semua menu</option><?php foreach ($menus as $m): ?><option value="<?= esc($m['id']) ?>"><?= esc($m['nama']) ?></option><?php endforeach; ?></select></label>
        <label for="promo-tipe">Tipe<select id="promo-tipe" name="tipe"><option value="persen">Persen</option><option value="nominal">Nominal</option></select></label>
        <label for="promo-nilai">Nilai<input id="promo-nilai" type="number" min="1" name="nilai" required></label>
        <label for="promo-min">Min. belanja<input id="promo-min" type="number" min="0" name="min_belanja" value="0"></label>
        <label for="promo-status">Status<select id="promo-status" name="aktif"><option value="Y">Aktif</option><option value="N">Tidak aktif</option></select></label>
        <label for="promo-mulai">Periode mulai<input id="promo-mulai" type="date" name="berlaku_mulai" value="<?= date('Y-m-d') ?>" required></label>
        <label for="promo-selesai">Periode selesai<input id="promo-selesai" type="date" name="berlaku_sampai" value="<?= date('Y-m-d') ?>" required></label>
      </div><button class="btn" type="submit">Simpan Promosi</button></form>
    </div>
    <aside class="daily-panel" aria-label="Diskon harian">
      <h2>Diskon harian</h2>
      <?php if ($diskonHariIni): ?>
        <div class="big"><?= $diskonHariIni['tipe'] === 'persen' ? esc($diskonHariIni['nilai']) . '%' : $rp($diskonHariIni['nilai']) ?></div>
        <p>Berlaku untuk <?= !empty($diskonHariIni['menu_id']) ? esc($namaMenu[$diskonHariIni['menu_id']] ?? 'menu pilihan') : 'semua menu' ?>.<br>Promo otomatis berhenti setelah periode selesai.</p>
      <?php else: ?><div class="big">0%</div><p>Belum ada diskon harian aktif hari ini. Buat promosi satu hari dari form di samping.</p><?php endif; ?>
      <a class="btn" href="#promo-nama">Buat Diskon Hari Ini</a>
    </aside>
  </div>
  <div class="table-wrap admin-section"><table><thead><tr><th>Nama</th><th>Menu</th><th>Potongan</th><th>Periode</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($promos as $p): ?><tr><td><strong><?= esc($p['nama']) ?></strong></td><td><?= esc($p['menu_id'] ? ($namaMenu[$p['menu_id']] ?? '-') : 'Semua menu') ?></td>
    <td><?= $p['tipe'] === 'persen' ? esc($p['nilai']) . '%' : $rp($p['nilai']) ?></td><td><?= esc($tanggal($p['berlaku_mulai'])) ?> s.d. <?= esc($tanggal($p['berlaku_sampai'])) ?></td>
    <td><span class="badge <?= $p['aktif'] === 'Y' ? 'green' : 'gray' ?>"><?= $p['aktif'] === 'Y' ? 'Aktif' : 'Tidak aktif' ?></span></td></tr><?php endforeach; ?>
  </tbody></table></div>
</section>

<section class="admin-section" id="transaksi" aria-labelledby="transaksi-title">
  <div class="grid-2">
    <div class="card">
      <h2 id="transaksi-title">Catat transaksi di warung</h2>
      <p class="muted">Pilih pelanggan dan jumlah menu. Diskon promo, voucher, total, dan point dihitung sistem.</p>
      <form method="post" action="<?= site_url('admin/transaksi') ?>"><?= csrf_field() ?>
        <label for="trx-pelanggan">Pelanggan<select id="trx-pelanggan" name="user_id" required><option value="">— pilih pelanggan —</option>
        <?php foreach ($pelanggan as $p): ?><option value="<?= esc($p['id']) ?>"><?= esc($p['nama']) ?> (<?= esc($p['no_hp'] ?? '-') ?> · <?= esc($p['poin']) ?> point)</option><?php endforeach; ?></select></label>
        <div class="qty-grid"><?php foreach ($menus as $m): if ($m['aktif'] !== 'Y') continue; ?>
          <div class="qty-item"><strong><?= esc($m['nama']) ?></strong><span><?= $rp($hargaPromo[$m['id']]) ?><?= $hargaPromo[$m['id']] < (int) $m['harga'] ? ' · promo' : '' ?></span>
          <label for="qty-<?= esc($m['id']) ?>">Jumlah<input id="qty-<?= esc($m['id']) ?>" type="number" min="0" value="0" name="qty[<?= esc($m['id']) ?>]"></label></div>
        <?php endforeach; ?></div>
        <label for="trx-voucher">Voucher pelanggan (opsional)<select id="trx-voucher" name="voucher_id"><option value="">— tanpa voucher —</option>
        <?php foreach ($pelanggan as $p): foreach ($vouchers[$p['id']] ?? [] as $v): if ($v['status'] !== 'belum_dipakai') continue; ?>
          <option value="<?= esc($v['id']) ?>"><?= esc($p['nama']) ?> · <?= esc($v['kode']) ?> · <?= $rp($v['nilai']) ?> · min. <?= $rp($v['min_belanja']) ?> · s.d. <?= esc($tanggal($v['berlaku_sampai'])) ?></option>
        <?php endforeach; endforeach; ?></select></label>
        <button class="btn" type="submit">Simpan Transaksi</button>
      </form>
    </div>
    <div class="card" id="aturan">
      <h2>Aturan point &amp; voucher</h2>
      <p class="muted">Angka ini dipakai untuk perolehan point dan penukaran voucher pelanggan.</p>
      <form method="post" action="<?= site_url('admin/aturan') ?>"><?= csrf_field() ?><div class="form-grid">
        <label for="aturan-rupiah">Rupiah per 1 point<input id="aturan-rupiah" type="number" name="rupiah_per_poin" value="<?= esc($aturan['rupiah_per_poin']) ?>"></label>
        <label for="aturan-tukar">Point untuk tukar<input id="aturan-tukar" type="number" name="poin_tukar" value="<?= esc($aturan['poin_tukar']) ?>"></label>
        <label for="aturan-nilai">Nilai voucher<input id="aturan-nilai" type="number" name="nilai_voucher" value="<?= esc($aturan['nilai_voucher']) ?>"></label>
        <label for="aturan-min">Min. belanja voucher<input id="aturan-min" type="number" name="min_belanja_voucher" value="<?= esc($aturan['min_belanja_voucher']) ?>"></label>
        <label for="aturan-masa">Masa berlaku (hari)<input id="aturan-masa" type="number" name="masa_berlaku_hari" value="<?= esc($aturan['masa_berlaku_hari']) ?>"></label>
      </div><button class="btn" type="submit">Simpan Aturan</button></form>
      <div class="voucher-card"><strong><?= esc($aturan['poin_tukar']) ?> point = voucher <?= $rp($aturan['nilai_voucher']) ?></strong><p class="muted">Min. belanja <?= $rp($aturan['min_belanja_voucher']) ?> · berlaku <?= esc($aturan['masa_berlaku_hari']) ?> hari.</p></div>
    </div>
  </div>
  <div class="card admin-section"><h2>Transaksi terakhir</h2><div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Subtotal</th><th>Diskon promo</th><th>Voucher</th><th>Total</th><th>Point</th></tr></thead><tbody>
  <?php foreach ($transaksi as $t): ?><tr><td><strong><?= esc($t['kode']) ?></strong></td><td><?= esc($t['nama_pelanggan']) ?></td><td><?= $rp($t['subtotal']) ?></td><td><?= $rp($t['diskon_promo']) ?></td><td><?= $rp($t['diskon_voucher']) ?></td><td><strong><?= $rp($t['total_bayar']) ?></strong></td><td>+<?= esc($t['poin_didapat']) ?></td></tr><?php endforeach; ?>
  <?php if (!$transaksi): ?><tr><td colspan="7" class="empty">Belum ada transaksi.</td></tr><?php endif; ?>
  </tbody></table></div></div>
</section>

<section class="admin-section" id="pelanggan" aria-labelledby="pelanggan-title">
  <div class="page-title"><div><h1 id="pelanggan-title">Data pelanggan</h1><p>Saldo point, total belanja, dan voucher aktif pelanggan.</p></div></div>
  <div class="table-wrap"><table><thead><tr><th>Nama</th><th>No. HP</th><th>Alamat</th><th>Point</th><th>Total belanja</th><th>Voucher aktif</th></tr></thead><tbody>
  <?php foreach ($pelanggan as $p): $aktif = array_filter($vouchers[$p['id']] ?? [], static fn($v) => $v['status'] === 'belum_dipakai'); ?>
    <tr><td><strong><?= esc($p['nama']) ?></strong></td><td><?= esc($p['no_hp'] ?? '-') ?></td><td><?= esc($p['alamat'] ?? '-') ?></td><td><?= esc($p['poin']) ?></td><td><?= $rp($p['total_belanja'] ?? 0) ?></td><td><?= count($aktif) ?></td></tr>
  <?php endforeach; ?></tbody></table></div>
</section>

<section class="admin-section" id="voucher" aria-labelledby="voucher-title">
  <div class="page-title"><div><h1 id="voucher-title">Voucher pelanggan</h1><p>Kode, syarat, masa berlaku, dan status penggunaan voucher.</p></div></div>
  <div class="table-wrap"><table><thead><tr><th>Kode</th><th>Pelanggan</th><th>Nilai</th><th>Min. belanja</th><th>Berlaku sampai</th><th>Status</th></tr></thead><tbody>
  <?php foreach ($semuaVoucher as $v): ?><tr><td><strong><?= esc($v['kode']) ?></strong></td><td><?= esc($v['nama_pelanggan']) ?></td><td><?= $rp($v['nilai']) ?></td><td><?= $rp($v['min_belanja']) ?></td><td><?= esc($tanggal($v['berlaku_sampai'])) ?></td>
    <td><span class="badge <?= $v['status'] === 'belum_dipakai' ? 'green' : 'gray' ?>"><?= esc(str_replace('_', ' ', $v['status'])) ?></span></td></tr><?php endforeach; ?>
  <?php if (!$semuaVoucher): ?><tr><td colspan="6" class="empty">Belum ada voucher pelanggan.</td></tr><?php endif; ?>
  </tbody></table></div>
</section>
<?= $this->endSection() ?>
