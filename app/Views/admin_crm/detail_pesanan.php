<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title"><?= esc($title) ?></h1>
        <p class="page-subtitle"><?= esc($subtitle) ?></p>
    </div>
    <a href="<?= site_url('admin/pesanan') ?>" class="btn btn-sm btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<?php if (session()->getFlashdata('pesan')): ?>
    <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-7">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Item Pesanan</h5>
                <table class="table-custom table-sm mb-0">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Qty</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($items as $it): ?>
                            <tr>
                                <td><?= esc($it['nmproduk']) ?></td>
                                <td class="tabular-nums">Rp <?= number_format((int) $it['harga_satuan'], 0, ',', '.') ?></td>
                                <td class="tabular-nums"><?= (int) $it['qty'] ?></td>
                                <td class="text-end tabular-nums">Rp <?= number_format((int) $it['subtotal'], 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <hr>
                <div class="d-flex justify-content-between tabular-nums"><span>Subtotal</span><strong>Rp <?= number_format((int) $pesanan['subtotal'], 0, ',', '.') ?></strong></div>
                <div class="d-flex justify-content-between text-success tabular-nums"><span>Diskon kupon (<?= esc($pesanan['kode_kupon'] ?: '-') ?>)</span><span>- Rp <?= number_format((int) $pesanan['diskon_kupon'], 0, ',', '.') ?></span></div>
                <div class="d-flex justify-content-between text-success tabular-nums"><span>Potongan poin (<?= (int) $pesanan['poin_digunakan'] ?>)</span><span>- Rp <?= number_format((int) $pesanan['diskon_poin'], 0, ',', '.') ?></span></div>
                <div class="d-flex justify-content-between fs-5 mt-2 tabular-nums"><strong>Total bayar</strong><strong>Rp <?= number_format((int) $pesanan['total_bayar'], 0, ',', '.') ?></strong></div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title mb-3">Info Pelanggan &amp; Pengiriman</h5>
                <p class="mb-1"><strong>Akun Member:</strong> <?= esc($pesanan['nama_akun']) ?> (<?= esc($pesanan['tier_akun']) ?>)</p>
                <p class="mb-1"><strong>Penerima:</strong> <?= esc($pesanan['nama_penerima']) ?> &bull; <?= esc($pesanan['no_hp']) ?></p>
                <p class="mb-1"><strong>Alamat:</strong> <?= esc($pesanan['alamat_pengiriman']) ?></p>
                <p class="mb-0"><strong>Metode Bayar:</strong> <?= esc($pesanan['metode_pembayaran']) ?> <?= $pesanan['bank_tujuan'] ? '(' . esc($pesanan['bank_tujuan']) . ')' : '' ?></p>
            </div>
        </div>
    </div>

    <div class="col-lg-5">
        <div class="card mb-4">
            <div class="card-body">
                <h5 class="card-title mb-3">Update Status Pesanan</h5>
                <?= form_open('admin/pesanan/status/' . $pesanan['id']) ?>
                    <?= csrf_field() ?>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pesanan</label>
                        <select name="status_pesanan" class="form-select">
                            <?php foreach (['Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'] as $st): ?>
                                <option value="<?= esc($st) ?>" <?= $pesanan['status_pesanan'] === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Status Pembayaran</label>
                        <select name="status_pembayaran" class="form-select">
                            <?php foreach (['Belum Bayar', 'Menunggu Verifikasi', 'Lunas'] as $sb): ?>
                                <option value="<?= esc($sb) ?>" <?= $pesanan['status_pembayaran'] === $sb ? 'selected' : '' ?>><?= esc($sb) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Perubahan Status</button>
                <?= form_close() ?>
            </div>
        </div>

        <?php if (!empty($pesanan['bukti_bayar'])): ?>
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title mb-3">Bukti Transfer Pelanggan</h5>
                    <img src="<?= base_url('uploads/bukti_bayar/' . $pesanan['bukti_bayar']) ?>" alt="Bukti Bayar" class="img-fluid rounded border">
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection(); ?>
