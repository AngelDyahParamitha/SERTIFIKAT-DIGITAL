<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PushController extends Controller
{
    /**
     * Simpan push subscription dari browser.
     * Dipanggil dari JS di layout.blade.php setelah user memberi izin notifikasi.
     */
    public function subscribe(Request $request)
    {
        $request->validate([
            'endpoint'       => 'required|string|url',
            'keys.p256dh'    => 'required|string',
            'keys.auth'      => 'required|string',
        ]);

        try {
            // Simpan atau update subscription berdasarkan endpoint (unik per browser/device)
            PushSubscription::updateOrCreate(
                ['endpoint' => $request->endpoint],
                [
                    'public_key'       => $request->input('keys.p256dh'),
                    'auth_token'       => $request->input('keys.auth'),
                    'content_encoding' => $request->input('contentEncoding', 'aesgcm'),
                ]
            );

            return response()->json(['status' => 'success', 'message' => 'Berhasil mendaftar push notification.']);
        } catch (\Exception $e) {
            Log::error('[Push] Gagal menyimpan subscription: ' . $e->getMessage());
            return response()->json(['status' => 'error', 'message' => 'Gagal mendaftar push notification.'], 500);
        }
    }

    /**
     * Hapus push subscription (ketika user logout atau cabut izin).
     */
    public function unsubscribe(Request $request)
    {
        $request->validate(['endpoint' => 'required|string']);

        PushSubscription::where('endpoint', $request->endpoint)->delete();

        return response()->json(['status' => 'success', 'message' => 'Berhasil berhenti dari push notification.']);
    }
}
