<footer class="bg-[#12110f] text-[#aaa398] border-t border-white/10 mt-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">

            <!-- Brand & Deskripsi -->
            <div class="space-y-4">
                <a href="<?= site_url('/') ?>" class="inline-flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-warm-800 text-ember-500 border border-white/10">
                        <i class="bi bi-asterisk text-base"></i>
                    </span>
                    <span class="text-base font-semibold text-[#efe9de] tracking-tight">DMBotzZ</span>
                </a>
                <p class="text-sm text-[#aaa398] leading-relaxed">
                    Belanja produk pilihan dan kebutuhan harian dengan sistem poin member, kupon promo, serta pembayaran COD dan transfer bank.
                </p>
                <!-- Social Media -->
                <div class="flex items-center gap-2 pt-1">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 text-[#aaa398] hover:bg-ember-500 hover:text-[#12110f] transition-colors">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 text-[#aaa398] hover:bg-ember-500 hover:text-[#12110f] transition-colors">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://tiktok.com" target="_blank" rel="noopener noreferrer" aria-label="TikTok"
                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 text-[#aaa398] hover:bg-ember-500 hover:text-[#12110f] transition-colors">
                        <i class="bi bi-tiktok"></i>
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"
                       class="flex h-9 w-9 items-center justify-center rounded-lg bg-white/5 text-[#aaa398] hover:bg-ember-500 hover:text-[#12110f] transition-colors">
                        <i class="bi bi-whatsapp"></i>
                    </a>
                </div>
            </div>

            <!-- Navigasi Toko -->
            <div>
                <h3 class="text-sm font-medium text-[#efe9de] mb-4">Navigasi toko</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="<?= site_url('/') ?>" class="text-[#aaa398] hover:text-ember-500 transition-colors">Beranda</a></li>
                    <li><a href="<?= site_url('/#katalog-produk') ?>" class="text-[#aaa398] hover:text-ember-500 transition-colors">Katalog produk</a></li>
                    <li><a href="<?= site_url('/#tentang-kami') ?>" class="text-[#aaa398] hover:text-ember-500 transition-colors">Tentang toko</a></li>
                    <li><a href="<?= site_url('checkout') ?>" class="text-[#aaa398] hover:text-ember-500 transition-colors">Keranjang &amp; checkout</a></li>
                </ul>
            </div>

            <!-- Program Member CRM -->
            <div>
                <h3 class="text-sm font-medium text-[#efe9de] mb-4">Layanan member</h3>
                <ul class="space-y-2.5 text-sm">
                    <li><a href="<?= site_url('register') ?>" class="text-[#aaa398] hover:text-ember-500 transition-colors">Daftar member (+500 poin)</a></li>
                    <li><a href="<?= site_url('pesanan') ?>" class="text-[#aaa398] hover:text-ember-500 transition-colors">Lacak pesanan</a></li>
                    <li><a href="<?= site_url('member-profil') ?>" class="text-[#aaa398] hover:text-ember-500 transition-colors">Saldo poin &amp; tier</a></li>
                    <li><span class="text-[#8a847a]">Tier: Bronze &middot; Silver &middot; Gold &middot; Platinum</span></li>
                </ul>
            </div>

            <!-- Kontak & Jam Layanan -->
            <div>
                <h3 class="text-sm font-medium text-[#efe9de] mb-4">Hubungi kami</h3>
                <ul class="space-y-3 text-sm text-[#aaa398]">
                    <li class="flex items-start gap-2.5">
                        <i class="bi bi-geo-alt text-ember-500 mt-0.5"></i>
                        <span>Jl. Merdeka No. 10, Jakarta Pusat, Indonesia</span>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="bi bi-envelope text-ember-500"></i>
                        <a href="mailto:dmbotzz96@gmail.com" class="hover:text-ember-500 transition-colors">dmbotzz96@gmail.com</a>
                    </li>
                    <li class="flex items-center gap-2.5">
                        <i class="bi bi-telephone text-ember-500"></i>
                        <span class="tabular-nums">+62 812-3456-7890 (08.00 – 21.00 WIB)</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#8a847a]">
            <p>&copy; <?= date('Y') ?> <strong class="font-medium text-[#efe9de]">DMBotzZ</strong></p>
            <p>Metode pembayaran: <span class="text-[#efe9de] font-medium">COD &amp; Transfer Bank</span></p>
        </div>
    </div>
</footer>
