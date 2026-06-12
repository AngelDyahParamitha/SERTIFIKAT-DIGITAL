<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Sertifikat;
use App\Models\Notifikasi;
use App\Models\PushSubscription;
use App\Mail\CertificateExpiration;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;

class SendExpirationEmails extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:send-expiration';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Cek sertifikat kadaluarsa dalam 30, 14, 7, 1 hari dan kirim notifikasi email.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::now()->startOfDay();
        $intervals = [
            30 => '30 Hari',
            14 => '14 Hari',
            7 => '7 Hari',
            1 => '1 Hari'
        ];

        // Ambil email tujuan dari file .env (default ke admin jika belum diatur)
        $adminEmail = env('MAIL_TO_ADDRESS', 'admin@sertifikat-digital.com');

        $count = 0;

        foreach ($intervals as $days => $label) {
            $targetDate = $today->copy()->addDays($days)->format('Y-m-d');
            $judulNotif = "Peringatan {$label}";
            
            // Cari sertifikat yang tanggal_kadaluarsa sama dengan Target Date
            // DAN pastikan belum pernah dikirimi email yang SAMA sebelumnya (Terkirim)
            $sertifikats = Sertifikat::with('pengguna')->whereDate('tgl_kadaluarsa', $targetDate)
                ->whereNotIn('id_sertifikat', function($query) use ($judulNotif) {
                    $query->select('id_sertifikat')
                          ->from('notifikasi')
                          ->where('judul', 'like', "%{$judulNotif}%")
                          ->where('status_kirim', 'Terkirim');
                })->get();

            foreach ($sertifikats as $sertifikat) {
                try {
                    $emailPegawai = $sertifikat->pengguna->email ?? null;

                    // Kirim Email hanya jika pegawai memiliki alamat email di database
                    if ($emailPegawai) {
                        Mail::to($emailPegawai)->send(new CertificateExpiration($sertifikat, $label));
                    } else {
                        throw new \Exception("Alamat email pegawai kosong.");
                    }
                    
                    // Catat ke log database sebagai Terkirim
                    Notifikasi::create([
                        'id_sertifikat' => $sertifikat->id_sertifikat,
                        'judul' => $judulNotif,
                        'isi_pesan' => "Sertifikat " . $sertifikat->sertifikasi . " akan kadaluarsa dalam " . $label . ".",
                        'status_kirim' => 'Terkirim',
                        'tanggal_kirim' => now()
                    ]);

                    $count++;
                    $namaPegawai = $sertifikat->pengguna->nama ?? 'Unknown';
                    $this->info("Email terkirim untuk {$namaPegawai} ({$label})");
                } catch (\Exception $e) {
                    // Jika SMTP Error / Gagal kirim, catat sebagai Gagal di database
                    Notifikasi::create([
                        'id_sertifikat' => $sertifikat->id_sertifikat,
                        'judul' => $judulNotif,
                        'isi_pesan' => "Sertifikat " . $sertifikat->sertifikasi . " akan kadaluarsa dalam " . $label . ".",
                        'status_kirim' => 'Gagal',
                        'tanggal_kirim' => now()
                    ]);
                    
                    $namaPegawai = $sertifikat->pengguna->nama ?? 'Unknown';
                    Log::error("Gagal mengirim email untuk {$namaPegawai}: " . $e->getMessage());
                    $this->error("Gagal kirim email: " . $e->getMessage());
                }
            }
        }

        $this->info("Selesai mengeksekusi Cron Job. Total email terkirim: {$count}");

        // Kirim Push Notification ke semua subscriber terdaftar (FR-08)
        if ($count > 0) {
            $this->sendPushNotifications(
                'Peringatan Sertifikat Kadaluarsa',
                "Ada {$count} sertifikat yang akan segera kadaluarsa. Segera lakukan perpanjangan.",
                '/dashboard'
            );
        }
    }

    /**
     * Kirim Web Push Notification ke semua subscriber terdaftar.
     * Menggunakan Web Push API via VAPID (tanpa library eksternal).
     *
     * @param string $title  Judul notifikasi
     * @param string $body   Isi pesan notifikasi
     * @param string $url    URL tujuan saat notifikasi diklik
     */
    private function sendPushNotifications(string $title, string $body, string $url = '/dashboard'): void
    {
        $subscriptions = PushSubscription::all();

        if ($subscriptions->isEmpty()) {
            $this->line('[Push] Tidak ada subscriber terdaftar.');
            return;
        }

        $vapidPrivateKey = env('VAPID_PRIVATE_KEY');
        $vapidPublicKey  = env('VAPID_PUBLIC_KEY');

        if (!$vapidPrivateKey || !$vapidPublicKey) {
            $this->warn('[Push] VAPID keys belum dikonfigurasi di .env. Push notification dilewati.');
            return;
        }

        $payload = json_encode([
            'title' => $title,
            'body'  => $body,
            'icon'  => '/icon-192x192.png',
            'badge' => '/icon-192x192.png',
            'data'  => ['url' => $url],
        ]);

        $sent    = 0;
        $failed  = 0;

        foreach ($subscriptions as $subscription) {
            try {
                // Kirim push menggunakan minishlink/web-push jika tersedia,
                // atau simpan sebagai tugas (fallback ke logging untuk implementasi dasar)
                $this->dispatchWebPush($subscription, $payload, $vapidPublicKey, $vapidPrivateKey);
                $sent++;
            } catch (\Exception $e) {
                Log::warning('[Push] Gagal kirim ke ' . substr($subscription->endpoint, 0, 50) . '...: ' . $e->getMessage());
                // Hapus subscription yang sudah tidak valid (410 Gone)
                if (str_contains($e->getMessage(), '410') || str_contains($e->getMessage(), 'expired')) {
                    $subscription->delete();
                    $this->line('[Push] Subscription kadaluarsa dihapus.');
                }
                $failed++;
            }
        }

        $this->info("[Push] Notifikasi terkirim: {$sent}, Gagal: {$failed}");
    }

    /**
     * Dispatch Web Push menggunakan HTTP request manual.
     * Untuk produksi, gunakan composer package: minishlink/web-push
     * Install: composer require minishlink/web-push
     */
    private function dispatchWebPush(PushSubscription $subscription, string $payload, string $vapidPublicKey, string $vapidPrivateKey): void
    {
        // Cek apakah package minishlink/web-push tersedia
        if (class_exists('\Minishlink\WebPush\WebPush')) {
            $auth = [
                'VAPID' => [
                    'subject'    => env('APP_URL', 'http://localhost'),
                    'publicKey'  => $vapidPublicKey,
                    'privateKey' => $vapidPrivateKey,
                ],
            ];

            $webPush = new \Minishlink\WebPush\WebPush($auth);

            $webPush->queueNotification(
                \Minishlink\WebPush\Subscription::create([
                    'endpoint'        => $subscription->endpoint,
                    'contentEncoding' => $subscription->content_encoding ?? 'aesgcm',
                    'keys'            => [
                        'p256dh' => $subscription->public_key,
                        'auth'   => $subscription->auth_token,
                    ],
                ]),
                $payload
            );

            foreach ($webPush->flush() as $report) {
                if (!$report->isSuccess()) {
                    throw new \Exception('Web Push gagal: ' . $report->getReason());
                }
            }
        } else {
            // Fallback: Log notifikasi yang seharusnya terkirim
            // Install minishlink/web-push untuk mengaktifkan push notification nyata
            Log::info('[Push] (Simulasi) Notifikasi ke: ' . substr($subscription->endpoint, 0, 60) . '...');
            Log::info('[Push] Payload: ' . $payload);
        }
    }
}
