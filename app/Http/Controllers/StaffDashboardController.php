<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;
use App\Events\MessageSent;
use App\Models\Report;
use App\Models\Message;
use App\Services\PushNotificationService;

class StaffDashboardController extends Controller
{
    public function index()
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $total = Report::count();
        $totalChat = Message::distinct()->count('report_id');
        $baru = Report::where('status', 'baru')->count();
        $ditinjau = Report::where('status', 'ditinjau')->count();
        $ditindaklanjuti = Report::where('status', 'ditindaklanjuti')->count();
        $selesai = Report::where('status', 'selesai')->count();

        $search = request('search');
        $status = request('status');
        $sort = request('sort', 'terbaru');
        $perPage = (int) request('per_page', 10);

        if (!in_array($perPage, [10, 25, 50])) {
            $perPage = 10;
        }

        $query = Report::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('report_code', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (in_array($status, [
            'baru',
            'ditinjau',
            'ditindaklanjuti',
            'selesai',
        ])) {
            $query->where('status', $status);
        }

        if ($sort === 'terlama') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'kode_az') {
            $query->orderBy('report_code', 'asc');
        } elseif ($sort === 'kode_za') {
            $query->orderBy('report_code', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $reports = $query->paginate($perPage)->withQueryString();

        return view('staff.dashboard', compact(
            'reports',
            'total',
            'totalChat',
            'baru',
            'ditinjau',
            'ditindaklanjuti',
            'selesai',
            'search',
            'status',
            'sort',
            'perPage'
        ));
    }

    public function updateStatus(Request $request, $report)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = Report::find($report);

        if (!$reportData) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        $validated = $request->validate([
            'status' => 'required|in:baru,ditinjau,ditindaklanjuti,selesai',
        ]);

        $reportData->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('staff.dashboard')
            ->with('success', 'Status laporan berhasil diperbarui.');
    }

    public function extendAccess($report)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = Report::find($report);

        if (!$reportData) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        if ($reportData->status === 'selesai') {
            return back()->with('error', 'Akses tidak dapat diperpanjang karena laporan sudah selesai.');
        }

        $now = now();

        if (
            !$reportData->access_revoked_at &&
            $reportData->access_expires_at &&
            $reportData->access_expires_at->greaterThan($now)
        ) {
            $newExpiry = $reportData->access_expires_at->copy()->addDays(7);
        } else {
            $newExpiry = $now->copy()->addDays(7);
        }

        $reportData->update([
            'access_expires_at' => $newExpiry,
            'access_revoked_at' => null,
        ]);

        return back()->with('success', 'Akses chat berhasil diperpanjang selama 7 hari.');
    }

    public function revokeAccess($report)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = Report::find($report);

        if (!$reportData) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        $reportData->update([
            'access_revoked_at' => now(),
        ]);

        return back()->with('success', 'Akses chat berhasil ditutup.');
    }

    public function destroy($report)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = Report::find($report);

        if (!$reportData) {
            return redirect()
                ->route('staff.dashboard')
                ->with('error', 'Laporan tidak ditemukan.');
        }

        DB::transaction(function () use ($reportData) {
            $reportData->messages()->delete();
            $reportData->delete();
        });

        return redirect()
            ->route('staff.dashboard')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    public function destroyChat($report)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = Report::find($report);

        if (!$reportData) {
            return redirect()
                ->route('staff.chat')
                ->with('error', 'Laporan tidak ditemukan.');
        }

        $reportData->messages()->delete();

        return redirect()
            ->route('staff.chat')
            ->with('success', 'Riwayat chat berhasil dihapus.');
    }

    public function trash()
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $deletedReports = Report::onlyTrashed()
            ->withCount([
                'messages as deleted_messages_count' => function ($query) {
                    $query->onlyTrashed();
                },
            ])
            ->orderByDesc('deleted_at')
            ->get();

        $deletedChats = Report::query()
            ->whereHas('messages', function ($query) {
                $query->onlyTrashed();
            })
            ->withCount([
                'messages as deleted_messages_count' => function ($query) {
                    $query->onlyTrashed();
                },
            ])
            ->orderByDesc('created_at')
            ->get();

        return view('staff.trash', compact(
            'deletedReports',
            'deletedChats'
        ));
    }

    public function restore($report)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = Report::onlyTrashed()->find($report);

        if (!$reportData) {
            return back()->with('error', 'Laporan tidak ditemukan di Sampah.');
        }

        DB::transaction(function () use ($reportData) {
            $reportData->restore();

            $reportData->messages()
                ->withTrashed()
                ->restore();
        });

        return back()->with('success', 'Laporan dan riwayat chat berhasil dipulihkan.');
    }

    public function restoreChat($report)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = Report::find($report);

        if (!$reportData) {
            return back()->with('error', 'Laporan tidak ditemukan.');
        }

        $restored = Message::onlyTrashed()
            ->where('report_id', $reportData->id)
            ->restore();

        if (!$restored) {
            return back()->with('error', 'Tidak ada riwayat chat yang perlu dipulihkan.');
        }

        return back()->with('success', 'Riwayat chat berhasil dipulihkan.');
    }

    public function bulkRestore(Request $request)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $validated = $request->validate([
            'selected_ids' => 'required|array|min:1',
            'selected_ids.*' => 'required|integer|distinct|exists:reports,id',
        ]);

        $reports = Report::onlyTrashed()
            ->whereIn('id', $validated['selected_ids'])
            ->get();

        if ($reports->isEmpty()) {
            return back()->with('error', 'Tidak ada laporan yang dapat dipulihkan.');
        }

        DB::transaction(function () use ($reports) {
            foreach ($reports as $report) {
                $report->restore();

                $report->messages()
                    ->withTrashed()
                    ->restore();
            }
        });

        return back()->with('success', $reports->count() . ' laporan berhasil dipulihkan.');
    }

    public function bulkForceDelete(Request $request)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $validated = $request->validate([
            'selected_ids' => 'required|array|min:1',
            'selected_ids.*' => 'required|integer|distinct|exists:reports,id',
        ]);

        $reports = Report::onlyTrashed()
            ->whereIn('id', $validated['selected_ids'])
            ->get();

        if ($reports->isEmpty()) {
            return back()->with('error', 'Tidak ada laporan yang dapat dihapus.');
        }

        $total = $reports->count();

        DB::transaction(function () use ($reports) {
            foreach ($reports as $report) {
                $report->messages()
                    ->withTrashed()
                    ->forceDelete();

                $report->forceDelete();
            }
        });

        return back()->with('success', $total . ' laporan berhasil dihapus permanen.');
    }

    public function bulkRestoreChat(Request $request)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $validated = $request->validate([
            'selected_ids' => 'required|array|min:1',
            'selected_ids.*' => 'required|integer|distinct|exists:reports,id',
        ]);

        $reports = Report::whereIn('id', $validated['selected_ids'])
            ->whereHas('messages', function ($query) {
                $query->onlyTrashed();
            })
            ->get();

        if ($reports->isEmpty()) {
            return back()->with('error', 'Tidak ada riwayat chat yang dapat dipulihkan.');
        }

        $total = Message::onlyTrashed()
            ->whereIn('report_id', $reports->pluck('id'))
            ->restore();

        return back()->with('success', $total . ' pesan berhasil dipulihkan.');
    }

    public function bulkForceDeleteChat(Request $request)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $validated = $request->validate([
            'selected_ids' => 'required|array|min:1',
            'selected_ids.*' => 'required|integer|distinct|exists:reports,id',
        ]);

        $reports = Report::whereIn('id', $validated['selected_ids'])
            ->whereHas('messages', function ($query) {
                $query->onlyTrashed();
            })
            ->get();

        if ($reports->isEmpty()) {
            return back()->with('error', 'Tidak ada riwayat chat yang dapat dihapus.');
        }

        $total = Message::onlyTrashed()
            ->whereIn('report_id', $reports->pluck('id'))
            ->forceDelete();

        return back()->with('success', $total . ' pesan berhasil dihapus permanen.');
    }

    public function chat()
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $search = request('search');
        $sort = request('sort', 'terbaru');
        $perPage = (int) request('per_page', 10);

        if (!in_array($perPage, [10, 25, 50])) {
            $perPage = 10;
        }

        $query = Report::query()
            ->withCount([
                'messages as unread_count' => function ($query) {
                    $query->where('sender', 'pelapor')
                        ->whereNull('read_at');
                },
            ])
            ->whereHas('messages');

        $totalChat = (clone $query)->count();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('report_code', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($sort === 'terlama') {
            $query->orderBy('created_at', 'asc');
        } elseif ($sort === 'kode_az') {
            $query->orderBy('report_code', 'asc');
        } elseif ($sort === 'kode_za') {
            $query->orderBy('report_code', 'desc');
        } else {
            $query->orderBy('created_at', 'desc');
        }

        $reports = $query->paginate($perPage)->withQueryString();

        return view('staff.chat', compact(
            'reports',
            'totalChat',
            'search',
            'sort',
            'perPage'
        ));
    }

    public function conversation($report)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = Report::find($report);

        if (!$reportData) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        $reportData->messages()
            ->where('sender', 'pelapor')
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        $messages = $reportData->messages()
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();

        return view('staff.conversation', [
            'report' => $reportData,
            'messages' => $messages,
        ]);
    }

    public function messages($report)
    {
        if (!session('staff_id')) {
            return response()->json(['message' => 'Tidak memiliki akses.'], 401);
        }

        $reportData = Report::find($report);

        if (!$reportData) {
            return response()->json(['message' => 'Laporan tidak ditemukan.'], 404);
        }

        return response()->json(
            $reportData->messages()
                ->orderBy('created_at')
                ->orderBy('id')
                ->get(['id', 'sender', 'message', 'created_at'])
        );
    }

    public function send(Request $request, $report)
    {
        if (!session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = Report::find($report);

        if (!$reportData) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        $message = $reportData->messages()->create([
            'sender' => 'petugas',
            'message' => $validated['message'],
        ]);

        event(new MessageSent((int) $report, [
            'id' => $message->id,
            'sender' => $message->sender,
            'message' => $message->message,
            'created_at' => $message->created_at,
        ]));

        app(PushNotificationService::class)->sendToReporter(
            (int) $reportData->id,
            'Felaz — Balasan Baru',
            'Petugas MPK mengirimkan balasan pada laporan Anda.',
            [
                'url' => '/chat',
            ]
        );

        return redirect()->route('staff.chat.conversation', $report);
    }
}