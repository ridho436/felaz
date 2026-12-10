<?php

namespace App\Http\Controllers;

use App\Models\Report;
use App\Services\PushNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ReportController extends Controller
{
    private const ACCESS_KEY_COOKIE = 'tensafe_access_key';

    private const REMEMBER_MINUTES = 60 * 24 * 7;

    public function create(): View
    {
        return view('reports.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category' => [
                'required',
                'string',
                'in:Bullying,Kekerasan,Diskriminasi,Lainnya',
            ],
            'description' => [
                'required',
                'string',
                'min:10',
                'max:5000',
            ],
        ]);

        do {
            $code = 'TS-' . Str::upper(Str::random(10));
        } while (
            Report::where('report_code', $code)->exists()
        );

        $report = Report::create([
            'report_code' => $code,
            'category' => $validated['category'],
            'description' => $validated['description'],
            'status' => 'baru',
            'created_at' => now(),
            'access_expires_at' => now()->addDays(7),
            'access_revoked_at' => null,
        ]);

        try {
            app(PushNotificationService::class)->sendToAdmin(
                'Felaz — Laporan Baru',
                'Ada laporan baru yang perlu ditinjau.',
                [
                    'url' => '/admin/dashboard',
                ]
            );
        } catch (Throwable $exception) {
            report($exception);
        }

        session(['report_code' => $code]);

        Cookie::queue(
            self::ACCESS_KEY_COOKIE,
            $code,
            self::REMEMBER_MINUTES,
            '/',
            null,
            null,
            true,
            false,
            'lax',
        );

        return redirect()->route('reports.success');
    }

    public function success(): View|RedirectResponse
    {
        $reportCode = session('report_code');

        if (! is_string($reportCode)) {
            return redirect()->route('reports.create');
        }

        return view('reports.success', ['reportCode' => $reportCode]);
    }
}