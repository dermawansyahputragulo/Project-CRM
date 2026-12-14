<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title"><?= esc($title) ?></h1>
        <p class="page-subtitle"><?= esc($subtitle) ?></p>
    </div>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card-body">
        <h5 class="card-title mb-3">Ulasan &amp; Tiket Pelanggan</h5>
        <?php if (!empty($interaksi)): ?>
            <div class="row g-3">
                <?php foreach ($interaksi as $it): ?>
                    <div class="col-12">
                        <div class="border rounded p-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div>
                                    <strong><?= esc($it['nama_pelanggan']) ?></strong>
                                    <span class="badge bg-secondary ms-1"><?= esc($it['tier'] ?? 'Bronze') ?></span>
                                    <span class="badge bg-info text-dark ms-1"><?= esc($it['kategori']) ?></span>
                                    <?php if (!empty($it['kode_pesanan'])): ?>
                                        <small class="text-muted ms-2">Invoice: <?= esc($it['kode_pesanan']) ?></small>
                                    <?php endif; ?>
                                </div>
                                <span class="badge bg-warning text-dark"><?= esc($it['status']) ?></span>
                            </div>
                            <p class="mb-2"><?= esc($it['pesan']) ?></p>

                            <?= form_open('admin/interaksi/balas/' . $it['id'], ['class' => 'row g-2 align-items-center']) ?>
                                <?= csrf_field() ?>
                                <div class="col-md-7">
                                    <input type="text" name="balasan_admin" class="form-control form-control-sm"
                                           placeholder="Tulis balasan untuk pelanggan" value="<?= esc($it['balasan_admin'] ?? '') ?>" required>
                                </div>
                                <div class="col-md-3">
                                    <select name="status" class="form-select form-select-sm">
                                        <option value="Ditanggapi" <?= $it['status'] === 'Ditanggapi' ? 'selected' : '' ?>>Ditanggapi</option>
                                        <option value="Selesai" <?= $it['status'] === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button type="submit" class="btn btn-sm btn-primary w-100">Kirim</button>
                                </div>
                            <?= form_close() ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="text-muted mb-0">Belum ada ulasan atau interaksi CRM dari pelanggan.</p>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>
