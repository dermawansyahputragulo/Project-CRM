<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 Page Not Found - Warung Bakso Gangsar</title>
    
    <!-- SEO Optimization -->
    <meta name="description" content="404 Page Not Found - Warung Bakso Gangsar">
    <meta name="author" content="Derr Moriarty.">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="<?= base_url('template/')?>assets/images/favicon.ico">
    
    <!-- Local Third-Party Libraries (100% Offline Compatible) -->
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap-icons/bootstrap-icons.css">
    
    <!-- Main Design System & Custom Stylesheet -->
    <link rel="stylesheet" href="<?= base_url('template/')?>assets/css/main.css">
</head>
<body>

    <!-- ==========================================
         START: 404 Error Page Container & Card
         ========================================== -->
    <div class="login-wrapper">
        <!-- Glowing background shapes matching theme aesthetic -->
        <div class="login-bg-shape login-bg-shape-1"></div>
        <div class="login-bg-shape login-bg-shape-2"></div>
        
        <!-- Main centered error card layout -->
        <div class="login-card text-center">
            
            <!-- Brand Identity -->
            <a href="<?= site_url('dashboard') ?>" class="login-brand text-decoration-none">
                <i class="bi bi-asterisk"></i>
                <span>Warung Bakso Gangsar</span>
            </a>
            
            <!-- Giant 404 header with spinning asterisk Zero -->
            <div class="error-title-huge">
                <span>4</span>
                <i class="bi bi-asterisk"></i>
                <span>4</span>
            </div>
            
            <h2 class="error-subtitle">Page Not Found</h2>
            <p class="error-desc">
                <?php if (ENVIRONMENT !== 'production') : ?>
                <?= nl2br(esc($message)) ?>
                <?php else : ?>
                <?= lang('Errors.sorryBadRequest') ?>
                <?php endif; ?>
            </p>
            
            <div class="error-actions-group">
                <a href="<?= site_url('dashboard')?>" class="btn-custom btn-custom-primary">
                    <i class="bi bi-house"></i> Back to Dashboard
                </a>
            </div>
            
        </div>
    </div>
    <!-- END: 404 Error Page Container -->

    <!-- Local Third-Party Libraries Script dependencies -->
    <script src="<?= base_url('template/')?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>
</html>
