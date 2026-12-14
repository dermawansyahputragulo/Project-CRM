<?= $this->extend('layout/main');?>

<?= $this->section('content');?>
<?php
// Error validasi dari controller (flashdata 'gagal'), dibaca sekali saja
$errors = session()->getFlashdata('gagal') ?? [];
$gambarNow = $produk['gambar'] ?: 'noimage.jpg';
?>

<!-- START: Page Header Banner -->
<div class="page-header">
      <div>
        <h1 class="page-title"><?= $title ?? 'Upload Gambar Produk' ?></h1>
        <p class="page-subtitle">Pilih gambar baru untuk produk ini, lalu klik Proses</p>
      </div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-decoration-none text-muted-green">Home</a></li>
          <li class="breadcrumb-item"><a href="<?= site_url('produk') ?>" class="text-decoration-none text-muted-green">Data Produk</a></li>
          <li class="breadcrumb-item active text-main" aria-current="page">Upload Gambar</li>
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
                    <h4 class="card-title mb-0">Form Upload Gambar</h4>
                    <a href="<?= site_url('produk') ?>" title="Kembali ke Data Produk" class="btn btn-sm btn-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>

                <!-- Form Start -->
                <?= form_open_multipart('proses-upload-produk/' . $produk['id'], ['novalidate' => 'novalidate']) ?>
                    <?= csrf_field() ?>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="kode" class="form-label fw-semibold">Kode produk</label>
                            <input type="text" class="form-control" id="kode"
                                   value="<?= esc($produk['kdproduk']) ?>" readonly>
                        </div>

                        <div class="col-md-8 mb-3">
                            <label for="nama" class="form-label fw-semibold">Nama produk</label>
                            <input type="text" class="form-control" id="nama"
                                   value="<?= esc($produk['nmproduk']) ?>" readonly>
                        </div>

                        <div class="col-12 mb-2">
                            <label for="gambar" class="form-label fw-semibold">Pilih gambar <span class="text-danger">*</span></label>
                            <div class="d-flex align-items-start gap-3">
                                <img id="previewGambar"
                                     src="<?= base_url('uploads/produk/' . $gambarNow) ?>"
                                     alt="Gambar produk"
                                     class="rounded border"
                                     style="width:112px;height:112px;object-fit:cover"
                                     onerror="this.classList.add('d-none')">
                                <div class="flex-grow-1">
                                    <div class="mb-2">
                                        <span class="text-muted small">Gambar saat ini:</span>
                                        <span class="badge text-bg-light border"><?= esc($gambarNow) ?></span>
                                    </div>
                                    <input type="file"
                                           class="form-control <?= isset($errors['gambar']) ? 'is-invalid' : '' ?>"
                                           id="gambar" name="gambar" accept="image/png, image/jpeg, image/webp">
                                    <div class="form-text">Format JPG, JPEG, PNG, atau WEBP (otomatis dikonversi ke .webp), maksimal 2 MB.</div>
                                    <div class="text-danger small mt-1 d-none" id="gambarError"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="mt-4 mb-4">

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-end gap-2">
                        <a href="<?= site_url('produk') ?>" class="btn btn-outline-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">Proses</button>
                    </div>
                <?= form_close() ?>
                <!-- Form End -->
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var fileIn  = document.getElementById('gambar');
    var preview = document.getElementById('previewGambar');
    var errBox  = document.getElementById('gambarError');
    var oldSrc  = preview.getAttribute('src');

    // Pratinjau gambar baru + cek ukuran maksimal 2 MB
    fileIn.addEventListener('change', function () {
        errBox.classList.add('d-none');
        var f = fileIn.files[0];

        // Tidak ada file dipilih: kembali ke gambar lama
        if (!f) { preview.src = oldSrc; preview.classList.remove('d-none'); return; }

        if (f.size > 2 * 1024 * 1024) {
            errBox.textContent = 'Ukuran gambar melebihi 2 MB. Pilih file yang lebih kecil.';
            errBox.classList.remove('d-none');
            fileIn.value = '';
            preview.src = oldSrc;
            return;
        }
        preview.src = URL.createObjectURL(f);
        preview.classList.remove('d-none');
    });
})();
</script>
<?= $this->endSection() ?>
