<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset kata sandi - Warung Bakso Gangsar</title>
    
    <link rel="icon" type="image/png" href="<?= base_url('template/')?>assets/images/favicon.ico">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/css/main.css">
    <?= $this->include('layout/theme_assets') ?>
</head>
<body>

    <div class="login-wrapper">
        <div class="login-bg-shape login-bg-shape-1"></div>
        <div class="login-bg-shape login-bg-shape-2"></div>
        
        <div class="login-card">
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
            
            <p class="login-subtitle">Buat kata sandi baru untuk akun Anda</p>

            <?php if (session()->getFlashdata('gagal')): ?>
            <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('gagal') as $error):?>
            <?= esc($error) ?><br>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
            
            <?= form_open('/proses-reset-password') ?>
            <?= csrf_field() ?>

                <input type="hidden" name="token" value="<?= esc($token) ?>">

                <!-- Password Baru -->
                <div class="login-form-group">
                    <label for="password" class="login-form-label">Password Baru</label>
                    <div class="login-input-group">
                        <i class="bi bi-shield-lock input-icon"></i>
                        <input type="password" name="password" id="password" class="login-input login-input-password" placeholder="Minimal 6 karakter">
                        <button type="button" class="password-toggle-btn" data-target="password" aria-label="Show password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="login-form-group">
                    <label for="konfirmasi_password" class="login-form-label">Konfirmasi Password Baru</label>
                    <div class="login-input-group">
                        <i class="bi bi-shield-check input-icon"></i>
                        <input type="password" name="konfirmasi_password" id="konfirmasi_password" class="login-input login-input-password" placeholder="Ulangi password baru">
                        <button type="button" class="password-toggle-btn" data-target="konfirmasi_password" aria-label="Show password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="btn-login" id="btn-submit">
                    <span>Simpan kata sandi</span>
                    <i class="bi bi-check-lg"></i>
                </button>
                
            <?= form_close(); ?>
            
            <p class="login-footer-text">
                <a href="<?= site_url('login') ?>">Kembali ke halaman masuk</a>
            </p>
            
        </div>
    </div>

    <script src="<?= base_url('template/')?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('template/')?>assets/js/auth.js"></script>
</body>
</html>
