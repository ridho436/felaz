<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StaffDashboardController extends Controller
{
    public function index()
    {
        if (! session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $total = DB::table('reports')->count();
        $totalChat = DB::table('messages')->distinct()->count('report_id');
        $baru = DB::table('reports')->where('status', 'baru')->count();
        $ditinjau = DB::table('reports')->where('status', 'ditinjau')->count();
        $ditindaklanjuti = DB::table('reports')->where('status', 'ditindaklanjuti')->count();
        $selesai = DB::table('reports')->where('status', 'selesai')->count();

        $search = request('search');
        $status = request('status');
        $sort = request('sort', 'terbaru');
        $perPage = (int) request('per_page', 10);

        if (! in_array($perPage, [10, 25, 50])) {
            $perPage = 10;
        }

        $query = DB::table('reports');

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
        if (! session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $exists = DB::table('reports')->where('id', $report)->exists();

        if (! $exists) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        $validated = $request->validate([
            'status' => 'required|in:baru,ditinjau,ditindaklanjuti,selesai',
        ]);

        DB::table('reports')
            ->where('id', $report)
            ->update([
                'status' => $validated['status'],
            ]);

        return redirect()
            ->route('staff.dashboard')
            ->with('success', 'Status laporan berhasil diperbarui.');
    }

       public function extendAccess($report)
    {
        if (! session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = DB::table('reports')->where('id', $report)->first();

        if (! $reportData) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        if ($reportData->status === 'selesai') {
            return back()->with('error', 'Akses tidak dapat diperpanjang karena laporan sudah selesai.');
        }

        $now = now();

        if (
            ! $reportData->access_revoked_at &&
            $reportData->access_expires_at &&
            \Illuminate\Support\Carbon::parse($reportData->access_expires_at)->greaterThan($now)
        ) {
            $newExpiry = \Illuminate\Support\Carbon::parse($reportData->access_expires_at)->addDays(7);
        } else {
            $newExpiry = $now->copy()->addDays(7);
        }

        DB::table('reports')
            ->where('id', $report)
            ->update([
                'access_expires_at' => $newExpiry,
                'access_revoked_at' => null,
            ]);

        return back()->with('success', 'Akses chat berhasil diperpanjang selama 7 hari.');
    }

    public function revokeAccess($report)
    {
        $exists = DB::table('reports')->where('id', $report)->exists();

        if (! $exists) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        DB::table('reports')
            ->where('id', $report)
            ->update([
                'access_revoked_at' => now(),
            ]);

        return back()->with('success', 'Akses chat berhasil ditutup.');
    }

    public function destroy($report)
    {
        if (! session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $exists = DB::table('reports')->where('id', $report)->exists();

        if (! $exists) {
            return redirect()
                ->route('staff.dashboard')
                ->with('error', 'Laporan tidak ditemukan.');
        }

        DB::table('reports')->where('id', $report)->delete();

        return redirect()
            ->route('staff.dashboard')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    public function destroyChat($report)
    {
        if (! session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $exists = DB::table('reports')->where('id', $report)->exists();

        if (! $exists) {
            return redirect()
                ->route('staff.chat')
                ->with('error', 'Laporan tidak ditemukan.');
        }

        DB::table('messages')->where('report_id', $report)->delete();

        return redirect()
            ->route('staff.chat')
            ->with('success', 'Riwayat chat berhasil dihapus.');
    }

    public function chat()
    {
        if (! session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $search = request('search');
        $sort = request('sort', 'terbaru');
        $perPage = (int) request('per_page', 10);

        if (! in_array($perPage, [10, 25, 50])) {
            $perPage = 10;
        }

        $query = DB::table('reports')
            ->select('reports.*')
            ->selectSub(function ($query) {
                $query->from('messages')
                    ->selectRaw('COUNT(*)')
                    ->whereColumn('messages.report_id', 'reports.id')
                    ->where('messages.sender', 'pelapor')
                    ->whereNull('messages.read_at');
            }, 'unread_count')
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('messages')
                    ->whereColumn('messages.report_id', 'reports.id');
            });

        $totalChat = (clone $query)->count();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('reports.report_code', 'like', "%{$search}%")
                    ->orWhere('reports.category', 'like', "%{$search}%")
                    ->orWhere('reports.description', 'like', "%{$search}%");
            });
        }

        if ($sort === 'terlama') {
            $query->orderBy('reports.created_at', 'asc');
        } elseif ($sort === 'kode_az') {
            $query->orderBy('reports.report_code', 'asc');
        } elseif ($sort === 'kode_za') {
            $query->orderBy('reports.report_code', 'desc');
        } else {
            $query->orderBy('reports.created_at', 'desc');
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
        if (! session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $reportData = DB::table('reports')->where('id', $report)->first();

        if (! $reportData) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        DB::table('messages')
            ->where('report_id', $report)
            ->where('sender', 'pelapor')
            ->whereNull('read_at')
            ->update([
                'read_at' => now(),
            ]);

        $messages = DB::table('messages')
            ->where('report_id', $report)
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
        if (! session('staff_id')) {
            return response()->json(['message' => 'Tidak memiliki akses.'], 401);
        }

        $exists = DB::table('reports')->where('id', $report)->exists();

        if (! $exists) {
            return response()->json(['message' => 'Laporan tidak ditemukan.'], 404);
        }

        return response()->json(
            DB::table('messages')
                ->where('report_id', $report)
                ->orderBy('created_at')
                ->orderBy('id')
                ->get(['id', 'sender', 'message', 'created_at'])
        );
    }

    public function send(Request $request, $report)
    {
        if (! session('staff_id')) {
            return redirect()->route('staff.login');
        }

        $exists = DB::table('reports')->where('id', $report)->exists();

        if (! $exists) {
            abort(404, 'Laporan tidak ditemukan.');
        }

        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        DB::table('messages')->insert([
            'report_id' => $report,
            'sender' => 'petugas',
            'message' => $validated['message'],
            'created_at' => now(),
        ]);

        return redirect()->route('staff.chat.conversation', $report);
    }
}
