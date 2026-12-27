<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Penjualan;
use App\Models\User;
use App\Services\PenjualanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenjualanCrudTest extends TestCase
{
    use RefreshDatabase;

    private User $pemilik;
    private Menu $menu;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->pemilik = User::create(['name' => 'Pemilik', 'email' => 'p@test.local', 'password' => 'password', 'role' => 'owner']);
        $kopi = BahanBaku::create(['nama' => 'Kopi', 'satuan' => 'gram', 'harga_beli' => 200, 'stok' => 100, 'stok_minimum' => 10]);
        $this->menu = Menu::create(['nama' => 'Latte', 'harga_jual' => 20000, 'aktif' => true]);
        $this->menu->bahans()->attach($kopi->id, ['jumlah' => 18]);
    }

    private function buat(): Penjualan
    {
        return app(PenjualanService::class)
            ->buat($this->pemilik, now()->toDateString(), [['menu_id' => $this->menu->id, 'qty' => 1]]);
    }

    public function test_transaksi_bisa_dibuat_diubah_dibatalkan_lalu_dihapus(): void
    {
        $this->actingAs($this->pemilik);
        $this->post('/penjualan', ['tanggal' => now()->toDateString(), 'qty' => [$this->menu->id => 1]]);
        $p = Penjualan::firstOrFail();
        $this->assertEquals(20000, $p->total);

        $this->put("/penjualan/{$p->id}", ['qty' => [$this->menu->id => 3]]);
        $this->assertEquals(60000, $p->fresh()->total);

        $this->delete("/penjualan/{$p->id}")->assertSessionHas('error'); // masih diproses
        $this->patch("/penjualan/{$p->id}/status", ['status' => 'batal']);
        $this->delete("/penjualan/{$p->id}")->assertRedirect('/penjualan');
        $this->assertDatabaseMissing('penjualans', ['id' => $p->id]);
    }

    public function test_transaksi_selesai_tidak_bisa_diubah(): void
    {
        $p = $this->buat();
        app(PenjualanService::class)->ubahStatus($p, Penjualan::SELESAI);

        $this->actingAs($this->pemilik)->put("/penjualan/{$p->id}", ['qty' => [$this->menu->id => 5]])
            ->assertSessionHasErrors('status');
        $this->assertEquals(20000, $p->fresh()->total);
    }

    public function test_transaksi_tanpa_menu_ditolak(): void
    {
        $this->actingAs($this->pemilik)
            ->post('/penjualan', ['tanggal' => now()->toDateString(), 'qty' => [$this->menu->id => 0]])
            ->assertSessionHasErrors('items');
    }

    public function test_api_wajib_login_dan_mengirim_json(): void
    {
        $p = $this->buat();
        $this->getJson('/api/penjualan')->assertUnauthorized();

        $this->withBasicAuth('p@test.local', 'password')->getJson("/api/penjualan/{$p->id}")
            ->assertOk()->assertJsonFragment(['kode' => $p->kode]);
    }
}
