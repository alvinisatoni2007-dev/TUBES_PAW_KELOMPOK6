<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuKategoriTest extends TestCase
{
    use RefreshDatabase;

    public function test_kategori_disimpan_dan_divalidasi(): void
    {
        $this->withoutVite();
        $this->actingAs(User::create(['name' => 'Pemilik', 'email' => 'p@test.local', 'password' => 'password', 'role' => 'owner']));
        $bahan = BahanBaku::create(['nama' => 'Kopi', 'satuan' => 'gram', 'harga_beli' => 200, 'stok' => 100, 'stok_minimum' => 10]);
        $data = ['nama' => 'Latte', 'harga_jual' => 25000, 'aktif' => 1, 'resep' => [$bahan->id => 18]];

        $this->post('/menu', $data + ['kategori' => 'Asal'])->assertSessionHasErrors('kategori');
        $this->post('/menu', $data + ['kategori' => 'Kopi - Klasik'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('menus', ['nama' => 'Latte', 'kategori' => 'Kopi - Klasik']);
    }
}
