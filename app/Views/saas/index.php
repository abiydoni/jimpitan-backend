<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    /* ===== SAAS PAGE - PREMIUM DESIGN ===== */
    .saas-wrap {
        width: 100%;
    }

    /* Hero Header - Compact */
    .page-hero {
        background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #a855f7 100%);
        border-radius: 0.75rem;
        padding: 1rem 1.25rem;
        margin-bottom: 1rem;
        color: white;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
    }
    .page-hero::before {
        content: '';
        position: absolute;
        top: -60px; right: -60px;
        width: 250px; height: 250px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }
    .page-hero::after {
        content: '';
        position: absolute;
        bottom: -80px; right: 80px;
        width: 180px; height: 180px;
        background: rgba(255,255,255,0.05);
        border-radius: 50%;
    }
    .hero-text h1 {
        margin: 0 0 0.2rem 0;
        font-size: 1.25rem;
        font-weight: 700;
        letter-spacing: -0.01em;
    }
    .hero-text p {
        margin: 0;
        opacity: 0.9;
        font-size: 0.78rem;
    }
    .hero-stats {
        display: flex;
        gap: 0.75rem;
        z-index: 1;
    }
    .hero-stat {
        text-align: center;
        background: rgba(255,255,255,0.12);
        border-radius: 0.5rem;
        padding: 0.5rem 0.85rem;
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.2);
        min-width: 70px;
    }
    .hero-stat-num {
        font-size: 1.25rem;
        font-weight: 700;
        line-height: 1;
        display: block;
    }
    .hero-stat-label {
        font-size: 0.65rem;
        opacity: 0.8;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        margin-top: 0.15rem;
        display: block;
    }

    /* Tabs - Compact */
    .tabs-nav {
        display: flex;
        gap: 0.25rem;
        background: white;
        border-radius: 0.65rem;
        padding: 0.25rem;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.04);
        border: 1px solid #e5e7eb;
    }
    .tab-btn {
        flex: 1 1 0%;
        padding: 0.45rem 0.65rem;
        border: none;
        background: transparent;
        border-radius: 0.5rem;
        cursor: pointer;
        font-family: inherit;
        font-weight: 600;
        font-size: 0.8rem;
        color: #6b7280;
        transition: all 0.15s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.4rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .tab-btn:hover {
        color: #4f46e5;
        background: #f5f3ff;
    }
    .tab-btn.active {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        box-shadow: 0 2px 8px rgba(79,70,229,0.3);
    }
    .tab-badge {
        background: rgba(255,255,255,0.25);
        border-radius: 9999px;
        padding: 0.1rem 0.45rem;
        font-size: 0.7rem;
        font-weight: 700;
    }
    .tab-btn:not(.active) .tab-badge {
        background: #e5e7eb;
        color: #6b7280;
    }

    .tab-panel { display: none; animation: slideUp 0.25s ease; }
    .tab-panel.active { display: block; }
    @keyframes slideUp {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Action Bar */
    .action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }
    .action-bar-title {
        font-size: 1rem;
        font-weight: 600;
        color: #1f2937;
    }
    .action-bar-title small {
        color: #6b7280;
        font-weight: 400;
        margin-left: 0.5rem;
        font-size: 0.825rem;
    }

    /* Buttons */
    .btn-prim {
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        color: white;
        border: none;
        padding: 0.625rem 1.25rem;
        border-radius: 0.625rem;
        font-family: inherit;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.2s;
        box-shadow: 0 2px 8px rgba(79,70,229,0.3);
    }
    .btn-prim:hover { transform: translateY(-1px); box-shadow: 0 4px 14px rgba(79,70,229,0.4); }
    .btn-sec {
        background: white;
        color: #374151;
        border: 1.5px solid #e5e7eb;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-family: inherit;
        font-size: 0.875rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.2s;
    }
    .btn-sec:hover { background: #f9fafb; border-color: #d1d5db; }
    .btn-icon {
        padding: 0.4rem 0.6rem;
        border-radius: 0.5rem;
        border: 1.5px solid #e5e7eb;
        background: white;
        cursor: pointer;
        transition: all 0.2s;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .btn-icon:hover { background: #f1f5f9; }
    .btn-icon.edit { color: #f59e0b; border-color: #fde68a; background: #fffbeb; }
    .btn-icon.edit:hover { background: #fef3c7; }
    .btn-icon.del { color: #ef4444; border-color: #fecaca; background: #fff5f5; }
    .btn-icon.del:hover { background: #fee2e2; }
    .btn-icon.ok { color: #10b981; border-color: #a7f3d0; background: #f0fdf4; }
    .btn-icon.ok:hover { background: #dcfce7; }

    /* Plans Grid */
    .plans-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 1rem;
    }
    .plan-card {
        background: white;
        border-radius: 1rem;
        padding: 1.25rem;
        border: 1.5px solid #e5e7eb;
        position: relative;
        overflow: hidden;
        transition: all 0.25s;
    }
    .plan-card:hover {
        border-color: #a5b4fc;
        box-shadow: 0 8px 24px rgba(79,70,229,0.1);
        transform: translateY(-2px);
    }
    .plan-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, #4f46e5, #a855f7);
    }
    .plan-card-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 0.75rem;
        gap: 0.5rem;
    }
    .plan-name {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
        flex: 1;
        line-height: 1.3;
        word-break: break-word;
    }
    .plan-actions { display: flex; gap: 0.25rem; flex-shrink: 0; }
    .plan-price-box {
        margin: 0.5rem 0;
        display: flex;
        align-items: baseline;
        gap: 0.25rem;
        flex-wrap: wrap;
    }
    .plan-price-num {
        font-size: 1.25rem;
        font-weight: 800;
        color: #4f46e5;
        letter-spacing: -0.02em;
    }
    .plan-price-period {
        font-size: 0.7rem;
        color: #9ca3af;
        font-weight: 500;
    }
    .plan-features {
        list-style: none;
        padding: 0;
        margin: 1rem 0 0 0;
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }
    .plan-features li {
        display: flex;
        align-items: flex-start;
        gap: 0.4rem;
        font-size: 0.75rem;
        color: #374151;
        line-height: 1.4;
    }
    .plan-features li i {
        color: #10b981;
        font-size: 0.7rem;
        flex-shrink: 0;
        margin-top: 0.2rem;
    }
    .plan-footer {
        margin-top: 1rem;
        padding-top: 0.75rem;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 0.75rem;
        color: #9ca3af;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    /* Data Table */
    .data-card {
        background: white;
        border-radius: 1rem;
        border: 1px solid #e5e7eb;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.06);
    }
    .data-table {
        width: 100%;
        border-collapse: collapse;
    }
    .data-table th {
        background: #fafafa;
        padding: 4px 6px !important;
        text-align: left;
        font-size: 0.68rem !important;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6b7280;
        border-bottom: 1px solid #e5e7eb;
    }
    .data-table td {
        padding: 3px 6px !important;
        border-bottom: 1px solid #f3f4f6;
        font-size: 0.78rem !important;
        line-height: 1.25 !important;
        vertical-align: middle;
    }
    .data-table tr:last-child td { border-bottom: none; }
    .data-table tr:hover td { background: #fafafa; }
    .data-table tbody tr { transition: background 0.15s; }

    /* Badges */
    .status-badge {
        padding: 1px 5px !important;
        border-radius: 9999px;
        font-size: 0.65rem !important;
        font-weight: 700;
        letter-spacing: 0.02em;
        display: inline-flex;
        align-items: center;
        gap: 0.2rem;
        position: static;
        transform: none;
    }
    .badge-active    { background: #d1fae5; color: #065f46; }
    .badge-inactive  { background: #fee2e2; color: #991b1b; }
    .badge-pending   { background: #fef3c7; color: #92400e; }
    .badge-paid      { background: #d1fae5; color: #065f46; }
    .badge-core      { background: #ede9fe; color: #5b21b6; }

    /* Toggle (Switch) */
    .sw { position: relative; display: inline-block; width: 32px; height: 18px; }
    .sw input { opacity: 0; width: 0; height: 0; }
    .sw-slider {
        position: absolute; cursor: pointer;
        top: 0; left: 0; right: 0; bottom: 0;
        background: #d1d5db; border-radius: 34px;
        transition: 0.3s;
    }
    .sw-slider:before {
        content: ''; position: absolute;
        height: 14px; width: 14px;
        left: 2px; bottom: 2px;
        background: white; border-radius: 50%;
        transition: 0.3s;
        box-shadow: 0 1px 3px rgba(0,0,0,0.25);
    }
    .sw input:checked + .sw-slider { background: #4f46e5; }
    .sw input:checked + .sw-slider:before { transform: translateX(14px); }
    .sw.danger input:checked + .sw-slider { background: #ef4444; }
    .sw.warning input:checked + .sw-slider { background: #f59e0b; }
    .sw.success input:checked + .sw-slider { background: #10b981; }

    /* Selects in table */
    .inline-select {
        padding: 0.2rem 0.45rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.375rem;
        font-family: inherit;
        font-size: 0.75rem;
        background: white;
        color: #374151;
        cursor: pointer;
        transition: border-color 0.2s;
        max-width: 150px;
    }
    .inline-select:focus { outline: none; border-color: #4f46e5; }
    .inline-num {
        padding: 0.2rem 0.35rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.375rem;
        font-family: inherit;
        font-size: 0.75rem;
        width: 70px;
        text-align: center;
    }
    .inline-num:focus { outline: none; border-color: #4f46e5; }

    /* Empty / Loading */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
        color: #9ca3af;
    }
    .empty-state i { font-size: 3rem; margin-bottom: 1rem; opacity: 0.4; }
    .empty-state p { margin: 0; font-size: 0.95rem; }

    /* ===== MODAL ===== */
    .modal-backdrop {
        position: fixed; inset: 0;
        background: rgba(15,15,30,0.55);
        backdrop-filter: blur(6px);
        display: flex; align-items: center; justify-content: center;
        z-index: 9999;
        opacity: 0; pointer-events: none;
        transition: opacity 0.25s;
    }
    .modal-backdrop.open { opacity: 1; pointer-events: all; }
    .modal-box {
        background: white;
        border-radius: 1.25rem;
        width: 100%;
        max-width: 520px;
        max-height: 90vh;
        overflow-y: auto;
        box-shadow: 0 25px 60px rgba(0,0,0,0.2);
        transform: translateY(24px) scale(0.97);
        transition: transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
    }
    .modal-backdrop.open .modal-box { transform: translateY(0) scale(1); }
    .modal-head {
        padding: 1.5rem 1.75rem 1rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    .modal-head h3 {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 700;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }
    .modal-head h3 span.modal-icon {
        width: 36px; height: 36px;
        background: linear-gradient(135deg, #4f46e5, #7c3aed);
        border-radius: 0.625rem;
        display: flex; align-items: center; justify-content: center;
        color: white;
        font-size: 0.9rem;
    }
    .modal-close {
        width: 32px; height: 32px;
        border-radius: 50%;
        border: none;
        background: #f1f5f9;
        cursor: pointer;
        display: flex; align-items: center; justify-content: center;
        color: #6b7280;
        font-size: 0.9rem;
        transition: all 0.2s;
    }
    .modal-close:hover { background: #fee2e2; color: #ef4444; }
    .modal-body { padding: 1.5rem 1.75rem; }
    .modal-foot {
        padding: 1rem 1.75rem 1.5rem;
        display: flex;
        gap: 0.75rem;
        justify-content: flex-end;
        border-top: 1px solid #f1f5f9;
    }

    /* Form fields in modal */
    .field { margin-bottom: 1.25rem; }
    .field label {
        display: block;
        margin-bottom: 0.4rem;
        font-size: 0.8rem;
        font-weight: 600;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }
    .field label .req { color: #ef4444; }
    .field input, .field textarea, .field select {
        width: 100%;
        padding: 0.7rem 1rem;
        border: 1.5px solid #e5e7eb;
        border-radius: 0.625rem;
        font-family: inherit;
        font-size: 0.875rem;
        color: #1f2937;
        transition: border-color 0.2s, box-shadow 0.2s;
        box-sizing: border-box;
        background: white;
    }
    .field input:focus, .field textarea:focus, .field select:focus {
        outline: none;
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.12);
    }
    .field-row { display: flex; gap: 1rem; }
    .field-row .field { flex: 1; }
    .field-hint {
        font-size: 0.75rem;
        color: #9ca3af;
        margin-top: 0.3rem;
    }

    /* Config save feedback */
    .save-ok { color: #10b981; }

    @media (max-width: 768px) {
        .saas-wrap { padding: 1rem; }
        .page-hero { flex-direction: column; gap: 1.5rem; }
        .hero-stats { flex-wrap: wrap; }
        .plans-grid { grid-template-columns: 1fr; }
        .tabs-nav { flex-wrap: wrap; }
        .tab-btn { font-size: 0.8rem; padding: 0.6rem 0.5rem; }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="saas-wrap">

    <!-- Hero -->
    <div class="page-hero">
        <div class="hero-text">
            <h1><i class="fa-solid fa-crown" style="margin-right:0.5rem;"></i> SaaS &amp; Kendali APK</h1>
            <p>Kelola paket langganan, status desa, tagihan, dan konfigurasi fitur aplikasi secara real-time.</p>
        </div>
        <div class="hero-stats" id="hero-stats">
            <div class="hero-stat"><span class="hero-stat-num" id="stat-plans">—</span><span class="hero-stat-label">Paket</span></div>
            <div class="hero-stat"><span class="hero-stat-num" id="stat-active">—</span><span class="hero-stat-label">Aktif</span></div>
            <div class="hero-stat"><span class="hero-stat-num" id="stat-invoices">—</span><span class="hero-stat-label">Invoice</span></div>
        </div>
    </div>

    <!-- Tabs -->
    <div class="tabs-nav">
        <button class="tab-btn active" id="tab-btn-plans" onclick="switchTab('plans', this)">
            <i class="fa-solid fa-box-open"></i> Paket Langganan <span class="tab-badge" id="badge-plans">0</span>
        </button>
        <button class="tab-btn" id="tab-btn-subscriptions" onclick="switchTab('subscriptions', this)">
            <i class="fa-solid fa-city"></i> Langganan Desa <span class="tab-badge" id="badge-subs">0</span>
        </button>
        <button class="tab-btn" id="tab-btn-invoices" onclick="switchTab('invoices', this)">
            <i class="fa-solid fa-file-invoice-dollar"></i> Tagihan <span class="tab-badge" id="badge-inv">0</span>
        </button>
        <button class="tab-btn" id="tab-btn-apk_config" onclick="switchTab('apk_config', this)">
            <i class="fa-solid fa-mobile-screen-button"></i> Kendali APK
        </button>
        <button class="tab-btn" id="tab-btn-settings" onclick="switchTab('settings', this)">
            <i class="fa-solid fa-cogs"></i> Pengaturan SaaS
        </button>
    </div>

    <!-- TAB 1: Plans -->
    <div class="tab-panel active" id="panel-plans">
        <div class="action-bar">
            <div class="action-bar-title">Paket Langganan<small>Semua paket yang tersedia untuk desa</small></div>
            <button class="btn-prim" onclick="openPlanModal()"><i class="fa-solid fa-plus"></i> Tambah Paket</button>
        </div>
        <div class="plans-grid" id="plans-container">
            <div style="grid-column:1/-1;" class="empty-state"><i class="fa-solid fa-spinner fa-spin"></i><p>Memuat paket...</p></div>
        </div>
    </div>

    <!-- TAB 2: Subscriptions -->
    <div class="tab-panel" id="panel-subscriptions">
        <div class="action-bar">
            <div class="action-bar-title">Langganan Desa<small>Status berlangganan setiap desa</small></div>
            <button type="button" class="btn-sec" style="color:#dc2626; border-color:#fecaca; background:#fef2f2; display:inline-flex; align-items:center; gap:0.45rem;" onclick="openCleanupExpiredModal()">
                <i class="fa-solid fa-broom"></i> Bersihkan Desa Expired / Suspended
            </button>
        </div>
        <div class="data-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Desa</th>
                        <th>Paket Aktif</th>
                        <th>Status</th>
                        <th>Berlaku Sampai</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="subs-tbody"><tr><td colspan="5" style="text-align:center;padding:3rem;" class="empty-state"><i class="fa-solid fa-spinner fa-spin" style="font-size:1.5rem;"></i></td></tr></tbody>
            </table>
        </div>
    </div>

    <!-- TAB 3: Invoices -->
    <div class="tab-panel" id="panel-invoices">
        <div class="action-bar">
            <div class="action-bar-title">Tagihan (Invoices)<small>Riwayat dan status pembayaran</small></div>
        </div>
        <div class="data-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Desa</th>
                        <th>Jumlah</th>
                        <th>Periode</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="invoices-tbody"><tr><td colspan="5" style="text-align:center;padding:3rem;"><i class="fa-solid fa-spinner fa-spin" style="font-size:1.5rem;color:#9ca3af;"></i></td></tr></tbody>
            </table>
        </div>
    </div>

    <!-- TAB 4: APK Config -->
    <div class="tab-panel" id="panel-apk_config">
        <div class="action-bar">
            <div class="action-bar-title">Kendali APK<small>Aktifkan/matikan fitur per desa secara real-time</small></div>
        </div>
        <div class="data-card">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Desa</th>
                        <th style="text-align:center;">Fitur Chat</th>
                        <th style="text-align:center;">Maintenance</th>
                        <th style="text-align:center;">Panic Button</th>
                        <th style="text-align:center;">Maks. Warga</th>
                        <th style="text-align:center;">Simpan</th>
                    </tr>
                </thead>
                <tbody id="config-tbody"><tr><td colspan="6" style="text-align:center;padding:3rem;"><i class="fa-solid fa-spinner fa-spin" style="font-size:1.5rem;color:#9ca3af;"></i></td></tr></tbody>
            </table>
        </div>
    </div>
    <!-- TAB 5: Settings -->
    <div class="tab-panel" id="panel-settings">
        <div class="action-bar">
            <div class="action-bar-title">Pengaturan SaaS<small>Konfigurasi global untuk layanan SaaS</small></div>
        </div>
        <div class="data-card" style="padding: 2rem;">
            <div class="field">
                <label>Informasi Rekening Bank (Ditampilkan di Aplikasi)</label>
                <textarea id="setting_bank_account" rows="4" placeholder="Contoh: Bank BCA 12345678 a/n Jimpitan Digital" style="width:100%; border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.6rem;"></textarea>
                <div class="field-hint">Berikan instruksi transfer yang jelas untuk pengguna.</div>
            </div>
            <div class="field">
                <label>Persentase Pajak (PPN) %</label>
                <input type="number" id="setting_tax_percentage" placeholder="Contoh: 11" style="width:100%; border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.6rem;">
                <div class="field-hint">Besaran persentase pajak yang akan ditambahkan ke total tagihan desa.</div>
            </div>
            <button class="btn-prim" onclick="saveSaasSettings()"><i class="fa-solid fa-save"></i> Simpan Pengaturan</button>
        </div>
    </div>

</div>

<!-- ========== MODAL: Plan ========== -->
<div class="modal-backdrop" id="planModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3><span class="modal-icon"><i class="fa-solid fa-box-open"></i></span> <span id="planModalTitle">Tambah Paket</span></h3>
            <button class="modal-close" onclick="closePlanModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="plan_id">
            <div class="field">
                <label>Nama Paket <span class="req">*</span></label>
                <input type="text" id="plan_name" placeholder="Contoh: Starter, Pro, Enterprise">
            </div>
            <div class="field-row">
                <div class="field">
                    <label>Harga (Rp) <span class="req">*</span></label>
                    <input type="number" id="plan_price" placeholder="50000">
                </div>
                <div class="field">
                    <label>Durasi Paket <span class="req">*</span></label>
                    <select id="plan_duration_months" style="width:100%; border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.6rem;">
                        <option value="1">1 Bulan (Bulanan)</option>
                        <option value="3">3 Bulan (Triwulan)</option>
                        <option value="6">6 Bulan (Semester)</option>
                        <option value="12">1 Tahun (Tahunan)</option>
                        <option value="24">2 Tahun (VIP Special)</option>
                    </select>
                </div>
                <div class="field">
                    <label>Maks. Warga (KK)</label>
                    <input type="number" id="plan_max_users" placeholder="100">
                </div>
            </div>
            <div class="field">
                <label>Deskripsi Fitur</label>
                <textarea id="plan_description" rows="3" placeholder="Iuran RT, Laporan Keuangan, Chat Warga..."></textarea>
                <div class="field-hint">Pisahkan fitur dengan koma untuk tampilkan sebagai checklist.</div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn-sec" onclick="closePlanModal()">Batal</button>
            <button class="btn-prim" onclick="savePlan()"><i class="fa-solid fa-floppy-disk"></i> Simpan Paket</button>
        </div>
    </div>
</div>
<div class="modal-backdrop" id="subModal">
    <div class="modal-box">
        <div class="modal-head">
            <h3><span class="modal-icon"><i class="fa-solid fa-file-invoice"></i></span> Edit Langganan</h3>
            <button class="modal-close" onclick="closeSubModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <input type="hidden" id="sub_village_id">
            <div class="field">
                <label>Nama Desa</label>
                <input type="text" id="sub_village_name" readonly style="background-color: #f3f4f6; color: #6b7280;">
            </div>
            <div class="field">
                <label>Paket Langganan</label>
                <select id="sub_plan_id" class="inline-select" style="width:100%; border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.6rem;">
                </select>
            </div>
            <div class="field-row">
                <div class="field">
                    <label>Status</label>
                    <select id="sub_status" style="width:100%; border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.6rem;">
                        <option value="ACTIVE">Aktif (ACTIVE)</option>
                        <option value="SUSPENDED">Ditangguhkan (SUSPENDED)</option>
                        <option value="PENDING">Menunggu Pembayaran (PENDING)</option>
                    </select>
                </div>
                <div class="field">
                    <label>Tanggal Berakhir (Expired)</label>
                    <input type="datetime-local" id="sub_end_date" style="width:100%; border:1px solid #e5e7eb; border-radius:0.5rem; padding:0.6rem;">
                    <div style="margin-top:0.5rem; display:flex; gap:0.25rem; flex-wrap:wrap;">
                        <button type="button" class="btn-sec" style="padding:0.2rem 0.5rem; font-size:0.7rem; color:#4f46e5; border-color:#e0e7ff; background:#e0e7ff;" onclick="addFreeDuration(1, 'month')">+1 Bulan</button>
                        <button type="button" class="btn-sec" style="padding:0.2rem 0.5rem; font-size:0.7rem; color:#4f46e5; border-color:#e0e7ff; background:#e0e7ff;" onclick="addFreeDuration(1, 'year')">+1 Tahun</button>
                        <button type="button" class="btn-prim" style="padding:0.2rem 0.5rem; font-size:0.7rem;" onclick="addFreeDuration(99, 'year')">Gratis Selamanya</button>
                    </div>
                    <div class="field-hint" style="margin-top:0.25rem;">Gunakan tombol di atas untuk memberikan akses gratis ke desa.</div>
                </div>
            </div>
        </div>
        <div class="modal-foot">
            <button class="btn-sec" onclick="closeSubModal()">Batal</button>
            <button class="btn-prim" onclick="saveSub()"><i class="fa-solid fa-floppy-disk"></i> Simpan Perubahan</button>
        </div>
    </div>
</div>

<!-- MODAL: Pembersihan Desa Expired / Suspended -->
<div class="modal-backdrop" id="cleanupExpiredModal">
    <div class="modal-box" style="max-width: 720px; width: 95%;">
        <div class="modal-head">
            <h3>
                <span class="modal-icon" style="background:#fee2e2; color:#dc2626;">
                    <i class="fa-solid fa-broom"></i>
                </span>
                Bersihkan Desa Expired / Suspended
            </h3>
            <button class="modal-close" onclick="closeCleanupExpiredModal()"><i class="fa-solid fa-xmark"></i></button>
        </div>
        <div class="modal-body">
            <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:0.65rem; padding:0.85rem 1rem; margin-bottom:1rem; font-size:0.82rem; color:#991b1b; line-height:1.45;">
                <strong><i class="fa-solid fa-triangle-exclamation"></i> Perhatian (Hapus Permanen):</strong><br>
                Desa yang dicentang akan dihapus permanen beserta seluruh data di <strong>semua tabel terkait</strong>
                (<em>users, roles, chat_messages, group_read_states, jimpitan_history, dues_journals, tariffs, exemptions, schedules, inventory, slides, menus, invoices, village_subscriptions, wa_blast_history, activity_logs</em>).
                Setelah dibersihkan, email / NIK / No KK warga dapat digunakan kembali untuk mendaftar.
            </div>
            <div id="cleanup-expired-list" style="max-height: 320px; overflow-y: auto;">
                <div style="text-align:center; padding:2rem; color:#64748b;">
                    <i class="fa-solid fa-spinner fa-spin" style="font-size:1.5rem;"></i>
                    <p style="margin-top:0.5rem;">Memindai desa berstatus Expired / Suspended...</p>
                </div>
            </div>
        </div>
        <div class="modal-foot" style="justify-content: space-between; align-items: center;">
            <span id="cleanup-selected-info" style="font-size:0.8rem; color:#64748b; font-weight:600;">0 desa dipilih</span>
            <div style="display:flex; gap:0.5rem;">
                <button class="btn-sec" onclick="closeCleanupExpiredModal()">Tutup</button>
                <button id="btn-execute-cleanup" class="btn-prim" style="background:#dc2626; border-color:#dc2626;" onclick="executeCleanupExpired()" disabled>
                    <i class="fa-solid fa-trash-can"></i> Hapus Permanen
                </button>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let plansData = [];
    let villagesData = [];
    let subsData = [];
    let invoicesData = [];

    document.addEventListener('DOMContentLoaded', () => {
        loadPlans();
        loadSettings();
    });

    // ===== TAB SWITCHER =====
    function switchTab(tabId, btn) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
        btn.classList.add('active');
        document.getElementById('panel-' + tabId).classList.add('active');

        if (tabId === 'plans')       loadPlans();
        if (tabId === 'subscriptions') loadSubscriptions();
        if (tabId === 'invoices')    loadInvoices();
        if (tabId === 'apk_config')  loadApkConfig();
    }

    // ===== TAB 1: PLANS =====
    async function loadPlans() {
        try {
            const res = await fetch(`${API_URL}/saas/plans`, {
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            if (r.success) {
                plansData = r.data;
                document.getElementById('badge-plans').textContent = plansData.length;
                document.getElementById('stat-plans').textContent = plansData.length;
                renderPlans();
            }
        } catch(e) { console.error(e); }
    }

    function getDurationBadge(months) {
        const m = parseInt(months) || 1;
        if (m >= 24) return `<span class="status-badge" style="background:#ffe4e6;color:#e11d48;font-weight:700;"><i class="fa-solid fa-crown"></i> 2 Tahun (24 Bln)</span>`;
        if (m >= 12) return `<span class="status-badge" style="background:#f3e8ff;color:#7c3aed;font-weight:700;"><i class="fa-solid fa-trophy"></i> 1 Tahun (12 Bln)</span>`;
        if (m >= 6) return `<span class="status-badge" style="background:#fef3c7;color:#d97706;font-weight:700;"><i class="fa-solid fa-bolt"></i> 6 Bulan</span>`;
        if (m >= 3) return `<span class="status-badge" style="background:#ccfbf1;color:#0d9488;font-weight:700;"><i class="fa-solid fa-tag"></i> 3 Bulan</span>`;
        return `<span class="status-badge" style="background:#e0e7ff;color:#4f46e5;font-weight:700;"><i class="fa-solid fa-calendar"></i> 1 Bulan</span>`;
    }
    function getDurationText(months) {
        const m = parseInt(months) || 1;
        if (m >= 24) return '/ 2 tahun';
        if (m >= 12) return '/ 1 tahun';
        if (m >= 6) return '/ 6 bulan';
        if (m >= 3) return '/ 3 bulan';
        return '/ bulan';
    }

    function renderPlans() {
        const c = document.getElementById('plans-container');
        if (!plansData.length) {
            c.innerHTML = `<div style="grid-column:1/-1;" class="empty-state"><i class="fa-solid fa-box-open"></i><p>Belum ada paket. Klik "+ Tambah Paket" untuk mulai.</p></div>`;
            return;
        }
        c.innerHTML = plansData.map(p => {
            const price = parseInt(p.basePrice || p.price || 0).toLocaleString('id-ID');
            const durBadge = getDurationBadge(p.durationMonths);
            const durText = getDurationText(p.durationMonths);
            const feats = typeof p.features === 'object' && p.features
                ? (Array.isArray(p.features) 
                    ? p.features.map(v => `<li><i class="fa-solid fa-circle-check"></i> ${v}</li>`).join('') 
                    : Object.entries(p.features).map(([k,v]) => `<li><i class="fa-solid fa-circle-check"></i> ${k}: ${v}</li>`).join(''))
                : (p.features ? String(p.features).split(',').map(f=>`<li><i class="fa-solid fa-circle-check"></i> ${f.trim()}</li>`).join('') : '');
            const maxKk = p.maxKk || p.maxUsers || '-';
            return `
                <div class="plan-card">
                    <div class="plan-card-header">
                        <h3 class="plan-name">${p.name}</h3>
                        <div class="plan-actions">
                            <button class="btn-icon edit" onclick="openPlanModal(${plansData.indexOf(p)})" title="Edit"><i class="fa-solid fa-pen"></i></button>
                            <button class="btn-icon del" onclick="deletePlan('${p.id}')" title="Hapus"><i class="fa-solid fa-trash"></i></button>
                        </div>
                    </div>
                    <div class="plan-price-box">
                        <span class="plan-price-num">Rp ${price}</span>
                        <span class="plan-price-period">${durText}</span>
                    </div>
                    <ul class="plan-features">
                        <li><i class="fa-solid fa-circle-check"></i> Maks ${maxKk} KK/Warga</li>
                        ${feats}
                    </ul>
                    <div class="plan-footer">
                        <span>ID: <code>${p.id}</code></span>
                        <div>${durBadge}</div>
                    </div>
                </div>`;
        }).join('');
    }

    function openPlanModal(planIdxOrNull = null) {
        const modal = document.getElementById('planModal');
        if (planIdxOrNull !== null && planIdxOrNull !== '') {
            // planIdxOrNull is now the array index (number), avoids ID type mismatch
            const p = (typeof planIdxOrNull === 'number') ? plansData[planIdxOrNull] : plansData.find(x => String(x.id) === String(planIdxOrNull));
            if (!p) { showAlert('Error', 'Data paket tidak ditemukan. Coba refresh halaman.', 'error'); return; }
            document.getElementById('planModalTitle').textContent = 'Edit Paket';
            document.getElementById('plan_id').value = p.id;
            document.getElementById('plan_name').value = p.name || '';
            document.getElementById('plan_price').value = p.basePrice || p.price || '';
            // features could be object or string array
            let descVal = '';
            if (typeof p.features === 'object' && p.features) {
                descVal = Array.isArray(p.features) ? p.features.join(', ') : Object.entries(p.features).map(([k,v])=>`${k}: ${v}`).join(', ');
            } else if (p.features) {
                descVal = String(p.features);
            }
            document.getElementById('plan_description').value = descVal;
            document.getElementById('plan_max_users').value = p.maxKk || p.maxUsers || '';
            document.getElementById('plan_duration_months').value = p.durationMonths || 1;
        } else {
            document.getElementById('planModalTitle').textContent = 'Tambah Paket Baru';
            document.getElementById('plan_id').value = '';
            document.getElementById('plan_name').value = '';
            document.getElementById('plan_price').value = '';
            document.getElementById('plan_description').value = '';
            document.getElementById('plan_max_users').value = '';
            document.getElementById('plan_duration_months').value = '1';
        }
        modal.classList.add('open');
    }
    function closePlanModal() { document.getElementById('planModal').classList.remove('open'); }

    document.getElementById('planModal').addEventListener('click', e => { if (e.target === e.currentTarget) closePlanModal(); });

    async function savePlan() {
        const id = document.getElementById('plan_id').value;
        const durMonths = parseInt(document.getElementById('plan_duration_months').value) || 1;
        const durUnit = durMonths >= 12 ? 'YEARLY' : 'MONTHLY';
        const descRaw = document.getElementById('plan_description').value.trim();
        const featuresArr = descRaw ? descRaw.split(',').map(f => f.trim()).filter(f => f !== '') : [];
        const payload = {
            name: document.getElementById('plan_name').value.trim(),
            price: parseFloat(document.getElementById('plan_price').value) || 0,
            basePrice: parseFloat(document.getElementById('plan_price').value) || 0,
            features: featuresArr,
            maxUsers: parseInt(document.getElementById('plan_max_users').value) || 0,
            maxKk: parseInt(document.getElementById('plan_max_users').value) || 0,
            durationMonths: durMonths,
            durationUnit: durUnit
        };
        if (!payload.name) { showAlert('Peringatan', 'Nama paket tidak boleh kosong.', 'warning'); return; }

        const url = id ? `${API_URL}/saas/plans/${id}` : `${API_URL}/saas/plans`;
        try {
            const res = await fetch(url, {
                method: id ? 'PUT' : 'POST',
                headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${getFirebaseToken()}` },
                body: JSON.stringify(payload)
            });
            const r = await res.json();
            if (r.success) { closePlanModal(); loadPlans(); showToast('Berhasil', 'Paket berhasil disimpan.'); }
            else showAlert('Gagal', r.message, 'error');
        } catch(e) { showAlert('Kesalahan', 'Kesalahan jaringan.', 'error'); }
    }

    async function deletePlan(id) {
        const result = await Swal.fire({
            title: 'Hapus Paket?',
            text: 'Desa yang sudah berlangganan tidak akan terpengaruh.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        });
        if (!result.isConfirmed) return;

        try {
            const res = await fetch(`${API_URL}/saas/plans/${id}`, {
                method: 'DELETE',
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            if (r.success) { loadPlans(); showToast('Dihapus', 'Paket berhasil dihapus.'); }
            else showAlert('Gagal', 'Gagal menghapus: ' + r.message, 'error');
        } catch(e) { showAlert('Kesalahan', 'Kesalahan jaringan.', 'error'); }
    }

    // ===== TAB 2: SUBSCRIPTIONS =====
    async function loadVillagesData() {
        try {
            const res = await fetch(`${API_URL}/superadmin/villages`, {
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            if (r.success) { villagesData = r.data; return r.data; }
            return [];
        } catch(e) { return []; }
    }

    async function loadSubscriptions() {
        if (!plansData.length) await loadPlans();
        const villages = await loadVillagesData();
        const tbody = document.getElementById('subs-tbody');
        let activeCount = 0;
        document.getElementById('badge-subs').textContent = villages.length;

        if (!villages.length) {
            tbody.innerHTML = `<tr><td colspan="5"><div class="empty-state"><i class="fa-solid fa-city"></i><p>Tidak ada data desa.</p></div></td></tr>`;
            return;
        }

        let planOpts = `<option value="">-- Pilih Paket --</option>` + plansData.map(p => {
            const durText = p.durationMonths && p.durationMonths >= 12 ? `${p.durationMonths/12} Thn` : `${p.durationMonths||1} Bln`;
            return `<option value="${p.id}">${p.name} (${durText}) — Rp ${parseInt(p.basePrice||p.price||0).toLocaleString('id-ID')}</option>`;
        }).join('');

        tbody.innerHTML = villages.map(v => {
            const sub = v.subscriptions && v.subscriptions.length > 0 ? v.subscriptions[0] : null;
            let badge = `<span class="status-badge badge-inactive"><i class="fa-solid fa-circle" style="font-size:0.5rem;"></i> Tidak Aktif</span>`;
            let planName = '<em style="color:#9ca3af;">—</em>';
            let expiry = '—';
            if (sub) {
                const isExpired = sub.endDate && new Date(sub.endDate) < new Date();
                if (sub.status === 'ACTIVE') {
                    if (isExpired) {
                        badge = `<span class="status-badge" style="background:#fee2e2;color:#ef4444;"><i class="fa-solid fa-circle-exclamation" style="font-size:0.5rem;"></i> Expired</span>`;
                    } else {
                        badge = `<span class="status-badge badge-active"><i class="fa-solid fa-circle" style="font-size:0.5rem;"></i> Aktif</span>`; activeCount++;
                    }
                }
                else if (sub.status === 'PENDING') badge = `<span class="status-badge badge-pending"><i class="fa-solid fa-clock" style="font-size:0.5rem;"></i> Pending</span>`;
                else if (sub.status === 'SUSPENDED') badge = `<span class="status-badge" style="background:#fee2e2;color:#ef4444;"><i class="fa-solid fa-ban" style="font-size:0.5rem;"></i> Suspended</span>`;
                
                if (sub.plan) {
                    const durText = sub.plan.durationMonths && sub.plan.durationMonths >= 12 ? `${sub.plan.durationMonths/12} Thn` : `${sub.plan.durationMonths||1} Bln`;
                    planName = `<strong>${sub.plan.name}</strong> <small style="color:#6b7280;font-weight:600;">(${durText})</small>`;
                }
                if (sub.endDate) expiry = new Date(sub.endDate).toLocaleDateString('id-ID', { day:'numeric', month:'short', year:'numeric' });
            }
            const subDataStr = sub ? encodeURIComponent(JSON.stringify(sub)) : '';
            return `<tr>
                <td><strong>${v.name}</strong><br><small style="color:#9ca3af;font-family:monospace;">${v.id}</small></td>
                <td>${planName}</td>
                <td>${badge}</td>
                <td style="font-size:0.8rem;">${expiry}</td>
                <td>
                    <button class="btn-icon edit" onclick="openSubModal('${v.id}', '${v.name.replace(/'/g, "\\'")}', '${subDataStr}')" title="Edit Langganan"><i class="fa-solid fa-pen"></i> Edit</button>
                </td>
            </tr>`;
        }).join('');

        // Pre-select existing plan
        villages.forEach(v => {
            const sub = v.subscriptions && v.subscriptions.length > 0 ? v.subscriptions[0] : null;
            if (sub && sub.planId) {
                const el = document.getElementById(`sel_${v.id}`);
                if (el) el.value = sub.planId;
            }
        });

        document.getElementById('stat-active').textContent = activeCount;
    }

    function openSubModal(villageId, villageName, subDataStr) {
        document.getElementById('sub_village_id').value = villageId;
        document.getElementById('sub_village_name').value = villageName;
        
        // Populate Plan dropdown
        const selPlan = document.getElementById('sub_plan_id');
        selPlan.innerHTML = `<option value="">-- Pilih Paket --</option>` + plansData.map(p => `<option value="${p.id}">${p.name}</option>`).join('');
        
        const sub = subDataStr ? JSON.parse(decodeURIComponent(subDataStr)) : null;
        
        if (sub) {
            document.getElementById('sub_plan_id').value = sub.planId || '';
            document.getElementById('sub_status').value = sub.status || 'ACTIVE';
            
            if (sub.endDate) {
                const d = new Date(sub.endDate);
                const tzOffset = d.getTimezoneOffset() * 60000;
                const localISOTime = (new Date(d - tzOffset)).toISOString().slice(0, 16);
                document.getElementById('sub_end_date').value = localISOTime;
            } else {
                document.getElementById('sub_end_date').value = '';
            }
        } else {
            document.getElementById('sub_plan_id').value = '';
            document.getElementById('sub_status').value = 'ACTIVE';
            
            // Default +14 days
            const d = new Date();
            d.setDate(d.getDate() + 14);
            const tzOffset = d.getTimezoneOffset() * 60000;
            const localISOTime = (new Date(d - tzOffset)).toISOString().slice(0, 16);
            document.getElementById('sub_end_date').value = localISOTime;
        }
        
        document.getElementById('subModal').classList.add('open');
    }

    function closeSubModal() { document.getElementById('subModal').classList.remove('open'); }
    document.getElementById('subModal').addEventListener('click', e => { if (e.target === e.currentTarget) closeSubModal(); });

    function addFreeDuration(amount, unit) {
        let currentDate = document.getElementById('sub_end_date').value;
        let d = currentDate ? new Date(currentDate) : new Date();
        
        // Pastikan paket otomatis jadi aktif
        document.getElementById('sub_status').value = 'ACTIVE';
        
        if (unit === 'month') {
            d.setMonth(d.getMonth() + amount);
        } else if (unit === 'year') {
            if (amount === 99) {
                d.setFullYear(2099); // "Selamanya" (sampai tahun 2099)
                d.setMonth(11);
                d.setDate(31);
            } else {
                d.setFullYear(d.getFullYear() + amount);
            }
        }
        
        const tzOffset = d.getTimezoneOffset() * 60000;
        const localISOTime = (new Date(d - tzOffset)).toISOString().slice(0, 16);
        document.getElementById('sub_end_date').value = localISOTime;
    }

    async function saveSub() {
        const villageId = document.getElementById('sub_village_id').value;
        const payload = {
            planId: parseInt(document.getElementById('sub_plan_id').value) || null,
            status: document.getElementById('sub_status').value,
            endDate: document.getElementById('sub_end_date').value
        };
        
        if (!payload.planId) { showAlert('Peringatan', 'Pilih paket terlebih dahulu!', 'warning'); return; }
        
        if (payload.endDate) {
            payload.endDate = new Date(payload.endDate).toISOString();
        }

        try {
            const res = await fetch(`${API_URL}/saas/subscriptions/${villageId}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${getFirebaseToken()}` },
                body: JSON.stringify(payload)
            });
            const r = await res.json();
            
            if (r.success) { 
                showToast('Berhasil', `Langganan diperbarui.`); 
                closeSubModal(); 
                loadSubscriptions(); 
            } else {
                showAlert('Gagal', r.message, 'error');
            }
        } catch(e) { showAlert('Kesalahan', 'Kesalahan jaringan.', 'error'); }
    }

    // ===== PEMBERSIHAN DESA EXPIRED / SUSPENDED =====
    let cleanupCandidatesData = [];

    function closeCleanupExpiredModal() {
        document.getElementById('cleanupExpiredModal').classList.remove('open');
    }

    function updateCleanupSelectedInfo() {
        const checked = document.querySelectorAll('.cleanup-village-cb:checked');
        const count = checked.length;
        const info = document.getElementById('cleanup-selected-info');
        const btn = document.getElementById('btn-execute-cleanup');
        if (info) info.textContent = `${count} desa dipilih untuk dihapus permanen`;
        if (btn) {
            btn.disabled = count === 0;
            btn.innerHTML = `<i class="fa-solid fa-trash-can"></i> Hapus Permanen (${count} Desa)`;
        }
    }

    function toggleAllCleanupCheckboxes(masterCb) {
        document.querySelectorAll('.cleanup-village-cb:not(:disabled)').forEach(cb => {
            cb.checked = masterCb.checked;
        });
        updateCleanupSelectedInfo();
    }

    async function openCleanupExpiredModal() {
        const modal = document.getElementById('cleanupExpiredModal');
        const container = document.getElementById('cleanup-expired-list');
        modal.classList.add('open');
        container.innerHTML = `<div style="text-align:center; padding:2rem; color:#64748b;"><i class="fa-solid fa-spinner fa-spin" style="font-size:1.5rem;"></i><p style="margin-top:0.5rem;">Memindai desa berstatus Expired / Suspended...</p></div>`;
        updateCleanupSelectedInfo();

        try {
            const res = await fetch(`${API_URL}/saas/cleanup-expired/preview`, {
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            if (!r.success) {
                container.innerHTML = `<div style="text-align:center; padding:2rem; color:#dc2626;">Gagal memuat data: ${r.message || 'Unknown error'}</div>`;
                return;
            }

            cleanupCandidatesData = r.data || [];
            if (cleanupCandidatesData.length === 0) {
                container.innerHTML = `<div style="text-align:center; padding:2rem; color:#16a34a;"><i class="fa-solid fa-circle-check" style="font-size:2rem; margin-bottom:0.5rem;"></i><p style="font-weight:600;">Tidak ada desa berstatus Expired / Suspended.</p><p style="font-size:0.8rem; color:#64748b;">Semua desa yang terdaftar saat ini masih aktif.</p></div>`;
                updateCleanupSelectedInfo();
                return;
            }

            const rowsHtml = cleanupCandidatesData.map(item => {
                const statusBadge = item.reason === 'SUSPENDED'
                    ? `<span class="status-badge" style="background:#fee2e2;color:#dc2626;">SUSPENDED</span>`
                    : (item.reason === 'CANCELED'
                        ? `<span class="status-badge" style="background:#f3f4f6;color:#4b5563;">CANCELED</span>`
                        : `<span class="status-badge" style="background:#ffedd5;color:#c2410c;">EXPIRED (${item.expiredDays} hr)</span>`);
                const endStr = item.endDate ? new Date(item.endDate).toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' }) : '-';
                const protectedTag = item.isProtected
                    ? `<span style="display:inline-block; margin-left:6px; padding:1px 6px; font-size:0.68rem; border-radius:999px; background:#e0e7ff; color:#3730a3; font-weight:700;">Desa Utama (Dilindungi)</span>`
                    : '';

                return `
                    <tr>
                        <td style="text-align:center; width:36px;">
                            <input type="checkbox" class="cleanup-village-cb" value="${item.villageId}" ${item.isProtected ? 'disabled' : 'checked'} onchange="updateCleanupSelectedInfo()">
                        </td>
                        <td>
                            <div style="font-weight:700; color:#1e293b;">${item.name}${protectedTag}</div>
                            <div style="font-size:0.75rem; color:#64748b;">Kode: ${item.uniqueCode} &bull; ID: ${item.villageId}</div>
                        </td>
                        <td>${statusBadge}<div style="font-size:0.72rem; color:#64748b; margin-top:2px;">Exp: ${endStr}</div></td>
                        <td style="font-size:0.8rem; color:#334155;">
                            <div><i class="fa-solid fa-users" style="color:#64748b; width:16px;"></i> ${item.userCount} warga</div>
                            <div><i class="fa-solid fa-coins" style="color:#64748b; width:16px;"></i> ${item.jimpitanCount} jimpitan</div>
                        </td>
                    </tr>
                `;
            }).join('');

            container.innerHTML = `
                <table class="data-table" style="font-size:0.82rem;">
                    <thead>
                        <tr>
                            <th style="text-align:center; width:36px;">
                                <input type="checkbox" checked onchange="toggleAllCleanupCheckboxes(this)" title="Pilih Semua">
                            </th>
                            <th>Desa</th>
                            <th>Status</th>
                            <th>Data Terkait</th>
                        </tr>
                    </thead>
                    <tbody>${rowsHtml}</tbody>
                </table>
            `;
            updateCleanupSelectedInfo();
        } catch (e) {
            container.innerHTML = `<div style="text-align:center; padding:2rem; color:#dc2626;">Kesalahan jaringan saat memindai desa.</div>`;
        }
    }

    async function executeCleanupExpired() {
        const selectedIds = Array.from(document.querySelectorAll('.cleanup-village-cb:checked')).map(cb => cb.value);
        if (selectedIds.length === 0) return;

        const confirmRes = await Swal.fire({
            title: `Hapus Permanen ${selectedIds.length} Desa?`,
            html: `Seluruh data dari <strong>${selectedIds.length} desa</strong> terpilih di semua tabel terkait (warga, chat, jimpitan, iuran, tagihan, dll.) akan <strong>dihapus permanen</strong> dan tidak dapat dikembalikan!`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus Semua Permanen',
            cancelButtonText: 'Batal'
        });

        if (!confirmRes.isConfirmed) return;

        const btn = document.getElementById('btn-execute-cleanup');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Membersihkan...';

        try {
            const res = await fetch(`${API_URL}/saas/cleanup-expired/execute`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${getFirebaseToken()}`
                },
                body: JSON.stringify({ villageIds: selectedIds })
            });
            const r = await res.json();
            if (r.success) {
                closeCleanupExpiredModal();
                showToast('Pembersihan Selesai', r.message || 'Desa berhasil dibersihkan.');
                loadSubscriptions();
                loadInvoices();
            } else {
                showAlert('Gagal', r.message || 'Gagal membersihkan data desa.', 'error');
                updateCleanupSelectedInfo();
            }
        } catch (e) {
            showAlert('Kesalahan', 'Kesalahan jaringan saat membersihkan desa.', 'error');
            updateCleanupSelectedInfo();
        }
    }

    // ===== TAB 3: INVOICES =====
    async function loadInvoices() {
        try {
            const res = await fetch(`${API_URL}/saas/invoices`, {
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            const tbody = document.getElementById('invoices-tbody');
            if (r.success && r.data.length) {
                invoicesData = r.data;
                document.getElementById('badge-inv').textContent = r.data.length;
                document.getElementById('stat-invoices').textContent = r.data.filter(i=>i.status==='PENDING_VERIFICATION').length + ' verif';
                tbody.innerHTML = r.data.map(inv => {
                    let badge = '';
                    if (inv.status === 'PAID') badge = `<span class="status-badge badge-paid"><i class="fa-solid fa-circle-check"></i> LUNAS</span>`;
                    else if (inv.status === 'PENDING_VERIFICATION') badge = `<span class="status-badge badge-pending"><i class="fa-solid fa-clock"></i> VERIFIKASI</span>`;
                    else if (inv.status === 'UNPAID') badge = `<span class="status-badge" style="background:#fee2e2;color:#ef4444;"><i class="fa-solid fa-times"></i> BELUM BAYAR</span>`;
                    else badge = `<span class="status-badge badge-inactive">EXPIRED</span>`;
                    
                    const vName = inv.village ? inv.village.name : '—';
                    const amount = parseInt(inv.totalAmount || 0).toLocaleString('id-ID');
                    const dateObj = new Date(inv.createdAt);
                    const period = `${dateObj.getDate()}/${dateObj.getMonth()+1}/${dateObj.getFullYear()}`;
                    const durText = inv.durationMonths && inv.durationMonths >= 12 ? `${inv.durationMonths/12} Thn` : `${inv.durationMonths||1} Bln`;
                    const planBadge = inv.planName ? `<br><span class="status-badge" style="background:#f3f4f6;color:#4b5563;font-size:0.7rem;margin-top:4px;">${inv.planName} (${durText})</span>` : '';
                    
                    let actionBtn = '';
                    if (inv.status === 'PENDING_VERIFICATION') {
                        actionBtn = `<button class="btn-icon edit" onclick="viewInvoiceDetail('${inv.id}')" title="Verifikasi & Cek Bukti"><i class="fa-solid fa-eye"></i> Cek Bukti</button>`;
                    } else {
                        actionBtn = `<button class="btn-icon" style="color:#4f46e5; border-color:#c7d2fe; background:#eef2ff;" onclick="viewInvoiceDetail('${inv.id}')" title="Lihat Detail & Bukti"><i class="fa-solid fa-file-invoice"></i> Detail &amp; Bukti</button>`;
                    }

                    const resendBtn = `<button class="btn-icon ok" onclick="resendInvoiceNotification('${inv.id}')" title="Kirim Ulang Notifikasi Chat ke Admin & User"><i class="fa-solid fa-bell"></i> Kirim Notif</button>`;
                    const deleteBtn = `<button class="btn-icon del" onclick="deleteInvoiceItem('${inv.id}')" title="Hapus Tagihan"><i class="fa-solid fa-trash"></i></button>`;
                    
                    return `<tr>
                        <td><strong>${vName}</strong>${planBadge}</td>
                        <td style="font-weight:700;color:#4f46e5;">Rp ${amount}</td>
                        <td style="font-size:0.825rem;">${period}</td>
                        <td>${badge}</td>
                        <td style="display:flex; gap:0.4rem; flex-wrap:wrap;">${actionBtn} ${resendBtn} ${deleteBtn}</td>
                    </tr>`;
                }).join('');
            } else {
                tbody.innerHTML = `<tr><td colspan="5"><div class="empty-state"><i class="fa-solid fa-file-invoice"></i><p>Tidak ada tagihan ditemukan.</p></div></td></tr>`;
            }
        } catch(e) { console.error(e); }
    }

    function escapeInvoiceHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[s]));
    }

    function normalizeProofSrc(rawProof) {
        if (!rawProof) return '';
        let proof = String(rawProof).trim();
        if (!proof) return '';
        if (!proof.startsWith('http') && !proof.startsWith('data:image')) {
            proof = 'data:image/jpeg;base64,' + proof;
        }
        return proof;
    }

    function formatInvoiceDateTime(dateVal) {
        if (!dateVal) return '—';
        const d = new Date(dateVal);
        if (isNaN(d.getTime())) return '—';
        return d.toLocaleString('id-ID', {
            day: '2-digit', month: 'short', year: 'numeric',
            hour: '2-digit', minute: '2-digit'
        });
    }

    function viewInvoiceDetail(id) {
        const inv = invoicesData.find(x => String(x.id) === String(id));
        if (!inv) {
            showAlert('Error', 'Data tagihan tidak ditemukan. Coba muat ulang halaman.', 'error');
            return;
        }

        let statusBadge = `<span class="status-badge badge-inactive">EXPIRED</span>`;
        if (inv.status === 'PAID') statusBadge = `<span class="status-badge badge-paid"><i class="fa-solid fa-circle-check"></i> LUNAS</span>`;
        else if (inv.status === 'PENDING_VERIFICATION') statusBadge = `<span class="status-badge badge-pending"><i class="fa-solid fa-clock"></i> MENUNGGU VERIFIKASI</span>`;
        else if (inv.status === 'UNPAID') statusBadge = `<span class="status-badge" style="background:#fee2e2;color:#ef4444;"><i class="fa-solid fa-times"></i> BELUM BAYAR</span>`;

        const vName = escapeInvoiceHtml(inv.village ? inv.village.name : (inv.villageId || '—'));
        const durText = inv.durationMonths && inv.durationMonths >= 12 ? `${inv.durationMonths / 12} Tahun` : `${inv.durationMonths || 1} Bulan`;
        const planLabel = escapeInvoiceHtml(inv.planName ? `${inv.planName} (${durText})` : durText);
        const baseAmt = parseInt(inv.baseAmount || 0).toLocaleString('id-ID');
        const kkAmt = parseInt(inv.kkAmount || 0).toLocaleString('id-ID');
        const taxAmt = parseInt(inv.taxAmount || 0).toLocaleString('id-ID');
        const taxPct = inv.taxPercentage != null ? parseFloat(inv.taxPercentage) : 0;
        const totalAmt = parseInt(inv.totalAmount || 0).toLocaleString('id-ID');
        const kkCount = parseInt(inv.kkCount || 0);
        const createdStr = formatInvoiceDateTime(inv.createdAt);
        const dueStr = formatInvoiceDateTime(inv.dueDate);
        const updatedStr = formatInvoiceDateTime(inv.updatedAt);

        const proofSrc = normalizeProofSrc(inv.paymentProof);

        let proofSectionHtml = `
            <div style="background:#f9fafb; border:1px dashed #d1d5db; border-radius:0.75rem; padding:1.25rem; text-align:center; color:#9ca3af; font-size:0.82rem;">
                <i class="fa-solid fa-image" style="font-size:1.5rem; margin-bottom:0.4rem; display:block; opacity:0.5;"></i>
                Belum ada foto bukti transfer yang diunggah.
            </div>
        `;
        if (proofSrc) {
            proofSectionHtml = `
                <div style="background:#f9fafb; border:1px solid #e5e7eb; border-radius:0.75rem; padding:0.75rem; text-align:center;">
                    <img id="inv-proof-img-${inv.id}" src="${proofSrc}"
                         style="max-width:100%; max-height:300px; object-fit:contain; border-radius:8px; cursor:zoom-in; display:block; margin:0 auto;"
                         onclick="zoomImage(this.src)"
                         onerror="this.onerror=null; this.style.display='none'; const p=document.createElement('p'); p.style.color='#ef4444'; p.style.fontSize='0.8rem'; p.style.margin='0.5rem 0'; p.textContent='Format gambar tidak didukung atau gagal dimuat.'; this.parentNode.insertBefore(p, this.nextSibling);"
                         title="Klik untuk memperbesar" />
                    <div style="display:flex; justify-content:center; gap:0.5rem; margin-top:0.75rem; flex-wrap:wrap;">
                        <button type="button" class="btn-sec" style="padding:0.35rem 0.75rem; font-size:0.78rem; display:inline-flex; align-items:center; gap:0.35rem;" onclick="zoomProofById('${inv.id}')">
                            <i class="fa-solid fa-magnifying-glass-plus"></i> Perbesar (Zoom)
                        </button>
                        <button type="button" class="btn-sec" style="padding:0.35rem 0.75rem; font-size:0.78rem; color:#4f46e5; border-color:#c7d2fe; background:#eef2ff; display:inline-flex; align-items:center; gap:0.35rem;" onclick="downloadProof('${inv.id}')">
                            <i class="fa-solid fa-download"></i> Download Bukti
                        </button>
                    </div>
                </div>
            `;
        }

        const verifyActionsHtml = inv.status === 'PENDING_VERIFICATION' ? `
            <div style="display:flex; gap:0.5rem;">
                <button class="btn-sec" style="color:#ef4444; border-color:#fecaca; background:#fff5f5;" onclick="rejectInvoice('${inv.id}'); this.closest('.modal-backdrop').remove()"><i class="fa-solid fa-times"></i> Tolak</button>
                <button class="btn-prim" onclick="approveInvoice('${inv.id}'); this.closest('.modal-backdrop').remove()"><i class="fa-solid fa-check"></i> Approve (Lunas)</button>
            </div>
        ` : '';

        const m = document.createElement('div');
        m.className = 'modal-backdrop open';
        m.addEventListener('click', e => { if (e.target === m) m.remove(); });
        m.innerHTML = `
            <div class="modal-box" style="max-width:520px;">
                <div class="modal-head">
                    <h3>
                        <span class="modal-icon"><i class="fa-solid fa-file-invoice-dollar"></i></span>
                        <span>Detail Tagihan #${escapeInvoiceHtml(inv.id)}</span>
                    </h3>
                    <button class="modal-close" onclick="this.closest('.modal-backdrop').remove()"><i class="fa-solid fa-xmark"></i></button>
                </div>
                <div class="modal-body" style="padding-top:1rem; padding-bottom:1rem;">
                    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:0.85rem; padding-bottom:0.75rem; border-bottom:1px solid #f1f5f9;">
                        <div>
                            <div style="font-weight:700; font-size:0.98rem; color:#1f2937;">${vName}</div>
                            <div style="font-size:0.78rem; color:#6b7280; margin-top:2px;">${planLabel}</div>
                        </div>
                        <div>${statusBadge}</div>
                    </div>

                    <div style="background:#f8fafc; border:1px solid #e5e7eb; border-radius:0.75rem; padding:0.85rem 1rem; margin-bottom:1rem; font-size:0.82rem;">
                        <div style="display:flex; justify-content:space-between; margin-bottom:0.35rem; color:#4b5563;">
                            <span>Harga Dasar Paket</span>
                            <span style="font-weight:600; color:#1f2937;">Rp ${baseAmt}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:0.35rem; color:#4b5563;">
                            <span>Biaya Warga (${kkCount} KK)</span>
                            <span style="font-weight:600; color:#1f2937;">Rp ${kkAmt}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; margin-bottom:0.5rem; color:#4b5563;">
                            <span>Pajak / PPN (${taxPct}%)</span>
                            <span style="font-weight:600; color:#1f2937;">Rp ${taxAmt}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding-top:0.5rem; border-top:1px dashed #cbd5e1; font-size:0.95rem; font-weight:700; color:#4f46e5;">
                            <span>Total Tagihan</span>
                            <span>Rp ${totalAmt}</span>
                        </div>
                    </div>

                    <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:0.5rem; margin-bottom:1rem; font-size:0.73rem;">
                        <div style="background:#ffffff; border:1px solid #f1f5f9; border-radius:0.5rem; padding:0.5rem 0.65rem;">
                            <div style="color:#9ca3af; margin-bottom:2px;">Dibuat</div>
                            <div style="font-weight:600; color:#374151;">${createdStr}</div>
                        </div>
                        <div style="background:#ffffff; border:1px solid #f1f5f9; border-radius:0.5rem; padding:0.5rem 0.65rem;">
                            <div style="color:#9ca3af; margin-bottom:2px;">Jatuh Tempo</div>
                            <div style="font-weight:600; color:#374151;">${dueStr}</div>
                        </div>
                        <div style="background:#ffffff; border:1px solid #f1f5f9; border-radius:0.5rem; padding:0.5rem 0.65rem;">
                            <div style="color:#9ca3af; margin-bottom:2px;">Update Terakhir</div>
                            <div style="font-weight:600; color:#374151;">${updatedStr}</div>
                        </div>
                    </div>

                    <div style="font-size:0.78rem; font-weight:700; color:#374151; text-transform:uppercase; letter-spacing:0.04em; margin-bottom:0.45rem;">
                        <i class="fa-solid fa-receipt" style="color:#4f46e5; margin-right:0.3rem;"></i> Bukti Transfer
                    </div>
                    ${proofSectionHtml}
                </div>
                <div class="modal-foot" style="justify-content:space-between; flex-wrap:wrap;">
                    <div style="display:flex; gap:0.5rem;">
                        <button class="btn-sec" onclick="this.closest('.modal-backdrop').remove()">Tutup</button>
                        <button class="btn-sec" style="color:#10b981; border-color:#a7f3d0; background:#f0fdf4;" onclick="resendInvoiceNotification('${inv.id}')"><i class="fa-solid fa-bell"></i> Kirim Ulang Notif</button>
                    </div>
                    ${verifyActionsHtml}
                </div>
            </div>
        `;
        document.body.appendChild(m);
    }

    // Alias backward-compatible
    function viewProof(id) {
        viewInvoiceDetail(id);
    }

    function zoomProofById(id) {
        const inv = invoicesData.find(x => String(x.id) === String(id));
        const proofSrc = inv ? normalizeProofSrc(inv.paymentProof) : '';
        if (!proofSrc) {
            showAlert('Peringatan', 'Foto bukti pembayaran tidak tersedia.', 'info');
            return;
        }
        zoomImage(proofSrc);
    }

    async function downloadProof(id) {
        const inv = invoicesData.find(x => String(x.id) === String(id));
        const proofSrc = inv ? normalizeProofSrc(inv.paymentProof) : '';
        if (!proofSrc) {
            showAlert('Peringatan', 'Tidak ada foto bukti pembayaran untuk diunduh.', 'info');
            return;
        }

        const vSlug = (inv.village && inv.village.name ? inv.village.name : inv.villageId || 'desa')
            .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');

        try {
            let ext = 'jpg';
            let downloadUrl = proofSrc;
            let revokeAfter = false;

            if (proofSrc.startsWith('data:image/')) {
                const match = proofSrc.match(/^data:image\/([a-zA-Z0-9+.-]+);/);
                if (match && match[1]) {
                    ext = match[1].toLowerCase() === 'jpeg' ? 'jpg' : match[1].toLowerCase();
                }
            } else if (proofSrc.startsWith('http')) {
                const resp = await fetch(proofSrc);
                const blob = await resp.blob();
                if (blob.type && blob.type.startsWith('image/')) {
                    const mimeExt = blob.type.split('/')[1];
                    ext = mimeExt === 'jpeg' ? 'jpg' : mimeExt;
                }
                downloadUrl = URL.createObjectURL(blob);
                revokeAfter = true;
            }

            const a = document.createElement('a');
            a.href = downloadUrl;
            a.download = `bukti-transfer-inv-${inv.id}-${vSlug}.${ext}`;
            document.body.appendChild(a);
            a.click();
            a.remove();

            if (revokeAfter) {
                setTimeout(() => URL.revokeObjectURL(downloadUrl), 2000);
            }
        } catch (e) {
            // Fallback jika CORS memblokir fetch URL eksternal
            window.open(proofSrc, '_blank', 'noopener');
        }
    }

    function zoomImage(src) {
        let scale = 1;
        let rotation = 0;
        let posX = 0;
        let posY = 0;
        let isDragging = false;
        let didDrag = false;
        let startX = 0;
        let startY = 0;

        const MIN_SCALE = 0.5;
        const MAX_SCALE = 5;
        const STEP = 0.5;

        const lb = document.createElement('div');
        lb.style.cssText = 'position:fixed;inset:0;width:100vw;height:100vh;background:rgba(10,12,20,0.92);z-index:99999;display:flex;flex-direction:column;justify-content:center;align-items:center;overflow:hidden;user-select:none;-webkit-user-select:none;';

        lb.innerHTML = `
            <div style="position:fixed;top:16px;right:20px;z-index:100001;display:flex;gap:8px;">
                <button type="button" data-action="close" aria-label="Tutup" title="Tutup (Esc)" style="width:40px;height:40px;border-radius:50%;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.14);color:#fff;font-size:1.15rem;cursor:pointer;display:flex;align-items:center;justify-content:center;backdrop-filter:blur(6px);"><i class="fa-solid fa-xmark"></i></button>
            </div>

            <div data-role="stage" style="width:100%;height:100%;display:flex;justify-content:center;align-items:center;overflow:hidden;cursor:zoom-in;">
                <img data-role="img" src="${src}" draggable="false" style="max-width:90vw;max-height:80vh;object-fit:contain;border-radius:6px;transform-origin:center center;transition:transform 0.15s ease;will-change:transform;box-shadow:0 12px 40px rgba(0,0,0,0.5);" />
            </div>

            <div data-role="toolbar" style="position:fixed;bottom:22px;left:50%;transform:translateX(-50%);z-index:100001;display:flex;align-items:center;gap:6px;background:rgba(20,24,36,0.88);border:1px solid rgba(255,255,255,0.18);padding:6px 10px;border-radius:9999px;backdrop-filter:blur(8px);box-shadow:0 8px 24px rgba(0,0,0,0.4);">
                <button type="button" data-action="zoom-out" title="Perkecil (-)" style="width:34px;height:34px;border-radius:50%;border:none;background:rgba(255,255,255,0.12);color:#fff;font-size:0.9rem;cursor:pointer;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-magnifying-glass-minus"></i></button>
                <button type="button" data-action="reset" data-role="pct" title="Reset Zoom (0)" style="min-width:58px;height:34px;padding:0 10px;border-radius:9999px;border:none;background:rgba(255,255,255,0.08);color:#fff;font-size:0.82rem;font-weight:700;cursor:pointer;font-family:inherit;">100%</button>
                <button type="button" data-action="zoom-in" title="Perbesar (+)" style="width:34px;height:34px;border-radius:50%;border:none;background:rgba(79,70,229,0.9);color:#fff;font-size:0.9rem;cursor:pointer;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-magnifying-glass-plus"></i></button>
                <span style="width:1px;height:20px;background:rgba(255,255,255,0.18);margin:0 2px;"></span>
                <button type="button" data-action="rotate" title="Putar 90° (R)" style="width:34px;height:34px;border-radius:50%;border:none;background:rgba(255,255,255,0.12);color:#fff;font-size:0.9rem;cursor:pointer;display:flex;align-items:center;justify-content:center;"><i class="fa-solid fa-rotate-right"></i></button>
                <button type="button" data-action="reset" title="Reset Tampilan (0)" style="height:34px;padding:0 12px;border-radius:9999px;border:none;background:rgba(255,255,255,0.12);color:#fff;font-size:0.78rem;font-weight:600;cursor:pointer;font-family:inherit;">Reset</button>
            </div>
        `;

        const stage = lb.querySelector('[data-role="stage"]');
        const img = lb.querySelector('[data-role="img"]');
        const pctLabel = lb.querySelector('[data-role="pct"]');
        const toolbar = lb.querySelector('[data-role="toolbar"]');

        function applyTransform(smooth = true) {
            img.style.transition = smooth ? 'transform 0.15s ease' : 'none';
            img.style.transform = `translate(${posX}px, ${posY}px) scale(${scale}) rotate(${rotation}deg)`;
            pctLabel.textContent = Math.round(scale * 100) + '%';
            stage.style.cursor = isDragging ? 'grabbing' : (scale > 1 ? 'grab' : 'zoom-in');
        }

        function setZoom(nextScale) {
            const clamped = Math.min(MAX_SCALE, Math.max(MIN_SCALE, Math.round(nextScale * 100) / 100));
            scale = clamped;
            if (scale <= 1) {
                posX = 0;
                posY = 0;
            }
            applyTransform(true);
        }

        function resetView() {
            scale = 1;
            rotation = 0;
            posX = 0;
            posY = 0;
            applyTransform(true);
        }

        // Toolbar & close clicks
        lb.addEventListener('click', (e) => {
            const btn = e.target.closest('button[data-action]');
            if (btn) {
                e.stopPropagation();
                const action = btn.getAttribute('data-action');
                if (action === 'close') closeLb();
                else if (action === 'zoom-in') setZoom(scale + STEP);
                else if (action === 'zoom-out') setZoom(scale - STEP);
                else if (action === 'rotate') { rotation = (rotation + 90) % 360; applyTransform(true); }
                else if (action === 'reset') resetView();
                return;
            }
            if (e.target.closest('[data-role="toolbar"]')) return;
            if (didDrag) { didDrag = false; return; }
            if (e.target === stage || e.target === lb) {
                closeLb();
            }
        });

        // Klik gambar langsung: zoom bertahap (1x -> 2x -> 3x -> 4x -> 1x)
        img.addEventListener('click', (e) => {
            e.stopPropagation();
            if (didDrag) { didDrag = false; return; }
            if (scale < 2) setZoom(2);
            else if (scale < 3) setZoom(3);
            else if (scale < 4) setZoom(4);
            else resetView();
        });

        // Scroll mouse untuk zoom in / zoom out
        stage.addEventListener('wheel', (e) => {
            e.preventDefault();
            const delta = e.deltaY < 0 ? 0.35 : -0.35;
            setZoom(scale + delta);
        }, { passive: false });

        // Drag / geser gambar saat sudah di-zoom (mouse)
        const onMouseDown = (e) => {
            if (scale <= 1 || e.button !== 0) return;
            isDragging = true;
            didDrag = false;
            startX = e.clientX - posX;
            startY = e.clientY - posY;
            applyTransform(false);
        };
        const onMouseMove = (e) => {
            if (!isDragging) return;
            const nx = e.clientX - startX;
            const ny = e.clientY - startY;
            if (Math.abs(nx - posX) > 3 || Math.abs(ny - posY) > 3) didDrag = true;
            posX = nx;
            posY = ny;
            applyTransform(false);
        };
        const onMouseUp = () => {
            if (!isDragging) return;
            isDragging = false;
            applyTransform(false);
        };

        // Drag / geser gambar untuk layar sentuh (HP)
        const onTouchStart = (e) => {
            if (e.touches.length === 1 && scale > 1) {
                isDragging = true;
                didDrag = false;
                startX = e.touches[0].clientX - posX;
                startY = e.touches[0].clientY - posY;
                applyTransform(false);
            }
        };
        const onTouchMove = (e) => {
            if (!isDragging || e.touches.length !== 1) return;
            e.preventDefault();
            const nx = e.touches[0].clientX - startX;
            const ny = e.touches[0].clientY - startY;
            if (Math.abs(nx - posX) > 3 || Math.abs(ny - posY) > 3) didDrag = true;
            posX = nx;
            posY = ny;
            applyTransform(false);
        };
        const onTouchEnd = () => {
            if (!isDragging) return;
            isDragging = false;
            applyTransform(false);
        };

        img.addEventListener('mousedown', onMouseDown);
        window.addEventListener('mousemove', onMouseMove);
        window.addEventListener('mouseup', onMouseUp);
        img.addEventListener('touchstart', onTouchStart, { passive: true });
        img.addEventListener('touchmove', onTouchMove, { passive: false });
        img.addEventListener('touchend', onTouchEnd);

        const onKeyDown = (e) => {
            if (e.key === 'Escape') closeLb();
            else if (e.key === '+' || e.key === '=') setZoom(scale + STEP);
            else if (e.key === '-' || e.key === '_') setZoom(scale - STEP);
            else if (e.key === '0') resetView();
            else if (e.key === 'r' || e.key === 'R') { rotation = (rotation + 90) % 360; applyTransform(true); }
        };
        document.addEventListener('keydown', onKeyDown);

        function closeLb() {
            document.removeEventListener('keydown', onKeyDown);
            window.removeEventListener('mousemove', onMouseMove);
            window.removeEventListener('mouseup', onMouseUp);
            lb.remove();
        }

        document.body.appendChild(lb);
    }

    async function approveInvoice(id) {
        const result = await Swal.fire({
            title: 'Approve Invoice?',
            text: 'Tandai invoice ini sebagai LUNAS?',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Lunas'
        });
        if (!result.isConfirmed) return;

        try {
            const res = await fetch(`${API_URL}/saas/invoices/${id}/approve`, {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            if (r.success) { showToast('Berhasil', 'Invoice ditandai lunas.'); loadInvoices(); loadSubscriptions(); }
            else showAlert('Gagal', r.message, 'error');
        } catch(e) { showAlert('Kesalahan', 'Kesalahan jaringan.', 'error'); }
    }

    async function rejectInvoice(id) {
        const result = await Swal.fire({
            title: 'Tolak Bukti?',
            text: 'Status akan dikembalikan menjadi BELUM BAYAR (UNPAID).',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Tolak',
            confirmButtonColor: '#ef4444'
        });
        if (!result.isConfirmed) return;

        try {
            const res = await fetch(`${API_URL}/saas/invoices/${id}/reject`, {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            if (r.success) { showToast('Ditolak', 'Bukti pembayaran ditolak.'); loadInvoices(); }
            else showAlert('Gagal', r.message, 'error');
        } catch(e) { showAlert('Kesalahan', 'Kesalahan jaringan.', 'error'); }
    }

    async function resendInvoiceNotification(id) {
        const inv = invoicesData.find(x => String(x.id) === String(id));
        const vName = inv && inv.village ? inv.village.name : 'desa terkait';
        const status = inv ? inv.status : '';

        let desc = `Kirim ulang notifikasi chat tagihan #${id} (${vName}) ke Admin Pusat & pengurus desa?`;
        if (status === 'PAID') {
            desc = `Kirim ulang notifikasi chat status LUNAS (Disetujui) untuk ${vName} ke Admin Pusat & pengurus desa?`;
        } else if (status === 'PENDING_VERIFICATION') {
            desc = `Kirim ulang notifikasi chat pembayaran Menunggu Verifikasi untuk ${vName} ke Admin Pusat & pengurus desa?`;
        } else if (status === 'UNPAID') {
            desc = `Kirim notifikasi chat Pengingat Tagihan Belum Bayar untuk ${vName} ke Admin Pusat & pengurus desa?`;
        } else if (status === 'EXPIRED') {
            desc = `Kirim notifikasi chat Tagihan Kedaluwarsa untuk ${vName} ke Admin Pusat & pengurus desa?`;
        }

        const result = await Swal.fire({
            title: 'Kirim Ulang Notifikasi?',
            text: desc,
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Ya, Kirim Notifikasi',
            cancelButtonText: 'Batal'
        });
        if (!result.isConfirmed) return;

        try {
            Swal.fire({
                title: 'Mengirim Notifikasi...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            const res = await fetch(`${API_URL}/saas/invoices/${id}/resend-notification`, {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            Swal.close();

            if (r.success) {
                showToast('Notifikasi Terkirim', r.message || 'Notifikasi chat berhasil dikirim ulang.');
                if (typeof fetchGlobalUnread === 'function') fetchGlobalUnread();
            } else {
                showAlert('Gagal', r.message || 'Gagal mengirim ulang notifikasi.', 'error');
            }
        } catch(e) {
            Swal.close();
            showAlert('Kesalahan', 'Kesalahan jaringan saat mengirim notifikasi.', 'error');
        }
    }

    async function deleteInvoiceItem(id) {
        const result = await Swal.fire({
            title: 'Hapus Tagihan?',
            text: 'Apakah Anda yakin ingin menghapus tagihan ini secara permanen? Data yang dihapus tidak dapat dikembalikan.',
            icon: 'error',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            confirmButtonColor: '#ef4444'
        });
        if (!result.isConfirmed) return;

        try {
            const res = await fetch(`${API_URL}/saas/invoices/${id}`, {
                method: 'DELETE',
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            if (r.success) { showToast('Dihapus', 'Tagihan berhasil dihapus.'); loadInvoices(); }
            else showAlert('Gagal', r.message, 'error');
        } catch(e) { showAlert('Kesalahan', 'Kesalahan jaringan.', 'error'); }
    }

    // ===== TAB 4: APK CONFIG =====
    async function loadApkConfig() {
        const villages = await loadVillagesData();
        const tbody = document.getElementById('config-tbody');
        if (!villages.length) {
            tbody.innerHTML = `<tr><td colspan="6"><div class="empty-state"><i class="fa-solid fa-city"></i><p>Tidak ada desa.</p></div></td></tr>`;
            return;
        }
        tbody.innerHTML = villages.map(v => {
            const c = v.config || {};
            const chat  = c.feature_chat_enabled !== false;
            const maint = c.maintenance_mode === true;
            const panic = c.panic_button_enabled === true;
            const limit = c.max_users_limit || 0;
            return `<tr>
                <td><strong>${v.name}</strong><br><small style="color:#9ca3af;font-family:monospace;font-size:0.75rem;">${v.id}</small></td>
                <td style="text-align:center;">
                    <label class="sw success"><input type="checkbox" id="chat_${v.id}" ${chat?'checked':''}><span class="sw-slider"></span></label>
                </td>
                <td style="text-align:center;">
                    <label class="sw danger"><input type="checkbox" id="maint_${v.id}" ${maint?'checked':''}><span class="sw-slider"></span></label>
                </td>
                <td style="text-align:center;">
                    <label class="sw warning"><input type="checkbox" id="panic_${v.id}" ${panic?'checked':''}><span class="sw-slider"></span></label>
                </td>
                <td style="text-align:center;">
                    <input type="number" class="inline-num" id="limit_${v.id}" value="${limit}" min="0">
                </td>
                <td style="text-align:center;">
                    <button class="btn-icon ok" onclick="saveConfig('${v.id}')"><i class="fa-solid fa-floppy-disk"></i> Simpan</button>
                </td>
            </tr>`;
        }).join('');
    }

    async function saveConfig(id) {
        const payload = {
            feature_chat_enabled:  document.getElementById(`chat_${id}`).checked,
            maintenance_mode:      document.getElementById(`maint_${id}`).checked,
            panic_button_enabled:  document.getElementById(`panic_${id}`).checked,
            max_users_limit:       parseInt(document.getElementById(`limit_${id}`).value) || 0,
        };
        try {
            const res = await fetch(`${API_URL}/superadmin/villages/${id}/config`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${getFirebaseToken()}` },
                body: JSON.stringify({ config: payload })
            });
            const r = await res.json();
            if (r.success) showToast('Konfigurasi Disimpan', 'APK akan menyesuaikan secara real-time.');
            else showAlert('Gagal', r.message, 'error');
        } catch(e) { showAlert('Kesalahan', 'Kesalahan jaringan.', 'error'); }
    }

    // ===== TAB 5: PENGATURAN SAAS =====
    async function loadSettings() {
        try {
            const res = await fetch(`${API_URL}/saas/settings`, {
                headers: { 'Authorization': `Bearer ${getFirebaseToken()}` }
            });
            const r = await res.json();
            if (r.success && r.data) {
                const bankInfo = r.data.find(s => s.key === 'BANK_ACCOUNT_INFO');
                if (bankInfo) document.getElementById('setting_bank_account').value = bankInfo.value || '';
                
                const taxInfo = r.data.find(s => s.key === 'TAX_PERCENTAGE');
                if (taxInfo) document.getElementById('setting_tax_percentage').value = taxInfo.value || '';
            }
        } catch(e) { console.error('Gagal memuat pengaturan', e); }
    }

    async function saveSaasSettings() {
        const bankAccountInfo = document.getElementById('setting_bank_account').value.trim();
        const taxPercentage = document.getElementById('setting_tax_percentage').value.trim();
        
        try {
            const res = await fetch(`${API_URL}/saas/settings`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${getFirebaseToken()}` },
                body: JSON.stringify({ bankAccountInfo, taxPercentage })
            });
            const r = await res.json();
            if (r.success) showToast('Disimpan', 'Pengaturan SaaS berhasil diperbarui.');
            else showAlert('Gagal', r.message, 'error');
        } catch(e) { showAlert('Kesalahan', 'Kesalahan jaringan.', 'error'); }
    }
</script>
<?= $this->endSection() ?>
