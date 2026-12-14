<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<div class="page-header">
    <div>
        <h1 class="page-title"><?= esc($title) ?></h1>
        <p class="page-subtitle"><?= esc($subtitle) ?></p>
    </div>
</div>

<div class="card">
    <div class="card-body p-3">
        <h5 class="card-title mb-3">Database Member &amp; Loyalitas CRM</h5>
        <div class="table-responsive">
            <table class="table-custom table-sm hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Member</th>
                        <th>Email / No. HP</th>
                        <th>Tier CRM</th>
                        <th>Saldo Poin</th>
                        <th>Jumlah Order</th>
                        <th>Total Belanja</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($pelanggan)): ?>
                        <?php $no = 1; foreach ($pelanggan as $p): ?>
                            <tr>
                                <td class="tabular-nums"><?= $no++ ?></td>
                                <td><strong><?= esc($p['nama']) ?></strong><br><small class="text-muted">@<?= esc($p['username']) ?></small></td>
                                <td><?= esc($p['email']) ?><br><small class="text-muted tabular-nums"><?= esc($p['no_hp'] ?: '-') ?></small></td>
                                <td><span class="badge bg-dark-subtle text-dark"><?= esc($p['tier'] ?? 'Bronze') ?></span></td>
                                <td class="tabular-nums"><strong><?= number_format((int) ($p['poin'] ?? 0), 0, ',', '.') ?></strong> poin</td>
                                <td class="tabular-nums"><?= (int) ($p['jumlah_pesanan'] ?? 0) ?></td>
                                <td class="tabular-nums">Rp <?= number_format((int) ($p['total_belanja'] ?? 0), 0, ',', '.') ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center py-4">Belum ada pelanggan member terdaftar.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
<?= $this->endSection(); ?>
