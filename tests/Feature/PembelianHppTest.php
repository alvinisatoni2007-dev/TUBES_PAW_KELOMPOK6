<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\BiayaTetap;
use App\Models\HargaBahanLog;
use App\Models\Menu;
use App\Models\PembelianBahan;
use App\Models\User;
use App\Services\HppService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PembelianHppTest extends TestCase
{
    use RefreshDatabase;

    private function pemilik(): User
    {
        return User::create(['name' => 'Pemilik', 'email' => 'p@test.test', 'password' => 'password', 'role' => User::OWNER]);
    }

    public function test_belanja_menambah_stok_mencatat_log_dan_mengubah_hpp(): void
    {
        $this->withoutVite();

        $kopi = BahanBaku::create(['nama' => 'Kopi', 'satuan' => 'gram', 'harga_beli' => 200, 'stok' => 1000, 'stok_minimum' => 0]);
        $menu = Menu::create(['nama' => 'Latte', 'harga_jual' => 22000, 'aktif' => true]);
        $menu->bahans()->attach([$kopi->id => ['jumlah' => 18]]);
        BiayaTetap::create(['nama' => 'Sewa', 'nominal_bulanan' => 5000000]);

        $hpp = new HppService();
        $this->assertEquals(3600, $hpp->hppMenu($menu->fresh()));

        $this->actingAs($this->pemilik())
            ->post('/pembelian', [
                'bahan_baku_id' => $kopi->id,
                'tanggal' => now()->toDateString(),
                'qty' => 500,
                'harga_satuan' => 250,
            ])
            ->assertRedirect('/pembelian')
            ->assertSessionHas('status');

        $kopi->refresh();
        $this->assertEquals(1500, (float) $kopi->stok);
        $this->assertEquals(250, (float) $kopi->harga_beli);
        $this->assertSame(1, PembelianBahan::count());
        $this->assertSame(1, HargaBahanLog::count());

        // HPP ikut berubah otomatis: 18 x 250
        $this->assertEquals(4500, $hpp->hppMenu($menu->fresh()));
    }

    public function test_harga_sama_tidak_membuat_log(): void
    {
        $this->withoutVite();
        $kopi = BahanBaku::create(['nama' => 'Kopi', 'satuan' => 'gram', 'harga_beli' => 200, 'stok' => 0, 'stok_minimum' => 0]);

        $this->actingAs($this->pemilik())->post('/pembelian', [
            'bahan_baku_id' => $kopi->id, 'tanggal' => now()->toDateString(), 'qty' => 100, 'harga_satuan' => 200,
        ])->assertRedirect('/pembelian');

        $this->assertSame(0, HargaBahanLog::count());
        $this->assertEquals(100, (float) $kopi->fresh()->stok);
    }

    public function test_halaman_belanja_dan_laporan_hpp_tampil_untuk_pemilik(): void
    {
        $this->withoutVite();
        $this->actingAs($this->pemilik());

        foreach (['/pembelian', '/pembelian/create', '/laporan/hpp'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_belanja_menolak_input_tidak_valid(): void
    {
        $this->withoutVite();
        $this->actingAs($this->pemilik())
            ->post('/pembelian', ['bahan_baku_id' => 999, 'tanggal' => now()->toDateString(), 'qty' => 0, 'harga_satuan' => -1])
            ->assertSessionHasErrors(['bahan_baku_id', 'qty', 'harga_satuan']);
    }
}
