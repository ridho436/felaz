<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AccessKeyController extends Controller
{
    private const ACCESS_KEY_COOKIE = 'tensafe_access_key';

    private const REMEMBER_MINUTES = 60 * 24 * 7;

    public function index(Request $request): View
    {
        $savedAccessKey = $request->cookie(self::ACCESS_KEY_COOKIE);

        return view('access-key.index', [
            'savedAccessKey' => is_string($savedAccessKey) ? $savedAccessKey : null,
        ]);
    }

    public function verify(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'access_key' => ['required', 'string', 'max:32'],
        ]);

        $accessKey = Str::of($validated['access_key'])->trim()->upper()->toString();

        $report = DB::table('reports')
            ->where('report_code', $accessKey)
            ->first([
                'id',
                'report_code',
                'access_expires_at',
                'access_revoked_at',
            ]);

        if ($report === null) {
            return back()
                ->withErrors([
                    'access_key' => 'Access Key tidak ditemukan. Periksa kembali kode laporanmu.',
                ])
                ->withInput();
        }

        if (
            $report->access_revoked_at !== null ||
            $report->access_expires_at === null ||
            now()->greaterThanOrEqualTo($report->access_expires_at)
        ) {
            return back()
                ->withErrors([
                    'access_key' => 'Access Key sudah kedaluwarsa atau akses telah ditutup. Silakan hubungi petugas MPK.',
                ])
                ->withInput();
        }

        $request->session()->regenerate();

        session(['report_access_id' => $report->id]);

        $this->rememberAccessKey($report->report_code);

        return redirect()->route('chat.index');
    }

    public function forget(): RedirectResponse
    {
        session()->forget('report_access_id');
        Cookie::expire(self::ACCESS_KEY_COOKIE);

        return redirect()->route('access-key.index')
            ->with('status', 'Kode tersimpan di perangkat ini sudah dihapus.');
    }

    private function rememberAccessKey(string $accessKey): void
    {
        Cookie::queue(
            self::ACCESS_KEY_COOKIE,
            $accessKey,
            self::REMEMBER_MINUTES,
            '/',
            null,
            null,
            true,
            false,
            'lax',
        );
    }
}
