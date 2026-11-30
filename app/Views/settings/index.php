<?= $this->extend('layout/main') ?>

<?= $this->section('styles') ?>
<style>
    /* Reset & Prevent Horizontal Scroll */
    *, *::before, *::after {
        box-sizing: border-box;
    }

    .settings-wrapper {
        width: 100%;
        max-width: 100%;
        overflow-x: hidden;
    }

    /* Tabs Styling */
    .settings-tabs {
        display: flex;
        gap: 0.5rem;
        margin-bottom: 0.85rem;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 0.4rem;
        flex-wrap: wrap;
    }

    .settings-tab-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.4rem 0.85rem;
        font-size: 0.8rem;
        font-weight: 600;
        border-radius: 0.45rem;
        cursor: pointer;
        border: 1px solid #cbd5e1;
        background-color: #ffffff;
        color: #475569;
        transition: all 0.2s ease;
    }

    .settings-tab-btn:hover {
        background-color: #f8fafc;
        color: #0f172a;
    }

    .settings-tab-btn.active-wa {
        background-color: #16a34a;
        color: #ffffff;
        border-color: #16a34a;
        box-shadow: 0 1px 3px rgba(22, 163, 74, 0.25);
    }

    .settings-tab-btn.active-version {
        background-color: #4f46e5;
        color: #ffffff;
        border-color: #4f46e5;
        box-shadow: 0 1px 3px rgba(79, 70, 229, 0.25);
    }

    .settings-tab-btn.active-admin {
        background-color: #d97706;
        color: #ffffff;
        border-color: #d97706;
        box-shadow: 0 1px 3px rgba(217, 119, 6, 0.28);
    }

    .header-admin {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border-bottom: 1px solid #fde68a;
    }

    .btn-submit-admin {
        padding: 0.42rem 1.2rem;
        border-radius: 0.4rem;
        background-color: #d97706;
        color: #ffffff;
        border: none;
        font-weight: 700;
        font-size: 0.8rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: background-color 0.15s;
    }

    .btn-submit-admin:hover {
        background-color: #b45309;
    }

    .admin-table {
        width: 100%;
        border-collapse: collapse;
    }

    .admin-table th {
        background: #f8fafc;
        padding: 0.55rem 0.7rem;
        text-align: left;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #64748b;
        border-bottom: 1px solid #e2e8f0;
    }

    .admin-table td {
        padding: 0.55rem 0.7rem;
        font-size: 0.8rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .admin-table tr:last-child td {
        border-bottom: none;
    }

    .admin-sw {
        position: relative;
        display: inline-block;
        width: 36px;
        height: 20px;
    }

    .admin-sw input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .admin-sw-slider {
        position: absolute;
        cursor: pointer;
        inset: 0;
        background: #cbd5e1;
        border-radius: 9999px;
        transition: 0.2s;
    }

    .admin-sw-slider:before {
        content: '';
        position: absolute;
        height: 14px;
        width: 14px;
        left: 3px;
        bottom: 3px;
        background: #fff;
        border-radius: 50%;
        transition: 0.2s;
        box-shadow: 0 1px 2px rgba(0,0,0,0.2);
    }

    .admin-sw input:checked + .admin-sw-slider {
        background: #d97706;
    }

    .admin-sw.notif input:checked + .admin-sw-slider {
        background: #16a34a;
    }

    .admin-sw input:checked + .admin-sw-slider:before {
        transform: translateX(16px);
    }

    .admin-sw input:disabled + .admin-sw-slider {
        opacity: 0.6;
        cursor: not-allowed;
    }

    .admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 9999px;
    }

    /* Card Full Width */
    .settings-card {
        width: 100%;
        max-width: 100%;
        background: #ffffff;
        border-radius: 0.625rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .settings-card-header {
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .header-wa {
        background: linear-gradient(135deg, #f0fdf4 0%, #dcfce7 100%);
        border-bottom: 1px solid #bbf7d0;
    }

    .header-version {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
    }

    .settings-card-body {
        padding: 1rem 1.15rem;
        width: 100%;
    }

    /* Form Layout Elements - Guaranteed No Overlap */
    .form-group {
        margin-bottom: 0.75rem;
        width: 100%;
        position: static;
        clear: both;
    }

    .form-group label {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.25rem;
        line-height: 1.3;
    }

    .form-hint {
        display: block;
        font-size: 0.7rem;
        color: #64748b;
        margin-top: 0.2rem;
        line-height: 1.35;
    }

    .form-input {
        display: block;
        width: 100%;
        padding: 0.35rem 0.65rem;
        font-size: 0.8rem;
        font-family: inherit;
        border: 1.5px solid #cbd5e1;
        border-radius: 0.375rem;
        background-color: #ffffff;
        color: #0f172a;
        outline: none;
        transition: border-color 0.15s, box-shadow 0.15s;
    }

    .form-input:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 2px rgba(79, 70, 229, 0.15);
    }

    .form-input-wa:focus {
        border-color: #16a34a;
        box-shadow: 0 0 0 2px rgba(22, 163, 74, 0.15);
    }

    .form-input-code {
        font-family: 'Consolas', 'Courier New', monospace;
        font-size: 0.78rem;
    }

    /* Flex Grid Rows - Prevents Horizontal Overflow with min-width: 0 */
    .form-row {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        width: 100%;
        margin-bottom: 0.35rem;
    }

    .form-col {
        flex: 1 1 260px;
        min-width: 0; /* Essential to prevent overflow */
    }

    .form-col-full {
        flex: 1 1 100%;
        min-width: 0;
    }

    /* Action Buttons */
    .btn-submit-wa {
        padding: 0.4rem 1.2rem;
        border-radius: 0.4rem;
        background-color: #16a34a;
        color: #ffffff;
        border: none;
        font-weight: 700;
        font-size: 0.8rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: background-color 0.15s;
    }

    .btn-submit-wa:hover {
        background-color: #15803d;
    }

    .btn-submit-version {
        padding: 0.4rem 1.2rem;
        border-radius: 0.4rem;
        background-color: #4f46e5;
        color: #ffffff;
        border: none;
        font-weight: 700;
        font-size: 0.8rem;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: background-color 0.15s;
    }

    .btn-submit-version:hover {
        background-color: #4338ca;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="settings-wrapper">
    <!-- Page Header -->
    <div style="margin-bottom: 1rem;">
        <h1 class="page-title" style="font-size: 1.25rem; font-weight: 700; color: #0f172a; margin: 0;">
            Pengaturan Sistem
        </h1>
        <p style="font-size: 0.78rem; color: #64748b; margin: 0.2rem 0 0 0;">
            Kelola konfigurasi pengiriman notifikasi WhatsApp Group dan versi rilis aplikasi Google Play Store.
        </p>
    </div>

    <!-- Tab Navigasi -->
    <div class="settings-tabs">
        <button type="button" id="tab-btn-wa" onclick="switchSettingsTab('wa')" class="settings-tab-btn active-wa">
            <span>💬</span> Notifikasi WhatsApp Group (Telebot)
        </button>
        <button type="button" id="tab-btn-version" onclick="switchSettingsTab('version')" class="settings-tab-btn">
            <span>📱</span> Google Play Store
        </button>
        <button type="button" id="tab-btn-admin" onclick="switchSettingsTab('admin')" class="settings-tab-btn">
            <span>👑</span> Akses Super Admin &amp; Notifikasi
        </button>
    </div>

    <!-- ========================================================================= -->
    <!-- 1. TAB KONTEN: WHATSAPP GROUP (TELEBOT & GATEWAY)                          -->
    <!-- ========================================================================= -->
    <div id="tab-content-wa" style="display: block; width: 100%;">
        <div class="settings-card">
            <!-- Header -->
            <div class="settings-card-header header-wa">
                <div style="display: flex; align-items: center; gap: 0.6rem;">
                    <div style="width: 30px; height: 30px; border-radius: 8px; background: #22c55e; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 1rem;">
                        💬
                    </div>
                    <div>
                        <h2 style="font-size: 1.15rem; font-weight: 700; color: #14532d; margin: 0;">
                            Konfigurasi WhatsApp Group & Bot Telebot
                        </h2>
                        <p style="font-size: 0.8rem; color: #166534; margin: 0.2rem 0 0 0;">
                            Data tersimpan di tabel <code>system_settings</code> database <code>appsbeem_jimpitan_admin</code> untuk cron <code>auto_jimpitan</code>.
                        </p>
                    </div>
                </div>
                <div>
                    <span id="wa-badge-status" style="font-size: 0.75rem; font-weight: 700; padding: 0.35rem 0.85rem; border-radius: 9999px; background: #dcfce7; color: #15803d; border: 1px solid #86efac; display: inline-flex; align-items: center; gap: 0.4rem;">
                        <span style="width: 8px; height: 8px; border-radius: 50%; background: #22c55e;"></span> PENGIRIMAN AKTIF
                    </span>
                </div>
            </div>

            <!-- Body -->
            <div class="settings-card-body">
                <!-- Info Notice -->
                <div style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 0.6rem; padding: 0.85rem 1.25rem; margin-bottom: 1.5rem; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.5rem;">
                    <div style="font-size: 0.825rem; color: #166534; line-height: 1.5;">
                        💡 Script otomatis (<code>auto_send_jimpitan.php</code>, <code>auto_send_jaga.php</code>, <code>auto_send_tagihan.php</code>, <code>auto_send_ultah.php</code>) langsung membaca parameter di bawah ini.
                    </div>
                    <div style="font-size: 0.75rem; color: #15803d; font-weight: 700; background: #ffffff; padding: 0.25rem 0.6rem; border-radius: 0.35rem; border: 1px solid #bbf7d0;">
                        Target Aktif: 6285729705810-1505093181@g.us
                    </div>
                </div>

                <form id="wa-group-form" onsubmit="saveWaSettings(event)">
                    <!-- Toggle Switch Status Notifikasi -->
                    <div class="form-group" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.65rem; padding: 1rem 1.25rem;">
                        <label style="display: flex; align-items: center; justify-content: space-between; cursor: pointer; margin: 0;">
                            <div>
                                <div style="font-size: 0.925rem; font-weight: 700; color: #0f172a;">Status Pengiriman WhatsApp Otomatis</div>
                                <div class="form-hint" style="margin-top: 0.2rem;">
                                    Jika dinonaktifkan, pesan laporan tetap tersimpan di database chat grup warga aplikasi, namun bot tidak mengirim chat keluar ke grup WhatsApp.
                                </div>
                            </div>
                            <input type="checkbox" id="wa-enabled" style="width: 1.35rem; height: 1.35rem; accent-color: #16a34a; cursor: pointer;" onchange="updateWaToggleStatus(this.checked)">
                        </label>
                    </div>

                    <!-- Row 1: Target Number & API URL -->
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="wa-target-number">🎯 Target WhatsApp Group JID / Nomor ($targetNumber)</label>
                                <input type="text" id="wa-target-number" class="form-input form-input-wa form-input-code" placeholder="Contoh: 6285729705810-1505093181@g.us" required>
                                <span class="form-hint">Format ID Group berakhiran <code>@g.us</code> untuk grup WhatsApp, atau <code>628xxx</code> untuk nomor personal.</span>
                            </div>
                        </div>

                        <div class="form-col">
                            <div class="form-group">
                                <label for="wa-api-url">🌐 URL Gateway Appsbee ($appsbeeUrl)</label>
                                <input type="url" id="wa-api-url" class="form-input form-input-wa form-input-code" placeholder="https://wa-ab.appsbee.my.id/api/send-message" required>
                                <span class="form-hint">Endpoint server API gateway pengiriman pesan teks WhatsApp Appsbee.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: API Key, Session ID, dan Desa Terhubung -->
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="wa-api-key">🔑 API Key Gateway ($appsbeeApiKey)</label>
                                <div style="display: flex; gap: 0.35rem;">
                                    <input type="password" id="wa-api-key" class="form-input form-input-wa form-input-code" placeholder="wa-xxxx" required style="flex: 1;">
                                    <button type="button" onclick="togglePasswordVisibility('wa-api-key', this)" style="padding: 0 0.85rem; border: 1.5px solid #cbd5e1; border-radius: 0.5rem; background: #ffffff; cursor: pointer; color: #475569;" title="Tampilkan / Sembunyikan">
                                        👁️
                                    </button>
                                </div>
                                <span class="form-hint">Kunci <code>x-api-key</code> autentikasi yang terdaftar pada gateway.</span>
                            </div>
                        </div>

                        <div class="form-col">
                            <div class="form-group">
                                <label for="wa-session-id">📱 Session ID / Nama Device ($sessionId)</label>
                                <input type="text" id="wa-session-id" class="form-input form-input-wa" placeholder="appsbee" required>
                                <span class="form-hint">Nama sesi perangkat WhatsApp pengirim aktif di gateway.</span>
                            </div>
                        </div>

                        <div class="form-col">
                            <div class="form-group">
                                <label for="wa-village-id">🏡 Desa untuk Chat Grup Aplikasi ($villageId)</label>
                                <select id="wa-village-id" class="form-input form-input-wa" style="cursor: pointer;">
                                    <option value="village_001">village_001 (Default)</option>
                                </select>
                                <span class="form-hint">Desa tujuan penyimpanan chat warga dan trigger notifikasi FCM aplikasi.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Tombol Simpan -->
                    <div style="display: flex; justify-content: flex-end; padding-top: 1.25rem; border-top: 1px solid #e2e8f0; margin-top: 1rem;">
                        <button type="submit" id="btn-save-wa" class="btn-submit-wa">
                            <span>💾</span> Simpan Pengaturan WhatsApp
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 2. TAB KONTEN: GOOGLE PLAY STORE                                          -->
    <!-- ========================================================================= -->
    <div id="tab-content-version" style="display: none; width: 100%;">
        <div class="settings-card">
            <!-- Header -->
            <div class="settings-card-header header-version">
                <div style="display: flex; align-items: center; gap: 0.75rem;">
                    <div style="width: 42px; height: 42px; border-radius: 10px; background: #4f46e5; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 1.25rem;">
                        📱
                    </div>
                    <div>
                        <h2 style="font-size: 1.15rem; font-weight: 700; color: #0f172a; margin: 0;">
                            Konfigurasi Rilis Google Play Store
                        </h2>
                        <p style="font-size: 0.8rem; color: #64748b; margin: 0.2rem 0 0 0;">
                            Pengaturan resmi versi aplikasi Jimpitan satu pintu via Google Play Store.
                        </p>
                    </div>
                </div>
                <div>
                    <a href="https://play.google.com/store/apps/details?id=jimpitan.appsbee.my.id" target="_blank" style="font-size: 0.8rem; color: #4f46e5; text-decoration: none; font-weight: 700; display: inline-flex; align-items: center; gap: 0.35rem; background: #ffffff; padding: 0.45rem 0.9rem; border-radius: 0.5rem; border: 1px solid #cbd5e1;">
                        <span>🛒</span> Buka di Play Store ↗
                    </a>
                </div>
            </div>

            <!-- Body -->
            <div class="settings-card-body">
                <form id="version-form" onsubmit="saveVersionSettings(event)">
                    <!-- Row 1: Versi Terbaru & Versi Minimum -->
                    <div class="form-row">
                        <div class="form-col">
                            <div class="form-group">
                                <label for="latestVersion">Versi Terbaru (Latest Version)</label>
                                <input type="text" id="latestVersion" class="form-input" placeholder="Contoh: 1.10.2" required>
                                <span class="form-hint">Nomor versi APK terkini yang sudah rilis di Play Store.</span>
                            </div>
                        </div>

                        <div class="form-col">
                            <div class="form-group">
                                <label for="minVersion">Versi Minimum (Minimum Version)</label>
                                <input type="text" id="minVersion" class="form-input" placeholder="Contoh: 1.0.0" required>
                                <span class="form-hint">Aplikasi di bawah versi ini akan diminta memperbarui sistem.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Play Store URL -->
                    <div class="form-group">
                        <label for="updateUrl">Tautan Resmi Google Play Store (Update URL)</label>
                        <input type="url" id="updateUrl" class="form-input form-input-code" required value="https://play.google.com/store/apps/details?id=jimpitan.appsbee.my.id">
                        <span class="form-hint">Semua pembaruan diarahkan resmi satu pintu ke tautan Play Store ini.</span>
                    </div>

                    <!-- Row 3: Opsi Dialog Pembaruan & Wajib Update -->
                    <div class="form-row" style="margin-bottom: 1.25rem;">
                        <div class="form-col">
                            <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.65rem; padding: 1rem 1.25rem;">
                                <label style="display: flex; align-items: flex-start; gap: 0.75rem; cursor: pointer; margin: 0;">
                                    <input type="checkbox" id="showNotification" style="width: 1.25rem; height: 1.25rem; accent-color: #4f46e5; margin-top: 0.15rem; cursor: pointer;">
                                    <div>
                                        <div style="font-size: 0.875rem; font-weight: 700; color: #0f172a;">Tampilkan Dialog Pembaruan</div>
                                        <div class="form-hint" style="margin-top: 0.2rem;">Menampilkan pop-up "Perbarui Sekarang" atau "Nanti" saat warga membuka aplikasi.</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="form-col">
                            <div style="background: #fff1f2; border: 1px solid #fecdd3; border-radius: 0.65rem; padding: 1rem 1.25rem;">
                                <label style="display: flex; align-items: flex-start; gap: 0.75rem; cursor: pointer; margin: 0;">
                                    <input type="checkbox" id="forceUpdate" style="width: 1.25rem; height: 1.25rem; accent-color: #e11d48; margin-top: 0.15rem; cursor: pointer;">
                                    <div>
                                        <div style="font-size: 0.875rem; font-weight: 700; color: #9f1239;">Wajib Update (Force Update)</div>
                                        <div class="form-hint" style="margin-top: 0.2rem; color: #be123c;">Warga dengan versi lama tidak dapat menutup dialog sebelum melakukan update.</div>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- Row 4: Catatan Rilis -->
                    <div class="form-group">
                        <label for="releaseNotes">Catatan Rilis (Release Notes)</label>
                        <textarea id="releaseNotes" class="form-input" rows="3" placeholder="Tuliskan catatan pembaruan yang dapat dibaca warga di aplikasi..."></textarea>
                    </div>

                    <!-- Row 5: Akun Akses Penguji Google Play Store (Reviewer Credentials) -->
                    <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 0.65rem; padding: 1.25rem; margin-bottom: 1.25rem;">
                        <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.5rem;">
                            <span style="font-size: 1.25rem;">🛡️</span>
                            <div>
                                <div style="font-size: 0.95rem; font-weight: 700; color: #166534;">Akun Penguji Google Play Store (Reviewer Credentials)</div>
                                <div class="form-hint" style="color: #15803d; margin: 0;">Digunakan oleh tim peninjau Google Play saat verifikasi rilis. Tersimpan di pengaturan sistem (tabel system_settings) dan otomatis tersinkron ke aplikasi & Firebase Auth.</div>
                            </div>
                        </div>
                        <div class="form-row" style="margin-top: 1rem; margin-bottom: 0;">
                            <div class="form-col">
                                <label for="reviewerEmail" style="color: #14532d; font-weight: 600;">Email Penguji</label>
                                <input type="email" id="reviewerEmail" class="form-input form-input-code" placeholder="Masukkan email akun penguji (Play Store)" value="" required>
                                <span class="form-hint">Email akun khusus peninjau Google Play Store yang tersimpan di sistem.</span>
                            </div>
                            <div class="form-col">
                                <label for="reviewerPassword" style="color: #14532d; font-weight: 600;">Password Penguji</label>
                                <input type="text" id="reviewerPassword" class="form-input form-input-code" placeholder="Masukkan password akun penguji" value="" required>
                                <span class="form-hint">Password untuk login penguji di aplikasi & Firebase Auth.</span>
                            </div>
                        </div>
                    </div>

                    <!-- Footer Tombol Simpan -->
                    <div style="display: flex; justify-content: flex-end; padding-top: 1.25rem; border-top: 1px solid #e2e8f0; margin-top: 1rem;">
                        <button type="submit" id="btn-save-version" class="btn-submit-version">
                            <span>💾</span> Simpan Pengaturan Versi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ========================================================================= -->
    <!-- 3. TAB KONTEN: AKSES SUPER ADMIN & PENERIMA NOTIFIKASI PUSAT              -->
    <!-- ========================================================================= -->
    <div id="tab-content-admin" style="display: none; width: 100%;">
        <!-- Card Tambah Pengguna -->
        <div class="settings-card">
            <div class="settings-card-header header-admin">
                <div style="display: flex; align-items: center; gap: 0.6rem;">
                    <div style="width: 32px; height: 32px; border-radius: 8px; background: #d97706; color: #ffffff; display: flex; align-items: center; justify-content: center; font-size: 1rem;">
                        👑
                    </div>
                    <div>
                        <h2 style="font-size: 1.08rem; font-weight: 700; color: #78350f; margin: 0;">
                            Pengaturan Akses Super Admin &amp; Notifikasi Pusat
                        </h2>
                        <p style="font-size: 0.78rem; color: #92400e; margin: 0.15rem 0 0 0;">
                            Tambahkan akun pengguna (termasuk akun warga pribadi Anda) untuk mendapatkan hak akses Super Admin dan/atau menerima notifikasi pendaftaran desa baru, pembayaran langganan, serta verifikasi di HP.
                        </p>
                    </div>
                </div>
            </div>

            <div class="settings-card-body">
                <form id="admin-access-form" onsubmit="addAdminAccessUser(event)">
                    <div class="form-row">
                        <div class="form-col">
                            <label for="admin-user-search">Cari Pengguna (Nama / Email / Desa)</label>
                            <input type="text" id="admin-user-search" class="form-input" placeholder="Ketik nama, email, atau nama desa..." oninput="filterAdminCandidates()">
                            <span class="form-hint" id="admin-candidate-count">Memuat daftar pengguna...</span>
                        </div>
                        <div class="form-col" style="flex: 1.4 1 320px;">
                            <label for="admin-user-select">Pilih Pengguna <span style="color:#ef4444;">*</span></label>
                            <select id="admin-user-select" class="form-input" required>
                                <option value="">-- Pilih Pengguna --</option>
                            </select>
                            <span class="form-hint">Status &amp; data warga pengguna di desanya tetap aman dan tidak berubah.</span>
                        </div>
                    </div>

                    <div class="form-row" style="margin-top: 0.65rem;">
                        <div class="form-col">
                            <label style="display:flex; align-items:flex-start; gap:0.55rem; background:#fffbeb; border:1px solid #fde68a; border-radius:0.5rem; padding:0.65rem 0.8rem; cursor:pointer; font-weight:600; color:#78350f;">
                                <input type="checkbox" id="add-has-superadmin" checked style="margin-top:0.15rem; width:16px; height:16px; accent-color:#d97706;">
                                <span>
                                    <span style="display:block; font-size:0.8rem; font-weight:700;">👑 Akses Super Admin</span>
                                    <span style="display:block; font-size:0.71rem; font-weight:400; color:#92400e; margin-top:2px;">Memberikan role <code>SUPER_ADMIN</code> untuk akses penuh web admin &amp; seluruh menu pusat.</span>
                                </span>
                            </label>
                        </div>
                        <div class="form-col">
                            <label style="display:flex; align-items:flex-start; gap:0.55rem; background:#f0fdf4; border:1px solid #bbf7d0; border-radius:0.5rem; padding:0.65rem 0.8rem; cursor:pointer; font-weight:600; color:#14532d;">
                                <input type="checkbox" id="add-receive-notif" checked style="margin-top:0.15rem; width:16px; height:16px; accent-color:#16a34a;">
                                <span>
                                    <span style="display:block; font-size:0.8rem; font-weight:700;">🔔 Terima Notifikasi Chat &amp; Push (FCM)</span>
                                    <span style="display:block; font-size:0.71rem; font-weight:400; color:#166534; margin-top:2px;">Menerima chat &amp; notifikasi HP saat ada desa baru mendaftar, pembayaran masuk, atau verifikasi—meski login sebagai akun warga.</span>
                                </span>
                            </label>
                        </div>
                    </div>

                    <div style="display:flex; justify-content:flex-end; margin-top:0.75rem;">
                        <button type="submit" id="btn-add-admin-user" class="btn-submit-admin">
                            <span>➕</span> Simpan / Tambahkan Pengguna
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Card Daftar Pengguna Aktif -->
        <div class="settings-card">
            <div class="settings-card-header" style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                <div>
                    <h3 style="font-size:0.95rem; font-weight:700; color:#0f172a; margin:0;">
                        Daftar Pengguna dengan Akses Super Admin / Notifikasi Pusat
                    </h3>
                    <p style="font-size:0.74rem; color:#64748b; margin:0.15rem 0 0 0;">
                        Anda dapat mengaktifkan atau menonaktifkan masing-masing hak akses secara terpisah kapan saja.
                    </p>
                </div>
                <span id="admin-active-badge" class="admin-badge" style="background:#fef3c7; color:#92400e;">0 pengguna</span>
            </div>

            <div style="overflow-x:auto;">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Asal Desa</th>
                            <th style="text-align:center;">Notif HP (FCM)</th>
                            <th style="text-align:center;">Akses Super Admin</th>
                            <th style="text-align:center;">Notifikasi Pusat</th>
                            <th style="text-align:center;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="admin-access-tbody">
                        <tr>
                            <td colspan="6" style="text-align:center; padding:2rem; color:#94a3b8;">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div style="padding:0.75rem 1rem; background:#f8fafc; border-top:1px solid #e2e8f0; font-size:0.74rem; color:#475569; line-height:1.5;">
                <strong>ℹ️ Cara Kerja Notifikasi di Akun Warga:</strong>
                Saat akun warga Anda diaktifkan toggle <strong>Notifikasi Pusat</strong>, setiap ada <em>pendaftaran desa baru</em>, <em>unggah bukti pembayaran</em>, atau <em>verifikasi pembayaran</em>, sistem akan otomatis mengirim <strong>Push Notification (FCM)</strong> ke HP Anda beserta pesan di ruang chat <strong>Appsbee Support</strong> pada aplikasi Jimpitan—tanpa perlu logout atau ganti akun.
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    const DEFAULT_PLAY_STORE_URL = 'https://play.google.com/store/apps/details?id=jimpitan.appsbee.my.id';

    // Perpindahan 3 Tab
    function switchSettingsTab(tabName) {
        const btnWa = document.getElementById('tab-btn-wa');
        const btnVersion = document.getElementById('tab-btn-version');
        const btnAdmin = document.getElementById('tab-btn-admin');
        const contentWa = document.getElementById('tab-content-wa');
        const contentVersion = document.getElementById('tab-content-version');
        const contentAdmin = document.getElementById('tab-content-admin');

        btnWa.className = 'settings-tab-btn';
        btnVersion.className = 'settings-tab-btn';
        if (btnAdmin) btnAdmin.className = 'settings-tab-btn';

        contentWa.style.display = 'none';
        contentVersion.style.display = 'none';
        if (contentAdmin) contentAdmin.style.display = 'none';

        if (tabName === 'wa') {
            btnWa.className = 'settings-tab-btn active-wa';
            contentWa.style.display = 'block';
        } else if (tabName === 'version') {
            btnVersion.className = 'settings-tab-btn active-version';
            contentVersion.style.display = 'block';
        } else if (tabName === 'admin' && contentAdmin) {
            btnAdmin.className = 'settings-tab-btn active-admin';
            contentAdmin.style.display = 'block';
            loadAdminAccessSettings();
        }
    }

    function updateWaToggleStatus(checked) {
        const badge = document.getElementById('wa-badge-status');
        if (checked) {
            badge.innerHTML = '<span style="width: 8px; height: 8px; border-radius: 50%; background: #22c55e;"></span> PENGIRIMAN AKTIF';
            badge.style.background = '#dcfce7';
            badge.style.color = '#15803d';
            badge.style.borderColor = '#86efac';
        } else {
            badge.innerHTML = '<span style="width: 8px; height: 8px; border-radius: 50%; background: #94a3b8;"></span> PENGIRIMAN DIJEDA';
            badge.style.background = '#f1f5f9';
            badge.style.color = '#64748b';
            badge.style.borderColor = '#cbd5e1';
        }
    }

    function togglePasswordVisibility(fieldId, btn) {
        const input = document.getElementById(fieldId);
        if (input.type === 'password') {
            input.type = 'text';
            btn.textContent = '🙈';
        } else {
            input.type = 'password';
            btn.textContent = '👁️';
        }
    }

    // ==========================================
    // 1. LOAD & SAVE WA GROUP SETTINGS
    // ==========================================
    async function loadWaGroupSettings() {
        try {
            const res = await fetch(`<?= base_url('/settings/wa_group') ?>`);
            const json = await res.json();

            if (json.success && json.data) {
                const d = json.data;
                document.getElementById('wa-target-number').value = d.targetNumber || '6285729705810-1505093181@g.us';
                document.getElementById('wa-api-url').value = d.appsbeeUrl || 'https://wa-ab.appsbee.my.id/api/send-message';
                document.getElementById('wa-api-key').value = d.appsbeeApiKey || 'wa-69aa3dbf930020c93f34b83add6374e8';
                document.getElementById('wa-session-id').value = d.sessionId || 'appsbee';

                const isEnabled = (d.isEnabled !== false);
                const chk = document.getElementById('wa-enabled');
                chk.checked = isEnabled;
                updateWaToggleStatus(isEnabled);

                // Populate Desa Dropdown
                const sel = document.getElementById('wa-village-id');
                sel.innerHTML = '';
                if (Array.isArray(d.villages) && d.villages.length > 0) {
                    d.villages.forEach(v => {
                        const opt = document.createElement('option');
                        opt.value = v.id;
                        opt.textContent = `${v.name || v.id} (${v.id})${v.uniqueCode ? ' - Kode: ' + v.uniqueCode : ''}`;
                        if (v.id === d.villageId) opt.selected = true;
                        sel.appendChild(opt);
                    });
                } else {
                    const opt = document.createElement('option');
                    opt.value = d.villageId || 'village_001';
                    opt.textContent = d.villageId || 'village_001';
                    opt.selected = true;
                    sel.appendChild(opt);
                }
            }
        } catch (error) {
            console.error('Error loading WA group settings:', error);
            showToast('Error', 'Gagal memuat pengaturan WhatsApp');
        }
    }

    async function saveWaSettings(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-save-wa');
        btn.disabled = true;
        btn.innerHTML = '<span>⏳</span> Menyimpan...';

        const payload = {
            targetNumber: document.getElementById('wa-target-number').value.trim(),
            appsbeeUrl: document.getElementById('wa-api-url').value.trim(),
            appsbeeApiKey: document.getElementById('wa-api-key').value.trim(),
            sessionId: document.getElementById('wa-session-id').value.trim(),
            villageId: document.getElementById('wa-village-id').value,
            isEnabled: document.getElementById('wa-enabled').checked
        };

        try {
            const res = await fetch(`<?= base_url('/settings/wa_group') ?>`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });
            const json = await res.json();

            if (json.success) {
                showToast('Sukses', json.message || 'Pengaturan WhatsApp Group berhasil disimpan!');
            } else {
                showToast('Gagal', json.message || 'Terjadi kesalahan saat menyimpan pengaturan');
            }
        } catch (error) {
            console.error('Error saving WA settings:', error);
            showToast('Error', 'Koneksi ke backend gagal');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<span>💾</span> Simpan Pengaturan WhatsApp';
        }
    }

    // ==========================================
    // 2. LOAD & SAVE VERSION SETTINGS
    // ==========================================
    async function loadVersionSettings() {
        try {
            const token = (typeof getFreshFirebaseToken === 'function') 
                ? await getFreshFirebaseToken() 
                : (typeof FIREBASE_ID_TOKEN !== 'undefined' ? FIREBASE_ID_TOKEN : (typeof getFirebaseToken === 'function' ? getFirebaseToken() : null));

            const headers = {};
            if (token) headers['Authorization'] = `Bearer ${token}`;

            const res = await fetch(`${API_URL}/config/version`, { headers });
            const json = await res.json();
            
            if (json.success && json.data) {
                document.getElementById('latestVersion').value = json.data.latestVersion || '';
                document.getElementById('minVersion').value = json.data.minVersion || '';
                
                let url = json.data.updateUrl || '';
                if (!url || url.includes('.apk') || url.includes('com.appsbeem.jimpitan')) {
                    url = DEFAULT_PLAY_STORE_URL;
                }
                document.getElementById('updateUrl').value = url;
                
                document.getElementById('releaseNotes').value = json.data.releaseNotes || '';
                document.getElementById('forceUpdate').checked = json.data.forceUpdate === true;
                const notifVal = json.data.showNotification !== undefined ? json.data.showNotification : json.data.showUpdateNotification;
                document.getElementById('showNotification').checked = notifVal !== false;

                if (document.getElementById('reviewerEmail')) {
                    document.getElementById('reviewerEmail').value = json.data.reviewerEmail || '';
                }
                if (document.getElementById('reviewerPassword')) {
                    document.getElementById('reviewerPassword').value = json.data.reviewerPassword || '';
                }
            }
        } catch (error) {
            console.error('Error loading version settings:', error);
        }
    }

    async function saveVersionSettings(e) {
        e.preventDefault();
        const btn = document.getElementById('btn-save-version');
        btn.disabled = true;
        btn.innerHTML = '<span>⏳</span> Menyimpan...';
        
        const payload = {
            latestVersion: document.getElementById('latestVersion').value.trim(),
            minVersion: document.getElementById('minVersion').value.trim(),
            updateUrl: document.getElementById('updateUrl').value.trim() || DEFAULT_PLAY_STORE_URL,
            updateUrlLegacy: '',
            releaseNotes: document.getElementById('releaseNotes').value.trim(),
            forceUpdate: document.getElementById('forceUpdate').checked,
            showNotification: document.getElementById('showNotification').checked,
            reviewerEmail: document.getElementById('reviewerEmail') ? document.getElementById('reviewerEmail').value.trim() : '',
            reviewerPassword: document.getElementById('reviewerPassword') ? document.getElementById('reviewerPassword').value.trim() : ''
        };
        
        try {
            const token = (typeof getFreshFirebaseToken === 'function') 
                ? await getFreshFirebaseToken() 
                : (typeof FIREBASE_ID_TOKEN !== 'undefined' ? FIREBASE_ID_TOKEN : getFirebaseToken());

            const res = await fetch(`${API_URL}/config/version`, {
                method: 'PUT',
                headers: { 
                    'Content-Type': 'application/json',
                    'Authorization': `Bearer ${token}`
                },
                body: JSON.stringify(payload)
            });
            const json = await res.json();
            
            if (json.success) {
                showToast('Sukses', 'Pengaturan versi Play Store berhasil disimpan!');
            } else if (res.status === 401 || res.status === 403) {
                showToast('Sesi Berakhir', json.message || 'Token autentikasi kedaluwarsa. Silakan refresh atau login ulang.');
            } else {
                showToast('Gagal', json.message || 'Terjadi kesalahan saat menyimpan');
            }
        } catch (error) {
            console.error('Error saving settings:', error);
            showToast('Error', 'Koneksi ke server gagal');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<span>💾</span> Simpan Pengaturan Versi';
        }
    }

    // ==========================================
    // 3. AKSES SUPER ADMIN & NOTIFIKASI PUSAT
    // ==========================================
    let adminAccessList = [];
    let adminCandidatesList = [];

    function escapeSettingHtml(str) {
        return String(str ?? '').replace(/[&<>"']/g, s => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[s]));
    }

    async function loadAdminAccessSettings() {
        try {
            const res = await fetch(`<?= base_url('/settings/admin_access') ?>`, { cache: 'no-store' });
            const json = await res.json();

            if (json.success && json.data) {
                adminAccessList = json.data.admins || [];
                adminCandidatesList = json.data.candidates || [];
                renderAdminAccessTable();
                filterAdminCandidates();
            } else {
                showToast('Gagal', json.message || 'Gagal memuat data akses admin.');
            }
        } catch (err) {
            console.error('Error loadAdminAccessSettings:', err);
            document.getElementById('admin-access-tbody').innerHTML =
                `<tr><td colspan="6" style="text-align:center; padding:1.5rem; color:#ef4444;">Gagal memuat data akses admin.</td></tr>`;
        }
    }

    function filterAdminCandidates() {
        const searchEl = document.getElementById('admin-user-search');
        const selectEl = document.getElementById('admin-user-select');
        const countEl = document.getElementById('admin-candidate-count');
        if (!selectEl) return;

        const q = (searchEl ? searchEl.value : '').trim().toLowerCase();
        const prevSelected = selectEl.value;

        const filtered = adminCandidatesList.filter(u => {
            if (!q) return true;
            return (u.name || '').toLowerCase().includes(q)
                || (u.email || '').toLowerCase().includes(q)
                || (u.villageName || '').toLowerCase().includes(q);
        });

        selectEl.innerHTML = `<option value="">-- Pilih Pengguna (${filtered.length} tersedia) --</option>`;
        filtered.forEach(u => {
            const opt = document.createElement('option');
            opt.value = u.uid;
            const emailPart = u.email ? ` — ${u.email}` : '';
            const fcmPart = u.hasFcmToken ? ' [HP Siap Notif]' : '';
            const activeTags = [];
            if (u.hasSuperAdmin) activeTags.push('Super Admin');
            if (u.receiveNotif) activeTags.push('Notif');
            const tagStr = activeTags.length ? ` • (${activeTags.join(' + ')})` : '';
            opt.textContent = `${u.name}${emailPart} [${u.villageName}]${fcmPart}${tagStr}`;
            if (u.uid === prevSelected) opt.selected = true;
            selectEl.appendChild(opt);
        });

        if (countEl) {
            countEl.textContent = `Menampilkan ${filtered.length} dari ${adminCandidatesList.length} pengguna terdaftar.`;
        }
    }

    function renderAdminAccessTable() {
        const tbody = document.getElementById('admin-access-tbody');
        const badge = document.getElementById('admin-active-badge');
        if (badge) badge.textContent = `${adminAccessList.length} pengguna`;

        if (!adminAccessList.length) {
            tbody.innerHTML = `<tr><td colspan="6" style="text-align:center; padding:2rem; color:#94a3b8;">Belum ada pengguna tambahan.</td></tr>`;
            return;
        }

        tbody.innerHTML = adminAccessList.map(u => {
            const safeUid = escapeSettingHtml(u.uid);
            const safeName = escapeSettingHtml(u.name);
            const safeEmail = escapeSettingHtml(u.email || '—');
            const safeVillage = escapeSettingHtml(u.villageName || '—');

            const primaryBadge = u.isPrimary
                ? `<span class="admin-badge" style="background:#fef3c7; color:#92400e; margin-left:0.35rem;">Utama</span>`
                : '';

            const fcmBadge = u.hasFcmToken
                ? `<span class="admin-badge" style="background:#dcfce7; color:#15803d;">● Aktif</span>`
                : `<span class="admin-badge" style="background:#f1f5f9; color:#64748b;">○ Belum Login HP</span>`;

            const disabledAttr = u.isPrimary ? 'disabled title="Akun Super Admin utama selalu aktif"' : '';
            const removeBtn = u.isPrimary
                ? `<span style="color:#94a3b8; font-size:0.75rem;">—</span>`
                : `<button type="button" onclick="removeAdminAccessUser('${safeUid}', '${safeName.replace(/'/g, "\\'")}')" style="padding:0.28rem 0.6rem; border-radius:0.375rem; border:1px solid #fecaca; background:#fff5f5; color:#dc2626; font-size:0.74rem; font-weight:600; cursor:pointer;" title="Cabut semua akses & notifikasi pusat">Hapus</button>`;

            return `
                <tr>
                    <td>
                        <div style="font-weight:700; color:#0f172a;">${safeName}${primaryBadge}</div>
                        <div style="font-size:0.72rem; color:#64748b;">${safeEmail}</div>
                    </td>
                    <td style="font-size:0.76rem; color:#334155;">${safeVillage}</td>
                    <td style="text-align:center;">${fcmBadge}</td>
                    <td style="text-align:center;">
                        <label class="admin-sw">
                            <input type="checkbox" ${u.hasSuperAdmin ? 'checked' : ''} ${disabledAttr}
                                   onchange="toggleAdminFlag('${safeUid}', 'hasSuperAdmin', this.checked)">
                            <span class="admin-sw-slider"></span>
                        </label>
                    </td>
                    <td style="text-align:center;">
                        <label class="admin-sw notif">
                            <input type="checkbox" ${u.receiveNotif ? 'checked' : ''} ${disabledAttr}
                                   onchange="toggleAdminFlag('${safeUid}', 'receiveNotif', this.checked)">
                            <span class="admin-sw-slider"></span>
                        </label>
                    </td>
                    <td style="text-align:center;">${removeBtn}</td>
                </tr>
            `;
        }).join('');
    }

    async function addAdminAccessUser(e) {
        e.preventDefault();
        const uid = document.getElementById('admin-user-select').value;
        const hasSuperAdmin = document.getElementById('add-has-superadmin').checked;
        const receiveNotif = document.getElementById('add-receive-notif').checked;

        if (!uid) {
            showToast('Peringatan', 'Silakan pilih pengguna terlebih dahulu.');
            return;
        }
        if (!hasSuperAdmin && !receiveNotif) {
            showToast('Peringatan', 'Pilih minimal satu opsi (Akses Super Admin atau Terima Notifikasi).');
            return;
        }

        const btn = document.getElementById('btn-add-admin-user');
        btn.disabled = true;
        btn.innerHTML = '<span>⏳</span> Menyimpan...';

        try {
            const res = await fetch(`<?= base_url('/settings/admin_access/save') ?>`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ uid, hasSuperAdmin, receiveNotif })
            });
            const json = await res.json();
            if (json.success) {
                showToast('Sukses', json.message || 'Pengaturan pengguna berhasil disimpan.');
                document.getElementById('admin-user-select').value = '';
                await loadAdminAccessSettings();
            } else {
                showToast('Gagal', json.message || 'Gagal menyimpan pengaturan pengguna.');
            }
        } catch (err) {
            showToast('Error', 'Gagal terhubung ke server.');
        } finally {
            btn.disabled = false;
            btn.innerHTML = '<span>➕</span> Simpan / Tambahkan Pengguna';
        }
    }

    async function toggleAdminFlag(uid, field, checked) {
        const user = adminAccessList.find(u => u.uid === uid);
        if (!user || user.isPrimary) return;

        const payload = {
            uid,
            hasSuperAdmin: field === 'hasSuperAdmin' ? checked : !!user.hasSuperAdmin,
            receiveNotif:  field === 'receiveNotif'  ? checked : !!user.receiveNotif
        };

        try {
            const res = await fetch(`<?= base_url('/settings/admin_access/save') ?>`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const json = await res.json();
            if (json.success) {
                showToast('Disimpan', json.message || 'Hak akses diperbarui.');
                await loadAdminAccessSettings();
            } else {
                showToast('Gagal', json.message || 'Gagal memperbarui hak akses.');
                await loadAdminAccessSettings();
            }
        } catch (err) {
            showToast('Error', 'Gagal terhubung ke server.');
            await loadAdminAccessSettings();
        }
    }

    async function removeAdminAccessUser(uid, name) {
        const confirmRes = await Swal.fire({
            title: 'Cabut Akses & Notifikasi?',
            text: `Pengguna "${name}" tidak lagi memiliki akses Super Admin maupun notifikasi pusat. Data warganya di desa tetap aman.`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Cabut',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444'
        });
        if (!confirmRes.isConfirmed) return;

        try {
            const res = await fetch(`<?= base_url('/settings/admin_access/remove') ?>`, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ uid })
            });
            const json = await res.json();
            if (json.success) {
                showToast('Dihapus', json.message || 'Akses berhasil dicabut.');
                await loadAdminAccessSettings();
            } else {
                showToast('Gagal', json.message || 'Gagal mencabut akses.');
            }
        } catch (err) {
            showToast('Error', 'Gagal terhubung ke server.');
        }
    }

    document.addEventListener('DOMContentLoaded', () => {
        loadWaGroupSettings();
        loadVersionSettings();
        loadAdminAccessSettings();
    });
</script>
<?= $this->endSection() ?>
