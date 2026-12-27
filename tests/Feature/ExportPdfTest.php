<?php

namespace Tests\Feature;

use App\Models\Menu;
use App\Models\Penjualan;
use App\Models\PenjualanItem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportPdfTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_cetak_memuat_rekap_harian_dan_kategori(): void
    {
        $this->withoutVite();
        $pemilik = User::create(['name' => 'Pemilik', 'email' => 'p@test.local', 'password' => 'password', 'role' => 'owner']);
        $menu = Menu::create(['nama' => 'Latte', 'harga_jual' => 25000, 'aktif' => true, 'kategori' => 'Kopi']);
        $jual = Penjualan::forceCreate(['kode' => 'TRX-1', 'user_id' => $pemilik->id, 'tanggal' => now(), 'total' => 50000, 'status' => Penjualan::SELESAI]);
        PenjualanItem::create(['penjualan_id' => $jual->id, 'menu_id' => $menu->id, 'qty' => 2, 'harga_satuan' => 25000, 'hpp_satuan' => 8000]);

        $this->actingAs($pemilik)->get('/laporan/penjualan?export=pdf')
            ->assertOk()
            ->assertSee(['Rekap harian', '(teramai)', 'Kopi', 'TRX-1', 'Rp 50.000']);

        $this->get('/laporan/penjualan')->assertOk()->assertSee(['Export PDF', 'Rekap per kategori']);
    }
}
