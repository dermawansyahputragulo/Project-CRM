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
<?php if (session()->getFlashdata('gagal')): ?>
    <div class="alert alert-danger">
        <?php foreach ((array) session()->getFlashdata('gagal') as $e): ?>
            <?= esc($e) ?><br>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Buat Kupon Baru</h5>
                <?= form_open('admin/kupon/simpan') ?>
                    <?= csrf_field() ?>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Kode Kupon</label>
                        <input type="text" name="kode" class="form-control text-uppercase" placeholder="PROMO20" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Nama Promo</label>
                        <input type="text" name="nama_promo" class="form-control" placeholder="Diskon Akhir Tahun" required>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Tipe</label>
                            <select name="tipe" class="form-select">
                                <option value="nominal">Nominal (Rp)</option>
                                <option value="persen">Persen (%)</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Nilai</label>
                            <input type="number" name="nilai" class="form-control" min="1" required>
                        </div>
                    </div>
                    <div class="row g-2 mb-2">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Min. Belanja</label>
                            <input type="number" name="min_belanja" class="form-control" value="0" min="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Maks. Diskon</label>
                            <input type="number" name="maks_diskon" class="form-control" placeholder="Opsional">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold">Kuota</label>
                        <input type="number" name="kuota" class="form-control" value="100" min="1" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold">Mulai</label>
                            <input type="date" name="berlaku_mulai" class="form-control" value="<?= date('Y-m-d') ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold">Sampai</label>
                            <input type="date" name="berlaku_sampai" class="form-control" value="<?= date('Y-m-d', strtotime('+30 days')) ?>" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Kupon</button>
                <?= form_close() ?>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Daftar Kupon Aktif</h5>
                <div class="table-responsive">
                    <table class="table-custom table-sm mb-0">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Promo</th>
                                <th>Diskon</th>
                                <th>Min. Belanja</th>
                                <th>Kuota</th>
                                <th>Periode</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($kupon as $k): ?>
                                <tr>
                                    <td><span class="badge bg-dark font-monospace"><?= esc($k['kode']) ?></span></td>
                                    <td><?= esc($k['nama_promo']) ?></td>
                                    <td class="tabular-nums"><?= $k['tipe'] === 'persen' ? esc($k['nilai']) . '%' : 'Rp ' . number_format((int) $k['nilai'], 0, ',', '.') ?></td>
                                    <td class="tabular-nums">Rp <?= number_format((int) $k['min_belanja'], 0, ',', '.') ?></td>
                                    <td class="tabular-nums"><?= (int) $k['terpakai'] ?> / <?= (int) $k['kuota'] ?></td>
                                    <td class="tabular-nums"><small><?= esc($k['berlaku_mulai']) ?> s/d <?= esc($k['berlaku_sampai']) ?></small></td>
                                    <td>
                                        <a href="<?= site_url('admin/kupon/hapus/' . $k['id']) ?>" onclick="return confirm('Hapus kupon ini?')" class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
