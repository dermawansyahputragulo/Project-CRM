<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Warung Bakso Gangsar</title>

  <!-- SEO Optimization -->
  <meta name="description" content="Panel Admin Warung Bakso Gangsar — Manajemen Produk, Pesanan, dan CRM Pelanggan">
  <meta name="author" content="Warung Bakso Gangsar">

  <!-- Favicon -->
  <link rel="icon" type="image/png" href="<?= base_url('template/')?>assets/images/favicon.ico">

  <!-- Local Third-Party Libraries (100% Offline Compatible) -->
  <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/bootstrap-icons/bootstrap-icons.css">
  <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/apexcharts/apexcharts.css">
  <link rel="stylesheet" href="<?= base_url('template/')?>assets/libs/flatpickr/flatpickr.min.css">

  <!-- Main Design System & Custom Stylesheet -->
  <link rel="stylesheet" href="<?= base_url('template/')?>assets/css/main.css">
  <?= $this->include('layout/theme_assets') ?>
</head>

<body class="sidebar-minimized">

    <!-- ==========================================
         START: Sidebar Component
         ========================================== -->
  <?= $this->include('layout/sidebar')?>
    <!-- ==========================================
         END: Sidebar Component
         ========================================== -->


  <!-- ==========================================
         START: Main Content Area
         ========================================== -->
  <div class="main-wrapper">

    <!-- START: Top Navbar Component -->
    <?= $this->include('layout/navbar')?>
    <!-- END: Top Navbar Component -->

    <!-- START: Page Content Area -->
    <?= $this->renderSection('content')?>
    <!-- END: Page Content Area -->


    <!-- START: Footer Component -->
    <?= $this->include('layout/footer')?>
    <!-- END: Footer Component -->

  </div>
  <!-- ==========================================
         END: Main Content Area
         ========================================== -->

  <!-- Local Third-Party Libraries Script dependencies -->
  <script src="<?= base_url('template/')?>assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url('template/')?>assets/libs/apexcharts/apexcharts.min.js"></script>
  <script src="<?= base_url('template/')?>assets/libs/flatpickr/flatpickr.min.js"></script>

  <!-- Local dashboard interactions controller -->
  <script src="<?= base_url('template/')?>assets/js/dashboard.js"></script>
</body>

</html>