<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\Penjualan;
use App\Models\User;
use App\Services\PenjualanService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenjualanApiTest extends TestCase
{
    use RefreshDatabase;

    private User $staf;
    private Menu $menu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->staf = User::create(['name' => 'Staf', 'email' => 's@test.local', 'password' => 'password', 'role' => 'staff']);
        $kopi = BahanBaku::create(['nama' => 'Kopi', 'satuan' => 'gram', 'harga_beli' => 200, 'stok' => 100, 'stok_minimum' => 10]);
        $this->menu = Menu::create(['nama' => 'Latte', 'harga_jual' => 22000, 'aktif' => true]);
        $this->menu->bahans()->attach([$kopi->id => ['jumlah' => 18]]);
    }

    private function transaksi(): Penjualan
    {
        return app(PenjualanService::class)
            ->buat($this->staf, '2026-01-01', [['menu_id' => $this->menu->id, 'qty' => 2]]);
    }

    public function test_api_wajib_login(): void
    {
        $this->getJson('/api/penjualan')->assertUnauthorized();
    }

    public function test_staf_bisa_melihat_daftar_dalam_json(): void
    {
        $p = $this->transaksi();

        $this->withBasicAuth('s@test.local', 'password')->getJson('/api/penjualan')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['kode' => $p->kode, 'status' => 'diproses']);
    }

    public function test_filter_status_menyaring_daftar(): void
    {
        $svc = app(PenjualanService::class);
        $a = $this->transaksi();
        $this->transaksi();
        $svc->ubahStatus($a, Penjualan::BATAL);

        $this->withBasicAuth('s@test.local', 'password')->getJson('/api/penjualan?status=batal')
            ->assertOk()->assertJsonCount(1, 'data');
    }

    public function test_status_tidak_valid_ditolak(): void
    {
        $this->withBasicAuth('s@test.local', 'password')->getJson('/api/penjualan?status=ngawur')
            ->assertStatus(422);
    }

    public function test_detail_menampilkan_item_tanpa_hpp(): void
    {
        $p = $this->transaksi();

        $this->withBasicAuth('s@test.local', 'password')->getJson("/api/penjualan/{$p->id}")
            ->assertOk()
            ->assertJsonFragment(['menu' => 'Latte', 'qty' => 2])
            ->assertJsonMissingPath('data.items.0.hpp_satuan');
    }
}
