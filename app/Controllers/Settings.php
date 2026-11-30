<?php

namespace App\Controllers;

use Config\Database;

class Settings extends BaseController
{
    private function ensureSettingsTable()
    {
        try {
            $db = Database::connect();
            $db->query("CREATE TABLE IF NOT EXISTS `system_settings` (
                `key` VARCHAR(100) NOT NULL,
                `value` LONGTEXT DEFAULT NULL,
                `description` VARCHAR(255) DEFAULT NULL,
                `createdAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `updatedAt` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                PRIMARY KEY (`key`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;");
        } catch (\Exception $e) {
            // Silently catch
        }
    }

    public function index()
    {
        $data = [
            'title' => 'Pengaturan Sistem & Integrasi'
        ];
        return view('settings/index', $data);
    }

    /**
     * GET /settings/wa_group
     * Mengambil konfigurasi WhatsApp Group dari tabel system_settings
     */
    public function getWaGroupSettings()
    {
        $this->ensureSettingsTable();

        try {
            $db = Database::connect();
            $settings = $db->table('system_settings')->whereIn('key', [
                'WA_GROUP_TARGET_NUMBER',
                'WA_API_URL',
                'WA_API_KEY',
                'WA_SESSION_ID',
                'WA_GROUP_VILLAGE_ID',
                'WA_GROUP_NOTIFICATION_ENABLED'
            ])->get()->getResultArray();

            $map = [];
            foreach ($settings as $s) {
                $map[$s['key']] = $s['value'];
            }

            // Ambil daftar desa aktif untuk opsi dropdown
            $villages = [];
            try {
                $villages = $db->table('villages')->select('id, name, uniqueCode')->orderBy('name', 'ASC')->get()->getResultArray();
            } catch (\Exception $ex) {}

            return $this->response->setJSON([
                'success' => true,
                'data'    => [
                    'targetNumber'  => $map['WA_GROUP_TARGET_NUMBER'] ?? '6285729705810-1505093181@g.us',
                    'appsbeeUrl'    => $map['WA_API_URL'] ?? 'https://wa-ab.appsbee.my.id/api/send-message',
                    'appsbeeApiKey' => $map['WA_API_KEY'] ?? 'wa-69aa3dbf930020c93f34b83add6374e8',
                    'sessionId'     => $map['WA_SESSION_ID'] ?? 'appsbee',
                    'villageId'     => $map['WA_GROUP_VILLAGE_ID'] ?? 'village_001',
                    'isEnabled'     => isset($map['WA_GROUP_NOTIFICATION_ENABLED']) ? ($map['WA_GROUP_NOTIFICATION_ENABLED'] === '1' || $map['WA_GROUP_NOTIFICATION_ENABLED'] === 'true') : true,
                    'villages'      => $villages
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * POST|PUT /settings/wa_group
     * Menyimpan konfigurasi WhatsApp Group ke tabel system_settings
     */
    public function saveWaGroupSettings()
    {
        $this->ensureSettingsTable();

        try {
            $raw = $this->request->getJSON(true) ?? $this->request->getPost();

            $targetNumber  = trim((string)($raw['targetNumber'] ?? '6285729705810-1505093181@g.us'));
            $appsbeeUrl    = trim((string)($raw['appsbeeUrl'] ?? 'https://wa-ab.appsbee.my.id/api/send-message'));
            $appsbeeApiKey = trim((string)($raw['appsbeeApiKey'] ?? 'wa-69aa3dbf930020c93f34b83add6374e8'));
            $sessionId     = trim((string)($raw['sessionId'] ?? 'appsbee'));
            $villageId     = trim((string)($raw['villageId'] ?? 'village_001'));
            $isEnabled     = (!empty($raw['isEnabled']) && ($raw['isEnabled'] === true || $raw['isEnabled'] === '1' || $raw['isEnabled'] === 1)) ? '1' : '0';

            $db = Database::connect();

            $pairs = [
                'WA_GROUP_TARGET_NUMBER' => [
                    'value' => $targetNumber,
                    'desc'  => 'Nomor / JID WhatsApp Group Tujuan Notifikasi Auto Jimpitan'
                ],
                'WA_API_URL' => [
                    'value' => $appsbeeUrl,
                    'desc'  => 'URL Endpoint Gateway Appsbee WhatsApp'
                ],
                'WA_API_KEY' => [
                    'value' => $appsbeeApiKey,
                    'desc'  => 'API Key Gateway Appsbee WhatsApp'
                ],
                'WA_SESSION_ID' => [
                    'value' => $sessionId,
                    'desc'  => 'Session ID / Device Pengirim WhatsApp'
                ],
                'WA_GROUP_VILLAGE_ID' => [
                    'value' => $villageId,
                    'desc'  => 'ID Desa untuk Chat Group Aplikasi Jimpitan'
                ],
                'WA_GROUP_NOTIFICATION_ENABLED' => [
                    'value' => $isEnabled,
                    'desc'  => 'Status Aktif Notifikasi Otomatis ke WA Group (1: Aktif, 0: Nonaktif)'
                ],
            ];

            foreach ($pairs as $key => $item) {
                $existing = $db->table('system_settings')->where('key', $key)->get()->getRowArray();
                if ($existing) {
                    $db->table('system_settings')->where('key', $key)->update([
                        'value'     => $item['value'],
                        'updatedAt' => date('Y-m-d H:i:s')
                    ]);
                } else {
                    $db->table('system_settings')->insert([
                        'key'         => $key,
                        'value'       => $item['value'],
                        'description' => $item['desc'],
                        'createdAt'   => date('Y-m-d H:i:s'),
                        'updatedAt'   => date('Y-m-d H:i:s')
                    ]);
                }
            }

            return $this->response->setJSON([
                'success' => true,
                'message' => 'Pengaturan notifikasi WhatsApp Group berhasil disimpan ke database system_settings'
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * Helper: membaca daftar UID penerima notifikasi pusat dari system_settings
     */
    private function getAdminNotifUids($db): array
    {
        $row = $db->table('system_settings')->where('key', 'ADMIN_NOTIFICATION_UIDS')->get()->getRowArray();
        if (!$row || empty($row['value'])) {
            return [];
        }
        $decoded = json_decode((string)$row['value'], true);
        if (is_array($decoded)) {
            return array_values(array_unique(array_filter(array_map('trim', $decoded))));
        }
        return array_values(array_unique(array_filter(array_map('trim', explode(',', (string)$row['value'])))));
    }

    /**
     * Helper: menyimpan daftar UID penerima notifikasi pusat ke system_settings
     */
    private function saveAdminNotifUids($db, array $uids): void
    {
        $clean = array_values(array_unique(array_filter(array_map('trim', $uids))));
        $jsonValue = json_encode($clean);
        $now = date('Y-m-d H:i:s');

        $existing = $db->table('system_settings')->where('key', 'ADMIN_NOTIFICATION_UIDS')->get()->getRowArray();
        if ($existing) {
            $db->table('system_settings')->where('key', 'ADMIN_NOTIFICATION_UIDS')->update([
                'value'     => $jsonValue,
                'updatedAt' => $now
            ]);
        } else {
            $db->table('system_settings')->insert([
                'key'         => 'ADMIN_NOTIFICATION_UIDS',
                'value'       => $jsonValue,
                'description' => 'Daftar UID pengguna penerima notifikasi pusat (daftar desa baru, pembayaran, verifikasi)',
                'createdAt'   => $now,
                'updatedAt'   => $now
            ]);
        }
    }

    /**
     * GET /settings/admin_access
     * Mengambil daftar user yang punya akses Super Admin / penerima notifikasi pusat + daftar kandidat user
     */
    public function getAdminAccessSettings()
    {
        $this->ensureSettingsTable();
        $primaryEmail = 'appsbeem@gmail.com';

        try {
            $db = Database::connect();

            // Peta nama desa
            $villageMap = [];
            try {
                $vRows = $db->table('villages')->select('id, name')->get()->getResultArray();
                foreach ($vRows as $v) {
                    $villageMap[$v['id']] = $v['name'];
                }
            } catch (\Exception $ex) {}

            // Daftar UID dengan role SUPER_ADMIN
            $superAdminUids = [];
            try {
                $roleRows = $db->table('roles')
                    ->select('userId')
                    ->where('name', 'SUPER_ADMIN')
                    ->where('userId IS NOT NULL', null, false)
                    ->get()->getResultArray();
                foreach ($roleRows as $r) {
                    if (!empty($r['userId'])) {
                        $superAdminUids[$r['userId']] = true;
                    }
                }
            } catch (\Exception $ex) {}

            // Daftar UID penerima notifikasi pusat tambahan
            $notifUids = $this->getAdminNotifUids($db);
            $notifUidSet = array_flip($notifUids);

            // Ambil semua user terdaftar (kecuali SYSTEM_BOT & dummy SUPER_ADMIN)
            $userRows = $db->table('users')
                ->select('uid, name, email, villageId, status, fcmToken, foto, photoUrl')
                ->whereNotIn('uid', ['SYSTEM_BOT', 'SUPER_ADMIN'])
                ->orderBy('name', 'ASC')
                ->get()->getResultArray();

            $admins = [];
            $candidates = [];

            foreach ($userRows as $u) {
                $uid = (string)($u['uid'] ?? '');
                if ($uid === '') continue;

                $email = (string)($u['email'] ?? '');
                $isPrimary = (strtolower(trim($email)) === $primaryEmail);
                $hasSuperAdmin = $isPrimary || isset($superAdminUids[$uid]);
                $receiveNotif = $isPrimary || isset($notifUidSet[$uid]);
                $vId = $u['villageId'] ?? null;
                $vName = ($vId && isset($villageMap[$vId])) ? $villageMap[$vId] : ($vId ?: 'Pusat (Tanpa Desa)');
                $hasFcm = !empty(trim((string)($u['fcmToken'] ?? '')));

                $item = [
                    'uid'           => $uid,
                    'name'          => $u['name'] ?: ($email ?: $uid),
                    'email'         => $email,
                    'villageId'     => $vId,
                    'villageName'   => $vName,
                    'status'        => $u['status'] ?? 'ACTIVE',
                    'isPrimary'     => $isPrimary,
                    'hasSuperAdmin' => $hasSuperAdmin,
                    'receiveNotif'  => $receiveNotif,
                    'hasFcmToken'   => $hasFcm,
                ];

                if ($hasSuperAdmin || $receiveNotif) {
                    $admins[] = $item;
                }

                // Semua user non-utama tersedia di daftar pencarian untuk ditambahkan/diubah
                if (!$isPrimary) {
                    $candidates[] = $item;
                }
            }

            // Urutkan: Super Admin utama paling atas, lalu berdasarkan nama
            usort($admins, function ($a, $b) {
                if ($a['isPrimary'] !== $b['isPrimary']) {
                    return $a['isPrimary'] ? -1 : 1;
                }
                return strcasecmp($a['name'], $b['name']);
            });

            return $this->response->setJSON([
                'success' => true,
                'data'    => [
                    'primaryEmail' => $primaryEmail,
                    'admins'       => $admins,
                    'candidates'   => $candidates
                ]
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * POST|PUT /settings/admin_access/save
     * Menyimpan toggle hak akses SUPER_ADMIN dan/atau penerima notifikasi pusat untuk seorang user
     */
    public function saveAdminAccessUser()
    {
        $this->ensureSettingsTable();
        $primaryEmail = 'appsbeem@gmail.com';

        try {
            $raw = $this->request->getJSON(true) ?? $this->request->getPost();
            $uid = trim((string)($raw['uid'] ?? ''));
            $hasSuperAdmin = !empty($raw['hasSuperAdmin']) && ($raw['hasSuperAdmin'] === true || $raw['hasSuperAdmin'] === '1' || $raw['hasSuperAdmin'] === 1 || $raw['hasSuperAdmin'] === 'true');
            $receiveNotif  = !empty($raw['receiveNotif']) && ($raw['receiveNotif'] === true || $raw['receiveNotif'] === '1' || $raw['receiveNotif'] === 1 || $raw['receiveNotif'] === 'true');

            if ($uid === '') {
                return $this->response->setStatusCode(400)->setJSON([
                    'success' => false,
                    'message' => 'Pengguna harus dipilih terlebih dahulu.'
                ]);
            }

            $db = Database::connect();
            $user = $db->table('users')->where('uid', $uid)->get()->getRowArray();
            if (!$user) {
                return $this->response->setStatusCode(404)->setJSON([
                    'success' => false,
                    'message' => 'Data pengguna tidak ditemukan di database.'
                ]);
            }

            $isPrimary = (strtolower(trim((string)($user['email'] ?? ''))) === $primaryEmail);
            if ($isPrimary) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success' => false,
                    'message' => 'Akun Super Admin utama tidak dapat diubah atau dinonaktifkan.'
                ]);
            }

            // 1. Kelola role SUPER_ADMIN pada tabel roles (tidak menyentuh role warga/desa lain)
            $existingRole = $db->table('roles')
                ->where('userId', $uid)
                ->where('name', 'SUPER_ADMIN')
                ->get()->getRowArray();

            if ($hasSuperAdmin) {
                if (!$existingRole) {
                    $db->table('roles')->insert([
                        'id'        => 'role_superadmin_' . $uid,
                        'name'      => 'SUPER_ADMIN',
                        'userId'    => $uid,
                        'villageId' => null,
                        'createdAt' => date('Y-m-d H:i:s')
                    ]);
                }
            } else {
                if ($existingRole) {
                    $db->table('roles')
                        ->where('userId', $uid)
                        ->where('name', 'SUPER_ADMIN')
                        ->delete();
                }
            }

            // 2. Kelola daftar penerima notifikasi pusat di system_settings (ADMIN_NOTIFICATION_UIDS)
            $notifUids = $this->getAdminNotifUids($db);
            if ($receiveNotif) {
                if (!in_array($uid, $notifUids, true)) {
                    $notifUids[] = $uid;
                }
            } else {
                $notifUids = array_values(array_filter($notifUids, fn($id) => $id !== $uid));
            }
            $this->saveAdminNotifUids($db, $notifUids);

            $userName = $user['name'] ?: ($user['email'] ?: $uid);
            return $this->response->setJSON([
                'success' => true,
                'message' => "Pengaturan untuk {$userName} berhasil disimpan."
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    /**
     * POST|DELETE /settings/admin_access/remove
     * Mencabut akses SUPER_ADMIN dan menghapus user dari penerima notifikasi pusat
     */
    public function removeAdminAccessUser()
    {
        $this->ensureSettingsTable();
        $primaryEmail = 'appsbeem@gmail.com';

        try {
            $raw = $this->request->getJSON(true) ?? $this->request->getPost();
            $uid = trim((string)($raw['uid'] ?? ''));

            if ($uid === '') {
                return $this->response->setStatusCode(400)->setJSON([
                    'success' => false,
                    'message' => 'UID pengguna diperlukan.'
                ]);
            }

            $db = Database::connect();
            $user = $db->table('users')->where('uid', $uid)->get()->getRowArray();
            if ($user && strtolower(trim((string)($user['email'] ?? ''))) === $primaryEmail) {
                return $this->response->setStatusCode(400)->setJSON([
                    'success' => false,
                    'message' => 'Akun Super Admin utama tidak dapat dihapus.'
                ]);
            }

            $db->table('roles')->where('userId', $uid)->where('name', 'SUPER_ADMIN')->delete();

            $notifUids = $this->getAdminNotifUids($db);
            $notifUids = array_values(array_filter($notifUids, fn($id) => $id !== $uid));
            $this->saveAdminNotifUids($db, $notifUids);

            $userName = ($user && !empty($user['name'])) ? $user['name'] : $uid;
            return $this->response->setJSON([
                'success' => true,
                'message' => "Akses & notifikasi pusat untuk {$userName} berhasil dicabut."
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
