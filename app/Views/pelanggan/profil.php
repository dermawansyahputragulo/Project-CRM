<?= $this->extend('layout/pelanggan/main') ?>

<?= $this->section('content') ?>
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
    <div class="rounded-2xl bg-[#1c1a18] text-[#efe9de] border border-white/10 p-6 sm:p-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <span class="text-xs font-medium text-ember-400">Akun member</span>
            <h1 class="text-2xl sm:text-3xl font-medium mt-1"><?= esc($member['nama'] ?? '') ?></h1>
            <p class="text-sm text-[#aaa398]"><?= esc($member['email'] ?? '') ?> &middot; Tier <strong class="font-medium text-[#efe9de]"><?= esc($member['tier'] ?? 'Bronze') ?></strong></p>
        </div>
        <div class="flex gap-3 tabular-nums">
            <div class="rounded-xl bg-white/5 border border-white/10 px-4 py-3">
                <span class="block text-xs text-[#aaa398]">Saldo poin</span>
                <span class="text-lg font-semibold text-ember-400"><?= number_format((int) ($member['poin'] ?? 0), 0, ',', '.') ?></span>
            </div>
            <div class="rounded-xl bg-white/5 border border-white/10 px-4 py-3">
                <span class="block text-xs text-[#aaa398]">Total belanja</span>
                <span class="text-lg font-semibold text-[#efe9de]">Rp <?= number_format((int) ($member['total_belanja'] ?? 0), 0, ',', '.') ?></span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Edit Profil Kontak & Alamat Default -->
        <div class="lg:col-span-5 rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6">
            <h2 class="text-lg font-medium text-[#1f1b16] dark:text-[#efe9de] mb-4">Data kontak &amp; pengiriman</h2>
            <?= form_open('member-profil/update', ['class' => 'space-y-4']) ?>
                <?= csrf_field() ?>
                <div>
                    <label for="nama" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1">Nama lengkap</label>
                    <input type="text" id="nama" name="nama" required value="<?= esc(old('nama', $member['nama'] ?? '')) ?>"
                           class="w-full rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="no_hp" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1">No. HP / WhatsApp</label>
                    <input type="tel" id="no_hp" name="no_hp" value="<?= esc(old('no_hp', $member['no_hp'] ?? '')) ?>"
                           class="w-full rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3.5 py-2.5 text-sm">
                </div>
                <div>
                    <label for="alamat" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1">Alamat default</label>
                    <textarea id="alamat" name="alamat" rows="3"
                              class="w-full rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3.5 py-2.5 text-sm"><?= esc(old('alamat', $member['alamat'] ?? '')) ?></textarea>
                </div>
                <button type="submit" class="w-full rounded-lg bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] font-medium text-sm py-2.5">
                    Simpan profil
                </button>
            <?= form_close() ?>
        </div>

        <!-- Riwayat Poin CRM -->
        <div class="lg:col-span-7 rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6">
            <h2 class="text-lg font-medium text-[#1f1b16] dark:text-[#efe9de] mb-4">Riwayat mutasi poin</h2>
            <?php if (!empty($riwayatPoin)): ?>
                <div class="divide-y divide-[#1f1b16]/8 dark:divide-white/10">
                    <?php foreach ($riwayatPoin as $rp): ?>
                        <div class="py-3 flex items-center justify-between gap-4 text-sm">
                            <div>
                                <p class="font-medium text-[#1f1b16] dark:text-[#efe9de]"><?= esc($rp['keterangan']) ?></p>
                                <p class="text-xs text-warm-500 dark:text-[#8a847a] tabular-nums"><?= esc(date('d M Y, H:i', strtotime($rp['created_at']))) ?></p>
                            </div>
                            <span class="font-semibold tabular-nums <?= $rp['tipe'] === 'redeem' ? 'text-red-600 dark:text-[#e5484d]' : 'text-green-600 dark:text-[#4cc38a]' ?>">
                                <?= $rp['tipe'] === 'redeem' ? '-' : '+' ?><?= number_format((int) $rp['jumlah_poin'], 0, ',', '.') ?> poin
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <p class="text-sm text-warm-600 dark:text-[#aaa398]">Belum ada riwayat mutasi poin.</p>
            <?php endif; ?>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
