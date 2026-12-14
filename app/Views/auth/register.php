<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar pelanggan - Warung Bakso Gangsar</title>
    
    <link rel="icon" type="image/png" href="<?= base_url('template/')?>assets/images/favicon.ico">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/css/main.css">
    <?= $this->include('layout/theme_assets') ?>
</head>
<body>

    <div class="login-wrapper py-4">
        <div class="login-bg-shape login-bg-shape-1"></div>
        <div class="login-bg-shape login-bg-shape-2"></div>
        
        <div class="login-card login-card-wide">
            <div class="col-lg-12">
                
                <div class="login-card-header-row">
                    <a href="<?= site_url('/') ?>" class="login-brand text-decoration-none mb-0">
                        <i class="bi bi-asterisk"></i>
                        <span>Warung Bakso Gangsar</span>
                    </a>
                    <button type="button" class="btn-theme-toggle" data-theme-toggle-btn onclick="window.DMBotzZTheme.toggle()" aria-label="Toggle tema">
                        <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                    </button>
                </div>
                
                <p class="login-subtitle mb-3">Buat akun member dan terima 500 poin awal</p>

                <?php if (session()->getFlashdata('gagal')): ?>
                <div class="alert alert-danger py-2 small">
                <?php foreach (session()->getFlashdata('gagal') as $error):?>
                <?= esc($error) ?><br>
                <?php endforeach; ?>
                </div>
                <?php endif; ?>
                
                <?= form_open('/proses-register') ?>
                <?= csrf_field() ?>

                    <div class="row g-3 mb-3">
                        <!-- Nama Lengkap -->
                        <div class="col-md-6">
                            <div class="login-form-group">
                                <label for="nama" class="login-form-label">Nama Lengkap</label>
                                <div class="login-input-group">
                                    <i class="bi bi-person input-icon"></i>
                                    <input type="text" name="nama" id="nama" class="login-input" placeholder="Masukkan nama lengkap" value="<?= old('nama') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Username -->
                        <div class="col-md-6">
                            <div class="login-form-group">
                                <label for="username" class="login-form-label">Username</label>
                                <div class="login-input-group">
                                    <i class="bi bi-person-circle input-icon"></i>
                                    <input type="text" name="username" id="username" class="login-input" placeholder="Pilih username" value="<?= old('username') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <div class="login-form-group">
                                <label for="email" class="login-form-label">Email</label>
                                <div class="login-input-group">
                                    <i class="bi bi-envelope input-icon"></i>
                                    <input type="email" name="email" id="email" class="login-input" placeholder="contoh@email.com" value="<?= old('email') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- No. HP / WhatsApp -->
                        <div class="col-md-6">
                            <div class="login-form-group">
                                <label for="no_hp" class="login-form-label">No. HP / WhatsApp (Opsional)</label>
                                <div class="login-input-group">
                                    <i class="bi bi-telephone input-icon"></i>
                                    <input type="tel" name="no_hp" id="no_hp" class="login-input" placeholder="08xxxxxxxxxx" value="<?= old('no_hp') ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="col-md-6">
                            <div class="login-form-group">
                                <label for="password" class="login-form-label">Password</label>
                                <div class="login-input-group">
                                    <i class="bi bi-shield-lock input-icon"></i>
                                    <input type="password" name="password" id="password" class="login-input" placeholder="Minimal 6 karakter">
                                </div>
                            </div>
                        </div>

                        <!-- Konfirmasi Password -->
                        <div class="col-md-6">
                            <div class="login-form-group">
                                <label for="konfirmasi_password" class="login-form-label">Konfirmasi Password</label>
                                <div class="login-input-group">
                                    <i class="bi bi-shield-check input-icon"></i>
                                    <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="login-input" placeholder="Ulangi password">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn-login" id="btn-submit">
                        <span>Daftar pelanggan</span>
                        <i class="bi bi-person-plus"></i>
                    </button>
                    
                <?= form_close(); ?>
                
                <p class="login-footer-text mt-3 mb-0">
                    Sudah punya akun? <a href="<?= site_url('login') ?>">Masuk di sini</a>
                    <span class="mx-2">&bull;</span>
                    <a href="<?= site_url('/') ?>" class="text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke toko</a>
                </p>
                
            </div>
        </div>
    </div>

    <script src="<?= base_url('template/')?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('template/')?>assets/js/auth.js"></script>
</body>
</html>
