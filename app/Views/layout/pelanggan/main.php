<?php
$cartSession = session()->get('cart') ?? [];
$cartItems   = array_values($cartSession);
$cartQty     = 0;
$cartSub     = 0;
foreach ($cartItems as $ci) {
    $cartQty += (int) ($ci['qty'] ?? 0);
    $cartSub += (int) ($ci['harga'] ?? 0) * (int) ($ci['qty'] ?? 0);
}
$currentUri = uri_string();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="color-scheme" content="light dark">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('color-scheme');
                var meta = document.querySelector('meta[name="color-scheme"]');
                if (saved === 'light' || saved === 'dark') {
                    meta.content = saved;
                }
                var isDark = saved === 'dark' || (!saved && window.matchMedia('(prefers-color-scheme: dark)').matches);
                document.documentElement.classList.toggle('dark', isDark);

                var motionPref = localStorage.getItem('motion-override');
                var allowMotion = motionPref !== 'reduce';
                document.documentElement.classList.toggle('motion-full', allowMotion);
            } catch (e) {}
        })();
    </script>

    <title><?= esc($title ?? 'DMBotzZ — Belanja & CRM Loyalty') ?></title>
    <meta name="description" content="DMBotzZ — Aplikasi e-commerce & CRM pelanggan dengan sistem poin loyalitas, kupon promo, COD & Transfer Bank.">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="csrf-header" content="<?= csrf_header() ?>">

    <link rel="icon" type="image/png" href="<?= base_url('template/assets/images/favicon.ico') ?>">

    <!-- Font & Icons (Non-Render-Blocking) -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="<?= base_url('template/assets/libs/bootstrap-icons/bootstrap-icons.css') ?>" media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Instrument+Sans:wght@400;500;600&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="<?= base_url('template/assets/libs/bootstrap-icons/bootstrap-icons.css') ?>">
    </noscript>

    <!-- TailwindCSS Static Minified Build -->
    <link rel="stylesheet" href="<?= base_url('assets/css/storefront.min.css') ?>">

    <style>
        /* Lenis inline base rules (hindari request CSS eksternal tambahan) */
        html.lenis, html.lenis body { height: auto; }
        .lenis.lenis-smooth { scroll-behavior: auto !important; }
        .lenis.lenis-smooth [data-lenis-prevent] { overscroll-behavior: contain; }
        .lenis.lenis-stopped { overflow: clip; }
        :root {
            color-scheme: light dark;
            --skeleton-tone: color-mix(in oklab, #efe9df 85%, #1f1b16 15%);
            --skeleton-highlight: color-mix(in oklab, #fdfbf7 80%, #d97706 20%);
        }
        :root:has(> head > meta[name="color-scheme"][content="dark"]),
        html.dark {
            color-scheme: dark;
            --skeleton-tone: color-mix(in oklab, #262421 84%, #efe9de 16%);
            --skeleton-highlight: color-mix(in oklab, #262421 72%, #f59e0b 28%);
        }
        :root:has(> head > meta[name="color-scheme"][content="light"]) {
            color-scheme: light;
        }
        [x-cloak] {
            display: none !important;
        }

        /* Pastikan native scroll-behavior tidak bentrok dengan Lenis */
        html.lenis, html.lenis body {
            height: auto;
        }

        /* Tap highlight & pointer-press readiness */
        button, a, [role="button"], [data-fluid-press], [data-swipe-item] {
            -webkit-tap-highlight-color: transparent;
        }

        /* Navigasi frekuensi tinggi: tenang, cepat, tanpa shine sweep */
        .nav-link-clean {
            transition: background-color 0.24s cubic-bezier(0.22, 1, 0.36, 1), color 0.2s ease, padding 0.36s cubic-bezier(0.22, 1, 0.36, 1), gap 0.36s cubic-bezier(0.22, 1, 0.36, 1);
        }

        /* Floating Pill smooth width, radius & label reveal */
        .pill-shell {
            interpolate-size: allow-keywords;
            transform: translateZ(0);
            transition: max-width 0.44s cubic-bezier(0.22, 1, 0.36, 1), width 0.44s cubic-bezier(0.22, 1, 0.36, 1), padding 0.38s cubic-bezier(0.22, 1, 0.36, 1), border-radius 0.28s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.38s ease, background-color 0.25s ease;
        }
        .pill-label {
            display: inline-block;
            overflow: hidden;
            white-space: nowrap;
            vertical-align: middle;
            transition: max-width 0.38s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.26s ease;
        }
        .pill-label.is-open {
            max-width: 140px;
            opacity: 1;
        }
        .pill-label.is-collapsed {
            max-width: 0;
            opacity: 0;
        }

        /* CTA utama & micro-interaction dengan guard @media (hover: hover) */
        .btn-micro {
            position: relative;
            overflow: hidden;
            transition: background-color 0.18s ease, border-color 0.18s ease, box-shadow 0.2s ease;
            will-change: transform;
        }
        @media (hover: hover) and (pointer: fine) {
            .btn-micro:hover:not(:disabled) {
                transform: translateY(-2px);
            }
            html.motion-full .btn-cta-shine::after {
                content: "";
                position: absolute;
                inset: 0;
                transform: translateX(-120%) skewX(-18deg);
                background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.22), transparent);
                transition: transform 0.55s ease;
                pointer-events: none;
            }
            html.motion-full .btn-cta-shine:hover:not(:disabled)::after {
                transform: translateX(120%) skewX(-18deg);
            }
        }

        .card-hover-fx {
            transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s ease, border-color 0.22s ease;
        }
        @media (hover: hover) and (pointer: fine) {
            .card-hover-fx:hover {
                transform: translateY(-6px);
            }
        }

        /* Image inset hairline outline sesuai better-ui */
        .img-inset-outline {
            outline: 1px solid oklch(0 0 0 / 0.1);
            outline-offset: -1px;
        }
        html.dark .img-inset-outline {
            outline-color: oklch(1 0 0 / 0.1);
        }

        /* Contain scroll inside dropdowns & mobile sheets */
        .contain-overscroll {
            overscroll-behavior: contain;
        }

        /* Word-by-word reveal mask */
        .word-mask {
            display: inline-block;
            overflow: hidden;
            vertical-align: bottom;
            padding-bottom: 0.08em;
            margin-bottom: -0.08em;
        }
        .word-inner {
            display: inline-block;
            will-change: transform, opacity;
        }

        /* Loading Skeleton Shimmer (GPU-composited transform, bukan background-position) */
        .skeleton-box[aria-busy="true"],
        .skeleton-shimmer-el {
            background-color: var(--skeleton-tone);
            position: relative;
            overflow: hidden;
        }
        .skeleton-box[aria-busy="true"] .skeleton-target {
            opacity: 0;
        }
        html.motion-full .skeleton-box[aria-busy="true"]::after,
        html.motion-full .skeleton-shimmer-el::after {
            content: "";
            position: absolute;
            inset: 0;
            transform: translateX(-100%);
            background: linear-gradient(
                110deg,
                transparent 20%,
                var(--skeleton-highlight) 50%,
                transparent 80%
            );
            animation: dmbotzzShimmer 1.4s linear infinite;
            pointer-events: none;
        }
        @media (prefers-reduced-motion: no-preference) {
            .skeleton-box[aria-busy="true"]::after,
            .skeleton-shimmer-el::after {
                content: "";
                position: absolute;
                inset: 0;
                transform: translateX(-100%);
                background: linear-gradient(
                    110deg,
                    transparent 20%,
                    var(--skeleton-highlight) 50%,
                    transparent 80%
                );
                animation: dmbotzzShimmer 1.4s linear infinite;
                pointer-events: none;
            }
        }
        @keyframes dmbotzzShimmer {
            0%   { transform: translateX(-100%); }
            100% { transform: translateX(100%); }
        }
        @media (forced-colors: active) {
            .skeleton-box[aria-busy="true"],
            .skeleton-shimmer-el {
                --skeleton-tone: GrayText;
                --skeleton-highlight: GrayText;
            }
            .skeleton-box[aria-busy="true"]::after,
            .skeleton-shimmer-el::after {
                display: none;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            html:not(.motion-full) .btn-micro:hover:not(:disabled),
            html:not(.motion-full) .card-hover-fx:hover {
                transform: none;
            }
        }
    </style>

    <?= $this->renderSection('styles') ?>

    <!-- Alpine.js v3 -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen flex flex-col bg-warm-100 text-[#1f1b16] dark:bg-warm-950 dark:text-[#efe9de] font-sans antialiased transition-colors duration-200">

    <!-- Navbar Pelanggan -->
    <?= $this->include('layout/pelanggan/navbar') ?>

    <!-- Konten Utama (offset atas untuk Floating Pill Navbar) -->
    <main class="flex-1 pt-24">
        <!-- Flash Notification Banner (Auto-hide 3 detik) -->
        <?php if (session()->getFlashdata('pesan') || session()->getFlashdata('success') || session()->getFlashdata('gagal')): ?>
            <div x-data="{ show: true }"
                 x-init="setTimeout(() => show = false, 3000)"
                 x-show="show"
                 x-transition.opacity.duration.300ms
                 class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pb-4">
                <?php if (session()->getFlashdata('pesan')): ?>
                    <div role="status" class="flex items-center justify-between gap-3 rounded-xl bg-green-50 dark:bg-green-950/60 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-900 dark:text-green-200">
                        <div class="flex items-center gap-2.5">
                            <i class="bi bi-check-circle-fill text-green-600 dark:text-[#4cc38a] text-base"></i>
                            <span><?= esc(session()->getFlashdata('pesan')) ?></span>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div role="status" class="flex items-center gap-2.5 rounded-xl bg-green-50 dark:bg-green-950/60 border border-green-200 dark:border-green-800 px-4 py-3 text-sm text-green-900 dark:text-green-200 mt-2">
                        <i class="bi bi-check-circle-fill text-green-600 dark:text-[#4cc38a] text-base"></i>
                        <span><?= esc(session()->getFlashdata('success')) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('gagal')): ?>
                    <div role="alert" class="rounded-2xl bg-rose-50 dark:bg-rose-950/80 border border-rose-200 dark:border-rose-700 px-4 py-3 text-sm text-rose-800 dark:text-rose-200 shadow-sm mt-2">
                        <?php foreach ((array) session()->getFlashdata('gagal') as $err): ?>
                            <div class="flex items-center gap-2">
                                <i class="bi bi-exclamation-triangle-fill text-rose-500"></i>
                                <span><?= esc($err) ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
    </main>

    <!-- Footer & Social Media -->
    <?= $this->include('layout/pelanggan/footer') ?>

    <!-- Toast Global Alpine.js (Translucent dark glass) -->
    <div x-data x-cloak x-show="$store.toast.visible"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 translate-y-3 scale-95"
         x-transition:enter-end="opacity-100 translate-y-0 scale-100"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0 scale-100"
         x-transition:leave-end="opacity-0 translate-y-3 scale-95"
         aria-live="polite"
         class="fixed bottom-5 right-5 z-50 max-w-sm w-[calc(100vw-2.5rem)] rounded-2xl shadow-2xl border border-white/15 px-4 py-3.5 flex items-start gap-3 backdrop-blur-md"
         :class="$store.toast.type === 'error'
            ? 'bg-rose-600/95 text-white border-rose-400/40'
            : 'bg-forest-900/92 text-white dark:bg-forest-800/92'">
        <i class="bi text-lg mt-0.5"
           :class="$store.toast.type === 'error' ? 'bi-x-circle-fill text-rose-200' : 'bi-bag-check-fill text-limebrand-500'"></i>
        <div class="flex-1 text-sm">
            <p class="font-semibold" x-text="$store.toast.message"></p>
            <a x-show="$store.toast.showCheckoutLink"
               href="<?= site_url('checkout') ?>"
               class="inline-flex items-center gap-1 mt-1.5 text-xs font-bold text-limebrand-500 hover:underline">
                Lanjut ke Checkout <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <button type="button" @click="$store.toast.visible = false" aria-label="Tutup notifikasi"
                class="text-white/70 hover:text-white">
            <i class="bi bi-x-lg text-xs"></i>
        </button>
    </div>

    <!-- GSAP + ScrollTrigger & Lenis CDN (Deferred agar tidak blokir render) -->
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.7/dist/ScrollTrigger.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/lenis@1.1.20/dist/lenis.min.js"></script>

    <script>
        window.__INITIAL_CART__ = <?= json_encode([
            'items'     => $cartItems,
            'total_qty' => $cartQty,
            'subtotal'  => $cartSub,
        ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        window.__STORE_URLS__ = {
            home:        '<?= site_url('/') ?>',
            baseUploads: '<?= base_url('uploads/produk') ?>/',
            tambahCart:  '<?= site_url('keranjang/tambah') ?>',
            ubahCart:    '<?= site_url('keranjang/ubah') ?>',
            hapusCart:   '<?= site_url('keranjang/hapus') ?>',
            cekKupon:    '<?= site_url('checkout/cek-kupon') ?>',
        };

        window.__CURRENT_ROUTE__ = <?= json_encode($currentUri, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        window.updateCsrfTokens = function (newHash) {
            if (!newHash) return;
            var meta = document.querySelector('meta[name="csrf-token"]');
            if (meta) meta.setAttribute('content', newHash);
            document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach(function (el) {
                el.value = newHash;
            });
        };

        window.formatRupiah = function (angka) {
            return 'Rp ' + Number(angka || 0).toLocaleString('id-ID');
        };

        window.shouldAnimate = function () {
            try {
                return localStorage.getItem('motion-override') !== 'reduce';
            } catch (e) {}
            return true;
        };

        /**
         * FluidSpring: Solver pegas interruptible berbasis Apple response + damping ratio.
         * Mendukung initial velocity handoff dan prefers-reduced-motion fallback.
         */
        window.FluidSpring = {
            prefersReduced() {
                return !window.shouldAnimate();
            },
            rubberBand(delta, limit) {
                var lim = limit || 120;
                return delta / (1 + Math.abs(delta) / lim);
            },
            projectDecay(pos, velocityPxPerSec, tauSec) {
                var tau = tauSec || 0.22;
                return pos + velocityPxPerSec * tau;
            },
            animate(opts) {
                var from = opts.from || 0;
                var to = opts.to !== undefined ? opts.to : 1;
                var velocity = opts.velocity || 0;
                var response = opts.response || 0.28; // Apple spring response (s)
                var damping = opts.damping !== undefined ? opts.damping : 1.0; // critically damped default
                var onUpdate = opts.onUpdate || function () {};
                var onComplete = opts.onComplete || function () {};

                if (this.prefersReduced()) {
                    onUpdate(to);
                    onComplete();
                    return {
                        stop: function () {},
                        getValue: function () { return to; },
                        getVelocity: function () { return 0; }
                    };
                }

                var omega = (2 * Math.PI) / response;
                var stiffness = omega * omega;
                var dampingCoeff = 2 * damping * omega;

                var x = from;
                var v = velocity;
                var rafId = null;
                var lastTs = performance.now();
                var stopped = false;

                var step = function (now) {
                    if (stopped) return;
                    var dt = Math.min(0.032, Math.max(0.001, (now - lastTs) / 1000));
                    lastTs = now;

                    // Semi-implicit Euler sub-step untuk stabilitas pada response cepat
                    var subSteps = 2;
                    var h = dt / subSteps;
                    for (var i = 0; i < subSteps; i++) {
                        var accel = -stiffness * (x - to) - dampingCoeff * v;
                        v += accel * h;
                        x += v * h;
                    }

                    onUpdate(x);

                    if (Math.abs(x - to) < 0.0015 && Math.abs(v) < 0.015) {
                        onUpdate(to);
                        onComplete();
                        return;
                    }
                    rafId = requestAnimationFrame(step);
                };

                rafId = requestAnimationFrame(step);
                return {
                    stop: function () {
                        stopped = true;
                        if (rafId) cancelAnimationFrame(rafId);
                    },
                    getValue: function () { return x; },
                    getVelocity: function () { return v; }
                };
            }
        };

        /**
         * Immediate pointer-down press spring dengan 10px hysteresis & interruptibility.
         */
        window.initFluidPress = function (rootEl) {
            var scope = rootEl || document;
            scope.querySelectorAll('[data-fluid-press]').forEach(function (el) {
                if (el.dataset.fluidPressBound === '1') return;
                el.dataset.fluidPressBound = '1';

                var currentScale = 1;
                var activeSpring = null;
                var startX = 0;
                var startY = 0;
                var pressing = false;

                var springTo = function (targetScale, response) {
                    if (activeSpring) activeSpring.stop();
                    var startVel = activeSpring ? activeSpring.getVelocity() : 0;
                    activeSpring = window.FluidSpring.animate({
                        from: currentScale,
                        to: targetScale,
                        velocity: startVel,
                        response: response || 0.18,
                        damping: 1.0,
                        onUpdate: function (val) {
                            currentScale = val;
                            el.style.transform = 'scale(' + val.toFixed(4) + ')';
                        },
                        onComplete: function () {
                            if (targetScale === 1) {
                                el.style.transform = '';
                            }
                        }
                    });
                };

                el.addEventListener('pointerdown', function (e) {
                    if (e.button !== 0 || el.disabled) return;
                    pressing = true;
                    startX = e.clientX;
                    startY = e.clientY;
                    springTo(0.96, 0.16);
                });

                el.addEventListener('pointermove', function (e) {
                    if (!pressing) return;
                    var dist = Math.hypot(e.clientX - startX, e.clientY - startY);
                    if (dist > 10) { // 10px hysteresis
                        pressing = false;
                        springTo(1.0, 0.2);
                    }
                });

                var release = function () {
                    if (!pressing) return;
                    pressing = false;
                    springTo(1.0, 0.22);
                };

                el.addEventListener('pointerup', release);
                el.addEventListener('pointercancel', release);
                el.addEventListener('pointerleave', release);
            });
        };

        document.addEventListener('alpine:init', function () {
            var route = window.__CURRENT_ROUTE__ || '';
            var defaultActive = 'beranda';
            if (route.startsWith('pesanan')) defaultActive = 'pesanan';
            else if (route.startsWith('produk-detail')) defaultActive = 'produk';
            else if (route.startsWith('checkout')) defaultActive = 'checkout';
            else if (route.startsWith('member-profil')) defaultActive = 'profil';

            Alpine.store('nav', {
                active: defaultActive,
                setActive(tab) {
                    this.active = tab;
                },
                scrollToSection(event, tab, selector) {
                    var targetEl = document.querySelector(selector);
                    if (!targetEl) {
                        return;
                    }
                    event.preventDefault();
                    this.active = tab;
                    if (window.__LENIS__) {
                        window.__LENIS__.scrollTo(targetEl, { offset: -72, duration: 1.1 });
                    } else {
                        targetEl.scrollIntoView({ behavior: 'smooth' });
                    }
                    if (history.replaceState) {
                        history.replaceState(null, '', selector);
                    }
                }
            });

            Alpine.store('motion', {
                active: window.shouldAnimate(),
                osReduced: window.matchMedia('(prefers-reduced-motion: reduce)').matches,
                toggle() {
                    var next = !this.active;
                    try {
                        localStorage.setItem('motion-override', next ? 'full' : 'reduce');
                    } catch (e) {}
                    window.location.reload();
                }
            });

            var mq = window.matchMedia('(prefers-color-scheme: dark)');
            var readStoredScheme = function () {
                try { return localStorage.getItem('color-scheme'); } catch (e) { return null; }
            };

            Alpine.store('theme', {
                isDark: document.documentElement.classList.contains('dark'),
                init() {
                    mq.addEventListener('change', (e) => {
                        if (!readStoredScheme()) {
                            this.apply(e.matches, false);
                        }
                    });
                    window.addEventListener('storage', (e) => {
                        if (e.key === 'color-scheme') {
                            var dark = e.newValue ? e.newValue === 'dark' : mq.matches;
                            this.apply(dark, false);
                        }
                    });
                },
                apply(dark, persist) {
                    this.isDark = dark;
                    document.documentElement.classList.toggle('dark', dark);
                    var meta = document.querySelector('meta[name="color-scheme"]');
                    if (persist) {
                        var target = dark ? 'dark' : 'light';
                        try {
                            if ((dark && mq.matches) || (!dark && !mq.matches)) {
                                localStorage.removeItem('color-scheme');
                                if (meta) meta.content = 'light dark';
                            } else {
                                localStorage.setItem('color-scheme', target);
                                if (meta) meta.content = target;
                            }
                        } catch (e) {}
                    } else if (meta) {
                        meta.content = readStoredScheme() || 'light dark';
                    }
                },
                toggle() {
                    this.apply(!this.isDark, true);
                }
            });

            Alpine.store('toast', {
                visible: false,
                message: '',
                type: 'success',
                showCheckoutLink: false,
                timer: null,
                show(message, type = 'success', showCheckoutLink = false) {
                    this.message = message;
                    this.type = type;
                    this.showCheckoutLink = showCheckoutLink;
                    this.visible = true;
                    clearTimeout(this.timer);
                    this.timer = setTimeout(() => { this.visible = false; }, 4000);
                }
            });

            Alpine.store('cart', {
                items: window.__INITIAL_CART__.items || [],
                totalQty: window.__INITIAL_CART__.total_qty || 0,
                subtotal: window.__INITIAL_CART__.subtotal || 0,
                loading: false,

                applyPayload(data) {
                    if (!data) return;
                    if (Array.isArray(data.items)) this.items = data.items;
                    if (typeof data.total_qty === 'number') this.totalQty = data.total_qty;
                    if (typeof data.subtotal === 'number') this.subtotal = data.subtotal;
                    if (data.csrf_hash) window.updateCsrfTokens(data.csrf_hash);
                },

                async postForm(url, params) {
                    this.loading = true;
                    try {
                        var body = new URLSearchParams(params);
                        var csrfMeta = document.querySelector('meta[name="csrf-token"]');
                        var csrfHeader = document.querySelector('meta[name="csrf-header"]');
                        var headers = {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
                        };
                        if (csrfMeta && csrfHeader) {
                            headers[csrfHeader.getAttribute('content')] = csrfMeta.getAttribute('content');
                        }
                        var res = await fetch(url, {
                            method: 'POST',
                            headers: headers,
                            body: body.toString()
                        });
                        var data = await res.json();
                        if (data.csrf_hash) window.updateCsrfTokens(data.csrf_hash);
                        if (!res.ok || data.success === false) {
                            Alpine.store('toast').show(data.message || 'Gagal memperbarui keranjang.', 'error', false);
                            return null;
                        }
                        this.applyPayload(data);
                        return data;
                    } catch (err) {
                        Alpine.store('toast').show('Terjadi kesalahan jaringan. Silakan coba lagi.', 'error', false);
                        return null;
                    } finally {
                        this.loading = false;
                    }
                },

                async add(produkId, qty = 1) {
                    var data = await this.postForm(window.__STORE_URLS__.tambahCart, {
                        produk_id: produkId,
                        qty: qty
                    });
                    if (data) {
                        Alpine.store('toast').show(data.message, 'success', true);
                    }
                    return data;
                },

                async updateQty(produkId, qty) {
                    return await this.postForm(window.__STORE_URLS__.ubahCart, {
                        produk_id: produkId,
                        qty: qty
                    });
                },

                async remove(produkId) {
                    var data = await this.postForm(window.__STORE_URLS__.hapusCart, {
                        produk_id: produkId
                    });
                    if (data) {
                        Alpine.store('toast').show(data.message, 'success', false);
                    }
                    return data;
                }
            });
        });

        document.addEventListener('DOMContentLoaded', function () {
            window.initFluidPress(document);

            var prefersReduced = window.FluidSpring.prefersReduced();

            // Lepas skeleton shimmer pada gambar begitu selesai dimuat
            document.querySelectorAll('.skeleton-box img.skeleton-target').forEach(function (img) {
                var box = img.closest('.skeleton-box');
                var done = function () {
                    if (box) box.setAttribute('aria-busy', 'false');
                    img.style.opacity = '1';
                };
                if (img.complete && img.naturalWidth > 0) {
                    done();
                } else {
                    img.addEventListener('load', done, { once: true });
                    img.addEventListener('error', done, { once: true });
                }
            });

            if (prefersReduced) {
                return;
            }

            var initHeavyMotion = function () {
                // 1. Lenis Smooth Scroll
                if (typeof Lenis !== 'undefined') {
                    var lenis = new Lenis({
                        duration: 1.25,
                        lerp: 0.085,
                        easing: function (t) { return Math.min(1, 1.001 - Math.pow(2, -10 * t)); },
                        smoothWheel: true,
                        touchMultiplier: 1.4
                    });
                    window.__LENIS__ = lenis;

                    if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                        gsap.registerPlugin(ScrollTrigger);
                        lenis.on('scroll', ScrollTrigger.update);
                        gsap.ticker.add(function (time) {
                            lenis.raf(time * 1000);
                        });
                        gsap.ticker.lagSmoothing(0);
                    } else {
                        function raf(time) {
                            lenis.raf(time);
                            requestAnimationFrame(raf);
                        }
                        requestAnimationFrame(raf);
                    }
                } else if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                    gsap.registerPlugin(ScrollTrigger);
                }

                // 2. GSAP Word-by-Word Reveal
                if (typeof gsap !== 'undefined') {
                    var splitElementToWords = function (el) {
                        if (el.dataset.wordsSplit === '1') return el.querySelectorAll('.word-inner');
                        el.dataset.wordsSplit = '1';

                        var processNode = function (node) {
                            if (node.nodeType === Node.TEXT_NODE) {
                                var text = node.textContent;
                                if (!text || !text.trim()) return;
                                var frag = document.createDocumentFragment();
                                text.split(/(\s+)/).forEach(function (part) {
                                    if (!part) return;
                                    if (/^\s+$/.test(part)) {
                                        frag.appendChild(document.createTextNode(part));
                                    } else {
                                        var wrap = document.createElement('span');
                                        wrap.className = 'word-mask';
                                        var inner = document.createElement('span');
                                        inner.className = 'word-inner';
                                        inner.textContent = part;
                                        wrap.appendChild(inner);
                                        frag.appendChild(wrap);
                                    }
                                });
                                node.parentNode.replaceChild(frag, node);
                            } else if (node.nodeType === Node.ELEMENT_NODE) {
                                Array.from(node.childNodes).forEach(processNode);
                            }
                        };

                        Array.from(el.childNodes).forEach(processNode);
                        return el.querySelectorAll('.word-inner');
                    };

                    document.querySelectorAll('[data-hero-words]').forEach(function (el) {
                        var words = splitElementToWords(el);
                        if (words.length) {
                            gsap.from(words, {
                                yPercent: 115,
                                opacity: 0,
                                duration: 0.72,
                                ease: 'power3.out',
                                stagger: 0.045,
                                clearProps: 'transform'
                            });
                        }
                    });

                    if (typeof ScrollTrigger !== 'undefined') {
                        document.querySelectorAll('[data-scroll-words]').forEach(function (el) {
                            var words = splitElementToWords(el);
                            if (words.length) {
                                gsap.fromTo(words,
                                    { yPercent: 100, opacity: 0 },
                                    {
                                        yPercent: 0,
                                        opacity: 1,
                                        duration: 0.6,
                                        ease: 'power3.out',
                                        stagger: 0.04,
                                        clearProps: 'transform,opacity',
                                        scrollTrigger: {
                                            trigger: el,
                                            start: 'top 95%',
                                            once: true
                                        }
                                    }
                                );
                            }
                        });

                        if (document.fonts && document.fonts.ready) {
                            document.fonts.ready.then(function () {
                                ScrollTrigger.refresh();
                            });
                        }
                    }
                }
            };

            requestAnimationFrame(function () {
                if ('requestIdleCallback' in window) {
                    requestIdleCallback(initHeavyMotion, { timeout: 350 });
                } else {
                    setTimeout(initHeavyMotion, 32);
                }
            });
        });
    </script>

    <?= $this->renderSection('scripts') ?>
</body>
</html>
