<?php
$uri        = uri_string();
$isLoggedIn = (bool) session()->get('logged_in');
$namaUser   = (string) (session()->get('nama') ?? 'Member');
$roleUser   = (string) (session()->get('role') ?? 'member');
$memberInfo = $member ?? null;
$poinUser   = (int) ($memberInfo['poin'] ?? 0);
$tierUser   = (string) ($memberInfo['tier'] ?? 'Bronze');
?>
<header x-data="navbarController()"
        @keydown.escape.window="closeAll()"
        class="fixed top-3 inset-x-0 z-40 px-3 sm:px-6 pointer-events-none">

    <!-- Floating Pill Capsule -->
    <div @mouseenter="hovered = true"
         @mouseleave="hovered = false"
         @focusin="hovered = true"
         @focusout="if (!$el.contains($event.relatedTarget)) hovered = false"
         :class="[
            isExpanded
                ? 'max-w-6xl w-full px-4 sm:px-5 py-2'
                : 'max-w-[540px] w-fit px-3 py-1.5',
            mobileOpen ? 'rounded-xl md:rounded-full' : 'rounded-full'
         ]"
         class="pill-shell pointer-events-auto mx-auto border border-[#1f1b16]/10 dark:border-white/10 bg-warm-50/90 dark:bg-warm-900/90 backdrop-blur-md shadow-[0_12px_32px_-10px_rgba(31,27,22,0.16)]">

        <div class="flex items-center justify-between gap-2 sm:gap-3">

            <!-- Brand / Nama Toko -->
            <a href="<?= site_url('/') ?>"
               @click="$store.nav.scrollToSection($event, 'beranda', '#hero-section')"
               aria-label="DMBotzZ"
               class="flex items-center group focus:outline-none shrink-0"
               :class="isExpanded ? 'gap-2.5' : 'gap-0'">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#1f1b16] dark:bg-warm-800 text-ember-500 shadow-sm group-hover:scale-105 transition-transform duration-300">
                    <i class="bi bi-asterisk text-base"></i>
                </span>
                <div class="pill-label leading-tight"
                     :class="isExpanded ? 'is-open' : 'is-collapsed'">
                    <span class="block text-sm font-semibold tracking-tight text-[#1f1b16] dark:text-[#efe9de]">DMBotzZ</span>
                    <span class="block text-[11px] font-normal text-ember-700 dark:text-ember-400">Katalog &amp; Loyalitas</span>
                </div>
            </a>

            <!-- Navigasi Utama Desktop (Expandable Labels / Compact Icons saat Scroll) -->
            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center gap-1.5 text-sm font-medium">
                <a href="<?= site_url('/') ?>#hero-section"
                   @click="$store.nav.scrollToSection($event, 'beranda', '#hero-section')"
                   :aria-current="$store.nav.active === 'beranda' ? 'page' : false"
                   title="Beranda"
                   :class="[
                        $store.nav.active === 'beranda'
                            ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f]'
                            : 'text-warm-600 dark:text-[#aaa398] hover:bg-warm-200/70 dark:hover:bg-warm-800',
                        isExpanded ? 'px-3.5 py-1.5 gap-2' : 'px-2.5 py-1.5 gap-0'
                   ]"
                   class="nav-link-clean inline-flex items-center rounded-full">
                    <i class="bi bi-house-door text-sm" aria-hidden="true"></i>
                    <span class="pill-label" :class="isExpanded ? 'is-open' : 'is-collapsed'">Beranda</span>
                </a>
                <a href="<?= site_url('/') ?>#katalog-produk"
                   @click="$store.nav.scrollToSection($event, 'produk', '#katalog-produk')"
                   :aria-current="$store.nav.active === 'produk' ? 'page' : false"
                   title="Produk"
                   :class="[
                        $store.nav.active === 'produk'
                            ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f]'
                            : 'text-warm-600 dark:text-[#aaa398] hover:bg-warm-200/70 dark:hover:bg-warm-800',
                        isExpanded ? 'px-3.5 py-1.5 gap-2' : 'px-2.5 py-1.5 gap-0'
                   ]"
                   class="nav-link-clean inline-flex items-center rounded-full">
                    <i class="bi bi-grid text-sm" aria-hidden="true"></i>
                    <span class="pill-label" :class="isExpanded ? 'is-open' : 'is-collapsed'">Produk</span>
                </a>
                <a href="<?= site_url('/') ?>#tentang-kami"
                   @click="$store.nav.scrollToSection($event, 'tentang', '#tentang-kami')"
                   :aria-current="$store.nav.active === 'tentang' ? 'page' : false"
                   title="Tentang Kami"
                   :class="[
                        $store.nav.active === 'tentang'
                            ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f]'
                            : 'text-warm-600 dark:text-[#aaa398] hover:bg-warm-200/70 dark:hover:bg-warm-800',
                        isExpanded ? 'px-3.5 py-1.5 gap-2' : 'px-2.5 py-1.5 gap-0'
                   ]"
                   class="nav-link-clean inline-flex items-center rounded-full">
                    <i class="bi bi-info-circle text-sm" aria-hidden="true"></i>
                    <span class="pill-label" :class="isExpanded ? 'is-open' : 'is-collapsed'">Tentang Kami</span>
                </a>
                <?php if ($isLoggedIn): ?>
                    <a href="<?= site_url('pesanan') ?>"
                       @click="$store.nav.setActive('pesanan')"
                       :aria-current="$store.nav.active === 'pesanan' ? 'page' : false"
                       title="Daftar Pesanan"
                       :class="[
                            $store.nav.active === 'pesanan'
                                ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f]'
                                : 'text-warm-600 dark:text-[#aaa398] hover:bg-warm-200/70 dark:hover:bg-warm-800',
                            isExpanded ? 'px-3.5 py-1.5 gap-2' : 'px-2.5 py-1.5 gap-0'
                       ]"
                       class="nav-link-clean inline-flex items-center rounded-full">
                        <i class="bi bi-receipt-cutoff text-sm" aria-hidden="true"></i>
                        <span class="pill-label" :class="isExpanded ? 'is-open' : 'is-collapsed'">Daftar Pesanan</span>
                    </a>
                <?php endif; ?>
            </nav>

            <!-- Aksi Kanan: Toggle Motion, Toggle Theme, Keranjang, Auth / Profil Dropdown -->
            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">

                <!-- Toggle Efek Animasi (GSAP / Lenis / Spring) -->
                <button type="button"
                        data-fluid-press
                        @click="$store.motion.toggle()"
                        :aria-pressed="$store.motion.active.toString()"
                        :title="$store.motion.active ? 'Animasi GSAP & Lenis Aktif (Klik untuk kurangi gerak)' : 'Aktifkan GSAP & Lenis'"
                        class="btn-micro relative inline-flex h-9 items-center rounded-full border text-xs font-medium transition-colors duration-200"
                        :class="[
                            $store.motion.active
                                ? 'border-ember-600/25 bg-warm-200/70 dark:bg-warm-800 text-ember-700 dark:text-ember-400'
                                : 'border-[#1f1b16]/10 bg-warm-100 dark:bg-warm-800 text-warm-600 dark:text-[#aaa398]',
                            isExpanded ? 'px-2.5 gap-1.5' : 'px-2.5 gap-0'
                        ]">
                    <i class="bi" :class="$store.motion.active ? 'bi-magic' : 'bi-play-circle'"></i>
                    <span class="hidden lg:inline-block pill-label" :class="isExpanded ? 'is-open' : 'is-collapsed'" x-text="$store.motion.active ? 'Motion On' : 'Motion Off'"></span>
                </button>

                <!-- Toggle Dark / Light Mode -->
                <button type="button"
                        data-fluid-press
                        @click="$store.theme.toggle()"
                        :aria-label="$store.theme.isDark ? 'Aktifkan mode terang' : 'Aktifkan mode gelap'"
                        :title="$store.theme.isDark ? 'Mode Terang' : 'Mode Gelap'"
                        class="btn-micro relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#1f1b16]/10 dark:border-white/10 bg-warm-100 dark:bg-warm-800 text-[#1f1b16] dark:text-ember-400 hover:bg-warm-200 dark:hover:bg-warm-700">
                    <i x-show="!$store.theme.isDark" class="bi bi-moon-stars text-sm" aria-hidden="true"></i>
                    <i x-show="$store.theme.isDark" x-cloak class="bi bi-sun text-sm" aria-hidden="true"></i>
                </button>

                <!-- Icon Keranjang + Badge -->
                <div class="relative">
                    <button type="button"
                            data-fluid-press
                            @click="toggleCart()"
                            :aria-expanded="cartOpen.toString()"
                            aria-haspopup="true"
                            aria-label="Keranjang belanja"
                            class="btn-micro relative inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#1f1b16]/10 dark:border-white/10 bg-warm-100 dark:bg-warm-800 text-[#1f1b16] dark:text-[#efe9de] hover:bg-warm-200 dark:hover:bg-warm-700">
                        <i class="bi bi-cart3 text-base" aria-hidden="true"></i>
                        <span x-show="$store.cart.totalQty > 0"
                              x-cloak
                              x-text="$store.cart.totalQty"
                              class="tabular-nums absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-ember-700 dark:bg-ember-500 text-warm-50 dark:text-[#12110f] text-[10px] font-semibold flex items-center justify-center ring-2 ring-warm-50 dark:ring-warm-900">
                        </span>
                    </button>

                    <!-- Desktop Dropdown Keranjang -->
                    <div x-ref="cartPopover"
                         x-show="cartOpen && !isMobile"
                         x-cloak
                         @click.outside="if (!isMobile && cartOpen) closeCart()"
                         class="hidden md:block absolute right-0 mt-3 w-96 rounded-2xl border border-[#1f1b16]/10 dark:border-white/10 bg-warm-50 dark:bg-warm-900 shadow-[0_18px_40px_-12px_rgba(31,27,22,0.22)] overflow-hidden z-50 origin-top-right">
                        <div class="flex items-center justify-between px-4 py-3 border-b border-[#1f1b16]/8 dark:border-white/10">
                            <span class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de]">
                                Keranjang (<span class="tabular-nums" x-text="$store.cart.totalQty"></span>)
                            </span>
                            <a href="<?= site_url('checkout') ?>" class="text-xs font-medium text-ember-700 dark:text-ember-400 hover:underline">
                                Kelola di checkout
                            </a>
                        </div>

                        <div class="max-h-72 overflow-y-auto contain-overscroll divide-y divide-[#1f1b16]/8 dark:divide-white/10">
                            <template x-if="$store.cart.items.length === 0">
                                <div class="px-4 py-8 text-center">
                                    <i class="bi bi-cart-x text-2xl text-warm-500"></i>
                                    <p class="mt-2 text-sm text-warm-600 dark:text-[#aaa398]">Keranjang masih kosong</p>
                                    <a href="<?= site_url('/') ?>#katalog-produk"
                                       @click="closeCart(); $store.nav.scrollToSection($event, 'produk', '#katalog-produk')"
                                       class="inline-block mt-3 text-xs font-medium text-ember-700 dark:text-ember-400 hover:underline">
                                        Pilih produk
                                    </a>
                                </div>
                            </template>

                            <template x-for="item in $store.cart.items" :key="item.id">
                                <div class="flex items-center gap-3 px-4 py-3 hover:bg-warm-200/50 dark:hover:bg-warm-800/60 transition-colors">
                                    <img :src="window.__STORE_URLS__.baseUploads + item.gambar"
                                         :alt="item.nmproduk"
                                         loading="lazy"
                                         decoding="async"
                                         onerror="this.src='https://placehold.co/80x80/262421/f59e0b?text=Produk'"
                                         class="img-inset-outline h-12 w-12 rounded-xl object-cover shrink-0">
                                    <div class="min-w-0 flex-1">
                                        <p class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de] truncate" x-text="item.nmproduk"></p>
                                        <p class="text-xs text-warm-600 dark:text-[#aaa398] tabular-nums">
                                            <span x-text="item.qty"></span> &times; <span x-text="window.formatRupiah(item.harga)"></span>
                                        </p>
                                    </div>
                                    <button type="button"
                                            @click="$store.cart.remove(item.id)"
                                            aria-label="Hapus item"
                                            class="p-1.5 rounded-lg text-warm-500 hover:text-red-600 hover:bg-red-50 dark:hover:bg-red-950/40 transition-colors">
                                        <i class="bi bi-trash3 text-sm"></i>
                                    </button>
                                </div>
                            </template>
                        </div>

                        <div x-show="$store.cart.items.length > 0" class="p-4 bg-warm-100 dark:bg-warm-950/80 border-t border-[#1f1b16]/8 dark:border-white/10 space-y-3">
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-warm-600 dark:text-[#aaa398] font-medium">Subtotal</span>
                                <span class="text-base font-semibold tabular-nums text-[#1f1b16] dark:text-ember-400" x-text="window.formatRupiah($store.cart.subtotal)"></span>
                            </div>
                            <a href="<?= site_url('checkout') ?>"
                               data-fluid-press
                               class="btn-micro btn-cta-shine w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1f1b16] hover:bg-warm-800 dark:bg-ember-500 dark:hover:bg-ember-400 text-warm-50 dark:text-[#12110f] font-medium text-sm py-2.5 px-4">
                                <i class="bi bi-bag-check"></i>
                                <span>Checkout sekarang</span>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Belum Login: Tombol Login & Daftar Member -->
                <?php if (!$isLoggedIn): ?>
                    <div class="hidden sm:flex items-center gap-1.5">
                        <a href="<?= site_url('login') ?>"
                           data-fluid-press
                           title="Login"
                           class="btn-micro inline-flex items-center rounded-full border border-[#1f1b16]/12 dark:border-white/12 h-9 text-xs font-medium text-[#1f1b16] dark:text-[#efe9de] hover:bg-warm-200/70 dark:hover:bg-warm-800 transition-colors duration-200"
                           :class="isExpanded ? 'px-3.5 gap-1.5' : 'px-2.5 gap-0'">
                            <i class="bi bi-box-arrow-in-right text-sm"></i>
                            <span class="pill-label" :class="isExpanded ? 'is-open' : 'is-collapsed'">Masuk</span>
                        </a>
                        <a href="<?= site_url('register') ?>"
                           data-fluid-press
                           title="Daftar Member"
                           class="btn-micro btn-cta-shine inline-flex items-center rounded-full bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] h-9 text-xs font-medium hover:bg-warm-800 dark:hover:bg-ember-400 transition-colors duration-200"
                           :class="isExpanded ? 'px-3.5 gap-1.5' : 'px-2.5 gap-0'">
                            <i class="bi bi-person-plus text-sm"></i>
                            <span class="pill-label" :class="isExpanded ? 'is-open' : 'is-collapsed'">Daftar member</span>
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Sudah Login: Profil Dropdown -->
                    <div class="relative">
                        <button type="button"
                                data-fluid-press
                                @click="toggleProfile()"
                                :aria-expanded="profileOpen.toString()"
                                aria-haspopup="true"
                                aria-label="Profil akun"
                                class="btn-micro flex items-center rounded-full border border-[#1f1b16]/10 dark:border-white/10 bg-warm-100 dark:bg-warm-800 p-1 hover:bg-warm-200 dark:hover:bg-warm-700 transition-colors duration-200"
                                :class="isExpanded ? 'pr-3 gap-2' : 'pr-1 gap-0'">
                            <img src="<?= base_url('template/assets/images/avatar-sm.webp') ?>"
                                 alt="Avatar"
                                 width="28"
                                 height="28"
                                 decoding="async"
                                 class="img-inset-outline h-7 w-7 rounded-full object-cover">
                            <div class="hidden sm:block pill-label text-left leading-tight"
                                 :class="isExpanded ? 'is-open' : 'is-collapsed'">
                                <span class="block text-xs font-medium text-[#1f1b16] dark:text-[#efe9de] truncate"><?= esc($namaUser) ?></span>
                                <?php if ($memberInfo): ?>
                                    <span class="block text-[10px] font-normal tabular-nums text-ember-700 dark:text-ember-400">
                                        <?= esc($tierUser) ?> &middot; <?= number_format($poinUser, 0, ',', '.') ?> Poin
                                    </span>
                                <?php else: ?>
                                    <span class="block text-[10px] font-normal text-ember-700 dark:text-ember-400"><?= esc(ucfirst($roleUser)) ?></span>
                                <?php endif; ?>
                            </div>
                            <i x-show="isExpanded" class="bi bi-chevron-down text-xs text-warm-600 dark:text-[#aaa398] transition-transform duration-200" :class="profileOpen ? 'rotate-180' : ''"></i>
                        </button>

                        <div x-ref="profilePopover"
                             x-show="profileOpen"
                             x-cloak
                             @click.outside="if (profileOpen) closeProfile()"
                             class="absolute right-0 mt-3 w-60 rounded-2xl border border-[#1f1b16]/10 dark:border-white/10 bg-warm-50 dark:bg-warm-900 shadow-[0_18px_40px_-12px_rgba(31,27,22,0.22)] py-2 z-50 origin-top-right">
                            <div class="px-4 py-2.5 border-b border-[#1f1b16]/8 dark:border-white/10">
                                <p class="text-xs text-warm-500 dark:text-[#8a847a]">Masuk sebagai</p>
                                <p class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de] truncate"><?= esc($namaUser) ?></p>
                                <?php if ($memberInfo): ?>
                                    <div class="mt-1.5 inline-flex items-center gap-1.5 rounded-full bg-warm-200 dark:bg-warm-800 px-2.5 py-0.5 text-[11px] font-medium tabular-nums text-ember-700 dark:text-ember-400">
                                        <i class="bi bi-award"></i>
                                        <span><?= esc($tierUser) ?> &middot; <?= number_format($poinUser, 0, ',', '.') ?> Poin</span>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <div class="py-1 text-sm font-normal text-[#1f1b16] dark:text-[#efe9de]">
                                <a href="<?= site_url('pesanan') ?>" class="flex items-center gap-2.5 px-4 py-2 hover:bg-warm-200/60 dark:hover:bg-warm-800">
                                    <i class="bi bi-receipt-cutoff text-ember-700 dark:text-ember-400"></i>
                                    <span>Daftar Pesanan</span>
                                </a>
                                <a href="<?= site_url('member-profil') ?>" class="flex items-center gap-2.5 px-4 py-2 hover:bg-warm-200/60 dark:hover:bg-warm-800">
                                    <i class="bi bi-person-badge text-ember-700 dark:text-ember-400"></i>
                                    <span>Profil &amp; Riwayat Poin</span>
                                </a>
                                <a href="<?= site_url('checkout') ?>" class="flex items-center gap-2.5 px-4 py-2 hover:bg-warm-200/60 dark:hover:bg-warm-800">
                                    <i class="bi bi-bag-check text-ember-700 dark:text-ember-400"></i>
                                    <span>Halaman Checkout</span>
                                </a>
                                <?php if ($roleUser === 'admin'): ?>
                                    <a href="<?= site_url('dashboard') ?>" class="flex items-center gap-2.5 px-4 py-2 text-ember-700 dark:text-ember-400 hover:bg-warm-200/60 dark:hover:bg-warm-800">
                                        <i class="bi bi-speedometer2"></i>
                                        <span>Panel Admin</span>
                                    </a>
                                <?php endif; ?>
                            </div>

                            <div class="border-t border-[#1f1b16]/8 dark:border-white/10 mt-1 pt-1">
                                <a href="<?= site_url('logout') ?>" class="flex items-center gap-2.5 px-4 py-2 text-sm font-medium text-red-600 dark:text-[#e5484d] hover:bg-red-50 dark:hover:bg-red-950/40">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span>Keluar</span>
                                </a>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Mobile Hamburger -->
                <button type="button"
                        data-fluid-press
                        @click="mobileOpen = !mobileOpen; if (mobileOpen) closeCart()"
                        :aria-expanded="mobileOpen.toString()"
                        aria-label="Menu navigasi"
                        class="btn-micro md:hidden inline-flex h-9 w-9 items-center justify-center rounded-full border border-[#1f1b16]/10 dark:border-white/10 bg-warm-100 dark:bg-warm-800 text-[#1f1b16] dark:text-[#efe9de]">
                    <i class="bi" :class="mobileOpen ? 'bi-x-lg' : 'bi-list text-base'"></i>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Panel di dalam Pill -->
        <div x-show="mobileOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="md:hidden pb-3 pt-3 mt-2 border-t border-[#1f1b16]/8 dark:border-white/10 space-y-1.5 text-sm font-medium">
            <a href="<?= site_url('/') ?>#hero-section"
               @click="mobileOpen = false; $store.nav.scrollToSection($event, 'beranda', '#hero-section')"
               :class="$store.nav.active === 'beranda' ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f]' : 'hover:bg-warm-200/70 dark:hover:bg-warm-800'"
               class="nav-link-clean block px-3 py-2 rounded-xl">Beranda</a>
            <a href="<?= site_url('/') ?>#katalog-produk"
               @click="mobileOpen = false; $store.nav.scrollToSection($event, 'produk', '#katalog-produk')"
               :class="$store.nav.active === 'produk' ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f]' : 'hover:bg-warm-200/70 dark:hover:bg-warm-800'"
               class="nav-link-clean block px-3 py-2 rounded-xl">Katalog Produk</a>
            <a href="<?= site_url('/') ?>#tentang-kami"
               @click="mobileOpen = false; $store.nav.scrollToSection($event, 'tentang', '#tentang-kami')"
               :class="$store.nav.active === 'tentang' ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f]' : 'hover:bg-warm-200/70 dark:hover:bg-warm-800'"
               class="nav-link-clean block px-3 py-2 rounded-xl">Tentang Kami</a>
            <a href="<?= site_url('checkout') ?>"
               @click="mobileOpen = false"
               :class="$store.nav.active === 'checkout' ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f]' : 'hover:bg-warm-200/70 dark:hover:bg-warm-800'"
               class="nav-link-clean block px-3 py-2 rounded-xl">Keranjang &amp; Checkout</a>
            <?php if ($isLoggedIn): ?>
                <a href="<?= site_url('pesanan') ?>"
                   @click="mobileOpen = false"
                   :class="$store.nav.active === 'pesanan' ? 'bg-[#1f1b16] text-warm-50 dark:bg-ember-500 dark:text-[#12110f]' : 'hover:bg-warm-200/70 dark:hover:bg-warm-800'"
                   class="nav-link-clean block px-3 py-2 rounded-xl">Daftar Pesanan</a>
            <?php else: ?>
                <div class="pt-2 flex gap-2">
                    <a href="<?= site_url('login') ?>" class="flex-1 text-center py-2 rounded-xl border border-[#1f1b16]/12 dark:border-white/12">Masuk</a>
                    <a href="<?= site_url('register') ?>" class="flex-1 text-center py-2 rounded-xl bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] font-medium">Daftar member</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Mobile Draggable Cart Bottom Sheet (< 768px) -->
    <div x-show="cartOpen && isMobile"
         x-cloak
         class="md:hidden fixed inset-0 z-50 flex items-end pointer-events-auto"
         role="dialog"
         aria-modal="true"
         aria-label="Keranjang belanja">
        <div x-ref="cartScrim"
             @click="closeCart()"
             class="fixed inset-0 bg-[#12110f]/55 transition-opacity duration-200"></div>

        <div x-ref="cartSheet"
             class="relative z-10 w-full rounded-t-[24px] bg-warm-50 dark:bg-warm-900 border-t border-[#1f1b16]/10 dark:border-white/10 shadow-2xl overflow-hidden will-change-transform">
            <div x-ref="cartHandle"
                 class="touch-none cursor-grab active:cursor-grabbing pt-3 pb-2 flex flex-col items-center gap-2 select-none">
                <span class="h-1 w-9 rounded-full bg-warm-300 dark:bg-white/20"></span>
                <div class="w-full flex items-center justify-between px-5 pt-1">
                    <span class="text-sm font-semibold text-[#1f1b16] dark:text-[#efe9de]">
                        Keranjang (<span class="tabular-nums" x-text="$store.cart.totalQty"></span> item)
                    </span>
                    <button type="button" @click="closeCart()" class="text-xs font-medium text-warm-600 dark:text-[#aaa398] px-2 py-1">
                        Tutup
                    </button>
                </div>
            </div>

            <div class="max-h-[55vh] overflow-y-auto contain-overscroll divide-y divide-[#1f1b16]/8 dark:divide-white/10 px-1">
                <template x-if="$store.cart.items.length === 0">
                    <div class="px-4 py-10 text-center">
                        <i class="bi bi-cart-x text-2xl text-warm-500"></i>
                        <p class="mt-2 text-sm text-warm-600 dark:text-[#aaa398]">Keranjang masih kosong</p>
                    </div>
                </template>

                <template x-for="item in $store.cart.items" :key="'mob-' + item.id">
                    <div class="flex items-center gap-3 px-4 py-3">
                        <img :src="window.__STORE_URLS__.baseUploads + item.gambar"
                             :alt="item.nmproduk"
                             loading="lazy"
                             decoding="async"
                             onerror="this.src='https://placehold.co/80x80/262421/f59e0b?text=Produk'"
                             class="img-inset-outline h-12 w-12 rounded-xl object-cover shrink-0">
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-medium text-[#1f1b16] dark:text-[#efe9de] truncate" x-text="item.nmproduk"></p>
                            <p class="text-xs text-warm-600 dark:text-[#aaa398] tabular-nums">
                                <span x-text="item.qty"></span> &times; <span x-text="window.formatRupiah(item.harga)"></span>
                            </p>
                        </div>
                        <button type="button"
                                @click="$store.cart.remove(item.id)"
                                aria-label="Hapus item"
                                class="p-2 rounded-lg text-warm-500 hover:text-red-600">
                            <i class="bi bi-trash3 text-sm"></i>
                        </button>
                    </div>
                </template>
            </div>

            <div x-show="$store.cart.items.length > 0" class="p-5 bg-warm-100 dark:bg-warm-950/80 border-t border-[#1f1b16]/8 dark:border-white/10 space-y-3">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-warm-600 dark:text-[#aaa398] font-medium">Subtotal</span>
                    <span class="text-base font-semibold tabular-nums text-[#1f1b16] dark:text-ember-400" x-text="window.formatRupiah($store.cart.subtotal)"></span>
                </div>
                <a href="<?= site_url('checkout') ?>"
                   data-fluid-press
                   class="btn-micro btn-cta-shine w-full inline-flex items-center justify-center gap-2 rounded-xl bg-[#1f1b16] dark:bg-ember-500 text-warm-50 dark:text-[#12110f] font-medium text-sm py-3 px-4">
                    <i class="bi bi-bag-check"></i>
                    <span>Checkout sekarang</span>
                </a>
            </div>
        </div>
    </div>
</header>

<script>
    function navbarController() {
        return {
            mobileOpen: false,
            cartOpen: false,
            profileOpen: false,
            scrolled: false,
            hovered: false,
            isMobile: window.innerWidth < 768,
            cartSpring: null,
            profileSpring: null,
            sheetSpring: null,
            sheetY: 0,

            get isExpanded() {
                return !this.scrolled || this.hovered || this.cartOpen || this.profileOpen || this.mobileOpen;
            },

            init() {
                var mq = window.matchMedia('(max-width: 767px)');
                this.isMobile = mq.matches;
                mq.addEventListener('change', (e) => {
                    this.isMobile = e.matches;
                    if (this.cartOpen) this.closeCart();
                });

                var onScroll = () => {
                    if (!this.scrolled && window.scrollY > 96) {
                        this.scrolled = true;
                    } else if (this.scrolled && window.scrollY < 48) {
                        this.scrolled = false;
                    }
                };
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();

                this.$nextTick(() => {
                    this.bindSheetDrag();
                });
            },

            closeAll() {
                if (this.cartOpen) this.closeCart();
                if (this.profileOpen) this.closeProfile();
                this.mobileOpen = false;
            },

            materializePopover(el, opening, springKey, onDone) {
                if (!el) { if (onDone) onDone(); return; }
                if (this[springKey]) this[springKey].stop();

                if (window.FluidSpring.prefersReduced()) {
                    el.style.transform = '';
                    el.style.filter = '';
                    el.style.opacity = opening ? '1' : '0';
                    if (onDone) onDone();
                    return;
                }

                this[springKey] = window.FluidSpring.animate({
                    from: opening ? 0 : 1,
                    to: opening ? 1 : 0,
                    response: opening ? 0.26 : 0.18,
                    damping: 1.0,
                    onUpdate: function (p) {
                        var scale = 0.94 + 0.06 * p;
                        var y = -6 * (1 - p);
                        var blur = Math.max(0, (1 - p) * 6);
                        el.style.opacity = p.toFixed(3);
                        el.style.transform = 'translate3d(0,' + y.toFixed(2) + 'px,0) scale(' + scale.toFixed(4) + ')';
                        el.style.filter = blur > 0.2 ? 'blur(' + blur.toFixed(2) + 'px)' : '';
                    },
                    onComplete: function () {
                        if (opening) {
                            el.style.transform = '';
                            el.style.filter = '';
                            el.style.opacity = '';
                        }
                        if (onDone) onDone();
                    }
                });
            },

            toggleCart() {
                if (this.cartOpen) {
                    this.closeCart();
                } else {
                    if (this.profileOpen) this.closeProfile();
                    this.mobileOpen = false;
                    this.cartOpen = true;
                    this.$nextTick(() => {
                        if (this.isMobile) {
                            this.animateSheetTo(0, 0, true);
                        } else {
                            this.materializePopover(this.$refs.cartPopover, true, 'cartSpring');
                        }
                    });
                }
            },

            closeCart() {
                if (!this.cartOpen) return;
                if (this.isMobile) {
                    var h = this.$refs.cartSheet ? this.$refs.cartSheet.offsetHeight : 360;
                    this.animateSheetTo(h, 0, false, () => {
                        this.cartOpen = false;
                        this.sheetY = 0;
                    });
                } else {
                    this.materializePopover(this.$refs.cartPopover, false, 'cartSpring', () => {
                        this.cartOpen = false;
                    });
                }
            },

            toggleProfile() {
                if (this.profileOpen) {
                    this.closeProfile();
                } else {
                    if (this.cartOpen) this.closeCart();
                    this.profileOpen = true;
                    this.$nextTick(() => {
                        this.materializePopover(this.$refs.profilePopover, true, 'profileSpring');
                    });
                }
            },

            closeProfile() {
                if (!this.profileOpen) return;
                this.materializePopover(this.$refs.profilePopover, false, 'profileSpring', () => {
                    this.profileOpen = false;
                });
            },

            animateSheetTo(targetY, velocity, isOpening, onDone) {
                var sheet = this.$refs.cartSheet;
                var scrim = this.$refs.cartScrim;
                if (!sheet) { if (onDone) onDone(); return; }
                if (this.sheetSpring) this.sheetSpring.stop();

                var h = Math.max(240, sheet.offsetHeight || 360);
                var startY = isOpening && this.sheetY === 0 ? h : this.sheetY;

                if (window.FluidSpring.prefersReduced()) {
                    sheet.style.transform = 'translate3d(0,' + targetY + 'px,0)';
                    if (scrim) scrim.style.opacity = targetY === 0 ? '1' : '0';
                    this.sheetY = targetY;
                    if (onDone) onDone();
                    return;
                }

                var hasMomentum = Math.abs(velocity) > 450;
                this.sheetSpring = window.FluidSpring.animate({
                    from: startY,
                    to: targetY,
                    velocity: velocity,
                    response: 0.30,
                    damping: hasMomentum && targetY === 0 ? 0.85 : 1.0,
                    onUpdate: (y) => {
                        this.sheetY = y;
                        sheet.style.transform = 'translate3d(0,' + y.toFixed(2) + 'px,0)';
                        if (scrim) {
                            var prog = Math.max(0, Math.min(1, 1 - y / h));
                            scrim.style.opacity = prog.toFixed(3);
                        }
                    },
                    onComplete: () => {
                        this.sheetY = targetY;
                        if (onDone) onDone();
                    }
                });
            },

            bindSheetDrag() {
                var handle = this.$refs.cartHandle;
                var sheet = this.$refs.cartSheet;
                var scrim = this.$refs.cartScrim;
                if (!handle || !sheet) return;

                var dragging = false;
                var startPointerY = 0;
                var grabBaseY = 0;
                var samples = [];

                handle.addEventListener('pointerdown', (e) => {
                    if (!this.isMobile || !this.cartOpen) return;
                    if (this.sheetSpring) this.sheetSpring.stop();
                    dragging = true;
                    startPointerY = e.clientY;
                    grabBaseY = this.sheetY;
                    samples = [{ y: this.sheetY, t: performance.now() }];
                    handle.setPointerCapture(e.pointerId);
                });

                handle.addEventListener('pointermove', (e) => {
                    if (!dragging) return;
                    var rawY = grabBaseY + (e.clientY - startPointerY);
                    var clamped = rawY < 0 ? window.FluidSpring.rubberBand(rawY, 120) : rawY;
                    this.sheetY = clamped;
                    sheet.style.transform = 'translate3d(0,' + clamped.toFixed(2) + 'px,0)';

                    if (scrim) {
                        var h = Math.max(240, sheet.offsetHeight || 360);
                        scrim.style.opacity = Math.max(0, Math.min(1, 1 - clamped / h)).toFixed(3);
                    }

                    var now = performance.now();
                    samples.push({ y: clamped, t: now });
                    while (samples.length > 4 && now - samples[0].t > 60) {
                        samples.shift();
                    }
                });

                var endDrag = () => {
                    if (!dragging) return;
                    dragging = false;

                    var vy = 0;
                    if (samples.length >= 2) {
                        var first = samples[0];
                        var last = samples[samples.length - 1];
                        var dt = (last.t - first.t) / 1000;
                        if (dt > 0.005) vy = (last.y - first.y) / dt;
                    }

                    var h = Math.max(240, sheet.offsetHeight || 360);
                    var projectedY = window.FluidSpring.projectDecay(this.sheetY, vy, 0.22);

                    if (projectedY > h * 0.35) {
                        this.animateSheetTo(h, vy, false, () => {
                            this.cartOpen = false;
                            this.sheetY = 0;
                        });
                    } else {
                        this.animateSheetTo(0, vy, false);
                    }
                };

                handle.addEventListener('pointerup', endDrag);
                handle.addEventListener('pointercancel', endDrag);
            }
        };
    }
</script>
