<?= $this->extend('layout/pelanggan/main') ?>

<?= $this->section('content') ?>
<section class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <a href="<?= site_url('pesanan') ?>" class="inline-flex items-center gap-1.5 text-xs font-medium text-ember-700 dark:text-ember-400 hover:underline mb-1">
                <i class="bi bi-arrow-left"></i> Kembali ke daftar pesanan
            </a>
            <h1 class="text-2xl sm:text-3xl font-medium text-[#1f1b16] dark:text-[#efe9de]">
                Invoice <span class="font-mono"><?= esc($pesanan['kode_pesanan']) ?></span>
            </h1>
        </div>
        <div class="flex items-center gap-2">
            <span class="rounded-md bg-warm-200 dark:bg-warm-800 px-3 py-1 text-xs font-medium text-[#1f1b16] dark:text-ember-400">
                <?= esc($pesanan['status_pesanan']) ?>
            </span>
            <span class="rounded-md bg-amber-100 dark:bg-amber-950/60 px-3 py-1 text-xs font-medium text-amber-800 dark:text-amber-300">
                <?= esc($pesanan['status_pembayaran']) ?>
            </span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Detail Item & Pengiriman -->
        <div class="lg:col-span-7 space-y-6">
            <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6 space-y-4">
                <h2 class="text-base font-medium text-[#1f1b16] dark:text-[#efe9de]">Produk dipesan</h2>
                <div class="divide-y divide-[#1f1b16]/8 dark:divide-white/10">
                    <?php foreach ($items as $item): ?>
                        <?php $img = base_url('uploads/produk/' . (!empty($item['gambar']) ? $item['gambar'] : 'noimage.jpg')); ?>
                        <div class="py-3 flex items-center gap-4">
                            <img src="<?= esc($img) ?>" alt="<?= esc($item['nmproduk']) ?>"
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.src='https://placehold.co/80x80/262421/f59e0b?text=Produk'"
                                 class="h-14 w-14 rounded-xl object-cover border border-[#1f1b16]/10 dark:border-white/10">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de] truncate"><?= esc($item['nmproduk']) ?></p>
                                <p class="text-xs text-warm-600 dark:text-[#aaa398] tabular-nums">
                                    <?= (int) $item['qty'] ?> &times; Rp <?= number_format((int) $item['harga_satuan'], 0, ',', '.') ?>
                                </p>
                            </div>
                            <span class="text-sm font-semibold tabular-nums text-[#1f1b16] dark:text-ember-400">
                                Rp <?= number_format((int) $item['subtotal'], 0, ',', '.') ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="pt-4 border-t border-[#1f1b16]/8 dark:border-white/10 space-y-2 text-sm tabular-nums">
                    <div class="flex justify-between text-warm-600 dark:text-[#aaa398]">
                        <span>Subtotal</span>
                        <span>Rp <?= number_format((int) $pesanan['subtotal'], 0, ',', '.') ?></span>
                    </div>
                    <?php if ((int) $pesanan['diskon_kupon'] > 0): ?>
                        <div class="flex justify-between text-ember-700 dark:text-ember-400">
                            <span>Diskon kupon (<span class="font-mono"><?= esc($pesanan['kode_kupon']) ?></span>)</span>
                            <span>- Rp <?= number_format((int) $pesanan['diskon_kupon'], 0, ',', '.') ?></span>
                        </div>
                    <?php endif; ?>
                    <?php if ((int) $pesanan['diskon_poin'] > 0): ?>
                        <div class="flex justify-between text-ember-700 dark:text-ember-400">
                            <span>Potongan poin (<?= (int) $pesanan['poin_digunakan'] ?> poin)</span>
                            <span>- Rp <?= number_format((int) $pesanan['diskon_poin'], 0, ',', '.') ?></span>
                        </div>
                    <?php endif; ?>
                    <div class="flex justify-between text-base font-semibold text-[#1f1b16] dark:text-[#efe9de] pt-2 border-t border-[#1f1b16]/8 dark:border-white/10">
                        <span>Total bayar</span>
                        <span>Rp <?= number_format((int) $pesanan['total_bayar'], 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>

            <!-- Info Pengiriman -->
            <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6 space-y-2 text-sm">
                <h2 class="text-base font-medium text-[#1f1b16] dark:text-[#efe9de] mb-3">Alamat &amp; pembayaran</h2>
                <p><span class="text-warm-500 dark:text-[#8a847a]">Penerima:</span> <strong class="font-medium"><?= esc($pesanan['nama_penerima']) ?></strong> (<?= esc($pesanan['no_hp']) ?>)</p>
                <p><span class="text-warm-500 dark:text-[#8a847a]">Alamat:</span> <?= esc($pesanan['alamat_pengiriman']) ?></p>
                <p><span class="text-warm-500 dark:text-[#8a847a]">Metode bayar:</span> <strong class="font-medium"><?= esc($pesanan['metode_pembayaran']) ?></strong>
                    <?= !empty($pesanan['bank_tujuan']) ? ' — ' . esc($pesanan['bank_tujuan']) : '' ?></p>
                <?php if (!empty($pesanan['catatan'])): ?>
                    <p><span class="text-warm-500 dark:text-[#8a847a]">Catatan:</span> <?= esc($pesanan['catatan']) ?></p>
                <?php endif; ?>
            </div>
        </div>

        <!-- Kolom Aksi Pembayaran & Feedback CRM -->
        <div class="lg:col-span-5 space-y-6">
            <?php if ($pesanan['metode_pembayaran'] === 'Transfer'): ?>
                <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6 space-y-4">
                    <h2 class="text-base font-medium text-[#1f1b16] dark:text-[#efe9de]">Bukti transfer bank</h2>
                    <p class="text-xs text-warm-600 dark:text-[#aaa398] tabular-nums">
                        Transfer sebesar <strong class="font-medium text-[#1f1b16] dark:text-[#efe9de]">Rp <?= number_format((int) $pesanan['total_bayar'], 0, ',', '.') ?></strong> ke rekening <strong class="font-medium text-[#1f1b16] dark:text-[#efe9de]"><?= esc($pesanan['bank_tujuan']) ?></strong>.
                    </p>

                    <?php if (!empty($pesanan['bukti_bayar'])): ?>
                        <div class="rounded-xl overflow-hidden border border-[#1f1b16]/10 dark:border-white/10">
                            <img src="<?= base_url('uploads/bukti_bayar/' . $pesanan['bukti_bayar']) ?>"
                                 alt="Bukti Transfer"
                                 loading="lazy"
                                 decoding="async"
                                 class="w-full max-h-64 object-contain bg-warm-100 dark:bg-warm-800">
                        </div>
                    <?php endif; ?>

                    <?php if ($pesanan['status_pembayaran'] !== 'Lunas'): ?>
                        <?= form_open_multipart('pesanan/upload-bukti/' . $pesanan['id'], ['class' => 'space-y-3']) ?>
                            <?= csrf_field() ?>
                            <input type="file" name="bukti_bayar" accept="image/png,image/jpeg,image/jpg" required
                                   class="block w-full text-xs text-warm-600 dark:text-[#aaa398] file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-medium file:bg-[#1f1b16] file:text-warm-50 dark:file:bg-ember-500 dark:file:text-[#12110f]">
                            <button type="submit"
                                    class="w-full rounded-lg bg-[#1f1b16] hover:bg-warm-800 dark:bg-ember-500 dark:hover:bg-ember-400 text-warm-50 dark:text-[#12110f] font-medium text-sm py-2.5">
                                <i class="bi bi-upload mr-1"></i> Unggah bukti pembayaran
                            </button>
                        <?= form_close() ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <?php if (in_array($pesanan['status_pesanan'], ['Dikirim', 'Diproses'], true)): ?>
                <div class="rounded-2xl bg-warm-100 dark:bg-warm-800 border border-[#1f1b16]/8 dark:border-white/10 p-5">
                    <?= form_open('pesanan/selesai/' . $pesanan['id']) ?>
                        <?= csrf_field() ?>
                        <p class="text-xs text-warm-600 dark:text-[#aaa398] mb-3">Sudah menerima paket dengan baik?</p>
                        <button type="submit"
                                class="w-full rounded-lg bg-green-700 hover:bg-green-800 text-white font-medium text-sm py-2.5">
                            <i class="bi bi-check2-all mr-1"></i> Konfirmasi pesanan selesai
                        </button>
                    <?= form_close() ?>
                </div>
            <?php endif; ?>

            <!-- Fitur CRM: Ulasan / Pertanyaan / Keluhan -->
            <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6 space-y-4">
                <h2 class="text-base font-medium text-[#1f1b16] dark:text-[#efe9de] flex items-center gap-2">
                    <i class="bi bi-chat-dots text-ember-700 dark:text-ember-400"></i>
                    <span>Ulasan &amp; bantuan</span>
                </h2>

                <?= form_open('pesanan/ulasan/' . $pesanan['id'], ['class' => 'space-y-3']) ?>
                    <?= csrf_field() ?>
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label for="kategori" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1">Kategori</label>
                            <select id="kategori" name="kategori" class="w-full rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3 py-2 text-xs font-medium">
                                <option value="Ulasan">Ulasan produk</option>
                                <option value="Pertanyaan">Pertanyaan</option>
                                <option value="Keluhan">Keluhan / retur</option>
                            </select>
                        </div>
                        <div>
                            <label for="rating" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1">Rating (1–5)</label>
                            <select id="rating" name="rating" class="w-full rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3 py-2 text-xs font-medium">
                                <option value="5">5 - Sangat puas</option>
                                <option value="4">4 - Puas</option>
                                <option value="3">3 - Cukup</option>
                                <option value="2">2 - Kurang</option>
                                <option value="1">1 - Kecewa</option>
                            </select>
                        </div>
                    </div>
                    <div>
                        <label for="pesan_crm" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1">Pesan</label>
                        <textarea id="pesan_crm" name="pesan" rows="3" required placeholder="Tulis ulasan produk atau pertanyaan untuk admin"
                                  class="w-full rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3 py-2 text-sm"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] font-medium text-sm py-2.5">
                        Kirim masukan
                    </button>
                <?= form_close() ?>

                <?php if (!empty($interaksi)): ?>
                    <div class="pt-3 border-t border-[#1f1b16]/8 dark:border-white/10 space-y-3">
                        <?php foreach ($interaksi as $it): ?>
                            <div class="rounded-xl bg-warm-100 dark:bg-warm-800 p-3.5 text-xs space-y-1.5">
                                <div class="flex items-center justify-between font-medium">
                                    <span><?= esc($it['kategori']) ?> <?= $it['rating'] ? '(' . (int) $it['rating'] . '/5)' : '' ?></span>
                                    <span class="text-ember-700 dark:text-ember-400"><?= esc($it['status']) ?></span>
                                </div>
                                <p class="text-[#1f1b16] dark:text-[#efe9de]"><?= esc($it['pesan']) ?></p>
                                <?php if (!empty($it['balasan_admin'])): ?>
                                    <div class="mt-2 pl-3 border-l-2 border-ember-500 text-warm-600 dark:text-[#aaa398]">
                                        <strong class="font-medium text-[#1f1b16] dark:text-[#efe9de]">Balasan admin:</strong> <?= esc($it['balasan_admin']) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>
