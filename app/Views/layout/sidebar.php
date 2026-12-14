<div class="sidebar-wrapper" id="sidebar">
    <!-- Brand Logo / Identity -->
    <a href="<?= site_url('dashboard')?>" class="sidebar-brand">
      <i class="bi bi-asterisk"></i>
      <span>DMBotzZ</span>
    </a>

    <!-- Navigation Menu -->
    <div class="flex-grow-1 overflow-y-auto" id="sidebar-scroll-area">
      <!-- Group: Menu -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">Menu</div>
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="<?= site_url('dashboard')?>" class="sidebar-menu-link <?= (uri_string() == 'dashboard' || uri_string() == '') ? 'active' : '' ?>" id="menu-overview" title="Overview">
              <i class="bi bi-grid-fill"></i>
              <span>Dashboard</span>
            </a>
          </li>
        </ul>
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="<?= site_url('profile')?>" class="sidebar-menu-link <?= (uri_string() == 'profile') ? 'active' : '' ?>" id="menu-profile" title="Profile">
              <i class="bi bi-person-fill"></i>
              <span>Profile</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="<?= site_url('about')?>" class="sidebar-menu-link <?= (uri_string() == 'about') ? 'active' : '' ?>" id="menu-about" title="About">
              <i class="bi bi-info-circle-fill"></i>
              <span>About</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="<?= site_url('contact')?>" class="sidebar-menu-link <?= (uri_string() == 'contact') ? 'active' : '' ?>" id="menu-contact" title="Contact">
              <i class="bi bi-envelope-fill"></i>
              <span>Contact</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="<?= site_url('produk')?>" class="sidebar-menu-link <?= (uri_string() == 'produk') ? 'active' : '' ?>" id="menu-produk" title="Produk">
              <i class="bi bi-database-fill"></i>
              <span>Produk</span>
            </a>
          </li>
        </ul>
      </div>

      <!-- Group: CRM & Penjualan -->
      <div class="sidebar-menu-section">
        <div class="sidebar-menu-title">CRM &amp; Transaksi</div>
        <ul class="sidebar-menu-list">
          <li class="sidebar-menu-item">
            <a href="<?= site_url('admin/pesanan') ?>" class="sidebar-menu-link <?= str_starts_with(uri_string(), 'admin/pesanan') ? 'active' : '' ?>" title="Pesanan">
              <i class="bi bi-receipt-cutoff"></i>
              <span>Pesanan</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="<?= site_url('admin/pelanggan') ?>" class="sidebar-menu-link <?= (uri_string() == 'admin/pelanggan') ? 'active' : '' ?>" title="Pelanggan CRM">
              <i class="bi bi-people-fill"></i>
              <span>Pelanggan CRM</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="<?= site_url('admin/kupon') ?>" class="sidebar-menu-link <?= (uri_string() == 'admin/kupon') ? 'active' : '' ?>" title="Kupon Promo">
              <i class="bi bi-ticket-perforated-fill"></i>
              <span>Kupon Promo</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="<?= site_url('admin/interaksi') ?>" class="sidebar-menu-link <?= (uri_string() == 'admin/interaksi') ? 'active' : '' ?>" title="Ulasan & Interaksi">
              <i class="bi bi-chat-heart-fill"></i>
              <span>Ulasan CRM</span>
            </a>
          </li>
          <li class="sidebar-menu-item">
            <a href="<?= site_url('/') ?>" class="sidebar-menu-link" title="Lihat Storefront">
              <i class="bi bi-shop"></i>
              <span>Lihat Toko</span>
            </a>
          </li>
        </ul>
      </div>
    </div>

    <!-- Sidebar Profile Card (Dynamic Footer) -->
    <div class="sidebar-profile">
      <img src="<?= base_url('template/')?>assets/images/avatar-sm.webp" alt="avatar" class="sidebar-profile-img"
        onerror="this.src='<?= base_url('template/')?>assets/images/avatar.png'">
      <div class="sidebar-profile-info">
        <div class="sidebar-profile-name"><?= session()->get('nama') ?></div>
      </div>
    </div>
  </div>
  <script>
    (function () {
      var area = document.getElementById('sidebar-scroll-area');
      if (!area) return;
      try {
        var saved = sessionStorage.getItem('adminSidebarScroll');
        if (saved !== null) {
          area.scrollTop = parseInt(saved, 10) || 0;
        }
        var saveScroll = function () {
          try {
            sessionStorage.setItem('adminSidebarScroll', String(area.scrollTop));
          } catch (e) {}
        };
        area.addEventListener('scroll', saveScroll, { passive: true });
        area.querySelectorAll('.sidebar-menu-link').forEach(function (link) {
          link.addEventListener('click', saveScroll);
        });
      } catch (e) {}
    })();
  </script>
