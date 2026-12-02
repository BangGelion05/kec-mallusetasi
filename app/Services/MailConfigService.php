<?php

namespace App\Services;

use App\Models\Profile;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class MailConfigService
{
    /**
     * Tentukan alamat email tujuan resmi instansi kecamatan.
     */
    public function resolveTargetEmail(?Profile $profile = null): string
    {
        $profile ??= Profile::first();

        return $profile?->email_kantor
            ?: ($profile?->settings['contact_email'] ?? 'kecmaltas@gmail.com');
    }

    /**
     * Terapkan konfigurasi SMTP dinamis dari Pengaturan Admin bila tersedia.
     * Tidak menimpa driver non-SMTP (seperti 'array' saat PHPUnit atau 'log').
     */
    public function applyDynamicSmtpConfig(?Profile $profile = null, bool $force = false): void
    {
        if (! $force && (app()->runningUnitTests() || config('mail.default') !== 'smtp')) {
            return;
        }

        $resolved = $this->resolveSmtpCredentials($profile);
        if (empty($resolved['password']) && empty($resolved['username'])) {
            return;
        }

        $port = (int) ($resolved['port'] ?: 587);
        $scheme = $port === 465 ? 'smtps' : 'smtp';

        config([
            'mail.default' => 'smtp',
            'mail.mailers.smtp.host' => $resolved['host'] ?: 'smtp.gmail.com',
            'mail.mailers.smtp.port' => $port,
            'mail.mailers.smtp.scheme' => $scheme,
            'mail.mailers.smtp.username' => $resolved['username'],
            'mail.mailers.smtp.password' => $resolved['password'],
            'mail.from.address' => $resolved['from_address'] ?: $resolved['username'],
            'mail.from.name' => $resolved['from_name'] ?: config('app.name', 'Kecamatan Mallusetasi'),
        ]);

        Mail::purge('smtp');
    }

    /**
     * Periksa apakah kredensial Sandi Aplikasi SMTP tersedia.
     */
    public function hasSmtpPassword(?Profile $profile = null): bool
    {
        $resolved = $this->resolveSmtpCredentials($profile);

        return trim((string) ($resolved['password'] ?? '')) !== '';
    }

    /**
     * Ringkasan status SMTP untuk ditampilkan di halaman Pengaturan Admin.
     */
    public function getStatusSummary(?Profile $profile = null): array
    {
        $profile ??= Profile::first();
        $resolved = $this->resolveSmtpCredentials($profile);

        return [
            'mailer' => config('mail.default'),
            'has_password' => trim((string) ($resolved['password'] ?? '')) !== '',
            'source' => $resolved['source'],
            'host' => $resolved['host'],
            'port' => $resolved['port'],
            'username' => $resolved['username'],
            'from_address' => $resolved['from_address'],
            'target_email' => $this->resolveTargetEmail($profile),
        ];
    }

    /**
     * Enkripsi Sandi Aplikasi Google sebelum disimpan di database.
     */
    public function encryptPassword(string $rawPassword): string
    {
        $normalized = preg_replace('/\s+/', '', trim($rawPassword)) ?? trim($rawPassword);

        return Crypt::encryptString($normalized);
    }

    /**
     * Terjemahkan pesan galat SMTP menjadi keterangan yang mudah dipahami admin.
     */
    public function formatDiagnosticError(\Throwable $e): string
    {
        $msg = $e->getMessage();

        if (str_contains($msg, '535') || stripos($msg, 'Username and Password not accepted') !== false || stripos($msg, 'BadCredentials') !== false) {
            return 'Autentikasi Gmail ditolak (535). Pastikan 2-Step Verification aktif pada akun Gmail dan gunakan 16 digit Google App Password (Sandi Aplikasi), bukan password login biasa.';
        }

        if (stripos($msg, 'Connection could not be established') !== false || stripos($msg, 'timed out') !== false) {
            return 'Koneksi ke server SMTP Gmail gagal atau timeout. Periksa koneksi internet dan firewall port 587/465.';
        }

        return 'Galat SMTP: ' . $msg;
    }

    /**
     * Ambil kredensial SMTP efektif dari Pengaturan Admin (terenkripsi) atau .env.
     */
    private function resolveSmtpCredentials(?Profile $profile = null): array
    {
        $profile ??= Profile::first();
        $settings = $profile?->settings ?? [];

        $envHost = trim((string) config('mail.mailers.smtp.host', 'smtp.gmail.com'));
        $envPort = (int) config('mail.mailers.smtp.port', 587);
        $envUsername = trim((string) config('mail.mailers.smtp.username', ''));
        $envPassword = trim((string) config('mail.mailers.smtp.password', ''));
        $envFrom = trim((string) config('mail.from.address', ''));

        $dbPassword = '';
        if (! empty($settings['smtp_app_password_enc'])) {
            try {
                $dbPassword = trim((string) Crypt::decryptString($settings['smtp_app_password_enc']));
            } catch (\Throwable $e) {
                Log::warning('[MailConfig] Gagal mendekripsi Sandi Aplikasi SMTP tersimpan: ' . $e->getMessage());
            }
        }

        $dbHost = trim((string) ($settings['smtp_host'] ?? ''));
        $dbPort = ! empty($settings['smtp_port']) ? (int) $settings['smtp_port'] : null;
        $dbUsername = trim((string) ($settings['smtp_username'] ?? ''));

        $effectivePassword = $dbPassword !== '' ? $dbPassword : $envPassword;
        $source = $dbPassword !== '' ? 'settings' : ($envPassword !== '' ? 'env' : 'missing');

        $effectiveUsername = $dbUsername !== '' ? $dbUsername : ($envUsername !== '' ? $envUsername : 'kecmaltas@gmail.com');

        return [
            'host' => $dbHost !== '' ? $dbHost : ($envHost !== '' ? $envHost : 'smtp.gmail.com'),
            'port' => $dbPort ?: ($envPort ?: 587),
            'username' => $effectiveUsername,
            'password' => $effectivePassword,
            'from_address' => $effectiveUsername !== '' ? $effectiveUsername : ($envFrom !== '' ? $envFrom : 'kecmaltas@gmail.com'),
            'from_name' => $settings['app_name'] ?? config('mail.from.name', 'Kecamatan Mallusetasi'),
            'source' => $source,
        ];
    }
}
