<?= $this->extend('layout/pelanggan/main') ?>

<?= $this->section('content') ?>
<?php
$isLoggedIn   = (bool) session()->get('logged_in');
$namaDefault  = old('nama_penerima', $pending['nama_penerima'] ?? ($member['nama'] ?? ''));
$hpDefault    = old('no_hp', $pending['no_hp'] ?? ($member['no_hp'] ?? ''));
$alamatDef    = old('alamat_pengiriman', $pending['alamat_pengiriman'] ?? ($member['alamat'] ?? ''));
$catatanDef   = old('catatan', $pending['catatan'] ?? '');
$metodeDef    = old('metode_pembayaran', $pending['metode_pembayaran'] ?? 'COD');
$bankDef      = old('bank_tujuan', $pending['bank_tujuan'] ?? 'BCA - 1234567890 (a.n. DMBotzZ)');
$kuponDef     = old('kode_kupon', $pending['kode_kupon'] ?? '');
$poinTersedia = (int) ($member['poin'] ?? 0);
$tierMember   = (string) ($member['tier'] ?? 'Bronze');
?>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12"
         x-data="checkoutApp({
            isLoggedIn: <?= $isLoggedIn ? 'true' : 'false' ?>,
            poinTersedia: <?= $poinTersedia ?>,
            nilaiTukarPoin: <?= (int) $nilaiTukarPoin ?>,
            kodeKuponAwal: <?= htmlspecialchars(json_encode($kuponDef), ENT_QUOTES, 'UTF-8') ?>,
            metodeAwal: <?= htmlspecialchars(json_encode($metodeDef), ENT_QUOTES, 'UTF-8') ?>,
            bankAwal: <?= htmlspecialchars(json_encode($bankDef), ENT_QUOTES, 'UTF-8') ?>
         })">

    <!-- Header Halaman -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <nav aria-label="Breadcrumb" class="text-xs text-warm-500 dark:text-[#aaa398] flex items-center gap-2 mb-1.5">
                <a href="<?= site_url('/') ?>" class="hover:text-[#1f1b16] dark:hover:text-ember-400 font-medium">Beranda</a>
                <i class="bi bi-chevron-right text-[10px]"></i>
                <span class="text-[#1f1b16] dark:text-[#efe9de] font-medium">Keranjang &amp; Checkout</span>
            </nav>
            <h1 class="text-2xl sm:text-3xl font-medium text-[#1f1b16] dark:text-[#efe9de]">Keranjang &amp; Checkout</h1>
        </div>
        <a href="<?= site_url('/#katalog-produk') ?>"
           class="inline-flex items-center gap-2 text-sm font-medium text-ember-700 dark:text-ember-400 hover:underline">
            <i class="bi bi-arrow-left"></i>
            <span>Lanjut belanja</span>
        </a>
    </div>

    <!-- Empty State jika keranjang kosong -->
    <template x-if="$store.cart.items.length === 0">
        <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-12 text-center">
            <span class="mx-auto flex h-14 w-14 items-center justify-center rounded-xl bg-warm-200 dark:bg-warm-800 text-warm-500 dark:text-ember-400">
                <i class="bi bi-cart-x text-2xl"></i>
            </span>
            <h2 class="mt-4 text-xl font-medium text-[#1f1b16] dark:text-[#efe9de]">Keranjang belanja kosong</h2>
            <p class="mt-1.5 text-sm text-warm-600 dark:text-[#aaa398] max-w-md mx-auto">
                Pilih produk dari katalog terlebih dahulu untuk melanjutkan ke halaman checkout.
            </p>
            <a href="<?= site_url('/#katalog-produk') ?>"
               class="mt-6 inline-flex items-center gap-2 rounded-xl bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] font-medium text-sm px-6 py-3">
                <i class="bi bi-bag"></i>
                <span>Lihat katalog produk</span>
            </a>
        </div>
    </template>

    <!-- Main Checkout Grid -->
    <div x-show="$store.cart.items.length > 0" x-cloak class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- KIRI: Daftar Item Keranjang + Form Pengiriman & Pembayaran -->
        <div class="lg:col-span-7 space-y-6">

            <!-- Daftar Item Keranjang (Ubah Qty & Hapus) -->
            <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-medium text-[#1f1b16] dark:text-[#efe9de]">
                        Rincian produk (<span class="tabular-nums" x-text="$store.cart.totalQty"></span> item)
                    </h2>
                    <span class="text-xs text-warm-500 dark:text-[#8a847a]">Ubah jumlah atau hapus item</span>
                </div>

                <div class="divide-y divide-[#1f1b16]/8 dark:divide-white/10">
                    <template x-for="item in $store.cart.items" :key="item.id">
                        <div class="relative overflow-hidden py-4 first:pt-0 last:pb-0">
                            <div data-swipe-item
                                 x-init="bindSwipeItem($el, item.id)"
                                 class="relative bg-warm-50 dark:bg-warm-900 flex flex-col sm:flex-row sm:items-center gap-4 will-change-transform touch-pan-y">
                                <img :src="window.__STORE_URLS__.baseUploads + item.gambar"
                                     :alt="item.nmproduk"
                                     loading="lazy"
                                     decoding="async"
                                     onerror="this.src='https://placehold.co/96x96/262421/f59e0b?text=Produk'"
                                     class="img-inset-outline h-20 w-20 rounded-xl object-cover shrink-0">

                                <div class="flex-1 min-w-0 space-y-1">
                                    <span class="text-[11px] font-medium text-ember-700 dark:text-ember-400" x-text="item.kategori"></span>
                                    <h3 class="text-sm sm:text-base font-medium text-[#1f1b16] dark:text-[#efe9de] truncate">
                                        <a :href="'<?= site_url('produk-detail') ?>/' + item.id" class="hover:underline" x-text="item.nmproduk"></a>
                                    </h3>
                                    <p class="text-xs text-warm-600 dark:text-[#aaa398] tabular-nums">
                                        Harga <strong class="font-medium text-[#1f1b16] dark:text-[#efe9de]" x-text="window.formatRupiah(item.harga)"></strong> / <span x-text="item.satuan"></span>
                                        &middot; Stok <span x-text="item.stok"></span>
                                    </p>
                                </div>

                                <!-- Kontrol Qty + Subtotal + Hapus -->
                                <div class="flex items-center justify-between sm:justify-end gap-3">
                                    <div class="inline-flex items-center rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800">
                                        <button type="button"
                                                data-fluid-press
                                                @click="ubahQtyItem(item.id, item.qty - 1)"
                                                :disabled="$store.cart.loading"
                                                aria-label="Kurangi jumlah item"
                                                class="h-8 w-8 flex items-center justify-center text-[#1f1b16] dark:text-[#efe9de] hover:bg-warm-200 dark:hover:bg-warm-700 rounded-l-lg">
                                            <i class="bi bi-dash text-sm"></i>
                                        </button>
                                        <input type="number"
                                               min="1"
                                               :max="item.stok"
                                               :value="item.qty"
                                               @change="ubahQtyItem(item.id, parseInt($event.target.value || 1, 10))"
                                               aria-label="Jumlah item"
                                               class="w-12 h-8 text-center bg-transparent text-xs font-semibold tabular-nums text-[#1f1b16] dark:text-[#efe9de] focus:outline-none">
                                        <button type="button"
                                                data-fluid-press
                                                @click="ubahQtyItem(item.id, item.qty + 1)"
                                                :disabled="$store.cart.loading || item.qty >= item.stok"
                                                aria-label="Tambah jumlah item"
                                                class="h-8 w-8 flex items-center justify-center text-[#1f1b16] dark:text-[#efe9de] hover:bg-warm-200 dark:hover:bg-warm-700 rounded-r-lg disabled:opacity-40">
                                            <i class="bi bi-plus text-sm"></i>
                                        </button>
                                    </div>

                                    <div class="text-right min-w-[95px]">
                                        <p class="text-sm font-semibold tabular-nums text-[#1f1b16] dark:text-ember-400" x-text="window.formatRupiah(item.harga * item.qty)"></p>
                                    </div>

                                    <button type="button"
                                            data-fluid-press
                                            @click="hapusItem(item.id)"
                                            :disabled="$store.cart.loading"
                                            title="Hapus produk dari keranjang"
                                            aria-label="Hapus produk dari keranjang"
                                            class="p-2 rounded-lg text-warm-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40 transition-colors">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </div>

            <!-- Form Pengiriman & Metode Pembayaran -->
            <?= form_open('proses-checkout', ['id' => 'form-checkout', 'class' => 'space-y-6']) ?>
                <?= csrf_field() ?>
                <input type="hidden" name="kode_kupon" :value="kuponApplied">
                <input type="hidden" name="pakai_poin" :value="pakaiPoin ? 1 : 0">
                <input type="hidden" name="jumlah_poin" :value="pakaiPoin ? jumlahPoin : 0">

                <!-- Data Penerima -->
                <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6 space-y-4">
                    <h2 class="text-lg font-medium text-[#1f1b16] dark:text-[#efe9de]">Informasi pengiriman</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="nama_penerima" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1.5">
                                Nama penerima <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   id="nama_penerima"
                                   name="nama_penerima"
                                   autocomplete="name"
                                   required
                                   value="<?= esc($namaDefault) ?>"
                                   placeholder="Nama lengkap penerima"
                                   class="w-full rounded-xl border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3.5 py-2.5 text-sm text-[#1f1b16] dark:text-[#efe9de] focus:outline-none focus:ring-2 focus:ring-ember-500">
                        </div>

                        <div>
                            <label for="no_hp" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1.5">
                                No. HP / WhatsApp <span class="text-red-500">*</span>
                            </label>
                            <input type="tel"
                                   id="no_hp"
                                   name="no_hp"
                                   autocomplete="tel"
                                   required
                                   value="<?= esc($hpDefault) ?>"
                                   placeholder="08xxxxxxxxxx"
                                   class="w-full rounded-xl border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3.5 py-2.5 text-sm text-[#1f1b16] dark:text-[#efe9de] focus:outline-none focus:ring-2 focus:ring-ember-500">
                        </div>
                    </div>

                    <div>
                        <label for="alamat_pengiriman" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1.5">
                            Alamat pengiriman lengkap <span class="text-red-500">*</span>
                        </label>
                        <textarea id="alamat_pengiriman"
                                  name="alamat_pengiriman"
                                  rows="3"
                                  autocomplete="street-address"
                                  required
                                  placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan, kota, kode pos"
                                  class="w-full rounded-xl border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3.5 py-2.5 text-sm text-[#1f1b16] dark:text-[#efe9de] focus:outline-none focus:ring-2 focus:ring-ember-500"><?= esc($alamatDef) ?></textarea>
                    </div>

                    <div>
                        <label for="catatan" class="block text-xs font-medium text-warm-600 dark:text-[#aaa398] mb-1.5">
                            Catatan pesanan (opsional)
                        </label>
                        <input type="text"
                               id="catatan"
                               name="catatan"
                               value="<?= esc($catatanDef) ?>"
                               placeholder="Misal: ukuran L, warna gelap, titip di pos satpam"
                               class="w-full rounded-xl border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3.5 py-2.5 text-sm text-[#1f1b16] dark:text-[#efe9de] focus:outline-none focus:ring-2 focus:ring-ember-500">
                    </div>
                </div>

                <!-- Metode Pembayaran: COD & Transfer Bank -->
                <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6 space-y-4">
                    <h2 class="text-lg font-medium text-[#1f1b16] dark:text-[#efe9de]">Metode pembayaran</h2>

                    <fieldset class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <legend class="sr-only">Pilih Metode Pembayaran</legend>

                        <label class="cursor-pointer rounded-xl border p-4 flex items-start gap-3 transition-colors"
                               :class="metodePembayaran === 'COD'
                                    ? 'border-ember-600 dark:border-ember-500 bg-warm-200/70 dark:bg-warm-800'
                                    : 'border-[#1f1b16]/12 dark:border-white/12 hover:bg-warm-100 dark:hover:bg-warm-800/50'">
                            <input type="radio" name="metode_pembayaran" value="COD" x-model="metodePembayaran" class="mt-1 accent-ember-600">
                            <div>
                                <span class="block text-sm font-medium text-[#1f1b16] dark:text-[#efe9de]">
                                    <i class="bi bi-truck mr-1 text-ember-700 dark:text-ember-400"></i> COD (Bayar di tempat)
                                </span>
                                <span class="block text-xs text-warm-600 dark:text-[#aaa398] mt-0.5">
                                    Bayar tunai langsung ke kurir saat paket tiba.
                                </span>
                            </div>
                        </label>

                        <label class="cursor-pointer rounded-xl border p-4 flex items-start gap-3 transition-colors"
                               :class="metodePembayaran === 'Transfer'
                                    ? 'border-ember-600 dark:border-ember-500 bg-warm-200/70 dark:bg-warm-800'
                                    : 'border-[#1f1b16]/12 dark:border-white/12 hover:bg-warm-100 dark:hover:bg-warm-800/50'">
                            <input type="radio" name="metode_pembayaran" value="Transfer" x-model="metodePembayaran" class="mt-1 accent-ember-600">
                            <div>
                                <span class="block text-sm font-medium text-[#1f1b16] dark:text-[#efe9de]">
                                    <i class="bi bi-bank mr-1 text-ember-700 dark:text-ember-400"></i> Transfer bank
                                </span>
                                <span class="block text-xs text-warm-600 dark:text-[#aaa398] mt-0.5">
                                    Transfer ke rekening toko dan unggah bukti bayar.
                                </span>
                            </div>
                        </label>
                    </fieldset>

                    <!-- Pilihan Rekening Bank jika Transfer dipilih -->
                    <div x-show="metodePembayaran === 'Transfer'" x-cloak x-transition class="rounded-xl bg-warm-100 dark:bg-warm-800/80 border border-[#1f1b16]/8 dark:border-white/10 p-4 space-y-2.5">
                        <label for="bank_tujuan" class="block text-xs font-medium text-[#1f1b16] dark:text-[#efe9de]">
                            Rekening tujuan transfer
                        </label>
                        <select id="bank_tujuan" name="bank_tujuan" x-model="bankTujuan"
                                class="w-full rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-50 dark:bg-warm-900 px-3.5 py-2.5 text-sm text-[#1f1b16] dark:text-[#efe9de]">
                            <option value="BCA - 1234567890 (a.n. DMBotzZ)">BCA - 1234567890 (a.n. DMBotzZ)</option>
                            <option value="Mandiri - 9876543210 (a.n. DMBotzZ)">Mandiri - 9876543210 (a.n. DMBotzZ)</option>
                            <option value="BRI - 112233445566 (a.n. DMBotzZ)">BRI - 112233445566 (a.n. DMBotzZ)</option>
                        </select>
                        <p class="text-xs text-warm-600 dark:text-[#aaa398]">
                            Setelah pesanan dibuat, unggah bukti transfer melalui halaman <strong class="font-medium text-[#1f1b16] dark:text-[#efe9de]">Daftar Pesanan</strong>.
                        </p>
                    </div>
                </div>
            <?= form_close() ?>
        </div>

        <!-- KANAN: Kupon Promo, Poin CRM, & Ringkasan Pembayaran -->
        <aside class="lg:col-span-5 space-y-6 lg:sticky lg:top-24">

            <!-- Kupon Promo -->
            <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6 space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-medium text-[#1f1b16] dark:text-[#efe9de] flex items-center gap-2">
                        <i class="bi bi-ticket-perforated text-ember-700 dark:text-ember-400"></i>
                        <span>Kupon promo</span>
                    </h2>
                    <button type="button" x-show="kuponApplied" x-cloak @click="hapusKupon()"
                            class="text-xs font-medium text-red-600 hover:underline">
                        Lepas kupon
                    </button>
                </div>

                <div class="flex gap-2">
                    <input type="text"
                           x-model="kuponInput"
                           placeholder="Masukkan kode kupon"
                           aria-label="Kode kupon"
                           class="flex-1 uppercase font-mono rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3.5 py-2.5 text-sm font-medium text-[#1f1b16] dark:text-[#efe9de] focus:outline-none focus:ring-2 focus:ring-ember-500">
                    <button type="button"
                            @click="terapkanKupon()"
                            :disabled="checkingKupon"
                            class="btn-micro rounded-lg bg-[#1f1b16] hover:bg-warm-800 dark:bg-ember-500 dark:hover:bg-ember-400 text-warm-50 dark:text-[#12110f] font-medium text-xs sm:text-sm px-4 py-2.5">
                        <span x-text="checkingKupon ? '...' : 'Terapkan'"></span>
                    </button>
                </div>

                <p x-show="kuponMessage" x-cloak class="text-xs font-medium"
                   :class="kuponValid ? 'text-green-600 dark:text-[#4cc38a]' : 'text-red-600 dark:text-[#e5484d]'"
                   x-text="kuponMessage"></p>

                <!-- Rekomendasi Kupon Aktif -->
                <?php if (!empty($kuponAktif)): ?>
                    <div class="space-y-1.5 pt-1">
                        <p class="text-xs font-medium text-warm-500 dark:text-[#8a847a]">Kupon tersedia</p>
                        <div class="flex flex-wrap gap-1.5">
                            <?php foreach ($kuponAktif as $kp): ?>
                                <button type="button"
                                        @click="kuponInput = <?= htmlspecialchars(json_encode($kp['kode']), ENT_QUOTES, 'UTF-8') ?>; terapkanKupon()"
                                        class="rounded-md border border-dashed border-ember-600/40 bg-warm-100 dark:bg-warm-800 px-2.5 py-1 text-[11px] font-mono font-medium text-ember-700 dark:text-ember-400 hover:bg-warm-200 dark:hover:bg-warm-700 transition-colors">
                                    <?= esc($kp['kode']) ?> (Min. Rp <?= number_format((int) $kp['min_belanja'], 0, ',', '.') ?>)
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Penukaran Poin Loyalitas CRM -->
            <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-6 space-y-3">
                <div class="flex items-center justify-between">
                    <h2 class="text-base font-medium text-[#1f1b16] dark:text-[#efe9de] flex items-center gap-2">
                        <i class="bi bi-award text-ember-700 dark:text-ember-400"></i>
                        <span>Poin member</span>
                    </h2>
                    <?php if ($isLoggedIn): ?>
                        <span class="rounded-md bg-warm-200 dark:bg-warm-800 px-2.5 py-1 text-[11px] font-medium tabular-nums text-ember-700 dark:text-ember-400">
                            <?= esc($tierMember) ?> &middot; <?= number_format($poinTersedia, 0, ',', '.') ?> poin
                        </span>
                    <?php endif; ?>
                </div>

                <?php if ($isLoggedIn): ?>
                    <?php if ($poinTersedia > 0): ?>
                        <label class="flex items-center justify-between gap-3 rounded-xl bg-warm-100 dark:bg-warm-800 p-3.5 cursor-pointer">
                            <div class="flex items-center gap-2.5">
                                <input type="checkbox" x-model="pakaiPoin" @change="sesuaikanPoin()" class="h-4 w-4 accent-ember-600 rounded">
                                <div class="text-xs sm:text-sm">
                                    <span class="font-medium text-[#1f1b16] dark:text-[#efe9de] block">Tukar poin belanja</span>
                                    <span class="text-warm-600 dark:text-[#aaa398] tabular-nums">1 poin = Rp <?= number_format((int) $nilaiTukarPoin, 0, ',', '.') ?></span>
                                </div>
                            </div>
                            <span class="text-xs font-semibold tabular-nums text-ember-700 dark:text-ember-400"
                                  x-text="'Maks ' + maxPoinBisaDipakai() + ' poin'"></span>
                        </label>

                        <div x-show="pakaiPoin" x-cloak class="space-y-2 pt-1">
                            <div class="flex items-center justify-between text-xs">
                                <label for="input-jumlah-poin" class="font-medium text-warm-600 dark:text-[#aaa398]">Jumlah poin ditukar</label>
                                <span class="font-semibold tabular-nums text-ember-700 dark:text-ember-400"
                                      x-text="'- ' + window.formatRupiah(diskonPoin())"></span>
                            </div>
                            <input id="input-jumlah-poin"
                                   type="number"
                                   min="0"
                                   :max="maxPoinBisaDipakai()"
                                   x-model.number="jumlahPoin"
                                   @input="sesuaikanPoin()"
                                   class="w-full rounded-lg border border-[#1f1b16]/12 dark:border-white/12 bg-warm-100 dark:bg-warm-800 px-3.5 py-2 text-sm font-medium tabular-nums text-[#1f1b16] dark:text-[#efe9de]">
                        </div>
                    <?php else: ?>
                        <p class="text-xs text-warm-600 dark:text-[#aaa398]">
                            Saldo poin Anda saat ini 0. Selesaikan transaksi ini untuk mulai mengumpulkan poin.
                        </p>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="rounded-xl bg-warm-100 dark:bg-warm-800 border border-[#1f1b16]/8 dark:border-white/10 p-3.5 text-xs text-warm-600 dark:text-[#aaa398] space-y-2">
                        <p class="font-medium">
                            <i class="bi bi-info-circle mr-1 text-ember-700 dark:text-ember-400"></i>
                            Anda belum masuk. Lanjutkan checkout untuk masuk atau daftar member dan terima 500 poin awal.
                        </p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Ringkasan Pembayaran -->
            <div class="rounded-2xl bg-[#1c1a18] text-[#efe9de] border border-white/10 p-6 space-y-4">
                <h2 class="text-base font-medium text-ember-400">Ringkasan pembayaran</h2>

                <div class="space-y-2.5 text-sm tabular-nums">
                    <div class="flex justify-between text-[#aaa398]">
                        <span>Subtotal (<span x-text="$store.cart.totalQty"></span> produk)</span>
                        <span class="font-medium text-[#efe9de]" x-text="window.formatRupiah($store.cart.subtotal)"></span>
                    </div>
                    <div class="flex justify-between text-[#aaa398]" x-show="diskonKupon > 0" x-cloak>
                        <span>Diskon kupon (<span class="font-mono" x-text="kuponApplied"></span>)</span>
                        <span class="font-medium text-ember-400" x-text="'- ' + window.formatRupiah(diskonKupon)"></span>
                    </div>
                    <div class="flex justify-between text-[#aaa398]" x-show="diskonPoin() > 0" x-cloak>
                        <span>Potongan poin (<span x-text="jumlahPoin"></span> poin)</span>
                        <span class="font-medium text-ember-400" x-text="'- ' + window.formatRupiah(diskonPoin())"></span>
                    </div>
                    <div class="flex justify-between text-[#aaa398]">
                        <span>Biaya pengiriman</span>
                        <span class="font-medium text-ember-400">Gratis</span>
                    </div>
                </div>

                <div x-show="!($store.cart.loading || checkingKupon)" class="pt-4 border-t border-white/10 flex items-baseline justify-between">
                    <div>
                        <span class="block text-xs text-[#aaa398]">Total pembayaran</span>
                        <span class="block text-2xl font-semibold tabular-nums text-ember-400" x-text="window.formatRupiah(totalBayar())"></span>
                    </div>
                    <span class="rounded-md bg-white/10 px-2.5 py-1 text-xs font-mono text-ember-400">
                        +<span x-text="Math.floor(totalBayar() / 1000)"></span> poin
                    </span>
                </div>

                <!-- Skeleton shimmer saat kalkulasi AJAX keranjang / kupon -->
                <div x-show="$store.cart.loading || checkingKupon" x-cloak aria-busy="true" class="pt-4 border-t border-white/10 flex items-center justify-between gap-4">
                    <div class="space-y-2 flex-1">
                        <div class="h-3 w-24 rounded-full skeleton-shimmer-el"></div>
                        <div class="h-7 w-40 rounded-full skeleton-shimmer-el"></div>
                    </div>
                    <div class="h-7 w-24 rounded-lg skeleton-shimmer-el"></div>
                </div>

                <button type="submit"
                        form="form-checkout"
                        data-fluid-press
                        :disabled="$store.cart.loading || checkingKupon"
                        class="btn-micro btn-cta-shine w-full inline-flex items-center justify-center gap-2 rounded-xl bg-ember-500 hover:bg-ember-400 text-[#12110f] font-semibold text-sm sm:text-base py-3 px-6 disabled:opacity-60">
                    <i class="bi bi-shield-lock"></i>
                    <span><?= $isLoggedIn ? 'Buat pesanan sekarang' : 'Lanjut ke login atau daftar' ?></span>
                </button>
            </div>
        </aside>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function checkoutApp(config) {
        return {
            isLoggedIn: config.isLoggedIn,
            poinTersedia: config.poinTersedia || 0,
            nilaiTukarPoin: config.nilaiTukarPoin || 10,
            kuponInput: config.kodeKuponAwal || '',
            kuponApplied: '',
            diskonKupon: 0,
            kuponMessage: '',
            kuponValid: false,
            checkingKupon: false,
            pakaiPoin: false,
            jumlahPoin: 0,
            metodePembayaran: config.metodeAwal || 'COD',
            bankTujuan: config.bankAwal || 'BCA - 1234567890 (a.n. DMBotzZ)',

            init() {
                if (this.kuponInput.trim() !== '') {
                    this.terapkanKupon();
                }
            },

            bindSwipeItem(el, produkId) {
                if (!el || el.dataset.swipeBound === '1') return;
                el.dataset.swipeBound = '1';

                var startX = 0;
                var startY = 0;
                var currentX = 0;
                var mode = null; // 'swipe' | 'scroll' | null
                var spring = null;
                var samples = [];

                el.addEventListener('pointerdown', (e) => {
                    if (e.target.closest('button, input, a')) return;
                    if (spring) spring.stop();
                    startX = e.clientX;
                    startY = e.clientY;
                    currentX = 0;
                    mode = null;
                    samples = [{ x: 0, t: performance.now() }];
                });

                el.addEventListener('pointermove', (e) => {
                    if (mode === 'scroll' || (startX === 0 && startY === 0)) return;
                    var dx = e.clientX - startX;
                    var dy = e.clientY - startY;

                    // 10px hysteresis: bedakan scroll vertikal vs swipe horizontal
                    if (!mode) {
                        if (Math.hypot(dx, dy) < 10) return;
                        if (Math.abs(dy) > Math.abs(dx)) {
                            mode = 'scroll';
                            return;
                        }
                        mode = 'swipe';
                        el.setPointerCapture(e.pointerId);
                    }

                    currentX = dx > 0 ? window.FluidSpring.rubberBand(dx, 50) : Math.max(-140, dx);
                    el.style.transform = 'translate3d(' + currentX.toFixed(2) + 'px,0,0)';

                    var now = performance.now();
                    samples.push({ x: currentX, t: now });
                    while (samples.length > 4 && now - samples[0].t > 60) {
                        samples.shift();
                    }
                });

                var endSwipe = () => {
                    if (mode !== 'swipe') {
                        startX = 0; startY = 0; mode = null;
                        return;
                    }
                    mode = null;
                    startX = 0; startY = 0;

                    var vx = 0;
                    if (samples.length >= 2) {
                        var dt = (samples[samples.length - 1].t - samples[0].t) / 1000;
                        if (dt > 0.005) vx = (samples[samples.length - 1].x - samples[0].x) / dt;
                    }

                    var projX = window.FluidSpring.projectDecay(currentX, vx, 0.2);
                    if (projX < -85) {
                        spring = window.FluidSpring.animate({
                            from: currentX,
                            to: -260,
                            velocity: vx,
                            response: 0.22,
                            damping: 1.0,
                            onUpdate: (x) => {
                                el.style.transform = 'translate3d(' + x.toFixed(2) + 'px,0,0)';
                                el.style.opacity = Math.max(0, 1 + x / 260).toFixed(3);
                            },
                            onComplete: () => {
                                this.hapusItem(produkId);
                            }
                        });
                    } else {
                        spring = window.FluidSpring.animate({
                            from: currentX,
                            to: 0,
                            velocity: vx,
                            response: 0.26,
                            damping: 1.0,
                            onUpdate: (x) => {
                                el.style.transform = 'translate3d(' + x.toFixed(2) + 'px,0,0)';
                            },
                            onComplete: () => {
                                el.style.transform = '';
                            }
                        });
                    }
                };

                el.addEventListener('pointerup', endSwipe);
                el.addEventListener('pointercancel', endSwipe);
            },

            async ubahQtyItem(produkId, qtyBaru) {
                await Alpine.store('cart').updateQty(produkId, qtyBaru);
                if (this.kuponApplied) {
                    await this.terapkanKupon(true);
                }
                this.sesuaikanPoin();
            },

            async hapusItem(produkId) {
                await Alpine.store('cart').remove(produkId);
                if (this.kuponApplied && Alpine.store('cart').items.length > 0) {
                    await this.terapkanKupon(true);
                } else if (Alpine.store('cart').items.length === 0) {
                    this.hapusKupon();
                }
                this.sesuaikanPoin();
            },

            async terapkanKupon(silent = false) {
                var kode = (this.kuponInput || '').trim();
                if (!kode) {
                    if (!silent) {
                        this.kuponValid = false;
                        this.kuponMessage = 'Masukkan kode kupon terlebih dahulu.';
                    }
                    return;
                }

                this.checkingKupon = true;
                try {
                    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                    var csrfHeader = document.querySelector('meta[name="csrf-header"]');
                    var headers = {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
                    };
                    if (csrfMeta && csrfHeader) {
                        headers[csrfHeader.getAttribute('content')] = csrfMeta.getAttribute('content');
                    }

                    var res = await fetch(window.__STORE_URLS__.cekKupon, {
                        method: 'POST',
                        headers: headers,
                        body: new URLSearchParams({ kode_kupon: kode }).toString()
                    });
                    var data = await res.json();
                    if (data.csrf_hash) window.updateCsrfTokens(data.csrf_hash);

                    this.kuponValid = !!data.valid;
                    this.kuponMessage = data.message || '';
                    if (data.valid) {
                        this.kuponApplied = data.kode;
                        this.diskonKupon = Number(data.diskon || 0);
                    } else {
                        this.kuponApplied = '';
                        this.diskonKupon = 0;
                    }
                    this.sesuaikanPoin();
                } catch (e) {
                    this.kuponValid = false;
                    this.kuponMessage = 'Gagal memeriksa kode kupon.';
                } finally {
                    this.checkingKupon = false;
                }
            },

            hapusKupon() {
                this.kuponInput = '';
                this.kuponApplied = '';
                this.diskonKupon = 0;
                this.kuponMessage = '';
                this.kuponValid = false;
                this.sesuaikanPoin();
            },

            sisaSetelahKupon() {
                return Math.max(0, Number(Alpine.store('cart').subtotal || 0) - Number(this.diskonKupon || 0));
            },

            maxPoinBisaDipakai() {
                var maxDariTagihan = Math.floor(this.sisaSetelahKupon() / this.nilaiTukarPoin);
                return Math.max(0, Math.min(this.poinTersedia, maxDariTagihan));
            },

            sesuaikanPoin() {
                var maks = this.maxPoinBisaDipakai();
                if (!this.pakaiPoin) {
                    this.jumlahPoin = 0;
                    return;
                }
                if (!this.jumlahPoin || this.jumlahPoin <= 0) {
                    this.jumlahPoin = maks;
                } else if (this.jumlahPoin > maks) {
                    this.jumlahPoin = maks;
                }
            },

            diskonPoin() {
                if (!this.pakaiPoin) return 0;
                return Math.min(this.sisaSetelahKupon(), Number(this.jumlahPoin || 0) * this.nilaiTukarPoin);
            },

            totalBayar() {
                return Math.max(0, this.sisaSetelahKupon() - this.diskonPoin());
            }
        };
    }
</script>
<?= $this->endSection() ?>
