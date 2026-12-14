<header class="navbar-custom">
      <div class="navbar-left">
        <!-- Desktop sidebar toggle (visible on large screens only) -->
        <button class="btn-desktop-toggle d-none d-xl-flex align-items-center justify-content-center me-3"
          id="desktop-sidebar-toggle" aria-label="Toggle Sidebar">
          <i class="bi bi-chevron-bar-right"></i>
        </button>
        <!-- Mobile sidebar toggle -->
        <button class="sidebar-toggle-btn me-2" id="sidebar-toggle" aria-label="Toggle Navigation">
          <i class="bi bi-list"></i>
        </button>

        <!-- Quick Actions Dropdown -->
        <div class="dropdown ms-2">
          <button class="btn-quick-action dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"
            id="quick-actions-dropdown">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah</span>
          </button>
          <ul class="dropdown-menu dropdown-menu-quick-action" aria-labelledby="quick-actions-dropdown">
            <li class="dropdown-header">Pintasan cepat</li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="<?= site_url('tambah-produk') ?>"><i class="bi bi-box-seam"></i> Tambah produk</a></li>
          </ul>
        </div>
      </div>

      <!-- Mid navbar: search pill -->
      <div class="navbar-search-wrapper">
        <input type="text" class="navbar-search-input" placeholder="Cari di Warung Bakso Gangsar" id="main-search">
        <button class="navbar-search-btn" aria-label="Cari">
          <i class="bi bi-search"></i>
        </button>
      </div>

      <!-- Right actions -->
      <div class="navbar-actions">
        <!-- Theme Toggle (Light / Dark) -->
        <button type="button" class="navbar-action-btn me-1" data-theme-toggle-btn onclick="window.DMBotzZTheme.toggle()" aria-label="Toggle tema">
          <i class="bi bi-moon-stars-fill" data-theme-icon></i>
        </button>
        <!-- Fullscreen Toggle -->
        <button class="navbar-action-btn me-1" aria-label="Toggle Fullscreen" id="btn-fullscreen">
          <i class="bi bi-arrows-fullscreen"></i>
        </button>
        <?php
        $crmNotifs = [];
        $crmUnreadCount = 0;
        try {
            $interaksiModel = model(\App\Models\CrmInteraksiModel::class);
            $allInteraksi = $interaksiModel->getSemuaInteraksiAdmin();
            foreach ($allInteraksi as $rowNotif) {
                $isPending = (($rowNotif['status'] ?? '') === 'Menunggu') || (empty($rowNotif['balasan_admin']) && ($rowNotif['status'] ?? '') !== 'Selesai');
                if ($isPending) {
                    $crmUnreadCount++;
                }
            }
            $crmNotifs = array_slice($allInteraksi, 0, 6);
        } catch (\Throwable $e) {
            $crmNotifs = [];
            $crmUnreadCount = 0;
        }
        ?>
        <div class="dropdown">
          <button class="navbar-action-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false" id="btn-notifications" data-bs-auto-close="outside">
            <i class="bi bi-bell"></i>
            <?php if ($crmUnreadCount > 0): ?>
              <span class="navbar-action-badge-count"><?= $crmUnreadCount > 99 ? '99+' : $crmUnreadCount ?></span>
            <?php endif; ?>
          </button>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-notification p-0"
            aria-labelledby="btn-notifications">
            <div class="notification-header">
              <h6 class="notification-title">Notifikasi (<span class="tabular-nums"><?= $crmUnreadCount ?></span> baru)</h6>
              <a href="<?= site_url('admin/interaksi') ?>" class="btn-clear-all text-decoration-none">Kelola CRM</a>
            </div>
            <div class="notification-list">
              <?php if (!empty($crmNotifs)): ?>
                <?php foreach ($crmNotifs as $nf): ?>
                  <?php
                  $kat = (string) ($nf['kategori'] ?? 'Ulasan');
                  $katLower = mb_strtolower($kat);
                  $isPending = (($nf['status'] ?? '') === 'Menunggu') || (empty($nf['balasan_admin']) && ($nf['status'] ?? '') !== 'Selesai');
                  if (str_contains($katLower, 'keluhan') || str_contains($katLower, 'retur')) {
                      $iconBg = 'bg-warning text-dark';
                      $iconCls = 'bi-exclamation-triangle-fill';
                  } elseif (str_contains($katLower, 'tanya') || str_contains($katLower, 'pertanyaan')) {
                      $iconBg = 'bg-primary text-white';
                      $iconCls = 'bi-question-circle-fill';
                  } else {
                      $iconBg = 'bg-success text-white';
                      $iconCls = 'bi-chat-heart-fill';
                  }
                  $pesanShort = mb_strimwidth((string) ($nf['pesan'] ?? ''), 0, 48, '...');
                  $waktu = !empty($nf['created_at']) ? date('d/m H:i', strtotime($nf['created_at'])) : 'Baru';
                  ?>
                  <a href="<?= site_url('admin/interaksi') ?>" class="notification-item">
                    <div class="notification-icon <?= $iconBg ?>">
                      <i class="bi <?= $iconCls ?>"></i>
                    </div>
                    <div class="notification-content">
                      <p class="notification-text">
                        <strong><?= esc($nf['nama_pelanggan'] ?? 'Pelanggan') ?></strong> (<?= esc($kat) ?>): <?= esc($pesanShort) ?>
                      </p>
                      <span class="notification-time"><?= esc($waktu) ?> &bull; <?= esc($nf['status'] ?? 'Menunggu') ?></span>
                    </div>
                    <?php if ($isPending): ?>
                      <span class="notification-unread-dot"></span>
                    <?php endif; ?>
                  </a>
                <?php endforeach; ?>
              <?php else: ?>
                <div class="px-4 py-4 text-center text-muted small">
                  Belum ada ulasan, pertanyaan, atau keluhan/retur baru.
                </div>
              <?php endif; ?>
            </div>
            <a href="<?= site_url('admin/interaksi') ?>" class="notification-footer">Lihat Semua Notifikasi CRM</a>
          </div>
        </div>

        <!-- Profile Dropdown -->
        <div class="dropdown ms-2">
          <button class="navbar-profile-btn dropdown-toggle" type="button" data-bs-toggle="dropdown"
            aria-expanded="false" id="profile-dropdown">
            <img src="<?= base_url('template/')?>assets/images/avatar.png" alt="Profile Image" class="navbar-profile-img">
            <span class="navbar-profile-name d-none d-md-inline"><?= session()->get('nama') ?></span>
            <i class="bi bi-chevron-down navbar-profile-caret"></i>
          </button>
          <ul class="dropdown-menu dropdown-menu-end dropdown-menu-profile" aria-labelledby="profile-dropdown">
            <li class="dropdown-header">Akun admin</li>
            <li>
              <hr class="dropdown-divider">
            </li>
            <li><a class="dropdown-item text-danger" href="<?= site_url('/logout')?>"><i class="bi bi-box-arrow-right"></i>
                Keluar</a></li>
          </ul>
        </div>
      </div>
    </header>