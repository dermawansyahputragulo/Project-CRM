<?= $this->extend('layout/main');?>

<?= $this->section('content');?>
<?php
// Error validasi dari controller (flashdata 'gagal'), dibaca sekali saja
$errors = session()->getFlashdata('gagal') ?? [];

// Pilihan opsi dropdown
$kategoriList = ['Atasan', 'Bawahan', 'Outerwear', 'Aksesoris', 'Alas Kaki'];
$satuanList   = ['pcs' => 'Pcs', 'pasang' => 'Pasang', 'set' => 'Set', 'lusin' => 'Lusin'];
?>

<style>
    .form-section-title { font-size: 1rem; font-weight: 600; margin-bottom: .25rem; }
    .form-section-desc  { font-size: .85rem; color: var(--bs-secondary-color, #6c757d); margin-bottom: 1rem; }
    .img-preview { width: 112px; height: 112px; object-fit: cover; }
</style>

<!-- START: Page Header Banner -->
<div class="page-header">
      <div>
        <h1 class="page-title"><?= $title ?? 'Tambah Data Produk' ?></h1>
        <p class="page-subtitle"><?= $subtitle ?? 'Silakan lengkapi form di bawah untuk menambah produk baru' ?></p>
      </div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-decoration-none text-muted-green">Home</a></li>
          <li class="breadcrumb-item"><a href="<?= site_url('produk') ?>" class="text-decoration-none text-muted-green">Data Produk</a></li>
          <li class="breadcrumb-item active text-main" aria-current="page">Tambah Data</li>
        </ol>
      </nav>
</div>
<!-- END: Page Header Banner -->

<div class="row">
    <div class="col-12">
        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger" role="alert">
                <?php foreach ($errors as $error): ?>
                    <?= esc($error) ?><br>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h4 class="card-title mb-0">Form Tambah Produk</h4>
                    <a href="<?= site_url('produk') ?>" title="Kembali ke Data Produk" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Form Start -->
                <?= form_open_multipart('proses-tambah-produk', ['novalidate' => 'novalidate']) ?>
                    <?= csrf_field() ?>

                    <!-- Bagian 1: Informasi produk -->
                    <div class="form-section-title">Informasi produk</div>
                    <div class="form-section-desc">Kode dan nama dipakai untuk mengenali produk di daftar.</div>
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="kode" class="form-label fw-semibold">Kode produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= isset($errors['kode']) ? 'is-invalid' : '' ?>"
                                   id="kode" name="kode" maxlength="10" placeholder="Misal: KP-006"
                                   value="<?= esc(old('kode')) ?>">
                            <div class="invalid-feedback"><?= esc($errors['kode'] ?? 'Kode produk wajib diisi (maks. 10 karakter).') ?></div>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama produk <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                                   id="nama" name="nama" placeholder="Misal: Kemeja Flanel Lengan Panjang"
                                   value="<?= esc(old('nama')) ?>">
                            <div class="invalid-feedback"><?= esc($errors['nama'] ?? 'Nama produk wajib diisi.') ?></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="kategori" class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                            <select class="form-select <?= isset($errors['kategori']) ? 'is-invalid' : '' ?>"
                                    id="kategori" name="kategori">
                                <option value="" disabled <?= old('kategori') ? '' : 'selected' ?>>Pilih kategori</option>
                                <?php foreach ($kategoriList as $kat): ?>
                                    <option value="<?= esc($kat) ?>" <?= old('kategori') === $kat ? 'selected' : '' ?>><?= esc($kat) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= esc($errors['kategori'] ?? 'Pilih kategori produk.') ?></div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="satuan" class="form-label fw-semibold">Satuan <span class="text-danger">*</span></label>
                            <select class="form-select <?= isset($errors['satuan']) ? 'is-invalid' : '' ?>"
                                    id="satuan" name="satuan">
                                <option value="" disabled <?= old('satuan') ? '' : 'selected' ?>>Pilih satuan</option>
                                <?php foreach ($satuanList as $val => $label): ?>
                                    <option value="<?= esc($val) ?>" <?= old('satuan') === $val ? 'selected' : '' ?>><?= esc($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback"><?= esc($errors['satuan'] ?? 'Pilih satuan produk.') ?></div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Bagian 2: Stok dan harga -->
                    <div class="form-section-title">Stok dan harga</div>
                    <div class="form-section-desc">Isi dengan angka saja, tanpa titik atau koma.</div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="stok" class="form-label fw-semibold">Stok <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <input type="number" class="form-control <?= isset($errors['stok']) ? 'is-invalid' : '' ?>"
                                       id="stok" name="stok" placeholder="0" min="0"
                                       value="<?= esc(old('stok')) ?>">
                                <span class="input-group-text" id="stokSatuan"><?= esc($satuanList[old('satuan')] ?? 'Satuan') ?></span>
                                <div class="invalid-feedback"><?= esc($errors['stok'] ?? 'Stok wajib diisi.') ?></div>
                            </div>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="harga" class="form-label fw-semibold">Harga per satuan <span class="text-danger">*</span></label>
                            <div class="input-group has-validation">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>"
                                       id="harga" name="harga" placeholder="0" min="0"
                                       value="<?= esc(old('harga')) ?>">
                                <div class="invalid-feedback"><?= esc($errors['harga'] ?? 'Harga wajib diisi dengan angka.') ?></div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">

                    <!-- Bagian 3: Deskripsi dan gambar -->
                    <div class="form-section-title">Deskripsi dan gambar</div>
                    <div class="form-section-desc">Jelaskan bahan, ukuran, atau keunggulan produk.</div>
                    <div class="row">
                        <div class="col-12 mb-3">
                            <label for="deskripsi" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
                            <textarea class="form-control <?= isset($errors['deskripsi']) ? 'is-invalid' : '' ?>"
                                      id="deskripsi" name="deskripsi" rows="4"
                                      placeholder="Misal: Kemeja flanel bahan katun lembut, nyaman dipakai seharian."><?= esc(old('deskripsi')) ?></textarea>
                            <div class="invalid-feedback"><?= esc($errors['deskripsi'] ?? 'Deskripsi wajib diisi.') ?></div>
                        </div>
                    </div>

                    <hr class="mt-4 mb-4">

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end gap-2">
                        <button type="reset" class="btn btn-outline-secondary" id="btnReset">Kosongkan form</button>
                        <button type="submit" class="btn btn-primary">Simpan produk</button>
                    </div>
                <?= form_close() ?>
                <!-- Form End -->
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var satuan   = document.getElementById('satuan');
    var stokUnit = document.getElementById('stokSatuan');
    var fileIn   = document.getElementById('gambar');
    var preview  = document.getElementById('previewGambar');
    var errBox   = document.getElementById('gambarError');

    // Label di samping kolom stok ikut berubah sesuai satuan yang dipilih
    satuan.addEventListener('change', function () {
        stokUnit.textContent = satuan.options[satuan.selectedIndex].text;
    });

    // Pratinjau gambar + cek ukuran maksimal 2 MB
    fileIn.addEventListener('change', function () {
        errBox.classList.add('d-none');
        var f = fileIn.files[0];
        if (!f) { preview.classList.add('d-none'); return; }
        if (f.size > 2 * 1024 * 1024) {
            errBox.textContent = 'Ukuran gambar melebihi 2 MB. Pilih file yang lebih kecil.';
            errBox.classList.remove('d-none');
            fileIn.value = '';
            preview.classList.add('d-none');
            return;
        }
        preview.src = URL.createObjectURL(f);
        preview.classList.remove('d-none');
    });

    // Saat form dikosongkan, pratinjau dan label stok ikut kembali
    document.getElementById('btnReset').addEventListener('click', function () {
        preview.classList.add('d-none');
        errBox.classList.add('d-none');
        stokUnit.textContent = 'Satuan';
    });
})();
</script>
<?= $this->endSection() ?>
