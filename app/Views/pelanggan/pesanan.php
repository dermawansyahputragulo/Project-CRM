<?= $this->extend('layout/pelanggan/main') ?>

<?= $this->section('content') ?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12" x-data="{ statusFilter: 'Semua' }">
    <!-- Ringkasan Member CRM -->
    <div class="rounded-2xl bg-[#1c1a18] text-[#efe9de] border border-white/10 p-6 sm:p-8 mb-8 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="space-y-1.5">
            <span class="inline-flex items-center gap-1.5 rounded-md bg-ember-500/15 text-ember-400 px-3 py-1 text-xs font-medium">
                <i class="bi bi-award"></i> Tier <?= esc($member['tier'] ?? 'Bronze') ?>
            </span>
            <h1 class="text-2xl sm:text-3xl font-medium">Daftar pesanan saya</h1>
            <p class="text-sm text-[#aaa398]">Pantau status pengiriman, konfirmasi transfer, dan poin yang didapat.</p>
        </div>

        <div class="flex flex-wrap items-center gap-4">
            <div class="rounded-xl bg-white/5 border border-white/10 px-5 py-3">
                <span class="block text-xs text-[#aaa398]">Saldo poin</span>
                <span class="text-xl font-semibold tabular-nums text-ember-400"><?= number_format((int) ($member['poin'] ?? 0), 0, ',', '.') ?> poin</span>
            </div>
            <a href="<?= site_url('member-profil') ?>"
               class="inline-flex items-center gap-2 rounded-xl bg-ember-500 hover:bg-ember-400 text-[#12110f] font-medium text-sm px-4 py-3 transition-colors">
                <i class="bi bi-person-badge"></i>
                <span>Profil &amp; riwayat poin</span>
            </a>
        </div>
    </div>

    <!-- Filter Status -->
    <div class="flex flex-wrap gap-2 mb-6">
        <?php foreach (['Semua', 'Menunggu Pembayaran', 'Menunggu Konfirmasi', 'Diproses', 'Dikirim', 'Selesai'] as $st): ?>
            <button type="button"
                    @click="statusFilter = <?= htmlspecialchars(json_encode($st), ENT_QUOTES, 'UTF-8') ?>"
                    :class="statusFilter === <?= htmlspecialchars(json_encode($st), ENT_QUOTES, 'UTF-8') ?>
                        ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f] border-transparent'
                        : 'bg-warm-50 dark:bg-warm-900 text-warm-600 dark:text-[#aaa398] border-[#1f1b16]/12 dark:border-white/12'"
                    class="rounded-full border px-4 py-1.5 text-xs font-medium transition-colors">
                <?= esc($st) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- List Pesanan -->
    <?php if (!empty($pesanan)): ?>
        <div class="space-y-4">
            <?php foreach ($pesanan as $row): ?>
                <article x-show="statusFilter === 'Semua' || statusFilter === <?= htmlspecialchars(json_encode($row['status_pesanan']), ENT_QUOTES, 'UTF-8') ?>"
                         class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="space-y-2">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="text-sm font-mono font-semibold text-[#1f1b16] dark:text-ember-400"><?= esc($row['kode_pesanan']) ?></span>
                            <span class="rounded-md bg-warm-200 dark:bg-warm-800 px-2.5 py-0.5 text-[11px] font-medium text-warm-600 dark:text-[#aaa398]">
                                <?= esc($row['metode_pembayaran']) ?>
                            </span>
                            <span class="rounded-md bg-green-50 dark:bg-green-950/60 px-2.5 py-0.5 text-[11px] font-medium text-green-700 dark:text-[#4cc38a]">
                                <?= esc($row['status_pesanan']) ?>
                            </span>
                            <span class="rounded-md bg-amber-50 dark:bg-amber-950/50 px-2.5 py-0.5 text-[11px] font-medium text-amber-800 dark:text-ember-400">
                                <?= esc($row['status_pembayaran']) ?>
                            </span>
                        </div>

                        <p class="text-xs sm:text-sm text-warm-600 dark:text-[#aaa398] tabular-nums">
                            Penerima <strong class="font-medium text-[#1f1b16] dark:text-[#efe9de]"><?= esc($row['nama_penerima']) ?></strong> &middot;
                            <?= (int) $row['total_item'] ?> item &middot;
                            <?= esc(date('d M Y, H:i', strtotime($row['created_at']))) ?>
                        </p>

                        <p class="text-xs text-ember-700 dark:text-ember-400 font-medium tabular-nums">
                            +<?= number_format((int) $row['poin_didapat'], 0, ',', '.') ?> poin member
                            <?php if ((int) $row['diskon_kupon'] > 0): ?>
                                &middot; Diskon kupon Rp <?= number_format((int) $row['diskon_kupon'], 0, ',', '.') ?>
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between lg:justify-end gap-4 pt-3 lg:pt-0 border-t lg:border-t-0 border-[#1f1b16]/8 dark:border-white/10">
                        <div class="text-left lg:text-right">
                            <span class="block text-xs text-warm-500 dark:text-[#8a847a]">Total bayar</span>
                            <span class="text-lg font-semibold tabular-nums text-[#1f1b16] dark:text-[#efe9de]">
                                Rp <?= number_format((int) $row['total_bayar'], 0, ',', '.') ?>
                            </span>
                        </div>

                        <a href="<?= site_url('pesanan/' . $row['id']) ?>"
                           class="inline-flex items-center gap-2 rounded-lg bg-[#1f1b16] hover:bg-warm-800 dark:bg-ember-500 dark:hover:bg-ember-400 text-warm-50 dark:text-[#12110f] font-medium text-xs sm:text-sm px-4 py-2.5 transition-colors">
                            <span>Detail pesanan</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-12 text-center">
            <i class="bi bi-bag-dash text-3xl text-warm-500"></i>
            <h2 class="mt-3 text-lg font-medium text-[#1f1b16] dark:text-[#efe9de]">Belum ada pesanan</h2>
            <p class="mt-1 text-sm text-warm-600 dark:text-[#aaa398]">Riwayat pesanan Anda akan muncul di sini setelah checkout.</p>
            <a href="<?= site_url('/') ?>"
               class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] font-medium text-sm px-5 py-2.5">
                Lihat katalog
            </a>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
