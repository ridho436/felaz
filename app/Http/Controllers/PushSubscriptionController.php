<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PushSubscriptionController extends Controller
{
    public function publicKey(): JsonResponse
    {
        return response()->json([
            'publicKey' => config('services.webpush.public_key'),
        ]);
    }

    public function subscribeAdmin(Request $request): JsonResponse
    {
        $staffId = session('staff_id');

        if (!$staffId) {
            return response()->json([
                'message' => 'Akses tidak diizinkan.',
            ], 401);
        }

        return $this->saveSubscription(
            $request,
            'admin',
            (int) $staffId,
            null
        );
    }

    public function subscribeReporter(Request $request): JsonResponse
    {
        $reportId = session('report_access_id');

        if (!$reportId) {
            return response()->json([
                'message' => 'Akses laporan tidak ditemukan.',
            ], 401);
        }

        $report = Report::whereKey($reportId)
            ->whereNull('access_revoked_at')
            ->where('access_expires_at', '>', now())
            ->first();

        if (!$report) {
            return response()->json([
                'message' => 'Akses laporan sudah tidak aktif.',
            ], 403);
        }

        return $this->saveSubscription(
            $request,
            'reporter',
            null,
            (int) $report->id
        );
    }

    private function saveSubscription(
        Request $request,
        string $recipientType,
        ?int $staffId,
        ?int $reportId
    ): JsonResponse {
        $validated = $request->validate([
            'endpoint' => ['required', 'url', 'max:2048'],
            'keys.p256dh' => ['required', 'string', 'max:255'],
            'keys.auth' => ['required', 'string', 'max:255'],
            'contentEncoding' => ['nullable', 'string', 'max:50'],
        ]);

        PushSubscription::updateOrCreate(
            [
                'endpoint' => $validated['endpoint'],
            ],
            [
                'recipient_type' => $recipientType,
                'staff_id' => $staffId,
                'report_id' => $reportId,
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aes128gcm',
            ]
        );

        return response()->json([
            'message' => 'Notifikasi berhasil diaktifkan.',
        ]);
    }

    public function unsubscribe(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'endpoint' => ['required', 'url', 'max:2048'],
        ]);

        $query = PushSubscription::where(
            'endpoint',
            $validated['endpoint']
        );

        if (session()->has('staff_id')) {
            $query->where('recipient_type', 'admin')
                ->where('staff_id', session('staff_id'));
        } elseif (session()->has('report_access_id')) {
            $query->where('recipient_type', 'reporter')
                ->where('report_id', session('report_access_id'));
        } else {
            return response()->json([
                'message' => 'Akses tidak diizinkan.',
            ], 401);
        }

        $query->delete();

        return response()->json([
            'message' => 'Notifikasi berhasil dinonaktifkan.',
        ]);
    }
}