<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\PembelianBahan;
use App\Models\User;
use App\Services\PembelianService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembelianCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $pemilik;
    private BahanBaku $kopi;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->pemilik = User::create(['name' => 'Pemilik', 'email' => 'p@test.local', 'password' => 'password', 'role' => 'owner']);
        $this->kopi = BahanBaku::create(['nama' => 'Kopi', 'satuan' => 'gram', 'harga_beli' => 200, 'stok' => 100, 'stok_minimum' => 10]);
    }

    private function belanja(float $qty = 50, float $harga = 250): PembelianBahan
    {
        return app(PembelianService::class)->catat($this->pemilik, $this->kopi->id, $qty, $harga, now()->toDateString());
    }

    public function test_tambah_lihat_ubah_dan_hapus_belanja(): void
    {
        $this->actingAs($this->pemilik);

        $this->post('/pembelian', [
            'bahan_baku_id' => $this->kopi->id, 'tanggal' => now()->toDateString(), 'qty' => 50, 'harga_satuan' => 250,
        ])->assertRedirect('/pembelian');
        $p = PembelianBahan::firstOrFail();

        $this->get('/pembelian')->assertOk()->assertSee('Kopi');
        $this->get("/pembelian/{$p->id}/edit")->assertOk();

        $this->put("/pembelian/{$p->id}", ['tanggal' => now()->toDateString(), 'qty' => 70, 'harga_satuan' => 300])
            ->assertRedirect('/pembelian');
        $this->assertEquals(170, $this->kopi->fresh()->stok);
        $this->assertEquals(300, $this->kopi->fresh()->harga_beli);

        $this->delete("/pembelian/{$p->id}")->assertRedirect('/pembelian');
        $this->assertDatabaseMissing('pembelian_bahans', ['id' => $p->id]);
        $this->assertEquals(100, $this->kopi->fresh()->stok);
        $this->assertEquals(200, $this->kopi->fresh()->harga_beli); // kembali ke harga awal
    }

    public function test_hapus_ditolak_jika_stok_sudah_terpakai(): void
    {
        $p = $this->belanja();
        $this->kopi->fresh()->update(['stok' => 10]);

        $this->actingAs($this->pemilik)->delete("/pembelian/{$p->id}")->assertSessionHasErrors('qty');
        $this->assertDatabaseHas('pembelian_bahans', ['id' => $p->id]);
        $this->assertEquals(10, $this->kopi->fresh()->stok);
    }

    public function test_ubah_menolak_input_tidak_valid(): void
    {
        $p = $this->belanja();

        $this->actingAs($this->pemilik)
            ->put("/pembelian/{$p->id}", ['tanggal' => now()->addDay()->toDateString(), 'qty' => 0, 'harga_satuan' => -1])
            ->assertSessionHasErrors(['tanggal', 'qty' => 'Jumlah minimal 0.01.', 'harga_satuan' => 'Harga satuan minimal 0.']);
        $this->assertEquals(50, $p->fresh()->qty);
    }

    public function test_filter_tanggal_terbalik_ditolak(): void
    {
        $this->actingAs($this->pemilik)->get('/pembelian?dari=2026-02-01&sampai=2026-01-01')
            ->assertSessionHasErrors('sampai');
    }

    public function test_api_daftar_dan_detail_mengirim_json(): void
    {
        $p = $this->belanja();
        $this->withBasicAuth('p@test.local', 'password');

        $this->getJson('/api/pembelian')->assertOk()->assertJsonPath('data.0.bahan', 'Kopi');
        $this->getJson("/api/pembelian/{$p->id}")->assertOk()->assertJsonPath('data.total', 12500);
        $this->getJson('/api/pembelian/999')->assertNotFound();
        $this->getJson('/api/pembelian?bahan_baku_id=999')->assertStatus(422);
    }

    public function test_api_menolak_tanpa_login(): void
    {
        $this->getJson('/api/pembelian')->assertUnauthorized();
    }

    public function test_staf_tidak_boleh_mengakses(): void
    {
        $p = $this->belanja();
        User::create(['name' => 'Staf', 'email' => 's@test.local', 'password' => 'password', 'role' => 'staff']);

        $this->withBasicAuth('s@test.local', 'password')->getJson('/api/pembelian')->assertForbidden();
        $this->actingAs(User::where('email', 's@test.local')->first())->delete("/pembelian/{$p->id}")->assertForbidden();
    }
}
