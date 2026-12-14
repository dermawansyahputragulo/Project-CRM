<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<?= $this->include('layout/smart_table_assets'); ?>

<?php
$statusList   = ['Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Diproses', 'Dikirim', 'Selesai', 'Dibatalkan'];
$bayarList    = ['Belum Bayar', 'Menunggu Verifikasi', 'Lunas'];
$totalPesanan = count($pesanan ?? []);

function pesananPillClass(string $status): string
{
    return match ($status) {
        'Selesai', 'Lunas'                              => 'pill-success',
        'Dikirim', 'Diproses'                           => 'pill-info',
        'Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Menunggu Verifikasi' => 'pill-warning',
        'Dibatalkan', 'Belum Bayar'                     => 'pill-danger',
        default                                         => 'pill-neutral',
    };
}
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= esc($title ?? 'Manajemen Pesanan') ?></h1>
        <p class="page-subtitle"><?= esc($subtitle ?? 'Kelola transaksi pelanggan dengan filter status, tanggal, bulk update, dan inline edit') ?></p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-decoration-none text-muted-green">Home</a></li>
            <li class="breadcrumb-item active text-main" aria-current="page">Pesanan</li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-12">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
        <?php endif; ?>

        <div id="pesanan-toast" class="alert alert-success d-none" role="status"></div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <!-- Smart Toolbar -->
                <div class="smart-toolbar">
                    <div class="smart-search-box">
                        <i class="bi bi-search"></i>
                        <input type="search" id="pesanan-search" class="form-control" placeholder="Cari invoice, pelanggan, atau metode">
                    </div>
                    <span class="small text-muted d-none d-md-inline">
                        <i class="bi bi-pencil-square"></i> Double-click status pesanan atau pembayaran untuk ubah
                    </span>
                </div>

                <!-- Filter Chips (Status & Tanggal) -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <button type="button" class="filter-chip active" data-status="Semua">Semua Status</button>
                    <?php foreach ($statusList as $st): ?>
                        <button type="button" class="filter-chip" data-status="<?= esc($st) ?>"><?= esc($st) ?></button>
                    <?php endforeach; ?>
                    <span class="mx-1 text-muted">|</span>
                    <button type="button" class="filter-chip active" data-date="Semua">Semua Tanggal</button>
                    <button type="button" class="filter-chip" data-date="HariIni">Hari Ini</button>
                    <button type="button" class="filter-chip" data-date="7Hari">7 Hari Terakhir</button>
                </div>

                <!-- Scrollable Table with Sticky Header -->
                <div class="smart-table-scroll" id="pesanan-scroll-wrap">
                    <table class="smart-table" id="pesanan-table">
                        <thead>
                            <tr>
                                <th style="width: 38px;" class="text-center">
                                    <input type="checkbox" id="check-all-pesanan" class="form-check-input" aria-label="Pilih semua pesanan">
                                </th>
                                <th data-sort="kode">Invoice <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th data-sort="pelanggan">Pelanggan <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th>Metode</th>
                                <th data-sort="total" class="text-end">Total Bayar <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th data-sort="status">Status Pesanan <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th>Pembayaran</th>
                                <th data-sort="tanggal">Tanggal <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="pesanan-tbody">
                            <?php if (!empty($pesanan)): ?>
                                <?php foreach ($pesanan as $row): ?>
                                    <?php
                                    $ts       = strtotime($row['created_at'] ?? 'now');
                                    $ymd      = date('Y-m-d', $ts);
                                    $stClass  = pesananPillClass((string) $row['status_pesanan']);
                                    $byClass  = pesananPillClass((string) $row['status_pembayaran']);
                                    ?>
                                    <tr data-id="<?= (int) $row['id'] ?>"
                                        data-kode="<?= esc(strtolower($row['kode_pesanan'])) ?>"
                                        data-pelanggan="<?= esc(strtolower($row['nama_penerima'])) ?>"
                                        data-total="<?= (int) $row['total_bayar'] ?>"
                                        data-status="<?= esc($row['status_pesanan']) ?>"
                                        data-tanggal="<?= $ts ?>"
                                        data-ymd="<?= esc($ymd) ?>"
                                        data-search="<?= esc(strtolower($row['kode_pesanan'] . ' ' . $row['nama_penerima'] . ' ' . $row['metode_pembayaran'] . ' ' . $row['status_pesanan'])) ?>">
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input row-check" value="<?= (int) $row['id'] ?>" aria-label="Pilih <?= esc($row['kode_pesanan']) ?>">
                                        </td>
                                        <td><span class="fw-bold text-dark"><?= esc($row['kode_pesanan']) ?></span></td>
                                        <td>
                                            <div class="fw-semibold text-dark"><?= esc($row['nama_penerima']) ?></div>
                                            <span class="badge bg-dark-subtle text-dark" style="font-size:0.68rem;"><?= esc($row['tier_akun'] ?? 'Bronze') ?></span>
                                        </td>
                                        <td><span class="status-pill pill-neutral"><?= esc($row['metode_pembayaran']) ?></span></td>
                                        <td class="num-col">Rp <?= number_format((int) $row['total_bayar'], 0, ',', '.') ?></td>
                                        <td class="inline-editable" data-inline="status_pesanan" data-value="<?= esc($row['status_pesanan']) ?>" title="Double-click untuk ubah status">
                                            <span class="status-pill <?= $stClass ?>"><?= esc($row['status_pesanan']) ?></span>
                                        </td>
                                        <td class="inline-editable" data-inline="status_pembayaran" data-value="<?= esc($row['status_pembayaran']) ?>" title="Double-click untuk ubah status pembayaran">
                                            <span class="status-pill <?= $byClass ?>"><?= esc($row['status_pembayaran']) ?></span>
                                        </td>
                                        <td class="text-muted small"><?= esc(date('d/m/Y H:i', $ts)) ?></td>
                                        <td class="text-center">
                                            <a href="<?= site_url('admin/pesanan/' . $row['id']) ?>" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                                <i class="bi bi-eye"></i> Detail
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="text-center py-4 text-muted">Belum ada data pesanan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div id="pesanan-sentinel" style="height: 8px;"></div>
                </div>

                <!-- Progressive Position Counter -->
                <div class="smart-table-footer">
                    <span id="pesanan-counter">Menampilkan 1–<?= $totalPesanan ?> dari <?= $totalPesanan ?> pesanan</span>
                    <span>Scroll ke bawah untuk memuat batch otomatis</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Floating Bulk Action Bar -->
<div id="pesanan-bulk-bar" class="bulk-floating-bar">
    <span class="small fw-bold"><span id="pesanan-bulk-count">0</span> pesanan dipilih</span>
    <select id="bulk-status-select" class="form-select form-select-sm bg-dark text-white border-secondary" style="width:auto;">
        <option value="">Ubah Status...</option>
        <?php foreach ($statusList as $st): ?>
            <option value="<?= esc($st) ?>"><?= esc($st) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="button" id="btn-pesanan-bulk-status" class="btn btn-sm btn-success rounded-pill px-3">Terapkan</button>
    <button type="button" id="btn-pesanan-bulk-delete" class="btn btn-sm btn-danger rounded-pill px-3"><i class="bi bi-trash me-1"></i> Hapus</button>
    <button type="button" id="btn-pesanan-bulk-clear" class="btn btn-sm btn-outline-light rounded-pill px-2">Batal</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody       = document.getElementById('pesanan-tbody');
    const allRows     = Array.from(tbody.querySelectorAll('tr[data-id]'));
    const searchInput = document.getElementById('pesanan-search');
    const counterEl   = document.getElementById('pesanan-counter');
    const checkAll    = document.getElementById('check-all-pesanan');
    const bulkBar     = document.getElementById('pesanan-bulk-bar');
    const bulkCount   = document.getElementById('pesanan-bulk-count');
    const toastEl     = document.getElementById('pesanan-toast');

    let filterStatus = 'Semua';
    let filterDate   = 'Semua';
    let sortKey      = null;
    let sortDir      = 'asc';
    let visibleCap   = 25;
    const batchSize  = 25;

    const statusOptions = <?= json_encode($statusList) ?>;
    const bayarOptions  = <?= json_encode($bayarList) ?>;
    const todayYmd      = '<?= date('Y-m-d') ?>';
    const sevenDaysAgo  = <?= strtotime('-7 days') ?>;

    function pillFor(val) {
        if (val === 'Selesai' || val === 'Lunas') return 'pill-success';
        if (val === 'Dikirim' || val === 'Diproses') return 'pill-info';
        if (val.startsWith('Menunggu')) return 'pill-warning';
        if (val === 'Dibatalkan' || val === 'Belum Bayar') return 'pill-danger';
        return 'pill-neutral';
    }

    function showToast(msg, isError = false) {
        toastEl.textContent = msg;
        toastEl.className = 'alert ' + (isError ? 'alert-danger' : 'alert-success');
        toastEl.classList.remove('d-none');
        setTimeout(() => toastEl.classList.add('d-none'), 3500);
    }

    function getFilteredRows() {
        const q = (searchInput.value || '').trim().toLowerCase();
        return allRows.filter((tr) => {
            const matchQ  = !q || tr.dataset.search.includes(q);
            const matchSt = filterStatus === 'Semua' || tr.dataset.status === filterStatus;
            let matchDt   = true;
            if (filterDate === 'HariIni') matchDt = tr.dataset.ymd === todayYmd;
            if (filterDate === '7Hari')   matchDt = Number(tr.dataset.tanggal) >= sevenDaysAgo;
            return matchQ && matchSt && matchDt;
        });
    }

    function renderTable() {
        let filtered = getFilteredRows();

        if (sortKey) {
            filtered.sort((a, b) => {
                let va = a.dataset[sortKey];
                let vb = b.dataset[sortKey];
                if (sortKey === 'total' || sortKey === 'tanggal') {
                    return sortDir === 'asc' ? Number(va) - Number(vb) : Number(vb) - Number(va);
                }
                return sortDir === 'asc' ? va.localeCompare(vb) : vb.localeCompare(va);
            });
        }

        allRows.forEach((tr) => { tr.style.display = 'none'; });
        const shown = filtered.slice(0, visibleCap);
        shown.forEach((tr) => {
            tbody.appendChild(tr);
            tr.style.display = '';
        });

        counterEl.textContent = filtered.length === 0
            ? 'Menampilkan 0 dari 0 pesanan'
            : `Menampilkan 1–${shown.length} dari ${filtered.length} pesanan`;
    }

    function updateBulkBar() {
        const checked = allRows.filter((tr) => tr.querySelector('.row-check')?.checked);
        allRows.forEach((tr) => {
            const cb = tr.querySelector('.row-check');
            tr.classList.toggle('is-selected', !!(cb && cb.checked));
        });
        bulkCount.textContent = checked.length;
        bulkBar.classList.toggle('visible', checked.length > 0);
    }

    searchInput.addEventListener('input', () => { visibleCap = batchSize; renderTable(); });

    document.querySelectorAll('.filter-chip[data-status]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-chip[data-status]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            filterStatus = btn.dataset.status;
            visibleCap = batchSize;
            renderTable();
        });
    });

    document.querySelectorAll('.filter-chip[data-date]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-chip[data-date]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            filterDate = btn.dataset.date;
            visibleCap = batchSize;
            renderTable();
        });
    });

    document.querySelectorAll('#pesanan-table thead th[data-sort]').forEach((th) => {
        th.addEventListener('click', () => {
            const key = th.dataset.sort;
            sortDir = (sortKey === key && sortDir === 'asc') ? 'desc' : 'asc';
            sortKey = key;
            renderTable();
        });
    });

    checkAll.addEventListener('change', () => {
        allRows.filter((tr) => tr.style.display !== 'none').forEach((tr) => {
            const cb = tr.querySelector('.row-check');
            if (cb) cb.checked = checkAll.checked;
        });
        updateBulkBar();
    });

    tbody.addEventListener('change', (e) => {
        if (e.target.classList.contains('row-check')) updateBulkBar();
    });

    document.getElementById('btn-pesanan-bulk-clear').addEventListener('click', () => {
        checkAll.checked = false;
        allRows.forEach((tr) => {
            const cb = tr.querySelector('.row-check');
            if (cb) cb.checked = false;
        });
        updateBulkBar();
    });

    document.getElementById('btn-pesanan-bulk-status').addEventListener('click', async () => {
        const status = document.getElementById('bulk-status-select').value;
        const ids = allRows.filter((tr) => tr.querySelector('.row-check')?.checked).map((tr) => tr.dataset.id);
        if (!status) { showToast('Pilih status tujuan dulu.', true); return; }

        const { ok, data } = await SmartTableHelper.post('<?= site_url('admin/pesanan/bulk-action') ?>', {
            action: 'status',
            status_pesanan: status,
            ids
        });
        if (ok) {
            ids.forEach((id) => {
                const tr = allRows.find((r) => r.dataset.id === String(id));
                if (tr) {
                    tr.dataset.status = status;
                    const cell = tr.querySelector('td[data-inline="status_pesanan"]');
                    cell.dataset.value = status;
                    cell.innerHTML = `<span class="status-pill ${pillFor(status)}">${status}</span>`;
                }
            });
            showToast(data.message);
            renderTable();
        } else {
            showToast(data.message || 'Gagal memperbarui status.', true);
        }
    });

    document.getElementById('btn-pesanan-bulk-delete').addEventListener('click', async () => {
        const ids = allRows.filter((tr) => tr.querySelector('.row-check')?.checked).map((tr) => tr.dataset.id);
        if (!ids.length || !confirm(`Hapus ${ids.length} pesanan terpilih?`)) return;

        const { ok, data } = await SmartTableHelper.post('<?= site_url('admin/pesanan/bulk-action') ?>', {
            action: 'delete',
            ids
        });
        if (ok) {
            ids.forEach((id) => {
                const idx = allRows.findIndex((r) => r.dataset.id === String(id));
                if (idx >= 0) {
                    allRows[idx].remove();
                    allRows.splice(idx, 1);
                }
            });
            checkAll.checked = false;
            updateBulkBar();
            renderTable();
            showToast(data.message);
        } else {
            showToast(data.message || 'Gagal menghapus pesanan.', true);
        }
    });

    // Double-Click Inline Edit Status
    tbody.addEventListener('dblclick', (e) => {
        const td = e.target.closest('td[data-inline]');
        if (!td || td.querySelector('select')) return;

        const tr       = td.closest('tr[data-id]');
        const id       = tr.dataset.id;
        const field    = td.dataset.inline;
        const oldVal   = td.dataset.value;
        const origHtml = td.innerHTML;
        const opts     = field === 'status_pesanan' ? statusOptions : bayarOptions;

        const editor = document.createElement('select');
        editor.className = 'form-select form-select-sm';
        opts.forEach((opt) => {
            const o = document.createElement('option');
            o.value = opt;
            o.textContent = opt;
            if (opt === oldVal) o.selected = true;
            editor.appendChild(o);
        });

        td.innerHTML = '';
        td.appendChild(editor);
        editor.focus();

        let done = false;
        const cancel = () => { if (!done) { done = true; td.innerHTML = origHtml; } };
        const commit = async () => {
            if (done) return;
            const newVal = editor.value;
            if (newVal === oldVal) { cancel(); return; }
            done = true;

            const { ok, data } = await SmartTableHelper.post(`<?= site_url('admin/pesanan/inline-update') ?>/${id}`, {
                field,
                value: newVal
            });
            if (!ok) {
                td.innerHTML = origHtml;
                showToast(data.message || 'Gagal menyimpan status.', true);
                return;
            }
            td.dataset.value = data.value;
            if (field === 'status_pesanan') tr.dataset.status = data.value;
            td.innerHTML = `<span class="status-pill ${pillFor(data.value)}">${data.value}</span>`;
            showToast(data.message);
        };

        editor.addEventListener('keydown', (ev) => {
            if (ev.key === 'Enter') { ev.preventDefault(); commit(); }
            if (ev.key === 'Escape') { ev.preventDefault(); cancel(); }
        });
        editor.addEventListener('change', commit);
        editor.addEventListener('blur', commit);
    });

    // Progressive scroll load
    const sentinel = document.getElementById('pesanan-sentinel');
    const scrollWrap = document.getElementById('pesanan-scroll-wrap');
    if ('IntersectionObserver' in window && sentinel) {
        const io = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting) {
                const total = getFilteredRows().length;
                if (visibleCap < total) {
                    visibleCap += batchSize;
                    renderTable();
                }
            }
        }, { root: scrollWrap, threshold: 0.1 });
        io.observe(sentinel);
    }

    renderTable();
});
</script>
<?= $this->endSection(); ?>
