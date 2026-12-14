<?= $this->extend('layout/pelanggan/main') ?>

<?= $this->section('content') ?>
<?php
$imgName = !empty($produk['gambar']) ? $produk['gambar'] : 'noimage.jpg';
$imgPath = base_url('uploads/produk/' . $imgName);
$stokNum = (int) $produk['stok'];
?>
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <!-- Breadcrumb -->
    <nav aria-label="Breadcrumb" class="mb-6 text-xs sm:text-sm text-warm-500 dark:text-[#aaa398] flex items-center gap-2">
        <a href="<?= site_url('/') ?>" class="hover:text-[#1f1b16] dark:hover:text-ember-400 font-medium">Beranda</a>
        <i class="bi bi-chevron-right text-[10px]"></i>
        <span><?= esc($produk['kategori']) ?></span>
        <i class="bi bi-chevron-right text-[10px]"></i>
        <span class="text-[#1f1b16] dark:text-[#efe9de] font-medium truncate"><?= esc($produk['nmproduk']) ?></span>
    </nav>

    <!-- Konten Detail Produk -->
    <div x-data="{
            qty: 1,
            maxStok: <?= $stokNum ?>,
            addedSuccess: false,
            async masukkanKeranjang(redirectCheckout = false) {
                if (this.maxStok <= 0) return;
                const res = await $store.cart.add(<?= (int) $produk['id'] ?>, this.qty);
                if (res) {
                    this.addedSuccess = true;
                    if (redirectCheckout) {
                        window.location.href = '<?= site_url('checkout') ?>';
                    }
                }
            }
        }"
         class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6 sm:p-10">

        <!-- Kolom Gambar -->
        <div class="lg:col-span-5">
            <div class="skeleton-box relative aspect-square rounded-xl overflow-hidden bg-warm-200 dark:bg-warm-800" aria-busy="true">
                <img src="<?= esc($imgPath) ?>"
                     alt="<?= esc($produk['nmproduk']) ?>"
                     width="600"
                     height="600"
                     loading="eager"
                     fetchpriority="high"
                     decoding="async"
                     onerror="this.src='https://placehold.co/600x600/262421/f59e0b?text=<?= urlencode($produk['nmproduk']) ?>'"
                     class="skeleton-target img-inset-outline rounded-xl h-full w-full object-cover transition-opacity duration-300">
                <span class="absolute top-4 left-4 rounded-md bg-[#161513]/85 text-[#efe9de] px-3 py-1 text-xs font-medium">
                    <?= esc($produk['kategori']) ?>
                </span>
            </div>
        </div>

        <!-- Kolom Informasi & Tombol Keranjang -->
        <div class="lg:col-span-7 flex flex-col justify-between space-y-6">
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-2.5 text-xs">
                    <span class="rounded-md bg-warm-200 dark:bg-warm-800 px-2.5 py-1 font-mono font-medium text-warm-600 dark:text-[#aaa398]">
                        Kode: <?= esc($produk['kdproduk']) ?>
                    </span>
                    <?php if ($stokNum > 0): ?>
                        <span class="inline-flex items-center gap-1 rounded-md bg-green-50 dark:bg-green-950/60 px-2.5 py-1 font-medium tabular-nums text-green-700 dark:text-[#4cc38a]">
                            <i class="bi bi-check-circle"></i> Stok tersedia (<?= $stokNum ?> <?= esc($produk['satuan']) ?>)
                        </span>
                    <?php else: ?>
                        <span class="inline-flex items-center gap-1 rounded-md bg-red-50 dark:bg-red-950/60 px-2.5 py-1 font-medium text-red-700 dark:text-[#e5484d]">
                            <i class="bi bi-x-circle"></i> Stok habis
                        </span>
                    <?php endif; ?>
                </div>

                <h1 class="text-2xl sm:text-4xl font-medium text-[#1f1b16] dark:text-[#efe9de] tracking-tight">
                    <?= esc($produk['nmproduk']) ?>
                </h1>

                <div class="flex flex-wrap items-baseline gap-3">
                    <span class="text-3xl font-semibold tabular-nums text-[#1f1b16] dark:text-ember-400">
                        Rp <?= number_format((float) $produk['harga'], 0, ',', '.') ?>
                    </span>
                    <span class="text-sm text-warm-500 dark:text-[#8a847a]">
                        / <?= esc($produk['satuan']) ?>
                    </span>
                </div>

                <!-- Highlight CRM Benefit -->
                <div class="rounded-xl bg-warm-100 dark:bg-warm-800/80 border border-[#1f1b16]/8 dark:border-white/10 p-4 flex items-center gap-3">
                    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-[#1f1b16] dark:bg-ember-500 text-ember-400 dark:text-[#12110f]">
                        <i class="bi bi-award text-lg"></i>
                    </span>
                    <div class="text-xs sm:text-sm">
                        <p class="font-medium tabular-nums text-[#1f1b16] dark:text-[#efe9de]">
                            Estimasi poin: +<span x-text="qty * <?= $estimasiPoin ?>"></span> poin member
                        </p>
                        <p class="text-warm-600 dark:text-[#aaa398]">
                            Poin dapat ditukar sebagai potongan pada transaksi berikutnya.
                        </p>
                    </div>
                </div>

                <!-- Deskripsi Produk -->
                <div class="pt-2">
                    <h2 class="text-sm font-medium text-warm-600 dark:text-[#aaa398] mb-2">Deskripsi produk</h2>
                    <p class="text-sm sm:text-base text-[#1f1b16] dark:text-[#efe9de]/90 leading-relaxed whitespace-pre-line"><?= esc(trim((string) ($produk['deskripsi'] ?: 'Belum ada deskripsi tambahan untuk produk ini.'))) ?></p>
                </div>
            </div>

            <!-- Kontrol Qty & CTA Keranjang -->
            <div class="pt-5 border-t border-[#1f1b16]/8 dark:border-white/10 space-y-4">
                <div class="flex flex-wrap items-center gap-4">
                    <label for="qty-input" class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de]">Jumlah</label>
                    <div class="inline-flex items-center rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800">
                        <button type="button"
                                data-fluid-press
                                @click="if (qty > 1) qty--"
                                :disabled="qty <= 1 || maxStok <= 0"
                                aria-label="Kurangi jumlah"
                                class="h-10 w-10 flex items-center justify-center text-[#1f1b16] dark:text-[#efe9de] disabled:opacity-40 hover:bg-warm-200 dark:hover:bg-warm-700 rounded-l-lg transition-colors">
                            <i class="bi bi-dash-lg"></i>
                        </button>
                        <input id="qty-input"
                               type="number"
                               min="1"
                               :max="maxStok"
                               x-model.number="qty"
                               @change="if (!qty || qty < 1) qty = 1; if (qty > maxStok) qty = maxStok;"
                               class="w-16 h-10 text-center bg-transparent text-sm font-semibold tabular-nums text-[#1f1b16] dark:text-[#efe9de] focus:outline-none">
                        <button type="button"
                                data-fluid-press
                                @click="if (qty < maxStok) qty++"
                                :disabled="qty >= maxStok || maxStok <= 0"
                                aria-label="Tambah jumlah"
                                class="h-10 w-10 flex items-center justify-center text-[#1f1b16] dark:text-[#efe9de] disabled:opacity-40 hover:bg-warm-200 dark:hover:bg-warm-700 rounded-r-lg transition-colors">
                            <i class="bi bi-plus-lg"></i>
                        </button>
                    </div>
                    <span class="text-sm text-warm-600 dark:text-[#aaa398]">
                        Subtotal <strong class="font-semibold tabular-nums text-[#1f1b16] dark:text-[#efe9de]" x-text="window.formatRupiah(qty * <?= (int) $produk['harga'] ?>)"></strong>
                    </span>
                </div>

                <div class="flex flex-col sm:flex-row gap-3">
                    <button type="button"
                            data-fluid-press
                            @click="masukkanKeranjang(false)"
                            :disabled="maxStok <= 0 || $store.cart.loading"
                            class="btn-micro btn-cta-shine flex-1 inline-flex items-center justify-center gap-2 rounded-xl bg-[#1f1b16] hover:bg-warm-800 dark:bg-ember-500 dark:hover:bg-ember-400 text-warm-50 dark:text-[#12110f] font-medium text-sm sm:text-base py-3 px-6 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="bi bi-cart-plus text-base"></i>
                        <span x-text="$store.cart.loading ? 'Menambahkan...' : 'Masukkan ke keranjang'"></span>
                    </button>

                    <button type="button"
                            data-fluid-press
                            @click="masukkanKeranjang(true)"
                            :disabled="maxStok <= 0 || $store.cart.loading"
                            class="btn-micro inline-flex items-center justify-center gap-2 rounded-xl border border-[#1f1b16]/20 dark:border-ember-500/60 text-[#1f1b16] dark:text-ember-400 hover:bg-[#1f1b16] hover:text-warm-50 dark:hover:bg-ember-500 dark:hover:text-[#12110f] font-medium text-sm sm:text-base py-3 px-6 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i class="bi bi-bag-check"></i>
                        <span>Beli sekarang</span>
                    </button>
                </div>

                <!-- Banner setelah berhasil masuk keranjang -->
                <div x-show="addedSuccess"
                     x-cloak
                     x-transition
                     class="rounded-xl bg-green-50 dark:bg-green-950/60 border border-green-200 dark:border-green-800 px-4 py-3 flex flex-wrap items-center justify-between gap-3 text-sm">
                    <span class="font-medium text-green-900 dark:text-green-200">
                        <i class="bi bi-check2-circle mr-1"></i> Produk ditambahkan ke keranjang
                    </span>
                    <a href="<?= site_url('checkout') ?>"
                       class="inline-flex items-center gap-1.5 rounded-lg bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] px-3.5 py-1.5 text-xs font-medium">
                        <span>Ke checkout</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Produk Terkait -->
    <?php if (!empty($produkTerkait)): ?>
        <div class="mt-14">
            <h2 class="text-xl sm:text-2xl font-medium text-[#1f1b16] dark:text-[#efe9de] mb-6">Produk serupa lainnya</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ($produkTerkait as $rel): ?>
                    <?php $relImg = base_url('uploads/produk/' . (!empty($rel['gambar']) ? $rel['gambar'] : 'noimage.jpg')); ?>
                    <article class="card-hover-fx rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 overflow-hidden flex flex-col">
                        <div class="skeleton-box aspect-[4/3] bg-warm-200 dark:bg-warm-800 overflow-hidden" aria-busy="true">
                            <img src="<?= esc($relImg) ?>"
                                 alt="<?= esc($rel['nmproduk']) ?>"
                                 width="400"
                                 height="300"
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.src='https://placehold.co/400x300/262421/f59e0b?text=Produk'"
                                 class="skeleton-target img-inset-outline h-full w-full object-cover transition-transform duration-300 hover:scale-105">
                        </div>
                        <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-medium text-ember-700 dark:text-ember-400"><?= esc($rel['kategori']) ?></span>
                                <h3 class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de] mt-0.5 line-clamp-2"><?= esc($rel['nmproduk']) ?></h3>
                            </div>
                            <div class="space-y-2">
                                <p class="text-base font-semibold tabular-nums text-[#1f1b16] dark:text-ember-400">
                                    Rp <?= number_format((float) $rel['harga'], 0, ',', '.') ?>
                                </p>
                                <a href="<?= site_url('produk-detail/' . $rel['id']) ?>"
                                   class="btn-micro w-full inline-flex items-center justify-center gap-1.5 rounded-lg bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] text-xs font-medium py-2 px-3">
                                    <i class="bi bi-eye"></i> Lihat produk
                                </a>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
