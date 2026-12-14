<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa kata sandi - Warung Bakso Gangsar</title>
    
    <link rel="icon" type="image/png" href="<?= base_url('template/')?>assets/images/favicon.ico">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap-icons/bootstrap-icons.css">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/css/main.css">
    <?= $this->include('layout/theme_assets') ?>
</head>
<body>
    <?php $resetPopup = session()->getFlashdata('reset_popup'); ?>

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
                
                <p class="login-subtitle">Masukkan email terdaftar untuk mengatur ulang kata sandi</p>

                <?php if (session()->getFlashdata('gagal')): ?>
                <div class="alert alert-danger">
                    <?php foreach (session()->getFlashdata('gagal') as $error):?>
                        <?= esc($error) ?><br>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
                <?php endif; ?>

                <?php if ($resetPopup): ?>
                <div class="alert alert-success small">
                    <div class="fw-semibold mb-1">
                        <i class="bi bi-check-circle-fill me-1"></i> Tautan reset kata sandi siap digunakan
                    </div>
                    <div class="d-flex flex-wrap gap-2 mt-2">
                        <a href="<?= esc($resetPopup['link']) ?>" class="btn btn-sm btn-success">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Reset Password Sekarang
                        </a>
                        <button type="button" class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#resetLinkModal">
                            <i class="bi bi-window me-1"></i> Tampilkan Pop-up
                        </button>
                    </div>
                </div>
                <?php endif; ?>
                
                <?= form_open('/proses-forgot-password') ?>
                <?= csrf_field() ?>

                    <!-- Email -->
                    <div class="login-form-group">
                        <label for="email" class="login-form-label">Email</label>
                        <div class="login-input-group">
                            <i class="bi bi-envelope input-icon"></i>
                            <input type="email" name="email" id="email" class="login-input" placeholder="Masukkan email terdaftar" value="<?= old('email') ?>">
                        </div>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn-login" id="btn-submit">
                        <span>Kirim Link Reset</span>
                        <i class="bi bi-send"></i>
                    </button>
                    
                <?= form_close(); ?>
                
                <p class="login-footer-text">
                    Sudah ingat kata sandi? <a href="<?= site_url('login') ?>">Kembali ke halaman masuk</a>
                </p>
                
            </div>
        </div>
    </div>

    <?php if ($resetPopup): ?>
    <!-- Modal Pop-up Simulasi Link Reset Password (Localhost) -->
    <div class="modal fade" id="resetLinkModal" tabindex="-1" aria-labelledby="resetLinkModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom-0 pb-0">
                    <div>
                        <span class="badge bg-success-subtle text-success mb-2">
                            <i class="bi bi-laptop me-1"></i>
                            <?= !empty($resetPopup['email_sent']) ? 'Email Terkirim & Simulasi Localhost' : 'Simulasi Email Localhost' ?>
                        </span>
                        <h5 class="modal-title fw-bold" id="resetLinkModalLabel">Link Reset Password</h5>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body pt-2">
                    <p class="text-muted small mb-3">
                        Halo <strong><?= esc($resetPopup['nama']) ?></strong> (<code><?= esc($resetPopup['email']) ?></code>),
                        silakan klik tombol di bawah atau salin link untuk membuat password baru. Link berlaku selama <strong>1 jam</strong>.
                    </p>

                    <label for="resetLinkInput" class="form-label small fw-semibold mb-1">URL Reset Password</label>
                    <div class="input-group input-group-sm mb-3">
                        <input type="text" id="resetLinkInput" class="form-control bg-light" value="<?= esc($resetPopup['link']) ?>" readonly>
                        <button class="btn btn-outline-secondary" type="button" id="copyResetLinkBtn">
                            <i class="bi bi-clipboard me-1"></i> Salin
                        </button>
                    </div>

                    <div class="d-grid">
                        <a href="<?= esc($resetPopup['link']) ?>" class="btn btn-success fw-semibold">
                            <i class="bi bi-key me-1"></i> Buka Halaman Reset Password
                        </a>
                    </div>
                </div>
                <div class="modal-footer border-top-0 pt-0">
                    <button type="button" class="btn btn-sm btn-light" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <script src="<?= base_url('template/')?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url('template/')?>assets/js/auth.js"></script>

    <?php if ($resetPopup): ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modalEl = document.getElementById('resetLinkModal');
            if (modalEl && typeof bootstrap !== 'undefined') {
                const resetModal = new bootstrap.Modal(modalEl);
                resetModal.show();
            }

            const copyBtn = document.getElementById('copyResetLinkBtn');
            const linkInput = document.getElementById('resetLinkInput');
            if (copyBtn && linkInput) {
                copyBtn.addEventListener('click', function () {
                    linkInput.select();
                    linkInput.setSelectionRange(0, 99999);
                    if (navigator.clipboard && navigator.clipboard.writeText) {
                        navigator.clipboard.writeText(linkInput.value);
                    } else {
                        document.execCommand('copy');
                    }
                    copyBtn.innerHTML = '<i class="bi bi-check2 me-1"></i> Tersalin!';
                    copyBtn.classList.remove('btn-outline-secondary');
                    copyBtn.classList.add('btn-success');
                    setTimeout(function () {
                        copyBtn.innerHTML = '<i class="bi bi-clipboard me-1"></i> Salin';
                        copyBtn.classList.remove('btn-success');
                        copyBtn.classList.add('btn-outline-secondary');
                    }, 2000);
                });
            }
        });
    </script>
    <?php endif; ?>
</body>
</html>
