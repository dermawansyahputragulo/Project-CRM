<?= $this->extend('layout/main');?>

<?= $this->section('content');?>
    <!-- START: Page Header Banner -->
    <div class="page-header">
      <div>
        <h1 class="page-title"><?= $title ?? 'Profile' ?></h1>
        <p class="page-subtitle"><?= $subtitle ?? '' ?></p>
      </div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-decoration-none text-muted-green">Home</a></li>
          <li class="breadcrumb-item active text-main" aria-current="page"><?= $title ?? 'Profile' ?></li>
        </ol>
      </nav>
    </div>
    <!-- END: Page Header Banner -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-2"><?= esc(session()->get('nama') ?? 'Admin') ?></h4>
                <p class="text-muted mb-0">Akun pengelola panel DMBotzZ untuk administrasi katalog produk, transaksi pesanan, kupon promo, dan layanan pelanggan CRM.</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection();?>

