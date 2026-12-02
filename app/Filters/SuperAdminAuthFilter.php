<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

/**
 * Filter Autentikasi Super Admin di sisi server PHP (CodeIgniter 4).
 *
 * Memverifikasi Firebase ID Token (header Authorization: Bearer <token> atau X-Admin-Token)
 * ke endpoint /api/auth/verify-superadmin pada jimpitan-server, dengan cache sesi singkat
 * (5 menit) agar respons dashboard tetap cepat dan aman dari akses tanpa login.
 */
class SuperAdminAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $token = $this->extractToken($request);
        if ($token === '') {
            return $this->jsonError(401, 'Token autentikasi Super Admin diperlukan');
        }

        // Cek cache sesi singkat (5 menit) untuk token yang sama agar tidak memanggil Node setiap request
        $tokenHash = hash('sha256', $token);
        try {
            $session = session();
            $cachedHash = (string)$session->get('sa_verified_token_hash');
            $cachedExp  = (int)$session->get('sa_verified_token_exp');
            if ($cachedHash !== '' && hash_equals($cachedHash, $tokenHash) && time() < $cachedExp) {
                return null;
            }
        } catch (\Throwable $e) {
            // Lanjut verifikasi langsung jika session tidak tersedia
        }

        $verifyResult = $this->verifyWithAuthServer($token);
        if (!empty($verifyResult['ok'])) {
            try {
                $session = session();
                $session->set('sa_verified_token_hash', $tokenHash);
                $session->set('sa_verified_token_exp', time() + 300);
            } catch (\Throwable $e) {
                // Abaikan jika session tidak dapat ditulis
            }
            return null;
        }

        $status  = (int)($verifyResult['status'] ?? 401);
        $message = (string)($verifyResult['message'] ?? 'Akses khusus Super Admin');
        return $this->jsonError($status, $message);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada tindakan setelah response
    }

    private function extractToken(RequestInterface $request): string
    {
        $authHeader = '';
        if (method_exists($request, 'getHeaderLine')) {
            $authHeader = trim((string)$request->getHeaderLine('Authorization'));
        }
        if ($authHeader === '' && !empty($_SERVER['HTTP_AUTHORIZATION'])) {
            $authHeader = trim((string)$_SERVER['HTTP_AUTHORIZATION']);
        }
        if ($authHeader === '' && !empty($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) {
            $authHeader = trim((string)$_SERVER['REDIRECT_HTTP_AUTHORIZATION']);
        }

        if (stripos($authHeader, 'Bearer ') === 0) {
            $token = trim(substr($authHeader, 7));
            if ($token !== '' && strtolower($token) !== 'null' && strtolower($token) !== 'undefined') {
                return $token;
            }
        }

        // Fallback header khusus (antisipasi proxy/server yang memotong header Authorization)
        $altToken = '';
        if (method_exists($request, 'getHeaderLine')) {
            $altToken = trim((string)$request->getHeaderLine('X-Admin-Token'));
        }
        if ($altToken === '' && !empty($_SERVER['HTTP_X_ADMIN_TOKEN'])) {
            $altToken = trim((string)$_SERVER['HTTP_X_ADMIN_TOKEN']);
        }
        if ($altToken !== '' && strtolower($altToken) !== 'null' && strtolower($altToken) !== 'undefined') {
            return $altToken;
        }

        return '';
    }

    private function verifyWithAuthServer(string $token): array
    {
        $baseApi = trim((string)(getenv('NODE_API_URL') ?: 'https://jimpitan-server.appsbee.my.id/api'));
        $verifyUrl = rtrim($baseApi, '/') . '/auth/verify-superadmin';

        $ch = curl_init($verifyUrl);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Accept: application/json',
            'Authorization: Bearer ' . $token,
        ]);
        curl_setopt($ch, CURLOPT_TIMEOUT, 8);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 4);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);

        $body     = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200 && is_string($body)) {
            $decoded = json_decode($body, true);
            if (is_array($decoded) && !empty($decoded['success']) && !empty($decoded['isSuperAdmin'])) {
                return ['ok' => true, 'status' => 200];
            }
        }

        if ($httpCode === 401 || $httpCode === 403) {
            $decoded = is_string($body) ? json_decode($body, true) : null;
            $msg = is_array($decoded) && !empty($decoded['message'])
                ? (string)$decoded['message']
                : ($httpCode === 403 ? 'Akses khusus Super Admin' : 'Token tidak valid atau sudah kedaluwarsa');
            return ['ok' => false, 'status' => $httpCode, 'message' => $msg];
        }

        return [
            'ok'      => false,
            'status'  => 503,
            'message' => 'Gagal memverifikasi sesi Super Admin ke server autentikasi',
        ];
    }

    private function jsonError(int $statusCode, string $message): ResponseInterface
    {
        return Services::response()
            ->setStatusCode($statusCode)
            ->setJSON([
                'success' => false,
                'message' => $message,
            ]);
    }
}
