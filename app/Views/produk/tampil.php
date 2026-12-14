<?= $this->extend('layout/main'); ?>

<?= $this->section('content'); ?>
<?= $this->include('layout/smart_table_assets'); ?>

<?php
$kategoriList = ['Atasan', 'Bawahan', 'Outerwear', 'Aksesoris', 'Alas Kaki'];
$totalProduk  = count($produk ?? []);
?>

<div class="page-header">
    <div>
        <h1 class="page-title"><?= esc($title ?? 'Data Produk') ?></h1>
        <p class="page-subtitle"><?= esc($subtitle ?? 'Kelola produk dengan search real-time, filter, bulk action, dan edit langsung (double-click)') ?></p>
    </div>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
            <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>" class="text-decoration-none text-muted-green">Home</a></li>
            <li class="breadcrumb-item active text-main" aria-current="page"><?= esc($title ?? 'Data Produk') ?></li>
        </ol>
    </nav>
</div>

<div class="row">
    <div class="col-12">
        <?php if (session()->getFlashdata('pesan')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('pesan')) ?></div>
        <?php endif; ?>

        <div id="smart-toast" class="alert alert-success d-none" role="status"></div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <!-- Smart Toolbar -->
                <div class="smart-toolbar">
                    <div class="smart-search-box">
                        <i class="bi bi-search"></i>
                        <input type="search" id="produk-search" class="form-control" placeholder="Cari kode, nama, atau kategori">
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="small text-muted d-none d-md-inline">
                            <i class="bi bi-pencil-square"></i> Double-click stok, harga, atau kategori untuk edit
                        </span>
                        <a href="<?= site_url('tambah-produk') ?>" class="btn btn-sm btn-primary rounded-pill px-3">
                            <i class="bi bi-plus-lg"></i> Tambah produk
                        </a>
                    </div>
                </div>

                <!-- Filter Chips (Kategori & Status Stok) -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                    <button type="button" class="filter-chip active" data-kat="Semua">Semua Kategori</button>
                    <?php foreach ($kategoriList as $kat): ?>
                        <button type="button" class="filter-chip" data-kat="<?= esc($kat) ?>"><?= esc($kat) ?></button>
                    <?php endforeach; ?>
                    <span class="mx-1 text-muted">|</span>
                    <button type="button" class="filter-chip active" data-stok="Semua">Semua Stok</button>
                    <button type="button" class="filter-chip" data-stok="Tersedia">Tersedia</button>
                    <button type="button" class="filter-chip" data-stok="Menipis">Menipis (&le;10)</button>
                    <button type="button" class="filter-chip" data-stok="Habis">Habis</button>
                </div>

                <!-- Scrollable Table with Sticky Header -->
                <div class="smart-table-scroll" id="produk-scroll-wrap">
                    <table class="smart-table" id="produk-table">
                        <thead>
                            <tr>
                                <th style="width: 38px;" class="text-center">
                                    <input type="checkbox" id="check-all-produk" class="form-check-input" aria-label="Pilih semua produk">
                                </th>
                                <th data-sort="kdproduk">Kode <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th data-sort="nmproduk">Produk <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th data-sort="kategori">Kategori <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th>Status Stok</th>
                                <th data-sort="stok" class="text-end">Stok <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th data-sort="harga" class="text-end">Harga <i class="bi bi-arrow-down-up ms-1"></i></th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="produk-tbody">
                            <?php if (!empty($produk)): ?>
                                <?php foreach ($produk as $row): ?>
                                    <?php
                                    $stokNum    = (int) $row['stok'];
                                    $stokStatus = $stokNum <= 0 ? 'Habis' : ($stokNum <= 10 ? 'Menipis' : 'Tersedia');
                                    $pillClass  = $stokNum <= 0 ? 'pill-danger' : ($stokNum <= 10 ? 'pill-warning' : 'pill-success');
                                    $imgSrc     = base_url('uploads/produk/' . (!empty($row['gambar']) ? $row['gambar'] : 'noimage.jpg'));
                                    ?>
                                    <tr data-id="<?= (int) $row['id'] ?>"
                                        data-kdproduk="<?= esc(strtolower($row['kdproduk'])) ?>"
                                        data-nmproduk="<?= esc(strtolower($row['nmproduk'])) ?>"
                                        data-kategori="<?= esc($row['kategori']) ?>"
                                        data-stok-status="<?= esc($stokStatus) ?>"
                                        data-stok="<?= $stokNum ?>"
                                        data-harga="<?= (int) $row['harga'] ?>"
                                        data-search="<?= esc(strtolower($row['kdproduk'] . ' ' . $row['nmproduk'] . ' ' . $row['kategori'] . ' ' . ($row['deskripsi'] ?? ''))) ?>">
                                        <td class="text-center">
                                            <input type="checkbox" class="form-check-input row-check" value="<?= (int) $row['id'] ?>" aria-label="Pilih <?= esc($row['nmproduk']) ?>">
                                        </td>
                                        <td><span class="fw-semibold text-muted"><?= esc($row['kdproduk']) ?></span></td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <img src="<?= esc($imgSrc) ?>" alt="<?= esc($row['nmproduk']) ?>"
                                                     loading="lazy"
                                                     decoding="async"
                                                     onerror="this.src='https://placehold.co/48x48/262421/f59e0b?text=P'"
                                                     style="width:44px;height:44px;object-fit:cover;border-radius:8px;">
                                                <div>
                                                    <div class="fw-bold text-dark"><?= esc($row['nmproduk']) ?></div>
                                                    <div class="text-muted small text-truncate" style="max-width:240px;" title="<?= esc($row['deskripsi']) ?>"><?= esc($row['deskripsi']) ?></div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="inline-editable" data-inline="kategori" data-value="<?= esc($row['kategori']) ?>" title="Double-click untuk ubah kategori">
                                            <span class="status-pill pill-neutral"><?= esc($row['kategori']) ?></span>
                                        </td>
                                        <td>
                                            <span class="status-pill <?= $pillClass ?> js-stok-badge"><?= esc($stokStatus) ?></span>
                                        </td>
                                        <td class="num-col inline-editable" data-inline="stok" data-value="<?= $stokNum ?>" title="Double-click untuk ubah stok">
                                            <span class="js-stok-val"><?= number_format($stokNum, 0, ',', '.') ?></span> <small class="text-muted fw-normal"><?= esc($row['satuan']) ?></small>
                                        </td>
                                        <td class="num-col inline-editable" data-inline="harga" data-value="<?= (int) $row['harga'] ?>" title="Double-click untuk ubah harga">
                                            Rp <?= number_format((int) $row['harga'], 0, ',', '.') ?>
                                        </td>
                                        <td class="text-center">
                                            <div class="btn-group btn-group-sm" role="group">
                                                <a href="<?= site_url('upload-produk/' . $row['id']) ?>" title="Upload Gambar" class="btn btn-outline-info"><i class="bi bi-upload"></i></a>
                                                <a href="<?= site_url('ubah-produk/' . $row['id']) ?>" title="Ubah Data" class="btn btn-outline-warning"><i class="bi bi-pencil"></i></a>
                                                <a href="<?= site_url('hapus-produk/' . $row['id']) ?>" title="Hapus Data" class="btn btn-outline-danger" onclick="return confirm('Hapus produk ini?');"><i class="bi bi-trash"></i></a>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr id="empty-row">
                                    <td colspan="8" class="text-center py-4 text-muted">Data Produk Tidak Ditemukan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                    <div id="produk-sentinel" style="height: 8px;"></div>
                </div>

                <!-- Step 5: Progressive Status Counter (Tanpa deretan angka pagination) -->
                <div class="smart-table-footer">
                    <span id="produk-counter">Menampilkan 1–<?= $totalProduk ?> dari <?= $totalProduk ?> produk</span>
                    <span>Scroll ke bawah untuk memuat batch otomatis</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Step 3: Floating Bulk Action Bar -->
<div id="produk-bulk-bar" class="bulk-floating-bar">
    <span class="small fw-bold"><span id="bulk-count">0</span> produk dipilih</span>
    <select id="bulk-kategori-select" class="form-select form-select-sm bg-dark text-white border-secondary" style="width:auto;">
        <option value="">Pindah Kategori...</option>
        <?php foreach ($kategoriList as $kat): ?>
            <option value="<?= esc($kat) ?>"><?= esc($kat) ?></option>
        <?php endforeach; ?>
    </select>
    <button type="button" id="btn-bulk-kategori" class="btn btn-sm btn-success rounded-pill px-3">Terapkan</button>
    <button type="button" id="btn-bulk-delete" class="btn btn-sm btn-danger rounded-pill px-3"><i class="bi bi-trash me-1"></i> Hapus Terpilih</button>
    <button type="button" id="btn-bulk-clear" class="btn btn-sm btn-outline-light rounded-pill px-2">Batal</button>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const tbody       = document.getElementById('produk-tbody');
    const allRows     = Array.from(tbody.querySelectorAll('tr[data-id]'));
    const searchInput = document.getElementById('produk-search');
    const counterEl   = document.getElementById('produk-counter');
    const checkAll    = document.getElementById('check-all-produk');
    const bulkBar     = document.getElementById('produk-bulk-bar');
    const bulkCount   = document.getElementById('bulk-count');
    const toastEl     = document.getElementById('smart-toast');

    let filterKat   = 'Semua';
    let filterStok  = 'Semua';
    let sortKey     = null;
    let sortDir     = 'asc';
    let visibleCap  = 25; // progressive batch size
    const batchSize = 25;

    const kategoriOptions = <?= json_encode($kategoriList) ?>;

    function showToast(msg, isError = false) {
        toastEl.textContent = msg;
        toastEl.className = 'alert ' + (isError ? 'alert-danger' : 'alert-success');
        toastEl.classList.remove('d-none');
        setTimeout(() => toastEl.classList.add('d-none'), 3500);
    }

    function getFilteredRows() {
        const q = (searchInput.value || '').trim().toLowerCase();
        return allRows.filter((tr) => {
            const matchQ    = !q || tr.dataset.search.includes(q);
            const matchKat  = filterKat === 'Semua' || tr.dataset.kategori === filterKat;
            const matchStok = filterStok === 'Semua' || tr.dataset.stokStatus === filterStok;
            return matchQ && matchKat && matchStok;
        });
    }

    function renderTable() {
        let filtered = getFilteredRows();

        if (sortKey) {
            filtered.sort((a, b) => {
                let va = a.dataset[sortKey];
                let vb = b.dataset[sortKey];
                if (sortKey === 'stok' || sortKey === 'harga') {
                    va = Number(va);
                    vb = Number(vb);
                    return sortDir === 'asc' ? va - vb : vb - va;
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

        const totalFiltered = filtered.length;
        if (totalFiltered === 0) {
            counterEl.textContent = 'Menampilkan 0 dari 0 produk';
        } else {
            counterEl.textContent = `Menampilkan 1–${shown.length} dari ${totalFiltered} produk`;
        }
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

    // Search real-time
    searchInput.addEventListener('input', () => {
        visibleCap = batchSize;
        renderTable();
    });

    // Filter chips
    document.querySelectorAll('.filter-chip[data-kat]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-chip[data-kat]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            filterKat = btn.dataset.kat;
            visibleCap = batchSize;
            renderTable();
        });
    });

    document.querySelectorAll('.filter-chip[data-stok]').forEach((btn) => {
        btn.addEventListener('click', () => {
            document.querySelectorAll('.filter-chip[data-stok]').forEach((b) => b.classList.remove('active'));
            btn.classList.add('active');
            filterStok = btn.dataset.stok;
            visibleCap = batchSize;
            renderTable();
        });
    });

    // Sortable columns
    document.querySelectorAll('#produk-table thead th[data-sort]').forEach((th) => {
        th.addEventListener('click', () => {
            const key = th.dataset.sort;
            if (sortKey === key) {
                sortDir = sortDir === 'asc' ? 'desc' : 'asc';
            } else {
                sortKey = key;
                sortDir = 'asc';
            }
            renderTable();
        });
    });

    // Select all & per-row checkboxes
    checkAll.addEventListener('change', () => {
        const visibleRows = allRows.filter((tr) => tr.style.display !== 'none');
        visibleRows.forEach((tr) => {
            const cb = tr.querySelector('.row-check');
            if (cb) cb.checked = checkAll.checked;
        });
        updateBulkBar();
    });

    tbody.addEventListener('change', (e) => {
        if (e.target.classList.contains('row-check')) {
            updateBulkBar();
        }
    });

    document.getElementById('btn-bulk-clear').addEventListener('click', () => {
        checkAll.checked = false;
        allRows.forEach((tr) => {
            const cb = tr.querySelector('.row-check');
            if (cb) cb.checked = false;
        });
        updateBulkBar();
    });

    // Bulk Delete
    document.getElementById('btn-bulk-delete').addEventListener('click', async () => {
        const ids = allRows.filter((tr) => tr.querySelector('.row-check')?.checked).map((tr) => tr.dataset.id);
        if (!ids.length || !confirm(`Hapus ${ids.length} produk terpilih?`)) return;

        const { ok, data } = await SmartTableHelper.post('<?= site_url('produk/bulk-action') ?>', {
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
            showToast(data.message || 'Gagal menghapus.', true);
        }
    });

    // Bulk Kategori
    document.getElementById('btn-bulk-kategori').addEventListener('click', async () => {
        const kat = document.getElementById('bulk-kategori-select').value;
        const ids = allRows.filter((tr) => tr.querySelector('.row-check')?.checked).map((tr) => tr.dataset.id);
        if (!kat) { showToast('Pilih kategori tujuan dulu.', true); return; }

        const { ok, data } = await SmartTableHelper.post('<?= site_url('produk/bulk-action') ?>', {
            action: 'kategori',
            kategori: kat,
            ids
        });
        if (ok) {
            ids.forEach((id) => {
                const tr = allRows.find((r) => r.dataset.id === String(id));
                if (tr) {
                    tr.dataset.kategori = kat;
                    const cell = tr.querySelector('td[data-inline="kategori"]');
                    cell.dataset.value = kat;
                    cell.innerHTML = `<span class="status-pill pill-neutral">${kat}</span>`;
                }
            });
            showToast(data.message);
            renderTable();
        } else {
            showToast(data.message || 'Gagal memindahkan kategori.', true);
        }
    });

    // Step 4: Double-Click Inline Edit
    tbody.addEventListener('dblclick', (e) => {
        const td = e.target.closest('td[data-inline]');
        if (!td || td.querySelector('input, select')) return;

        const tr       = td.closest('tr[data-id]');
        const id       = tr.dataset.id;
        const field    = td.dataset.inline;
        const oldVal   = td.dataset.value;
        const origHtml = td.innerHTML;

        let editor;
        if (field === 'kategori') {
            editor = document.createElement('select');
            editor.className = 'form-select form-select-sm';
            kategoriOptions.forEach((opt) => {
                const o = document.createElement('option');
                o.value = opt;
                o.textContent = opt;
                if (opt === oldVal) o.selected = true;
                editor.appendChild(o);
            });
        } else {
            editor = document.createElement('input');
            editor.type = 'number';
            editor.min = '0';
            editor.className = 'form-control form-control-sm text-end';
            editor.value = oldVal;
        }

        td.innerHTML = '';
        td.appendChild(editor);
        editor.focus();
        if (editor.select) editor.select();

        let done = false;
        const cancel = () => {
            if (done) return;
            done = true;
            td.innerHTML = origHtml;
        };

        const commit = async () => {
            if (done) return;
            const newVal = editor.value;
            if (String(newVal) === String(oldVal)) { cancel(); return; }
            done = true;

            const { ok, data } = await SmartTableHelper.post(`<?= site_url('produk/inline-update') ?>/${id}`, {
                field,
                value: newVal
            });
            if (!ok) {
                td.innerHTML = origHtml;
                showToast(data.message || 'Gagal menyimpan.', true);
                return;
            }

            td.dataset.value = data.value;
            if (field === 'kategori') {
                tr.dataset.kategori = data.value;
                td.innerHTML = `<span class="status-pill pill-neutral">${data.value}</span>`;
            } else if (field === 'stok') {
                const s = Number(data.value);
                tr.dataset.stok = s;
                const stText = s <= 0 ? 'Habis' : (s <= 10 ? 'Menipis' : 'Tersedia');
                const stCls  = s <= 0 ? 'pill-danger' : (s <= 10 ? 'pill-warning' : 'pill-success');
                tr.dataset.stokStatus = stText;
                const badge = tr.querySelector('.js-stok-badge');
                badge.className = `status-pill ${stCls} js-stok-badge`;
                badge.textContent = stText;
                const satuan = origHtml.match(/<small[^>]*>.*?<\/small>/i)?.[0] || '';
                td.innerHTML = `<span class="js-stok-val">${s.toLocaleString('id-ID')}</span> ${satuan}`;
            } else if (field === 'harga') {
                const h = Number(data.value);
                tr.dataset.harga = h;
                td.innerHTML = SmartTableHelper.formatRupiah(h);
            }
            showToast(data.message);
        };

        editor.addEventListener('keydown', (ev) => {
            if (ev.key === 'Enter') { ev.preventDefault(); commit(); }
            if (ev.key === 'Escape') { ev.preventDefault(); cancel(); }
        });
        if (field === 'kategori') {
            editor.addEventListener('change', commit);
        }
        editor.addEventListener('blur', commit);
    });

    // Step 5: Progressive load on scroll
    const sentinel = document.getElementById('produk-sentinel');
    const scrollWrap = document.getElementById('produk-scroll-wrap');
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
