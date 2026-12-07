<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ChatControllerTest extends TestCase
{
    public function test_chat_cannot_be_opened_without_an_access_key(): void
    {
        $this->get('/chat')
            ->assertRedirect(route('access-key.index'))
            ->assertSessionHasErrors('chat');

        $this->getJson('/chat/pesan')->assertStatus(401);

        $this->post('/chat', ['message' => 'Pesan tanpa akses'])
            ->assertRedirect(route('access-key.index'));

        $this->assertSame(0, DB::table('messages')->count());
    }

    public function test_chat_page_shows_messages_for_the_verified_report(): void
    {
        $report = $this->createReport();

        $this->insertMessage($report->id, 'petugas', 'Halo, ada yang bisa kami bantu?');
        $this->insertMessage($report->id, 'pelapor', 'Terima kasih, saya ingin menambah informasi.');

        $this->withSession(['report_access_id' => $report->id])
            ->get('/chat')
            ->assertOk()
            ->assertSee($report->report_code)
            ->assertSee('Halo, ada yang bisa kami bantu?')
            ->assertSee('Terima kasih, saya ingin menambah informasi.');
    }

    public function test_reporter_can_send_a_message(): void
    {
        $report = $this->createReport();

        $this->withSession(['report_access_id' => $report->id])
            ->post('/chat', ['message' => 'Informasi tambahan dari saya.'])
            ->assertRedirect(route('chat.index'));

        $this->assertDatabaseHas('messages', [
            'report_id' => $report->id,
            'sender' => 'pelapor',
            'message' => 'Informasi tambahan dari saya.',
        ]);
    }

    public function test_rejects_empty_message(): void
    {
        $report = $this->createReport();

        $this->withSession(['report_access_id' => $report->id])
            ->post('/chat', ['message' => ''])
            ->assertSessionHasErrors('message');

        $this->assertSame(0, DB::table('messages')->count());
    }

    public function test_messages_endpoint_returns_only_the_verified_report_messages(): void
    {
        $report = $this->createReport();
        $otherReport = $this->createReport('TS-ZYXWVUTSRQ');

        $this->insertMessage($report->id, 'petugas', 'Pesan untuk laporan ini.');
        $this->insertMessage($otherReport->id, 'petugas', 'Pesan untuk laporan lain.');

        $this->withSession(['report_access_id' => $report->id])
            ->getJson('/chat/pesan')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.message', 'Pesan untuk laporan ini.');
    }

    public function test_access_to_a_deleted_report_is_revoked(): void
    {
        $report = $this->createReport();

        DB::table('reports')->where('id', $report->id)->delete();

        $this->withSession(['report_access_id' => $report->id])
            ->get('/chat')
            ->assertRedirect(route('access-key.index'))
            ->assertSessionMissing('report_access_id');

        $this->withSession(['report_access_id' => $report->id])
            ->getJson('/chat/pesan')
            ->assertStatus(404);
    }

    private function createReport(string $code = 'TS-ABCDEF1234'): object
    {
        $id = DB::table('reports')->insertGetId([
            'report_code' => $code,
            'category' => 'Bullying',
            'description' => 'Laporan uji untuk ruang chat.',
            'status' => 'baru',
            'created_at' => now(),
        ]);

        return (object) ['id' => $id, 'report_code' => $code];
    }

    private function insertMessage(int $reportId, string $sender, string $message): void
    {
        DB::table('messages')->insert([
            'report_id' => $reportId,
            'sender' => $sender,
            'message' => $message,
            'created_at' => now(),
        ]);
    }
}
