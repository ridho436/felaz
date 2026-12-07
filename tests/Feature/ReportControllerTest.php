<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReportControllerTest extends TestCase
{
    public function test_create_page_shows_the_report_form(): void
    {
        $this->get('/lapor')
            ->assertOk()
            ->assertSee('Formulir laporan')
            ->assertSee('Ceritakan kejadian')
            ->assertSee(route('reports.store'), false)
            ->assertSee(route('access-key.index'), false);
    }

    public function test_store_creates_a_report_and_remembers_its_access_key(): void
    {
        $response = $this->post('/lapor', [
            'category' => 'Bullying',
            'description' => 'Saya mengalami ejekan di kelas setiap hari.',
        ]);

        $response->assertRedirect(route('reports.success'))
            ->assertSessionHas('report_code');

        $report = DB::table('reports')->firstOrFail();

        $this->assertStringStartsWith('TS-', $report->report_code);
        $this->assertSame(13, strlen($report->report_code));
        $this->assertSame('baru', $report->status);

        $response->assertCookie('tensafe_access_key', $report->report_code)
            ->assertCookieNotExpired('tensafe_access_key');

        $this->get('/laporan/berhasil')
            ->assertOk()
            ->assertSee($report->report_code);
    }

    public function test_store_rejects_invalid_input(): void
    {
        $this->post('/lapor', [
            'category' => 'Kategori palsu',
            'description' => 'pendek',
        ])->assertSessionHasErrors(['category', 'description']);

        $this->assertSame(0, DB::table('reports')->count());
    }

    public function test_success_page_redirects_when_there_is_no_report_code(): void
    {
        $this->get('/laporan/berhasil')
            ->assertRedirect(route('reports.create'));
    }

    public function test_success_page_leads_back_to_access_key_form(): void
    {
        $this->withSession(['report_code' => 'TS-ABCDEF1234'])
            ->get('/laporan/berhasil')
            ->assertOk()
            ->assertSee('TS-ABCDEF1234')
            ->assertSee(route('access-key.index'), false)
            ->assertDontSee('Kode laporan saja tidak cukup');
    }
}
