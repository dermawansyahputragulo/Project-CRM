<?= $this->extend('layout/main');?>

<?= $this->section('content');?>
    <div class="page-header">
      <div>
        <h1 class="page-title"><?= $title ?? 'Contact' ?></h1>
        <p class="page-subtitle"><?= $subtitle ?? '' ?></p>
      </div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-decoration-none text-muted-green">Home</a></li>
          <li class="breadcrumb-item active text-main" aria-current="page"><?= $title ?? 'Contact' ?></li>
        </ol>
      </nav>
    </div>
    <!-- END: Page Header Banner -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-3">Hubungi kami</h4>
                <ul class="list-unstyled text-muted mb-0 d-grid gap-2">
                    <li><i class="bi bi-geo-alt me-2"></i>Jl. Merdeka No. 10, Jakarta Pusat, Indonesia</li>
                    <li><i class="bi bi-envelope me-2"></i>dmbotzz96@gmail.com</li>
                    <li class="tabular-nums"><i class="bi bi-telephone me-2"></i>+62 812-3456-7890 (08.00 – 21.00 WIB)</li>
                </ul>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection();?>

