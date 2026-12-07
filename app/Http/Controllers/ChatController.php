<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ChatController extends Controller
{
    private function getActiveReport(int $reportId): ?object
    {
        return DB::table('reports')
            ->where('id', $reportId)
            ->whereNull('access_revoked_at')
            ->where('access_expires_at', '>', now())
            ->first();
    }

    public function index(): View|RedirectResponse
    {
        $reportId = session('report_access_id');

        if ($reportId === null) {
            return redirect()->route('access-key.index')
                ->withErrors([
                    'chat' => 'Masukkan Access Key terlebih dahulu untuk membuka chat.',
                ]);
        }

        $report = $this->getActiveReport((int) $reportId);

        if ($report === null) {
            session()->forget('report_access_id');

            return redirect()->route('access-key.index')
                ->withErrors([
                    'chat' => 'Masa berlaku Access Key telah berakhir atau akses telah ditutup.',
                ]);
        }

        $messages = DB::table('messages')
            ->where('report_id', $reportId)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return view('chat.index', compact('report', 'messages'));
    }

    public function send(Request $request): JsonResponse|RedirectResponse
    {
        $reportId = session('report_access_id');

        if ($reportId === null) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Silakan masukkan Access Key terlebih dahulu.',
                ], 401);
            }

            return redirect()->route('access-key.index')
                ->withErrors([
                    'chat' => 'Masukkan Access Key terlebih dahulu.',
                ]);
        }

        $report = $this->getActiveReport((int) $reportId);

        if ($report === null) {
            session()->forget('report_access_id');

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Masa berlaku Access Key telah berakhir atau akses telah ditutup.',
                ], 403);
            }

            return redirect()->route('access-key.index')
                ->withErrors([
                    'chat' => 'Masa berlaku Access Key telah berakhir atau akses telah ditutup.',
                ]);
        }

        $validated = $request->validate([
            'message' => ['required', 'string', 'min:1', 'max:2000'],
        ]);

        $saved = DB::transaction(function () use ($reportId, $validated) {
            $activeReport = DB::table('reports')
                ->where('id', $reportId)
                ->whereNull('access_revoked_at')
                ->where('access_expires_at', '>', now())
                ->lockForUpdate()
                ->first();

            if (!$activeReport) {
                return false;
            }

            $isFirstMessage = !DB::table('messages')
                ->where('report_id', $reportId)
                ->where('sender', 'pelapor')
                ->exists();

            $now = now();

            DB::table('messages')->insert([
                'report_id' => $reportId,
                'sender' => 'pelapor',
                'message' => $validated['message'],
                'created_at' => $now,
            ]);

            if ($isFirstMessage) {
                DB::table('messages')->insert([
                    'report_id' => $reportId,
                    'sender' => 'petugas',
                    'message' => "Terima kasih telah berani menyampaikan laporan melalui Felaz.\n\nKami menghargai keberanian Anda untuk bercerita. Laporan dan pesan Anda akan ditinjau oleh petugas MPK.\n\nMohon tunggu sebentar. Admin akan membalas pesan Anda setelah melakukan pemeriksaan.",
                    'created_at' => $now,
                ]);
            }

            return true;
        });

        if (!$saved) {
            session()->forget('report_access_id');

            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Masa berlaku Access Key telah berakhir atau akses telah ditutup.',
                ], 403);
            }

            return redirect()->route('access-key.index')
                ->withErrors([
                    'chat' => 'Masa berlaku Access Key telah berakhir atau akses telah ditutup.',
                ]);
        }

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Pesan berhasil dikirim.',
            ]);
        }

        return redirect()->route('chat.index');
    }

    public function messages(): JsonResponse
    {
        $reportId = session('report_access_id');

        if ($reportId === null) {
            return response()->json([
                'message' => 'Silakan masukkan Access Key terlebih dahulu.',
            ], 401);
        }

        $report = $this->getActiveReport((int) $reportId);

        if ($report === null) {
            session()->forget('report_access_id');

            return response()->json([
                'message' => 'Masa berlaku Access Key telah berakhir atau akses telah ditutup.',
            ], 403);
        }

        $messages = DB::table('messages')
            ->where('report_id', $reportId)
            ->orderBy('created_at')
            ->orderBy('id')
            ->get(['id', 'sender', 'message', 'created_at']);

        return response()->json($messages);
    }
}
