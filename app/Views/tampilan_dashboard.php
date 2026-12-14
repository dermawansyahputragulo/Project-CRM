<?= $this->extend('layout/main');?>

<?= $this->section('content');?>
    <!-- START: Page Header Banner -->
    <div class="page-header">
      <div>
        <h1 class="page-title"><?= $title ?? 'Dashboard' ?></h1>
        <p class="page-subtitle"><?= $subtitle ?? '' ?></p>
      </div>
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-decoration-none text-muted-green">Home</a></li>
          <li class="breadcrumb-item active text-main" aria-current="page"><?= $title ?? 'Dashboard' ?></li>
        </ol>
      </nav>
    </div>
    <!-- END: Page Header Banner -->
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-body">
                <h4 class="mb-2">Ringkasan operasional, <?= esc(session()->get('nama') ?? 'Admin') ?></h4>
                <p class="text-muted mb-3">Kelola katalog produk, pesanan pelanggan, database member, kupon promo, dan tiket ulasan DMBotzZ dari satu panel.</p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="<?= site_url('produk') ?>" class="btn btn-sm btn-primary"><i class="bi bi-box-seam me-1"></i> Kelola produk</a>
                    <a href="<?= site_url('admin/pesanan') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-receipt-cutoff me-1"></i> Pesanan masuk</a>
                    <a href="<?= site_url('admin/pelanggan') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-people me-1"></i> Pelanggan CRM</a>
                    <a href="<?= site_url('admin/kupon') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-ticket-perforated me-1"></i> Kupon promo</a>
                    <a href="<?= site_url('admin/interaksi') ?>" class="btn btn-sm btn-outline-primary"><i class="bi bi-chat-dots me-1"></i> Ulasan CRM</a>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection();?>

