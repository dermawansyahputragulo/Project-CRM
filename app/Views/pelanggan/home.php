<?= $this->extend('layout/pelanggan/main') ?>

<?= $this->section('styles') ?>
<script>
    document.documentElement.classList.add('dm-preloading');
    setTimeout(function () {
        document.documentElement.classList.remove('dm-preloading');
    }, 2200);
</script>
<style>
html.dm-preloading header {
  opacity: 0 !important;
  visibility: hidden !important;
  pointer-events: none !important;
}
header {
  transition: opacity 0.35s cubic-bezier(0.22, 1, 0.36, 1);
}

/*
 * From Uiverse.io by andrew-manzyk - https://uiverse.io/andrew-manzyk/unlucky-mouse-21
 * MIT License, Copyright (c) andrew-manzyk (Andrew Manzyk)
 */
.dm-home-preloader {
  position: fixed;
  inset: 0;
  z-index: 9999;
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  background-color: #161513;
  transition: opacity 0.45s cubic-bezier(0.22, 1, 0.36, 1), visibility 0.45s ease;
}

.dm-home-preloader.is-done {
  opacity: 0;
  visibility: hidden;
  pointer-events: none;
}

.dm-home-loader {
  --main-size: 4em;
  --text-color: #efe9de;
  --shine-color: #f59e0b40;
  --shadow-color: #8a847a;
  display: flex;
  justify-content: center;
  align-items: center;
  overflow: hidden;
  user-select: none;
  position: relative;
  font-size: clamp(2.6rem, 6vw, 4rem);
  font-weight: 600;
  text-transform: uppercase;
  color: var(--text-color);
  width: 7.3em;
  height: 1em;
  filter: drop-shadow(0 0 0.05em var(--shine-color));
}

.dm-home-loader .dm-loader-text {
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
  white-space: nowrap;
  overflow: hidden;
  position: absolute;
}

.dm-home-loader .dm-loader-text:nth-child(1) {
  clip-path: polygon(0% 0%, 11.11% 0%, 11.11% 100%, 0% 100%);
  font-size: calc(var(--main-size) / 20);
  margin-left: -2.1em;
  opacity: 0.6;
}

.dm-home-loader .dm-loader-text:nth-child(2) {
  clip-path: polygon(11.11% 0%, 22.22% 0%, 22.22% 100%, 11.11% 100%);
  font-size: calc(var(--main-size) / 16);
  margin-left: -0.98em;
  opacity: 0.7;
}

.dm-home-loader .dm-loader-text:nth-child(3) {
  clip-path: polygon(22.22% 0%, 33.33% 0%, 33.33% 100%, 22.22% 100%);
  font-size: calc(var(--main-size) / 13);
  margin-left: -0.33em;
  opacity: 0.8;
}

.dm-home-loader .dm-loader-text:nth-child(4) {
  clip-path: polygon(33.33% 0%, 44.44% 0%, 44.44% 100%, 33.33% 100%);
  font-size: calc(var(--main-size) / 11);
  margin-left: -0.05em;
  opacity: 0.9;
}

.dm-home-loader .dm-loader-text:nth-child(5) {
  clip-path: polygon(44.44% 0%, 55.55% 0%, 55.55% 100%, 44.44% 100%);
  font-size: calc(var(--main-size) / 10);
  margin-left: 0em;
  opacity: 1;
}

.dm-home-loader .dm-loader-text:nth-child(6) {
  clip-path: polygon(55.55% 0%, 66.66% 0%, 66.66% 100%, 55.55% 100%);
  font-size: calc(var(--main-size) / 11);
  margin-left: 0.05em;
  opacity: 0.9;
}

.dm-home-loader .dm-loader-text:nth-child(7) {
  clip-path: polygon(66.66% 0%, 77.77% 0%, 77.77% 100%, 66.66% 100%);
  font-size: calc(var(--main-size) / 13);
  margin-left: 0.33em;
  opacity: 0.8;
}

.dm-home-loader .dm-loader-text:nth-child(8) {
  clip-path: polygon(77.77% 0%, 88.88% 0%, 88.88% 100%, 77.77% 100%);
  font-size: calc(var(--main-size) / 16);
  margin-left: 0.98em;
  opacity: 0.7;
}

.dm-home-loader .dm-loader-text:nth-child(9) {
  clip-path: polygon(88.88% 0%, 100% 0%, 100% 100%, 88.88% 100%);
  font-size: calc(var(--main-size) / 20);
  margin-left: 2.1em;
  opacity: 0.6;
}

.dm-home-loader .dm-loader-text span {
  animation:
    dm-loader-scrolling 2s cubic-bezier(0.1, 0.6, 0.9, 0.4) infinite,
    dm-loader-shadow 2s cubic-bezier(0.1, 0.6, 0.9, 0.4) infinite;
}

.dm-home-loader .dm-loader-text:nth-child(1) span {
  background: linear-gradient(
    to right,
    var(--text-color) 4%,
    var(--shadow-color) 7%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.dm-home-loader .dm-loader-text:nth-child(2) span {
  background: linear-gradient(
    to right,
    var(--text-color) 9%,
    var(--shadow-color) 13%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.dm-home-loader .dm-loader-text:nth-child(3) span {
  background: linear-gradient(
    to right,
    var(--text-color) 15%,
    var(--shadow-color) 18%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.dm-home-loader .dm-loader-text:nth-child(4) span {
  background: linear-gradient(
    to right,
    var(--text-color) 20%,
    var(--shadow-color) 23%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.dm-home-loader .dm-loader-text:nth-child(6) span {
  background: linear-gradient(
    to right,
    var(--shadow-color) 29%,
    var(--text-color) 32%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.dm-home-loader .dm-loader-text:nth-child(7) span {
  background: linear-gradient(
    to right,
    var(--shadow-color) 34%,
    var(--text-color) 37%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.dm-home-loader .dm-loader-text:nth-child(8) span {
  background: linear-gradient(
    to right,
    var(--shadow-color) 39%,
    var(--text-color) 42%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.dm-home-loader .dm-loader-text:nth-child(9) span {
  background: linear-gradient(
    to right,
    var(--shadow-color) 45%,
    var(--text-color) 48%
  );
  background-size: 200% auto;
  background-clip: text;
  color: transparent;
}

.dm-home-loader .dm-loader-line {
  position: relative;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  height: 0.05em;
  width: calc(var(--main-size) / 2);
  margin-top: 0.9em;
  border-radius: 0.05em;
}

.dm-home-loader .dm-loader-line::before {
  content: "";
  position: absolute;
  height: 100%;
  width: 100%;
  background-color: var(--text-color);
  opacity: 0.3;
}

.dm-home-loader .dm-loader-line::after {
  content: "";
  position: absolute;
  height: 100%;
  width: 100%;
  background-color: var(--text-color);
  border-radius: 0.05em;
  transform: translateX(-90%);
  animation: dm-loader-wobble 2s cubic-bezier(0.5, 0.8, 0.5, 0.2) infinite;
}

@keyframes dm-loader-wobble {
  0% {
    transform: translateX(-90%);
  }
  50% {
    transform: translateX(90%);
  }
  100% {
    transform: translateX(-90%);
  }
}

@keyframes dm-loader-scrolling {
  0% {
    transform: translateX(-100%);
  }
  100% {
    transform: translateX(100%);
  }
}

@keyframes dm-loader-shadow {
  0% {
    background-position: -98% 0;
  }
  100% {
    background-position: 102% 0;
  }
}
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- From Uiverse.io by andrew-manzyk - https://uiverse.io/andrew-manzyk/unlucky-mouse-21 (MIT License, Copyright (c) andrew-manzyk) -->
<div id="dm-home-preloader"
     x-data="{ done: false }"
     x-init="
        const finish = () => {
            if (done) return;
            done = true;
            document.documentElement.classList.remove('dm-preloading');
            setTimeout(() => $el.remove(), 480);
        };
        const minWait = window.FluidSpring && window.FluidSpring.prefersReduced() ? 150 : 650;
        if (document.readyState === 'complete') {
            setTimeout(finish, minWait);
        } else {
            window.addEventListener('load', () => setTimeout(finish, minWait), { once: true });
        }
        setTimeout(finish, 1800);
     "
     :class="done ? 'is-done' : ''"
     class="dm-home-preloader"
     role="status"
     aria-label="Memuat DMBotzZ">
    <div class="dm-home-loader">
        <div class="dm-loader-text"><span>Loading</span></div>
        <div class="dm-loader-text"><span>Loading</span></div>
        <div class="dm-loader-text"><span>Loading</span></div>
        <div class="dm-loader-text"><span>Loading</span></div>
        <div class="dm-loader-text"><span>Loading</span></div>
        <div class="dm-loader-text"><span>Loading</span></div>
        <div class="dm-loader-text"><span>Loading</span></div>
        <div class="dm-loader-text"><span>Loading</span></div>
        <div class="dm-loader-text"><span>Loading</span></div>
        <div class="dm-loader-line"></div>
    </div>
</div>

<!-- HERO SECTION -->
<section id="hero-section" class="relative overflow-hidden bg-[#161513] text-[#efe9de] border-b border-white/10">
    <!-- Dekorasi latar belakang Parallax (halus, hangat) -->
    <div data-parallax="-70" class="pointer-events-none absolute -top-24 -right-24 h-96 w-96 rounded-full bg-ember-500/10 blur-3xl"></div>
    <div data-parallax="60" class="pointer-events-none absolute -bottom-24 -left-24 h-80 w-80 rounded-full bg-amber-700/10 blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 lg:py-24 relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center gap-2 rounded-full bg-white/5 border border-white/10 px-3.5 py-1.5 text-xs font-medium text-ember-400">
                    <i class="bi bi-award"></i>
                    <span>Katalog belanja &amp; poin member DMBotzZ</span>
                </div>

                <!-- Judul Hero: muncul per kata langsung saat halaman dibuka -->
                <h1 data-hero-words class="text-3xl sm:text-5xl font-medium tracking-tight leading-[1.08] text-[#efe9de]">
                    Belanja produk pilihan, kumpulkan poin di setiap transaksi
                </h1>

                <p class="text-base sm:text-lg text-[#aaa398] max-w-xl leading-relaxed">
                    Katalog terkurasi dengan harga transparan, kupon potongan langsung, serta pembayaran <strong class="font-medium text-[#efe9de]">COD</strong> atau <strong class="font-medium text-[#efe9de]">Transfer Bank</strong>.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="<?= site_url('/') ?>#katalog-produk"
                       data-fluid-press
                       @click="$store.nav.scrollToSection($event, 'produk', '#katalog-produk')"
                       class="btn-micro btn-cta-shine group inline-flex items-center gap-2 rounded-xl bg-ember-500 hover:bg-ember-400 text-[#12110f] font-semibold text-sm sm:text-base px-6 py-3">
                        <i class="bi bi-bag transition-transform duration-200 group-hover:scale-105"></i>
                        <span>Lihat katalog</span>
                    </a>

                    <?php if (!session()->get('logged_in')): ?>
                        <a href="<?= site_url('register') ?>"
                           data-fluid-press
                           class="btn-micro group inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 text-[#efe9de] font-medium text-sm sm:text-base px-6 py-3">
                            <i class="bi bi-person-plus text-ember-400"></i>
                            <span>Daftar member (+500 poin)</span>
                        </a>
                    <?php else: ?>
                        <a href="<?= site_url('pesanan') ?>"
                           data-fluid-press
                           class="btn-micro group inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 hover:bg-white/10 text-[#efe9de] font-medium text-sm sm:text-base px-6 py-3">
                            <i class="bi bi-receipt-cutoff text-ember-400"></i>
                            <span>Daftar pesanan</span>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Trust Metrics -->
                <div class="grid grid-cols-3 gap-4 pt-6 max-w-lg border-t border-white/10">
                    <div>
                        <p class="text-xl sm:text-2xl font-medium tabular-nums text-ember-400"><?= count($produk) ?></p>
                        <p class="text-xs text-[#aaa398]">Produk aktif</p>
                    </div>
                    <div>
                        <p class="text-xl sm:text-2xl font-medium tabular-nums text-ember-400">2x</p>
                        <p class="text-xs text-[#aaa398]">Poin Platinum</p>
                    </div>
                    <div>
                        <p class="text-xl sm:text-2xl font-medium text-ember-400">COD &amp; TF</p>
                        <p class="text-xs text-[#aaa398]">Metode bayar</p>
                    </div>
                </div>
            </div>

            <!-- Kartu Promo Kupon CRM Aktif dengan efek Parallax subtle -->
            <div class="lg:col-span-5" data-parallax="36">
                <div class="card-hover-fx rounded-2xl bg-[#1c1a18] border border-white/10 p-6 sm:p-7 space-y-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-ember-400">Promo member</p>
                            <h2 class="text-xl font-medium text-[#efe9de] mt-0.5">Kupon siap pakai</h2>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/5 border border-white/10 text-ember-400">
                            <i class="bi bi-ticket-perforated text-lg"></i>
                        </span>
                    </div>

                    <div class="space-y-3">
                        <?php if (!empty($kupon)): ?>
                            <?php foreach (array_slice($kupon, 0, 3) as $kp): ?>
                                <div class="rounded-xl bg-[#262421] border border-white/10 hover:border-ember-500/40 transition-colors p-4 flex items-center justify-between gap-3">
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-[#efe9de] truncate"><?= esc($kp['nama_promo']) ?></p>
                                        <p class="text-xs text-[#aaa398] mt-0.5 tabular-nums">
                                            Min. belanja Rp <?= number_format((int) $kp['min_belanja'], 0, ',', '.') ?>
                                        </p>
                                    </div>
                                    <span class="shrink-0 rounded-md bg-ember-500/15 border border-ember-500/30 px-2.5 py-1 text-xs font-mono font-medium text-ember-400">
                                        <?= esc($kp['kode']) ?>
                                    </span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="rounded-xl bg-[#262421] border border-white/10 p-4 text-sm text-[#aaa398]">
                                Daftar sebagai member untuk menerima 500 poin awal dan akses kupon promo.
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="rounded-xl bg-white/5 px-4 py-3 text-xs text-[#aaa398] flex items-center gap-2.5">
                        <i class="bi bi-shield-check text-ember-400 text-base"></i>
                        <span>Masukkan kode kupon di halaman checkout untuk potongan otomatis.</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- SECTION PRODUK (4 GRID) -->
<section id="katalog-produk"
         x-data="{
            selectedKategori: 'Semua',
            searchQuery: '',
            isFiltering: false,
            filterTimer: null,
            triggerShimmer() {
                this.isFiltering = true;
                clearTimeout(this.filterTimer);
                this.filterTimer = setTimeout(() => {
                    this.isFiltering = false;
                }, 240);
            },
            pilihKategori(kat) {
                if (this.selectedKategori === kat) return;
                this.selectedKategori = kat;
                this.triggerShimmer();
            }
         }"
         class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">

    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8">
        <div>
            <span class="text-xs font-medium text-ember-700 dark:text-ember-400">Katalog pilihan</span>
            <h2 data-scroll-words class="text-2xl sm:text-3xl font-medium text-[#1f1b16] dark:text-[#efe9de] mt-1">
                Produk terbaru kami
            </h2>
            <p class="text-sm text-warm-600 dark:text-[#aaa398] mt-1">Pilih produk untuk melihat detail stok, deskripsi, dan estimasi poin</p>
        </div>

        <!-- Search Produk -->
        <div class="flex flex-col sm:flex-row gap-3 w-full md:w-auto">
            <div class="relative flex-1 sm:w-64">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-warm-500 text-sm"></i>
                <input type="search"
                       x-model="searchQuery"
                       @input.debounce.180ms="triggerShimmer()"
                       placeholder="Cari produk"
                       aria-label="Cari produk"
                       class="w-full rounded-xl border border-[#1f1b16]/12 dark:border-white/12 bg-warm-50 dark:bg-warm-900 pl-10 pr-4 py-2.5 text-sm text-[#1f1b16] dark:text-[#efe9de] placeholder:text-warm-500 focus:outline-none focus:ring-2 focus:ring-ember-500">
            </div>
        </div>
    </div>

    <!-- Filter Chips Kategori -->
    <div class="flex flex-wrap items-center gap-2 mb-8">
        <button type="button"
                data-fluid-press
                @click="pilihKategori('Semua')"
                :class="selectedKategori === 'Semua'
                    ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f] border-transparent'
                    : 'bg-warm-50 dark:bg-warm-900 text-warm-600 dark:text-[#aaa398] border-[#1f1b16]/12 dark:border-white/12 hover:bg-warm-200/70 dark:hover:bg-warm-800'"
                class="nav-link-clean rounded-full border px-4 py-1.5 text-xs font-medium">
            Semua produk
        </button>
        <?php foreach ($kategori as $kat): ?>
            <button type="button"
                    data-fluid-press
                    @click="pilihKategori(<?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?>)"
                    :class="selectedKategori === <?= htmlspecialchars(json_encode($kat), ENT_QUOTES, 'UTF-8') ?>
                        ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f] border-transparent'
                        : 'bg-warm-50 dark:bg-warm-900 text-warm-600 dark:text-[#aaa398] border-[#1f1b16]/12 dark:border-white/12 hover:bg-warm-200/70 dark:hover:bg-warm-800'"
                    class="nav-link-clean rounded-full border px-4 py-1.5 text-xs font-medium">
                <?= esc($kat) ?>
            </button>
        <?php endforeach; ?>
    </div>

    <!-- Skeleton Shimmer Overlay saat Filter / Search Berjalan -->
    <div x-show="isFiltering" x-cloak aria-busy="true" aria-label="Memuat produk"
         class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php for ($s = 0; $s < 4; $s++): ?>
            <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 overflow-hidden">
                <div class="aspect-[4/3] skeleton-shimmer-el"></div>
                <div class="p-5 space-y-3">
                    <div class="h-3 w-1/3 rounded-full skeleton-shimmer-el"></div>
                    <div class="h-4 w-5/6 rounded-full skeleton-shimmer-el"></div>
                    <div class="h-3 w-2/3 rounded-full skeleton-shimmer-el"></div>
                    <div class="pt-3 border-t border-[#1f1b16]/8 dark:border-white/10 space-y-2.5">
                        <div class="h-5 w-1/2 rounded-full skeleton-shimmer-el"></div>
                        <div class="h-10 w-full rounded-xl skeleton-shimmer-el"></div>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>

    <!-- Grid 4 Kolom Produk -->
    <?php if (!empty($produk)): ?>
        <div x-show="!isFiltering" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <?php foreach ($produk as $idx => $row): ?>
                <?php
                $imgName = !empty($row['gambar']) ? $row['gambar'] : 'noimage.jpg';
                $imgPath = base_url('uploads/produk/' . $imgName);
                $stokNum = (int) $row['stok'];
                $poinEst = (int) floor((int) $row['harga'] / 1000);
                $namaEsc = mb_strtolower($row['nmproduk'] . ' ' . $row['kategori'] . ' ' . $row['kdproduk']);
                $loadAttr = $idx < 4 ? 'eager' : 'lazy';
                ?>
                <article data-stagger-card
                         x-show="(selectedKategori === 'Semua' || selectedKategori === <?= htmlspecialchars(json_encode($row['kategori']), ENT_QUOTES, 'UTF-8') ?>) && (searchQuery.trim() === '' || <?= htmlspecialchars(json_encode($namaEsc), ENT_QUOTES, 'UTF-8') ?>.includes(searchQuery.trim().toLowerCase()))"
                         class="card-hover-fx group flex flex-col rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 hover:border-ember-600/40 dark:hover:border-ember-500/40 overflow-hidden">
                    <!-- Gambar Produk dengan Skeleton Shimmer saat loading & inset outline -->
                    <div class="skeleton-box relative aspect-[4/3] bg-warm-200 dark:bg-warm-800 overflow-hidden" aria-busy="true">
                        <img src="<?= esc($imgPath) ?>"
                             alt="<?= esc($row['nmproduk']) ?>"
                             width="400"
                             height="300"
                             loading="<?= $loadAttr ?>"
                             decoding="async"
                             onerror="this.src='https://placehold.co/400x300/262421/f59e0b?text=<?= urlencode($row['nmproduk']) ?>'"
                             class="skeleton-target img-inset-outline h-full w-full object-cover group-hover:scale-105 transition-transform duration-500">

                        <span class="absolute top-3 left-3 rounded-md bg-[#161513]/85 backdrop-blur-sm text-[#efe9de] px-2.5 py-1 text-[11px] font-medium">
                            <?= esc($row['kategori']) ?>
                        </span>

                        <?php if ($stokNum <= 0): ?>
                            <span class="absolute top-3 right-3 rounded-md bg-red-600 text-white px-2.5 py-1 text-[11px] font-medium">
                                Habis
                            </span>
                        <?php elseif ($stokNum <= 10): ?>
                            <span class="absolute top-3 right-3 rounded-md bg-ember-500 text-[#12110f] px-2.5 py-1 text-[11px] font-medium tabular-nums">
                                Sisa <?= $stokNum ?>
                            </span>
                        <?php endif; ?>
                    </div>

                    <!-- Detail Card -->
                    <div class="flex-1 p-5 flex flex-col justify-between gap-4">
                        <div>
                            <div class="flex items-center justify-between text-[11px] font-mono text-warm-500 dark:text-[#8a847a]">
                                <span><?= esc($row['kdproduk']) ?></span>
                                <span class="text-ember-700 dark:text-ember-400 font-medium">+<?= $poinEst ?> poin</span>
                            </div>
                            <h3 class="mt-1.5 text-base font-medium text-[#1f1b16] dark:text-[#efe9de] line-clamp-2 leading-snug group-hover:text-ember-700 dark:group-hover:text-ember-400 transition-colors">
                                <?= esc($row['nmproduk']) ?>
                            </h3>
                            <p class="mt-1.5 text-xs text-warm-600 dark:text-[#aaa398] line-clamp-2">
                                <?= esc($row['deskripsi'] ?? '') ?>
                            </p>
                        </div>

                        <div class="pt-3 border-t border-[#1f1b16]/8 dark:border-white/10 space-y-3">
                            <div class="flex items-baseline justify-between">
                                <span class="text-lg font-semibold tabular-nums text-[#1f1b16] dark:text-ember-400">
                                    Rp <?= number_format((float) $row['harga'], 0, ',', '.') ?>
                                </span>
                                <span class="text-xs tabular-nums text-warm-500 dark:text-[#8a847a]">
                                    Stok <?= $stokNum ?> <?= esc($row['satuan']) ?>
                                </span>
                            </div>

                            <a href="<?= site_url('produk-detail/' . $row['id']) ?>"
                               data-fluid-press
                               class="btn-micro w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#1f1b16] hover:bg-warm-800 dark:bg-ember-500 dark:hover:bg-ember-400 text-warm-50 dark:text-[#12110f] font-medium text-sm py-2.5 px-4">
                                <i class="bi bi-eye"></i>
                                <span>Lihat produk</span>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-12 text-center">
            <i class="bi bi-box-seam text-3xl text-warm-500"></i>
            <p class="mt-3 text-base font-medium text-warm-600 dark:text-[#aaa398]">Belum ada produk tersedia</p>
        </div>
    <?php endif; ?>
</section>

<!-- SECTION ABOUT / TENTANG TOKO & PINNED BENEFIT MEMBER CRM -->
<section id="tentang-kami" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6 pb-12">
    <div id="tentang-pin-container" class="rounded-2xl bg-warm-50 dark:bg-warm-900 border border-[#1f1b16]/8 dark:border-white/10 p-8 sm:p-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            <!-- Kolom Kiri (Scroll Content) -->
            <div id="tentang-scroll-col" class="lg:col-span-6 space-y-6">
                <div class="space-y-4">
                    <span class="text-xs font-medium text-ember-700 dark:text-ember-400">Tentang DMBotzZ</span>
                    <h2 data-scroll-words class="text-2xl sm:text-3xl font-medium text-[#1f1b16] dark:text-[#efe9de] leading-tight">
                        Belanja dan program loyalitas pelanggan dalam satu alur
                    </h2>
                    <p class="text-sm sm:text-base text-warm-600 dark:text-[#aaa398] leading-relaxed">
                        Setiap pesanan tercatat otomatis dalam sistem <strong class="font-medium text-[#1f1b16] dark:text-[#efe9de]">CRM DMBotzZ</strong>. Poin yang terkumpul dapat ditukar sebagai potongan transaksi, sekaligus menaikkan level member dari Silver, Gold, hingga Platinum.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="card-hover-fx rounded-xl border border-[#1f1b16]/8 dark:border-white/10 bg-warm-100/70 dark:bg-warm-800/50 p-4 flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-warm-200 dark:bg-warm-800 text-ember-700 dark:text-ember-400">
                            <i class="bi bi-award text-base"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de]">Poin &amp; tier otomatis</h3>
                            <p class="text-xs text-warm-600 dark:text-[#aaa398] mt-0.5">Setiap transaksi menambah poin dan menaikkan level member</p>
                        </div>
                    </div>
                    <div class="card-hover-fx rounded-xl border border-[#1f1b16]/8 dark:border-white/10 bg-warm-100/70 dark:bg-warm-800/50 p-4 flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-warm-200 dark:bg-warm-800 text-ember-700 dark:text-ember-400">
                            <i class="bi bi-wallet2 text-base"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de]">COD &amp; transfer bank</h3>
                            <p class="text-xs text-warm-600 dark:text-[#aaa398] mt-0.5">Mendukung pembayaran di tempat maupun transfer dengan bukti unggah</p>
                        </div>
                    </div>
                    <div class="card-hover-fx rounded-xl border border-[#1f1b16]/8 dark:border-white/10 bg-warm-100/70 dark:bg-warm-800/50 p-4 flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-warm-200 dark:bg-warm-800 text-ember-700 dark:text-ember-400">
                            <i class="bi bi-ticket-detailed text-base"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de]">Kupon promo</h3>
                            <p class="text-xs text-warm-600 dark:text-[#aaa398] mt-0.5">Gunakan diskon persentase atau nominal langsung di checkout</p>
                        </div>
                    </div>
                    <div class="card-hover-fx rounded-xl border border-[#1f1b16]/8 dark:border-white/10 bg-warm-100/70 dark:bg-warm-800/50 p-4 flex items-start gap-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-warm-200 dark:bg-warm-800 text-ember-700 dark:text-ember-400">
                            <i class="bi bi-chat-square-text text-base"></i>
                        </span>
                        <div>
                            <h3 class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de]">Ulasan &amp; bantuan</h3>
                            <p class="text-xs text-warm-600 dark:text-[#aaa398] mt-0.5">Kirim ulasan atau pertanyaan pesanan langsung ke tim admin</p>
                        </div>
                    </div>
                </div>

                <!-- Alur Pengalaman CRM -->
                <div class="space-y-3 pt-2">
                    <h3 class="text-sm font-medium text-warm-600 dark:text-[#aaa398]">Alur program loyalitas</h3>
                    <div class="space-y-3 text-sm">
                        <div class="rounded-xl border border-[#1f1b16]/8 dark:border-white/10 p-4 flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] text-xs font-mono font-semibold">1</span>
                            <div>
                                <p class="font-medium text-[#1f1b16] dark:text-[#efe9de]">Daftar member dengan bonus awal</p>
                                <p class="text-xs text-warm-600 dark:text-[#aaa398] mt-0.5">Akun member baru menerima 500 poin awal yang siap dipakai saat checkout.</p>
                            </div>
                        </div>
                        <div class="rounded-xl border border-[#1f1b16]/8 dark:border-white/10 p-4 flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] text-xs font-mono font-semibold">2</span>
                            <div>
                                <p class="font-medium text-[#1f1b16] dark:text-[#efe9de]">Gabungkan kupon dan poin</p>
                                <p class="text-xs text-warm-600 dark:text-[#aaa398] mt-0.5">Terapkan kode kupon dan saldo poin sekaligus sebelum memilih COD atau Transfer.</p>
                            </div>
                        </div>
                        <div class="rounded-xl border border-[#1f1b16]/8 dark:border-white/10 p-4 flex items-start gap-3">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] text-xs font-mono font-semibold">3</span>
                            <div>
                                <p class="font-medium text-[#1f1b16] dark:text-[#efe9de]">Naik level hingga Platinum</p>
                                <p class="text-xs text-warm-600 dark:text-[#aaa398] mt-0.5">Akumulasi total belanja otomatis menaikkan pengali poin hingga 2x setiap transaksi.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan (Pinned Section di Desktop >= 1024px) -->
            <div class="lg:col-span-6">
                <div id="crm-pin-card" class="rounded-2xl bg-[#1c1a18] text-[#efe9de] p-7 sm:p-8 space-y-6 border border-white/10">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-medium text-ember-400">Tingkat member CRM</h3>
                        <span class="rounded-md bg-white/10 px-2.5 py-1 text-xs font-mono text-[#aaa398]">Auto upgrade</span>
                    </div>
                    <div class="space-y-3 text-sm tabular-nums">
                        <div class="flex items-center justify-between rounded-xl bg-white/5 px-4 py-3">
                            <span class="font-medium">Bronze</span>
                            <span class="text-xs text-[#aaa398]">1x poin per transaksi</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-white/5 px-4 py-3">
                            <span class="font-medium text-[#efe9de]">Silver (&ge; Rp 500rb)</span>
                            <span class="text-xs text-ember-400 font-medium">1.25x bonus poin</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-white/5 px-4 py-3">
                            <span class="font-medium text-ember-400">Gold (&ge; Rp 2jt)</span>
                            <span class="text-xs text-ember-400 font-medium">1.5x bonus poin</span>
                        </div>
                        <div class="flex items-center justify-between rounded-xl bg-white/10 border border-ember-500/40 px-4 py-3">
                            <span class="font-medium text-ember-400">Platinum (&ge; Rp 5jt)</span>
                            <span class="text-xs text-ember-400 font-semibold">2x bonus poin</span>
                        </div>
                    </div>
                    <?php if (!session()->get('logged_in')): ?>
                        <a href="<?= site_url('register') ?>"
                           class="btn-micro w-full inline-flex items-center justify-center gap-2 rounded-xl bg-ember-500 hover:bg-ember-400 text-[#12110f] font-semibold text-sm py-3 px-5">
                            <span>Gabung &amp; klaim 500 poin</span>
                            <i class="bi bi-arrow-right"></i>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // ScrollSpy Active Navbar (berlaku dengan atau tanpa reduced motion)
        var sections = [
            { id: '#hero-section', tab: 'beranda' },
            { id: '#katalog-produk', tab: 'produk' },
            { id: '#tentang-kami', tab: 'tentang' }
        ];

        if ('IntersectionObserver' in window) {
            var navObserver = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting && window.Alpine && Alpine.store('nav')) {
                        var match = sections.find(function (s) { return '#' + entry.target.id === s.id; });
                        if (match) {
                            Alpine.store('nav').setActive(match.tab);
                        }
                    }
                });
            }, { rootMargin: '-35% 0px -50% 0px', threshold: 0.01 });

            sections.forEach(function (s) {
                var el = document.querySelector(s.id);
                if (el) navObserver.observe(el);
            });
        }

        if (window.FluidSpring && window.FluidSpring.prefersReduced()) {
            return;
        }

        var initHomeScrollFx = function () {
            if (typeof gsap === 'undefined' || typeof ScrollTrigger === 'undefined') {
                return;
            }

            // 1. Parallax Layers di Hero
            document.querySelectorAll('[data-parallax]').forEach(function (el) {
                var yShift = parseFloat(el.dataset.parallax || '40');
                gsap.to(el, {
                    y: yShift,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: '#hero-section',
                        start: 'top top',
                        end: 'bottom top',
                        scrub: 0.8
                    }
                });
            });

            // 2. Stagger Masuk Card Produk saat discroll
            var cards = gsap.utils.toArray('[data-stagger-card]');
            if (cards.length) {
                gsap.from(cards, {
                    y: 28,
                    opacity: 0,
                    duration: 0.55,
                    ease: 'power2.out',
                    stagger: 0.07,
                    clearProps: 'transform',
                    scrollTrigger: {
                        trigger: '#katalog-produk',
                        start: 'top 80%',
                        once: true
                    }
                });
            }

            // 3. Pinned Section di Tentang Kami & Benefit Member CRM (Desktop >= 1024px)
            var mm = gsap.matchMedia();
            mm.add('(min-width: 1024px)', function () {
                var pinCard = document.querySelector('#crm-pin-card');
                var scrollCol = document.querySelector('#tentang-scroll-col');
                if (!pinCard || !scrollCol) return;

                ScrollTrigger.create({
                    trigger: '#tentang-pin-container',
                    start: 'top 96px',
                    end: function () {
                        var distance = scrollCol.offsetHeight - pinCard.offsetHeight;
                        return '+=' + Math.max(120, distance);
                    },
                    pin: pinCard,
                    pinSpacing: true,
                    anticipatePin: 1
                });
            });
        };

        requestAnimationFrame(function () {
            if ('requestIdleCallback' in window) {
                requestIdleCallback(initHomeScrollFx, { timeout: 450 });
            } else {
                setTimeout(initHomeScrollFx, 60);
            }
        });
    });
</script>
<?= $this->endSection() ?>
