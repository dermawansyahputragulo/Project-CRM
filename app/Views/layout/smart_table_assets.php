<style>
    /* Step 1: Clean borderless spacing, hover highlight, tabular numbers, status badges */
    .smart-table-scroll {
        max-height: 68vh;
        overflow-y: auto;
        overscroll-behavior: contain;
        border-radius: 14px;
    }
    .smart-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 6px;
        font-size: 0.85rem;
    }
    .smart-table thead th {
        position: sticky;
        top: 0;
        z-index: 10;
        background: #efe9df;
        color: #5e554a;
        font-weight: 500;
        font-size: 0.78rem;
        letter-spacing: 0.01em;
        padding: 0.75rem 0.85rem;
        border: none !important;
        white-space: nowrap;
        user-select: none;
    }
    .smart-table thead th[data-sort] {
        cursor: pointer;
        transition: color 0.15s ease;
    }
    .smart-table thead th[data-sort]:hover {
        color: #1f1b16;
    }
    .smart-table tbody tr {
        background: #fdfbf7;
        box-shadow: 0 1px 3px rgba(31, 27, 22, 0.04);
        transition: background-color 0.16s ease, box-shadow 0.16s ease, transform 0.16s ease;
    }
    .smart-table tbody tr:hover {
        background: #f7f4ee;
        box-shadow: 0 4px 12px rgba(31, 27, 22, 0.07);
    }
    .smart-table tbody tr.is-selected {
        background: #fef3c7;
    }
    .smart-table tbody td {
        padding: 0.85rem 0.85rem;
        border: none !important;
        vertical-align: middle;
    }
    .smart-table tbody td:first-child {
        border-top-left-radius: 12px;
        border-bottom-left-radius: 12px;
    }
    .smart-table tbody td:last-child {
        border-top-right-radius: 12px;
        border-bottom-right-radius: 12px;
    }
    .num-col {
        text-align: right;
        font-variant-numeric: tabular-nums;
        font-weight: 600;
    }
    .status-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.3rem 0.7rem;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 500;
        white-space: nowrap;
    }
    .pill-success { background: #dcfce7; color: #166534; }
    .pill-warning { background: #fef3c7; color: #92400e; }
    .pill-danger  { background: #fee2e2; color: #991b1b; }
    .pill-info    { background: #efe9df; color: #1f1b16; }
    .pill-neutral { background: #efe9df; color: #5e554a; }

    /* Step 2: Smart Toolbar & Filter Chips */
    .smart-toolbar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .smart-search-box {
        position: relative;
        flex: 1 1 260px;
        max-width: 360px;
    }
    .smart-search-box i {
        position: absolute;
        left: 0.85rem;
        top: 50%;
        transform: translateY(-50%);
        color: #7b7266;
    }
    .smart-search-box input {
        padding-left: 2.3rem;
        border-radius: 10px;
        border: 1px solid rgba(31, 27, 22, 0.12);
        font-size: 0.86rem;
    }
    .filter-chip {
        border: 1px solid rgba(31, 27, 22, 0.12);
        background: #fdfbf7;
        color: #5e554a;
        border-radius: 999px;
        padding: 0.32rem 0.85rem;
        font-size: 0.78rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
    }
    .filter-chip:hover {
        background: #efe9df;
    }
    .filter-chip.active {
        background: #1f1b16;
        color: #fdfbf7;
        border-color: #1f1b16;
    }

    /* Step 3: Floating Bulk Bar */
    .bulk-floating-bar {
        position: fixed;
        bottom: 1.5rem;
        left: 50%;
        transform: translateX(-50%) translateY(120%);
        z-index: 1050;
        background: #1c1a18;
        color: #efe9de;
        border: 1px solid rgba(245, 158, 11, 0.35);
        border-radius: 999px;
        padding: 0.65rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.9rem;
        box-shadow: 0 20px 40px rgba(18, 17, 15, 0.35);
        opacity: 0;
        pointer-events: none;
        transition: transform 0.24s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
    }
    .bulk-floating-bar.visible {
        transform: translateX(-50%) translateY(0);
        opacity: 1;
        pointer-events: auto;
    }

    /* Step 4: Inline Editable Hint */
    .inline-editable {
        cursor: pointer;
        border-radius: 8px;
        transition: background-color 0.15s ease;
    }
    .inline-editable:hover {
        background: rgba(180, 241, 5, 0.16);
    }

    /* Step 5: Progressive Position Counter */
    .smart-table-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.5rem;
        padding-top: 0.85rem;
        font-size: 0.78rem;
        color: #6c7e75;
    }
</style>

<script>
window.SmartTableHelper = {
    csrfName: '<?= csrf_token() ?>',
    csrfHash: '<?= csrf_hash() ?>',

    async post(url, bodyObj) {
        const params = new URLSearchParams();
        Object.keys(bodyObj).forEach((k) => {
            const val = bodyObj[k];
            if (Array.isArray(val)) {
                val.forEach((v) => params.append(k + '[]', v));
            } else {
                params.append(k, val);
            }
        });
        params.append(this.csrfName, this.csrfHash);

        const res = await fetch(url, {
            method: 'POST',
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8'
            },
            body: params.toString()
        });
        const data = await res.json();
        if (data.csrf_hash) {
            this.csrfHash = data.csrf_hash;
        }
        return { ok: res.ok && data.success !== false, data };
    },

    formatRupiah(n) {
        return 'Rp ' + Number(n || 0).toLocaleString('id-ID');
    }
};
</script>
