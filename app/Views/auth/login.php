<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Warung Bakso Gangsar</title>
    
    <!-- SEO Optimization -->
    <meta name="description" content="Login Screen - Spark Admin Premium Bootstrap 5 Admin Dashboard Template">
    <meta name="author" content="Spark Admin Team">
    
    <!-- Favicon -->
    <link rel="icon" type="<?= base_url('template/')?>image/png" href="<?= base_url('template/')?>assets/images/favicon.ico">
    
    <!-- Local Third-Party Libraries (100% Offline Compatible) -->
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap-icons/bootstrap-icons.css">
    
    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/css/main.css">
    <?= $this->include('layout/theme_assets') ?>
</head>
<body>

    <!-- START: Authentication Container & Login Card -->
    <div class="login-wrapper">
        <!-- Glowing background shapes -->
        <div class="login-bg-shape login-bg-shape-1"></div>
        <div class="login-bg-shape login-bg-shape-2"></div>
        
        <!-- Main centered login card -->
        <div class="login-card">
        <div class="col-lg-12">
            
            <div class="login-card-header-row">
                <!-- Brand Identity -->
                <a href="<?= site_url('/') ?>" class="login-brand text-decoration-none mb-0">
                    <i class="bi bi-asterisk"></i>
                    <span>Warung Bakso Gangsar</span>
                </a>
                <button type="button" class="btn-theme-toggle" data-theme-toggle-btn onclick="window.DMBotzZTheme.toggle()" aria-label="Toggle tema">
                    <i class="bi bi-moon-stars-fill" data-theme-icon></i>
                </button>
            </div>
            
            <p class="login-subtitle">Masuk ke akun pelanggan atau admin Warung Bakso Gangsar</p>

            <?php if (session()->getFlashdata('gagal')): ?>
            <div class="alert alert-danger">
            <?php foreach (session()->getFlashdata('gagal') as $error):?>
            <?= esc($error) ?><br>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
            </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('pesan')): ?>
            <div class="alert alert-info">
            <?= session()->getFlashdata('pesan') ?>
            </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <?= form_open('/proses-login') ?>
            <?= csrf_field() ?>
                <!-- Username Input Group -->
                <div class="login-form-group">
                    <label for="username" class="login-form-label">Username</label>
                    <div class="login-input-group">
                        <i class="bi bi-person-circle input-icon"></i>
                        <input type="text" name="username" id="username" class="login-input" aria-describedby="username" placeholder="Masukkan username" value="<?= old('username') ?>">
                    </div>
                </div>
                
                <!-- Password Input Group -->
                <div class="login-form-group">
                    <label for="password" class="login-form-label">Kata sandi</label>
                    <div class="login-input-group">
                        <i class="bi bi-shield-lock input-icon"></i>
                        <input type="password" name="password" id="password" class="login-input login-input-password" placeholder="••••••••">
                        <button type="button" class="password-toggle-btn" id="toggle-password" aria-label="Tampilkan kata sandi">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Options (Remember me & Forgot Password) -->
                <div class="login-options">
                    <label class="custom-control-label">
                        <input type="checkbox" class="custom-checkbox-input" name="remember_me" id="rememberMe" value="1">
                        <span>Ingat saya</span>
                    </label>
                    <a href="<?= site_url('forgot-password') ?>" class="forgot-password-link">Lupa kata sandi?</a>
                </div>
                
                <!-- Submit Button -->
                <button type="submit" class="btn-login" id="btn-submit">
                    <span>Masuk</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
                
            <?= form_close(); ?>
            
            <!-- Footer Link: Register -->
            <p class="login-footer-text">
                Belum punya akun member? <a href="<?= site_url('register') ?>" id="link-register">Daftar pelanggan (+500 poin)</a><br>
                <a href="<?= site_url('/') ?>" class="d-inline-block mt-2 text-decoration-none"><i class="bi bi-arrow-left"></i> Kembali ke toko</a>
            </p>
            
        </div>
    </div>
    <!-- END: Authentication Container -->

    <!-- Local Bootstrap bundle -->
    <script src="<?= base_url('template/')?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom Authentication interactions script -->
    <script src="<?= base_url('template/')?>assets/js/auth.js"></script>
</body>
</html>
