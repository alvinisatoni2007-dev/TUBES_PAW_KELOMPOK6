<?php

namespace Tests\Feature;

use App\Models\BahanBaku;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MenuTest extends TestCase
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

    public function test_pemilik_bisa_tambah_ubah_hapus(): void
    {
        $this->actingAs($this->pemilik);

        $this->post('/menu', ['nama' => 'Latte', 'harga_jual' => 20000, 'aktif' => 1, 'resep' => [$this->kopi->id => 18]])->assertRedirect('/menu');
        $id = DB::table('menus')->max('id');

        $this->put("/menu/$id", ['nama' => 'Latte', 'harga_jual' => 22000, 'aktif' => 1, 'resep' => [$this->kopi->id => 20]])->assertRedirect('/menu');
        $this->assertDatabaseHas('menus', ['id' => $id, 'harga_jual' => 22000]);

        $this->delete("/menu/$id");
        $this->assertDatabaseMissing('menus', ['id' => $id]);
    }

    public function test_input_salah_ditolak(): void
    {
        $this->actingAs($this->pemilik)->post('/menu', ['nama' => 'Tanpa resep', 'harga_jual' => 20000, 'aktif' => 1, 'resep' => [$this->kopi->id => 0]])
            ->assertSessionHasErrors('resep');
    }

    public function test_api_wajib_login_dan_mengirim_json(): void
    {
        $this->getJson('/api/bahan-baku')->assertUnauthorized();

        $this->withBasicAuth('p@test.local', 'password')->getJson('/api/bahan-baku')
            ->assertOk()->assertJsonFragment(['nama' => 'Kopi']);
    }

    public function test_api_menu_menampilkan_hpp_dari_resep(): void
    {
        $menu = Menu::create(['nama' => 'Latte', 'harga_jual' => 20000, 'aktif' => true]);
        $menu->bahans()->attach($this->kopi->id, ['jumlah' => 18]);

        $data = $this->withBasicAuth('p@test.local', 'password')->getJson('/api/menu/'.$menu->id)->assertOk()->json('data');
        $this->assertEquals(3600, $data['hpp']); // 18 gram x Rp 200
    }

    public function test_bahan_yang_dipakai_resep_tidak_bisa_dihapus(): void
    {
        $menu = Menu::create(['nama' => 'Latte', 'harga_jual' => 20000, 'aktif' => true]);
        $menu->bahans()->attach($this->kopi->id, ['jumlah' => 18]);

        $this->actingAs($this->pemilik)->delete('/bahan-baku/'.$this->kopi->id)->assertSessionHas('error');
        $this->assertDatabaseHas('bahan_bakus', ['id' => $this->kopi->id]);
    }
}
