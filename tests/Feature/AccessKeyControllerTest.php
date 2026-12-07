<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AccessKeyControllerTest extends TestCase
{
    public function test_root_page_is_the_access_key_form(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Masuk ke chat privat')
            ->assertSee('Belum pernah membuat laporan?')
            ->assertSee('Buat laporan terlebih dahulu')
            ->assertSee('name="access_key"', false)
            ->assertSee(route('access-key.verify'), false);
    }

    public function test_legacy_access_key_url_redirects_to_the_root_form(): void
    {
        $this->get('/akses-key')->assertRedirect('/');
    }

    public function test_saved_access_key_is_prefilled_on_the_page(): void
    {
        $this->withCookie('tensafe_access_key', 'TS-ABCDEF1234')
            ->get('/')
            ->assertOk()
            ->assertSee('Kode terakhir terisi otomatis')
            ->assertSee('TS-ABCDEF1234')
            ->assertSee('Hapus kode tersimpan');
    }

    public function test_valid_access_key_grants_chat_access_and_is_remembered(): void
    {
        $reportId = DB::table('reports')->insertGetId([
            'report_code' => 'TS-ABCDEF1234',
            'category' => 'Bullying',
            'description' => 'Laporan uji untuk membuka ruang chat privat.',
            'status' => 'baru',
            'created_at' => now(),
        ]);

        $response = $this->post('/akses-key', ['access_key' => 'ts-abcdef1234']);

        $response->assertRedirect(route('chat.index'))
            ->assertSessionHas('report_access_id', $reportId)
            ->assertCookie('tensafe_access_key', 'TS-ABCDEF1234')
            ->assertCookieNotExpired('tensafe_access_key');

        $this->get('/chat')
            ->assertOk()
            ->assertSee('TS-ABCDEF1234');
    }

    public function test_invalid_access_key_returns_an_error(): void
    {
        $this->from('/')
            ->post('/akses-key', ['access_key' => 'TS-SALAH1234'])
            ->assertRedirect('/')
            ->assertSessionHasErrors('access_key')
            ->assertSessionMissing('report_access_id');
    }

    public function test_invalid_access_key_error_is_displayed_on_the_form(): void
    {
        $this->from('/')->post('/akses-key', ['access_key' => 'TS-SALAH1234']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Access Key tidak ditemukan')
            ->assertSee('TS-SALAH1234');
    }

    public function test_forget_access_key_clears_session_and_saved_cookie(): void
    {
        $reportId = DB::table('reports')->insertGetId([
            'report_code' => 'TS-ABCDEF1234',
            'category' => 'Bullying',
            'description' => 'Laporan uji untuk menghapus kode tersimpan.',
            'status' => 'baru',
            'created_at' => now(),
        ]);

        $this->withSession(['report_access_id' => $reportId])
            ->withCookie('tensafe_access_key', 'TS-ABCDEF1234')
            ->post('/akses-key/hapus')
            ->assertRedirect(route('access-key.index'))
            ->assertSessionMissing('report_access_id')
            ->assertSessionHas('status')
            ->assertCookieExpired('tensafe_access_key');
    }
}
